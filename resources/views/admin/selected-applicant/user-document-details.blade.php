@extends('admin.layout')

@section('content')
    <style>
        table {
            width: 100%;
            border-collapse: collapse; 
            margin-bottom: 10px;
            /* background-color: #f9f9f9; */
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }

        td {
            padding: 2px 1px;
            vertical-align: top;
            width: 50%;
            font-size: 13px;
        }

        .label {
            font-weight: bold;
            color: #2c3e50;
        }

        .cart-icon-size {
            font-size: 1.5rem;
        }

        .round_heading_font {
            font-size: 1rem !important;
        }

        span.round_1_mail_message_format {
            font-size: 0.8rem !important;
        }

        .first_round_success_section {
            /* background-color: #06ea066b; */
            border-radius: 10px;
            text-align: center;
            border: 2px solid #06ea066b;
        }

        .first_round_success_section_h3 {
            color: #06ea06fc;
            font-size: 1rem !important;
        }

        .first_round_danger_section {
            /* background-color: #06ea066b; */
            border-radius: 10px;
            text-align: center;
            border: 2px solid red;
        }

        .first_round_danger_section_h3 {
            color: red;
            font-size: 1rem !important;
        }

        .subtitle_label {
            font-size: 0.7rem !important;
        }

        
h5.modal_subtitle {
    font-size: 0.9rem !important;
}
p.modal_description {
    font-size: 0.8rem !important;
}
 h4.modal-title {
    font-size: 1rem !important;
}
.modal-dialog {
    max-width: 61rem;
}

        .ck.ck-content.ck-editor__editable.ck-rounded-corners.ck-editor__editable_inline.ck-blurred {
            font-size: 0.7rem !important;
        }

        @media (min-width: 320px) and (max-width: 800px) {
            table {
                width: 100% !important;
            }

            .popup-image {
                width: 150px !important;
                height: 100px !important;
            }

        }

        .round_clear_check_box {
            color: green;
            font-size: 2rem;
        }

        /* .section {
                                            padding: 20px;
                                        } */

        .popup-image {
            width: 160px;
            height: 120px;
            cursor: pointer;
            /* margin: 10px; */
            border: 1px solid #eaeaea;
            transition: transform 0.2s;
            object-fit: cover;
        }

        .popup-image:hover {
            transform: scale(1.05);
        }

        .popup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.9);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .popup img {
            max-width: 90vw;
            max-height: 90vh;
            border-radius: 10px;
        }

        .close-btn {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 30px;
            color: white;
            cursor: pointer;
            background: rgba(0, 0, 0, 0.6);
            padding: 5px 12px;
            border-radius: 5px;
        }

        h2.document_main_heading {
            font-size: 1rem !important;
        }

        i.fa.fa-download.cart-icon-size {
            color: green;
        }

        i.fa.fa-eye.cart-icon-size {
            color: green;
        }
    </style> 


    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">User Details & Documents</h6>


        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">User Details & Documents</li>
            <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
        </ul>
    </div>



    <div class="col-lg-12">
        <div class="card h-100">

            <div class="card-body p-24">
                <h2 class="document_main_heading">Candidates Details</h2>
                <hr><br>


                <table>
                    <tr>
                        <td><span class="label">Candidate Name:</span> </td>
                        <td><span class="label"></span> {{ ucfirst($user['jobapplication']->candidate_name) ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Email:</span></td>
                        <td><span class="label"></span> {{ $user['jobapplication']->email ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Phone No:</span></td>
                        <td><span class="label"></span> {{ $user['jobapplication']->phone_number ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Position Applied:</span></td>
                        <td><span class="label"></span> {{ $user['jobapplication']->position_applied ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Source Of Vacancy:</span></td>
                        <td><span class="label"></span> {{ $user['jobapplication']->source_of_vacancy ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Presently Employed:</span></td>
                        <td><span class="label"></span> {{ $user['jobapplication']->presently_employed ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Total Experience:</span></td>
                        <td><span class="label"></span> {{ $user['jobapplication']->total_experience ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Last Position:</span></td>
                        <td><span class="label"></span> {{ ucfirst($user['jobapplication']->last_position) ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Resume:</span></td>
                        <td><span class="label"></span>
                            @if ($user['jobapplication']->resume_cv)
                                <a href="{{ asset($user['jobapplication']->resume_cv) }}" target="_blank"
                                    class="text-success"><i class="fa fa-id-card-o cart-icon-size" aria-hidden="true"></i>
                                </a>
                            @endif()
                        </td>
                        </td>
                    </tr>

                </table>
                <br>

                <h2 class="document_main_heading">Personal Details</h2>
                <hr><br>
                <div class="row mb-5">

                    <div class="col-lg-6">
                        <table>
                            <tr>
                                <td><span class="label">Title :</span> </td>
                                <td><span class="label"></span> {{ $user->name_title ?? '' }} {{ $user->first_name ?? '' }} {{ $user->middle_name ?? '' }} {{ $user->last_name ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Gender :</span> </td>
                                <td><span class="label"></span> {{ $user->gender ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Date of Birth :</span> </td>
                                <td><span class="label"></span> {{ $user->dob ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Personal Email ID :</span> </td>
                                <td><span class="label"></span> {{ $user->personal_email ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Personal Contact Number :</span> </td>
                                <td><span class="label"></span> {{ $user->personal_contact ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Emergency Contact No :</span> </td>
                                <td><span class="label"></span> {{ $user->emergency_contact ?? '' }}</td>
                            </tr> 
                            <tr>
                                <td><span class="label">Father Name :</span> </td>
                                <td><span class="label"></span> {{ $user->father_name ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Mother Name :</span> </td>
                                <td><span class="label"></span> {{ $user->mother_name ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Highest Qualification :</span> </td>
                                <td><span class="label"></span> {{ $user->highest_qualification ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">University / Institute Detail :</span> </td>
                                <td><span class="label"></span> {{ $user->university_detail ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Completed in Year :</span> </td>
                                <td><span class="label"></span> {{ $user->completed_year ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Professional Course (If Any) :</span> </td>
                                <td><span class="label"></span> {{ $user->professional_course ?? '' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-lg-6">
                        <table>
                           <tr>
                                <td><span class="label">Religion :</span> </td> 
                                <td><span class="label"></span> {{ $user->religion ?? '' }}</td>
                            </tr>
                            
                              <tr>
                                <td><span class="label">Caste Category :</span> </td>
                                <td><span class="label"></span> {{ $user['jobapplication']->caste_category ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Blood Group :</span> </td>
                                <td><span class="label"></span> {{ $user->blood_group ?? '' }}</td>
                            </tr>
                            
                            <tr>
                                <td><span class="label">Marital Status :</span> </td>
                                <td><span class="label"></span> {{ $user->marital_status ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Marriage Anniversary :</span> </td>
                                <td><span class="label"></span> {{ $user->marriage_anniversary ?? '' }}</td>
                            </tr>
                             <tr>
                                <td><span class="label">State:</span></td>
                                <td><span class="label"></span> {{ ucfirst($user['jobapplication']->state) ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Nationality :</span> </td>
                                <td><span class="label"></span> {{ $user->nationality ?? '' }}</td>
                            </tr>
                             <tr>
                                <td><span class="label">Permanent Address :</span> </td>
                                <td><span class="label"></span> {{ $user->permanent_address ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Temporary Address :</span> </td>
                                <td><span class="label"></span> {{ $user->temporary_address ?? '' }}</td>
                            </tr>
                            <tr>
                                <td><span class="label">Identification Mark :</span> </td>
                                <td><span class="label"></span> {{ $user->identification_mark ?? '' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>


                <form action="{{ url('/admin/verify-user-documents-recode-update/' . $document->id) }}" method="POST"
                    id="updateUserDocumentConformation">
                    @csrf()
 
                    <!-- Section 1 -->
                    <div class="section mt-2">

                       
                        <h2 class="document_main_heading">Bank Details</h2>
                        <hr><br>


                        <input type="hidden" name="user_id" value="{{ $user->id ?? '' }}" id="">
                        <input type="hidden" name="application_id" value="{{ $user['jobApplication']->id ?? '' }}"
                            id="">
                        <div class="row ">

                            <div class="col-lg-6">
                                <table>
                                    <tr>
                                        <td><span class="label">Bank Name :</span> </td>
                                        <td><span class="label"></span> {{ ucfirst($document->bank_name) ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <td><span class="label">Account Number :</span> </td>
                                        <td><span class="label"></span> {{ ucfirst($document->account_number) ?? '' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><span class="label">IFSC Code :</span> </td>
                                        <td><span class="label"></span> {{ ucfirst($document->ifsc_code) ?? '' }}</td>
                                    </tr>
                                </table>
                                <div class="form-check style-check d-flex align-items-center">
                                    <input class="form-check-input border border-neutral-300" type="checkbox"
                                        @if ($document->is_bank_details_verified == 1) checked @endif name="is_bank_details_verified"
                                        value="1" id="is_bank_verified">
                                    <label class="form-check-label" for="is_bank_verified">Is Bank Details Verified </label>
                                </div>
                            </div>

                            <div class="col-lg-6 col-12">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">Cancelled
                                    Cheque or Bank Passbook Copy </label> <br>
                                <img src="{{ asset($document->cancelled_cheque_or_bank_passbook_copy) }}"
                                    class="popup-image" alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->cancelled_cheque_or_bank_passbook_copy) }}" download
                                        class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_cancelled_cheque_or_bank_passbook_copy_verified == 1) checked @endif
                                            name="is_cancelled_cheque_or_bank_passbook_copy_verified" value="1">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>

                         <h2 class="document_main_heading">Employees' Provident Fund Organisation (EPFO)</h2>
                        <hr><br>
                        <div class="row mb-5">
                            <div class="col-lg-6">
                                <table>
                                    <tr>
                                        <td><span class="label">Have Provident Fund Account :</span> </td>
                                        <td><span class="label"></span>@if($document->is_have_uan_account == 1) Yes @else No @endif</td>
                                    </tr>
                                    <tr>
                                        <td><span class="label">UAN Account Number :</span> </td>
                                        <td><span class="label"></span> {{ ucfirst($document->uan_account_number) ?? '' }}
                                        </td>
                                    </tr>
                                </table> 
                                <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_uan_account_number_verified == 1) checked @endif
                                            name="is_uan_account_number_verified" value="1">
                                    </div>
                            </div>
                            <div class="col-lg-6">
                                <a href="javascipt::void(0)" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#uanAccountMailSend"><i class="fa fa-envelope"></i></a> 
                                @if($document->uan_account_generate_steps_mail_sent == 1) 
                                <p class="text-success label subtitle_label">Link Sent</p>
                                @endif 
                            </div>  
                        </div>



                        <h2 class="document_main_heading">Identity Verification Documents</h2>
                        <hr><br>

                        <div class="row ">
                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">Passport
                                    Size
                                    Photograph</label> <br>
                                <img src="{{ asset($document->passport_size_photograph) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->passport_size_photograph) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_passport_size_photograph_verified == 1) checked @endif
                                            name="is_passport_size_photograph_verified" value="1">
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">Aadhar
                                    Card
                                    (front/back)</label> <br>
                                <img src="{{ asset($document->aadhar_card_front_back) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->aadhar_card_front_back) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_aadhar_card_front_back_verified == 1) checked @endif
                                            name="is_aadhar_card_front_back_verified" value="1">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">PAN Card
                                </label> <br>
                                <img src="{{ asset($document->pan_card) }}" class="popup-image" alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->pan_card) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_pan_card_verified == 1) checked @endif name="is_pan_card_verified"
                                            value="1">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">Medical
                                    Fitness Certificate</label> <br>
                                <img src="{{ asset($document->medical_fitness_certificate) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->medical_fitness_certificate) }}" download
                                        class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_medical_fitness_certificate_verified == 1) checked @endif
                                            name="is_medical_fitness_certificate_verified" value="1">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">Address
                                    Proof </label> <br>
                                <img src="{{ asset($document->address_proof_if_different_from_aadhar) }}"
                                    class="popup-image" alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->address_proof_if_different_from_aadhar) }}" download
                                        class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_address_proof_if_different_from_aadhar_verified == 1) checked @endif
                                            name="is_address_proof_if_different_from_aadhar_verified" value="1">
                                    </div>
                                </div>
                            </div>

                        </div>
                        <br>
                        <h2 class="document_main_heading">Educational Certificates</h2>
                        <hr><br>
                        <div class="row ">

                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">10th
                                    Certificates </label> <br>
                                <img src="{{ asset($document['10th_certificate']) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document['10th_certificate']) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_10th_certificate_verified == 1) checked @endif
                                            name="is_10th_certificate_verified" value="1">
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">12th
                                    Certificates </label> <br>
                                <img src="{{ asset($document['12th_certificate']) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document['12th_certificate']) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_12th_certificate_verified == 1) checked @endif
                                            name="is_12th_certificate_verified" value="1">
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">Graduation
                                    Certificates
                                </label> <br>
                                <img src="{{ asset($document->graduation_certificate) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->graduation_certificate) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_graduation_certificate_verified == 1) checked @endif
                                            name="is_graduation_certificate_verified" value="1">
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">Post
                                    Graduation Certificates </label> <br>
                                <img src="{{ asset($document->post_graduation_certificate) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->post_graduation_certificate) }}" download
                                        class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_post_graduation_certificate_verified == 1) checked @endif
                                            name="is_post_graduation_certificate_verified" value="1">
                                    </div>

                                </div>
                            </div>

                        </div>
                        <br>
                        <h2 class="document_main_heading">Previous Company verification Documents</h2>
                        <hr><br>
                        <div class="row ">

                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">Experience
                                    Letters </label>
                                <br>
                                <img src="{{ asset($document->experience_letters) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->experience_letters) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_experience_letters_verified == 1) checked @endif
                                            name="is_experience_letters_verified" value="1">
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">Relieving
                                    Letter</label> <br>
                                <img src="{{ asset($document->relieving_letter_from_last_employer) }}"
                                    class="popup-image" alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->relieving_letter_from_last_employer) }}" download
                                        class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_relieving_letter_from_last_employer_verified == 1) checked @endif
                                            name="is_relieving_letter_from_last_employer_verified" value="1">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">Slip
                                    1</label> <br>
                                <img src="{{ asset($document->salary_slips_1) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->salary_slips_1) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_salary_slips_1_verified == 1) checked @endif
                                            name="is_salary_slips_1_verified" value="1">
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">Slip
                                    2</label> <br>
                                <img src="{{ asset($document->salary_slips_2) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->salary_slips_2) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_salary_slips_2_verified == 1) checked @endif
                                            name="is_salary_slips_2_verified" value="1">
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-2 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm subtitle_label ">Slip
                                    3</label> <br>
                                <img src="{{ asset($document->salary_slips_3) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($document->salary_slips_3) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                    <div class="form-check style-check d-flex align-items-center mt-1">
                                        <input class="form-check-input border border-neutral-300" type="checkbox"
                                            @if ($document->is_salary_slips_3_verified == 1) checked @endif
                                            name="is_salary_slips_3_verified" value="1">
                                    </div>

                                </div>
                            </div>

                        </div>
                        <br>
                        <div class="form-check style-check d-flex align-items-center">
                            <input class="form-check-input border border-neutral-300" type="checkbox"
                                name="ask_candidate_pending_document" value="1" id="ask_candidate_pending_document">
                            <label class="form-check-label" for="ask_candidate_pending_document">Ask Candidate Pending
                                Document </label>
                        </div>
                        <div class="form-check style-check d-flex align-items-center">
                            <input class="form-check-input border border-neutral-300" type="checkbox"
                                @if ($document->document_verification_completed == 1) checked @endif name="document_verification_completed"
                                value="1" id="document_verification_completed">
                            <label class="form-check-label" for="document_verification_completed">Document Verification
                                Completed </label>
                        </div>



                    </div>

                    <button type="submit" class="btn btn-primary border border-primary-600 text-sm  radius-8 mt-3"
                        id="updateUserDocumentConformationbtn">
                        Update
                    </button>

                </form>

                <!-- Popup -->
                <div id="popup" class="popup">
                    <span class="close-btn" onclick="closePopup(event)">×</span>
                    <img id="popup-img" src="" alt="Popup Image" />
                </div>
            </div>
        </div>
    </div>


    <!-- The Modal -->
    <div class="modal" id="uanAccountMailSend">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ url('/admin/user-pf-account-tutorial-mail-sent/' . $document->id) }}" method="POST"
                    id="userPfaccounttutorialMailsent">
                    @csrf()
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">PF Account Mail To Candidate</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <!-- Modal Body -->
                <div class="modal-body">
                    
                    <input type="hidden" name="user_id_pf" value="{{ $user->id ?? '' }}" id="">
                    <input type="hidden" name="application_id_pf" value="{{ $user['jobApplication']->id ?? '' }}"
                            id="">
                    <h5 class="modal_subtitle">Mail</h5>
                    <textarea name="uan_account_generate_steps_mail" id="job_description" class="form-control" cols="5" rows="5">{{ $uan_mail_formate ?? '' }}</textarea>
                    
                </div>
                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success btn-sm" id="userPfaccounttutorialMailsentbtn" data-bs-dismiss="modal">Send</button>
                </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Attach to all images with class 'popup-image'
        document.querySelectorAll('.popup-image').forEach(img => {
            img.addEventListener('click', function() {
                document.getElementById('popup-img').src = this.src;
                document.getElementById('popup').style.display = 'flex';
            });
        });

        // Close popup
        function closePopup(event) {
            event.stopPropagation();
            document.getElementById('popup').style.display = 'none';
        }

        // Also close when clicking outside the image
        document.getElementById('popup').addEventListener('click', function(e) {
            if (e.target.id === 'popup') {
                this.style.display = 'none';
            }
        });
    </script>


    <script>
        $(document).on('submit', '#userPfaccounttutorialMailsent', function(ev) {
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
                    $('#userPfaccounttutorialMailsentbtn').html(
                        '<i class="fa fa-spinner fa-spin"></i> Sending');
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
                        $('#userPfaccounttutorialMailsentbtn').html('Send');

                    } else if (response.status == 301) {
                        $('#error_error').text(response.message);
                        $('#userPfaccounttutorialMailsentbtn').html('Send');

                    } else if (response.status == 200) {
                        console.log(response.message);
                        swal({
                            text: response.message,
                            icon: "success",
                            button: "Ok",
                        });
                        $('#userPfaccounttutorialMailsentbtn').html('Done...');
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
        $(document).on('submit', '#updateUserDocumentConformation', function(ev) {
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
                    $('#updateUserDocumentConformationbtn').html(
                        '<i class="fa fa-spinner fa-spin"></i> Sending');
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
                        $('#updateUserDocumentConformationbtn').html('Update');

                    } else if (response.status == 301) {
                        $('#error_error').text(response.message);
                        $('#updateUserDocumentConformationbtn').html('Update');

                    } else if (response.status == 200) {
                        console.log(response.message);
                        swal({
                            text: response.message,
                            icon: "success",
                            button: "Ok",
                        });
                        $('#updateUserDocumentConformationbtn').html('Done...');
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
@endsection
