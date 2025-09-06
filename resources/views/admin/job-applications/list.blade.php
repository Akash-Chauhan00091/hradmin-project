@extends('admin.layout')

@section('content')

    <style>
        a#viewDetailsPageBtn {
            width: 103px;
            height: 30px;
        }

        a#copyUrlPageBtn {
            width: 162px;
            height: 30px;
        }

        .cart-icon-size {
            font-size: 1.5rem;
        }

        select {
            height: 2.1rem !important;
        }

        .round_clear_check_box {
            color: green;
            font-size: 0.8rem;
        }
        .card.shadow-none.border.bg-gradient-start-1.h-100 {
            height: 100px !important;
        }

        @media screen and (min-device-width: 320px) and (max-device-width: 768px) {
            a#viewDetailsPageBtn {
                width: 100px;
                height: auto;
            }

            a#copyUrlPageBtn {
                width: 162px;
                height: auto;
            }

        }
    </style>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Job Applications</h6>


        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Job Applications</li>
            <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
        </ul>
    </div>


    <div class="card basic-data-table">
        <div class="card-header">
            <div class="row">
                <div class="col-lg-6 col-12">
                    <h5 class="card-title mb-0">Application List</h5>
                </div>
                <div class="col-lg-6 col-12 text-end d-flex">

                    <select name="department_id" class="form-control select2-department" id="selectedDepartment">
                        <option value="">Department Wise Application Forms</option>
                        @foreach ($vacancy as $item)
                            <option value="{{ $item->jod_code }}" class="option_classes">{{ $item->job_title ?? '' }}
                            </option>
                        @endforeach
                    </select>

                    &nbsp;

                    <a href="#" id="viewDetailsPageBtn"
                        class="btn btn-primary border border-primary-600 text-sm btn-sm radius-8 ms-2 d-none"
                        target="_blank">
                        <i class="fa fa-eye"></i> Page
                    </a>

                    <a href="#" id="copyUrlPageBtn"
                        class="btn btn-primary border border-primary-600 text-sm btn-sm radius-8 ms-2 d-none">
                        <i class="fa fa-copy"></i> Copy URL
                    </a>


                </div>
            </div>

        </div>
        <div class="card-body">
            <div class="table-responsive">

                <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
                    <thead>
                        <tr>
                            <th scope="col">
                                <div class="form-check style-check d-flex align-items-center">

                                    <label class="form-check-label">
                                        S.L
                                    </label>
                                </div>
                            </th>
                            <th scope="col">HR</th>
                            <th scope="col">Name</th>
                            <th scope="col">Address/Nationality</th>
                            <th scope="col">Employed</th>
                            <th scope="col">Experience</th>
                            <th scope="col">Resume</th>
                            <th scope="col">Apply Date</th>
                            <th scope="col">Score</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        @if (count($jobapplication) > 0)
                            @foreach ($jobapplication as $key => $jobapplication)
                                <tr>
                                    <td>
                                        <div class="form-check style-check d-flex align-items-center">

                                            <label class="form-check-label">
                                                {{ ++$key }}
                                            </label>
                                        </div>
                                    </td>

                                    <td>{{ \App\Models\Admin::where('id',$jobapplication->hr_id)->value('name') ?? '' }}</td>

                                    <td>{{ ucfirst($jobapplication->candidate_name) ?? '' }}
                                        ({{ $jobapplication->caste_category ?? '' }})
                                        <br>
                                        {{ $jobapplication->phone_number ?? '' }} <br> {{ $jobapplication->email ?? '' }}
                                        <br> <b>Position : {{ $jobapplication->position_applied ?? '' }}</b>
                                    </td>
                                    <td>{{ ucfirst($jobapplication->address) ?? '' }} <br> {{ ucfirst($jobapplication->state) ?? '' }}  <br>
                                        ({{ ucfirst($jobapplication->nationality) ?? '' }})</td>
                                    <td>{{ $jobapplication->presently_employed ?? '' }}</td>
                                    <td>{{ $jobapplication->total_experience ?? '' }}, <br>
                                        <b>{{ ucfirst($jobapplication->last_position) ?? '' }}</b>
                                    </td>

                                    <td>
                                        @if ($jobapplication->resume_cv)
                                            <a href="{{ asset($jobapplication->resume_cv) }}" target="_blank"
                                                class="text-success"><i class="fa fa-id-card-o cart-icon-size"
                                                    aria-hidden="true"></i> </a>
                                        @endif()
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($jobapplication->created_at)->format('d-m-Y') }}</td>
                                    <td>
                                        @if ($jobapplication->hr_confirm_round == 1)
                                        <i class="fa fa-check-square-o  round_clear_check_box"
                                            aria-hidden="true"></i>
                                            <b class="text-success">Verification Completed</b>
                                        @endif
                                        <br>
                                        @if ($jobapplication->is_round_1_mail_sent == 1)
                                            @if (
                                                $jobapplication['JobApplicationRound1']->is_round_1_completed == '' ||
                                                    $jobapplication['JobApplicationRound1']->is_round_1_completed == 0)
                                                <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
                                            @elseif($jobapplication['JobApplicationRound1']->is_round_1_pass == 1)
                                            <i class="fa fa-check-square-o  round_clear_check_box"
                                            aria-hidden="true"></i>
                                            <b class="text-success">Hr Level </b> 
                                            @elseif($jobapplication['JobApplicationRound1']->is_round_1_pass == 2)
                                                <i class="fa fa-times text-danger  round_clear_check_box"
                                                    aria-hidden="true"></i>
                                            <b class="text-danger">Hr Level </b> 
                                            @endif
                                        @endif <br>
                                        @if ($jobapplication->is_round_2_mail_sent == 1)
                                            @if (
                                                $jobapplication['JobApplicationRound2']->is_round_2_completed == '' ||
                                                    $jobapplication['JobApplicationRound2']->is_round_2_completed == 0)
                                                <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
                                            @elseif($jobapplication['JobApplicationRound2']->is_round_2_pass == 1)
                                                <i class="fa fa-check-square-o  round_clear_check_box"
                                                    aria-hidden="true"></i>
                                            <b class="text-success">Department Level </b> 
                                            @elseif($jobapplication['JobApplicationRound2']->is_round_2_pass == 2)
                                                <i class="fa fa-times text-danger  round_clear_check_box"
                                                    aria-hidden="true"></i>
                                            <b class="text-danger">Department Level </b> 
                                            @endif
                                        @endif <br> 
                                        @if ($jobapplication->is_round_3_mail_sent == 1)
                                            @if (
                                                $jobapplication['JobApplicationRound3']->is_round_3_completed == '' ||
                                                    $jobapplication['JobApplicationRound3']->is_round_3_completed == 0)
                                                <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
                                            @elseif($jobapplication['JobApplicationRound3']->is_round_3_pass == 1)
                                                <i class="fa fa-check-square-o  round_clear_check_box"
                                                    aria-hidden="true"></i>
                                            @elseif($jobapplication['JobApplicationRound3']->is_round_3_pass == 2)
                                                <i class="fa fa-times text-danger  round_clear_check_box"
                                                    aria-hidden="true"></i>
                                            @endif
                                        @endif


                                    </td>

                                    <td>
                                        <a href="{{ url('/admin/job-applications-test-papers-allot-and-status/' . $jobapplication->id) }}"
                                            class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                            <i class="fa fa-list"></i>
                                        </a>
                                        {{-- <a href="javascript:void(0)"
                                            onclick="deleteRow({{ $jobapplication->id }}, 'job_applications')"
                                            class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                            <i class="fa fa-trash"></i>
                                        </a> --}}
                                    </td>
                                </tr>
                            @endforeach()
                        @endif()


                    </tbody>
                </table>
            </div>
        </div>
    </div>




    <div class="row row-cols-xxxl-5 row-cols-lg-3 row-cols-sm-2 row-cols-1 gy-4 mt-4">

        <a href="{{ url('/admin/job-appliction-hr-round-candidates-selected') }}">
            <div class="col">
                <div class="card shadow-none border bg-gradient-start-1 h-100">
                    <div class="card-body p-20">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <p class="fw-medium text-primary-light mb-1">Verified Candidate List</p>
                                @php
                                    $hrconfirmCandidates = App\Models\JobApplication::with(
                                        'JobApplicationRound1',
                                        'JobApplicationRound2',
                                        'JobApplicationRound3',
                                    )
                                        ->where('hr_confirm_round', 1)
                                        ->where('application_reject', 0)
                                        ->where(function ($query) {
                                            $query
                                                ->whereHas('JobApplicationRound1', function ($q) {
                                                    $q->where(function ($subQ) {
                                                        $subQ
                                                            ->whereNull('is_round_1_pass')
                                                            ->orWhere('is_round_1_pass', 0);
                                                    });
                                                })
                                                ->orWhereDoesntHave('JobApplicationRound1');
                                        })
                                        ->count();

                                @endphp
                                <h6 class="mb-0">{{ $hrconfirmCandidates ?? '' }}</h6>
                            </div>
                            <div
                                class="w-32-px h-32-px bg-success rounded-circle d-flex justify-content-center align-items-center">
                                <iconify-icon icon="tabler:message-check" class="text-white text-lg mb-0">
                                </iconify-icon>
                            </div>
                        </div>

                    </div>
                </div><!-- card end -->
            </div>
        </a>
        <a href="{{ url('/admin/job-appliction-round-1-candidates-selected') }}">
            <div class="col">
                <div class="card shadow-none border bg-gradient-start-1 h-100">
                    <div class="card-body p-20">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <p class="fw-medium text-primary-light mb-1">Round 1 - HR Level Short listed Candidates</p>
                                @php
                                    $round1confirmcandidates = App\Models\JobApplication::with(
                                        'JobApplicationRound1',
                                        'JobApplicationRound2',
                                        'JobApplicationRound3',
                                    )
                                        ->where('is_round_1_mail_sent', 1)
                                        ->where('application_reject', 0)
                                        ->whereHas('JobApplicationRound1', function ($query) {
                                            $query->where('is_round_1_pass', 1);
                                        })
                                        ->where(function ($query) {
                                            $query
                                                ->whereHas('JobApplicationRound2', function ($q) {
                                                    $q->where('is_round_2_pass', 0);
                                                })
                                                ->orWhereDoesntHave('JobApplicationRound2'); // Include if Round 2 is not started
                                        })
                                        ->count();

                                @endphp
                                <h6 class="mb-0">{{ $round1confirmcandidates ?? '' }}</h6>
                            </div>
                            <div
                                class="w-32-px h-32-px bg-success rounded-circle d-flex justify-content-center align-items-center">
                                <iconify-icon icon="tabler:message-check" class="text-white text-lg mb-0">
                                </iconify-icon>
                            </div>
                        </div>

                    </div>
                </div><!-- card end -->
            </div>
        </a>
        <a href="{{ url('/admin/job-appliction-round-2-candidates-selected') }}">
            <div class="col">
                <div class="card shadow-none border bg-gradient-start-1 h-100">
                    <div class="card-body p-20">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <p class="fw-medium text-primary-light mb-1">Round 2 - Department Level Short <br> listed Candidates</p>
                                @php
                                    $round2confirmcandidates = App\Models\JobApplication::with(
                                        'JobApplicationRound1',
                                        'JobApplicationRound2',
                                        'JobApplicationRound3',
                                    )
                                        ->where('is_round_2_mail_sent', 1) // Round 2 mail sent
                                        ->where('application_reject', 0) // Not rejected
                                        ->whereHas('JobApplicationRound2', function ($query) {
                                            $query->where('is_round_2_pass', 1); // Passed Round 2
                                        })
                                        ->where(function ($query) {
                                            $query
                                                ->whereHas('JobApplicationRound3', function ($q) {
                                                    $q->where('is_round_3_pass', 0); // Failed Round 3
                                                })
                                                ->orWhereDoesntHave('JobApplicationRound3'); // Or hasn't entered Round 3 yet
                                        })
                                        ->count();

                                @endphp
                                <h6 class="mb-0">{{ $round2confirmcandidates ?? '' }}</h6>
                            </div>
                            <div
                                class="w-32-px h-32-px bg-success rounded-circle d-flex justify-content-center align-items-center">
                                <iconify-icon icon="tabler:message-check" class="text-white text-lg mb-0">
                                </iconify-icon>
                            </div>
                        </div>

                    </div>
                </div><!-- card end -->
            </div>
        </a>
        <a href="{{ url('/admin/short-listed-candidates') }}">
            <div class="col">
                <div class="card shadow-none border bg-gradient-start-1 h-100">
                    <div class="card-body p-20">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <p class="fw-medium text-primary-light mb-1">Round 3 - Manager Level Short <br> listed Candidates</p>
                                @php 
                                    $round3confirmcandidates = App\Models\JobApplication::with(
                                        'JobApplicationRound1',
                                        'JobApplicationRound2',
                                        'JobApplicationRound3',
                                    )
                                        ->where('is_round_3_mail_sent', 1)
                                        ->where('application_reject', 0) // check null in job_applications table
                                        ->whereHas('JobApplicationRound3', function ($query) {
                                            $query->where('is_round_3_pass', 1); // check is_round_1_pass = 1 in round1 table
                                        })
                                        ->count();

                                @endphp
                                <h6 class="mb-0">{{ $round3confirmcandidates ?? '' }}</h6>
                            </div>
                            <div
                                class="w-32-px h-32-px bg-success rounded-circle d-flex justify-content-center align-items-center">
                                <iconify-icon icon="tabler:message-check" class="text-white text-lg mb-0">
                                </iconify-icon>
                            </div>
                        </div>

                    </div>
                </div><!-- card end -->
            </div>
        </a>
        <a href="{{ url('/admin/job-appliction-rejected-candidates') }}">
            <div class="col">
                <div class="card shadow-none border bg-gradient-start-5 h-100">
                    <div class="card-body p-20">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <p class="fw-medium text-primary-light mb-1">Rejected Canditates</p>
                                @php
                                    $hrrejectcandidates = DB::table('job_applications')
                                        ->where(['is_candidate_pass' => 2])
                                        ->count(); 
                                @endphp
                                <h6 class="mb-0">{{ $hrrejectcandidates ?? '' }}</h6>
                            </div>
                            <div
                                class="w-32-px h-32-px bg-red rounded-circle d-flex justify-content-center align-items-center">
                                <iconify-icon icon="tabler:message-check" class="text-white text-lg mb-0">
                                </iconify-icon>
                            </div>
                        </div>

                    </div>
                </div><!-- card end -->
            </div>
        </a>
        
    </div>




 
    @include('admin.delete-row')
@endsection()

@section('scripts')
@php 
   $loginid = Session::get('admin_logged_id');
   $login_HR = DB::table('admins')->where('id',$loginid)->first();
@endphp
    <script>
        $(document).ready(function() {
            $('#selectedDepartment').on('change', function() {
                let selectedId = $(this).val();
                let loginUniqueId = "{{ $login_HR->unique_id }}"; // Blade → JS                

                if (selectedId) {
                    let url = `/job-applications/${selectedId}/fill-details/${loginUniqueId}`;

                    // Set URL on both buttons
                    $('#viewDetailsPageBtn').attr('href', url).removeClass('d-none');
                    $('#copyUrlPageBtn').attr('data-url', url).removeClass('d-none');
                } else {
                    $('#viewDetailsPageBtn').addClass('d-none').attr('href', '#');
                    $('#copyUrlPageBtn').addClass('d-none').attr('data-url', '');
                }
            });

            // Copy to clipboard on button click
            $('#copyUrlPageBtn').on('click', function(e) {
                e.preventDefault();
                let url = $(this).attr('data-url');

                if (url) {
                    navigator.clipboard.writeText(window.location.origin + url)
                        .then(() => {
                            swal({
                                text: "URL copied to clipboard!",
                                icon: "success",
                                button: "OK",
                            });
                        })
                        .catch(() => {
                            swal({
                                text: "Failed to copy URL.",
                                icon: "error",
                                button: "OK",
                            });
                        });
                }

            });
        });
    </script>





    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('posting_date').setAttribute('min', today);
            document.getElementById('application_deadline_date').setAttribute('min', today);
        });
    </script>

    <!-- jQuery (required for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.select2-department').select2({
                placeholder: "Department Wise Application Forms",
                allowClear: true,
                width: '100%'
            });
        });
    </script>
@endsection
