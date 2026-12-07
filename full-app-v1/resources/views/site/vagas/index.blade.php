@extends('layouts.merge.site')
@section('titulo', 'Oficial')
@section('content')
<!-- Template Main CSS File -->
  <link href="/site/assets/css/style.css" rel="stylesheet">
  <link href="/site/assets/css/vagas.css" rel="stylesheet">
  <link href="/site/assets/css/variables-vagas.css" rel="stylesheet">
  <link href="/site/assets/js/main.js" rel="stylesheet" >
<!-- ======= Introdução ======= -->
<section id="hero" class="d-flex justify-content-center align-items-center">

  <div class="container">
    <div class="row">
      <div class="col-lg-6 d-none d-md-block" data-aos="zoom-in" data-aos-delay="200">
      <h1 class="">Vagas</h1>
      <ul class="list-items align-items-center justify-content-center">
        <li class="active list-item"><a href="{{ route('site.home') }}">Início</a></li>
        <li class="active list-item"><i class="bi bi-chevron-right"></i></li>
        <li class="active list-item"> Vagas</li>
      </ul>
      </div>
      <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-in" data-aos-delay="200">
        <img src="/site/assets/img/hero-img.png" class="img-fluid animated" alt="">
      </div>
    </div>
  </div>

</section><!-- Fim introdução -->

<main id="main">
      <!-- ======= Nossas Vagas ======= -->
      <section id="services" class="services">
    <div class="container" data-aos="fade-up">

      <div class="section-header">
        <p>Vagas Disponíveis</p>
      </div><div class="row gy-5">
      @foreach ($vagas as $item )


<div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
    <div class="service-item">
      <div class="img">
        <img src="/storage/{{ $item->imagemEmprego }}" class="img-fluid" alt="">
      </div>
      <div class="details position-relative">
          <h3>{{ $item->tituloEmprego }}</h3>
        </a>
        <div class="text-start mb-3">
        <p>
          <i class="bi bi-bank me-2"></i><strong> Empresa: </strong>{{ $item->nomeEmresa }}<br>
          <i class="bi bi-envelope me-2"></i><strong> Email: </strong>{{ $item->emailEmprego }}<br>
          <i class="bi bi-telephone me-2"></i><strong> Telefone: </strong>{{$item->telefoneEmprego}}<br>
          <i class="bi bi-card-text me-2"></i><strong> Vagas disponíveis: </strong>{{ $item->tempoVaga }}<br>
          <i class="bi bi-clock me-2"></i><strong> Disponível até: </strong>{{ $item->dataVaga }}<br>
        </p>
        </div>
        <a class="btn btn-success my-3" href="{{ route('admin.buscar.detalhes',$item->id) }}">Inscrever-se</a>
      </div>
    </div>
  </div><!-- End Service Item -->


@endforeach


<div class="row gy-5">
  </section><!-- Fim nossas vagas -->



</main><!-- Fim do main -->


@endsection
