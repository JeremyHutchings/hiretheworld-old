<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * CodeIgniter
 *
 * An open source application development framework for PHP 4.3.2 or newer
 *
 * @package		CodeIgniter
 * @author		ExpressionEngine Dev Team
 * @copyright	Copyright (c) 2008 - 2009, EllisLab, Inc.
 * @license		http://codeigniter.com/user_guide/license.html
 * @link		http://codeigniter.com
 * @since		Version 1.0
 * @filesource
 */

// ------------------------------------------------------------------------

/**
 * Loader Class
 *
 * Loads views and files
 *
 * @package		CodeIgniter
 * @subpackage	Libraries
 * @author		ExpressionEngine Dev Team
 * @category	Loader
 * @link		http://codeigniter.com/user_guide/libraries/loader.html
 */
class HTW_Loader extends CI_Loader {
	
	function view($view, $vars = array(), $return = FALSE)
	{
    $CI = &get_instance();
    $folder = $CI->config->getSiteFolder();
    if ($folder != '')
    {
  		if ( file_exists(APPPATH.'views/'.$folder.'/'.$view.EXT) )
        $view = $folder.'/'.$view;
    }
		return $this->_ci_load(array('_ci_view' => $view, '_ci_vars' => $this->_ci_object_to_array($vars), '_ci_return' => $return));
	}
		
}

/* End of file Loader.php */
/* Location: ./system/libraries/Loader.php */
