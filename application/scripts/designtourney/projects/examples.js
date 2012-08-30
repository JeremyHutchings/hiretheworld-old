window.examples =
{
  animating: false,
  hover: false,
  filters: Array(),
  base_url: '/'
}

// This is for browsers that don't support indexOf()
// for example, INTERNET EXPLORER.

if (!Array.prototype.indexOf)
{
  Array.prototype.indexOf = function(elt)
  {
    var len = this.length >>> 0;

    var from = Number(arguments[1]) || 0;
    from = (from < 0)
         ? Math.ceil(from)
         : Math.floor(from);
    if (from < 0)
      from += len;

    for (; from < len; from++)
    {
      if (from in this &&
          this[from] === elt)
        return from;
    }
    return -1;
  };
}


function addView(el, gotoContest)
{
  if(typeof gotoContest === 'undefined') {
    gotoContest = true;
  }

  var project_id = el.find('input[name="project_global_id"]').val();

  if( !project_id )
    return false;

  $.ajax(
  {
    url: window.examples.base_url + 'designtourney/projects/registerView/' + project_id,
    dataType: 'json',
    type: 'post',
    success: function(data)
    {
      if( data.success ) {
        el.find('.count').html(data.num_views);
        if(gotoContest == true) {
          window.location = el.attr('href');
        }
      }
    }
  });
}


function expandDesign(el)
{
  if( window.examples.animating )
    return;

  window.examples.animating = true;

  var project_id = el.find('input[name="project_id"]').val();

  $.ajax(
  {
    url: window.examples.base_url + 'designtourney/projects/exampleSlides/true/',
    data: {project_id: project_id},
    dataType: 'json',
    type: 'post',
    success: function(data)
    {
      if(data.success)
      {
        // get the list of images we need to show
        var images = '';
        var entries_len = data.entries.length;
        for(var i=0; i < entries_len; i++)
        {
          images += '<img alt="Design Contest Entry" src="' + data.entries[i] + '" style="width: 250px;" class="cycle runner-up hidden">';
        }

        // Register User view
        var img      = el.find('.project-thumb');
        var thumbs   = el.find('.thumbs');

        // append images
        thumbs.append(images);

        // We'll create a random ID so that cycle nav's don't collide
        var rand     = Math.floor(Math.random()*200);

        // Add 'expand' class to the element and resize the thumbs wrapper
        el.addClass('expand');
        thumbs.css({width: '250px', height: '250px'});

        // Let's add the navigation div before resizing, for smooth transition
        thumbs.after('<div id="nav-' + rand +'" class="cycle-nav" class="span-5 align-center">');

        img.data('old-w', img.width());
        img.data('old-h', img.height());

        // Expand the thumb image
        img.animate(
        {
          width: '250px',
          height: '250px'
        }, function() {

          $('#designs').masonry( 'reload' );

          window.examples.animating = false;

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
    }
  });
}

function collapseDesign(el)
{
  if( window.examples.animating )
    return;

  window.examples.animating = true;

  var clone     = el.clone();
  var wrapper   = el.parent();
  var img       = el.find('.project-thumb');
  var info      = el.find('.project-info');
  var name      = el.find('.project-name');
  var thumbs    = el.find('.thumbs');
  var cycle_img = el.find('.cycle');
  var cycle_nav = el.find('.cycle-nav');
  var runner_up = el.find('.runner-up-ribbon');
  var winner    = el.find('.winner-ribbon');
  var view_btn  = el.find('.view-btn');

  var old_w     = img.data('old-w');
  var old_h     = img.data('old-h');

  var final_width;
  var final_height;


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
    window.examples.animating = false;
  });
}

function applyFilters()
{
  var url = window.examples.base_url + 'graphic-design/examples/';
  var values = '';
  var filter_len = window.examples.filters.length;

  // create the URL
  for(var i=0; i < filter_len; i++)
  {
    var val = window.examples.filters[i];

    if(val == 'all')
      values = 'all'
    else
      values += val;
      if(i != filter_len - 1)
        values += '-';
  }

  if( filter_len )
    values += '/';
  else
    values += 'all/';

  $('#ajax-loader').show();
  $('#designs').css({ opacity: 0 });
  $('#designs').load(url+values+' #designs', function()
  {
    $('.design').each(function (ev) {
      var target = $(this).children('a');
      if(Math.random() >= 0.5 && !( target.hasClass('cycle-link') || target.hasClass('cta') || target.hasClass('love-btn'))) {
        expandDesign($(this));
      }
    });
    $('#designs').imagesLoaded(function()
    {
      $('#designs').animate({ opacity: 1 });
      $('#designs').masonry('reload');
      $('#ajax-loader').hide();

      // Update infinite scroll
      $('#designs').infinitescroll('update', {
        nextSelector : "div.navigation a:first"
      });

      setupQTips();
    });
  });
}

function addFilterDiv(val, label)
{
  $('.select-values').append('<div class="select-item"><div class="item-val">' + val + '</div><div class="item-text">' + label + '</div><div class="item-delete"></div></div>');
}

function setupQTips()
{
  $('.loves').qtip({
    content: 'Show some love',
    style: {
      classes: 'ui-tooltip-htw-red ui-tooltip-rounded'
    },
    position: {
      my: 'left center',
      at: 'right center',
      viewport: true
    }
  });

  $('.views').qtip({
    content: 'Number of views',
    style: {
      classes: 'ui-tooltip-htw-yellow ui-tooltip-rounded'
    },
    position: {
      my: 'left center',
      at: 'right center',
      viewport: true
    }
  });

  $('.comments').qtip({
    content: 'Number of comments',
    style: {
      classes: 'ui-tooltip-htw-yellow ui-tooltip-rounded'
    },
    position: {
      my: 'left center',
      at: 'right center',
      viewport: true
    }
  });
}

function loadSlide(slide)
{
  $('#examples').cycle('pause');
  var nextImg = new Image();
  nextImg.onload = function()
  {
    var maxWidth = 600;
    if(nextImg.width > maxWidth)
    {
      var newHeight = Math.round(nextImg.height/nextImg.width*maxWidth);
      nextImg.height = newHeight;
      nextImg.width = maxWidth;
    }

    $(slide).append(nextImg).attr('title', '');
    $(slide).css({'top': '50%', 'margin-top': '-' + Math.round(nextImg.height/2) + 'px', 'height': nextImg.height + 'px'});

    if( !window.examples.hover )
    {
      $('#examples').cycle('resume');
    }
  }
  nextImg.src = $(slide).attr('title');
}

function design_click(el, ev)
{
  var $this = $(el);
  // If the user has clicked on a cycle link we will ignore
  // the event, so that people can manually cycle through
  // the runner-up thumbnails
  //
  //  - We will also perform the default event for CTA and LOVE buttons
  var target = $(ev.target);
  if( target.hasClass('cycle-link') || target.hasClass('cta') || target.hasClass('love-btn') || target.hasClass('views') )
    return;

  $('#ajax-loader').modal(
  {
    close: false,
    maxHeight: 70,
    maxWidth: 120
  });

  var info = $this.find('.project-info').html();
  var stats = $this.find('.project-stats');
  var title = $this.find('.design-title').html();
  var project_id = $this.find('input[name="project_id"]').val();
  var slides = '';
  var firstSlide;

  $.ajax(
  {
    url: '/designtourney/projects/exampleSlides/',
    data: {project_id: project_id},
    type: 'post',
    dataType: 'json',
    success: function(data)
    {
      if( data.success )
      {
        var entries_len = data.entries.length;
        for(var i=0; i < entries_len; i++)
        {
          var value = data.entries[i];
          if(i == 0)
          {
            firstSlide = value;
          }
          else
          {
            slides += '<div class="example" title="' + value + '"></div>';
          }
        }

        var img = new Image();
        img.onload = function()
        {
          var maxWidth = 600;
          if(img.width > maxWidth)
          {
            var newHeight = Math.round(img.height/img.width*maxWidth);
            img.height = newHeight;
            img.width = maxWidth;
          }
          $.modal.close();
          $.fancybox(
          '<div id="expanded"><div class="expanded-image"><div id="examples"><div class="example" style="margin-top:-' + Math.round(img.height/2) + 'px;height=' + img.height + 'px"><img src ="' + img.src + '" width="' + img.width + '" height="' + img.height + '" /></div>' + slides + '</div></div><div class="example-info">' + title + '<br/>' + info + '</div><div class="project-stats">' + stats.html() + '</div></div>',
          {
            'centerOnScroll' : true,
            'showNavArrows' : false,
            'onComplete' : function()
            {
              $('.expanded-image').append('<div id="expand-nav" class="cycle-nav" class="span-5 align-center">');
              $('#expanded .project-stats .short').hide();
              $('#expanded .project-stats .extended').show();
              addView($('#expanded').find('.views'), false);
              setupQTips();
              $('#examples').cycle(
              {
                timeout: 2000,
                pager:  '#expand-nav',
                slideResize: false,
                pagerAnchorBuilder: function(idx, slide)
                {
                  return '<a href="#" class="cycle-link">●</a>'
                },
                onPagerEvent: function(index, slide)
                {
                  var slide = $(slide);
                  if(slide.length != 0 && slide.find('img').length == 0)
                  {
                    loadSlide(slide);
                  }
                },
                before: function(curr, next, opt)
                {
                  var $this = $(this);
                  if($('#examples').height() < $this.height())
                  {
                    $('#examples').animate({ height: $this.height()});
                  }
                },
                after: function(curr, next, opt)
                {
                  next = $(next).next('.example');
                  if(next.length != 0 && next.find('img').length == 0)
                  {
                    loadSlide(next);
                  }
                }
              });
            },
            'onCleanup' : function()
            {
              $('#examples').cycle('destroy');
              $('#expanded .project-stats .short').show();
              $('#expanded .project-stats .extended').hide();
              stats.html($('#expanded .project-stats').html());
            }
          });
        }
        img.src = firstSlide;
      }
    }
  });

  return;
}

function add_love(el)
{
  var me = $(el);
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

        me.html(num_loves);

        if( data.unlove )
          me.addClass('loved');
        else
          me.removeClass('loved');

        me.attr('href', window.examples.base_url + 'designtourney/projects/love/' + data.project_id + '/' + data.unlove + '/');
      }

      // Re-activate the love button
      replaceDummyButtons();
    }
  });
}

/** SETUP **/
function setupMasonry()
{
  $('#designs').imagesLoaded(function()
  {
    $('#designs').masonry(
    {
      itemSelector: '.design-wrapper',
      columnWidth:  5,
      isAnimated: false
    });
  });
}

function setupInfiniteScroll()
{
  $('#designs').infinitescroll(
  {
    navSelector  : "div.navigation",
    nextSelector : "div.navigation .next-link a",
    itemSelector : "#designs .design-wrapper",
    loading:
    {
      img : "/application/images/ajax.gif"
    }
  }, function( newElements ) {
    var $newElems = $( newElements ).css({ opacity: 0 });

    //$newElems.imagesLoaded(function()
   // {
      $newElems.animate({ opacity: 1 });

      $('#designs').masonry( 'appended', $newElems, true );
      expandRandom();

      setTimeout(function()
      {

        $('#designs').masonry( 'reload' );
      }, 1000);

      setupQTips();
    //});
  });
}

function expandRandom()
{
  var designs_len = $('.design:not(.expand, .cta-box)').length;
  var random = Math.floor(Math.random() * designs_len);
  expandDesign($('.design:not(.expand, .cta-box):eq(' + random +')'));
}

function setupBinds()
{
  var doc = $(document);

  doc.on(
  {
    mouseenter: function()
    {
      window.examples.hover = true;
      $('#examples').cycle('pause');
    },
    mouseleave: function()
    {
      window.examples.hover = false;
      $('#examples').cycle('resume');
    }
  }, '#examples');

  doc.on(
  {
    mouseenter: function()
    {
      $(this).find('.hover-project-info').stop(true, true).fadeIn();
    },
    mouseleave: function()
    {
      $(this).find('.hover-project-info').stop(true, true).fadeOut();
    },
    click: function(ev)
    {
      design_click(this, ev);
    }
  },'.design');

  doc.on(
  {
    click: function(ev)
    {
      ev.preventDefault();
      add_love(this);
    }
  }, '.love-btn');

  doc.on(
  {
    click: function()
    {
      var item = $(this).parent();
      var value = $(this).siblings('.item-val').html();
      var filter_index = window.examples.filters.indexOf(value);

      window.examples.filters.splice(filter_index, 1);
      item.remove();

      applyFilters();
    },
    mouseenter: function()
    {
      $(this).addClass('hover');
    },
    mouseleave: function()
    {
      $(this).removeClass('hover');
    }
  }, '.item-delete');


  doc.on(
  {
    click: function (ev)
    {
      ev.preventDefault();
      addView($(this).closest('#expanded').find('.views'));
    }
  }, '.title-view');

  doc.on(
  {
    click: function (ev)
    {
      ev.preventDefault();
      addView($(this));
    }
  }, '.views');

}

function setupFilters()
{
  $('.filters').change(function(e)
  {
    var values    = $('.select-values');
    var value     = $(this).val();
    var text      = $(this).find('option[value="' + value + '"]').html();
    var all_index = window.examples.filters.indexOf('all');
    var my_index  = window.examples.filters.indexOf(value);

    // reset the list once they select all
    if( value == 'all' )
    {
      values.html('');
      window.examples.filters = new Array();
    }
    else
    {
      // Remove the 'all' filter
      if( all_index !== -1 )
        window.examples.filters.splice(all_index, 1);

      // Only add if not already added
      if( my_index === -1)
        addFilterDiv(value, text);
    }

    if( my_index === -1)
      window.examples.filters.push(value);

    applyFilters();
  }).find('option[value="all"]').prop('selected', true);
}

function initFilters()
{
  // Select filters
  var selected_filters = $.parseJSON($('input[name="selected_filters"]').val())
    , filter_length = selected_filters.length;

  for(var i=0; i < filter_length; i++)
  {
    var val = selected_filters[i];
    if( val != 'all' )
    {
      addFilterDiv(val, $('.filters option[value="' + val + '"]').html());
      window.examples.filters.push(val);
    }
  }
}

/**/
$(function()
{
  window.examples.base_url = $('#base_url').val();
  setupMasonry();
  setupInfiniteScroll();
  setupBinds();
  expandRandom();
  setupQTips();
  setupFilters();
  initFilters();
});