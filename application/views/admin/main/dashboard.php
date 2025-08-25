<?php $this->load->view('header-mobile'); ?>

<div class="card" style="padding:1em">
    <div class="block-header">
        <h1 class="titulo-dash" style="color: #fff;font-size: 34px;"> Bem vindo(a) de volta <?= $user_admin->getName() ?></>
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
    <div class="row">
       
        <div class="col-sm-6 col-md-6">
            <div style="margin-bottom: 15px;" class="chart-dash">
                <div class="col-md-5">
                    <p>Total de Alunos</p>
                    <h1 style="color: #fff;"><?= $alunos ?></h1>  
                </div>
                  
            </div> 
        </div>

        <div class="col-sm-6 col-md-6">
            <div style="margin-bottom: 15px;" class="chart-dash">
                <div class="col-md-6">
                    <p>Treinos cadastrados</p>
                    <h1 style="color: #fff;"><?= $treinos ?></h1>
                </div> 
                <div class="clearfix"></div>

            </div>
        </div>
       
        <div class="col-sm-6 col-md-3">
            <div class="medium-charts">
                <small>Pagamentos pendentes</small>
                <h2 class="text-color"><?= $pendentesPagamento ?></h2>
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <div class="medium-charts">
                <small>Treinos a atualizar</small>
                <h2 class="text-color"><?= $treinosAtualizar ?></h2>
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <div class="medium-charts">
                <small>Medidas pendentes</small>
                <h2 class="text-color"><?= $medidasPendentes ?></h2>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="medium-charts">
                <small>Total Exercicios Cadastrados</small>
                <h2 class="text-color"><?= count($exercicios) ?></h2>
            </div>
        </div>
        <a href="<?= $baseUrl . 'adm/alunos/add'?>">
            <div class="col-sm-6 col-md-3">
                <div class="mini-charts">
                    <small>Adicionar aluno</small>
                </div>
            </div>
        </a>
        <a href="<?= $baseUrl . 'adm/adicionar-medidas'?>">
            <div class="col-sm-6 col-md-3">
                <div class="mini-charts">
                    <small>Adicionar medidas</small>
                </div>
            </div>
        </a>
        <a href="<?= $baseUrl . 'adm/adicionar-treino'?>">
            <div class="col-sm-6 col-md-3">
                <div class="mini-charts">
                    <small>Adicionar treino</small>
                </div>
            </div>
        </a>
        <a href="<?= $baseUrl . 'adm/pagamento'?>">
            <div class="col-sm-6 col-md-3">
                <div class="mini-charts">
                    <small>Registrar Pagamento</small>
                </div>
            </div>
        </a>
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

        document.getElementById("criteria").addEventListener("input", function() {
            var busca = this.value.toLowerCase();
            var tabela = document.getElementById("exibir10Lead");
            var linhas = tabela.getElementsByTagName("tr");

            for (var i = 0; i < linhas.length; i++) {
                var linha = linhas[i];
                var colunas = linha.getElementsByTagName("td");
                var colunasTitu = linha.getElementsByTagName("th");
                var linhaVisivel = false;

                if (colunasTitu.length > 0) {
                    linhaVisivel = true;
                } else {

                    for (var j = 0; j < colunas.length; j++) {
                        var coluna = colunas[j];

                        if (coluna.innerText.toLowerCase().indexOf(busca) > -1) {
                            linhaVisivel = true;
                            break;
                        }
                    }
                }
                linha.style.display = linhaVisivel ? "" : "none";
            }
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
            font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>';
        }

        #header,
        footer {
            display: none;
        }

        section, .card {
            background-color:<?= GTS_CONFIG_ENV['secondary_color'] ?>;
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
            background: #444444;
            padding: 10px 30px;
            border: 2px solid red;
            border-radius: 10px;
            margin: 10px;
        }
        .chart-dash {
            border: 2px solid #e0e3e7bf;
            padding: 25px 5px;
            border-radius: 5px;
            color: #fff !important;
            font-size: 17px !important;
            font-family: '<?= GTS_CONFIG_ENV['font-bold'] ?>' !important;
            height: 170px;
            max-height: 170px;
            background-color: #6b6b6b;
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
            border: 2px solid #e0e3e7bf;
            background: <?= GTS_CONFIG_ENV['primary_color'] ?>;
            text-align: center;
            padding: 15px 20px;
            border-radius: 5px;
            margin-top: 60px;
            transition: all .25s ease;
            color: white;
            font-size: 17px;
            height: 70px;
            font-family: '<?= GTS_CONFIG_ENV['font-bold'] ?>' !important;
            transform: scale(1);
        }

        .mini-charts:hover {
            background-color: #921818 !important;
        }

        .medium-charts {
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            border: 2px solid #e0e3e7bf;
            background: #921818;
            padding: 15px 20px;
            border-radius: 5px;
            transition: all .25s ease;
            color: white;
            font-size: 17px;
            height: 120px;
            font-family: '<?= GTS_CONFIG_ENV['font-bold'] ?>' !important;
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
                height: 200px !important;
                max-height: 200px !important;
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