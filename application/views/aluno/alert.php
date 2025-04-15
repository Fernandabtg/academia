<?php if (isset($requestMessage) && $requestMessage["status"] !== null) : ?>
    <div id="alert_default" class="alert alert-<?= $requestMessage['class'] ?>	alert-dismissible" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
        <b class="f-16"><?= $requestMessage['subject'] ?></b> <span class="f-15"><?= $requestMessage['message'] ?></span>
    </div>
<?php endif ?>

<style>
    .alert-success {
        color: #fff;
        background-color: <?= GTS_CONFIG_ENV['primary_color']?>;
    }
</style>