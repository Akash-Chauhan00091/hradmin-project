<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobApplicationRound1;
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

class JobApplicationRound1Controller extends Controller
{
    //
    public function jobapplicationstestpapersRound1(Request $request){
        // return $request->all();
        $validate = Validator::make($request->all(),[
            'general_question_paper' => 'required',
            'round_1_message_input'=>'required',
        ]); 
         if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{ 
            $round1 = new JobApplicationRound1;

            $round1->application_id = $request->application_id;
            $round1->user_id = $request->user_id;
            $round1->general_question_paper = $request->general_question_paper;
            $round1->round_1_message_input = $request->round_1_message_input;

            $user = User::where('id', $request->user_id)->first();

            Mail::send([], [], function ($message) use ($user, $request) { 
                $message->to($user->email)
                        ->subject('Round 1 - HR Level (Instructions & Test Link)')
                        ->html($request->round_1_message_input); // ✅ HTML content from editor
            });

            $update = $round1->save();

            $job_application = JobApplication::where('id', $request->application_id)->update(['is_round_1_mail_sent' => 1]);
            $round1_status = JobApplicationRound1::where('id', $round1->id)->update(['is_round_1_mail_sent' => 1]);

            if($round1_status){
                return response()->json(['status' => 200, 'message' => "Send Successfully!"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }

        }
    }

    
}
