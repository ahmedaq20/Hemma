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
              جمعية اهالي المواصي الخيرية  هي مؤسسة أهلية  خيرية غير حكومية تأسست عام 1996 م في محافظة خانيونس ونطاقها قطاع غزة
            </span>
                        <p>
                            تم ترخيصها من قبل وزارة الداخلية الفلسطينية  تحت ترخيص  رقم 1995، وحصلت على ترخيص وزارة الشؤون الأجتماعية  عام 2002 م  تحت ترخيص رقم  (275 )
                        </p>
                        <p>
                            مقرها في محافظة خانيونس – المواصي وتعمل الجمعية في  المجال الإغاثي والزراعي والصحي والتعليمي والاجتماعي والثقافي والرياضي .

                        </p>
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
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/kscLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/CFILogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/rpfLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/ocsLogo.webp') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/awcLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/cftaLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/wacLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/dwrcLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/prcLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/pmnaLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/aneraLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/unLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/adfLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/wckLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/kfLogo.png') }}" alt="Partner 1">
                    </div>
                    <div class="slide"><img src="{{ asset('assets/front/img/partner/shrLogo.png') }}" alt="Partner 1">
                    </div>

                </div>
                <button class="slider-btn next-btn" style="background-color: #ff151a; border-radius: 3px">
                    <i class="icofont-rounded-double-right"></i></button>
                <button class="slider-btn prev-btn" style="background-color: #ff151a; border-radius: 3px">
                    <i class="icofont-rounded-double-left"></i></button>
            </div>

            <script>

                // document.addEventListener('DOMContentLoaded', () => {
                //     const slider = document.querySelector('.slider');
                //     const slides = document.querySelectorAll('.slide');
                //     const prevBtn = document.querySelector('.prev-btn');
                //     const nextBtn = document.querySelector('.next-btn');
                //
                //     let currentIndex = 0;
                //     let autoSlideInterval;
                //
                //     function updateSlider() {
                //         slider.style.transform = `translateX(-${currentIndex * (slides[0].offsetWidth + 20)}px)`;
                //     }
                //
                //     function goToNextSlide() {
                //         if (currentIndex < slides.length - 1) {
                //             currentIndex++;
                //         } else {
                //             currentIndex = 0; // Reset to the first slide
                //         }
                //         updateSlider();
                //     }
                //
                //     function goToPrevSlide() {
                //         if (currentIndex > 0) {
                //             currentIndex--;
                //         } else {
                //             currentIndex = slides.length - 1; // Go to the last slide
                //         }
                //         updateSlider();
                //     }
                //
                //     nextBtn.addEventListener('click', () => {
                //         goToNextSlide();
                //         resetAutoSlide();
                //     });
                //
                //     prevBtn.addEventListener('click', () => {
                //         goToPrevSlide();
                //         resetAutoSlide();
                //     });
                //
                //     window.addEventListener('resize', updateSlider);
                //
                //     function startAutoSlide() {
                //         autoSlideInterval = setInterval(goToNextSlide, 3000); // Change slide every 3 seconds
                //     }
                //
                //     function resetAutoSlide() {
                //         clearInterval(autoSlideInterval);
                //         startAutoSlide();
                //     }
                //
                //     startAutoSlide();
                // });


                document.addEventListener('DOMContentLoaded', () => {
                    const slider = document.querySelector('.slider');
                    const slides = document.querySelectorAll('.slide');
                    const prevBtn = document.querySelector('.prev-btn');
                    const nextBtn = document.querySelector('.next-btn');

                    let currentIndex = 0;
                    let autoSlideInterval;

                    function updateSlider() {
                        slider.style.transform = `translateX(${currentIndex * (slides[0].offsetWidth + 20)}px)`;
                    }

                    function goToNextSlide() {
                        if (currentIndex > 0) {
                            currentIndex--;
                        } else {
                            currentIndex = slides.length - 1; // Go to the last slide
                        }
                        updateSlider();
                    }

                    function goToPrevSlide() {
                        if (currentIndex < slides.length - 1) {
                            currentIndex++;
                        } else {
                            currentIndex = 0; // Reset to the first slide
                        }
                        updateSlider();
                    }

                    nextBtn.addEventListener('click', () => {
                        goToNextSlide();
                        resetAutoSlide();
                    });

                    prevBtn.addEventListener('click', () => {
                        goToPrevSlide();
                        resetAutoSlide();
                    });

                    window.addEventListener('resize', updateSlider);

                    function startAutoSlide() {
                        autoSlideInterval = setInterval(goToNextSlide, 3000); // Change slide every 3 seconds
                    }

                    function resetAutoSlide() {
                        clearInterval(autoSlideInterval);
                        startAutoSlide();
                    }

                    startAutoSlide();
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
                <div class="col-sm-6 col-lg-3">
                    <div class="blog-item">
                        <div class="top">
                            <a href="#">
                                <img src="{{asset('assets/front/img/banner/banner-bg11.jpg')}}"
                                     alt=" مشروع الحد من العنف ضد النساء والأطفال"/>
                            </a>
                        </div>
                        <div class="bottom">
                            <h3>
                                <a href="#"> مشروع الحد من العنف</a>
                            </h3>
                            <p>
                                مشروع الحد من العنف ضد النساء والأطفال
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
                                     alt="مشروع بناء مركز شباب المواصي"/>
                            </a>
                        </div>
                        <div class="bottom">
                            <h3>
                                <a href="#">مشروع بناء مركز شباب المواصي</a>
                            </h3>
                            <p>
                                مشروع بناء مركز شباب المواصي
                            </p>
                            <a class="blog-btn" href="#">أقرأ المزيد</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
