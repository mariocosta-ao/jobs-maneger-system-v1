<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu" id="menu">

            {{-- MENU PARA USUARIO NORMAL--}}
            @if (Auth::user()->level == 'cliente')
                <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                        <i class="flaticon-381-networking"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('admin.home') }}">Dashboard</a></li>
                        <li><a href="{{ route('admin.buscar.index') }}">Procurar trabalho</a></li>
                        <li><a href="{{ route('admin.empresas.index') }}">Empresas</a></li>
                        <li><a href="{{ route('admin.perfil.create') }}">Perfil </a></li>
                        <li><a href="{{ route('admin.inscricoesUsuario.index') }}">Inscrição</a></li>
                    </ul>
                </li>
            @endif
            {{-- FIM DO MENU PARA USUARIO NORMAL--}}


            {{-- MENU PARA USUARIO EMPRESA--}}
            @if (Auth::user()->level != 'cliente')

            {{-- MENU PARA ADMINISTRADOR MASTER--}}
                @if (Auth::user()->level == 'Administrador-Master')
                <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                    <i class="flaticon-381-layer-1"></i>
                    <span class="nav-text">Categorias</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('admin.categorias.create') }}">Cadastrar categorias</a></li>
                        <li><a href="{{ route('admin.categorias.index') }}">Listar categorias</a></li>
                    </ul>
                </li>

                <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                            <i class="flaticon-381-layer-1"></i>
                            <span class="nav-text">Usuários</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="{{ route('register') }}">Cadastrar usuários</a></li>
                            <li><a href="{{ route('admin.user.index') }}">Listar usuários</a></li>
                        </ul>
                        </li>

                    <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                            <i class="flaticon-381-layer-1"></i>
                            <span class="nav-text">Solicitações</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="{{ route('admin.registro.index') }}">Listar solicitação</a></li>
                        </ul>
                    </li>

                    <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                        <i class="flaticon-381-layer-1"></i>
                        <span class="nav-text">Vagas publicadas</span>
                        </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('admin.vagasPublicadas.index') }}">Ver todas</a></li>
                    </ul>
                </li>
                @endif
                {{-- FIM DO MENU PARA ADMINISTRADOR MASTER--}}

                @if (Auth::user()->level != 'Administrador-Master')
                <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                        <i class="flaticon-381-layer-1"></i>
                        <span class="nav-text">Empresas</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('admin.perfilEmpresa.create') }}">Cadastrar empresas</a></li>
                        <li><a href="{{ route('admin.perfilEmpresa.index') }}">Listar empresas</a></li>

                    </ul>
                </li>
                <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                        <i class="flaticon-381-layer-1"></i>
                        <span class="nav-text">Publicar vagas</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('admin.publicarVagas.create') }}">Cadastrar vagas</a></li>
                        <li><a href="{{ route('admin.publicarVagas.index') }}">Listar vagas</a></li>

                    </ul>
                </li>
                <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                        <i class="flaticon-381-layer-1"></i>
                        <span class="nav-text">Inscritos vagas</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('admin.inscritos.index') }}">Listar inscritos</a></li>

                    </ul>
                </li>
                @endif
            @endif
            <li><a class="has-arrow ai-icon" href="javascript:void()" aria-expanded="false">
                    <i class="flaticon-381-layer-1"></i>
                    <span class="nav-text">Web site</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('site.home') }}">Ir no site </a></li>
                </ul>
            </li>
        </ul>

    </div>
</div>