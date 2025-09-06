@extends('third-party-agent.layout')

@section('content')
    <style>
        table {
            width: 50%;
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
            width: 200px;
            height: 150px;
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
                        <td><span class="label">Father Name:</span></td>
                        <td><span class="label"></span> {{ ucfirst($user['jobapplication']->father_name) ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Nationality:</span></td>
                        <td><span class="label"></span> {{ ucfirst($user['jobapplication']->nationality) ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Caste Category:</span></td>
                        <td><span class="label"></span> {{ $user['jobapplication']->caste_category ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">Address:</span></td>
                        <td><span class="label"></span> {{ ucfirst($user['jobapplication']->address) ?? '' }}</td>
                    </tr>
                    <tr>
                        <td><span class="label">State:</span></td>
                        <td><span class="label"></span> {{ ucfirst($user['jobapplication']->state) ?? '' }}</td>
                    </tr>


                </table>
                <br>

                <form action="{{ url('/admin/verify-user-documents-recode-update/' . $user['userDocumets']->id) }}"
                    method="POST" id="updateUserDocumentConformation">
                    @csrf()

                    <!-- Section 1 -->
                    <div class="section mt-2">

                        <input type="hidden" name="user_id" value="{{ $user->id ?? '' }}" id="">
                        <input type="hidden" name="application_id" value="{{ $user['jobApplication']->id ?? '' }}"
                            id="">

                        <br>
                        <h2 class="document_main_heading">Identity Verification Documents</h2>
                        <hr><br>

                        <div class="row ">
                            <div class="col-lg-3 col-5">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm ">Passport
                                    Size
                                    Photograph</label> <br>
                                <img src="{{ asset($user['userDocumets']->passport_size_photograph) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($user['userDocumets']->passport_size_photograph) }}" download
                                        class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                </div>

                            </div>
                            <div class="col-lg-3 col-5">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm ">Aadhar
                                    Card
                                    (front)</label> <br>
                                <img src="{{ asset($user['userDocumets']->aadhar_card_front) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($user['userDocumets']->aadhar_card_front) }}" download
                                        class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                </div>
                            </div>
                            <div class="col-lg-3 col-5">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm ">Aadhar
                                    Card
                                    (back)</label> <br>
                                <img src="{{ asset($user['userDocumets']->aadhar_card_back) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($user['userDocumets']->aadhar_card_back) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                </div>
                            </div>
                            <div class="col-lg-3 col-5">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm ">PAN Card
                                </label> <br>
                                <img src="{{ asset($user['userDocumets']->pan_card) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($user['userDocumets']->pan_card) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                </div>
                            </div>
                            <div class="col-lg-3 col-5">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm ">Medical
                                    Fitness Certificate</label> <br>
                                <img src="{{ asset($user['userDocumets']->medical_fitness_certificate) }}"
                                    class="popup-image" alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($user['userDocumets']->medical_fitness_certificate) }}" download
                                        class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                </div>
                            </div>
                            <div class="col-lg-3 col-5">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm ">Address
                                    Proof </label> <br>
                                <img src="{{ asset($user['userDocumets']->address_proof_if_different_from_aadhar) }}"
                                    class="popup-image" alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($user['userDocumets']->address_proof_if_different_from_aadhar) }}"
                                        download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                </div>
                            </div>

                        </div>
                        <br>

                        <br>
                        <h2 class="document_main_heading">Previous Company verification Documents</h2>
                        <hr><br>
                        <div class="row ">

                            <div class="col-lg-3 col-5">
                                <label for="name"
                                    class="form-label fw-semibold text-primary-light text-sm ">Experience Letters </label>
                                <br>
                                <img src="{{ asset($user['userDocumets']->experience_letters) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($user['userDocumets']->experience_letters) }}" download
                                        class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>


                                </div>
                            </div>
                            <div class="col-lg-3 col-5">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm ">Relieving
                                    Letter from Last Employer </label> <br>
                                <img src="{{ asset($user['userDocumets']->relieving_letter_from_last_employer) }}"
                                    class="popup-image" alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($user['userDocumets']->relieving_letter_from_last_employer) }}"
                                        download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                </div>
                            </div>
                            <div class="col-lg-3 col-5">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm ">Slip
                                    1</label> <br>
                                <img src="{{ asset($user['userDocumets']->salary_slips_1) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($user['userDocumets']->salary_slips_1) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>


                                </div>
                            </div>
                            <div class="col-lg-3 col-5">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm ">Slip
                                    2</label> <br>
                                <img src="{{ asset($user['userDocumets']->salary_slips_2) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($user['userDocumets']->salary_slips_2) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>


                                </div>
                            </div>
                            <div class="col-lg-3 col-5">
                                <label for="name" class="form-label fw-semibold text-primary-light text-sm ">Slip
                                    3</label> <br>
                                <img src="{{ asset($user['userDocumets']->salary_slips_3) }}" class="popup-image"
                                    alt="Profile 1"><br>
                                <div class="d-flex gap-3">
                                    <a href="{{ asset($user['userDocumets']->salary_slips_3) }}" download class=" mt-8">
                                        <i class="fa fa-download cart-icon-size" aria-hidden="true"></i>
                                    </a>

                                </div>
                            </div>

                        </div>
                        <br>
                        <div class="form-check style-check d-flex align-items-center">
                            <input class="form-check-input border border-neutral-300" type="checkbox"
                                name="ask_candidate_pending_document" value="1" id="ask_candidate_pending_document">
                            <label class="form-check-label" for="ask_candidate_pending_document">Verification Completed
                            </label>
                        </div>
                        <div class="col-lg-12 col-12">
                            <label for="">Remark Comment
                                <span class="text-danger">*</span>
                            </label>
                            <textarea name="verification_remark" id="" class="form-control" cols="5" rows="5"></textarea>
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
