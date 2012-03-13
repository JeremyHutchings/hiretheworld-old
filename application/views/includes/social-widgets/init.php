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
      captureClicks(response, 'fb' );
    });

    FB.Event.subscribe('edge.remove', function(response) {
      captureClicks(response, 'fb' );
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
<script>!function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0];if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src="//platform.twitter.com/widgets.js";fjs.parentNode.insertBefore(js,fjs);}}(document,"script","twitter-wjs");</script>

<? // Capturing Clicks ?>
<script>
  function captureClicks( link, type) {
    var url = $('#base_url').val()+'ajax/saveClicks';
    $.get(url , { url : link, type : type} );
  }
  function removeClicks( url, clicker_id, current_page ) {
    var ref = '<?= $this->session->userdata('social_ref'); ?>';
    alert(url + clicker_id + current_page);
  }
</script>