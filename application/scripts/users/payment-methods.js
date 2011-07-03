$(function(){
  var tries_input;
  $('input.help').tooltip({position:"center right", offset: [0,10]});
  $('a#saveButton').click(function(ev){
    ev.preventDefault();
    $('form#payment-form').validate();
    $('form#payment-form').submit();
  });
  $('a#verifyButton').click(function(ev){
    ev.preventDefault();
    $('form#verify-form').validate();

    // proceed only if valid
    if ($('form#verify-form').valid())
    {
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      $('form#verify-form').ajaxSubmit({
        success: function(data)
        {
          if( data == true )
          {
            window.location.reload();
          }
          else
          {
            $.modal.close();

            $('form#verify-form input[name=verification_amount]').val('');
            tries_link.val( tries_link.val() - 1 );
            $('#verification-error').show();
            tries_link.prevAll('a.verify').click();
          }
        }
      });
    }
  });
  $('a.btn-add').click(function(ev){
    $("#mainDiv").width($("#mainDiv").width()+4);
    $('#viewHeader').addClass('hide');
    $('#addNewDiv').removeClass('hide');
  });
  $('form#payment-form').validate({
    rules:
    {
      cardOwner:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      },
      cardNumber:
      {
        required: function(element)
        {
          return $(element).is(':visible');
        }
      }
    }
  });
  $('form#verify-form').validate({
    rules:
    {
      password:
      {
        remote: $('#base_url').val()+'validate/password'
      }
    },
    messages:
    {
      password:
      {
        remote: 'Invalid password'
      }
    }
  });
  $('select[name="countryCode"]').change(function(ev){
    var url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $('#province').hide();
    $('select[name="provinceCode"]').html('<option value="">Select One ...');
    $.getJSON(url,function(data)
    {
      if( data.length > 0 )
      {
        for( var i = 0; i < data.length; i++ )
          $('select[name="provinceCode"]').append('<option value="'+data[i].code+'">'+data[i].name+'</option>');
        $('#province').show();
      }
      else
        $('select[name="provinceCode"]').html('<option value="--">Select One ...');
    });
  });
  $('a.verify').click(function(ev)
  {
    ev.preventDefault();
    var id = $(this).nextAll('input[type="hidden"][name="id"]').val();
    tries_link = $(this).nextAll('input[type="hidden"][name="tries"]');
    var tries = tries_link.val();
    $('input[type="hidden"][name="id"]','form#verify-form').val(id);
    $('div#tries').html('<strong>You have '+tries+' tries left to validate.</strong>');
    if( parseInt(tries) <= 0 )
    {
      $('form#verify-form').find('input').attr('disabled','disabled');
      $('form#verify-form>div:last').hide();
    }

    if ($('#verifyDiv').hasClass('hide'))
    {
      $("#mainDiv").width($("#mainDiv").width()+3);
      $('#viewHeader').addClass('hide');
      $('#verifyDiv').removeClass('hide');
    }
  });
  $('a.delete').click(function(ev){
    if( !confirmDelete() )
       ev.preventDefault();
  });
  $('select[name="countryCode"]').change();
  $('a.start_verification').click(function(ev){
    if (!confirm("To verify your payment method, your credit card is charged a temporary deposit of a unique amount that ranges from $9-$10 USD.  Depending on your bank, the transaction process may take up to 7 days. Once the transaction is processed, you can then access the amount charged within your bank's credit card transaction history. The amount charged will serve as credit for your account.") )
      ev.preventDefault();
  });
});
