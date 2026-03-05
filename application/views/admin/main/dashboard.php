<?php $this->load->view('header-mobile'); ?>

<div class="card" style="padding:1em">
    <div class="block-header">
        <h1 class="titulo-dash" style="color: #fff;font-size: 25px;font-weight: 600;text-align: center;"> Bem vindo de volta <?= $user_admin->getName() ?>!</h1>
    </div>
</div>

<?php if (!empty($alunosAniversariantes)): ?>
    <div class="div-aniver">
        <h3 style="color: #fff;">Aniversariante de hoje: 🎉</h3>
        <?php foreach ($alunosAniversariantes as $aluno): ?>
            <h4 style="color: #fff;"> <?php echo $aluno->getName(); ?></h4>
        <?php endforeach; ?>
    </div>
<?php endif; ?>


<div class="mini-chart">
        <a href="<?= $baseUrl . 'adm/alunos/add'?>">
            <div class="col-sm-6 col-md-2">
                <div class="mini-charts">
                    <small><i class="fa-solid fa-user" style="margin-right: 10px;"></i>Adicionar aluno</small>
                </div>
            </div>
        </a>
        <a href="<?= $baseUrl . 'adm/adicionar-medidas'?>">
            <div class="col-sm-6 col-md-2">
                <div class="mini-charts">
                    <small><i class="fa-solid fa-chart-column" style="margin-right: 10px;"></i>Adicionar medidas</small>
                </div>
            </div>
        </a>
        <a href="<?= $baseUrl . 'adm/adicionar-treino'?>">
            <div class="col-sm-6 col-md-2">
                <div class="mini-charts">
                    <small><i class="fa-solid fa-dumbbell" style="margin-right: 10px;"></i>Adicionar treino</small>
                </div>
            </div>
        </a>
        <a href="<?= $baseUrl . 'adm/pagamento'?>">
            <div class="col-sm-6 col-md-2">
                <div class="mini-charts">
                    <small><i class="fa-solid fa-credit-card" style="margin-right: 10px;"></i>Registrar Pagamento</small>
                </div>
            </div>
        </a>
        <a href="<?= $baseUrl . 'adm/pontos'?>">
            <div class="col-sm-6 col-md-2">
                <div class="mini-charts">
                    <small><i class="fa-solid fa-user" style="margin-right: 10px;"></i>Controles de Pontos</small>
                </div>
            </div>
        </a>
    <div class="row">
       
        <div class="col-sm-6 col-md-6">
            <div style="margin-bottom: 15px;display: grid;" class="chart-dash">
                <div class="col-md-2">
                    <p>Total de Alunos: <b style="color: #fff;"><?= $alunos ?></b></p>
                </div>
                <div class="col-md-12">
                    <canvas id="graficoAlunos"></canvas> 
                </div>
            </div> 
        </div>

        <div class="col-sm-6 col-md-6">
            <div style="margin-bottom: 15px;display: grid;" class="chart-dash">
                <div class="col-md-2">
                    <p>Alunos ativos:</p>   
                </div>
                <div class="col-md-12">
                    <canvas id="graficoPagamentos"></canvas> 
                </div>
            </div> 
        </div>

        <div class="col-sm-6 col-md-6">
            <div style="margin-bottom: 15px;" class="chart-dash">
                <div class="col-md-6">
                    <p>Pagamentos Pendentes: <b style="color: #fff;"><?= $pendentesPagamento ?></b></p>
                </div> 
                <div class="clearfix"></div>
                <div style="max-height:150px; overflow-y:auto; padding:10px; border-radius:5px; color:#fff;">
                    <?php if (!empty($alunosPendentes)): ?>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            <?php foreach ($alunosPendentes as $dados): ?>
                                <li>
                                    • <?= htmlspecialchars($dados['nome'], ENT_QUOTES, 'UTF-8') ?>
                                    <?php if ($dados['dias'] !== null): ?>
                                        <span style="color:#aaa;">(<?= $dados['dias'] ?> dias vencido)</span>
                                    <?php else: ?>
                                        <span style="color:#aaa;">(sem pagamento registrado)</span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p style="color:#aaa;">Nenhum aluno com pagamento pendente.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
            <div class="col-sm-6 col-md-3">
                <div class="medium-charts" style="margin: 20px;">
                    <small>Treinos Cadastrados</small>
                    <h2 class="text-color"><?= $treinos ?></h2>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="medium-charts" style="margin: 20px;">
                    <small>Treinos a atualizar</small>
                    <h2 class="text-color"><?= $treinosAtualizar ?></h2>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="medium-charts" style="margin: 20px;">
                    <small>Medidas pendentes</small>
                    <h2 class="text-color"><?= $medidasPendentes ?></h2>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="medium-charts" style="margin: 20px;">
                    <small>Total Exercicios Cadastrados</small>
                    <h2 class="text-color"><?= count($exercicios) ?></h2>
                </div>
            </div>
      
        <div>
    </div>
</div>
   
    <div id="loadCompleto" style="display:none;background: #ffffff8a; position: absolute; width: 100%; height: 100%; top: 0px; left: 0px; z-index: 9999; text-align: center;">
        <!-- DIVS PARA FUNCIONAR O GIF -->
        <div style="position: fixed; text-align:center; left: 50%; transform: translateX(-50%); margin-top:9%;">
            <div class="loadingio-spinner-dual-ring-0r6kmh4jw6k" style="color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;">
                <div class="ldio-49yik66bs38">
                    <div></div>
                    <div>
                        <div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="clearfix"></div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js" integrity="sha512-d9xgZrVZpmmQlfonhQUvTR7lMPtO7NkZMkA0ABN3PHCbKA5nqylQ/yWlFAyY6hYgdF1Qh6nYiuADWwKB4C2WSw==" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js" integrity="sha512-d9xgZrVZpmmQlfonhQUvTR7lMPtO7NkZMkA0ABN3PHCbKA5nqylQ/yWlFAyY6hYgdF1Qh6nYiuADWwKB4C2WSw==" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <script>

       
        ScrollReveal().reveal('.card-body', {
            origin: 'bottom',
            distance: '250px',
            duration: 1000,
            delay: 100,
            easing: 'ease-in-out',
            reset: false
        });

        ScrollReveal().reveal('#myChart', {
            origin: 'center',
            distance: '2000px',
            duration: 650,
            delay: 100,
            easing: 'ease-out',
            reset: false
        });

     
        var ctx = document.getElementById("graficoAlunos").getContext("2d");
        var grafico = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labelsMes) ?>,
            datasets: [{
                label: "Novos Alunos",
                data: <?= json_encode($valoresMes) ?>,
                backgroundColor: "rgba(235, 75, 54, 0.6)",
                borderColor: "rgb(235, 81, 54)",
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        color: "#fff"
                    }
                },
                datalabels: {
                    color: "#fff",
                    anchor: "end",
                    align: "top",
                    font: {
                        weight: "bold",
                        size: 14
                    },
                    formatter: function(value) {
                        return value;
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: "#fff"
                    }
                },
                y: {
                    ticks: {
                        color: "#fff",
                        stepSize: 1
                    }
                }
            }
        },
        plugins: [ChartDataLabels] // <- ativa o plugin
    });

    var ctx2 = document.getElementById("graficoPagamentos").getContext("2d");
    var graficoPagamentos = new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labelsPagamentos) ?>,
            datasets: [{
                label: "Alunos ativos",
                data: <?= json_encode($valoresPagamentos) ?>,
                backgroundColor: "rgba(226, 52, 29, 0.6)",
                borderColor: "rgb(216, 26, 26)",
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: { color: "#fff" }
                },
                datalabels: {
                    color: "#fff",
                    anchor: "end",
                    align: "top",
                    font: { weight: "bold", size: 12 },
                    formatter: function(value) {
                        return "" + value;
                    }
                }
            },
            scales: {
                x: {
                    ticks: { color: "#fff" }
                },
                y: {
                    ticks: {
                        color: "#fff",
                        stepSize: 50, // intervalo dos valores
                        callback: function(value) {
                            return "" + value;
                        }
                    }
                }
            }
        },
        plugins: [ChartDataLabels]
    });

    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter&family=Lexend+Zetta:wght@500&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Roboto:wght@100&display=swap');

        @font-face {
            font-family: "titulo", sans-serif;
            src: url('https://fonts.googleapis.com/css2?family=Inter&family=Lexend+Zetta:wght@500&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Roboto:wght@100&display=swap');
            font-weight: 500;
        }

        body {
            font-family: <?= GTS_CONFIG_ENV['font-roman'] ?>;
        }

        #header,
        footer {
            display: none;
        }

        section, .card {
            background: linear-gradient(278deg, #1f2229, #1f2229);
        }
       

        .container {
            padding: 25px 55px !important;

        }

        .titulo-dash {
            font-size: 29px;
        }

        #main {
            padding: 20px 0 !important;
        }

        .card {
            box-shadow: none !important;
            margin-bottom: 0;
        }

        .block-header {
            padding: 0;
        }

        .benchmark {
            display: flex;
            width: 50%;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 50px;
        }

        .div-aniver {
            background: #1a1c21;
            padding: 10px 30px;
            border: 1px solid #9b9b9b;
            border-radius: 10px;
            margin: 10px;
        }
        .chart-dash {
            border: 1px solid #e0e3e7bf;
            padding: 25px 5px;
            border-radius: 15px;
            color: #fff !important;
            font-size: 17px !important;
            font-family: <?= GTS_CONFIG_ENV['font-bold'] ?>;
            height: 400px;
            background-color: #1f2229;
        }

        .chart-dash h1 {
            margin-left: 10px;
        }

        .flex-center {
            display: flex;
            justify-content: center;
            padding: 5px 2px;

        }

        .mini-charts {
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            background: linear-gradient(80deg, #e52322,rgb(238, 83, 69));
            text-align: left;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 10px;
            padding: 15px 20px;
            border-radius: 10px;
            text-transform: uppercase;
            margin-top: 60px;
            transition: all .25s ease;
            color: white;
            font-size: 17px;
            height: 80px;
            font-family: <?= GTS_CONFIG_ENV['font-bold'] ?>;
        }

        .mini-charts:hover {
            background-color: #921818 !important;
        }

        .medium-charts {
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            border: 1px solid #e0e3e7bf;
            background: #1a1c21;
            padding: 15px 20px;
            margin: 0 0 10px 10px;
            border-radius: 5px;
            transition: all .25s ease;
            color: white;
            font-size: 17px;
            height: 120px;
            font-family: <?= GTS_CONFIG_ENV['font-bold'] ?>;
            transform: scale(1);
        }


        .text-color {
            color: white;
        }




        .mini-charts:hover .text-color {
            color: white;
            cursor: pointer;

        }

        .mini-charts h2 {
            margin-left: 10px;
        }

        .text-center {
            text-align: center;
        }

        th {
            color: #797878 !important;
            text-transform: capitalize !important;
            border-top: 1px solid #d7d7d7 !important;
            border-bottom: 1px solid #d7d7d7 !important;
            background: #FCFCFD !important;
        }

        a {
            color: #667085 !important;
        }

        .card-body {
            border-radius: 15px;
            border: 1px solid #d7d7d7 !important;
        }

        .sidebar {
            background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
            top: 0px;
            height: 100%;
        }

        .nome {
            color: #101828 !important;
        }

        .pesquisar {
            border: 1px solid #d7d7d7 !important;
            border-radius: 7px;
            width: 100%;
            display: inline-flex;
            background: none !important;
        }

        .fa-search {
            font-size: 17px;
            padding: 10px;
        }

        #criteria {
            border: 0 !important;
        }

        .status_color {
            background: #ECFDF3;
            padding: 3px;
        }


    @media(min-width:1281px){
        #header-mobile {
            display:none !important;
        }
    }
    @media(max-width: 1280px) {
        #grafico {
            width: 80%;
            margin-left: 15%;
            height: 80px;
            max-height: 100%;
            display: flex;
            justify-content: space-around;
            align-items: flex-end;
        }

        #grafico li {
            margin-left: 10px;
            width: 45%;
            background-color: #b7e1e0;
            transition: height 0.5s;
            list-style-type: none;
            border-radius: 13px;
    }
  
     #main, #content, .container {
          padding: 0 !important;
        }

        #grafico li {
            height: calc(100% / var(--delim) * var(--valor));
        }

        #grafico span {
            position: absolute;
            bottom: -20px;
            font-size: 12px;
            color: #BABABA;
            margin-left: 10px;
        }

        #grafico li:hover {
            background-color: #5ABBB8;

        }

        .text- .status_color {
            padding: 3px;
            border-radius: 5px;
            font-size: 11px;
        }

        .variacao {
            margin-top: 5px;
            margin-left: 15px;
        }
    }
        @media(max-width: 1594px) {
            .chart-dash {
                height: 250px !important;
                max-height: 250px !important;
            }

            .titulo-dados {
                margin-bottom: 30px !important;
            }
        }

        @media(max-width: 1004px) {
            #grafico {
                display: none !important;
            }
        }

        #header-mobile {
            display: none;
        }

        @media(max-width: 1204px) {

            #main,
            #content,
            .container {
                padding: 0 !important;
            }

            #header-mobile {
                display: block !important;
            }
        }

        @media (min-width:820px) {

            .mini-charts:hover {
                background: <?= GTS_CONFIG_ENV['secondary_color'] ?>;
                color: white;
                cursor: pointer;
                transform: scale(1.05);
            }

        }

        @media (max-width:820px) {

            #myChart {
                display: none !important;
            }

            #myChartDonuts {
                display: block !important;
            }
            .mini-charts { 
                height: 50px !important;
            }

        }

        @media(max-width: 704px) {

            .mini-charts,
            .chart-dash {
                margin: 15px;
            }

            .card {
                padding: 0px 30px;
            }

            #myChart {

                height: 280px !important;
            }

            .benchmark {
                width: 100%;
                gap: 5px;
                padding: 5px 35px;
                margin: 10px 0px;
            }
        }
    </style>