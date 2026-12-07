@extends('layouts.merge.site')
@section('titulo', 'Sobre')
@section('content')

<!-- Template Main CSS File -->
<link href="/site/assets/css/style.css" rel="stylesheet">
<link href="/site/assets/css/sobre.css" rel="stylesheet">
<link href="/site/assets/css/variables-sobre.css" rel="stylesheet">
<!-- ======= Introdução ======= -->
<section id="hero" class="d-flex justify-content-center align-items-center">
  <div class="container position-relative d-none d-md-block" data-aos="zoom-in" data-aos-delay="100">
    <h1 >Sobre</h1>
    <ul class="list-items align-items-center justify-content-center">
      <li class="active list-item"><a href="{{ route('site.home') }}">Início</a></li>
      <li class="active list-item"><i class="bi bi-chevron-right"></i></li>
      <li class="active list-item">Sobre</li>
    </ul>
  </div>
</section><!-- Fim da introdução -->

<main id="main">

<!-- ======= Inicio Do Corpo ======= -->
<section id="features" class="features">
    <div class="container" data-aos="fade-up">

      <header class="section-header">
        <h2>Sobre</h2>
        <p>_____________________</p>
      </header>

      <ul class="nav nav-tabs row gy-4 d-flex">

        <li class="nav-item col-12 col-md-6 col-lg-4">
          <a class="nav-link active show" data-bs-toggle="tab" data-bs-target="#tab-1">
            <i class="bi bi-binoculars color-cyan"></i>
            <h4>Objectivo</h4>
          </a>
        </li><!-- End Tab 1 Nav -->

        <li class="nav-item col-12 col-md-6 col-lg-4">
          <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-2">
            <i class="bi bi-eye color-indigo"></i>
            <h4>Visão</h4>
          </a>
        </li><!-- End Tab 2 Nav -->

        <li class="nav-item col-12 col-md-6 col-lg-4">
          <a class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-3">
            <i class="bi bi-bullseye color-teal"></i>
            <h4>Missão</h4>
          </a>
        </li><!-- End Tab 3 Nav -->

      </ul>

      <div class="tab-content">

        <div class="tab-pane active show" id="tab-1">
          <div class="row gy-4">
            <div class="col-lg-7 order-2 order-lg-1" data-aos="fade-up" data-aos-delay="100">
              <h3>Objectivo</h3>
              <p class="fst-italic">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
                magna aliqua.
              </p>
              <ul>
                <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat.</li>
                <li><i class="bi bi-check-circle-fill"></i> Duis aute irure dolor in reprehenderit in voluptate velit.</li>
                <li><i class="bi bi-check-circle-fill"></i> Duis aute irure dolor in reprehenderit in voluptate velit.</li>
                <li><i class="bi bi-check-circle-fill"></i> Duis aute irure dolor in reprehenderit in voluptate velit.</li>
              </ul>
            </div>
            <div class="col-lg-5 order-1 order-lg-2 text-center" data-aos="fade-up" data-aos-delay="200">
              <img src="site/assets/img/sobre-1.jpg" alt="" class="img-fluid">
            </div>
          </div>
        </div><!-- End Tab Content 1 -->

        <div class="tab-pane" id="tab-2">
          <div class="row gy-4">
            <div class="col-lg-7 order-2 order-lg-1">
              <h3>Visão</h3>
              <p class="fst-italic">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
                magna aliqua.
              </p>
              <ul>
                <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat.</li>
                <li><i class="bi bi-check-circle-fill"></i> Duis aute irure dolor in reprehenderit in voluptate velit.</li>
                <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat.</li>
                <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat.</li>
              </ul>
            </div>
            <div class="col-lg-5 order-1 order-lg-2 text-center">
              <img src="site/assets/img/bbbb.jpg" alt="" class="img-fluid">
            </div>
          </div>
        </div><!-- End Tab Content 2 -->

        <div class="tab-pane" id="tab-3">
          <div class="row gy-4">
            <div class="col-lg-7 order-2 order-lg-1">
              <h3>Missão</h3>
              <p class="fst-italic">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
                magna aliqua.
              </p>
              <ul>
                <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat.</li>
                <li><i class="bi bi-check-circle-fill"></i> Duis aute irure dolor in reprehenderit in voluptate velit.</li>
                <li><i class="bi bi-check-circle-fill"></i> Duis aute irure dolor in reprehenderit in voluptate velit.</li>
                <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat.</li>
              </ul>
            </div>
            <div class="col-lg-5 order-1 order-lg-2 text-center">
              <img src="site/assets/img/magnet-me-LDcC7aCWVlo-unsplash.jpg" alt="" class="img-fluid">
            </div>
          </div>
        </div><!-- End Tab Content 3 -->

        <div class="tab-pane" id="tab-4">
          <div class="row gy-4">
            <div class="col-lg-7 order-2 order-lg-1">
              <h3>Nostrum</h3>
              <p class="fst-italic">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
                magna aliqua.
              </p>
              <ul>
                <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat.</li>
                <li><i class="bi bi-check-circle-fill"></i> Duis aute irure dolor in reprehenderit in voluptate velit.</li>
                <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat.</li>
                <li><i class="bi bi-check-circle-fill"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat.</li>
              </ul>
            </div>
            <div class="col-lg-5 order-1 order-lg-2 text-center">
              <img src="/site/site/assets/img/thought-catalog-Nv-vx3kUR2A-unsplash.jpg" alt="" class="img-fluid">
            </div>
          </div>
        </div><!-- End Tab Content 4 -->

      </div>

    </div>
  </section><!-- Fim Do Corpo-->

</main><!-- Fim do main -->
@endsection
