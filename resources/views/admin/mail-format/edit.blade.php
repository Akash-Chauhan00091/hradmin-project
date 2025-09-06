@extends('admin.layout')

@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
    <h6 class="fw-semibold mb-0">Edit Mail Format</h6>
    <ul class="d-flex align-items-center gap-2">
        <li class="fw-medium">
            <a href="{{url('/admin/dashboard')}}" class="d-flex align-items-center gap-1 hover-text-primary">
                <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                Dashboard
            </a>
        </li>
        <li>-</li>
        <li class="fw-medium">Edit Mail Format</li>
        <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i class="fa fa-arrow-left"></i> Back</a></li>
    </ul>
</div>

<div class="col-lg-12">
    <div class="card h-100">
        <div class="card-body p-24">



            <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel"
                aria-labelledby="pills-edit-profile-tab" tabindex="0">
                <!-- Upload Image End -->
                <form action="{{ route('mail-format.update', $mail->id) }}" method="POST" id="createSubhr">
                    @csrf()
                    @method('PUT')

                    <div class="row">
                       
                        <div class="col-sm-4">
                            <div class="mb-20">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8"> Title
                                    <span class="text-danger-600">*</span></label>
                                <input name="title" type="text" class="form-control radius-8" id="title" value="{{ $mail->title ?? '' }}">
                                <div class="text-danger error" id="title_error"></div>
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <div class="mb-20"> 
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8"> Message
                                    <span class="text-danger-600">*</span></label>
                                    <textarea name="message" id="job_description" cols="30" rows="6" class="form-control radius-8">{{ $mail->message ?? '' }}</textarea>
                                    
                                <div class="text-danger error" id="message_error"></div>
                            </div>
                        </div>
                       


                        <div class="d-flex align-items-center justify-content-center gap-3">

                            <button type="submit" class="btn btn-primary border border-primary-600 text-sm  radius-8" id="createSubhrtn">
                                Update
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
$(document).on('submit', '#createSubhr', function(ev) {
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
            $('#createSubhrtn').html('<i class="fa fa-spinner fa-spin"></i> Updating');
        },
        success: function(response) {

            console.log(response);

            if (response.status == 300) {

                $.each(response.message, function(key, err_value) {
                    $('#' + key + '_error').text(err_value[0]);
                });

                console.log(response.message);
                $('#createSubhrtn').html('Update');

            } else if (response.status == 301) { 
                $('#error_error').text(response.message);
                $('#createSubhrtn').html('Update');

            } else if (response.status == 200) {
                console.log(response.message);
                swal({
                text: response.message,
                icon: "success",
                button: "Ok",
                });
                $('#createSubhrtn').html('Done...'); 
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