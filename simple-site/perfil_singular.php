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
  <link href="assets/css/perfil.css" rel="stylesheet">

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
          <li><a class="nav-link scrollto" href="#">Perfil</a></li>
          <li><a class="nav-link scrollto" href="minhas_vagas.php">Minhas Vagas</a></li>
          <li><a class="nav-link scrollto " href="vagas_log.php">Vagas</a></li>
          <li><a class="nav-link scrollto" href="sobre_log.php">Sobre</a></li>
          <li><a class="getstarted scrollto" href=""><i class=" me-2 bi bi-box-arrow-in-left"></i> Sair</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- Fim do Cabeçalho -->

    </div>
  </header><!-- Fim do Cabeçalho -->


  <!-- ======= Introdução ======= -->
  <section id="hero" class="d-flex justify-content-center align-items-center">
    <div class="container position-relative d-none d-md-block" data-aos="zoom-in" data-aos-delay="100">
      <h1>Editar Perfil</h1>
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
          <h2>Edite o seu perfil</h2>
          <p>_____________________</p>
        </div>
      </div>

      <div class="container">
        <div class="row gy-5 gx-lg-5">

          <div class="col-lg-5 img-fluid d-none d-md-block">                              
           <img src="./assets/img/editar.jpg" alt="">
          </div>

        <div class="col-lg-7" id="dados_empresa">
          <form action="" method="post" role="form" class="php-email-form">

            <h3 class="text-center">Os seus dados</h3>
            <div class="form-group">
              <input type="text" class="form-control" name="name" id="name" placeholder="Nome completo" required>
            </div>

            <div class="form-group mt-2 mt-md-0">
              <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
            </div>

            <div class="row">
              <div class="col-md-6 form-group mt-2 mt-md-0">
                <input type="text" class="form-control" name="name" id="bi" placeholder="BI nº" required>
              </div>

              <div class="col-md-6 form-group mt-2 mt-md-0">
                <input type="text" class="form-control" name="name" id="data_nascimento" placeholder="Data de nascimento" required>
              </div>

              <div class="col-md-6 col-sm-10 form-group mt-2 mt-md-0">
                  <select class="form-control py-2" id="provincia" required>
									<option value="provincia" selected disabled>Selecione a província...</option>
									<option value="bengo">Bengo</option>
									<option value="benguela">Benguela</option>
									<option value="bie">Bié</option>
									<option value="cabinda">Cabinda</option>
									<option value="cuando-cubango">Cuando Cubango</option>
									<option value="cunene">Cunene</option>
									<option value="huambo">Huambo</option>
									<option value="huila">Huíla</option>
									<option value="kuanza-norte">Kuanza Norte</option>
									<option value="kuanza-sul">Kuanza Sul</option>
									<option value="luanda">Luanda</option>
									<option value="lunda-norte">Lunda Norte</option>
									<option value="lunda-sul">Lunda Sul</option>
									<option value="malanje">Malanje</option>
									<option value="moxico">Moxico</option>
									<option value="namibe">Namibe</option>
									<option value="uige">Uíge</option>
									<option value="zaire">Zaire</option>
								</select>
              </div>

              <div class="col-md-6 form-group mt-2 mt-md-0">
                <input type="text" class="form-control" name="name" id="municipio" placeholder="Município" required>
              </div>

              <div class="col-md-6 form-group mt-2 mt-md-0">
                <input type="number" class="form-control" name="name" id="telefone" placeholder="Nº telefone" required>
              </div>

              <div class="col-md-6 form-group mt-2 mt-md-0">
                <input type="text" class="form-control" name="name" id="area" placeholder="Área" required>
              </div>
            </div>

            <div class="form-group mt-2 mt-md-0">
              <input type="text" class="form-control" name="name" id="nome_pai" placeholder="Nome do pai" required>
            </div>

            <div class="form-group mt-2 mt-md-0">
              <input type="text" class="form-control" name="none" id="emnome_mae" placeholder="Nome da mãe" required>
            </div>

            <div class="row">
              <div class="col-md-6 text-center mt-2">
                <button type="submit" class="w-100 py-2"><i class="bi bi-save me-2"></i>Salvar </button>
              </div>

              <div class="col-md-6 text-center mt-2">
                <button type="reset"  class="btn btn-danger w-100 py-2"><i class="bi bi-file-x me-2"></i>Excluir perfil </button>
              </div>
            </div>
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