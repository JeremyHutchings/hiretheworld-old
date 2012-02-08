<?
  ///////////////////////////////////////////////////////////
  //
  //
  //    BODY BOTTOM: Analytics JS code
  //
  //    Will be output just before </body>
  //
  //
  ///////////////////////////////////////////////////////////

  if ($output_analytics) {
    // Output any conversion codes or events set by controllers
    if ($assets['body_bottom_code']) {
      echo $assets['body_bottom_code'];
    }

    // Output the default body bottom code which is output on every page
    // Default Google Analytics
    ?>
      <script type="text/javascript">

      var _gaq = _gaq || [];
      _gaq.push(['_setAccount', 'UA-16971460-2']);
      _gaq.push(['_trackPageview']);

      (function() {
      var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
      ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
      var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
      })();
      </script>
    <?

    // Output any site/page specific body bottom analytics code
    switch ($assets['site']) {
      case 1:
        # HiretheWorld
        break;
      case 2:
        # Design Contests
        break;
      case 3:
        # Freelance
        switch ($assets['path']) {
          case 'freelance/jobs/create':
            // Output Clicktale bottom part
            ?>
              <!-- ClickTale Bottom part -->
              <div id="ClickTaleDiv" style="display: none;"></div>
              <script type='text/javascript'>
              document.write(unescape("%3Cscript%20src='"+
               (document.location.protocol=='https:'?
                'https://clicktale.pantherssl.com/':
                'http://s.clicktale.net/')+
               "WRc9.js'%20type='text/javascript'%3E%3C/script%3E"));
              </script>
              <script type="text/javascript">
              ClickTaleFetchFromWithCookies.setFromCookie(/^ci_session.*/);
              ClickTaleFetchFromWithCookies.setFromCookie(/^htw_.*/);
              ClickTaleFetchFrom = ClickTaleFetchFromWithCookies.constructFetchFromUrl();
              var ClickTaleSSL=1;
              if(typeof ClickTale=='function') ClickTale(4252,1,"www09");
              </script>
              <!-- ClickTale end of Bottom part -->
            <?
            break;
        }
        break;
      case 4:
        # Idea Contests
        break;
      case 5:
        # Viral Contests
        break;

      default:
        # Huh?
        break;
    }
  }
?>