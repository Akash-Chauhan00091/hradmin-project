@extends('director.login.layout')

@section('content')
    <div class="max-w-464-px mx-auto w-100">
        <div>
            <a href="javascript::void(0)" class="mb-20 max-w-290-px">
                <img src="{{ asset('assets/images/logo.webp') }}" width="120px" alt="">
            </a>

            <p class="mb-20 text-secondary-light text-lg">Welcome To! <br> Director Panel, Please enter your
                detail.</p>
        </div>
        <form action="{{ url('director-login') }}" method="POST" id="loginDirector">
            @csrf()

            <div class="text-danger error" id="email_error"></div>
            <div class="icon-field mb-16">
                <span class="icon top-50 translate-middle-y">
                    <iconify-icon icon="mage:email"></iconify-icon>
                </span>
                <input name="email" type="email" class="form-control h-44-px bg-neutral-50 radius-12"
                    placeholder="Email">
            </div>

            <div class="text-danger error" id="password_error"></div>
            <div class="position-relative mb-20">
                <div class="icon-field">
                    <span class="icon top-50 translate-middle-y">
                        <iconify-icon icon="solar:lock-password-outline"></iconify-icon>
                    </span>
                    <input name="password" type="password" class="form-control h-44-px bg-neutral-50 radius-12"
                        id="your-password" placeholder="Password">
                </div>
                <span
                    class="toggle-password ri-eye-line cursor-pointer position-absolute end-0 top-50 translate-middle-y me-16 text-secondary-light"
                    data-toggle="#your-password"></span>
            </div>


            <button type="submit" class="btn btn-primary text-sm btn-sm px-8 py-8  w-100 radius-12 mt-10" id="loginButton">
                Submit</button>

            <div class="alert alert-success bg-success-100 text-success-600 border-success-100 px-24 py-11 mb-0 fw-semibold text-sm radius-8 mt-20 text-center justify-content-center d-flex align-items-center d-none"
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
        $(document).on('submit', '#loginDirector', function(ev) {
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
                    $('#loginButton').html('<i class="fa fa-spinner fa-spin"></i> Verifying');
                },
                success: function(response) {

                    console.log(response);

                    if (response.status == 300) {
                         $('.text-danger').text('');

                        $.each(response.message, function(key, err_value) {
                            $('#' + key + '_error').text(err_value[0]);
                        });

                        console.log(response.message);
                        $('#loginButton').html('Submit');

                    } else if (response.status == 301) {
                         $('.text-danger').text('');
                        $('#email_error').text(response.message);
                        $('#loginButton').html('Submit');

                    } else if (response.status == 302) {
                         $('.text-danger').text('');
                        $('#password_error').text(response.message);
                        $('#loginButton').html('Submit');

                    } else if (response.status == 500) {
                         $('.text-danger').text('');
                        $('#password_error').text(response.message);
                        $('#loginButton').html('Submit');

                    } else if (response.status == 200) {
                         $('.text-danger').text('');
                        console.log(response.message);
                        $('#loginSuccess').removeClass('d-none');
                        $('#loginSuccessMessage').html(response.message);
                        $('#loginButton').html('Redirecting...');
                        setTimeout(() => {
                            $('#loginSuccess').addClass('d-none');
                            window.location.href = "/director/dashboard";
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
