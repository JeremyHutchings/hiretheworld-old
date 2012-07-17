$(function()
{
  $('#designs').imagesLoaded(function()
  {
    $('#designs').masonry(
    {
      itemSelector: '.design-wrapper',
      columnWidth:  5,
      isAnimated: true,
      cornerStampSelector: '.filters'
    });
  });

  $('#designs').infinitescroll(
    {
      navSelector  : "div.navigation",
      nextSelector : "div.navigation a:first",
      itemSelector : "#designs .design-wrapper"
    },

    function( newElements )
    {
      var $newElems = $( newElements ).css({ opacity: 0 });

      $newElems.imagesLoaded(function()
      {
        $newElems.animate({ opacity: 1 });
        $('#designs').masonry( 'appended', $newElems, true );
      });
    }
  );

  function expandDesign(el)
  {
    // Re-structure other bricks
    var clone   = el.clone(),
        wrapper = el.parent(),
        img     = el.find('.project-thumb'),
        info    = el.find('.project-info'),
        name    = el.find('.project-name'),
        thumbs  = el.find('.thumbs'),

        final_width,
        final_height;

    // Figure out the final width/height of the box
    clone.css({width: '500px', display: 'none'});
    clone.find('.thumbs').css({width: '250px', height: '250px'});
    clone.find('.design-cycle').css({height: '280px'});
    clone.find('.project-thumb').css({width: '250px', height: '250px'});
    clone.find('.project-info').show();
    $('body').append(clone);

    final_width = clone.outerWidth(true);
    final_height = clone.outerHeight(true);
    clone.remove();

    // Expand the wrapper to the final size and reload masonry
    wrapper.css({width: final_width, height: final_height, zIndex: '20'});
    $('#designs').masonry('reload');

    // Add 'expand' class to the element and resize the thumbs wrapper
    el.addClass('expand');
    thumbs.css({width: '250px', height: '250px'});

    // Slide project info, a little later than the animation
    info.delay(250).show('slide', {direction: 'right'}, 'fast');

    // Resize the element and change the arrow image
    el.animate( {
      width: '500px'
    }, function() {
      name.css(
      {
        'background-image' : 'url("/application/images/designboard/close.png")'
      });
    });

    // Save the original width/height so we can shrink the image
    img.data('old-w', img.width());
    img.data('old-h', img.height());

    // Expand the thumb image
    img.animate(
    {
      width: '250px',
      height: '250px'
    }, function() {
      // We'll create a random ID so that cycle nav's don't collide
      var rand = Math.floor(Math.random()*200);
      thumbs.after('<div id="nav-' + rand +'" class="cycle-nav" class="span-5 align-center">');
      thumbs.cycle(
      {
        timeout: 2000,
        pager:  '#nav-' + rand,
        pagerAnchorBuilder: function(idx, slide)
        {
          return '<a href="#" class="cycle-link">●</a>'
        },
        before: function(next, current, o, f)
        {
          if( $(current).hasClass('runner-up') )
          {
            el.find('.runner-up-ribbon').fadeIn('fast');
            el.find('.winner-ribbon').fadeOut('fast');
          }
          else
          {
            el.find('.runner-up-ribbon').fadeOut('fast');
            el.find('.winner-ribbon').fadeIn('fast');
          }
        }
      });
    });
  }

  function collapseDesign(el)
  {
    var clone     = el.clone(),
        wrapper   = el.parent(),
        img       = el.find('.project-thumb'),
        info      = el.find('.project-info'),
        name      = el.find('.project-name'),
        thumbs    = el.find('.thumbs'),
        cycle_img = el.find('.cycle'),
        cycle_nav = el.find('.cycle-nav'),
        runner_up = el.find('.runner-up-ribbon'),
        winner    = el.find('.winner-ribbon'),

        old_w     = img.data('old-w'),
        old_h     = img.data('old-h'),

        final_width,
        final_height;


    clone.css({width: '250px', display: 'none'});
    clone.find('.thumbs').css({width: old_w, height: old_h});
    clone.find('.cycle-nav').remove();
    clone.find('.project-thumb').css({width: old_w, height: old_h});
    clone.find('.cycle').hide();
    clone.find('.project-info').hide();
    $('body').append(clone);

    final_width = clone.outerWidth(true);
    final_height = clone.outerHeight(true);
    clone.remove();

    wrapper.css({width: final_width, height: final_height});
    $('#designs').masonry( 'reload' );

    // make sure img is not made hidden by Cycle
    img.css(
    {
      float: 'none',
      opacity: 1,
      display: 'block'
    });

    // Hide the project info and remove the expand class
    info.hide();
    el.removeClass('expand');

    el.animate(
    {
      width: '250px'
    }, function() {
      // Bring the z-index back down after we are done resizing the box
      wrapper.css('z-index', '10');

      // Change the arrow image
      name.css(
      {
        'background-image' : 'url("/application/images/designboard/open.png")'
      });
    });

    // reset the thumb css
    thumbs.cycle('destroy')
                      .css({
                        width: old_w,
                        height: old_h
                      });

    // Removes the cycle navigation
    cycle_nav.remove();

    // Hide the ribbons
    runner_up.fadeOut('fast');
    winner.fadeOut('fast');

    // Hide other images
    cycle_img.hide();

    // Resize the image
    img.animate(
    {
      width: old_w,
      height: old_h
    });
  }

  $('.design').live('click', function(ev)
  {
    // If the user has clicked on a cycle link we will ignore
    // the event, so that people can manually cycle through
    // the runneru-up thumbnails
    if($(ev.target).hasClass('cycle-link'))
      return;

    // Expand/Collapse
    if( $(this).hasClass('expand') )
      collapseDesign($(this));
    else
      expandDesign($(this));
  });
});