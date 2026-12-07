<header id="header" class="header fixed-top">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

      <a href="{{ route('site.home') }}" class="logo d-flex align-items-center">
        <img src="/site/assets/img/logotipo.png" alt="SPOE">&nbsp;
        <span>SPOE</span>
      </a>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto" href="{{ route('site.home') }}">Início</a></li>
          <li><a class="nav-link scrollto" href="{{ route('site.vagas') }}">Vagas</a></li>
          <li><a class="nav-link scrollto" href="{{ route('site.sobre') }}">Sobre</a></li>

          @if (isset(Auth::user()->name))
          <li class="dropdown"><a href="#"><span>{{ Auth::user()->username }}</span><i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="{{ route('admin.home') }}">Painel</a></li>
              <li><a class="dropdown-item" onclick="event.preventDefault();
                document.getElementById('logout-form').submit();"
                href="{{ route('logout') }}">Terminar sessão
                <i class="dropdown-item-icon ti-power-off"></i></a></li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                  @csrf
                </form>
            </ul>
          </li>
          @else
          <li><a class="nav-link scrollto" href="{{ route('site.login') }}">Iniciar Sessão</a></li>
          <li><a class="getstarted scrollto" href="{{ route('site.cadastrar') }}">Criar Conta</a></li>
          @endif

        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- Fim do Cabeçalho -->

    </div>
  </header
