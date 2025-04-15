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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>

<body>
    <div class="card" style="padding: 3% 10%; margin:0!important;background:<?= GTS_CONFIG_ENV['primary_color'] ?>">
        <div class="card" style="padding: 3% 10%; margin:0!important;background:<?= GTS_CONFIG_ENV['primary_color'] ?>">
            <div class="card-header" style="background:#FFF;border-radius: 20px;border-bottom-right-radius: 0px; margin-bottom: 20em;">
                <h4><i class="fas fa-user"></i> Perfil do Prestador</h4>

                <div class="card-body card-padding">

                    <div class="container">
                        <form role="form" id="formOutorga" action="<?= base_url() ?>prestador/salvar-perfil/<?= $object->getPrestador()->getId() ?>" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="idPrestador" id="idPrestador" value="<?= isset($object) ? $object->getPrestador()->getId() : "" ?>">
                            <div class="form-group">
                                <div class="table-responsive m-t-10">
                                    <div class="profile-picture">
                                        <?php if ($object->getPrestador()) : ?>
                                            <div class="biografia">
                                                <h1 style="font-size: 23px;"><?= $object->getPrestador()->getName(); ?></h1>
                                                <h4><?= $object->getPrestador()->getTipoPrestador()->getNome(); ?></h4><br />

                                                <div class="p-0 fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-preview thumbnail" data-trigger="fileinput">
                                                        <?php if ($object->getPrestador()->getFotoPerfil() != null && $object->getPrestador()->getFotoPerfil() != '') : ?>
                                                            <img id="perfil" src="<?= base_url() . $object->getPrestador()->getFotoPerfil(); ?>">
                                                        <?php else : ?>
                                                            <div class="fas fa-user" style="padding-top: 15%;color: #c2bbbb;font-size:130px;"></div>
                                                        <?php endif; ?>
                                                    </div>

                                                    <div class="text-center">
                                                        <span class="btn btn-info btn-file" style="background-color:<?= GTS_CONFIG_ENV['secondary_color'] ?>; color: #FFF; position: initial;">
                                                            <span class=" fileLab">ALTERAR FOTO</span>
                                                            <input type="file" name="foto_perfil" id="foto_perfil" class="arquivo_change" nomeArquivo="Foto Perfil">
                                                        </span>
                                                    </div>
                                                </div>
                                            <?php endif; ?>

                                            </div><br /><br />


                                            <div class="col-md-12">
                                                <div class="form-group fg-line">
                                                    <label id="labelEmail" for="title" style="font-size: 16px;">Biografia</label><br />
                                                    <textarea maxlength="500" class="bio" name="biografia" <?= getRetryInput('bio') ?> value="<?= $object->getPrestador()->getBiografia() != null ? $object->getPrestador()->getBiografia() : null ?>"><?= $object->getPrestador()->getBiografia() != null ? $object->getPrestador()->getBiografia() : "" ?></textarea>
                                                </div>
                                            </div>
                                    </div>
                                </div>


                            </div>
                            <div class="row text-center">
                                <div class="clearfix"></div>
                                <div class="row">
                                    <a href="<?= $this->module->getUrl() ?>" class="btn btn-default m-t-10 m-l-10">Voltar</a>
                                    <button type="submit" class="btn m-t-10 m-l-10 button-style" style="background-color: <?= GTS_CONFIG_ENV["secondary_color"] ?>; color: #FFF;font-size: 18px;" id="">Avançar </button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<style>
    .container {
        text-align: center;
    }

    #header {
        position: relative !important;
    }

    a.link-user {
        color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }

    a.link-user:hover {
        color: <?= GTS_CONFIG_ENV['primary_color'] ?>;
    }

    .profile-picture {
        margin-right: 20px;
    }

    .profile-picture {
        width: 180px;
        height: 180px;
        border-radius: 50%;
        display: contents;
    }

    .bio {
        text-align: center;
    }

    .bio h1 {
        font-size: 24px;
        margin-bottom: 10px;
    }

    .imagem {
        font-size: 100px;
        border: 5px solid #999797;
        padding: 7%;
        color: #999797;
        border-radius: 200%;
    }

    .bio p {
        font-size: 16px;
    }

    @media (max-width: 701px) {

        .card-header,
        .anexos {
            width: 100% !important;
        }

        .card-anexos {
            display: inline-block !important;
        }

        .card {
            width: 100% !important;
            padding: 3% 1% !important;
        }

        .card .card-body.card-padding,
        .container {
            padding: 0 !important;
        }
    }

    .fileinput-preview,
    #perfil {
        width: 180px !important;
        height: 180px !important;
        border-radius: 50%;
        margin-top: 0 !important;
        object-fit: cover;
    }

    .bio {
        width: 80%;
        height: 80px;
        border: 1px solid #b9b7b7;
        border-radius: 10px;
        border-bottom-right-radius: 0;
    }

    @media (max-width: 701px) {

        .card-header,
        .anexos {
            width: 94% !important;
            margin-left: 3%;
        }
    }
</style>