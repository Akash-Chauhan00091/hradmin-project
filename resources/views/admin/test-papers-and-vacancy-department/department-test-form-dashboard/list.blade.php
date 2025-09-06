@extends('admin.layout')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Department Test Forms</h6>
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Department Test Forms</li>
            <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
        </ul>
    </div>


    <div class="col-lg-12">
        <div class="card h-100">
            <div class="card-body p-24">

                @if(count($department) > 0)
                @foreach($department as $department)

                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">{{ ucwords(strtolower($department->department_name)) ?? '' }}</label>
                <div class="row mb-3">   

                    @php 
                    $designation = App\Models\Designation::where('department_id',$department->id)->get();
                    @endphp 
                     
                     @foreach($designation as $designation) 

                     @php 
                     $question = App\Models\Questionpaper::where('department_id',$department->id)->where('designation_id',$designation->id)->count();
                     @endphp

                    <div class="col-lg-4 mb-3">
                        <div class="card shadow-none border bg-gradient-start-1 h-100">
                            <a href="{{url('/admin/department/'.$department->id .'/question-papers-list/'.$designation->id)}}">
                                <div class="card-body p-20">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                        <div>
                                            <p class="fw-medium text-primary-light mb-1">{{ $designation->designation_name ?? '' }}</p>

                                            <h6 class="mb-0">{{ $question ?? '' }}</h6>
                                        </div>
                                        <div
                                            class="w-32-px h-32-px bg-cyan rounded-circle d-flex justify-content-center align-items-center">
                                            <i class="fa fa-pencil-square-o text-white text-lg mb-0" aria-hidden="true"></i>
                                        </div>
                                    </div>

                                </div>
                            </a>
                        </div><!-- card end -->
                    </div>
                    @endforeach
                </div>
                @endforeach
                @endif



            </div>
        </div>
    </div>

    <div class="row row-cols-xxxl-5 row-cols-lg-3 row-cols-sm-2 row-cols-1 gy-4">

    </div>
@endsection()
