$(document).ready(function () {
    $('body').on('click', '[data-ma-action]', function (e) {
        e.preventDefault();

        var $this = $(this);
        var action = $(this).data('ma-action');

        switch (action) {

            /*-------------------------------------------
                Sidebar & Chat Open/Close
            ---------------------------------------------*/
            case 'sidebar-open':
                var target = $this.data('ma-target');
                var backdrop = '<div data-ma-action="sidebar-close" class="ma-backdrop" />';

                $('body').addClass('sidebar-toggled');
                $('#header, #header-alt, #main').append(backdrop);
                $this.addClass('toggled');
                $(target).addClass('toggled');

                break;

            case 'sidebar-close':
                $('body').removeClass('sidebar-toggled');
                $('.ma-backdrop').remove();
                $('.sidebar, .ma-trigger').removeClass('toggled')

                break;


            /*-------------------------------------------
                Profile Menu Toggle
            ---------------------------------------------*/
            case 'profile-menu-toggle':
                $this.parent().toggleClass('toggled');
                $this.next().slideToggle(200);

                break;


            /*-------------------------------------------
                Mainmenu Submenu Toggle
            ---------------------------------------------*/
            case 'submenu-toggle':
                $this.next().slideToggle(200);
                $this.parent().toggleClass('toggled');

                break;


            /*-------------------------------------------
                Top Search Open/Close
            ---------------------------------------------*/
            //Open
            case 'search-open':
                $('#header').addClass('search-toggled');
                $('#top-search-wrap input').focus();

                break;

            //Close
            case 'search-close':
                $('#header').removeClass('search-toggled');

                break;


            /*-------------------------------------------
                Header Notification Clear
            ---------------------------------------------*/
            case 'clear-notification':
                var x = $this.closest('.list-group');
                var y = x.find('.list-group-item');
                var z = y.size();

                $this.parent().fadeOut();

                x.find('.list-group').prepend('<i class="grid-loading hide-it"></i>');
                x.find('.grid-loading').fadeIn(1500);


                var w = 0;
                y.each(function(){
                    var z = $(this);
                    setTimeout(function(){
                        z.addClass('animated fadeOutRightBig').delay(1000).queue(function(){
                            z.remove();
                        });
                    }, w+=150);
                })

                //Popup empty message
                setTimeout(function(){
                    $('.him-notification').addClass('empty');
                }, (z*150)+200);

                break;


            /*-------------------------------------------
                Fullscreen Browsing
            ---------------------------------------------*/
            case 'fullscreen':
                //Launch
            function launchIntoFullscreen(element) {
                if(element.requestFullscreen) {
                    element.requestFullscreen();
                } else if(element.mozRequestFullScreen) {
                    element.mozRequestFullScreen();
                } else if(element.webkitRequestFullscreen) {
                    element.webkitRequestFullscreen();
                } else if(element.msRequestFullscreen) {
                    element.msRequestFullscreen();
                }
            }

                //Exit
            function exitFullscreen() {

                if(document.exitFullscreen) {
                    document.exitFullscreen();
                } else if(document.mozCancelFullScreen) {
                    document.mozCancelFullScreen();
                } else if(document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                }
            }

                launchIntoFullscreen(document.documentElement);

                break;


            /*-------------------------------------------
                Clear Local Storage
            ---------------------------------------------*/
            case 'clear-localstorage':
                swal({
                    title: "Are you sure?",
                    text: "All your saved localStorage values will be removed",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, delete it!",
                    closeOnConfirm: false
                }, function(){
                    localStorage.clear();
                    swal("Done!", "localStorage is cleared", "success");
                });

                break;


            /*-------------------------------------------
                Print
            ---------------------------------------------*/
            case 'print':

                window.print();

                break;


            /*-------------------------------------------
                Login Window Switch
            ---------------------------------------------*/
            case 'login-switch':
                var loginblock = $this.data('ma-block');
                var loginParent = $this.closest('.lc-block');

                loginParent.removeClass('toggled');

                setTimeout(function(){
                    $(loginblock).addClass('toggled');
                });

                break;


            /*-------------------------------------------
                Profile Edit/Edit Cancel
            ---------------------------------------------*/
            //Edit
            case 'profile-edit':
                $this.closest('.pmb-block').toggleClass('toggled');

                break;

            case 'profile-edit-cancel':
                $(this).closest('.pmb-block').removeClass('toggled');

                break;


            /*-------------------------------------------
                Action Header Open/Close
            ---------------------------------------------*/
            //Open
            case 'action-header-open':
                ahParent = $this.closest('.action-header').find('.ah-search');

                ahParent.fadeIn(300);
                ahParent.find('.ahs-input').focus();

                break;

            //Close
            case 'action-header-close':
                ahParent.fadeOut(300);
                setTimeout(function(){
                    ahParent.find('.ahs-input').val('');
                }, 350);

                break;


            /*-------------------------------------------
                Wall Comment Open/Close
            ---------------------------------------------*/
            //Open
            case 'wall-comment-open':
                if(!($this).closest('.wic-form').hasClass('toggled')) {
                    $this.closest('.wic-form').addClass('toggled');
                }

                break;

            //Close
            case 'wall-comment-close':
                $this.closest('.wic-form').find('textarea').val('');
                $this.closest('.wic-form').removeClass('toggled');

                break;


            /*-------------------------------------------
                Todo Form Open/Close
            ---------------------------------------------*/
            //Open
            case 'todo-form-open':
                $this.closest('.t-add').addClass('toggled');

                break;

            //Close
            case 'todo-form-close':
                $this.closest('.t-add').removeClass('toggled');
                $this.closest('.t-add').find('textarea').val('');

                break;


            /*-------------------------------------------
                Change Header Skin
            ---------------------------------------------*/
            case 'change-skin':

                var skin = $this.data('ma-skin');
                $('[data-ma-theme]').attr('data-ma-theme', skin);

                break;
        }
    });
});
$(document).ready(function(){
	// var select, chosen;

	// // Cache the select element as we'll be using it a few times
	// select = $(".chosen-inserting");

	// // Init the chosen plugin
	// select.chosen({width: '100%',
 //            allow_single_deselect: true, no_results_text: 'Aperte ENTER para inserir um novo registro:' });
	// // Get the chosen object
	// chosen = $('.chosen-container');

	// var lastActiveResult = null;

	// // Bind the keyup event to the search box input
	// chosen.find('input').on('keyup', function(e)
	// {

		
	
	//     if (e.which == 13)
	//     {
	//         var option = $("<option>").val(this.value).text(this.value);

	//         // Add the new option
	//         select.prepend(option);
	//         // Automatically select it
	//         select.find(option).prop('selected', true);
	//         // Trigger the update
	//         select.trigger("chosen:updated");
	//     }

	// });
});
$(document).ready(function(){
	if ($('.connectedSortable').length) {
		$("#sortable1, #sortable2").sortable({
            cursor: "move",
            revert: true,
            placeholder: "col-md-3 c-item clearfix",
            connectWith: ".connectedSortable"
        }).disableSelection();
	}
});
$(document).ready(function(){

	$.fn.showLoader = function(){
		if(!$('html').hasClass('ismobile')) {
	        if($('.page-loader')[0]) {
                $('.page-loader').fadeIn();
	        }
   		}
	};

	$.fn.hideLoader = function(){
		if(!$('html').hasClass('ismobile')) {
	        if($('.page-loader')[0]) {
	            setTimeout (function () {
	                $('.page-loader').fadeOut();
	            }, 500);

	        }
   		}
	};

	$.fn.doAjax = function(url, method, data, sCall, eCall, dCall){

		$(this).showLoader();

		var that = this;

		if(typeof sCall === 'undefined'){
			sCall = function(){};
		}

		if(typeof eCall === 'undefined'){
			eCall = function(){};
		}

		if(typeof dCall === 'undefined'){
			dCall = function(){};
		}

		if(typeof method === 'undefined'){
			method = 'GET';
		}

		if(typeof data === 'undefined'){
			data = {};
		}

		$.ajax({
			url: url,
			type: method,
			dataType: 'json',
			data: data,
		})
		.done(sCall)
		.fail(eCall)
		.always(function(){
			$(that).hideLoader();
			dCall();
		});

	};

	if($('.alert-dismissible').length){
		// setTimeout(function(){
			// $('.alert-dismissible').addClass('zoomOutDown');
			// setTimeout(function(){
				// $('.alert-dismissible').remove();
			// },1000);
		// },3000);
	}

});
jQuery(document).ready(function($) {
	
	
    //Date
    if ($('#date_start')[0]) {
		
		var init = moment();
		var minDate;

		if($('#date_start').attr('data-init')){
			init = moment($('#date_start').attr('data-init'), 'DD/MM/YYYY');
    	 	minDate = moment();
    	 	if(init.isBefore(minDate)){
    	 		minDate = init.clone();
    	 	}
		} else {
			minDate = init.clone();
		}

        $('#date_start').datetimepicker({
            format: 'DD/MM/YYYY',
            locale: "pt-BR",
            minDate: minDate.startOf('day'),
            defaultDate: init
        });
    }

    //Time
    if ($('#hour_start')[0]) {

		var init = moment();

		if($('#hour_start').attr('data-init')){
			init = moment($('#hour_start').attr('data-init'), 'HH:mm');
		} else {
			init.add(1, 'hours');
		}


        $('#hour_start').datetimepicker({
            format: 'HH:mm',
            defaultDate: init
        });
    }

        //Time
    if ($('#hour_end')[0]) {

		var init = moment();

		if($('#hour_end').attr('data-init')){
			init = moment($('#hour_end').attr('data-init'), 'HH:mm');
		} else {
			init.add(3, 'hours');
		}

        $('#hour_end').datetimepicker({
            format: 'HH:mm',
            defaultDate: init
        });
    }

});
$(document).ready(function () {


    (function () {
        //Toggle
        // $("body").on("click", "#menu-trigger, #chat-trigger", function (e) {
        //     e.preventDefault();
        //     var x = $(this).data("trigger");

        //     $(x).toggleClass("toggled");
        //     $(this).toggleClass("open");

        //     //Close opened sub-menus
        //     $(".sub-menu.toggled")
        //         .not(".active")
        //         .each(function () {
        //             $(this).removeClass("toggled");
        //             $(this).find("ul").hide();
        //         });

        //     $(".profile-menu .main-menu").hide();

        //     if (x == "#sidebar") {
        //         $elem = "#sidebar";
        //         $elem2 = "#menu-trigger";

        //         $("#chat-trigger").removeClass("open");

        //         if (!$("#chat").hasClass("toggled")) {
        //             $("#header").toggleClass("sidebar-toggled");
        //         } else {
        //             $("#chat").removeClass("toggled");
        //         }
        //     }

        //     if (x == "#chat") {
        //         $elem = "#chat";
        //         $elem2 = "#chat-trigger";

        //         $("#menu-trigger").removeClass("open");

        //         if (!$("#sidebar").hasClass("toggled")) {
        //             $("#header").toggleClass("sidebar-toggled");
        //         } else {
        //             $("#sidebar").removeClass("toggled");
        //         }
        //     }

        //     //When clicking outside
        //     if ($("#header").hasClass("sidebar-toggled")) {
        //         $(document).on("click", function (e) {
        //             if (
        //                 $(e.target).closest($elem).length === 0 &&
        //                 $(e.target).closest($elem2).length === 0
        //             ) {
        //                 setTimeout(function () {
        //                     $($elem).removeClass("toggled");
        //                     $("#header").removeClass("sidebar-toggled");
        //                     $($elem2).removeClass("open");
        //                 });
        //             }
        //         });
        //     }
        // });

        //Submenu
        $("body").on("click", ".sub-menu > a", function (e) {
            e.preventDefault();
            $(this).next().slideToggle(200);
            $(this).parent().toggleClass("toggled");
        });
    })();



    $('#outroemail').on('click', function (e) {
        $('.emailalternativo').show();
        $('.emailalternativo').find('input').focus();
        $('.emailalternativo').find('input').attr('required', true);
        $(this).hide();
    });

    $('#apenasprincipal').on('click', function (e) {
        $('.emailalternativo').hide();
        $('.emailalternativo').find('input').val('');
        $('.emailalternativo').find('input').value = '';
        $('.emailalternativo').find('input').attr('required', false);
        $('#outroemail').show();
    });

    $('#outroemailPF').on('click', function (e) {
        $('.emailalternativo').show();
        $('.emailalternativo').find('input').focus();
        $('.emailalternativo').find('input').attr('required', true);
        $(this).hide();
    });

    $('#apenasprincipalPF').on('click', function (e) {
        $('.emailalternativo').hide();
        $('.emailalternativo').find('input').val('');
        $('.emailalternativo').find('input').value = '';
        $('.emailalternativo').find('input').attr('required', false);
        $('#outroemailPF').show();
    });

    $("#data-table-selection").bootgrid({
        css: {
            icon: 'zmdi icon',
            iconColumns: 'zmdi-view-module',
            iconDown: 'zmdi-sort-amount-desc',
            iconRefresh: 'zmdi-refresh',
            iconUp: 'zmdi-sort-amount-asc'
        },
        selection: true,
        multiSelect: true,
        rowSelect: true,
        keepSelection: true,
        labels: {
            search: 'Buscar',
            noResults: 'Não há items.',
            loading: 'Aguarde...',
            all: "Todos",
            infos: 'Listando {{ctx.start}} de {{ctx.end}} de um total {{ctx.total}} registro(s)'
        },
        formatters: {
            "commands": function (column, row) {
                return "<button type=\"button\" class=\"btn bgm-gray command-edit\" data-row-id=\"" + row.id + "\"><span>\Editar\</span></button> " +
                    "<button type=\"button\" id=\"btnDeleteBene\" class=\"btn bgm-red loadDeletarBene command-deletar\" data-row-id=\"" + row.id + "\"><span>\ Deletar\</span></button> ";
            }
        }
    }).on("loaded.rs.jquery.bootgrid", function (e) {

        $('.command-edit').on('click', function (event) {

            //  alert('oi.......... amigO');

            $('#loadCompleto').show();
            if (event.currentTarget == null && typeof event.currentTarget == 'undefined')
                return;
            $('#loadCompleto').show();
            window.location.href = adminBaseUrl + 'proposta/beneficiario-editar/' + $(event.currentTarget).data('row-id');
        });

        $('.command-deletar').on('click', function (event) {
            $('#loadCompleto').show();
            if (event.currentTarget == null && typeof event.currentTarget == 'undefined') {
                return;
            } else {
                window.location.href = adminBaseUrl + 'proposta/beneficiario-deletar/' + $(event.currentTarget).data('row-id');
            }
        });
    });



    $('#statuPropostaHiddenSales').ready(function () {
        var status = $('#statuPropostaHiddenSales').val();
        if (status) {
            if (status == 5) {
                $('.form-control').prop("readonly", true);
                $('select').attr('disabled', 'disabled');
                $('.exibirEmpresaView').hide();
                // $(".cardDocs").animate({ scrollTop: 250 }, "slow");
                $('html, body').animate({
                    scrollTop: $(".cardDocs").offset().top
                }, -750);
            }
        }


        var tipo = $('select[name=tipoBeneficiario]').val();
        if (tipo) {
            if (tipo == "6" || tipo == 6) {
                $('#astDeclaracaoSaude').hide();
            } else if (tipo == "5" || tipo == 5) {
                $('#astDeclaracaoSaude').show();
            }

        }

    });

    $("#data-table-selection-2").bootgrid({
        css: {
            icon: 'zmdi icon',
            iconColumns: 'zmdi-view-module',
            iconDown: 'zmdi-sort-amount-desc',
            iconRefresh: 'zmdi-refresh',
            iconUp: 'zmdi-sort-amount-asc'
        },
        selection: true,
        multiSelect: true,
        rowSelect: true,
        keepSelection: true,
        labels: {
            search: 'Buscar',
            noResults: 'Não há items.',
            loading: 'Aguarde...',
            all: "Todos",
            infos: 'Listando {{ctx.start}} de {{ctx.end}} de um total {{ctx.total}} registro(s)'
        },
        formatters: {
            "commands": function (column, row) {
                return "<button type=\"button\" class=\"btn bgm-gray command-edit\" data-row-id=\"" + row.id + "\"><span>\Editar\</span></button> ";
            }
        }
    }).on("loaded.rs.jquery.bootgrid", function (e) {

        $('.command-edit').on('click', function (event) {

            //  alert('oi.......... amigA');

            $('#loadCompleto').show();
            if (event.currentTarget == null && typeof event.currentTarget == 'undefined') {
                return;
            }
            window.location.href = adminBaseUrl + 'proposta/beneficiario-editar/' + $(event.currentTarget).data('row-id');
        });
    });

    $("#data-table-selection-3").bootgrid({
        css: {
            icon: 'zmdi icon',
            iconColumns: 'zmdi-view-module',
            iconDown: 'zmdi-sort-amount-desc',
            iconRefresh: 'zmdi-refresh',
            iconUp: 'zmdi-sort-amount-asc'
        },
        selection: true,
        multiSelect: true,
        rowSelect: true,
        keepSelection: true,
        labels: {
            search: 'Buscar',
            noResults: 'Não há items.',
            loading: 'Aguarde...',
            all: "Todos",
            infos: 'Listando {{ctx.start}} de {{ctx.end}} de um total {{ctx.total}} registro(s)'
        },
        formatters: {
            "commands": function (column, row) {

                //  if(tipoUsuario)

                return "<button type=\"button\" class=\"btn bgm-gray command-edit\" data-row-id=\"" + row.id + "\"><span>\Editar\</span></button> ";
            }
        }
    }).on("loaded.rs.jquery.bootgrid", function (e) {

        $('.command-edit').on('click', function (event) {
            $('#loadCompleto').show();
            if (event.currentTarget == null && typeof event.currentTarget == 'undefined') {
                return;
            }
            window.location.href = adminBaseUrl + 'proposta_pf/editar-beneficiario/' + $(event.currentTarget).data('row-id');
        });
    });





    $('.cnpj').mask('99.999.999/9999-99');
    $('.money2').mask('000.000.000.000.000,00', {
        reverse: true
    });
    $('.cep').mask('99999-999');
    $('.cep_comercial').mask('99999-999');
    $('.cepSegundo').mask('99999-999');
    // $('.telefone').mask('(99)9 9999-9999');
    $('.data_nascimento').mask('99/99/9999');
    $('.date').mask('99/99/9999');
    $('.cpf').mask('999.999.999-99');
    $('#cpf').mask('999.999.999-99');
    // $("#contato_residencial").mask("(99) 9-9999-9999");
    // $("#contato_comercial").mask("(99) 9-9999-9999");
    $('.numeroPis').mask('999.99999.99-9');
    $('.carteiraSaudeMas').mask('999999999999999');
    $('.altura').mask('9.99');
    $('.peso').mask('999');
    $(".crm").mask("99999999");

    $("#formEmpresa").submit(function (event) {
        $('#btnCadastrarPJ').attr('disabled', 'disabled');
    });


    $('#selectAll').click(function (e) {
        $('input[name^="remove-"]').each(function (value, input) {
            $(input).prop('checked', $("#selectAll").is(":checked"));
        });
    });

    $('.sugest-color').click(function (e) {
        $('input[name="color"]').val($(this).attr('data-value'));
        $('input[name="color"]').keyup();
    });

    $('.setReqrd').click(function (e) {

    });

    $('.checks').click(function (e) {

        if ($("#checks").is(":checked") == true) {
            $("#cepCorrespondencia").prop("required", false);
            $("#corresLogradouro").prop("required", false);
            $("#corresNumero").prop("required", false);
            $("#corresBairro").prop("required", false);
            $("#corresCidade").prop("required", false);
            $("#corresEstado").prop("required", false);
            $("#corretpLog").prop("required", false);


            $("#cepCorrespondencia").val("");
            $("#corresLogradouro").val("");
            $("#corresNumero").val("");
            $("#corresBairro").val("");
            $("#corresCidade").val("");
            $("#corresEstado").val("");
            $("#corresComplemento").val("");
            $("#corretpLog").val("");

            // document.getElementById("checks").checked = true;
            $('#enderecoCorrespondencia').hide();
        } else {
            $('#enderecoCorrespondencia').show();
            $("#cepCorrespondencia").prop("required", true);
            $("#corresLogradouro").prop("required", true);
            $("#corresNumero").prop("required", true);
            $("#corresBairro").prop("required", true);
            $("#corresCidade").prop("required", true);
            $("#corresEstado").prop("required", true);
            $("#corretpLog").prop("required", true);
        }
    });

    $('.mostrarDocs').click(function (e) {
        $('#mostrarDocumentosAnalise').show();
    });


    $('.mostrarErroCliente').click(function (e) {
        $('textarea[name="descricaoErroCliente"]').prop("required", true);
        $('textarea[name="descricaoErroCliente"]').addClass('required');
        $('#erroCliente').show();
    });

    $('.cep').on('blur', function (event) {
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
                    console.log(resultado);
                    if (resultado.erro) {

                        $(that).val('');
                        $(that)[0].focus();

                        if (!key) {

                            $('.endereco').val('');
                            $('.bairro').val('');
                            $('.cidade').val('');
                            $('.estado').val('');

                        } else {

                            $('.endereco' + key).val('');
                            $('.bairroResi' + key).val('');
                            $('.cidade' + key).val('');
                            $('.estado' + key).val('');
                        }

                        return alert('Não consegui encontrar este CEP, por favor, informe um cep corretamente para prosseguir com esta operação.');
                    }

                    if (!key) {
                        $('.endereco').val(resultado.logradouro);
                        $('.bairro').val(resultado.bairro);
                        $('.cidade').val(resultado.localidade);
                        $('.estado').val(resultado.uf);
                        $('.estado').selectpicker('refresh');
                    } else {
                        $('.endereco').val(resultado.logradouro);
                        $('.bairro').val(resultado.bairro);
                        $('.cidade').val(resultado.localidade);
                        $('.estado').val(resultado.uf);
                        $('.estado').selectpicker('refresh');
                    }
                })
                .always(function () { });
        }
    });


    $('.cep_comercial').on('blur', function (event) {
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
                    console.log(resultado);
                    if (resultado.erro) {

                        $(that).val('');
                        $(that)[0].focus();

                        if (!key) {

                            $('.endereco').val('');
                            $('.bairro').val('');
                            $('.cidade').val('');
                            $('.estado').val('');

                        } else {

                            $('.endereco_comercial' + key).val('');
                            $('.bairro_comercial' + key).val('');
                            $('.cidade_comercial' + key).val('');
                            $('.estado_comercial' + key).val('');
                        }

                        return alert('Não consegui encontrar este CEP, por favor, informe um cep corretamente para prosseguir com esta operação.');
                    }

                    if (!key) {
                        $('.endereco').val(resultado.logradouro);
                        $('.bairro').val(resultado.bairro);
                        $('.cidade').val(resultado.localidade);
                        $('.estado').val(resultado.uf);
                        $('.estado').selectpicker('refresh');
                    } else {
                        $('.endereco_comercial').val(resultado.logradouro);
                        $('.bairro_comercial').val(resultado.bairro);
                        $('.cidade_comercial').val(resultado.localidade);
                        $('.estado_comercial').val(resultado.uf);
                        $('.estado_comercial').selectpicker('refresh');
                    }
                })
                .always(function () { });
        }
    });


    $('.tipoBeneficiario').change(function () {

        if ($(this).val() == 6 || $(this).val() == null) {
            // $('#idTitular').prop('disabled', false);
            $('.mostrarTitular').show();
            $('.tipoParentescoSHOW').show();
            $('.tipoParentescoHide').hide();
            $('.requiredTitular').prop('required', false);
            $('#tipoParentesco').prop('required', true);
            $('.arquivoFiliacao').prop('required', true);
            $('#idTitular').prop('required', true);
        } else {
            // $('#idTitular').prop('disabled', true);
            $('.mostrarTitular').hide();
            $('.tipoParentescoSHOW').hide();
            $('.tipoParentescoHide').show();
            $('#tipoParentesco').prop('required', false);
            $('.requiredTitular').prop('required', true);
            $('.arquivoFiliacao').prop('required', false);
            $('#idTitular').prop('required', false);
        }

        var rg = $('#temArquivoRg').val();
        if (rg != '') {
            $('.arquivoFiliacao').prop('required', false);
        }

    });


    $('.cepSegundo').on('blur', function (event) {
        var cep = $(this).val().replace(/\D/gi, '');

        if (cep.length == 8) {

            $.ajax({
                url: 'https://viacep.com.br/ws/' + cep + '/json/',
                type: 'GET',
                dataType: 'json'
            })
                .done(function (resultado) {

                    if (resultado.erro) {
                        return;
                    }

                    $('div.corresTipoLogradouroClick select ').val(resultado.logradouro.split(" ")[0].toUpperCase()).change();
                    $('#corresTipoLogradouro').val(resultado.logradouro.split(" ")[0].toUpperCase()).change();
                    if ($('div.corresTipoLogradouroClick select ').val() == null || $('div.corresTipoLogradouroClick select ').val() == "" && ($('#corresTipoLogradouro').val() == null || $('#corresTipoLogradouro').val() == "")) {

                        $('#corresTipoLogradouro').val("RUA").change();
                        $('div.corresTipoLogradouroClick select ').val("RUA").change();
                    }
                    $('#corresLogradouro').val(resultado.logradouro);
                    $('#corresCidade').val(resultado.localidade);
                    $('#corresBairro').val(resultado.bairro);
                    $('#corresEstado').val(resultado.uf);
                })
                .always(function () { });
        }
    });

    $('.resiCep').on('blur', function (event) {
        var cep = $(this).val().replace(/\D/gi, '');

        if (cep.length == 8) {

            $.ajax({
                url: 'https://viacep.com.br/ws/' + cep + '/json/',
                type: 'GET',
                dataType: 'json'
            })
                .done(function (resultado) {

                    if (resultado.erro) {
                        return;
                    }

                    $('#resiLogradouro').val(resultado.logradouro);
                    $('#resiCidade').val(resultado.localidade);
                    $('#resiBairro').val(resultado.bairro);
                    $('#resiEstado').val(resultado.uf);
                })
                .always(function () { });
        }
    });


    $('.status').click(function (e) {

        var that = this;
        $(this).doAjax(moduleUrl + '/update_status',
            'POST', {
            id: $(that).data('id')
        },
            function suc(result) {
                if (result.status) { }
            },
            function err() {
                alert('eerro, contactar desenvolvedor');
            });
    });

    if ($('.executeRemove').length) {

        $('.executeRemove').click(function (event) {
            event.preventDefault();
            swal({
                title: "Tem certeza que deseja deletar o(s) registros selecionado(s)?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "REMOVER",
                cancelButtonText: "Cancelar",
                closeOnConfirm: false
            }, function () {

                $('#formRemove').submit();
            });

        });
    }

    if ($('.confirmarEnvio').length) {

        $('.confirmarEnvio').click(function (event) {
            var id = $(this).attr('data-id');

            event.preventDefault();
            swal({
                title: "Tem certeza que deseja enviar a proposta?",
                type: "success",
                showCancelButton: true,
                confirmButtonColor: "#4CAF50",
                confirmButtonText: "CONFIRMAR",
                cancelButtonText: "Cancelar",
                closeOnConfirm: false
            }, function () {

                var href = $('.confirmarEnvio').attr('href');
                var novoh = href + id;
                $(location).attr('href', novoh);


                $('.sweet-overlay').hide();
                $('.showSweetAlert').hide();

                $('#loadCompleto').show();

            });

        });
    }

    $('.abrirLoad').click(function (event) {
        $('#loadCompleto').show();
    });


    if ($('#upFile').length > 0) {

        var uploader = new qq.FileUploader({
            element: document.getElementById('upFile'),
            action: baseUrl + 'assets/js/admin/upload.php',

            onSubmit: function (id, fileName) {
                var html = '<div id="progress_' + id + '" class="preloader pl-lg">' +
                    '<svg class="pl-circular" viewBox="25 25 50 50">' +
                    '<circle class="plc-path" cx="50" cy="50" r="20"></circle>' +
                    '</svg>' +
                    '<div class="clearfix"></div></div>';

                $('.upload-list').before(html);


            },
            onComplete: function (id, fileName, responseJSON) {


                if (responseJSON.error) {

                    swal({
                        title: responseJSON.error + ', nome do arquivo:' + fileName,
                        type: "error",
                        showCancelButton: false,
                        closeOnConfirm: true
                    });

                    $('#progress_' + id).animate({
                        opacity: 0
                    }, function () {
                        $(this).slideUp(1000);
                        $(this).remove();
                    });

                } else {


                    var html = '<div id="img_' + id + '" class="col-md-3 col-sm-4 col-xs-6 gallery-new-item" style="cursor: pointer;">' +
                        '<div class="thumbnail lightbox-item p-item" title="Clique para remover esta imagem">' +
                        '<img src="' + baseUrl + 'uploads/temp/' + responseJSON.fileName + '" alt="#img_' + id + '" class="cancelPhoto" />' +
                        '<input type="hidden" name="picturies[]" value="' + responseJSON.fileName + '" />' +
                        '</div>' +
                        '</div>';

                    $('#progress_' + id).animate({
                        opacity: 0
                    }, function () {
                        $(this).slideUp(1000);
                        $(this).remove();
                    });

                    $(html).hide().appendTo('.upload-list').fadeIn(1000);

                    setTimeout(function () {
                        $('.cancelPhoto').click(function (e) {
                            var photo = $(this).attr("alt");
                            $(photo).remove();
                        });
                    }, 100);

                }
            }
        });
    }

    if ($(".list").length > 0) {
        $(".list").sortable({
            cursor: "move",
            revert: true,
            placeholder: "col-md-3 c-item"
        }).disableSelection();
    }

    if ($('#removePhotos').length > 0) {
        $('#removePhotos').click(function (event) {
            event.preventDefault();
            swal({
                title: "Tem certeza que deseja deletar o(s) registros selecionado(s)?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "REMOVER",
                cancelButtonText: "Cancelar",
                closeOnConfirm: true
            }, function () {


                var removedIds = [];
                $('input[name="removebles[]"]:checked').each(function (index, that) {
                    $('#image_' + $(that).val()).remove();
                    removedIds.push($(that).val());
                });


                var oldValue = $('input[name="removedPhotos"]').val();

                if (oldValue) {
                    oldValue = JSON.parse(oldValue);
                } else {
                    oldValue = [];
                }

                $('input[name="removedPhotos"]').val(JSON.stringify(removedIds.concat(oldValue)));
            });

        });
    }

    if ($('#selectAllImages').length > 0) {

        $('#selectAllImages').click(function (e) {
            $('input[name="removebles[]"]').each(function (value, input) {
                $(input).prop('checked', $("#selectAllImages").is(":checked"));
            });
        });

    }
    // delay function
    var delay = (function () {
        var timer = 0;
        return function (callback, ms) {
            clearTimeout(timer);
            timer = setTimeout(callback, ms);
        };
    })();


    if ($('#searchImageName').length > 0) {
        $('#searchImageName').on('keyup', function (event) {
            var that = this;

            delay(function () {

                var imageName = encodeURIComponent($(that).val());

                $.ajax({
                    url: baseUrl + 'adm/notice/getListImagens',
                    type: 'GET',
                    dataType: 'html',
                    data: {
                        name: imageName
                    },
                })
                    .done(function (result) {
                        if (result.length) {
                            $('#listOfImages').html(result);
                        } else {
                            $('#listOfImages').html('Nome de imagem nao encontrado');
                        }
                    })
                    .fail(function () { })
                    .always(function () { });

            }, 500);
        });
    }

    if ($('#searchPicture').length > 0) {
        $('#searchPicture').submit(function (event) {
            event.preventDefault();
            if ($('input[name="selectedImage"]:checked').length) {
                var value = $('input[name="selectedImage"]:checked').val();
                value = value.split('|');
                var id = value[0];
                var imageName = '';
                for (var i = 1; i < value.length; i++) {
                    imageName += value[i];
                }

                $('input[name="useOldImage"]').val(id);
                $('.thumbnail').html('<img src="' + imageName + '"/>');
                $('#modalWider').modal('toggle');
            } else {
                alert('Selecione alguma image');
            }
        });
    }

    if ($('input[name="homeFeaturedSequence"]').length) {
        $('input[name="homeFeaturedSequence"]').click(function (e) {
            if ($(this).attr('previousValue') == 'checked') {
                $(this).attr('checked', false)
            } else {
                $('input[name="homeFeaturedSequence"]').attr('previousValue', false);
            }

            $(this).attr('previousValue', $(this).attr('checked'));
        });
    }

    if ($('#chained1').length) {
        $("#chained2").chained("#chained1");
    }
    if ($('#data-table-basic').length) {
        $("#data-table-basic").bootgrid();
    }


    if ($('.addpricetable').length) {
        // if($('input[name="possui_tabela_preco"]').length){
        $('input[name="possui_tabela_preco"]').on('change', function (e) {
            if ($('input[name="possui_tabela_preco"]')[0].checked) {
                $('#valorUnico').hide();
                $('#tabelaDePreco').show();
                $('#pricetabletbody').find('input').attr('required', true);
            } else {
                $('#tabelaDePreco').hide();
                $('#valorUnico').show();

                $('#pricetabletbody').find('input').attr('required', false);
            }
        });


        if ($('input[name="possui_tabela_preco"]').attr('data-click') == "click") {

            $('input[name="possui_tabela_preco"]')[0].checked = true;
            $('input[name="possui_tabela_preco"]').trigger('change');

        }

        function removerprecotabela(e) {
            if ($(this).parent().parent().attr('id') !== 'firstTr') {
                if ($('input[name="removed_price_tables"]').length) {

                    var removedId = $(this).parent().parent().find('.idseted').eq(0).val();

                    if (removedId) {

                        $('input[name="removed_price_tables"]').val($('input[name="removed_price_tables"]').val() + ',' + removedId);
                    }

                }

                $(this).parent().parent().remove();
            }
        }

        $('.replicarpreco').click(function (e) {
            var id = $('select[name="produto_to_copy_price"]').val();

            if (!id) {
                return;
            }

            $('#pricetabletbody').find('tr').each(function (i, element) {
                if ($(element).attr('id') != 'firstTr') {
                    $(element).remove();
                }
            });

            $.ajax({
                url: baseUrl + 'adm/product/get_price_table',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: id
                },
            })
                .done(function (result) {
                    if (result.status) {
                        if (result.data.is_price_table) {

                            $('#tabelaDePreco').html('');

                            $('input[name="possui_tabela_preco"]')[0].checked = true;
                            $('input[name="possui_tabela_preco"]').trigger('change');

                            $('#tabelaDePreco').html(result.data.html);

                            $('.removepricetable').unbind('click');
                            $('.removepricetable').on('click', removerprecotabela);

                            $('.addpricetable').unbind('click');
                            $('.addpricetable').on('click', addprecotabela);

                        } else {

                            $('input[name="possui_tabela_preco"]')[0].checked = false;
                            $('input[name="possui_tabela_preco"]').trigger('change');


                            $('#price').val(result.data.price);
                            $('#bonification').val(result.data.bonification);
                        }
                    }
                })
                .fail(function () {
                    alet('falha');
                })
                .always(function () { });

        });

        function addprecotabela(e) {
            html = $('#firstTr').clone();

            $(html).attr('id', 'other');
            $(html).find('.idseted').remove();
            $(html).find('input').val('');

            $('#pricetabletbody').append(html);

            setTimeout(function () {
                $('.money2').mask('000.000.000.000.000,00', {
                    reverse: true
                });
                $('.removepricetable').unbind('click');
                $('.removepricetable').on('click', removerprecotabela);
            });
        }

        $('.removepricetable').on('click', removerprecotabela);
        $('.addpricetable').on('click', addprecotabela);

    }


    if ($('.showAdd').length) {

        $('.showAdd').click(function (e) {
            if ($('#addQuestion').is(':visible')) {
                $('#addQuestion').hide();
            } else {
                $('#addQuestion').show();
            }
        });
    }
});

$('.decrease').on('click', function (event) {
    var id = $(this).attr('data-id');
    var value = $('input[id="id_' + id + '"]').val();
    var soma = parseFloat(value) - parseFloat(1);

    if (value > 0) {
        var value = $('input[id="id_' + id + '"]').val(soma);
    }
});


$('.increase').on('click', function (event) {
    var id = $(this).attr('data-id');
    var value = $('input[id="id_' + id + '"]').val();
    var soma = parseFloat(value) + parseFloat(1);
    var value = $('input[id="id_' + id + '"]').val(soma);

});

$('#mostrar10PropostaPF').on('click', function (event) {
    if ($('#exibir10PropostaPF').is(':visible')) {
        $('#exibir10PropostaPF').hide();
        $("#baixarPropostaPF").addClass("zmdi-chevron-down");
        $("#baixarPropostaPF").removeClass("zmdi-chevron-up");
    } else {
        $('#exibir10PropostaPF').show();
        $("#baixarPropostaPF").removeClass("zmdi-chevron-down");
        $("#baixarPropostaPF").addClass("zmdi-chevron-up");
    }
});

$('#mostrar10Proposta').on('click', function (event) {
    if ($('#exibir10Proposta').is(':visible')) {
        $('#exibir10Proposta').hide();
        $("#baixarProposta").addClass("zmdi-chevron-down");
        $("#baixarProposta").removeClass("zmdi-chevron-up");
    } else {
        $('#exibir10Proposta').show();
        $("#baixarProposta").removeClass("zmdi-chevron-down");
        $("#baixarProposta").addClass("zmdi-chevron-up");
    }
});

$('#mostrar10Lead').on('click', function (event) {
    if ($('#exibir10Lead').is(':visible')) {
        $("#baixarLead").addClass("zmdi-chevron-down");
        $("#baixarLead").removeClass("zmdi-chevron-up");
        $('#exibir10Lead').hide();
    } else {
        $('#exibir10Lead').show();
        $("#baixarLead").removeClass("zmdi-chevron-down");
        $("#baixarLead").addClass("zmdi-chevron-up");
    }
});

$('#mostrar10LeadPf').on('click', function (event) {
    if ($('#exibir10LeadPf').is(':visible')) {
        $("#baixarLeadPf").addClass("zmdi-chevron-down");
        $("#baixarLeadPf").removeClass("zmdi-chevron-up");
        $('#exibir10LeadPf').hide();
    } else {
        $('#exibir10LeadPf').show();
        $("#baixarLeadPf").removeClass("zmdi-chevron-down");
        $("#baixarLeadPf").addClass("zmdi-chevron-up");
    }
});


$('#mostrar10Simulacao').on('click', function (event) {
    if ($('#exibir10Simulacao').is(':visible')) {
        $('#exibir10Simulacao').hide();
        $("#baixarSimulacao").addClass("zmdi-chevron-down");
        $("#baixarSimulacao").removeClass("zmdi-chevron-up");
    } else {
        $('#exibir10Simulacao').show();
        $("#baixarSimulacao").removeClass("zmdi-chevron-down");
        $("#baixarSimulacao").addClass("zmdi-chevron-up");
    }
});


$('#mostrar10SimulacaoPF').on('click', function (event) {
    if ($('#exibir10SimulacaoPF').is(':visible')) {
        $('#exibir10SimulacaoPF').hide();
        $("#baixarSimulacaoPF").addClass("zmdi-chevron-down");
        $("#baixarSimulacaoPF").removeClass("zmdi-chevron-up");
    } else {
        $('#exibir10SimulacaoPF').show();
        $("#baixarSimulacaoPF").removeClass("zmdi-chevron-down");
        $("#baixarSimulacaoPF").addClass("zmdi-chevron-up");
    }
});

$('#mostrarEmpresaView').on('click', function (event) {
    if ($('.exibirEmpresaView').is(':visible')) {
        $('.exibirEmpresaView').hide();
        $("#baixarEmpresaView").addClass("zmdi-chevron-down");
        $("#baixarEmpresaView").removeClass("zmdi-chevron-up");
    } else {
        $('.exibirEmpresaView').show();
        $("#baixarEmpresaView").removeClass("zmdi-chevron-down");
        $("#baixarEmpresaView").addClass("zmdi-chevron-up");
    }
});


$('#mostrarFaturamentoView').on('click', function (event) {
    if ($('#exibirFaturamentoView').is(':visible')) {
        $('#exibirFaturamentoView').hide();
        $("#baixarFaturamentoView").addClass("zmdi-chevron-down");
        $("#baixarFaturamentoView").removeClass("zmdi-chevron-up");
    } else {
        $('#exibirFaturamentoView').show();
        $("#baixarFaturamentoView").removeClass("zmdi-chevron-down");
        $("#baixarFaturamentoView").addClass("zmdi-chevron-up");
    }
});


$('#mostrarContatoView').on('click', function (event) {
    if ($('#exibirContatoView').is(':visible')) {
        $('#exibirContatoView').hide();
        $('#enderecoCorrespondencia').hide();
        $("#baixarContatoView").addClass("zmdi-chevron-down");
        $("#baixarContatoView").removeClass("zmdi-chevron-up");
    } else {
        $('#exibirContatoView').show();
        $("#baixarContatoView").removeClass("zmdi-chevron-down");
        $("#baixarContatoView").addClass("zmdi-chevron-up");
    }
});


$('#mostrarContatoAltView').on('click', function (event) {
    if ($('#exibirContatoAltView').is(':visible')) {
        $('#exibirContatoAltView').hide();
        $('#enderecoCorrespondencia').hide();
        $("#baixarContatoAltView").addClass("zmdi-chevron-down");
        $("#baixarContatoAltView").removeClass("zmdi-chevron-up");
    } else {
        $('#exibirContatoAltView').show();
        $("#baixarContatoAltView").removeClass("zmdi-chevron-down");
        $("#baixarContatoAltView").addClass("zmdi-chevron-up");
    }
});






$('.dtVigencia').blur(function (event) {

    var ani = $(this).val();

    //Recebendo data no formato dd/mm/aaaa
    vet = ani.split("/");
    dia = vet[0];
    mes = vet[1];
    ano = vet[2];


    if (dia > 31 || dia == 00) {
        alert("Preencha um dia válido");
        $('input[name="dataVigencia"]').val("");
    } else if (mes > 12 || mes == 00) {
        alert("Preencha um mês válido");
        $('input[name="dataVigencia"]').val("");
    } else if (mes == 2 && dia > 29) {
        alert("Preencha uma data válida");
        $('input[name="dataVigencia"]').val("");
    }


    var data = new Date(ano, mes - 1, dia);
    var hoje = new Date();

    if (data < hoje) {
        alert("Data da vigência não pode ser uma data passada.");
        $('input[name="dataVigencia"]').val("");
    }

});

// load para o aceitar de descrição de cargos
$('#btnCad').on('click', function () {
    if ($('input[name="termo_consentimento"]').is(":checked")) {
        $("#loadCompleto").show();
    }
});


$('.dtNascimento').blur(function (event) {

    var ani = $(this).val();

    vet = ani.split("/");
    dia = vet[0];
    mes = vet[1];
    ano = vet[2];


    if ((dia > 31 || dia == 00)) {
        alert("Preencha um dia válido para o nascimento do beneficiário");
        $('input[name="dtNascimento"]').val("");
    } else if (mes > 12 || mes == 00) {
        alert("Preencha um mês válido o nascimento do beneficiário");
        $('input[name="dtNascimento"]').val("");
    } else if (mes == 2 && dia > 29) {
        alert("Preencha uma data válida");
        $('input[name="dtNascimento"]').val("");
    } else if (ano < 1900) {
        alert("Preencha uma ano válida");
        $('input[name="dtNascimento"]').val("");
    }

    var data = new Date(ano, mes - 1, dia);
    var hoje = new Date();

    if (data.toLocaleDateString("en-US") == hoje.toLocaleDateString("en-US")) {
        alert("A data de nascimento não pode ser uma data presente.");
        return $('input[name="dtNascimento"]').val("");
    }

    console.log(data);

    if (parseInt(data.getFullYear()) < 1900) {
        alert("A data de nascimento não pode ser muito antiga.");
        return $('input[name="dtNascimento"]').val("");
    }

    if (data >= hoje) {
        alert("A data de nascimento não pode ser uma data presente/futura.");
        return $('input[name="dtNascimento"]').val("");
    }

    // $('input[name="arquivo_rg"]').prop("required", false);
    // $('.titlerg').html('Documento de filiação com titular');
    var d = new Date,
        ano_atual = d.getFullYear(),
        mes_atual = d.getMonth() + 1,
        dia_atual = d.getDate();

    resultado = ani.split("/", 3);
    var diaN = resultado[0];
    var mesN = resultado[1];
    var anoN = resultado[2];
    var idade = ano_atual - anoN;

    var cat = $('#tipoCategoria').val();
    if (idade < 18 && cat == "TITULAR") {
        $('.mostrarTitularFina').show();
        $('input[name="cpfTitular"]').prop("required", true);
        $('input[name="nameTitular"]').prop("required", true);
    } else {
        $('.mostrarTitularFina').hide();
        $('input[name="cpfTitular"]').prop("required", false);
        $('input[name="nameTitular"]').prop("required", false);
    }

    if (idade <= 16) {
        $('.titlerg').html('Documento de filiação com titular<span class="colorRed">*</span>');
        return $('input[name="arquivo_rg"]').prop("required", true);
    } else if (idade == 17 && mesN < mes_atual) {
        $('.titlerg').html('Documento de filiação com titular<span class="colorRed">*</span>');
        return $('input[name="arquivo_rg"]').prop("required", true);
    }


});

$('.emissaoRg').blur(function (event) {

    var ani = $(this).val();

    vet = ani.split("/");
    dia = vet[0];
    mes = vet[1];
    ano = vet[2];

    if (dia > 31 || dia == 00) {
        alert("Preencha um dia válido para a emissão do Rg");
        $('input[name="dataEmissaoRg"]').val("");
    } else if (mes > 12 || mes == 00) {
        alert("Preencha um mês válido para a emissão do Rg");
        $('input[name="dataEmissaoRg"]').val("");
    } else if (mes == 2 && dia > 29) {
        alert("Preencha uma data válida");
        $('input[name="dataEmissaoRg"]').val("");
    }

    var data = new Date(ano, mes - 1, dia);
    var hoje = new Date();

    if (data > hoje) {
        alert("A data para a emissão do Rg não pode ser uma data futura.");
        $('input[name="dataEmissaoRg"]').val("");
    }

});

$('#nascimentoResponsavel').blur(function (event) {

    var ani = $(this).val();

    vet = ani.split("/");
    dia = vet[0];
    mes = vet[1];
    ano = vet[2];

    if (dia > 31 || dia == 00) {
        alert("Preencha um dia válido para a data de nascimento do contato principal");
        $('input[name="nascimentoResponsavel"]').val("");
    } else if (mes > 12 || mes == 00) {
        alert("Preencha um mês válido para a data de nascimento do contato principal");
        $('input[name="nascimentoResponsavel"]').val("");
    } else if (mes == 2 && dia > 29) {
        alert("Preencha uma data válida para data de nascimento do contato principal");
        $('input[name="nascimentoResponsavel"]').val("");
    }

    var data = new Date(ano, mes - 1, dia);
    var hoje = new Date();

    if (data > hoje) {
        alert("Data de nascimento do contato principal não pode ser uma data futura.");
        $('input[name="nascimentoResponsavel"]').val("");
    }

});

$('.limparDolar').keyup(function (event) {
    var dolar = $(this).val();
    dolar = dolar.replace("$", "");
    dolar = dolar.replace("&", " E ");
    dolar = dolar.replace("*", "");
    dolar = dolar.replace("#", "");
    dolar = dolar.replace("%", "");
    dolar = dolar.replace("'", "");
    dolar = dolar.replace("''", "");
    $(this).val(dolar);
});

$('.validaNomesPessoas').keyup(function (event) {
    var query = $(this).val();
    query = query.replace(/[^a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËÚúíÍóÓõÕôÔöÖüÜñÑçÇ ']/g, '');
    $(this).val(query);
});




$('#nascimentoResponsavelAlternativo').blur(function (event) {

    var ani = $(this).val();

    vet = ani.split("/");
    dia = vet[0];
    mes = vet[1];
    ano = vet[2];

    if (dia > 31 || dia == 00) {
        alert("Preencha um dia válido para a data de nascimento do contato alternativo");
        $('input[name="nascimentoResponsavelAlternativo"]').val("");
    } else if (mes > 12 || mes == 00) {
        alert("Preencha um mês válido para a data de nascimento do contato alternativo");
        $('input[name="nascimentoResponsavelAlternativo"]').val("");
    } else if (mes == 2 && dia > 29) {
        alert("Preencha uma data válida para data de nascimento do contato alternativo");
        $('input[name="nascimentoResponsavelAlternativo"]').val("");
    }

    var data = new Date(ano, mes - 1, dia);
    var hoje = new Date();

    if (data > hoje) {
        alert("Data de nascimento do contato alternativo não pode ser uma data futura.");
        $('input[name="nascimentoResponsavelAlternativo"]').val("");
    }

});


$('.clicando').click(function (event) {
    var id = $(this).attr('data-id2');

    if ($('#key_' + id).is(':visible')) {
        $('#key_' + id).hide();
    } else {
        $('#key_' + id).show();
    }
});


$('.status_lead').change(function () {
    var value = $('select[name="status_lead"]').val();
    $('input[name="data_nova_contactacao"]').prop("required", false);

    if (value == "Retornar_outro_dia" || value == "Ninguem_atendeu") {
        $('.novaContactacao').show();
        $('.motivo_perda').hide();
        $('.data_agendamento').hide();
        $('input[name="data_nova_contactacao"]').prop("required", true);

        $('input[name="data_agendamento"]').prop("required", false);

        $('input[name="data_agendamento"]').val(null);
        $('select[name="motivo_perda"]').val(null);
        $('input[name="data_perda"]').val(null);
    } else if (value == "Sem_interesse") {
        $('.motivo_perda').show();
        $('.novaContactacao').hide();
        $('.data_agendamento').hide();

        $('input[name="data_nova_contactacao"]').prop("required", false);
        $('input[name="data_agendamento"]').prop("required", false);

        $('input[name="data_agendamento"]').val(null);
        $('input[name="data_nova_contactacao"]').val(null);
    } else if (value == "Agendado_Visita") {
        $('.data_agendamento').show();
        $('input[name="data_agendamento"]').prop("required", true);

        $('input[name="data_nova_contactacao"]').prop("required", false);

        $('.novaContactacao').hide();
        $('.motivo_perda').hide();

        $('select[name="motivo_perda"]').val(null);
        $('input[name="data_nova_contactacao"]').val(null);
    } else {
        $('.novaContactacao').hide();
        $('.motivo_perda').hide();
        $('.data_agendamento').hide();

        $('input[name="data_nova_contactacao"]').prop("required", false);
        $('input[name="data_agendamento"]').prop("required", false);

        $('input[name="data_agendamento"]').val(null);
        $('select[name="motivo_perda"]').val('');
        $('input[name="data_nova_contactacao"]').val(null);
    }

});

$('.status_lead').trigger('change');
$('.tipoBeneficiario').trigger('change');


$('.possui_plano').change(function () {
    var value = $('select[name="possui_plano"]').val();

    if (value == 1) {
        $('.qual_plano').show();
        $('.data_expiracao_plano').show();
    } else {
        $('.qual_plano').hide();
        $('.data_expiracao_plano').hide();

        $('input[name="qual_plano"]').val(null);
        $('input[name="data_expiracao_plano"]').val(null);
    }
});

$('.possui_plano').trigger('change')

$('.newDate').blur(function (event) {
    $('.mostrarError').hide();
    var valueData = $('input[name="data_nova_contactacao"]').val();

    var dataAtual = new Date();

    var arrData = valueData.split('/');

    var date = new Date(arrData[2], arrData[1] - 1, arrData[0]);

    dataAtual.setHours(00);
    dataAtual.setMinutes(00);
    dataAtual.setSeconds(00);
    dataAtual.setMilliseconds(00);

    if (dataAtual > date) {
        $('input[name="data_nova_contactacao"]').val(null);
        $('.mostrarError').show();
    }

    dataAtual.setDate(dataAtual.getDate() + 15);

    if (date > dataAtual) {
        $('input[name="data_nova_contactacao"]').val(null);
        $('.mostrarError').show();
    }
});

$('.dataAgendamento').blur(function (event) {
    $('.mostrarError').hide();
    var valueData = $('input[name="data_agendamento"]').val();

    var dataAtual = new Date();

    var arrData = valueData.split('/');

    var date = new Date(arrData[2], arrData[1] - 1, arrData[0]);

    dataAtual.setHours(00);
    dataAtual.setMinutes(00);
    dataAtual.setSeconds(00);
    dataAtual.setMilliseconds(00);

    if (dataAtual > date) {
        $('input[name="data_agendamento"]').val(null);
        $('.mostrarError').show();
    }

    dataAtual.setDate(dataAtual.getDate() + 15);

    if (date > dataAtual) {
        $('input[name="data_agendamento"]').val(null);
        $('.mostrarError').show();
    }
});

$('.dataExpiracaoPlano').on('blur', function (event) {

    $('.mostrarError1').hide();
    var valueData = $('input[name="data_expiracao_plano"]').val();
    var dataAtual = new Date();

    var arrData = valueData.split('/');

    var date = new Date(arrData[2], arrData[1] - 1, arrData[0]);

    dataAtual.setHours(00);
    dataAtual.setMinutes(00);
    dataAtual.setSeconds(00);
    dataAtual.setMilliseconds(00);

    if (dataAtual > date) {
        $('input[name="data_expiracao_plano"]').val(null);
        $('.mostrarError1').show();
    }

});


$("#formAddSimu").submit(function (event) {
    $('#BtnformAddSimu').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formCnpjSimu").submit(function (event) {
    $('#btnCnpjSimu').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formEditSimu").submit(function (event) {
    $('#BtnEditSimu').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formEmailSimu").submit(function (event) {
    $('#btnEmailSimu').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formVidasSimu").submit(function (event) {
    $('#btnVidasSimu').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formDeleteSimu").submit(function (event) {
    $('#btnDeleteSimu').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formPlanosSimu").submit(function (event) {
    $('#btnPlanosSimu').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formAddProp").submit(function (event) {
    $('#btnAddProp').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formCnpjProp").submit(function (event) {
    $('#btnCnpjProp').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formCpfProp").submit(function (event) {
    $('#btnCpfProp').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formEditProp").submit(function (event) {
    $('#btnEditProp').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formEmailProp").submit(function (event) {
    $('#btnEmailProp').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formDeleteProp").submit(function (event) {
    $('#btnDeleteProp').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formBenefProp").submit(function (event) {

    document.forms['formBenefProp'].submit();


    $('#btnBenefProp').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formPlanoProp").submit(function (event) {
    $('#btnPlanoProp').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formImportCsv").submit(function (event) {
    $('#enviarCSV').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#formLeads").submit(function (event) {
    $('#enviarLead').attr('disabled', 'disabled');
    $('#salvarLead').attr('disabled', 'disabled');
    $('#loadCompleto').show();
});

$("#simulacaoPropostaLoad").click(function (event) {
    $('#loadCompleto').show();
});

$("#cadastraNovoBene").click(function (event) {
    $('#loadCompleto').show();
});


$('#qtVidasProposta').change(function () {
    var tipoEmpresa = $('select[name=qtVidasProposta]').val();
    tipoEmpresa = tipoEmpresa.split(" ")
    value = tipoEmpresa[2]
    if (value > 29) {
        alert("Das " + value + " vidas, apenas 29 poderão ser cadastradas como beneficiários. Entre em contato com seu gestor samp para mais informações.");
    }

});

$('.addClassError').keyup(function (event) {
    var query = $(this).val();
    query = query.replace(/[^çàáâãèéêìíòóôõùúû\.,:a-zA-Z0-9 ]/gi, '');
    $(this).val(query);
});

$('#cpf').keyup(function (event) {
    if ($('#cpf').prop('readonly')) {
        return
    }
    var cpf = $('input[name="cpf"]').val();
    if (cpf.length < 14) {
        return;
    }

    cpf = cpf.replace(/[^\d]+/g, '');
    if (cpf == '') return false;
    // Elimina CPFs invalidos conhecidos	
    if (cpf.length != 11 ||
        cpf == "00000000000" ||
        cpf == "11111111111" ||
        cpf == "22222222222" ||
        cpf == "33333333333" ||
        cpf == "44444444444" ||
        cpf == "55555555555" ||
        cpf == "66666666666" ||
        cpf == "77777777777" ||
        cpf == "88888888888" ||
        cpf == "99999999999") {
        $('#btnCpfProp').prop('disabled', true);
        $('input[name="cpf"]').val('');
        return $("#errorCpfInvalido").show();
    }

    // Valida 1o digito	
    add = 0;
    for (i = 0; i < 9; i++)
        add += parseInt(cpf.charAt(i)) * (10 - i);
    rev = 11 - (add % 11);
    if (rev == 10 || rev == 11)
        rev = 0;
    if (rev != parseInt(cpf.charAt(9))) {
        $('#btnCpfProp').prop('disabled', true);
        $('input[name="cpf"]').val('');
        return $("#errorCpfInvalido").show();
    }
    // Valida 2o digito	
    add = 0;
    for (i = 0; i < 10; i++)
        add += parseInt(cpf.charAt(i)) * (11 - i);
    rev = 11 - (add % 11);
    if (rev == 10 || rev == 11)
        rev = 0;
    if (rev != parseInt(cpf.charAt(10))) {
        $('#btnCpfProp').prop('disabled', true);
        $('input[name="cpf"]').val('');
        return $("#errorCpfInvalido").show();
    }

    $('#btnCpfProp').prop('disabled', false);
    return $("#errorCpfInvalido").hide();

});


$('#cpfNovoBene').keyup(function (event) {
    var cpf = $('input[name="cpf"]').val();
    if (cpf.length < 14) {
        return;
    }
    cpf = cpf.replace(/[^\d]+/g, '');
    if (cpf == '') return false;
    // Elimina CPFs invalidos conhecidos	
    if (cpf.length != 11 ||
        cpf == "00000000000" ||
        cpf == "11111111111" ||
        cpf == "22222222222" ||
        cpf == "33333333333" ||
        cpf == "44444444444" ||
        cpf == "55555555555" ||
        cpf == "66666666666" ||
        cpf == "77777777777" ||
        cpf == "88888888888" ||
        cpf == "99999999999") {
        $('#btnCpfProp').prop('disabled', true);
        return $("#errorCpf").show();
    }

    // Valida 1o digito	
    add = 0;
    for (i = 0; i < 9; i++)
        add += parseInt(cpf.charAt(i)) * (10 - i);
    rev = 11 - (add % 11);
    if (rev == 10 || rev == 11)
        rev = 0;
    if (rev != parseInt(cpf.charAt(9))) {
        $('#btnCpfProp').prop('disabled', true);
        return $("#errorCpf").show();
    }
    // Valida 2o digito	
    add = 0;
    for (i = 0; i < 10; i++)
        add += parseInt(cpf.charAt(i)) * (11 - i);
    rev = 11 - (add % 11);
    if (rev == 10 || rev == 11)
        rev = 0;
    if (rev != parseInt(cpf.charAt(10))) {
        $('#btnCpfProp').prop('disabled', true);
        return $("#errorCpf").show();
    }

    $('#btnCpfProp').prop('disabled', false);
    return $("#errorCpf").hide();

});

$(".validarCpfPro").click(function (event) {
    event.preventDefault();
    var cpf = $('input[name=cpf]').val();
    var idCorretor = $('#idCorretorLogado').val();
    var data = {
        cpf: cpf,
        idCorretor: idCorretor
    };

    $.ajax({
        url: baseUrl + 'Validacoes/validarDiasPF',
        type: 'POST',
        dataType: 'json',
        data: data,
        async: false
    })
        .done(function (result) {
            if (result.status == "error") {
                alert(result.msg);
                ('input[name=cpf]').val('');
            } else {
                $("#formCpfProp").submit();
            }
        })
        .fail(function () { })
        .always(function () { });
});


$('#cpfResponsavel').keyup(function (event) {
    var cpf = $('input[name="cpfResponsavel"]').val();
    if (cpf.length < 14) {
        return;
    }


    cpf = cpf.replace(/[^\d]+/g, '');
    if (cpf == '') return false;
    // Elimina CPFs invalidos conhecidos	
    if (cpf.length != 11 ||
        cpf == "00000000000" ||
        cpf == "11111111111" ||
        cpf == "22222222222" ||
        cpf == "33333333333" ||
        cpf == "44444444444" ||
        cpf == "55555555555" ||
        cpf == "66666666666" ||
        cpf == "77777777777" ||
        cpf == "88888888888" ||
        cpf == "99999999999") {
        $('#btnCpfProp').prop('disabled', true);
        return $("#errorCpf").show();
    }

    // Valida 1o digito	
    add = 0;
    for (i = 0; i < 9; i++)
        add += parseInt(cpf.charAt(i)) * (10 - i);
    rev = 11 - (add % 11);
    if (rev == 10 || rev == 11)
        rev = 0;
    if (rev != parseInt(cpf.charAt(9))) {
        $('#btnCpfProp').prop('disabled', true);
        return $("#errorCpf").show();
    }
    // Valida 2o digito	
    add = 0;
    for (i = 0; i < 10; i++)
        add += parseInt(cpf.charAt(i)) * (11 - i);
    rev = 11 - (add % 11);
    if (rev == 10 || rev == 11)
        rev = 0;
    if (rev != parseInt(cpf.charAt(10))) {
        $('#btnCpfProp').prop('disabled', true);
        return $("#errorCpf").show();
    }

    $('#btnCpfProp').prop('disabled', false);
    return $("#errorCpf").hide();

});

$('#cnpj').keydown(function (e) {
    $('#btnCnpjProp').prop('disabled', true);
});



$('#cpf').click(function (e) {
    $('#btnCpfProp').prop('disabled', true);
});


$('.checarClienteSamp').click(function (e) {
    $('#btnCpfProp').prop('disabled', true);
});


$(document).ready(function () {
    $('#cnpj2').keyup();
    $('.atualizaDiaVencimentoPF').change();
});

$('#cnpj').keyup(function (event) {
    var cnpj = $('input[name="cnpj"]').val();

    cnpj = cnpj.replace(/[^\d]+/g, '');

    if (cnpj == '') return false;

    if (cnpj.length < 14) {
        $('#errorCnpj').prop('disabled', true);
        return false;
    }


    // Elimina CNPJs invalidos conhecidos
    if (cnpj == "00000000000000" ||
        cnpj == "11111111111111" ||
        cnpj == "22222222222222" ||
        cnpj == "33333333333333" ||
        cnpj == "44444444444444" ||
        cnpj == "55555555555555" ||
        cnpj == "66666666666666" ||
        cnpj == "77777777777777" ||
        cnpj == "88888888888888" ||
        cnpj == "99999999999999") {
        $('#btnCnpjProp').prop('disabled', true);
        return $("#errorCnpj").show();
    }

    // Valida DVs
    tamanho = cnpj.length - 2
    numeros = cnpj.substring(0, tamanho);
    digitos = cnpj.substring(tamanho);
    soma = 0;
    pos = tamanho - 7;
    for (i = tamanho; i >= 1; i--) {
        soma += numeros.charAt(tamanho - i) * pos--;
        if (pos < 2)
            pos = 9;
    }
    resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
    if (resultado != digitos.charAt(0)) {
        $('#btnCnpjProp').prop('disabled', true);
        return $("#errorCnpj").show();
    }

    tamanho = tamanho + 1;
    numeros = cnpj.substring(0, tamanho);
    soma = 0;
    pos = tamanho - 7;
    for (i = tamanho; i >= 1; i--) {
        soma += numeros.charAt(tamanho - i) * pos--;
        if (pos < 2)
            pos = 9;
    }
    resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
    if (resultado != digitos.charAt(1)) {
        $('#btnCnpjProp').prop('disabled', true);
        return $("#errorCnpj").show();
    }


    $('#btnCnpjProp').prop('disabled', false);
    return $("#errorCnpj").hide();

});

$('#cnpj2').keyup(function (event) {
    var cnpj = $('input[name="cnpj"]').val();

    cnpj = cnpj.replace(/[^\d]+/g, '');

    if (cnpj == '') return false;

    if (cnpj.length < 14) {
        $('#btnCnpjSimu').prop('disabled', true);
        return false;
    }

    // Elimina CNPJs invalidos conhecidos
    if (cnpj == "00000000000000" ||
        cnpj == "11111111111111" ||
        cnpj == "22222222222222" ||
        cnpj == "33333333333333" ||
        cnpj == "44444444444444" ||
        cnpj == "55555555555555" ||
        cnpj == "66666666666666" ||
        cnpj == "77777777777777" ||
        cnpj == "88888888888888" ||
        cnpj == "99999999999999") {
        $('#btnCnpjSimu').prop('disabled', true);
        return $("#errorCnpj").show();
    }

    // Valida DVs
    tamanho = cnpj.length - 2
    numeros = cnpj.substring(0, tamanho);
    digitos = cnpj.substring(tamanho);
    soma = 0;
    pos = tamanho - 7;
    for (i = tamanho; i >= 1; i--) {
        soma += numeros.charAt(tamanho - i) * pos--;
        if (pos < 2)
            pos = 9;
    }
    resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
    if (resultado != digitos.charAt(0)) {
        $('#btnCnpjSimu').prop('disabled', true);
        return $("#errorCnpj").show();
    }

    tamanho = tamanho + 1;
    numeros = cnpj.substring(0, tamanho);
    soma = 0;
    pos = tamanho - 7;
    for (i = tamanho; i >= 1; i--) {
        soma += numeros.charAt(tamanho - i) * pos--;
        if (pos < 2)
            pos = 9;
    }
    resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;
    if (resultado != digitos.charAt(1)) {
        $('#btnCnpjSimu').prop('disabled', true);
        return $("#errorCnpj").show();
    }


    $('#btnCnpjSimu').prop('disabled', false);
    return $("#errorCnpj").hide();

});




$('.estadosId').change(function () {
    var id = $(this).children(":selected").attr("id");

    $.ajax({
        url: 'https://servicodados.ibge.gov.br/api/v1/localidades/estados/' + id + '/municipios/',
        type: 'GET',
        dataType: 'json'
    })
        .done(function (resultado) {

            $('#naturalidade').empty();
            $('#naturalidade').append('<option value="">Selecione uma naturalidade</option>');
            resultado.forEach(function (item) {
                $('#naturalidade').append('<option value="' + item.nome + '">' + item.nome + '</option>');
            });

            $('#naturalidade').selectpicker('refresh');
            setTimeout(function () {
                if ($('#naturalidade').data('cidade') != '') {
                    if ($('#naturalidade').find('option[value="' + $('#naturalidade').data('cidade') + '"]').length == 1) {
                        $('.naturalidade').selectpicker('val', $('#naturalidade').data('cidade'));
                    }
                }
            }, 100);

        })
        .always(function () { });
});

$('#motivorejeicaoselectpick').on('change', function () {
    $('#containerspm').hide()
    $('#motivoCancelamento').attr('required', false);
    var valor = $('select[name=motivorejeicaoselectpick]').val();

    if (valor == "Outros") {
        $('#containerspm').show()
        $('#motivoCancelamento').attr('required', true);
    }
});


$('#naturalidade').on('show.bs.select', function () {
    $("select.estadosId").change();
});

$('.pesquisarEstados').on('show.bs.select', function () {

    $('#estadoNascimento').empty();
    $.ajax({
        url: 'https://servicodados.ibge.gov.br/api/v1/localidades/estados/',
        type: 'GET',
        dataType: 'json'
    })
        .done(function (resultado) {

            resultado.forEach(function (item) {
                $('#estadoNascimento').append('<option id="' + item.id + '" value="' + item.nome + '">' + item.nome + '</option>');
            });

            $('#estadoNascimento').selectpicker('refresh');
            setTimeout(function () {
                if ($('#estadoNascimento').data('estado') != '') {
                    $('.pesquisarEstados').selectpicker('val', $('#estadoNascimento').data('estado'));
                    $("select.estadosId").change();
                }
            }, 100);

        })
        .always(function () { });

});


function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#mostrarDeclaracao').prop('href', e.target.result);
        }
        reader.readAsDataURL(input.files[0]);
    }
}

$("#declaracao_saude").change(function () {
    readURL(this);
});

$('.btnMostrar').click(function (e) {
    var id = $(this).attr('data-id');

    if ($('.show_' + id).is(':visible')) {
        $('.show_' + id).hide();
    } else {
        $('.show_' + id).show();
    }

    // $('.show_'+id).show();
});

$("#tipoBeneficiario").change(function () {
    $("#celular").change();
});

$("#tipoBeneficiario").change(function () {
    $("#email").change();
    $('#testeVida').change();

});

$('#inscricaoEstadual').on('keyup', function (event) {
    var texto = $("#inscricaoEstadual").val();
    if (texto.length > 25) {
        $("#inscricaoEstadual").val(texto.substring(0, texto.length - 1));
        alert("Inscrição estadual não pode conter mais que 25 digitos");
    }
});

$('#inscricaoMunicipal').on('keyup', function (event) {
    var texto = $("#inscricaoMunicipal").val();
    if (texto.length > 25) {
        $("#inscricaoMunicipal").val(texto.substring(0, texto.length - 1));
        alert("Inscrição municipal não pode conter mais que 25 digitos");
    }
});

$('#limiteNumeroEmpresa').on('change', function (event) {
    var texto = $("#limiteNumeroEmpresa").val();
    if (texto == "sn" || texto == "SN" || texto == "s/n" || texto == "Sn" || texto == "S/n") {
        texto = "S/N"
        $("#limiteNumeroEmpresa").val(texto)
    }
    var intRegex = new RegExp('^[0-9]*$');
    var letra = "S/N"
    validoNumero = intRegex.test(texto)
    validoSN = texto.toUpperCase() == "S/N" ? true : false;

    if (validoNumero == false && validoSN == false) {
        alert("Número inválido, digite somente números")
        $("#limiteNumeroEmpresa").val("")
    } else if (texto.length > 10) {
        $("#limiteNumeroEmpresa").val(texto.substring(0, texto.length - 1));
        alert("Número não pode conter mais que 10 digitos");
    }
});

$('#limiteNumeroEmpresa2').on('change', function (event) {
    var texto = $("#limiteNumeroEmpresa2").val();
    if (texto == "sn" || texto == "SN" || texto == "s/n") {
        texto = "S/N"
        $("#limiteNumeroEmpresa2").val(texto)
    }
    var intRegex = new RegExp('^[0-9]*$');
    var letra = "S/N"
    validoNumero = intRegex.test(texto)
    validoSN = texto.toUpperCase() == "S/N" ? true : false;

    if (validoNumero == false && validoSN == false) {
        alert("Número inválido, digite somente números")
        $("#limiteNumeroEmpresa2").val("")
    } else if (texto.length > 10) {
        $("#limiteNumeroEmpresa2").val(texto.substring(0, texto.length - 1));
        alert("Número não pode conter mais que 10 digitos");
    }
});

$('#corresNumero').on('change', function (event) {
    var texto = $("#corresNumero").val();
    if (texto == "sn" || texto == "SN" || texto == "s/n" || texto == "Sn" || texto == "S/n") {
        texto = "S/N"
        $("#corresNumero").val(texto)
    }
    var intRegex = new RegExp('^[0-9]*$');
    var letra = "S/N"
    validoNumero = intRegex.test(texto)
    validoSN = texto.toUpperCase() == "S/N" ? true : false;

    if (validoNumero == false && validoSN == false) {
        alert("Número inválido, digite somente números")
        $("#corresNumero").val("")
    } else if (texto.length > 10) {
        $("#corresNumero").val(texto.substring(0, texto.length - 1));
        alert("Número não pode conter mais que 10 digitos");
    }
});

$('#numSimulacao').on('change', function (event) {
    var texto = $("#numSimulacao").val();
    if (texto == "sn" || texto == "SN" || texto == "s/n") {
        texto = "S/N"
        $("#numSimulacao").val(texto)
    }
    var intRegex = new RegExp('^[0-9]*$');
    var letra = "S/N"
    validoNumero = intRegex.test(texto)
    validoSN = texto.toUpperCase() == "S/N" ? true : false;

    if (validoNumero == false && validoSN == false) {
        alert("Número inválido, digite somente números")
        $("#numSimulacao").val("")
    } else if (texto.length > 10) {
        $("#numSimulacao").val(texto.substring(0, texto.length - 1));
        alert("Número não pode conter mais que 10 digitos");
    }
});

$('#resiNumero').on('keyup', function (event) {
    var texto = $("#resiNumero").val();
    if (texto.length > 10) {
        $("#resiNumero").val(texto.substring(0, texto.length - 1));
        alert("Número não pode conter mais que 10 digitos");
    }
});



$('#numeroNascido').on('keyup', function (event) {
    var texto = $("#numeroNascido").val();
    if (texto.length > 20) {
        $("#numeroNascido").val(texto.substring(0, texto.length - 1));
        alert("Declaração nascido vivo não pode conter mais que 20 digitos");
    }
});

$('.validaTrocaPME').change(function () {
    var vidasAntes = $(this).prop("defaultValue");
    var vidas = $(this).val();
    if ((vidasAntes < 29 && vidas > 29) && vidasAntes != "") {
        alert("O tipo de Empresa é PME , não é possível alterar o Nº para maior que 29 vidas")
        $(this).val(vidasAntes);
    }
});

$('select[name="naturezaJuridica"]').on('change', function (e) {
    if ($(this).find('option:selected').attr('empresarioindividual')) {

        $('input[name="gfip"]').attr('required', false);
        $('.titlegfip').html('GFIP / Vinculo empregatício');
        $('.mei').show();
    } else {
        $('input[name="gfip"]').attr('required', true);
        $('.titlegfip').html('GFIP / Vinculo empregatício<span class="colorRed">*</span>');
        $('.mei').hide();
    }
});

//Hoje congenere independe de sindicato
// if ($('input[name="isSindicato"]').length > 0 && $('input[name="isSindicato"]').val() == '1') {
if ($('input[name="planos[]"]').length > 0) {
    $('input[name="planos[]"]').change(function (e) {

        var currentCongenere = $(e.currentTarget).attr('congenere');
        var currentValue = e.currentTarget.value;

        $('input[name="planos[]"]').each(function (i, html) {

            if (!$('input[name="planos[]"]').eq(i).prop('checked')) {
                return;
            }

            var value = $('input[name="planos[]"]').eq(i).val();
            var congenere = $('input[name="planos[]"]').eq(i).attr('congenere');

            if (value != currentValue && currentCongenere != congenere) {
                $('input[name="planos[]"]').eq(i).prop('checked', false);
            }
        });

    });
}


if ($('input[name="planos[]"]').length > 0) {
    $('input[name="planos[]"]').change(function (e) {

        var currentCongenere = $(e.currentTarget).attr('tpPlano');
        var currentValue = e.currentTarget.value;

        $('input[name="planos[]"]').each(function (i, html) {

            if (!$('input[name="planos[]"]').eq(i).prop('checked')) {
                return;
            }

            var value = $('input[name="planos[]"]').eq(i).val();
            var congenere = $('input[name="planos[]"]').eq(i).attr('tpPlano');

            if (value != currentValue && currentCongenere != congenere) {
                $('input[name="planos[]"]').eq(i).prop('checked', false);
            }
        });
    });
}

$(".validarPlanos").change(function () {

    var tipoEmpresa = $('select[name=qtVidasProposta]').val();
    if (typeof tipoEmpresa !== "undefined") {
        tipoEmpresa = tipoEmpresa.split(" ")
        tipoEmpresa = tipoEmpresa[2]
    }
    if (typeof tipoEmpresa === "undefined") {
        tipoEmpresa = $('select[name=qtVidasSimulacao]').val();
        tipoEmpresa = tipoEmpresa.split(" ")
        tipoEmpresa = tipoEmpresa[2]
    }
    var sindicato = $('select[name=sindicato]').val();
    // var segAssistencial = $('select[name=segmentacao]').val();
    var data = {
        tipoEmpresa: tipoEmpresa,
        sindicato: sindicato
    };

    if ((tipoEmpresa != null && tipoEmpresa != "") && (sindicato != null && sindicato != "")) {
        $.ajax({
            url: baseUrl + 'Validacoes/validarPlanos',
            type: 'POST',
            dataType: 'json',
            data: data
        }).done(function (result) {

            if (result == 0) {
                alert("Não existe plano disponível para as configurações selecionadas, por favor altere algum dos campos:\nSegmentação Assistencial\nTabela");
            }

        })
            .fail(function () { })
            .always(function () { });

    }

});


//validar agora o email

$("#email").change(function () {
    var email = $('input[name="email"]').val();
    var idProposta = $('input[name="idProposta"]').val();
    var idBene = $('input[name="idBeneficiario"]').val();

    var titular = $('select[name=tipoBeneficiario]').val();

    if (idBene == "") {
        idBene = 0;
    }

    var data = {
        idBene: idBene,
        email: email,
        idProposta: idProposta,
        titular: titular
    };

    // $.ajax({
    //     url: baseUrl + 'Validacoes/validarEmail',
    //     // url: baseUrl + 'Services/ValidarBeneficiario/validarTelefone/' + idBene + '/' + celular + '/' + idProposta,
    //     type: 'POST',
    //     dataType: 'json',
    //     data: data
    // })n
    //     .done(function (result) {

    //         if (result.status == "error") {
    //             alert(result.msg);
    //             $('input[name="email"]').val("");
    //         }
    //     })
    //     .fail(function () {
    //     })
    //     .always(function () {
    //     });


});
$(document).ready(function () {
    var id = $('input[name="position"]').val();
    var pos = 0;
    if (id == 1) {
        pos = 230;
    } else if (id == 2) {
        pos = 480;
    } else if (id == 3) {
        pos = 700;
    } else if (id == 4) {
        pos = 940;
    } else if (id == 5) {
        pos = 1140;
    } else if (id == 6) {
        pos = 1300;
    }
    $("div.pegandoPosition").scrollLeft(pos);

    $('#cpfNovoBene2').keyup();

});

function rpaCRM(crm) {
    return new Promise(function (resolve, reject) {
        var instituicao = $('#instituicoes').val();
        if (instituicao == '' || instituicao == null) {
            notify('Selecione uma instituição');
            $('#conselhoRegional').val('');
            return;
        }
        $('.loading-animation').show();
        $('#conselhoRegional, #escapeCRM').prop('disabled', true);
        $.ajax({
            url: baseUrl + 'Prestador/Main/validateCRM?crm=' + crm + '&instituicao=' + instituicao,
            type: 'POST',
            data: {
                crm: crm
            },
            dataType: 'json',
            async: true,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.data.replace(/\n/g, "") == 'ATIVO') {
                    // CRM válido, permitir o input
                    resolve(true);
                } else {
                    // CRM inválido, bloquear o input
                    reject(false);
                }
            },
            error: function () {
                console.log('Erro na requisição AJAX');
                reject(false);
            },
            complete: function () {
                $('.loading-animation').hide();
                $('#conselhoRegional, #escapeCRM').prop('disabled', false);
            }
        });
    });
}

function rpaCRO(cro) {
    return new Promise(function (resolve, reject) {
        var instituicao = $('#instituicoes').val();
        if (instituicao == '' || instituicao == null) {
            notify('Selecione uma instituição');
            $('#conselhoRegional').val('');
            return;
        }
        $('.loading-animation').show();
        $('#conselhoRegional, #escapeCRM').prop('disabled', true);
        $.ajax({
            url: baseUrl + 'Prestador/Main/validateCRO?cro=' + cro + '&instituicao=' + instituicao,
            type: 'POST',
            data: {
                cro: cro
            },
            dataType: 'json',
            async: true,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.data.replace(/\n/g, "") == 'ATIVO') {
                    // CRM válido, permitir o input
                    resolve(true);
                } else {
                    // CRM inválido, bloquear o input
                    reject(false);
                }
            },
            error: function () {
                console.log('Erro na requisição AJAX');
                reject(false);
            },
            complete: function () {
                $('.loading-animation').hide();
                $('#conselhoRegional, #escapeCRM').prop('disabled', false);
            }
        });
    });
}

$(".validaCRM").change(function () {
    var crm = $(this).val();
    const tipoSelec = $('#tipo :selected').text();
    $("#errorCRM").hide();
    $("#validCRM").hide();
    if (tipoSelec == 'Médico(a)' || tipoSelec == 'Médico') {
        if (crm == "") {
            document.getElementById('errorCRM').style.display = 'block';
            $("#errorCRM").text("CRM Inválido!");
            $("#errorCRM").show();
            return;
        } else if (crm.length < 4 || crm.length > 8) {
            document.getElementById('errorCRM').style.display = 'block';
            $("#errorCRM").text("CRM Incompleto!");
            $("#errorCRM").show();
            return;
        } else {
            $("#errorCRM").hide();
        }
        rpaCRM(crm)
            .then(function (result) {
                document.getElementById('validCRM').style.display = 'block';
                $("#validCRM").text("CRM validado!");
                $("#errorCRM").hide();
                document.getElementById("escapeCRMdiv").style.display = "none";
                $('#escapeCRM').attr('checked', false);
                $("#errorCRM").parent().removeClass('form-errorCRM');
            })
            .catch(function (error) {
                document.getElementById('errorCRM').style.display = 'block';
                $("#errorCRM").text("CRM Inválido ou Inativo!");
                $("#errorCRM").show();
                document.getElementById("escapeCRMdiv").style.display = "block";
                $('#escapeTxt').text('Alego que meu CRM está em dia e que o mesmo é válido.');
                $("#errorCRM").parent().addClass('form-errorCRM');
                setTimeout(function () {
                    $('#crm').val('');  // Limpar o valor do input após um atraso de 2 segundos
                }, 3000);
            });
    } else if (tipoSelec == 'Bucomaxilo') {
        if (crm == "") {
            document.getElementById('errorCRM').style.display = 'block';
            $("#errorCRM").text("CRO Inválido!");
            $("#errorCRM").show();
            return;
        } else if (crm.length < 4 || crm.length > 8) {
            document.getElementById('errorCRM').style.display = 'block';
            $("#errorCRM").text("CRO Incompleto!");
            $("#errorCRM").show();
            return;
        } else {
            $("#errorCRM").hide();
        }
        rpaCRO(crm)
            .then(function (result) {
                document.getElementById('validCRM').style.display = 'block';
                $("#validCRM").text("CRO validado!");
                $("#errorCRM").hide();
                document.getElementById("escapeCRMdiv").style.display = "none";
                $('#escapeCRM').attr('checked', false);
                $("#errorCRM").parent().removeClass('form-errorCRM');
            })
            .catch(function (error) {
                document.getElementById('errorCRM').style.display = 'block';
                $("#errorCRM").text("CRO Inválido ou Inativo!");
                $("#errorCRM").show();
                document.getElementById("escapeCRMdiv").style.display = "block";
                $('#escapeTxt').text('Alego que meu CRO está em dia e que o mesmo é válido.');
                $("#errorCRM").parent().addClass('form-errorCRM');
                setTimeout(function () {
                    $('#crm').val('');  // Limpar o valor do input após um atraso de 2 segundos
                }, 3000);
            });
    }
});

$('#dataAjustada').on('blur', function () {

    var partesData = $(this).val().split('/');
    var dia = parseInt(partesData[0], 10);
    var mes = parseInt(partesData[1], 10) - 1;
    var ano = parseInt(partesData[2], 10);

    var dataAtual = new Date();
    var idade = dataAtual.getFullYear() - ano;
    if (dataAtual.getMonth() < mes || (dataAtual.getMonth() === mes && dataAtual.getDate() < dia)) {
        idade--;
    }
    console.log(dia, mes, ano);
    if (dia > 31) {
        notify('Dia do nascimento inválido!');
        $(this).val("");
    } else if (mes > 11) {
        notify('Mês do nascimento inválido!');
        $(this).val("");
    } else if (ano >= dataAtual.getFullYear() || ano <= 1900) {
        notify('Ano do nascimento inválido!');
        $(this).val("");
    } else if (idade < 18) {
        notify('Não é possível cadastrar usuário menor de idade!');
        $(this).val("");
    }

});

$('.validaData').on('blur', function () {
    var partesData = $(this).val().split('/');
    var dia = parseInt(partesData[0], 10);
    var mes = parseInt(partesData[1], 10) - 1;
    var ano = parseInt(partesData[2], 10);

    var dataAtual = new Date();
    var data = new Date(ano, mes, dia);

    if(partesData.length == 1){
        if(dia <= 1900){
            notify('Data inválida!');
            $(this).val("");
        }
    }else{
        if (dia > 31) {
            notify('Dia inválido!');
            $(this).val("");
        }
        else if (mes > 11) {
            notify('Mês inválido!');
            $(this).val("");
        }
        else if (ano <= 1900) {
            notify('Ano inválido!');
            $(this).val("");
        }
        else if(data > dataAtual){
            notify('Data inválida!');
            $(this).val("");
        }
    }

});

$(".validaTelefone").change(function () {
    var tel = $(this).val();
    if (tel == "() -") {

        $(this).val("");
        return;
    }

    tel = tel.replace(/[^\d]+/g, '');

    const ddd = tel.slice(0, 2);
    const tel_sem_ddd = tel.substring(2);

    const listaDDD = [
        "11",
        "12",
        "13",
        "14",
        "15",
        "16",
        "17",
        "18",
        "19",
        "21",
        "22",
        "24",
        "27",
        "28",
        "31",
        "32",
        "33",
        "34",
        "35",
        "37",
        "38",
        "41",
        "42",
        "43",
        "44",
        "45",
        "46",
        "47",
        "48",
        "49",
        "51",
        "53",
        "54",
        "55",
        "61",
        "62",
        "63",
        "64",
        "65",
        "66",
        "67",
        "68",
        "69",
        "71",
        "73",
        "74",
        "75",
        "77",
        "79",
        "81",
        "82",
        "83",
        "84",
        "85",
        "86",
        "87",
        "88",
        "89",
        "91",
        "92",
        "93",
        "94",
        "95",
        "96",
        "97",
        "98",
        "99"
    ];

    if ((tel.length == 11 &&
        tel == "00000000000" ||
        tel == "11111111111" ||
        tel == "22222222222" ||
        tel == "33333333333" ||
        tel == "44444444444" ||
        tel == "55555555555" ||
        tel == "66666666666" ||
        tel == "77777777777" ||
        tel == "88888888888" ||
        tel == "99999999999") ||
        (tel.length == 10 &&
            tel == "0000000000" ||
            tel == "1111111111" ||
            tel == "2222222222" ||
            tel == "3333333333" ||
            tel == "4444444444" ||
            tel == "5555555555" ||
            tel == "6666666666" ||
            tel == "7777777777" ||
            tel == "8888888888" ||
            tel == "9999999999") ||
        (tel.match('111111') ||
            tel.match('222222') ||
            tel.match('333333') ||
            tel.match('444444') ||
            tel.match('555555') ||
            tel.match('666666') ||
            tel.match('777777') ||
            tel.match('888888') ||
            tel.match('999999'))) {
        $(this).val("");
        alert('Telefone Inválido');
        return;
    } else if (!listaDDD.includes(ddd)) {
        $(this).val("");
        alert('DDD inválido!');
        return;
    } else if (tel_sem_ddd.length === 9 && tel_sem_ddd.charAt(0) !== "9") {
        //console.log('estou aqui');
        $(this).val("");
        alert('9º dígito inválido, verifique se o primeiro dígito após o DDD é diferente de 9 !');
        return;
    } else if (tel.length !== 11 && tel.length !== 10) {
        $(this).val("");
        alert('Telefone incompleto!');
        return;
    }



});


$(".validaCEP").change(function () {
    var cep = $(this).val();
    if (cep == "-") {
        $(this).val("");
    }
});

$(".validaCPFReadOnly").on('blur', function (event) {
    var CPF = $(this).val();
    if (CPF == "") {
        var novoCpf = $("#cpfHidden").val();
        $(this).val(novoCpf);
    }
});


$("#ttp").change(function () {
    $('[data-toggle="tooltip"]').tooltip();
});


$(".clearCategorias").on('click', function (event) {
    $("#removerCategoria").addClass('mostrarCategorias');
    $("#tipoCategoria").find('option').remove();
    $('#tipoCategoria').append('<option value="">Selecione a categoria</option>');
    $('#tipoCategoria').selectpicker('refresh');

});

$(".mostrarCheck").ready(function () {

    var tipo = $('select[name=tipoBeneficiario]').val();
    if (tipo == "6" || tipo == 6) {
        $("#chckDP").show();
        $('#astDeclaracaoSaude').hide();
    }
});


$(".mostrarCheck").on('change', function (event) {

    var tipo = $('select[name=tipoBeneficiario]').val();
    if (tipo == "6" || tipo == 6) {
        $("#chckDP").show();
        $('#astDeclaracaoSaude').hide();
    }
});


$(".emailRequiredPF").ready(function () {

    var tipo = $('select[name=tipoBeneficiario]').val();
    $('.tipoBeneficiario').trigger('change');
    if (tipo == "6" || tipo == 6) {
        $('#labelEmail').html('Email');
        $('input[name=email]').attr("required", false)
    }
});

$(".emailRequiredPF").on('change', function (event) {

    var tipo = $('select[name=tipoBeneficiario]').val();
    if (tipo == "6" || tipo == 6) {
        $('#labelEmail').html('Email');
        $('input[name=email]').attr("required", false)
    }
});

$('#cancelarPlano').click(function (e) {
    var mantem = $('#manterPlano').is(':checked');
    var cancel = $('#cancelarPlano').is(':checked');

    if (cancel == true) {
        $('#manterPlano').attr("checked", false);
    } else {
        $('#cancelarPlano').attr("checked", false);
    }
    // $('#btnCpfProp').prop('disabled', true);
});

$('#manterPlano').click(function (e) {
    var mantem = $('#manterPlano').is(':checked');
    var cancel = $('#cancelarPlano').is(':checked');

    if (mantem == true) {
        $('#cancelarPlano').attr("checked", false);
    } else {
        $('#manterPlano').attr("checked", false);
    }
    // $('#btnCpfProp').prop('disabled', true);
});




$('#propSocios').change(function (e) {
    if ($(this).is(':checked')) {
        $(document).ready(function () {
            $('#gfip').prop('required', false);
        });
        $("#gfipEstrela").hide();
        $(".gfipEstrela").hide();


    } else {
        $(document).ready(function () {
            $('#gfip').prop('required', true);
        });
        $(".gfipEstrela").show();
        $("#gfipEstrela").show();
    }
});


$(".mostrarCategorias").on('click', function (event) {

    var categoria = $('select[name=tipoCategoria]').val();
    var tipo = $('select[name=tipoBeneficiario]').val();


    if (tipo == "6" || tipo == 6) {
        $(document).ready(function () {
            $('#declrSaude').prop('required', false);
        });
        $("#showClear").removeClass('clearfix');
        $("#chckDP").show();

    } else {

        $("#showClear").addClass('clearfix');
        $(document).ready(function () {
            $('#declrSaude').prop('required', true);
        });

        $("#chckDP").hide();
    }

    if (tipo == "5" || tipo == 5) {
        $("#endTitular").show();
    } else {
        $("#endTitular").hide();
    }

    $("#removerCategoria").removeClass('mostrarCategorias');

    if (categoria == "TITULAR" || categoria == "TITULAR FINANCEIRO" || categoria == "DEPENDENTE" || categoria == "AGREGADO" ||
        categoria == "DEPENDENTE UNIVERSITÁRIO" || categoria == "DEPENDENTE ESPECIAL" || categoria == "DEPENDENTE LEGAL") {
        return;
    }

    if (categoria == "" || categoria) {

        $("#tipoCategoria").find('option').remove();
        if (tipo == 5 || tipo == "5") {

            $('#astDeclaracaoSaude').show();
            $('#tipoCategoria').append('<option value="TITULAR">TITULAR</option>');
            //$('#tipoCategoria').append('<option value="TITULAR FINANCEIRO">TITULAR FINANCEIRO</option>');
            $('.exibirQs').show();
        } else if (tipo == 6 || tipo == "6") {

            $('.exibirQs').hide();
            $('#astDeclaracaoSaude').hide();
            $('#tipoCategoria').append('<option value="DEPENDENTE">DEPENDENTE</option>');
            $('#tipoCategoria').append('<option value="AGREGADO">AGREGADO</option>');
            $('#tipoCategoria').append('<option value="DEPENDENTE UNIVERSITÁRIO">DEPENDENTE UNIVERSITÁRIO</option>');
            $('#tipoCategoria').append('<option value="DEPENDENTE ESPECIAL">DEPENDENTE ESPECIAL</option>');
            $('#tipoCategoria').append('<option value="DEPENDENTE LEGAL">DEPENDENTE LEGAL</option>');
        } else {
            $('#tipoCategoria').append('<option value="">Selecione a categoria</option>');
        }

        $('#tipoCategoria').selectpicker('refresh');

        // $('.dtNascimento').trigger('click');

        var ani = $('input[name="dtNascimento"]').val();
        vet = ani.split("/");
        dia = vet[0];
        mes = vet[1];
        ano = vet[2];

        var d = new Date,
            ano_atual = d.getFullYear(),
            mes_atual = d.getMonth() + 1,
            dia_atual = d.getDate();

        resultado = ani.split("/", 3);
        var diaN = resultado[0];
        var mesN = resultado[1];
        var anoN = resultado[2];
        var idade = ano_atual - anoN;

        var cat = $('#tipoCategoria').val();
        if (idade < 18 && cat == "TITULAR") {
            $('.mostrarTitularFina').show();
            $('input[name="cpfTitular"]').prop("required", true);
            $('input[name="nameTitular"]').prop("required", true);
        } else {
            $('.mostrarTitularFina').hide();
            $('input[name="cpfTitular"]').prop("required", false);
            $('input[name="nameTitular"]').prop("required", false);
        }


    }

});


$("#validarCpf").click(function (event) {
    event.preventDefault();
    var cpf = $('input[name=cpf]').val();
    var idCorretor = $('#idCorretorLogado').val();
    var data = {
        cpf: cpf,
        idCorretor: idCorretor
    };

    $.ajax({
        url: baseUrl + 'Validacoes/validarDiasPF',
        type: 'POST',
        dataType: 'json',
        data: data,
        async: false
    })
        .done(function (result) {
            if (result.status == "error") {
                alert(result.msg);
                ('input[name=cpf]').val('');
            } else {
                $("#formAddSimu").submit();
            }
        })
        .fail(function () { })
        .always(function () { });
});

$('#cpf').on('change', function () {
    var cpf = $('input[name=cpf]').val();

    cpf = cpf.replace(/[^\d]+/g, '');

    if (cpf.length !== 11 || /^(.)\1+$/.test(cpf)) {
        $("#errorCpfInvalido").show();
    }

    if (cpf.length !== 11) {
        $("#errorCpfInvalido").show();
    }

    var sum = 0;
    var remainder;

    for (var i = 1; i <= 9; i++) {
        sum += parseInt(cpf.substring(i - 1, i)) * (11 - i);
    }

    remainder = (sum * 10) % 11;

    if (remainder === 10 || remainder === 11) {
        remainder = 0;
    }

    if (remainder !== parseInt(cpf.substring(9, 10))) {
        $("#errorCpfInvalido").show();
    }

    sum = 0;

    for (var i = 1; i <= 10; i++) {
        sum += parseInt(cpf.substring(i - 1, i)) * (12 - i);
    }

    remainder = (sum * 10) % 11;

    if (remainder === 10 || remainder === 11) {
        remainder = 0;
    }

    if (remainder !== parseInt(cpf.substring(10, 11))) {
        $("#errorCpfInvalido").show();
    }

    $("#errorCpfInvalido").hide();
});

$("#validarCpfPro").click(function (event) {
    event.preventDefault();
    var cpf = $('input[name=cpf]').val();
    var idCorretor = $('#idCorretorLogado').val();
    var data = {
        cpf: cpf,
        idCorretor: idCorretor
    };

    $.ajax({
        url: baseUrl + 'Validacoes/validarDiasPF',
        type: 'POST',
        dataType: 'json',
        data: data,
        async: false
    })
        .done(function (result) {
            if (result.status == "error") {
                alert(result.msg);
                ('input[name=cpf]').val('');
            } else {
                $("#formAddSimu").submit();
            }
        })
        .fail(function () { })
        .always(function () { });
});



$(".buscaCnpj").click(function (event) {
    // event.preventDefault();
    var cnpj = $('input[name=cnpj]').val();
    var corretor = $('#idCorretorLogado').val();
    var data = {
        cnpj: cnpj,
        corretor: corretor
    };

    $.ajax({
        url: baseUrl + 'Validacoes/validarDias',
        type: 'POST',
        dataType: 'json',
        data: data,
        async: false
    })
        .done(function (result) {
            if (result.status == "error") {
                event.preventDefault();
                alert(result.msg);
            } else {
                event.stopPropagation();
            }
        })
        .fail(function () { })
        .always(function () { });
});
// $('.wizard li').click(function() {
//   $(this).prevAll().addClass("completed");
//   $(this).nextAll().removeClass("completed")

// });
function verifica_arquivos() {
    var allowed_file_size = 4000000; //4 MB allowed file size
    var minimum_file_size = 10000;
    var allowed_file_types = ['image/png', 'image/jpeg', 'image/pjpeg', 'application/pdf']; //Allowed file types

    for (key = 0; key <= 10; key++) {
        if ($("#outros_file_" + key).length) {
            var file = $("#outros_file_" + key)[0].files[0];
            if (file != undefined && file != null) {
                var file_size = file.size;
                var file_type = file.type;
                const file_name = file.name;

                console.log('Tamanho: ' + file_size + " Tipo: " + file_type + ' Nome: ' + file_name);

                if (file_size > allowed_file_size) {
                    $("#outros_file_" + key).val(null);
                    $("#thumb_" + key).empty();
                    alert("Apenas arquivos com no máximo 4MB podem ser enviados.", 'user');
                    return false;
                }
                if (file_size < minimum_file_size) {
                    $("#outros_file_" + key).val(null);
                    $("#thumb_" + key).empty();
                    alert("Apenas arquivos com no mínimo 10kb aaa podem ser enviados.", 'user');
                    return false;
                }

                if (allowed_file_types.indexOf(file_type) === -1) { //check unsupported file
                    $("#outros_file_" + key).val(null);
                    $("#thumb_" + key).empty();
                    alert("Formatos permitidos para upload: png, jpeg, jpg ou pdf", 'user');
                    return false;
                }
                if (file_name.toLowerCase().includes('jfif')) {
                    $(this).val(null);
                    return alert("Arquivos jfif não são permitidos, por favor utilize jpeg.", 'user');
                }
            }
        }
    }

    return true;
};

$("#btnBenefProp").on('click', function (e) {
    //console.log('hello from benef');
    if (!verifica_arquivos()) {
        e.preventDefault();
        return false;
    }
});

$("#btnAddProp").on('click', function (e) {
    //console.log('hello from add');
    if (!verifica_arquivos()) {
        e.preventDefault();
        return false;
    }
});

$("#btnEditProp").on('click', function (e) {
    //console.log('hello from edit');
    if (!verifica_arquivos()) {
        e.preventDefault();
        return false;
    }
});

$(".arquivo_change").on("change", function (e) {

    var input = e.target;

    var that = this;

    var allowed_file_size = 10000000; //10 MB allowed file size
    var minimum_file_size = 10000;
    var allowed_file_types = [
        "image/png",
        "image/jpeg",
        "image/pjpeg",
        "image/jpg",
        "image/gif",
        "image/bmp",
        "image/tiff",
        "image/svg",
        "image/svg+xml",
        "image/webp",
        "image/raw",
        "application/pdf",
        "application/msword",
        "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
    ]; //Allowed file types

    console.log(input.files[0]);

    if (input.files && input.files[0]) {
        var reader = new FileReader();
        var fileType = "";

        if (input.files[0].size > allowed_file_size) {
            $(this).val(null);
            return notify(
                "Apenas arquivos com no máximo 10MB podem ser enviados.",
                "user"
            );
        }
        if (input.files[0].size < minimum_file_size) {
            $(this).val(null);
            return notify(
                "Apenas arquivos com no mínimo 10kb podem ser enviados",
                "user"
            );
        }
        if (allowed_file_types.indexOf(input.files[0].type) === -1) {
            //check unsupported file
            $(this).val(null);
            console.log("EXTENSAO INVALIDA");
            console.log(input.files[0].type);
            return notify(
                "Formatos permitidos para upload: png, jpeg, jpg, pdf, gif, bmp, tiff, svg, webp, raw",
                "user"
            );
        }
        // if (input.files[0].name.toLowerCase().includes("jfif")) {
        //     $(this).val(null);
        //     return notify(
        //         "Arquivos jfif não são permitidos, por favor utilize jpeg.",
        //         "user"
        //     );
        // }

        fileType = input.files[0].type;
        reader.readAsDataURL(input.files[0]);

        // $(this).parent().children('.fileLab').text('Atualizar');
    }
});


$(".atualizaDiaVencimento").change(function () {
    var vigencia = $(this).val();
    var dia = vigencia.charAt(0) + vigencia.charAt(1);
    if (dia == 01) {
        $('#diaVencimento').val('10 (Dez)');
    } else if (dia == 10) {
        $('#diaVencimento').val('15 (Quinze)');
    } else if (dia == 15) {
        $('#diaVencimento').val('20 (Vinte)');
    } else if (dia == 20) {
        $('#diaVencimento').val('25 (Vinte e cinco)');
    }
});




$(".atualizaDiaVencimentoPF").change(function () {

    var vigencia = $(this).val();
    var dia = vigencia.charAt(0) + vigencia.charAt(1);
    if (dia == 15) {
        $('#diaVencimento').val('15 (Quinze)');
    } else if (dia == 20) {
        $('#diaVencimento').val('20 (Vinte)');
    } else if (dia == 25) {
        $('#diaVencimento').val('25 (Vinte e cinco)');
    } else if (dia == 01) {
        $('#diaVencimento').val('1 (Um)');
    } else if (dia == 05) {
        $('#diaVencimento').val('5 (Cinco)');
    } else if (dia == 10) {
        $('#diaVencimento').val('10 (Dez)');
    }
});


if ($('.chosen')[0]) {
    $('.chosen').chosen({
        width: '100%',
        allow_single_deselect: true
    });
}
$('#selectOperadora').hover(function () {
    $("#principal").prop("selected", false)
});

$('#selectOperadora').ready(function () {
    var map = new Object(); // or var map = {};
    map["Premium Saúde"] = 1;
    map["Unimed"] = 2;
    map["São Bernardo"] = 3;
    map["Mais Saúde"] = 4;
    map["Medsenior"] = 5;
    map["Amil"] = 6;
    map["Bradesco"] = 7;
    map["Outras"] = 8;
    map["Sem Plano Anterior"] = 9;
    var operadoras = $("#operadorasSelecionadas").val()
    if (operadoras != "" && operadoras != null && operadoras != undefined) {
        var operadorasArray = operadoras.split(', ')
        for (var i = 0; i < operadorasArray.length; i++) {
            var id = map[operadorasArray[i]]
            $("#" + id + "opA").prop("selected", true)
        }
    }
});

$('.excluirNotificacao').click(function (event) {
    var notificacoes = $(this).attr('data-id');

    $.ajax({
        url: baseUrl + 'Validacoes/excluirNotificacoes/' + notificacoes,
        type: 'GET',
        dataType: 'json',
    }).done(function (result) {

    }).fail(function () {

    })
        .always(function () {
            location.reload();
        });

});


$('.tpLogClick').click(function (e) {
    var val = $('#tpLogClick').val();
    $("#tpLog").val(val);
});

$('.corresTipoLogradouroClick').click(function (e) {
    var val = $('#corresTipoLogradouroClick').val();
    $("#corresTipoLogradouro").val(val);
});

$('#btnDependMenorIdade').click(function (e) {
    $('#cpfNovoBene').attr('required', false);
    $('#tipoBeneficiario').val('Dependente')
    $('#cpfNovoBene').val('xxx.xxx.xxx-xx');

});

$('#DependMenorIdade').ready(function (e) {
    if ($('#cpf').val() == '..-' || $('#cpf').val() == '') {
        $('#cpf').val('')
        $('#cpf').prop("readonly", false);
    }
});

$('.cpfRequired').change(function (e) {

    if (($('#tipoBeneficiario').val() == 'Dependente') || ($('#tipoBeneficiario').val() == 'DEPENDENTE') || ($('#tipoBeneficiario').val() == '6') || ($('#tipoBeneficiario').val() == 6)) {
        var d = new Date,
            ano_atual = d.getFullYear(),
            mes_atual = d.getMonth() + 1,
            dia_atual = d.getDate();
        var ani = $('.cpfRequired').val();
        resultado = ani.split("/", 3);
        var diaN = resultado[0];
        var mesN = resultado[1];
        var anoN = resultado[2];
        var idade = ano_atual - anoN;
        if ((idade <= 16)) {
            $('#labelCpf').html('Cpf');

            return $('input[name="cpf"]').prop("required", false);
        } else if ((idade == 17 && mesN < mes_atual)) {
            $('#labelCpf').html('Cpf');

            return $('input[name="cpf"]').prop("required", false);
        } else {
            $('#labelCpf').html('Cpf<span class="colorRed"> *</span>');
            return $('input[name="cpf"]').prop("required", true);
        }
    }


});


$('.checaCpfTit').change(function (e) {
    var cpf = $('#cpfTitular').val();
    if (cpf.length < 14) {
        $('#cpfTitular').val('');
        return $("#errorCpf").show();
    }
});

$('.checaCpfTit').keyup(function (event) {

    var cpf = $('#cpfTitular').val();

    if (cpf.length < 14) {
        return;
    }

    var meucpf = $('#cpf').val();

    if (meucpf == cpf) {
        $('#cpfTitular').val('');
        return $("#errorCpf").show();
    }

    cpf = cpf.replace(/[^\d]+/g, '');
    if (cpf == '') return false;
    // Elimina CPFs invalidos conhecidos	
    if (cpf.length != 11 ||
        cpf == "00000000000" ||
        cpf == "11111111111" ||
        cpf == "22222222222" ||
        cpf == "33333333333" ||
        cpf == "44444444444" ||
        cpf == "55555555555" ||
        cpf == "66666666666" ||
        cpf == "77777777777" ||
        cpf == "88888888888" ||
        cpf == "99999999999") {
        $('#cpfTitular').val('');
        return $("#errorCpf").show();
    }

    // Valida 1o digito	
    add = 0;
    for (i = 0; i < 9; i++)
        add += parseInt(cpf.charAt(i)) * (10 - i);
    rev = 11 - (add % 11);
    if (rev == 10 || rev == 11)
        rev = 0;
    if (rev != parseInt(cpf.charAt(9))) {
        $('#cpfTitular').val('');
        return $("#errorCpf").show();
    }
    // Valida 2o digito	
    add = 0;
    for (i = 0; i < 10; i++)
        add += parseInt(cpf.charAt(i)) * (11 - i);
    rev = 11 - (add % 11);
    if (rev == 10 || rev == 11)
        rev = 0;
    if (rev != parseInt(cpf.charAt(10))) {
        $('#cpfTitular').val('');
        return $("#errorCpf").show();
    }
    return $("#errorCpf").hide();

});



$('#addressDP').change(function (e) {
    if ($(this).is(':checked')) {
        var idTitular = $('select[name="idTitular"]').val();
        if (idTitular == undefined) {
            idTitular = $('input[name="idTitular"]').val();
        }
        var data = idTitular;

        $.ajax({
            url: baseUrl + 'Proposta/setAddressTitular/' + data,
            type: 'POST',
            dataType: 'json',
            data: data,
            async: false
        })
            .done(function (result) {
                if (result.status == "error") {
                    event.preventDefault();
                    alert(result.msg);
                }

                $('input[name="resiCep"]').val(result['cep']);
                $('input[name="resiNumero"]').val(result['num']);
                $('input[name="resiComplemento"]').val(result['comp']);

                $('[name=tpLog] option').filter(function () {
                    return ($(this).text() == result['tpLog']);
                }).prop('selected', true).change();

                // $('input[name="resiTipoLogradouro"]').val(result['tipoLog']).change();
                $('.resiCep').trigger('blur');

            })
            .fail(function () { })
            .always(function () { });

    } else {
        $('input[name="resiCep"]').val('');
        $('input[name="resiLogradouro"]').val('');
        $('input[name="resiNumero"]').val('');
        $('input[name="resiComplemento"]').val('');
        $('input[name="resiBairro"]').val('');
        $('input[name="resiCidade"]').val('');
    }
});

$('#endTitularInput').change(function (e) {
    if ($(this).is(':checked')) {
        var idEmpresa = $('input[name="idEmpresa"]').val();
        var data = idEmpresa;


        $.ajax({
            url: baseUrl + 'Proposta/setEnderecoEmpresaTitular/' + data,
            type: 'POST',
            dataType: 'json',
            data: data,
            async: false
        })
            .done(function (result) {
                if (result.status == "error") {
                    event.preventDefault();
                    alert(result.msg);
                }


                $('input[name="resiCep"]').val(result['cep']);
                $('input[name="resiNumero"]').val(result['num']);
                $('input[name="resiComplemento"]').val(result['comp']);
                $('input[name="resiLogradouro"]').val(result['log']);
                $('input[name="resiCidade"]').val(result['cidade']);
                $('input[name="resiBairro"]').val(result['bairro']);

                $('[name=tpLog] option').filter(function () {
                    return ($(this).text() == result['tpLog']);
                }).prop('selected', true).change();

                $('[name=resiEstado] option').filter(function () {
                    return ($(this).text() == result['estado']);
                }).prop('selected', true).change();

                // $('input[name="resiTipoLogradouro"]').val(result['tipoLog']).change();
                $('.resiCep').trigger('blur');

            })
            .fail(function () { })
            .always(function () { });

    } else {
        $('input[name="resiCep"]').val('');
        $('input[name="resiLogradouro"]').val('');
        $('input[name="resiNumero"]').val('');
        $('input[name="resiComplemento"]').val('');
        $('input[name="resiBairro"]').val('');
        $('input[name="resiCidade"]').val('');
    }
});


jQuery.fn.beneIsRed = function ($param) {
    $($param).parent().css("background-color", "#fff3e2");
}

$('.beneRed').beneIsRed('.beneRed');


$('.mailFaturament').click(function (e) {

    if ($("#selectEmailFaturamento").is(":checked") == true) {
        $('.colMdFaturamento').hide();
    } else {
        $('.colMdFaturamento').show();
    }

});

$('#newAnexo').click(function (e) {

    var id = $('#valorAnexos').val();
    var tipoInput = $('#tipoInput').val();

    var data = {
        id: id,
        tipoInput: tipoInput
    };
    if (id == 8) {
        alert("Máximo de 9 anexos adicionais");
        return;
    }

    $('.newDocs').show();


    // var ht = '<div class="fileinput fileinput-new" data-provides="fileinput">' +
    //             '<div class="fileinput-preview thumbnail" data-trigger="fileinput">' +
    //             '</div>' +

    //             '<div>' +
    //                 '<span class="btn btn-info btn-file">' +
    //                 '<span class="fileinput-new">Selecionar arquivo</span>' +
    //                 '<input type="text" name="outros_file_" class="arquivo_change" >' +
    //                 '</span>' +
    //                 '<a href="#" class="btn btn-danger fileinput-exists" data-dismiss="fileinput">Remover</a>' +
    //             '</div>' +
    //         ' </div>';

    // //         //  var ht = ;

    // //         // $('<input>').attr({
    // //         //     type: 'text',

    // //         //     name: 'tallao_'
    // //         // }).append('#openAnexos').appendTo('form');

    //         $('#openAnexos').append(ht);    
    // //         $( "</form>" ).remove();


    $.ajax({
        url: baseUrl + 'Corretor/main/adicionarOpcional/',
        type: 'POST',
        data: data,
        dataType: 'html'
    })
        .done(function (html) {
            $('#openAnexos').append(html);
        }).always(function () {
            newValor = parseFloat(id) + parseFloat(1);
            $('#valorAnexos').val(newValor);
        });


});

$('.liberarBtn').ready(function (e) {
    $('.liberarBtn').trigger('click');
});


$('.liberarBtn').click(function (e) {
    var med = $('select[name=plano]').val();
    var odo = $('select[name=planoOdonto]').val();

    if (med != '' || odo != '') {
        $('#btnPlanoProp').prop('disabled', false);
    } else {
        $('#btnPlanoProp').prop('disabled', true);
    }
});


$('.perguntaBox').click(function (e) {

    const id = $(this).attr("data-id");

    if (e.target.value === 'sim') {
        $('#label-sim-' + id).css('background', '#30466A');
        $('#label-nao-' + id).css('background', '#004853');
    } else if (e.target.value === 'nao') {
        $('#label-nao-' + id).css('background', '#30466A');
        $('#label-sim-' + id).css('background', '#004853');
    }
});


$("#envioDss").on("click", function (e) {
    $('#loadCompleto').show();
    e.preventDefault();

    console.log($("#formPerguntas").serializeArray());

    $.ajax({
        url: '../perguntas-respondidas',
        type: 'POST',
        dataType: 'json',
        data: $("#formPerguntas").serializeArray(),
        async: true
    })
        .done(function (result) {
            console.log(result)
            if (result.status == "error") {
                e.preventDefault();
                $('#loadCompleto').hide();

                notify(result.msg);
            } else if (result.status == "success") {
                e.preventDefault();
                $('#mostrarAceitar').val('1');
                $('.divEnvio').show();
                $('.showds').hide();
                $('.btnDs').hide();

                window.scrollTo(0, 0);
                console.log(adminBaseUrl + "beneficiario");
                location.reload();
            }
        })
        .fail(function () {
            notify('Ocorreu um erro ao salvar as respostas');
        })
        .always(function () {
            e.preventDefault();
        });

});


function validarNome(nome) {
    nome = nome.trim();

    if (nome.length == 0 || nome == "") {
        return false;
    }

    const regexNome = /^[A-Za-zÀ-ÖØ-öø-ÿ\s']+$/;
    if (regexNome.test(nome)) {
        return true;
    }

    return false;
}

function validarCRM(crm) {

    if (crm == "" || crm.length == 0) {
        return false;
    }

    if (crm.length !== 11) {
        return false;
    }
    return true;
}

function validarRG(rg) {

    if (rg == "" || rg.length == 0) {
        return false;
    }

    if (rg.length <= 6) {
        return false;
    }
    return true;
}

function validarCPF(cpf) {
    var soma = 0;
    var resto;

    if (cpf == "" || cpf.length == 0) {
        return false;
    }

    cpf = cpf.replace(/[^\d]+/g, "");

    if (
        cpf.length !== 11 ||
        cpf === "00000000000" ||
        cpf === "11111111111" ||
        cpf === "22222222222" ||
        cpf === "33333333333" ||
        cpf === "44444444444" ||
        cpf === "55555555555" ||
        cpf === "66666666666" ||
        cpf === "77777777777" ||
        cpf === "88888888888" ||
        cpf === "99999999999"
    ) {
        return false;
    }

    for (var i = 0; i < 9; i += 1) {
        const digitoCpf = cpf.charAt(i);

        soma += parseInt(digitoCpf, 10) * (10 - i);
    }

    resto = 11 - (soma % 11);

    if (resto === 10 || resto === 11) {
        resto = 0;
    }
    if (resto !== parseInt(cpf.charAt(9), 10)) {
        return false;
    }
    soma = 0;

    for (var i = 0; i < 10; i += 1) {
        const digitoCpf = cpf.charAt(i);
        soma += parseInt(digitoCpf, 10) * (11 - i);
    }

    resto = 11 - (soma % 11);

    if (resto === 10 || resto === 11) {
        resto = 0;
    }
    if (resto !== parseInt(cpf.charAt(10), 10)) {
        return false;
    }

    return true;
}

// $(".salvarParcial").on("click", function(e) {
//     // e.preventDefault();

//      console.log($("#formPerguntas").serializeArray());
//      $('#loadCompleto').show();

//      $.ajax({
//          url: '../salvar-parcial',
//          type: 'POST',
//          dataType: 'json',
//          data: $("#formPerguntas").serializeArray(),
//      })
//      .done(function (result) {
//          console.log(result)

//          if (result.status == "error") {
//              e.preventDefault();
//              $('#loadCompleto').hide();
//              notify(result.msg);
//          } else if(result.status == "success"){
//              $('#loadCompleto').hide();
//              alert("Salvo com sucesso")
//          }
//      })
//      .fail(function () {
//          notify('Ocorreu um erro ao salvar as respostas');
//          $('#loadCompleto').hide();
//      })
//      .always(function () {
//          e.preventDefault();
//      });

//  });

$("#tentarLogar").on("click", function (e) {
    // e.preventDefault();

    $('#loadCompleto').show();
    //  console.log($("#formLogin").serializeArray());

    $.ajax({
        url: '../logar-medico',
        type: 'POST',
        dataType: 'json',
        data: $("#formLogin").serializeArray(),
        async: true,
    })
        .done(function (result) {

            if (result.status == "error") {
                e.preventDefault();
                $('#loadCompleto').hide();
                notify(result.msg);
            } else if (result.status == "success") {
                //  $('#loadCompleto').hide();
                location.reload();
            }
        })
        .fail(function () {
            notify('Ocorreu um erro ao salvar as respostas');
        })
        .always(function () {
            e.preventDefault();
        });

});

function validarInputNumber(texto, isNotNull) {
    texto = texto.trim();

    if (isNotNull === undefined && (texto == null || texto == "" || texto.length == 0)) {
        return false;
    }

    const regex = /^[0-9]*$/g;

    if (regex.test(texto)) {
        return true;
    }
    return false;
}

function validarEmail(email) {
    if (
        (email.length != 0 && email.includes("@") === false) ||
        email.includes(".") === false ||
        email === "@."
    ) {
        $(this).val("").focus();
        return false;
    }

    const RegexEmail = /\S+@\S+\.\S+/;

    if (RegexEmail.test(email)) {
        return true;
    }
    $(this).val("").focus();
    return false;
}

function validaTelefone(telefone, isNull) {

    if (isNull === undefined) isNull = false;

    console.log(isNull && (telefone === '') || (telefone.length === 0));

    if (isNull && (telefone === '') || (telefone.length === 0)) {
        return true;
    }

    telefone = telefone.trim();

    if (telefone == "() -") {
        return false;
    }

    const listaDDD = [
        "11",
        "12",
        "13",
        "14",
        "15",
        "16",
        "17",
        "18",
        "19",
        "21",
        "22",
        "24",
        "27",
        "28",
        "31",
        "32",
        "33",
        "34",
        "35",
        "37",
        "38",
        "41",
        "42",
        "43",
        "44",
        "45",
        "46",
        "47",
        "48",
        "49",
        "51",
        "53",
        "54",
        "55",
        "61",
        "62",
        "63",
        "64",
        "65",
        "66",
        "67",
        "68",
        "69",
        "71",
        "73",
        "74",
        "75",
        "77",
        "79",
        "81",
        "82",
        "83",
        "84",
        "85",
        "86",
        "87",
        "88",
        "89",
        "91",
        "92",
        "93",
        "94",
        "95",
        "96",
        "97",
        "98",
        "99",
    ];

    telefone = telefone.replace(/[^\d]+/g, "");

    const dddTelefone = telefone.slice(0, 2);
    const telefoneSemDDD = telefone.substring(2);

    if (!listaDDD.includes(dddTelefone)) {
        $(this).val("").focus();
        return false;
    }
    if (
        (telefone.length == 11 && telefone == "00000000000") ||
        telefone == "11111111111" ||
        telefone == "22222222222" ||
        telefone == "33333333333" ||
        telefone == "44444444444" ||
        telefone == "55555555555" ||
        telefone == "66666666666" ||
        telefone == "77777777777" ||
        telefone == "88888888888" ||
        telefone == "99999999999" ||
        (telefone.length == 10 && telefone == "0000000000") ||
        telefone == "1111111111" ||
        telefone == "2222222222" ||
        telefone == "3333333333" ||
        telefone == "4444444444" ||
        telefone == "5555555555" ||
        telefone == "6666666666" ||
        telefone == "7777777777" ||
        telefone == "8888888888" ||
        telefone == "9999999999" ||
        telefone.match("111111") ||
        telefone.match("222222") ||
        telefone.match("333333") ||
        telefone.match("444444") ||
        telefone.match("555555") ||
        telefone.match("666666") ||
        telefone.match("777777") ||
        telefone.match("888888") ||
        telefone.match("999999")
    ) {
        $(this).val("").focus();
        return false;
    } else if (telefoneSemDDD.length > 9 || telefoneSemDDD < 8) {
        $(this).val("").focus();
        return false;
    } else if (telefoneSemDDD.length == 9 && telefoneSemDDD.charAt(0) != "9") {
        $(this).val("").focus();
        return false;
    } else if (telefone.length > 11 || telefone.length < 10) {
        $(this).val("").focus();
        return false;
    }
    return true;
}

$('#adicionar-arquivo').click(function () {
    const outrosArquivos = $('.other-file');
    const tipoDocumento = $('select[id="tipoDocumento"]').val();
    const tipoDocumentoFormatado = $('select[id="tipoDocumento"]').find(':selected').data('formatado');

    if (outrosArquivos.length >= 15) {
        notify('Você não pode enviar mais do que 15 anexos');
        return;
    }


    if (tipoDocumento == null || tipoDocumento == undefined || tipoDocumento == "") {
        notify('Selecione um tipo de documento');
        return;
    }

    const padrao = outrosArquivos.first();
    const total = outrosArquivos.length; // mudara confirme o numero de tipos de arquivos ja inputados

    const novo = padrao.clone();

    novo.attr('style', null);
    novo.find('#outroArquivo0')
        .attr('id', 'outroArquivo' + total)
        .attr('name', 'outroArquivo' + total)
        .attr('nomeArquivo', 'Outro arquivo ' + total);
    novo.find('span.nome').text(tipoDocumento);
    novo.find('span.count').text(total);

    novo.find('#tipoOutroArquivo0')
        .attr('id', 'tipoOutroArquivo' + "" + total)
        .attr('name', 'tipoOutroArquivo' + "" + total)
        .val($('select[id="tipoDocumento"]').find(':selected').data("id"));

    novo.find('#dt_expedicao_OutroArquivo0')
        .attr('id', 'dt_expedicao_OutroArquivo' + "" + total)
        .attr('name', 'dt_expedicao_OutroArquivo' + "" + total)

    // Inicializa o datepicker no clone
    novo.find(".date-picker").datetimepicker({
        format: 'DD/MM/YYYY',
        locale: "pt-BR"
    });

    outrosArquivos.last().after(novo);
    $('select[id="tipoDocumento"]').prop('selectedIndex', 0);
    $('select[id="tipoDocumento"]').selectpicker("refresh");
});

$("#tipo").on("change", function (e) {
    e.preventDefault();
    const tipo = $('select[id="tipo"]').val();
    const especialidades = $('select[id="especialidades"]').val();
    const tipoSele = $('#tipo :selected').text();
    const crm = $("#crm");
    const DivMedico = $("#medico");

    if (tipoSele == 'Médico(a)' || tipoSele == 'Médico') {
        DivMedico.show();
        crm.addClass('required');
    } else {
        DivMedico.hide();
        crm.prop('required', false);
    }
});

function validacaoResidente() {
    const cpf = $("input[name=cpf]");
    const nomeCompleto = $("input[name=name]");
    const email = $("input[name=email]");
    const instituicoes = $("#instituicoes");
    const especialidades = $('select[id="especialidades"]');
    const rg = $("input[name=rg]");

   if (!nomeCompleto.val()) {
        notify("O campo Nome Completo é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!validarNome(nomeCompleto.val())) {
        notify("Nome Completo inválido, por favor valide o nome do prestador.");
        $("#loadCompleto").hide();
        return false;
    }

    if (!cpf.val()) {
        notify("O campo CPF é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!validarCPF(cpf.val())) {
        notify("CPF inválido, por favor insira um valor válido!");
        $("#loadCompleto").hide();
        return false;
    }
  
    if (!rg.val()) {
        notify("O campo RG é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!validarRG(rg.val())) {
        notify("RG Inválido, por favor valide o RG.");
        $("#loadCompleto").hide();
        return false;
    }
    
    if (!email.val()) {
        notify("O campo Email é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!validaEmailResidente(email.val())) {
        notify("Email Inválido, por favor valide o Email.");
        $("#loadCompleto").hide();
        return false;
    }

    if (!instituicoes.val()) {
        notify("O campo Instituições é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }
  
    if (!especialidades.val()) {
        notify("O campo Especialidades é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }
    return true;
}

function validacaoInputsColab() {
    const cpf = $("input[name=cpf]");
    const nomeCompleto = $("input[name=name]");
    const nomeCracha = $("input[name=name_cracha]");
    const genero = $("#genero");
    const crm = $("#conselhoRegional");
    const email = $("input[name=email]");
    const estadoCivil = $("select[name=estadoCivil]");
    const nacionalidade = $("select[name=nacionalidade]");
    const pais = $("select[name=pais]");
    const rg = $("input[name=rg]");
    const orgaoEmissor = $("select[name=orgaoEmissor]");
    const ufEmissor = $("select[name=ufEmissor]");
    const tipo = $("select[name=tipo]");
    const graduacao = $("input[name=graduacao]");
    const corpoClinico = $("select[name=corpoClinico]");
    const instituicoes = $("#instituicoes");
    const qualificacoes = document.getElementsByName("qualificacoes[]");
    const descricao_qualif = document.getElementsByName("descricao_qualif[]");
    const residencia_medica = document.getElementsByName("residencias[]");
    const residencia_txt = document.getElementsByName("descricao_resid[]");
    const dtNascimento = $("input[name=dtNascimento]");
    const dtFormacao = $("input[name=dtFormacao]");
    const nomeMae = $("input[name=nome_mae]");
    const contatoComercial = $("input[name=contato_comercial]");
    const contatoResidencial = $("input[name=contato_residencial]");
    const cep = $("input[name=cep]");
    const endereco = $("input[name=endereco]");
    const numero = $("input[name=numero]");
    const bairro = $("input[name=bairro]");
    const cidade = $("input[name=cidade]");
    const estado = $("select[name=estado]");
    const senha = $("input[name=senha]");
    const id = $('#idPrestador').val();
    const tipoSelec = $('#tipo :selected').text();
    const especialidades = $('select[id="especialidades"]');
    const tituloEspecialista = $('select[id="tituloEspecialista"]');
    const label_graduacao = $('#label_graduacao').text();
    const eqp_retaguarda = $("select[name=eqp_retaguarda]");
    const desc_eqp_retaguarda = $('#desc_eqp_retaguarda').val();


    if (!nomeCompleto.val()) {
        notify("O campo Nome Completo é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!nomeCracha.val()) {
        notify("O campo Nome do Crachá é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!validarNome(nomeCompleto.val())) {
        notify("Nome Completo inválido, por favor valide o nome do prestador.");
        $("#loadCompleto").hide();
        return false;
    }

    if ($(".errornamename").is(":visible")) {
        notify("Nome Completo inválido, por favor valide o nome do prestador.");
        $("#loadCompleto").hide();
        return false;
    }

    if (!dtNascimento.val()) {
        notify("O campo Data de Nascimento é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    } else {
        var ani = String(dtNascimento.val());

        vet = ani.split("/");
        dia = vet[0];
        mes = vet[1];
        ano = vet[2];

        if (dia > 31 || dia == 00) {
            console.log(dia);
            notify("Preencha um dia válido para o nascimento do beneficiário");
            $("#loadCompleto").hide();
            $('input[name="dtNascimento"]').val("");
            return false
        } else if (mes > 12 || mes == 00) {
            notify("Preencha um mês válido o nascimento do beneficiário");
            $("#loadCompleto").hide();
            $('input[name="dtNascimento"]').val("");
            return false
        } else if (mes == 2 && dia > 29) {
            notify("Preencha uma data válida");
            $('input[name="dtNascimento"]').val("");
            $("#loadCompleto").hide();
            return false
        } else if (ano < 1900) {
            notify("Preencha uma ano válida");
            $('input[name="dtNascimento"]').val("");
            $("#loadCompleto").hide();
            return false
        }

        var dataHoje = new Date(ano, mes - 1, dia);
        var hoje = new Date();

        if (dataHoje.toLocaleDateString("en-US") == hoje.toLocaleDateString("en-US")) {
            notify("A data de nascimento não pode ser uma data presente.");
            $("#loadCompleto").hide();
            $('input[name="dtNascimento"]').val("");
            return false
        }


        if (parseInt(dataHoje.getFullYear()) < 1900) {
            notify("A data de nascimento não pode ser muito antiga.");
            $("#loadCompleto").hide();
            $('input[name="dtNascimento"]').val("");
            return false
        }

        if (dataHoje >= hoje) {
            notify("A data de nascimento não pode ser uma data presente/futura.");
            $("#loadCompleto").hide();
            $('input[name="dtNascimento"]').val("");
            return false
        }
    }

    if (!nacionalidade.val()) {
        notify("O campo Nacionalidade é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if(nacionalidade.val() != 'Brasileiro'){
        if (!pais.val()) {
            notify("O campo País é obrigatório!");
            $("#loadCompleto").hide();
            return false;
        }
    }

    if (!genero.val()) {
        notify("O campo Gênero é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!cpf.val()) {
        notify("O campo CPF é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!validarCPF(cpf.val())) {
        notify("CPF inválido, por favor insira um valor válido!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!rg.val()) {
        notify("O campo RG é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!validarRG(rg.val())) {
        notify("RG Inválido, por favor valide o RG.");
        $("#loadCompleto").hide();
        return false;
    }

    if (!orgaoEmissor.val()) {
        notify("O campo Órgão Emissor é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!instituicoes.val()) {
        notify("O campo Instituições é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!tipo.val()) {
        notify("O campo Tipo de Prestador é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }
    if (tipoSelec == 'MEDICO(A)' || tipoSelec == 'Médico(a)' || tipoSelec == 'Médico' || tipoSelec == 'Residente') {  
        if (!especialidades.val()) {
            notify("O campo Especialidades é obrigatório!");
            $("#loadCompleto").hide();
            return false;
        }
        
        if (!crm.val()) {
            notify("O campo CRM é obrigatório!");
            $("#loadCompleto").hide();
            return false;
        }
    }
    if (tipoSelec == 'Médico(a)' || tipoSelec == 'Médico' || tipoSelec == 'Residente') {
        if ($("#errorCRM").is(":visible")) {
            if(!($('#escapeCRM').is(":checked"))){
                notify("CRM inválido, por favor valide o CRM do médico.");
                return false;
            }
        }
    } else if (tipoSelec == 'Bucomaxilo') {
        if ($("#errorCRM").is(":visible")) {
            if(!($('#escapeCRM').is(":checked"))){
                notify("CRO inválido, por favor valide o CRO do Bucomaxilo.");
                return false;
            }
        }   
    }
    if (!tituloEspecialista.val()) {
        notify("O campo Título de Especialista é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!eqp_retaguarda.val()) {
        notify("O campo Equipe de Retaguarda é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (eqp_retaguarda.val() == "Sim") {
        if (!desc_eqp_retaguarda) {
            notify("O campo Descrição da Equipe de Retaguarda é obrigatório!");
            $("#loadCompleto").hide();
            return false;
        }
    }
    
    if (!graduacao.val()) {
        notify("O campo Graduação é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!dtFormacao.val()) {
        notify("O campo Ano de Formação é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    // if (!nomeMae.val()) {
    //     notify("O campo Nome da Mãe é obrigatório!");
    //     $("#loadCompleto").hide();
    //     return false;
    // }

    // if (!validarNome(nomeMae.val())) {
    //     notify("Nome da Mãe inválido, por favor valide o nome da mãe.");
    //     $("#loadCompleto").hide();
    //     return false;
    // }

    if ($(".errornamenome_mae").is(":visible")) {
        notify("Nome da Mãe inválido, por favor valide o nome da mãe.");
        $("#loadCompleto").hide();
        return false;
    }

    if ($(".errornamenome_pai").is(":visible")) {
        notify("Nome do Pai inválido, por favor valide o nome do pai.");
        $("#loadCompleto").hide();
        return false;
    }

    // if (!estadoCivil.val()) {
    //     notify("O campo Estado Civil é obrigatório!");
    //     $("#loadCompleto").hide();
    //     return false;
    // }


    // if (!ufEmissor.val()) {
    //     notify("O campo UF emissora da Identidade é obrigatório!");
    //     $("#loadCompleto").hide();
    //     return false;
    // }


    // if (!contatoComercial.val()) {
    //     notify("O campo Contato Comercial é obrigatório!");
    //     $("#loadCompleto").hide();
    //     return false;
    // }

    for (var i = 0; i < residencia_medica.length; i++) {
        if (residencia_medica[i].value == null || residencia_medica[i].value == "") {
            continue;
        }
        if (residencia_txt[i].value == null || residencia_txt[i].value == "") {
            notify("Preencha a descrição da residência médica selecionada.");
            residencia_txt[i].focus();
            $("#loadCompleto").hide();
            return false;
        }
    }

    for (var i = 0; i < qualificacoes.length; i++) {
        if (qualificacoes[i].value == null || qualificacoes[i].value == "") {
            continue;
        }
        if (descricao_qualif[i].value == null || descricao_qualif[i].value == "") {
            notify("Preencha a descrição da qualificação acadêmica selecionada.");
            descricao_qualif[i].focus();
            $("#loadCompleto").hide();
            return false;
        }
    }   

    if (!validacaoArquivosForm()) {
        $("#loadCompleto").hide();
        return false;
    }

    // if(!qualificacoes.val() == false){
    //     if(descricao_qualif.val() == null || descricao_qualif.val() == ""){
    //         notify("Preencha a descrição da qualificação acadêmica selecionada.");
    //         $("#loadCompleto").hide();
    //         return false;
    //     }
    // }

    // if(!residencia_medica.val() == false){
    //     if(residencia_txt.val() == null || residencia_txt.val() == ""){
    //         notify("Preencha a descrição da residência médica selecionada.");
    //         $("#loadCompleto").hide();
    //         return false;
    //     }
    // }

    if (!contatoResidencial.val()) {
        notify("O campo Contato Pessoal é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    // if (!qualificacoes.val()) {
    //     notify("O campo Qualificações Acadêmicas é obrigatório!");
    //     $("#loadCompleto").hide();
    //     return false;
    // }

    // if (!corpoClinico.val()) {
    //     notify("O campo Vinculado a alguma equipe é obrigatório!");
    //     $("#loadCompleto").hide();
    //     return false;
    // }

    if (!email.val()) {
        notify("O campo Email é obrigatório!");
        $("#loadCompleto").hide();
        return false;
    }

    if (!validaEmail(email.val())) {
        notify("Email Inválido, por favor valide o Email.");
        $("#loadCompleto").hide();
        return false;
    }

    if (id == '' || id == ' ') {
        if (!senha.val()) {
            notify("O campo Senha é obrigatório!");
            $("#loadCompleto").hide();
            return false;
        }
        if (validaSenha(senha.val())) {
            notify("Senha Inválida, por favor valide a Senha.");
            $("#loadCompleto").hide();
            return false;
        }
    }

    if (cep.val() == null || cep.val() == "") {
        notify("O campo Cep é obrigatório.");
        $("#loadCompleto").hide();
        return false;
    }
    if (numero.val() == null || numero.val() == "" || !validarInputNumber(numero.val())) {
        notify("O campo Número é obrigatório.");
        $("#loadCompleto").hide();
        return false;
    }
    if (endereco.val() == null || endereco.val() == "") {
        notify("O campo Endereço é obrigatório.");
        $("#loadCompleto").hide();
        return false;
    }
    if (bairro.val() == null || bairro.val() == "") {
        notify("O campo Bairro é obrigatório.");
        $("#loadCompleto").hide();
        return false;
    }
    if (cidade.val() == null || cidade.val() == "") {
        notify("O campo Cidade é obrigatório.");
        $("#loadCompleto").hide();
        return false;
    }
    if (estado.val() == null || estado.val() == "") {
        notify("O campo Estado é obrigatório.");
        $("#loadCompleto").hide();
        return false;
    }

    $("#loadCompleto").hide();
    return true;
}


$("#validResidente").on("click", function (e) {
    if (!validacaoResidente()) {
        $("#loadCompleto").hide();
        return false;
    }
});

$("#btnCadColab").on("click", function (e) {
    if (!validacaoInputsColab()) {
        $("#loadCompleto").hide();
        return false;
    }
});

$("#salvarRegraOutorga").on("click", function (e) {
    if (!Cadastro()) {
        notify("Preencha o tipo do prestador ou as especialidades.");
        return false;
    }
});

$("#salvarRegraDoc").on("click", function (e) {
    if (!Cadastro()) {
        notify("Preencha o tipo do prestador ou as especialidades.");
        return false;
    }
});

function Cadastro() {
    espec = $('select[id="especializacoes"]').val();
    tipo = $('select[id="tipo"]').val();

    if (espec == null && tipo == null) {
        return false;
    }
    else {
        return true;
    }
}

var resultado, retorno;
var pararFluxo = [];

function validaEmail(email) {
    const id = $('#idPrestador').val();
    // var email = $('input[name="email"]').val();
    var emailConf = $('input[name="emailConf"]').val();
    if ((email.length != 0 && email.includes("@") === false) ||
        email.includes(".") === false || email === "@.") {
        $("#emailInvalido").text("Email inserido inválido!");
        pararFluxo[0] = false;
    } else {
        $("#emailInvalido").text("");
        pararFluxo[0] = true;
    }
    if (email != emailConf) {
        $("#EmailsDiferentes").text("Emails não conferem!");
        pararFluxo[1] = false;
    } else {
        $("#EmailsDiferentes").text("");
        pararFluxo[1] = true;
    }
    var data = {
        "email": email,
    }
    var json_data = JSON.stringify(data);
    $.ajax({
        url: baseUrl + "Prestador/Main/buscarEmail",
        type: 'POST',
        dataType: 'json',
        data: json_data,
        success: function (emailDuplicado) {
            resultado = JSON.stringify(emailDuplicado.message);
            if (resultado != '[]' && (id == '' || id != emailDuplicado.message[0].id)) {
                $("#emailDuplicado").text("Email inserido já está em uso!");
                pararFluxo[2] = false;
            } else {
                $("#emailDuplicado").text("");
                pararFluxo[2] = true;
            }
        }
    });
    var retorno = pararFluxo.every(function (valor) {
        return valor;
    });
    return retorno;
}

function validaEmailResidente(email) {
    const id = $('#idPrestador').val();
     var email = $('input[name="email"]').val();
    if ((email.length != 0 && email.includes("@") === false) ||
        email.includes(".") === false || email === "@.") {
        $("#emailInvalido").text("Email inserido inválido!");
        pararFluxo[0] = false;
    } else {
        $("#emailInvalido").text("");
        pararFluxo[0] = true;
    }
    pararFluxo[1] = true;
    var data = {
        "email": email,
    }
    var json_data = JSON.stringify(data);
    $.ajax({
        url: baseUrl + "Prestador/Main/buscarEmail",
        type: 'POST',
        dataType: 'json',
        data: json_data,
        success: function (emailDuplicado) {
            resultado = JSON.stringify(emailDuplicado.message);
            if (resultado != '[]' && (id == '' || id != emailDuplicado.message[0].id)) {
                $("#emailDuplicado").text("Email inserido já está em uso!");
                pararFluxo[2] = false;
            } else {
                $("#emailDuplicado").text("");
                pararFluxo[2] = true;
            }
        }
    });

    var retorno = pararFluxo.every(function (valor) {
        return valor;
    });
    return retorno;
}

function validaSenha(senha) {

    // var senha = $('input[name="senha"]').val();
    var senhaConf = $('input[name="senhaConf"]').val();
    var pararFluxo = [];

    var letrasMaiusculas = /[A-Z]/;
    var letrasMinusculas = /[a-z]/;
    var numeros = /[0-9]/;
    var caracteresEspeciais = /[!|@|#|$|%|^|&|*|(|)|-|_]/;

    if (!letrasMaiusculas.test(senha)) {
        $("#errorSenhaMaiuscula").text("A senha deve conter no mínimo 1 letra maiúscula");
        pararFluxo[0] = false;
    } else {
        $("#errorSenhaMaiuscula").text("");
    }
    if (!letrasMinusculas.test(senha)) {
        $("#errorSenhaMinuscula").text("A senha deve conter no mínimo 1 letra minúscula");
        pararFluxo[1] = false;
    } else {
        $("#errorSenhaMinuscula").text("");
    }
    if (!numeros.test(senha)) {
        $("#errorSenhaNumero").text("A senha deve conter no mínimo 1 número");
        pararFluxo[2] = false;
    } else {
        $("#errorSenhaNumero").text("");
    }
    if (!caracteresEspeciais.test(senha)) {
        $("#errorSenhaEspecial").text("A senha deve conter no mínimo 1 caractere especial: !@#$%*()£¢¬-_=+[{}]´^~:;.>,");
        pararFluxo[3] = false;
    } else {
        $("#errorSenhaEspecial").text("");
    }
    if (senha.length < 8) {
        $("#errorSenhaPequena").text("A senha deve conter no mínimo 8 caracteres");
        pararFluxo[4] = false;
    } else {
        $("#errorSenhaPequena").text("");
    }
    if (senha != senhaConf) {
        $("#errorSenhaDiferentes").text("Senhas não conferem");
        pararFluxo[5] = false;
    } else {
        $("#errorSenhaDiferentes").text("");
    }
    var retorno = pararFluxo.every(function (valor) {
        return valor;
    });

    return !retorno;
}

function ApenasLetras(e, t) {

    try {
        if (window.event) {
            var charCode = window.event.keyCode;
        } else if (e) {
            var charCode = e.which;
        } else {
            return true;
        }
        if (
            charCode == 32 ||
            (charCode > 64 && charCode < 91) ||
            (charCode > 96 && charCode < 123) ||
            (charCode > 191 && charCode <= 255) // letras com acentos
        ) {
            return true;
        } else {
            return false;
        }
    } catch (err) {
        alert(err.Description);
    }
}


function validacaoArquivosForm() {

    var arquivos = $("input[type=file]:required")
    var valido = true;
    arquivos.each(function (key) {
        var id = "#" + $(this).attr('name');
        if (($(this).val() == "" && ($(id).attr('src') == "" || typeof ($(id).attr('src')) === "undefined")) && $(this).is(":visible")) {
            valido = false;
            var nome = $(this).attr('nomeArquivo')
            if (!valido) {
                notify("O(a) " + nome + " é um anexo obrigatório.");
                return valido;
            }
        }
    });

    var arquivos = $(".required[type=file]")
    arquivos.each(function (key) {
        var id = "#" + $(this).attr('name');
        if (($(this).val() == "" && ($(id).attr('src') == "" || typeof ($(id).attr('src')) === "undefined")) && $(this).is(":visible")) {
            valido = false;
            var nome = $(this).attr('nomeArquivo')
            if (!valido) {
                notify("O(a) " + nome + " é um anexo obrigatório.");
                return valido;
            }
        }
    });

    return valido;
}



$(".mostraText").on("click", function (e) {
    var val = $(this).attr("data-2");

    if (val) {
        var test = "#textEscondido_" + val;
        $($('input[id="' + val + '"]'))
            .parent()
            .next()
            .fadeIn();
        $($('textarea[id="' + val + '"]')).addClass("required");
    }

});

$(document).ready(function () {

});


$("#validaSimPf").click(function (event) {
    $("#loadCompleto").show();
    event.preventDefault();
    //console.log('Hello');
    const name = $("input[name=name]").val(),
        cpf = $("input[name=cpf]").val(),
        idCorretor = $("#idCorretorLogado").val(),
        idProposta = $("input[name=idProposta").val(),
        email = $("input[name=email]").val(),
        dtNascimento = $("input[name=dtNascimento]").val(),
        telefone = $("input[name=telefone]").val(),
        vidas = $("input[name=vidas]").val(),
        planos = $('select[name="planos[]"]').val();


    if (!validarNome(name)) {
        notify("Nome inválido, por favor valide o nome do titular!");
        $("#loadCompleto").hide();
        return;
    }

    if (!validarCPF(cpf)) {
        notify("Cpf inválido, por favor valide o CPF!");
        $("#loadCompleto").hide();
        return;
    }

    if (dtNascimento === "" || dtNascimento == null || dtNascimento === undefined) {
        notify("Por favor, selecione uma data de nascimento.");
        $("#loadCompleto").hide();
        return;
    }

    if (dtNascimento !== "" || dtNascimento !== null || dtNascimento !== undefined) {
        console.log(dtNascimento);
        var ani = String(dtNascimento);

        vet = ani.split("/");
        dia = vet[0];
        mes = vet[1];
        ano = vet[2];

        if (dia > 31 || dia == 00) {
            console.log(dia);
            notify("Preencha um dia válido para o nascimento do beneficiário");
            $("#loadCompleto").hide();
            $('input[name="dtNascimento"]').val("");
        } else if (mes > 12 || mes == 00) {
            notify("Preencha um mês válido o nascimento do beneficiário");
            $("#loadCompleto").hide();
            $('input[name="dtNascimento"]').val("");
        } else if (mes == 2 && dia > 29) {
            notify("Preencha uma data válida");
            $('input[name="dtNascimento"]').val("");
            $("#loadCompleto").hide();
        } else if (ano < 1900) {
            notify("Preencha uma ano válido");
            $('input[name="dtNascimento"]').val("");
            $("#loadCompleto").hide();
        }

        var dataHoje = new Date(ano, mes - 1, dia);
        var hoje = new Date();

        if (dataHoje.toLocaleDateString("en-US") == hoje.toLocaleDateString("en-US")) {
            notify("A data de nascimento não pode ser uma data presente.");
            $("#loadCompleto").hide();
            return $('input[name="dtNascimento"]').val("");
        }

        console.log(dataHoje);

        if (parseInt(dataHoje.getFullYear()) < 1900) {
            notify("A data de nascimento não pode ser muito antiga.");
            $("#loadCompleto").hide();
            return $('input[name="dtNascimento"]').val("");
        }

        if (dataHoje >= hoje) {
            notify("A data de nascimento não pode ser uma data presente/futura.");
            $("#loadCompleto").hide();
            return $('input[name="dtNascimento"]').val("");
        }
    }

    if (!validaTelefone(telefone) || telefone == "" || telefone == null) {
        notify("Telefone inválido, por favor valide o número.");
        $("#loadCompleto").hide();
        return;
    }

    // if (!validarVida(vidas)) {
    //     notify(
    //         "Quantidade de Vidas Inválida, por favor informe um valor válido ( Entre 1 e 5 )!"
    //     );
    //     $("#loadCompleto").hide();
    //     return;
    // }

    var idCorretora = $("#select_corretora").val();
    if (idCorretora === "" || idCorretora == null) {
        notify("Por favor, selecione uma corretora.");
        $("#loadCompleto").hide();
        return;
    }

    if (planos === "" || planos == null) {
        notify("Por favor, selecione um plano.");
        $("#loadCompleto").hide();
        return;
    }

    // const data = {
    //     cpf: cpf,
    //     idCorretor: idCorretor,
    // };

    //const teste = $('#formAddSimu').serialize();
    const form = {
        name: name,
        cpf: cpf,
        telefone: telefone,
        email: email,
        dtNascimento: dtNascimento,
        vidas: vidas,
        planos: planos,
        idProposta: idProposta,
        select_corretora: idCorretora
    };

    var formData = $("#formAddSimu");
    console.log(formData);
    console.log(form);

    $.ajax({
        url: baseUrl + "Corretor/Simulacaopf/iniciarSimulacao",
        type: "POST",
        dataType: "json",
        data: JSON.stringify(form),
        async: true,
        processData: false,
        contentType: false
    })
        .done(function (result) {
            if (result.status == "error") {
                $("#loadCompleto").hide();
                notify(result.msg);
                //  $("#loadCompleto").hide();
                //  ('input[name=cpf]').val('');
            } else {
                window.location.href =
                    adminBaseUrl +
                    result.msg +
                    "/" +
                    result.idSimulacao;
                // $("#loadCompleto").show();
            }
        })
        .fail(function () { })
        .always(function () { });
});

$('.classePeso').on('blur', function (event) {

    var valor = $(this).val();

    valor = valor.replace(/\,/g, '.');
    valor = parseFloat(valor);


    if (isNaN(valor)) {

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

function number_format(number, decimals, dec_point, thousands_point) {
    if (number == null || !isFinite(number)) {
        throw new TypeError("number is not valid");
    }

    if (!decimals) {
        var len = number.toString().split(".").length;
        decimals = len > 1 ? len : 0;
    }

    if (!dec_point) {
        dec_point = ".";
    }

    if (!thousands_point) {
        thousands_point = ",";
    }

    number = parseFloat(number).toFixed(decimals);

    number = number.replace(".", dec_point);

    var splitNum = number.split(dec_point);
    splitNum[0] = splitNum[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousands_point);
    number = splitNum.join(dec_point);

    return number;
}

function calculaImc(idBenef) {


    var altura = $(".classeAltura[data-id='" + idBenef + "']").val();
    var pesoBenef = $(".classePeso[data-id='" + idBenef + "']").val();

    if (pesoBenef && parseInt(pesoBenef) > 0 && altura && parseFloat(altura)) {
        pesoBenef = parseInt(pesoBenef);
        altura = parseFloat(altura);
        var imc = pesoBenef / (altura * altura);
        $(".imc[data-id='" + idBenef + "']").val(number_format(imc, 2, ".", "") + " - " + getValorTabelaImc(imc));

    }
}

function getValorTabelaImc(imc) {

    if (imc < 17) { return 'Muito abaixo do peso'; }

    if (imc >= 17 && imc <= 18.49) { return 'Abaixo do peso'; }

    if (imc >= 18.5 && imc <= 24.99) { return 'Peso normal'; }
    if (imc >= 25 && imc <= 29.99) { return 'Acima do peso'; }
    if (imc >= 30 && imc <= 34.99) { return 'Obesidade I'; }
    if (imc >= 35 && imc <= 39.99) { return 'Obesidade II (severa)'; }
    if (imc >= 40) { return 'Obesidade III (mórbida)'; }

}





$('.classeAltura').on('blur', function (event) {
    var valor = $(this).val();

    if (valor >= 2.50) {
        $("#statusAltura").fadeIn(90);
        $('#statusAltura').text('Altura maxima de 2,50 m.');
        $(this).val("");
        $("#statusAltura").fadeOut(4000);
    }

    calculaImc($(this).attr('data-id'));
});


$("#btnAprovaOutorgas").click(function (event) {
    $("#loadCompleto").show();

    var checkboxes = document.getElementsByClassName('waves-button-input');
    var inputsTotal = ((checkboxes.length / 2));
    var inputMarcados = 0;
    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
            inputMarcados++;
            if (checkboxes[i].title == 'Reprovar') {
                motivo = $("input[name='motivo_" + checkboxes[i].name + "']").val();
                console.log(motivo);
                if (motivo == null || motivo == "") {
                    $("#loadCompleto").hide();
                    swal("Erro!", "Preencha o motivo da Reprovação!", "error");
                }
            }
        }
    }
    if (inputMarcados < inputsTotal) {
        $("#loadCompleto").hide();
        swal("Erro!", "Marque todas as Outorgas!", "error");
    }
    return true;
});

$(".esconderText").on("click", function (e) {
    var val = $(this).attr("data-2");
    if (val) {
        var test = "#textEscondido_" + val;
        $($('input[id="' + val + '"]'))
            .parent()
            .next()
            .hide();
        $('input[id="' + val + '"]').removeClass("required");
    }
});

$('.auto-resize').each(function () {
    this.setAttribute('style', 'height:' + (this.scrollHeight) + 'px;overflow-y:hidden; resize:none; min-height: 8vh; width: 100%; border-radius: 5px;');
}).on('input', function () {
    this.style.height = 'auto';
    $('.auto-resize').css('min-height', '10vh');
    this.style.height = (this.scrollHeight) + 'px';
});




// $('.botao-assumir').on('click', function(e){
//    // e.preventDefault();

//     const idProposta = $(this).attr('data-id');
//     const url = $(this).attr('data-url');

//     $.ajax({
//         url: '../corretor/proposta/atualizar-status-proposta',
//         type: 'POST',
//         dataType: 'json',
//         data: {idProposta:idProposta},
//     })
//     .done(function (result) {
//         console.log(result)

//         if (result.status == "error") {
//             e.preventDefault();
//             alert(result.msg);
//         } else if(result.status == "success"){
//             alert(result.msg);
//             e.preventDefault();
//         }
//     })
//     .fail(function (result) {
//         console.log(result);
//     })
//     .always(function () {

//       //  console.log(idProposta, url);
//         e.preventDefault();
//        window.location.href= url+"corretor/proposta/responder-ds/"+idProposta;
//     });

// });

$('.showInfos').click(function () {
    var val = $(this).attr("data-id");
    // console.log(val);
    // alert(val);
    // alert("Máximo de tentativas alcançadas.\n" + "Contacte o administrador.");
    swal({
        title: "Informações da Entrevista Médica",
        text: val,
        timer: 10000,
        showConfirmButton: true
    });
});


function notify(msg) {
    $.growl({
        // icon: icon,
        title: msg,
        // message: 'Turning standard Bootstrap alerts into awesome notifications',
        // url: ''
    }, {
        element: 'body',
        type: 'danger',
        allow_dismiss: true,
        placement: {
            // from: 'danger',
            align: 'right'
        },
        offset: {
            x: 20,
            y: 85
        },
        spacing: 10,
        z_index: 1031,
        delay: 2500,
        timer: 10,
        url_target: '_blank',
        mouse_over: false,
        animate: {
            enter: 1000,
            exit: 1000
        },
        icon_type: 'class',
        template: '<div data-growl="container" class="alert" role="alert">' +
            '<button type="button" class="close" data-growl="dismiss">' +
            '<span aria-hidden="true">&times;</span>' +
            '<span class="sr-only">Close</span>' +
            '</button>' +
            '<span data-growl="icon"></span>' +
            '<span data-growl="title"></span>' +
            '<span data-growl="message"></span>' +
            '<a href="#" data-growl="url"></a>' +
            '</div>'
    });
};

jQuery.fn.ForceNumericOnly =
    function () {
        return this.each(function () {
            $(this).on('keyup', function (e) {
                var key = e.charCode || e.keyCode || 0;

                return (
                    key == 8 ||
                    key == 9 ||
                    key == 13 ||
                    key == 46 ||
                    key == 110 ||
                    key == 190 ||
                    (key >= 35 && key <= 40) ||
                    (key >= 48 && key <= 57) ||
                    (key >= 96 && key <= 105));
            });
        });
    };

$(".somenteNumeros").ForceNumericOnly();
// moment.js locale configuration
// locale : brazilian portuguese (pt-br)
// author : Caio Ribeiro Pereira : https://github.com/caio-ribeiro-pereira

(function (factory) {
    if (typeof define === 'function' && define.amd) {
        define(['moment'], factory); // AMD
    } else if (typeof exports === 'object') {
        module.exports = factory(require('../moment')); // Node
    } else {
        factory(window.moment); // Browser global
    }
}(function (moment) {
    if(moment)
    return moment.defineLocale('pt-br', {
        months : 'janeiro_fevereiro_março_abril_maio_junho_julho_agosto_setembro_outubro_novembro_dezembro'.split('_'),
        monthsShort : 'jan_fev_mar_abr_mai_jun_jul_ago_set_out_nov_dez'.split('_'),
        weekdays : 'domingo_segunda-feira_terça-feira_quarta-feira_quinta-feira_sexta-feira_sábado'.split('_'),
        weekdaysShort : 'dom_seg_ter_qua_qui_sex_sáb'.split('_'),
        weekdaysMin : 'dom_2ª_3ª_4ª_5ª_6ª_sáb'.split('_'),
        longDateFormat : {
            LT : 'HH:mm',
            L : 'DD/MM/YYYY',
            LL : 'D [de] MMMM [de] YYYY',
            LLL : 'D [de] MMMM [de] YYYY [às] LT',
            LLLL : 'dddd, D [de] MMMM [de] YYYY [às] LT'
        },
        calendar : {
            sameDay: '[Hoje às] LT',
            nextDay: '[Amanhã às] LT',
            nextWeek: 'dddd [às] LT',
            lastDay: '[Ontem às] LT',
            lastWeek: function () {
                return (this.day() === 0 || this.day() === 6) ?
                    '[Último] dddd [às] LT' : // Saturday + Sunday
                    '[Última] dddd [às] LT'; // Monday - Friday
            },
            sameElse: 'L'
        },
        relativeTime : {
            future : 'em %s',
            past : '%s atrás',
            s : 'segundos',
            m : 'um minuto',
            mm : '%d minutos',
            h : 'uma hora',
            hh : '%d horas',
            d : 'um dia',
            dd : '%d dias',
            M : 'um mês',
            MM : '%d meses',
            y : 'um ano',
            yy : '%d anos'
        },
        ordinal : '%dº'
    });
}));


$(document).ready(function(){


    // selects pattern
    /**
     * Select2 Portuguese (Portugal) translation
     */
    (function ($) {
        "use strict";

        $.fn.select2.locales['pt-PT'] = {
            formatNoMatches: function () { return "Nenhum resultado encontrado"; },
            formatInputTooShort: function (input, min) { var n = min - input.length; return "Introduza " + n + " car" + (n == 1 ? "ácter" : "acteres"); },
            formatInputTooLong: function (input, max) { var n = input.length - max; return "Apague " + n + " car" + (n == 1 ? "ácter" : "acteres"); },
            formatSelectionTooBig: function (limit) { return "Só é possível selecionar " + limit + " elemento" + (limit == 1 ? "" : "s"); },
            formatLoadMore: function (pageNumber) { return "Carregando resultados…"; },
            formatSearching: function () { return "Pesquisando…"; }
        };

        $.extend($.fn.select2.defaults, $.fn.select2.locales['pt-PT']);
    
    })(jQuery);

    $('.select2').each(function() {

        var input = this;

        var url = $(this).attr('data-url');
        var icon = $(this).attr('data-icon');

        $(input).select2({
            multiple: true,
            formatSelection: function (tag) {
                return '<i class="'+icon+'"></i> '+tag.text;
            },
            formatResult: function (tag) {
                return '<i class="'+icon+'"></i> '+tag.text;
            },
            ajax:{
                quietMillis:500,
                type:'POST',
                url: baseUrl+url,
                dataType:'json',

                data:function (params) {
                  return {
                    q: params,
                    page: params.page
                  };
                },
                results: function (data) {
                  var myResults = [];
                    $.each(data, function (index, item) {
                        myResults.push({
                            'id': item.text,
                            'text': item.text
                        });
                    });
                    return {
                        results: myResults
                    };
                }
            },
            createSearchChoice:function(term, data) {
                if ( $(data).filter( function() {
                    return this.text.localeCompare(term)===0;
                }).length===0) {
                	term = term.replace(/,|\|/g, '-').trim();
                    return {id:term, text:term};
                }
            },
            initSelection: function (element,callback){
                var data = [];
                $(element.val().split(",")).each(function () {
                    data.push({id: this, text: this});
                });
                callback(data);

                // var data = JSON.parse($(element).val());

                // callback(data);
            }
        });
    });
});

$(document).ready(function(){

  $.extend($.summernote.lang, {
    'pt-BR': {
      font: {
        bold: 'Negrito',
        italic: 'Itálico',
        underline: 'Sublinhado',
        clear: 'Remover estilo da fonte',
        height: 'Altura da linha',
        name: 'Fonte',
        strikethrough: 'Riscado',
        size: 'Tamanho da fonte'
      },
      image: {
        image: 'Imagem',
        insert: 'Inserir imagem',
        resizeFull: 'Resize Full',
        resizeHalf: 'Resize Half',
        resizeQuarter: 'Resize Quarter',
        floatLeft: 'Float Left',
        floatRight: 'Float Right',
        floatNone: 'Float None',
        dragImageHere: 'Arraste uma imagem para cá',
        selectFromFiles: 'Selecione a partir dos arquivos',
        url: 'URL da imagem'
      },
      video: {
        video: 'Vídeo',
        videoLink: 'Link para vídeo',
        insert: 'Inserir vídeo',
        url: 'URL do vídeo?',
        providers: '(YouTube, Vimeo, Vine, Instagram, DailyMotion ou Youku)'
      },
      link: {
        link: 'Link',
        insert: 'Inserir link',
        unlink: 'Remover link',
        edit: 'Editar',
        textToDisplay: 'Texto para exibir',
        url: 'Para qual URL esse link leva?',
        openInNewWindow: 'Abrir em uma nova janela'
      },
      table: {
        table: 'Tabela'
      },
      hr: {
        insert: 'Inserir linha horizontal'
      },
      style: {
        style: 'Estilo',
        normal: 'Normal',
        blockquote: 'Citação',
        pre: 'Código',
        h1: 'Título 1',
        h2: 'Título 2',
        h3: 'Título 3',
        h4: 'Título 4',
        h5: 'Título 5',
        h6: 'Título 6'
      },
      lists: {
        unordered: 'Lista com marcadores',
        ordered: 'Lista numerada'
      },
      options: {
        help: 'Ajuda',
        fullscreen: 'Tela cheia',
        codeview: 'Ver código-fonte'
      },
      paragraph: {
        paragraph: 'Parágrafo',
        outdent: 'Menor tabulação',
        indent: 'Maior tabulação',
        left: 'Alinhar à esquerda',
        center: 'Alinhar ao centro',
        right: 'Alinha à direita',
        justify: 'Justificado'
      },
      color: {
        recent: 'Cor recente',
        more: 'Mais cores',
        background: 'Fundo',
        foreground: 'Fonte',
        transparent: 'Transparente',
        setTransparent: 'Fundo transparente',
        reset: 'Restaurar',
        resetToDefault: 'Restaurar padrão'
      },
      shortcut: {
        shortcuts: 'Atalhos do teclado',
        close: 'Fechar',
        textFormatting: 'Formatação de texto',
        action: 'Ação',
        paragraphFormatting: 'Formatação de parágrafo',
        documentStyle: 'Estilo de documento'
      },
      history: {
        undo: 'Desfazer',
        redo: 'Refazer'
      },
      help: {
        'insertParagraph': 'Inserir Parágrafo',
        'undo': 'Desfazer o último comando',
        'redo': 'Refazer o último comando',
        'tab': 'Tab',
        'untab': 'Desfazer tab',
        'bold': 'Colocar em negrito',
        'italic': 'Colocar em itálico',
        'underline': 'Sublinhado',
        'strikethrough': 'Tachado',
        'removeFormat': 'Remover estilo',
        'justifyLeft': 'Alinhar à esquerda',
        'justifyCenter': 'Centralizar',
        'justifyRight': 'Alinhar à esquerda',
        'justifyFull': 'Justificar',
        'insertUnorderedList': 'Lista não ordenada',
        'insertOrderedList': 'Lista ordenada',
        'outdent': 'Recuar parágrafo atual',
        'indent': 'Avançar parágrafo atual',
        'formatPara': 'Alterar formato do bloco para parágrafo(tag P)',
        'formatH1': 'Alterar formato do bloco para H1',
        'formatH2': 'Alterar formato do bloco para H2',
        'formatH3': 'Alterar formato do bloco para H3',
        'formatH4': 'Alterar formato do bloco para H4',
        'formatH5': 'Alterar formato do bloco para H5',
        'formatH6': 'Alterar formato do bloco para H6',
        'insertHorizontalRule': 'Inserir régua horizontal',
        'linkDialog.show': 'Inserir um Hiperlink'
      }
    }
  });
   var unlinkButton = function (context) {
  //console.log('ãe');
      var ui = $.summernote.ui;

      // create button
      var button = ui.button({
        contents: '<i class="zmdi zmdi-close"/> Remover Link',
        tooltip: 'Remover Link',
        click: function () {
          // invoke insertText method with 'hello' on editor module.
          context.invoke('editor.insertText', 'hello');
        }
      });

      return button.render();   // return button as jquery object
    }

   $('.summernote-description').summernote({
   		lang:  'pt-BR',
   		justifyFull: true,
      placeholder: 'Escreva aqui sua matéria...',
      height: 650,
      width: 800,
      toolbar: [
        ['para', ['ul', 'ol', 'paragraph']],
        ['style', ['bold', 'italic', 'underline']],
        ['insert', ['link', 'unlinkButton', 'picture', 'undo','redo']],
        ['fontsize', ['fontsize']],
        ['color', ['color']],
        ['mybutton', ['hello']]
      ],
      buttons: {
        hello: unlinkButton
      },
      onInit: function(){
          $('.fa.fa-undo').addClass('zmdi').addClass('zmdi-undo');
          $('.fa.fa-repeat').addClass('zmdi').addClass('zmdi-redo');
          $('.fa.fa-edit').addClass('zmdi').addClass('zmdi-edit');
          $('.fa.fa-unlink').addClass('zmdi').addClass('zmdi-delete');
      },
      fontSizes: ['8', '9', '10', '11', '12', '13', '14', '15', '18', '24', '36']
    });


});
(function ($) {

    function isDvCnsValido(numCns) {
        cns = numCns.replace(/[^0-9]*/g, '');
        if (cns == "000000000000000") {
            return false;
        }
        return validaCns(cns) || validaCnsProv(cns);
    }

    function validaCnsProv(cns) {
        if (cns.trim().length != 15) {
            return false;
        }
        var resto, soma;

        soma = (parseInt(cns.substring(0, 1)) * 15)
            + (parseInt(cns.substring(1, 2)) * 14)
            + (parseInt(cns.substring(2, 3)) * 13)
            + (parseInt(cns.substring(3, 4)) * 12)
            + (parseInt(cns.substring(4, 5)) * 11)
            + (parseInt(cns.substring(5, 6)) * 10)
            + (parseInt(cns.substring(6, 7)) * 9)
            + (parseInt(cns.substring(7, 8)) * 8)
            + (parseInt(cns.substring(8, 9)) * 7)
            + (parseInt(cns.substring(9, 10)) * 6)
            + (parseInt(cns.substring(10, 11)) * 5)
            + (parseInt(cns.substring(11, 12)) * 4)
            + (parseInt(cns.substring(12, 13)) * 3)
            + (parseInt(cns.substring(13, 14)) * 2)
            + (parseInt(cns.substring(14, 15)) * 1);

        resto = soma % 11;

        if (resto != 0) {
            return false;
        } else {
            return true;
        }
    }

    function validaCns(cns) {
        if (cns.trim().length != 15) {
            return false;
        }
        var soma;
        var resto, dv;
        var pis = "";
        var resultado = "";
        pis = cns.substring(0, 11);

        soma = (parseInt(pis.substring(0, 1)) * 15)
             + (parseInt(pis.substring(1, 2)) * 14)
             + (parseInt(pis.substring(2, 3)) * 13)
             + (parseInt(pis.substring(3, 4)) * 12)
             + (parseInt(pis.substring(4, 5)) * 11)
             + (parseInt(pis.substring(5, 6)) * 10)
             + (parseInt(pis.substring(6, 7)) * 9)
             + (parseInt(pis.substring(7, 8)) * 8)
             + (parseInt(pis.substring(8, 9)) * 7)
             + (parseInt(pis.substring(9, 10)) * 6)
             + (parseInt(pis.substring(10, 11)) * 5);

        resto = soma % 11;

        dv = 11 - resto;
        
        if (dv == 11) {
            dv = 0;
        }

        if (dv == 10) {
            soma = (parseInt(pis.substring(0, 1)) * 15) +
                (parseInt(pis.substring(1, 2)) * 14) +
                (parseInt(pis.substring(2, 3)) * 13) +
                (parseInt(pis.substring(3, 4)) * 12) +
                (parseInt(pis.substring(4, 5)) * 11) +
                (parseInt(pis.substring(5, 6)) * 10) +
                (parseInt(pis.substring(6, 7)) * 9) +
                (parseInt(pis.substring(7, 8)) * 8) +
                (parseInt(pis.substring(8, 9)) * 7) +
                (parseInt(pis.substring(9, 10)) * 6) +
                (parseInt(pis.substring(10, 11)) * 5)
                + 2;
            resto = soma % 11;
            dv = 11 - resto;
            
            resultado = pis + "001" + String.valueOf(dv);

        } else {
            resultado = pis + "000" + String.valueOf(dv);
        }

        if (cns != resultado) {
            return false;
        } else {
            return true;
        }
    }

    $('.validarCNS').on('blur', function (event) {
        event.preventDefault();
        var cns = event.currentTarget.value;

        $('.errorcns' + event.currentTarget.id).remove();

        if (cns == '' || !cns) {
            return;
        }

        var cns_valido = isDvCnsValido(cns);
        
        if (cns_valido) {
            //event.currentTarget.value = nome_valido.name;
            return;
        } else {
            $(this).parent().append("<p style='color: red;' class='errorcns" + event.currentTarget.id + "'>Carteira nacional de saúde '" + cns + "' inválida.</p>");
            $(this).focus();
        }
    });

})($);

(function ($) {
    var TOKENS_INICIAIS_VALIDOS = ["D", "I", "O", "U", "Y"];
    var TOKENS_FINAIS_VALIDOS = ["I", "O", "U", "Y"];
    var TOKENS_INTERMEDIARIOS_VALIDOS = ["E", "Y"];
    var PATTERNS_CARACTERES_VALIDOS = [
        /[a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËíÍóÓõÕôÔöÖüÜúÚñÑçÇ]*/g,
        /[a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËíÍóÓõÕôÔöÖüÜúÚñÑçÇ]+'{1}[a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËíÍóÓõÕôÔöÖüÜúÚñÑçÇ]+/g,
    ];
    var PATTERN_REPETICAO_3_PRIMEIROS_CARACTERES =
        "(A{3}|B{3}|C{3}|D{3}|E{3}|F{3}|G{3}|H{3}|I{3}|J{3}|K{3}|L{3}|M{3}|Ã{2}|Á{2}|À{2}|Â{2}|Ä{2}|É{2}|È{2}|Ê{2}|Ë{2}|Í{2}|Ó{2}|Õ{2}|Ô{2}|Ö{2}|Ü{2}|Ñ{2}|Ç{2}" +
        "|N{3}|O{3}|P{3}|Q{3}|R{3}|S{3}|T{3}|U{3}|V{3}|X{3}|W{3}|Y{3}|'{2}|" +
        "Z{3})([\\x00-\\x7F]*)";

    function isNomeValido(nome) {
        nome = nome.replace(/[\\s]{3,}/g, " ");
        nome = nome.replace(
            /[^a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËíÍóÓõÕôÔöÖüÜúÚñÑçÇ ']*/g,
            ""
        );
        nome = nome.toUpperCase().trim();
        var fullName = [];

        var tokens = nome.split(" ");
        if (tokens.length <= 1) {
            return { valid: false, name: nome };
        }
        for (var i = 0; i < tokens.length; i++) {
            tokens[i] = tokens[i].toUpperCase().trim();
        }
        for (var i = 0; i < tokens.length; i++) {
            if(tokens[i] == ""){
                return { valid: false, name: " " };
            }
            if (tokens[i].length == 1) {
                if (
                    i == 0 &&
                    binarySearch(TOKENS_INICIAIS_VALIDOS, tokens[i]) == false
                ) {
                    return { valid: false, name: nome };
                } else if (
                    i == tokens.length - 1 &&
                    binarySearch(TOKENS_FINAIS_VALIDOS, tokens[i]) == false
                ) {
                    return { valid: false, name: nome };
                } else if (
                    i == 1 ||
                    (i > 1 &&
                        i < tokens.length - 1 &&
                        !(
                            binarySearch(
                                TOKENS_INTERMEDIARIOS_VALIDOS,
                                tokens[i]
                            ) != false
                        ))
                ) {
                    return { valid: false, name: nome };
                }
            }

            var tokenValido = isTokenValido(tokens[i]);

            if (!tokenValido) {
                return { valid: false, name: nome };
            }

            fullName.push(tokens[i]);
        }

        return { valid: true, name: fullName.join(" ") };
    }

    function binarySearch(arr, x) {
        var start = 0,
            end = arr.length - 1;

        // Iterate while start not meets end
        while (start <= end) {
            // Find the mid index
            var mid = Math.floor((start + end) / 2);

            // If element is present at mid, return True
            if (arr[mid] === x) return true;
            // Else look in left or right half accordingly
            // else if (arr[mid] < x)
            else if (arr[mid].localeCompare(x) === -1) start = mid + 1;
            else end = mid - 1;
        }
        return false;
    }

    function isTokenValido(token) {
        if (token === null) {
            return null;
        }

        var matchesPattern1 = token.match(PATTERNS_CARACTERES_VALIDOS[0]);
        var matchesPattern2 = token.match(PATTERNS_CARACTERES_VALIDOS[1]);

        //CHECA CARACTERES PERMITIDOS
        if (
            (matchesPattern1 != null && matchesPattern1[0].length > 0) ||
            (matchesPattern2 != null && matchesPattern2[0].length > 0)
        ) {
            //CHECA CARACTERES NAO PERMITIDOS
            if (
                token.match(PATTERN_REPETICAO_3_PRIMEIROS_CARACTERES) != null &&
                token.match(PATTERN_REPETICAO_3_PRIMEIROS_CARACTERES)[0]
                    .length > 0
            ) {
                return null;
            }
        } else {
            return null;
        }

        return true;
    }

    $(".validarNome").on("blur", function (event) {
        event.preventDefault();
        var nome = event.currentTarget.value;

        $(".errorname" + event.currentTarget.id).remove();

        if (nome == "" || !nome) {
            return;
        }

        var nome_valido = isNomeValido(nome);
        console.log(nome, nome_valido);

        if (nome_valido.valid) {
            event.currentTarget.value = nome_valido.name;
            $(this).parent().removeClass('form-errorname');
        }else if(nome_valido.name == " "){
            $(this)
                .parent()
                .append(
                    "<p style='color: red;margin-top: 20px;' class='errorname" +
                        event.currentTarget.id +
                        "'>Verifique o excesso de espaços.</p>"
                );
            $(this).parent().addClass('form-errorname');
        } else {
            $(this)
                .parent()
                .append(
                    "<p style='color: red;margin-top: 20px;' class='errorname" +
                        event.currentTarget.id +
                        "'>o nome '" +
                        nome_valido.name +
                        "', não é válido pelas regras da ANS. DICA: evite usar letras repetidas, números e abreviações.</p>"
                );
            $(this).parent().addClass('form-errorname');
        }
    });
})($);

$(document).ready(function () {
    /*-------------------------------------------
        Sparkline
    ---------------------------------------------*/
    function sparklineBar(id, values, height, barWidth, barColor, barSpacing) {
        $('.'+id).sparkline(values, {
            type: 'bar',
            height: height,
            barWidth: barWidth,
            barColor: barColor,
            barSpacing: barSpacing
        })
    }
    
    function sparklineLine(id, values, width, height, lineColor, fillColor, lineWidth, maxSpotColor, minSpotColor, spotColor, spotRadius, hSpotColor, hLineColor) {
        $('.'+id).sparkline(values, {
            type: 'line',
            width: width,
            height: height,
            lineColor: lineColor,
            fillColor: fillColor,
            lineWidth: lineWidth,
            maxSpotColor: maxSpotColor,
            minSpotColor: minSpotColor,
            spotColor: spotColor,
            spotRadius: spotRadius,
            highlightSpotColor: hSpotColor,
            highlightLineColor: hLineColor
        });
    }
    
    function sparklinePie(id, values, width, height, sliceColors) {
        $('.'+id).sparkline(values, {
            type: 'pie',
            width: width,
            height: height,
            sliceColors: sliceColors,
            offset: 0,
            borderWidth: 0
        });
    }    
    
    /* Mini Chart - Bar Chart 1 */
    if ($('.stats-bar')[0]) {
        sparklineBar('stats-bar', [6,4,8,6,5,6,7,8,3,5,9,5,8,4], '35px', 3, '#fff', 2);
    }
    
    /* Mini Chart - Bar Chart 2 */
    if ($('.stats-bar-2')[0]) {
        sparklineBar('stats-bar-2', [4,7,6,2,5,3,8,6,6,4,8,6,5,8], '35px', 3, '#fff', 2);
    }
    
    /* Mini Chart - Line Chart 1 */
    if ($('.stats-line')[0]) {
        sparklineLine('stats-line', [9,4,6,5,6,4,5,7,9,3,6,5], 68, 35, '#fff', 'rgba(0,0,0,0)', 1.25, 'rgba(255,255,255,0.4)', 'rgba(255,255,255,0.4)', 'rgba(255,255,255,0.4)', 3, '#fff', 'rgba(255,255,255,0.4)');
    }
    
    /* Mini Chart - Line Chart 2 */
    if ($('.stats-line-2')[0]) {
        sparklineLine('stats-line-2', [5,6,3,9,7,5,4,6,5,6,4,9], 68, 35, '#fff', 'rgba(0,0,0,0)', 1.25, 'rgba(255,255,255,0.4)', 'rgba(255,255,255,0.4)', 'rgba(255,255,255,0.4)', 3, '#fff', 'rgba(255,255,255,0.4)');
    }
    
    /* Mini Chart - Pie Chart 1 */
    if ($('.stats-pie')[0]) {
        sparklinePie('stats-pie', [20, 35, 30, 5], 45, 45, ['#fff', 'rgba(255,255,255,0.7)', 'rgba(255,255,255,0.4)', 'rgba(255,255,255,0.2)']);
    }
    
    /* Dash Widget Line Chart */
    if ($('.dash-widget-visits')[0]) {
        sparklineLine('dash-widget-visits', [9,4,6,5,6,4,5,7,9,3,6,5], '100%', '70px', 'rgba(255,255,255,0.7)', 'rgba(0,0,0,0)', 2, '#fff', '#fff', '#fff', 5, 'rgba(255,255,255,0.4)', 'rgba(255,255,255,0.1)');
    }



    /*-------------------------------------------
        Easy Pie Charts
    ---------------------------------------------*/
    function easyPieChart(id, trackColor, scaleColor, barColor, lineWidth, lineCap, size) {
        $('.'+id).easyPieChart({
            trackColor: trackColor,
            scaleColor: scaleColor,
            barColor: barColor,
            lineWidth: lineWidth,
            lineCap: lineCap,
            size: size
        });
    }
    
    /* Main Pie Chart */
    if ($('.main-pie')[0]) {
        easyPieChart('main-pie', 'rgba(255,255,255,0.2)', 'rgba(255,255,255,0)', 'rgba(255,255,255,0.7)', 2, 'butt', 148);
    }
    
    /* Others */
    if ($('.sub-pie-1')[0]) {
        easyPieChart('sub-pie-1', 'rgba(255,255,255,0.2)', 'rgba(255,255,255,0)', 'rgba(255,255,255,0.7)', 2, 'butt', 90);
    }
    
    if ($('.sub-pie-2')[0]) {
        easyPieChart('sub-pie-2', 'rgba(255,255,255,0.2)', 'rgba(255,255,255,0)', 'rgba(255,255,255,0.7)', 2, 'butt', 90);
    }
});




$(window).load(function(){

    /*-------------------------------------------
        Welcome Message
     ---------------------------------------------*/
    function notify(message, type){
        $.growl({
            message: message
        },{
            type: type,
            allow_dismiss: false,
            label: 'Cancel',
            className: 'btn-xs btn-inverse',
            placement: {
                from: 'bottom',
                align: 'left'
            },
            delay: 2500,
            animate: {
                enter: 'animated fadeInUp',
                exit: 'animated fadeOutDown'
            },
            offset: {
                x: 30,
                y: 30
            }
        });
    };

    // setTimeout(function () {
        // if (!$('.login-content')[0]) {
            // notify('Welcome back Mallinda Hollaway', 'inverse');
        // }
    // }, 1000)
});
$(document).ready(function(){

    /*----------------------------------------------
        Make some random data for Flot Line Chart
    ----------------------------------------------*/
    var data1 = [[1,60], [2,30], [3,50], [4,100], [5,10], [6,90], [7,85]];
    var data2 = [[1,20], [2,90], [3,60], [4,40], [5,100], [6,25], [7,65]];
    var data3 = [[1,100], [2,20], [3,60], [4,90], [5,80], [6,10], [7,5]];
    
    /* Create an Array push the data + Draw the bars*/
    
    var barData = new Array();

    barData.push({
            data : data1,
            label: 'Tokyo',
            bars : {
                    show : true,
                    barWidth : 0.08,
                    order : 1,
                    lineWidth: 0,
                    fillColor: '#8BC34A'
            }
    });
    
    barData.push({
            data : data2,
            label: 'Seoul',
            bars : {
                    show : true,
                    barWidth : 0.08,
                    order : 2,
                    lineWidth: 0,
                    fillColor: '#00BCD4'
            }
    });
    
    barData.push({
            data : data3,
            label: 'Beijing',
            bars : {
                    show : true,
                    barWidth : 0.08,
                    order : 3,
                    lineWidth: 0,
                    fillColor: '#FF9800'
            }
    });

    /*---------------------------------
        Let's create the chart
    ---------------------------------*/
    if ($('#bar-chart')[0]) {
        $.plot($("#bar-chart"), barData, {
            grid : {
                    borderWidth: 1,
                    borderColor: '#eee',
                    show : true,
                    hoverable : true,
                    clickable : true
            },
            
            yaxis: {
                tickColor: '#eee',
                tickDecimals: 0,
                font :{
                    lineHeight: 13,
                    style: "normal",
                    color: "#9f9f9f",
                },
                shadowSize: 0
            },
            
            xaxis: {
                tickColor: '#fff',
                tickDecimals: 0,
                font :{
                    lineHeight: 13,
                    style: "normal",
                    color: "#9f9f9f"
                },
                shadowSize: 0,
            },
    
            legend:{
                container: '.flc-bar',
                backgroundOpacity: 0.5,
                noColumns: 0,
                backgroundColor: "white",
                lineWidth: 0
            }
        });
    }

    /*---------------------------------
        Tooltips for Flot Charts
    ---------------------------------*/
    if ($(".flot-chart")[0]) {
        $(".flot-chart").bind("plothover", function (event, pos, item) {
            if (item) {
                var x = item.datapoint[0].toFixed(2),
                    y = item.datapoint[1].toFixed(2);
                $(".flot-tooltip").html(item.series.label + " of " + x + " = " + y).css({top: item.pageY+5, left: item.pageX+5}).show();
            }
            else {
                $(".flot-tooltip").hide();
            }
        });
        
        $("<div class='flot-tooltip' class='chart-tooltip'></div>").appendTo("body");
    }
});
$(document).ready(function(){

    /*-----------------------------------------
        Make some random data for the Chart
    -----------------------------------------*/
    var d1 = [];
    for (var i = 0; i <= 10; i += 1) {
        d1.push([i, parseInt(Math.random() * 30)]);
    }
    var d2 = [];
    for (var i = 0; i <= 20; i += 1) {
        d2.push([i, parseInt(Math.random() * 30)]);
    }    
    var d3 = [];
    for (var i = 0; i <= 10; i += 1) {
        d3.push([i, parseInt(Math.random() * 30)]);
    }

    /*---------------------------------
        Chart Options
    ---------------------------------*/
    var options = {
        series: {
            shadowSize: 0,
            curvedLines: { //This is a third party plugin to make curved lines
                apply: true,
                active: true,
                monotonicFit: true
            },
            lines: {
                show: false,
                lineWidth: 0,
            },
        },
        grid: {
            borderWidth: 0,
            labelMargin:10,
            hoverable: true,
            clickable: true,
            mouseActiveRadius:6,
            
        },
        xaxis: {
            tickDecimals: 0,
            ticks: false
        },
        
        yaxis: {
            tickDecimals: 0,
            ticks: false
        },
        
        legend: {
            show: false
        }
    };

    /*---------------------------------
        Let's create the chart
    ---------------------------------*/
    if ($("#curved-line-chart")[0]) {
        $.plot($("#curved-line-chart"), [
            {data: d1, lines: { show: true, fill: 0.98 }, label: 'Product 1', stack: true, color: '#e3e3e3' },
            {data: d3, lines: { show: true, fill: 0.98 }, label: 'Product 2', stack: true, color: '#f1dd2c' }
        ], options);
    }

    /*---------------------------------
         Tooltips for Flot Charts
    ---------------------------------*/
    if ($(".flot-chart")[0]) {
        $(".flot-chart").bind("plothover", function (event, pos, item) {
            if (item) {
                var x = item.datapoint[0].toFixed(2),
                    y = item.datapoint[1].toFixed(2);
                $(".flot-tooltip").html(item.series.label + " of " + x + " = " + y).css({top: item.pageY+5, left: item.pageX+5}).show();
            }
            else {
                $(".flot-tooltip").hide();
            }
        });
        
        $("<div class='flot-tooltip' class='chart-tooltip'></div>").appendTo("body");
    }
});
$(document).ready(function(){

    /*---------------------------------
        Make some random data
     ---------------------------------*/
    var data = [];
    var totalPoints = 300;
    var updateInterval = 30;
    
    function getRandomData() {
        if (data.length > 0)
            data = data.slice(1);

        while (data.length < totalPoints) {
    
            var prev = data.length > 0 ? data[data.length - 1] : 50,
                y = prev + Math.random() * 10 - 5;
            if (y < 0) {
                y = 0;
            } else if (y > 90) {
                y = 90;
            }

            data.push(y);
        }

        var res = [];
        for (var i = 0; i < data.length; ++i) {
            res.push([i, data[i]])
        }

        return res;
    }

    /*---------------------------------
        Create Chart
     ---------------------------------*/
    if ($('#dynamic-chart')[0]) {
        var plot = $.plot("#dynamic-chart", [ getRandomData() ], {
            series: {
                label: "Server Process Data",
                lines: {
                    show: true,
                    lineWidth: 0.2,
                    fill: 0.6
                },
    
                color: '#00BCD4',
                shadowSize: 0,
            },
            yaxis: {
                min: 0,
                max: 100,
                tickColor: '#eee',
                font :{
                    lineHeight: 13,
                    style: "normal",
                    color: "#9f9f9f",
                },
                shadowSize: 0,
    
            },
            xaxis: {
                tickColor: '#eee',
                show: true,
                font :{
                    lineHeight: 13,
                    style: "normal",
                    color: "#9f9f9f",
                },
                shadowSize: 0,
                min: 0,
                max: 250
            },
            grid: {
                borderWidth: 1,
                borderColor: '#eee',
                labelMargin:10,
                hoverable: true,
                clickable: true,
                mouseActiveRadius:6,
            },
            legend:{
                container: '.flc-dynamic',
                backgroundOpacity: 0.5,
                noColumns: 0,
                backgroundColor: "white",
                lineWidth: 0
            }
        });

        /*---------------------------------
            Update
         ---------------------------------*/
        function update() {
            plot.setData([getRandomData()]);
            // Since the axes don't change, we don't need to call plot.setupGrid()

            plot.draw();
            setTimeout(update, updateInterval);
        }
        update();
    }
});
$(document).ready(function(){

    /*---------------------------------------------------
        Make some random data for Recent Items chart
    ---------------------------------------------------*/
    var data = [];
    var totalPoints = 100;
    var updateInterval = 30;
    
    function getRandomData() {
        if (data.length > 0)
            data = data.slice(1);

        while (data.length < totalPoints) {
    
            var prev = data.length > 0 ? data[data.length - 1] : 50,
                y = prev + Math.random() * 10 - 5;
            if (y < 0) {
                y = 0;
            } else if (y > 90) {
                y = 90;
            }

            data.push(y);
        }

        var res = [];
        for (var i = 0; i < data.length; ++i) {
            res.push([i, data[i]])
        }

        return res;
    }

    /*---------------------------------------------------
        Make some random data for Flot Line Chart
    ---------------------------------------------------*/
    
    var d1 = [];
    for (var i = 0; i <= 10; i += 1) {
        d1.push([i, parseInt(Math.random() * 30)]);
    }
    var d2 = [];
    for (var i = 0; i <= 20; i += 1) {
        d2.push([i, parseInt(Math.random() * 30)]);
    }    
    var d3 = [];
    for (var i = 0; i <= 10; i += 1) {
        d3.push([i, parseInt(Math.random() * 30)]);
    }

    /*---------------------------------
        Chart Options
    ---------------------------------*/
    var options = {
        series: {
            shadowSize: 0,
            lines: {
                show: false,
                lineWidth: 0,
            },
        },
        grid: {
            borderWidth: 0,
            labelMargin:10,
            hoverable: true,
            clickable: true,
            mouseActiveRadius:6,
            
        },
        xaxis: {
            tickDecimals: 0,
            ticks: false
        },
        
        yaxis: {
            tickDecimals: 0,
            ticks: false
        },
        
        legend: {
            show: false
        }
    };

    /*---------------------------------
        Regular Line Chart
    ---------------------------------*/
    if ($("#line-chart")[0]) {
        $.plot($("#line-chart"), [
            {data: d1, lines: { show: true, fill: 0.98 }, label: 'Product 1', stack: true, color: '#e3e3e3' },
            {data: d3, lines: { show: true, fill: 0.98 }, label: 'Product 2', stack: true, color: '#FFC107' }
        ], options);
    }


    /*---------------------------------
        Recent Items Table Chart
    ---------------------------------*/
    if ($("#recent-items-chart")[0]) {
        $.plot($("#recent-items-chart"), [
            {data: getRandomData(), lines: { show: true, fill: 0.8 }, label: 'Items', stack: true, color: '#00BCD4' },
        ], options);
    }


    /*---------------------------------
        Tooltips for Flot Charts
    ---------------------------------*/
    if ($(".flot-chart")[0]) {
        $(".flot-chart").bind("plothover", function (event, pos, item) {
            if (item) {
                var x = item.datapoint[0].toFixed(2),
                    y = item.datapoint[1].toFixed(2);
                $(".flot-tooltip").html(item.series.label + " of " + x + " = " + y).css({top: item.pageY+5, left: item.pageX+5}).show();
            }
            else {
                $(".flot-tooltip").hide();
            }
        });
        
        $("<div class='flot-tooltip' class='chart-tooltip'></div>").appendTo("body");
    }
});
$(document).ready(function () {
    /*---------------------------------
        Pie Chart
    ---------------------------------*/
    if ($("#pie-chart")[0]) {
        $.plot("#pie-chart", pieData, objconfiguracao);
    }

    if ($("#pie-chart2")[0]) {
        $.plot("#pie-chart2", pieData2, objconfiguracao2);
    }

    if ($("#pie-chart4")[0]) {
        $.plot("#pie-chart4", pieData4, objconfiguracao4);
    }

    if ($("#pie-chart3")[0]) {
        $.plot("#pie-chart3", pieData3, objconfiguracao3);
    }

    if ($("#pie-chart10")[0]) {
        $.plot("#pie-chart10", pieData10, objconfiguracao10);
    }

    if ($("#pie-chart11")[0]) {
        $.plot("#pie-chart11", pieData11, objconfiguracao11);
    }
});

/*
 * Detact Mobile Browser
 */
if( /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) {
   $('html').addClass('ismobile');
}

$(window).load(function () {
    /* --------------------------------------------------------
     Page Loader
     -----------------------------------------------------------*/
    if(!$('html').hasClass('ismobile')) {
        if($('.page-loader')[0]) {
            setTimeout (function () {
                $('.page-loader').fadeOut();
            }, 500);

        }
    }
})

$(document).ready(function(){
    /* --------------------------------------------------------
        Layout
    -----------------------------------------------------------*/
    (function () {

        //Get saved layout type from LocalStorage
        var layoutStatus = localStorage.getItem('ma-layout-status');

        if(!$('#header-2')[0]) {  //Make it work only on normal headers
            if (layoutStatus == 1) {
                $('body').addClass('sw-toggled');
                $('#tw-switch').prop('checked', true);
            }
        }

        $('body').on('change', '#toggle-width input:checkbox', function () {
            if ($(this).is(':checked')) {
                setTimeout(function () {
                    $('body').addClass('toggled sw-toggled');
                    localStorage.setItem('ma-layout-status', 1);
                }, 250);
            }
            else {
                setTimeout(function () {
                    $('body').removeClass('toggled sw-toggled');
                    localStorage.setItem('ma-layout-status', 0);
                }, 250);
            }
        });
    })();

    /* --------------------------------------------------------
        Scrollbar
    -----------------------------------------------------------*/
    function scrollBar(selector, theme, mousewheelaxis) {
        $(selector).mCustomScrollbar({
            theme: theme,
            scrollInertia: 100,
            axis:'yx',
            mouseWheel: {
                enable: true,
                axis: mousewheelaxis,
                preventDefault: true
            }
        });
    }

    if (!$('html').hasClass('ismobile')) {
        //On Custom Class
        if ($('.c-overflow')[0]) {
            scrollBar('.c-overflow', 'minimal-dark', 'y');
        }
    }

    /*
     * Top Search
     */
    (function(){
        $('body').on('click', '#top-search > a', function(e){
            e.preventDefault();

            $('#header').addClass('search-toggled');
            $('#top-search-wrap input').focus();
        });

        $('body').on('click', '#top-search-close', function(e){
            e.preventDefault();

            $('#header').removeClass('search-toggled');
        });
    })();

    /*
     * Sidebar
     */
    (function(){
        //Toggle
        $('body').on('click', '#menu-trigger, #chat-trigger', function(e){
            e.preventDefault();
            var x = $(this).data('trigger');

            $(x).toggleClass('toggled');


        $('.profile-menu .main-menu').hide();

            if (x == '#sidebar') {

                $elem = '#sidebar';
                $elem2 = '#menu-trigger';

                $('#chat-trigger').removeClass('open');

                if (!$('#chat').hasClass('toggled')) {
                    $('#header').toggleClass('sidebar-toggled');
                }
                else {
                    $('#chat').removeClass('toggled');
                }
            }

            if (x == '#chat') {
                $elem = '#chat';
                $elem2 = '#chat-trigger';

                $('#menu-trigger').removeClass('open');

                if (!$('#sidebar').hasClass('toggled')) {
                    $('#header').toggleClass('sidebar-toggled');
                }
                else {
                    $('#sidebar').removeClass('toggled');
                }
            }

            //When clicking outside
            if ($('#header').hasClass('sidebar-toggled')) {
                $(document).on('click', function (e) {
                    if (($(e.target).closest($elem).length === 0) && ($(e.target).closest($elem2).length === 0)) {
                        setTimeout(function(){
                            $($elem).removeClass('toggled');
                            $('#header').removeClass('sidebar-toggled');
                            $($elem2).removeClass('open');
                        });
                    }
                });
            }
        })

    })();

    /*
     * Clear Notification
     */
    $('body').on('click', '[data-clear="notification"]', function(e){
      e.preventDefault();

      var x = $(this).closest('.listview');
      var y = x.find('.lv-item');
      var z = y.size();

      $(this).parent().fadeOut();

      x.find('.list-group').prepend('<i class="grid-loading hide-it"></i>');
      x.find('.grid-loading').fadeIn(1500);


      var w = 0;
      y.each(function(){
          var z = $(this);
          setTimeout(function(){
          z.addClass('animated fadeOutRightBig').delay(1000).queue(function(){
              z.remove();
          });
          }, w+=150);
      })

    //Popup empty message
    setTimeout(function(){
        $('#notifications').addClass('empty');
    }, (z*150)+200);
    });

    /*
     * Dropdown Menu
     */
    if($('.dropdown')[0]) {
    //Propagate
    $('body').on('click', '.dropdown.open .dropdown-menu', function(e){
        e.stopPropagation();
    });

    $('.dropdown').on('shown.bs.dropdown', function (e) {
        if($(this).attr('data-animation')) {
        $animArray = [];
        $animation = $(this).data('animation');
        $animArray = $animation.split(',');
        $animationIn = 'animated '+$animArray[0];
        $animationOut = 'animated '+ $animArray[1];
        $animationDuration = ''
        if(!$animArray[2]) {
            $animationDuration = 500; //if duration is not defined, default is set to 500ms
        }
        else {
            $animationDuration = $animArray[2];
        }

        $(this).find('.dropdown-menu').removeClass($animationOut)
        $(this).find('.dropdown-menu').addClass($animationIn);
        }
    });

    $('.dropdown').on('hide.bs.dropdown', function (e) {
        if($(this).attr('data-animation')) {
            e.preventDefault();
            $this = $(this);
            $dropdownMenu = $this.find('.dropdown-menu');

            $dropdownMenu.addClass($animationOut);
            setTimeout(function(){
                $this.removeClass('open')

            }, $animationDuration);
            }
        });
    }

    /*
     * Calendar Widget
     */
    if($('#calendar-widget')[0]) {
        (function(){
            $('#calendar-widget').fullCalendar({
                contentHeight: 'auto',
                theme: true,
                header: {
                    right: '',
                    center: 'prev, title, next',
                    left: ''
                },
                defaultDate: '2014-06-12',
                editable: true,
                events: [
                    {
                        title: 'All Day',
                        start: '2014-06-01',
                        className: 'bgm-cyan'
                    },
                    {
                        title: 'Long Event',
                        start: '2014-06-07',
                        end: '2014-06-10',
                        className: 'bgm-orange'
                    },
                    {
                        id: 999,
                        title: 'Repeat',
                        start: '2014-06-09',
                        className: 'bgm-lightgreen'
                    },
                    {
                        id: 999,
                        title: 'Repeat',
                        start: '2014-06-16',
                        className: 'bgm-lightblue'
                    },
                    {
                        title: 'Meet',
                        start: '2014-06-12',
                        end: '2014-06-12',
                        className: 'bgm-green'
                    },
                    {
                        title: 'Lunch',
                        start: '2014-06-12',
                        className: 'bgm-cyan'
                    },
                    {
                        title: 'Birthday',
                        start: '2014-06-13',
                        className: 'bgm-amber'
                    },
                    {
                        title: 'Google',
                        url: 'http://google.com/',
                        start: '2014-06-28',
                        className: 'bgm-amber'
                    }
                ]
            });
        })();
    }

    /*
     * Weather Widget
     */
    if ($('#weather-widget')[0]) {
        $.simpleWeather({
            location: 'Austin, TX',
            woeid: '',
            unit: 'f',
            success: function(weather) {
                html = '<div class="weather-status">'+weather.temp+'&deg;'+weather.units.temp+'</div>';
                html += '<ul class="weather-info"><li>'+weather.city+', '+weather.region+'</li>';
                html += '<li class="currently">'+weather.currently+'</li></ul>';
                html += '<div class="weather-icon wi-'+weather.code+'"></div>';
                html += '<div class="dash-widget-footer"><div class="weather-list tomorrow">';
                html += '<span class="weather-list-icon wi-'+weather.forecast[2].code+'"></span><span>'+weather.forecast[1].high+'/'+weather.forecast[1].low+'</span><span>'+weather.forecast[1].text+'</span>';
                html += '</div>';
                html += '<div class="weather-list after-tomorrow">';
                html += '<span class="weather-list-icon wi-'+weather.forecast[2].code+'"></span><span>'+weather.forecast[2].high+'/'+weather.forecast[2].low+'</span><span>'+weather.forecast[2].text+'</span>';
                html += '</div></div>';
                $("#weather-widget").html(html);
            },
            error: function(error) {
                $("#weather-widget").html('<p>'+error+'</p>');
            }
        });
    }

    /*
     * Todo Add new item
     */
    if ($('#todo-lists')[0]) {
        //Add Todo Item
        $('body').on('click', '#add-tl-item .add-new-item', function(){
            $(this).parent().addClass('toggled');
        });

            //Dismiss
            $('body').on('click', '.add-tl-actions > a', function(e){
                e.preventDefault();
                var x = $(this).closest('#add-tl-item');
                var y = $(this).data('tl-action');

                if (y == "dismiss") {
                    x.find('textarea').val('');
                    x.removeClass('toggled');
                }

                if (y == "save") {
                    x.find('textarea').val('');
                    x.removeClass('toggled');
                }
        });
    }

    /*
     * Auto Hight Textarea
     */
    if ($('.auto-size')[0]) {
       autosize($('.auto-size'));
    }

    /*
    * Profile Menu
    */
    $('body').on('click', '.profile-menu > a', function(e){
        e.preventDefault();
        $(this).parent().toggleClass('toggled');
        $(this).next().slideToggle(200);
    });

    /*
     * Text Feild
     */

    //Add blue animated border and remove with condition when focus and blur
    if($('.fg-line')[0]) {
        $('body').on('focus', '.fg-line .form-control', function(){
            $(this).closest('.fg-line').addClass('fg-toggled');
        })

        $('body').on('blur', '.form-control', function(){
            var p = $(this).closest('.form-group, .input-group');
            var i = p.find('.form-control').val();

            if (p.hasClass('fg-float')) {
                if (i.length == 0) {
                    $(this).closest('.fg-line').removeClass('fg-toggled');
                }
            }
            else {
                $(this).closest('.fg-line').removeClass('fg-toggled');
            }
        });
    }

    //Add blue border for pre-valued fg-flot text feilds
    if($('.fg-float')[0]) {
        $('.fg-float .form-control').each(function(){
            var i = $(this).val();

            if (!i.length == 0) {
                $(this).closest('.fg-line').addClass('fg-toggled');
            }

        });
    }

    /*
     * Audio and Video
     */
    if($('audio, video')[0]) {
        $('video,audio').mediaelementplayer();
    }

    /*


    /*
     * Input Slider
     */
    //Basic
    if($('.input-slider')[0]) {
        $('.input-slider').each(function(){
            var isStart = $(this).data('is-start');

            $(this).noUiSlider({
                start: isStart,
                range: {
                    'min': 0,
                    'max': 100,
                }
            });
        });
    }

    //Range slider
    if($('.input-slider-range')[0]) {
    $('.input-slider-range').noUiSlider({
        start: [30, 60],
        range: {
            'min': 0,
            'max': 100
        },
        connect: true
    });
    }

    //Range slider with value
    if($('.input-slider-values')[0]) {
    $('.input-slider-values').noUiSlider({
        start: [ 45, 80 ],
        connect: true,
        direction: 'rtl',
        behaviour: 'tap-drag',
        range: {
            'min': 0,
            'max': 100
        }
    });

    $('.input-slider-values').Link('lower').to($('#value-lower'));
        $('.input-slider-values').Link('upper').to($('#value-upper'), 'html');
    }

    /*
     * Input Mask
     */
    if ($('input-mask')[0]) {
        $('.input-mask').mask();
    }

    /*
     * Color Picker
     */
    if ($('.color-picker')[0]) {
        $('.color-picker').each(function(){
            var colorOutput = $(this).closest('.cp-container').find('.cp-value');
            $(this).farbtastic(colorOutput);
        });
    }

    /*
     * HTML Editor
     */
    if ($('.html-editor')[0]) {
       $('.html-editor').summernote({
            height: 150
        });
    }

    if($('.html-editor-click')[0]) {
        //Edit
        $('body').on('click', '.hec-button', function(){
            $('.html-editor-click').summernote({
                focus: true
            });
            $('.hec-save').show();
        })

        //Save
        $('body').on('click', '.hec-save', function(){
            $('.html-editor-click').code();
            $('.html-editor-click').destroy();
            $('.hec-save').hide();
            notify('Content Saved Successfully!', 'success');
        });
    }

    //Air Mode
    if($('.html-editor-airmod')[0]) {
        $('.html-editor-airmod').summernote({
            airMode: true
        });
    }

    /*
     * Date Time Picker
     */

    //Date Time Picker
    if ($('.date-time-picker')[0]) {
       $('.date-time-picker').datetimepicker();
    }

    //Time
    if ($('.time-picker')[0]) {
        $('.time-picker').datetimepicker({
            format: 'LT'
        });
    }

    //Date
    if ($('.date-picker')[0]) {
        $('.date-picker').datetimepicker({
            format: 'DD/MM/YYYY',
            locale: "pt-BR"
        });
    }

    //Year
    if ($('.year-picker')[0]) {
        $('.year-picker').datetimepicker({
            format: 'YYYY',
            locale: "pt-BR",
            viewMode: 'years',
            maxDate: moment({ year: new Date().getFullYear() })
            
        });
    }

    /*
     * Form Wizard
     */

    if ($('.form-wizard-basic')[0]) {
        $('.form-wizard-basic').bootstrapWizard({
            tabClass: 'fw-nav',
            'nextSelector': '.next',
            'previousSelector': '.previous'
        });
    }

    /*
     * Bootstrap Growl - Notifications popups
     */
    function notify(message, type){
        $.growl({
            message: message
        },{
            type: type,
            allow_dismiss: false,
            label: 'Cancel',
            className: 'btn-xs btn-inverse',
            placement: {
                from: 'top',
                align: 'right'
            },
            delay: 2500,
            animate: {
                    enter: 'animated bounceIn',
                    exit: 'animated bounceOut'
            },
            offset: {
                x: 20,
                y: 85
            }
        });
    };

    /*
     * Waves Animation
     */
    (function(){
         Waves.attach('.btn:not(.btn-icon):not(.btn-float)');
         Waves.attach('.btn-icon, .btn-float', ['waves-circle', 'waves-float']);
        Waves.init();
    })();

    /*
     * Lightbox
     */
    // if ($('.lightbox')[0]) {
    //     $('.lightbox').lightGallery({
    //         enableTouch: true
    //     });
    // }

    /*
     * Link prevent
     */
    $('body').on('click', '.a-prevent', function(e){
        e.preventDefault();
    });

    /*
     * Collaspe Fix
     */
    if ($('.collapse')[0]) {

        //Add active class for opened items
        $('.collapse').on('show.bs.collapse', function (e) {
            $(this).closest('.panel').find('.panel-heading').addClass('active');
        });

        $('.collapse').on('hide.bs.collapse', function (e) {
            $(this).closest('.panel').find('.panel-heading').removeClass('active');
        });

        //Add active class for pre opened items
        $('.collapse.in').each(function(){
            $(this).closest('.panel').find('.panel-heading').addClass('active');
        });
    }

    /*
     * Tooltips
     */
    if ($('[data-toggle="tooltip"]')[0]) {
        $('[data-toggle="tooltip"]').tooltip();
    }

    /*
     * Popover
     */
    if ($('[data-toggle="popover"]')[0]) {
        $('[data-toggle="popover"]').popover();
    }

    /*
     * Message
     */

    //Actions
    if ($('.on-select')[0]) {
        var checkboxes = '.lv-avatar-content input:checkbox';
        var actions = $('.on-select').closest('.lv-actions');

        $('body').on('click', checkboxes, function() {
            if ($(checkboxes+':checked')[0]) {
                actions.addClass('toggled');
            }
            else {
                actions.removeClass('toggled');
            }
        });
    }

    if($('#ms-menu-trigger')[0]) {
        $('body').on('click', '#ms-menu-trigger', function(e){
            e.preventDefault();
            $(this).toggleClass('open');
            $('.ms-menu').toggleClass('toggled');
        });
    }

    /*
     * Login
     */
    if ($('.login-content')[0]) {
        //Add class to HTML. This is used to center align the logn box
        // $('html').addClass('login-content');

        $('body').on('click', '.login-navigation > li', function(){
            var z = $(this).data('block');
            var t = $(this).closest('.lc-block');

            t.removeClass('toggled');

            setTimeout(function(){
                $(z).addClass('toggled');
            });

        })
    }

    /*
     * Fullscreen Browsing
     */
    if ($('[data-action="fullscreen"]')[0]) {
    var fs = $("[data-action='fullscreen']");
    fs.on('click', function(e) {
        e.preventDefault();

        //Launch
        function launchIntoFullscreen(element) {

        if(element.requestFullscreen) {
            element.requestFullscreen();
        } else if(element.mozRequestFullScreen) {
            element.mozRequestFullScreen();
        } else if(element.webkitRequestFullscreen) {
            element.webkitRequestFullscreen();
        } else if(element.msRequestFullscreen) {
            element.msRequestFullscreen();
        }
        }

        //Exit
        function exitFullscreen() {

        if(document.exitFullscreen) {
            document.exitFullscreen();
        } else if(document.mozCancelFullScreen) {
            document.mozCancelFullScreen();
        } else if(document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        }
        }

        launchIntoFullscreen(document.documentElement);
        fs.closest('.dropdown').removeClass('open');
    });
    }

    /*
     * Clear Local Storage
     */
    if ($('[data-action="clear-localstorage"]')[0]) {
        var cls = $('[data-action="clear-localstorage"]');

        cls.on('click', function(e) {
            e.preventDefault();

            swal({
                title: "Are you sure?",
                text: "All your saved localStorage values will be removed",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, delete it!",
                closeOnConfirm: false
            }, function(){
                localStorage.clear();
                swal("Done!", "localStorage is cleared", "success");
            });
        });
    }

    /*
     * Profile Edit Toggle
     */
    if ($('[data-pmb-action]')[0]) {
        $('body').on('click', '[data-pmb-action]', function(e){
            e.preventDefault();
            var d = $(this).data('pmb-action');

            if (d === "edit") {
                $(this).closest('.pmb-block').toggleClass('toggled');
            }

            if (d === "reset") {
                $(this).closest('.pmb-block').removeClass('toggled');
            }


        });
    }

    /*
     * IE 9 Placeholder
     */
    if($('html').hasClass('ie9')) {
        $('input, textarea').placeholder({
            customClass: 'ie9-placeholder'
        });
    }


    /*
     * Listview Search
     */
    if ($('.lvh-search-trigger')[0]) {


        $('body').on('click', '.lvh-search-trigger', function(e){
            e.preventDefault();
            x = $(this).closest('.lv-header-alt').find('.lvh-search');

            x.fadeIn(300);
            x.find('.lvhs-input').focus();
        });

        //Close Search
        $('body').on('click', '.lvh-search-close', function(){
            x.fadeOut(300);
            setTimeout(function(){
                x.find('.lvhs-input').val('');
            }, 350);
        })
    }

    if($('.triggerSearch')[0]){

        $('body').on('click', '.triggerSearch', function(e){
            e.preventDefault();
            x = $('#searchForm');
            
            if(x.is(":visible")){
                x.fadeOut(300);
            } else {
                x.fadeIn(300);
            }
        });

        $('#executeSearch').click(function(e){
            e.preventDefault();
            url = $('#searchForm').attr('action');
            window.location.href = x;            
        });
    }


    /*
     * Print
     */
    if ($('[data-action="print"]')[0]) {
        $('body').on('click', '[data-action="print"]', function(e){
            e.preventDefault();

            window.print();
        })
    }

    /*
     * Typeahead Auto Complete
     */
     if($('.typeahead')[0]) {

          var statesArray = ['Alabama', 'Alaska', 'Arizona', 'Arkansas', 'California',
            'Colorado', 'Connecticut', 'Delaware', 'Florida', 'Georgia', 'Hawaii',
            'Idaho', 'Illinois', 'Indiana', 'Iowa', 'Kansas', 'Kentucky', 'Louisiana',
            'Maine', 'Maryland', 'Massachusetts', 'Michigan', 'Minnesota',
            'Mississippi', 'Missouri', 'Montana', 'Nebraska', 'Nevada', 'New Hampshire',
            'New Jersey', 'New Mexico', 'New York', 'North Carolina', 'North Dakota',
            'Ohio', 'Oklahoma', 'Oregon', 'Pennsylvania', 'Rhode Island',
            'South Carolina', 'South Dakota', 'Tennessee', 'Texas', 'Utah', 'Vermont',
            'Virginia', 'Washington', 'West Virginia', 'Wisconsin', 'Wyoming'
          ];
        var states = new Bloodhound({
            datumTokenizer: Bloodhound.tokenizers.whitespace,
            queryTokenizer: Bloodhound.tokenizers.whitespace,
            local: statesArray
        });

        $('.typeahead').typeahead({
            hint: true,
            highlight: true,
            minLength: 1
        },
        {
          name: 'states',
          source: states
        });
    }


    /*
     * Wall
     */
    if ($('.wcc-toggle')[0]) {
        var z = '<div class="wcc-inner">' +
                    '<textarea class="wcci-text auto-size" placeholder="Write Something..."></textarea>' +
                '</div>' +
                '<div class="m-t-15">' +
                    '<button class="btn btn-sm btn-primary">Post</button>' +
                    '<button class="btn btn-sm btn-link wcc-cencel">Cancel</button>' +
                '</div>'


        $('body').on('click', '.wcc-toggle', function() {
            $(this).parent().html(z);
            autosize($('.auto-size')); //Reload Auto size textarea
        });

        //Cancel
        $('body').on('click', '.wcc-cencel', function(e) {
            e.preventDefault();

            $(this).closest('.wc-comment').find('.wcc-inner').addClass('wcc-toggle').html('Write Something...')
        });

    }

    /*
     * Skin Change
     */
    $('body').on('click', '[data-skin]', function() {
        var currentSkin = $('[data-current-skin]').data('current-skin');
        var skin = $(this).data('skin');

        $('[data-current-skin]').attr('data-current-skin', skin)

    });

});

$(document).ready(function(){

	if($('.error-login').length){
		setTimeout(function(){
			$('.error-login').addClass('zoomOutDown');
			setTimeout(function(){
				$('.error-login').remove();
			},1000);
		},3000);
	}

});
$(document).ready(function(){
  if ($('.tinymce').length) {

    tinymce.init({
      selector: '.tinymce',
      height: 500,
      theme: 'modern',
      language: 'pt_BR',
      plugins: [
        'advlist autolink lists link  image charmap print preview hr anchor pagebreak',
        'searchreplace wordcount visualblocks visualchars code fullscreen',
        'insertdatetime media nonbreaking save table contextmenu directionality',
        'template paste textcolor colorpicker textpattern imagetools codesample toc jbimages'
      ],
      toolbar1: 'undo redo | insert | styleselect | fontsizeselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | unlink link image jbimages',
      toolbar2: 'print preview media | forecolor backcolor | codesample | fontsizeselect',
      content_css: [
        '../../../assets/js/admin/tinymce/content.css'
      ],
      browser_spellcheck : true,
      relative_urls: false,
      fontsize_formats: '8px 10px 12px 14px 15px 18px 24px 36px',
      extended_valid_elements : 'iframe[src|frameborder|style|scrolling|class|width|height|name|align]'
    });
  }
});

jQuery(document).ready(function($) {

	var email    = null;
	var pass     = null;
	var name     = null;
	var bornDate = null;
	var sex      = null;

	$.validator.addMethod('dateBR', 
		function( value, element ) {
            return this.optional(element) || /^(?:(?:31(\/|-|\.)(?:0?[13578]|1[02]))\1|(?:(?:29|30)(\/|-|\.)(?:0?[1,3-9]|1[0-2])\2))(?:(?:1[6-9]|[2-9]\d)?\d{2})$|^(?:29(\/|-|\.)0?2\3(?:(?:(?:1[6-9]|[2-9]\d)?(?:0[48]|[2468][048]|[13579][26])|(?:(?:16|[2468][048]|[3579][26])00))))$|^(?:0?[1-9]|1\d|2[0-8])(\/|-|\.)(?:(?:0?[1-9])|(?:1[0-2]))\4(?:(?:1[6-9]|[2-9]\d)?\d{2})$/.test(value);
        },
		'Data inválida'
	);

	$('#firstForm').submit(function(e){
		e.preventDefault();
		$('#checkUser').attr('disable', true);

	}).validate({
		submitHandler: function(form){
			
			$('#card-loader').show();

			var action = $(form).attr('action');

			var data = $(form).serialize();

			$.ajax({
				url: action,
				type: 'POST',
				dataType: 'json',
				data: data,
			})
			.done(function(result) {
				if(result.status){

					if(typeof result.data.etapa !== 'undefined'){
						$('#firstForm').fadeOut('fast', function() {
							
							email    = $('#email').val();
							password = $('#password').val();
							$('#alertShow').hide();$('#alertMessageError').hide();

							$('#secondForm').fadeIn('fast');
						});
					} else {
						$('#messageSuccess').text("Login efetuado com sucesso! Redirecionando...");
						$('#alertShow').show();$('#alertMessageSuccess').show();

						window.location.reload();
					}

				} else {
					$('#messageError').text(result.message);
					$('#alertShow').show();$('#alertMessageError').show();
				}
				
			})
			.fail(function() {
				console.log("error");
			})
			.always(function() {
				$('#card-loader').hide();
				$('#checkUser').attr('disable', false);
			});

			return false;
		},
		rules:{
			password:{
				required:true
			},
			email:{
				email: true,
				required:true
			}
		},
		messages:{
			password:{
				required:"Esse campo não pode ser vazio",
				password: "Digite sua senha"
			},
			email:{
				required:"Esse campo não pode ser vazio",
				email: "Informe um email valido.",
			}
		}	
	});


	$('#secondForm').submit(function(e){
		e.preventDefault();
		$('#register').attr('disable', true);

	}).validate({
		submitHandler: function(form){
			
			$('#card-loader').show();

			var action = $(form).attr('action');

			var data = $(form).serialize() + '&' + $('#firstForm').serialize();

			$.ajax({
				url: action,
				type: 'POST',
				dataType: 'json',
				data: data,
			})
			.done(function(result) {
				if(result.status){
					$('#messageSuccess').text(result.message);
					$('#alertShow').show();$('#alertMessageSuccess').show();
					window.location.reload();
				} else {
					$('#messageError').text(result.message);
					$('#alertShow').show();$('#alertMessageError').show();

				}
				
			}).fail(function(){
				$('#messageError').text("Ocorreu um erro desconhecido ao efetuar seu cadastro, tente novamente mais tarde.");
				$('#alertShow').show();$('#alertMessageError').show();

			})
			.always(function() {
				$('#card-loader').hide();
				$('#register').attr('disable', false);
			});

			return false;
		},		
		rules:{
			name:{
				required:true
			},
			bornDate:{
				required:true,
				dateBR: true
			}
		},
		messages:{
			name:{
				required:"Esse campo não pode ser vazio",
				minlength: "Preencha ao menos 10 letras"
			},
			bornDate:{
				required:"Esse campo não pode ser vazio",
				minlength: "Preencha uma data de nascimento válida",
				dateBR: "Data de nascimento inválida."
			}			
		}	
	});

	$('#addAsProfessor').click(function(event){
		if($('#secondForm').validate().element('#name') &&
		   $('#secondForm').validate().element('#bornDate')){
			
			name     = $('#name').val();
			bornDate = $('#bornDate').val();
			sex      = $('#sex').val();

			$('#secondForm').fadeOut('fast', function() {
				$('#thirdyForm').fadeIn('fast');
			});
		}
	});

	$('input[name="tipoPessoa"]').change(function(){
		if(this.value === '1'){
			$('.fisicaFields').show();
			$('.juridicaFields').hide();
		} else {
			$('.fisicaFields').hide();
			$('.juridicaFields').show();
		}
	});

	$('#backNormalUser').click(function(){
		$('#thirdyForm').fadeOut('fast', function() {
			$('#secondForm').fadeIn('fast');
		});
	});

	$('#thirdyForm').submit(function(e){
		e.preventDefault();
		$('#registerAsSupplier').attr('disable', true);

	}).validate({
		submitHandler: function(form){
			
			$('#card-loader').show();

			var action = $(form).attr('action');

			var data = $(form).serialize() + '&' + $('#secondForm').serialize() + '&' + $('#firstForm').serialize();

			$.ajax({
				url: action,
				type: 'POST',
				dataType: 'json',
				data: data,
			})
			.done(function(result) {
				if(result.status){
					$('#messageSuccess').text(result.message);
					$('#alertShow').show();$('#alertMessageSuccess').show();
				} else {
					$('#messageError').text(result.message);
					$('#alertShow').show();$('#alertMessageError').show();
				}
				
			})
			.always(function() {
				$('#card-loader').hide();
				$('#registerAsSupplier').attr('disable', false);
			});

			return false;
		},
		ignore: ':not(:visible)',
		rules:{
			cref:{
				required: true,
				number: true
			},
			cpf:{
				required: true,
				cpf: true
			},
			razaoSocial:{
				required: true
			},
			cnpj:{
				required: true,
				cnpj: true
			}
		},
		messages:{
			cref:{
				required:"Para pessoas físicas esse campo deve ser informado",
				number: 'Informe um número válido',
				minlength: 'Informe ao menos 4 números'
			},
			cpf:{
				required:"Para pessoas físicas esse campo deve ser informado",
				cpf: 'CPF Inválido',
				minlength: 'Informe um cpf válido'
			},
			razaoSocial:{
				required:"Para pessoas jurídica esse campo deve ser informado",
				minlength: "Preencha ao menos 10 letras"
			},
			cnpj:{
				required:"Para pessoas jurídica esse campo deve ser informado",
				minlength: "Preencha correntamente seu cnpj"
			}		
		}
	});



	$.validator.addMethod('cpf',function(value,element,param) {
       $return = true;

       // this is mostly not needed
       var invalidos = [
            '111.111.111-11',
            '222.222.222-22',
            '333.333.333-33',
            '444.444.444-44',
            '555.555.555-55',
            '666.666.666-66',
            '777.777.777-77',
            '888.888.888-88',
            '999.999.999-99',
            '000.000.000-00'
        ];
        for(i=0;i<invalidos.length;i++) {
            if( invalidos[i] == value) {
                $return = false;
            }
        }

        value = value.replace("-","");
        value = value.replace(/\./g,"");

        //validando primeiro digito
        add = 0;
        for ( i=0; i < 9; i++ ) {
            add += parseInt(value.charAt(i), 10) * (10-i);
        }
        rev = 11 - ( add % 11 );
        if( rev == 10 || rev == 11) {
            rev = 0;
        }
        if( rev != parseInt(value.charAt(9), 10) ) {
            $return = false;
        }

        //validando segundo digito
        add = 0;
        for ( i=0; i < 10; i++ ) {
            add += parseInt(value.charAt(i), 10) * (11-i);
        }
        rev = 11 - ( add % 11 );
        if( rev == 10 || rev == 11) {
            rev = 0;
        }
        if( rev != parseInt(value.charAt(10), 10) ) {
            $return = false;
        }

        return $return;
    }, 'CPF inválido.');


	$.validator.addMethod("cnpj", function(cnpj, element) {

		var numeros, digitos, soma, resultado, pos, tamanho,
			digitos_iguais = true;

		cnpj = cnpj.replace(/[^\d]/g,'');

		if (cnpj.length < 14 && cnpj.length > 15)
			return false;

		for (var i = 0; i < cnpj.length - 1; i++)
			if (cnpj.charAt(i) != cnpj.charAt(i + 1)) {
				digitos_iguais = false;
				break;
			}

		if (!digitos_iguais) {
			tamanho = cnpj.length - 2
			numeros = cnpj.substring(0,tamanho);
			digitos = cnpj.substring(tamanho);
			soma = 0;
			pos = tamanho - 7;

			for (i = tamanho; i >= 1; i--) {
				soma += numeros.charAt(tamanho - i) * pos--;
				if (pos < 2)
					pos = 9;
			}

			resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;

			if (resultado != digitos.charAt(0))
				return false;

			tamanho = tamanho + 1;
			numeros = cnpj.substring(0,tamanho);
			soma = 0;
			pos = tamanho - 7;

			for (i = tamanho; i >= 1; i--) {
				soma += numeros.charAt(tamanho - i) * pos--;
				if (pos < 2)
					pos = 9;
			}

			resultado = soma % 11 < 2 ? 0 : 11 - soma % 11;

			if (resultado != digitos.charAt(1))
				return false;

			return true;
		}

		return false;
	}, "Informe um CNPJ válido.");
});
