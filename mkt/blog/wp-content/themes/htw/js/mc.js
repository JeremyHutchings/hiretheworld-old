$(document).ready(function(){

	$('#newsletter-form').validate({
		errorPlacement: function(error, element) {
			error.insertAfter('.submit-wrapper');
		}
	});

	$('input#subscribe').live('click', function(ev){
		ev.preventDefault();
		$('#newsletter-form').submit();
	});
});