<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class TestModal extends Component
{
    public $text;

    public function showModal()
    {
        $this->text = "Isi data dari Livewire";
        $this->dispatch('show-test-modal');
    }

    public function hideModal()
    {
        $this->dispatch('hide-test-modal');
    }

    public function render()
    {
        return view('livewire.test-modal');
    }
}
