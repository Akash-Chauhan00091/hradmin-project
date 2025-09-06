@extends('third-party-agent.layout')

@section('content')

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Candidates List</h6>
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/agent/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Candidates List</li>
        </ul>
    </div>

<div class="card basic-data-table">
        <div class="card-header">
            <div class="row">
                <div class="col-lg-6 col-12">
                    <h5 class="card-title mb-0">Onboard Candidates List</h5>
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
                            <th scope="col">Name</th>
                            <th></th>
                           
                            <th scope="col">Verification</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        @if (count($users) > 0)
                            @foreach ($users as $key => $users)
                                <tr class="@if($users->final_selection == 1) final_candidates_list @endif">
                                    <td>
                                        <div class="form-check style-check d-flex align-items-center">

                                            <label class="form-check-label">
                                                {{ ++$key }}
                                            </label>
                                        </div>
                                    </td>


                                    <td>{{ ucfirst($users->name) ?? '' }}
                                        ({{ $users->caste_category ?? '' }}) <br>
                                         {{ $users->phone_number ?? '' }} <br> 
                                    </td>
                                    <td>{{ $users->email ?? '' }} <br>
                                        <b>Position : {{ $users['jobApplication']->position_applied ?? '' }}</b></td>
                                    
                                   

                                   
                                    <td>
                                        <button class="btn btn-danger btn-sm">Pending</button>
                                        {{-- @if($users['jobApplication']->document_verification_completed == 1)
                                        <button class="btn btn-success btn-sm">Completed</button>
                                        @else
                                        <button class="btn btn-danger btn-sm">Pending</button>
                                        @endif --}}
                                    </td>
                                      
                                    <td>
                                       
                                        <a href="{{ route('candidate.document.details', [$users->id, $users->jobApplication->id,\App\Models\Userdocument::where('user_id', $users->id)->value('id')]) }}
                                            " target="_blank"
                                            class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        
                                      
                                       
                                    </td>
                                </tr>
                            @endforeach()
                        @endif()


                    </tbody> 
                </table>
            </div>
        </div>
    </div>

@endsection