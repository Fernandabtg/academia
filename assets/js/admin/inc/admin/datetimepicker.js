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