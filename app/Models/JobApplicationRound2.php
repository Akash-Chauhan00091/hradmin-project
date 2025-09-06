<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplicationRound2 extends Model
{
    use HasFactory; 

    protected $fillable = ['application_id','user_id','round_2_message_input','is_round_2_mail_sent','is_round_2_pass','department_question_paper','is_round_2_completed','round_1_id'];

}
