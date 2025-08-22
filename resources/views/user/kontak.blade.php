@extends('user.layouts.app')

@section('content')
    <section class="page-header">
        <div class="page-header__bg"></div><!-- /.page-header__bg -->
        <div class="page-header__shape-one"></div><!-- /.page-header__shape-one -->
        <div class="page-header__shape-two"></div><!-- /.page-header__shape-two -->
        <div class="container">
            <h2 class="page-header__title bw-split-in-right">Kontak Kami</h2>
            <ul class="travhub-breadcrumb list-unstyled">
                <li><a href="index.html">Home</a></li>
                <li>Kontak</li>
            </ul><!-- /.thm-breadcrumb list-unstyled -->
        </div><!-- /.container -->
    </section><!-- /.page-header -->

	<section class="contact-info">
		<div class="container">
			<ul class="contact-info__list">
				<li class="contact-info__item">
					<div class="contact-info__icon"><i class="icon-pin-2"></i></div>
					<h5 class="contact-info__title">Tempat Kami</h5>
					<p class="contact-info__text">Kp. Citeko Panjang, Kec. Cisarua,<br> Kab. Bogor</p>
				</li><!-- item -->
				<li class="contact-info__item">
					<div class="contact-info__icon"><i class="icon-phone"></i></div>
					<h5 class="contact-info__title">Nomor HP</h5>
					<p class="contact-info__text"><a href="wa.me/+6281212142716">0812-1214-2716 ( Redirect WA )</a><br><a href="wa.me/+6285711369504">0857-1136-9504 ( Redirect WA )</a></p>
				</li><!-- item -->
				<li class="contact-info__item">
					<div class="contact-info__icon"><i class="icon-cursor"></i></div>
					<h5 class="contact-info__title">Alamat Email</h5>
					<p class="contact-info__text"><a href="mailto:arjunaarasyid49@gmail.com">arjunaarasyid49@gmail.com</a><br><a href="mailto:mzikriramadhan@gmail.com">mzikriramadhan@gmail.com</a></p>
				</li><!-- item -->
				<li class="contact-info__item">
					<div class="contact-info__icon"><i class="icon-help"></i></div>
					<h5 class="contact-info__title">Layanan Kami</h5>
					<p class="contact-info__text">24/7 Kapanpun Tim kami <br>siap membantu.</p>
				</li><!-- item -->
			</ul>
		</div>
	</section>

	<section class="contact-page">
		<div class="contact-page__shape-one" style="background-image: url(assets/images/shapes/contact-page-shape-1.png);"></div>
		<div class="container">
			<div class="row d-flex align-items-center">
				<div class="col-lg-6 wow fadeInUp" data-wow-delay="100ms">
					<div class="contact-page__image__image">
						<div class="contact-page__image__image__item">
							<img src="assets/images/resources/login-bg.jpg" alt="image">
						</div><!-- /.contact-page__image__item -->
						<div class="contact-page__image__image__item-two">
							<img src="assets/images/resources/login-man-two.png" alt="image">
						</div><!-- /.contact-page__image__image__item-two -->
						<div class="contact-page__image__image__item-three">
							<img src="assets/images/resources/cloud-3-1.png" alt="image">
						</div><!-- /.contact-page__image__image__item-two -->
						<div class="contact-page__image__image__item-four">
							<img src="assets/images/shapes/login-cloud.png" alt="image">
						</div><!-- /.contact-page__image__image__item-two -->
					</div><!-- /.contact-page__image -->
				</div>
				<div class="col-lg-6 wow fadeInRight" data-wow-delay="200ms">
					<div class="sec-title text-left">
						<div class="sec-title__tagline bw-split-in-right">Kontak Kami<img src="assets/images/shapes/sec-title-shape.png" alt="Travhub"></div>
						<h3 class="sec-title__title bw-split-in-left">Lebih Dekat dengan Kami</h3>
					</div>
					<form class="contact-page__form contact-form-validated form-one" action="inc/sendemail.php">
						<div class="form-one__group">
							<div class="form-one__control">
								<label for="name">Nama</label>
								<input id="name" type="text" name="name" placeholder="Masukan Nama Anda">
							</div><!-- /.form-one__control -->
							<div class="form-one__control">
								<label for="email">Email</label>
								<input id="email" type="email" name="email" placeholder="Masukan Email Anda">
							</div><!-- /.form-one__control -->
							<div class="form-one__control form-one__control--full">
								<label for="message">Pesan</label>
								<textarea id="message" name="message" placeholder="Masukan Pesan Anda kepada Kami"></textarea>
							</div><!-- /.form-one__control -->
							<div class="form-one__control form-one__control--full">
								<button type="submit" class="travhub-btn">
									<span>Send Messages</span>
								</button>
							</div><!-- /.form-one__control -->
						</div><!-- /.form-one__group -->
					</form>
					<div class="result"></div>
				</div>
			</div>
		</div><!-- /.container -->
    </section><!-- /.contact-page -->

    <section class="contact-map">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.5942091423453!2d106.93151617581029!3d-6.69707529329844!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69b63f9fdc0355%3A0xab461bd43980b479!2sWisma%20Bu%20Kris!5e0!3m2!1sid!2sid!4v1755865401752!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    <a href="#" class="scroll-to-top">
        <svg class="scroll-to-top__circle" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </a>
@endsection