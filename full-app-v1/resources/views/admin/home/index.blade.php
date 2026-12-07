@extends('layouts.merge.dashboard')
@section('titulo', 'Dashboard')
@section('content')

    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-3 col-xxl-6 col-sm-6">
                </div>
                <div class="col-xl-3 col-xxl-6 col-sm-6">

                </div>
                @if(Auth::user()->level == 'cliente')
                @endif

                <div class="col-xl-3 col-xxl-4">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card d-flex flex-xl-column flex-sm-column flex-md-row flex-column">
                                <div class="card-body  text-center border-bottom profile-bx">
                                    <div class="profile-image mb-4">
                                        <img src="/dashboard/images.png" class="rounded-circle" alt="">
                                    </div>
                                    <h4 class="fs-22 text-black mb-1">{{ Auth::user()->name }}</h4>
                                        <p class="mb-4">
                                            @if (Auth::user()->level == 'Administrador')
                                            Empresa
                                            @endif
                                            @if (Auth::user()->level == 'cliente')
                                            Usuário-Normal
                                            @endif
                                            @if(Auth::user()->level == 'Administrador-Master' )
                                            {{ Auth::user()->level }}
                                            @endif
                                        </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-xxl-8">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-header border-0 pb-0 flex-wrap">
                                    <h4 class="fs-20 text-black mr-4 mb-2">
                                        @if (Auth::user()->level == 'Administrador')
                                        Estatística de  minhas vagas publicadas
                                        @endif

                                        @if (Auth::user()->level == 'cliente')
                                        Minhas inscrições a vagas
                                        @endif

                                        @if(Auth::user()->level == 'Administrador-Master' )
                                        Estatística  geral de vagas publicadas
                                        @endif
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <canvas height="400" id="myChart1" style="height:10%; width:0cm "></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
    <script>
        var jan = JSON.parse('<?php echo $jan; ?>');

        var fev = JSON.parse('<?php echo $fev; ?>');
        var mar = JSON.parse('<?php echo $mar; ?>');
        var abr = JSON.parse('<?php echo $abr; ?>');
        var maio = JSON.parse('<?php echo $maio; ?>');
        var jun = JSON.parse('<?php echo $jun; ?>');
        var jul = JSON.parse('<?php echo $jul; ?>');
        var ago = JSON.parse('<?php echo $ago; ?>');
        var set = JSON.parse('<?php echo $set; ?>');
        var out = JSON.parse('<?php echo $out; ?>');
        var nov = JSON.parse('<?php echo $nov; ?>');
        var dez = JSON.parse('<?php echo $dez; ?>');
        const ctx = document.getElementById('myChart1').getContext('2d');
        const myChart = new Chart(ctx, {
            type: 'bar',

            data: {
                labels: ['Janeiro', 'Fevereiro ', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Ago', 'Setembro',
                    'Outubro', 'Novembro', 'Dezembro'
                ],
                datasets: [{
                    label: 'Vagas',
                    data: [jan, fev, mar, abr, maio, jun, jul, ago, set, out, nov, dez],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)',
                        'rgba(254, 159, 64, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)',
                        'rgba(254, 159, 64, 0.2)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection
