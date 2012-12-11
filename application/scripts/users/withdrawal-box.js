$(function()
{
  $('select[name="type"]').change(function(ev)
  {
    if( $(this).val() == 'Unknown' )
    {
      $('select[name="method_id"]').after('<input type="text" name="note" />').remove();
      $('#fee').html('<input type="text" name="fee" />');
      $('input[name="fee"]', '#fee').change( function(ev) {
        var total_balance = parseFloat( $('input[name="total_balance"]').val() );
        var fee = parseFloat( $(this).val() );
        var current_sub_amount = parseFloat( $('input[name="sub_amount"]').val() );
        $('input[name="fee"][type="hidden"]').val( $(this).val() );
        $('input[name="sub_amount"]').val( (current_sub_amount - fee).toFixed(2) ).rules('add',{max:(total_balance - fee).toFixed(2)});
        $('input[name="sub_amount"]').change();
      });

    }
    else
    {
      if ($('option:selected', this).text().match(/^PayPal/))
      {
        $('#withdrawal-held-warning').show();
      }
      else
      {
        $('#withdrawal-held-warning').hide();
      }

      var drop_down = $('select[name="method_id"]').html('<option value="">Select One ...</option>');
      var url = $('#base_url').val()+'ajax/recipients/'+$(this).val()+'/';
      $.getJSON(url,function(data,status)
      {
        if( data !== false )
        {
          for( var i = 0; i < data.length; i++ )
            drop_down.append('<option value="'+data[i].id+'">'+data[i].credentials+'</option>');
        }
      });

      $('div#fee').text('--');
      notsuck($('input[name="sub_amount"]'));
    }
  });

  $('select[name="method_id"]').live('change', function(ev) {
    url = $('#base_url').val()+'ajax/withdrawalFee/'+$(this).val()+'/';
    $('div#fee').text('--');
    $('input[name="fee"][type="hidden"]').val(0);
    $.get(url,function(data,status)
    {
      if( data !== false && data > 0 )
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
    if( isNaN(total) || total < 0 )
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
  });
  $('a.confirm-withdrawal').click(function(ev)
  {
    ev.preventDefault();
    var fee = parseFloat( $('input[name="fee"][type="hidden"]').val() );
    if( isNaN( fee ) )
      $('input[name="fee"]').val(0);
    $('input[name="sub_amount"]').change();
    setTimeout( function(){ $('form#withdraw-form').submit(); }, 250 );
  });
});
