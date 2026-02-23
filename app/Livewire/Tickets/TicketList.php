<?php

namespace App\Livewire\Tickets;

use App\Models\Ticket;
use Livewire\Component;
use Livewire\WithPagination;

class TicketList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';
    public string $filterPriority = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $tickets = Ticket::query()
            ->with(['user', 'category'])
            ->when(
                $this->search,
                fn($q) =>
                $q->where('title', 'like', "%{$this->search}%")
            )
            ->when(
                $this->filterStatus,
                fn($q) =>
                $q->where('status', $this->filterStatus)
            )
            ->when(
                $this->filterPriority,
                fn($q) =>
                $q->where('priority', $this->filterPriority)
            )
            ->latest()
            ->paginate(10);

        return view('livewire.tickets.ticket-list', compact('tickets'));
    }
}
