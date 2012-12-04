// setup qtips for counts
function count_setup_tips()
{
  $(".count-loves").qtip({content:"Show some love", style:{classes:"ui-tooltip-htw-red ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}});
  $(".count-loves.count-loved").qtip({content:"Loved", style:{classes:"ui-tooltip-htw-red ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}});

  $(".count-views").qtip({content:"Number of views", style:{classes:"ui-tooltip-htw-yellow ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}});
  $(".count-views.count-viewed").qtip({content:"Viewed", style:{classes:"ui-tooltip-htw-yellow ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}});

  // comments is currently unused
  $(".comments").qtip({content:"Number of comments", style:{classes:"ui-tooltip-htw-yellow ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}})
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
        element.find('.count-count').html(count);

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
        element.find('.count-count').html(data.num_views);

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
