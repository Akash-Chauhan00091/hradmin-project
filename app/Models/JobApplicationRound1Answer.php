<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplicationRound1Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'vacancy_id',
        'application_id', 
        'general_question_paper_id',
        'round_1_set_1_answer_1',
        'round_1_set_1_answer_2',
        'round_1_set_1_answer_3',
        'round_1_set_1_answer_4',
        'round_1_set_1_answer_5',
        'round_1_set_1_answer_6',
        'round_1_set_1_answer_7',
        'round_1_set_1_answer_8',
        'round_1_set_1_answer_9',
        'round_1_set_1_answer_10',
        'round_1_set_1_answer_11',
        'round_1_set_1_answer_12',
        'round_1_set_1_answer_13',
        'round_1_set_1_answer_14',
        'round_1_set_1_answer_15',
        'round_1_set_1_answer_16',
        'round_1_set_1_answer_17',
        'round_1_set_1_answer_18',
        'round_1_set_1_answer_19',
        'round_1_set_1_answer_20',
        'round_1_set_1_answer_21',
        'round_1_set_1_answer_22',
        'round_1_set_1_answer_23',
        'round_1_set_1_answer_24',
        'round_1_set_1_answer_25',
        'round_1_set_2_answer_1',
        'round_1_set_2_answer_2',
        'round_1_set_2_answer_3',
        'round_1_set_2_answer_4',
        'round_1_set_2_answer_5',
        'total_questions',
        'total_correct_answers',
        'total_wrong_answers',
        'general_test_start_time',
        'general_test_end_time',
    ];
}