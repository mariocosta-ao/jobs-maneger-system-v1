@extends('layouts.merge.site')
@section('titulo', 'Login')
@section('content')
<link href="/site/assets/css/style.css" rel="stylesheet">
<link href="/site/assets/css/login.css" rel="stylesheet">
<!-- ======= Introdução ======= -->
<section id="hero" class="d-flex justify-content-center align-items-center ">
  <div class="container d-none d-md-block position-relative" data-aos="zoom-in" data-aos-delay="100">
    <h1>Iniciar sessão</h1>
    <ul class="list-items align-items-center justify-content-center ">
      <li class="active list-item"><a href="{{ route('site.home') }}">Início</a></li>
      <li class="active list-item"><i class="bi bi-chevron-right"></i></li>
      <li class="active list-item"> Iniciar sessão</li>
    </ul>
  </div>
</section><!-- Fim da introdução -->

<main id="main">

  <!-- ======= Contact Section ======= -->
  <section id="contact" class="contact">
    <div class="container">

      <div class="section-header">
        <h2>Iniciar Sessão</h2>
        <p>_____________________</p>
      </div>

    </div>

    <div class="container">

      <div class="row gy-5 gx-lg-5">

        <div class="col-lg-5">

          <div class="info">
            <h3>Nossos Dados</h3>
            <p></p>

            <div class="info-item d-flex">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h4>Localização:</h4>
                <p>Bairro Vila Flor, Cazenga, Luanda</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h4>Email:</h4>
                <p>marcelinajoao192@gmail.com</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex">
              <i class="bi bi-phone flex-shrink-0"></i>
              <div>
                <h4>Telefone:</h4>
                <p>+244 924 426 440</p>
              </div>
            </div><!-- End Info Item -->

          </div>

        </div>

        <div class="col-lg-7">

            @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <!-- Validation Errors -->
                    <x-auth-validation-errors class="mb-4" :errors="$errors" />
                </ul>
            </div>
        @endif

            <form method="POST" action="{{ route('login') }}" class="email-form" >
                @csrf
              <div class="form-group" class="php-email-form">
                  <label>Username</label>
                <input
                 class="form-control" type="text" name="username" :value="old('username')" required id="username" placeholder="Digite seu nome de usuário" required>
              </div>

              <div class="form-group mt-3 mt-md-0">
                <label>Senha</label>
                <input type="password" class="form-control" name="password" id="senha" placeholder="Palavra-passe" required                                   autocomplete="current-password">
              </div>

              <div class="col-md-12 text-center mt-3 mb-3 ">
                <button  type="submit"  class="btn btn-primary"><i class="bi bi-box-arrow-in-right"></i> Entrar</button>
              </div>

              <p class="text-center">Já tem uma Conta? <a href="{{ route('site.cadastrar') }}">Criar</a></p>
          </form>
        </div><!-- End Contact Form -->

      </div>

    </div>
  </section><!-- End Contact Section -->

</main><!-- Fim do main -->
@endsection
