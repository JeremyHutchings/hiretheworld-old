<? // FB JSDK INITIALIZATION ?>

  <div id="fb-root"></div>
  <script>
  window.fbAsyncInit = function() {
    FB.init({
      appId      : '<?= $fb_config['appId'] ?>', // App ID
      status     : true, // check login status
      cookie     : true, // enable cookies to allow the server to access the session
      xfbml      : true  // parse XFBML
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
  function captureClicks(param, type) {
    if( param.state === 'on' )
      var url = $('#base_url').val()+'ajax/saveClicks';
    else
      var url = $('#base_url').val()+'ajax/removeClicks';
    $.get(url , { url : param.href, type : type} );
  }

  function linkedInClicks(href) {
    var param = { 'href' : href, 'state' : 'on' };
    captureClicks(param, 'li');
  }
</script>