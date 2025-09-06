@extends('user.layout')

@section('content')
    <style>
        .button_bg_success {
            background: linear-gradient(247deg, rgb(0 233 13 / 93%) 0.99%, rgb(102 255 132 / 28%) 97.77%);
            color: #fff !important;
        }

        .button_bg_success:hover {
            background: linear-gradient(247deg, rgb(0 184 10 / 93%) 0.99%, rgb(102 255 132) 97.77%);
            color: #fff !important;
        }

        .textarea_message p {
            font-size: 0.8rem !important;
        }

        li.pending_message_li {
            font-size: 0.8rem !important;
        }

        ul.testpaper_ul {
            margin-left: 1rem;
            margin-bottom: 0.5rem;
        }

        li.testpaper_li {
            font-size: 0.8rem;
        }

        h6.testpaper_main_hedding {
            font-size: 0.9rem !important;
        }

        h6.testpaper_sub_hedding {
            font-size: 0.8rem !important;
        }
        h6.text-md.mb-1.fw-semibold {
            font-size: 0.9rem !important;
        }
    </style>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Dashboard</h6>
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/user/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Dashboard</li>
        </ul>
    </div>


    <div class="row row-cols-xxxl-5 row-cols-lg-3 row-cols-sm-2 row-cols-1 gy-4">

        <a href="{{ url('/user/job-applications') }}">
            <div class="col">
                <div class="card shadow-none border bg-gradient-start-2 h-100">
                    <div class="card-body p-20">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <p class="fw-medium text-primary-light mb-1">Application Status</p>
                                <h6 class="mb-0">{{ $jobapplicationa ?? '' }}</h6>
                            </div>
                            <div
                                class="w-32-px h-32-px bg-purple rounded-circle d-flex justify-content-center align-items-center">
                                <iconify-icon icon="tabler:message-check" class="text-white text-lg mb-0">
                                </iconify-icon>
                            </div>
                        </div>

                    </div>
                </div><!-- card end -->
            </div>
        </a>
        <a href="{{ url('/user/latest-job-vacancies') }}">
            <div class="col">
                <div class="card shadow-none border bg-gradient-start-1 h-100">
                    <div class="card-body p-20">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <p class="fw-medium text-primary-light mb-1">Job Vanacny</p>
                                <h6 class="mb-0">{{ $vacancies ?? '' }}</h6>
                            </div>
                            <div
                                class="w-32-px h-32-px bg-success rounded-circle d-flex justify-content-center align-items-center">
                                <iconify-icon icon="tabler:bell" class="text-white text-lg mb-0">
                                </iconify-icon>
                            </div>
                        </div>

                    </div>
                </div><!-- card end -->
            </div>
        </a>
        <a href="{{ url('/user/job-rejected-applications') }}">
            <div class="col">
                <div class="card shadow-none border bg-gradient-start-5 h-100">
                    <div class="card-body p-20">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <p class="fw-medium text-primary-light mb-1">Rejected Applications</p>
                                <h6 class="mb-0">{{ $rejected_jobapplications ?? '' }}</h6>
                            </div>
                            <div
                                class="w-32-px h-32-px bg-red rounded-circle d-flex justify-content-center align-items-center">
                                <iconify-icon icon="tabler:bell" class="text-white text-lg mb-0">
                                </iconify-icon>
                            </div>
                        </div>

                    </div>
                </div><!-- card end -->
            </div>
        </a>
        @if (count($jobapplicationa_final_select) > 0)
            <a href="{{ url('/user/user-documents-submittion/' . $user->id . '/' . $jobapplicationa_data->id) }}">
                <div class="col">
                    <div class="card shadow-none border bg-gradient-start-1 h-100">
                        <div class="card-body p-20">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div>
                                    <p class="fw-medium text-primary-light mb-1">Documents Submittion & Profile Update</p>
                                    <h6 class="mb-0"></h6>
                                </div>
                                <div
                                    class="w-32-px h-32-px bg-success rounded-circle d-flex justify-content-center align-items-center">
                                    <iconify-icon icon="tabler:file" class="text-white text-lg mb-0">
                                    </iconify-icon>
                                </div>
                            </div> 

                        </div>
                    </div><!-- card end -->
                </div>
            </a>
        @endif
        @if (count($jobapplicationa_some_documents_pending) > 0)
            <a href="{{ url('/user/user-documents-update/' . $user->id . '/' . $jobapplicationa_data->id) }}">
                <div class="col">
                    <div class="card shadow-none border bg-gradient-start-1 h-100">
                        <div class="card-body p-20">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div>
                                    <p class="fw-medium text-primary-light mb-1">Documents Submittion</p>
                                    <h6 class="mb-0"></h6>
                                </div>
                                <div
                                    class="w-32-px h-32-px bg-success rounded-circle d-flex justify-content-center align-items-center">
                                    <iconify-icon icon="tabler:file" class="text-white text-lg mb-0">
                                    </iconify-icon>
                                </div>
                            </div>

                        </div>
                    </div><!-- card end -->
                </div>
            </a>
        @endif
        @if ($userdocument_pf_mail)
            <a href="{{ url('/user/user-documents-update/' . $user->id . '/' . $jobapplicationa_data->id) }}">
                <div class="col">
                    <div class="card shadow-none border bg-gradient-start-1 h-100">
                        <div class="card-body p-20">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div>
                                    <p class="fw-medium text-primary-light mb-1">Documents Submittion</p>
                                    <h6 class="mb-0"></h6>
                                </div>
                                <div
                                    class="w-32-px h-32-px bg-success rounded-circle d-flex justify-content-center align-items-center">
                                    <iconify-icon icon="tabler:file" class="text-white text-lg mb-0">
                                    </iconify-icon>
                                </div>
                            </div>

                        </div>
                    </div><!-- card end -->
                </div>
            </a>
        @endif
    </div>

    <!-- Notice board Start -->
    <div class="col-xxl-4 mt-3">
        <div class="card h-100">
            <div class="card-body p-24">
                <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between mb-20">
                    <h6 class="mb-2 fw-bold text-lg mb-0">Notice board</h6>

                </div>

                @foreach ($round1mails as $round1mails)
                    <div class="d-flex align-items-start gap-2 mb-20">
                        <div class="flex-grow-1">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h6 class="text-md mb-1 fw-semibold">Round 1 - HR Level Scheduled,</h6>
                                </div>
                                <div class="col-lg-6 text-end">
                                    <span
                                        class="text-sm text-secondary-light fw-normal">{{ \Carbon\Carbon::parse($round1mails->created_at)->format('d-m-Y, h:i A') }}</span>
                                </div>
                            </div>
 
                            <p class="text-sm text-secondary-light fw-medium mb-3">We have scheduled your Round 1 – HR Level
                                assessment, which will consist of two parts: a General Knowledge / Aptitude MCQ Test (5
                                minutes) and a Writing Task (20 minutes). The total duration is 25 minutes. Please read the
                                Important Notice for Candidates carefully before starting, as the test includes strict
                                plagiarism checks, time limits, and anti-cheating measures. Ensure you are fully prepared
                                and join on time for evaluation.
                                {{-- 🕒 Duration: 25 minutes once start<br> 
                                📅 Best of luck! --}}
                            </p>

                            <h6 class="testpaper_main_hedding">⚠ Important Notice for Candidates </h6>
                            <h6 class="testpaper_sub_hedding">1. Plagiarism & AI Detection</h6>
                            <ul class="testpaper_ul">
                                <li class="testpaper_li">. Do not copy-paste answers from any source.</li>
                                <li class="testpaper_li">. We use AI content detection tools to automatically identify
                                    AI-generated answers or copied text from Google and other websites.</li>
                                <li class="testpaper_li">. Any detected plagiarism or AI-generated content will lead to
                                    immediate disqualification.</li>
                                <li class="testpaper_li">. Write answers in your own words only.</li>
                            </ul>
                            <h6 class="testpaper_sub_hedding">2. Test Structure</h6>
                            <ul class="testpaper_ul">
                                <li class="testpaper_li">. Part 1: Multiple Choice Questions (20 questions, 5 minutes time
                                    limit).</li>
                                <li class="testpaper_li">. Part 2: Writing task (1 paragraph, 10 minutes time limit).</li>
                                <li class="testpaper_li">. The second part will unlock automatically after Part 1 is
                                    submitted.</li>
                            </ul>
                            <h6 class="testpaper_sub_hedding">3. Timing & Auto-Submission</h6>
                            <ul class="testpaper_ul">
                                <li class="testpaper_li">. Part 1 will auto-submit after 5 minutes.</li>
                                <li class="testpaper_li">. Once submitted, Part 1 will disappear and Part 2 will be
                                    displayed.</li>
                                <li class="testpaper_li">. Each part runs on a separate timer — once the timer ends, it
                                    auto-submits.</li>
                            </ul>
                            <h6 class="testpaper_sub_hedding">4. Anti-Cheating Rules</h6>
                            <ul class="testpaper_ul">
                                <li class="testpaper_li">. Switching tabs, reloading the page, or navigating away from the
                                    test will be detected automatically.</li>
                                <li class="testpaper_li">. If detected, you will be redirected to the home page and your
                                    result will be marked as FAIL.</li>
                            </ul>

                            @php
                                $r1id = $round1mails->general_question_paper;
                                $r1qid = App\Models\Generalquestionpapaer::where(
                                    'id',
                                    $round1mails->general_question_paper,
                                )->value('general_question_paper_code');
                                $r1aid = $round1mails->application_id;
                                $r1uid = $round1mails->user_id;
                            @endphp
                            <a href="{{ url('/user/general-question-set') }}?id={{ $r1id }}&qid={{ $r1qid }}&aid={{ $r1aid }}&uid={{ $r1uid }}"
                                class="button_bg_success text-primary-600  hover-text-white p-10 text-sm btn-sm px-5 py-5 radius-8 d-flex align-items-center justify-content-center mt-10 fw-medium gap-2 ">
                                Test Now
                                <iconify-icon icon="solar:alt-arrow-right-linear"
                                    class="icon text-xl line-height-1"></iconify-icon>
                            </a>

                        </div>
                    </div>
                @endforeach
                @foreach ($round2mails as $round2mails)
                    <div class="d-flex align-items-start gap-2 mb-20">
                        <div class="flex-grow-1">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h6 class="text-md mb-1 fw-semibold">Round 2 - Department Level Scheduled,</h6>
                                </div>
                                <div class="col-lg-6 text-end">
                                    <span
                                        class="text-sm text-secondary-light fw-normal">{{ \Carbon\Carbon::parse($round2mails->created_at)->format('d-F-Y, h:i A') }}</span>
                                </div>
                            </div>

                            <p class="text-sm text-secondary-light fw-medium mb-3">We have scheduled your Round 2 – Department Level assessment, which will consist of a Department-wise Multiple Choice Questions (MCQ) Test. The total duration is 10 minutes. Please read the Important Notice for Candidates carefully before starting, as the test includes strict plagiarism checks, time limits, and anti-cheating measures. Ensure you are fully prepared and join on time for evaluation.
                             
                            </p>

                            <h6 class="testpaper_main_hedding">⚠ Important Notice for Candidates </h6>
                            
                            <h6 class="testpaper_sub_hedding">1. Test Format</h6>
                            <ul class="testpaper_ul">
                                <li class="testpaper_li">. All questions are Multiple Choice Questions (MCQ).</li>
                                <li class="testpaper_li">. Time Limit: 10 minutes.</li>
                                <li class="testpaper_li">. The test will auto-submit when the timer ends.</li>
                            </ul>
                            <h6 class="testpaper_sub_hedding">2. Anti-Cheating Rules</h6>
                            <ul class="testpaper_ul">
                                <li class="testpaper_li">. Do not switch tabs, reload, or navigate away from the page.</li>
                                <li class="testpaper_li">. Any such action will result in a FAIL.</li>
                            </ul>
                            <h6 class="testpaper_sub_hedding">3. Before You Start</h6>
                            <ul class="testpaper_ul">
                                <li class="testpaper_li">. Ensure a stable internet connection.</li>
                                <li class="testpaper_li">. Read all questions carefully before answering.</li>
                            </ul>
                            
                            @php
                                $r2id = $round2mails->department_question_paper;
                                $r2qid = App\Models\Questionpaper::where(
                                    'id',
                                    $round2mails->department_question_paper,
                                )->value('question_paper_code');
                                $r2aid = $round2mails->application_id;
                                $r2uid = $round2mails->user_id;

                            @endphp
                            <a href="{{ url('/user/department-question-set') }}?id={{ $r2id }}&qid={{ $r2qid }}&aid={{ $r2aid }}&uid={{ $r2uid }}"
                                class="button_bg_success text-primary-600  hover-text-white p-10 text-sm btn-sm px-5 py-5 radius-8 d-flex align-items-center justify-content-center mt-10 fw-medium gap-2 ">
                                Test Now
                                <iconify-icon icon="solar:alt-arrow-right-linear"
                                    class="icon text-xl line-height-1"></iconify-icon>
                            </a>

                        </div>
                    </div>
                @endforeach
                @foreach ($round3mails as $round3mails)
                    <div class="d-flex align-items-start gap-2 mb-20">
                        <div class="flex-grow-1">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h6 class="text-md mb-1 fw-semibold">Round 3 - Manager Level Interview Scheduled,</h6>
                                </div>
                                <div class="col-lg-6 text-end">
                                    <span
                                        class="text-sm text-secondary-light fw-normal">{{ \Carbon\Carbon::parse($round3mails->created_at)->format('d-F-Y, h:i A') }}</span>
                                </div>
                            </div>

                            <div class="textarea_message">
                                <p class="text-sm text-secondary-light fw-medium mb-1 ">
                                    {!! $round3mails->round_3_message_input ?? '' !!}

                                </p>
                            </div>

                        </div>
                    </div>
                @endforeach
                @foreach ($jobapplicationa_final_select as $jobapplicationa_final_select)
                    <div class="d-flex align-items-start gap-2 mb-20">
                        <div class="flex-grow-1">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h6 class="text-md mb-1 fw-semibold">Document Update,</h6>
                                </div>
                                <div class="col-lg-6 text-end">
                                    <span
                                        class="text-sm text-secondary-light fw-normal">{{ \Carbon\Carbon::parse($jobapplicationa_final_select->updated_at)->format('d-F-Y, h:i A') }}</span>
                                </div>
                            </div>

                            <div class="textarea_message">
                                <p class="text-sm text-secondary-light fw-medium mb-1 ">
                                    {!! $jobapplicationa_final_select->final_mail_message ?? '' !!}

                                </p>
                            </div>

                        </div>
                    </div>
                @endforeach
                @foreach ($jobapplicationa_some_documents_pending as $jobapplicationa_some_documents_pending)
                    <div class="d-flex align-items-start gap-2 mb-20">
                        <div class="flex-grow-1">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h6 class="text-md mb-1 fw-semibold">Document Pending,</h6>
                                </div>
                                <div class="col-lg-6 text-end">
                                    <span
                                        class="text-sm text-secondary-light fw-normal">{{ \Carbon\Carbon::parse($jobapplicationa_some_documents_pending->updated_at)->format('d-F-Y, h:i A') }}</span>
                                </div>
                            </div>

                            <div class="textarea_message">
                                <p class="text-sm text-secondary-light fw-medium mb-1 ">
                                    {!! $jobapplicationa_some_documents_pending->is_document_pending_message ?? '' !!}

                                </p>
                            </div>

                        </div>
                    </div>
                @endforeach

                @if($userdocument_pf_mail)
                <div class="d-flex align-items-start gap-2 mb-20">
                        <div class="flex-grow-1">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h6 class="text-md mb-1 fw-semibold">PF & UAN Registration Link</h6>
                                </div>
                            </div> 

                            <div class="textarea_message">
                                <p class="text-sm text-secondary-light fw-medium mb-1 ">
                                    {!! $userdocument_pf_mail->uan_account_generate_steps_mail ?? '' !!}

                                </p>
                            </div>

                        </div>
                    </div>
                    @endif



            </div>
        </div>
    </div>
    <!-- Notice board End -->
@endsection()
