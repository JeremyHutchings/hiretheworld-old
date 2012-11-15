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
    // These can either be same-request, in which case they should be set using $this->htw_analytics->body_top_code,
    // or they can be set using flashdata, if you need the data to surivive a redirect
    $flash_body_top_code = $this->session->flashdata('body_top_code');
    if (isset($this->htw_analytics->body_top_code) && !empty($this->htw_analytics->body_top_code)) { echo $this->htw_analytics->body_top_code; }
    if (isset($flash_body_top_code) && !empty($flash_body_top_code)) { echo $flash_body_top_code; }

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