$(function()
{
  var page = 1;
  var project_id = $('input[name="project_id"]').val();
  var code = $('input[name="code"]').val();
  var base_url = $('#base_url').val();

  function getEntries(url)
  {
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

  getEntries(base_url + 'designtourney/hotornot/entries_ajax/' + project_id + '/' + code + '/' + page + '/');

  $('.pagination a').live('click',function(ev)
  {
    ev.preventDefault();
    getEntries($(this).attr('href'));
  });
});