@extends('user.layout')

@section('content')
    <style>
        .form-control {
            height: 40px;
        }

        .cart-icon-size {
            font-size: 1.5rem; 
        }

        h5.certificate_title {
            font-size: 0.9rem !important;
        }

        h5.certificate_title_sub {
            font-size: 0.8rem !important;
        }
    </style>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Document Upload</h6>
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/user/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Document Upload</li>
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
                    <form action="{{ url('/user/user-documents-update',$userdocument->id) }}" method="POST" id="uploadUserDocuments">
                        @csrf()

                        <div class="row">
                            <input name="user_id" type="hidden" class="form-control radius-8" id="user"
                                value="{{ $userdocument->user_id ?? '' }}" readonly>
                            <input name="application_id" type="hidden" class="form-control radius-8" id="user"
                                value="{{ $userdocument->application_id ?? '' }}" readonly>

                            <div class="mt-3 mb-3">
                                <h5 class="certificate_title">Identity Verification Documents</h5>
                                <hr>
                            </div>

                            @if($userdocument->is_passport_size_photograph_verified == 0 || $userdocument->is_passport_size_photograph_verified == "")
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Passport Size Photograph
                                        <span class="text-danger-600">*</span></label>
                                    <input name="passport_size_photograph" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="passport_size_photograph_error">
                                    </div>
                                </div>

                            </div>
                            @endif

                            @if($userdocument->is_aadhar_card_front_back_verified == 0 || $userdocument->is_aadhar_card_front_back_verified == "")
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Aadhar Card (front/back)
                                        <span class="text-danger-600">*</span></label>
                                    <input name="aadhar_card_front_back" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="aadhar_card_front_back_error"></div>
                                </div>

                            </div>
                            @endif

                            

                            @if($userdocument->is_pan_card_verified == 0 || $userdocument->is_pan_card_verified == "")
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        PAN Card
                                        <span class="text-danger-600">*</span></label>
                                    <input name="pan_card" type="file" class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="pan_card_error"></div>
                                </div>

                            </div>
                            @endif

                            @if($userdocument->is_medical_fitness_certificate_verified == 0 || $userdocument->is_medical_fitness_certificate_verified == "")
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Medical Fitness Certificate (if applicable)
                                        <span class="text-danger-600">*</span></label>
                                    <input name="medical_fitness_certificate" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="medical_fitness_certificate_error">
                                    </div>
                                </div>

                            </div>
                            @endif 

                            @if($userdocument->is_address_proof_if_different_from_aadhar_verified == 0 || $userdocument->is_address_proof_if_different_from_aadhar_verified == "")
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Address Proof (if different from Aadhar)
                                        <span class="text-danger-600">*</span></label>
                                    <input name="address_proof_if_different_from_aadhar" type="file"
                                        class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="address_proof_if_different_from_aadhar_error">
                                    </div>
                                </div>

                            </div>
                            @endif


                            @if($userdocument->is_10th_certificate_verified == 0 || $userdocument->is_10th_certificate_verified == "")
                            <div class="mt-3 mb-3">
                                <h5 class="certificate_title">Educational Certificates</h5>
                                <hr>
                            </div>

                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        10th Certificates
                                        <span class="text-danger-600">*</span></label>
                                    <input name="10th_certificate" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="10th_certificate_error"></div>
                                </div>

                            </div>
                            @endif

                            @if($userdocument->is_12th_certificate_verified == 0 || $userdocument->is_12th_certificate_verified == "")
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        12th Certificates
                                        <span class="text-danger-600">*</span></label>
                                    <input name="12th_certificate" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="12th_certificate_error"></div>
                                </div>

                            </div>
                            @endif

                            @if($userdocument->is_graduation_certificate_verified == 0 || $userdocument->is_graduation_certificate_verified == "")
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Graduation Certificates
                                        <span class="text-danger-600">*</span></label>
                                    <input name="graduation_certificate" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="graduation_certificate_error"></div>
                                </div>

                            </div>
                            @endif 

                             @if($userdocument->is_post_graduation_certificate_verified == 0 || $userdocument->is_post_graduation_certificate_verified == "")
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Post Graduation Certificates
                                        <span class="text-danger-600">*</span></label>
                                    <input name="post_graduation_certificate" type="file"
                                        class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="post_graduation_certificate_error">
                                    </div>
                                </div>

                            </div>
                            @endif



                            @if($userdocument->is_experience_letters_verified == 0 || $userdocument->is_experience_letters_verified == "")
                            <div class="mt-3 mb-3">
                                <h5 class="certificate_title">Previous Company verification Documents</h5>
                                <hr>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Experience Letters
                                        <span class="text-danger-600">*</span></label>
                                    <input name="experience_letters" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="experience_letters_error">
                                    </div>
                                </div>

                            </div>
                            @endif

                            @if($userdocument->is_relieving_letter_from_last_employer_verified == 0 || $userdocument->is_relieving_letter_from_last_employer_verified == "")
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Relieving Letter from Last Employer
                                        <span class="text-danger-600">*</span></label>
                                    <input name="relieving_letter_from_last_employer" type="file"
                                        class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="relieving_letter_from_last_employer_error">
                                    </div>
                                </div>

                            </div>
                            @endif

                            @if($userdocument->is_salary_slips_1_verified == 0 || $userdocument->is_salary_slips_1_verified == "")
                            <div class="mt-1 mb-1">
                                <h5 class="certificate_title_sub">Last 3 Months’ Salary Slips</h5>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Slip 1
                                        <span class="text-danger-600">*</span></label>
                                    <input name="salary_slips_1" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="salary_slips_1_error">
                                    </div>
                                </div>

                            </div>
                            @endif

                            @if($userdocument->is_salary_slips_2_verified == 0 || $userdocument->is_salary_slips_2_verified == "")
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Slip 2
                                        <span class="text-danger-600">*</span></label>
                                    <input name="salary_slips_2" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="salary_slips_2_error">
                                    </div>
                                </div>

                            </div>
                            @endif

                            @if($userdocument->is_salary_slips_3_verified == 0 || $userdocument->is_salary_slips_3_verified == "")
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Slip 3
                                        <span class="text-danger-600">*</span></label>
                                    <input name="salary_slips_3" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="salary_slips_3_error">
                                    </div>
                                </div>

                            </div>
                            @endif


                            @if($userdocument->is_bank_details_verified == 0 || $userdocument->is_bank_details_verified == "")
                            <div class="mt-3 mb-3">
                                <h5 class="certificate_title">Bank Details</h5>
                                <hr>
                            </div>

                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Bank Name
                                        <span class="text-danger-600">*</span></label>
                                    <input name="bank_name" type="text" value="{{ $userdocument->bank_name ?? '' }}"
                                        class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="bank_name_error">
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Account Number
                                        <span class="text-danger-600">*</span></label>
                                    <input name="account_number" type="text"
                                        value="{{ $userdocument->account_number ?? '' }}" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="account_number_error">
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        IFSC Code
                                        <span class="text-danger-600">*</span></label>
                                    <input name="ifsc_code" type="text" value="{{ $userdocument->ifsc_code ?? '' }}"
                                        class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="ifsc_code_error">
                                    </div>
                                </div>

                            </div>
                            @endif


                            @if($userdocument->is_cancelled_cheque_or_bank_passbook_copy_verified == 0 || $userdocument->is_cancelled_cheque_or_bank_passbook_copy_verified == "")
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Cancelled Cheque or Bank Passbook Copy
                                        <span class="text-danger-600">*</span></label>
                                    <input name="cancelled_cheque_or_bank_passbook_copy" type="file"
                                        class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="cancelled_cheque_or_bank_passbook_copy_error">
                                    </div>
                                </div>

                            </div>
                            @endif

                            @if($userdocument->is_uan_account_number_verified == 0 || $userdocument->is_uan_account_number_verified == "")
                            <div class="mt-3 mb-3">
                                <h5 class="certificate_title">Employees' Provident Fund Organisation (EPFO)</h5>
                                <hr>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Have Provident Fund Account </label>
                                    <select name="is_have_uan_account" id="" class="form-select" required>
                                        <option value="">Select</option>
                                        <option value="1" {{ $userdocument->is_have_uan_account == 1 ? 'selected':'' }}>Yes</option>
                                        <option value="2" {{ $userdocument->is_have_uan_account == 2 ? 'selected':'' }}>No</option>
                                    </select>
                                    <div class="text-danger error" id="is_have_uan_account_error">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        UAN Account Number </label>
                                    <input name="uan_account_number" type="text" class="form-control radius-8" value="{{ $userdocument->uan_account_number ?? '' }}"
                                        id="Experience">
                                    <div class="text-danger error" id="uan_account_number_error">
                                    </div>
                                </div>

                            </div>
                            @endif






                            <div class="d-flex align-items-center justify-content-center gap-3">

                                <button type="submit" class="btn btn-primary border border-primary-600 text-sm  radius-8"
                                    id="uploadUserDocumentsbtn">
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
        $(document).on('submit', '#uploadUserDocuments', function(ev) {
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
                    $('#uploadUserDocumentsbtn').html('<i class="fa fa-spinner fa-spin"></i> Submitting');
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
                        $('#uploadUserDocumentsbtn').html('Update');

                    } else if (response.status == 301) {
                        $('#error_error').text(response.message);
                        $('#uploadUserDocumentsbtn').html('Update');

                    } else if (response.status == 200) {
                        console.log(response.message);
                        swal({
                            text: response.message,
                            icon: "success",
                            button: "Ok",
                        });
                        $('#uploadUserDocumentsbtn').html('Done...');
                        setTimeout(() => {
                            window.location.href = "/user/dashboard";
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
