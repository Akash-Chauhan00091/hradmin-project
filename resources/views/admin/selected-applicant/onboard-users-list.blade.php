@extends('admin.layout')

@section('content')

   

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Onboard Candidates List</h6>

 
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Onboard Candidates List</li>
            <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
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
                            <th scope="col">HR</th>
                            <th scope="col">Name</th>
                            <th></th>
                            <th scope="col">Active/Inactive</th>
                            <th scope="col">Document Status</th>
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

<td>{{ \App\Models\Admin::where('id',$users['jobApplication']->hr_id)->value('name') ?? ''  }}</td>
                                    <td>{{ ucfirst($users->name) ?? '' }}
                                        ({{ $users->caste_category ?? '' }}) <br>
                                         {{ $users->phone_number ?? '' }} <br> 
                                    </td>
                                    <td>{{ $users->email ?? '' }} <br>
                                        <b>Position : {{ $users['jobApplication']->position_applied ?? '' }}</b></td>
                                    
                                   

                                    <td>
                                        @if($users->final_selection != 1)
                                        <div class="form-switch switch-success d-flex align-items-center gap-3">
                                            <input class="form-check-input" type="checkbox" role="switch" id="switch3" @if($users->profile_status == 1) checked @endif
                                                onclick="userActiveInactive({{ $users->id }}, 3)">
                                        </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($users['jobApplication']->document_verification_completed == 1)
                                        <button class="btn btn-success btn-sm">Completed</button>
                                        @else
                                        <button class="btn btn-danger btn-sm">Incomplete</button>
                                        @endif 
                                    </td>
                                      
                                    <td>
                                        
                                        <a href="{{url('/admin/user-admin-panel-access/'.$users->id)}}" target="_blank"
                                            class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                            <i class="fa fa-key"></i>
                                        </a>
                                        @if($users['jobApplication']->is_document_submitted == 1)
                                        <a href="{{url('/admin/user-document-details/'.$users->id .'/'.$users['jobApplication']->id )}}" target="_blank"
                                            class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        @endif
                                        <a href="{{url('/admin/user-appointment-letter/'.$users->id  .'/'.$users['jobApplication']->id)}}" target="_blank"
                                            class="w-32-px h-32-px bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center">
                                            <i class="fa fa-file"></i>
                                        </a>
                                        {{-- <a href="javascript:void(0)"
                                            onclick="deleteRow({{ $users->id }}, 'job_applications')"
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
    <script>
        function userActiveInactive(id, level) {
            // alert(id);
            $.ajax({
                url: '/admin/hr-set-user-active-inactive',
                type: 'POST', 
                beforeSend: function() {
                    $('#page-loader').show();  
                },
                complete: function() { 
                    $('#page-loader').hide(); 
                },
                data: {
                    id: id,
                    table: 'users',
                    _token: '{{ csrf_token() }}', 
                },
                success: function(response) {
                    if (response.status === 200) {
 
                        swal("Updated!", response.message, "success");
                        // setTimeout(() => {
                        //     window.location.href = window.location.href;
                        // }, 1000);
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
