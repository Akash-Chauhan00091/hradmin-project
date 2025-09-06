<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobApplicationRound1;
use App\Models\JobApplicationRound2;
use App\Models\JobApplicationRound3;
use App\Models\User;
use App\Models\jobApplication;
use App\Models\JobApplicationFinalRound;
use App\Models\Interviewerlist;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\HtmlString;

class JobApplicationRound3Controller extends Controller
{
    // 

     public function jobapplicationsRound3final(Request $request){
        // return $request->all();
        $validate = Validator::make($request->all(),[
            'round_3_message_input'=>'required',
            'interview_type'=>'required',
            'interview_date'=>'required',
            'interview_time'=>'required',
            'interviewer_name_id'=>'required',
            'round_3_message_input_for_interviewer'=>'required',
        ]); 
         if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{
            $round3 = new JobApplicationRound3;

            $round3->application_id = $request->application_id;
            $round3->user_id = $request->user_id;
            $round3->round_1_id = $request->round_1_id;
            $round3->round_2_id = $request->round_2_id;
            $round3->is_round_3_pass = 0;
            $round3->is_round_3_completed = 0;

            $round3->round_3_message_input = $request->round_3_message_input;

            $round3->interview_type = $request->interview_type;
            $round3->interview_date = $request->interview_date;
            $round3->interview_time = $request->interview_time;
            $round3->interviewer_name_id = $request->interviewer_name_id;
            $round3->round_3_message_input_for_interviewer = $request->round_3_message_input_for_interviewer;

            $user = User::where('id', $request->user_id)->first();

            Mail::send([], [], function ($message) use ($user, $request) {
                $message->to($user->email)
                        ->subject('Round 3 - Manager Level Interview Scheduled')
                        ->html($request->round_3_message_input); // ✅ HTML content from editor
            });

            $interviewer = Interviewerlist::where('id',$request->interviewer_name_id)->first();

            Mail::send([], [], function ($message2) use ($interviewer, $request) {
                $message2->to($interviewer->email)
                        ->subject('Final Interview Scheduled – Candidate Details & All Previous Round Results')
                        ->html($request->round_3_message_input_for_interviewer); // ✅ HTML content from editor
            });

            $update = $round3->save();

            $job_application = JobApplication::where('id', $request->application_id)->update(['is_round_3_mail_sent' => 1]);
            $round3_status = JobApplicationRound3::where('id', $round3->id)->update(['is_round_3_mail_sent' => 1]);

            if($round3_status){
                return response()->json(['status' => 200, 'message' => "Send Successfully!"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }

        }
    } 

  
  
    public function jobapplicationsFinalconfirmationRound3(Request $request){
        // return $request->all();
        $validate = Validator::make($request->all(),[
            'appearance_and_attitude'=>'required',
            'communication_skills'=>'required',
            'enthusiam_imitativeness'=>'required',
            'job_specific_awareness'=>'required',
            'job_specific_work_experience'=>'required',
            'final_comment'=>'required',
            
            // 'round_3_rating'=>'required',
            // 'final_result'=>'required',
            'final_comment'=>'required',
        ]); 
         if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{
           
            
                $finalround = new JobApplicationFinalRound;
                   
                $finalround->round_3_rating = $request->appearance_and_attitude + $request->communication_skills + $request->enthusiam_imitativeness + $request->job_specific_awareness + $request->job_specific_work_experience ;

                if ($finalround->round_3_rating > 10) {
                    $finalround->final_result = 1;
                }else{
                    $finalround->final_result = 2;
                }

                
                $finalround->application_id = $request->application_id;
                $finalround->user_id = $request->user_id;
                $finalround->round_1_map_id = $request->round_1_map_id;
                $finalround->round_1_total_question = $request->round_1_total_question;
                $finalround->round_1_result = $request->round_1_result;
                $finalround->round_2_map_id = $request->round_2_map_id;
                $finalround->round_2_total_question = $request->round_2_total_question;
                $finalround->round_2_result = $request->round_2_result;
                $finalround->round_3_map_id = $request->round_3_map_id;
                
                $finalround->appearance_and_attitude = $request->appearance_and_attitude;
                $finalround->communication_skills = $request->communication_skills;
                $finalround->enthusiam_imitativeness = $request->enthusiam_imitativeness;
                $finalround->job_specific_awareness = $request->job_specific_awareness;
                $finalround->job_specific_work_experience = $request->job_specific_work_experience;
             

                $finalround->final_comment = $request->final_comment;
                // return $finalround;

                $update = $finalround->save();

            if($finalround->final_result == 1){

                $round3_status = JobApplicationRound3::where('id', $request->round_3_map_id)->update(['is_round_3_completed' => 1, 'is_round_3_pass' => 1]);
                $job_application = JobApplication::where('id', $request->application_id)->update(['all_round_completed' => 1, 'is_candidate_pass' => 1, 'application_status' => 0, 'final_comment' => $request->final_comment]);
            }else {
                $round3_status = JobApplicationRound3::where('id', $request->round_3_map_id)->update(['is_round_3_completed' => 1, 'is_round_3_pass' => 2]);
                $job_application = JobApplication::where('id', $request->application_id)->update(['all_round_completed' => 1, 'is_candidate_pass' => 2, 'final_comment' => $request->final_comment]);
            }


            if($round3_status){
                return response()->json(['status' => 200, 'message' => "Send Updated!"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }

        }

    }

     


}
