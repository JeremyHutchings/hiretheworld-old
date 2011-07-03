$('input[type="text"]','div.prize').live('keyup',function(ev)
{
  var prize = 0;
  $('input[type="text"]','div.prize').each(function(index,element)
  {
    if($(element).val() != '')
    {
      prize = prize+parseFloat($(element).val());
    }
  });
  if( prize != '' )
  {
    prize = parseFloat(prize);
    var admin_fee = parseFloat($('#admin-fee').val());
    var admin_percent = parseFloat($('#admin-percent').val());
    if( prize * admin_percent > admin_fee )
    {
      $('#admin_fee').html('$'+(admin_percent*prize).toFixed(2));
      admin_fee = prize * admin_percent;
    }
    else
    {
      $('#admin_fee').html('$35.00');
    }
    var total = admin_fee + prize;
    
    $('#total').text('$'+total.toFixed(2));
  }
  else
  {
    $('#total').text('$0');
  }
  var minimum = parseInt($('input[name="minimum_prize"]').val());
  var high = parseFloat(minimum * 6);
  var progress = (prize / high) * 100;
  var current_amount = parseFloat($('input[type="text"]','div.prize').val());
  if( progress > 100 )
    progress = 100;
  else if( current_amount < minimum || isNaN( current_amount ) )
    progress = 0;
  $('.guage:first').progressBar(progress,{textFormat:'text'});
});
