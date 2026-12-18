<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\User as UserModel;
use App\Models\Instansi;
use App\Models\DocumentUpload; 
use App\Models\PaymentUpload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.app')]
class User extends Component
{
    use WithPagination;

    public $perPage = 5;
    public $search = '';
    public $sortByColumn = 'created_at'; // Set ke kolom timestamp
    public $sortDirection = 'DESC'; // Default ke DESC untuk data terbaru

    public $selectedInstansiId;
    public $selectedUserType;
    public $name, $email, $phone, $password, $type, $instansi_id, $userId, $filterType, $filterInstansiId;
    public $isOpen = false;
    public $userIdToDelete = null;

    protected $paginationTheme = 'bootstrap';

    public function setSortFunctionality($columnName)
    {
        if ($this->sortByColumn === $columnName) {
            $this->sortDirection = ($this->sortDirection == 'ASC') ? 'DESC' : 'ASC';
        } else {
            $this->sortByColumn = $columnName;
            $this->sortDirection = 'ASC';
        }
    }

    public function render()
    {
        $query = UserModel::query();
        if (Auth::user()->type == 'adminPsb') {
            $query->where('instansi_id', Auth::user()->instansi_id);
        } else {
            $query->get();
        }

        // Jika filterType tidak dipilih, tampilkan semua data
        if ($this->filterType) {
            $query->where('type', $this->filterType);

            if ($this->filterType === 'adminPsb' && $this->filterInstansiId) {
                $query->where('instansi_id', $this->filterInstansiId);
            }
        }

        $users = $query->search($this->search)
        ->orderBy($this->sortByColumn ?: 'created_at', $this->sortDirection)
        ->paginate($this->perPage);
        
        $instansis = Instansi::all();

        return view('livewire.user.user', compact('users', 'instansis'));
    }

    public function updatedSelectedUserType()
    {
        $this->selectedInstansiId = null;
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->resetValidation();
        $this->resetInputFields();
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

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $this->userId,
            'phone' => ['required', 'string', 'regex:/^(?:\+62)?(?:\d{10,12})$/', 'max:16', 'unique:users,phone,'.$this->userId],
            'password' => 'required|string|min:8',
            'type' => 'required|string',
        ]);

        // Validasi tambahan untuk `instansi_id` jika `type` adalah 'adminPsb' 
        if ($this->type === 'adminPsb') { 
            $this->validate([ 'instansi_id' => 'required|exists:instansis,id', ]); 
        }

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'type' => $this->type,
            'instansi_id' => $this->type === 'adminPsb' ? $this->instansi_id : null,
        ];

        if ($this->password) {
            $data['password'] = bcrypt($this->password);
        }

        UserModel::updateOrCreate(['id' => $this->userId], $data);

        $this->dispatch('notification', ['type' => 'success', 'message' => 'Data user berhasil disimpan!']);

        $this->closeModal();
    }

    public function edit($id)
    {
        $user = UserModel::findOrFail($id);
        $this->userId = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->type = $user->type;
        $this->instansi_id = $user->instansi_id;

        $this->openModal();
    }

    public function confirmDelete($userId) { 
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
        UserModel::find($userId)->delete();

        $this->userIdToDelete = null;
        $this->dispatch('hide-confirm-modal');
        $this->dispatch('notification', ['type' => 'success', 'message' => 'User berhasil dihapus beserta data terkaitnya!']);
    }
}