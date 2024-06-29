<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">


<head>
    <meta charset="UTF-8" />
    <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="جمعية أهالي المواصي الخيرية">
    <link rel="canonical" href="{{ url('/') }}" />
    <meta property="og:site_name" content="جمعية أهالي المواصي الخيرية" />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:locale" content="ar_SA" />
    <meta property="og:title" content="جمعية أهالي المواصي الخيرية | @yield('title')" />
    <meta property="og:description" content="جمعية أهالي المواصي الخيرية" />
    <meta property="og:image" content="assets/front/img/logo-one.html" />
    <title>جمعية أهالي المواصي الخيرية | @yield('title')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com/" />
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Kufi+Arabic:wght@100;200;300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('assets/front/css/bootstrap.rtl.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/icofont.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/meanmenu.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/modal-video.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/fonts/flaticon.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/lightbox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/odometer.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/nice-select.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/responsive.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/theme-dark.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/rtl.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/front/css/custom.css') }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets/front/img/favicon.png') }}" />



    <style>
        /* Add CSS here */
        .slider-container {
            width: 100%;
            overflow: hidden;
            position: relative;
        }

        .slider {
            display: flex;
            transition: transform 0.5s ease;
        }

        .slide {
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 200px;
            margin: 0 10px;
        }

        .slide img {
            width: 170px;
            border-radius: 10px;
            filter: grayscale(100%);
            transition: filter 0.3s;
        }

        .slide img:hover {
            filter: grayscale(0%);
        }

        .slider-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
        }

        .prev-btn {
            left: 10px;
        }

        .next-btn {
            right: 10px;
        }
    </style>


</head>

<body>

<div class="header-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
            </div>
            <div class="col-lg-4">
                <div class="right">
                    <ul>
                        <li>
                            <span>تابعنا:</span>
                        </li>
                        <li>
                            <a href="https://www.facebook.com/profile.php?id=100070137968774" target="_blank">
                                <i class="icofont-facebook"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://t.me/" target="_blank">
                                <i class="icofont-telegram"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.youtube.com" target="_blank">
                                <i class="icofont-youtube-play"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.tiktok.com" target="_blank">
                                <i class="icofont-tiktok"></i>
                            </a>
                        </li>
                    </ul>
                    <div class="language">
                        <a href="#">English</a>
                    </div>
                    <div class="header-search">
                        <i id="search-btn" class="icofont-search-2"></i>
                        <div id="search-overlay" class="block">
                            <div class="centered">
                                <div id="search-box">
                                    <i id="close-btn" class="icofont-close"></i>
                                    <form action="#" method="get" enctype="multipart/form-data" class="search-form">
                                        <input name="q" type="text" class="form-control" placeholder="بحث..." />
                                        <button type="submit" class="btn">بحث</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="navbar-area sticky-top">

    <div class="mobile-nav">
        <a href="{{ url('/') }}" class="logo">
            <img src="{{ asset('assets/front/img/logo-two.png') }}" alt="Logo" />
        </a>
    </div>

    <div class="main-nav">
        <div class="container">
            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="{{ asset('assets/front/img/logo.png') }}" class="logo-one" alt="Logo" />
                    <img src="{{ asset('assets/front/img/logo-two.png') }}" class="logo-two" alt="Logo" />
                </a>
                <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a href="{{ url('/') }}" class="nav-link">الرئيسية</a>
                        </li>
                        <li class="nav-item">
                            <a href="#about-us" class="nav-link">من نحن</a>
                        </li>
                        <li class="nav-item">
                            <a href="#partner" class="nav-link">الشركاء</a>
                        </li>
                        <li class="nav-item">
                            <a href="#news" class="nav-link">أخبار الجمعية</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">مجلس الإدارة</a>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">تواصل معنا</a>
                        </li>
                        <li class="nav-item">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="nav-link" style="color: #ff151a;" >لوحة التحكم</a>
                            @else
                                <a href="{{ route('login') }}" class="nav-link" style="color: #ff151a;" >البوابة الإلكترونية</a>
                            @endauth
                        </li>
                    </ul>
                    <div class="side-nav">
                        <a class="donate-btn" href="#">
                            تبرع
                            <i class="icofont-heart-alt"></i>
                        </a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>

@yield('content')

<footer class="footer-area pt-100">
    <div class="container">
        <div class="row">
            <div class="col-sm-6 col-lg-3">
                <div class="footer-item">
                    <div class="footer-logo">
                        <a class="logo" href="#">
                            <!-- <img src="assets/front/img/logo-two.png" alt="Logo" /> -->
                        </a>
                        <p>
                            هي جمعية إنسانيّة، تنمويّة، تعليميّة، اجتماعيّة وثقافيّة تعمل على خدمة المجتمع ودعمه وتمكينه في جميع
                            المجالات، وتعمل على تنمية المهارات المختلفة لدى الفرد، وتعزيز وإبراز دوره المجتمعي.
                        </p>
                        <ul>
                            <li>
                                <a href="https://www.facebook.com/sanabelalkhayr0/" target="_blank">
                                    <i class="icofont-facebook"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://t.me/sanabelalkhayr" target="_blank">
                                    <i class="icofont-telegram"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.youtube.com/@sanabelalkhayr" target="_blank">
                                    <i class="icofont-youtube-play"></i>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.tiktok.com/@abaadnan2020" target="_blank">
                                    <i class="icofont-tiktok"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="footer-item">
                    <div class="footer-links">
                        <ul>
                            <li>
                                <a href="{{ url('/') }}" class="icofont-simple-left">الرئيسية</a>
                            </li>
                            <li>
                                <a href="#" class="icofont-simple-left">من نحن</a>
                            </li>
                            <li>
                                <a href="#" class="icofont-simple-left">مشاريعنا </a>
                            </li>
                            <li>
                                <a href="#" class="icofont-simple-left">مشاريع موسمية </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="footer-item">
                    <div class="footer-links">
                        <ul>
                            <li>
                                <a href="#" class="icofont-simple-left">معرض الفيديو</a>
                            </li>
                            <li>
                                <a href="#" class="icofont-simple-left">تطوع معنا</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="footer-item">
                    <div class="footer-contact">
                        <h3>تواصل معنا</h3>
                        <div class="contact-inner">
                            <ul>
                                <li>
                                    <i class="icofont-ui-call"></i>
                                    <a href="tel:046521114">مكتب: 046521114</a>
                                </li>
                                <li>
                                    <i class="icofont-ui-call"></i>
                                    <a href="tel:0542425187">الشيخ محمد: 0542425187</a>
                                </li>
                                <li>
                                    <i class="icofont-ui-call"></i>
                                    <a href="tel:0509961004">عمر فياض: 0509961004</a>
                                </li>
                                <li>
                                    <i class="icofont-ui-call"></i>
                                    <a href="tel:0528585872">للاخوات: 0528585872</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright-area">
            <p>
                @
                <script>
                    document.write(new Date().getFullYear());
                </script>
                جميع الحقوق محفوظة - جمعية أهالي المواصي الخيرية
            </p>
        </div>
    </div>
</footer>


<div class="go-top">
    <i class="icofont-arrow-up"></i>
    <i class="icofont-arrow-up"></i>
</div>


<script src="{{ asset('assets/front/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/front/js/bootstrap.bundle.min.js') }}"></script>

<script src="{{ asset('assets/front/js/form-validator.min.js') }}"></script>

<script src="{{ asset('assets/front/js/contact-form-script.js') }}"></script>

<script src="{{ asset('assets/front/js/jquery.ajaxchimp.min.js') }}"></script>

<script src="{{ asset('assets/front/js/jquery.meanmenu.js') }}"></script>

<script src="{{ asset('assets/front/js/jquery-modal-video.min.js') }}"></script>

<script src="{{ asset('assets/front/js/wow.min.js') }}"></script>

<script src="{{ asset('assets/front/js/lightbox.min.js') }}"></script>

<script src="{{ asset('assets/front/js/owl.carousel.min.js') }}"></script>

<script src="{{ asset('assets/front/js/odometer.min.js') }}"></script>
<script src="{{ asset('assets/front/js/jquery.appear.min.js') }}"></script>

<script src="{{ asset('assets/front/js/jquery.nice-select.min.js') }}"></script>

<script src="{{ asset('assets/front/js/custom.js') }}"></script>
<script type="text/javascript"  src="http://s7.addthis.com/js/300/addthis_widget.js#pubid=ra-62519fc273574f03"></script>
</body>
</html>
