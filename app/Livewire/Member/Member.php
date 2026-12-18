<?php

namespace App\Livewire\Member;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Instansi;
use App\Models\DocumentUpload; 
use App\Models\PaymentUpload;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.app')]
class Member extends Component
{
    use WithPagination;

    public $selectedInstansiId;
    public $selectedUserType;
    public $name;
    public $email;
    public $phone;
    public $password;
    public $type;
    public $instansi_id;
    public $isOpen = false;
    public $userId;
    public $userIdToDelete = null;
    public $instansis = [];

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $user = Auth::user();

        if ($user->type === 'adminSystem') {
            $this->instansis = Instansi::all();
        } else if ($user->type === 'adminPsb') {
            $this->selectedInstansiId = $user->instansi_id;
        }
    }

    public function updatedSelectedUserType()
    {
        $this->selectedInstansiId = null;
    }

    // Jangan atur ulang selectedUserType di sini
    public function updatedSelectedInstansiId()
    {
        // Biarkan kosong atau tambahkan logika lain jika perlu
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->userId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->type = $user->type;
        $this->instansi_id = $user->instansi_id;
        $this->openModal();
    }

    public function store()
    {
        $validationRules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $this->userId,
            'phone' => ['required', 'string', 'regex:/^(?:\+62)?(?:\d{8,16})$/', 'max:16', 'unique:users,phone,'.$this->userId],
            'instansi_id' => 'required_if:type,adminPsb|nullable|exists:instansis,id',
        ];

        if (!$this->userId) {
            $validationRules['password'] = 'required|string|min:8';
        } else {
            $validationRules['password'] = 'nullable|string|min:8';
        }

        if (Auth::user()->type !== 'adminPsb') {
            $validationRules['type'] = 'required|string';
        }

        $this->validate($validationRules);

        if (Auth::user()->type === 'adminPsb') {
            $this->type = 'User';
        }

        User::updateOrCreate(
            ['id' => $this->userId],
            [
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'type' => $this->type,
                'instansi_id' => $this->type === 'adminPsb' ? $this->instansi_id : null,
                'password' => $this->password ? Hash::make($this->password) : User::find($this->userId)->password,
            ]
        );

        $this->dispatch('notification', ['type' => 'success', 'message' => 'Data user berhasil disimpan!']);
        $this->closeModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->password = '';
        $this->type = '';
        $this->instansi_id = '';
        $this->userId = '';
    }

    public function confirmDelete($userId)
    {
        $this->userIdToDelete = $userId;
        $this->dispatch('show-confirm-modal');
    }

    public function delete()
    {
        $userId = $this->userIdToDelete;
        
        // Hapus dokumen terkait dari model DocumentUpload
        $documents = DocumentUpload::where('user_id', $userId)->get();
        foreach ($documents as $document) {
            Storage::disk('public')->delete('documents/' . $document->file_path);
            $document->delete();
        }
        
        // Hapus pembayaran terkait dari model PaymentUpload
        $payments = PaymentUpload::where('user_id', $userId)->get();
        foreach ($payments as $payment) {
            Storage::disk('public')->delete('payments/' . $payment->file_path);
            $payment->delete();
        }
        
        // Hapus user dari UserModel
        User::find($userId)->delete();

        $this->userIdToDelete = null;
        $this->dispatch('hide-confirm-modal');
        $this->dispatch('notification', ['type' => 'success', 'message' => 'User berhasil dihapus beserta data terkaitnya!']);
    }

    public function render()
    {
        $user = Auth::user();
        $query = User::query();

        if ($user->type === 'adminPsb') {
            $query->where('type', 'User')
                  ->whereHas('pendaftaran', function($query) use ($user) {
                      $query->where('instansi_id', $user->instansi_id);
                  })
                  ->with(['pendaftaran' => function($query) use ($user) {
                      $query->where('instansi_id', $user->instansi_id)->with('instansi');
                  }, 'biodata']);
        } else {
            if ($this->selectedUserType === 'User' && $this->selectedInstansiId) {
                $query->whereHas('pendaftaran', function($query) {
                    $query->where('instansi_id', $this->selectedInstansiId);
                })->with(['pendaftaran' => function($query) {
                    $query->where('instansi_id', $this->selectedInstansiId)->with('instansi');
                }, 'biodata']);
            } elseif ($this->selectedUserType === 'adminPsb' && $this->selectedInstansiId) {
                $query->where('type', 'adminPsb')
                      ->where('instansi_id', $this->selectedInstansiId);
            } else {
                if ($this->selectedUserType) {
                    $query->where('type', $this->selectedUserType);

                    if ($this->selectedUserType !== 'adminSystem' && $this->selectedInstansiId) {
                        $query->where('instansi_id', $this->selectedInstansiId)->with(['biodata']);
                    } else {
                        $query->with(['pendaftaran.instansi', 'biodata']);
                    }
                } else {
                    $query->with(['pendaftaran.instansi', 'biodata']);
                }
            }
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);
        $instansis = Instansi::all();

        return view('livewire.member.member', [
            'users' => $users,
            'instansis' => $instansis,
        ]);
    }
}
