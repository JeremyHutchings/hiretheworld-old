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
  var html = '<div class="span-3 append-bottom">Prize '+(count)+' (optional)</div>';
  html += '<div class="span-3 append-bottom last"><input type="text" name="contest_prize_'+count+'" class="span-3 last"></div>';
  return html;
}

var month=new Array(12);
month[0]="January";
month[1]="February";
month[2]="March";
month[3]="April";
month[4]="May";
month[5]="June";
month[6]="July";
month[7]="August";
month[8]="September";
month[9]="October";
month[10]="November";
month[11]="December";

$(function(){

  var award_count=2,
      file_count=2;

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
  
  $('.more_awards').click();
  
  $('.format_adder').live('click', function(ev){
    ev.preventDefault();
    $('input[name="file_formats"]').show();
    $('.default_file_formats').remove();
    $(this).remove();
  });
  
  $('input[value="no_min_res"]').click(function(ev){
    $('input[name="min_res"]').val('');
  });
  
  $('input[name="min_res"]').click(function(ev){
    $('input[value="yes_min_res"]').click();
  });
  
  $('input[name="must_have_other_specified"]').click(function(ev){
    if ( !$('input[name="must_have_other"]').is(':checked') )
    {
      $('input[name="must_have_other"]').click();
    }
  });
  
  $('.file_adder').live('click', function(ev){
    ev.preventDefault();
    $('.files').append('<input type="file" name="file_'+file_count+'" class="span-15">');
    file_count++;
  });
  
  $('input[name="start_date"]').datepicker({
    onSelect: function(dateText, inst){
      var date = new Date(dateText),
          count = 0;
      $('td:first', 'tr.start-dates').text(month[date.getMonth()]+' '+date.getDate());
      
      $('td', 'tr.start-dates').each(function(){
        $(this).text(month[date.getMonth()]+' '+date.getDate());
        console.log($('input[name="'+$(this).attr('class')+'"]').val());
      });
    },
    minDate: new Date(),
    showOtherMonths: true,
    changeMonth: true,
    changeYear: true,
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

  $('input', '.period').keyup(function(){
    $('td.'+$(this).attr('name'), 'tr.lengths').text($(this).val()+' Days');
  }).keyup();
});