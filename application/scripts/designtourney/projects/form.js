function showRemovePrize()
{
  $('a.remove-prize').hide();
  if( $('a.remove-prize').length > 1 )
  {
    $('a.remove-prize:last').show();
  }
}

$(function() {
  showRemovePrize();

  $('input.help,textarea.help,a.help').tooltip().dynamic();
  $('input.help#upload').hover(function(ev){
    $(this).tooltip().show();
  },
  function(ev){
    $(this).tooltip().hide();
  });
  
  $('input[name="all"]').click(function(ev)
  {
    $('input[name="style_id[]"]').attr('checked',$(this).attr('checked'));
  });
  $('a.remove-prize').live('click',function(ev)
  {
    ev.preventDefault();
    $(this).parents('.prize').remove();
    $('input[type="text"]','div.prize').keyup();

    showRemovePrize();
  });
  $('#add-prize').click(function(ev)
  {
    ev.preventDefault();
    var new_prize = $('.prize:last').clone();
    var number_of_prizes = parseInt($('.prize').length + 1);
    $('span.prize-label',new_prize).html('Prize '+number_of_prizes+' ( <em>optional</em> )');
    $('input[type="text"]',new_prize).attr('name','prize['+number_of_prizes+']').attr('min',0);
    $('label.error',new_prize).attr('for','prize['+number_of_prizes+']');
    $('input.help,textarea.help,a.help', new_prize).tooltip().dynamic();
    $('.prize:last').after(new_prize);
    $('input[type="text"]','div.prize').keyup();

    showRemovePrize();
  });

  $('input[type="text"]','div.prize').keyup();

  $('a.save').click(function(ev)
  {
    ev.preventDefault();
    $('input[name="draft"]').val('1');
    if( $('input[name="style_id[]"]').not(':checked').length == 7 )
      $('input[name="style_id[]"]').click();
    $('form#brief-form').validate().cancelSubmit = true;
    if( $.trim( $('input[name="name"]').val() ) == '' )
    {
      alert('Please select a name for your contest first');
      $('input[name="name"]').focus().focus();
    }
    else
    {
      $('input[type="checkbox"]:disabled').attr('disabled',false)
      $('form#brief-form').submit();
    }
  });
  $('form#brief-form').validate(
  {
    invalidHandler: function(form)
    {
      setTimeout(function()
      {
        var top = $(':input.error:first').closest('div.section').offset().top;
        $(document).scrollTop(top);
      }, 0);
    },
    errorPlacement: function(error,element)
    {
      if( element.nextAll('div.tooltip').length == 1 )
        element.nextAll('div.tooltip').after(error);
      else
        element.after(error);
    }
  });

  $('a.confirm').click(function(ev)
  {
    ev.preventDefault();
    $('input[type="checkbox"]:disabled').attr('disabled',false)
    $('input[name="draft"]').val('0');
    if( $('input[name="style_id[]"]').not(':checked').length == 7 )
      $('input[name="style_id[]"]').click();
    $('form#brief-form').validate().cancelSubmit = false;
    $('form#brief-form').submit();
  });

  $('a#more-info-link').click(function(ev)
  {
    ev.preventDefault();
    $('#more-info').toggle();
  })

  $('input,textarea','#more-info').each(function(index,element)
  {
    if( $.trim( $(element).val() ) != '')
      $('#more-info').show();
  })
  $('a.remove-file').click(function(ev)
  {
    ev.preventDefault();
    var url = $(this).attr('href');
    var parent_div = $(this).parent();
    $.getJSON(url,function(data)
    {
      if( data == true )
        parent_div.remove();
      else
        alert('Unable to remove file. You may try again');
    })
  })

  $('input.char-count , textarea.char-count','form#brief-form').keyup(function(ev)
  {
    var current_length = $(this).val().length;
    var max_length = $(this).attr('maxlength');
    var length_remaining = max_length - current_length;
    var name = $(this).attr('name');
    var span = $('.char-count','label[for="'+name+'"]');
    span.text(max_length - current_length);
    if( length_remaining < 10 && !span.hasClass('error') )
      span.addClass('error');
    else if( length_remaining > 10 )
      span.removeClass('error');
  });

  $('a#add-file-format').click(function(ev)
  {
    ev.preventDefault();
    $('#file-formats').toggle();
  });

});
