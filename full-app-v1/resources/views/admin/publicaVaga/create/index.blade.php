@extends('layouts.merge.dashboard')
@section('titulo', 'Dashboard')
@section('content')

    <link href="/dashboard/public/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet"
        type="text/css" />
    <link href="/dashboard/public/vendor/jquery-smartwizard/dist/css/smart_wizard.min.css" rel="stylesheet"
        type="text/css" />

    <link href="/dashboard/public/css/style.css" rel="stylesheet" type="text/css" />

    <div class="content-body">
        <!-- row -->

        <div class="container-fluid">

            <!-- row -->
            <div class="row">
                <div class="col-xl-12 col-xxl-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Publicar Vagas

                            </h4>
                        </div>


                        <div class="card-body">
                            <div id="smartwizard" class="form-wizard order-create">
                                <ul class="nav nav-wizard">
                                    <li>
                                        <a class="nav-link" href="#wizard_Service">
                                            <span>1</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="nav-link" href="#wizard_Time">
                                            <span>2</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="nav-link" href="#wizard_Details">
                                            <span>3</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="nav-link" href="#wizard_Payment">
                                            <span>4</span>
                                        </a>
                                    </li>
                                </ul>
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('admin.publicarVagas.store') }}"
                                    enctype="multipart/form-data">
                                    @csrf

                                    @include('forms._formVaga.index')
                            </div>
                            <div id="wizard_Payment" class="tab-pane" role="tabpanel">

                                <h3> Sua Vaga será publicada receberá candidaturas automaticas de candidatos com o Perfil
                                    que selecionou !</h2>

                                    <br><br>
                                    <center> <button type="submit
                                            " class="btn btn-primary btn-rounded ">Publicar Vaga</button></center>
                                    </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>

    <script src="/dashboard/public/vendor/global/global.min.js" type="text/javascript"></script>
    <script src="/dashboard/public/vendor/bootstrap-datetimepicker/js/moment.js" type="text/javascript"></script>
    <script src="/dashboard/public/vendor/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js"
        type="text/javascript"></script>
    <script src="/dashboard//dashboard/public/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"
        type="text/javascript"></script>
    <script src="/dashboard/public/vendor/jquery-smartwizard/dist/js/jquery.smartWizard.js"
        type="text/javascript"></script>
    <script src="/dashboard/public/vendor/jquery-validation/jquery.validate.min.js" type="text/javascript">
    </script>
    <script src="/dashboard/public/js/plugins-init/jquery.validate-init.js" type="text/javascript"></script>
    <script src="/dashboard/public/js/custom.min.js" type="text/javascript"></script>
    <script src="/dashboard/public/js/deznav-init.js" type="text/javascript"></script>
    <!--		<script src="https:/jobie.dexignzone.com/laravel/demo/js/custom.min.js" type="text/javascript"></script>
                       <script src="https://jobie.dexignzone.com/laravel/demo/js/deznav-init.js" type="text/javascript"></script> -->

                       <script src="/dashboard/bundles/jquery.min.js"></script>
                       <script>
                           $(document).ready(function() {
                               jQuery.support.cors = true;
                               let _token = $('meta[name="csrf-token"]').attr('content');
                               $('#sub_category_name').on('change', function() {
                                   $.ajaxSetup({
                                       headers: {
                                           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                       }
                                   });
                                   jQuery.support.cors = true;
                                   $.ajax({
                                       // …
                                       crossDomain: true,
                                   });
                                   let id = $(this).val();
                                   $('#sub_category').empty();
                                   $('#sub_category').append(`<option value="0" disabled selected>Processando...</option>`);
                                   $('#email').empty();
                                   $('#email').append(`<option value="0" disabled selected>Processando...</option>`);

                                   $.ajax({
                                       data: {
                                           _token: _token
                                       },
                                       headers: {
                                           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                       },
                                       type: 'GET',

                                       crossDomain: true,
                                       url: 'GetSubCatAgainstMainCatEdit/' +
                                           id,
                                       success: function(response) {
                                           var response = JSON.parse(response);
                                           $('#sub_category').empty();
                                           $('#sub_category').append( );
                                           $('#sub_category').append(
                                               `<option selected value="${response['telefone']}">${response['telefone']}</option>`
                                           );

                                           $('#email').empty();
                                           $('#email').append( );
                                           $('#email').append(
                                               `<option selected value="${response['email']}">${response['email']}</option>`
                                           );
                                       }
                                   });
                               });
                           });
                       </script>
@endsection
