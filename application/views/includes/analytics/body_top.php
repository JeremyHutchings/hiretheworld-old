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
    // Output the default body top code which is output on every page

    // Currently, none

    // Output any site/page specific body top analytics code
    switch ($assets['site']) {
      case 1:
        # HiretheWorld
        switch ($assets['path']) {
          case 'users/register':
            echo 'Hello body top';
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