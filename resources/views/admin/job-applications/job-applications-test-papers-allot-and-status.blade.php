@extends('admin.layout')

@section('content')
    <style>
        table {
            width: 50%;
            border-collapse: collapse;
            margin-bottom: 10px;
            /* background-color: #f9f9f9; */
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }

        td {
            padding: 2px 1px;
            vertical-align: top;
            width: 50%;
            font-size: 13px;
        }

        .label {
            font-weight: bold;
            color: #2c3e50;
        }

        .cart-icon-size {
            font-size: 1.5rem;
        }

        .round_heading_font {
            font-size: 1rem !important;
        }

        span.round_1_mail_message_format {
            font-size: 0.8rem !important;
        }

        .first_round_success_section {
            /* background-color: #06ea066b; */
            border-radius: 10px;
            text-align: center;
            border: 2px solid #06ea066b;
        }

        .first_round_success_section_h3 {
            color: #06ea06fc;
            font-size: 1rem !important;
        }
        .first_round_danger_section {
            /* background-color: #06ea066b; */
            border-radius: 10px;
            text-align: center;
            border: 2px solid red;
        }

        .first_round_danger_section_h3 {
            color: red;
            font-size: 1rem !important;
        }

        .ck.ck-content.ck-editor__editable.ck-rounded-corners.ck-editor__editable_inline.ck-blurred {
            font-size: 0.7rem !important;
        }

        @media (min-width: 320px) and (max-width: 800px) {
            table {
                width: 100% !important;
            }
        } 

        .round_clear_check_box {
            color: green;
            font-size: 2rem;
        }

.modal-dialog {
    max-width: 61rem;
}
     

    </style>
     <style>
        img.w-100.object-fit-cover {
            height: 30px;
        }

        .vacancy_header_section {
            background: linear-gradient(247deg, rgb(233 160 0 / 75%) 0.99%, rgb(255 74 13 / 38%) 97.77%);
            width: 100%;
            height: 30px;
        }
        .vacancy_header_section_success {
            background: linear-gradient(247deg, rgb(0 233 13 / 93%) 0.99%, rgb(102 255 132 / 28%) 97.77%);
            width: 100%;
            height: 30px;
        }

        .button_bg_orange {
            background: linear-gradient(247deg, rgb(233 160 0 / 75%) 0.99%, rgb(255 74 13 / 38%) 97.77%);
            color: #fff !important;
            width: 100%;
        }

        .button_bg_orange:hover {
            background: linear-gradient(247deg, rgb(233 160 0) 0.99%, rgb(255 74 13) 97.77%);
            color: #fff !important;
            width: 100%;
        }

        .button_bg_success {
            background: linear-gradient(247deg, rgb(0 233 13 / 93%) 0.99%, rgb(102 255 132 / 28%) 97.77%);
            color: #fff !important;
        }

        .button_bg_success:hover {
            background: linear-gradient(247deg, rgb(0 184 10 / 93%) 0.99%, rgb(102 255 132) 97.77%);
            color: #fff !important;
        }

        span.vacancy_text_area {
            background: linear-gradient(60deg, #FF460C 14.24%, #FDAC0E 86.64%);
            color: #fff;
            border-radius: 50%;
            padding: 0px 0px 0px 0px;
            width: 50px;
            height: 50px;
            font-size: 1.8rem !important;
            text-align: center;
            margin-top: 2rem !important;
        }
        h4.modal-title {
    font-size: 1rem !important;
}

h5.modal_subtitle {
    font-size: 0.9rem !important;
}

p.modal_description {
    font-size: 0.8rem !important;
}
    </style>

    @php

        $round_1_result_map_table = DB::table('job_application_round1s')
            ->where([
                'user_id' => $user->id,
                'application_id' => $jobapplication->id,
            ])
            ->first();

        if (!$round_1_result_map_table) {
            // Set blank object with expected properties to avoid null errors in Blade
            $round_1_result_map_table = (object) [
                'is_round_1_pass' => null,
                'total_correct_answers' => 0,
                // Add other properties if used
            ];
        }

        $round_1_result_answer_table = DB::table('job_application_round1_answers')
            ->where(['user_id' => $user->id, 'application_id' => $jobapplication->id])
            ->first();

        $round_2_result_map_table = DB::table('job_application_round2s')
            ->where([
                'user_id' => $user->id,
                'application_id' => $jobapplication->id,
            ])
            ->first();

        if (!$round_2_result_map_table) {
            // Set blank object with expected properties to avoid null errors in Blade
            $round_2_result_map_table = (object) [
                'is_round_2_pass' => null,
                'total_correct_answers' => 0,
                // Add other properties if used
            ];
        }

        $round_2_result_answer_table = DB::table('job_application_round2_answers')
            ->where(['user_id' => $user->id, 'application_id' => $jobapplication->id])
            ->first();

        $round_3_result_map_table = DB::table('job_application_round3s')
            ->where([
                'user_id' => $user->id,
                'application_id' => $jobapplication->id,
            ])
            ->first();

        if (!$round_3_result_map_table) {
            // Set blank object with expected properties to avoid null errors in Blade
            $round_3_result_map_table = (object) [
                'is_round_3_pass' => null,
                // Add other properties if used
            ];
        }

    @endphp

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Test Paper Allot & Status</h6>


        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Test Paper Allot & Status</li>
            <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
        </ul>
    </div>



    <div class="col-lg-12">
        <div class="card h-100">
            <div class="card-body p-24">


                <table>
                    <tr>
                        <td><span class="label">Candidate Name:</span> </td>
                        <td><span class="label"></span> {{ ucfirst($jobapplication->candidate_name) ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Email:</span></td>
                        <td><span class="label"></span> {{ $jobapplication->email ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Phone No:</span></td>
                        <td><span class="label"></span> {{ $jobapplication->phone_number ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Father Name:</span></td>
                        <td><span class="label"></span> {{ ucfirst($jobapplication->father_name) ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Nationality:</span></td>
                        <td><span class="label"></span> {{ ucfirst($jobapplication->nationality) ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Caste Category:</span></td>
                        <td><span class="label"></span> {{ $jobapplication->caste_category ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Address:</span></td>
                        <td><span class="label"></span> {{ ucfirst($jobapplication->address) ?? '' }}</td>
                    </tr> 
                    <tr>
                        <td><span class="label">State:</span></td>
                        <td><span class="label"></span> {{ ucfirst($jobapplication->state) ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Position Applied:</span></td>
                        <td><span class="label"></span> {{ $jobapplication->position_applied ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Source Of Vacancy:</span></td>
                        <td><span class="label"></span> {{ $jobapplication->source_of_vacancy ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Presently Employed:</span></td>
                        <td><span class="label"></span> {{ $jobapplication->presently_employed ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Total Experience:</span></td>
                        <td><span class="label"></span> {{ $jobapplication->total_experience ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Last Position:</span></td>
                        <td><span class="label"></span> {{ ucfirst($jobapplication->last_position) ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Resume:</span></td>
                        <td><span class="label"></span>
                            @if ($jobapplication->resume_cv)
                                <a href="{{ asset($jobapplication->resume_cv) }}" target="_blank" class="text-success"><i
                                        class="fa fa-id-card-o cart-icon-size" aria-hidden="true"></i> </a>
                            @endif()
                        </td>
                        </td>
                    </tr>

                </table>
                @if($jobapplication->application_reject == 0)
                <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel"
                    aria-labelledby="pills-edit-profile-tab" tabindex="0">
                    <br>
                    <h4 class="round_heading_font">Verification Round</h4>
                    @if ($jobapplication->hr_confirm_round != 1)

                    <table>
                        <tr>
                            <th>
                                <div class="form-switch switch-success d-flex align-items-center gap-3">
                         <label for="" class="label text-success">Approved :</label>    
                         <input class="form-check-input" type="checkbox" role="switch" id="switch3"
                                @if ($jobapplication->hr_confirm_round == 1) checked @endif()
                                onclick="confirmHrround({{ $jobapplication->id }})">
                        </div>
                            </th>
                            <th>
                                <div class="form-switch switch-success d-flex align-items-center gap-3">
                                <label for="" class="label  text-danger">Reject : </label>  
                                <input class="form-check-input" type="checkbox" role="switch" id="switch3"
                                    onclick="rejectApplication({{ $jobapplication->id }}, 0)">
                                </div>
                            </th>
                        </tr>
                    </table>
                     
                        
                      
                      
                    @else
                        <i class="fa fa-check-square-o round_clear_check_box" aria-hidden="true"></i>
                    @endif
                </div>

                @if ($jobapplication->hr_confirm_round == 1)
                    <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel"
                        aria-labelledby="pills-edit-profile-tab" tabindex="0">
                        <br>
                        <h4 class="round_heading_font">Round 1 - HR Level</h4>
                        <hr>
                        @if ($jobapplication->is_round_1_mail_sent == 0)
                            <!-- Upload Image End -->
                            <form action="{{ url('/admin/job-applications-test-papers-round-1') }}" method="POST"
                                id="jobapplicationRound1form">
                                @csrf()

                                <div class="row">
                                    <input type="hidden" name="application_id" class="form-control"
                                        value="{{ $jobapplication->id ?? '' }}" id="job_application_id">
                                    <input type="hidden" name="user_id" class="form-control" value="{{ $user->id ?? '' }}"
                                        id="user_id">
                                    <div class="col-sm-4">
                                        <div class="mb-20  mt-10">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8">
                                                Select Question Paper
                                                <span class="text-danger-600">*</span></label>
                                            <select name="general_question_paper" class="form-select" id=""
                                                onchange="changeGeneralquestion(this.value)">
                                                <option value="">Select</option>
                                                @foreach ($generalquestionpapaers as $key => $generalquestionpapaers)
                                                    <option value="{{ $generalquestionpapaers->id }}">Set
                                                        {{ ++$key }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger error" id="general_question_paper_error"></div>
                                        </div>
                                    </div>
                                    <span class="round_1_mail_message_format"
                                        id="round_1_complete_mail">{!! $message !!}</span>
                                    <textarea name="round_1_message_input" id="round_1_message_input" hidden cols="30" rows="10"></textarea>


                                    <div class="d-flex  gap-3">

                                        <button type="submit"
                                            class="btn btn-primary border border-primary-600 text-sm  radius-8"
                                            id="jobapplicationRound1formbtn">
                                            Send
                                        </button>
                                    </div>

                                    <div class="text-danger error" id="error_error"></div>
                                </div>
                            </form> 
                        @else
                            @if ($round_1_result_map_table->is_round_1_completed != 1)
                                <div class=" first_round_success_section">
                                    <h6 class=" p-3 first_round_success_section_h3">Link Sent</h6>
                                </div>
                            @else
                                @if($round_1_result_map_table->is_round_1_pass == 1)
                                <div class=" first_round_success_section">
                                    <h5 class=" p-3 first_round_success_section_h3">Complete Successfully!</h5>
                                </div> 
                                @else 
                                <div class=" first_round_danger_section">
                                    <h5 class=" p-3 first_round_danger_section_h3">Candidate Is Failed!</h5>
                                </div>
                                @endif
                                <table class="mt-1">
                                    <tr>
                                        <td><span class="label">Total Questions:</span> </td>
                                        <td><span class="label"></span>
                                            {{ $round_1_result_answer_table->total_questions ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <td><span class="label">Correct Answers:</span> </td>
                                        <td><span class="label"></span>
                                            {{ $round_1_result_answer_table->total_correct_answers ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <td><span class="label">Wrong Answers:</span> </td>
                                        <td><span class="label"></span>
                                            {{ $round_1_result_answer_table->total_wrong_answers ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <td><span class="label">Show 2nd Part Result:</span> </td>
                                        <td><span class="label"></span>
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#showRound1Part2Result"><i class="fa fa-eye"></i></button>    
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="label">Time Taken:</span> </td>
                                        <td><span class="label"></span>
                                            
                                       @php
                                            $start = \Carbon\Carbon::createFromFormat('h:i A', $round_1_result_answer_table->general_test_start_time ?? '');
                                            $end = \Carbon\Carbon::createFromFormat('h:i A', $round_1_result_answer_table->general_test_end_time ?? '');
 
                                            $diffInMinutes = $start->diffInMinutes($end);
                                        @endphp

                                        {{ $diffInMinutes }} minute{{ $diffInMinutes > 1 ? 's' : '' }}
                                        
                                        </td>
                                    </tr> 
                                    <tr>
                                        <td><span class="label">Round 1 Result :</span> </td>
                                        <td><span class="label"></span>
                                            @if ($round_1_result_answer_table->total_correct_answers > 10)
                                                <a href="javascript::void(0)" class="btn btn-success btn-sm">Pass</a>
                                            @else
                                                <a href="javascript::void(0)" class="btn btn-danger btn-sm">Fail</a>
                                            @endif

                                        </td>
                                    </tr>
                                    <tr>    
                                        <td>
                                            @if ($round_1_result_answer_table->total_correct_answers < 10)
                                             <div class="form-switch switch-success d-flex align-items-center gap-3">
                                            <label for="" class="label  text-danger">Reject : </label>  
                                            <input class="form-check-input" type="checkbox" role="switch" id="switch3"
                                                onclick="rejectApplication({{ $jobapplication->id }}, 1)">
                                            </div>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                                @if ($round_1_result_answer_table->total_correct_answers > 10)
                                    <i class="fa fa-check-square-o round_clear_check_box" aria-hidden="true"></i>
                                @endif
                            @endif
                        @endif


                    </div>
                @endif 

                @if ($round_1_result_map_table->is_round_1_pass == 1)
                    <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel"
                        aria-labelledby="pills-edit-profile-tab" tabindex="0">
                        <br>
                        <h4 class="round_heading_font">Round 2 - Department Level</h4>
                        <hr>

                        @if ($jobapplication->is_round_2_mail_sent == 0)
                            <form action="{{ url('/admin/job-applications-test-papers-round-2') }}" method="POST"
                                id="jobapplicationRound2form">
                                @csrf()

                                <div class="row">
                                    <input type="hidden" name="application_id" class="form-control"
                                        value="{{ $jobapplication->id ?? '' }}" id="job_application_id">
                                    <input type="hidden" name="user_id" class="form-control"
                                        value="{{ $user->id ?? '' }}" id="user_id">
                                    <input type="hidden" name="round_1_id" class="form-control"
                                        value="{{ $round_1_result_map_table->id ?? '' }}" id="round_1_id">
                                    <div class="col-sm-6">
                                        <div class="mb-20  mt-10"> 
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8">
                                                Select Question Paper - {{ $department_id->department_name ?? '' }} - {{ $designation_id->designation_name ?? '' }}
                                                <span class="text-danger-600">*</span></label>
                                            <select name="department_question_paper" class="form-select" id=""
                                                onchange="changeDepartmentquestion(this.value)">
                                                <option value="">Select</option>
                                                @foreach ($departmant_question_paper as $key => $departmant_question_paper)
                                                    <option value="{{ $departmant_question_paper->id }}">Set
                                                        {{ ++$key }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="text-danger error" id="departmant_question_paper_error"></div>
                                        </div>
                                    </div>
                                    <span class="round_1_mail_message_format"
                                        id="round_2_complete_mail">{!! $message_1 !!}</span>
                                    <textarea name="round_2_message_input" id="round_2_message_input" hidden cols="30" rows="10"></textarea>


                                    <div class="d-flex  gap-3">

                                        <button type="submit"
                                            class="btn btn-primary border border-primary-600 text-sm  radius-8"
                                            id="jobapplicationRound2formbtn">
                                            Send
                                        </button>
                                    </div>

                                    <div class="text-danger error" id="error_error"></div>
                                </div>
                            </form> 
                        @else
                            @if ($round_2_result_map_table->is_round_2_completed != 1)
                                <div class=" first_round_success_section">
                                    <h6 class=" p-3 first_round_success_section_h3">Link Sent</h6>
                                </div>
                            @else
                                @if ($round_2_result_map_table->is_round_2_pass == 1)
                                <div class=" first_round_success_section">
                                    <h5 class=" p-3 first_round_success_section_h3">Complete Successfully!
                                    </h5>
                                </div>
                                @else 
                                <div class=" first_round_danger_section">
                                    <h5 class=" p-3 first_round_danger_section_h3">Candidate Is Failed!</h5>
                                </div>
                                @endif
                                <table class="mt-1">
                                    <tr>
                                        <td><span class="label">Total Questions:</span> </td>
                                        <td><span class="label"></span>
                                            {{ $round_2_result_answer_table->total_questions ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <td><span class="label">Correct Answers:</span> </td>
                                        <td><span class="label"></span>
                                            {{ $round_2_result_answer_table->total_correct_answers ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <td><span class="label">Wrong Answers:</span> </td>
                                        <td><span class="label"></span>
                                            {{ $round_2_result_answer_table->total_wrong_answers ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <td><span class="label">Time Taken:</span> </td>
                                        <td><span class="label"></span>
                                            
                                       @php
                                            $r2start = \Carbon\Carbon::createFromFormat('h:i A', $round_2_result_answer_table->department_test_start_time ?? '');
                                            $r2end = \Carbon\Carbon::createFromFormat('h:i A', $round_2_result_answer_table->department_test_end_time ?? '');
 
                                            $r2diffInMinutes = $r2start->diffInMinutes($r2end);
                                        @endphp

                                        {{ $r2diffInMinutes }} minute{{ $r2diffInMinutes > 1 ? 's' : '' }}
                                        
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="label">Round 2 Result :</span> </td>
                                        <td><span class="label"></span>
                                            @if ($round_2_result_answer_table->total_correct_answers > 10)
                                                <a href="javascript::void(0)" class="btn btn-success btn-sm">Pass</a>
                                            @else
                                                <a href="javascript::void(0)" class="btn btn-danger btn-sm">Fail</a>
                                            @endif

                                        </td>
                                    </tr> 
                                    <tr>    
                                        <td>
                                            @if ($round_2_result_answer_table->total_correct_answers < 10)
                                             <div class="form-switch switch-success d-flex align-items-center gap-3">
                                            <label for="" class="label  text-danger">Reject : </label>  
                                            <input class="form-check-input" type="checkbox" role="switch" id="switch3"
                                                onclick="rejectApplication({{ $jobapplication->id }}, 2)">
                                            </div>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                                @if ($round_2_result_answer_table->total_correct_answers > 10)
                                    <i class="fa fa-check-square-o round_clear_check_box" aria-hidden="true"></i>
                                @endif

                                @if ($round_2_result_map_table->is_round_2_pass == 1)
                                    <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel"
                                        aria-labelledby="pills-edit-profile-tab" tabindex="0">
                                        <br>
                                        <h4 class="round_heading_font">Round 3 - Manager Level</h4>
                                        <hr>

                                        @if ($jobapplication->is_round_3_mail_sent == 0)
                                            <form action="{{ url('/admin/job-applications-round-3-final') }}"
                                                method="POST" id="jobapplicationRound3form">
                                                @csrf() 

                                                <div class="row">
                                                    <input type="hidden" name="application_id" class="form-control"
                                                        value="{{ $jobapplication->id ?? '' }}" id="job_application_id">
                                                    <input type="hidden" name="user_id" class="form-control"
                                                        value="{{ $user->id ?? '' }}" id="user_id">
                                                    <input type="hidden" name="round_1_id" class="form-control"
                                                        value="{{ $round_1_result_map_table->id ?? '' }}"
                                                        id="round_1_id">
                                                    <input type="hidden" name="round_2_id" class="form-control"
                                                        value="{{ $round_2_result_map_table->id ?? '' }}"
                                                        id="round_1_id">

                                                    <div class="mt-2 pt-3 ">
                                                        <label class="label">Interview Type</label>
                                                        <div class="row">
                                                            <div class="col-lg-3">
                                                                <input class="form-check-input" type="radio" name="interview_type" 
                                                                    id="physical"
                                                                    value="face to face">&nbsp;&nbsp;
                                                                <label
                                                                    class="for_label_desktop_width" for="physical">Face To Face</label>
                                                            </div>
                                                            <div class="col-lg-3">
                                                                <input class="form-check-input" type="radio" name="interview_type" 
                                                                    id="virtual"
                                                                    value="virtual">&nbsp;&nbsp;
                                                                <label
                                                                    class="for_label_desktop_width" for="virtual">Virtual</label>
                                                            </div>
                                                        
                                                        </div>  
                                                        <div class="text-danger error" id="interview_type_error"></div>   
                                                    </div> 
                                                    <div class="mt-2 pt-3 ">
                                                        <label class="label">Interview Date/Time</label>
                                                        <div class="row">
                                                            <div class="col-lg-4 mb-3">
                                                                <input type="date" class="form-control" name="interview_date" id="interview_date_formate">
                                                                <div class="text-danger error" id="interview_date_error"></div>
                                                            </div>

                                                            <div class="col-lg-4">
                                                                <select class="form-control" name="interview_time" id="interview_time_formate">
                                                                    <option value="">-- Select Time --</option>
                                                                </select> 
                                                                <div class="text-danger error" id="interview_time_error"></div>
                                                            </div>
                                                        </div>
                                                       
                                                    </div>   

                                                    <div class="mt-2 pt-3 pb-3">
                                                        <label class="label">Mail For Candidate</label>
                                                        <textarea name="round_3_message_input" id="job_description" class="form-control" cols="30" rows="10">{{ $message_2 ?? '' }}</textarea>
                                                        <div class="text-danger error" id="round_3_message_input_error"></div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-4">
                                                            <label class="label">Select Interviewer</label>
                                                            <select name="interviewer_name_id" class="form-select" id="">
                                                                <option value="">Select</option>
                                                                @foreach($interviewerlist as $interviewerlist)
                                                                <option value="{{ $interviewerlist->id }}">{{ ucfirst($interviewerlist->name) ?? '' }}</option>
                                                                @endforeach
                                                            </select>
                                                            <div class="text-danger error" id="interviewer_name_id_error"></div>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2 pt-3 pb-3">
                                                        <label class="label">Mail For Interviewer</label>
                                                        <textarea name="round_3_message_input_for_interviewer" id="job_description1" class="form-control" cols="30" rows="10">{{ $message_interviewer_4 ?? '' }}</textarea>
                                                        <div class="text-danger error" id="round_3_message_input_for_interviewer_error"></div>
                                                    </div>

                                                    <div class="d-flex  gap-3">

                                                        <button type="submit"
                                                            class="btn btn-primary border border-primary-600 text-sm  radius-8"
                                                            id="jobapplicationRound3formbtn">
                                                            Send
                                                        </button>
                                                    </div>

                                                    <div class="text-danger error" id="error_error"></div>
                                                </div>
                                            </form>









































                                        @else
                                            <div class=" first_round_success_section">
                                                @if ($round_3_result_map_table->is_round_3_completed != 1)
                                                <h6 class=" p-3 first_round_success_section_h3">Third Round Mail Sent.
                                                </h6>
                                                @else 
                                                <h6 class=" p-3 first_round_success_section_h3">Complete Successfully! 
                                                </h6>
                                                @endif
                                            </div>
                                            <br> 
 

                                            @if ($round_3_result_map_table->is_round_3_completed != 1)
                                                <label for="" class="label">Final Decision Pending</label>
                                                <form
                                                    action="{{ url('/admin/job-applications-final-confirmation-round-3') }}"
                                                    method="POST" id="jobapplicationFinalconfirmationRound3">
                                                    @csrf()

                                                    <div class="row">
                                                        <input type="hidden" name="application_id" class="form-control"
                                                            value="{{ $jobapplication->id ?? '' }}"
                                                            id="job_application_id">
                                                        <input type="hidden" name="user_id" class="form-control"
                                                            value="{{ $user->id ?? '' }}" id="user_id">
                                                        <input type="hidden" name="round_1_map_id" class="form-control"
                                                            value="{{ $round_1_result_map_table->id ?? '' }}"
                                                            id="round_1_map_id">
                                                        <input type="hidden" name="round_1_total_question"
                                                            class="form-control"
                                                            value="{{ $round_1_result_answer_table->total_questions ?? '' }}"
                                                            id="round_1_total_question">
                                                        <input type="hidden" name="round_1_result" class="form-control"
                                                            value="{{ $round_1_result_answer_table->total_correct_answers ?? '' }}"
                                                            id="round_1_result">
                                                        <input type="hidden" name="round_2_map_id" class="form-control"
                                                            value="{{ $round_2_result_map_table->id ?? '' }}"
                                                            id="round_2_map_id">
                                                        <input type="hidden" name="round_2_total_question"
                                                            class="form-control"
                                                            value="{{ $round_2_result_answer_table->total_questions ?? '' }}"
                                                            id="round_2_total_question">
                                                        <input type="hidden" name="round_2_result" class="form-control"
                                                            value="{{ $round_2_result_answer_table->total_correct_answers ?? '' }}"
                                                            id="round_2_result">
                                                        <input type="hidden" name="round_3_map_id" class="form-control"
                                                            value="{{ $round_3_result_map_table->id ?? '' }}"
                                                            id="round_3_map_id">

                                                        <div class="pb-3">
                                                            <div class="row">
                                                                <div class="col-4 col-lg-4 mb-3">
                                                                    <label for="" class="label">Appearance & Attitude</label>
                                                                    <select name="appearance_and_attitude" class="form-select"
                                                                        id="">
                                                                        <option value="">Select</option>
                                                                        <option value="1">1</option>
                                                                        <option value="2">2</option>
                                                                        <option value="3">3</option>
                                                                        <option value="4">4</option>
                                                                        <option value="5">5</option>
                                                                    </select>
                                                                    <div class="text-danger error"
                                                                        id="appearance_and_attitude_error"></div>
                                                                </div>
                                                                <div class="col-4 col-lg-4 mb-3">
                                                                    <label for="" class="label">Communication Skills</label>
                                                                    <select name="communication_skills" class="form-select"
                                                                        id="">
                                                                        <option value="">Select</option>
                                                                        <option value="1">1</option>
                                                                        <option value="2">2</option>
                                                                        <option value="3">3</option>
                                                                        <option value="4">4</option>
                                                                        <option value="5">5</option>
                                                                    </select>
                                                                    <div class="text-danger error"
                                                                        id="communication_skills_error"></div>
                                                                </div>
                                                                <div class="col-4 col-lg-4 mb-3">
                                                                    <label for="" class="label">Enthusiasm/Imitativeness</label>
                                                                    <select name="enthusiam_imitativeness" class="form-select"
                                                                        id="">
                                                                        <option value="">Select</option>
                                                                        <option value="1">1</option>
                                                                        <option value="2">2</option>
                                                                        <option value="3">3</option>
                                                                        <option value="4">4</option>
                                                                        <option value="5">5</option>
                                                                    </select>
                                                                    <div class="text-danger error"
                                                                        id="enthusiam_imitativeness_error"></div>
                                                                </div>
                                                                <div class="col-4 col-lg-4 mb-3">
                                                                    <label for="" class="label">Job Specific Awareness</label>
                                                                    <select name="job_specific_awareness" class="form-select"
                                                                        id="">
                                                                        <option value="">Select</option>
                                                                        <option value="1">1</option>
                                                                        <option value="2">2</option>
                                                                        <option value="3">3</option>
                                                                        <option value="4">4</option>
                                                                        <option value="5">5</option>
                                                                    </select>
                                                                    <div class="text-danger error"
                                                                        id="job_specific_awareness_error"></div>
                                                                </div>
                                                                <div class="col-4 col-lg-4 mb-3">
                                                                    <label for="" class="label">Job Specific Work Experience</label>
                                                                    <select name="job_specific_work_experience" class="form-select"
                                                                        id="">
                                                                        <option value="">Select</option>
                                                                        <option value="1">1</option>
                                                                        <option value="2">2</option>
                                                                        <option value="3">3</option>
                                                                        <option value="4">4</option>
                                                                        <option value="5">5</option>
                                                                    </select>
                                                                    <div class="text-danger error"
                                                                        id="job_specific_work_experience_error"></div>
                                                                </div>
                                                                
                                                                <div class="col-12 col-lg-12">
                                                                    <label for="" class="label">Comment</label>
                                                                    <textarea name="final_comment" class="form-control" id="" cols="5" rows="3"></textarea>
                                                                    <div class="text-danger error"
                                                                        id="final_comment_error"></div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="d-flex  gap-3">

                                                            <button type="submit"
                                                                class="btn btn-primary border border-primary-600 text-sm  radius-8"
                                                                id="jobapplicationFinalconfirmationRound3btn">
                                                                Update
                                                            </button>
                                                        </div>

                                                        <div class="text-danger error" id="error_error"></div>
                                                    </div>
                                                </form>
                                            @else
                                                @if ($round_3_result_map_table->is_round_3_pass == 1) 
                                                    <h4 class="round_heading_font">Final Decision - Candidate Pass</h4>
                                                    <table class="mt-1">
                                                        <tr>
                                                            <td><span class="label">Appearance & Attitude:</span> </td>
                                                            <td><span class="label"></span>
                                                                {{ $finalroundresult->appearance_and_attitude ?? '' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="label">Communication Skills:</span> </td>
                                                            <td><span class="label"></span>
                                                                {{ $finalroundresult->communication_skills ?? '' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="label">Enthusiasm Imitativeness:</span> </td>
                                                            <td><span class="label"></span>
                                                                {{ $finalroundresult->enthusiam_imitativeness ?? '' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="label">Job Specific Awareness:</span> </td>
                                                            <td><span class="label"></span>
                                                                {{ $finalroundresult->job_specific_awareness ?? '' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="label">Job Specific Work Experience:</span> </td>
                                                            <td><span class="label"></span>
                                                                {{ $finalroundresult->job_specific_work_experience ?? '' }}</td>
                                                        </tr> 
                                                        <tr>
                                                            <td><span class="label">Total Score:</span> </td>
                                                            <td><span class="label"></span>
                                                                {{ $finalroundresult->round_3_rating ?? '' }}/20</td>
                                                        </tr>
                                                        <tr>
                                                            <td><span class="label">Comment:</span> </td>
                                                            <td><span class="label"></span>
                                                                {{ $finalroundresult->final_comment ?? '' }}</td>
                                                        </tr>
                                                        
                                                        <tr>
                                                            <td><span class="label">Round 3 Result :</span> </td>
                                                            <td><span class="label"></span>
                                                                @if ($finalroundresult->final_result == 1)
                                                                    <a href="javascript::void(0)" class="btn btn-success btn-sm">Pass</a>
                                                                @else
                                                                    <a href="javascript::void(0)" class="btn btn-danger btn-sm">Fail</a>
                                                                @endif

                                                            </td>
                                                        </tr>
                                                        
                                                    </table>
                                                    <i class="fa fa-check-square-o  round_clear_check_box"
                                                        aria-hidden="true"></i>
                                                @else
                                                    <h4 class="round_heading_font">Final Decision - Candidate Failed</h4>
                                                    <i class="fa fa-times text-danger  round_clear_check_box"
                                                        aria-hidden="true"></i> 
                                                        
                                                         <div class="form-switch switch-success d-flex align-items-center gap-3">
                                                        <label for="" class="label  text-danger">Reject : </label>  
                                                        <input class="form-check-input" type="checkbox" role="switch" id="switch3"
                                                            onclick="rejectApplication({{ $jobapplication->id }}, 3)">
                                                        </div>
                                                        
                                                @endif
                                            @endif


                                        @endif

                                @endif

                            @endif

                        @endif

                    </div>
                @endif
                @else 
                <div class=" first_round_danger_section">
                                    <h5 class=" p-3 first_round_danger_section_h3">Candidate Is Failed!</h5>
                                </div>
                @endif

            </div>
        </div>
    </div>

   
    <!-- The Modal -->
    <div class="modal" id="showRound1Part2Result">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Round 1 - Part 2 Answers</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <!-- Modal Body -->
                <div class="modal-body">
                    
                    @if(optional($round_1_result_answer_table)->round_1_set_2_answer_1)
                    <h5 class="modal_subtitle">Para 1</h5>
                    <p class="modal_description" >{{ $round_1_result_answer_table->round_1_set_2_answer_1 ?? '' }}</p>
                    @endif

                    @if(optional($round_1_result_answer_table)->round_1_set_2_answer_2)
                    <h5 class="modal_subtitle">Para 2</h5>
                    <p class="modal_description" >{{ $round_1_result_answer_table->round_1_set_2_answer_2 ?? '' }}</p>
                    @endif

                    @if(optional($round_1_result_answer_table)->round_1_set_2_answer_3)
                    <h5 class="modal_subtitle">Para 2</h5>
                    <p class="modal_description" >{{ $round_1_result_answer_table->round_1_set_2_answer_3 ?? '' }}</p>
                    @endif

                    @if(optional($round_1_result_answer_table)->round_1_set_2_answer_4)
                    <h5 class="modal_subtitle">Para 2</h5>
                    <p class="modal_description" >{{ $round_1_result_answer_table->round_1_set_2_answer_4 ?? '' }}</p>
                    @endif
                                    
                    @if(optional($round_1_result_answer_table)->round_1_set_2_answer_5)
                    <h5 class="modal_subtitle">Para 2</h5>
                    <p class="modal_description" >{{ $round_1_result_answer_table->round_1_set_2_answer_5 ?? '' }}</p>
                    @endif

                </div>
                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


@endsection

@section('scripts')

    <script>
        function rejectApplication(id, level) {
            // alert(id);
            $.ajax({
                url: '/admin/job-applications-reject-application',
                type: 'POST', 
                beforeSend: function() {
                    $('#page-loader').show();  
                },
                complete: function() {
                    $('#page-loader').hide(); 
                },
                data: {
                    id: id,
                    level: level,
                    table: 'job_applications',
                    _token: '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.status === 200) {

                        swal("Rejeted!", response.message, "success");
                        setTimeout(() => {
                            window.location.href = window.location.href;
                        }, 1000);
                    } else {
                        swal("Error!", response.message, "error");
                    }
                },
                error: function(xhr) {
                    swal("Error!", "An unexpected error occurred.", "error");
                    console.error(xhr.responseText);
                }
            });
        }
    </script>

    <script>
        function confirmHrround(id) {
            // alert(id);
            $.ajax({
                url: '/admin/job-applications-hr-confirmation-round',
                type: 'POST',
                beforeSend: function() {
                    $('#page-loader').show(); 
                },
                complete: function() {
                    $('#page-loader').hide(); 
                },
                data: {
                    id: id,
                    table: 'job_applications',
                    _token: '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.status === 200) {

                        swal("Selected!", response.message, "success");
                        setTimeout(() => {
                            window.location.href = window.location.href;
                        }, 1000);
                    } else {
                        swal("Error!", response.message, "error");
                    }
                },
                error: function(xhr) {
                    swal("Error!", "An unexpected error occurred.", "error");
                    console.error(xhr.responseText);
                }
            });
        }
    </script>

 



    <script>
        function changeGeneralquestion(id) {
            // alert(id);
            var application_id = $('#job_application_id').val();
            // alert(application_id);
            $.ajax({
                url: '/admin/job-applications-test-papers-general-question-paper-change', 
                type: 'POST',
                 beforeSend: function() {
                    $('#page-loader').show(); 
                },
                complete: function() {
                    $('#page-loader').hide(); 
                },
                data: {
                    id: id,
                    application_id: application_id,
                    _token: '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.status === 200) {
                        $('#round_1_complete_mail').html(response.data.message);
                        $('#round_1_message_input').val(response.data.message); // Set hidden input value

                    } else {
                        swal("Error!", response.message, "error");
                    }
                },
                error: function(xhr) {
                    swal("Error!", "An unexpected error occurred.", "error");
                    console.error(xhr.responseText);
                }
            });
        }
    </script>
    <script>
        function changeDepartmentquestion(id) {
            // alert(id);
            var application_id = $('#job_application_id').val();
            // alert(application_id);
            $.ajax({
                url: '/admin/job-applications-test-papers-department-question-paper-change',
                type: 'POST',
                 beforeSend: function() {
                    $('#page-loader').show(); 
                },
                complete: function() {
                    $('#page-loader').hide(); 
                },
                data: {
                    id: id,
                    application_id: application_id,
                    _token: '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.status === 200) {
                        console.log(response.data.message_1);
                        $('#round_2_complete_mail').html(response.data.message_1);
                        $('#round_2_message_input').val(response.data.message_1); // Set hidden input value

                    } else {
                        swal("Error!", response.message, "error");
                    }
                },
                error: function(xhr) {
                    swal("Error!", "An unexpected error occurred.", "error");
                    console.error(xhr.responseText);
                }
            });
        }
    </script>


    <script>
        $(document).on('submit', '#jobapplicationRound1form', function(ev) {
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
                    $('#jobapplicationRound1formbtn').html(
                        '<i class="fa fa-spinner fa-spin"></i> Sending');
                    $('#page-loader').show();  
                },
                complete: function() {
                    $('#page-loader').hide(); 
                },
                success: function(response) {

                    console.log(response);

                    if (response.status == 300) {

                        $('.text-danger').text('');
                        $.each(response.message, function(key, err_value) {
                            $('#' + key + '_error').text(err_value[0]);
                        });

                        console.log(response.message);
                        $('#jobapplicationRound1formbtn').html('Send');

                    } else if (response.status == 301) {
                        $('.text-danger').text('');
                        $('#error_error').text(response.message);
                        $('#jobapplicationRound1formbtn').html('Send');

                    } else if (response.status == 200) {
                        $('.text-danger').text('');
                        console.log(response.message);
                        swal({
                            text: response.message,
                            icon: "success",
                            button: "Ok",
                        });
                        $('#jobapplicationRound1formbtn').html('Done...');
                        setTimeout(() => {
                            window.location.href = window.location.href;
                        }, 2000);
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
    <script>
        $(document).on('submit', '#jobapplicationRound2form', function(ev) {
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
                    $('#jobapplicationRound2formbtn').html(
                        '<i class="fa fa-spinner fa-spin"></i> Sending');
                    $('#page-loader').show();  
                },
                complete: function() {
                    $('#page-loader').hide(); 
                },
                success: function(response) {

                    console.log(response);

                    if (response.status == 300) {

                        $('.text-danger').text('');
                        $.each(response.message, function(key, err_value) {
                            $('#' + key + '_error').text(err_value[0]);
                        });

                        console.log(response.message);
                        $('#jobapplicationRound2formbtn').html('Send');

                    } else if (response.status == 301) {
                        $('.text-danger').text('');
                        $('#error_error').text(response.message);
                        $('#jobapplicationRound2formbtn').html('Send');

                    } else if (response.status == 200) {
                        $('.text-danger').text('');
                        console.log(response.message);
                        swal({
                            text: response.message,
                            icon: "success",
                            button: "Ok",
                        });
                        $('#jobapplicationRound2formbtn').html('Done...');
                        setTimeout(() => {
                            window.location.href = window.location.href;
                        }, 2000);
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


<script>
    // Restrict date picker to today or future
    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');
    document.getElementById('interview_date_formate').setAttribute('min', `${yyyy}-${mm}-${dd}`);

    // Populate time slots (10:00 AM to 6:00 PM, 1-hour gap)
    const timeSelect = document.getElementById('interview_time_formate');
    let startHour = 10;
    let endHour = 18; // 6:00 PM in 24-hour format

    for (let hour = startHour; hour <= endHour; hour++) {
        let ampm = hour >= 12 ? 'PM' : 'AM';
        let displayHour = hour % 12 || 12;
        let timeValue = `${String(hour).padStart(2, '0')}:00`;
        let displayTime = `${displayHour}:00 ${ampm}`;
        let option = new Option(displayTime, timeValue);
        timeSelect.add(option);
    }
</script>






















    <script>
        $(document).on('submit', '#jobapplicationRound3form', function(ev) {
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
                    $('#jobapplicationRound3formbtn').html(
                        '<i class="fa fa-spinner fa-spin"></i> Sending');
                    $('#page-loader').show();  
                },
                complete: function() {
                    $('#page-loader').hide(); 
                },
                success: function(response) {

                    console.log(response);

                    if (response.status == 300) {

                        $('.text-danger').text('');
                        $.each(response.message, function(key, err_value) {
                            $('#' + key + '_error').text(err_value[0]);
                        });

                        console.log(response.message);
                        $('#jobapplicationRound3formbtn').html('Send');
                        $('#page-loader').hide(); 
                         setTimeout(() => {
                           $('.text-danger').text('');
                        }, 5000);

                    } else if (response.status == 301) {
                        $('.text-danger').text('');
                        $('#error_error').text(response.message);
                        $('#jobapplicationRound3formbtn').html('Send');

                    } else if (response.status == 200) {
                        $('.text-danger').text('');
                        console.log(response.message);
                        swal({
                            text: response.message,
                            icon: "success",
                            button: "Ok",
                        });
                        $('#jobapplicationRound3formbtn').html('Done...');
                        setTimeout(() => {
                            window.location.href = window.location.href;
                        }, 2000);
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


    <script>
        $(document).on('submit', '#jobapplicationFinalconfirmationRound3', function(ev) {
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
                    $('#jobapplicationFinalconfirmationRound3btn').html(
                        '<i class="fa fa-spinner fa-spin"></i> Sending');
                    $('#page-loader').show();  
                },
                complete: function() {
                    $('#page-loader').hide();  
                },
                success: function(response) {

                    console.log(response);

                    if (response.status == 300) {

                        $('.text-danger').text('');
                        $.each(response.message, function(key, err_value) {
                            $('#' + key + '_error').text(err_value[0]);
                        });

                        console.log(response.message);
                        $('#jobapplicationFinalconfirmationRound3btn').html('Send');
                         $('#page-loader').hide();  
                          setTimeout(() => {
                             $('.text-danger').text('');
                        }, 5000);

                    } else if (response.status == 301) {
                        $('.text-danger').text('');
                        $('#error_error').text(response.message);
                        $('#jobapplicationFinalconfirmationRound3btn').html('Send');

                    } else if (response.status == 200) {
                        $('.text-danger').text('');
                        console.log(response.message);
                        swal({
                            text: response.message,
                            icon: "success",
                            button: "Ok",
                        });
                        $('#jobapplicationFinalconfirmationRound3btn').html('Done...');
                        setTimeout(() => {
                            window.location.href = window.location.href;
                        }, 2000);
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
