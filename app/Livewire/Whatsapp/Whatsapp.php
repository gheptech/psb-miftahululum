<?php

namespace App\Livewire\Whatsapp;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\WhatsAppNumber;

#[Layout('layouts.app')]
class Whatsapp extends Component
{
    public $phone;
    public $existingPhone; 
    public $editMode = false;

    public function mount() 
    { 
        $existingNumber = WhatsAppNumber::first(); 
        if ($existingNumber) { 
            $this->existingPhone = $existingNumber->phone; 
            $this->phone = $existingNumber->phone; 
        } else { 
            $this->editMode = true; 
        } 
    }

    public function save() 
    { 
        $this->validate([ 'phone' => 'required|regex:/^[0-9]{10,15}$/', ]); 
        // Ubah nomor telepon ke format internasional 
        $this->phone = $this->convertToInternationalFormat($this->phone);
        
        WhatsAppNumber::updateOrCreate( 
            ['id' => 1], 
            ['phone' => $this->phone] 
        ); 
        $this->existingPhone = $this->phone; 
        $this->editMode = false; 
        session()->flash('message', 'Nomor WhatsApp berhasil disimpan.'); 
    }

    private function convertToInternationalFormat($phone) 
    { 
        // Cek apakah nomor dimulai dengan "0" dan ubah ke format internasional 
        if (substr($phone, 0, 1) == '0') { 
            $phone = '62' . substr($phone, 1); 
        } 
        return $phone; 
    }

    public function enableEdit() 
    { 
        $this->editMode = true; 
    }
    
    public function render()
    {
        return view('livewire.whatsapp.whatsapp');
    }
}
