@extends('user.layouts.app')

@section('content')
        <section class="hero-three">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="hero-three__content">
                            <!-- <h5 class="hero-three__sub-title sub-title bw-split-in-left">Bikin Web di Kita</h5> -->
                            <h2 class="hero-three__title title bw-split-in-down">Puaskan Liburan & Maksimalkan Waktumu !</h2><!-- slider-title -->
                        </div><!-- /.hero-three__content -->
                    </div><!-- /.col-xl-7 -->
                    <div class="col-lg-6">
                        <div class="hero-three__image  wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="500ms">
                            <div class="hero-three__image__item">
                                <img src="assets/images/backgrounds/hero-3-2.png" alt="image">
                            </div><!-- /.hero-three__image__item -->
                            <div class="hero-three__image__shape">
                                <img src="assets/images/shapes/hero-shape-3-3.png" alt="travhub">
                            </div><!-- /.hero-three__image__shape -->
                            <div class="hero-three__image__icon-one">
                                <img src="assets/images/shapes/book.png" alt="travhub">
                            </div><!-- /.hero-three__image__icon -->
                            <div class="hero-three__image__icon-two">
                                <img src="assets/images/shapes/personalized.png" alt="travhub">
                            </div><!-- /.hero-three__image__icon -->
                            <div class="hero-three__image__icon-three">
                                <img src="assets/images/shapes/hero-shape-3-1.png" alt="travhub">
                            </div><!-- /.hero-three__image__icon -->
                        </div><!-- /.hero-three__image -->
                    </div><!-- /.col-xl-5 -->
                </div>
                <div class="hero-three__form">
                    <div class="banner-form wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='300ms'>
                        <div class="container">
                            <form class="banner-form__wrapper" action="tour-listing-2.html">
                                <div class="banner-form row gutter-x-30 align-items-center">
                                    <div class="banner-form__control banner-form__col--1 banner-form__control--form">
                                        <i class="icon icon-pin-2"></i>
                                        <label for="location">Location</label>
                                        <select name="location" class="selectpicker" id="location">
                                            <option value="select">Where to next</option>
                                            <option value="Australia">Australia</option>
                                            <option value="Spain">Spain</option>
                                            <option value="Africa">Africa</option>
                                            <option value="Europe">Europe</option>
                                        </select>
                                    </div>
    
                                    <div class="banner-form__control banner-form__col--2">
                                        <i class="icon icon-luggage--1"></i>
                                        <label for="type2">Type</label>
                                        <select name="type" class="selectpicker" id="type2">
                                            <option value="select">Booking Type</option>
                                            <option value="Spain">Spain</option>
                                            <option value="africa">Beach</option>
                                            <option value="europe">Discovery</option>
                                        </select>
                                    </div>
    
                                    <div class="banner-form__control banner-form__control--date banner-form__col--3">
                                        <i class="icon icon-calendar-1"></i>
                                        <label for="date">Date Form</label>
                                        <input class="travhub-multi-datepicker" id="date" type="text" name="date" placeholder="Select Date">
                                    </div>
    
                                    <div class="banner-form__control banner-form__col--4">
                                        <i class="icon icon-traveler-with-a-suitcase-1"></i><!-- / -->
                                        <label for="guests">Guests</label>
                                        <input id="guests" type="number" value="02" name="guests" placeholder="2">
                                    </div>
    
                                    <div class="banner-form__control banner-form__button banner-form__col--5">
                                        <button class="travhub-btn" type="submit"><span>  Search <i class="icon-magnifying-glass-1"></i></span></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-three__shape">
                <div class="hero-three__shape__image">
                    <img src="assets/images/shapes/hero-three-1-1.png" alt="image">
                </div><!-- /.hero-three__shape__image -->
            </div>
        </section><!-- /.hero-three -->

        <section class="destination-three">
            <div class="destination-three__shape travhub-splax" 
                data-para-options='{
                    "orientation": "up",
                    "scale": 1.9,
                    "overflow": true
                }'>
                <img src="assets/images/shapes/destination-three-3.png" alt="travhub">
            </div><!-- /.destination-two__element -->
            <div class="container">
                <div class="row">
                    <div class="col-xl-4 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="sec-title">
                            <div class="sec-title__tagline bw-split-in-right">Lokasi</div>
                            <h3 class="sec-title__title bw-split-in-left">Berbagai macam Lokasi yang Strategis</h3>
                            <!-- <p class="sec-title__text bw-split-in-up-fast">content of a page when looking at layout the point of using lorem the is Ipsum</p> -->
                        </div>
                    </div><!-- /.col-lg-4 -->
                    <div class="col-xl-8 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                        <div class="travhub-stretch-element-inside-column">
                            <div class="destination-three__carousel travhub-owl__carousel owl-carousel" 
                                data-owl-options='{
                                    "loop": false,
                                    "items": 1,
                                    "nav": false,
                                    "dots": false,
                                    "margin": 24,
                                    "responsive": {
                                        "0": {
                                            "items": 1
                                        },
                                        "567": {
                                            "items": 1
                                        },
                                        "568": {
                                            "items": 2
                                        },
                                        "768": {
                                            "items": 2
                                        },
                                        "992": {
                                            "items": 3
                                        },
                                        "1200": {
                                            "items": 2.7
                                        },
                                        "1500": {
                                            "items": 3.55
                                        }
                                    }
                                }'>

                                <div class="item">
                                    <div class="destination-three__item">
                                        <div class="destination-three__image">
                                            <img src="assets/images/arsip/view-luxurious-villa-with-modern-architectural-design.jpg" alt="image">
                                        </div><!-- /.destination-three__image -->
                                        <div class="destination-three__item__content">
                                            <h3 class="destination-three__item__title"><a href="destination-details.html">Bogor</a></h3><!-- /.destination-three__item__title -->
                                            <p class="destination-three__item__text">Discover the Bali with our special tours</p><!-- /.destination-three__item__text -->
                                            <a href="destination-details.html" class="destination-three__item__btn">12 Listing</a>
                                        </div><!-- /.destination-three__item__content -->
                                        <div class="destination-three__item__link">
                                            <a href="destination-details.html">
                                                <i class="icon-arrow"></i>
                                            </a>
                                        </div>
                                    </div><!-- /.destination-three__item -->
                                </div><!-- /.item -->
                                <div class="item">
                                    <div class="destination-three__item">
                                        <div class="destination-three__image">
                                            <img src="assets/images/arsip/modern-cliffside-retreat-with-waterfall-pool.jpg" alt="image">
                                        </div><!-- /.destination-three__image -->
                                        <div class="destination-three__item__content">
                                            <h3 class="destination-three__item__title"><a href="destination-details.html">Cipanas</a></h3><!-- /.destination-three__item__title -->
                                            <p class="destination-three__item__text">Discover the Bali with our special tours </p><!-- /.destination-three__item__text -->
                                            <a href="destination-details.html" class="destination-three__item__btn">36 Listing</a>
                                        </div><!-- /.destination-three__item__content -->
                                        <div class="destination-three__item__link">
                                            <a href="destination-details.html">
                                                <i class="icon-arrow"></i>
                                            </a>
                                        </div>
                                    </div><!-- /.destination-three__item -->
                                </div><!-- /.item -->
                                <div class="item">
                                    <div class="destination-three__item">
                                        <div class="destination-three__image">
                                            <img src="assets/images/arsip/view-luxurious-villa-with-modern-architectural-design(1).jpg" alt="image">
                                        </div><!-- /.destination-three__image -->
                                        <div class="destination-three__item__content">
                                            <h3 class="destination-three__item__title"><a href="destination-details.html">Cianjur</a></h3><!-- /.destination-three__item__title -->
                                            <p class="destination-three__item__text">Discover the Bali with our special tours </p><!-- /.destination-three__item__text -->
                                            <a href="destination-details.html" class="destination-three__item__btn">36 Listing</a>
                                        </div><!-- /.destination-three__item__content -->
                                        <div class="destination-three__item__link">
                                            <a href="destination-details.html">
                                                <i class="icon-arrow"></i>
                                            </a>
                                        </div>
                                    </div><!-- /.destination-three__item -->
                                </div><!-- /.item -->
                                <div class="item">
                                    <div class="destination-three__item">
                                        <div class="destination-three__image">
                                            <img src="assets/images/arsip/desert-oasis-villa-aesthetic.jpg" alt="image">
                                        </div><!-- /.destination-three__image -->
                                        <div class="destination-three__item__content">
                                            <h3 class="destination-three__item__title"><a href="destination-details.html">Bandung</a></h3><!-- /.destination-three__item__title -->
                                            <p class="destination-three__item__text">Discover the Bali with our special tours </p><!-- /.destination-three__item__text -->
                                            <a href="destination-details.html" class="destination-three__item__btn">22 Listing</a>
                                        </div><!-- /.destination-three__item__content -->
                                        <div class="destination-three__item__link">
                                            <a href="destination-details.html">
                                                <i class="icon-arrow"></i>
                                            </a>
                                        </div>
                                    </div><!-- /.destination-three__item -->
                                </div><!-- /.item -->
                            </div><!-- /.destination-three__carousel -->
                        </div>
                    </div><!-- /.col-lg-8 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.destination-three -->

        <section class="about-three">
            <div class="container">
                <div class="row gutter-y-60">
                    <div class="col-lg-6 d-flex align-items-center">
                        <div class="about-three__image">
                            <div class="about-three__image__item">
                                <img src="assets/images/resources/about-3-1.png" alt="icon">
                            </div><!-- /.about-three__image__item -->
                            <div class="about-three__image__item-one">
                                <img src="assets/images/resources/about-man-1.png" alt="icon">
                            </div><!-- /.about-three__image__item -->
                            <div class="about-three__image__item-two">
                                <img src="assets/images/resources/about-man-2.png" alt="icon">
                            </div><!-- /.about-three__image__item -->
                            <div class="about-three__image__item-three">
                                <img src="assets/images/shapes/hero-shape-3-1.png" alt="icon">
                            </div><!-- /.about-three__image__item -->
                            <div class="about-three__box">
                                <div class="about-three__box__shape">
                                    <img src="assets/images/shapes/arrow-2-1.png" alt="shape">
                                </div><!-- /.about-three__box__shape -->
                                <div class="about-three__box__funfact">
                                    <h3 class="about-three__box__funfact__number count-box">
                                        <span class="count-text" data-stop="20" data-speed="2000"></span>+
                                    </h3>
                                    <p class="about-three__box__funfact__title">Destinasi</p>
                                </div><!-- /.about-three__box__funfact -->
                            </div><!-- /.about-three__box -->
                        </div><!-- /.about-three__image -->
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="about-three__content">
                            <div class="sec-title">
                                <div class="sec-title__tagline bw-split-in-right">Kenapa harus di kita?</div>
                                <h3 class="sec-title__title bw-split-in-left">Banyak Pilihan, Buat Momen terbaik</h3>
                                <p class="sec-title__text bw-split-in-up-fast"> Jangan sia sia kan waktu Anda <br> Maksimalkan dengan liburan dengan fasilitas yang kami berikan</p>
                            </div>
                            <ul class="about-three__list list-unstyled">
                                <li>
                                    <div class="about-three__list__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                                        <div class="about-three__list__item__icon">
                                            <i class="icon-shield-1"></i>
                                        </div><!-- /.about-three__list__item__icon -->
                                        <div class="about-three__list__item__content">
                                            <h5 class="about-three__list__item__title">Berbagai Macam Pilihan</h5><!-- /.about-three__list__item__title -->
                                            <p class="about-three__list__item__text">Content of a page when looking at layout the point of using lorem the is Ipsum less normal</p><!-- /.about-three__list__item__text -->
                                        </div><!-- /.about-three__list__item__content -->
                                    </div>
                                </li>
                                <li>
                                    <div class="about-three__list__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                        <div class="about-three__list__item__icon">
                                            <i class="icon-booking-1"></i>
                                        </div><!-- /.about-three__list__item__icon -->
                                        <div class="about-three__list__item__content">
                                            <h5 class="about-three__list__item__title">Pemesanan Mudah & Cepat</h5><!-- /.about-three__list__item__title -->
                                            <p class="about-three__list__item__text">Content of a page when looking at layout the point of using lorem the is Ipsum less normal</p><!-- /.about-three__list__item__text -->
                                        </div><!-- /.about-three__list__item__content -->
                                    </div>
                                </li>
                            </ul><!-- /.about-three__link -->
                            <div class="about-three__btn wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                <div class="about-three__btn__link">
                                    <a href="destination-details.html" class="travhub-btn"><span>Pesan Sekarang</span></a>
                                </div><!-- /.about-three__btn__link -->
                                <div class="about-three__btn__man">
                                    <!-- <div class="about-three__btn__man__image">
                                        <img src="assets/images/resources/about-testi-2-1.png" alt="image">
                                        <img src="assets/images/resources/about-testi-2-2.png" alt="image">
                                        <img src="assets/images/resources/about-testi-2-3.png" alt="image">
                                        <a href="#"><i class="fas fa-plus"></i></a>
                                    </div> -->
                                    <!-- <div class="about-three__btn__funfact">
                                        <h2 class="about-three__btn__funfact__item count-box">
                                            <span class="count-text" data-stop="18" data-speed="2000"></span>k+
                                        </h2>
                                        <p class="about-three__btn__funfact__text">Individual Traveller</p>
                                    </div> -->
                                </div><!-- /.about-three__btn__man -->
                            </div><!-- /.about-three__btn -->
                        </div><!-- /.about-three__content -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
            <div class="about-three__shape-one">
                <img src="assets/images/shapes/star.png" alt="travhub">
            </div><!-- /.about-three__shape -->
            <div class="about-three__shape-two travhub-splax" 
                data-para-options='{
                    "orientation": "up",
                    "scale": 1.5,
                    "overflow": true
                }'>
                <img src="assets/images/shapes/about-3-2.png" alt="travhub">
            </div><!-- /.about-three__shape -->
            <div class="about-three__shape-two travhub-splax" 
                data-para-options='{
                    "orientation": "up",
                    "scale": 1.5,
                    "overflow": true
                }'>
                <img src="assets/images/shapes/shape-about.png" alt="travhub">
            </div><!-- /.about-three__shape -->
            
        </section><!-- /.about-three -->

        <section class="tours-three">
            <div class="container">
                <div class="sec-title text-center">
                    <div class="sec-title__tagline bw-split-in-right">Wisata</div>
                    <h3 class="sec-title__title bw-split-in-left">Tempat paling banyak dicari</h3>
                    <p class="sec-title__text bw-split-in-up-fast"> Temukan di berbagai titik lokasi<br>yang mudah & strategis</p>
                </div>
                <div class="row gutter-y-30 gutter-x-24">
                    <div class="col-xl-4 col-md-6">
                        <div class="tours-three__card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='00ms'>
                            <div class="tours-three__image">
                                <img src="assets/images/arsip/beautiful-flowing-waterfall-rainforest-costa-rica.jpg" alt="image">
                                <a href="tour-details.html" class="tours-three__image__link"><span class="sr-only">travhub</span></a>
                                <div class="tours-three__btns">
                                    <a href="tour-details.html"><i class="icon-heart-1"></i></a>
                                    <a href="#" class="tours-three__popup card__popup"
                                        data-gallery-options='{
                                            "items": [
                                                {
                                                    "src": "assets/images/tours/tours-3-1.jpg"
                                                },
                                                {
                                                    "src": "assets/images/tours/tours-3-3.jpg"
                                                },
                                                {
                                                    "src": "assets/images/tours/tours-3-3.jpg"
                                                }
                                            ],
                                            "gallery": {
                                                "enabled": true
                                            },
                                            "type": "image"
                                        }'>
                                        <i class="flaticon-camera-1"></i>
                                    </a>
                                    <a class="video-popup" href="https://www.youtube.com/watch?v=G49_MdP0klg"><i class="flaticon-video"></i></a>
                                </div>
                            </div><!-- /.tours-three__image -->
                            <div class="tours-three__content">
                                <!-- <div class="tours-three__feature">Featured</div> -->
                                <!-- <div class="tours-three__location"> <i class="fas fa-map-marker-alt"></i> Bryce Canyon National Park,USA</div>/.tours-three__location -->
                                <h3 class="tours-three__title"><a href="tour-details.html">Curug</a></h3><!-- /.tours-three__title -->
                                <div class="tours-three__price">Keindahan Alam yang rekomen banget buat dikunjungi</div> <!--/.tours-three__price -->
                                <!-- <ul class="tours-three__meta list-unstyled">
                                    <li>
                                        <div class="tours-three__meta__star">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <span>(254)</span>
                                        </div>
                                    </li>
                                    <li>
                                        <a href="tour-details.html"> <i class="far fa-clock"></i> 5 Days</a>
                                    </li>
                                </ul> -->
                                <!-- /.tours-three__meta -->
                            </div><!-- /.tours-three__content -->
                        </div><!-- /.tours-three -->
                    </div><!-- /.col-xl-4 col-md-6 -->
                    <div class="col-xl-4 col-md-6">
                        <div class="tours-three__card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                            <div class="tours-three__image">
                                <img src="assets/images/arsip/view-coffee-machine-making-coffee-home.jpg" alt="image">
                                <a href="tour-details.html" class="tours-three__image__link"><span class="sr-only">travhub</span></a>
                                <div class="tours-three__btns">
                                    <a href="tour-details.html"><i class="icon-heart-1"></i></a>
                                    <a href="#" class="tours-three__popup card__popup"
                                        data-gallery-options='{
                                            "items": [
                                                {
                                                    "src": "assets/images/tours/tours-3-2.jpg"
                                                },
                                                {
                                                    "src": "assets/images/tours/tours-3-1.jpg"
                                                },
                                                {
                                                    "src": "assets/images/tours/tours-3-3.jpg"
                                                }
                                            ],
                                            "gallery": {
                                                "enabled": true
                                            },
                                            "type": "image"
                                        }'>
                                        <i class="flaticon-camera-1"></i>
                                    </a>
                                    <a class="video-popup" href="https://www.youtube.com/watch?v=G49_MdP0klg"><i class="flaticon-video"></i></a>
                                </div>
                            </div><!-- /.tours-three__image -->
                            <div class="tours-three__content">
                                <!-- <div class="tours-three__feature">Featured</div> -->
                                <!-- <div class="tours-three__location"> <i class="fas fa-map-marker-alt"></i> Bryce Canyon National Park,USA</div>/.tours-three__location -->
                                <h3 class="tours-three__title"><a href="tour-details.html">Cafe</a></h3><!-- /.tours-three__title -->
                                <div class="tours-three__price">Kunjungi berbagai macam Cafe terdekat dari lokasi</div> <!--/.tours-three__price -->
                                <!-- <ul class="tours-three__meta list-unstyled">
                                    <li>
                                        <div class="tours-three__meta__star">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <span>(254)</span>
                                        </div>
                                    </li>
                                    <li>
                                        <a href="tour-details.html"> <i class="far fa-clock"></i> 5 Days</a>
                                    </li>
                                </ul> -->
                                <!-- /.tours-three__meta -->
                            </div><!-- /.tours-three__content -->
                        </div><!-- /.tours-three -->
                    </div><!-- /.col-xl-4 col-md-6 -->
                    <div class="col-xl-4 col-md-6">
                        <div class="tours-three__card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                            <div class="tours-three__image">
                                <img src="assets/images/arsip/young-man-wearing-ao-dai-costume.jpg" alt="image">
                                <a href="tour-details.html" class="tours-three__image__link"><span class="sr-only">travhub</span></a>
                                <div class="tours-three__btns">
                                    <a href="tour-details.html"><i class="icon-heart-1"></i></a>
                                    <a href="#" class="tours-three__popup card__popup"
                                        data-gallery-options='{
                                            "items": [
                                                {
                                                    "src": "assets/images/tours/tours-3-3.jpg"
                                                },
                                                {
                                                    "src": "assets/images/tours/tours-3-3.jpg"
                                                },
                                                {
                                                    "src": "assets/images/tours/tours-3-1.jpg"
                                                }
                                            ],
                                            "gallery": {
                                                "enabled": true
                                            },
                                            "type": "image"
                                        }'>
                                        <i class="flaticon-camera-1"></i>
                                    </a>
                                    <a class="video-popup" href="https://www.youtube.com/watch?v=G49_MdP0klg"><i class="flaticon-video"></i></a>
                                </div>
                            </div><!-- /.tours-three__image -->
                            <div class="tours-three__content">
                                <!-- <div class="tours-three__feature">Featured</div> -->
                                <!-- <div class="tours-three__location"> <i class="fas fa-map-marker-alt"></i> Bryce Canyon National Park,USA</div>/.tours-three__location -->
                                <h3 class="tours-three__title"><a href="tour-details.html">Tempat Wisata</a></h3><!-- /.tours-three__title -->
                                <div class="tours-three__price">Liburan semakin lengkap dengan keluarga sambil mengunjungi tempat wisata</div> <!--/.tours-three__price -->
                                <!-- <ul class="tours-three__meta list-unstyled">
                                    <li>
                                        <div class="tours-three__meta__star">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <span>(254)</span>
                                        </div>
                                    </li>
                                    <li>
                                        <a href="tour-details.html"> <i class="far fa-clock"></i> 5 Days</a>
                                    </li>
                                </ul> -->
                                <!-- /.tours-three__meta -->
                            </div><!-- /.tours-three__content -->
                        </div><!-- /.tours-three -->
                    </div><!-- /.col-xl-4 col-md-6 -->
                    <div class="col-12">
                        <div class="tours-three__btn">
                            <a href="tour.html" class="travhub-btn"><span>Lihat lebih banyak</span></a>
                        </div><!-- /.tours-three__btn -->
                    </div><!-- /.col-12 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
            <div class="tours-three__shape" style="background-image: url(assets/images/shapes/bg-shape-feature.png);"></div><!-- /.tours-three__shape -->
        </section><!-- /.tours-three -->

        <section class="gallery-three">
            <div class="container">
                <div class="sec-title text-center">
                    <div class="sec-title__tagline bw-split-in-right">Galeri</div>
                    <h3 class="sec-title__title bw-split-in-left">Foto terbaru yang kami upload</h3>
                    <p class="sec-title__text bw-split-in-up-fast"> abadikan momen terbaik dengan keluarga dan sahabat <br> kalian dengan foto dan post ke sosial media</p>
                </div>
                <div class="row gutter-y-30 gutter-x-24">
                    <div class="col-xl-3 col-md-6">
                        <div class="gallery-three__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="100ms">
                            <div class="gallery-three__item__image">
                                <img src="assets/images/gallery/gallery-3-1.jpg" alt="image">
                            </div><!-- /.gallery-three__item__image -->
                            <div class="gallery-three__item__content">
                                <h4 class="gallery-three__item__title">New York, USA</h4><!-- /.gallery-three__item__title -->
                                <p class="gallery-three__item__text">Discover the Bali with our special tours </p><!-- /.gallery-three__item__text -->
                            </div><!-- /.gallery-three__item__content -->
                            <div class="gallery-three__item__link">
                                <a href="assets/images/gallery/gallery-3-1.jpg" class="img-popup">
                                    <i class="icon-camera--1"></i>
                                </a>
                            </div>
                        </div><!-- /.gallery-three__item -->
                    </div><!-- /.col-xl-3 col-md-6 -->
                    <div class="col-xl-3 col-md-6">
                        <div class="gallery-three__item gallery-three__item-two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                            <div class="gallery-three__item__image">
                                <img src="assets/images/gallery/gallery-3-2.jpg" alt="image">
                            </div><!-- /.gallery-three__item__image -->
                            <div class="gallery-three__item__link">
                                <a href="assets/images/gallery/gallery-3-2.jpg" class="img-popup">
                                    <i class="icon-camera--1"></i>
                                </a>
                            </div>
                        </div><!-- /.gallery-three__item -->
                        <div class="gallery-three__item gallery-three__item-two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                            <div class="gallery-three__item__image">
                                <img src="assets/images/gallery/gallery-3-3.jpg" alt="image">
                            </div><!-- /.gallery-three__item__image -->
                            <div class="gallery-three__item__link">
                                <a href="assets/images/gallery/gallery-3-3.jpg" class="img-popup">
                                    <i class="icon-camera--1"></i>
                                </a>
                            </div>
                        </div><!-- /.gallery-three__item -->
                    </div><!-- /.col-xl-3 col-md-6 -->
                    <div class="col-xl-3 col-md-6">
                        <div class="gallery-three__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="500ms">
                            <div class="gallery-three__item__image">
                                <img src="assets/images/gallery/gallery-3-4.jpg" alt="image">
                            </div><!-- /.gallery-three__item__image -->
                            <div class="gallery-three__item__content">
                                <h4 class="gallery-three__item__title">New York, USA</h4><!-- /.gallery-three__item__title -->
                                <p class="gallery-three__item__text">Discover the Bali with our special tours </p><!-- /.gallery-three__item__text -->
                            </div><!-- /.gallery-three__item__content -->
                            <div class="gallery-three__item__link">
                                <a href="assets/images/gallery/gallery-3-4.jpg" class="img-popup">
                                    <i class="icon-camera--1"></i>
                                </a>
                            </div>
                        </div><!-- /.gallery-three__item -->
                    </div><!-- /.col-xl-3 col-md-6 -->
                    <div class="col-xl-3 col-md-6">
                        <div class="gallery-three__item gallery-three__item-two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="700ms">
                            <div class="gallery-three__item__image">
                                <img src="assets/images/gallery/gallery-3-5.jpg" alt="image">
                            </div><!-- /.gallery-three__item__image -->
                            <div class="gallery-three__item__link">
                                <a href="assets/images/gallery/gallery-3-5.jpg" class="img-popup">
                                    <i class="icon-camera--1"></i>
                                </a>
                            </div>
                        </div><!-- /.gallery-three__item -->
                        <div class="gallery-three__item gallery-three__item-two wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="700ms">
                            <div class="gallery-three__item__image">
                                <img src="assets/images/gallery/gallery-3-6.jpg" alt="image">
                            </div><!-- /.gallery-three__item__image -->
                            <div class="gallery-three__item__link">
                                <a href="assets/images/gallery/gallery-3-6.jpg" class="img-popup">
                                    <i class="icon-camera--1"></i>
                                </a>
                            </div>
                        </div><!-- /.gallery-three__item -->
                    </div><!-- /.col-xl-3 col-md-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.gallery-three -->

        <section class="best-feature">
            <div class="container">
                <div class="row gutter-y-30">
                    <div class="col-xl-6">
                        <div class="best-feature__image">
                            <div class="best-feature__image__item">
                                <img src="assets/images/resources/about-bg.png" alt="image">
                            </div><!-- /.best-feature__item -->
                            <div class="best-feature__image__item-two">
                                <img src="assets/images/resources/feature-3-1.png" alt="image">
                            </div><!-- /.best-feature__image__item-two -->
                            <div class="best-feature__image__item-three">
                                <img src="assets/images/shapes/cloud-2-2.png" alt="image">
                            </div><!-- /.best-feature__image__item-two -->
                            <div class="best-feature__image__item-four">
                                <img src="assets/images/shapes/cloud2.png" alt="image">
                            </div><!-- /.best-feature__image__item-two -->
                        </div><!-- /.best-feature__image -->
                        <div class="best-feature__video">
                            <a class="video-popup" href="https://www.youtube.com/watch?v=G49_MdP0klg">
                                <i class="fas fa-play"></i>
                                <i class="ripple"></i>
                            </a>
                        </div><!-- /.best-feature__video -->
                    </div><!-- /.col-xl-6 -->
                    <div class="col-xl-6">
                        <div class="best-feature__content">
                            <div class="sec-title">
                                <div class="sec-title__tagline bw-split-in-right">Terbaik</div>
                                <h3 class="sec-title__title bw-split-in-left">Tempat terbaik untuk liburan bersama</h3>
                            </div>
                            <ul class="best-feature__list list-unstyled">
                                <li class="best-feature__list__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                    <div class="best-feature__list__icon">
                                        <i class="icon-pin-2"></i>
                                    </div><!-- /.best-feature__list__icon -->
                                    <div class="best-feature__list__content">
                                        <h5 class="best-feature__list__title">lokasi Strategis</h5><!-- /.best-feature__list__title -->
                                        <p class="best-feature__list__text">Tempat yang strategis memudahkan anda menuju lokasi terdekat</p><!-- /.best-feature__list__text -->
                                    </div><!-- /.best-feature__list__content -->
                                </li><!-- /.best-feature__list__item -->
                                <li class="best-feature__list__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                    <div class="best-feature__list__icon">
                                        <i class="icon-money"></i>
                                    </div><!-- /.best-feature__list__icon -->
                                    <div class="best-feature__list__content">
                                        <h5 class="best-feature__list__title">Harga Terjangkau</h5><!-- /.best-feature__list__title -->
                                        <p class="best-feature__list__text">Dengan harga yang terjangkau, sudah dapat fasilitas yang sangat cukup</p><!-- /.best-feature__list__text -->
                                    </div><!-- /.best-feature__list__content -->
                                </li><!-- /.best-feature__list__item -->
                                <li class="best-feature__list__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                                    <div class="best-feature__list__icon">
                                        <i class="icon-entertainment"></i>
                                    </div><!-- /.best-feature__list__icon -->
                                    <div class="best-feature__list__content">
                                        <h5 class="best-feature__list__title">Failitas Lengkap</h5><!-- /.best-feature__list__title -->
                                        <p class="best-feature__list__text">Fasilitas yang lengkap membuat anda bisa memaksimalkan liburan bersama keluarga dan teman</p><!-- /.best-feature__list__text -->
                                    </div><!-- /.best-feature__list__content -->
                                </li><!-- /.best-feature__list__item -->
                            </ul><!-- /.best-feature__list -->
                        </div><!-- /.best-feature__left -->
                    </div><!-- /.col-xl-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.best-feature -->

        <div class="client-carousel-three">
            <div class="container">
                <h5 class="client-carousel-three__title wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">Trusted by 300K+ organizations worldwide</h5>
                <div class="client-carousel-three__carousel travhub-owl__carousel travhub-owl__carousel--basic-nav owl-carousel wow fadeInUp" data-wow-delay="00ms" 
                    data-owl-options='{
                        "items": 6,
                        "margin": 20,
                        "smartSpeed": 500,
                        "loop":true,
                        "autoplay": true,
                        "nav":false,
                        "dots":false,
                        "responsive":{
                            "0":{
                                "items": 2,
                                "margin": 12
                            },
                            "500":{
                                "items": 1,
                                "margin": 24
                            },
                            "576":{
                                "items": 2,
                                "margin": 24
                            },
                            "768":{
                                "items": 3,
                                "margin": 24
                            },
                            "992":{
                                "items": 3,
                                "margin": 24
                            },
                            "1200":{
                                "items": 5,
                                "margin": 24
                            },
                            "1400":{
                                "items": 6,
                                "margin": 24
                            }
                        }
                    }'>
                    <div class="item">
                        <div class="client-carousel-three__item">
                            <img src="assets/images/resources/client-3-1.png" alt="image">
                        </div>
                    </div>
                    <div class="item">
                        <div class="client-carousel-three__item">
                            <img src="assets/images/resources/client-3-2.png" alt="image">
                        </div>
                    </div>
                    <div class="item">
                        <div class="client-carousel-three__item">
                            <img src="assets/images/resources/client-3-3.png" alt="image">
                        </div>
                    </div>
                    <div class="item">
                        <div class="client-carousel-three__item">
                            <img src="assets/images/resources/client-3-4.png" alt="image">
                        </div>
                    </div>
                    <div class="item">
                        <div class="client-carousel-three__item">
                            <img src="assets/images/resources/client-3-5.png" alt="image">
                        </div>
                    </div>
                    <div class="item">
                        <div class="client-carousel-three__item">
                            <img src="assets/images/resources/client-3-6.png" alt="image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.client-carousel-three -->

        <section class="team-three">
            <div class="container">
                <div class="sec-title text-center">
                    <div class="sec-title__tagline bw-split-in-right">Tim Kami</div>
                    <h3 class="sec-title__title bw-split-in-left">Temukan kami di sosial media</h3>
                    <p class="sec-title__text bw-split-in-up-fast"> Tim kami memiliki kompeten yang bergerak <br> di bidang nya masing masing</p>
                </div>
                <div class="row gutter-x-24 gutter-y-30 justify-content-center" style="display:flex; flex-wrap:wrap; gap:60px 60px;">
                    <div class="col-xl-3 col-md-6">
                        <div class="team-three__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                            <div class="team-three__item__image">
                                <img src="assets/images/team/team-3-1.jpg" alt="image">
                            </div><!-- /.team-three__item__image -->
                            <div class="team-three__item__content">
                                <div class="team-three__item__content__front-side">
                                    <h4 class="team-three__item__content__title">Arjuna Arrasyid</h4><!-- /.team-three__item__content__title -->
                                    <span class="team-three__item__content__dec">Fullstack Developer</span>
                                </div><!-- /.team-three__item__content__front-side -->
                                <div class="team-three__item__content__social">
                                    <a href="https://facebook.com"><i class="fab fa-facebook-f" aria-hidden="true"></i><span class="sr-only">Facebook</span></a>
                                    <a href="https://twitter.com"><i class="fab fa-twitter" aria-hidden="true"></i><span class="sr-only">Twitter</span></a>
                                    <a href="https://linkedin.com"><i class="fab fa-linkedin-in" aria-hidden="true"></i><span class="sr-only">Linkedin</span></a>
                                    <a href="https://instagram.com"><i class="fab fa-instagram" aria-hidden="true"></i><span class="sr-only">Instagram</span></a>
                                </div><!-- /.team-three__item__content__ -->
                            </div><!-- /.team-three__item__content -->
                        </div><!-- /.team-three__item__item -->
                    </div><!-- /.col-xl-3 col-md-6 -->
                    <div class="col-xl-3 col-md-6">
                        <div class="team-three__item wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="500ms">
                            <div class="team-three__item__image">
                                <img src="assets/images/team/team-3-2.jpg" alt="image">
                            </div><!-- /.team-three__item__image -->
                            <div class="team-three__item__content">
                                <div class="team-three__item__content__front-side">
                                    <h4 class="team-three__item__content__title">Zikri Ramadhan</h4><!-- /.team-three__item__content__title -->
                                    <span class="team-three__item__content__dec">Tourist Guide</span>
                                </div><!-- /.team-three__item__content__front-side -->
                                <div class="team-three__item__content__social">
                                    <a href="https://facebook.com"><i class="fab fa-facebook-f" aria-hidden="true"></i><span class="sr-only">Facebook</span></a>
                                    <a href="https://twitter.com"><i class="fab fa-twitter" aria-hidden="true"></i><span class="sr-only">Twitter</span></a>
                                    <a href="https://linkedin.com"><i class="fab fa-linkedin-in" aria-hidden="true"></i><span class="sr-only">Linkedin</span></a>
                                    <a href="https://instagram.com"><i class="fab fa-instagram" aria-hidden="true"></i><span class="sr-only">Instagram</span></a>
                                </div><!-- /.team-three__item__content__ -->
                            </div><!-- /.team-three__item__content -->
                        </div><!-- /.team-three__item__item -->
                    </div><!-- /.col-xl-3 col-md-6 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </section><!-- /.team-three__item -->

        <!-- <section class="testimonials-three">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-xl-5">
                        <div class="testimonials-three__thumb wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="300ms">
                            <div class="testimonials-three__thumb__item__box">
                                <div class="testimonials-three__thumb__item">
                                    <img src="assets/images/resources/testimonials-3-1.jpg" alt="image">
                                </div>
                            </div>
                            <div class="testimonials-three__thumb__box">
                                <div class="testimonials-three__thumb__icon">
                                    <i class="icon-feedback-1"></i>
                                </div>
                                <div class="testimonials-three__thumb__content">
                                    <h5 class="testimonials-three__thumb__title">Reviews4.9</h5>
                                    <div class="testimonials-three__thumb__star">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <p class="testimonials-three__thumb__text">Total 2,145</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7">
                        <div class="testimonials-three__carousel-box">
                            <div class="testimonials-three__carousel travhub-slick__carousel" 
                                data-slick-options='{
                                    "slidesToShow": 1,
                                    "slidesToScroll": 1,
                                    "asNavFor": ".testimonials-three__carousel-thumb",
                                    "autoplay": true,
                                    "autoplaySpeed": 7000,
                                    "dots": false,
                                    "centerPadding": 0,
                                    "arrows": false
                                }'>
                                <div class="item">
                                    <div class="testimonials-three__item">
                                        <div class="testimonials-three__icon">
                                            <i class="flaticon-left-quote"></i>
                                        </div>
                                        <p class="testimonials-three__text">Travehub work helped us save a significant percentage of our tour plan we are happy with all experiences & all services. we want to go with you next time. so we are happy with trouhub</p>
                                        <div class="testimonials-three__author">
                                            <h5 class="testimonials-three__author__name">Tomas Widdin</h5>
                                            <span class="testimonials-three__author__dec">Developer</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="testimonials-three__item">
                                        <div class="testimonials-three__icon">
                                            <i class="flaticon-left-quote"></i>
                                        </div>
                                        <p class="testimonials-three__text">Travehub work helped us save a significant percentage of our tour plan we are happy with all experiences & all services. we want to go with you next time. so we are happy with trouhub</p>
                                        <div class="testimonials-three__author">
                                            <h5 class="testimonials-three__author__name">Tomas Widdin</h5>
                                            <span class="testimonials-three__author__dec">Developer</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="testimonials-three__item">
                                        <div class="testimonials-three__icon">
                                            <i class="flaticon-left-quote"></i>
                                        </div>
                                        <p class="testimonials-three__text">Travehub work helped us save a significant percentage of our tour plan we are happy with all experiences & all services. we want to go with you next time. so we are happy with trouhub</p>
                                        <div class="testimonials-three__author">
                                            <h5 class="testimonials-three__author__name">Tomas Widdin</h5>
                                            <span class="testimonials-three__author__dec">Developer</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="testimonials-three__item">
                                        <div class="testimonials-three__icon">
                                            <i class="flaticon-left-quote"></i>
                                        </div>
                                        <p class="testimonials-three__text">Travehub work helped us save a significant percentage of our tour plan we are happy with all experiences & all services. we want to go with you next time. so we are happy with trouhub</p>
                                        <div class="testimonials-three__author">
                                            <h5 class="testimonials-three__author__name">Tomas Widdin</h5>
                                            <span class="testimonials-three__author__dec">Developer</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="testimonials-three__carousel-thumb travhub-slick__carousel" 
                                data-slick-options='{
                                    "slidesToShow": 3,
                                    "slidesToScroll": 1,
                                    "autoplay": true,
                                    "centerMode": true,
                                    "autoplaySpeed": 7000,
                                    "asNavFor": ".testimonials-three__carousel",
                                    "focusOnSelect": true,
                                    "dots": false,
                                    "centerPadding": 0,
                                    "arrows": false
                                }'>
                                <div class="item">
                                    <div class="testimonials-three__meta-thumb">
                                        <img src="assets/images/resources/testi-3-1.png" alt="travhub image">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="testimonials-three__meta-thumb">
                                        <img src="assets/images/resources/testi-3-2.png" alt="travhub image">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="testimonials-three__meta-thumb">
                                        <img src="assets/images/resources/testi-3-3.png" alt="travhub image">
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="testimonials-three__meta-thumb">
                                        <img src="assets/images/resources/testi-3-4.png" alt="travhub image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="testimonials-three__shape" style="background-image: url(assets/images/shapes/bg-shape-feature.png);"></div>
            <div class="testimonials-three__shape-two">
                <img src="assets/images/shapes/perasut-map.png" alt="travhub">
            </div>
        </section> -->


        <!-- <section class="blog-three">
            <div class="container">
                <div class="sec-title text-center">
                    <div class="sec-title__tagline bw-split-in-right">Blog Post</div>
                    <h3 class="sec-title__title bw-split-in-left">Latest Blog Post</h3>
                    <p class="sec-title__text bw-split-in-up-fast"> content of a page when looking at layout the point<br> of using lorem the is Ipsum less</p>
                </div>
                <div class="blog-three__carousel travhub-owl__carousel travhub-owl__carousel--basic-nav owl-carousel" 
                    data-owl-options='{
                        "loop": false,
                        "items": 1,
                        "nav": false,
                        "navText": ["<span class=\"icon-right-arrow\"></span>","<span class=\"icon-right-arrow\"></span>"],
                        "dots": true,
                        "margin": 24,
                        "responsive": {
                            "0": {
                                "items": 1
                            },
                            "768": {
                                "items": 2
                            },
                            "992": {
                                "items": 3
                            }
                        }
                    }'>
                    <div class="item">
                        <div class="blog-three__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay="300ms">
                            <div class="blog-three__item__thumb">
                                <img src="assets/images/blog/blog-3-1.jpg" alt="travhub">
                                <a href="blog-details-right.html" class="blog-three__item__thumb__link"><span class="sr-only">travhub</span></a>
                            </div>
                            <div class="blog-three__item__content">
                                <ul class="blog-three__item__meta list-unstyled">
                                    <li>
                                        <div class="blog-three__item__author">
                                            <div class="blog-three__item__author__img">
                                                <img src="assets/images/resources/author-blog-3-1.png" alt="image">
                                            </div>
                                            <a href="blog-details-right.html" class="blog-three__item__author__name">Guy Hawkins</a>
                                        </div>
                                    </li>
                                    <li><a href="blog-details-right.html" class="blog-three__item__author__date">24dec, 2024</a></li>
                                </ul>
                                <h3 class="blog-three__item__title"><a href="blog-details-right.html">Living sustainability: A day in the life atrealar....</a></h3>
                                <div class="blog-three__item__btn">
                                    <a href="blog-details-right.html" class="blog-three__item__btn__link">Read more</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="blog-three__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay="500ms">
                            <div class="blog-three__item__thumb">
                                <img src="assets/images/blog/blog-3-2.jpg" alt="travhub">
                                <a href="blog-details-right.html" class="blog-three__item__thumb__link"><span class="sr-only">travhub</span></a>
                            </div>
                            <div class="blog-three__item__content">
                                <ul class="blog-three__item__meta list-unstyled">
                                    <li>
                                        <div class="blog-three__item__author">
                                            <div class="blog-three__item__author__img">
                                                <img src="assets/images/resources/author-blog-3-1.png" alt="image">
                                            </div>
                                            <a href="blog-details-right.html" class="blog-three__item__author__name">Guy Hawkins</a>
                                        </div>
                                    </li>
                                    <li><a href="blog-details-right.html" class="blog-three__item__author__date">24dec, 2024</a></li>
                                </ul>
                                <h3 class="blog-three__item__title"><a href="blog-details-right.html">Living sustainability: A day in the life atrealar....</a></h3>
                                <div class="blog-three__item__btn">
                                    <a href="blog-details-right.html" class="blog-three__item__btn__link">Read more</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="blog-three__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay="700ms">
                            <div class="blog-three__item__thumb">
                                <img src="assets/images/blog/blog-3-3.jpg" alt="travhub">
                                <a href="blog-details-right.html" class="blog-three__item__thumb__link"><span class="sr-only">travhub</span></a>
                            </div>
                            <div class="blog-three__item__content">
                                <ul class="blog-three__item__meta list-unstyled">
                                    <li>
                                        <div class="blog-three__item__author">
                                            <div class="blog-three__item__author__img">
                                                <img src="assets/images/resources/author-blog-3-1.png" alt="image">
                                            </div>
                                            <a href="blog-details-right.html" class="blog-three__item__author__name">Guy Hawkins</a>
                                        </div>
                                    </li>
                                    <li><a href="blog-details-right.html" class="blog-three__item__author__date">24dec, 2024</a></li>
                                </ul>
                                <h3 class="blog-three__item__title"><a href="blog-details-right.html">Living sustainability: A day in the life atrealar....</a></h3>
                                <div class="blog-three__item__btn">
                                    <a href="blog-details-right.html" class="blog-three__item__btn__link">Read more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- /.blog-three -->
    <a href="#" class="scroll-to-top">
        <svg class="scroll-to-top__circle" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </a>
@endsection
