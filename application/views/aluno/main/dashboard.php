<?php $this->load->view('header-mobile'); ?>

<div class="card" style="padding:1em">
    <div class="block-header">
        <h1 class="titulo-dash" style="color: <?= GTS_CONFIG_ENV['secondary_color'] ?>;font-size: 34px;"> Bem vindo(a) de volta <?= $atendente->getName() ?></>
    </div>
</div>

<div class="mini-chart">
    <div class="row">
        <div class="col-sm-6 col-md-6">
            <div style="margin-bottom: 15px;" class="chart-dash">
                <div class="col-md-5">
                    <p style="color:<?= GTS_CONFIG_ENV['secondary_color'] ?>">Total de agendamentos</p>
                    <h1 class=""><?= count($agendamentos) ?></h1>
                </div>
                <div class="col-md-7">
                    <ul id="grafico">
                        <li title="" style="">
                            <span></span>
                        </li>
                    </ul>
                </div>
                <div class="clearfix"></div>
                <div style="display: inline-flex;">
                    <p class="variacao" style="color: #027A48;">
                        <i class="fa fa-arrow-up" aria-hidden="true" style="color: #027A48;"></i>
                    <p class="variacao"></p>
                    <p class="variacao" style="color: #B42318;">
                        <i class="fa fa-arrow-down" aria-hidden="true" style="color: #B42318;"></i>
                    </p>
                    <p class="variacao"></p>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-6">
            <div style="margin-bottom: 15px;" class="chart-dash">
                <div class="col-md-6">
                    <p style="color:<?= GTS_CONFIG_ENV['secondary_color'] ?>">Agendamentos para a semana</p>
                    <h1 class=""><?= $agendamentos_semana ?></h1>
                </div>
                <div class="col-md-6">
                    <ul id="grafico">
                        <li title="" style="--delim: ; --valor: "><span></span></li>
                    </ul>
                </div>
                <div class="clearfix"></div>
                <div style="display: inline-flex;">

                    <p class="variacao" style="color: #027A48;">
                        <i class="fa fa-arrow-up" aria-hidden="true" style="color: #027A48;"></i>
                    </p>
                    <p class="variacao"></p>

                    <p class="variacao" style="color: #B42318;">
                        <i class="fa fa-arrow-down" aria-hidden="true" style="color: #B42318;"></i>
                    </p>
                    <p class="variacao"></p>

                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <div style="margin-bottom: 15px; background-color:#00a7edb0;" class="mini-charts">
                <small>Total de Agendamentos Autorizados</small>
                <h2 id="total-agend-autorizado" class="text-color"><?= $agendamentos_eletivos ?></h2>
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <div style="margin-bottom: 15px; background-color:#00a7edb0;" class="mini-charts">
                <small>Total de Agendamentos Não Autorizados</small>
                <h2 id="total-agend-reprovado" class="text-color"><?= $agendamentos_urgencia ?></h2>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div style="margin-bottom: 15px; background-color:#00a7edb0;" class="mini-charts">
                <small>Total de Agendamentos Aguardando Aprovação</small>
                <h2 id="total-agend-pendente" class="text-color"><?= $agendamentos_pendentes ?></h2>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div style="margin-bottom: 15px; background-color:#00a7edb0;" class="mini-charts">
                <small>Total de Agendamentos em Solicitação de Alterações</small>
                <h2 id="total-agend-urgencia" class="text-color"><?= $agendamentos_solicAlteracoes?></h2>
            </div>
        </div>

        <div class="col-sm-6 col-md-3">
            <div style="margin-bottom: 15px; background-color:#00a7edb0;" class="mini-charts">
                <small>Agendamentos Aprovados</small>
                <h2 id="" class="text-color"><?= $agendamentos_autorizados?></h2>
            </div>
        </div>
        
        <div class="col-sm-6 col-md-3">
            <div style="margin-bottom: 15px; background-color:#00a7edb0;" class="mini-charts">
                <small>Agendamentos Reprovados</small>
                <h2 id="total-agend-eletivo" class="text-color"><?= $agendamentos_reprovados?></h2>
            </div>
        </div>         

        <div class="col-sm-6 col-md-3">
            <div style="margin-bottom: 15px; background-color:#00a7edb0;" class="mini-charts">
                <small>Total de Agendamentos em Transfêrencia</small>
                <h2 id="total-agend-transferencia" class="text-color"><?= $agendamentos_transferencia ?></h2>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div style="margin-bottom: 15px; background-color:#00a7edb0;" class="mini-charts">
                <small>Total de Agendamentos em Cadastro</small>
                <h2 id="total-agend-urgencia" class="text-color"><?= $agendamentos_cadastro ?></h2>
            </div>
        </div>
     
        <div>

            <div class="col-md-12">
                <canvas id='myChart' style='width: 100%; height: 300px;padding:0px 20px; margin: 75px auto ;background-color: #fff;'></canvas>
            </div>
            <div class="col-md-12">
                <canvas id='myChartDonuts' style='width: 100%; height: 300px;padding:0px 20px; margin: 75px auto ;background-color: #fff; display: none;'></canvas>
            </div>
            <div class="col-md-4 benchmark" style="background-color:white">
                <select id="select-medicos" class="selectpicker" name="select-medicos">
                    <option selected value="0">Selecione um Médico</option>
                    <?php foreach ($medicos as $key => $medico) : ?>
                        <?php if ($atendente->getId() === $medico->getAtendente()->getId()) : ?>
                            <option value="<?= $medico->getId() ?>"><?= $medico->getName() ?></option>
                        <?php endif ?>
                    <?php endforeach ?>
                </select>
                <p style="padding-right: 15px;padding-left: 15px;margin-bottom: 5px; font-size: 13px; color: #333;">Para ver o benchmark de um médico, selecione qual cirurgião deseja visualizar</p>
            </div>
        </div>
    </div>
    <div class="card" style="margin-bottom: 50px;">
        <div class="card-body">

            <div class="card-header">
                <h2 class="titulo-dados col-md-9" style="margin-top: 5px; color:<?= GTS_CONFIG_ENV['secondary_color'] ?>; font-size: 18px ;font: weight 500px;">Dados do Agendamento</h2>

                <div class="col-md-3 buscaTxt">
                    <div class="pesquisar form-group">
                        <i class="fa fa-search" aria-hidden="true"></i>
                        <input type="text" value="<?= isset($criteriaUsed) ? $criteriaUsed : '' ?>" name="criteria" class="form-control" id="criteria" placeholder="Buscar">
                    </div>
                </div>
            </div>
            <div id="exibir10Lead" style="width: 100%; overflow-x: auto;">
                <table class="table">
                    <thead>

                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Caráter</th>
                            <th class="text-center">Paciente <i class="fa fa-arrow-down" aria-hidden="true" style="margin-left: 5px;"></i></th>
                            <th class="text-center">Cirurgião</th>
                            <th class="text-center">Procedimento</th>
                            <th class="text-center">Convênio</th>
                            <th class="text-center">Sala</th>
                            <th class="text-center">Horário</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($agendamentos as $key => $agendamento) : ?>
                            <?php $data = $agendamento->getDataCirurgia() ?>
                            <?php $statusAgendamento = $agendamento->getStatusAgendamento() ?>
                            <?php $status = $agendamento->getStatusAgendamentoLabel() ?>
                            <?php if ($statusAgendamento == Entities\Agendamento::CADASTRO || $statusAgendamento == Entities\Agendamento::SOLICITACAO_ALTERACAO) : ?>
                                <?php
                                $rotaCadastro = '';
                                if ($agendamento->getCarater() == 'Urgente') {
                                    $rotaCadastro = 'cirurgico/CirurgicoNaoAutorizado/index';
                                } else {
                                    $rotaCadastro = 'cirurgico/CirurgicoAutorizado/index';
                                }
                                ?>
                                <tr>
                                    <td class="text-center"><a class="nome" href="<?= base_Url() . $rotaCadastro ?>/<?= $agendamento->getId() ?>"><?= $agendamento->getId() ?></a></td>
                                    <td class="text-center"><a href="<?= base_Url() . $rotaCadastro ?>/<?= $agendamento->getId() ?>"><?= $agendamento->getCarater() != '' ? $agendamento->getCarater() : '' ?></a></td>
                                    <td class="text-center"><a href="<?= base_Url() . $rotaCadastro ?>/<?= $agendamento->getId() ?>"><?= $agendamento->getPaciente() != '' ? $agendamento->getPaciente()->getName() : '' ?></a></td>
                                    <td class="text-center"><a href="<?= base_Url() . $rotaCadastro ?>/<?= $agendamento->getId() ?>"><?= $agendamento->getMedico() != '' ? $agendamento->getMedico()->getName() : ''  ?></a></td>
                                    <td class="text-center"><a href="<?= base_Url() . $rotaCadastro ?>/<?= $agendamento->getId() ?>">
                                            <?php if ($agendamento->getProcedimento() != null) : ?>
                                                <?php foreach ($agendamento->getProcedimento() as $value) : ?>
                                                    <?= $value->getProcedimento() != null ? $value->getProcedimento()->getTitle() : '' ?><br />
                                                <?php endforeach ?>
                                            <?php endif; ?>
                                        </a></td>
                                    <td class="text-center"><a href="<?= base_Url() . $rotaCadastro ?>/<?= $agendamento->getId() ?>"> <?= $agendamento->getConvenio() != '' ? $agendamento->getConvenio()->getTitle() : '' ?></a></td>
                                    <td class="text-center"><a href="<?= base_Url() . $rotaCadastro ?>/<?= $agendamento->getId() ?>"> <?= $agendamento->getSala() != '' ? $agendamento->getSala()->getNome() : ''  ?> </a></td>
                                    <td class="text-center"><a href="<?= base_Url() . $rotaCadastro ?>/<?= $agendamento->getId() ?>"> <?= $agendamento->getDataCirurgia() != '' ? $agendamento->getDataCirurgia() : '' ?></a></td>
                                    <td style="">
                                        <div class="flex-center" style="width: 100%;border-radius: 5px ;background:<?= $agendamento->getBackColorStatus() ?>; color: <?= $status == "REPROVADO"  || $status == "APROVADO" ? 'white' : ' '; ?> ">
                                            <a style=" color:<?= $status == "REPROVADO"  || $status == "APROVADO" ? 'white !important' : ' '; ?>" href="<?= base_Url() . $rotaCadastro ?>/<?= $agendamento->getId() ?>">
                                                <?= $status ?></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php else : ?>
                                <tr>
                                    <td class="text-center"><a class="nome" href="<?= base_Url() ?>cirurgico/edit/<?= $agendamento->getId() ?>"><?= $agendamento->getId() ?></a></td>
                                    <td class="text-center"><a href="<?= base_Url() ?>cirurgico/edit/<?= $agendamento->getId() ?>"><?= $agendamento->getCarater() != '' ? $agendamento->getCarater() : '' ?></a></td>
                                    <td class="text-center"><a href="<?= base_Url() ?>cirurgico/edit/<?= $agendamento->getId() ?>"><?= $agendamento->getPaciente() != '' ? $agendamento->getPaciente()->getName() : '' ?></a></td>
                                    <td class="text-center"><a href="<?= base_Url() ?>cirurgico/edit/<?= $agendamento->getId() ?>"><?= $agendamento->getMedico() != '' ? $agendamento->getMedico()->getName() : ''  ?></a></td>
                                    <td class="text-center"><a href="<?= base_Url() ?>cirurgico/edit/<?= $agendamento->getId() ?>">
                                            <?php if ($agendamento->getProcedimento() != null) : ?>
                                                <?php foreach ($agendamento->getProcedimento() as $value) : ?>
                                                    <?= $value->getProcedimento() != '' ? $value->getProcedimento()->getTitle() : '' ?><br />
                                                <?php endforeach ?>
                                            <?php endif; ?>
                                        </a></td>
                                    <td class="text-center"><a href="<?= base_Url() ?>cirurgico/edit/<?= $agendamento->getId() ?>"><?= $agendamento->getConvenio() != '' ? $agendamento->getConvenio()->getTitle() : '' ?></a></td>
                                    <td class="text-center"><a href="<?= base_Url() ?>cirurgico/edit/<?= $agendamento->getId() ?>"><?= $agendamento->getSala() != '' ? $agendamento->getSala()->getNome() : ''  ?> </a></td>
                                    <td class="text-center"><a href="<?= base_Url() ?>cirurgico/edit/<?= $agendamento->getId() ?>"><?= $agendamento->getDataCirurgia() != '' ? $agendamento->getDataCirurgia() : '' ?></a></td>
                                    <td style="">
                                        <div class="flex-center" style="width: 100%;border-radius: 5px ;background:<?= $agendamento->getBackColorStatus() ?>;">
                                            <a style=" color:<?= $status == "REPROVADO"  || $status == "APROVADO" ? 'white !important' : ' '; ?>" href="<?= base_Url() ?>cirurgico/edit/<?= $agendamento->getId() ?>">
                                                <?= $status ?></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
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
        $('#select-medicos').on("change", function() {
            console.log('Evento de mudança disparado');

            console.log(baseUrl);
            var idMedico = $(this).val();
            var medicoName = $(this).find(':selected').text();
            if (idMedico === "0") {
                restoreInitialData();
                return
            }

            $('#loadCompleto').show();
            console.log(idMedico);
            console.log(baseUrl);
            $.ajax({
                url: baseUrl + "/cirurgico/teste",
                dataType: "JSON",
                type: "POST",
                data: {
                    idMedico: idMedico
                }
            }).done(function(response) {

                var totalAgendSemana = response["agendSemana"];
                var totalAgendAutorizado = response["agendAutorizado"];
                var totalAgendEletivo = response["agendEletivo"];
                var totalAgendReprovado = response["agendReprovado"];
                var totalAgendUrgente = response["agendUrgente"];
                var totalAgendPendente = response["agendPendente"];
                var newTitle = 'Agendamentos totais X Agendamentos Dr(a): ' + medicoName;

                $('#total-agend-semana').text(totalAgendSemana);
                $('#total-agend-autorizado').text(totalAgendAutorizado);
                $('#total-agend-reprovado').text(totalAgendReprovado);
                $('#total-agend-eletivo').text(totalAgendEletivo);
                $('#total-agend-urgencia').text(totalAgendUrgente);
                $('#total-agend-pendente').text(totalAgendPendente);

                chartBar.data.datasets[0].data[1] = totalAgendSemana;
                chartBar.data.datasets[0].data[3] = totalAgendPendente;
                chartBar.data.datasets[0].data[5] = totalAgendAutorizado;
                chartBar.data.datasets[0].data[7] = totalAgendReprovado;
                chartBar.data.datasets[0].data[9] = totalAgendEletivo;
                chartBar.data.datasets[0].data[11] = totalAgendUrgente;

                chartBar.options.title = {
                    display: true,
                    text: newTitle,
                    fontColor: '#7CC5FA'
                };

                chartBar.update();

                chart.data.datasets[0].data[1] = totalAgendSemana;
                chart.data.datasets[0].data[3] = totalAgendPendente;
                chart.data.datasets[0].data[5] = totalAgendAutorizado;
                chart.data.datasets[0].data[7] = totalAgendReprovado;
                chart.data.datasets[0].data[9] = totalAgendEletivo;
                chart.data.datasets[0].data[11] = totalAgendUrgente;

                chart.options.title = {
                    display: true,
                    text: newTitle,
                    fontColor: '#7CC5FA'
                };

                chart.update();

                $('#loadCompleto').hide();
            }).fail(function() {
                notify(`O Dr(a) ${medicoName} não possui agendamentos suficientes para o benchmark`);
                $('#loadCompleto').hide();
            });
        });

        function restoreInitialData() {
            $('#loadCompleto').show();

            var initialTotalAgendAutorizado = <?= $agendamentos_autorizados ?>;
            var initialTotalAgendReprovado = <?= $agendamentos_reprovados ?>;
            var initialTotalAgendEletivo = <?= $agendamentos_eletivos ?>;
            var initialTotalAgendUrgencia = <?= $agendamentos_urgencia ?>;
            var initialTotalAgendPendente = <?= $agendamentos_pendentes ?>;

            var chartTitle = 'Agendamentos Totais';

            $('#total-agend-autorizado').text(initialTotalAgendAutorizado);
            $('#total-agend-reprovado').text(initialTotalAgendReprovado);
            $('#total-agend-eletivo').text(initialTotalAgendEletivo);
            $('#total-agend-urgencia').text(initialTotalAgendUrgencia);
            $('#total-agend-pendente').text(initialTotalAgendPendente);

            chartBar.options.title.text = chartTitle;
            chartBar.data.datasets[0].data[1] = 0
            chartBar.data.datasets[0].data[3] = 0
            chartBar.data.datasets[0].data[5] = 0
            chartBar.data.datasets[0].data[7] = 0
            chartBar.data.datasets[0].data[9] = 0
            chartBar.data.datasets[0].data[11] = 0
            chartBar.update();

            chart.options.title.text = chartTitle;
            chart.data.datasets[0].data[1] = 0
            chart.data.datasets[0].data[3] = 0
            chart.data.datasets[0].data[5] = 0
            chart.data.datasets[0].data[7] = 0
            chart.data.datasets[0].data[9] = 0
            chart.data.datasets[0].data[11] = 0
            chart.update();

            setTimeout(() => {
                $('#loadCompleto').hide();
            }, 300);

        }
        var ctx = document.getElementById('myChart').getContext('2d');
        var chartBar = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [" ", "Agendamentos para a semana", " ", "Agendamentos Pendentes", " ", "Agendamentos Autorizados", " ", "Agendamentos Reprovados", " ", "Agendamentos Eletivos", " ", "Agendamentos Urgentes", ],
                order: 1,
                datasets: [{
                    label: "",
                    backgroundColor: ["#79d1f6", "#79d1f6", "#569fbd", "#569fbd", "#80da83", "#80da83", "#ee5454", "#ee5454", "#6783d8", "#6783d8", "#43599e", "#43599e"],
                    data: [<?= $agendamentos_semana ?>, , <?= $agendamentos_pendentes ?>, , <?= $agendamentos_autorizados ?>, , <?= $agendamentos_reprovados ?>, , <?= $agendamentos_eletivos ?>, , <?= $agendamentos_urgencia ?>, , ]
                }]
            },
            options: {

                scales: {
                    x: {
                        stacked: false,

                    },
                    yAxes: [{
                        ticks: {
                            barPercentage: 0,
                            beginAtZero: true,
                            stepSize: 1,
                        }
                    }]
                },
                legend: {
                    display: true
                },
                title: {
                    display: true,
                    text: `Agendamentos Totais`
                },
                grid: {
                    display: false
                }
            }
        });
        var ctx = document.getElementById('myChartDonuts').getContext('2d');
        var chart = new Chart(ctx, {
            type: 'doughnut',
            data: {

                labels: [" ", "Agendamentos para a semana", " ", "Agendamentos Pendentes", " ", "Agendamentos Autorizados", " ", "Agendamentos Reprovados", " ", "Agendamentos Eletivos", " ", "Agendamentos Urgentes", ],
                datasets: [{
                    backgroundColor: ["rgba(0,50,255,.8)", "rgba(0,50,255,.4)", "rgba(255,191,0,.9)", "rgba(255,191,0,.4)", "rgba(0,255,0,.8)", "rgba(0,255,0,.4)", "rgba(255,0,0,.8)", "rgba(255,0,0,.4)", "rgba(114, 13, 255,.8)", "rgba(114, 13, 255,.4)", "rgba(255,255,3,.8)", "rgba(255,255,3,.4)"],
                    data: [<?= $agendamentos_semana ?>, , <?= $agendamentos_pendentes ?>, , <?= $agendamentos_autorizados ?>, , <?= $agendamentos_reprovados ?>, , <?= $agendamentos_eletivos ?>, , <?= $agendamentos_urgencia ?>, , ]
                }]
            },
            options: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        fontColor: 'gray',
                        fontSize: 12
                    },
                },
                title: {},
                responsive: true
            }
        });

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

        section {
            background-color: #fff;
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


        .chart-dash {
            border: 2px solid #e0e3e7bf;
            padding: 25px 5px;
            border-radius: 5px;
            color: #101828 !important;
            font-size: 17px !important;
            font-family: '<?= GTS_CONFIG_ENV['font-bold'] ?>' !important;
            height: 170px;
            max-height: 170px;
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
            background: #E5E5E5;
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
            background: #F6F6F7;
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

        @media(max-width: 1280px) {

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