@extends('admin.layout')

@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Dashboard</h6>
    <ul class="d-flex align-items-center gap-2">
        <li class="fw-medium">
            <a href="{{url('/admin/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                Dashboard
            </a>
        </li>
        <li>-</li>
        <li class="fw-medium">Dashboard</li>
    </ul>
</div>

<div class="row row-cols-xxxl-5 row-cols-lg-3 row-cols-sm-2 row-cols-1 gy-4">

    <a href="{{url('/admin/job-applications')}}">
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-5 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Total Applications</p>
                            <h6 class="mb-0">{{ $jobapplications ?? '' }}</h6>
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

    <a href="{{url('/admin/short-listed-candidates')}}"> 
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-2 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Short Listed Candidates</p>
                            <h6 class="mb-0">{{ $selected_applicant ?? '' }}</h6>
                        </div>
                        <div
                            class="w-32-px h-32-px bg-purple rounded-circle d-flex justify-content-center align-items-center">
                            <iconify-icon icon="fa-solid:award" class="text-white text-lg mb-0">
                            </iconify-icon>
                        </div>
                    </div> 

                </div>
            </div><!-- card end -->
        </div>  
    </a>
    <a href="{{url('/admin/onboard-users-list')}}">
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-1 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Total Users</p>
                            <h6 class="mb-0">{{ $users ?? '' }}</h6>
                        </div>
                        <div
                            class="w-32-px h-32-px bg-cyan rounded-circle d-flex justify-content-center align-items-center">
                            <iconify-icon icon="gridicons:multiple-users" class="text-white text-lg mb-0">
                            </iconify-icon>
                        </div>
                    </div>

                </div>
            </div><!-- card end -->
        </div>
    </a>

    <a href="{{url('admin/test-papers-and-vacancy-department')}}">
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-3 h-100"> 
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div> 
                            <p class="fw-medium text-primary-light mb-1">Test Papers & Vacancy Department
                            </p>
                            <h6 class="mb-0">Department ({{ $departments ?? '' }}), Designation ({{ $designation ?? '' }}), <br> Vacancy ({{ $vacancy ?? '' }}), General Questions ({{ $generalquestionpapaers ?? '' }}) </h6>
                        </div>
                        <div 
                            class="w-32-px h-32-px bg-info rounded-circle d-flex justify-content-center align-items-center">
                            <iconify-icon icon="solar:document-text-outline" class="text-white text-lg mb-0">
                            </iconify-icon>
                        </div>
                    </div>

                </div>
            </div><!-- card end -->
        </div>
    </a>


    @if($login_admin->role == 1)
    <a href="{{url('/admin/sub-hr-list')}}">
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-5 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Sub HR</p>
                            <h6 class="mb-0">{{ $subhr ?? '' }}</h6>
                        </div>
                        <div
                            class="w-32-px h-32-px bg-red rounded-circle d-flex justify-content-center align-items-center">
                            <iconify-icon icon="gridicons:multiple-users" class="text-white text-lg mb-0">
                            </iconify-icon>
                        </div>
                    </div>

                </div>
            </div><!-- card end -->
        </div>
    </a>
    @endif() 

    <a href="{{url('/admin/mail-format')}}">
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-2 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Mail Formats</p>
                            <h6 class="mb-0">{{ $mailformat ?? '' }}</h6>
                        </div>
                        <div
                            class="w-32-px h-32-px bg-purple rounded-circle d-flex justify-content-center align-items-center">
                            <iconify-icon icon="fa-solid:award" class="text-white text-lg mb-0">
                            </iconify-icon>
                        </div>
                    </div>

                </div>
            </div><!-- card end --> 
        </div>
    </a>

    <a href="{{url('/admin/third-party-verification')}}"> 
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-2 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Third Party Verification</p>
                            <h6 class="mb-0">{{ $selected_applicant ?? '' }}</h6>
                        </div>
                        <div
                            class="w-32-px h-32-px bg-purple rounded-circle d-flex justify-content-center align-items-center">
                            <iconify-icon icon="fa-solid:award" class="text-white text-lg mb-0">
                            </iconify-icon>
                        </div>
                    </div> 

                </div>
            </div><!-- card end -->
        </div>  
    </a>
    <a href="{{url('/admin/interviewerlist')}}">
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-1 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Interviewer List</p>
                            <h6 class="mb-0">{{ $interviewerlist ?? '' }}</h6>
                        </div>
                        <div
                            class="w-32-px h-32-px bg-cyan rounded-circle d-flex justify-content-center align-items-center">
                            <iconify-icon icon="gridicons:multiple-users" class="text-white text-lg mb-0">
                            </iconify-icon>
                        </div>
                    </div>

                </div>
            </div><!-- card end -->
        </div>
    </a>


</div>


@endsection()