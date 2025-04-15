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