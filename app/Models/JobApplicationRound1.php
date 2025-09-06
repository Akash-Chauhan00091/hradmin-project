<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplicationRound1 extends Model
{ 
    use HasFactory;

    protected $fillable = ['application_id','user_id','round_1_message_input','is_round_1_mail_sent','is_round_1_pass','general_question_paper','is_round_1_completed'];
}
