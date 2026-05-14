<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MoodEntry extends Model
{
    protected $fillable = ['user_id', 'mood', 'note', 'entry_date'];

    protected function casts(): array
    {
        return ['entry_date' => 'date'];
    }
}
