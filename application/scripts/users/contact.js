$(function()
{
  $('#email .action').click(function(ev){
    ev.preventDefault();
    $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
    $.post($('#email').attr('action'), {email: $('input[name="email"]').val(), password: $('input[name="password"]').val()}, function(data){
      if ( data.response === true ) {
        window.location.href = data.redirect;
      } else {
        alert('Invalid password or email.');
      }
      $.modal.close();
    }, 'json');
  });
  $('form#contact-form').validate(
  {
    rules:
    {
      first_name:
      {
        minlength: 2,
        remote: 
        {
          url: $('#base_url').val()+'validate/characters/letter/',
          data:
          {
            value : function(){ return $('input[name="first_name"]').val() }
          }
        }
      },
      last_name:
      {
        minlength: 2,
        remote: 
        {
          url: $('#base_url').val()+'validate/characters/letter/',
          data:
          {
            value : function(){ return $('input[name="last_name"]').val() }
          }
        }
      },
      phone_number:
      {
        required: true,
        minlength: 8
      },
      email_address:
      {
        remote: $('#base_url').val()+'validate/unique/email_address/'+$('input[name="email_address"]').val()+'/' 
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
      },
      first_name:
      {
        minlength: "Please type in your real name. We won't show it to anyone unless you ask us to",
        remote: 'Please use only letters'  
      },
      last_name:
      {
        minlength: "Please type in your real name. We won't show it to anyone unless you ask us to",
        remote: 'Please use only letters' 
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
  if( $('div#contact-box').length == 1 )
  {
    $('div#contact-box').dialog(
    {
      autoOpen: true,
      height: 550,
      width:970,
      modal: true,
      draggable: true,
      hide: 'slide',
      title: 'Edit Your Personal Information',
      buttons:
      {
        'Save': function()
        {
          $('form#contact-form').submit();
        }
      }
    });
  }
  $('input[name="country_code"],input[name="area_code"],input[name="number"]').change(function(ev)
  {
    var phone = $('input[name="country_code"]').val()+'-'+$('input[name="area_code"]').val()+'-'+$('input[name="number"]').val();
    $('input[name="phone_number"]').val(phone);
  })
  $('a.btn-submit').click(function(ev)
  {
    ev.preventDefault();
    $('form#contact-form').submit();
  }); 

  $('select[name="country_id"]','form#contact-form').change(function(ev)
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
        var select = $('<select name="state" class="required span-8"></select>');
        select.append(options);
        state_div.html('');
        $('div#state-div').append(select);
      }
      else
      {
        var input = $('<input type="text" name="state" class="required span-4" />');
        state_div.html('');
        $('div#state-div').append(input);
      }
    })  
  });
  
  if( $('#objective_edit_box').length > 0 )
  {
    var length_remaining = ($('#objective_edit_box').attr('maxlength') - $('#objective_edit_box').val().length);
    $('#objective_caption').text("You have "+length_remaining+" characters remaining.");
    if( length_remaining < 10 )
      $('#objective_caption').addClass('char-count-error');
    else if( length_remaining > 10 )
      $('#objective_caption').removeClass('char-count-error');
    $('#objective_edit_box').keyup(function(ev)
    {
      var current_length = $('#objective_edit_box').val().length;
      var max_length = $('#objective_edit_box').attr('maxlength');
      var length_remaining = max_length - current_length;
      $('#objective_caption').text("You have "+(max_length - current_length)+" characters remaining.");
      if( length_remaining < 10 )
        $('#objective_caption').addClass('char-count-error');
      else if( length_remaining > 10 )
        $('#objective_caption').removeClass('char-count-error');
    });
  }
  
  var ct;
  $('div#interests-form').validate();
  var counter = function(){
    ct = 2 - $("div#interest-form").find("input:checked").length;
    $("#counter").html("You have "+ct+" categories remaining to select");
  }
  $(':checkbox').click(function(ev){
    if (ct==0&&$(this).is(":checked")) return false;
    else counter();
    return true;
  });
  
  $('select[name="organisation_id"]').change(function(ev){
    if( $('select[name="organisation_id"]').val() == 'other' )
      $('div#other-organisation').show();
    else
      $('div#other-organisation').hide();
  })

  $('.help').tooltip({position:"center right", offset: [0,10]});
  counter();
});
