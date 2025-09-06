@extends('admin.layout')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0"> General Question Paper Update</h6>


        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium"> General Question Paper Update</li>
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
                   <form action="{{ url('/admin/general-question-paper/' . $generalquestionpapaer->id) }}" method="POST" id="createQuestionpaper">
                    @csrf
                    @method('PUT')
                        

                        <div class="row">

                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q1.</label> &nbsp;
                                    <textarea name="set_1_question_1" class="form-control radius-8" rows="2"  >{{ $generalquestionpapaer->set_1_question_1 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_1_question_1_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_1_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_1_ans_1 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_1_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_1_ans_2 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_1_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_1_ans_3 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_1_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_1_ans_4 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_1_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_1_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q2.</label> &nbsp;
                                    <textarea name="set_1_question_2" class="form-control radius-8" rows="2"  >{{ $generalquestionpapaer->set_1_question_2 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_1_question_2_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_2_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_2_ans_1 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_2_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_2_ans_2 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_2_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_2_ans_3 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_2_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_2_ans_4 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_2_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_2_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q3.</label> &nbsp;
                                    <textarea name="set_1_question_3" class="form-control radius-8" rows="2"  >{{ $generalquestionpapaer->set_1_question_3 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_1_question_3_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_3_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_3_ans_1 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_3_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_3_ans_2 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_3_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_3_ans_3 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_3_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_3_ans_4 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_3_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_3_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q4.</label> &nbsp;
                                    <textarea name="set_1_question_4" class="form-control radius-8" rows="2"  >{{ $generalquestionpapaer->set_1_question_4 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_1_question_4_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_4_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_4_ans_1 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_4_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_4_ans_2 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_4_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_4_ans_3 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_4_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_4_ans_4 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_4_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_4_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q5.</label> &nbsp;
                                    <textarea name="set_1_question_5" class="form-control radius-8" rows="2"  >{{ $generalquestionpapaer->set_1_question_5 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_1_question_5_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_5_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_5_ans_1 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_5_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_5_ans_2 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_5_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_5_ans_3 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_5_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_5_ans_4 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_5_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_5_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q6.</label> &nbsp;
                                    <textarea name="set_1_question_6" class="form-control radius-8" rows="2"  >{{ $generalquestionpapaer->set_1_question_6 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_1_question_6_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_6_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_6_ans_1 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_6_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_6_ans_2 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_6_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_6_ans_3 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_6_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_6_ans_4 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_6_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_6_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q7.</label> &nbsp;
                                    <textarea name="set_1_question_7" class="form-control radius-8" rows="2"  >{{ $generalquestionpapaer->set_1_question_7 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_1_question_7_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_7_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_7_ans_1 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_7_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_7_ans_2 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_7_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_7_ans_3 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_7_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_7_ans_4 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_7_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_7_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q8.</label> &nbsp;
                                    <textarea name="set_1_question_8" class="form-control radius-8" rows="2"  >{{ $generalquestionpapaer->set_1_question_8 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_1_question_8_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_8_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_8_ans_1 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_8_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_8_ans_2 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_8_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_8_ans_3 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_8_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_8_ans_4 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_8_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_8_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q9.</label> &nbsp;
                                    <textarea name="set_1_question_9" class="form-control radius-8" rows="2"  >{{ $generalquestionpapaer->set_1_question_9 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_1_question_9_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_9_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_9_ans_1 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_9_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_9_ans_2 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_9_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_9_ans_3 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_9_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_9_ans_4 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_9_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_9_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q10.</label> &nbsp;
                                    <textarea name="set_1_question_10" class="form-control radius-8" rows="2"  >{{ $generalquestionpapaer->set_1_question_10 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_1_question_10_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_10_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_10_ans_1 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_10_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_10_ans_2 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_10_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_10_ans_3 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_10_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_10_ans_4 ?? '' }}" >
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_10_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_10_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q11.</label> &nbsp;
                                    <textarea name="set_1_question_11" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_11 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_11_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_11_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_11_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_11_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_11_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_11_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_11_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_11_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_11_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_11_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q12.</label> &nbsp;
                                    <textarea name="set_1_question_12" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_12 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_12_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_12_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_12_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_12_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_12_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_12_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_12_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_12_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_12_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_12_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q13.</label> &nbsp;
                                    <textarea name="set_1_question_13" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_13 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_13_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_13_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_13_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_13_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_13_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_13_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_13_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_13_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_13_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_13_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q14.</label> &nbsp;
                                    <textarea name="set_1_question_14" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_14 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_14_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_14_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_14_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_14_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_14_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_14_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_14_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_14_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_14_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_14_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q15.</label> &nbsp;
                                    <textarea name="set_1_question_15" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_15 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_15_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_15_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_15_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_15_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_15_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_15_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_15_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_15_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_15_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_15_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q16.</label> &nbsp;
                                    <textarea name="set_1_question_16" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_16 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_16_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_16_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_16_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_16_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_16_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_16_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_16_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_16_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_16_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_16_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q17.</label> &nbsp;
                                    <textarea name="set_1_question_17" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_17 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_17_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_17_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_17_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_17_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_17_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_17_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_17_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_17_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_17_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_17_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q18.</label> &nbsp;
                                    <textarea name="set_1_question_18" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_18 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_18_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_18_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_18_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_18_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_18_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_18_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_18_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_18_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_18_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_18_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q18.</label> &nbsp;
                                    <textarea name="set_1_question_19" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_19 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_19_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_19_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_19_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_19_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_19_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_19_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_19_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_19_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_19_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_19_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q20.</label> &nbsp;
                                    <textarea name="set_1_question_20" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_20 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_20_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_20_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_20_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_20_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_20_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_20_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_20_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_20_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_20_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_20_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q21.</label> &nbsp;
                                    <textarea name="set_1_question_21" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_21 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_21_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_21_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_21_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_21_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_21_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_21_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_21_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_21_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_21_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_21_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q22.</label> &nbsp;
                                    <textarea name="set_1_question_22" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_22 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_22_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_22_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_22_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_22_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_22_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_22_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_22_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_22_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_22_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_22_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q23.</label> &nbsp;
                                    <textarea name="set_1_question_23" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_23 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_23_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_23_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_23_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_23_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_23_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_23_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_23_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_23_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_23_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_23_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q24.</label> &nbsp;
                                    <textarea name="set_1_question_24" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_24 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_24_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_24_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_24_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_24_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_24_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_24_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_24_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_24_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_24_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_24_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q25.</label> &nbsp;
                                    <textarea name="set_1_question_25" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_1_question_25 ?? '' }}</textarea>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_25_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_25_ans_1 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_25_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_25_ans_2 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_25_ans_3" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_25_ans_3 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2">
                                        <input name="set_1_question_25_ans_4" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_1_question_25_ans_4 ?? '' }}">
                                    </div>
                                    <div class="col-lg-3 mb-2 mt-3">
                                        <input name="set_1_question_25_ans_final" type="text" class="form-control radius-8 green_border" value="{{ $generalquestionpapaer->set_1_question_25_ans_final ?? '' }}" >
                                    </div>
                                </div>
                            </div>

                            
                            <h5 class="card-title mb-0">############################### Set 2 #################################</h5> <br>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q1.</label> &nbsp;
                                    <textarea name="set_2_question_1" class="form-control radius-8" rows="2" required>{{ $generalquestionpapaer->set_2_question_1 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_2_question_1_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-6 mb-2">
                                        <input name="set_2_question_1_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_2_question_1_ans_1 ?? '' }}"
                                            required>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <input name="set_2_question_1_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_2_question_1_ans_2 ?? '' }}"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q2.</label> &nbsp;
                                    <textarea name="set_2_question_2" class="form-control radius-8" rows="2" required>{{ $generalquestionpapaer->set_2_question_2 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_2_question_2_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-6 mb-2">
                                        <input name="set_2_question_2_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_2_question_2_ans_1 ?? '' }}"
                                            required>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <input name="set_2_question_2_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_2_question_2_ans_2 ?? '' }}"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q3.</label> &nbsp;
                                    <textarea name="set_2_question_3" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_2_question_3 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_2_question_3_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-6 mb-2">
                                        <input name="set_2_question_3_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_2_question_3_ans_1 ?? '' }}"
                                            >
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <input name="set_2_question_3_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_2_question_3_ans_2 ?? '' }}"
                                            >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q4.</label> &nbsp;
                                    <textarea name="set_2_question_4" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_2_question_4 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_2_question_4_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-6 mb-2">
                                        <input name="set_2_question_4_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_2_question_4_ans_1 ?? '' }}"
                                            >
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <input name="set_2_question_4_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_2_question_4_ans_2 ?? '' }}"
                                            >
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12 mb-20">
                                <div class="mb-10 d-flex">
                                    <label for="name"
                                        class="form-label fw-semibold text-primary-light text-sm mb-8">Q5.</label> &nbsp;
                                    <textarea name="set_2_question_5" class="form-control radius-8" rows="2" >{{ $generalquestionpapaer->set_2_question_5 ?? '' }}</textarea>
                                    <div class="text-danger error" id="set_2_question_5_error"></div>
                                </div>
                                <div class="row margin_left_10">
                                    <div class="col-lg-6 mb-2">
                                        <input name="set_2_question_5_ans_1" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_2_question_5_ans_1 ?? '' }}"
                                            
                                        >
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <input name="set_2_question_5_ans_2" type="text" class="form-control radius-8" value="{{ $generalquestionpapaer->set_2_question_5_ans_2 ?? '' }}"
                                            
                                        >
                                    </div>
                                </div>
                            </div>


                            <div class="d-flex align-items-center justify-content-center gap-3">

                                <button type="submit" class="btn btn-primary border border-primary-600 text-sm  radius-8"
                                    id="createQuestionpapertn">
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
@endsection


@section('scripts')


<script>
$(document).on('submit', '#createQuestionpaper', function(ev) {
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
            $('#createQuestionpapertn').html('<i class="fa fa-spinner fa-spin"></i> Updating');
        },
        success: function(response) {

            console.log(response);

            if (response.status == 300) {

                $.each(response.message, function(key, err_value) {
                    $('#' + key + '_error').text(err_value[0]);
                });

                console.log(response.message);
                $('#createQuestionpapertn').html('Update');

            } else if (response.status == 301) { 
                $('#error_error').text(response.message);
                $('#createQuestionpapertn').html('Update');

            } else if (response.status == 200) {
                console.log(response.message);
                swal({
                    text: response.message,
                icon: "success",
                button: "Ok",
                });
                $('#createQuestionpapertn').html('Done...'); 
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