<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplicationRound2Answer extends Model
{
    use HasFactory; 

    protected $fillable = [
        'user_id',
        'department_id',
        'vacancy_id', 
        'application_id', 
        'department_question_paper_id',
        'round_2_answer_1',
        'round_2_answer_2',
        'round_2_answer_3',
        'round_2_answer_4',
        'round_2_answer_5',
        'round_2_answer_6',
        'round_2_answer_7',
        'round_2_answer_8',
        'round_2_answer_9',
        'round_2_answer_10',
        'round_2_answer_11',
        'round_2_answer_12',
        'round_2_answer_13',
        'round_2_answer_14',
        'round_2_answer_15',
        'round_2_answer_16',
        'round_2_answer_17',
        'round_2_answer_18',
        'round_2_answer_19',
        'round_2_answer_20',
        'round_2_answer_21',
        'round_2_answer_22',
        'round_2_answer_23',
        'round_2_answer_24',
        'round_2_answer_25',
        'total_questions',
        'total_correct_answers',
        'total_wrong_answers',
        'department_test_start_time',
        'department_test_end_time',
    ];
}
