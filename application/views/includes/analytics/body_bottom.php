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
    // Output any conversion codes or events set by controllers
    $body_bottom_code = $this->session->flashdata('body_bottom_code');
    if ($body_bottom_code) {
        echo $body_bottom_code;
    }

    // Output the default body bottom code which is output on every page

    // Output any site/page specific body bottom analytics code
    switch ($assets['site']) {
      case 1:
        # HiretheWorld
        // If we hit the hire me page, we will consider this a converstion for unbounce
        if( $assets['path'] == 'users/profile' && $this->input->get('hire') !== false)
        {
      ?>
        <!-- Unbounce External Tracking Script -->
        <script type="text/javascript">
          var _ubaq = _ubaq || [];
          _ubaq.push(['trackGoal', 'convert']);

          (function() {
          var ub_script = document.createElement('script');
          ub_script.type = 'text/javascript';
          ub_script.src =
            ('https:' == document.location.protocol ? 'https://' : 'http://') +
            'd3pkntwtp2ukl5.cloudfront.net/uba.js';
          var s = document.getElementsByTagName('script')[0];
          s.parentNode.insertBefore(ub_script, s);
          }) ();
        </script>
      <?
        }
        break;

      case 2:
        # Design Contests
        // If we hit path to payment, we will consider this a converstion for unbounce
        if( $assets['path'] == 'projects/newProjectPPC' || $assets['path'] == 'projects/newProject')
        {
      ?>
        <!-- Unbounce External Tracking Script -->
        <script type="text/javascript">
          var _ubaq = _ubaq || [];
          _ubaq.push(['trackGoal', 'convert']);

          (function() {
          var ub_script = document.createElement('script');
          ub_script.type = 'text/javascript';
          ub_script.src =
            ('https:' == document.location.protocol ? 'https://' : 'http://') +
            'd3pkntwtp2ukl5.cloudfront.net/uba.js';
          var s = document.getElementsByTagName('script')[0];
          s.parentNode.insertBefore(ub_script, s);
          }) ();
        </script>
      <?
        }
        break;
      case 3:
        # Freelance
        // If we land on starting a project we will consider this as a conversion for unbounce
        if( $assets['path'] == 'freelance/jobs/create' || $assets['path'] == 'freelance/jobs/new_job' )
        {
      ?>
        <!-- Unbounce External Tracking Script -->
        <script type="text/javascript">
          var _ubaq = _ubaq || [];
          _ubaq.push(['trackGoal', 'convert']);

          (function() {
          var ub_script = document.createElement('script');
          ub_script.type = 'text/javascript';
          ub_script.src =
            ('https:' == document.location.protocol ? 'https://' : 'http://') +
            'd3pkntwtp2ukl5.cloudfront.net/uba.js';
          var s = document.getElementsByTagName('script')[0];
          s.parentNode.insertBefore(ub_script, s);
          }) ();
        </script>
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