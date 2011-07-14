function custom_format(val){
	if (String(val).length === 1) {
		return '0'+val;
  }
	else {
		return val;
  }
}

function custom_convert(val){
	var minute = Math.floor(val/60),
			sec = val % 60;
	return custom_format(minute)+":"+custom_format(sec);
}

function addit_prize(count)
{
  var html = '<div class="span-3 append-bottom">Prize '+(count+1)+' (optional)</div>';
  html += '<div class="span-3 append-bottom last"><input type="text" name="addit_prize_'+count+'" class="span-3 last"></div>';
  return html;
}

$(function(){

  var award_count=2,
      file_count=1;

  $('.save').click(function(ev){
    ev.preventDefault();
		$('#vt').submit();
  });

  $('.confirm').click(function(ev){
    ev.preventDefault();
  });
  
  $('.more_awards').live('click', function(ev){
    ev.preventDefault();
    $('.prizes').append(addit_prize(award_count));
    award_count++;
  });
  
  $('.format_adder').live('click', function(ev){
    ev.preventDefault();
    $('.file_formats').html('<input type="text" name="video_formats" value=".MPEG4, .MOV, .AVI" class="span-6 last">');
    $(this).unbind().css('visibility','hidden');
  });
  
  $('.file_adder').live('click', function(ev){
    ev.preventDefault();
    $('.files').append('<input type="file" name="addit_contest_file_'+file_count+'" class="span-15">');
    file_count++;
  });
  
	$('#video-length-slider').slider({
		value: 30,
		min: 30,
		max: 600,
		step: 30,
		slide: function(event, ui){
      $('input[name="video_length"]').val(ui.value);
			$('.digital').html(custom_convert(ui.value));
		}
	});
	
  /*$('span, img', '.section').live('click', function(ev){
    ev.preventDefault();
    $('input[type="radio"]', $(this).closest('div')).click();
  });*/
  
});