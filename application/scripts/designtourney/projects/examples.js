/**
 * Masonry corner stamp modifications
 *
 * Source: http://masonry.desandro.com/demos/corner-stamp.html
 */
$.Mason.prototype.resize = function() {
  this._getColumns();
  this._reLayout();
};

$.Mason.prototype._reLayout = function( callback ) {
  var freeCols = this.cols;
  if ( this.options.cornerStampSelector ) {
    var $cornerStamp = this.element.find( this.options.cornerStampSelector ),
        cornerStampX = $cornerStamp.offset().left -
          ( this.element.offset().left + this.offset.x + parseInt($cornerStamp.css('marginLeft')) );
    freeCols = Math.floor( cornerStampX / this.columnWidth );
  }
  // reset columns
  var i = this.cols;
  this.colYs = [];
  while (i--) {
    this.colYs.push( this.offset.y );
  }

  for ( i = freeCols; i < this.cols; i++ ) {
    this.colYs[i] = this.offset.y + $cornerStamp.outerHeight(true);
  }

  // apply layout logic to all bricks
  this.layout( this.$bricks, callback );
};

// If this is true we will ignore other animations
var animating = false;

/**/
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

        setTimeout(function()
        {
          $('#designs').masonry( 'reload' );
        }, 1000);

      });
    });

  function expandDesign(el)
  {
    if( animating )
      return;

    animating = true;

    var clone    = el.clone(),
        wrapper  = el.parent(),
        img      = el.find('.project-thumb'),
        info     = el.find('.project-info'),
        name     = el.find('.project-name'),
        thumbs   = el.find('.thumbs'),
        view_btn = el.find('.view-btn'),

        // We'll create a random ID so that cycle nav's don't collide
        rand     = Math.floor(Math.random()*200),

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

    // Let's add the navigation div before resizing, for smooth transition
    thumbs.after('<div id="nav-' + rand +'" class="cycle-nav" class="span-5 align-center">');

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
      view_btn.show();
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

      animating = false;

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
    if( animating )
      return;

    animating = true;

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
        view_btn  = el.find('.view-btn'),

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
    view_btn.hide();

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
    thumbs.cycle('destroy').css({ width: old_w, height: old_h });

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
    }, function() {
      animating = false;
    });
  }

  $('.design').live('click', function(ev)
  {
    // If the user has clicked on a cycle link we will ignore
    // the event, so that people can manually cycle through
    // the runner-up thumbnails
    //
    //  - We will also perform the default event for CTA and LOVE buttons
    var target = $(ev.target);
    if( target.hasClass('cycle-link') || target.hasClass('cta') || target.hasClass('love-btn') )
      return;

    // Expand/Collapse
    if( $(this).hasClass('expand') )
      collapseDesign($(this));
    else
      expandDesign($(this));
  });

  $('.love-btn').live('click', function(ev)
  {
    ev.preventDefault();
    var me = $(this);

    $.ajax(
    {
      url: me.attr('href'),
      dataType: 'json',
      success: function(data)
      {
        if( data.success )
        {
          var num_loves = 0;

          if( data.num_loves )
            num_loves = data.num_loves;

          me.html(num_loves + ' love' + (num_loves != 1 ? 's' : '')  + ' | ' + (data.unlove ? 'UnLove' : 'Love'));
          me.attr('href', $('#base_url').val() + 'designtourney/projects/love/' + data.project_id + '/' + data.unlove + '/');
        }

        // Re-activate the love button
        replaceDummyButtons();
      }
    });
  });

  // Handle Changing Filters
  $('input:checkbox').live('change',function()
  {
    var values ='';
    // Reset the page if we're changing categories
    page = 1;
    if($(this).attr('name')=='all'){
      if($(this).is(':checked')){
        values='all/';
        $.each($("input[name='designs[]']:checked"), function() {
            $(this).prop("checked", false);
        });
      } else {
        values='logo-webpage-stationery-other/';
        $.each($("input[name='designs[]']"), function() {
            $(this).prop("checked", true);
        });
      }
    } else {
      $("input[name='all']:checked").prop("checked", false);
      $.each($("input[name='designs[]']:checked"), function() {
          values+=$(this).val()+'-';
      });
      if(values!=''){
        values=values.substring(0,values.length -1);
        values+='/';
      }
    }

    $('#ajax-loader').show();
    $('#designs').css({ opacity: 0 });
    var url = $('#base_url').val()+'designtourney/projects/examples/';
    $('#designs').load(url+values+page+' #designs', function()
    {
      $('#designs').imagesLoaded(function()
      {
        $('#designs').animate({ opacity: 1 });
        $('#designs').masonry('reload');
        $('#ajax-loader').hide();
      });
    });
  });
});