<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * CodeIgniter
 *
 * An open source application development framework for PHP 4.3.2 or newer
 *
 * @package    CodeIgniter
 * @author    ExpressionEngine Dev Team
 * @copyright  Copyright (c) 2008 - 2009, EllisLab, Inc.
 * @license    http://codeigniter.com/user_guide/license.html
 * @link    http://codeigniter.com
 * @since    Version 1.0
 * @filesource
 */

// ------------------------------------------------------------------------

/**
 * Router Class
 *
 * Parses URIs and determines routing
 *
 * @package    CodeIgniter
 * @subpackage  Libraries
 * @author    ExpressionEngine Dev Team
 * @category  Libraries
 * @link    http://codeigniter.com/user_guide/general/routing.html
 */
class HTW_Router extends CI_Router {

  /**
   * Constructor
   */
  function __construct()
  {
    parent::__construct();
  }

  function _validate_request($segments)
  {
    if (count($segments) == 0)
    {
      return $segments;
    }

    // Does the requested controller exist in the root folder?
    if (file_exists(APPPATH.'controllers/'.$segments[0].'.php'))
    {
      return $segments;
    }

    // Is the controller in a sub-folder?
    if (is_dir(APPPATH.'controllers/'.$segments[0]))
    {
      // Set the directory and remove it from the segment array
      $this->set_directory($segments[0]);
      $segments = array_slice($segments, 1);

      if (count($segments) > 0)
      {
        // Does the requested controller exist in the sub-folder?
        if ( ! file_exists(APPPATH.'controllers/'.$this->fetch_directory().$segments[0].'.php'))
        {
          show_404($this->fetch_directory().$segments[0]);
        }
      }
      else
      {
        // Is the method being specified in the route?
        if (strpos($this->default_controller, '/') !== FALSE)
        {
          $x = explode('/', $this->default_controller);

          $this->set_class($x[0]);
          $this->set_method($x[1]);
        }
        else
        {
          $this->set_class($this->default_controller);
          $this->set_method('index');
        }

        // Does the default controller exist in the sub-folder?
        if ( ! file_exists(APPPATH.'controllers/'.$this->fetch_directory().$this->default_controller.'.php'))
        {
          $this->directory = '';
          return array();
        }

      }

      return $segments;
    }

    require_once BASEPATH.'database/DB.php';
    $db = &DB();

    $dynamic_route = $db->where( array('uri'=>$segments[0],'app_name'=>APPNAME) )->get('dynamic_routes');

    if( $dynamic_route->num_rows() == 1 )
    {
      $parameters = $segments;
      $dynamic_route = $dynamic_route->row();
      $segments[0] = $dynamic_route->controller;
      $segments[1] = $dynamic_route->method;
      $segments = array_merge($segments,$parameters);
      return $segments;
    }

    // If we've gotten this far it means that the URI does not correlate to a valid
    // controller class.  We will now see if there is an override
    if ( ! empty($this->routes['404_override']))
    {
      $x = explode('/', $this->routes['404_override']);

      $this->set_class($x[0]);
      $this->set_method(isset($x[1]) ? $x[1] : 'index');

      return $x;
    }

    // Nothing else to do at this point but show a 404
    show_404($segments[0]);
  }

}
// END Router Class

/* End of file Router.php */
/* Location: ./system/libraries/Router.php */
