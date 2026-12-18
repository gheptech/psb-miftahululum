<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use App\Models\Instansi;
use App\Models\Pendaftaran;
use App\Models\PaymentUpload;
use App\Models\DocumentUpload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserForm extends Component
{
    public $name;
    public $email;
    public $phone;
    public $type;
    public $instansi_id;
    public $password;
    public $userId;
    public $instansis;
    public $isEditMode = false;

    protected $listeners = ['editUser', 'addUser', 'deleteUser'];

    public function mount($user = null)
    {
        $this->instansis = Instansi::all();

        if ($user) {
            $this->userId = $user->id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->phone = $user->phone;
            $this->type = $user->type;
            $this->instansi_id = $user->instansi_id;
        }
    }

    public function addUser()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->dispatch('show-add-modal');
    }

    public function editUser($userId)
    {
        $user = User::findOrFail($userId);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->type = $user->type;
        $this->instansi_id = $user->instansi_id;
        $this->isEditMode = true;
        $this->dispatch('show-edit-modal');
    }

    public function save()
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

        // Validasi data
        $validatedData = $this->validate($validationRules);

        // Set instansi_id to null if type is changed to User
        if ($this->type !== 'adminPsb') {
            $validatedData['instansi_id'] = null;
        }

        if ($this->userId) {
            $user = User::find($this->userId);
            $user->update(array_filter($validatedData, function ($key) {
                return $key !== 'password';
            }, ARRAY_FILTER_USE_KEY));

            if ($this->password) {
                $user->password = Hash::make($this->password);
            }

            $user->save();
        } else {
            $validatedData['password'] = Hash::make($this->password);
            User::create($validatedData);
        }

        session()->flash('success', 'User saved successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Data user berhasil disimpan!']);
        return redirect()->route('member.index');
    }

    // public function deleteUser($userId)
    // {
    //     // Hapus dokumen terkait
    //     $documents = DocumentUpload::where('user_id', $userId)->get();
    //     foreach ($documents as $document) {
    //         Storage::disk('public')->delete('documents/' . $document->file_path);
    //         $document->delete();
    //     }

    //     // Hapus pembayaran terkait dari model PaymentUpload
    //     $payments = PaymentUpload::where('user_id', $userId)->get();
    //     foreach ($payments as $payment) {
    //         Storage::disk('public')->delete('payments/' . $payment->file_path);
    //         $payment->delete();
    //     }

    //     // Hapus entri terkait dari model Pendaftaran
    //     $registrations = Pendaftaran::where('user_id', $userId)->get();
    //     foreach ($registrations as $registration) {
    //         $registration->delete();
    //     }

    //     // Hapus pengguna
    //     User::find($userId)->delete();

    //     // Emit event untuk memberi tahu bahwa pengguna telah dihapus
    //     $this->dispatch('user-deleted', ['userId' => $userId]);

    //     session()->flash('success', 'User deleted successfully.');
    //     $this->dispatch('notification', ['type' => 'success', 'message' => 'Data user berhasil dihapus!']);
    // }

    public function resetForm()
    {
        $this->userId = null;
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->type = Auth::user()->type === 'adminPsb' ? 'User' : '';
        $this->instansi_id = null;
        $this->password = '';
    }

    public function render()
    {
        return view('livewire.user-form', [
            'isEditMode' => $this->isEditMode,
        ]);
    }
}