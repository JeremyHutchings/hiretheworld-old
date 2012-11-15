<?
  ///////////////////////////////////////////////////////////
  //
  //
  //    HEAD BOTTOM: Analytics JS code
  //
  //    Will be output just before </head>
  //
  //
  ///////////////////////////////////////////////////////////

  if ($output_analytics) {
    // These can either be same-request, in which case they should be set using $this->htw_analytics->head_bottom_code,
    // or they can be set using flashdata, if you need the data to surivive a redirect
    $flash_head_bottom_code = $this->session->flashdata('head_bottom_code');
    if (isset($this->htw_analytics->head_bottom_code) && !empty($this->htw_analytics->head_bottom_code)) { echo $this->htw_analytics->head_bottom_code; }
    if (isset($flash_head_bottom_code) && !empty($flash_head_bottom_code)) { echo $flash_head_bottom_code; }

    // Output the default head bottom code which is output on every page
    // Default Google Analytics
    ?>
      <script type="text/javascript">

      var _gaq = _gaq || [];
      _gaq.push(['_setAccount', '<?=$google_analytics_account_code?>']);
      _gaq.push(['_trackPageview']);

      (function() {
      var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
      ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
      var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
      })();
      </script>
    <?

    // Output any site/page specific head bottom analytics code
    switch ($assets['site']) {
      case 1:
        # HiretheWorld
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