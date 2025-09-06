<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplicationFinalRound extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'user_id',
        'round_1_map_id',
        'round_1_total_question',
        'round_1_result',
        'round_2_map_id',
        'round_2_total_question',
        'round_2_result',
        'round_3_map_id',
        'round_3_rating',
        'final_result',
        'final_comment',
        'appearance_and_attitude',
        'communication_skills',
        'enthusiam_imitativeness',
        'job_specific_awareness',
        'job_specific_work_experience',
    ];

}