<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\JobApplicationFinalRound;
use App\Models\JobApplicationRound1;
use App\Models\JobApplicationRound2;
use App\Models\JobApplicationRound3;

class jobApplication extends Model
{
    use HasFactory; 

    protected $fillable = ['candidate_name','email','phone_number','father_name','nationality','caste_category','address','position_applied','source_of_vacancy','presently_employed','total_experience','resume_cv','last_position','application_status','user_id','department_id','vacancy_id','is_round_1_mail_sent','hr_confirm_round','is_round_2_mail_sent','is_round_3_mail_sent','is_candidate_pass','all_round_completed','application_reject','reject_level','state','application_reject_message','final_comment','final_selection','final_mail_message','is_document_submitted','is_document_pending','is_document_pending_message','document_verification_completed','hr_id','designation_id'];

 
    public function JobApplicationRound1(){
        return $this->hasOne(JobApplicationRound1::class, 'application_id');
    } 
 
    public function JobApplicationRound2(){
        return $this->hasOne(JobApplicationRound2::class, 'application_id');
    }

    public function JobApplicationRound3(){
        return $this->hasOne(JobApplicationRound3::class, 'application_id');
    }



    public function finalRoundResult()
    {
        return $this->hasOne(JobApplicationFinalRound::class, 'application_id');
    }



}