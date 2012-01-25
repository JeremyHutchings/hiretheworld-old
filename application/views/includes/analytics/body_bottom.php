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
        switch ($assets['path']) {
          case 'users/register':
            echo 'Hello body bottom';
            break;
        }
        break;
      case 2:
        # Design Contests
        break;
      case 3:
        # Freelance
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