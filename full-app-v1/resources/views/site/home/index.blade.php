@extends('layouts.merge.site')
@section('titulo', 'Oficial')
@section('content')

    <!-- ======= Introdução ======= -->
    <section id="hero" class="hero d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 d-flex flex-column justify-content-center">
                    <h1 data-aos="fade-down">Oferecemos soluções modernas afim de lhe ajudar a encontrar emprego</h1>
                    <h2 data-aos="fade-up" data-aos-delay="400">Navegue e encontre a melhor vaga para si</h2>
                    <div data-aos="fade-up" data-aos-delay="600">
                        <div class="text-center text-lg-start">
                            <a href="#about"
                                class="btn-get-started scrollto d-inline-flex align-items-center justify-content-center align-self-center">
                                <span>Vamos lá</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 hero-img" data-aos="zoom-in" data-aos-delay="200">
                    <img src="/site/assets/img/hero.png" class="img-fluid" alt="">
                </div>
            </div>
        </div>
    </section><!-- Fim da introdução -->

    <main id="main">

        <!-- ======= SOBRE ======= -->
        <section id="about" class="about">
            <div class="container" data-aos="fade-up">
                <div class="row gx-0">

                    <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-delay="200">
                        <div class="content">
                            <h3>Nosso Objectivo</h3>
                            <h2>Facilitar aos cidadãos o concurso público das vagas disponíveis em varárias empresass ao
                                mesmo tempo</h2>
                            <p> Disponibilizar vagas de emprego aos cidadãos, de forma digital, possibilitando às empresas
                                fazerem seus cadastramentos e divulgarem suas vagas de empredo.</p>
                            <div class="text-center text-lg-start">
                                <a href="{{ route('site.sobre') }}"
                                    class="btn-read-more d-inline-flex align-items-center justify-content-center align-self-center">
                                    <span>Ler mais</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
                        <img src="/site/assets/img/sobre-1.jpg" class="img-fluid" alt="">
                    </div>

                </div>
            </div>

        </section><!-- Fim do SOBRE -->

        <!-- ======= MISSÃO ======= -->
        <section id="values" class="values">

            <div class="container" data-aos="fade-up">

                <header class="section-header">
                    <h2>Nossa Missão</h2>
                    <p>_____________________</p>
                </header>

                <div class="row">

                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="box">
                            <img src="/site/assets/img/missao-1.png" class="img-fluid" alt="">
                            <h3>Ajudar as pessoas</h3>
                            <p>Ajudar pessoas desempregadas a conseguir um vaga de maneira simples.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 mt-4 mt-lg-0" data-aos="fade-up" data-aos-delay="400">
                        <div class="box">
                            <img src="/site/assets/img/missao-2.png" class="img-fluid" alt="">
                            <h3>Autamatizar os processos</h3>
                            <p>Automatizar o processo de concorrência dos candidatos às vagas disponíveis.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 mt-4 mt-lg-0" data-aos="fade-up" data-aos-delay="600">
                        <div class="box">
                            <img src="/site/assets/img/missao-3.png" class="img-fluid" alt="">
                            <h3>Economizar Tempo</h3>
                            <p>Com os processos automatizados a gestão é produtiva.</p>
                        </div>
                    </div>

                </div>

            </div>

        </section><!-- Fim MISSÃO -->

        <!-- ======= FUNCIONALIDADES DO SISTEMA ======= -->
        <section id="features" class="features">
            <div class="container" data-aos="fade-up">
                <!-- Fncionalidaes do Sistema-->
                <header class="section-header">
                    <h2>Funcionalidades do sistema</h2>
                    <p>Com este sistema é possível</p>
                </header>
                <div class="row">
                    <div class="col-lg-6">
                        <img src="/site/assets/img/features.png" class="img-fluid" alt="">
                    </div>

                    <div class="col-lg-6 mt-5 mt-lg-0 d-flex">
                        <div class="row align-self-center gy-4">

                            <div class="col-md-6" data-aos="zoom-in" data-aos-delay="200">
                                <div class="feature-box d-flex align-items-center">
                                    <i class="bi bi-person-plus"></i>
                                    <h3>Criar conta</h3>
                                </div>
                            </div>

                            <div class="col-md-6" data-aos="zoom-out" data-aos-delay="300">
                                <div class="feature-box d-flex align-items-center">
                                    <i class="bi bi-tools"></i>
                                    <h3>Gerenciar conta</h3>
                                </div>
                            </div>

                            <div class="col-md-6" data-aos="zoom-out" data-aos-delay="300">
                                <div class="feature-box d-flex align-items-center">
                                    <i class="bi bi-send-plus"></i>
                                    <h3>Disponiblizar vagas</h3>
                                </div>
                            </div>

                            <div class="col-md-6" data-aos="zoom-in" data-aos-delay="200">
                                <div class="feature-box d-flex align-items-center">
                                    <i class="bi bi-person-square"></i>
                                    <h3>Cadastrar-se à vagas</h3>
                                </div>
                            </div>

                            <div class="col-md-6" data-aos="zoom-out" data-aos-delay="600">
                                <div class="feature-box d-flex align-items-center">
                                    <i class="bi bi-eye"></i>
                                    <h3>Consultar vagas</h3>
                                </div>
                            </div>

                            <div class="col-md-6" data-aos="zoom-out" data-aos-delay="700">
                                <div class="feature-box d-flex align-items-center">
                                    <i class="bi bi-x-circle"></i>
                                    <h3>Cancelar inscrição</h3>
                                </div>
                            </div>

                        </div>
                    </div>
                </div> <!-- Fim das Funcionalidaes do Sistema -->



            </div>

        </section><!-- Fim da Secção das FUNCIONALIDADES DO SISTEMA -->

        <!-- ======= DADOS DO SISTEMA (Contador) ======= -->
        <section id="counts" class="counts">
            <div class="container" data-aos="fade-up">
                <div class="row gy-4">

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="count-box">
                            <i class="bi bi-people"></i>
                            <div>
                                <span data-purecounter-start="0" data-purecounter-end="{{ $UsuarioCadastrada }}"
                                    data-purecounter-duration="1" class="purecounter"></span>
                                <p>Pessoas Inscritas</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="count-box">
                            <i class="bi bi-building" style="color: #ee6c20;"></i>
                            <div>
                                <span data-purecounter-start="0" data-purecounter-end="{{ $empresaCadastrada }}"
                                    data-purecounter-duration="1" class="purecounter"></span>
                                <p>Empresas Cadastradas </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="count-box">
                            <i class="bi bi-door-open" style="color: #15be56;"></i>
                            <div>
                                <span data-purecounter-start="0" data-purecounter-end="{{ $vagas }}"
                                    data-purecounter-duration="1" class="purecounter"></span>
                                <p>Vagas Diponíveis</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section><!-- Fim dos Dados do Site -->

        <!-- ======= EMPRESAS CADASTRADAS ======= -->
        <section id="vagas" class="testimonials">
            <div class="container" data-aos="fade-up">

                <header class="section-header">
                    <h2>Empresas Cadastradas</h2>
                    <p>_____________________</p>
                </header>

                <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="200">
                    <div class="swiper-wrapper">
                        @foreach ($empresas as $item)
                            <div class="swiper-slide">
                                <div class="testimonial-item">
                                    <div class="card-icon">
                                        <a href="#"><i class="bi bi-info-circle-fill"></i></a>
                                    </div>
                                    <div class="profile">
                                        <img src="/storage/{{ $item->imagem }}" class="testimonial-img" alt="">
                                        <h3>{{ $item->nomeEmpresa }}</h3>
                                        <h4></h4>
                                    </div>
                                    <div class="text-lg-center text-md-center text-sm-center">
                                        <p><strong>Email: </strong>{{ $item->email }}<br>
                                            <strong>Telefone: </strong>{{ $item->telefone }}
                                        </p>
                                    </div>
                                </div>
                            </div><!-- End testimonial item -->
                        @endforeach







                    </div>

                    <div class="swiper-pagination"></div>

                </div>


            </div>
        </section><!-- Fim das EMPRESAS CADASTRADAS -->

        <!-- ======= CONTACTOS ======= -->
        <section id="contact" class="contact">
            <div class="container" data-aos="fade-up">
                <header class="section-header">
                    <h2>Contactos</h2>
                    <p>_____________________</p>
                </header>

                <div class="row gy-4">

                    <div class="col-lg-6">

                        <div class="row gy-4">

                            <div class="col-md-6" data-aos="fade-right" data-aos-delay="600">
                                <div class="info-box">
                                    <i class="bi bi-geo-alt"></i>
                                    <h3>Endereço</h3>
                                    <p>Bairro Vila Flor<br>Cazenga, Luanda</p>
                                </div>
                            </div>
                            <div class="col-md-6" data-aos="fade-left" data-aos-delay="200">
                                <div class="info-box">
                                    <i class="bi bi-telephone"></i>
                                    <h3>Telefone</h3>
                                    <p>+244 935 318 354<br>+244 924 426 440</p>
                                </div>
                            </div>
                            <div class="col-md-6" data-aos="fade-right" data-aos-delay="600">
                                <div class="info-box">
                                    <i class="bi bi-envelope"></i>
                                    <h3>Email</h3>
                                    <p>jurelma.@gmail.com<br>marcelinajoao@gmail.com</p>
                                </div>
                            </div>
                            <div class="col-md-6" data-aos="fade-left" data-aos-delay="200">
                                <div class="info-box">
                                    <i class="bi bi-whatsapp"></i>
                                    <h3>Whatsapp</h3>
                                    <p>+244 935 318 354<br>+244 924 426 440</p>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-6">
                            <div class="row gy-4">
                                <img src="site/assets/img/beautiful.jpg" alt="" class="img-fluid">
                            </div>
                    </div>

                </div>

            </div>

        </section><!-- Fim dos Contactos -->

    </main><!-- Fim do main -->

    </main>
@endsection
