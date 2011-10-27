$(function()
{
  $('select[name="type"]').change(function(ev)
  {
    var drop_down = $('select[name="method_id"]').html('<option value="">Select One ...</option>');
    var url = $('#base_url').val()+'ajax/recipients/'+$(this).val()+'/';
    $.getJSON(url,function(data,status)
    {
      if( data != false )
      {
        for( var i = 0; i < data.length; i++ )
          drop_down.append('<option value="'+data[i].id+'">'+data[i].credentials+'</option>'); 
      }
    });

    url = $('#base_url').val()+'ajax/withdrawalFee/'+$(this).val()+'/';
    $('div#fee').text('--');
    $('input[name="fee"][type="hidden"]').val(0);
    $.get(url,function(data,status)
    {
      if( data != false && data > 0 )
      {
        var amount = parseFloat(data);
        var total_balance = parseFloat( $('input[name="total_balance"]').val() );
        $('div#fee').text('$'+amount.toFixed(2));
        $('input[name="sub_amount"]').val( (total_balance - amount).toFixed(2) ).rules('add',{max:(total_balance - amount).toFixed(2)});
        $('input[name="fee"][type="hidden"]').val(amount);
        $('input[name="sub_amount"]').change();
      }
    }); 
  });
  $('input[name="sub_amount"]').change(function(ev)
  {
    var amount = $('input[name="sub_amount"]').val();
    var fee = $('input[name="fee"][type="hidden"]').val();
    var total = parseFloat(amount) + parseFloat(fee);
    if( isNaN(total) )
      total = 0;
    $('input[name="amount"][type="hidden"]').val(total);
    $('div#total').text('$'+total.toFixed(2));
  });
  $('a.date').click(function(ev)
  {
    ev.preventDefault();
    $('form#date-form').submit();
  });

  $('a#withdraw-link').click(function(ev)
  {
    ev.preventDefault();
    if( $('select[name="type"] option').length > 1 ){
      $('div#withdrawal-box').show('fast');
      $('a#withdraw-link').hide();
    }
    else
    {
      $.fallr('show', {
        content: 'Please add a withdraw method before withdrawal',
        position: 'center',
        icon: 'warning'
      });
    }
  });
  $('a.cancel-withdrawal').click(function(ev)
  {
    ev.preventDefault();
    $('div#withdrawal-box').hide('fast'); 
    $('a#withdraw-link').show('fast');
  })
  $('a.confirm-withdrawal').click(function(ev)
  {
    ev.preventDefault();
    $('form#withdraw-form').submit(); 
  }) 
})
