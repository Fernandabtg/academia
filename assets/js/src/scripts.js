var isMobile = {
    Android: function () {
        return navigator.userAgent.match(/Android/i);
    },
    BlackBerry: function () {
        return navigator.userAgent.match(/BlackBerry/i);
    },
    iOS: function () {
        return navigator.userAgent.match(/iPhone|iPad|iPod/i);
    },
    Opera: function () {
        return navigator.userAgent.match(/Opera Mini/i);
    },
    Windows: function () {
        return navigator.userAgent.match(/IEMobile/i) || navigator.userAgent.match(/WPDesktop/i);
    },
    any: function () {
        return (isMobile.Android() || isMobile.BlackBerry() || isMobile.iOS() || isMobile.Opera() || isMobile.Windows());
    }
};

function toDouble(string){

    string = string.replace(/\./g, '');
    string = string.replace(/,/g, '.');


    return parseFloat(string);

}





function PreviewEndereco() {

    pdffile=document.getElementById("endereco_titular").files[0];
    pdffile_url=URL.createObjectURL(pdffile);
    $('#viewerEndereco').attr('src',pdffile_url);
}


function PreviewCpf() {

    pdffile=document.getElementById("cpf_titular").files[0];
    pdffile_url=URL.createObjectURL(pdffile);
    $('#viewerCpf').attr('src',pdffile_url);
}


if($('input[name="TermosCondicoes"]').length){
    $('#wizard_container').on('submit', function(e){
        if(!$('input[name="TermosCondicoes"]').prop('checked')){
            return alert("Por favor, confirme os termos e condições deste formulário.");
        }
    });
}

$('.MostrarComparecer').on('change', function(e){


    $('#mostrarComparecerModal').hide();
    $('input[name^="rad_"]:checked').each(function(i, html) {

       if($(html).val() == "sim"){
        $('#mostrarComparecerModal').show();
       }

    });

});


var delay = (function(){
    var timer = 0;
    return function(callback, ms){
        clearTimeout (timer);
        timer = setTimeout(callback, ms);
    };
})();

function number_format(number, decimals, dec_point, thousands_point) {

    if (number == null || !isFinite(number)) {
        throw new TypeError("number is not valid");
    }

    if (!decimals) {
        var len = number.toString().split('.').length;
        decimals = len > 1 ? len : 0;
    }

    if (!dec_point) {
        dec_point = '.';
    }

    if (!thousands_point) {
        thousands_point = ',';
    }

    number = parseFloat(number).toFixed(decimals);

    number = number.replace(".", dec_point);

    var splitNum = number.split(dec_point);
    splitNum[0] = splitNum[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousands_point);
    number = splitNum.join(dec_point);

    return number;
}

/*  Wizard */
jQuery(function ($) {
    "use strict";


    $("#cpf").mask("999.999.999-99");
    $(".cep").mask("99999-999");
    $(".classeAltura").mask("9.99");
    $(".cepResi").mask("99999-999");
    $("#data_nascimento").mask("99/99/9999");
    $(".data_nascimento").mask("99/99/9999");
    $(".data_nascimento_dependente").mask("99/99/9999");
    $(".cpf").mask("999.999.999-99");
    $(".celular").mask("(99)9-9999-9999");
    $(".telefoneContato").mask("(99)9-9999-9999");
    $(".telefone").mask("(99)9-9999-9999");
    $("#telefone").mask("(99)9-9999-9999");
    $(".telefoneFixo").mask("(99)9999-9999");
    $(".nCarteira").mask("00589999999999999");
    $(".rg").mask("99999999999",{autoclear: false});
    $(".crm").mask("SSS/SS 999999");

    $('.cepSegundo').on('blur', function(event){
        var cep = $(this).val().replace(/\D/gi, '');

        if(cep.length == 8){

            $.ajax({
                url: 'https://viacep.com.br/ws/'+cep+'/json/',
                type: 'GET',
                dataType: 'json'
            })
            .done(function(resultado) {
                
                if(resultado.erro){
                    return;
                }
                
                $('#corresLogradouro').val(resultado.logradouro);
                $('#corresCidade').val(resultado.localidade);
                $('#corresBairro').val(resultado.bairro);
                $('#corresEstado').val(resultado.uf);
            })
            .always(function() {
            });
        }
    }); 


    if($("#modelo03-mueu_").length){

        $("#modelo03-mueu_").scroller({
           itens: '.itens',
           item: '.item',
           navAnterior: '.slideme-control-nav-back, .voltar',
           navAvancar: '.slideme-control-nav-next, .avancar'
        });
    }


    if($('.preview').length && $('.preview:visible').length){
        $('.preview:visible').each(function(i, html) {

            $('#'+$(html).attr('data-id')).prop('required', false);

            $(html).on('click', function(e){
                $('#previewFile').attr('src',$(html).attr('data-caminho-arquivo'));
            });
        });
    }

    if($('.clear').length && $('.clear:visible').length){
        $('.clear:visible').each(function(i, html) {

            $('.clear').on('click', function(e){

               var id = $(this).attr('data-id');
               $($('input[id="'+id+'"]')).prop('required', true);
               $(this).parent().parent().prev().hide();
               $(this).parent().parent().hide();

            });

        });
    }

    $('.mostrarCarteira').on('ifChecked', function(e){
        var val = $(this).val();
        var key = $(this).attr('data-key');
        if (val == 1) {
            $('.AbrirCarteira'+key).show();
            $('input[name="nCarteira['+key+']"]').addClass('required');
        } else {
            $('input[name="nCarteira['+key+']"]').removeClass('required');
            $('.AbrirCarteira'+key).hide();
        }

    });

    $('.mostraDatas').on('ifChecked', function(e){
        var val = $(this).val();
        var key = $(this).attr('data-key');
        if (val == 1) {
            $(".dataSaidaEntrada"+key).prev().next().show();
            $('input[name="data_entrada['+key+']"]').addClass('required');

        } else {
            $('input[name="data_entrada['+key+']"]').removeClass('required');
            $(".dataSaidaEntrada"+key).prev().next().hide();
        }

    });

    


    if($('.arquivo_change').length){


        $('.arquivo_change').on('change', function(e){

            $(this).prop('required', true);

            var input = e.target;

            var that = this;

            var allowed_file_size = 4000000; //4 MB allowed file size
            var minimum_file_size = 10000;
            var allowed_file_types  = ['image/png', 'image/jpeg', 'image/pjpeg', 'application/pdf']; //Allowed file types


            if (input.files && input.files[0]) {

                var reader = new FileReader();

                var fileType = '';

                reader.onload = function(e) {


                    $(that).parent().next().text(input.files[0].name);

                    $(that).parent().next().next().show();

                    $(that).parent().next().next().find('.clear').unbind('click');
                    $(that).parent().next().next().find('.clear').on('click', function (e) {
                       $(that).val('');
                       $(that).parent().next().text('');
                       $(that).parent().next().next().hide();
                       $(that).parent().next().next().hide();
                    });

                    $(that).parent().next().next().find('.preview').unbind('click');
                    $(that).parent().next().next().find('.preview').on('click', function (e) {

                        var pdffile = input.files[0];
                        var pdffile_url = URL.createObjectURL(pdffile);
                        $('#previewFile').attr('src',pdffile_url);
                    });

                };

                if(input.files[0].size > allowed_file_size){
                    return alert("Apenas arquivos com no máximo 4MB podem ser enviados.", 'user');
                }
                if(input.files[0].size < minimum_file_size){
                    return alert("Apenas arquivos com no mínimo 10kb podem ser enviados.", 'user');
                }

                if(allowed_file_types.indexOf(input.files[0].type) === -1){ //check unsupported file
                    return alert( input.files[0].name + " não possui um tipo de arquivo permitido. Utilize png, jpeg ou jpg", 'user');
                }

                if(input.files[0].name.toLowerCase().includes('jfif')){
                //    $(this).val(null);
                    return alert("Arquivos jfif não são permitidos, por favor utilize jpeg.", 'user');
                }

                fileType = input.files[0].type;

                reader.readAsDataURL(input.files[0]);
            }

        });

    }

    $('input[name="tipoPlano"]').on('ifChecked', function(e){

        $('.simulacao, .sticky-bot-planos').hide();
        $('#concluir').fadeOut();
        $('.acomodacoes').fadeOut();
        $('.servicos-adicionais').fadeOut();

        $('.plano-selecionado').removeClass('plano-selecionado');

        $('#acomodacao').text('');
        $('#servicosAdicionais').text('------');
        $('#valorTotal').text();

        $('.acomodacao-selecionada').removeClass('acomodacao-selecionada');
        $('input[name="tipoAcomodacao"]:checked').parent().removeClass('checked');
        $('input[name="tipoAcomodacao"]:checked').prop('checked', false).removeClass('checked');
        $('#detalhes').hide();

        // $('#left_form_planos').css('height', $('.main').height()+'px');

        $(this).parent().parent().addClass('plano-selecionado');

        if($(this).val().toLowerCase() == 'plano pleno'){

            $('.mostraCoparticipacaoPlanoMax').hide();
            $('.mostraCoparticipacaoPlanoParticipativoVip').hide();
            $('.mostraCoparticipacaoPlanoPleno').show();
            $('.mostraCoparticipacaoPlanoVipMaster').hide();

        } else if($(this).val().toLowerCase() == 'plano max') {

            $('.mostraCoparticipacaoPlanoPleno').hide();
            $('.mostraCoparticipacaoPlanoMax').show();
            $('.mostraCoparticipacaoPlanoParticipativoVip').hide();
            $('.mostraCoparticipacaoPlanoVipMaster').hide();

        } else if($(this).val().toLowerCase() == 'plano vip master') {


            $('.mostraCoparticipacaoPlanoPleno').hide();
            $('.mostraCoparticipacaoPlanoMax').hide();
            $('.mostraCoparticipacaoPlanoVipMaster').show();
            $('.mostraCoparticipacaoPlanoParticipativoVip').hide();

  
        } else {


            $('.mostraCoparticipacaoPlanoPleno').hide();
            $('.mostraCoparticipacaoPlanoMax').hide();
            $('.mostraCoparticipacaoPlanoVipMaster').hide();
            $('.mostraCoparticipacaoPlanoParticipativoVip').show();

        }

        consultaAcomodacoes();

    });

    function consultaAcomodacoes(){

        $('#concluir').fadeOut();
        $("#loader_form").fadeIn();
        $('.servicos-adicionais').fadeOut();


        var valorPlanoSelecionado = $('input[name="tipoPlano"]:checked').attr('data-value');
        var nomePlanoSelecionado = $('input[name="tipoPlano"]:checked').attr('data-title');
        var classePlanoSelecionado = $('input[name="tipoPlano"]:checked').attr('data-classe');

        if(typeof valorPlanoSelecionado == 'undefined'){

            $('input[name="tipoAcomodacao"]:checked').parent().removeClass('checked');
            $('input[name="tipoAcomodacao"]:checked').prop('checked', false).removeClass('checked');


            $('#nomePlano').text('');
            $('#acomodacao').text('');
            $('#servicosAdicionais').text('------');
            $('#valorTotal').text();
            $('#detalhes').hide();

            return;
        }

        $('#nomePlano').text(nomePlanoSelecionado);
        $('#nomePlanoModal').text(nomePlanoSelecionado);
        $('.acomodacoes').fadeIn();
        $('.acomodacao').show();
        $('.acomodacao:not(.'+classePlanoSelecionado+')').hide();

        $("#loader_form").fadeOut();


        setTimeout(function(){
            $('html, body').animate({
                scrollTop: $(".acomodacoes").offset().top - 40
            }, 1000);
        }, 500);
    }


    $('input[name="tipoAcomodacao"]').on('ifChecked', function(e){

        $('.acomodacao-selecionada').removeClass('acomodacao-selecionada');


        $(this).parent().parent().addClass('acomodacao-selecionada');
        consultaServicosAdicionais();

        $('.simulacao, .sticky-bot-planos').fadeIn();
    });

    function consultaServicosAdicionais(){

        $("#loader_form").fadeIn();

        var valorTipoAcomodacaoSelecionado = $('input[name="tipoAcomodacao"]:checked').attr('data-value');
        var nomeTipoAcomodacaoSelecionado = $('input[name="tipoAcomodacao"]:checked').attr('data-title');

        var valorPlanoSelecionado = $('input[name="tipoPlano"]:checked').attr('data-value');
        var nomePlanoSelecionado = $('input[name="tipoPlano"]:checked').attr('data-title');



        if(typeof valorTipoAcomodacaoSelecionado == 'undefined'){

            $('#acomodacao').text('');
            $('#servicosAdicionais').text('------');
            $('#valorTotal').text();
            $('#detalhes').hide();
            $("#loader_form").fadeOut();

            return;
        }

        $('#acomodacao').text(nomeTipoAcomodacaoSelecionado);
        $('#acomodacaoModal').text(nomeTipoAcomodacaoSelecionado);

        valorTipoAcomodacaoSelecionado = toDouble(valorTipoAcomodacaoSelecionado);
        valorPlanoSelecionado = toDouble(valorPlanoSelecionado);

        var valorTotal = valorPlanoSelecionado + valorTipoAcomodacaoSelecionado;


        var servicosAdicionais = [{}];

        // $('input[name*="adicional_"]:checked').length


        $('#valorTotal').html('R$ '+number_format(valorTotal, 2, ',', '.')+'<em style="font-size: 16px"> /mês</em>'+'<em style="display:block;font-size: 16px; margin-top: -20px;">+ coparticipações</em>');


        $('#valorTotalModal').html('R$ '+number_format(valorTotal, 2, ',', '.'));
        $('#nomePlanoModal').text(nomePlanoSelecionado);
        $('#acomodacaoModal').text(nomeTipoAcomodacaoSelecionado);

        $('#detalhes').show();
        $('.servicos-adicionais').fadeIn();
        $("#loader_form").fadeOut();


        console.log(objPropostaBeneficiarios);
        //Atualiza modal de detalhes
        if(typeof objPropostaBeneficiarios != 'undefined'){
            var idTipoAcomodacao = $('input[name="tipoAcomodacao"]:checked').attr('id');
            console.log(idTipoAcomodacao);
            var objPrecos = objPropostaBeneficiarios[idTipoAcomodacao];

            if(typeof objPrecos != 'undefined'){

                for(var benefId in objPrecos){

                    $('#valorTotalBenef_'+benefId).text('R$ '+number_format(objPrecos[benefId], 2, ',','.'));
                    $('#valorBenef_'+benefId).text('R$ '+number_format(objPrecos[benefId], 2, ',','.'))

                }
            }

        }


        setTimeout(function(){
            $('html, body').animate({
                scrollTop: $('.servicos-adicionais').offset().top - 40
            }, 1000);
        }, 500);


        $('#concluir').fadeIn();
    }


    $('[data-tooltip]').tooltip();

    $(".abrir_dados").click(function(){
        $(".beneficiario_"+$(this).attr('data-key')).toggle();
    });


    $('.mostraText').on('click', function (e) {
        var val   = $(this).attr('data-2');

        if (val) {
            var test = '#textEscondido_' + val;
           $($('input[id="'+val+'"]')).parent().next().show();
           $($('textarea[id="'+val+'"]')).addClass('required');

        }

    });



    $('.apagarEnd').hide();

    $('.mostrarEnd').on('ifChecked', function(e){
        var val = $(this).val();
        var key = $(this).attr('data-key');

        if (val == 'sim') {

            $('.apagarEnd'+key).hide();

            // $('input[name="data_entrada['+key+']"]').addClass('required');

        } else {
            // $('input[name="data_entrada['+key+']"]').removeClass('required');
            // $('input[name="cep['+key+']"]').addClass('required');

            $('.apagarEnd'+key).show();
        }

    });

    $('.mostrarEndResid').on('ifChecked', function(e){
        var val = $(this).val();
        var key = $(this).attr('data-key');
        if (val == 'nao') {
            $(".endResidencia"+key).show();
        } else {
            $(".endResidencia"+key).hide();
        }

    });


    $('.esconderText').on('click', function (e) {
        var val   = $(this).attr('data-2');
        if (val) {
            var test = '#textEscondido_' + val;
           $($('input[id="'+val+'"]')).parent().next().hide();
           $('input[id="'+val+'"]').removeClass('required');
        }

    });

    if(!isMobile.any()){

        if($("#sticker").length){

            $("#sticker").sticky({topSpacing:0});
        }

        if($('#sticker_plano').length){
            $("#sticker_plano").sticky({topSpacing:0});
        }
    }


    $('.cpf').on('blur', function(){

        if($(this).val() == ''){
            return;
        }

        if(!validaCpf($(this).val())){
            $(this).val('');
            $(this)[0].focus();

            $('#statusEnviarAjaxcpf').text('CPF inválido');
        }
    });


    $('.rg').on('blur', function(){

        if($(this).val() == ''){
            return;
        }

        $(this).val($(this).val().replace(/\D/g,''));

        if($(this).val() == ''){
            $(this)[0].focus();
        }

    });


    $('.classePeso').on('blur', function(event){
     

        var valor = $(this).val();
        valor = valor.replace(/\,/g, '.');
        valor = parseFloat(valor);


        if(isNaN(valor)){

            $("#statusPeso").fadeIn(90);
            $('#statusPeso').text('O peso pode ter apenas um valor entre 1 e 200kg.');
            $("#statusPeso").fadeOut(4000);

            return $(this).val('');
        }

        $(this).val(valor);

        if (valor >= 200 || valor <= 1) {

            $("#statusPeso").fadeIn(90);
            $('#statusPeso').text('O peso pode ter apenas um valor entre 1 e 200kg.');
            $("#statusPeso").fadeOut(4000);

            return $(this).val('');
        }

        calculaImc($(this).attr('data-id'));

    });

    function calculaImc(idBenef){



        var altura = $(".classeAltura[data-id='"+idBenef+"']").val();
        var pesoBenef = $(".classePeso[data-id='"+idBenef+"']").val();


        if(pesoBenef && parseInt(pesoBenef) > 0 && altura && parseFloat(altura)){
            pesoBenef = parseInt(pesoBenef);
            altura = parseFloat(altura);
            var imc = pesoBenef / (altura * altura);

            $(".imc[data-id='"+idBenef+"']").val(number_format(imc, 2, '.', '') + ' - ' + getValorTabelaImc(imc));


        }
    }

    function getValorTabelaImc(imc){

        if(imc < 17){ return 'Muito abaixo do peso'; }

        if(imc >= 17 && imc <= 18.49){ return 'Abaixo do peso'; }

        if(imc >= 18.5 &&  imc <= 24.99){ return 'Peso normal'; }
        if(imc >= 25   &&  imc <= 29.99){ return 'Acima do peso'; }
        if(imc >= 30   &&  imc <= 34.99){ return 'Obesidade I'; }
        if(imc >= 35   &&  imc <= 39.99){ return 'Obesidade II (severa)'; }
        if(imc >= 40){ return 'Obesidade III (mórbida)'; }

    }



    $('.classeAltura').on('blur', function(event){
        var valor =  $(this).val();

        if (valor >= 2.50) {
            $("#statusAltura").fadeIn(90);
            $('#statusAltura').text('Altura maxima de 2,50 m.');
            $(this).val("");
            $("#statusAltura").fadeOut(4000);
        }

        calculaImc($(this).attr('data-id'));
    });




    $('#myCarousel').owlCarousel({
        loop:true,
        margin:5,
        responsiveClass:true,
        responsive:{
            0:{
                items:1,
                nav:true
            },
            600:{
                items:3,
                nav:true
            },
            1000:{
                items:5,
                nav:false,
                loop:false
            }
        }
    });




    $('.cep').on('blur', function (event) {
        var cep = $(this).val().replace(/\D/gi, '');

        var key = $(this).attr('data-key');

        var validaCidade = $(this).attr('data-valida-cidade');

        var that = this;

        if (cep.length == 8) {

            $.ajax({
                    url: 'https://viacep.com.br/ws/' + cep + '/json/',
                    type: 'GET',
                    dataType: 'json'
                })
                .done(function (resultado) {

                    if (resultado.erro) {

                        $(that).val('');
                        $(that)[0].focus();

                        if(!key){

                            $('.endereco').val('');
                            $('.bairro').val('');
                            $('.cidade').val('');
                            $('.estado').val('');

                        } else {

                            $('.endereco'+key).val('');
                            $('.bairro'+key).val('');
                            $('.cidade'+key).val('');
                            $('.estado'+key).val('');
                        }

                        return alert('Não consegui encontrar este CEP, por favor, informe um cep corretamente para prosseguir com esta operação.');
                    }

                    if(typeof validaCidade != 'undefined' && typeof cidade_referencia != 'undefined'){

                        var cidadeTratada = resultado.localidade.trim().toLowerCase().replace(/\s/g, '');
                        var cidadeReferenciaTratada = cidade_referencia.trim().toLowerCase().replace(/\s/g, '');


                        if(cidadeTratada != cidadeReferenciaTratada){

                            $(that).val('');
                            $(that)[0].focus();


                            if(!key){

                                $('.endereco').val('');
                                $('.bairro').val('');
                                $('.cidade').val('');
                                $('.estado').val('');

                            } else {

                                $('.endereco'+key).val('');
                                $('.bairro'+key).val('');
                                $('.cidade'+key).val('');
                                $('.estado'+key).val('');
                            }

                            return alert('O cep do titular precisa ser da cidade de '+cidade_referencia);
                        }
                    }


                    if(!key){

                        $('.endereco').val(resultado.logradouro);
                        $('.bairro').val(resultado.bairro);
                        $('.cidade').val(resultado.localidade);
                        $('.estado').val(resultado.uf);

                    } else {

                        $('.endereco'+key).val(resultado.logradouro);
                        $('.bairro'+key).val(resultado.bairro);
                        $('.cidade'+key).val(resultado.localidade);
                        $('.estado'+key).val(resultado.uf);
                    }
                })
                .always(function () {});
        }
    });

     $('.cepResi').on('blur', function (event) {
        var cep = $(this).val().replace(/\D/gi, '');
        var that = this;

        var key = $(this).attr('data-key');

        if (cep.length == 8) {

            $.ajax({
                    url: 'https://viacep.com.br/ws/' + cep + '/json/',
                    type: 'GET',
                    dataType: 'json'
                })
                .done(function (resultado) {


                    if (resultado.erro) {

                        $(that).val('');
                        $(that)[0].focus();

                        if(!key){

                            $('.enderecoResi').val('');
                            $('.bairroResi').val('');
                            $('.cidadeResi').val('');
                            $('.estadoResi').val('');

                        } else {

                            $('.enderecoResi'+key).val('');
                            $('.bairroResi'+key).val('');
                            $('.cidadeResi'+key).val('');
                            $('.estadoResi'+key).val('');
                        }

                        return alert('Não consegui encontrar este CEP, por favor, informe um cep corretamente para prosseguir com esta operação.');
                    }

                    if(!key){
                        $('.enderecoResi').val(resultado.logradouro);
                        $('.bairroResi').val(resultado.bairro);
                        $('.cidadeResi').val(resultado.localidade);
                        $('.estadoResi').val(resultado.uf);
                    } else {
                        $('.enderecoResi'+key).val(resultado.logradouro);
                        $('.bairroResi'+key).val(resultado.bairro);
                        $('.cidadeResi'+key).val(resultado.localidade);
                        $('.estadoResi'+key).val(resultado.uf);
                    }
                })
                .always(function () {});
        }
    });

    if($('#adicionar_dependente').length){

        $('#adicionar_dependente').click(function() {
            /* Act on the event */

            if($('input[name="nome_dependente[]"]').length <= 5){

                $('#dependentes').append($('#dependente_layout').html());

                setTimeout(function(){

                    remover();
                    rodarMascaras();

                    $('input[name="nome_dependente[]"]:visible').each(function(){

                        $(this).rules("add", {
                          required: true,
                          messages: {
                            required: 'Campo obrigatório'
                          }
                        });

                    });

                    $('input[name="data_nascimento_dependente[]"]:visible').each(function(){

                        $(this).rules("add", {
                          required: true,
                          messages: {
                            required: 'Campo obrigatório'
                          }
                        });

                    });

                }, 300);

            } else {
                alert('Você só pode adicionar 5 dependentes em um plano.');
            }
        });


        function remover(){
            $('.remover_dependente').click(function(){
                $(this).parent().parent().parent().remove();
            })
        }

        remover();

        function rodarMascaras(){
            $('input[name="data_nascimento_dependente[]"]').mask('99/99/9999');
        }

        rodarMascaras();

    }


    var flagRodouAjax = false;


    $("#wizard_container").wizard({
        stepsWrapper: "#wrapped",
        submit: ".submit",

        beforeSelect: function (event, state) {
            if ($('input#website').val().length != 0) {
                return false;
            }

            //console.log("entrou no wize");
            if (!state.isMovingForward)
                return true;

            var inputs = $(this).wizard('state').step.find(':input');

            var valid = !inputs.length || !!inputs.valid();

            if(!valid){
                return false;
            }

            return true;

/**/

        }, afterSelect: function(event, state){
            flagRodouAjax = false;
        }
    }).validate({
        ignore: '.ignore,:hidden',
        rules :{
            tipoPlano: 'required',
            tipoAcomodacao: 'required',
            email: { required: true, email: true },
            celular: 'required',
            nome_titular: 'required',
            data_nascimento_titular: 'required',
            donoPlano: 'required',
            password: 'required',
            emailsenha: 'required',
            cpf: 'required'
        },
        messages: {
            tipoPlano: 'A escolha de um tipo de plano é obrigatória',
            tipoAcomodacao: 'A escolha de um tipo de acomodação é obrigatória',
            email : {
                required: 'E-email obrigatório',
                email: 'Insira um email válido'
            },
            celular: {
                required: 'Celular obrigatório'
            },
            nome_titular: 'Nome do titular obrigatório',
            data_nascimento_titular: 'Data de nascimento do titular obrigatória',
            donoPlano: 'Informe se esse plano é para você ou não',
            emailsenha: 'Campo obrigatório'
        },
        errorPlacement: function (error, element) {

            if (element.is(':radio') || element.is(':checkbox')) {

                if(element.name == 'donoPlano'){
                    error.addClass('donoPlano');
                }

                error.insertBefore(element.next());
            } else if(element.prop('nodeName') == 'SELECT'){

                $(error).addClass('error-select');
                error.insertAfter(element.parent());

            } else {

                $(error).addClass('error-input');
                error.insertAfter(element);
            }
        },
        submitHandler: function(form){
            if($(form).attr('name') != "formPerguntas"){
                $('button[type="submit"]').prop('disabled', true).addClass('carregando').text('Enviando...');
                $(form)[0].submit();
            }
        }
    });
    //  progress bar
    $("#progressbar").progressbar();

    // $("#wizard_container").wizard({
    //     afterSelect: function (event, state) {
    //         $("#progressbar").progressbar("value", state.percentComplete);
    //         $("#location").text("(" + state.stepsComplete + "/" + state.stepsPossible + ")");
    //     }
    // });



    /* Submit loader mask */
    $('form').on('submit',function() {
        var form = $(this);

        if(form){
            form.validate();

            if (form.valid() && form.attr('name') != "formPerguntas") {
                $("#loader_form").fadeIn();
            }
        }
    });


    if($('form[name="formPerguntas"]').length){
        $('form[name="formPerguntas"]').on('submit', function(e){
            e.preventDefault();


            var names_inputs = {};

            $('input[name^="rad"]').each(function(e){
                if(typeof names_inputs[$(this).attr('name')] !== 'undefined' &&  names_inputs[$(this).attr('name')] == true){
                    return;
                }

                names_inputs[$(this).attr('name')] = $(this).prop('checked');
            });

            var count_marcados = 0;
            var total = 0;

            for(var i in names_inputs){
                if(names_inputs[i]){
                    count_marcados++;
                }

                total++;
            }



            if(total > count_marcados){

                var restante =  total - count_marcados;

                if(restante > 1){
                    return alert('Por favor, responda todas as questões da declaração de saúde. Restam '+restante+' questões.');
                } else {
                    return alert('Por favor, responda todas as questões da declaração de saúde. Resta uma questão.');
                }
            }

            if($('input[name="aceitoDeclaro"]:checked').length < 1){
                return alert('Informe se você solicitou ou não a presença de um médico Orientador Samaritano Saúde.');
            }

            if($('textarea[id^="descricao_"]:not(:hidden)').length > 0){
                var invalidCount = 0;

                $('textarea[id^="descricao_"]:not(:hidden)').each(function(i, html){
                    if($(html).val() == null || $(html).val().trim() == ""){
                        invalidCount++;
                    }
                });

                if(invalidCount > 0){
                    return alert('Você marcou SIM em '+invalidCount+' pergunta(s), para continuar, por favor, especifique e detalhe no campo de "Especificar".');
                }
            }

            $("#loader_form").fadeIn();
            $('button[type="submit"]').prop('disabled', true).addClass('carregando').text('Enviando...');

            $('form[name="formPerguntas"]')[0].submit();
        });
    }



    /*

        MAIN.JS

    */

    var overlayNav = $('.cd-overlay-nav'),
        overlayContent = $('.cd-overlay-content'),
        navigation = $('.cd-primary-nav'),
        toggleNav = $('.cd-nav-trigger');

    //inizialize navigation and content layers
    layerInit();
    $(window).on('resize', function(){
        window.requestAnimationFrame(layerInit);
    });

    //open/close the menu and cover layers
    toggleNav.on('click', function(){
        if(!toggleNav.hasClass('close-nav')) {
            //it means navigation is not visible yet - open it and animate navigation layer
            toggleNav.addClass('close-nav');

            overlayNav.children('span').velocity({
                translateZ: 0,
                scaleX: 1,
                scaleY: 1,
            }, 500, 'easeInCubic', function(){
                navigation.addClass('fade-in');
            });
        } else {
            //navigation is open - close it and remove navigation layer
            toggleNav.removeClass('close-nav');

            overlayContent.children('span').velocity({
                translateZ: 0,
                scaleX: 1,
                scaleY: 1,
            }, 500, 'easeInCubic', function(){
                navigation.removeClass('fade-in');

                overlayNav.children('span').velocity({
                    translateZ: 0,
                    scaleX: 0,
                    scaleY: 0,
                }, 0);

                overlayContent.addClass('is-hidden').one('webkitTransitionEnd otransitionend oTransitionEnd msTransitionEnd transitionend', function(){
                    overlayContent.children('span').velocity({
                        translateZ: 0,
                        scaleX: 0,
                        scaleY: 0,
                    }, 0, function(){overlayContent.removeClass('is-hidden')});
                });
                if($('html').hasClass('no-csstransitions')) {
                    overlayContent.children('span').velocity({
                        translateZ: 0,
                        scaleX: 0,
                        scaleY: 0,
                    }, 0, function(){overlayContent.removeClass('is-hidden')});
                }
            });
        }
    });

    function layerInit(){
        var diameterValue = (Math.sqrt( Math.pow($(window).height(), 2) + Math.pow($(window).width(), 2))*2);
        overlayNav.children('span').velocity({
            scaleX: 0,
            scaleY: 0,
            translateZ: 0,
        }, 50).velocity({
            height : diameterValue+'px',
            width : diameterValue+'px',
            top : -(diameterValue/2)+'px',
            left : -(diameterValue/2)+'px',
        }, 0);

        overlayContent.children('span').velocity({
            scaleX: 0,
            scaleY: 0,
            translateZ: 0,
        }, 50).velocity({
            height : diameterValue+'px',
            width : diameterValue+'px',
            top : -(diameterValue/2)+'px',
            left : -(diameterValue/2)+'px',
        }, 0);
    }

    /*

    FUNCTIONS JS

    */



    /* Preload*/
    // $(window).on('load', function () { // makes sure the whole site is loaded
    //     $('[data-loader="circle-side"]').fadeOut(); // will first fade out the loading animation
    //     $('#preloader').delay(350).fadeOut('slow'); // will fade out the white DIV that covers the website.
    //     $('body').delay(350).css({
    //         'overflow': 'visible'
    //     });
    // });

    /* Tooltip*/

    /* Check and radio input styles */
    $('input.icheck').iCheck({
        checkboxClass: 'icheckbox_square-grey',
        radioClass: 'iradio_square-grey'
    });

    /* Carousel About */
    $(".team-carousel").owlCarousel({
        items: 1,
        loop: false,
        margin: 10,
        autoplay: false,
        smartSpeed: 300,
        responsiveClass: false,
        responsive: {
            320: {
                items: 1,
            },
            768: {
                items: 2,
            },
            1000: {
                items: 3,
            }
        }
    });


    $('.pagarResposta').on("click", function () {
        $('.mostrarResposta').slideToggle();
    });

});



