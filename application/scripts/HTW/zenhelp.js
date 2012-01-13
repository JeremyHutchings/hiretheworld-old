  //displays zendesk help tooltips for images within a .zenhelp class
  //Fetch tooltip content from the next element with a .zenhelp-content class
  $('a.zenhelp').each(function(index){
    $(this).css('position', 'relative')
    $(this).css('cursor', 'help')
    $(this).click(function(e) {
      if($(this).attr('href')==='#'){
        e.preventDefault();
      }
    });
    $(this).prepend('<img src="/application/images/icon/help.png" alt="Help!"/>')
    $(this).qtip({
      style: {
        classes: 'ui-tooltip-dark ui-tooltip-tipsy'
      },
      position: {
        my: 'left center',
        at: 'right center',
      },
      show: 'mouseover',
      hide: 'mouseout'
    });
  });