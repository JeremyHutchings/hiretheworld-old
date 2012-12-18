function addURLField() {
  var url_field = $('div.source:last').clone();
  var count = $('div.source').length;

  //The must_purchase field needs to be incremented based on the number of sources present.
  //This is so that the labels match the checkboxes
  var new_name = 'must_purchase[' + count + ']';
  $('div.source:last input[type=checkbox]').attr('id', new_name).attr('name', new_name).val(count);
  $('div.source:last label').attr('for', new_name );

  url_field.removeClass('hidden');
  $('div#add-more-div').before(url_field);

  //When the "Must Purchase" checkbox is ticked, show the price field. Otherwise it should be hidden.
  $('div.source input[type=checkbox]').change(function()
  {
    if($(this).is(':checked')){
      $(this).parent().parent().find('div.price').show();
    }
    else {
      $(this).parent().parent().find('div.price').hide();
    }
  });
}

$(function() {
  var formValidator = (typeof registrationValidator === 'object') ? registrationValidator : {rules:{}, messages:{}};
  $('form#entry-form').validate(formValidator);

  // Set up chosen for tags
  $('#tags').chosen({add_new_options: true, required: true, default_text: ''});

  // Adjust the chosen's width, based on the size of the textarea above it
  $('#tags_chzn').css('width', $('textarea:first').outerWidth() - 4);
  $(window).resize(function(ev) {
    $('#tags_chzn').css('width', $('textarea:first').outerWidth() - 4);
  });

  var source = $('div.source:first');

  $('input[type="radio"]').click(function(ev)
  {
    if( $(this).val() === 'clip-stock' )
    {
      if( $('div.source','div#clipart').length === 0 )
      {
        $('a#add_more').click();
      }
      $('div#clipart').show();
    }
    else
    {
      $('div#clipart').hide();
    }
  });

  $('#add_more').click(function(ev)
  {
     ev.preventDefault();
     addURLField();
     $('a.remove:first').hide();
  });

  $('a.remove').live('click',function(ev)
  {
    ev.preventDefault();
    $(this).parents('div.source').remove();
  });

  $('a#submit-entry').click(function(ev){
    ev.preventDefault();
    $('form#entry-form').submit();
  });

  $('input.char-count , textarea.char-count','form#entry-form').keyup(countChars).keyup();
});
