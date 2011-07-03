$(function()
{
  $('form#company-form').validate(
  {
    rules:
    {
      phone_number:
      {
        required: true,
        minlength: 8
      },
      email_address:
      {
        remote: $('#base_url').val()+'validate/unique/email_address/'+$('input[name="user_id"]').val()+'/' 
      }
    },
    messages:
    {
      phone_number:
      {
        minlength: 'This is not a valid phone number' 
      },
      email_address:
      {
        remote: 'This email address is already taken' 
      }
    },
    errorPlacement: function(error, element) {
      if (element.attr("name") == 'country_code') {
        error.attr('id','country_code');
        error.insertAfter("div#phone-tooltip");
      } 
      else if (element.attr("name") == 'area_code') {
        error.attr('id','area_code');
        if ( $('#country_code.error').length > 0 ) {
          error.insertAfter("#country_code.error");
        } 
        else {
          error.insertAfter("div#phone-tooltip");
        }
      }
      else if (element.attr("name") == 'number') {
        if ( $('#area_code.error').length > 0  ) {
          error.insertAfter("#area_code.error");
        } 
        else if ( $('#country_code.error').length > 0  ) {
          error.insertAfter("#country_code.error");
        } 
        else {
          error.insertAfter("div#phone-tooltip");
        }
      }
      else {
        error.insertAfter(element);
      }
    }
  });
  $('input.phone').keyup(function(ev)
  {
    var phone = $('input[name="country_code"]').val()+'-'+$('input[name="area_code"]').val()+'-'+$('input[name="number"]').val();
    $('input[name="phone_number"]').val(phone);
  })
  $('a.btn-submit').click(function(ev)
  {
    ev.preventDefault();
    $('form#company-form').submit();
  }); 
  $('select[name="country_id"]','form#company-form').change(function(ev)
  {
    var state_div = $('div#state-div');
    var url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    $.getJSON(url,function(data)
    {
      var options = '<option value="">Select One ...</option>';
      for( var i = 0; i < data.length; i++ )
      {
        options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
      }
      if( data.length > 0 )
      {
        var select = $('<select name="state" class="required"></select>');
        select.append(options);
        state_div.html('');
        $('div#state-div').append(select);
      }
      else
      {
        var input = $('<input type="text" name="state" class="required" />');
        state_div.html('');
        $('div#state-div').append(input);
      }
    })  
  });
  $('input.help').tooltip({position:"center right", offset: [-10,10]});
});
