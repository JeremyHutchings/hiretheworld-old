<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

  /**
   * HTW_encoding_helper.php
   *
   * All classes to do with encoding should be placed here.  Note that
   * this is a set of classes, not functions.  It is not put into the
   * libraries directory because it is not meant to be loaded into the
   * CodeIgniter object space, but loaded inside a model (more
   * specifically, the Application model, but it can be any other
   * class).
   *
   * The intended usage is to have a model create these objects inside
   * its constructor.  After that, these objects will have access to
   * the public member variables, which they will transform according
   * to each object's "transform" function.
   *
   * An example call to use the html entity encoding of a model's
   * member variable might be $this->model->html->html_var, instead of
   * the original reference to $this->model->html_var.
   *
   * The classes available are:
   *
   * Name                  | Suggested    | Cached by
   *                       | Indirection  | Default
   * ----------------------+--------------+------------
   * Readonly              | raw          | no
   * Readonly_htmlentities | html         | no
   * Readonly_xml          | xml          | no
   * Readonly_uri          | uri          | no
   * Readonly_js           | js           | no
   */

  // -------------------------------------------------------------------

  /**
   * Readonly adapter
   *
   * implements a null function __set to prevent adding any new member
   * variables
   */
  class Readonly
  {
    // Stores a pointer to the container object, the name of the storage
    // variable inside the container, and the access mode.
    private $container;
    private $store;
    private $mode;

    // Direct access to the backing store.
    private $storage;

    // If $cache is an array, use it as a cache, otherwise $cache should
    // be set to null.  This is private to this class, and can be set
    // in derived classes with the protected function set_caching.
    private $cache;

    /**
     * Constructor
     *
     * $container: the object that contains this object.  The container
     *             object should pass in $this.
     *
     * $store:     name of the backing store variable in $container.
     *             If this is null, then access the container's top
     *             level member variables.  The backing store should
     *             already exist by the time this constructor is called.
     *             ** IF IT DOES NOT, CREATE IT ACCORDING TO $mode **
     *
     * $mode:      how to access the backing store: use object access if
     *             true, or array access if false
     *
     * Derived classes should use the function set_caching(true) to use
     * the built-in cache.  Otherwise use direct access to the backing
     * store variable.
     */
    function __construct($container, $store = null, $mode = true)
    {
      $this->container = $container;
      $this->store = $store;
      $this->mode = $mode;

      // pre-determine the backing store
      if ($store)
      {
        // create backing store if necessary
        if ($mode && ( ! is_object($container->$store)))
        {
          $container->$store = new StdClass;
        }
        elseif (( ! $mode) && ( ! is_array($container->$store)))
        {
          $container->$store = array();
        }

        $this->storage = $container->$store;
      }
      else
      {
        // $container doesn't need to be initialized because it must
        // already exist at this point
        $this->storage = $container;
      }

      // cache is not enabled by default
      $this->cache = null;
    }

    /**
     * Empty __toString function.
     *
     * Report minimal information about this object because we don't
     * want information from the parent dumped when the default
     * __toString is called.
     *
     * @access public
     * @return string
     */
    function __toString()
    {
      return get_called_class() . ' object attached to container of class ' . get_class($this->container);
    }

    /**
     * Disable the __set function.
     *
     * @access public
     * @param  string $name
     * @param  string $value
     * @return none
     */
    function __set($name, $value)
    {
      // don't do anything here...
    }

    /**
     * Get and transform contents from $container, and optionally cache.
     *
     * Note that this function will fail if the value referenced by
     * $name in the backing store does not exist.  Use isset to
     * determine if the value exists first.
     *
     * Calls the protected function transform before returning $value.
     * This class implements the null transform, but derived classes
     * should override this function.
     *
     * @access public
     * @param  string $name
     * @return string
     */
    function __get($name)
    {
      // redundant code paths for better performance
      if (isset($this->cache))
      {
        if (isset($this->cache[$name]))
        {
          $value = $this->cache[$name];
        }
        else
        {
          $value = $this->transform($this->get_from_container($name));
          $this->cache[$name] = $value;
        }

      }
      else
      {
        $value = $this->transform($this->get_from_container($name));
      }

      return $value;
    }

    /**
     * Call and transform contents from $container.
     *
     * Calls the protected function transform before returning $value.
     * This class implements the null transform, but derived classes
     * should override this function.
     *
     * @access public
     * @param  string $name
     * @param  array $arguments
     * @return mixed
     */
    public function __call($name, $arguments)
    {
      $val = call_user_func_array(array($this->container, $name), $arguments);
      return (is_string($val)) ? $this->transform($val) : $val;
    }

    /**
     * Returns the current set state of $name in the container.
     *
     * @access public
     * @param  string $name
     * @return bool
     */
    function __isset($name)
    {
      if ($this->mode)
      {
        // object access mode
        return (isset($this->storage->$name));
      }
      else
      {
        // array access mode
        return (isset($this->storage[$name]));
      }

    }

    /**
     * Set caching state.
     *
     * @access public
     * @param  bool $state
     * @return none
     */
    function set_caching($state)
    {
      if ($state)
      {
        // enable cache
        $this->cache = array();
      }
      else
      {
        // disable cache
        $this->cache = null;
      }

    }

    /**
     * Invalidate a cached value (only if caching is enabled)
     *
     * Should be called if the container state changes
     * - normally called by the container if it knows that its state
     *   has changed (perhaps in its __set function)
     *
     * @access public
     * @param  string $name
     * @return none
     */
    function invalidate($name)
    {
      // safe to call unset even if cache is null
      unset($this->cache[$name]);
    }

    /**
     * Get the value from the container.
     *
     * This is private because it is meant to be called from the __get
     * function of this class only.
     *
     * @access private
     * @param  string $name
     * @return none
     */
    private function get_from_container($name)
    {
      if ($this->mode)
      {
        // object access mode
        return $this->storage->$name;
      }
      else
      {
        // array access mode
        return $this->storage[$name];
      }

    }

    /**
     * Transform a value retrieved from the backing store.
     *
     * This class implements the null transform, but derived classes
     * should implement another transform.
     *
     * @access protected
     * @param  string $value
     * @return string
     */
    protected function transform($value)
    {
      return $value;
    }

  } // class Readonly

  // -------------------------------------------------------------------

  /**
   * use the same transform as Readonly_htmlentities
   */
  function _htmltransform($text)
  {
    $flags = ENT_QUOTES;

    if(defined("ENT_HTML5"))
    {
      $flags = $flags | ENT_HTML5;
    }

    return htmlentities($text, $flags, "UTF-8", false);
  }

  /**
   * derived Readonly adapter
   *
   * Implements transform for htmlentities.
   */
  class Readonly_htmlentities extends Readonly
  {
    // extra parameters to pass on to htmlentities
    private $flags;
    private $charset;

    /**
     * Constructor
     *
     * $flags:   passed directly into the htmlentities function
     * $charset: passed directly into the htmlentities function
     *
     * Recommend enable caching because this transform is a relatively
     * expensive function.
     */
    function __construct($container, $store = null, $mode = true, $flags = ENT_QUOTES, $charset = 'UTF-8')
    {
      parent::__construct($container, $store, $mode);

      // ENT_HTML5 was introduced in PHP 5.4. Without setting this flag, &apos will be double escaped in PHP 5.4
      // PHP 5.3 doesn't double escape &apos when only using the ENT_QUOTES flag
      if(defined("ENT_HTML5"))
      {
        $flags = $flags | ENT_HTML5;
      }

      $this->flags = $flags;
      $this->charset = $charset;
    }

    /**
     * Override function transform
     *
     * use the htmlentities transform
     *
     * @access protected
     * @param  string $value
     * @return string
     */
    protected function transform($value)
    {
      return htmlentities($value, $this->flags, $this->charset, false);
    }

  } // class Readonly_htmlentities

  // -------------------------------------------------------------------

  /**
   * derived Readonly adapter
   *
   * Implements transform for xml entities.
   */
  class Readonly_xmlentities extends Readonly
  {

    /**
     * Constructor
     *
     * Recommend enable caching because this transform is a relatively
     * expensive function.
     */
    function __construct($container, $store = null, $mode = true)
    {
      parent::__construct($container, $store, $mode);
    }

    /**
     * Override function transform
     *
     * use the xml entities transform
     *
     * @access protected
     * @param  string $value
     * @return string
     */
    protected function transform($value)
    {
      return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

  } // class Readonly_xmlentities

  // -------------------------------------------------------------------

  /**
   * derived Readonly adapter
   *
   * Implements transform for URI (components).
   */
  class Readonly_uri extends Readonly
  {
    // use raw urlencode if true, or legacy urlencode if false
    private $raw;

    /**
     * Constructor
     *
     * $raw: use rawurlencode if true (default)
     *       use urlencode if false (legacy mode)
     *
     * Recommend enable caching because this transform is a relatively
     * expensive function.
     */
    function __construct($container, $store = null, $mode = true, $raw = true)
    {
      parent::__construct($container, $store, $mode);

      $this->raw = $raw;
    }

    /**
     * Override function transform
     *
     * use the urlencode transform
     *
     * @access protected
     * @param  string $value
     * @return string
     */
    protected function transform($value)
    {
      return ($this->raw) ? rawurlencode($value) : urlencode($value);
    }

  } // class Readonly_uri

  // -------------------------------------------------------------------

  /**
   * derived Readonly adapter
   *
   * Implements transform for JavaScript variables.
   */
  class Readonly_js extends Readonly
  {
    // extra parameters to pass on to json_encode
    private $options;

    /**
     * Constructor
     *
     * $options: passed directly into json_encode
     *
     * Recommend enable caching because this transform is a relatively
     * expensive function.
     */
    function __construct($container, $store = null, $mode = true, $options = 0)
    {
      parent::__construct($container, $store, $mode);
      $this->set_caching(true);

      $this->options = $options;
    }

    /**
     * Override function transform
     *
     * use the json_encode transform
     *
     * @access protected
     * @param  string $value
     * @return string
     */
    protected function transform($value)
    {
      return json_encode($value, $this->options);
    }

  } // class Readonly_js

?>
