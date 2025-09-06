<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    use HasFactory;
    
    protected $fillable = ['jod_code','job_title','department_id','job_role','location','number_of_vacancies','employment_type','minimum_qualification','experience_required','job_description','skills_required','salary_range','application_deadline','status','posting_date','contact_email','vacancy_generated_by_id_hr','tl_user_id','tl_user_name','tl_user_email','is_vacancy_completed'];
} 