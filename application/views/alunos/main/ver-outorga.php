<?php

use Entities\Credenciamento;
use Helpers\List_data_helper;
use Entities\Prestador;

/**
 * @var \Entities\Prestador $prestador
 */

$this->load->helper('form');

?>

<head>
    <script src="<?= base_url() ?>assets/vendor/bower_components/jquery/dist/jquery.min.js"></script>
    <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/bower_components/font-awesome/css/font-awesome.min.css">
</head>

<body>
    <section class="container-box">
        <div class="card-box" style="padding: 1% 5%;margin:0!important;background:<?= GTS_CONFIG_ENV['primary_color'] ?>">
            <div class="logo" style="display:flex; justify-content: center; align-items: center; margin-top: 10px;">
                <a style="display:flex; justify-content: center; align-items: center;" href="<?= base_url() . "prestador" ?>">
                    <img class="logoHeader" src="<?= $baseUrl . GTS_CONFIG_ENV["logo_portal_medico_branco"] ?>" style="width: 85%; max-width: 270px; margin-top: 10px; align-self: center;">
                </a>
            </div>
            <div class="card" style="background:#FFF;border-radius: 20px;padding-bottom: 3%;">
                <div class="card-header" style="border-bottom: 1px solid #d7d7d7;">
                    <h1 class="col-md-7" style="font-family:'<?= GTS_CONFIG_ENV["font-bold"] ?>'; margin-top: 30px;margin-left: 1%;"><b>Situação das Outorgas</b></h1>
                    <div class="xs-column-reverse">
                        <a href="<?= $this->module->getUrl() ?>" style="width: 120px;background-color:#FFF;color: #104f58; border: 2px solid #104f58;;" class="login100-form-btn btn-voltar">Voltar</a>
                    </div>
                </div>
                <div class="card-body card-padding" style="padding: 0 !important;">
                    <div class="container" style="padding: 0 !important;">
                        <div style="display:flex;">
                            <div class="col-md-3 buscaTxt" style="margin: 2%;">
                                <div class="pesquisar form-group">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                    <input type="text" value="<?= isset($criteriaUsed) ? $criteriaUsed : '' ?>" name="criteria" class="form-control" id="criteria" placeholder="Buscar">
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="idPrestador" id="idPrestador" value="<?= isset($prestador) ? $prestador->getId() : "" ?>">
                        <div class="form-group">
                            <div class="table-responsive m-t-10">
                                <table class="table" id="tableOutorga">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Procedimento</th>
                                            <th>Data de Solicitação</th>
                                            <th>Data da Ultm. Atualização</th>
                                            <th>Resposta</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($itensOutorga as $key => $itemOutorga) : ?>
                                            <tr>
                                                <td>
                                                    <p><?= $itemOutorga->getId() ?></p>
                                                </td>
                                                <td class="nome">
                                                    <p>
                                                    <?php if ($itemOutorga->getProcedimento()->getTitle() == 'Outros') : ?>
                                                        <?= $itemOutorga->getProcedimento()->getTitle() ?> - <?= $itemOutorga->getDescricao() ?>
                                                    <?php else : ?>
                                                        <?= $itemOutorga->getProcedimento()->getTitle() ?>
                                                    <?php endif; ?>
                                                    </p>
                                                </td>
                                                <td>
                                                    <p><?= $itemOutorga->getTempo()->format('d/m/y H:i:s') ?></p>
                                                </td>
                                                <td>
                                                    <p><?= $itemOutorga->getDateUpdated()->format('d/m/y H:i:s') ?></p>
                                                </td>
                                                <td>
                                                    <?php if ($itemOutorga->getResposta() != '' && $itemOutorga->getResposta() != null) : ?>
                                                        <p><?= $itemOutorga->getResposta() ?></p>
                                                    <?php endif; ?>
                                                </td>
                                                <td style="display: flex;justify-content: center;text-transform: uppercase;">
                                                    <?php if ($itemOutorga->getStringStatus() == 'Aprovado') : ?>
                                                        <p style="height: 20px;background: #e8fbf0; color:#087d39 !important;"><?= $itemOutorga->getStringStatus() ?></p>
                                                        <p class="fa fa-check" style="color: #4ba54b;margin-top: -7px;font-size: 30px;margin-left: 15px;"></p>
                                                    <?php elseif ($itemOutorga->getStringStatus() == 'Reprovado') : ?>
                                                        <p style="height: 20px;background: #fff1f0; color:#f16a5d !important;"><?= $itemOutorga->getStringStatus() ?></p>
                                                        <p class="fa fa-times" style="color: #e14848;margin-top: -7px;font-size: 30px;margin-left: 15px;"></p>
                                                    <?php elseif ($itemOutorga->getStringStatus() == 'Aguardando Aprovação') : ?>
                                                        <p style="height: 20px;background: #fffee4; color:#938e34 !important;"><?= $itemOutorga->getStringStatus() ?></p>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach ?>
                                        <?php if (empty($itemOutorga)) : ?>
                                            <tr>
                                                <td colspan="6">Não há registros cadastrados.</td>
                                            </tr>
                                        <?php endif ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="logo" style="display:flex; justify-content: center; align-items: center; margin-top: 10px;">
                <img id="logoFooter" src="<?= $baseUrl . GTS_CONFIG_ENV["logo_cinza"] ?>" style="width: 15%;">
            </div>
        </div>
        </div>
    </section>
</body>
<style>
    body {
        font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>';

    }

    .container-box {
        min-height: 100vh;
    }

    .xs-column-reverse {
        display: flex;
        flex-direction: row-reverse;
        margin-top: 30px !important;
    }

    a.link-user {
        color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }

    a.link-user:hover {
        color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }

    .card-box {
        min-height: 100vh;
    }

    .card-body {
        border: 1px solid #e1e1e1;
        border-radius: 8px;
        margin: 3% 6%;
    }

    .btn-voltar:hover {
        background-color: <?= GTS_CONFIG_ENV['primary_color'] ?> !important;
        color: #FFFFFF !important;
    }

    .fa-search {
        font-size: 17px;
        padding: 10px;
    }

    #criteria {
        border: 0 !important;
    }

    .pesquisar {
        border: 1px solid #d7d7d7 !important;
        border-radius: 7px;
        width: 100%;
        display: inline-flex;
        background: none !important;
    }

    th {
        color: #797878 !important;
        text-transform: capitalize !important;
        border-top: 1px solid #d7d7d7 !important;
        border-bottom: 1px solid #d7d7d7 !important;
        background: #FCFCFD !important;
    }

    .nome {
        color: #101828 !important;
    }

    td {
        border-top: 0 !important;
    }

    .containerCheckbox {
        display: block;
        position: relative;
        padding-left: 35px;
        margin-bottom: 12px;
        cursor: pointer;
        font-size: 15px;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    /* Hide the browser's default checkbox */
    .containerCheckbox input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }

    /* Create a custom checkbox */
    .checkmark {
        position: absolute;
        top: 0;
        left: 0;
        height: 20px;
        width: 20px;
        background-color: #ccc;
    }

    @media (min-width:1092px) {
        .login100-form-btn {
            margin-right: 20px;
        }
    }

    @media (max-width: 1091px) {

        .card-header,
        .logo {
            margin-top: 0 !important;
            margin-bottom: 10px;
        }

        .card {
            padding-top: 0 !important;
        }

        .btnSolicitar,
        .xs-column-reverse {
            justify-content: center !important;
        }

        .logoHeader {
            width: 60% !important;
        }

        #logoFooter {
            width: 25% !important;
        }

    }

    @media (max-width: 991px) {
        .card {
            padding-top: 0 !important;
        }

        .card {
            padding: 2% !important;
        }

        #logoFooter {
            width: 35% !important;
        }
    }

    @media (max-width: 491px) {
        .container {
            padding: 0 !important;
        }
    }

    /* Create the checkmark/indicator (hidden when not checked) */
    .checkmark:after {
        content: "";
        position: absolute;
        display: none;
    }

    /* Show the checkmark when checked */
    .containerCheckbox input:checked~.checkmark:after {
        display: block;
    }
</style>
<script>
    document.getElementById("criteria").addEventListener("input", function() {
        var busca = this.value.toLowerCase();
        var tabela = document.getElementById("tableOutorga");
        var linhas = tabela.getElementsByTagName("tr");

        for (var i = 1; i < linhas.length; i++) {
            var linha = linhas[i];
            var colunas = linha.getElementsByTagName("td");
            var linhaVisivel = false;

            for (var j = 0; j < colunas.length; j++) {
                var coluna = colunas[j];

                if (coluna.innerText.toLowerCase().indexOf(busca) > -1) {
                    linhaVisivel = true;
                    break;
                }
            }
            linha.style.display = linhaVisivel ? "" : "none";
        }
    });
</script>