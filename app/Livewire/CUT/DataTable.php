<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class DataTable extends Component
{
    use WithPagination;

    public $perPage = 5;
    public $search = '';
    public $sortByColumn = 'created_at'; // Set ke kolom timestamp
    public $sortDirection = 'DESC'; // Default ke DESC untuk data terbaru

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
        return view('livewire.data-table', [
            'users' => User::search($this->search)
                ->orderBy($this->sortByColumn ?: 'created_at', $this->sortDirection)
                ->paginate($this->perPage)
        ]);
    }
}
