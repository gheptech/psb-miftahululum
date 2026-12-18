<?php

namespace App\Livewire\Whatsapp;

use Livewire\Component;
use Illuminate\Support\Facades\File;

class WhatsappApiKey extends Component
{
    public $fonte_api_key;

    protected $rules = [
        'fonte_api_key' => 'required|string',
    ];

    public function mount()
    {
        // Optionally, load the existing key from config/env if needed
        $this->fonte_api_key = config('services.fonnte.api_key');
    }

    public function saveApiKey()
    {
        $this->validate();

        // Save API key to .env file
        $envFile = base_path('.env');
        $envContent = File::get($envFile);
        $envContent = preg_replace('/^FONNTE_API_KEY=.*$/m', "FONNTE_API_KEY={$this->fonte_api_key}", $envContent);
        if (!preg_match('/^FONNTE_API_KEY=.*$/m', $envContent)) {
            $envContent .= "\nFONNTE_API_KEY={$this->fonte_api_key}";
        }
        File::put($envFile, $envContent);

        session()->flash('success', 'FONNTE API Key berhasil disimpan.');
    }

    public function render()
    {
        return view('livewire.whatsapp.whatsapp-api-key');
    }
}
