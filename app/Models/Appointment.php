<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = ['user_id', 'name', 'email', 'phone', 'preferred_date', 'concern', 'status'];

    protected function casts(): array
    {
        return ['preferred_date' => 'date'];
    }
}
