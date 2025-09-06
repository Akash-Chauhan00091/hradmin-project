@extends('user.user-test-round.test-layout')

@section('content')

<style>
     ul.d-flex.align-items-center.gap-2 {
            gap: 4rem !important;
        }
        .warning_text{
            font-size: 0.9rem !important;
            color: red;
        }
</style>

@php 
$validate_user_id = Session::get('user_logged_id');
$user_email = Session::get('user_logged_email');

$r1id = request()->query('id'); 
$r1qid = request()->query('qid'); 
$r1aid = request()->query('aid'); 
$r1uid = request()->query('uid'); 

if ($validate_user_id == $r1uid) {
    $validate_application = DB::table('job_application_round1s')->where('user_id', $validate_user_id)->first();
    if($validate_application->application_id == $r1aid){
        if($validate_application->general_question_paper == $r1id){
            $val_question_paper = DB::table('generalquestionpapaers')->where('id', $r1id)->first();
            
            if($val_question_paper->general_question_paper_code == $r1qid){

            }else{  
                echo "<script>alert('User not allowed'); window.location.href = '/unauthorized';</script>";
                exit;
            }
        }else{
        echo "<script>alert('User not allowed'); window.location.href = '/unauthorized';</script>";
        exit;
        }
    }else{
    echo "<script>alert('User not allowed'); window.location.href = '/unauthorized';</script>";
    exit;
    }
} else {
    echo "<script>alert('User not allowed'); window.location.href = '/unauthorized';</script>";
    exit;
}


@endphp 

    <div class="col-lg-12">
        <div class="card h-100">
            <div class="card-body p-24">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-5">
                    <a href="javascript::void(0)" class="sidebar-logo">
                        <img src="{{ asset('assets/images/logo.webp') }}" alt="site logo" class="light-logo">
                    </a>
                    <ul class="d-flex align-items-center gap-2">
                        <li class="round1_main_title">
                            <h5>GENERAL QUESTION PAPER ({{ $questionpaper->general_question_paper_code ?? '' }})</h5>
                        </li>
                        <li></li>
                        <li class="fw-medium">
                            @php
                                use Carbon\Carbon;
                                $today = Carbon::now('Asia/Kolkata')->format('d M Y, h:i A'); // e.g., 01 Aug 2025, 02:35 PM
                            @endphp

                            <a href="javascript:void(0)" class="d-flex align-items-center gap-1 hover-text-primary">
                                <i class="fa fa-calendar" aria-hidden="true"></i>
                                Date & Time – {{ $today }}
                            </a>

                             <!-- Countdown Display -->
                            <div style="font-size: 18px; font-weight: bold;">
                                Time Remaining: <span id="countdown-timer">05:00</span>
                            </div>

                        </li>
                       


                    </ul>
                     
                </div>


               

                <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel"
                    aria-labelledby="pills-edit-profile-tab" tabindex="0">
                    <!-- Upload Image End -->
                    <form action="{{ url('/user/general-question-round-1-answers-submit') }}" method="POST" id="submitRound1form">
                        @csrf()  
                        <!-- @method('PUT') --> 
                        <input name="general_test_start_time" type="hidden" value="{{ \Carbon\Carbon::now('Asia/Kolkata')->format('h:i A') }}">
                        <input name="user_id" type="hidden" class="form-control radius-8" id="Name" value="{{ $relatedIDS->user_id ?? '' }}">
                        <input name="department_id" type="hidden" class="form-control radius-8" id="Name" value="{{ $application->department_id ?? '' }}">
                        <input name="vacancy_id" type="hidden" class="form-control radius-8" id="Name" value="{{ $application->vacancy_id ?? '' }}">
                        <input name="application_id" type="hidden" class="form-control radius-8" id="Name" value="{{ $application->id ?? '' }}">
                        <input name="general_question_paper_id" type="hidden" class="form-control radius-8" id="Name" value="{{ $questionpaper->id ?? '' }}">
                        <div class="row">
                            
                            <div id="mcqPart">

                                 <h6 class="fw-semibold mb-0 ">Question Paper - General Knowledge/Aptitude</h6>
                <p class="fw-semibold mb-0 text-black">Part 1 [Multiple Choice Questions]</p>
                <ul class="ul_round1_instructions_section mb-3">
                    <li class="ul_round1_instructions_section">. All Questions are compulsory, Tick the correct answer.</li>
                    <li class="ul_round1_instructions_section">. Questions related to Aptitude, Reasoning, Skills & General
                        Knowledge.</li>
                    <li class="ul_round1_instructions_section">. Time: 15 Minutes</li>
                </ul>
                <hr> <br>

                                @if ($questionpaper->set_1_question_1)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q1.
                                            {{ $questionpaper->set_1_question_1 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_1"
                                                    id="{{ $questionpaper->set_1_question_1_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_1_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_1_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_1_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_1"
                                                    id="{{ $questionpaper->set_1_question_1_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_1_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_1_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_1_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_1"
                                                    id="{{ $questionpaper->set_1_question_1_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_1_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_1_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_1_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_1"
                                                    id="{{ $questionpaper->set_1_question_1_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_1_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_1_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_1_ans_4 ?? '' }}</label>
                                            </div>
                                            
                                                <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_1"
                                                    id="none" checked
                                                    value="none">                                          
                                           

                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_1_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_2)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q2.
                                            {{ $questionpaper->set_1_question_2 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_2"
                                                    id="{{ $questionpaper->set_1_question_2_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_2_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_2_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_2_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_2"
                                                    id="{{ $questionpaper->set_1_question_2_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_2_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_2_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_2_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_2"
                                                    id="{{ $questionpaper->set_1_question_2_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_2_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_2_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_2_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_2"
                                                    id="{{ $questionpaper->set_1_question_2_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_2_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_2_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_2_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_2"
                                                    id="none" checked
                                                    value="none">                                          
                                           

                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_2_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_3)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q3.
                                            {{ $questionpaper->set_1_question_3 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_3"
                                                    id="{{ $questionpaper->set_1_question_3_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_3_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_3_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_3_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_3"
                                                    id="{{ $questionpaper->set_1_question_3_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_3_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_3_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_3_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_3"
                                                    id="{{ $questionpaper->set_1_question_3_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_3_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_3_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_3_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_3"
                                                    id="{{ $questionpaper->set_1_question_3_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_3_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_3_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_3_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_3"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_3_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_4)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q4.
                                            {{ $questionpaper->set_1_question_4 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3"> 
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_4"
                                                    id="{{ $questionpaper->set_1_question_4_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_4_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_4_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_4_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_4"
                                                    id="{{ $questionpaper->set_1_question_4_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_4_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_4_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_4_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_4"
                                                    id="{{ $questionpaper->set_1_question_4_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_4_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_4_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_4_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_4"
                                                    id="{{ $questionpaper->set_1_question_4_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_4_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_4_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_4_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_4"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_4_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_5)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q5.
                                            {{ $questionpaper->set_1_question_5 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_5"
                                                    id="{{ $questionpaper->set_1_question_5_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_5_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_5_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_5_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_5"
                                                    id="{{ $questionpaper->set_1_question_5_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_5_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_5_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_5_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_5"
                                                    id="{{ $questionpaper->set_1_question_5_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_5_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_5_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_5_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_5"
                                                    id="{{ $questionpaper->set_1_question_5_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_5_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_5_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_5_ans_4 ?? '' }}</label>
                                            </div>

                                            
                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_5"
                                                    id="none" checked
                                                    value="none">    

                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_5_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_6)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q6.
                                            {{ $questionpaper->set_1_question_6 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_6"
                                                    id="{{ $questionpaper->set_1_question_6_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_6_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_6_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_6_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_6"
                                                    id="{{ $questionpaper->set_1_question_6_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_6_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_6_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_6_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_6"
                                                    id="{{ $questionpaper->set_1_question_6_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_6_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_6_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_6_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_6"
                                                    id="{{ $questionpaper->set_1_question_6_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_6_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_6_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_6_ans_4 ?? '' }}</label>
                                            </div>

                                            
                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_6"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_6_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_7)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q7.
                                            {{ $questionpaper->set_1_question_7 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_7"
                                                    id="{{ $questionpaper->set_1_question_7_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_7_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_7_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_7_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_7"
                                                    id="{{ $questionpaper->set_1_question_7_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_7_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_7_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_7_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_7"
                                                    id="{{ $questionpaper->set_1_question_7_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_7_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_7_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_7_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_7"
                                                    id="{{ $questionpaper->set_1_question_7_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_7_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_7_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_7_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_7"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_7_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_8)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q8.
                                            {{ $questionpaper->set_1_question_8 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_8"
                                                    id="{{ $questionpaper->set_1_question_8_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_8_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_8_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_8_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_8"
                                                    id="{{ $questionpaper->set_1_question_8_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_8_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_8_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_8_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_8"
                                                    id="{{ $questionpaper->set_1_question_8_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_8_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_8_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_8_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_8"
                                                    id="{{ $questionpaper->set_1_question_8_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_8_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_8_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_8_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_8"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_8_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_9)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q9.
                                            {{ $questionpaper->set_1_question_9 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_9"
                                                    id="{{ $questionpaper->set_1_question_9_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_9_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_9_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_9_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_9"
                                                    id="{{ $questionpaper->set_1_question_9_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_9_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_9_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_9_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_9"
                                                    id="{{ $questionpaper->set_1_question_9_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_9_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_9_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_9_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_9"
                                                    id="{{ $questionpaper->set_1_question_9_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_9_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_9_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_9_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_9"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_9_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_10)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q10.
                                            {{ $questionpaper->set_1_question_10 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_10"
                                                    id="{{ $questionpaper->set_1_question_10_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_10_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_10_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_10_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_10"
                                                    id="{{ $questionpaper->set_1_question_10_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_10_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_10_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_10_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_10"
                                                    id="{{ $questionpaper->set_1_question_10_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_10_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_10_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_10_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_10"
                                                    id="{{ $questionpaper->set_1_question_10_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_10_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_10_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_10_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_10"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_10_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_11)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q11.
                                            {{ $questionpaper->set_1_question_11 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_11"
                                                    id="{{ $questionpaper->set_1_question_11_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_11_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_11_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_11_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_11"
                                                    id="{{ $questionpaper->set_1_question_11_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_11_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_11_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_11_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_11"
                                                    id="{{ $questionpaper->set_1_question_11_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_11_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_11_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_11_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_11"
                                                    id="{{ $questionpaper->set_1_question_11_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_11_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_11_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_11_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_11"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_11_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_12)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q12.
                                            {{ $questionpaper->set_1_question_12 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_12"
                                                    id="{{ $questionpaper->set_1_question_12_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_12_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_12_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_12_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_12"
                                                    id="{{ $questionpaper->set_1_question_12_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_12_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_12_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_12_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_12"
                                                    id="{{ $questionpaper->set_1_question_12_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_12_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_12_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_12_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_12"
                                                    id="{{ $questionpaper->set_1_question_12_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_12_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_12_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_12_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_12"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_12_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_13)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q13.
                                            {{ $questionpaper->set_1_question_13 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_13"
                                                    id="{{ $questionpaper->set_1_question_13_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_13_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_13_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_13_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_13"
                                                    id="{{ $questionpaper->set_1_question_13_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_13_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_13_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_13_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_13"
                                                    id="{{ $questionpaper->set_1_question_13_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_13_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_13_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_13_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_13"
                                                    id="{{ $questionpaper->set_1_question_13_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_13_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_13_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_13_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_13"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_13_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_14)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q14.
                                            {{ $questionpaper->set_1_question_14 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_14"
                                                    id="{{ $questionpaper->set_1_question_14_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_14_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_14_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_14_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_14"
                                                    id="{{ $questionpaper->set_1_question_14_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_14_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_14_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_14_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_14"
                                                    id="{{ $questionpaper->set_1_question_14_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_14_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_14_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_14_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_14"
                                                    id="{{ $questionpaper->set_1_question_14_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_14_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_14_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_14_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_14"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_14_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_15)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q15.
                                            {{ $questionpaper->set_1_question_15 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_15"
                                                    id="{{ $questionpaper->set_1_question_15_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_15_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_15_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_15_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_15"
                                                    id="{{ $questionpaper->set_1_question_15_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_15_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_15_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_15_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_15"
                                                    id="{{ $questionpaper->set_1_question_15_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_15_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_15_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_15_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_15"
                                                    id="{{ $questionpaper->set_1_question_15_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_15_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_15_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_15_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_15"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_15_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_16)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q16.
                                            {{ $questionpaper->set_1_question_16 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_16"
                                                    id="{{ $questionpaper->set_1_question_16_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_16_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_16_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_16_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_16"
                                                    id="{{ $questionpaper->set_1_question_16_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_16_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_16_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_16_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_16"
                                                    id="{{ $questionpaper->set_1_question_16_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_16_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_16_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_16_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_16"
                                                    id="{{ $questionpaper->set_1_question_16_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_16_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_16_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_16_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_16"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_16_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_17)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q17.
                                            {{ $questionpaper->set_1_question_17 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_17"
                                                    id="{{ $questionpaper->set_1_question_17_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_17_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_17_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_17_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_17"
                                                    id="{{ $questionpaper->set_1_question_17_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_17_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_17_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_17_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_17"
                                                    id="{{ $questionpaper->set_1_question_17_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_17_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_17_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_17_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_17"
                                                    id="{{ $questionpaper->set_1_question_17_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_17_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_17_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_17_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_17"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_17_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_18)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q18.
                                            {{ $questionpaper->set_1_question_18 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_18"
                                                    id="{{ $questionpaper->set_1_question_18_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_18_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_18_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_18_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_18"
                                                    id="{{ $questionpaper->set_1_question_18_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_18_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_18_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_18_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_18"
                                                    id="{{ $questionpaper->set_1_question_18_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_18_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_18_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_18_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_18"
                                                    id="{{ $questionpaper->set_1_question_18_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_18_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_18_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_18_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_18"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_18_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_19)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q19.
                                            {{ $questionpaper->set_1_question_19 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_19"
                                                    id="{{ $questionpaper->set_1_question_19_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_19_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_19_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_19_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_19"
                                                    id="{{ $questionpaper->set_1_question_19_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_19_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_19_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_19_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_19"
                                                    id="{{ $questionpaper->set_1_question_19_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_19_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_19_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_19_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_19"
                                                    id="{{ $questionpaper->set_1_question_19_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_19_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_19_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_19_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_19"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_19_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_20)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q20.
                                            {{ $questionpaper->set_1_question_20 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_20"
                                                    id="{{ $questionpaper->set_1_question_20_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_20_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_20_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_20_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_20"
                                                    id="{{ $questionpaper->set_1_question_20_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_20_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_20_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_20_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_20"
                                                    id="{{ $questionpaper->set_1_question_20_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_20_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_20_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_20_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_20"
                                                    id="{{ $questionpaper->set_1_question_20_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_20_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_20_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_20_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_20"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_20_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_21)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q21.
                                            {{ $questionpaper->set_1_question_21 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_21"
                                                    id="{{ $questionpaper->set_1_question_21_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_21_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_21_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_21_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_21"
                                                    id="{{ $questionpaper->set_1_question_21_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_21_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_21_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_21_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_21"
                                                    id="{{ $questionpaper->set_1_question_21_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_21_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_21_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_21_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_21"
                                                    id="{{ $questionpaper->set_1_question_21_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_21_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_21_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_21_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_21"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_21_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_22)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q22.
                                            {{ $questionpaper->set_1_question_22 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_22"
                                                    id="{{ $questionpaper->set_1_question_22_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_22_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_22_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_22_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_22"
                                                    id="{{ $questionpaper->set_1_question_22_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_22_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_22_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_22_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_22"
                                                    id="{{ $questionpaper->set_1_question_22_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_22_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_22_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_22_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_22"
                                                    id="{{ $questionpaper->set_1_question_22_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_22_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_22_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_22_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_22"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_22_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_23)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q23.
                                            {{ $questionpaper->set_1_question_23 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_23"
                                                    id="{{ $questionpaper->set_1_question_23_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_23_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_23_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_23_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_23"
                                                    id="{{ $questionpaper->set_1_question_23_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_23_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_23_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_23_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_23"
                                                    id="{{ $questionpaper->set_1_question_23_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_23_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_23_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_23_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_23"
                                                    id="{{ $questionpaper->set_1_question_23_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_23_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_23_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_23_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_23"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_23_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_24)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q24.
                                            {{ $questionpaper->set_1_question_24 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_24"
                                                    id="{{ $questionpaper->set_1_question_24_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_24_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_24_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_24_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_24"
                                                    id="{{ $questionpaper->set_1_question_24_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_24_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_24_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_24_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_24"
                                                    id="{{ $questionpaper->set_1_question_24_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_24_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_24_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_24_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_24"
                                                    id="{{ $questionpaper->set_1_question_24_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_24_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_24_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_24_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_24"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_24_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_1_question_25)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q25.
                                            {{ $questionpaper->set_1_question_25 ?? '' }} </label>
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_25"
                                                    id="{{ $questionpaper->set_1_question_25_ans_1 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_25_ans_1 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_25_ans_1 ?? '' }}">{{ $questionpaper->set_1_question_25_ans_1 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_25"
                                                    id="{{ $questionpaper->set_1_question_25_ans_2 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_25_ans_2 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_25_ans_2 ?? '' }}">{{ $questionpaper->set_1_question_25_ans_2 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_25"
                                                    id="{{ $questionpaper->set_1_question_25_ans_3 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_25_ans_3 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_25_ans_3 ?? '' }}">{{ $questionpaper->set_1_question_25_ans_3 ?? '' }}</label>
                                            </div>
                                            <div class="col-lg-3">
                                                <input class="form-check-input" type="radio" name="round_1_set_1_answer_25"
                                                    id="{{ $questionpaper->set_1_question_25_ans_4 ?? '' }}"
                                                    value="{{ $questionpaper->set_1_question_25_ans_4 ?? '' }}">&nbsp;&nbsp;
                                                <label
                                                    class="for_label_desktop_width" for="{{ $questionpaper->set_1_question_25_ans_4 ?? '' }}">{{ $questionpaper->set_1_question_25_ans_4 ?? '' }}</label>
                                            </div>

                                             <input class="form-check-input" type="radio" hidden name="round_1_set_1_answer_25"
                                                    id="none" checked
                                                    value="none">    
                                        </div>
                                        <div class="text-danger error" id="round_1_set_1_answer_25_error"></div>
                                    </div>
                                </div>
                            @endif
                           <div class="d-flex align-items-center justify-content-center gap-3">
                                <a class="btn btn-primary" id="mcqformSubmitbtn">Submit</a>
                            </div>

                            </div>

                            <div class="mt-20"></div>
                             <div id="wrintingPart" style="display:none;">

                                <div class="row">
                                <div class="col-lg-6">
                                    <h6 class="fw-semibold mb-0 ">Question Paper</h6>
                                    <p class="fw-semibold mb-0 text-black">Part 2 [Writing Section]</p>
                                    <ul class="ul_round1_instructions_section mb-3">
                                        <li class="ul_round1_instructions_section">. Max 100 Words.</li>
                                        <li class="ul_round1_instructions_section">. Time: 20 Minutes</li>
                                    </ul>
                                </div>
                                <div class="col-lg-6 text-center">
                                     <h5 class="warning_text">Do not use AI-generated content or copy-paste from anywhere. You will be disqualified immediately.</h5>                           
                                </div>
                            
                            <hr> 
                            <div class="mt-10"></div>

                            @if ($questionpaper->set_2_question_1)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q1.
                                            {{ $questionpaper->set_2_question_1 ?? '' }} </label>
                                        <ul class="ul_round1_instructions_section mb-3">
                                            <li class="ul_round1_instructions_section">. {{ $questionpaper->set_2_question_1_ans_1 ?? '' }}</li>
                                            <li class="ul_round1_instructions_section">. {{ $questionpaper->set_2_question_1_ans_2 ?? '' }}</li>
                                        </ul>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <textarea name="round_1_set_2_answer_1" class="form-control" id="" cols="30" rows="10"></textarea>                                                
                                            </div>
                                        </div>
                                        <div class="text-danger error" id="round_1_set_2_answer_1_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_2_question_2)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q2.
                                            {{ $questionpaper->set_2_question_2 ?? '' }} </label>
                                        <ul class="ul_round1_instructions_section mb-3">
                                            <li class="ul_round1_instructions_section">. {{ $questionpaper->set_2_question_2_ans_1 ?? '' }}</li>
                                            <li class="ul_round1_instructions_section">. {{ $questionpaper->set_2_question_2_ans_2 ?? '' }}</li>
                                        </ul>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <textarea name="round_1_set_2_answer_2" class="form-control" id="" cols="30" rows="10"></textarea>                                                
                                            </div>
                                        </div>
                                        <div class="text-danger error" id="round_1_set_2_answer_2_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_2_question_3)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q3.
                                            {{ $questionpaper->set_2_question_3 ?? '' }} </label>
                                        <ul class="ul_round1_instructions_section mb-3">
                                            <li class="ul_round1_instructions_section">. {{ $questionpaper->set_2_question_3_ans_1 ?? '' }}</li>
                                            <li class="ul_round1_instructions_section">. {{ $questionpaper->set_2_question_3_ans_2 ?? '' }}</li>
                                        </ul>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <textarea name="round_1_set_2_answer_3" class="form-control" id="" cols="30" rows="10"></textarea>                                                
                                            </div>
                                        </div>
                                        <div class="text-danger error" id="round_1_set_2_answer_3_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_2_question_4)
                                <div class="col-sm-12">
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q4.
                                            {{ $questionpaper->set_2_question_4 ?? '' }} </label>
                                        <ul class="ul_round1_instructions_section mb-3">
                                            <li class="ul_round1_instructions_section">. {{ $questionpaper->set_2_question_4_ans_1 ?? '' }}</li>
                                            <li class="ul_round1_instructions_section">. {{ $questionpaper->set_2_question_4_ans_2 ?? '' }}</li>
                                        </ul>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <textarea name="round_1_set_2_answer_4" class="form-control" id="" cols="30" rows="10"></textarea>                                                
                                            </div>
                                        </div>
                                        <div class="text-danger error" id="round_1_set_2_answer_4_error"></div>
                                    </div>
                                </div>
                            @endif
                            @if ($questionpaper->set_2_question_5)
                                <div class="col-sm-12"> 
                                    <div class="mb-20">
                                        <label for="name"
                                            class="form-label fw-semibold text-primary-light text-sm mb-8">Q5.
                                            {{ $questionpaper->set_2_question_5 ?? '' }} </label>
                                        <ul class="ul_round1_instructions_section mb-3">
                                            <li class="ul_round1_instructions_section">. {{ $questionpaper->set_2_question_5_ans_1 ?? '' }}</li>
                                            <li class="ul_round1_instructions_section">. {{ $questionpaper->set_2_question_5_ans_2 ?? '' }}</li>
                                        </ul>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <textarea name="round_1_set_2_answer_5" class="form-control" id="" cols="30" rows="10"></textarea>                                                
                                            </div>
                                        </div>
                                        <div class="text-danger error" id="round_1_set_2_answer_5_error"></div>
                                    </div>
                                </div>
                            @endif
                             <div class="d-flex align-items-center justify-content-center gap-3">

                                <button type="submit" class="btn btn-primary border border-primary-600 text-sm  radius-8"
                                    id="submitRound1formbtn">
                                    Submit
                                </button>
                            </div>


                            </div>
                            




                           
                            <div class="text-danger error" id="error_error"></div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')

<script>
let formSubmitted = false;

// Disable back button
history.pushState(null, null, location.href);
window.onpopstate = function () {
    if (!formSubmitted) {
    history.pushState(null, null, location.href); // push again to prevent back
    // alert("Going Back is not allowed. A second attempt will result in disqualification.");
     swal({
       text: "Going Back is not allowed. A second attempt will result in disqualification.",
       icon: "error",
       button: "Ok",
     });
    }
};

// Prevent refresh (F5 or Ctrl+R or browser refresh)
window.addEventListener("beforeunload", function (e) {
    if (!formSubmitted) {
    e.preventDefault();
    e.returnValue = ''; // This shows a confirmation dialog in most browsers
    // alert("Refreshing the page is not allowed. A second attempt will result in disqualification.");
     swal({
       text: "Refreshing the page is not allowed. A second attempt will result in disqualification.",
       icon: "error",
       button: "Ok",
     });
    return false;
    }
});

// Detect tab switch
// Detect tab switch
document.addEventListener("visibilitychange", function () {
    if (document.hidden && !formSubmitted) {
        // alert("Switching the page is not allowed. A second attempt will result in disqualification.");
        swal({
        text: "Refreshing the page is not allowed. A second attempt will result in disqualification.",
        icon: "error",
        button: "Ok",
        });
        document.title = "⚠️ Come back to the test!";
        window.location.href = '/user/dashboard'; // Redirect
    } else {
        document.title = "Test in Progress";
    }
});

</script>

<script>
$(document).ready(function () {
    let part1Time = 5 * 60; // 5 min in seconds
    let part2Time = 20 * 60; // 20 min in seconds
    let countdownInterval;
    let currentPart = 1; // 1 = MCQ, 2 = Writing

    let mcqSection = $("#mcqPart");
    let writingSection = $("#wrintingPart");
    let countdownDisplay = $("#countdown-timer");

    function updateCountdown() {
        let minutes = Math.floor((currentPart === 1 ? part1Time : part2Time) / 60);
        let seconds = (currentPart === 1 ? part1Time : part2Time) % 60;
        countdownDisplay.text(
            String(minutes).padStart(2, '0') + ":" + String(seconds).padStart(2, '0')
        );

        if (currentPart === 1) {
            part1Time--;
            if (part1Time < 0) {
                switchToPart2();
            }
        } else {
            part2Time--;
            if (part2Time < 0) {

                swal({
                text: "Time's up! Your test will be submitted automatically.",
                icon: "info",
                button: false,
                });

                // Auto-submit the form via AJAX
                setTimeout(() => {
                    document.getElementById("submitRound1form").requestSubmit();
                }, 1500); // slight delay so alert is seen

            }
        }
    }

    function startCountdown() {
        clearInterval(countdownInterval);
        countdownInterval = setInterval(updateCountdown, 1000);
        updateCountdown();
    }

    function switchToPart2() {
        clearInterval(countdownInterval);
        mcqSection.hide();
        writingSection.show();
        currentPart = 2;
        startCountdown();

        swal({
            text: "General Knowledge/Aptitude paper successfully completed",
            icon: "success",
            button: "Ok",
        });
    }

    startCountdown();

    $("#mcqformSubmitbtn").on("click", function () {
        switchToPart2();
    });
});
</script>


<script>
$(document).on('submit', '#submitRound1form', function(ev) {
    ev.preventDefault();
 
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
        }
    });

    var formData = new FormData(this);
    var error = false;
    _url = $(this).attr('action');

    // alert(_url);
    $.ajax({
        type: 'post',
        url: _url,
        data: formData,
        cache: false,
        contentType: false, 
        processData: false,
        dataType: "json",
        beforeSend: function() {
            $('#page-loader').show(); 
            $('#submitRound1formbtn').html('<i class="fa fa-spinner fa-spin"></i> Submitting');
        },
        complete: function() {
            $('#page-loader').hide(); 
        },
        success: function(response) {

            console.log(response);

            if (response.status == 300) {

                $.each(response.message, function(key, err_value) {
                    $('#' + key + '_error').text(err_value[0]);
                });

                console.log(response.message);
                $('#submitRound1formbtn').html('Submit');

            } else if (response.status == 301) { 
                $('#error_error').text(response.message);
                $('#submitRound1formbtn').html('Submit');

            } else if (response.status == 200) {
                formSubmitted = true;
                console.log(response.message); 
                swal({
                    text: response.message,
                icon: "success",
                button: "Ok",
                });
                $('#submitRound1formbtn').html('Done...'); 
                setTimeout(() => {
                    window.location.href = "/user/dashboard";
                }, 3000);
            } 

            
        },
        error: function(show) {
            console.log(show);


        },
        complete: function() {

        },
    });

});
</script>


@endsection