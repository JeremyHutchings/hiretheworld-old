<?
  ///////////////////////////////////////////////////////////
  //
  //
  //    HEAD TOP: Analytics JS code
  //
  //    Will be output just after <head>
  //
  //
  ///////////////////////////////////////////////////////////

  // Decide if we should be outputting analytics stuff at all
  // Is set here in head_top & is used by all the other analytics includes.
  $output_analytics = ($_SERVER['REMOTE_ADDR'] != '24.84.201.210' && ENVIRONMENT == 'production' );
  // debug
  // $output_analytics = true;
  // echo $assets['site'];
  // echo $assets['path'];

  if ($output_analytics) {
    // Output any conversion codes or events set by controllers
    $head_top_code = $this->session->flashdata('head_top_code');
    if ($head_top_code) {
      echo $head_top_code;
    }

    // Output the default head top code which is output on every page
    // Output default KISSMetrics
    ?>
      <script type="text/javascript">
      //<![CDATA[
        var _kmq = _kmq || [];
        function _kms(u){
          setTimeout(function(){
            var s = document.createElement('script'); var f = document.getElementsByTagName('script')[0]; s.type = 'text/javascript'; s.async = true;
            s.src = u; f.parentNode.insertBefore(s, f);
          }, 1);
        }
        _kms('//i.kissmetrics.com/i.js');_kms('//doug1izaerwt3.cloudfront.net/25170061b584ceb062312fb5ad65df875c30e62f.1.js');
        <? if ($this->auth_user->loggedIn()): ?>
        _kmq.push(['identify', '<?= $this->auth_user->user_name?>']);
        <? endif ?>
      //]]>
      </script>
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