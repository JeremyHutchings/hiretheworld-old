<? // FB JSDK INITIALIZATION ?>

  <div id="fb-root"></div>
  <script>
  window.fbAsyncInit = function() {
    FB.init({
      appId      : '<?= $fb_config['appId'] ?>', // App ID
      status     : true, // check login status
      cookie     : true, // enable cookies to allow the server to access the session
      xfbml      : false  // parse XFBML
    });

    <?
      // When fb like is clicked
      if( $this->auth_user->exists() )
        $user_id = $this->auth_user->id;
      else
        $user_id = 'null';
    ?>
    FB.Event.subscribe('edge.create', function(response) {
      var param = {'href' : response, 'state' : 'on' };
      captureClicks( param, 'fb' );
    });

    FB.Event.subscribe('edge.remove', function(response) {
      var param = {'href' : response, 'state' : 'off' };
      captureClicks( param, 'fb' );
    });

    // Additional initialization code here
  };

  // Load the SDK Asynchronously
  (function(d){
     var js, id = 'facebook-jssdk', ref = d.getElementsByTagName('script')[0];
     if (d.getElementById(id)) {return;}
     js = d.createElement('script'); js.id = id; js.async = true;
     js.src = "//connect.facebook.net/en_US/all.js";
     ref.parentNode.insertBefore(js, ref);
   }(document));
  </script>

<? // GOOGLE PLUSE ?>
<script type="text/javascript">
  (function() {
    var po = document.createElement('script'); po.type = 'text/javascript'; po.async = true;
    po.src = 'https://apis.google.com/js/plusone.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(po, s);
  })();
  window.___gcfg = {
    parsetags: 'explicit'
  };
</script>

<? // LINKEDIN ?>
  <script src="https://platform.linkedin.com/in.js" type="text/javascript"></script>

<? // TWITTER ?>
<script>
  window.twttr = (function (d,s,id) {
  var t, js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return; js=d.createElement(s); js.id=id;
  js.src="//platform.twitter.com/widgets.js"; fjs.parentNode.insertBefore(js, fjs);
  return window.twttr || (t = { _e: [], ready: function(f){ t._e.push(f) } });
  }(document, "script", "twitter-wjs"));

  // Capture Tweet clicks
  twttr.ready(function( twttr ) {
    twttr.events.bind('tweet', function(ev) {
      if( ev.type === 'tweet')
      {
        var url = $(ev.target).attr('src');
        url = url.split('&');
        for( var i = 0; i < url.length; i++ ) {
          if( url[i].slice(0,3) === 'url' ) {
            url = url[i].slice(4, url[i].length);
            url = decodeURIComponent( url );
            var param = { 'href' : url, 'state' : 'on'};
            captureClicks(param, 'tw');
            break;
          }
        }
      }
    });
  });
</script>

<? // Capturing Clicks ?>
<script>
  var scroll_timer;
  var in_viewport = null;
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

  // Load Social buttons
  function loadSocialWidgets() {
    if( !$.browser.msie ) {
      if( in_viewport === null )
        in_viewport = $('.social-widget.pending:in-viewport')
      var collection = in_viewport.slice(0, 1);
      loadButtons( collection );

      // If there are no more buttons to load,
      // then unbind the scroll event
      if( $('.social-widget.pending').length == 0 ) {
        //$(window).unbind('scroll');
        clearTimeout(scroll_timer);
      }
      else if( in_viewport.length ) {
        scroll_timer = setTimeout( loadSocialWidgets, 500 );
      }
    }
  }

  function loadButtons( collection ) {
    for( var i = 0; i < collection.length; i++ ) {
      var container = $(collection[i]);
      var data_holder = $('.data-holder', container);
      $('a.share', container).remove();
      if( in_viewport !== null && in_viewport.length )
        in_viewport.splice(0,1);
      // Load FB likes
      FB.XFBML.parse( collection[i] );
      // Load GPlus
      gapi.plusone.go( collection[i] );
      // Load Tweet buttons
      if( $('.twitter-share-button', container).length == 0 )
        $('.tweet-box', container).append('<a href="https://twitter.com/share" class="twitter-share-button" data-url="'+data_holder.attr('data-url')+'" data-count="'+data_holder.attr('data-count-tw')+'" data-text="'+data_holder.attr('data-text-tw')+'" data-via="Hiretheworld">Tweet</a>');
      twttr.widgets.load();
      // Load linkedin shares
      if( $('script[type="IN/Share"]', container).length == 0 && $('script[type="IN/Share+init"]', container).length == 0)
        $('.linkedin-share-box', container).append('<script type="IN/Share" data-counter="'+data_holder.attr('data-counter-li')+'" data-url="'+data_holder.attr('data-url')+'" data-onsuccess="'+data_holder.attr('data-onsuccess-li')+'" />');
      IN.parse();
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
        in_viewport = null;
        loadButtons( collection );
      });

      if( !$.browser.msie ) {
        $(window).bind('scroll', function(ev){
          in_viewport = null;
          clearTimeout(scroll_timer);
          scroll_timer = setTimeout(loadSocialWidgets, 500);
        });
        $(window).scroll();
      }
    }
  }
  setupSocialHandlers();
</script>