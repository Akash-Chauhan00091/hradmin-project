<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vacancy; 
use App\Models\User;
use App\Models\jobApplication;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Mailformat;
use App\Models\Generalquestionpapaer;
use App\Models\Questionpaper;
use App\Models\Admin;
use App\Models\Interviewerlist;
use App\Models\JobApplicationFinalRound;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\HtmlString;

class JobApplicationController extends Controller
{ 
    //

    public function jobApplications(){
        $vacancy['vacancy'] = Vacancy::where('status',1)->get(); 
        $vacancy['jobapplication'] = jobApplication::with('JobApplicationRound1','JobApplicationRound2','JobApplicationRound3')->where('application_status', 1)->where('application_reject',0)->latest()->get(); 
    return view('admin.job-applications.list',$vacancy); 
    } 

    public function jobapplicationscreateUrl($did, $hrid){
        $user_id = Session::get('user_logged_id');
        $vacancy['user_login'] = User::where('id',$user_id)->first();
        $vacancy['vacancy'] = Vacancy::where('jod_code',$did)->first();
        $vacancy['department'] = Department::where('id',$vacancy['vacancy']->department_id)->first();
        $vacancy['hr_data'] = Admin::where('unique_id',$hrid)->first();
        $vacancy['designation_id'] = Designation::where('id',$vacancy['vacancy']->job_role)->first();
        return view('admin.job-applications.create',$vacancy);
    }

    public function submitjobApplication(Request $request){ 
        // return $request->all(); 
        $validate = Validator::make($request->all(),[
            'candidate_name' => 'required|string|min:3',
            'email' => 'required|email:rfc,dns',
            'phone_number' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'nationality' => 'required',
            'caste_category' => 'required',
            'address' => 'required|string|min:5|max:255',
            'position_applied' => 'required',
            'presently_employed' => 'required',
            'total_experience' => 'required',
            // 'resume_cv' => 'required|mimes:pdf,doc,docx|max:2048',
            'last_position' => 'required',
            'state' => 'required',
            // 'hr_id' => 'required',
            'designation_id' => 'required',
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

            $user  = User::where('email',$request->email)->first();


            if($user){
                 // file
                if ($request->hasFile('resume_cv')) {
                    $file = $request->file('resume_cv');

                   $originalBaseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $originalExtension = $file->getClientOriginalExtension();

                    $cleanName = Str::slug($request->candidate_name);
                    $formattedDate = Carbon::now()->format('d-M-Y');  // Output: 18-Jul-2025

                    $filename =  $formattedDate . '_' . $user->id . '_' . $cleanName . '.' . $originalExtension;

                    $file->move(public_path('upload/cv/'), $filename);
                    $user->resume_cv = 'upload/cv/' . $filename;
                }

                
            }else{

                $user = new User;

                $user->name = $request->candidate_name;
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
                $user->profile_status = 1;

                $user->password_dumy = substr($request->candidate_name, 0, 4) . '12345';
                $user->password = Hash::make($user->password_dumy);
              
                $userSave = $user->save();

                 Mail::raw("Dear {$user->name},\n\nWelcome to our platform!\n\nHere are your login credentials:\nEmail: {$user->email}\nPassword: {$user->password_dumy}\n\nPlease keep these details safe and do not share them with anyone.\n\nBest regards,\nTeam Aleph INDIA", function($message) use ($user) {
                    $message->to($user->email)->subject('Welcome - Your Login Credentials');
                });


                 if ($request->hasFile('resume_cv')) {
                    $file = $request->file('resume_cv');

                   $originalBaseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $originalExtension = $file->getClientOriginalExtension();

                    $cleanName = Str::slug($request->candidate_name);
                    $formattedDate = Carbon::now()->format('d-M-Y');  // Output: 18-Jul-2025

                    $filename =  $formattedDate . '_' . $user->id . '_' . $cleanName . '.' . $originalExtension;

                    $file->move(public_path('upload/cv/'), $filename);
                    $user->resume_cv = 'upload/cv/' . $filename;
                    $user->update();
                }

            }


            $jobapplication = new jobApplication;
            
            // Assign to the jobApplication model
            $jobapplication->candidate_name = $request->candidate_name;
            $jobapplication->email = $request->email;
            $jobapplication->phone_number = $request->phone_number;
            $jobapplication->father_name = $request->father_name;
            $jobapplication->nationality = $request->nationality;
            $jobapplication->caste_category = $request->caste_category;
            $jobapplication->address = $request->address;
            $jobapplication->position_applied = $request->position_applied;
            $jobapplication->source_of_vacancy = $request->source_of_vacancy;
            $jobapplication->presently_employed = $request->presently_employed; 
            $jobapplication->total_experience = $request->total_experience;
            $jobapplication->last_position = $request->last_position;
            $jobapplication->state = $request->state;
            $jobapplication->application_status = 1; 
            $jobapplication->resume_cv = $user->resume_cv;
            $jobapplication->hr_id = $request->hr_id;
            $jobapplication->designation_id = $request->designation_id;

            $jobapplication->user_id = $user->id;
            $jobapplication->department_id = $request->department_id;
            $jobapplication->vacancy_id = $request->vacancy_id;
            $jobapplication->is_round_1_mail_sent = 0;
            $jobapplication->hr_confirm_round = 0;
            $jobapplication->application_reject = 0;
 
            $save = $jobapplication->save();

            if($save){
                return response()->json(['status' => 200, 'message' => "Application Submitted"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }

        } 
    }



    public function jobapplicationsHrConfirmationRound(Request $request){
        // return $request->all();
         $tableExists = Schema::hasTable($request->table);
        if (!$tableExists) {
            return response()->json(['status' => 300, 'message' => "Table not found!"]);
        }
        $tableRow = DB::table($request->table)->where('id', $request->id)->first();
        if (!$tableRow) {
            return response()->json(['status' => 404, 'message' => "Row not found!"]);
        }
        $newStatus = $tableRow->hr_confirm_round == 1 ? 0 : 1;
        DB::table($request->table)->where('id', $request->id)->update(['hr_confirm_round' => $newStatus]);
        return response()->json(['status' => 200, 'message' => "HR Confirmation Round Confirmed", 'new_status' => $newStatus]);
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
       $vacancy['designation_id'] = Designation::where('id',$vacancy['jobapplication']->designation_id)->first();
       $vacancy['departmant_question_paper'] = Questionpaper::where('department_id',$vacancy['department_id']->id)->where('designation_id',$vacancy['designation_id']->id)->get();
       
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

        return view('admin.job-applications.job-applications-test-papers-allot-and-status',$vacancy);
    } 

    public function jobapplicationstestpapersGeneralquestionpaperchange(Request $request){
        // return $request->all(); 
        $generalquestion = Generalquestionpapaer::where('id',$request->id)->first();
        // $url = url('/user/general-question-set-' . $generalquestion->id . '-' . $generalquestion->general_question_paper_code);
        
        $vacancy['jobapplication'] = jobApplication::where('id',$request->application_id)->first();
        $vacancy['user'] = User::where('id',$vacancy['jobapplication']->user_id)->first(); 

        $url = url('/user/general-question-set?id=' . $generalquestion->id . '&qid=' . $generalquestion->general_question_paper_code .'&aid='. $request->application_id .'&uid='. $vacancy['user']->id);

        // $vacancy['user_name'] =  $vacancy['user']->name;
        $vacancy['mailformat_1'] = Mailformat::get()[0]; 
        $vacancy['mailformat_2'] = Mailformat::get()[1];
        $vacancy['mailformat_3'] = Mailformat::get()[2]; 

        $vacancy['message'] = $vacancy['mailformat_1']->message;
        $vacancy['message'] = str_replace('{{ $user_name }}', $vacancy['user']->name ?? 'name', $vacancy['message']);
        $vacancy['message'] = str_replace('{{ $email }}', $vacancy['user']->email ?? 'email', $vacancy['message']);
        $vacancy['message'] = str_replace('{{ $password }}', $vacancy['user']->password_dumy ?? 'password', $vacancy['message']);
        $vacancy['message'] = str_replace('{{ $generalpaperlink }}', $url ?? 'url', $vacancy['message']);



        if($url){
            return response()->json([
                "status" => 200,
                "message" => "working",
                "data" => $vacancy,
            ]);
        }else{
             return response()->json([
                "status" => 300,
                "message" => "Not Work",
            ]);
        }
        
    }

    public function jobapplicationstestpapersDepartmentquestionpaperchange(Request $request){
        // return $request->all(); 
        $questionpaper = Questionpaper::where('id',$request->id)->first();
        // $url = url('/user/department-question-set-' . $questionpaper->id . '-' . $questionpaper->question_paper_code);
        
        $vacancy['jobapplication'] = jobApplication::where('id',$request->application_id)->first();
        $vacancy['user'] = User::where('id',$vacancy['jobapplication']->user_id)->first();
        
        $url = url('/user/department-question-set?id=' . $questionpaper->id . '&qid=' . $questionpaper->question_paper_code .'&aid='. $request->application_id .'&uid='. $vacancy['user']->id);

        // $vacancy['user_name'] =  $vacancy['user']->name;
        $vacancy['mailformat_1'] = Mailformat::get()[0]; 
        $vacancy['mailformat_2'] = Mailformat::get()[1];
        $vacancy['mailformat_3'] = Mailformat::get()[2]; 

        $vacancy['message_1'] = $vacancy['mailformat_2']->message;
        $vacancy['message_1'] = str_replace('{{ $user_name }}', $vacancy['user']->name ?? 'name', $vacancy['message_1']);
        $vacancy['message_1'] = str_replace('{{ $email }}', $vacancy['user']->email ?? 'email', $vacancy['message_1']);
        $vacancy['message_1'] = str_replace('{{ $password }}', $vacancy['user']->password_dumy ?? 'password', $vacancy['message_1']);
        $vacancy['message_1'] = str_replace('{{ $departmentpaperlink }}', $url ?? 'url', $vacancy['message_1']);



        if($url){
            return response()->json([
                "status" => 200,
                "message" => "working",
                "data" => $vacancy,
            ]);
        }else{
             return response()->json([
                "status" => 300,
                "message" => "Not Work",
            ]);
        }
        
    }
 


 public function jobapplicationsRejectapplication(Request $request)
 {
    $application = jobApplication::where('id', $request->id)->first();

    $application->application_reject = 1;
    $application->application_status = 0;
    $application->reject_level = $request->level;   
    $application->is_candidate_pass = 2;

    $user = User::where('id', $application->user_id)->first();

    // Determine rejection stage message
    $rejectionStage = match ((int)$request->level) {
        0 => "after the HR screening round.",
        1 => "after the first round of evaluation.",
        2 => "after the second round of evaluation.",
        default => "in the Final Round.",
    };

    // Compose message
    $messageBody = "Dear {$user->name},

    Thank you for your interest in joining Aleph INDIA and for taking the time to apply.

    We regret to inform you that your application has not been selected for further consideration {$rejectionStage}
    This decision was made after careful evaluation of your profile in relation to our current requirements.

    We appreciate your effort and encourage you to apply for future opportunities with us that align with your skills.

    Best regards,  
    Team Aleph INDIA";

        // Save the message in the database
        $application->application_reject_message = $messageBody;

        // Send email
        Mail::raw($messageBody, function ($message) use ($user) {
            $message->to($user->email)->subject('Application Update - Aleph INDIA');
        });

        // Save updates
        $status = $application->save();

        return response()->json([
            'status' => 200,
            'message' => "Application Rejected",
            'new_status' => $status
        ]);
    }






















    public function hrroundCandidatesselected(){
       $hrselectedCandidates['jobapplication'] = JobApplication::with('JobApplicationRound1', 'JobApplicationRound2', 'JobApplicationRound3')
    ->where('hr_confirm_round', 1)
    ->where('application_reject', 0)
    ->where(function ($query) {
        $query->whereHas('JobApplicationRound1', function ($q) {
            $q->where(function ($subQ) {
                $subQ->whereNull('is_round_1_pass')
                     ->orWhere('is_round_1_pass', 0);
            });
        })
        ->orWhereDoesntHave('JobApplicationRound1'); 
    })
    ->get();

      return view('admin.job-applications.hr-round-selected-candidates',$hrselectedCandidates);
    }

    public function round1Candidatesselected(){
       $round1Selectedcandidates['jobapplication'] = JobApplication::with('JobApplicationRound1', 'JobApplicationRound2', 'JobApplicationRound3')
    ->where('is_round_1_mail_sent', 1)->where('application_reject', 0)
    ->whereHas('JobApplicationRound1', function ($query) {
        $query->where('is_round_1_pass', 1);
    })
    ->where(function ($query) {
        $query->whereHas('JobApplicationRound2', function ($q) {
            $q->where('is_round_2_pass', 0);
        })
        ->orWhereDoesntHave('JobApplicationRound2'); // Include if Round 2 is not started
    })
    ->get();

      return view('admin.job-applications.round-1-selected-candidates',$round1Selectedcandidates);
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

      return view('admin.job-applications.round-2-selected-candidates',$round2Selectedcandidates);
    }



    public function jobapplictionRejectedcandidates(){
        $rejectcandidates['jobapplication'] = JobApplication::with('JobApplicationRound1', 'JobApplicationRound2', 'JobApplicationRound3')
                                        ->where(['is_candidate_pass' => 2])
                                        ->get();
                                
      return view('admin.job-applications.job-appliction-rejected-candidates',$rejectcandidates);        
    }
    
  
    public function jobapplicationsFinalcandidateselect(Request $request) 
    {
        // Fetch Job Application
        $jobApplication = jobApplication::where('id', $request->id)->first();
        if (!$jobApplication) {
            return response()->json(['status' => 404, 'message' => "Job Application not found"]);
        }

        // Fetch Round 1 Mapping
        $round1 = DB::table('job_application_round1s')->where('application_id', $jobApplication->id)->first();
        if (!$round1) {
            return response()->json(['status' => 404, 'message' => "Round 1 data not found"]);
        }

        // Get related data
        $user = User::where('id', $round1->user_id)->first();
        $vacancy = Vacancy::where('id', $jobApplication->vacancy_id)->first();
        $admin = Admin::where('id', Session::get('admin_logged_id'))->first();

        // Get mail template
        $messageTemplate = Mailformat::get()[3]->message ?? '';

        // Replace placeholders
        $message = str_replace('{{ user_name }}', $user->name ?? 'Candidate', $messageTemplate);
        $message = str_replace('{{ job_position }}', $vacancy->job_title ?? 'Position', $message);
        $message = str_replace('{{ hr_name }}', $admin->name ?? 'HR', $message);
 
        // Update final selection
        $jobApplication->final_selection = 1;
        $jobApplication->final_mail_message = $message;
        $jobApplication->update();

        // $vacancy_data = Vacancy::where('id', $jobApplication->vacancy_id)->decrement('number_of_vacancies', 1);

        $vacancy = Vacancy::find($jobApplication->vacancy_id);

        if ($vacancy) {
            // Decrement vacancies
            $vacancy->decrement('number_of_vacancies', 1);

            // Refresh the model after decrement
            $vacancy->refresh();

            // If vacancies are 0, mark as completed
            if ($vacancy->number_of_vacancies <= 0) {
                $vacancy->is_vacancy_completed = 1;
                $vacancy->status = 0;
                $vacancy->save();
            }
        }


        Mail::html($message, function ($mailMessage) use ($user) {
            $mailMessage->to($user->email)->subject('Final Selection Confirmation - Aleph INDIA');
        });


        return response()->json(['status' => 200, 'message' => "Final Selection Confirmed and Mail Sent"]);
    }

 
}