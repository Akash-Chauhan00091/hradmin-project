@extends('admin.layout')

@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Agents List</h6>
    
           
    <ul class="d-flex align-items-center gap-2">
        <li class="fw-medium">
            <a href="{{url('/admin/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                Dashboard
            </a>
        </li>
        <li>-</li>
        <li class="fw-medium">Agents List</li>
        <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i class="fa fa-arrow-left"></i> Back</a></li>
    </ul>
</div>


<div class="card basic-data-table">
    <div class="card-header">
        <div class="row">
            <div class="col-lg-6 col-6">
                <h5 class="card-title mb-0">Agents List</h5>
            </div>
            {{-- <div class="col-lg-6 col-6 text-end">
                <a href="{{url('/admin/third-party-agents-add')}}"
                    class="btn btn-primary border border-primary-600 text-sm btn-sm radius-8">
                    <i class="fa fa-plus"></i> Add
                </a>
            </div> --}}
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
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Password</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($agents)>0)
                    @foreach($agents as $key=>$agents)
                    <tr>
                        <td>
                            <div class="form-check style-check d-flex align-items-center">

                                <label class="form-check-label">
                                    {{ ++$key }}
                                </label>
                            </div>
                        </td>


                        <td>{{ $agents->name ?? '' }}</td>
                        <td>{{ $agents->email ?? '' }}</td>
                        <td>{{ $agents->phone ?? '' }}</td>
                        <td>{{ $agents->check_password ?? '' }}</td>
                        <td>
                            <div class="form-switch switch-success d-flex align-items-center gap-3">
                                <input class="form-check-input" type="checkbox" role="switch" id="switch3" @if($agents->status == 1) checked @endif() onclick="changeStatus({{$agents->id}}, 'thirdpartyverifications')">
                            </div>
                        </td>

                        <td>
                            <a href="{{url('/admin/third-party-agents-edit/'.$agents->id)}}"
                                class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                <i class="fa fa-edit"></i>
                            </a>
                            <a href="{{url('/admin/agent-admin-panel-access/'.$agents->id)}}" target="_blank"
                                  class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                             <i class="fa fa-key"></i>
                             </a>
                            {{-- <a href="javascript:void(0)" onclick="deleteRow({{$agents->id}}, 'admins')"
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

@include('admin.change-status')
@include('admin.delete-row')

@endsection()