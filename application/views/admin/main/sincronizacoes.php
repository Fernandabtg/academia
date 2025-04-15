<?php $this->load->view('header-mobile'); ?>

<div class="card">
    <div class="card-header">
        <h2 class="titulo-user"><b>Sincronizações</b></h2>
    </div>

    <div class="card-body card-padding" style="text-align: center;">
        <div class="section-1">
            <div class="col-md-4">
            <h4 style="margin-left: 50px;">Para sincronizar todos os itens</h4>
            </div>
            <div class="col-md-7">
                <button class="sincronizacoes btn m-t-10 btn-sync">Sincronização Geral</button>
            </div>
        </div>
        <div class="section-2" style="margin-top:30px;">
            <div class="col-md-3">
                <h4 style="margin-top: 50px;">Sincronização individual</h4>
            </div>
            <div class="col-md-9">
                <button class="instituicoes btn m-t-10 btn-sync">Instituições</button>
                <button class="procedimentos btn m-t-10 btn-sync">Procedimentos</button>
                <button class="convenios btn m-t-10 btn-sync">Convênios</button>
                <button class="planos btn m-t-10 btn-sync">Planos</button>
                <button class="motivos btn m-t-10 btn-sync">Motivos de Cancelamento</button>
                <button class="atendentes btn m-t-10 btn-sync">Atendentes</button>
            </div>
        </div>
        <div class="clearfix"></div>
         
        <div class="div-btns">
            <a href="<?=$this->module->getUrl()?>" class="btn btn-default m-t-10 m-l-10 btnAdd">Voltar</a>
        </div>
      
    </div>
</div>

<script>
   $('.sincronizacoes').click(function() {
        $("#loadCompleto").show();
        var request1 = $.ajax({
            url: baseUrl + "sincronizar-instituicoes",
            type: 'POST',
        });
        var request2 = $.ajax({
            url: baseUrl + "sincronizar-procedimentos",
            type: 'POST',
        });
        var request3 = $.ajax({
            url: baseUrl + "sincronizar-convenios",
            type: 'POST',
        });
        var request4 = $.ajax({
            url: baseUrl + "sincronizar-planos",
            type: 'POST',
        });
        var request5 = $.ajax({
            url: baseUrl + "sincronizar-motivos-cancelamento",
            type: 'POST',
        });        
        var request6 = $.ajax({
            url: baseUrl + "sincronizar-atendentes",
            type: 'POST',
        });    
        $.when(request1, request2, request3, request4, request5, request6).done(function(response1, response2, response3, response4, response5, response6) {
            var errorMessages = "";
            if (response1[0]['status'] === "success" && response2[0]['status'] === "success" && response3[0]['status'] === "success" && response4[0]['status'] === "success" && response5[0]['status'] === "success" && response6[0]['status'] === "success") {
                $("#loadCompleto").hide();  
                    swal({title:"Sucesso!", text:"Sincronizações realizadas com sucesso!", type:"success"}, function () {
                        location.reload();
                    });
            } if (response1[0]['status'] === "error") {
                errorMessages += "Erro 1: " + response1[0]['msg'] + "\n";
            } if (response2[0]['status'] === "error") {
                errorMessages += "Erro 2: " + response2[0]['msg'] + "\n";
            } if (response3[0]['status'] === "error") {
                errorMessages += "Erro 3: " + response2[0]['msg'] + "\n";
            } if (response4[0]['status'] === "error") {
                errorMessages += "Erro 4: " + response2[0]['msg'] + "\n";
            } if (response5[0]['status'] === "error") {
                errorMessages += "Erro 5: " + response2[0]['msg'] + "\n";
            }  if (response6[0]['status'] === "error") {
                errorMessages += "Erro 6: " + response6[0]['msg'] + "\n";
            }

            if (errorMessages !== "") {
                $("#loadCompleto").hide(); 
                swal({title:"Erro!", text:"Erro ao sincronizar: " + errorMessages, type:"error"}, function () {
                        location.reload();
                    });
            }
        }); 
    });
       
    $('.instituicoes').click(function() {
        $("#loadCompleto").show();
        $.ajax({
            url: baseUrl + "sincronizar-instituicoes",
            type: 'POST',
        }).done(function(result) { 
            if (result['status'] === "success") {
                $("#loadCompleto").hide();  
                swal({title:"Sucesso!", text:"Instituições sincronizadas com sucesso!", type:"success"}, function () {
                    location.reload();
                });
            } else {
                $("#loadCompleto").hide(); 
                swal({title:"Erro!", text:"Erro ao sincronizar instituições: " + result['msg'], type:"error"}, function () {
                    location.reload();
                });   
            }
        }).fail(function(result) {
            $("#loadCompleto").hide(); 
            swal({title:"Erro!", text:"Erro ao sincronizar instituições: " + result['msg'], type:"error"}, function () {
                location.reload();
            });   
        });  
    });

    $('.procedimentos').click(function() {
        $("#loadCompleto").show();
        $.ajax({
            url: baseUrl + "sincronizar-procedimentos",
            type: 'POST',
        }).done(function(result) { 
            if (result['status'] === "success") {
                $("#loadCompleto").hide();  
                swal({title:"Sucesso!", text:"Procedimentos sincronizados com sucesso!", type:"success"},function () {
                    location.reload();
                });
            } else {
                $("#loadCompleto").hide(); 
                swal({title:"Erro!", text:"Erro ao sincronizar procedimentos: " + result['msg'], type:"error"},function () {
                    location.reload();
                });   
            }
        }).fail(function(result) {
            $("#loadCompleto").hide(); 
            swal({title:"Erro!", text:"Erro ao sincronizar procedimentos: " + result['msg'], type:"error"},function () {
                location.reload();
            });   
        });  
    });

    $('.convenios').click(function() {
        $("#loadCompleto").show();
        $.ajax({
            url: baseUrl + "sincronizar-convenios",
            type: 'POST',
        }).done(function(result) { 
            if (result['status'] === "success") {
                $("#loadCompleto").hide();  
                swal({title:"Sucesso!", text:"Convenios sincronizados com sucesso!", type:"success"},function () {
                    location.reload();
                });
            } else {
                $("#loadCompleto").hide(); 
                swal({title:"Erro!", text:"Erro ao sincronizar convenios: " + result['msg'], type:"error"},function () {
                    location.reload();
                });   
            }
        }).fail(function(result) {
            $("#loadCompleto").hide(); 
            swal({title:"Erro!", text:"Erro ao sincronizar convenios: " + result['msg'], type:"error"},function () {
                location.reload();
            });   
        });  
    });


    $('.planos').click(function() {
        $("#loadCompleto").show();
        $.ajax({
            url: baseUrl + "sincronizar-planos",
            type: 'POST',
        }).done(function(result) { 
            if (result['status'] === "success") {
                $("#loadCompleto").hide();  
                swal({title:"Sucesso!", text:"Planos sincronizados com sucesso!", type:"success"},function () {
                    location.reload();
                });
            } else {
                $("#loadCompleto").hide(); 
                swal({title:"Erro!", text:"Erro ao sincronizar planos: " + result['msg'], type:"error"},function () {
                    location.reload();
                });   
            }
        }).fail(function(result) {
            $("#loadCompleto").hide(); 
            swal({title:"Erro!", text:"Erro ao sincronizar planos: " + result['msg'], type:"error"},function () {
                location.reload();
            });   
        });  
    });

    $('.motivos').click(function() {
        $("#loadCompleto").show();
        $.ajax({
            url: baseUrl + "sincronizar-motivos-cancelamento",
            type: 'POST',
        }).done(function(result) { 
            if (result['status'] === "success") {
                $("#loadCompleto").hide();  
                swal({title:"Sucesso!", text:"Motivos sincronizados com sucesso!", type:"success"},function () {
                    location.reload();
                });
            } else {
                $("#loadCompleto").hide(); 
                swal({title:"Erro!", text:"Erro ao sincronizar motivos: " + result['msg'], type:"error"},function () {
                    location.reload();
                });   
            }
        }).fail(function(result) {
            $("#loadCompleto").hide(); 
            swal({title:"Erro!", text:"Erro ao sincronizar motivos: " + result['msg'], type:"error"},function () {
                location.reload();
            });   
        });  
    });

    $('.atendentes').click(function() {
        $("#loadCompleto").show();
        $.ajax({
            url: baseUrl + "sincronizar-atendentes",
            type: 'POST',
        }).done(function(result) { 
            if (result['status'] === "success") {
                $("#loadCompleto").hide();  
                swal({title:"Sucesso!", text:"Atendentes sincronizados com sucesso!", type:"success"},function () {
                    location.reload();
                });
            } else {
                $("#loadCompleto").hide(); 
                swal({title:"Erro!", text:"Erro ao sincronizar Atendentes: " + result['msg'], type:"error"},function () {
                    location.reload();
                });   
            }
        }).fail(function(result) {
            $("#loadCompleto").hide(); 
            swal({title:"Erro!", text:"Erro ao sincronizar Atendentes: " + result['msg'], type:"error"},function () {
                location.reload();
            });   
        });  
    });
</script>
<style>
    .bgm-cyan {
        width: 75%;
    }
    @media(max-width: 991px){
        .section-1, .section-2 {
            display: block !important;
        }
        .col-md-4 {
            width: 100%!important;
            text-align: center!important;
            padding: 2%;
        }
        .voltar {
            margin-top: 0!important;
        }
    }

    body {
        font-family: '<?= GTS_CONFIG_ENV['font-roman'] ?>';
    }
    #header, footer {
        display: none;
    }
    #main {
        padding: 20px 0 !important;
    }
    section {
        background-color: #fff;
    }
    .titulo-user {
        font-size: 29px !important;
        font-family: '<?= GTS_CONFIG_ENV['font-bold'] ?>' !important;
        margin-bottom: 8px !important;
    }
   
    .sidebar {
        background: #F6F6F7;
        top: 0px;
        height: 100%;
    }
    .card {
        border-left: 1px solid #E4E7EC;
        box-shadow: none !important;
    }
    .titulo-user {
        margin-top: 20px !important;
        border-bottom: 1px solid #E4E7EC;
        padding-bottom: 15px;
        width: 90%;
        padding-left: 30px;
    }
    .btn-sync {
        font-size: 18px !important;
        background-color: <?= GTS_CONFIG_ENV['primary_color']?> !important;
        color: #FFFFFF !important;
        width: 250px;
    }
    .btn-sync:hover {
        background-color: #FFFFFF !important;
        border: 1px solid <?= GTS_CONFIG_ENV['primary_color']?>;
        color: <?= GTS_CONFIG_ENV['primary_color']?> !important;
    }
    .btn {
        font-size: 16px;
        padding: 7px 25px;
        height: 45px;
        border-radius: 10px;
        text-transform: capitalize;
        margin-left: 10px;
    }
    .section-1, .section-2 {
        border-bottom: 1px solid #E4E7EC;
        display: flex;
        padding-bottom: 40px;
    }
    .btnAdd {
        font-size: 18px;
        background-color: #FFFFFF !important;
        border: 1px solid <?= GTS_CONFIG_ENV['primary_color']?>;
        color: <?= GTS_CONFIG_ENV['primary_color']?> !important;
    }
    .btnAdd:hover {
        background-color: <?= GTS_CONFIG_ENV['secondary_color']?> !important;
        color: #FFFFFF!important;
    }
    #header-mobile {
        display: none;
    }
    .card-body {
        margin: 0px 150px 0px 30px;
    }
    .div-btns {
        display: flex;
        justify-content: flex-end;
        padding: 20px;
        border-top: 1px solid #E4E7EC;
    }
    @media(max-width: 1280px) {
        #main, #content, .container {
          padding: 0 !important;
        }
        #header-mobile {
            display: block !important;
        }
    }
    @media(max-width: 1204px) {
        .card {
            margin-top: 20px;
        }
        .section-1{            
            width: 100%;
            align-items: center;
            justify-content: center;
        }
        .section-1 h4{
            margin-left: 0 !important;
        }
        .section-2{
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: center;    
        }
        .card-body {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 0 0;            
            padding: 0 !important;
        }
    }
  
</style>