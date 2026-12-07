<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Sistema Para Procura e Oferta de Emprego - Editar Perfil</title>
  <meta content="" name="description">

  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/logotipo.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/editar_perfil.css" rel="stylesheet">

</head>

<body>

  <!-- ======= Início do cabeçalho ======= -->
  <header id="header" class="header fixed-top">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <a href="index_log.php" class="logo d-flex align-items-center">
        <img src="assets/img/logotipo.png" alt="">
        <span>SPOE</span>
      </a>

      <nav id="navbar" class="navbar">
        <ul>
          <li class="dropdown"><a href="perfil.php" class="active"><span>Perfil</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a class="nav-link scrollto" href="editar_perfil_partic.php">Editar</a></li>
            </ul>  
          </li>
          <li><a class="nav-link scrollto" href="minhas_vagas.php">Minhas Vagas</a></li>
          <li><a class="nav-link scrollto " href="vagas_log.php">Vagas</a></li>
          <li><a class="nav-link scrollto" href="sobre_log.php">Sobre</a></li>
          <li><a class="btn btn-danger btn-sm" href=""><i class=""></i> Sair</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- Fim do Cabeçalho -->

    </div>
  </header><!-- Fim do Cabeçalho -->


  <!-- ======= Introdução ======= -->
  <section id="hero" class="d-flex justify-content-center align-items-center">
    <div class="container position-relative" data-aos="zoom-in" data-aos-delay="100">
      <h1 class="d-none d-md-block">Editar Perfil</h1>
      <ul class="list-items align-items-center justify-content-center">
        <li class="active list-item"><a href="index_log.php">Início</a></li>
        <li class="active list-item"><i class="bi bi-chevron-right"></i></li>
        <li class="active list-item"><a href="perfil.php">Perfil</a></li>
        <li class="active list-item"><i class="bi bi-chevron-right"></i></li>
        <li class="active list-item"> Editar Perfil</li>
      </ul>
    </div>
  </section><!-- Fim da introdução -->

  <main id="main">

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container">

        <div class="section-header">
          <h2>Edite seu Perfil!</h2>
          <p>_____________________</p>
        </div>

      </div>

      <div class="container">

        <div class="row gy-5 gx-lg-5">

          <div class="col-lg-5">

            <div class="info">
              <h3>Teus Dados</h3>
              <p>
                <img src="assets/img/bbbb.jpg" alt="" width="350px">
              </p>

              <div class="info-item d-flex">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h4>Localização:</h4>
                  <p>Bairro Vila Flor, Cazenga, Luanda</p>
                </div>
              </div><!-- End Info Item -->

            </div>

          </div>

                <div class="col-lg-7" id="dado_pessoal">
                  <form action="" method="post" role="form" class="php-email-form">

                    <p class="text-center italic">Dados Pessoais</p>

                    <div class="form-group">
                      <input type="text" name="name" class="form-control" id="name" placeholder="Nome completo" required>
                    </div>

                    <div class="form-group mt-2 mt-md-0">
                      <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
                    </div>

                    <div class="form-group mt-2 mt-md-0">
                      <input type="text" class="form-control" name="usuario" id="usuario" placeholder="Nome do usuário" required>
                    </div>

                    <div class="row">

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                        <input type="number" class="form-control" name="name"  id="BI" placeholder="BI" required>
                      </div>

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                        <input type="text" class="form-control" name="name" id="d_nasc" placeholder="Data De Nascimento" required>
                      </div>

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                         <input type="text" class="form-control" name="name" id="provincia" placeholder="Província" required>
                      </div>

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                        <input type="text" class="form-control" name="name" id="municipio" placeholder="Município" required>
                      </div>

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                        <input type="number" class="form-control" name="name" id="contato" placeholder="Contacto" required>
                      </div>

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                        <input type="text" class="form-control" name="name" id="area" placeholder="Área" required>
                      </div>

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                        <input type="text" class="form-control" name="name" id="n_pai" placeholder="Nome Do Pai" required>
                      </div>

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                        <input type="text" class="form-control" name="name" id="n_mae" placeholder="Nome Da Mãe" required>
                      </div>

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                          <input type="password" class="form-control" name="senha"  id="senha" placeholder="Palavra-passe" required>
                      </div>

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                        <input type="password" class="form-control" name="senha" id="senha" placeholder="Confimar palavra-passe" required>
                      </div>

                    </div>
                  </form>
                </div>

                <div class="container">

                  <div class="row gy-5 gx-lg-5">

                  <div class="col-lg-5">

                  <div class="info">

                  <div class="info-item d-flex">
                    <i class="bi bi-envelope flex-shrink-0"></i>
                    <div>
                      <h4>Outros:</h4>
                      <p>carlaclara192@gmail.com</p>
                    </div>
                  </div><!-- End Info Item -->

                </div>

                </div>

                <div class="col-lg-7" id="hab_literarias">
                  <form action="" method="post" role="form" class="php-email-form">

                    <p class="text-center italic">Habilitações Literárias</p>

                    <div class="form-group mt-2 mt-md-0">
                      <textarea class="form-control" name="mensagem" rows="1" placeholder="Habilitações Literárias" maxlength="100" type="text" required></textarea>
                    </div>

                    <div class="row">

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                        <input type="text" class="form-control" name="name"  id="grau_academico" placeholder="Grau Académico" required>
                      </div>

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                        <input type="text" class="form-control" name="name" id="ano_de_conclusao" placeholder="Ano De Conclusão" required>
                      </div>

                    </div>

                  </form>
                </div>

                <div class="col-lg-5">

                  <div class="info-item d-flex">
                    <i class="bi bi-phone flex-shrink-0"></i>
                    <div>
                      <h4>Telefone:</h4>
                      <p>+244 924 426 440</p>
                      <p>+244 935 315 318</p>
                    </div>
                  </div><!-- End Info Item -->

                </div>

                <div class="col-lg-7" id="Exper_profissinal">
                  <form action="" method="post" role="form" class="php-email-form">

                    <p class="text-center italic">Experiência Profissional</p>

                    <div class="row">

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                        <input type="text" class="form-control" name="data"  id="data" placeholder="Data" required>
                      </div>

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                      <input type="text" class="form-control" name="local" id="local" placeholder="Local" required>
                      </div>

                      <div class="form-group mt-2 mt-md-0">
                        <textarea class="form-control" name="mensagem" rows="1" placeholder="Detalhes" maxlength="100" type="text" required></textarea>
                      </div>

                    </div>

                  </form>
                </div>

                <div class="col-lg-5">

                  <div class="info-item d-flex">
                    <i class="bi bi-envelope flex-shrink-0"></i>
                    <div>
                      <h4>Email:</h4>
                      <p>marcelinajoao192@gmail.com</p>
                      <p>jurema.sousa@gmail.com</p>
                    </div>
                  </div><!-- End Info Item -->

                  <div class="info-item d-flex">
                    <i class="bi bi-envelope flex-shrink-0"></i>
                    <div>
                      <h4>Email:</h4>
                      <p>marcelinajoao192@gmail.com</p>
                      <p>jurema.sousa@gmail.com</p>
                    </div>
                  </div><!-- End Info Item -->

                </div>

                <div class="col-lg-7" id="Formacao_profissinal">
                  <form action="" method="post" role="form" class="php-email-form">

                    <p class="text-center negrite">Formação Profissional</p>

                    <div class="row">

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                       <input type="text" class="form-control" name="local" id="local" placeholder="Local" required>
                      </div>

                      <div class="col-md-6 form-group mt-2 mt-md-0">
                        <input type="text" class="form-control" name="data" id="local" placeholder="Data" required>
                      </div>

                      <div class="form-group mt-2 mt-md-0">
                        <textarea class="form-control" name="mensagem" rows="1" placeholder="Cursos" maxlength="100" type="text" required></textarea>
                      </div>

                    </div>

                    <div class="row">
                      <div class="col-md-6 text-center mt-2 mb-3">
                        <button type="submit" class="w-100"><i class="bi bi-save me-2"></i>Salvar alterações </button>
                      </div>

                      <div class="col-md-6 text-center mt-2 mb-3">
                        <button type="submit" class="w-100"><i class="bi bi-exclude me-2"></i>Excluir dados </button>
                      </div>
                    </div>

                    <p class="text-center">Já tem uma conta? <a href="login.php">Fazer Login</a></p>
                  </form>
                </div>  <!-- End Contact Form -->


        </div>

      </div>
    </section><!-- End Contact Section -->

  </main><!-- Fim do main -->

  <!-- ======= Início do Rodapé ======= -->
  <footer id="footer" class="footer">

    <div class="footer-top">
      <div class="container">
        <div class="row gy-5">
          <div class="col-lg-5 col-md-12 footer-info">
            <a href="index.html" class="logo d-flex align-items-center">
              <img src="assets/img/logotipo.png" alt="">
              <span>SPOE</span>
            </a>
            <p> <strong>Sistema Para Procura e Oferta de Empregos</strong><br>
              criado com objectivo de facilitar as pessoas <br>
              que procuram emprego.
            </p>
            <div class="social-links mt-3"> 
              <div class="d-inline-flex" data-aos="fade-up" data-aos-delay="100">
                <a href="#" class="facebook"><i class="bi bi-twitter"></i></a>
              </div>
              <div class="d-inline-flex" data-aos="fade-up" data-aos-delay="200">
                <a href="#" class="twitter"><i class="bi bi-facebook"></i></a>
              </div>
              <div class="d-inline-flex" data-aos="fade-up" data-aos-delay="300">
                <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
              </div>
              <div class="d-inline-flex" data-aos="fade-up" data-aos-delay="400">
                <a href="#" class="linkedin"><i class="bi bi-github"></i></a>
              </div>
            </div>
          </div>

          <div class="col-lg-2 col-6 footer-links">
            <h4>Nossos Serviços</h4>
            <ul>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Cadastrar empresas</a></li>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Publicitar empresas</a></li>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Disponibilizar vagas</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-6 footer-links">
            <h4>Relacionados</h4>
            <ul>
              <li><i class="bi bi-chevron-right"></i> <a href="#">JobAtris</a></li>
              <li><i class="bi bi-chevron-right"></i> <a href="#">Itel Vagas</a></li>
              <li><i class="bi bi-chevron-right"></i> <a href="#">AngoEmpregos</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
            <h4>Contactos</h4>
            <p>
              Bairro Vila Flor <br>
              Cazenga, Luanda<br>
              Angola <br><br>
              <strong>Telefone:</strong> +244 924 246 440<br>
              <strong>Email:</strong> carlaclara192@gmail.com<br>
            </p>

          </div>

        </div>
      </div>
    </div>

    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong><span>Sistema para Procura e Oferta de Empregos</span></strong>.
        Todos os direitos reservados
      </div>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/flexstart-bootstrap-startup-template/ -->
        Desenvolvido por <a href="https://www.facebook.com/">Jurelma de Sousa</a>
                      & <a href="https://www.facebook.com/">Marcelina joão</a>
      </div>
    </div>
  </footer><!-- Fim do Rodapé -->
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center" data-aos="fade-up" data-aos-delay="300">
    <i class="bi bi-arrow-up-short"></i>
  </a>
 
  <!-- Vendor JS Files -->
  <script src="assets/vendor/purecounter/purecounter.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>