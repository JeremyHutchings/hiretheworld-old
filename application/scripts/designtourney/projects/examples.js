$(function()
{
  $('#designs').masonry(
  {
    itemSelector: '.design-wrapper',
    columnWidth:  5,
    isAnimated: true,
    cornerStampSelector: '.filters'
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
    var clone = el.clone();
    console.log(clone.outerWidth(true));
    console.log(clone.outerHeight(true));

    clone.css({width: '500px', display: 'none'});
    clone.find('.project-thumb').css({width: '250px', height: '250px'});
    clone.find('.project-info').show();

    $('body').append(clone);
    var final_width = clone.outerWidth(true);
    var final_height = clone.outerHeight(true);
    clone.remove();

    // console.log(final_width);
    // console.log(final_height);

    var wrapper = el.parent();
    wrapper.css({width: final_width, height: final_height});
    $('#designs').masonry( 'reload' );

    var img = el.find('.project-thumb');
    var info = el.find('.project-info');

    el.addClass('expand');

    info.fadeIn('fast');

    el.animate(
    {
      width: '500px'
    }, function() {
      $('#designs').masonry( 'reload' );
    });

    img.data('old-w', img.width());
    img.data('old-h', img.height());

    img.animate(
    {
      width: '250px',
      height: '250px'
    });
  }

  function collapseDesign(el)
  {
    var img = el.find('.project-thumb');
    var info = el.find('.project-info');

    // Re-structure other bricks
    var clone = el.clone();
    clone.css({width: '250px', display: 'none'});
    clone.find('.project-thumb').css({width: img.data('old-w'), width: img.data('old-h')});
    clone.find('.project-info').hide();

    $('body').append(clone);
    var final_width = clone.outerWidth(true);
    var final_height = clone.outerHeight(true);
    clone.remove();

    console.log(final_width);
    console.log(final_height);

    var wrapper = el.parent();
    wrapper.css({width: final_width, height: final_height});
    $('#designs').masonry( 'reload' );

    img.css(
    {
      float: 'none'
    });

    info.fadeOut('fast');

    el.removeClass('expand');

    el.animate(
    {
      width: '250px'
    }, function() {

      $('#designs').masonry( 'reload' );
    });

    img.animate(
    {
      width: img.data('old-w'),
      height: img.data('old-h')
    });
  }

  $('.design').live('click', function()
  {
    if( $(this).hasClass('expand') )
      collapseDesign($(this));
    else
      expandDesign($(this));
  });
});