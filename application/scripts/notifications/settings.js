$(function() {
  $('a.btn-submit').click(function(ev) {
    ev.preventDefault();
    $('form#preferences-form').submit();
  });
  $('input.days').click(function() {
    $(this).parent().next().toggle();
  });
  $('input.days:checked').parent().next().show();

  $('.selectAll').each(function() {
    $(this).tristate({
      children: $(this).parent().parent().next().find('input[type="checkbox"]'),
      classes: { checkbox: 'customcheck', checked: 'customcheckfull', partial: 'customcheckpartial', unchecked: 'customchecknone' }
    });
  });
  $('.selectAll').prev('span.customcheck').click(function() {
    $(this).parent().next().show();
    $(this).parent().find('span.expandToggle').text('-');
  });
  $('span.customcheck').css('margin-left','5px');

  $('.settings-category').children('span.expandToggle').text('+');
  $('.settings-category').click(function() {
    $(this).parent().next().toggle();
    if( $(this).parent().find('span.expandToggle').text() == '+' )
      $(this).parent().find('span.expandToggle').text('-');
    else
      $(this).parent().find('span.expandToggle').text('+');
  });
});
