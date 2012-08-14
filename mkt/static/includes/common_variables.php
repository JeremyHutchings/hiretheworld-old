    <?
      //////////////////////////////////////////////////////////////////
      //
      //  This file needs to set any 'global' variables that will be used in /mkt
      //  DO NOT OUTPUT ANYTHING - no echoing in here - just set variables
      //
      //////////////////////////////////////////////////////////////////

      // no trailing slashes, bitchez.
      $img_locations = array(
        'local' => '/mkt/images',
        's3' => 'https://s3.amazonaws.com/htw-mkt/images',
        'cloudfront' => 'https://ddx0up2kmekjw.cloudfront.net/images'
      );

      $css_locations = array(
        'local' => '/mkt/css',
        's3' => 'https://s3.amazonaws.com/htw-mkt/css',
        'cloudfront' => 'https://ddx0up2kmekjw.cloudfront.net/css'
      );

      $js_locations = array(
        'local' => '/mkt/js',
        's3' => 'https://s3.amazonaws.com/htw-mkt/js',
        'cloudfront' => 'https://ddx0up2kmekjw.cloudfront.net/js'
      );

      //////////////////////////////////////////////////////////////////
      //
      //  Set these to choose which source location to fetch things from.
      //  Will be used throughout the mkt wrapper for image loading.
      //
      //  todo:
      //  Currently not used by images loaded in css files,
      //  just those loaded in PHP files.
      //  If you switch the css files be to loaded from non-local,
      //  it breaks because image paths in the css are relative.
      //
      //////////////////////////////////////////////////////////////////

      if(ENVIRONMENT == 'production' || ENVIRONMENT == 'development')
      {
        $img_path = $img_locations['cloudfront'];
        $css_path = $css_locations['local'];
        $js_path  =  $js_locations['cloudfront'];
      }
      else
      {
        $img_path = $img_locations['cloudfront'];
        $css_path = $css_locations['local'];
        $js_path = $js_locations['cloudfront'];
      }

      // Build the description meta-tag.
      $common_description_freelance = "HiretheWorld is a global service marketplace that allows businesses and individuals to hire, manage, and pay remote freelancers or teams. Start a project for free and hire professionals from over 100 countries.";
      $common_description_contests = "HiretheWorld is an online marketplace allowing you to host creative contests, where thousands of freelancers compete to create design, naming and video results you&#8217;ll love, guaranteed.";

      $corp_microdata = 'itemscope="itemscope" itemType="http://schema.org/Corporation"';

      // inject $current into the variable space if it isn't set
      if ( ! isset($current) )
      {
        $current = 'browse';

        // overrides according to request uri
        $uri = $_SERVER['REQUEST_URI'];
        if (preg_match('/^\/blog_integration\//', $uri))
        {
          $current = 'blog';
        }

      }

      // Set the page meta description
      if (isset($common_description) && $common_description == false) {
        $page_description = $page_description;
      } else {
        switch ($current) {
          case 'freelance':
            $page_description = $page_description.' '.$common_description_freelance;
          break;

          case 'home':
            $page_description = $page_description;

          default:
            $page_description = $page_description.' '.$common_description_contests;
          break;
        }
      }

    ?>
