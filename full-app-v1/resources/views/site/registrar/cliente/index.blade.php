@extends('layouts.merge.site')
@section('titulo', 'Oficial')
@section('content')
<!-- Template Main CSS File -->
<link href="/site/assets/css/style.css" rel="stylesheet">
<link href="/site/assets/css/criar-conta.css" rel="stylesheet">
<!-- ======= Introdução ======= -->
<section id="hero" class="d-flex justify-content-center align-items-center">
  <div class="container d-none d-md-block position-relative" data-aos="zoom-in" data-aos-delay="100">
    <h1>Criar conta</h1>
    <ul class="list-items align-items-center justify-content-center">
      <li class="active list-item"><a href="{{ route('site.home') }}">Início</a></li>
      <li class="active list-item"><i class="bi bi-chevron-right"></i></li>
      <li class="active list-item"> Criar conta</li>
    </ul>
  </div>
</section><!-- Fim da introdução -->

<main id="main">

  <!-- ======= Contact Section ======= -->
  <section id="contact" class="contact">
    <div class="container">

      <div class="section-header">
        <h2>Crie a sua conta</h2>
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
          <form action="{{ route('admin.registrar.store') }}" method="post" role="form" class="email-form">
              @csrf
              @if ($errors->any())
              <div class="alert alert-danger">
                  <ul>
                      @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                      @endforeach
                  </ul>
              </div>
              @endif
              <div class="form-group">
                <label>Nome Completo</label>
                <input type="text" name="name"
                value="{{ isset($user->name) ? $user->name : old('name') }}" class="form-control" id="name" placeholder="Nome completo" required>
              </div>

              <div class="form-group">
                <label>Nome de Usuário</label>
                <input type="text" name="username"
                value="{{ isset($user->username) ? $user->username : old('username') }}" class="form-control" id="name" placeholder="Digite seu nome de Usuário" required>
              </div>
              <div class="form-group mt-2 mt-md-0">
                <label>Email</label>
                <input type="email" class="form-control" name="email"
                value="{{ isset($user->email) ? $user->email : old('email') }}" id="email" placeholder="Endereço email" required>
              </div>
              <div class="form-group mt-2 mt-md-0">
                  <label>Tipo de Usuário</label>
                <select name="level" id="level" class="form-control" required>

                    <option value="Administrador">Empresa</option>
                    <option value="cliente">Usuário-Normal</option>

            </select>
              </div>


              <div class="row">

              <div class="col-md-6 form-group mt-2 mt-md-0">
                  <label>Password</label>
                <input type="password" class="form-control" name="password"
                autocomplete="new-password"  id="senha" placeholder="Palavra-passe" required>
              </div>

              <div class="col-md-6 form-group mt-2 mt-md-0">
                <label>Confirmar Password</label>
                <input type="password" class="form-control"  name="password_confirmation"
                placeholder="Confirmar Password" id="senha" placeholder="Confimar palavra-passe" required>
              </div>
            </div>
              <div class="col-md-12 text-center mt-2 mb-3">
                <button type="submit"  class="btn btn-primary"><i class="bi bi-send"></i> Enviar</button>
              </div>
              <p class="text-center">Já tem uma conta? <a href="{{ route('site.login') }}">Fazer Login</a></p>
          </form>
        </div><!-- End Contact Form -->

      </div>

    </div>
  </section><!-- End Contact Section -->

</main><!-- Fim do main -->
@endsection
