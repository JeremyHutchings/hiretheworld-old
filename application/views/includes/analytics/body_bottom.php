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
    // These can either be same-request, in which case they should be set using the $head_top_code variable,
    // or they can be set using flashdata, if you need the data to surivive a redirect
    $flash_body_bottom_code = $this->session->flashdata('body_bottom_code');
    if (isset($assets['body_bottom_code']) && !empty($assets['body_bottom_code'])) { echo $assets['body_bottom_code']; }
    if (isset($flash_body_bottom_code) && !empty($flash_body_bottom_code)) { echo $flash_body_bottom_code; }

    // Output the default body bottom code which is output on every page
    ?>
      <!-- Google Code for Design contest landing page -->
      <!-- Remarketing tags may not be associated with personally identifiable information or placed on pages related to sensitive categories. For instructions on adding this tag and more information on the above requirements, read the setup guide: google.com/ads/remarketingsetup -->
      <script type="text/javascript">
        /* <![CDATA[ */
        var google_conversion_id = 1025899625;
        var google_conversion_label = "1AWaCImQ9AIQ6fiX6QM";
        var google_custom_params = window.google_tag_params;
        var google_remarketing_only = true;
        /* ]]> */
      </script>
        <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
      </script>
      <noscript>
        <div style="display:inline;">
          <img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/1025899625/?value=0&amp;label=1AWaCImQ9AIQ6fiX6QM&amp;guid=ON&amp;script=0"/>
        </div>
      </noscript>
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