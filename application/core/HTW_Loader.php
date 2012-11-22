<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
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

  /**
   * Extend the default load view function so that we can track if we are in a view currently
   * and escape output from the db if we are in a view
   *
   * @see system/core/Loader
   */
  function view_escaped($view, $vars = array(), $return = false)
  {
    $ci = &get_instance();

    // Clean vars
    switch ($view)
    {
      case 'ajax-response' :
      case 'api/response-json' :
      case 'buffer-output' :
      case 'json-response' :
        // these are excluded from prepare_array_for_view
        break;
      default :
        $vars = prepare_array_for_view($vars);
    }

    $this->view($view, $vars, $return);
  }

  function view($view, $vars = array(), $return = false)
  {
    $ci = &get_instance();
    $folder = $ci->config->getSiteFolder();
    if ($folder != '')
    {
      if ( file_exists(APPPATH.'views/'.$folder.'/'.$view.'.php') )
        $view = $folder.'/'.$view;
    }
    return $this->_ci_load(array('_ci_view' => $view, '_ci_vars' => $this->_ci_object_to_array($vars), '_ci_return' => $return));
  }

  // --------------------------------------------------------------------

  /**
   * This is an exact copy of model(), but a little bit of logic to
   * allow it to handle abstract classes.  If we are trying to load an
   * abstract class, do not attempt to instantiate it.
   */
  public function model($model, $name = '', $db_conn = FALSE)
  {
    if (is_array($model))
    {
      foreach ($model as $class)
      {
        $this->model($class);
      }
      return;
    }

    if ($model === '')
    {
      return;
    }

    $path = '';

    // Is the model in a sub-folder? If so, parse out the filename and path.
    if (($last_slash = strrpos($model, '/')) !== FALSE)
    {
      // The path is in front of the last slash
      $path = substr($model, 0, ++$last_slash);

      // And the model name behind it
      $model = substr($model, $last_slash);
    }

    if (empty($name))
    {
      $name = $model;
    }

    if (in_array($name, $this->_ci_models, TRUE))
    {
      return;
    }

    $CI =& get_instance();
    if (isset($CI->$name))
    {
      show_error('The model name you are loading is the name of a resource that is already being used: '.$name);
    }

    $model = strtolower($model);

    foreach ($this->_ci_model_paths as $mod_path)
    {
      if ( ! file_exists($mod_path.'models/'.$path.$model.'.php'))
      {
        continue;
      }

      if ($db_conn !== FALSE && ! class_exists('CI_DB'))
      {
        if ($db_conn === TRUE)
        {
          $db_conn = '';
        }

        $CI->load->database($db_conn, FALSE, TRUE);
      }

      if ( ! class_exists('CI_Model'))
      {
        load_class('Model', 'core');
      }

      require_once($mod_path.'models/'.$path.$model.'.php');

      $model = ucfirst($model);

      /*
       * begin abstract class detection
       */
      $class = new ReflectionClass($model);
      if ( ! $class->isInstantiable())
      {
        // return here because there is no need to instantiate the model
        return;
      }
      /*
       * end abstract class detection
       */

      $CI->$name = new $model();
      $this->_ci_models[] = $name;
      return;
    }

    // couldn't find the model
    show_error('Unable to locate the model you have specified: '.$model);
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
    if (($last_slash = strrpos($model, '/')) !== false)
    {
      // The path is in front of the last slash
      $path = substr($model, 0, $last_slash + 1);

      // And the model name behind it
      $model = substr($model, $last_slash + 1);
    }

    $ci = &get_instance();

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

  // --------------------------------------------------------------------

  /**
   * Load temporary model
   *
   * This function calls parent::model to load and instantiate a
   * temporary model.  A temporary model is intended to be used
   * immediately after it is requested: no state is assumed, so no
   * external functions should be called that also modify the state of
   * the model.  The exception is for detached models (see explanation
   * below).
   *
   * A temporary model is exactly the same as the default model except
   * that it follows a different naming convention.  The name of the
   * temporary model is tmp_$name.  An object of that name is cached as
   * a member variable inside the global $ci object.
   *
   * The exception is for detached models.  These are created when the
   * $detached parameter is true.  A detached model is a self-contained
   * object that is NOT attached to the global $ci object.
   *
   * A $model object is returned.  This may be a reference to the cached
   * temporary object, or a newly created object.
   *
   * For most cases, unless the object also does a database read,
   * creating a new object does not incur too much of a performance
   * cost.
   * - for 100000 calls using the htw_user model:
   *   0.5 seconds for detached = false
   *   2.2 seconds for detached = true
   * - compare with roughly 1 second for 1000 calls to create and read,
   *   regardless of the value of detached
   *
   * @param string  the name of the class
   * @param mixed  attached of detached mode
   * @param bool  database connection
   * @return object
   */
  public function model_temp($model, $detached = false, $db_conn = false)
  {
    $name = "temp_$model";

    // Slightly optimizing to not even try to create the global instance
    // of the temp object if it already exist, but always create one
    // instance of the temp object so that we know the model has been
    // loaded.
    $ci = &get_instance();
    if ( ! property_exists($ci, $name) )
    {
      $this->model($model, $name, $db_conn);
    }

    if ($detached === true)
    {
      // return a newly created temp object that is independent of the
      // global temp object
      return new $model;
    }
    else
    {
      // return a pointer to the global temp object
      // - modifying the member variables of the returned object will
      //   also modify the member variables of the global temp object
      return $ci->$name;
    }

  }

}

/* End of file Loader.php */
/* Location: ./system/libraries/Loader.php */
