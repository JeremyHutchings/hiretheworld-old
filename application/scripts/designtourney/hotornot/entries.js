function getEntries(url, preview)
{
  if(preview === true)
  {
    url += '?preview=true';
  }

  $.get(url,function(data)
  {
    $('#entries').html(data);

    $('.user-rating').qtip({
      content: 'Your Rating',
      style : {
        classes : 'ui-tooltip-dark ui-tooltip-rounded vote-qtip',
      },
      position :
      {
        my: 'right center',
        at: 'left center',
      },
      hide: {
        delay: 100,
        fixed: true
      }
    });

    $('.average-rating').qtip({
      content: 'Average Rating',
      style : {
        classes : 'ui-tooltip-dark ui-tooltip-rounded vote-qtip',
      },
      position :
      {
        my: 'left center',
        at: 'right center',
      },
      hide: {
        delay: 100,
        fixed: true
      }
    });

  });
}

$(function()
{
  var is_preview = $('input[name="is_preview"]').val();

  $('.pagination a').live('click',function(ev)
  {
    ev.preventDefault();
    if( is_preview )
      getEntries($(this).attr('href'), true);
    else
      getEntries($(this).attr('href'), false);
  });
});