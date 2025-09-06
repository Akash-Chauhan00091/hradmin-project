@extends('user.layout')

@section('content')



    <style>
        a#viewDetailsPageBtn {
            width: 100px;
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
            font-size: 1.2rem;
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

        .data_table_message {
            width: 200px !important;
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
        <h6 class="fw-semibold mb-0">Rejected Applications</h6>


        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/user/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Rejected Applications</li>
            <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
        </ul>
    </div>


    <div class="card basic-data-table">
        <div class="card-header">
            <div class="row">
                <div class="col-lg-6 col-12">
                    <h5 class="card-title mb-0">Rejected Applications List</h5>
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
                            <th scope="col">Name</th>
                            <th scope="col">Level</th>
                            <th scope="col">Message</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>

                        @if (count($jobapplications) > 0)
                            @foreach ($jobapplications as $key => $jobapplications)
                                <tr>
                                    <td>
                                        <div class="form-check style-check d-flex align-items-center">

                                            <label class="form-check-label">
                                                {{ ++$key }}
                                            </label>
                                        </div>
                                    </td>


                                    <td>{{ ucfirst($jobapplications->candidate_name) ?? '' }}
                                        ({{ $jobapplications->caste_category ?? '' }})<br>
                                        {{ $jobapplications->phone_number ?? '' }} <br> {{ $jobapplications->email ?? '' }}
                                        <br> <b>Position</b> : {{ $jobapplications->position_applied ?? '' }} </td>
                                    <td>
                                        <span class="text-red">
                                            @if ($jobapplications->reject_level == 0)
                                                Reject In HR Round
                                            @elseif($jobapplications->reject_level == 1)
                                                Reject In General Attribute Round
                                            @elseif($jobapplications->reject_level == 2)
                                                Reject In Department Question Paper Round
                                            @elseif($jobapplications->reject_level == 3)
                                                Reject In Final Round
                                            @endif 
                                        </span>
                                    </td>
                                    <td class="data_table_message">
                                        @php
                                            $message = $jobapplications->application_reject_message ?? '';
                                            $words = explode(' ', $message);
                                            $chunked = array_chunk($words, 15);
                                            $formattedMessage = '';

                                            foreach ($chunked as $chunk) {
                                                $formattedMessage .= implode(' ', $chunk) . '<br>';
                                            }
                                        @endphp
                                        {!! $formattedMessage !!}

                                    </td>

                                    <td>
                                        @if ($jobapplications->application_reject == 0)
                                            @if ($jobapplications->hr_confirm_round == 1)
                                                <b class="text-success">HR Round Completed</b>
                                            @endif
                                            <br>
                                            @if ($jobapplications->is_round_1_mail_sent == 1)
                                                @if (
                                                    $jobapplications['JobApplicationRound1']->is_round_1_completed == '' ||
                                                        $jobapplications['JobApplicationRound1']->is_round_1_completed == 0)
                                                    <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
                                                @elseif($jobapplications['JobApplicationRound1']->is_round_1_pass == 1)
                                                    <i class="fa fa-check-square-o  round_clear_check_box"
                                                        aria-hidden="true"></i>
                                                @elseif($jobapplications['JobApplicationRound1']->is_round_1_pass == 2)
                                                    <i class="fa fa-times text-danger  round_clear_check_box"
                                                        aria-hidden="true"></i>
                                                @endif
                                            @endif
                                            @if ($jobapplications->is_round_2_mail_sent == 1)
                                                @if (
                                                    $jobapplications['JobApplicationRound2']->is_round_2_completed == '' ||
                                                        $jobapplications['JobApplicationRound2']->is_round_2_completed == 0)
                                                    <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
                                                @elseif($jobapplications['JobApplicationRound2']->is_round_2_pass == 1)
                                                    <i class="fa fa-check-square-o  round_clear_check_box"
                                                        aria-hidden="true"></i>
                                                @elseif($jobapplications['JobApplicationRound2']->is_round_2_pass == 2)
                                                    <i class="fa fa-times text-danger  round_clear_check_box"
                                                        aria-hidden="true"></i>
                                                @endif
                                            @endif
                                            @if ($jobapplications->is_round_3_mail_sent == 1)
                                                @if (
                                                    $jobapplications['JobApplicationRound3']->is_round_3_completed == '' ||
                                                        $jobapplications['JobApplicationRound3']->is_round_3_completed == 0)
                                                    <i class="fa fa-ellipsis-h" aria-hidden="true"></i>
                                                @elseif($jobapplications['JobApplicationRound3']->is_round_3_pass == 1)
                                                    <i class="fa fa-check-square-o  round_clear_check_box"
                                                        aria-hidden="true"></i>
                                                @elseif($jobapplications['JobApplicationRound3']->is_round_3_pass == 2)
                                                    <i class="fa fa-times text-danger  round_clear_check_box"
                                                        aria-hidden="true"></i>
                                                @endif
                                            @endif 
                                        @else
                                            <i class="fa fa-times text-danger  round_clear_check_box"
                                                        aria-hidden="true"></i>
                                        @endif

                                    </td>


                                </tr>
                            @endforeach()
                        @endif()


                    </tbody>
                </table>
            </div>
        </div>
    </div>


@endsection()
