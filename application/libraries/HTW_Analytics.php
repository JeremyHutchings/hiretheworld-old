<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Handle managing & outputting all the analytics stuff.
 *
 * Just returns strings that get output by main.php in the appropriate places.
 * Strings a a mixture of js, html with php stuff and is formatted for output -
 * expect funky quoting and indenting shenanigans.
 */
class htw_analytics {

    public $head_top_code      = '';
    public $head_bottom_code   = '';
    public $body_top_code      = '';
    public $body_bottom_code   = '';

    private $_output_analytics  = false;

    // Setup the Google Analytics tracking codes for our different properties

    private $external_property = false;
    private $google_analytics_property_codes = array();
    private $google_analytics_account_code = '';
    private $kmk = '""';
    private $ci;

    public function __construct() {
      $this->ci = &get_instance();
      // Decide if we should be outputting analytics stuff at all
      // - check to see if $_SERVER variables exist (which they won't
      //   when we're running phpunit)
      // Is set here in head_top & is used by all the other analytics includes.
      $output_analytics_live = ((ENVIRONMENT == 'production') && ($_SERVER['REMOTE_ADDR'] != '24.84.201.210'));
      // $output_analytics_dev = ((ENVIRONMENT == 'development') && ($_SERVER['REMOTE_ADDR'] != '24.84.201.210'));
      $output_analytics_dev  = (isset($_SERVER['QUERY_STRING']) && (strpos($_SERVER['QUERY_STRING'], 'debug-analytics') !== false));

      $this->_output_analytics = $output_analytics_live || $output_analytics_dev;

      // debug
      // $output_analytics_live = true;
      // $output_analytics_dev = true;
      // $this->_output_analytics = true;

      if ($output_analytics_live) {
        $this->kmk = '25170061b584ceb062312fb5ad65df875c30e62f'; // KISSMetrics Live site
      }
      if ($output_analytics_dev) {
        $this->kmk = '8c6c23264e6f706bc7b28fcb45d2a94188f05723'; // KISSMetrics Dev site
      }

      // Use the appropriate tracking code for the current site
      $this->google_analytics_property_codes = $this->ci->config->item('google_analytics_property_codes');
      $http_host = isset($_SERVER['HTTP_X_FORWARDED_HOST']) ? $_SERVER['HTTP_X_FORWARDED_HOST'] : '';

      if (array_key_exists($http_host, $this->google_analytics_property_codes)) {
        $this->google_analytics_account_code = $this->google_analytics_property_codes[$http_host];
        $this->external_property = true;
      } else {
        $this->google_analytics_account_code = $this->google_analytics_property_codes['hiretheworld.com'];
        $this->external_property = false;
      }
    }

    /**
     *
     * Here to makes the $output_analytics property read-only
     *
     * @param  string $var Name of the variable value to get
     * @return boolean     The value of $output_analytics, or false if you asked for anything else
     *
     */
    public function __get ($var) {
      return ($var == 'output_analytics') ? $this->_output_analytics : false;
    }

    /**
     *
     * Returns the analytics stuff intended to be output at the top of the HTML <head> section
     *
     * @param  integer $site Which $config['site'] are we on?
     * @param  string  $path Which $assets['path'] are we on?
     * @return string        Returns a string of analytics code to be output
     *                       at the top of the HTML <head> section
     */
    public function output_head_top($site = 1, $path = '/') {
      $return = '';
      if ($this->_output_analytics) {
        // These can either be same-request, in which case they should be set using $this->head_top_code,
        // or they can be set using flashdata, if you need the data to survive a redirect.
        $flash_head_top_code = $this->ci->session->flashdata('head_top_code');
        if (isset($this->head_top_code) && !empty($this->head_top_code)) { $return .= $this->head_top_code; }
        if (isset($flash_head_top_code) && !empty($flash_head_top_code)) { $return .= $flash_head_top_code; }

        //
        // Output the default head top code which is output on every page
        //
        // Output default KISSMetrics
        //
        $return .= '
          <script type="text/javascript">
          //<![CDATA[
            var _kmq = _kmq || [];
            var _kmk = _kmk || '.$this->kmk.";

            function _kms(u){
              setTimeout(function(){
                var d = document, f = d.getElementsByTagName('script')[0],
                s = d.createElement('script');
                s.type = 'text/javascript'; s.async = true; s.src = u;
                f.parentNode.insertBefore(s, f);
              }, 1);
            }
            _kms('//i.kissmetrics.com/i.js');
            _kms('//doug1izaerwt3.cloudfront.net/' + _kmk + '.1.js');";

        if ($this->ci->auth_user->loggedIn()) {
          $return .= "_kmq.push(['identify', '".$this->ci->auth_user->user_name."']);";
        }
        if ($this->external_property) {
          $return .= "_kmq.push(['record', 'External Property Referral', {'External Site': '".$http_host."'}]);";
        }

        $return .= "
          //]]>
          </script>";

        // Output any site/page specific head top analytics code
        switch ($site) {
          case 1:
            # HiretheWorld
            // Example:
            // switch ($path) {
            //   case '/browse/':
            //     # output /browse specific analytics here
            //     break;

            //   default:
            //     break;
            // }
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

      return $return;
    }

    /**
     *
     * Returns the analytics stuff intended to be output at the bottom of the HTML <head> section
     *
     * @param  integer $site Which $config['site'] are we on?
     * @param  string  $path Which $assets['path'] are we on?
     * @return string        Returns a string of analytics code to be output
     *                       at the bottom of the HTML <head> section
     */
    public function output_head_bottom ($site = 1, $path = '/') {
      $return = '';

      if ($this->_output_analytics) {
        // These can either be same-request, in which case they should be set using $this->head_bottom_code,
        // or they can be set using flashdata, if you need the data to survive a redirect
        $flash_head_bottom_code = $this->ci->session->flashdata('head_bottom_code');
        if (isset($this->head_bottom_code) && !empty($this->head_bottom_code)) { $return .= $this->head_bottom_code; }
        if (isset($flash_head_bottom_code) && !empty($flash_head_bottom_code)) { $return .= $flash_head_bottom_code; }

        //
        // Output the default head bottom code which is output on every page
        //
        // Default Google Analytics
        $return .= "
      <script type=\"text/javascript\">

      var _gaq = _gaq || [];
      _gaq.push(['_setAccount', '".$this->google_analytics_account_code."']);
      _gaq.push(['_trackPageview']);

      (function() {
      var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
      ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
      var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
      })();
      </script>\n";

        // Output any site/page specific head bottom analytics code
        switch ($site) {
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

      return $return;
    }

    /**
     *
     * Returns the analytics stuff intended to be output at the top of the HTML <body> section
     *
     * @param  integer $site Which $config['site'] are we on?
     * @param  string  $path Which $assets['path'] are we on?
     * @return string        Returns a string of analytics code to be output
     *                       at the top of the HTML <body> section
     */
    public function output_body_top ($site = 1, $path = '/') {
      $return = '';
      if ($this->_output_analytics) {
        // These can either be same-request, in which case they should be set using $this->body_top_code,
        // or they can be set using flashdata, if you need the data to survive a redirect
        $flash_body_top_code = $this->ci->session->flashdata('body_top_code');
        if (isset($this->body_top_code) && !empty($this->body_top_code)) { $return = $this->body_top_code; }
        if (isset($flash_body_top_code) && !empty($flash_body_top_code)) { $return = $flash_body_top_code; }

        //
        // Output the default head bottom code which is output on every page
        //

        // Output any site/page specific body top analytics code
        switch ($site) {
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

      return $return;
    }

    /**
     *
     * Returns the analytics stuff intended to be output at the bottom of the HTML <body> section
     *
     * @param  integer $site Which $config['site'] are we on?
     * @param  string  $path Which $assets['path'] are we on?
     * @return string        Returns a string of analytics code to be output
     *                       at the bottom of the HTML <body> section
     */
    public function output_body_bottom ($site = 1, $path = '/') {
      $return = '';
      if ($this->_output_analytics) {
        // These can either be same-request, in which case they should be set using $this->body_top_code,
        // or they can be set using flashdata, if you need the data to survive a redirect
        $flash_body_bottom_code = $this->ci->session->flashdata('body_bottom_code');
        if (isset($this->body_bottom_code) && !empty($this->body_bottom_code)) { $return = $this->body_bottom_code; }
        if (isset($flash_body_bottom_code) && !empty($flash_body_bottom_code)) { $return = $flash_body_bottom_code; }

        //
        // Output the default head bottom code which is output on every page
        //

        // Output any site/page specific body top analytics code
        switch ($site) {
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

      return $return;
    }


  ////////////////////////////////////////////////////////////////////////
  //
  // The following methods return analytics & conversion stuff on-demand to be output by views.
  // Intended to be called from controllers, sometime before they load->view, like this:
  //
  // $this->htw_analytics->body_bottom_code = $this->htw_analytics->get_cc_start_contest_step_2();
  // $this->htw_analytics->body_bottom_code = $this->htw_analytics->get_cc_contest_started($project);
  //
  ////////////////////////////////////////////////////////////////////////


    public function get_cc_start_contest_step_2() {
      // Called during P2P startNewContest(), on step 2
      if ($this->_output_analytics) {
        return '
          <!-- Google Code for "Path to Payment: Step 2" Conversion Page -->
          <script type="text/javascript">
          /* <![CDATA[ */
          var google_conversion_id = 1025899625;
          var google_conversion_language = "en";
          var google_conversion_format = "3";
          var google_conversion_color = "ffffff";
          var google_conversion_label = "aYT2COH4ugMQ6fiX6QM";
          var google_conversion_value = 0;
          /* ]]> */
          </script>
          <script type="text/javascript" src="https://www.googleadservices.com/pagead/conversion.js">
          </script>
          <noscript>
          <div style="display:inline;">
          <img height="1" width="1" style="border-style:none;" alt="" src="https://www.googleadservices.com/pagead/conversion/1025899625/?value=0&amp;label=aYT2COH4ugMQ6fiX6QM&amp;guid=ON&amp;script=0"/>
          </div>
          </noscript>';
      } else {
        return '';
      }
    }

    /**
     *
     * Outputs the analytics/conversion code for Step 3 of the Start a Contest Funnel
     * Also sets the conversion cookie that will be checked at completion.
     * Called during P2P startNewContest(), on step 3
     *
     * @param  object $project The current project
     * @return string          The conversion code/analytics string to be output
     *
     */
    public function get_cc_start_contest_step_3($project) {
      if (!isset($project)) {
        return '';
      }
      if ($this->_output_analytics) {

        $this->ci->load->helper('cookie');
        create_conversion_cookie($project);

        return '
          <!-- Google Code for "Path to Payment: Step 3" Conversion Page -->
          <script type="text/javascript">
          /* <![CDATA[ */
          var google_conversion_id = 1025899625;
          var google_conversion_language = "en";
          var google_conversion_format = "3";
          var google_conversion_color = "ffffff";
          var google_conversion_label = "XopVCIHszAMQ6fiX6QM";
          var google_conversion_value = 0;
          /* ]]> */
          </script>
          <script type="text/javascript" src="http://www.googleadservices.com/pagead/conversion.js">
          </script>
          <noscript>
          <div style="display:inline;">
          <img height="1" width="1" style="border-style:none;" alt="" src="http://www.googleadservices.com/pagead/conversion/1025899625/?value=0&amp;label=XopVCIHszAMQ6fiX6QM&amp;guid=ON&amp;script=0"/>
          </div>
          </noscript>';
      } else {
        return '';
      }
    }

    /**
     *
     * Called during P2P startNewContest(), on step 4
     * @return string The conversion code/analytics string to be output
     *
     */
    public function get_cc_start_contest_step_4() {
      if ($this->_output_analytics) {
        return '
          <!-- Google Code for "Path to Payment: Step 4" Conversion Page -->
          <script type="text/javascript">
          /* <![CDATA[ */
          var google_conversion_id = 1025899625;
          var google_conversion_language = "en";
          var google_conversion_format = "3";
          var google_conversion_color = "ffffff";
          var google_conversion_label = "TkoqCIH7zAMQ6fiX6QM";
          var google_conversion_value = 0;
          /* ]]> */
          </script>
          <script type="text/javascript" src="https://www.googleadservices.com/pagead/conversion.js">
          </script>
          <noscript>
          <div style="display:inline;">
          <img height="1" width="1" style="border-style:none;" alt="" src="https://www.googleadservices.com/pagead/conversion/1025899625/?value=0&amp;label=TkoqCIH7zAMQ6fiX6QM&amp;guid=ON&amp;script=0"/>
          </div>
          </noscript>';
      } else {
        return '';
      }
    }

    /**
     *
     *  Called when viewing a Contest page. Only passes all these checks and actually returns something if you've just
     *  gone through P2P and bought a contest; this will output the conversion js on the first view of the contest page
     *  after the end of P2P.
     *  Cookie is set at Step 3, by $this->get_cc_start_contest_step_3(), above.
     *
     * @param  object $project The current $project that's being viewed
     * @return string          The conversion code/analytics string to be output
     *
     */
    public function get_cc_contest_started($project) {
      if (!isset($project)) {
        return '';
      }
      if ($this->_output_analytics) {
        if
        (
          $project->published() and
          $this->ci->input->cookie('conversion_cookie') and
          pre_ci_decode_decrypt_object( $this->ci->input->cookie('conversion_cookie') ) and
          pre_ci_decode_decrypt_object( $this->ci->input->cookie('conversion_cookie') )->id === $project->id
        )
        {
          $this->ci->load->helper('cookie');
          expire_conversion_cookie( $project );
          return '
            <!-- Google Code for "Purchase" Conversion Page -->
            <script type="text/javascript">
            /* <![CDATA[ */
            var google_conversion_id = 1025899625;
            var google_conversion_language = "en";
            var google_conversion_format = "3";
            var google_conversion_color = "ffffff";
            var google_conversion_label = "TNebCInEsgEQ6fiX6QM";
            var google_conversion_value = '.$project->fees().';
            /* ]]> */
            </script>
            <script type="text/javascript" src="https://www.googleadservices.com/pagead/conversion.js">
            </script>
            <noscript>
            <div style="display:inline;">
            <img height="1" width="1" style="border-style:none;" alt="" src="https://www.googleadservices.com/pagead/conversion/1025899625/?value='.$project->fees().'&amp;label=TNebCInEsgEQ6fiX6QM&amp;guid=ON&amp;script=0"/>
            </div>
            </noscript>';
        } else {
          return '';
        }
      } else {
        return '';
      }
    }

    /**
     *
     * Called at the end of the freelance funnel, from controllers/freelance/jobs.php->pay()
     *
     * @param  object $job_object The job that's just been started
     * @return string             The analytics/conversion code to be output
     *
     */
    public function get_cc_job_started($job_object) {
      if (!isset($job_object)) {
        return '';
      }
      if ($this->_output_analytics) {
        $budget = ($job_object->budget) ? $job_object->budget : 0;
        return '
          <!-- Google Code for Purchase Conversion Page -->
          <script type="text/javascript">
          /* <![CDATA[ */
          var google_conversion_id = 1025899625;
          var google_conversion_language = "en";
          var google_conversion_format = 3;
          var google_conversion_color = "ffffff";
          var google_conversion_label = "TNebCInEsgEQ6fiX6QM";
          if ($job_object->budget) {
            var google_conversion_value = '.$budget.';
          }
          /* ]]> */
          </script>
          <script type="text/javascript" src="https://www.googleadservices.com/pagead/conversion.js">
          </script>
          <noscript>
          <div style="display:inline;">
          <img height="1" width="1" style="border-style:none;" alt="" src="https://www.googleadservices.com/pagead/conversion/1025899625/?value='.$budget.'&label=TNebCInEsgEQ6fiX6QM&amp;guid=ON&amp;script=0"/>
          </div>
          </noscript>';
      } else {
        return '';
      }
    }

}

?>