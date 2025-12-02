<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedbackTicket extends BaseTicket
{
    protected $connection = 'feedback_mysql';
}
