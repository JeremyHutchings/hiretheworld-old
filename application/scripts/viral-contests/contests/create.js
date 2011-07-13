function custom_format(val){
	if (String(val).length === 1)
		return '0'+val;
	else
		return val;
}

function custom_convert(val){
	var minute = Math.floor(val/60),
			sec = val % 60;
	return custom_format(minute)+":"+custom_format(sec);
}

$(function(){

  $('.save').click(function(ev){
    ev.preventDefault();
  });

  $('.confirm').click(function(ev){
    ev.preventDefault();
  });
  
	$('#video-length-slider').slider({
		value: 30,
		min: 30,
		max: 600,
		step: 30,
		slide: function(event, ui){
			$('.digital').html(custom_convert(ui.value));
		}
	});
	
});