<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaseTicket extends Model
{
  protected $table = 'tickets';
    protected $fillable = [
        'ticket_number','name','email','phone','subject','message','status','priority','ticket_type','admin_notes'
    ];
    protected $casts = [
        'admin_notes' => 'array',
    ];
}
