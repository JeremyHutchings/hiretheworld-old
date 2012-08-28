<?
  ///////////////////////////////////////////////////////////
  //
  //
  //    HEAD TOP: Analytics JS code
  //
  //    Will be output just after <head>
  //
  //    All Global analytics logic/flags, etc... should probably go in this file
  //
  //
  ///////////////////////////////////////////////////////////

  // Decide if we should be outputting analytics stuff at all
  // Is set here in head_top & is used by all the other analytics includes.
  $output_analytics     = ($_SERVER['REMOTE_ADDR'] != '24.84.201.210' && ENVIRONMENT == 'production' );
  $output_analytics_dev = ($_SERVER['REMOTE_ADDR']  = '24.84.201.210' && ENVIRONMENT == 'development' );

  // debug
  // $output_analytics = true;
  // $output_analytics_dev = false;
  // echo $assets['site'];
  // echo $assets['path'];
  // echo $_SERVER['SERVER_NAME'];
  // echo $_SERVER['HTTP_X_FORWARDED_HOST'];

  // Setup the Google Analytics tracking codes for our different properties
  $external_property = false;
  $google_analytics_property_codes = array(
    'hiretheworld.com'              => 'UA-16971460-2',
    'bookcoverdesign.me'            => 'UA-16971460-6',
    'designyourownbook.org'         => 'UA-16971460-7',
    'howcanimakeabookcover.com'     => 'UA-16971460-8',
    'howtomakeabook.org'            => 'UA-16971460-9',
    'makeyourownbook.ca'            => 'UA-16971460-10',
    'bookdesigners.org'             => 'UA-16971460-11',
    'howtodesignabookcover.org'     => 'UA-16971460-12',
    'howcanimakeabookcover.com'     => 'UA-16971460-13'
  );
  // Use the appropriate tracking code for the current site
  $http_host = isset($_SERVER['HTTP_X_FORWARDED_HOST']) ? $_SERVER['HTTP_X_FORWARDED_HOST'] : '';

  if (array_key_exists($http_host, $google_analytics_property_codes)) {
    $google_analytics_account_code = $google_analytics_property_codes[$http_host];
    $external_property = true;
  } else {
    $google_analytics_account_code = $google_analytics_property_codes['hiretheworld.com'];
    $external_property = false;
  }

  if ($output_analytics_dev) {
  ?>
    <script type="text/javascript">
    //<![CDATA[
      var _kmq = _kmq || [];
      <? if (ENVIRONMENT == 'development'): ?>var _kmk = _kmk || '8c6c23264e6f706bc7b28fcb45d2a94188f05723';<? endif ?>

      function _kms(u){
        setTimeout(function(){
          var d = document, f = d.getElementsByTagName('script')[0],
          s = d.createElement('script');
          s.type = 'text/javascript'; s.async = true; s.src = u;
          f.parentNode.insertBefore(s, f);
        }, 1);
      }
      _kms('//i.kissmetrics.com/i.js');
      _kms('//doug1izaerwt3.cloudfront.net/' + _kmk + '.1.js');

      <? if ($this->auth_user->loggedIn()): ?>_kmq.push(['identify', '<?= $this->auth_user->user_name?>']);
      <? endif ?>
    //]]>
    </script>
  <?
  }

  if ($output_analytics) {
    // Output any conversion codes or events set by controllers
    //
    // These can either be same-request, in which case they should be set using the $head_top_code variable,
    // or they can be set using flashdata, if you need the data to surivive a redirect

    $flash_head_top_code = $this->session->flashdata('head_top_code');
    if (isset($assets['head_top_code']) && !empty($assets['head_top_code'])) { echo $assets['head_top_code']; }
    if (isset($flash_head_top_code) && $flash_head_top_code) { echo $flash_head_top_code; }

    // Output the default head top code which is output on every page
    // Output default KISSMetrics
    ?>
      <script type="text/javascript">
      //<![CDATA[
        var _kmq = _kmq || [];
        <? if (ENVIRONMENT == 'production'): ?>var _kmk = _kmk || '25170061b584ceb062312fb5ad65df875c30e62f';<? endif ?>

        function _kms(u){
          setTimeout(function(){
            var d = document, f = d.getElementsByTagName('script')[0],
            s = d.createElement('script');
            s.type = 'text/javascript'; s.async = true; s.src = u;
            f.parentNode.insertBefore(s, f);
          }, 1);
        }
        _kms('//i.kissmetrics.com/i.js');
        _kms('//doug1izaerwt3.cloudfront.net/' + _kmk + '.1.js');

        <? if ($this->auth_user->loggedIn()): ?>_kmq.push(['identify', '<?= $this->auth_user->user_name?>']);
        <? endif ?>
        <? if ($external_property): ?>_kmq.push(['record', 'External Property Referral', {'External Site': '<?=$http_host?>'}]);
        <? endif ?>
      //]]>
      </script>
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

    // Output any site/page specific head top analytics code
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