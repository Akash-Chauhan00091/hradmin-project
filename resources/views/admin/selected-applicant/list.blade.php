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
        <h6 class="fw-semibold mb-0">Short Listed Candidates</h6>


        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Short Listed Candidates</li>
            <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
        </ul>
    </div>


    <div class="card basic-data-table">
        <div class="card-header">
            <div class="row">
                <div class="col-lg-6 col-12">
                    <h5 class="card-title mb-0">Short Listed Candidates</h5>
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
                            <th scope="col">Experience</th>
                            <th scope="col">Working</th> 
                            <th scope="col">Apply Date</th>
                            <th scope="col">R1</th>
                            <th scope="col">R2</th>
                            <th scope="col">R3</th>
                            <th scope="col">Average</th>
                            <th scope="col">Status</th>
                            <th scope="col">Result</th>
                            <th scope="col">Final Selection</th>
                        </tr>
                    </thead>
                    <tbody>

                        @if (count($selected_list) > 0)
                            @foreach ($selected_list as $key => $selected_list)
                                <tr class="@if($selected_list->final_selection == 1) final_candidates_list @endif">
                                    <td>
                                        <div class="form-check style-check d-flex align-items-center">

                                            <label class="form-check-label">
                                                {{ ++$key }}
                                            </label>
                                        </div> 
                                    </td>

<td>{{ \App\Models\Admin::where('id',$selected_list->hr_id)->value('name') ?? '' }}</td>
                                    <td>{{ ucfirst($selected_list->candidate_name) ?? '' }}
                                        ({{ $selected_list->caste_category ?? '' }})
                                        <br>
                                        {{ $selected_list->phone_number ?? '' }} <br> {{ $selected_list->email ?? '' }} <br>
                                        <b>Position : {{ $selected_list->position_applied ?? '' }}</b>
                                    </td>
                                    <td>{{ $selected_list->total_experience ?? '' }}, <br>
                                        <b>{{ ucfirst($selected_list->last_position) ?? '' }}</b>, <br>
                                        @if ($selected_list->resume_cv)
                                            <a href="{{ asset($selected_list->resume_cv) }}" target="_blank"
                                                class="text-success"><i class="fa fa-id-card-o cart-icon-size"
                                                    aria-hidden="true"></i> </a>
                                        @endif()
                                    </td>
                                    <td>{{ $selected_list->presently_employed ?? '' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($selected_list->created_at)->format('d-m-Y') }}</td>
                                    <td>{{ $selected_list['finalRoundResult']->round_1_result ?? '' }}/{{ $selected_list['finalRoundResult']->round_1_total_question ?? '' }}
                                    </td>
                                    <td>{{ $selected_list['finalRoundResult']->round_2_result ?? '' }}/{{ $selected_list['finalRoundResult']->round_2_total_question ?? '' }}
                                    </td>
                                    <td>{{ $selected_list['finalRoundResult']->round_3_rating ?? '' }}/25</td>
                                    <td>

                                        @php
                                            $r1 = $selected_list['finalRoundResult']->round_1_result ?? 0;
                                            $r1_total = $selected_list['finalRoundResult']->round_1_total_question ?? 0;

                                            $r2 = $selected_list['finalRoundResult']->round_2_result ?? 0;
                                            $r2_total = $selected_list['finalRoundResult']->round_2_total_question ?? 0;

                                            $r3 = $selected_list['finalRoundResult']->round_3_rating ?? 0;
                                            $r3_total = 25;

                                            $total_obtained = $r1 + $r2 + $r3;
                                            $total_possible =
                                                ($r1_total > 0 ? $r1_total : 0) +
                                                ($r2_total > 0 ? $r2_total : 0) +
                                                $r3_total;

                                            $average_percent =
                                                $total_possible > 0
                                                    ? round(($total_obtained / $total_possible) * 100, 2)
                                                    : 0;

                                            // Color logic
                                            if ($average_percent >= 85) {
                                                $color = 'green';
                                            } elseif ($average_percent >= 75) {
                                                $color = 'orange'; // or yellow
                                            } else {
                                                $color = 'red';
                                            }
                                        @endphp
                                        <span style="color: {{ $color }};"><b>{{ $average_percent }}%</b></span>

                                    </td>

                                    <td>
                                        @if($selected_list->final_selection != 1)
                                        @if ($selected_list['finalRoundResult']->final_result == 1)
                                            <button class="btn btn-success btn-sm">Pass</button>
                                        @endif 
                                        @else
                                        <button class="btn btn-success btn-sm">Hired</button>
                                        @endif
                                    </td>
                                       <td>
                                        <a href="{{ url('/admin/job-applications-test-papers-allot-and-status/' . $selected_list->id) }}"
                                            class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                       
                                    </td>
                                    <td>
                                        @if($selected_list->final_selection != 1)
                                        <div class="form-switch switch-success d-flex align-items-center gap-3">
                                            <input class="form-check-input" type="checkbox" role="switch" id="switch3"
                                                onclick="finalCandidateSelect({{ $selected_list->id }}, 3)">
                                        </div>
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

    @include('admin.delete-row')
@endsection()


@section('scripts')
    <script>
        function finalCandidateSelect(id, level) {
            // alert(id); 
            $.ajax({ 
                url: '/admin/job-applications-final-candidate-select',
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
 
                        swal("Updated!", response.message, "success");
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
@endsection
