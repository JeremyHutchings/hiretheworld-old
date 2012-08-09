  //displays zendesk help tooltips for images within a .zenhelp class
  //Fetch tooltip content from title attribute
  function zenhelp() {
    $('a.zenhelp').each(function(index){
      $(this).css('position', 'relative')
      $(this).css('cursor', 'help')
      $(this).click(function(e) {
          e.preventDefault();
      });
      $(this).prepend('<img src="/application/images/icon/help.png" alt="Help!"/>')
      $(this).qtip({
        style: {
          classes: 'ui-tooltip-white ui-tooltip-rounded'
        },
        position: {
          my: 'left center',
          at: 'right center',
          viewport: true
        },
        show: 'mouseover',
        hide: {
          fixed: true,
          delay: 100
        }
      });
    });
  }

  zenhelp();
