<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * CodeIgniter
 *
 * An open source application development framework for PHP 4.3.2 or newer
 *
 * @package   CodeIgniter
 * @author    ExpressionEngine Dev Team
 * @copyright Copyright (c) 2008 - 2009, EllisLab, Inc.
 * @license   http://codeigniter.com/user_guide/license.html
 * @link    http://codeigniter.com
 * @since   Version 1.0
 * @filesource
 */

// ------------------------------------------------------------------------

/**
 * Loader Class
 *
 * Loads views and files
 *
 * @package   CodeIgniter
 * @subpackage  Libraries
 * @author    ExpressionEngine Dev Team
 * @category  Loader
 * @link    http://codeigniter.com/user_guide/libraries/loader.html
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

  // --------------------------------------------------------------------

  /**
   * Load model only - do NOT instantiate it
   *
   * This function lets users load models only WITHOUT instantiation.
   * Use the same path logic as the CI model() function.
   *
   * @param string  the name of the class
   * @return  void
   */
  public function model_only($model)
  {
    if ($model === '')
    {
      return;
    }
    elseif (is_array($model))
    {
      foreach ($model as $babe)
      {
        $this->model_only($babe);
      }
      return;
    }

    $path = '';

    // Is the model in a sub-folder? If so, parse out the filename and path.
    if (($last_slash = strrpos($model, '/')) !== FALSE)
    {
      // The path is in front of the last slash
      $path = substr($model, 0, $last_slash + 1);

      // And the model name behind it
      $model = substr($model, $last_slash + 1);
    }

    $CI =& get_instance();

    $model = strtolower($model);

    foreach ($this->_ci_model_paths as $mod_path)
    {
      if ( ! file_exists($mod_path.'models/'.$path.$model.'.php'))
      {
        continue;
      }

      if ( ! class_exists('CI_Model'))
      {
        load_class('Model', 'core');
      }

      require_once($mod_path.'models/'.$path.$model.'.php');

      return;
    }

    // couldn't find the model
    show_error('Unable to locate the model you have specified: '.$model);
  }

}

/* End of file Loader.php */
/* Location: ./system/libraries/Loader.php */
