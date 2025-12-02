<?php

namespace App\Services;

use Illuminate\Support\Str;
use App\Models\TechTicket;
use App\Models\BillTicket;
use App\Models\ProductTicket;
use App\Models\GeneralTicket;
use App\Models\FeedbackTicket;

class TicketService
{
    protected $map = [
        'Technical Issues'       => TechTicket::class,
        'Account & Billing'      => BillTicket::class,
        'Product & Service'      => ProductTicket::class,
        'General Inquiry'        => GeneralTicket::class,
        'Feedback & Suggestions' => FeedbackTicket::class,
    ];

    public function createTicket(array $data)
    {
        if (!isset($data['ticket_type']) || !isset($this->map[$data['ticket_type']])) {
            throw new \InvalidArgumentException("Invalid ticket type.");
        }

        $modelClass = $this->map[$data['ticket_type']];
        $data['ticket_number'] = strtoupper(Str::random(8));

        return $modelClass::create($data);
    }
}
