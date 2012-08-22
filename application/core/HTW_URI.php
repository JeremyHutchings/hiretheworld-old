<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * CodeIgniter
 *
 * An open source application development framework for PHP 5.2.4 or newer
 *
 * NOTICE OF LICENSE
 *
 * Licensed under the Open Software License version 3.0
 *
 * This source file is subject to the Open Software License (OSL 3.0) that is
 * bundled with this package in the files license.txt / license.rst.  It is
 * also available through the world wide web at this URL:
 * http://opensource.org/licenses/OSL-3.0
 * If you did not receive a copy of the license and are unable to obtain it
 * through the world wide web, please send an email to
 * licensing@ellislab.com so we can send you a copy immediately.
 *
 * @package   CodeIgniter
 * @author    EllisLab Dev Team
 * @copyright Copyright (c) 2008 - 2012, EllisLab, Inc. (http://ellislab.com/)
 * @license   http://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 * @link    http://codeigniter.com
 * @since   Version 1.0
 * @filesource
 */

/**
 * URI Class
 *
 * Parses URIs and determines routing
 *
 * @package   CodeIgniter
 * @subpackage  Libraries
 * @category  URI
 * @author    EllisLab Dev Team
 * @link    http://codeigniter.com/user_guide/libraries/uri.html
 */
class HTW_URI extends CI_URI {

  /**
   * Set the URI String
   *
   * To support the HTW .htaccess file, particularly with the https
   * exceptions, we need to make sure that each uri_string ends with
   * a trailing '/'.
   *
   * @param   string
   * @return  void
   */
  protected function _set_uri_string($str)
  {
    // Filter out control characters
    $str = remove_invisible_characters($str, FALSE);

    // make sure that each uri ends with a slash
    $str = rtrim($str, '/') . '/';

    // If the URI contains only a slash we'll kill it
    $this->uri_string = ($str === '/') ? '' : $str;
  }

}

/* End of file URI.php */
/* Location: ./system/core/URI.php */