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
