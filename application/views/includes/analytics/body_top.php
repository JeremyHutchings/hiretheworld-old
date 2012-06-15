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
    $body_top_code = $this->session->flashdata('body_top_code');
    if ($body_top_code) {
      echo $body_top_code;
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