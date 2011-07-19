Date.prototype.add = function(days){
  this.setTime(this.getTime()+days*86400000);
};

function width(n)
{
  return parseFloat(n*100)+'%';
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

function custom_format(val){
	if (String(val).length === 1) {
		return '0'+val;
  }
	else {
		return val;
  }
}

function updateTimeline(dateText)
{
  var date = new Date(dateText);
  $('td', 'tr.start-dates').each(function(){
    $(this).text(month[date.getMonth()]+' '+date.getDate());
    date.add($('input[name="'+$(this).attr('class')+'"]').val());
  });
}

function custom_convert(val){
	var minute = Math.floor(val/60),
			sec = val % 60;
	return custom_format(minute)+":"+custom_format(sec);
}

function addit_prize(count)
{
  var html = '<div class="span-3 append-bottom">Prize '+(count)+' (optional)</div>';
  html += '<div class="span-3 append-bottom last"><input type="text" name="prize[]" class="span-3 last"></div>';
  return html;
}


$(function(){
  
  var file_count = 2;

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
    $('.files').append('<input type="file" name="file_'+file_count+'" class="span-12" /><a href="#" class="file_remover span-3 last" name="file_'+file_count+'_remover">(-) remove</a>');
    file_count++;
  });
  $('.choice_prize_adder').live('click', function(ev){
    ev.preventDefault();
    //$('.files').append('<input type="file" name="file_'+file_count+'" class="span-15">');
    //file_count++;
  });
  
  $('.early_prize_adder').live('click', function(ev){
    ev.preventDefault();
    //$('.files').append('<input type="file" name="file_'+file_count+'" class="span-15">');
    //file_count++;
  $('.file_remover').live('click', function(ev){
    ev.preventDefault();
    $('input[name="'+$(this).attr('name').substring(0,$(this).attr('name').length-8)+'"]').remove();
    $(this).remove();
  });
  
  $('input[name="start_date"]').datepicker({
    onSelect: function(dateText, inst){
      updateTimeline(dateText);
    },
    minDate: new Date(),
    showOtherMonths: true,
    changeMonth: true,
    changeYear: true,
    dateFormat: 'yy-mm-dd'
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
    var total=0;
    $('td.'+$(this).attr('name'), 'tr.lengths').text($(this).val()+' Days');
    $('input', '.period').each(function(){
      total+=parseInt($(this).val());
    });
    $('input', '.period').each(function(){
      console.log($(this).val()/total*100);
      $('td.'+$(this).attr('name')).css('width',($(this).val()/total)*100+'%');
    });
    if (total !== 0)
    {
      $('input', '.period').each(function(){
        $('td.'+$(this).attr('name')).css('width',width($(this).val()/total));
      });
    }
    if ($('input[name="start_date"]').val())
    {
      updateTimeline(new Date($('input[name="start_date"]').val()));
    }
  }).keyup();
});
