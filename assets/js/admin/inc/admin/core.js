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