<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobApplicationRound2Answer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use App\Models\Questionpaper;
use App\Models\JobApplicationRound2;
use App\Models\jobApplication;
use Illuminate\Support\Str;

class JobApplicationRound2AnswerController extends Controller
{
    //

    
public function departmentquestionRound2Answerssubmit(Request $request)
{
    // return $request->all();
    $validate = Validator::make($request->all(), [
        'user_id' => 'required',
        'department_id' => 'required',
        'vacancy_id' => 'required',
        'application_id' => 'required',
        'department_question_paper_id' => 'required',
        'round_2_answer_1'=>'required',
        'round_2_answer_2'=>'required',
        'round_2_answer_3'=>'required',
        'round_2_answer_4'=>'required',
        'round_2_answer_5'=>'required',
        'round_2_answer_6'=>'required',
        'round_2_answer_7'=>'required',
        'round_2_answer_8'=>'required',
        'round_2_answer_9'=>'required',
        'round_2_answer_10'=>'required',
        'round_2_answer_11'=>'required',
        'round_2_answer_12'=>'required',
        'round_2_answer_13'=>'required',
        'round_2_answer_14'=>'required',
        'round_2_answer_15'=>'required',
        'round_2_answer_16'=>'required',
        'round_2_answer_17'=>'required',
        'round_2_answer_18'=>'required',
        'round_2_answer_19'=>'required',
        'round_2_answer_20'=>'required',
        
    ]);

    if ($validate->fails()) {
        return response()->json([
            "status" => 300,
            "message" => $validate->messages(),
        ]);
    }

    $answer = JobApplicationRound2Answer::create(
        $request->only((new JobApplicationRound2Answer)->getFillable())
    );

    if ($answer) {
        $round_2_answers = JobApplicationRound2Answer::find($answer->id);
        $question_paper = Questionpaper::find($request->department_question_paper_id);

        $total_questions = 0;
        $total_correct_answers = 0;
        $total_wrong_answers = 0;

        foreach ($question_paper->getAttributes() as $key => $correct_answer) {
            // Match only: set_1_question_{n}_ans_final
            if (preg_match('/^question_(\d+)_ans_final$/', $key, $matches)) {
                $q_num = $matches[1];
                $answer_key = 'round_2_answer_' . $q_num;

                if (!empty($correct_answer) && isset($round_2_answers->$answer_key)) {
                    $total_questions++;

                    if (trim(strtolower($correct_answer)) == trim(strtolower($round_2_answers->$answer_key))) {
                        $total_correct_answers++;
                    } else {
                        $total_wrong_answers++;
                    }
                }
            }
        }

        // Save counts
        $round_2_answers->total_questions = $total_questions;
        $round_2_answers->total_correct_answers = $total_correct_answers;
        $round_2_answers->total_wrong_answers = $total_wrong_answers;
        $round_2_answers->department_test_end_time = \Carbon\Carbon::now('Asia/Kolkata')->format('h:i A');
        $round_2_answers->save();

        
        if($total_correct_answers>10){
            $result = 1;
        }else{
            $result = 2; 
        }
        $round_1 = JobApplicationRound2::where('application_id',$request->application_id)->update(['is_round_2_completed' => 1,'is_round_2_pass' => $result]);

         if($result == 2){
             $application = jobApplication::where('id', $request->application_id)->update(['is_candidate_pass' => 2]);
        }

        return response()->json(['status' => 200, 'message' => "Your test paper has been submitted successfully. Our HR team will review your responses and get back to you with the next steps. Thank you for your time and participation."]);
    }

    return response()->json(['status' => 301, 'message' => "Error!"]);
}
}
