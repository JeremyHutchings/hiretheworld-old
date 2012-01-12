  //displays zendesk help tooltips for images within a .zenhelp class
  //Fetch tooltip content from the next element with a .zenhelp-content class
  $('.zenhelp img').each(function(index){
    $(this).qtip({
      content: $(this).next('.zenhelp-content').html(),
      style: {
        classes: 'ui-tooltip-dark ui-tooltip-tipsy'
      },
      tip: 'center',
      show: 'mouseover',
      hide: 'mouseout'
    });
  });