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
  $output_analytics_dev = ($_SERVER['REMOTE_ADDR'] = '24.84.201.210' && ENVIRONMENT == 'development' );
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
      //]]>
      </script>
    <?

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

    // Output any site/page specific head top analytics code
    switch ($assets['site']) {
      case 1:
        # HiretheWorld
        // If we're looking at a skills landing page
        // and it's NOT the wordpress landing page
        // then output the GWO code
        if( $assets['path'] == 'scalable-content/createPage' && !empty($keyword) && strtolower($keyword) != 'wordpress' )
        {
      ?>
          <!-- Google Website Optimizer Control Script -->
          <script>
          function utmx_section(){}function utmx(){}
          (function(){var k='0501534144',d=document,l=d.location,c=d.cookie;function f(n){
          if(c){var i=c.indexOf(n+'=');if(i>-1){var j=c.indexOf(';',i);return escape(c.substring(i+n.
          length+1,j<0?c.length:j))}}}var x=f('__utmx'),xx=f('__utmxx'),h=l.hash;
          d.write('<sc'+'ript src="'+
          'http'+(l.protocol=='https:'?'s://ssl':'://www')+'.google-analytics.com'
          +'/siteopt.js?v=1&utmxkey='+k+'&utmx='+(x?x:'')+'&utmxx='+(xx?xx:'')+'&utmxtime='
          +new Date().valueOf()+(h?'&utmxhash='+escape(h.substr(1)):'')+
          '" type="text/javascript" charset="utf-8"></sc'+'ript>')})();
          </script>
          <!-- End of Google Website Optimizer Control Script -->
          <!-- Google Website Optimizer Tracking Script -->
          <script type="text/javascript">
            var _gaq = _gaq || [];
            _gaq.push(['gwo._setAccount', 'UA-16971460-1']);
            _gaq.push(['gwo._trackPageview', '/0501534144/test']);
            (function() {
              var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
              ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
              var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
            })();
          </script>
          <!-- End of Google Website Optimizer Tracking Script -->
      <?
        }
        // If we hit the hire me page,
        // we will consider this a converstion
        elseif( $assets['path'] == 'users/profile' && $this->input->get('hire') !== false )
        {
      ?>
        <!-- Google Website Optimizer Tracking Script -->
        <script type="text/javascript">
          var _gaq = _gaq || [];
          _gaq.push(['gwo._setAccount', 'UA-16971460-1']);
          _gaq.push(['gwo._trackPageview', '/0501534144/goal']);
          (function() {
            var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
            ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
            var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
          })();
        </script>
        <!-- End of Google Website Optimizer Tracking Script -->
      <?
        }
        break;
      case 2:
        # Design Contests
        break;
      case 3:
        # Freelance
        // If we land on starting a project
        // We will consider this as a conversion
        if( $assets['path'] == 'freelance/jobs/create' )
        {
      ?>
        <!-- Google Website Optimizer Tracking Script -->
        <script type="text/javascript">
          var _gaq = _gaq || [];
          _gaq.push(['gwo._setAccount', 'UA-16971460-1']);
          _gaq.push(['gwo._trackPageview', '/0501534144/goal']);
          (function() {
            var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
            ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
            var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
          })();
        </script>
        <!-- End of Google Website Optimizer Tracking Script -->
      <?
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