@extends ('user.layouts.app')    

@section('content')
<style>
.tours-one__item__content {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.tours-one__item__title {
  font-size: 32px;
}

.tours-one__item__bottom {
  display: flex;
  justify-content: space-between; /* harga di kiri, tombol di kanan */
  align-items: center;
}

.tours-one__item__price {
  font-family: var(--travhub-heading-font);
  font-weight: 600;
  font-size: 24px; /* bisa sesuaikan */
  color: var(--travhub-white);
}

.travhub-btn {
  padding: 10px 14px;
  font-size: 14px;
}

</style>
    <section class="page-header">
        <div class="page-header__bg"></div><!-- /.page-header__bg -->
        <div class="page-header__shape-one"></div><!-- /.page-header__shape-one -->
        <div class="page-header__shape-two"></div><!-- /.page-header__shape-two -->
        <div class="container">
            <h2 class="page-header__title bw-split-in-right">Pilihan</h2>
            <ul class="travhub-breadcrumb list-unstyled">
                <li><a href="index.html">Home</a></li>
                <li>Pilihan</li>
            </ul><!-- /.thm-breadcrumb list-unstyled -->
        </div><!-- /.container -->
    </section><!-- /.page-header -->

	<section class="tours-one">
		<div class="container">
			<div class="row gutter-x-24 gutter-y-24">
				<div class="col-xl-4 col-md-6">
					<div class="tours-one__item">
						<img src="assets/images/tours/tours-1-1.jpg" alt="travhub"><!-- /.tours-one__image -->
                        <div class="tours-one__item__offer">15 Person</div><!-- /.tours-one__item__offer -->
						<div class="tours-one__item__content">
                            <h3 class="tours-one__item__title">Edelweiss</h3>
                            
                            <div class="tours-one__item__bottom">
                                <div class="tours-one__item__price">Rp 1.500.000</div>
                                <a href="{{ route('index') }}" class="travhub-btn"><span>Selengkapnya</span></a>
                            </div>
                        </div>
					</div><!-- /.tours-one__item -->
				</div><!-- /.col-xl-4 col-md-6 -->
				<div class="col-xl-4 col-md-6">
					<div class="tours-one__item">
						<img src="assets/images/tours/tours-1-2.jpg" alt="travhub"><!-- /.tours-one__image -->
                        <div class="tours-one__item__offer">20 Person</div><!-- /.tours-one__item__offer -->
						<div class="tours-one__item__content">
                            <h3 class="tours-one__item__title">Florist</h3>
                            
                            <div class="tours-one__item__bottom">
                                <div class="tours-one__item__price">Rp 1.700.000</div>
                                <a href="{{ route('index') }}" class="travhub-btn"><span>Selengkapnya</span></a>
                            </div>
                        </div>
					</div><!-- /.tours-one__item -->
				</div><!-- /.col-xl-4 col-md-6 -->
				<div class="col-xl-4 col-md-6">
					<div class="tours-one__item">
						<img src="assets/images/tours/tours-1-3.jpg" alt="travhub"><!-- /.tours-one__image -->
                        <div class="tours-one__item__offer">20 Person</div><!-- /.tours-one__item__offer -->
						<div class="tours-one__item__content">
                            <h3 class="tours-one__item__title">Montana</h3>
                            
                            <div class="tours-one__item__bottom">
                                <div class="tours-one__item__price">Rp 2.300.000</div>
                                <a href="{{ route('index') }}" class="travhub-btn"><span>Selengkapnya</span></a>
                            </div>
                        </div>
					</div><!-- /.tours-one__item -->
				</div><!-- /.col-xl-4 col-md-6 -->
				<div class="col-xl-4 col-md-6">
					<div class="tours-one__item">
						<img src="assets/images/tours/tours-1-4.jpg" alt="travhub"><!-- /.tours-one__image -->
                        <div class="tours-one__item__offer">20 Person</div><!-- /.tours-one__item__offer -->
						<div class="tours-one__item__content">
                            <h3 class="tours-one__item__title">Bishop</h3>
                            
                            <div class="tours-one__item__bottom">
                                <div class="tours-one__item__price">Rp 1.800.000</div>
                                <a href="{{ route('index') }}" class="travhub-btn"><span>Selengkapnya</span></a>
                            </div>
                        </div>
					</div><!-- /.tours-one__item -->
				</div><!-- /.col-xl-4 col-md-6 -->
				<div class="col-xl-4 col-md-6">
					<div class="tours-one__item">
						<img src="assets/images/tours/tours-1-5.jpg" alt="travhub"><!-- /.tours-one__image -->
                        <div class="tours-one__item__offer">20 Person</div><!-- /.tours-one__item__offer -->
						<div class="tours-one__item__content">
                            <h3 class="tours-one__item__title">Citian</h3>
                            
                            <div class="tours-one__item__bottom">
                                <div class="tours-one__item__price">Rp 2.300.000</div>
                                <a href="{{ route('index') }}" class="travhub-btn"><span>Selengkapnya</span></a>
                            </div>
                        </div>
					</div><!-- /.tours-one__item -->
				</div><!-- /.col-xl-4 col-md-6 -->
				<div class="col-xl-4 col-md-6">
					<div class="tours-one__item">
						<img src="assets/images/tours/tours-1-6.jpg" alt="travhub"><!-- /.tours-one__image -->
						<div class="tours-one__item__offer">20 Person</div><!-- /.tours-one__item__offer -->
						<div class="tours-one__item__content">
                            <h3 class="tours-one__item__title">Pontaint</h3>
                            
                            <div class="tours-one__item__bottom">
                                <div class="tours-one__item__price">Rp 2.300.000</div>
                                <a href="{{ route('index') }}" class="travhub-btn"><span>Selengkapnya</span></a>
                            </div>
                        </div>
					</div><!-- /.tours-one__item -->
				</div><!-- /.col-xl-4 col-md-6 -->
				<div class="col-xl-4 col-md-6">
					<div class="tours-one__item">
						<img src="assets/images/tours/tours-1-7.jpg" alt="travhub"><!-- /.tours-one__image -->
                        <div class="tours-one__item__offer">20 Person</div><!-- /.tours-one__item__offer -->
						<div class="tours-one__item__content">
                            <h3 class="tours-one__item__title">Backyard</h3>
                            
                            <div class="tours-one__item__bottom">
                                <div class="tours-one__item__price">Rp 2.300.000</div>
                                <a href="{{ route('index') }}" class="travhub-btn"><span>Selengkapnya</span></a>
                            </div>
                        </div>
					</div><!-- /.tours-one__item -->
				</div><!-- /.col-xl-4 col-md-6 -->
				<div class="col-xl-4 col-md-6">
					<div class="tours-one__item">
						<img src="assets/images/tours/tours-1-8.jpg" alt="travhub"><!-- /.tours-one__image -->
                        <div class="tours-one__item__offer">20 Person</div><!-- /.tours-one__item__offer -->
						<div class="tours-one__item__content">
                            <h3 class="tours-one__item__title">Shiper</h3>
                            
                            <div class="tours-one__item__bottom">
                                <div class="tours-one__item__price">Rp 2.300.000</div>
                                <a href="{{ route('index') }}" class="travhub-btn"><span>Selengkapnya</span></a>
                            </div>
                        </div>
					</div><!-- /.tours-one__item -->
				</div><!-- /.col-xl-4 col-md-6 -->
				<div class="col-xl-4 col-md-6">
					<div class="tours-one__item">
						<img src="assets/images/tours/tours-1-9.jpg" alt="travhub"><!-- /.tours-one__image -->
						<div class="tours-one__item__offer">20 Person</div><!-- /.tours-one__item__offer -->
						<div class="tours-one__item__content">
                            <h3 class="tours-one__item__title">Skylight</h3>
                            
                            <div class="tours-one__item__bottom">
                                <div class="tours-one__item__price">Rp 2.300.000</div>
                                <a href="{{ route('index') }}" class="travhub-btn"><span>Selengkapnya</span></a>
                            </div>
                        </div>
					</div><!-- /.tours-one__item -->
				</div><!-- /.col-xl-4 col-md-6 -->
			</div><!-- /.row -->
            <!-- <div class="tours-one__btn">
                <a href="tour.html" class="travhub-btn">
                    <span>Load More Tours</span>
                </a>
            </div> -->
		</div><!-- /.container -->
	</section><!-- tours-one -->

	<div class="client-carousel-one">
		<div class="client-carousel-one__shape" style="background-image: url(assets/images/shapes/client-bg-1.png);"></div>
		<div class="container">
			<h5 class="client-carousel-one__title wow fadeInUp" data-wow-delay="100ms">Trusted by 300K+ organizations worldwide</h5><!-- /.client-carousel-one__title -->
			<div class="client-carousel-one__carousel travhub-owl__carousel travhub-owl__carousel--basic-nav owl-carousel wow fadeInUp" data-wow-delay="200ms" 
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
							"margin": 24
						},
						"575":{
							"items": 3,
							"margin": 24
						},
						"992":{
							"items": 4,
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
					<div class="client-carousel-one__item">
						<img src="assets/images/resources/client-2-1.png" alt="image">
					</div><!-- /.client-carousel-one__item -->
				</div><!-- /.item -->
				<div class="item">
					<div class="client-carousel-one__item">
						<img src="assets/images/resources/client-2-2.png" alt="image">
					</div><!-- /.client-carousel-one__item -->
				</div><!-- /.item -->
				<div class="item">
					<div class="client-carousel-one__item">
						<img src="assets/images/resources/client-2-3.png" alt="image">
					</div><!-- /.client-carousel-one__item -->
				</div><!-- /.item -->
				<div class="item">
					<div class="client-carousel-one__item">
						<img src="assets/images/resources/client-2-4.png" alt="image">
					</div><!-- /.client-carousel-one__item -->
				</div><!-- /.item -->
				<div class="item">
					<div class="client-carousel-one__item">
						<img src="assets/images/resources/client-2-5.png" alt="image">
					</div><!-- /.client-carousel-one__item -->
				</div><!-- /.item -->
				<div class="item">
					<div class="client-carousel-one__item">
						<img src="assets/images/resources/client-2-6.png" alt="image">
					</div><!-- /.client-carousel-one__item -->
				</div><!-- /.item -->
			</div><!-- /.client-carousel-one__carousel -->
		</div><!-- /.container -->
	</div><!-- /.client-carousel-one -->
    <a href="#" class="scroll-to-top">
        <svg class="scroll-to-top__circle" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </a>
@endsection