// setup qtips for counts
// - don't set up qtips for this element if the parent already has a
//   qtip
function count_setup_tips()
{
  $(".count-loves").each(function() {
    if ($(this).parent().data('qtip'))
    {
      $(this).parent().qtip('option', 'content.text', 'Show some love');
    }
    else
    {
      $(this).qtip({content : 'Show some love', style : {classes : 'ui-tooltip-htw-red ui-tooltip-rounded'}, position : {my : 'left center', at : 'right center', viewport : true}});
    }
  });

  $(".count-loves.count-loved").each(function() {
    if ($(this).parent().data('qtip'))
    {
      $(this).parent().qtip('option', 'content.text', 'Loved');
    }
    else
    {
      $(this).qtip({content : 'Loved', style : {classes : 'ui-tooltip-htw-red ui-tooltip-rounded'}, position : {my : 'left center', at : 'right center', viewport : true}});
    }
  });

  $('.count-views').each(function() {
    if ($(this).parent().data('qtip'))
    {
      $(this).parent().qtip('option', 'content.text', 'Number of views');
    }
    else
    {
      $(this).qtip({content : 'Number of views', style : {classes : 'ui-tooltip-htw-yellow ui-tooltip-rounded'}, position : {my : 'left center', at : 'right center', viewport : true}});
    }
  });

  $('.count-views.count-viewed').each(function() {
    if ($(this).parent().data('qtip'))
    {
      $(this).parent().qtip('option', 'content.text', 'Viewed');
    }
    else
    {
      $(this).qtip({content : 'Viewed', style : {classes : 'ui-tooltip-htw-yellow ui-tooltip-rounded'}, position : {my : 'left center', at : 'right center', viewport : true}});
    }
  });

  // comments don't need to change
  $('.count-comments').each(function() {
    if ($(this).parent().data('qtip'))
    {
      $(this).parent().qtip('option', 'content.text', 'Number of comments');
    }
    else
    {
      $(this).qtip({content : 'Number of comments', style : {classes : 'ui-tooltip-htw-yellow ui-tooltip-rounded'}, position : {my : 'left center', at : 'right center', viewport : true}});
    }
  });
}

// count the number of loves given to a project
function count_love(element)
{
  element = $(element);

  $.ajax({
    url : $('#base_url').val() + element.attr('id').replace(/:/g, '/') + '/',
    dataType : 'json',
    success : function(data)
    {
      if (data.success)
      {
        var count = (data.num_loves) ? data.num_loves : 0;
        element.find('.count-count').text(count);

        if (data.unlove)
        {
          element.addClass('count-loved');
        }
        else
        {
          element.removeClass('count-loved')
        }

        element.attr('id', element.attr('id').replace(/\d$/, data.unlove));
      }

      replaceDummyButtons();
      count_setup_tips();
    }
  });
}

// count the number of views for a project
function count_view(element, follow)
{
  follow = (typeof follow === 'undefined') || follow;
  $.ajax({
    url : $('#base_url').val() + element.attr('id').replace(/:/g, '/') + '/',
    dataType : 'json',
    type : 'post',
    success : function(data)
    {
      if (data.success)
      {
        var count = (data.num_views) ? data.num_views : 0;
        element.find('.count-count').text(data.num_views);

        if (!element.hasClass('count-viewed'))
        {
          element.addClass('count-viewed');
        }

        if (follow)
        {
          window.location = element.attr('href');
        }
        else
        {
          replaceDummyButtons();
          count_setup_tips();
        }

      }

    }
  });
}
