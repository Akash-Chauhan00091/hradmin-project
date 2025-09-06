@extends('director.layout')
 
@section('content')
    <style>
        .button_bg_success {
            background: linear-gradient(247deg, rgb(0 233 13 / 93%) 0.99%, rgb(102 255 132 / 28%) 97.77%);
            color: #fff !important;
        }

        .button_bg_success:hover {
            background: linear-gradient(247deg, rgb(0 184 10 / 93%) 0.99%, rgb(102 255 132) 97.77%);
            color: #fff !important;
        }

        .textarea_message p {
            font-size: 0.8rem !important;
        }

        li.pending_message_li {
            font-size: 0.8rem !important;
        }

        ul.testpaper_ul {
            margin-left: 1rem;
            margin-bottom: 0.5rem;
        }

        li.testpaper_li {
            font-size: 0.8rem;
        }

        h6.testpaper_main_hedding {
            font-size: 0.9rem !important;
        }

        h6.testpaper_sub_hedding {
            font-size: 0.8rem !important;
        }
        h6.text-md.mb-1.fw-semibold {
            font-size: 0.9rem !important;
        } 
    </style>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Dashboard</h6>
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/user/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">Dashboard</li>
        </ul>
    </div>


    <div class="row row-cols-xxxl-5 row-cols-lg-3 row-cols-sm-2 row-cols-1 gy-4">

        <a href="{{ url('/director/job-appliction-round-2-candidates-selected') }}">
            <div class="col">
                <div class="card shadow-none border bg-gradient-start-2 h-100">
                    <div class="card-body p-20">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <p class="fw-medium text-primary-light mb-1">Round 3 : Manager Level</p>
                               
                                @php 
                                    $round2confirmcandidates = App\Models\JobApplication::with(
                                        'JobApplicationRound1',
                                        'JobApplicationRound2',
                                        'JobApplicationRound3',
                                    )
                                        ->where('is_round_2_mail_sent', 1) // Round 2 mail sent
                                        ->where('application_reject', 0) // Not rejected
                                        ->whereHas('JobApplicationRound2', function ($query) {
                                            $query->where('is_round_2_pass', 1); // Passed Round 2
                                        })
                                        ->where(function ($query) {
                                            $query
                                                ->whereHas('JobApplicationRound3', function ($q) {
                                                    $q->where('is_round_3_pass', 0); // Failed Round 3
                                                })
                                                ->orWhereDoesntHave('JobApplicationRound3'); // Or hasn't entered Round 3 yet
                                        })
                                        ->count();

                                @endphp
                                <h6 class="mb-0">{{ $round2confirmcandidates ?? '' }}</h6>
                            </div>
                            <div
                                class="w-32-px h-32-px bg-purple rounded-circle d-flex justify-content-center align-items-center">
                                <iconify-icon icon="tabler:message-check" class="text-white text-lg mb-0">
                                </iconify-icon>
                            </div>
                        </div>

                    </div>
                </div><!-- card end -->
            </div>
        </a>
        <a href="{{ url('/director/hr-list') }}" >
            <div class="col">
                <div class="card shadow-none border bg-gradient-start-1 h-100">
                    <div class="card-body p-20">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <p class="fw-medium text-primary-light mb-1">Hr List</p>
                                <h6 class="mb-0"></h6>
                            </div>
                            <div
                                class="w-32-px h-32-px bg-success rounded-circle d-flex justify-content-center align-items-center">
                                <iconify-icon icon="tabler:lock" class="text-white text-lg mb-0">
                                </iconify-icon>
                            </div>
                        </div>

                    </div>
                </div><!-- card end -->
            </div>
        </a>
        
       
    </div>

   
@endsection()
