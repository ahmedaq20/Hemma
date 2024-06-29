@extends('layouts.front')

@section('title', 'الرئسية')
@section('content')

    <div class="banner-area-two three">
        <div class="banner-slider owl-theme owl-carousel">

            <div class="banner-slider-item"
                 style="background-image: url({{asset('assets/front/img/banner/banner-bg11.jpg')}})">
                <div class="d-table">
                    <div class="d-table-cell">
                        <div class="container">
                            <div class="banner-content" style="padding-right: 50px">
                                <h1> بدء تنفيذ مشروع تجهيز مختبر طبي </h1>
                                <p>
                                    وقعت جمعية أهالي المواصي الخيرية مع الفريق الوطني لإعادة إعمار المحافظات الجنوبية
                                    على بدء تنفيذ مشروع تأهيل وتجهيز مختبر طبي وذلك بتمويل كريم من الصندوق الكويتي
                                    للتنمية الاقتصادية العربية
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="banner-slider-item"
                 style="background-image: url({{asset('assets/front/img/banner/banner-bg5.jpg')}})">
                <div class="d-table">
                    <div class="d-table-cell">
                        <div class="container">
                            <div class="banner-content">
                                <h1> في الشهر الفضيل تنجب الحسنة أضعافها</h1>
                                <p>
                                    شهر رمضان مدرسة ربانية مجيدة وعريقة مليئة بالإخلاص والإحساس
                                    بالفقراء خير الناس أنفعهم للناس وتعطي معنى الإيثار وأن يفكر
                                    المرء بغيره أكثر من نفسه.
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="banner-slider-item"
                 style="background-image: url({{asset('assets/front/img/banner/banner-bg1.jpg')}})">
                <div class="d-table">
                    <div class="d-table-cell">
                        <div class="container">
                            <div class="banner-content">
                                <h1> في الشهر الفضيل تنجب الحسنة أضعافها</h1>
                                <p>
                                    شهر رمضان مدرسة ربانية مجيدة وعريقة مليئة بالإخلاص والإحساس
                                    بالفقراء خير الناس أنفعهم للناس وتعطي معنى الإيثار وأن يفكر
                                    المرء بغيره أكثر من نفسه.
                                </p>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>




    <div class="about-area pt-100 pb-70" id="about-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-img">
                        <!-- <img src="assets/front/img/about/about-main1.jpg" alt="About" /> -->
                        <img src="https://placehold.co/800x600" alt="About"/>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content">
                        <div class="section-title">
                            <span class="sub-title">عن الجمعية</span>
                            <h2>جمعية مواصي خانيونس</h2>
                        </div>
                        <span class="about-span">
              في الشهر الفضيل تنجب الحسنة أضعافها شهر رمضان مدرسة ربانية مجيدة وعريقة مليئة بالإخلاص والإحساس بالفقراء
            </span>
                        <p>هي جمعية إنسانيّة، تنمويّة، تعليميّة، اجتماعيّة وثقافيّة تعمل على خدمة المجتمع ودعمه وتمكينه
                            في جميع
                            المجالات، وتعمل على تنمية المهارات المختلفة لدى الفرد، وتعزيز وإبراز دوره المجتمعي.</p>
                        <p>هي جمعيّة مهنيّة، تعمل على تقديم وتطوير الخدمات التربويّة الثقافيّة والاجتماعيّة، وتسعى إلى
                            المساهمة
                            الحقيقيّة في</p>
                        <div class="about-btn-area">
                            <a class="common-btn about-btn" href="#">المزيد عن الجمعية</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <section class="gallery-area two pt-100 pb-70" id="partner">
        <div class="container-fluid">
            <div class="section-title">
                <span class="sub-title">شركائنا</span>
                <h2>الداعمون لنا من حول العالم</h2>
                <p>
                    نعمل معاً يد بيد لنقف بجانب شعبنا الكريم
                </p>
            </div>

            <div class="slider-container">
                <div class="slider">
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/wckLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/wfpLogo.png') }}" alt="Partner 2">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/alkherLogo.png') }}"
                                            alt="Partner 4"></div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/kfLogo.png') }}" alt="Partner 3">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/unLogo.png') }}" alt="Partner 4">
                    </div>
                </div>
                <button class="slider-btn next-btn">&#10094;</button>
                <button class="slider-btn prev-btn">&#10095;</button>
            </div>

            <script>
                // Add JS here
                document.addEventListener('DOMContentLoaded', () => {
                    const slider = document.querySelector('.slider');
                    const slides = document.querySelectorAll('.slide');
                    const prevBtn = document.querySelector('.prev-btn');
                    const nextBtn = document.querySelector('.next-btn');

                    let currentIndex = 0;

                    function updateSlider() {
                        slider.style.transform = `translateX(-${currentIndex * (slides[0].offsetWidth + 20)}px)`;
                    }

                    nextBtn.addEventListener('click', () => {
                        if (currentIndex < slides.length - 1) {
                            currentIndex++;
                            updateSlider();
                        }
                    });

                    prevBtn.addEventListener('click', () => {
                        if (currentIndex > 0) {
                            currentIndex--;
                            updateSlider();
                        }
                    });

                    window.addEventListener('resize', updateSlider);
                });
            </script>
        </div>
    </section>


    <section class="blog-area three pt-100 pb-70" id="news">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">اخر اخبار الجمعية</span>
                <h2>نشاطات الجمعية في مواصي خانيونس </h2>
                <p>
                    اظهار جانب من الخير في الناس بين التراحم والتكاتف مع اخوك المسلم
                </p>
            </div>
            <div class="row">
                <div class="col-sm-6 col-lg-3">
                    <div class="blog-item">
                        <div class="top">
                            <a href="#">
                                <img src="{{asset('assets/front/img/banner/banner-bg11.jpg')}}"
                                     alt="مشروع عيادة كريتاس الطبية "/>
                            </a>
                        </div>
                        <div class="bottom">
                            <h3>
                                <a href="#">مشروع عيادة كريتاس الطبية </a>
                            </h3>
                            <p>
                                مشروع عيادة كريتاس الطبية
                            </p>
                            <a class="blog-btn" href="#">أقرأ المزيد</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="blog-item">
                        <div class="top">
                            <a href="#">
                                <img src="{{asset('assets/front/img/banner/banner-bg11.jpg')}}"
                                     alt=" مشروع تأهيل وتجهيز مختبر طبي"/>
                            </a>
                        </div>
                        <div class="bottom">
                            <h3>
                                <a href="#"> مشروع تأهيل وتجهيز مختبر طبي</a>
                            </h3>
                            <p>
                                مشروع تأهيل وتجهيز مختبر طبي
                            </p>
                            <a class="blog-btn" href="#">أقرأ المزيد</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
