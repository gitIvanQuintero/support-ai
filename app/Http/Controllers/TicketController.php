<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class TicketController extends Controller
{
    public function index()
    {
        return view('tickets.index');
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'category', 'responses.user']);
        return view('tickets.show', compact('ticket'));
    }
}
