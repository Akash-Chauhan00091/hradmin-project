@extends('admin.layout')

@section('content')

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Vacancies</h6>


        <ul class="d-flex align-items-center gap-2"> 
            <li class="fw-medium">
                <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Vacancies</li>
            <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
        </ul>
    </div>


    <div class="card basic-data-table">
        <div class="card-header">
            <div class="row">
                <div class="col-lg-6 col-6">
                    <h5 class="card-title mb-0">Vacancy List</h5>
                </div>
                <div class="col-lg-6 col-6 text-end">
                    <a href="{{ url('/admin/vacancy/create') }}"
                        class="btn btn-primary border border-primary-600 text-sm btn-sm radius-8">
                        <i class="fa fa-plus"></i> Add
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
                            <th scope="col">Vacancy By</th>
                            <th scope="col">Name</th>
                            <th scope="col">Profile</th>
                            <th scope="col">Vacancies</th>
                            <th scope="col">Location</th>
                            <th scope="col">Experience</th>
                            <th scope="col">Salary Range</th>
                            <th scope="col">Open/Close</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (count($vacancy) > 0)
                            @foreach ($vacancy as $key => $vacancy)
                                <tr>
                                    <td>
                                        <div class="form-check style-check d-flex align-items-center">

                                            <label class="form-check-label">
                                                {{ ++$key }}
                                            </label>
                                        </div> 
                                    </td>
  
<td>{{ \App\Models\Admin::where('id',$vacancy->vacancy_generated_by_id_hr)->value('name') ?? '' }} {{ $vacancy->tl_user_name ?? '' }} <br> {{ $vacancy->tl_user_email ?? '' }} </td>
                                    <td>{{ $vacancy->jod_code ?? '' }} <br> {{ ucfirst($vacancy->job_title) ?? '' }}</td>
                                    <td>{{ App\Models\Department::where('id',$vacancy->department_id)->value('department_name') ?? '' }} <br> {{ App\Models\Designation::where('id',$vacancy->job_role)->value('designation_name') ?? '' }} <br> {{ App\Models\Qualification::where('id',$vacancy->minimum_qualification)->value('qualification_name') ?? '' }}</td>
                                    <td>{{ $vacancy->number_of_vacancies ?? '' }}</td>
                                    <td>{{ $vacancy->location ?? '' }}</td>
                                    <td>{{ $vacancy->experience_required ?? '' }}</td>
                                    <td>{{ $vacancy->salary_range ?? '' }}</td>
                                    <td><span class="text-success">{{ $vacancy->posting_date ?? '' }}</span><br><span class="text-danger">{{ $vacancy->application_deadline ?? '' }}</span></td>
                         
                                    <td> 
                                        @if($vacancy->is_vacancy_completed != 1)
                                        <div class="form-switch switch-success d-flex align-items-center gap-3">
                                            <input class="form-check-input" type="checkbox" role="switch" id="switch3" @if($vacancy->status == 1) checked @endif() onclick="changeStatus({{$vacancy->id}}, 'vacancies')">
                                        </div>
                                        @else 

                                        <button class="btn btn-success btn-sm">Hired</button>
                                        @endif
                                    </td>


                                    <td>
                                        <a href="{{ url('/admin/vacancy/' . $vacancy->id) }}" target="_blank"
                                            class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                            <i class="fa fa-print"></i>
                                        </a>
                                        @if($vacancy->is_vacancy_completed != 1)
                                        <a href="{{ url('/admin/vacancy/' . $vacancy->id . '/edit') }}"
                                            class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        @endif
                                        <a href="javascript:void(0)"
                                            onclick="deleteRow({{ $vacancy->id }}, 'vacancies')"
                                            class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                            <i class="fa fa-trash"></i>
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

@include('admin.change-status')
@include('admin.delete-row')

@endsection()
