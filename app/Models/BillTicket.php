<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillTicket extends BaseTicket
{
   protected $connection = 'billing_mysql';
}
