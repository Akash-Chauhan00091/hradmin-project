@extends('admin.layout')

@section('content')
    <script src="https://code.iconify.design/iconify-icon/1.0.8/iconify-icon.min.js"></script>
    <style>
        /* body {
                                  background: url('https://images.unsplash.com/photo-1483729558449-99ef09a8c325') repeat;
                                  background-size: cover;
                                } */

        .circular-success {
            display: flex;
            border: 1px solid #28a745;
            border-left: 15px solid #28a745;
            background: #fff;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .circular-success-icon {
            background-color: #28a745;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .circular-success-icon iconify-icon {
            font-size: 1.5rem;
        }

        .circular-success-content {
            padding: 20px 20px;
            flex: 1;
        }

        .circular-danger {
            display: flex;
            border: 1px solid red;
            border-left: 15px solid red;
            background: #fff;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .circular-danger-icon {
            background-color: red;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .circular-danger-icon iconify-icon {
            font-size: 1.5rem;
        }

        .circular-danger-content {
            padding: 20px 20px;
            flex: 1;
        }

        .circular-orange {
            display: flex;
            border: 1px solid orange;
            border-left: 15px solid orange;
            background: #fff;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .circular-orange-icon {
            background-color: orange;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .circular-orange-icon iconify-icon {
            font-size: 1.5rem;
        }

        .circular-orange-content {
            padding: 20px 20px;
            flex: 1;
        }

        .circular-header {
            font-size: .8rem;
            font-weight: 500;
        }

        .circular-header strong {
            font-weight: 700;
        }

        .circular-header .text-danger {
            font-weight: 600;
        }

        .circular-body {
            font-style: italic;
            margin: 4px 0;
            font-size: 0.9rem;
        }

        .btn-group .btn {
            font-size: 0.85rem;
            padding: 5px 12px;
            margin-right: 5px;
        }

        h4.circular-body.deadline_h4_title {
            font-size: 1rem !important;
        }
    </style>


    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">item Notification List</h6>
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ url('/admin/dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
            <li>-</li>
            <li class="fw-medium">item Notification List</li>
            <li><a href="javascript:window.history.back();" class="btn btn-primary-600 btn-sm radius-8 "><i
                        class="fa fa-arrow-left"></i> Back</a></li>
        </ul>
    </div>



    <div class="container">

        @php
            $current = \Carbon\Carbon::now();
        @endphp

        @foreach ($vacancies as $item)
            @php
                $deadline = \Carbon\Carbon::parse($item->application_deadline);
                $daysLeft = $current->diffInDays($deadline, false); // false allows negative values

                $class = '';
                $badgeClass = '';
                $daysLeftText = '';

                if ($daysLeft > 25) {
                    $class = 'circular-success';
                    $badgeClass = 'bg-success';
                    $daysLeftText = $daysLeft . ' days left';
                } elseif ($daysLeft > 20 && $daysLeft <= 25) {
                    $class = 'circular-orange';
                    $badgeClass = 'bg-orange'; // You must define this in CSS if not native Bootstrap
                    $daysLeftText = $daysLeft . ' days left';
                } elseif ($daysLeft >= 0 && $daysLeft <= 20) {
                    $class = 'circular-danger';
                    $badgeClass = 'bg-danger';
                    $daysLeftText = $daysLeft . ' days left';
                } elseif ($daysLeft < 0) {
                    $class = 'circular-danger';
                    $badgeClass = 'bg-danger';
                    $daysLeftText = 'Deadline passed';
                }
            @endphp
 
            <div class="{{ $class }}">
                <div class="{{ $class }}-icon">
                    <iconify-icon icon="iconoir:bell"></iconify-icon>
                </div>
                <div class="{{ $class }}-content">
                    <div class="row mb-1">
                        <div class="col-lg-8">
                            <div class="circular-body">
                                <strong>"{{ ucfirst($item->job_title) ?? '' }}"</strong>

 
                            </div>
                            <div class="circular-header">
                                <b>Department Name :</b>
                                {{ App\Models\Department::where('id', $item->department_id)->value('department_name') ?? '' }}
                                <br>
                                
                                <b>No Of Vacancies :</b> {{ $item->number_of_vacancies ?? '' }} <br>
                                <b>Experience Required :</b> {{ $item->experience_required ?? '' }} <br>
                                <b>Salary Range :</b> {{ $item->salary_range ?? '' }} <br>
                            </div>

                        </div>
                        <!-- For badge display -->
                        <div class="col-lg-4 text-end">
                            <h4 class="circular-body deadline_h4_title">
                                <span class="badge text-black ">
                                    @if ($item->vacancy_generated_by_id_hr)
                                        HR :
                                        {{ \App\Models\Admin::where('id', $item->vacancy_generated_by_id_hr)->value('name') ?? '' }}
                                        @endif
                                        {{ $item->tl_user_name ?? '' }} <br> {{ $item->tl_user_email ?? '' }}
                                </span>
                            </h4>
                            <h4 class="circular-body deadline_h4_title">
                                <span class="badge text-white {{ $badgeClass }}">
                                    {{ $daysLeftText }}
                                </span>
                            </h4>
                            <h4 class="circular-body deadline_h4_title">
                                <span class="badge text-white bg-danger">
                                  Deadline :  {{ $item->application_deadline ?? '' }}
                                </span>
                            </h4>
                             <div class="btn-group ">
                                <a href="{{ url('/admin/vacancy/' . $item->id) }}" target="_blank" class="btn btn-success btn-sm">
                                    <i class="fa fa-print"></i></a>
                            </div>
                        </div>
                    </div>




                   
                </div>
            </div>
        @endforeach



    </div>
@endsection
