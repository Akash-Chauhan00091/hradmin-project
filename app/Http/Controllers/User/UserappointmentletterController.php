<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Userdocument;
use App\Models\jobApplication;
use App\Models\Vacancy;
use App\Models\Admin;
use App\Models\Designation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class UserappointmentletterController extends Controller
{
    //

    public function Userappointmentlettercreate($id, $aid){
        // return $aid;
        $user['user'] = User::find($id);
        $user['userdocument'] = Userdocument::where('user_id',$id)->first();
        $user['jobapplication'] = jobApplication::find($aid);
        $user['vacancy'] = Vacancy::where('id',$user['jobapplication']->vacancy_id)->first();

        $admin_id = Session::get('admin_logged_id');
        $admin_email = Session::get('admin_email'); 

        $user['hr_data'] = Admin::where(['id' => $admin_id , 'email' => $admin_email])->first();
        $user['job_work_scope'] = Designation::where('id',$user['vacancy']->job_role)->first();
        
        return view('admin.selected-applicant.appointment-letter.create',$user);
    }

} 
