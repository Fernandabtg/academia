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