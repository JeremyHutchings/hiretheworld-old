<?
  ///////////////////////////////////////////////////////////
  //
  //
  //    BODY TOP: Analytics JS code
  //
  //    Will be output just after <body>
  //
  //
  ///////////////////////////////////////////////////////////

  if ($output_analytics) {
    // Output any conversion codes or events set by controllers
    if ($assets['body_top_code']) {
      echo $assets['body_top_code'];
    }

    // Output the default body top code which is output on every page

    // Output any site/page specific body top analytics code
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
            // Output Clicktale top part
            ?>
              <!-- ClickTale Top part -->
              <script type="text/javascript">
              var WRInitTime=(new Date()).getTime();
              </script>
              <!-- ClickTale end of Top part -->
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