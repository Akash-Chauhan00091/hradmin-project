<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    use HasFactory;
    
    protected $fillable = ['designation_name','department_id','job_description','salary_range','office_location','experience','work_scope'];

}