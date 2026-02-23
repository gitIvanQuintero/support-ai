<?php

namespace App\Livewire\Tickets;

use App\Models\Category;
use App\Models\Ticket;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CreateTicket extends Component
{
    public string $title = '';
    public string $description = '';
    public string $priority = 'medium';
    public $category_id = '';

    protected $rules = [
        'title'       => 'required|min:5|max:100',
        'description' => 'required|min:10',
        'category_id' => 'required|exists:categories,id',
        'priority'    => 'required|in:low,medium,high',
    ];

    public function save(): void
    {
        $this->validate();

        Ticket::create([
            'user_id' => Auth::id(),
            'category_id' => $this->category_id,
            'title'       => $this->title,
            'description' => $this->description,
            'priority'    => $this->priority,
            'status'      => 'open',
        ]);

        $this->reset(['title', 'description', 'category_id', 'priority']);

        session()->flash('success', 'Ticket creado correctamente.');

        $this->redirect(route('tickets.index'));
    }

    public function render()
    {
        return view('livewire.tickets.create-ticket', [
            'categories' => Category::all(),
        ]);
    }
}
