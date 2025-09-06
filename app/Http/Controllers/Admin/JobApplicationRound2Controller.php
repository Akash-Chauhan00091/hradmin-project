<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobApplicationRound1;
use App\Models\JobApplicationRound2;
use App\Models\User;
use App\Models\jobApplication;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\HtmlString;

class JobApplicationRound2Controller extends Controller
{
    // 
    //
    public function jobapplicationstestpapersRound2(Request $request){
        // return $request->all();
        $validate = Validator::make($request->all(),[
            'department_question_paper' => 'required',
            'round_2_message_input'=>'required',
        ]); 
         if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{
            $round2 = new JobApplicationRound2;

            $round2->application_id = $request->application_id;
            $round2->user_id = $request->user_id;
            $round2->department_question_paper = $request->department_question_paper;
            $round2->round_1_id = $request->round_1_id;
            $round2->round_2_message_input = $request->round_2_message_input;
            $round2->is_round_2_pass = 0;
            $round2->is_round_2_completed = 0;

            $user = User::where('id', $request->user_id)->first();

            Mail::send([], [], function ($message) use ($user, $request) {
                $message->to($user->email)
                        ->subject('Round 2 - Department Level (MCQ Questions)')
                        ->html($request->round_2_message_input); // ✅ HTML content from editor
            });

            $update = $round2->save();

            $job_application = JobApplication::where('id', $request->application_id)->update(['is_round_2_mail_sent' => 1]);
            $round2_status = JobApplicationRound2::where('id', $round2->id)->update(['is_round_2_mail_sent' => 1]);

            if($round2_status){
                return response()->json(['status' => 200, 'message' => "Send Successfully!"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }

        }
    }
}
