<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aleph India</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{asset('assets/images/favicon.png')}}" sizes="16x16">
    <!-- remix icon font css  -->
    <link rel="stylesheet" href="{{asset('assets/css/remixicon.css')}}">
    <!-- BootStrap css -->
    <link rel="stylesheet" href="{{asset('assets/css/lib/bootstrap.min.css')}}">
    <!-- Apex Chart css -->
    <link rel="stylesheet" href="{{asset('assets/css/lib/apexcharts.css')}}">
    <!-- Data Table css -->
    <link rel="stylesheet" href="{{asset('assets/css/lib/dataTables.min.css')}}">
    <!-- Text Editor css -->
    <link rel="stylesheet" href="{{asset('assets/css/lib/editor-katex.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/lib/editor.atom-one-dark.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/lib/editor.quill.snow.css')}}">
    <!-- Date picker css -->
    <link rel="stylesheet" href="{{asset('assets/css/lib/flatpickr.min.css')}}">
    <!-- Calendar css -->
    <link rel="stylesheet" href="{{asset('assets/css/lib/full-calendar.css')}}">
    <!-- Vector Map css -->
    <link rel="stylesheet" href="{{asset('assets/css/lib/jquery-jvectormap-2.0.5.css')}}">
    <!-- Popup css -->
    <link rel="stylesheet" href="{{asset('assets/css/lib/magnific-popup.css')}}">
    <!-- Slick Slider css -->
    <link rel="stylesheet" href="{{asset('assets/css/lib/slick.css')}}">
    <!-- prism css -->
    <link rel="stylesheet" href="{{asset('assets/css/lib/prism.css')}}">
    <!-- file upload css -->
    <link rel="stylesheet" href="{{asset('assets/css/lib/file-upload.css')}}">

    <link rel="stylesheet" href="{{asset('assets/css/lib/audioplayer.css')}}">
    <!-- main css -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

</head>

<body>

@php 
$id = Session::get('admin_logged_id');
$email = Session::get('admin_email'); 
$admin = DB::Table('admins')->where('id',$id)->first();
$vacancy = DB::table('vacancies')->where('status',1)->get();
$vacancy_count = DB::table('vacancies')->where('status',1)->count();
@endphp 
    <aside class="sidebar active">
        <button type="button" class="sidebar-close-btn"> 
            <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
        </button>
        <div>
            <a href="{{url('/admin/dashboard')}}" class="sidebar-logo">
                <img src="{{asset('assets/images/logo.webp')}}" alt="site logo" class="light-logo">
                <img src="{{asset('assets/images/logo-light.png')}}" alt="site logo" class="dark-logo">
                <img src="{{asset('assets/images/logo-icon.png')}}" alt="site logo" class="logo-icon">
            </a>
        </div>
        <div class="sidebar-menu-area ">
            <ul class="sidebar-menu mt-10" id="sidebar-menu">

                <li>
                    <a href="{{url('/admin/job-applications')}}">
                        <i class="fa fa-list menu-icon"></i>
                        <span class="applications_tag">Applications</span>
                    </a>
                </li>
                <li>
                    <a href="{{url('admin/short-listed-candidates')}}">
                        <iconify-icon icon="fa-solid:award" class="menu-icon"></iconify-icon>
                        <span>Selected Applicant</span>
                    </a>
                </li>
                <li>
                    <a href="{{url('admin/onboard-users-list')}}">
                        <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
                        <span>Users</span>
                    </a>
                </li>

                <li class="dropdown">
                    <a href="javascript:void(0)">
                        <iconify-icon icon="solar:document-text-outline" class="menu-icon"></iconify-icon>
                        <span>Test Papers</span>
                    </a>
                    <ul class="sidebar-submenu">
                        <li>
                            <a href="{{url('/admin/department')}}"><i
                                    class="ri-circle-fill  circle-icon text-primary-600 w-auto"></i> Departments</a>
                        </li>
                        <li>
                            <a href="{{url('/admin/designation')}}"><i
                                    class="ri-circle-fill circle-icon text-primary-600 w-auto"></i> Designation /
                                Position</a> 
                        </li>
                        {{-- <li>
                            <a href="{{url('/admin/qualification')}}"><i
                                    class="ri-circle-fill circle-icon text-primary-600 w-auto"></i> Qualification</a>
                        </li> --}}
                        <li>
                            <a href="{{url('/admin/vacancy')}}"><i class="ri-circle-fill  circle-icon text-primary-600 w-auto"></i>
                                Vacancy</a>
                        </li>
                        <li>
                            <a href="{{url('/admin/general-question-paper')}}"><i
                                    class="ri-circle-fill  circle-icon text-primary-600 w-auto"></i> General Question Paper
                                Forms</a>
                        </li>
                        <li>
                            <a href="{{url('/admin/department-test-form-dashboard')}}"><i
                                    class="ri-circle-fill  circle-icon text-primary-600 w-auto"></i> Department Test
                                Forms</a>
                        </li>
                    </ul>
                </li>

                @if($admin->role==1)
                 <li>
                    <a href="{{url('/admin/sub-hr-list')}}">
                        <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
                        <span>Sub HR List</span>
                    </a>
                </li>
                @endif()
                <li>
                   <a href="{{url('/admin/mail-format')}}">
                        <i class="fa fa-envelope-o  menu-icon"></i>
                       <span>Mail Formats</span>
                   </a>
               </li>



            </ul>
        </div>
    </aside>

    <main class="dashboard-main active">
        <div class="navbar-header">
            <div class="row align-items-center justify-content-between">
                <div class="col-auto">
                    <div class="d-flex flex-wrap align-items-center gap-4">
                        <button type="button" class="sidebar-toggle">
                            <iconify-icon icon="heroicons:bars-3-solid" class="icon text-2xl non-active"></iconify-icon>
                            <iconify-icon icon="iconoir:arrow-right" class="icon text-2xl active"></iconify-icon>
                        </button>
                        <button type="button" class="sidebar-mobile-toggle">
                            <iconify-icon icon="heroicons:bars-3-solid" class="icon"></iconify-icon>
                        </button>

                    </div>
                </div>
                <div class="col-auto">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" data-theme-toggle
                            class="w-40-px h-40-px bg-neutral-200 rounded-circle d-flex justify-content-center align-items-center"></button>

{{-- 
                        <div class="dropdown">
                            <button
                                class="has-indicator w-40-px h-40-px bg-neutral-200 rounded-circle d-flex justify-content-center align-items-center"
                                type="button" data-bs-toggle="dropdown">
                                <iconify-icon icon="mage:email" class="text-primary-light text-xl"></iconify-icon>
                            </button>

                        </div><!-- Message dropdown end --> --}}
 @if($vacancy_count)
                        <div class="dropdown">

                           
                            <a href="{{url('/admin/vacancy-notification-list')}}"
                                class="has-indicator w-40-px h-40-px  bg-neutral-200 rounded-circle d-flex justify-content-center align-items-center" 
                                type="button" id="vacancyAlert">
                                <iconify-icon icon="iconoir:bell" class="text-white text-xl " id="vacancyAlertfont"></iconify-icon>
                            </a>
                            

                            
                            <script>
                                // Get the icon element
                                const vacancyIcon = document.getElementById("vacancyAlert");
                                const vacancyAlertfont = document.getElementById("vacancyAlertfont");

                                // Set interval to toggle class every 1 second
                                setInterval(() => {
                                    // Toggle between 'text-danger' and 'text-primary-light'
                                    if (vacancyIcon.classList.contains("bg-neutral-200")) {
                                        vacancyIcon.classList.remove("bg-neutral-200");
                                        vacancyIcon.classList.add("bg-primary");
                                        vacancyAlertfont.classList.remove("text-primary");
                                        vacancyAlertfont.classList.add("text-white");
                                    } else {
                                        vacancyIcon.classList.remove("bg-primary");
                                        vacancyIcon.classList.add("bg-neutral-200");
                                        vacancyAlertfont.classList.remove("text-white");
                                        vacancyAlertfont.classList.add("text-primary");
                                    }
                                }, 1000); // 1000ms = 1 second 
                            </script>

                        </div><!-- Notification dropdown end -->
                        @endif

                        <div class="dropdown">
                            <button class="d-flex justify-content-center align-items-center rounded-circle"
                                type="button" data-bs-toggle="dropdown">
                                <img src="{{asset('assets/images/user.png')}}" alt="image"
                                    class="w-40-px h-40-px object-fit-cover rounded-circle">
                            </button>
                            <div class="dropdown-menu to-top dropdown-menu-sm">
                                <div
                                    class="py-12 px-16 radius-8 bg-primary-50 mb-16 d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <h6 class="text-lg text-primary-light fw-semibold mb-2">{{ $admin->name ?? '' }}</h6>
                                        <span class="text-secondary-light fw-medium text-sm">
                                            @if($admin->role==1)
                                            Admin HR
                                            @else 
                                            Sub HR
                                            @endif()
                                        </span>
                                    </div>
                                    <button type="button" class="hover-text-danger">
                                        <iconify-icon icon="radix-icons:cross-1" class="icon text-xl"></iconify-icon>
                                    </button>
                                </div>
                                <ul class="to-top-list">
                                    <li>
                                        <a class="dropdown-item text-black px-0 py-8 hover-bg-transparent hover-text-primary d-flex align-items-center gap-3"
                                            href="{{url('/admin/update-profile/'.$admin->id)}}">
                                            <iconify-icon icon="solar:user-linear" class="icon text-xl"></iconify-icon>
                                            My Profile
                                        </a>
                                    </li>

                                    <li>
                                        <a class="dropdown-item text-black px-0 py-8 hover-bg-transparent hover-text-danger d-flex align-items-center gap-3"
                                            href="{{url('/admin/logout-admin')}}">
                                            <iconify-icon icon="lucide:power" class="icon text-xl"></iconify-icon> Log
                                            Out
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div><!-- Profile dropdown end -->
                    </div>
                </div>
            </div>
        </div>

        <div class="dashboard-main-body">


         @yield('content')

        </div>

        <footer class="d-footer">
            <div class="row align-items-center justify-content-between">
                <div class="col-auto">
                    <p class="mb-0">© 2025. All Rights Reserved.</p>
                </div>
                <div class="col-auto">
                    <p class="mb-0"><span class="text-primary-600">Aleph India</span></p>
                </div>
            </div>
        </footer>
    </main>

    <!-- jQuery library js -->
    <script src="{{asset('assets/js/lib/jquery-3.7.1.min.js')}}"></script>
    <!-- Bootstrap js -->
    <script src="{{asset('assets/js/lib/bootstrap.bundle.min.js')}}"></script>
    <!-- Apex Chart js -->
    <!-- <script src="{{asset('assets/js/lib/apexcharts.min.js')}}"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <!-- Data Table js -->
    <script src="{{asset('assets/js/lib/dataTables.min.js')}}"></script>
    <!-- Iconify Font js -->
    <script src="{{asset('assets/js/lib/iconify-icon.min.js')}}"></script>
    <!-- jQuery UI js -->
    <script src="{{asset('assets/js/lib/jquery-ui.min.js')}}"></script>
    <!-- Vector Map js -->
    <script src="{{asset('assets/js/lib/jquery-jvectormap-2.0.5.min.js')}}"></script>
    <script src="{{asset('assets/js/lib/jquery-jvectormap-world-mill-en.js')}}"></script>
    <!-- Popup js -->
    <script src="{{asset('assets/js/lib/magnifc-popup.min.js')}}"></script>
    <!-- Slick Slider js -->
    <script src="{{asset('assets/js/lib/slick.min.js')}}"></script>
    <!-- prism js -->
    <script src="{{asset('assets/js/lib/prism.js')}}"></script>
    <!-- file upload js -->
    <script src="{{asset('assets/js/lib/file-upload.js')}}"></script>
    <!-- audioplayer -->
    <script src="{{asset('assets/js/lib/audioplayer.js')}}"></script>

    <!-- main js -->
    <script src="{{asset('assets/js/app.js')}}"></script>

    <script src="{{asset('assets/js/homeOneChart.js')}}"></script>




    <script>
    // ======================== Upload Image Start =====================
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').css('background-image', 'url(' + e.target.result + ')');
                $('#imagePreview').hide();
                $('#imagePreview').fadeIn(650);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#imageUpload").change(function() {
        readURL(this);
    });
    // ======================== Upload Image End =====================

    // ================== Password Show Hide Js Start ==========
    function initializePasswordToggle(toggleSelector) {
        $(toggleSelector).on('click', function() {
            $(this).toggleClass("ri-eye-off-line");
            var input = $($(this).attr("data-toggle"));
            if (input.attr("type") === "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
    }
    // Call the function
    initializePasswordToggle('.toggle-password');
    // ========================= Password Show Hide Js End ===========================
    </script>

    <script>
    let table = new DataTable('#dataTable');
    </script>



     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <script> 
       ClassicEditor
        .create(document.querySelector('#job_description'))
        .catch(error => {
            console.error(error);
        });
       
        ClassicEditor
            .create(document.querySelector('#job_description1'))
            .catch(error => {
                console.error(error);
            });



    </script>

 {{-- <div id="loader" style="display: none;">Processing...</div> --}}
    <!-- loader html code -->
    <div class="loader" style="display: none;" id="page-loader">
        <div class="justify-content-center jimu-primary-loading"></div>
    </div>
    
    @yield('scripts')

</body>

</html>