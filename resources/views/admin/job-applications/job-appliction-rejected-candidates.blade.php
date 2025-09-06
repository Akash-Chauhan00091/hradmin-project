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
        .cart-icon-size{
            font-size: 1.5rem;
        }
        select {
    height: 2.1rem !important;
}

  .round_clear_check_box {
            color: green;
            font-size: 0.8rem;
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
        <h6 class="fw-semibold mb-0">Round 1</h6>


        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Round 1</li>
            <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
        </ul>
    </div>


    <div class="card basic-data-table">
        <div class="card-header">
            <div class="row">
                <div class="col-lg-6 col-12">
                    <h5 class="card-title mb-0">Candidate List</h5>
                </div>
                <div class="col-lg-6 col-12 text-end d-flex">

                   
 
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
                            <th scope="col">Comment</th>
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
                                    <td>{{ ucfirst($jobapplication->candidate_name) ?? '' }} ({{ $jobapplication->caste_category ?? '' }})<br> {{ $jobapplication->phone_number ?? '' }} <br> {{ $jobapplication->email ?? '' }} <br> <b>Position : {{ $jobapplication->position_applied ?? '' }}</b> </td>
                                    <td>{{ ucfirst($jobapplication->address) ?? '' }} <br>  {{ ucfirst($jobapplication->state) ?? '' }}  <br> ({{ ucfirst($jobapplication->nationality) ?? '' }})</td>
                                    <td>{{ $jobapplication->presently_employed ?? '' }}</td>
                                    <td>{{ $jobapplication->total_experience ?? '' }}, <br> <b>{{ ucfirst($jobapplication->last_position) ?? '' }}</b> </td>
                                    
                                    <td>
                                        @if($jobapplication->resume_cv)
                                        <a href="{{ asset($jobapplication->resume_cv) }}" target="_blank" class="text-success"><i class="fa fa-id-card-o cart-icon-size"  aria-hidden="true"></i> </a>
                                        @endif()  
                                    </td> 
                                    <td>{{ \Carbon\Carbon::parse($jobapplication->created_at)->format('d-m-Y') }}</td>
                                    <td> 
                                        @if($jobapplication->hr_confirm_round == 1)
                                        <i class="fa fa-check-square-o  round_clear_check_box"
                                            aria-hidden="true"></i>
                                        <b class="text-success">Verification Completed</b>
                                        @endif 
                                        @if($jobapplication->application_reject == 1 && $jobapplication->reject_level == 0)
                                        <i class="fa fa-times text-danger  round_clear_check_box"
                                                        aria-hidden="true"></i>
                                        <b class="text-danger">Rejected In Verification</b>
                                        @endif 
                                        <br>
                                        @if($jobapplication->is_round_1_mail_sent == 1)
                                            @if($jobapplication['JobApplicationRound1']->is_round_1_completed == "" || $jobapplication['JobApplicationRound1']->is_round_1_completed == 0)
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
                                        @if($jobapplication->is_round_2_mail_sent == 1)
                                            @if($jobapplication['JobApplicationRound2']->is_round_2_completed == "" || $jobapplication['JobApplicationRound2']->is_round_2_completed == 0)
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
                                        @if($jobapplication->is_round_3_mail_sent == 1)
                                            @if($jobapplication['JobApplicationRound3']->is_round_3_completed == "" || $jobapplication['JobApplicationRound3']->is_round_3_completed == 0)
                                            <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
                                            @elseif($jobapplication['JobApplicationRound3']->is_round_3_pass == 1)
                                             <i class="fa fa-check-square-o  round_clear_check_box"
                                                        aria-hidden="true"></i>
                                            <b class="text-success">Manager Level </b> 
                                            @elseif($jobapplication['JobApplicationRound3']->is_round_3_pass == 2)
                                              <i class="fa fa-times text-danger  round_clear_check_box"
                                                        aria-hidden="true"></i>
                                            <b class="text-danger">Manager Level </b> 
                                            @endif
                                        @endif


                                    </td>
                                    <td>
                                        {{ $jobapplication->final_comment ?? '' }}
                                    </td>
 
                                    <td>
                                        <a href="{{url('/admin/job-applications-test-papers-allot-and-status/'. $jobapplication->id )}}"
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



    

    @include('admin.delete-row')
@endsection()

@section('scripts')
    
@endsection
