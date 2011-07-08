$(function()
{
  var reload = false;
  $('form#end-form').clearForm();
  $('form#end-form').validate(
  {
    onkeyup: false,
    rules:
    {
      'password':
      {
        remote: $('#base_url').val()+'freelance/validate/password/' 
      }
    },
    messages:
    {
      'password': 
      {
        remote: 'Invalid password'  
      }
    },
    submitHandler: function(form)
    {
        $('#end-box').dialog('close');
        $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
        $('input[name="amount"]','form#end-form').val()
        $(form).ajaxSubmit( 
        {
          success: function(data)
          {
            if( data )
            {
              location.href = data;
            }
            else
              alert('An error has occured. If this problem continues to happen please contact us via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 )');
          }
        }); 
    }
  });
  $('form#message-form').validate(
  {
    submitHandler: function(form)
    {
      $('#message-box').dialog('close');
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      $(form).ajaxSubmit(
      {
        success: function(data)
        {
          if( data == true )
          {
            $.modal.close();
            $('#dialog-message').text('Your message was sent. It is stored in your inbox');
            $('#dialog-message').dialog('open');
            $('form#message-form').clearForm(); 
          }
          else
            alert('An error has occured. If this problem continues to happen please contact us via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 )');
        }
      });
    }
  });
  $('form#pay-form').validate(
  {
    rules:
    {
      password:
      {
        remote: $('#base_url').val()+'freelance/validate/password/' 
      }
    },
    messages:
    {
      password:
      {
        remote: 'Invalid password'  
      }
    },
    submitHandler: function(form)
    {
      $('#pay-box').dialog('close');
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      $(form).ajaxSubmit(
      {
        dataType: 'json',
        success: function(data)
        {
          if( data == true )
          {
            reload = true;
            var amount = $('input[name="amount"]','form#pay-form').val();
            var receiver = $('input[name="receiver"]','form#pay-form').val();
            $.modal.close();
            $('#dialog-message').text('You have transfered $'+amount+' to '+receiver);
            $('#dialog-message').dialog('open'); 
            $('form#pay-form').clearForm(); 
          }
          else
            alert('An error has occured. If this problem continues to happen please contact us via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 )');
        }
      });
    }
  });
  $('form#refund-form').validate(
  {
    rules:
    {
      password:
      {
        remote: $('#base_url').val()+'freelance/validate/password/' 
      }
    },
    messages:
    {
      password:
      {
        remote: 'Invalid password'  
      }
    },
    submitHandler: function(form)
    {
      $('#refund-box').dialog('close');
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      $(form).ajaxSubmit(
      {
        success: function(data)
        {
          if( data == true )
          {
            reload = true;
            var amount = $('input[name="amount"]','form#refund-form').val();
            var receiver = $('input[name="receiver"]','form#refund-form').val();
            $.modal.close();
            $('#dialog-message').text('You have transfered $'+amount+' to '+receiver);
            $('#dialog-message').dialog('open'); 
            $('form#refund-form').clearForm(); 
          }
          else
            alert('An error has occured. If this problem continues to happen please contact us via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 )');
        }
      });
    }
  });
  $('form#bill-form').validate(
  {
    submitHandler: function(form)
    {
      $('#bill-box').dialog('close');
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      $(form).ajaxSubmit(
      {
        success: function(data)
        {
          if( data == true )
          {
            reload = true;
            var hours = $('input[name="amount"]','form#bill-form').val();
            $.modal.close();
            $('#dialog-message').text('You have billed '+hours+' hours to this assignments');
            $('#dialog-message').dialog('open'); 
            $('form#bill-form').clearForm(); 
          }
          else
            alert('An error has occured. If this problem continues to happen please contact us via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 )');
        }
      });
    }
  });
  $('form#rate-form').validate(
  {
    submitHandler: function(form)
    {
      $('#rate-box').dialog('close');
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      form.submit();
    }
  });
  $('input.rating').rating({required:true});
  $('#end-box').dialog(
  {
    autoOpen: false,
    height: 600,
    width: 760,
    modal: true,
    draggable: true,
    hide: 'slide',
    buttons:
    {
      'Confirm': function()
      {
        $('form#end-form').submit();
      }
    }
  });
  $('#rate-box').dialog(
  {
    autoOpen: false,
    height: 600,
    width: 760,
    modal: true,
    draggable: true,
    hide: 'slide',
    buttons:
    {
      'Confirm': function()
      {
        $('form#rate-form').submit();
      }
    }
  });
  $('#message-box').dialog(
  {
    autoOpen: false,
    height: 500,
    width:420,
    modal: true,
    draggable: true,
    hide: 'slide',
    buttons: 
    {
      'Send': function()
      {
        $('form#message-form').submit();
      }
    }
  });
  $('#bill-box').dialog(
  {
    autoOpen: false,
    height: 60,
    width:400,
    modal: true,
    draggable: true,
    hide: 'slide',
    buttons: 
    {
      'Submit': function()
      {
        $('form#bill-form').submit();
      }
    }
  });
  $('#pay-box').dialog(
  {
    autoOpen: false,
    height: 200,
    width:400,
    modal: true,
    draggable: true,
    hide: 'slide',
    buttons: 
    {
      'Submit': function()
      {
        $('form#pay-form').submit();
      }
    }
  });
  $('#refund-box').dialog(
  {
    autoOpen: false,
    height: 200,
    width:400,
    modal: true,
    draggable: true,
    hide: 'slide',
    buttons: 
    {
      'Submit': function()
      {
        $('form#refund-form').submit();
      }
    }
  });
  $('#dialog-message').dialog(
  {
    title: 'Success',
    autoOpen: false,
    height: 50,
    width: 360,
    modal: true,
    draggable: true,
    buttons:
    {
      'Ok': function()
      {
        $('#dialog-message').dialog('close');
      }
    }, 
    close: function(ev,ui)
    {
      if( reload )
        location.reload(); 
    }
  });
  $('a.message').click(function(ev)
  {
    ev.preventDefault();
    var receiver_id = $(this).nextAll('input[name="candidate_id"]').val();
    var receiver_name = $(this).nextAll('input[name="candidate_name"]').val(); 
    $('input[name="receiver_id"]').val(receiver_id);
    $('input[name="interview"]').val('');
    $('#message-box').dialog('option','title','Send a message to '+receiver_name);
    $('#message-box').dialog('open');
  });
  $('a.end').click(function(ev)
  {
    ev.preventDefault();
    var assignment = $(this).nextAll('input[name="assignment"]').val();
    var id = $(this).nextAll('input[name="id"]').val();
    var provider = $(this).nextAll('input[name="provider"]').val();
    var payment = $(this).nextAll('input[name="payment"]').val();
    var start_date = $(this).nextAll('input[name="start_date"]').val();
    $('#assignment','form#end-form').text(assignment);
    $('#provider','form#end-form').text(provider);
    $('input[name="payment"]','form#end-form').val(payment);
    $('#start_date','form#end-form').text(start_date);
    $('input[name="id"]','form#end-form').val(id);
    $('#end-box').dialog('option','title','End '+provider+'\'s Assignment');
    $('#end-box').dialog('open');
  });
  $('a.bill').click(function(ev)
  {
    ev.preventDefault();
    var assignment = $(this).nextAll('input[name="assignment"]').val();
    var id = $(this).nextAll('input[name="id"]').val();
    $('input[name="assignment_id"]','form#bill-form').val(id);
    $('#bill-box').dialog('option','title','Bill hours to '+assignment);
    $('#bill-box').dialog('open');
  });
  $('a.pay').click(function(ev)
  {
    ev.preventDefault();
    var source_id = $(this).nextAll('input[name="source_id"]').val();
    var receiver = $(this).nextAll('input[name="receiver"]').val();
    $('input[name="source_id"]','form#pay-form').val(source_id);
    $('input[name="receiver"]','form#pay-form').val(receiver);
    $('#pay-box').dialog('option','title','Pay '+receiver);
    $('#pay-box').dialog('open');
  });
  $('a.refund').click(function(ev)
  {
    ev.preventDefault();
    var source_id = $(this).nextAll('input[name="source_id"]').val();
    var receiver = $(this).nextAll('input[name="receiver"]').val();
    var refund_limit = $(this).nextAll('input[name="refund_limit"]').val();
    $('input[name="amount"]','form#refund-form').rules('remove','max');
    $('input[name="amount"]','form#refund-form').rules('add',{max: refund_limit});
    $('input[name="source_id"]','form#refund-form').val(source_id);
    $('input[name="receiver"]','form#refund-form').val(receiver);
    $('#refund-box').dialog('option','title','Refund money to '+receiver);
    $('#refund-box').dialog('open');
  });
  $('a.rate').click(function(ev)
  {
    ev.preventDefault();
    var assignment_id = $(this).nextAll('input[name="assignment_id"]').val();
    var receiver = $(this).nextAll('input[name="client"]').val();
    $('input[name="id"]','form#rate-form').val(assignment_id);
    $('#rate-box').dialog('option','title','Provide Rating for '+receiver);
    $('#rate-box').dialog('open');
  })
});
