<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TechTicket extends BaseTicket
{
    protected $connection = 'tech_mysql';

}
