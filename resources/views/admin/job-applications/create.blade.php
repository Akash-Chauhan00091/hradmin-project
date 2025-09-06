<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aleph India</title>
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
    </style>

</head>

<body>

    @php
        $id = Session::get('admin_logged_id');
        $email = Session::get('admin_email');
        $admin = DB::Table('admins')->where('id', $id)->first();
    @endphp


    <main class="dashboard-main active">


        <div class="dashboard-main-body">




            <div class="col-lg-12">
                <div class="card h-100">
                    <div class="card-body p-24">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-5">
                            <a href="javascript::void(0)" class="sidebar-logo">
                                <img src="{{ asset('assets/images/logo.webp') }}" alt="site logo" class="light-logo">
                            </a>
                            <ul class="d-flex align-items-center gap-2">
                                <li class="fw-medium">
                                    @php
                                        use Carbon\Carbon;
                                        $today = Carbon::now()->format('d M Y, h:i A'); // e.g., 14 Jul 2025, 10:25 AM
                                    @endphp

                                    <a href="javascript:void(0)"
                                        class="d-flex align-items-center gap-1 hover-text-primary">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                        Date & Time – {{ $today }}
                                    </a>


                                </li>

                            </ul>
                        </div>


                        <h6 class="fw-semibold mb-0 mb-3">Job Appilication Form - {{ $vacancy->job_title ?? '' }}</h6>
                        <hr> <br>
 
                        <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel"
                            aria-labelledby="pills-edit-profile-tab" tabindex="0">
                            <!-- Upload Image End -->
                            <form action="{{ url('/submit-job-application') }}" method="POST" id="submittingApplication">
                                @csrf() 
                                <!-- @method('PUT') -->
                                <input name="department_id" type="hidden" class="form-control radius-8" value="{{ $department->id ?? '' }}" id="Name">
                                <input name="vacancy_id" type="hidden" class="form-control radius-8" value="{{ $vacancy->id ?? '' }}" id="Name">
                                <input name="hr_id" type="hidden" class="form-control radius-8" value="{{ $hr_data->id ?? '' }}" id="Name">
                                <input name="designation_id" type="hidden" class="form-control radius-8" value="{{ $designation_id->id ?? '' }}" id="Name">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8">Candidate
                                                Name
                                                <span class="text-danger-600">*</span></label>
                                            <input name="candidate_name" type="text" class="form-control radius-8" value="{{ $user_login->name ?? '' }}"
                                                id="Name">
                                            <div class="text-danger error" id="candidate_name_error"></div>
                                        </div>
                                    </div>   
                                    <div class="col-sm-4"> 
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8"> Email (Plz Enter Correct Email ID).
                                                <span class="text-danger-600">*</span></label>
                                            <input name="email" type="text" class="form-control radius-8"  value="{{ $user_login->email ?? '' }}" @if($user_login->email ?? '') readonly @endif
                                                id="Email">
                                            <div class="text-danger error" id="email_error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8"> Phone
                                                Number
                                                <span class="text-danger-600">*</span></label>
                                            <input name="phone_number" type="text" class="form-control radius-8"  value="{{ $user_login->phone_number ?? '' }}"
                                                id="Phone Number">
                                            <div class="text-danger error" id="phone_number_error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8"> Father
                                                Name</label>
                                            <input name="father_name" type="text" class="form-control radius-8" value="{{ $user_login->father_name ?? '' }}"
                                                id="Phone Number">
                                            <div class="text-danger error" id="father_name_error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8">
                                                Nationality
                                                <span class="text-danger-600">*</span></label>
                                            <select name="nationality" class="form-control select2-department" 
                                                id="selectedDepartment">
                                                <option value="{{ optional($user_login)->nationality ?: 'India' }}">{{ optional($user_login)->nationality ?: 'India' }}</option>
                                            </select>
                                            <div class="text-danger error" id="nationality_error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8"> State</label>
                                            <input name="state" type="text" class="form-control radius-8" value="{{ $user_login->state ?? '' }}"
                                                id="Phone Number">
                                            <div class="text-danger error" id="state_error"></div>
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8">
                                                Category
                                                <span class="text-danger-600">*</span></label>
                                                <select name="caste_category" class="form-select">
                                                    <option value="">Select</option>
                                                    <option value="General" {{ ($user_login->caste_category ?? '') == "General" ? 'selected' : '' }}>General</option>
                                                    <option value="OBC" {{ ($user_login->caste_category ?? '') == "OBC" ? 'selected' : '' }}>OBC</option>
                                                    <option value="SC" {{ ($user_login->caste_category ?? '') == "SC" ? 'selected' : '' }}>SC</option>
                                                    <option value="ST" {{ ($user_login->caste_category ?? '') == "ST" ? 'selected' : '' }}>ST</option>
                                                    <option value="EWS" {{ ($user_login->caste_category ?? '') == "EWS" ? 'selected' : '' }}>EWS</option>
                                                </select>

                                                <div class="text-danger error" id="caste_category_error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8"> Address
                                                <span class="text-danger-600">*</span></label>
                                            <textarea name="address" id="" cols="3" rows="3" class="form-control radius-8" >{{ $user_login->address ?? '' }}</textarea>

                                            <div class="text-danger error" id="address_error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8">
                                                Position Applied
                                                <span class="text-danger-600">*</span></label>
                                            <input name="position_applied" type="text"
                                                value="{{ $vacancy->job_title ?? '' }}" readonly 
                                                class="form-control radius-8" id="Experience">
                                            <div class="text-danger error" id="position_applied_error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8"> Source
                                                of information for this vacancy
                                                </label>
                                                <select name="source_of_vacancy" class="form-select" id="">
                                                    <option value="">Select</option>
                                                    <option value="Facebook">Facebook</option>
                                                    <option value="Linkedin">Linkedin</option>
                                                    <option value="Twitter">Twitter</option>
                                                    <option value="Instagram">Instagram</option>
                                                </select>
                                            <div class="text-danger error" id="source_of_vacancy_error"></div>
                                        </div>
                                    </div>

                                    <div>

                                        <h6 class="fw-semibold mb-0 mb-3">Job </h6>
                                    </div>


                                    <div class="col-sm-4 d-flex align-items-center" style="height: 100%;">
                                        <div class="w-100">
                                            <label
                                                class="form-label fw-semibold text-primary-light text-sm mb-8 d-block">
                                                Presently Employed <span class="text-danger-600">*</span>
                                            </label>
                                            <div class="d-flex ">

                                                <input class="form-check-input" type="radio"
                                                    name="presently_employed" id="employedYes"
                                                    value="Yes">&nbsp;&nbsp;
                                                <label for="employedYes">Yes</label> &nbsp;&nbsp;&nbsp;&nbsp;
                                                <input class="form-check-input" type="radio"
                                                    name="presently_employed" id="employedNo"
                                                    value="No">&nbsp;&nbsp;
                                                <label for="employedNo">No</label><br>
                                            </div>

                                            <div class="text-danger error mt-1" id="presently_employed_error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8"> Total
                                                Experience
                                                <span class="text-danger-600">*</span></label>
                                            <input name="total_experience" type="text"
                                                class="form-control radius-8" id="Experience" >
                                            <div class="text-danger error" id="total_experience_error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8">
                                                Resume/CV
                                                <span class="text-danger-600">*</span></label>
                                            <input name="resume_cv" type="file" class="form-control radius-8" 
                                                id="Experience">
                                            <div class="text-danger error" id="resume_cv_error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8"> Last
                                                Position
                                                <span class="text-danger-600">*</span></label>
                                            <input name="last_position" type="text" class="form-control radius-8" 
                                                id="Experience">
                                            <div class="text-danger error" id="last_position_error"></div>
                                        </div>
                                    </div> 





                                    <div class="d-flex align-items-center justify-content-center gap-3">

                                        <button type="submit"
                                            class="btn btn-primary border border-primary-600 text-sm  radius-8"
                                            id="submittingApplicationbtn">
                                            Submit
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
    
 <div class="loader" style="display: none;" id="page-loader">
        <div class="justify-content-center jimu-primary-loading"></div>
    </div>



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


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('posting_date').setAttribute('min', today);
            document.getElementById('application_deadline_date').setAttribute('min', today);
        });
    </script>

    <!-- jQuery ( for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.select2-department').select2({
                placeholder: "Select",
                allowClear: true,
                width: '100%'
            });
        });
    </script>




    <script>
        const countries = [
            "Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antigua and Barbuda",
            "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain",
            "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bhutan",
            "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria",
            "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde",
            "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros",
            "Congo", "Costa Rica", "Croatia", "Cuba", "Cyprus", "Czech Republic", "Denmark",
            "Djibouti", "Dominica", "Dominican Republic", "Ecuador", "Egypt", "El Salvador",
            "Equatorial Guinea", "Eritrea", "Estonia", "Eswatini", "Ethiopia", "Fiji", "Finland",
            "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Grenada",
            "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Honduras", "Hungary",
            "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy",
            "Ivory Coast", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati",
            "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia",
            "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Madagascar", "Malawi",
            "Malaysia", "Maldives", "Mali", "Malta", "Mauritania", "Mauritius", "Mexico",
            "Micronesia", "Moldova", "Monaco", "Mongolia", "Montenegro", "Morocco", "Mozambique",
            "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua",
            "Niger", "Nigeria", "North Korea", "North Macedonia", "Norway", "Oman", "Pakistan",
            "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland",
            "Portugal", "Qatar", "Romania", "Russia", "Rwanda", "Saint Kitts and Nevis",
            "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino",
            "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Serbia", "Seychelles",
            "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia",
            "South Africa", "South Korea", "South Sudan", "Spain", "Sri Lanka", "Sudan",
            "Suriname", "Sweden", "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania",
            "Thailand", "Togo", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey",
            "Turkmenistan", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates",
            "United Kingdom", "United States", "Uruguay", "Uzbekistan", "Vanuatu",
            "Vatican City", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe"
        ];

        // Ensure the DOM is fully ready
        $(document).ready(function() {
            const $select = $('#selectedDepartment');

            // Append each country as an <option>
            countries.forEach(country => {
                const value = country.toLowerCase().replace(/\s+/g, '-');
                $select.append(new Option(country, value));
            });

            // Initialize Select2 (already works for your class)
            $select.select2({
                placeholder: "Select",
                allowClear: true,
                width: '100%'
            });
        });
    </script>




<script>
$(document).on('submit', '#submittingApplication', function(ev) {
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
            $('#page-loader').show(); 
            $('#submittingApplicationbtn').html('<i class="fa fa-spinner fa-spin"></i> Submitting');
        },
        complete: function() {
            $('#page-loader').hide(); 
        },
        success: function(response) {

            console.log(response);

            if (response.status == 300) {
                // Clear all previous errors
                $('.text-danger').text('');

                // Show new validation errors
                $.each(response.message, function(key, err_value) {
                    $('#' + key + '_error').text(err_value[0]);
                });

                console.log(response.message);
                $('#submittingApplicationbtn').html('Submit');
                $('#page-loader').hide(); 
            } else if (response.status == 301) { 
                $('#error_error').text(response.message);
                $('#submittingApplicationbtn').html('Submit');

            } else if (response.status == 200) {
                $('.text-danger').text('');
                console.log(response.message);
                swal({
                    text: response.message,
                icon: "success",
                button: "Ok",
                });
                $('#submittingApplicationbtn').html('Done...'); 
                setTimeout(() => {
                    window.location.href = "/user-login";
                }, 3000);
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



</body>

</html>
