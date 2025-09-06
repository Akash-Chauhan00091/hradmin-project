<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Userdocument;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use App\Models\Admin;
use App\Models\jobApplication;
use App\Models\Vacancy;
use App\Models\JobApplicationRound1; 
use App\Models\JobApplicationRound2;
use App\Models\JobApplicationRound3;
use App\Models\Generalquestionpapaer;
use App\Models\Questionpaper;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Director;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\HtmlString;
use App\Models\Interviewerlist;
use App\Models\JobApplicationFinalRound;
use App\Models\Mailformat;

class DirectorController extends Controller
{
    //
    public function directorLogin(){
        return view('director.login.login');
    }


    public function directorLoginSession(Request $request){
        // return $request->all();
        $validate = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{
              $director = DB::table('directors')->where(['email' => $request->email])->first();
              
              if($director){
                if($director->profile_status != 1){
                    return response()->json(['status' => 301, 'message' => 'Your account is inactive or blocked. Please contact Support Team for assistance.']);
                }
                $pass = Hash::check($request->password,$director->password);
                if($pass){
                    Session::put(['director_logged_id' => $director->id, 'director_logged_email' => $director->email]);
                    return response()->json([
                        "status" => 200,
                        "message" => "Login Successfully!",
                    ]);
                }else{
                    return response()->json(['status' => 302, 'message' => 'Password Invalid']);
                }
              }else{
                return response()->json(['status' => 301, 'message' => 'Email ID Invalid']);
              }
        }
    }
  

     public function directorDashboard(){
        $director_id = Session::get('director_logged_id');
        $director['director'] = Director::where('id',$director_id)->first();
      
        return view('director.dashboard',$director);    
    }

    public function directorProfile($id){
        $director['director'] = Director::find($id);
        return view('director.director-profile',$director);
    }

    public function directorProfileUpdate(Request $request, $id){
        // return $id;
        $validate = Validator::make($request->all(),[
            'name'=>'required|min:4',
            'email' => 'required|email',
            'password'=>'required|min:4',
        ]); 
         if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{
            $director = Director::where('id',$id)->first();

            $director->name = $request->name;
            $director->email = $request->email;
            $director->password = Hash::make($request->password);
            $director->check_password = $request->password; 
         
            $update = $director->update();

            if($update){
                return response()->json(['status' => 200, 'message' => "Details Updated!"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }

        }
    }

public function round2Candidatesselected(){
       $round2Selectedcandidates['jobapplication'] = JobApplication::with('JobApplicationRound1', 'JobApplicationRound2', 'JobApplicationRound3')
    ->where('is_round_2_mail_sent', 1) // Round 2 mail sent
    ->where('application_reject', 0)   // Not rejected
    ->whereHas('JobApplicationRound2', function($query) {
        $query->where('is_round_2_pass', 1); // Passed Round 2
    })
    ->where(function ($query) {
        $query->whereHas('JobApplicationRound3', function ($q) {
            $q->where('is_round_3_pass', 0); // Failed Round 3
        })
        ->orWhereDoesntHave('JobApplicationRound3'); // Or hasn't entered Round 3 yet
    })
    ->get();

      return view('director.round-2-selected-candidates',$round2Selectedcandidates);
    }

public function jobapplicationstestPapersallotandstatus($id){  
        $vacancy['generalquestionpapaers'] = Generalquestionpapaer::get();
        $vacancy['interviewerlist'] = Interviewerlist::get();
        $vacancy['jobapplication'] = jobApplication::where('id',$id)->first();
        $vacancy['user'] = User::where('id',$vacancy['jobapplication']->user_id)->first();
        $vacancy['finalroundresult'] = JobApplicationFinalRound::where('application_id',$vacancy['jobapplication']->id)->first();
        // $vacancy['user_name'] =  $vacancy['user']->name; 
        $vacancy['mailformat_1'] = Mailformat::get()[0];
        $vacancy['mailformat_2'] = Mailformat::get()[1];
        $vacancy['mailformat_3'] = Mailformat::get()[2];
        $vacancy['mailformat_4'] = Mailformat::get()[4];

       $vacancy['message'] = str_replace('{{ $user_name }}', $vacancy['user']->name ?? 'Candidate', $vacancy['mailformat_1']->message);
       $vacancy['message'] = str_replace('{{ $email }}', $vacancy['user']->email ?? 'Candidate', $vacancy['message']);
       $vacancy['message'] = str_replace('{{ $password }}', $vacancy['user']->password_dumy ?? 'Candidate', $vacancy['message']);

       $vacancy['department_id'] = Department::where('id',$vacancy['jobapplication']->department_id)->first();
       $vacancy['departmant_question_paper'] = Questionpaper::where('department_id',$vacancy['department_id']->id)->get();
       
       $vacancy['message_1'] = str_replace('{{ $user_name }}', $vacancy['user']->name ?? 'Candidate', $vacancy['mailformat_2']->message);
       $vacancy['message_1'] = str_replace('{{ $email }}', $vacancy['user']->email ?? 'Candidate', $vacancy['message_1']);
       $vacancy['message_1'] = str_replace('{{ $password }}', $vacancy['user']->password_dumy ?? 'Candidate', $vacancy['message_1']);

       
        $id = Session::get('admin_logged_id');
        $admin['login_admin'] = DB::Table('admins')->where('id',$id)->first();

       $vacancy['message_2'] = str_replace('{{ $user_name }}', $vacancy['user']->name ?? 'Candidate', $vacancy['mailformat_3']->message);
       $vacancy['message_2'] = str_replace('{{ $hr_name}}', $admin['login_admin']->name ?? 'Hr', $vacancy['message_2']);
       $vacancy['message_interviewer_4'] = str_replace('{{ $candidate_name }}', $vacancy['user']->name ?? 'Candidate', $vacancy['mailformat_4']->message);
       $vacancy['message_interviewer_4'] = str_replace('{{ $job_title }}', $vacancy['jobapplication']->position_applied ?? 'Position', $vacancy['message_interviewer_4']);
       $vacancy['message_interviewer_4'] = str_replace('{{ $hr_name }}', $admin['login_admin']->name ?? 'Hr', $vacancy['message_interviewer_4']);

        return view('director.job-applications-test-papers-allot-and-status',$vacancy);
    } 














    public function hrList(){
        $admin['hrlist'] = Admin::get();        
        return view('director.hr-list',$admin);
    }

    public function hrAccesstodirectorID($id){
        $admin = Admin::where('id',$id)->first();
        Session::put('admin_email', $admin->email);
        Session::put('admin_logged_id', $admin->id);
        return redirect('/admin/dashboard');
    }


     public function logoutdirector(){
        Session::forget(['director_logged_id', 'director_logged_email']);
        return redirect('/user-login');
    }

}
 