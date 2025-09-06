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
        <h6 class="fw-semibold mb-0">Documents Submittion & Profile Update</h6>
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/user/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Documents Submittion & Profile Update</li>
            <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
        </ul>
    </div>

    <div class="col-lg-12 mb-3">
        <div class="card h-100">
            <div class="card-body p-24">



                <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel"
                    aria-labelledby="pills-edit-profile-tab" tabindex="0">
                    <div class="mt-3 mb-3">
                        <h5 class="certificate_title">Personal Information</h5>
                        <hr>
                    </div>
                    <form action="{{ url('/user/user-profile-details-for-verification/' . $user->id . '/edit') }}"
                        method="POST" id="updateUserprofile">
                        @csrf()

                        <div class="row">
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Title </label>

                                    <select name="name_title" class="form-select" id="" required>
                                        <option value="">Select</option>
                                        <option value="Mr." {{ $user->name_title == 'Mr.' ? 'selected' : '' }}>Mr.
                                        </option>
                                        <option value="Mrs." {{ $user->name_title == 'Mrs.' ? 'selected' : '' }}>Mrs.
                                        </option>
                                        <option value="Ms." {{ $user->name_title == 'Ms.' ? 'selected' : '' }}>Ms.
                                        </option>
                                    </select>
                                    <div class="text-danger error" id="name_title_error"></div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">First Name </label>

                                    <input name="first_name" type="text" class="form-control radius-8" required
                                        value="{{ $user->name ?? '' }}" id="first_name">
                                    <div class="text-danger error" id="first_name_error"></div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Middle Name </label>

                                    <input name="middle_name" type="text" class="form-control radius-8"
                                        value="{{ $user->middle_name ?? '' }}" id="middle_name">
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Last Name </label>

                                    <input name="last_name" type="text" class="form-control radius-8" required
                                        value="{{ $user->last_name ?? '' }}" id="last_name">
                                    <div class="text-danger error" id="last_name_error"></div>
                                </div>
                            </div>
                            <!-- Gender -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="gender" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Gender
                                    </label>
                                    <select name="gender" class="form-select" id="gender" required>
                                        <option value="">Select</option>
                                        <option value="Male" {{ $user->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ $user->gender == 'Female' ? 'selected' : '' }}>Female
                                        </option>
                                        <option value="Other" {{ $user->gender == 'Other' ? 'selected' : '' }}>Other
                                        </option>
                                    </select>
                                    <div class="text-danger error" id="gender_error"></div>
                                </div>
                            </div>

                            <!-- Father Name -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="father_name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Father Name
                                    </label>
                                    <input type="text" class="form-control" name="father_name" id="father_name"
                                        value="{{ $user->father_name ?? '' }}" required>
                                    <div class="text-danger error" id="father_name_error"></div>
                                </div>
                            </div>

                            <!-- Mother Name -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="mother_name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Mother Name
                                    </label>
                                    <input type="text" class="form-control" name="mother_name" id="mother_name"
                                        value="{{ $user->mother_name ?? '' }}" required>
                                    <div class="text-danger error" id="mother_name_error"></div>
                                </div>
                            </div>

                            <!-- Date of Birth -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="dob" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Date of Birth
                                    </label>
                                    <input type="text" class="form-control" name="dob" id="dob"
                                        value="{{ $user->dob ?? '' }}" required>
                                    <div class="text-danger error" id="dob_error"></div>
                                </div>
                            </div>

                            <!-- Personal Email ID -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="personal_email"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Personal Email ID
                                    </label>
                                    <input type="email" class="form-control" name="personal_email" id="personal_email"
                                        value="{{ $user->email ?? '' }}" required>
                                    <div class="text-danger error" id="personal_email_error"></div>
                                </div>
                            </div>

                            <!-- Personal Contact Number -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="personal_contact"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Personal Contact Number
                                    </label>
                                    <input type="text" class="form-control" name="personal_contact"
                                        value="{{ $user->personal_contact ?? '' }}" required id="personal_contact">
                                    <div class="text-danger error" id="personal_contact_error"></div>
                                </div>
                            </div>

                            <!-- Emergency Contact No. -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="emergency_contact"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Emergency Contact No.
                                    </label>
                                    <input type="text" class="form-control" name="emergency_contact"
                                        value="{{ $user->emergency_contact ?? '' }}" required id="emergency_contact">
                                    <div class="text-danger error" id="emergency_contact_error"></div>
                                </div>
                            </div>

                            <!-- Religion -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="religion" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Religion
                                    </label>
                                    <input type="text" class="form-control" name="religion" id="religion"
                                        value="{{ $user->religion ?? '' }}" required>
                                    <div class="text-danger error" id="religion_error"></div>
                                </div>
                            </div>

                            <!-- Nationality -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="nationality"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Nationality
                                    </label>
                                    <input type="text" class="form-control" name="nationality" id="nationality"
                                        value="{{ $user->nationality ?? '' }}" required>
                                    <div class="text-danger error" id="nationality_error"></div>
                                </div>
                            </div>

                            <!-- Blood Group -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="blood_group"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Blood Group
                                    </label>
                                    <select name="blood_group" class="form-select" id="blood_group">
                                        <option value="">Select</option>
                                        <option value="A+" {{ $user->blood_group == 'A+' ? 'selected' : '' }}>A+
                                        </option>
                                        <option value="A-" {{ $user->blood_group == 'A-' ? 'selected' : '' }}>A-
                                        </option>
                                        <option value="B+" {{ $user->blood_group == 'B+' ? 'selected' : '' }}>B+
                                        </option>
                                        <option value="B-" {{ $user->blood_group == 'B-' ? 'selected' : '' }}>B-
                                        </option>
                                        <option value="O+" {{ $user->blood_group == 'O+' ? 'selected' : '' }}>O+
                                        </option>
                                        <option value="O-" {{ $user->blood_group == 'O-' ? 'selected' : '' }}>O-
                                        </option>
                                        <option value="AB+" {{ $user->blood_group == 'AB+' ? 'selected' : '' }}>AB+
                                        </option>
                                        <option value="AB-" {{ $user->blood_group == 'AB-' ? 'selected' : '' }}>AB-
                                        </option>
                                    </select>
                                    <div class="text-danger error" id="blood_group_error"></div>
                                </div>
                            </div>

                            <!-- Identification Mark -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="identification_mark"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Identification Mark
                                    </label>
                                    <input type="text" class="form-control" name="identification_mark"
                                        value="{{ $user->identification_mark ?? '' }}" id="identification_mark">
                                </div>
                            </div>

                            <!-- Marital Status -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="marital_status"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Marital Status
                                    </label>
                                    <select name="marital_status" class="form-select" id="marital_status" required>
                                        <option value="">Select</option>
                                        <option value="Single" {{ $user->marital_status == 'Single' ? 'selected' : '' }}>
                                            Single</option>
                                        <option value="Married"
                                            {{ $user->marital_status == 'Married' ? 'selected' : '' }}>
                                            Married</option>
                                        <option value="Divorced"
                                            {{ $user->marital_status == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                        <option value="Widowed"
                                            {{ $user->marital_status == 'Widowed' ? 'selected' : '' }}>
                                            Widowed</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Marriage Anniversary -->
                            <div class="col-lg-3">
                                <div class="mb-20">
                                    <label for="marriage_anniversary"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Marriage Anniversary (if applicable)
                                    </label>
                                    <input type="text" class="form-control" name="marriage_anniversary"
                                        value="{{ $user->marriage_anniversary ?? '' }}" id="marriage_anniversary">
                                </div>
                            </div>

                            <!-- Permanent Address -->
                            <div class="col-lg-12">
                                <div class="mb-20">
                                    <label for="permanent_address"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Permanent Address
                                    </label>
                                    <textarea class="form-control" name="permanent_address" id="permanent_address" rows="2" required>{{ $user->permanent_address ?? '' }}</textarea>
                                    <div class="text-danger error" id="permanent_address_error"></div>
                                </div>
                            </div>

                            <!-- Temporary Address -->
                            <div class="col-lg-12">
                                <div class="mb-20">
                                    <label for="temporary_address"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Temporary Address
                                    </label>
                                    <textarea class="form-control" name="temporary_address" id="temporary_address" rows="2" required>{{ $user->temporary_address ?? '' }}</textarea>
                                    <div class="text-danger error" id="temporary_address_error"></div>
                                </div>
                            </div>



                            <!-- Highest Qualification -->
                            <div class="col-lg-4">
                                <div class="mb-20">
                                    <label for="highest_qualification"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Highest Qualification
                                    </label>
                                    <input type="text" class="form-control" name="highest_qualification"
                                        value="{{ $user->highest_qualification ?? '' }}" required
                                        id="highest_qualification">
                                    <div class="text-danger error" id="highest_qualification_error"></div>
                                </div>
                            </div>

                            <!-- Completed in Year -->
                            <div class="col-lg-4">
                                <div class="mb-20">
                                    <label for="completed_year"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Completed in Year
                                    </label>
                                    <input type="number" class="form-control" name="completed_year" id="completed_year"
                                        value="{{ $user->completed_year ?? '' }}" required min="1950"
                                        max="2099">
                                    <div class="text-danger error" id="completed_year_error"></div>
                                </div>
                            </div>

                            <!-- University Detail -->
                            <div class="col-lg-4">
                                <div class="mb-20">
                                    <label for="university_detail"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        University / Institute Detail
                                    </label>
                                    <input type="text" class="form-control" name="university_detail"
                                        value="{{ $user->university_detail ?? '' }}" required id="university_detail">
                                    <div class="text-danger error" id="university_detail_error"></div>
                                </div>
                            </div>

                            <!-- Professional Course (If Any) -->
                            <div class="col-lg-12">
                                <div class="mb-20">
                                    <label for="professional_course"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Professional Course (If Any)
                                    </label>
                                    <input type="text" class="form-control" name="professional_course"
                                        value="{{ $user->professional_course ?? '' }}" id="professional_course">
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

    <div class="col-lg-12">
        <div class="card h-100">
            <div class="card-body p-24">



                <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel"
                    aria-labelledby="pills-edit-profile-tab" tabindex="0">





                    <!-- Upload Image End -->
                    <form action="{{ url('/user/user-documents-upload') }}" method="POST" id="uploadUserDocuments">
                        @csrf()

                        <div class="row">
                            <input name="user_id" type="hidden" class="form-control radius-8" id="user"
                                value="{{ $user->id ?? '' }}" readonly>
                            <input name="application_id" type="hidden" class="form-control radius-8" id="user"
                                value="{{ $application_id->id ?? '' }}" readonly>







                            <div class="mt-3 mb-3">
                                <h5 class="certificate_title">Identity Verification Documents</h5>
                                <hr>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Passport Size Photograph </label>

                                    <input name="passport_size_photograph" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="passport_size_photograph_error">
                                    </div>
                                </div>

                            </div>

                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Aadhar Card (front/back) </label>

                                    <input name="aadhar_card_front_back" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="aadhar_card_front_back_error"></div>
                                </div>

                            </div>

                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        PAN Card </label>

                                    <input name="pan_card" type="file" class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="pan_card_error"></div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Medical Fitness Certificate (if applicable) </label>

                                    <input name="medical_fitness_certificate" type="file"
                                        class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="medical_fitness_certificate_error">
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Address Proof (if different from Aadhar) </label>

                                    <input name="address_proof_if_different_from_aadhar" type="file"
                                        class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="address_proof_if_different_from_aadhar_error">
                                    </div>
                                </div>

                            </div>


                            <div class="mt-3 mb-3">
                                <h5 class="certificate_title">Educational Certificates</h5>
                                <hr>
                            </div>

                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        10th Certificates </label>

                                    <input name="10th_certificate" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="10th_certificate_error"></div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        12th Certificates </label>

                                    <input name="12th_certificate" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="12th_certificate_error"></div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Graduation Certificates </label>

                                    <input name="graduation_certificate" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="graduation_certificate_error"></div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Post Graduation Certificates </label>

                                    <input name="post_graduation_certificate" type="file"
                                        class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="post_graduation_certificate_error">
                                    </div>
                                </div>

                            </div>



                            <div class="mt-3 mb-3">
                                <h5 class="certificate_title">Previous Company verification Documents</h5>
                                <hr>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Experience Letters </label>

                                    <input name="experience_letters" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="experience_letters_error">
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Relieving Letter from Last Employer </label>

                                    <input name="relieving_letter_from_last_employer" type="file"
                                        class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="relieving_letter_from_last_employer_error">
                                    </div>
                                </div>

                            </div>
                            <div class="mt-1 mb-1">
                                <h5 class="certificate_title_sub">Last 3 Months’ Salary Slips</h5>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Slip 1 </label>

                                    <input name="salary_slips_1" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="salary_slips_1_error">
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Slip 2 </label>

                                    <input name="salary_slips_2" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="salary_slips_2_error">
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Slip 3 </label>

                                    <input name="salary_slips_3" type="file" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="salary_slips_3_error">
                                    </div>
                                </div>

                            </div>
                            <div class="mt-3 mb-3">
                                <h5 class="certificate_title">Bank Details</h5>
                                <hr>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Bank Name </label>

                                    <input name="bank_name" type="text" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="bank_name_error">
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Account Number </label>

                                    <input name="account_number" type="text" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="account_number_error">
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        IFSC Code </label>

                                    <input name="ifsc_code" type="text" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="ifsc_code_error">
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Cancelled Cheque or Bank Passbook Copy </label>

                                    <input name="cancelled_cheque_or_bank_passbook_copy" type="file"
                                        class="form-control radius-8" id="Experience">
                                    <div class="text-danger error" id="cancelled_cheque_or_bank_passbook_copy_error">
                                    </div>
                                </div>

                            </div>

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
                                        <option value="1">Yes</option>
                                        <option value="2">No</option>
                                    </select>
                                    <div class="text-danger error" id="is_have_uan_account_error">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        UAN Account Number </label>
                                    <input name="uan_account_number" type="text" class="form-control radius-8"
                                        id="Experience">
                                    <div class="text-danger error" id="uan_account_number_error">
                                    </div>
                                </div>

                            </div> 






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
