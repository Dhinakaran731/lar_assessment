<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'question', 'type', 'skill', 'expected_format', 'ai_rubric', 'correct_answers'
    ];

    public function options()
    {
        return $this->hasMany(Option::class);
    }

    // Helper: Get correct option labels
    public function getCorrectAnswerLabelsAttribute()
    {
        return $this->correct_answers ?? [];
    }
}
