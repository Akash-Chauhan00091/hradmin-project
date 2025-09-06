<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Qualification; 
use App\Models\Vacancy;
use App\Models\Generalquestionpapaer;

class TestPapersandVacancyDepartmentController extends Controller 
{
    //
    public function testpapersandvacancyDepartment(){
        $test['department'] = Department::count();
        $test['designation'] = Designation::count();
        $test['qualification'] = Qualification::count();
        $test['vacancy'] = Vacancy::count();
        $test['gneralquestionpapaer'] = Generalquestionpapaer::count();
        return view('admin.test-papers-and-vacancy-department.dashboard',$test);
    }
}
