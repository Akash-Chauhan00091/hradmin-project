@extends('user.layout')

@section('content')
    <style>
        img.w-100.object-fit-cover {
            height: 30px;
        }

        .vacancy_header_section {
            background: linear-gradient(247deg, rgb(233 160 0 / 75%) 0.99%, rgb(255 74 13 / 38%) 97.77%);
            width: 100%;
            height: 30px;
        }
        .vacancy_header_section_success {
            background: linear-gradient(247deg, rgb(0 233 13 / 93%) 0.99%, rgb(102 255 132 / 28%) 97.77%);
            width: 100%;
            height: 30px;
        }

        .button_bg_orange {
            background: linear-gradient(247deg, rgb(233 160 0 / 75%) 0.99%, rgb(255 74 13 / 38%) 97.77%);
            color: #fff !important;
            width: 100%;
        }

        .button_bg_orange:hover {
            background: linear-gradient(247deg, rgb(233 160 0) 0.99%, rgb(255 74 13) 97.77%);
            color: #fff !important;
            width: 100%;
        }

        .button_bg_success {
            background: linear-gradient(247deg, rgb(0 233 13 / 93%) 0.99%, rgb(102 255 132 / 28%) 97.77%);
            color: #fff !important;
        }

        .button_bg_success:hover {
            background: linear-gradient(247deg, rgb(0 184 10 / 93%) 0.99%, rgb(102 255 132) 97.77%);
            color: #fff !important;
        }

        span.vacancy_text_area {
            background: linear-gradient(60deg, #FF460C 14.24%, #FDAC0E 86.64%);
            color: #fff;
            border-radius: 50%;
            padding: 0px 0px 0px 0px;
            width: 50px;
            height: 50px;
            font-size: 1.8rem !important;
            text-align: center;
            margin-top: 2rem !important;
        }
        h4.modal-title {
    font-size: 1rem !important;
}

h5.modal_subtitle {
    font-size: 0.9rem !important;
}

p.modal_description {
    font-size: 0.8rem !important;
}
    </style>

  @php 
    $val_application = DB::table('job_applications')
        ->where('user_id', $user_id)
        ->pluck('vacancy_id'); // Only get vacancy_id column values
@endphp

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Job Vacancies</h6>
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/user/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Job Vacancies</li>
               <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
        </ul>
    </div>

    <div class="card h-100 p-0 radius-12">

        <div class="card-body p-24">
            <div class="row gy-4">

                @if (count($vacancy) > 0)
                    @foreach ($vacancy as $item)
                        <div class="col-xxl-3 col-md-4 user-grid-card   ">
                            <div class="position-relative border radius-16 overflow-hidden">
                                <div class="@if(!$val_application->contains($item->id)) vacancy_header_section @else vacancy_header_section_success @endif  "></div>
                                <div class="ps-16 pb-16 pe-16  mt--50"> 
                                    <span
                                        class="vacancy_text_area mt-20 bg-gradient-3">{{ ucfirst(substr($item->job_title, 0, 1)) ?? '' }}</span>
                                    <br>
                                    <span class="text-secondary-light mb-16 mt-10">
                                        {{-- <img s""rc="{{asset('assets/images/user-grid/user-grid-img1.png')}}" alt="" class="border br-white border-width-2-px w-40-px h-40-px rounded-circle object-fit-cover"> --}}

                                        <b>Title : </b>{{ ucfirst($item->job_title) ?? '' }} <br> 
                                        <b>Department :</b>
                                        {{ App\Models\Department::where('id', $item->department_id)->value('department_name') ?? '' }}
                                        <br>
                                        <b>Role :</b>
                                        {{ App\Models\Designation::where('id', $item->job_role)->value('designation_name') ?? '' }}
                                        <br>
                                        <b>Location : </b> {{ $item->location ?? '' }} <br>
                                        <b>Vacancies : </b> {{ $item->number_of_vacancies ?? '' }} <br>
                                        <b>Employment Type</b> {{ $item->employment_type ?? '' }} <br>
                                        <b>Qualification Required : </b>
                                        {{ App\Models\Qualification::where('id', $item->minimum_qualification)->value('qualification_name') ?? '' }}
                                        <br>
                                        <b>Experience : </b> {{ $item->experience_required ?? '' }} <br>
                                        <b>Vacancy Open : </b> {{ $item->posting_date ?? '' }} <br>
                                        <b>Vacancy Deadline : </b> {{ $item->application_deadline ?? '' }} <br>
                                        <b>Contact Email : </b> {{ $item->contact_email ?? '' }} <br>

                                    </span>

                                    <div class="row d-flex">
                                        <div class=" col-lg-6 ">

                                            <!-- Button to Open the Modal -->
                                            <button type="button"
                                                class=" button_bg_orange  text-primary-600  text-white p-10 text-sm btn-sm px-5 py-5 radius-8 d-flex align-items-center justify-content-center mt-10 fw-medium gap-2 "
                                                data-bs-toggle="modal" data-bs-target="#myVacancyModal"
                                                onclick="jobVacancymodal({{ $item->id }})">
                                                Read More
                                                <iconify-icon icon="solar:alt-arrow-right-linear"
                                                    class="icon text-xl line-height-1"></iconify-icon>
                                            </button>
                                        </div>
                                        @if(!$val_application->contains($item->id))
                                        <div class="col-lg-6">
                                            <a href="{{url('/job-applications/'. $item->jod_code .'/fill-details/'.'0')}}" target="_blank"
                                                class="button_bg_success text-primary-600  hover-text-white p-10 text-sm btn-sm px-5 py-5 radius-8 d-flex align-items-center justify-content-center mt-10 fw-medium gap-2 ">
                                                Apply Now
                                                <iconify-icon icon="solar:alt-arrow-right-linear"
                                                    class="icon text-xl line-height-1"></iconify-icon>
                                            </a>
                                        </div>
                                        @else
                                        <div class="col-lg-6">
                                            <a href="javascript::void(0)" 
                                                class="button_bg_success text-primary-600  hover-text-white p-10 text-sm btn-sm px-5 py-5 radius-8 d-flex align-items-center justify-content-center mt-10 fw-medium gap-2 ">
                                                Applied
                                                <i class="fa fa-check icon text-xl line-height-1"></i>
                                                
                                            </a>
                                        </div>
                                        @endif


                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif()


            </div>

        </div>
    </div>




    <!-- The Modal -->
    <div class="modal" id="myVacancyModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Details</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <!-- Modal Body -->
                <div class="modal-body">
                    
                    <h5 class="modal_subtitle">Job Description</h5>
                    <p class="modal_description" id="modalVacancyDescription"></p>

                    <h5 class="modal_subtitle">Skills / Key Responsibilities</h5>
                    <p class="modal_description" id="modalVacancySkill"></p>

                </div>
                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>




@endsection


@section('scripts')
    <script>
        function jobVacancymodal(id) {
            $.ajax({
                url: '/user/get-vancancy-details',
                type: 'POST',
                data: {
                    id: id,
                    table: "vacancies",
                    _token: '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.status === 200) {
                        $('#modalVacancyDescription').html(response.data.job_description);
                        $('#modalVacancySkill').html(response.data.skills_required);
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
