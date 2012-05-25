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
    // Output any conversion codes or events set by controllers
    $head_bottom_code = $this->session->flashdata('head_bottom_code');
    if ($head_bottom_code) {
      echo $head_bottom_code;
    }

    // Output the default head bottom code which is output on every page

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