<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"/>
    <title>لوحة التحكم</title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no'
          name='viewport'/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.rtlcss.com/bootstrap/v4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <link rel="stylesheet" href="{{ asset('assets.old/dashboard/css/ready.css') }}">
    <link rel="stylesheet" href="{{ asset('assets.old/dashboard/css/demo.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('assets.old/front/img/favicon.ico') }}"/>

    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/7.2.1/tinymce.min.js"
            integrity="sha512-zmlLhIesl+uwwzjoUz/izUsSjAMVb/7fH2ffCbJvYLepAvdvAq1T6ev9edZR8jwRKfM0OTaUyFVO1D7wAwXCEw=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            tinymce.init({
                selector: 'textarea#content',
                width: 2000,
                height: 500,
                plugins: [
                    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                    'insertdatetime', 'media', 'table', 'help', 'wordcount'
                ],
                toolbar: ' blocks | ' +
                    'bold italic backcolor | alignleft aligncenter ' +
                    'alignright alignjustify | bullist numlist outdent indent | ' +
                    'removeformat ',
                content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
            });
        });
    </script>

    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh; /* This ensures the footer stays at the bottom */
        }

        .footer {
            background-color: #f8f9fa;
            padding: 20px 0;
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
        }

        .dataTables_wrapper .dataTable thead th {
            text-align: right !important;
        }

        .banner {
            background-color: #9be8b8;
            width: 100%;
            z-index: 6;
            text-align: center;
            position: sticky;
            top: 0;
        }

        .banner p {
            margin: 10px 0 10px 0;
            font-weight: bold;
        }

        .sidebar .nav {
            margin-top: 50px;
        }








        @yield('style')
    </style>


    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <style>
        #map, #mapforpath {
            height: 500px;
            width: 100%;
        }
    </style>

    @livewireStyles
</head>
<body>

<div class="banner">
    <p> الموقع تحت الإنشاء في حال حدوث اي مشكلة يرجة التواصل عبر الواتساب
        <a target="_blank"
           href="https://api.whatsapp.com/send?phone=970597746573&text=%D9%84%D8%AF%D9%8A%20%D9%85%D8%B4%D9%83%D9%84%D8%A9%20%D9%81%D9%8A%20%D9%84%D9%88%D8%AD%D8%A9%20%D8%A7%D9%84%D8%AA%D8%AD%D9%83%D9%85%20%D8%A7%D9%84%D8%AE%D8%A7%D8%B5%D8%A9%20%D8%A8%D8%AC%D9%85%D8%B9%D9%8A%D8%A9%20%D8%A3%D9%87%D8%A7%D9%84%D9%8A%20%D8%A7%D9%84%D9%85%D9%88%D8%A7%D8%B5%D9%8A%20%D8%A7%D9%84%D8%AE%D9%8A%D8%B1%D9%8A%D8%A9">
            أضغط هنا </a>
    </p>
</div>

<div class="wrapper">
    <div class="main-header">
        <div class="logo-header">
            <div class="responsive-nav-open-icon" id="open-nav">
                <i class="la la-navicon" style="font-weight: bold;font-size: 30px"></i>
            </div>
            <a href="#" class="logo">
                لوحة التحكم
            </a>
            <div>
            </div>
        </div>

        <script>
            const myDiv = document.getElementById('open-nav');
            const sidebar = document.getElementsByClassName('sidebar');

            myDiv.addEventListener('click', () => {
                if (sidebar[0].style.display === 'block') {
                    sidebar[0].style.display = 'none';
                } else {
                    sidebar[0].style.display = 'block';
                }
            });
        </script>


        <nav class="navbar navbar-header navbar-expand-lg">
            <div class="container-fluid">

                <form class="navbar-left navbar-form nav-search mr-md-3" action="">
                    <div class="input-group">
                        <input type="text" placeholder="بحث ..." class="form-control">
                        <div class="input-group-append">
								<span class="input-group-text">
									<i class="la la-search search-icon"></i>
								</span>
                        </div>
                    </div>
                </form>
                <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                    <li class="nav-item dropdown hidden-caret">
                        <a class="nav-link dropdown-toggle" style="padding: 0 0 0 20px;" href="#" id="navbarDropdown"
                           role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="la la-envelope"></i>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="#">توزيع طرود جديدة في المواصي</a>
                            <a class="dropdown-item" href="#">توزيع طرود جديدة في المواصي</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">قائمة البريد</a>
                        </div>
                    </li>
                    {{--                    <li class="nav-item dropdown hidden-caret">--}}
                    {{--                        <a class="nav-link dropdown-toggle" style="padding: 0 0 0 20px;" href="#" id="navbarDropdown"--}}
                    {{--                           role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">--}}
                    {{--                            <i class="la la-bell"></i>--}}
                    {{--                            --}}{{--                            <span class="notification">3</span>--}}
                    {{--                        </a>--}}
                    {{--                        <ul class="dropdown-menu notif-box" aria-labelledby="navbarDropdown">--}}
                    {{--                            <li>--}}
                    {{--                                <div class="dropdown-title">ليس هناك إشعارات</div>--}}
                    {{--                            </li>--}}
                    {{--                            --}}{{--                            <li>--}}
                    {{--                            --}}{{--                                <div class="notif-center">--}}
                    {{--                            --}}{{--                                    <a href="#">--}}
                    {{--                            --}}{{--                                        <div class="notif-icon notif-primary"><i class="la la-user-plus"></i></div>--}}
                    {{--                            --}}{{--                                        <div class="notif-content">--}}
                    {{--                            --}}{{--												<span class="block">--}}
                    {{--                            --}}{{--													New user registered--}}
                    {{--                            --}}{{--												</span>--}}
                    {{--                            --}}{{--                                            <span class="time">5 minutes ago</span>--}}
                    {{--                            --}}{{--                                        </div>--}}
                    {{--                            --}}{{--                                    </a>--}}
                    {{--                            --}}{{--                                    <a href="#">--}}
                    {{--                            --}}{{--                                        <div class="notif-icon notif-success"><i class="la la-comment"></i></div>--}}
                    {{--                            --}}{{--                                        <div class="notif-content">--}}
                    {{--                            --}}{{--												<span class="block">--}}
                    {{--                            --}}{{--													Rahmad commented on Admin--}}
                    {{--                            --}}{{--												</span>--}}
                    {{--                            --}}{{--                                            <span class="time">12 minutes ago</span>--}}
                    {{--                            --}}{{--                                        </div>--}}
                    {{--                            --}}{{--                                    </a>--}}
                    {{--                            --}}{{--                                    <a href="#">--}}
                    {{--                            --}}{{--                                        <div class="notif-img">--}}
                    {{--                            --}}{{--                                            <img src="{{ asset('assets.old/dashboard/img/profile2.jpg') }}"--}}
                    {{--                            --}}{{--                                                 alt="Img Profile">--}}
                    {{--                            --}}{{--                                        </div>--}}
                    {{--                            --}}{{--                                        <div class="notif-content">--}}
                    {{--                            --}}{{--												<span class="block">--}}
                    {{--                            --}}{{--													Reza send messages to you--}}
                    {{--                            --}}{{--												</span>--}}
                    {{--                            --}}{{--                                            <span class="time">12 minutes ago</span>--}}
                    {{--                            --}}{{--                                        </div>--}}
                    {{--                            --}}{{--                                    </a>--}}
                    {{--                            --}}{{--                                    <a href="#">--}}
                    {{--                            --}}{{--                                        <div class="notif-icon notif-danger"><i class="la la-heart"></i></div>--}}
                    {{--                            --}}{{--                                        <div class="notif-content">--}}
                    {{--                            --}}{{--												<span class="block">--}}
                    {{--                            --}}{{--													Farrah liked Admin--}}
                    {{--                            --}}{{--												</span>--}}
                    {{--                            --}}{{--                                            <span class="time">17 minutes ago</span>--}}
                    {{--                            --}}{{--                                        </div>--}}
                    {{--                            --}}{{--                                    </a>--}}
                    {{--                            --}}{{--                                </div>--}}
                    {{--                            --}}{{--                            </li>--}}
                    {{--                            --}}{{--                            <li>--}}
                    {{--                            --}}{{--                                <a class="see-all" href="javascript:void(0);"> <strong>See all notifications</strong> <i--}}
                    {{--                            --}}{{--                                        class="la la-angle-right"></i> </a>--}}
                    {{--                            --}}{{--                            </li>--}}
                    {{--                        </ul>--}}
                    {{--                    </li>--}}
                    <li class="nav-item dropdown">
                        <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
                            <span>{{ \Illuminate\Support\Facades\Auth::getUser()->name }}</span></span> </a>
                        <ul class="dropdown-menu dropdown-user">
                            <li>
                                <div class="user-box">
                                    <div class="u-text">
                                        <h4>{{ \Illuminate\Support\Facades\Auth::getUser()->name }}</h4>
                                        <p class="text-muted">{{ \Illuminate\Support\Facades\Auth::getUser()->email }}</p>
                                    </div>
                                </div>
                            </li>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="ti-settings"></i>اعدادات
                                الحساب</a>
                            <div class="dropdown-divider"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                    <i class="fa fa-power-off"></i>
                                    تسجيل خروج
                                </a>
                            </form>
                        </ul>
                        <!-- /.dropdown-user -->
                    </li>
                </ul>
            </div>
        </nav>
    </div>

    <div class="sidebar" style="transition: displsy .5s ease">
        <div class="scrollbar-inner sidebar-wrapper">

            <ul class="nav">

                <li class="nav-item @if(Str::contains(request()->url(), 'dashboard.old')) active @endif">
                    <a href="{{ route('dashboard.old') }}">
                        <i class="la la-dashboard"></i>
                        <p>لوحة التحكم</p>
                    </a>
                </li>
                @can('cycle-list')
                    <li class="nav-item @if(Str::contains(request()->url(), 'cycle')) active @endif">
                        <a href="{{ route('cycles.index') }}">
                            <i class="la la-circle-o-notch"></i>
                            <p>الدورات</p>
                        </a>
                    </li>
                @endcan
                @can('project-list')
                    <li class="nav-item @if(Str::contains(request()->url(), '/project')) active @endif">
                        <a href="{{ route('projects.index') }}">
                            <i class="la la-files-o"></i>
                            <p>المشاريع</p>
                        </a>
                    </li>
                @endcan
                @can('search-person')
                    <li class="nav-item @if(Str::contains(request()->url(), 'ctz')) active @endif">
                        <a href="{{ route('ctz.index') }}">
                            <i class="la la-search"></i>
                            <p>السجل المدني</p>
                        </a>
                    </li>
                @endcan
                @can('area-list')
                    <li class="nav-item @if(Str::contains(request()->url(), 'area')) active @endif">
                        <a href="{{ route('areas.index') }}">
                            <i class="la la-map-marker"></i>
                            <p>المناطق</p>
                        </a>
                    </li>
                @endcan
                @can('people-list')
                    <li class="nav-item @if(Str::contains(request()->url(), 'people')) active @endif">
                        <a href="{{ route('people.index') }}">
                            <i class="la la-users"></i>
                            <p>المستفيدين</p>
                        </a>
                    </li>
                @endcan
                @can('user-list')
                    <li class="nav-item @if(Str::contains(request()->url(), 'users')) active @endif">
                        <a href="{{ route('user.index') }}">
                            <i class="la la-users"></i>
                            <p>المستخدمين</p>
                        </a>
                    </li>
                @endcan


                <li class="nav-item @if(Str::contains(request()->url(), 'members')) active @endif">
                    <a href="{{ route('members.index') }}">
                        <i class="la la-users"></i>
                        <p>أعضاء اللجان</p>
                    </a>
                </li>


                @can('role-list')
                    <li class="nav-item @if(Str::contains(request()->url(), 'roles')) active @endif">
                        <a href="{{ route('roles.index') }}">
                            <i class="la la-lock"></i>
                            <p>الادوار و الصلاحيات</p>
                        </a>
                    </li>
                @endcan
                @can('add-person-to-project')
                    <li class="nav-item @if(Str::contains(request()->url(), 'person-to-project')) active @endif">
                        <a href="{{ route('ptp.index') }}">
                            <i class="la la-plus-square-o"></i>
                            <p>تنسيب مستفيدين لمشروع</p>
                        </a>
                    </li>
                @endcan

                <li class="nav-item @if(Str::contains(request()->url(), 'messages')) active @endif">
                    <a href="{{ route('messages.index') }}">
                        <i class="la la-envelope"></i>
                        <p>البريد والمراسلات</p>
                    </a>
                </li>


                <div class="dropdown-divider"></div>

                {{--                <li class="nav-item">--}}
                {{--                    <a style="justify-content: space-evenly">--}}
                {{--                        <p>{{ \Illuminate\Support\Facades\Auth::getUser()->name }}</p>--}}
                {{--                    </a>--}}
                {{--                </li>--}}

                <li class="nav-item">
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                        <i class="la la-cog"></i>
                        <p> اعدادات الحساب</p>

                    </a>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                this.closest('form').submit();">
                            <i class="la la-power-off"></i>
                            <p>
                                تسجيل خروج
                            </p>
                        </a>
                    </form>
                </li>
            </ul>

        </div>
    </div>
    <div class="main-panel">
        <div class="content">
            <div class="container-fluid">
                <h4 class="page-title">@yield('page-title')</h4>
                @yield('content')
            </div>
        </div>
        {{--        <footer class="footer">--}}
        {{--            <div class="container-fluid">--}}
        {{--                <div class="copyright ml-auto">--}}
        {{--                    2024, made with <i class="la la-heart heart text-danger"></i> by <a--}}
        {{--                        href="https://www.facebook.com/sohaibaqad">sohaib alaqad</a>--}}
        {{--                </div>--}}
        {{--            </div>--}}
        {{--        </footer>--}}
    </div>
</div>
</div>
<!-- Modal -->
<div class="modal fade" id="modalUpdate" tabindex="-1" role="dialog" aria-labelledby="modalUpdatePro"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title"><i class="la la-frown-o"></i> Under Development</h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <p>Currently the pro version of the <b>Ready Dashboard</b> Bootstrap is in progress development</p>
                <p>
                    <b>We'll let you know when it's done</b></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@livewireScripts
</body>
<script src="{{ asset('assets.old/dashboard/js/core/jquery.3.2.1.min.js') }}"></script>
<script src="{{ asset('assets.old/dashboard/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') }}"></script>
<script src="{{ asset('assets.old/dashboard/js/core/popper.min.js') }}"></script>
<script src="{{ asset('assets.old/dashboard/js/plugin/chartist/chartist.min.js') }}"></script>
<script src="{{ asset('assets.old/dashboard/js/plugin/chartist/plugin/chartist-plugin-tooltip.min.js') }}"></script>
<script src="{{ asset('assets.old/dashboard/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
<script src="{{ asset('assets.old/dashboard/js/plugin/bootstrap-toggle/bootstrap-toggle.min.js') }}"></script>
<script src="{{ asset('assets.old/dashboard/js/plugin/jquery-mapael/jquery.mapael.min.js') }}"></script>
<script src="{{ asset('assets.old/dashboard/js/plugin/jquery-mapael/maps/world_countries.min.js') }}"></script>
<script src="{{ asset('assets.old/dashboard/js/plugin/chart-circle/circles.min.js') }}"></script>
<script src="{{ asset('assets.old/dashboard/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
<script src="{{ asset('assets.old/dashboard/js/ready.min.js') }}"></script>
{{--<script src="{{ asset('assets.old/dashboard/js/demo.js') }}"></script>--}}
<script src="https://cdn.rtlcss.com/bootstrap/v4.0.0/js/bootstrap.min.js"></script>

<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>

<script>
    // Initialize the map
    function initMap() {
        var map = new google.maps.Map(document.getElementById('map'), {
            zoom: 13,
            mapTypeId: 'satellite',
            center: {lat: 31.364045, lng: 34.320431}
        });


        @if(isset(Auth::user()->area->map_paths))
        var pathCoordinates = @json(json_decode(Auth::user()->area->map_paths))
        @else
        var pathCoordinates = [
            {"lat": 31.294994806126663, "lng": 34.31552633643151}, {
                "lat": 31.293108505079832,
                "lng": 34.302594065666206
            }, {"lat": 31.294122711731884, "lng": 34.29396808147431}, {
                "lat": 31.298318087936106,
                "lng": 34.286671131849296
            }, {"lat": 31.303253518138032, "lng": 34.28237959742547}, {
                "lat": 31.30788848477748,
                "lng": 34.27988782525063
            }, {"lat": 31.309654753837023, "lng": 34.281358681619174}, {
                "lat": 31.31438593448948,
                "lng": 34.27279874682427
            }, {"lat": 31.31433408957658, "lng": 34.270475953817375}, {
                "lat": 31.31335733754123,
                "lng": 34.26780045032502
            }, {"lat": 31.309602619869437, "lng": 34.26159046590328}, {
                "lat": 31.309204882579085,
                "lng": 34.25899727270007
            }, {"lat": 31.309614650787605, "lng": 34.25666643306614}, {
                "lat": 31.31046626401891,
                "lng": 34.25518736243249
            }, {"lat": 31.318908075969144, "lng": 34.24661485478282}, {
                "lat": 31.32233362257124,
                "lng": 34.243666268885136
            }, {"lat": 31.323480408153692, "lng": 34.243333591148264}, {
                "lat": 31.324367768305578,
                "lng": 34.243305763229735
            }, {"lat": 31.32544543459009, "lng": 34.243476754054434}, {
                "lat": 31.326225233122923,
                "lng": 34.24371865577996
            }, {"lat": 31.32712201850989, "lng": 34.24421142786741}, {
                "lat": 31.335733873604134,
                "lng": 34.251652881503105
            }, {"lat": 31.342589917307635, "lng": 34.242738895118244}, {
                "lat": 31.402039443113456,
                "lng": 34.31116104125977
            }, {"lat": 31.39995839916716, "lng": 34.3136963993311}, {
                "lat": 31.400154142890315,
                "lng": 34.315415695309646
            }, {"lat": 31.392680392172462, "lng": 34.32025708258152}, {
                "lat": 31.39023523183233,
                "lng": 34.32234115898609
            }, {"lat": 31.39120374446229, "lng": 34.3303624726832}, {
                "lat": 31.391149938467155,
                "lng": 34.33227740228176
            }, {"lat": 31.390599140748893, "lng": 34.333661589771516}, {
                "lat": 31.384773709746984,
                "lng": 34.34100908227265
            }, {"lat": 31.37859526983935, "lng": 34.334834218025215}, {
                "lat": 31.37479277483546,
                "lng": 34.332424253225334
            }, {"lat": 31.370577332901483, "lng": 34.33188647031785}, {
                "lat": 31.355892515539033,
                "lng": 34.32705447077752
            }, {"lat": 31.34972921323467, "lng": 34.31858941912652}, {
                "lat": 31.346228497562265,
                "lng": 34.315051585435874
            }, {"lat": 31.34070199220661, "lng": 34.31341342628002}, {
                "lat": 31.337226713569105,
                "lng": 34.30969052016736
            }, {"lat": 31.32854626082491, "lng": 34.312433414161205}, {
                "lat": 31.320393735940748,
                "lng": 34.31548576802015
            }, {"lat": 31.307688252056266, "lng": 34.31642085313798}, {
                "lat": 31.295639417362075,
                "lng": 34.315392225980766
            }];
        @endif


        // Create the path
        var path = new google.maps.Polyline({
            path: pathCoordinates,
            geodesic: true,
            strokeColor: '#FF0000',
            strokeOpacity: 1.0,
            strokeWeight: 2
        });

        path.setMap(map);
    }

    // Load the map
    keylessGoogleMapsApi({callback: initMap});
</script>
<script src="https://cdn.jsdelivr.net/gh/somanchiu/Keyless-Google-Maps-API@v6.6/mapsJavaScriptAPI.js" async defer></script>


<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css" />


<script !src="">

    @if($errors->any())
    @foreach ($errors->all() as $error)
    $.notify({
        icon: 'la la-exclamation',
        title: 'خطأ',
        message: '{{$error}}',
    }, {
        type: 'warning',
        placement: {
            from: "bottom",
            align: "left"
        },
        time: 1000,
    });
    @endforeach
    @endif

    @if (session('error'))
    $.notify({
        icon: 'la la-exclamation',
        title: 'خطأ',
        message: '{{session('error')}}',
    }, {
        type: 'danger',
        placement: {
            from: "bottom",
            align: "left"
        },
        time: 1000,
    });
    @endif

    @if (session('success'))
    $.notify({
        icon: 'la la-bell',
        title: 'تم بنجاح',
        message: '{{session('success')}}',
    }, {
        type: 'success',
        placement: {
            from: "bottom",
            align: "left"
        },
        time: 1000,
    });
    @endif

    if ("{{ Session::has('reload_js') && Session::get('reload_js') || $errors->any()}}") {
        setTimeout(function () {
            window.location.reload();
        }, 3000);
    }

    @yield('script')

    var halfScreenHeight = window.innerHeight / 2;

    let table = new DataTable('#data-table', {
        rtl: true,
        scrollY: halfScreenHeight + "px",
        scroller: true,
        "language": {
            "emptyTable": "لا توجد بيانات متاحة في الجدول",
            "info": "إظهار _START_ إلى _END_ من أصل _TOTAL_ مدخل",
            "infoEmpty": "إظهار 0 إلى 0 من أصل 0 مدخل",
            "infoFiltered": "(مفلترة من أصل _MAX_ مدخل)",
            "lengthMenu": "عرض _MENU_ مدخل لكل صفحة",
            "loadingRecords": "جارٍ التحميل...",
            "processing": "جارٍ المعالجة...",
            "search": " بحث : ",
            "zeroRecords": "لم يتم العثور على سجلات مطابقة",
        },
        "dom": '<"float-left"f><"float-right"l>t<"float-right"p><"float-left"i>',
    });
</script>

</html>
