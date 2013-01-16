<? // Capturing Clicks ?>
<script>
  function captureClicks(param, type) {
    if( param.state === 'on' )
      var url = '/ajax/saveClicks/';
    else
      var url = '/ajax/removeClicks/';
    $.getJSON(url , { url : param.href, type : type}, function(data) { if( data.ret == true ) refreshWidgets() } );
  }

  function linkedInClicks(href) {
    var param = { 'href' : href, 'state' : 'on' };
    captureClicks(param, 'li');
  }

  function googleClicks(param) {
    captureClicks(param, 'gp');
  }

  // After we save every click, we may need
  // to refresh the widgets. For example
  // when there are step by step incentives
  // then the message needs to change from
  // one click to another
  function refreshWidgets() {
    var widgets = $('.social-widget.refresh').parent();
    var url = '';
    widgets.each( function(index, element) {
      url = '/ajax/getSocialWidget/?objectType='+ $('input[name="objectType"]', element).val()+'&objectId='+$('input[name="objectId"]', element).val();
      $(element).load( url, function(){ setupSocialHandlers(); } );
    });
  }

  function loadButtons( collection ) {
    for( var i = 0; i < collection.length; i++ ) {
      var container = $(collection[i]);
      var data_holder = $('.data-holder', container);
      $('a.share', container).remove();
      // Load FB likes
      if (FB.XFBML && FB.XFBML.parse)
      {
        FB.XFBML.parse( collection[i] );
      }

      $('.fb-like-box', container).addClass('loaded');
      // Load GPlus
      gapi.plusone.go( collection[i] );
      $('.g-plus-box', container).addClass('loaded');
      // Load Tweet buttons
      if( $('.twitter-share-button', container).length == 0 )
        $('.tweet-box', container).append('<a href="https://twitter.com/share" class="twitter-share-button" data-url="'+data_holder.attr('data-url')+'" data-count="'+data_holder.attr('data-count-tw')+'" data-text="'+data_holder.attr('data-text-tw')+'" data-via="Hiretheworld">Tweet</a>');

      if (twttr.widgets && twttr.widgets.load)
      {
        twttr.widgets.load();
      }

      $('.tweet-box', container).addClass('loaded');
      // Load linkedin shares
      if( $('script[type="IN/Share"]', container).length == 0 && $('script[type="IN/Share+init"]', container).length == 0)
        $('.linkedin-share-box', container).append('<script type="IN/Share" data-counter="'+data_holder.attr('data-counter-li')+'" data-url="'+data_holder.attr('data-url')+'" data-onsuccess="'+data_holder.attr('data-onsuccess-li')+'" />');

      if (IN && IN.parse)
      {
        IN.parse();
      }

      $('.linkedin-share-box', container).addClass('loaded');
      container.removeClass('pending');
    }
  }

  function setupSocialHandlers() {
    $('a.share').show();
    if( $('.social-widget.pending').length > 0 ) {
      // Bind mouseover event to load social buttons
      // Only for IE
      $('a.share').live('mouseover', function(ev) {
        var collection = $(this).parent('.social-widget');
        $(this).remove();
        loadButtons( collection );
      });
    }

    // For non-pending widgets, load them right away
    setTimeout(function() { loadButtons( $('.social-widget.non-pending') ) }, 500);
  }
  $(function() {
    setupSocialHandlers();
  });
</script>