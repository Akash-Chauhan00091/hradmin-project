<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Vacancy - Aleph India</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}" sizes="16x16">
    <!-- remix icon font css  -->
    <link rel="stylesheet" href="{{ asset('assets/css/remixicon.css') }}">
    <!-- BootStrap css -->
    <link rel="stylesheet" href="{{ asset('assets/css/lib/bootstrap.min.css') }}">
    <!-- Apex Chart css -->
    <link rel="stylesheet" href="{{ asset('assets/css/lib/apexcharts.css') }}">
    <!-- Data Table css -->
    <link rel="stylesheet" href="{{ asset('assets/css/lib/dataTables.min.css') }}">
    <!-- Text Editor css -->
    <link rel="stylesheet" href="{{ asset('assets/css/lib/editor-katex.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/lib/editor.atom-one-dark.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/lib/editor.quill.snow.css') }}">
    <!-- Date picker css -->
    <link rel="stylesheet" href="{{ asset('assets/css/lib/flatpickr.min.css') }}">
    <!-- Calendar css -->
    <link rel="stylesheet" href="{{ asset('assets/css/lib/full-calendar.css') }}">
    <!-- Vector Map css -->
    <link rel="stylesheet" href="{{ asset('assets/css/lib/jquery-jvectormap-2.0.5.css') }}">
    <!-- Popup css -->
    <link rel="stylesheet" href="{{ asset('assets/css/lib/magnific-popup.css') }}">
    <!-- Slick Slider css -->
    <link rel="stylesheet" href="{{ asset('assets/css/lib/slick.css') }}">
    <!-- prism css -->
    <link rel="stylesheet" href="{{ asset('assets/css/lib/prism.css') }}">
    <!-- file upload css -->
    <link rel="stylesheet" href="{{ asset('assets/css/lib/file-upload.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/lib/audioplayer.css') }}">
    <!-- main css -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        .dashboard-main.active {
            margin-inline-start: 0rem !important;
        }

        h6.fw-semibold.mb-0.mb-3 {
            font-size: 1rem !important;
        }

        .form-control {
            height: 40px;
        }


        li.round1_main_title h5 {
            font-size: 1.5rem !important;
        }

        li.ul_round1_instructions_section {
            font-size: 0.7rem;
            color: black;
        }

        label.for_label_desktop_width {
            width: 240px;
        }
  ul.d-flex.align-items-center.gap-2 {
            gap: 4rem !important;
        }
        .warning_text{
            font-size: 0.9rem !important;
            color: red;
        }

        @media (min-width: 320px) and (max-width: 800px) {
            ul.d-flex.align-items-center.gap-2 {
                margin-top: 1rem;
                display: flow !important;
            }

            .align-items-center li.round1_main_title {
                text-align: left;
            }
        }
    </style>

</head>

<body>



    <main class="dashboard-main active">


        <div class="dashboard-main-body">




            <div class="col-lg-12">
                <div class="card h-100">
                    <div class="card-body p-24">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-5">
                            <a href="javascript::void(0)" class="sidebar-logo">
                                <img src="{{ asset('assets/images/logo.webp') }}" alt="site logo" class="light-logo">
                            </a>
                            <h5>Generate Vacancy</h5>
                            <ul class="">
                                <li class="fw-medium">
                                    @php
                                        use Carbon\Carbon;
                                        $today = Carbon::now('Asia/Kolkata')->format('d M Y, h:i A'); // e.g., 01 Aug 2025, 02:35 PM
                                    @endphp

                                    <a href="javascript:void(0)"
                                        class="d-flex align-items-center gap-1 hover-text-primary">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                        Date & Time – {{ $today }}
                                    </a>
                                </li>
                            </ul>

                        </div>




                        <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel"
                            aria-labelledby="pills-edit-profile-tab" tabindex="0">
                            <!-- Upload Image End -->
                           
                             <form action="{{ url('/vacancy-generate-by-tl') }}" method="POST" id="createVacancy">
                        @csrf()
                        <!-- @method('PUT') -->
  
                        <div class="row"> 
                            {{-- <input type="hidden" name="vacancy_generated_by_id_hr" value="{{ $login_person->id ?? '' }}"> --}}
                            
                                <input type="hidden" name="tl_user_name" id="getTLNameAPI">
                                    <div class="text-danger error" id="tl_user_name_error"></div>
                                <input type="hidden" name="tl_user_email" id="getTLEmailAPI">
                                    <div class="text-danger error" id="tl_user_email_error"></div>

                            <div class="col-sm-4">
                                <div class="mb-20"> 
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Select Team Leader
                                        <span class="text-danger-600">*</span></label>
                                        <select name="tl_user_id" class="form-select" id="tl_user_id" onchange="getTlIdshowname(this.value)">
                                            <option value="">Select</option>
                                            @foreach($teamleader as $leader)
                                                <option value="{{ $leader['user_id'] ?? '' }}">{{ $leader['name'] ?? '' }}
                                                </option>
                                            @endforeach
                                        </select>

                                    <div class="text-danger error" id="tl_user_id_error"></div>
                                </div>
                            </div>
                        

                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Department Name
                                        <span class="text-danger-600">*</span></label>
                                        <div style="max-width: 100%; overflow-x: auto;" class="select2-container-wrapper">
                                        <select name="department_id" class="form-control select2-department" id="selectedDepartment" onchange="getDepartment(this.value)">
                                            <option value="">Select</option>
                                            @foreach ($department as $department)
                                                <option value="{{ $department->id }}" class="option_classes">{{ $department->department_name ?? '' }}</option>
                                            @endforeach
                                        </select>

                                    </div>
                                    <div class="text-danger error" id="department_id_error"></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Designaton/Position
                                        <span class="text-danger-600">*</span></label>
                                        <select name="job_role" class="form-select" id="job_role" onchange="getDesignation(this.value)">
                                            <option value="">Select</option>
                                        </select>
                                    
                                    <div class="text-danger error" id="job_role_error"></div>
                                </div>
                            </div>

                           

                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Location
                                        <span class="text-danger-600">*</span></label>
                                    <input name="location" type="text" class="form-control radius-8" id="DynLocation">
                                    <div class="text-danger error" id="location_error"></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">No
                                        Of Vacancies
                                        <span class="text-danger-600">*</span></label>
                                    <input name="number_of_vacancies" type="number" class="form-control radius-8" value="1"
                                        id="Name">
                                    <div class="text-danger error" id="number_of_vacancies_error"></div>
                                </div>
                            </div>
                            {{-- <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Employment Type
                                        <span class="text-danger-600">*</span></label>
                                    <select name="employment_type" class="form-select" id="">
                                        <option value="">Select</option>
                                        <option value="Full Time">Full Time</option>
                                        <option value="Part Time">Part Time</option>

                                    </select>
                                    <div class="text-danger error" id="employment_type_error"></div>
                                </div>
                            </div> --}}
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Experience Required
                                        <span class="text-danger-600">*</span></label>
                                    
                                         <input name="experience_required" type="text" class="form-control radius-8"
                                        id="DynExperience">
                                    <div class="text-danger error" id="experience_required_error"></div>
                                </div>
                            </div>
                             <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Salary Range
                                        <span class="text-danger-600">*</span></label>
                                    <input name="salary_range" type="text" class="form-control radius-8"
                                        id="DynSalaryRange">
                                    <div class="text-danger error" id="salary_range_error"></div>
                                </div>
                            </div>
                           <div class="col-sm-12"> 
                                <div class="mb-20">
                                    <label for="job_description"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">JOB Description
                                        <span class="text-danger-600">*</span></label>
                                        <textarea name="job_description" id="job_descriptionID" cols="30" rows="6" class="form-control radius-8 "></textarea>

                                    <div class="text-danger error" id="job_description_error"></div>
                                </div>
                            </div>
                 


                            {{-- <div class="col-sm-12">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Skills Required
                                        <span class="text-danger-600">*</span></label>
                                    <textarea name="skills_required" id="job_description1" cols="30" rows="4" class="form-control radius-8"></textarea>
                                    <div class="text-danger error" id="skills_required_error"></div>
                                </div>
                            </div> --}}
                           
                            {{-- <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Vacancy Posting Date
                                        <span class="text-danger-600">*</span></label>
                                    <input name="posting_date" type="date" class="form-control radius-8"
                                        id="posting_date">
                                    <div class="text-danger error" id="posting_date_error"></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Application Deadline
                                        <span class="text-danger-600">*</span></label>
                                    <input name="application_deadline" type="date" class="form-control radius-8"
                                        id="application_deadline_date">
                                    <div class="text-danger error" id="application_deadline_error"></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Contact Email
                                        <span class="text-danger-600">*</span></label>
                                    <input name="contact_email" type="text" class="form-control radius-8"
                                        id="Name">
                                    <div class="text-danger error" id="contact_email_error"></div>
                                </div>
                            </div> --}}





                            <div class="d-flex align-items-center justify-content-center gap-3">

                                <button type="submit" class="btn btn-primary border border-primary-600 text-sm  radius-8"
                                    id="createVacancybtn">
                                    Add
                                </button>
                            </div>


                            <div class="text-danger error" id="error_error"></div>
                        </div>
                    </form>


                            
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <footer class="d-footer">
            <div class="row align-items-center justify-content-between">
                <div class="col-auto">
                    <p class="mb-0">© 2025. All Rights Reserved.</p>
                </div>
                <div class="col-auto">
                    <p class="mb-0"><span class="text-primary-600">Aleph India</span></p>
                </div>
            </div>
        </footer>
    </main>

        <!-- loader html code -->
    <div class="loader" style="display: none;" id="page-loader">
        <div class="justify-content-center jimu-primary-loading"></div>
    </div>

    <!-- jQuery library js -->
    <script src="{{ asset('assets/js/lib/jquery-3.7.1.min.js') }}"></script>
    <!-- Bootstrap js -->
    <script src="{{ asset('assets/js/lib/bootstrap.bundle.min.js') }}"></script>
    <!-- Apex Chart js -->
    <!-- <script src="{{ asset('assets/js/lib/apexcharts.min.js') }}"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <!-- Data Table js -->
    <script src="{{ asset('assets/js/lib/dataTables.min.js') }}"></script>
    <!-- Iconify Font js -->
    <script src="{{ asset('assets/js/lib/iconify-icon.min.js') }}"></script>
    <!-- jQuery UI js -->
    <script src="{{ asset('assets/js/lib/jquery-ui.min.js') }}"></script>
    <!-- Vector Map js -->
    <script src="{{ asset('assets/js/lib/jquery-jvectormap-2.0.5.min.js') }}"></script>
    <script src="{{ asset('assets/js/lib/jquery-jvectormap-world-mill-en.js') }}"></script>
    <!-- Popup js -->
    <script src="{{ asset('assets/js/lib/magnifc-popup.min.js') }}"></script>
    <!-- Slick Slider js -->
    <script src="{{ asset('assets/js/lib/slick.min.js') }}"></script>
    <!-- prism js -->
    <script src="{{ asset('assets/js/lib/prism.js') }}"></script>
    <!-- file upload js -->
    <script src="{{ asset('assets/js/lib/file-upload.js') }}"></script>
    <!-- audioplayer -->
    <script src="{{ asset('assets/js/lib/audioplayer.js') }}"></script>

    <!-- main js -->
    <script src="{{ asset('assets/js/app.js') }}"></script>

    <script src="{{ asset('assets/js/homeOneChart.js') }}"></script>




    <script>
        // ======================== Upload Image Start =====================
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#imagePreview').css('background-image', 'url(' + e.target.result + ')');
                    $('#imagePreview').hide();
                    $('#imagePreview').fadeIn(650);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        $("#imageUpload").change(function() {
            readURL(this);
        });
        // ======================== Upload Image End =====================


        // Call the function
        initializePasswordToggle('.toggle-password');
        // ========================= Password Show Hide Js End ===========================
    </script>

    <script>
        let table = new DataTable('#dataTable');
    </script>



    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>




    <!-- jQuery ( for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    @yield('scripts')


    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('posting_date').setAttribute('min', today);
        document.getElementById('application_deadline_date').setAttribute('min', today);
    });
</script>

<script>
    $(document).ready(function() {
        $('.select2-department').select2({
            placeholder: "Select Department",
            allowClear: true,
            width: '100%'
        });
    });
</script>




<script>
    function getDepartment(id) {
        if (!id) return;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({ 
            type: 'POST',
            url: "{{ url('/admin/select-department') }}", 
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                console.log("Success:", response);

                var jobRoleSelect = $('select[name="job_role"]');
                jobRoleSelect.empty(); // Clear existing options
                jobRoleSelect.append('<option value="">Select</option>'); 

                response.forEach(function(item) {
                    jobRoleSelect.append('<option value="' + item.id + '">' + item.name + '</option>');
                });
            },
            error: function(xhr) {
                console.error("Error:", xhr.responseText);
            }
        });
    }
</script>


<script>
    let jobDescriptionEditor; // store editor globally

// Initialize ClassicEditor ONCE
ClassicEditor
    .create(document.querySelector('#job_descriptionID'))
    .then(editor => {
        jobDescriptionEditor = editor;
    })
    .catch(error => {
        console.error(error);
    });

function getDesignation(id) {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    const department = $('#selectedDepartment').val();

    $.ajax({
        type: 'POST',
        url: "{{ url('/admin/select-designation') }}",
        data: {
            id: id,
            department: department,
            _token: '{{ csrf_token() }}'
        },
        dataType: 'json',
        success: function(response) {
            console.log(response);

            if (response && response.data.job_description) {
                // ✅ Just update the editor content
                jobDescriptionEditor.setData(response.data.job_description); 
                $('#DynLocation').val(response.data.office_location);
                $('#DynExperience').val(response.data.experience);
                $('#DynSalaryRange').val(response.data.salary_range);
            } else {
                jobDescriptionEditor.setData('');
                alert("No job description found.");
            }
        },
        error: function(xhr) {
            console.error("Error:", xhr.responseText);
        }
    });
}
</script> 











    <script>
        $(document).on('submit', '#createVacancy', function(ev) {
            ev.preventDefault();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var formData = new FormData(this);
            var error = false;
            _url = $(this).attr('action');

            // alert(_url);
            $.ajax({
                type: 'post',
                url: _url,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                dataType: "json",
                beforeSend: function() {
                    $('#createVacancybtn').html('<i class="fa fa-spinner fa-spin"></i> Adding');
                    $('#page-loader').show();  
                },
                complete: function() {
                    $('#page-loader').hide(); 
                },
                success: function(response) {

                    console.log(response);

                    if (response.status == 300) {

                        $.each(response.message, function(key, err_value) {
                            $('#' + key + '_error').text(err_value[0]);
                        });

                        console.log(response.message);
                        $('#createVacancybtn').html('Add');

                    } else if (response.status == 301) {
                        $('#error_error').text(response.message);
                        $('#createVacancybtn').html('Add');

                    } else if (response.status == 200) {
                        console.log(response.message);
                        swal({
                            text: response.message,
                            icon: "success",
                            button: "Ok",
                        });
                        $('#createVacancybtn').html('Done...');
                        setTimeout(() => {
                            window.location.href = window.location.href;
                        }, 2000);
                    }


                },
                error: function(show) {
                    console.log(show);


                },
                complete: function() {

                },
            });

        });
    </script>

<script>
function getTlIdshowname(id) {
    if (!id) return;

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({ 
        type: 'POST',
        url: "{{ url('/admin/get-team-leader-data-from-api') }}", 
        data: { id: id },
        dataType: 'json',
        success: function(response) {
            console.log("Success:", response);

            if (response.success) {
                $('#getTLNameAPI').val(response.name);
                $('#getTLEmailAPI').val(response.email);
            } else {
                $('#getTLNameAPI').val('');
                $('#getTLEmailAPI').val('');
            }
        },
        error: function(xhr) {
            console.error("Error:", xhr.responseText);
            $('#getTLNameAPI').val('');
            $('#getTLEmailAPI').val('');
        }
    });
}
</script>

</body>

</html>
