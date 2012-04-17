$(function() {

  $('.selectAll').each(function() {
    $(this).tristate({
      children: 
        $(this).parent().parent().find('input[type="checkbox"]'),
      classes: { 
        checkbox: 'customcheck', 
        checked: 'customcheckfull', 
        partial: '', 
        unchecked: 'customchecknone' 
    },
    });
  });

  $('.customcheck').click(function(ev){
    if($(this).attr('customcheckfull'))
      $(this).parent().find('input[name="contests"]').attr('checked', 'checked');
    else
      $(this).parent().find('input[name="contests"]').removeAttr('checked');
  });

  $('a.btn-save').click(function(ev){
    ev.preventDefault();
    if($('div#contest-section').find('span.customcheck').hasClass('customcheckfull'))
      $('input[name="contests"]').val(1);
    else
      $('input[name="contests"]').val(0);
    $('form#subscribe-form').submit();
  });

  $('input[type="radio"]#customized').change(function(ev){
    if($(this).is(':checked'))
      $('ul#customized-freq').show();
  });

  $('input[type="radio"]#everyday').change(function(ev){
    if($(this).is(':checked'))
      $('ul#customized-freq').hide();
  });

  // @todo: add tooltip
  // $('ul#nav li:nth-child(4)').qtip({
  //   content: 'Click here to browse our jobs and contests!',
  //   position: {
  //     my: 'top center',
  //     at: 'bottom center'
  //   },
  //   style: {
  //     classes: 'ui-tooltip-light',
  //     width: 150
  //   },
  //   hide: {
  //     fixed: true
  //   },
  //   show: {
  //     target: $('div#dashboard')
  //   }

  // });
});

