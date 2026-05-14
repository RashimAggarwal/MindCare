<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentResponse extends Model
{
    protected $fillable = ['assessment_id', 'question_id', 'question_text', 'answer'];
}
