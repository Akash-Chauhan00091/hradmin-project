@extends('admin.layout')

@section('content')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@php 
$login_email  = Session::get('admin_email');
$login_person = DB::table('admins')->where('email',$login_email)->first();
@endphp 


    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Add Vacancy</h6>
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Add Vacancy</li>
            <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
        </ul>
    </div>

    <div class="col-lg-12">
        <div class="card h-100">
            <div class="card-body p-24">



                <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel"
                    aria-labelledby="pills-edit-profile-tab" tabindex="0">
                    <!-- Upload Image End --> 
                    <form action="{{ url('/admin/vacancy') }}" method="POST" id="createVacancy">
                        @csrf()
                        <!-- @method('PUT') -->
 
                        <div class="row">
                            <input type="hidden" name="vacancy_generated_by_id_hr" value="{{ $login_person->id ?? '' }}">
                            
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
@endsection()

@section('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('posting_date').setAttribute('min', today);
        document.getElementById('application_deadline_date').setAttribute('min', today);
    });
</script>


<!-- jQuery (required for Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
@endsection()
