<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CbtQuestionBank extends Model
{
    protected $guarded = ['id'];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function questions()
    {
        return $this->hasMany(CbtQuestion::class);
    }

    public function exams()
    {
        return $this->hasMany(CbtExam::class, 'cbt_question_bank_id');
    }
}