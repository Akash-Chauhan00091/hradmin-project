@extends('user.layout')

@section('content')

<style>
      .form-control {
            height: 40px; 
        }
         .cart-icon-size{
            font-size: 1.5rem;
        }
</style>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Update User Profile</h6>
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/user/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Update User Profile</li>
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
                    <form action="{{ url('/user/user-profile/' . $user->id . '/edit') }}" method="POST" id="updateUserprofile">
                        @csrf()

                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" 
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Candidate
                                        Name
                                        <span class="text-danger-600">*</span></label>
                                    <input name="name" type="text" class="form-control radius-8" value="{{ $user->name ?? '' }}"
                                        id="Name">
                                    <div class="text-danger error" id="name_error"></div>
                                </div>
                            </div>
                           
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Email
                                        <span class="text-danger-600">*</span></label>
                                    <input name="email" type="email" class="form-control radius-8" id="Email"
                                        value="{{ $user->email ?? '' }}">
                                    <div class="text-danger error" id="email_error"></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Phone
                                        <span class="text-danger-600">*</span></label>
                                    <input name="phone_number" type="number" class="form-control radius-8" id="Phone"
                                        value="{{ $user->phone_number ?? '' }}">
                                    <div class="text-danger error" id="phone_number_error"></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Father Name
                                        <span class="text-danger-600">*</span></label>
                                    <input name="father_name" type="text" class="form-control radius-8" id="Phone"
                                        value="{{ $user->father_name ?? '' }}">
                                    <div class="text-danger error" id="father_name_error"></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Nationality
                                        <span class="text-danger-600">*</span></label>
                                    <input name="nationality" type="text" class="form-control radius-8" id="nationality"
                                        value="{{ $user->nationality ?? '' }}">
                                    <div class="text-danger error" id="nationality_error"></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        State
                                        <span class="text-danger-600">*</span></label>
                                    <input name="state" type="text" class="form-control radius-8" id="Phone"
                                        value="{{ $user->state ?? '' }}">
                                    <div class="text-danger error" id="state_error"></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Category
                                        <span class="text-danger-600">*</span></label>
                                    <input name="caste_category" type="text" class="form-control radius-8" id="caste_category"
                                        value="{{ $user->caste_category ?? '' }}">
                                    <div class="text-danger error" id="caste_category_error"></div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8"> Address
                                                <span class="text-danger-600">*</span></label>
                                            <textarea name="address" id="" cols="3" rows="3" class="form-control radius-8" >{{ $user->address ?? '' }}</textarea>

                                            <div class="text-danger error" id="address_error"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 d-flex align-items-center" style="height: 100%;">
                                        <div class="w-100">
                                            <label
                                                class="form-label fw-semibold text-primary-light text-sm mb-8 d-block">
                                                Presently Employed <span class="text-danger-600">*</span>
                                            </label>
                                           <div class="d-flex">
                                                <input class="form-check-input" type="radio"
                                                    name="presently_employed" id="employedYes"
                                                    value="Yes" {{ $user->presently_employed == "Yes" ? 'checked' : '' }}>
                                                &nbsp;&nbsp;
                                                <label for="employedYes">Yes</label>

                                                &nbsp;&nbsp;&nbsp;&nbsp;

                                                <input class="form-check-input" type="radio"
                                                    name="presently_employed" id="employedNo"
                                                    value="No" {{ $user->presently_employed == "No" ? 'checked' : '' }}>
                                                &nbsp;&nbsp;
                                                <label for="employedNo">No</label>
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
                                            <input name="total_experience" type="text" value="{{ $user->total_experience ?? '' }}"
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
                                        @if($user->resume_cv)
                                        <a href="{{ asset($user->resume_cv) }}" target="_blank" class="text-success"><i class="fa fa-id-card-o cart-icon-size"  aria-hidden="true"></i> </a>
                                        @endif()
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="mb-20">
                                            <label for="name"
                                                class="form-label fw-semibold text-primary-light text-sm mb-8"> Last Position
                                                <span class="text-danger-600">*</span></label>
                                            <input name="last_position" type="text" value="{{ $user->last_position ?? '' }}"
                                                class="form-control radius-8" id="Experience" >
                                            <div class="text-danger error" id="last_position_error"></div>
                                        </div>
                                    </div>






                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Password
                                        <span class="text-danger-600">*</span></label>
                                    <input name="password" type="text" class="form-control radius-8" id="Password"
                                        value="{{ $user->password_dumy ?? '' }}">
                                    <div class="text-danger error" id="password_error"></div>
                                </div>
                            </div>


                            <div class="d-flex align-items-center justify-content-center gap-3">

                                <button type="submit" class="btn btn-primary border border-primary-600 text-sm  radius-8"
                                    id="updateUserprofilebtn">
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
        $(document).on('submit', '#updateUserprofile', function(ev) {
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
                    $('#updateUserprofilebtn').html('<i class="fa fa-spinner fa-spin"></i> Updating');
                },
                success: function(response) {

                    console.log(response);

                    if (response.status == 300) {

                        $.each(response.message, function(key, err_value) {
                            $('#' + key + '_error').text(err_value[0]);
                        });

                        console.log(response.message);
                        $('#updateUserprofilebtn').html('Update');

                    } else if (response.status == 301) {
                        $('#error_error').text(response.message);
                        $('#updateUserprofilebtn').html('Update');

                    } else if (response.status == 200) {
                        console.log(response.message);
                        swal({
                            text: response.message,
                            icon: "success",
                            button: "Ok",
                        });
                        $('#updateUserprofilebtn').html('Done...');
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
