<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 *
 * Extends Exceptions library
 *
 */
class HTW_Exceptions extends CI_Exceptions {

  /**
   * Constructor
   *
   */
  public function __construct() {
    parent::__construct();
  }

  // --------------------------------------------------------------------

  /**
   * 404 Page Not Found Handler
   *
   * @access  private
   * @param string
   * @return  string
   */
  function show_404($page = '') // 404 errors
  {
    $code = '404';
    $text = 'Page not found';
    $host = $_SERVER['HTTP_HOST'];

    $server_protocol = (isset($_SERVER['SERVER_PROTOCOL'])) ? $_SERVER['SERVER_PROTOCOL'] : FALSE;

    if (substr(php_sapi_name(), 0, 3) == 'cgi')
    {
       header("Status: {$code} {$text}", TRUE);
    }
    elseif ($server_protocol == 'HTTP/1.1' OR $server_protocol == 'HTTP/1.0')
    {
       header($server_protocol." {$code} {$text}", TRUE, $code);
    }
    else
    {
       header("HTTP/1.1 {$code} {$text}", TRUE, $code);
    }

    $content = '<title>404 Page not found</title>';
    $content .= '<style type="text/css" media="screen, projection">';
    $content .= '@import url('.HTW.'system/application/css/HTW/screen.css'.');';
    $content .= '@import url('.HTW.'system/application/css/HTW/custom.css'.');';
    $content .= '</style>';

    $content .= '<div id="missing-container" class="center">';
    $content .= '<h4 class="missing-header">Well, this is strange...</h4>';
    $content .= '<h1 class="missing-header">The page is missing!</h1>';
    $content .= '<h4>We swear we don\'t know what happened, but<br>you can return to the <a href="'.HTW.'">homepage here</a>.</h4>';
    $content .= '</div>';

    echo $content;
    exit;
  }

}
?>
