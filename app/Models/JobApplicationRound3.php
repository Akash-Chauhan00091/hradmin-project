<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplicationRound3 extends Model
{
    use HasFactory; 

     protected $fillable = [
        'application_id',
        'user_id',
        'round_3_message_input',
        'is_round_3_mail_sent',
        'is_round_3_pass',
        'is_round_3_completed',
        'round_1_id',
        'round_2_id',
        'interview_type',
        'interview_date',
        'interview_time',
        'interviewer_name_id',
        'round_3_message_input_for_interviewer',
    ];
}
