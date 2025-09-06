<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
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
use App\Models\Mailformat;

class UserController extends Controller
{
    //
    public function userLogin(){
        return view('user.login.login');
    }


    public function userLoginSession(Request $request){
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
              $user = DB::table('users')->where(['email' => $request->email])->first();
              
              if($user){
                if($user->profile_status != 1){
                    return response()->json(['status' => 301, 'message' => 'Your account is inactive or blocked. Please contact Support Team for assistance.']);
                }
                $pass = Hash::check($request->password,$user->password);
                if($pass){
                    Session::put(['user_logged_id' => $user->id, 'user_logged_email' => $user->email]);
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
  
 
    public function userDashboard(){
        $user_id = Session::get('user_logged_id');
        $user['user'] = User::where('id',$user_id)->first();
        $user['jobapplicationa'] = jobApplication::where('user_id',$user_id)->count();
        $user['jobapplicationa_data'] = jobApplication::where('user_id',$user_id)->first();
        $user['rejected_jobapplications'] = jobApplication::where(['user_id' => $user_id, 'application_reject' => 1])->count();
        $user['vacancies'] = Vacancy::where('status',1)->count();
        $user['round1mails'] = JobApplicationRound1::where('user_id', $user_id)
            ->where('is_round_1_mail_sent', 1)
            ->where(function($query) {
                $query->where('is_round_1_completed', 0)
                    ->orWhereNull('is_round_1_completed')
                    ->orWhere('is_round_1_completed', '');
            })
            ->get();
        $user['round2mails'] = JobApplicationRound2::where('user_id', $user_id)
            ->where('is_round_2_mail_sent', 1)
            ->where(function($query) {
                $query->where('is_round_2_completed', 0)
                    ->orWhereNull('is_round_2_completed')
                    ->orWhere('is_round_2_completed', '');
            })
            ->get();
        $user['round3mails'] = JobApplicationRound3::where('user_id', $user_id)
            ->where('is_round_3_mail_sent', 1)
            ->where(function($query) {
                $query->where('is_round_3_completed', 0)
                    ->orWhereNull('is_round_3_completed')
                    ->orWhere('is_round_3_completed', '');
            })
            ->get();
        $user['jobapplicationa_final_select'] = jobApplication::where('user_id',$user_id)->where('final_selection',1)->whereNull('is_document_submitted')->get();    
        $user['jobapplicationa_some_documents_pending'] = jobApplication::where('user_id',$user_id)->where('final_selection',1)->where('is_document_submitted',1)->where('is_document_pending',1)->get();  
        $user['userdocument_pf_mail'] = Userdocument::where('uan_account_generate_steps_mail_sent',1)->first();  

        return view('user.dashboard',$user);    
    }

    public function userProfile($id){ 
        $user['user'] = User::where('id',$id)->first();
        return view('user.user-profile',$user);
    }


    public function userProfileUpdate(Request $request, $id){
        // return $request->all();
        $validate = Validator::make($request->all(),[
            'name' => 'required|string|min:3',
            'email' => 'required|email:rfc,dns',
            'phone_number' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'nationality' => 'required',
            'caste_category' => 'required',
            'address' => 'required|string|min:5|max:255',
            'presently_employed' => 'required',
            'total_experience' => 'required',
            'resume_cv' => 'mimes:pdf,doc,docx|max:2048',
            'last_position' => 'required',
            'state' => 'required',
        ], [
            'phone_number.required' => 'Phone number is required.',
            'phone_number.regex' => 'Enter a valid 10-digit Indian mobile number.',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{
            //  return $request->all();

            $user  = User::where('id',$id)->first();

            // file
            

                $user->name = $request->name;
                $user->email = $request->email; 
                $user->phone_number = $request->phone_number;
                $user->father_name = $request->father_name;
                $user->nationality = $request->nationality;
                $user->caste_category = $request->caste_category;
                $user->address = $request->address;
                $user->presently_employed = $request->presently_employed;
                $user->total_experience = $request->total_experience;
                $user->last_position = $request->last_position;
                $user->state = $request->state;

                $user->name_title = $request->name_title;
                $user->first_name = $request->first_name;
                $user->middle_name = $request->middle_name;
                $user->last_name = $request->last_name;
                $user->gender = $request->gender;
                $user->mother_name = $request->mother_name;
                $user->dob = $request->dob;
                $user->personal_email = $request->personal_email;
                $user->personal_contact = $request->personal_contact;
                $user->emergency_contact = $request->emergency_contact;
                $user->religion = $request->religion;
                $user->blood_group = $request->blood_group;
                $user->identification_mark = $request->identification_mark;
                $user->marital_status = $request->marital_status;
                $user->marriage_anniversary = $request->marriage_anniversary;
                $user->permanent_address = $request->permanent_address;
                $user->temporary_address = $request->temporary_address;
                $user->highest_qualification = $request->highest_qualification;
                $user->completed_year = $request->completed_year;
                $user->university_detail = $request->university_detail;
                $user->professional_course = $request->professional_course;

                $user->password_dumy = $request->password;
                $user->password = Hash::make($user->password_dumy);
              
                if ($request->hasFile('resume_cv')) {
                    $file = $request->file('resume_cv');
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('upload/cv/'), $filename);
                    $user->resume_cv = 'upload/cv/' . $filename;
                }


                $userUpdate = $user->update();

                if($userUpdate){
                    return response()->json(['status' => 200, 'message' => "Application Updated"]);
                }else{
                    return response()->json(['status' => 301, 'message' => "Error!"]);
                }

           

        }
    }
 
  
 

    public function jobApplications(){
        $user_id = Session::get('user_logged_id');
        $user['jobapplications'] = jobApplication::with('JobApplicationRound1','JobApplicationRound2','JobApplicationRound3')->where('user_id',$user_id)->latest()->get();
        return view('user.job-applications',$user);
    } 

    public function latestJobvacancies(){
        $user['user_id'] = Session::get('user_logged_id');
        $user['vacancy'] = Vacancy::where('status',1)->latest()->get();
        return view('user.latest-job-vacancies',$user);
    }

    public function getVancancydetails(Request $request){
        // return $request->all();
        $data = DB::table($request->table)->where('id',$request->id)->first();
        if($data){
            return response()->json([
                'status' => 200,
                'data' => $data,
                'message' => "data getting",
            ]);
        }else{
             return response()->json([
                'status' => 301,
                'message' => "data not getting",
            ]);
        }
    }
 
 
 
    public function generalquestionsetpaperForm1(Request $request){
        // $user_id = Session::get('user_logged_id');
        $id = $request->query('id');
        $qid = $request->query('qid');
        $aid = $request->query('aid');
        $uid = $request->query('uid');

        $question['questionpaper'] = Generalquestionpapaer::where('id',$id)->first();
        $question['relatedIDS'] = JobApplicationRound1::where('application_id',$aid)->first();
        $question['application'] = jobApplication::where('id',$aid)->first();
        return view('user.user-test-round.round1',$question);
    }  
 
    public function departmentquestionsetpaperForm1(Request $request){ 
        // $user_id = Session::get('user_logged_id');

        $id = $request->query('id');
        $qid = $request->query('qid');
        $aid = $request->query('aid');
        $uid = $request->query('uid');

        $question['questionpaper'] = Questionpaper::where('id',$id)->first();
        $question['department_data'] = Department::where('id',$question['questionpaper']->department_id)->first();
        $question['relatedIDS'] = JobApplicationRound2::where('application_id',$aid)->first();
        $question['application'] = jobApplication::where('id',$aid)->first();
        return view('user.user-test-round.round2',$question); 
    }
 

    public function jobRejectedapplications(){
        $user_id = Session::get('user_logged_id');
        $user['jobapplications'] = jobApplication::with('JobApplicationRound1','JobApplicationRound2','JobApplicationRound3')->where('user_id',$user_id)->where('application_reject',1)->latest()->get();
        return view('user.job-rejected-applications',$user);
    }

  
    public function userDocumentsDetailsShow($id, $aid){   
      
        $user['user'] = User::with('jobApplication')->where('id',$id)->first();
        $user['document'] = Userdocument::where('user_id',$user['user']->id)->first();

        $user['uan_number_mail_formate'] = Mailformat::where('id',6)->value('message'); 
        $user['uan_mail_formate'] = str_replace('[Candidate Name]', $user['user']->name ?? 'name', $user['uan_number_mail_formate']);
 
        return view('admin.selected-applicant.user-document-details',$user);
    }


















public function userProfileUpdateForVerification(Request $request, $id){
        // return $request->all();
        $validate = Validator::make($request->all(),[
            // 'name' => 'required|string|min:3',
            // 'email' => 'required|email:rfc,dns',
            // 'phone_number' => ['required', 'regex:/^[6-9]\d{9}$/'],
            // 'nationality' => 'required',
            // 'caste_category' => 'required',
            // 'address' => 'required|string|min:5|max:255',
            // 'presently_employed' => 'required',
            // 'total_experience' => 'required',
            // 'resume_cv' => 'mimes:pdf,doc,docx|max:2048',
            // 'last_position' => 'required',
            // 'state' => 'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{
            //  return $request->all();

          $user  = User::where('id', $id)->first();

            if (!$user) {
                return response()->json(['status' => 404, 'message' => "User not found"]);
            }

            // update only if field is present in request
            if ($request->has('name')) $user->name = $request->name;
            if ($request->has('email')) $user->email = $request->email;
            if ($request->has('phone_number')) $user->phone_number = $request->phone_number;
            if ($request->has('father_name')) $user->father_name = $request->father_name;
            if ($request->has('nationality')) $user->nationality = $request->nationality;
            if ($request->has('caste_category')) $user->caste_category = $request->caste_category;
            if ($request->has('address')) $user->address = $request->address;
            if ($request->has('presently_employed')) $user->presently_employed = $request->presently_employed;
            if ($request->has('total_experience')) $user->total_experience = $request->total_experience;
            if ($request->has('last_position')) $user->last_position = $request->last_position;
            if ($request->has('state')) $user->state = $request->state;

            if ($request->has('name_title')) $user->name_title = $request->name_title;
            if ($request->has('first_name')) $user->first_name = $request->first_name;
            if ($request->has('middle_name')) $user->middle_name = $request->middle_name;
            if ($request->has('last_name')) $user->last_name = $request->last_name;
            if ($request->has('gender')) $user->gender = $request->gender;
            if ($request->has('mother_name')) $user->mother_name = $request->mother_name;
            if ($request->has('dob')) $user->dob = $request->dob;
            if ($request->has('personal_email')) $user->personal_email = $request->personal_email;
            if ($request->has('personal_contact')) $user->personal_contact = $request->personal_contact;
            if ($request->has('emergency_contact')) $user->emergency_contact = $request->emergency_contact;
            if ($request->has('religion')) $user->religion = $request->religion;
            if ($request->has('blood_group')) $user->blood_group = $request->blood_group;
            if ($request->has('identification_mark')) $user->identification_mark = $request->identification_mark;
            if ($request->has('marital_status')) $user->marital_status = $request->marital_status;
            if ($request->has('marriage_anniversary')) $user->marriage_anniversary = $request->marriage_anniversary;
            if ($request->has('permanent_address')) $user->permanent_address = $request->permanent_address;
            if ($request->has('temporary_address')) $user->temporary_address = $request->temporary_address;
            if ($request->has('highest_qualification')) $user->highest_qualification = $request->highest_qualification;
            if ($request->has('completed_year')) $user->completed_year = $request->completed_year;
            if ($request->has('university_detail')) $user->university_detail = $request->university_detail;
            if ($request->has('professional_course')) $user->professional_course = $request->professional_course;

            $userUpdate = $user->update();


                if($userUpdate){
                    return response()->json(['status' => 200, 'message' => "Application Updated"]);
                }else{
                    return response()->json(['status' => 301, 'message' => "Error!"]);
                }

           

        }
    }
 



    public function logoutUser(){
        Session::forget(['user_logged_id', 'user_logged_email']);
        return redirect('/user-login');
    }
}