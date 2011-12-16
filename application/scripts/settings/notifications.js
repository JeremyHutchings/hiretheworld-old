$(function()
{
  $("input.disabled").click(function(ev){
    ev.preventDefault();
  });

  $('a#btn-pref-save').click(function(ev){
    ev.preventDefault();
    $('form#preferences-form').submit();
  });

  $('#preferences-form #everyday-select').each(function() {
    $(this).tristate({
      children: $(this).parent().next().next().find('input[type="checkbox"]'),
      classes: { checkbox: 'customcheck', checked: 'customcheckfull', partial: 'customchecknone', unchecked: 'customchecknone' }
    });
  });

  $('#preferences-form .selectAll').each(function() {
    $(this).tristate({
      children: $(this).parent().parent().next().find('input[type="checkbox"]'),
      classes: { checkbox: 'customcheck', checked: 'customcheckfull', partial: 'customcheckpartial', unchecked: 'customchecknone' }
    });
  });

  $('#preferences-form .selectAll').prev('span.customcheck').click(function() {
    $(this).parent().next().show();
    $(this).parent().find('span.expandToggle').text('-');
  });

  $('.settings-category').children('span.expandToggle').text('+');

  $('.settings-category').click(function() {
    $(this).parent().next().toggle();
    if( $(this).parent().find('span.expandToggle').text() == '+' )
      $(this).parent().find('span.expandToggle').text('-');
    else
      $(this).parent().find('span.expandToggle').text('+');
  });

  $('a#change-email').click(newEmail);
});
