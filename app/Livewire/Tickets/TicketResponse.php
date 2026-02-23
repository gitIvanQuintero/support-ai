<?php

namespace App\Livewire\Tickets;

use App\Models\Response;
use App\Models\Ticket;
use App\Services\GroqService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TicketResponse extends Component
{
    public Ticket $ticket;
    public string $body = '';

    protected $rules = [
        'body' => 'required|min:10',
    ];

    public function saveResponse(): void
    {
        $this->validate();

        Response::create([
            'ticket_id'       => $this->ticket->id,
            'user_id'         => Auth::id(),
            'body'            => $this->body,
            'is_ai_generated' => false,
        ]);

        $this->reset('body');
        $this->redirect(route('tickets.show', $this->ticket));
    }

    public function suggestWithAI(): void
    {
        $groq = new GroqService();

        $this->body = $groq->suggestResponse(
            $this->ticket->title,
            $this->ticket->description
        );

        $this->dispatch('bodyUpdated', body: $this->body);
    }

    public function render()
    {
        return view('livewire.tickets.ticket-response');
    }
}
