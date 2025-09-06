@extends('admin.layout')

@section('content')


<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Test Papers & Vacancy Department</h6>
    <ul class="d-flex align-items-center gap-2">
        <li class="fw-medium">
            <a href="{{url('/admin/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                Dashboard
            </a>
        </li>
        <li>-</li>
        <li class="fw-medium">Test Papers & Vacancy Department</li>
        <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i class="fa fa-arrow-left"></i> Back</a></li>
    </ul>
</div>


<div class="row row-cols-xxxl-5 row-cols-lg-3 row-cols-sm-2 row-cols-1 gy-4">

    <a href="{{url('/admin/department')}}">
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-5 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Departments</p>
                            <h6 class="mb-0">{{ $department ?? '' }}</h6>
                        </div>
                        <div
                            class="w-32-px h-32-px bg-red rounded-circle d-flex justify-content-center align-items-center">
                            <i class="fa fa-sitemap text-white text-lg mb-0" aria-hidden="true"></i>
                        </div>
                    </div>

                </div>
            </div><!-- card end -->
        </div>
    </a>
 
    <a href="{{url('/admin/designation')}}">
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-2 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Designation/Position</p>
                            <h6 class="mb-0">{{ $designation ?? '' }}</h6>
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
    {{-- <a href="{{url('admin/qualification')}}">
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-1 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Qualifications</p>
                            <h6 class="mb-0">{{ $qualification ?? '' }}</h6>
                        </div>
                        <div
                            class="w-32-px h-32-px bg-cyan rounded-circle d-flex justify-content-center align-items-center">
                            <i class="fa fa-graduation-cap text-white text-lg mb-0" aria-hidden="true"></i>
                        </div>
                    </div>

                </div>
            </div><!-- card end -->
        </div>
    </a> --}}

    

    
    <a href="{{url('/admin/vacancy')}}">
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-5 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Vacancy</p>
                            <h6 class="mb-0">{{ $vacancy ?? '' }}</h6>
                        </div>
                        <div
                            class="w-32-px h-32-px bg-red rounded-circle d-flex justify-content-center align-items-center">
                            <i class="fa fa-bell-o text-white text-lg mb-0"></i>
                          
                        </div>
                    </div>

                </div>
            </div><!-- card end --> 
        </div>
    </a>

    <a href="{{url('/admin/general-question-paper')}}">
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-3 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">General Question Papers
                            </p>
                            <h6 class="mb-0">{{ $gneralquestionpapaer ?? '' }}</h6>
                        </div>
                        <div
                            class="w-32-px h-32-px bg-info rounded-circle d-flex justify-content-center align-items-center">
                            <i class="fa fa-pencil-square-o text-white text-lg mb-0" aria-hidden="true"></i>
                        </div>
                    </div>
 
                </div>
            </div><!-- card end -->
        </div>
    </a> 

   
    <a href="{{url('/admin/department-test-form-dashboard')}}"> 
        <div class="col">
            <div class="card shadow-none border bg-gradient-start-2 h-100">
                <div class="card-body p-20">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <p class="fw-medium text-primary-light mb-1">Department Test Forms</p>
                            <h6 class="mb-0">@if($department) Department ({{ $department ?? '' }}), Papers ({{ App\Models\Questionpaper::count()?? '' }}) @endif</h6>
                        </div>
                        <div
                            class="w-32-px h-32-px bg-purple rounded-circle d-flex justify-content-center align-items-center">
                            <i class="fa fa-pencil-square-o text-white text-lg mb-0" aria-hidden="true"></i>
                        </div>
                    </div>

                </div>
            </div><!-- card end -->
        </div>
    </a>


</div>


@endsection()