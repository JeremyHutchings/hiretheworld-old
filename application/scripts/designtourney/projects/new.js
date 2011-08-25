var project_type_id;
var validator;

function ordinal(n) {
  var rem = n % 10, str = "";
  if (rem === 1 && n !== 11) {
    str = n + "st";
  } else if (rem === 2 && n !== 12) {
    str = n + "nd";
  } else if (rem === 3 && n !== 13) {
    str = n + "rd";
  } else {
    str = n + "th";
  }
  return str;
}

function setup()
{ 
  $('.value-slider:not(#length)').each( function(){
    var id = $(this).attr('id');
    $(this).slider({
      min: 0,
      max: 100,
      step: 1,
      value: $('input[name="'+id+'"]').val(),
      slide: function(event, ui) {
        $('input[name="'+id+'"]').val(ui.value);
      },
      stop: function(event, ui) {
        $('form#brief-form').ajaxSubmit();
      }
    });
  }); 
  $('textarea', '#optional-questions').each( function(index, element) {
    if( $(element).val() !== '' )
      $('#optional-questions').show(); 
  });
  if( $('#nda:checked').length == 1 )
    $('#see').attr('checked','checked').attr('disabled','disabled');

  if( $('#length.ui-slider').length >= 1)
  {
    $('#length.ui-slider').slider({
      min: 3,
      max: 11,
      step: 1,
      value: $('input[name="length"]').val(),
      slide: function(event, ui) {
          $('input[name="length"]').val(ui.value);
        },
      stop: function(event, ui) {
          $('form#brief-form').ajaxSubmit();
        }
    });
  }
  if( $('a.help').length >=1 )
  {
    $('a.help').tooltip();
    $('a.help').live('click',function(ev)
    {
      ev.preventDefault(); 
    }); 
  }
}

function initBrief() {
  $.ajax({
    url: $('#base_url').val() + 'designtourney/projects/new/',
    data: {project_type_id : project_type_id, step : 2},
    success: function (data){
      $('#create-brief').html(data);
      $('input[name="project_type_id"]').val( project_type_id );
      $('input[name="step"]').val(2);
      setup();
    }
  });
}

function displayTab ( newTab ){
  showTab( newTab );
}

$(function()
{
  $('.design-item').live('click', function(ev){
    ev.preventDefault();
    project_type_id = $(this).attr('id');
    initBrief();
    displayTab('create-brief');
  });

  $('#tab2').click(function(ev){ $('input[name="step"]').val(2)});
  $('#tab3').click(function(ev){ $('input[name="step"]').val(3)});
  $('#tab4').click(function(ev){ $('input[name="step"]').val(4)});
  $('#tab1').click(function(ev){ $('input[name="step"]').val(1)});


  $('#tabs li.past').live('click', function(ev){
    $('#tabs li.current').removeClass('current').addClass('past');
    $(this).removeClass('past').addClass('current');   
  });

  $('input#pref').live('click', function(ev) {
    $('#all-styles').removeClass('hidden');
  });

  $('input#no-pref').live ('click', function(ev) {
    $('#all-styles').addClass('hidden');
  });

  $('a#show-more').live('click', function(ev) {
    ev.preventDefault();
    $('#optional-questions').toggle();
  });
  
  $('#go-back').live('click', function(ev) {
    ev.preventDefault();
    showTab('project-type');
    });

  $('input, textarea').live('change', function(ev){
    $('#brief-form').ajaxSubmit({
      dataType: 'json',
      success: function(data) {
        if( data.file )
          $('input[type="file"]:first').before( '<a class="file" href="'+data.file.link+'" name="'+data.file.id+'">'+data.file.name+'</a><a class="file-remover" href="#" name="'+data.file.id+'">(-) Remove file</a><hr />' );
        $('input[type="file"]').each( function(index, element)
        {
          $(element).wrap('<span id="temp-form">');
          $("input", "#temp-form").val("");
          $("#temp-form").replaceWith($("#temp-form").contents());
        });
        if( data.project)
        {
          $('span.total-amount').text( data.project.amount );
          $('span.contest-name').text( data.project.name );
        }
      }
    }); 
  });
      
 $('a.save').live('click', function(ev){
      ev.preventDefault();
      alert('Congratulations! Your contest has been saved.  Remember that without a username you can only retrieve your contest by using the same computer with the same cookies!');
  });
  
  $(".file-remover").live("click", function(ev) {
    ev.preventDefault();
    var link = $(this), url = $("#base_url").val() + "designtourney/ajax/removeFile/" + $(this).attr("name") + "/";
    $.getJSON(url, function(data) {
      if (data.response === true) {
        link.next("br").remove();
        $('a[name="' + link.attr("name") + '"]', ".files").remove();
      }
      else {
        alert( 'unable to remove file' );
      }
    })
  });
  
  $('#edit-contest-name').live('click', function(ev){
    ev.preventDefault();
    $(this).nextAll('input[type="text"]').show();
  });
  
  $('#nda').live('click', function(ev){
    $('#see').attr("checked", $(this).attr("checked"));
    $('#see').attr("disabled", $(this).attr("checked"));
  });

  $('input[name="name"]').live('blur', function(ev){
    $('#brief-form').valid();
  });

  $('#contest-details a.confirm').live('click', function(ev){
     ev.preventDefault();
     $.ajax({
        url: $('#base_url').val() + 'designtourney/projects/new/',
        data: {project_type_id : project_type_id, step : 4},
        success: function (data){
          $('#start-contest').html(data);
          displayTab('start-contest');
          $('input[name="step"]').val(4);
          $('html,body').animate({scrollTop:0}, 1000);
          setup();
      }
    });
  });

  $('#start-contest a.confirm').live('click', function(ev){
    ev.preventDefault();
    delete( validator );
    $('#brief-form').validate(
    {
      rules: 
      {
        cardOwner:
        {
          required: function(element)
          {
            return $('input[name="payment_method_id"]:checked').val() == ''; 
          }
        },
        cardNumber:
        {
          required: function(element)
          {
            return $('input[name="payment_method_id"]:checked').val() == ''; 
          }
        }, 
        expMonth:
        {
          required: function(element)
          {
            return $('input[name="payment_method_id"]:checked').val() == ''; 
          }
        },
        expYear:
        {
          required: function(element)
          {
            return $('input[name="payment_method_id"]:checked').val() == ''; 
          }
        },
        CVDNumber:
        {
          required: function(element)
          {
            return $('input[name="payment_method_id"]:checked').val() == ''; 
          }
        },
        countryCode:
        {
          required: function(element)
          {
            return $('input[name="payment_method_id"]:checked').val() == ''; 
          }
        },
        address1:
        {
          required: function(element)
          {
            return $('input[name="payment_method_id"]:checked').val() == ''; 
          }
        },
        city:
        {
          required: function(element)
          {
            return $('input[name="payment_method_id"]:checked').val() == ''; 
          }
        },
        provinceCode:
        {
          required: function(element)
          {
            return $('input[name="payment_method_id"]:checked').val() == ''; 
          }
        },
        postalCode:
        {
          required: function(element)
          {
            return $('input[name="payment_method_id"]:checked').val() == ''; 
          }
        },
        phone:
        {
          required: function(element)
          {
            return $('input[name="payment_method_id"]:checked').val() == ''; 
          }
        },
        email:
        {
          required: true
        }
      }
    });
    if( $('#brief-form').valid() )
    {
      /*var payment_form = '';
      if( $('input[name="payment_method_id"]').val() == '' )
      {
        var project_id = $('input[name="project_id"]').val();
        var url = $('#base_url').val()+'designtourney/projects/pay/'+project_id+'/credit card/';
        var payment_form = $('<form id="payment-form" method="post" action="'+url+'" class="hide"></form>');
        $('input, select','div.payment-details').each( function(index, element) {
          var new_element = $(element).clone(true);
          payment_form.append(new_element);
        });
        var email_address = $('input[name="email"]').clone(true);
        payment_form.append(email_address);
        payment_form.submit();
      }*/
      console.log('yes'); 
    }
  });

  $('#add-prizes').live('click', function(ev){
    ev.preventDefault();
    var prize_count = $('input[name="prize[]"]').length + 1;
    $('input[name="prize[]"]:last').next('br').after('<label for="prize_' + prize_count + '"> ' + ordinal( prize_count ) + ' Place Prize $<input type="text" name="prize[]" value><br />');
  })

  $('input[name="budget_type_id"]').live('change', function(ev){
    var prize_amount = $(this).next('input[name="prize_amount"]').val();

    $('input[name="prize[]"]:first').val( prize_amount );
  });
  
  $('#create-brief a.confirm').live('click', function(ev){
    ev.preventDefault();
    validator = $('form#brief-form').validate();
    if($('form#brief-form').valid()) {
      $.ajax({
        url: $('#base_url').val() + 'designtourney/projects/new/',
        data: {project_type_id : project_type_id, step : 3},
        success: function (data){
          setup();
          $('#contest-details').html(data);
          $('input[name="step"]').val(3);
          if( $('input[name="budget_type_id"]:checked').length == 0 )
            $('#standard').attr('checked','checked').change(); 
          $('input[name="project_type_id"]').val( project_type_id );
          var new_project_name = $('input[name="project_generated_name"]').val().replace('project_type_name',$('input[name="project_type_name"]').val() ).replace('company_name',$('input[name="organization_name"]').val() );
          displayTab('contest-details');
          setup();
          $('html,body').animate({scrollTop:0}, 1000);
        }
      });
    }
  }); 

  $('select[name="countryCode"]').change(function(ev)
  {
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
	$('#pay-with-paypal').live('click',function(ev)
	{
		$('#new-card').hide();
		$('#paypal-warning').show();
	});
  $('input[type="radio"][name="payment_method_id"]').live('change',function(ev)
  {
		$('#paypal-warning').hide();
    if( $(this).val() == '' )
      $('div#new-card').show();
    else
      $('div#new-card').hide();
  });
  $('a#publish-contest').live('click',function(ev)
  {
    ev.preventDefault();
    $('form#publish-form').submit(); 
  })
  $('a#submit-payment').live('change',function(ev)
  {
    ev.preventDefault();
    $('form#payment-form').submit(); 
  })

  $('a#add-promo-code').click(function(ev)
  {
    ev.preventDefault();
    var td = $('input[name="promo_code"]').closest('td.hidden');
    if( td.is(':visible') )
    {
      td.hide();
      $(this).text('I have a promo code');
    }
    else
    {
      td.show();
      $(this).text('I don\'t have a promo code');
      $('input[name="promo_code"]',td).focus();
    }
  });
  $('a#apply-code').click(function(ev)
  {
    ev.preventDefault();
    $(this).closest('form').submit();
  });

  setup();
 
});
