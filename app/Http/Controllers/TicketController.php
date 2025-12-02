<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TicketService;
use App\Http\Requests\StoreTicketRequest;


class TicketController extends Controller
{
    protected $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }
    
    public function create()
    {
        $types = [
            'Technical Issues', 'Account & Billing', 'Product & Service',
            'General Inquiry', 'Feedback & Suggestions'
        ];
        return view('tickets.create', compact('types'));
    }

    public function store(StoreTicketRequest $request)
    {
        $data = $request->only(['name','email','phone','subject','message','ticket_type']);

        $ticket = $this->ticketService->createTicket($data);

        return redirect()->back()->with('success', 'Ticket submitted. Ticket# '.$ticket->ticket_number);
    }
}
