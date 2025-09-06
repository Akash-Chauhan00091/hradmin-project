@extends('admin.login.layout')

@section('content')

@php
$email = Session::get('admin_email');
@endphp

<div class="max-w-464-px mx-auto w-100">
    <div>
        <a href="javascript::void(0)" class="mb-20 max-w-290-px">
            <img src="{{asset('assets/images/logo.webp')}}" width="120px" alt="">
        </a>

        <p class="mb-20 text-secondary-light text-lg">Enter the 6-digit OTP to complete verification.</p>
    </div>
    <form action="{{url('verify-admin-otp')}}" method="POST" id="loginAdmin">
        @csrf()

        <div class="text-danger error" id="otp_error"></div>
        <div class="icon-field mb-10">
            <span class="icon top-50 translate-middle-y">
                <iconify-icon icon="mage:clipboard"></iconify-icon>
            </span>
            <input name="otp" type="number" class="form-control h-44-px bg-neutral-50 radius-12"
                placeholder="Enter OTP">
        </div>


        <input type="hidden" name="email" value="{{ $email }}" id="emailID">

        <button type="submit" class="btn btn-primary text-sm btn-sm px-8 py-8  w-100 radius-12 mt-10" id="verifyButton">
            Sign In</button>
        <div class="">
            <div class="d-flex justify-content-between gap-2">
                <div class="form-check style-check d-flex align-items-center">

                </div>
                <a href="javascript:void(0)" class="text-primary-600 fw-medium" id="resentAdminOtp">Resend OTP</a>
            </div>
        </div>

        <div class="alert alert-success bg-success-100 text-success-600 border-success-100 px-24 py-11 mb-0 fw-semibold text-sm radius-8 d-flex align-items-center justify-content-center mt-20 d-none"
     id="loginSuccess" role="alert">
    <div class="d-flex align-items-center gap-2" id="loginSuccessMessage">
        <iconify-icon icon="akar-icons:double-check" class="icon text-xl"></iconify-icon>
        <span>This is a Success alert</span>
    </div>
</div>



    </form>
</div>

@endsection()

@section('scripts')


<script>
$(document).on('submit', '#loginAdmin', function(ev) {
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
            $('#verifyButton').html('<i class="fa fa-spinner fa-spin"></i> Verifying');
        },
        success: function(response) {

            console.log(response);

            if (response.status == 300) {

                $.each(response.message, function(key, err_value) {
                    $('#' + key + '_error').text(err_value[0]);
                });

                console.log(response.message);
                $('#verifyButton').html('Sign In');

            } else if (response.status == 301) {
                $('#otp_error').text(response.message);
                $('#verifyButton').html('Sign In');
            } else if (response.status == 302) {
                $('#otp_error').text(response.message);
                $('#verifyButton').html('Sign In');
            } else if (response.status == 200) {
                console.log(response.message);
                $('#loginSuccess').removeClass('d-none');
                $('#loginSuccessMessage').html(response.message);
                $('#verifyButton').html('Redirecting to Dashboard...');
                setTimeout(() => {
                    $('#loginSuccess').addClass('d-none');
                    window.location.href = 'admin/dashboard';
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


<script>
$(document).on('click', '#resentAdminOtp', function(ev) {
    ev.preventDefault();

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // alert(_url);
    $.ajax({
        type: 'GET',
        url: "{{url('/resent-admin-otp')}}",
        dataType: "json",
        success: function(response) {

            console.log(response);

            if (response.status == 301) {
                $('#otp_error').text(response.message);
            } else if (response.status == 500) {
                $('#otp_error').text(response.message);
            } else if (response.status == 200) {
                console.log(response.message);
                $('#loginSuccess').removeClass('d-none');
                $('#loginSuccessMessage').html(response.message);
                setTimeout(() => {
                    $('#loginSuccess').addClass('d-none');
                    window.location.href = window.location.href;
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


@endsection()