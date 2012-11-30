// setup qtips for counts
function setupCountTips() {
  $(".count-loves").qtip({content:"Show some love", style:{classes:"ui-tooltip-htw-red ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}});
  $(".count-loves.count-loved").qtip({content:"Loved", style:{classes:"ui-tooltip-htw-red ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}});

  $(".count-views").qtip({content:"Number of views", style:{classes:"ui-tooltip-htw-yellow ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}});
  $(".count-views.count-viewed").qtip({content:"Viewed", style:{classes:"ui-tooltip-htw-yellow ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}});

  // comments is currently unused
  $(".comments").qtip({content:"Number of comments", style:{classes:"ui-tooltip-htw-yellow ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}})
}

// count the number of loves given to an element
function count_love(element) {
  element = $(element);

  $.ajax({
    url : $('#base_url').val() + element.attr('id').replace(/:/g, '/') + '/',
    dataType : "json",
    success : function(data)
    {
      if (data.success)
      {
        var count = (data.num_loves) ? data.num_loves : 0;
        element.html(count);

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
      setupCountTips();
    }
  });
}
