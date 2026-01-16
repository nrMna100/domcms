<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommandExecution extends Model
{
    protected $fillable = [
        'name',
        'is_running',
    ];
}
