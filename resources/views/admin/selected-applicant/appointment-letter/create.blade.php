@extends('admin.layout')

@section('content')
    <style>
        h2.document_main_heading {
            font-size: 1rem !important;
        }
    </style>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Create Appointment Letter</h6>


        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Create Appointment Letter</li>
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
                    <form action="{{ url('/admin/sub-hr/add-recode') }}" method="POST" id="createSubhr">
                        @csrf()
                        <h2 class="document_main_heading">Candidate Details</h2>
                        <hr><br>
                        <div class="row mb-5">


                            <input type="hidden" name="hr_id_appointment_letter_send_by" value="{{ $hr_data->id }}" class="form-control">
                            <input type="hidden" name="user_id" value="{{ $user->id }}" class="form-control">
                            <input type="hidden" name="userdocument_id" value="{{ $userdocument->id }}" class="form-control">
                            <input type="hidden" name="jobapplication_id" value="{{ $jobapplication->id }}" class="form-control">
                            <input type="hidden" name="vacancy_id" value="{{ $vacancy->id }}" class="form-control">
                            
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Candidate Name
                                        <span class="text-danger-600">*</span></label>
                                    <input name="candidate_name" type="text" class="form-control radius-8" value="{{ $user->name_title ?? '' }} {{ $user->first_name }}@if($user->middle_name) {{ $user->middle_name }} @else @endif{{ $user->last_name }}" id="candidate_name">
                                    <div class="text-danger error" id="candidate_name_error"></div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Father Name
                                        <span class="text-danger-600">*</span></label>
                                    <input name="candidate_father_name" type="text" class="form-control radius-8" value="Shri. {{ $user->father_name ?? '' }}" id="candidate_father_name">
                                    <div class="text-danger error" id="candidate_father_name_error"></div>
                                </div>
                            </div>
                           
                            <div class="col-sm-12">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Permanent Address
                                        <span class="text-danger-600">*</span></label>
                                     <textarea name="permanent_address" class="form-control" id="permanent_address" cols="2" rows="2">{{ $user->permanent_address ?? '' }}</textarea>   
                                    <div class="text-danger error" id="permanent_address_error"></div>
                                </div>
                            </div>

                        </div>

                        <h2 class="document_main_heading">Profile Details</h2>
                        <hr><br>
                        <div class="row mb-5">
                             <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Joining Date
                                        <span class="text-danger-600">*</span></label>
                                    <input name="joining_date" type="date" class="form-control radius-8" id="joining_date">
                                    <div class="text-danger error" id="joining_date_error"></div>
                                </div>
                            </div>
                             <div class="col-sm-4">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Designation/Position
                                        <span class="text-danger-600">*</span></label>
                                    <input name="designation_position" type="text" class="form-control radius-8" id="designation_position" value="{{ $vacancy->job_title ?? '' }}">
                                    <div class="text-danger error" id="designation_position_error"></div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="mb-20">
                                    <label for="name" class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Cost to Company (CTC)
                                        <span class="text-danger-600">*</span></label>
                                     <textarea name="cost_to_company_ctc" class="form-control" id="cost_to_company_ctc" cols="2" rows="2" placeholder="INR 000,000 (Indian Rupees per annum only)"></textarea>   
                                    <div class="text-danger error" id="cost_to_company_ctc_error"></div>
                                </div>
                            </div>

                        </div>

                        <h2 class="document_main_heading">Details of Cost to Company (CTC) - Annexure A</h2>
                        <hr><br>
                        <table class="table">
                            <tr>
                                <th class="lable">
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        Rate of Salary Per Month</label>
                                </th>
                                <th>
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        PROPOSED MONTHLY</label>
                                </th>
                                <th>
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">
                                        PROPOSED ANNUAL</label>
                                </th>
                            </tr>
                            <tr>
                                <td>Basic Salary</td>
                                <td>
                                    <input name="basic_salary_proposed_monthly" class="form-control" type="text">
                                </td>
                                <td>
                                    <input name="basic_salary_proposed_annual" class="form-control" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>House Rent Allowance</td>
                                <td>
                                    <input name="house_rent_allowance_proposed_monthly" class="form-control" type="text">
                                </td>
                                <td>
                                    <input name="house_rent_allowance_proposed_annual" class="form-control" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>Other Allowance</td>
                                <td>
                                    <input name="other_allowance_proposed_monthly" class="form-control" type="text">
                                </td>
                                <td>
                                    <input name="other_allowance_proposed_annual" class="form-control" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>Total Gross Salary</td>
                                <td>
                                    <input name="total_gross_salary_proposed_monthly" class="form-control" type="text">
                                </td>
                                <td>
                                    <input name="total_gross_salary_proposed_annual" class="form-control" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>Provident Fund Employer's Share (12%)</td>
                                <td>
                                    <input name="provident_fund_employers_share_total_gross_salary_proposed_monthly" class="form-control" type="text">
                                </td>
                                <td>
                                    <input name="provident_fund_employers_share_total_gross_salary_proposed_annual" class="form-control" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>ESIC Employee's Share (0.75%)</td>
                                <td>
                                    <input name="esic_employees_share_total_gross_salary_proposed_monthly" class="form-control" type="text">
                                </td>
                                <td>
                                    <input name="esic_employees_share_total_gross_salary_proposed_annual" class="form-control" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>Total (Net Payable) Salary</td>
                                <td>
                                    <input name="total_net_payable_salary_proposed_monthly" class="form-control" type="text">
                                </td>
                                <td>
                                    <input name="total_net_payable_salary_proposed_annual" class="form-control" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>Provident Fund Employer's Share (13%)</td>
                                <td>
                                    <input name="provident_fund_employers_share_total_net_payable_salary_proposed_monthly" class="form-control" type="text">
                                </td>
                                <td>
                                    <input name="provident_fund_employers_share_total_net_payable_salary_proposed_annual" class="form-control" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>ESIC Employer's Share (3.25%)</td>
                                <td>
                                    <input name="esic_employers_share_total_net_payable_salary_proposed_monthly" class="form-control" type="text">
                                </td>
                                <td>
                                    <input name="esic_employers_share_total_net_payable_salary_proposed_annual" class="form-control" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>Bonus 8.33% on Basic</td>
                                <td>
                                    <input name="bonus_on_basic_total_net_payable_salary_proposed_monthly" class="form-control" type="text">
                                </td>
                                <td>
                                    <input name="bonus_on_basic_total_net_payable_salary_proposed_annual" class="form-control" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>Gratuity</td>
                                <td>
                                    <input name="gratuity_total_net_payable_salary_proposed_monthly" class="form-control" type="text">
                                </td>
                                <td>
                                    <input name="gratuity_total_net_payable_salary_proposed_annual" class="form-control" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>Total Cost to Company </td>
                                <td>
                                    <input name="total_cost_to_company_proposed_monthly" class="form-control" type="text">
                                </td>
                                <td>
                                    <input name="total_cost_to_company_proposed_annual" class="form-control" type="text">
                                </td>
                            </tr>
                            <tr>
                                <td>NET TAKE HOME PAY PER MONTH</td>
                                <td>
                                    <input name="net_take_home_pay_per_month" class="form-control" type="text">
                                </td>
                                
                            </tr>
                        </table>
 
                        <br>
                        <h2 class="document_main_heading">Work Scope of {{ $vacancy->job_title ?? '' }} - Annexure B</h2>
                        <hr><br>
                        <textarea name="work_scope_of_candidate" id="job_description" class="form-control">{!! $job_work_scope->work_scope ?? '' !!}</textarea>
                        <br>
                        <h2 class="document_main_heading">HR Signature</h2>
                        <hr><br>
                        @if($hr_data->digital_signature)
                            <img src="{{ asset($hr_data->digital_signature) }}" class="popup-image" width="100px" height="auto" alt="Profile 1"><br>
                        @else 
                        <label class="form-label fw-semibold text-danger text-sm mb-8">
                                        Please Add Your Digital Signature</label>
                            @endif

                      











                        <div class="d-flex align-items-center justify-content-center gap-3">
                           <a class="btn btn-success border border-primary-600 text-sm  radius-8" id="createSubhrtn">
                                    Preview
                           </a>
                           <button type="submit" class="btn btn-primary border border-primary-600 text-sm  radius-8" id="createSubhrtn">
                                    Generate Appointment Letter
                           </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection
