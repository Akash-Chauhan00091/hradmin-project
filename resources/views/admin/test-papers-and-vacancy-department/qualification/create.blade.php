@extends('admin.layout')

@section('content')
<style>
    /* .custom-select-wrapper {
    position: relative !important;
    display: inline-block !important;
    width: 100% !important;
}

.custom-select-scroll {
    max-height: 100px !important;
    overflow-y: auto !important;
} */


#customselectscroll {
     max-height: 100px !important;
    overflow-y: auto !important;
}
</style>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Add Qualification</h6>
    <ul class="d-flex align-items-center gap-2">
        <li class="fw-medium">
            <a href="{{url('/admin/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                Dashboard
            </a> 
        </li>
        <li>-</li>
        <li class="fw-medium">Add Qualification</li>
        <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i class="fa fa-arrow-left"></i> Back</a></li>
    </ul>
</div>

<div class="col-lg-12">
    <div class="card h-100">
        <div class="card-body p-24">



            <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel"
                aria-labelledby="pills-edit-profile-tab" tabindex="0">
                <!-- Upload Image End -->
                <form action="{{url('/admin/qualification')}}" method="POST" id="createQualification">
                    @csrf()
                    <!-- @method('PUT') -->
 
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="mb-20">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Department Name
                                    <span class="text-danger-600">*</span></label>
                                    <select  name="department_id" id="customselectscroll" class="form-control ">
                                        <option value="">Select</option>
                                        @foreach($department as $department)
                                        <option value="{{ $department->id ?? '' }}">{{ $department->department_name ?? '' }}</option>
                                        @endforeach()
                                    </select>
                                <div class="text-danger error" id="department_id_error"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-20">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Designation Name
                                    <span class="text-danger-600">*</span></label>
                                    <select  name="designation_id" id="customselectscroll" class="form-control form-select">
                                        <option value="">Select</option>
                                        @foreach($designation as $designation)
                                        <option value="{{ $designation->id ?? '' }}">{{ $designation->designation_name ?? '' }}</option>
                                        @endforeach()
                                    </select>
                                <div class="text-danger error" id="designation_id_error"></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mb-20">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">Qualification Name
                                    <span class="text-danger-600">*</span></label>
                                <input name="qualification_name" type="text" class="form-control radius-8" id="Name" >
                                <div class="text-danger error" id="qualification_name_error"></div>
                            </div>
                        </div>
                        


                        <div class="d-flex align-items-center justify-content-center gap-3">

                            <button type="submit" class="btn btn-primary border border-primary-600 text-sm  radius-8" id="createQualificationtn">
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
$(document).on('submit', '#createQualification', function(ev) {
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
            $('#createQualificationtn').html('<i class="fa fa-spinner fa-spin"></i> Adding');
        },
        success: function(response) {

            console.log(response);

            if (response.status == 300) {

                $.each(response.message, function(key, err_value) {
                    $('#' + key + '_error').text(err_value[0]);
                });

                console.log(response.message);
                $('#createQualificationtn').html('Add');

            } else if (response.status == 301) { 
                $('#error_error').text(response.message);
                $('#createQualificationtn').html('Add');

            } else if (response.status == 200) {
                console.log(response.message);
                swal({
                    text: response.message,
                icon: "success",
                button: "Ok",
                });
                $('#createQualificationtn').html('Done...'); 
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