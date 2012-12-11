<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the base model
 *
 * This class is the parent class from which classes that manage tables are derived.
 *
 * @package HTW
 * @todo verification of documentation
 */
class BaseModel extends CI_Model
{
  /**
   * These are the encoding helpers objects.  Use as e.g.
   * $this->_html->id for the htmlentities encoded version of $this->id.
   *
   * Note the underscore prefix.  This is because someone is already
   * using $this->uri.
   *
   * These objects are NOT defined here yet (they are commented out)
   * because they will be initialized by the __get function
   */
  //var $_raw;
  //var $_html;
  //var $_xml;
  //var $_uri;
  //var $_js;

  /** @var array */
  var $_custom_vars = array();
  /** @var array */
  var $_retain = array();
  /** @var object */
  var $_ov = null;

  // Use a more generic _pk variable instead of hardcoding in the 'id'
  // string - most tables have 'id' as the primary key
  /** @var string */
  var $_pk = 'id';
  protected $_table;

  /**
   * calls parent constructor and initializes encoding helpers
   */
  function __construct()
  {
    parent::__construct();
  }

  /**
   * get creates Readonly objects
   */
  function __get($name)
  {
    $ci = &get_instance();

    // dynamically initialize Readonly objects
    switch ($name)
    {
      case '_raw' :
        $ci->load->helper('encoding');
        $this->$name = new Readonly($this);
        break;
      case '_html' :
        $ci->load->helper('encoding');
        $this->$name = new Readonly_htmlentities($this, null, true, ENT_QUOTES, $this->config->item('charset'));
        break;
      case '_xml' :
        $ci->load->helper('encoding');
        $this->$name = new Readonly_xmlentities($this, null, true);
        break;
      case '_uri' :
        $ci->load->helper('encoding');
        $this->$name = new Readonly_uri($this);
        break;
      case '_js' :
        $ci->load->helper('encoding');
        $this->$name = new Readonly_js($this);
        break;
    }

    // pass through the __get function
    if (property_exists($this, $name))
    {
      return $this->$name;
    }
    else
    {
      $ci = &get_instance();
      return $ci->$name;
    }
  }

  /********************************************************************
   * cache functions provide support for caching inside
   * $this->_custom_vars
   ********************************************************************/

  /**
   * cache a value in $this->_custom_vars
   *
   * The calling method should be structured as follows:
   *
   * function cacheable($x, ...)
   * {
       $self = $this;
       return $this->cache(__METHOD__, function($x) use ($self) {
         <function body using $self instead of $this>
       }, func_get_args());
   * }
   *
   * $self is used instead of $this because the function body is an
   * anonymous function instead of an anonymous method.
   *
   * $calling_method should be given by the magic constant __METHOD__,
   * $function should be a closure, $args should be the result of
   * func_get_args(), and $force is optional.  Set $force to true to
   * override the cached value.
   *
   * If $onCache is a function, call it if cache succeeds.
   *
   * @param string
   * @param closure
   * @param array
   * @param boolean
   * @param closure
   * @return mixed
   */
  protected function cache($calling_method, $function, $args = null, $force = false, $onCache = null)
  {
    $args = (is_array($args)) ? $args : array();

    $key = $this->cache_key($calling_method, $args);
    if ((!$force) && isset($this->_custom_vars[$key]))
    {
      if (is_callable($onCache))
      {
        call_user_func_array($onCache, $args);
      }

      return $this->_custom_vars[$key];
    }

    $this->_custom_vars[$key] = call_user_func_array($function, $args);

    return $this->_custom_vars[$key];
  }

  /**
   * creates a cache key and stores it in $this->_cache_key
   *
   * Should be called with the magic constant __METHOD__ and
   * func_get_args().  If both $calling_method and $args is null, return
   * the stored $this->_cache_key.
   *
   * @param string
   * @param array
   * @return string
   */
  protected function cache_key($calling_method = null, $args = null)
  {
    if (empty($calling_method) && empty($args))
    {
      if (!isset($this->_cache_key))
      {
        $this->_cache_key = 'NO CURRENT CACHE KEY';
      }

    }
    else
    {
      $this->_cache_key = $calling_method . '-' . md5(serialize($args));
    }

    return $this->_cache_key;
  }

  /**
   * sets $value into the cache
   *
   * Returns $value after setting it into the proper cache key element
   * of $this->_custom_vars.
   *
   * @param mixed
   * @param string
   * @param array
   * @return mixed
   */
  protected function cache_set($value, $calling_method = null, $args = null)
  {
    $this->_custom_vars[$this->cache_key($calling_method, $args)] = $value;
    return $value;
  }

  /**
   * gets a value from the cache
   *
   * Retrieve $value from $this->_custom_vars using the cache key
   * returned by cache_key.  Returns if $the relevant element is set
   *
   * @param mixed (by reference)
   * @param string
   * @param array
   * @return boolean
   */
  protected function cache_get(&$value, $calling_method = null, $args = null)
  {
    $key = $this->cache_key($calling_method, $args);
    if (isset($this->_custom_vars[$key]))
    {
      $value = $this->_custom_vars[$key];
      return true;
    }

    return false;
  }

  /**
   * unset cache element
   *
   * @param string
   * @param array
   */
  protected function cache_reset($calling_method = null, $args = null)
  {
    unset($this->_custom_vars[$this->cache_key($calling_method, $args)]);
  }

  /********************************************************************
   * Static cache functions are the same as normal cache functions
   * except that they cache in a static inside BaseModel instead of
   * $this->_custom_vars.
   *
   * Cache is static _cache
   ********************************************************************/
  static $_scache = array();
  static $_scache_key = 'NO CURRENT CACHE KEY';

  /**
   * clear static cache
   */
  public static function scache_destroy()
  {
    // maybe setting to null will free some memory?
    self::$_scache = null;

    self::$_scache = array();
    self::$_scache_key = 'NO CURRENT CACHE KEY';
  }

  /**
   * see self::cache
   */
  protected static function scache($calling_method, $function, $args = null, $force = false)
  {
    $args = (is_array($args)) ? $args : array();

    $key = self::scache_key($calling_method, $args);
    if ((!$force) && isset(self::$_scache[$key]))
    {
      return self::$_scache[$key];
    }

    self::$_scache[$key] = call_user_func_array($function, $args);

    return self::$_scache[$key];
  }

  /**
   * see self::cache_key
   */
  protected static function scache_key($calling_method = null, $args = null)
  {
    if ((!empty($calling_method)) || (!empty($args)))
    {
      self::$_scache_key = $calling_method . '-' . md5(serialize($args));
    }

    return self::$_scache_key;
  }

  /**
   * see self::cache_set
   */
  protected function scache_set($value, $calling_method = null, $args = null)
  {
    self::$_scache[self::scache_key($calling_method, $args)] = $value;
    return $value;
  }

  /**
   * see self::cache_get
   */
  protected function scache_get(&$value, $calling_method = null, $args = null)
  {
    $key = self::scache_key($calling_method, $args);
    if (isset(self::$_scache[$key]))
    {
      $value = self::$_scache[$key];
      return true;
    }

    return false;
  }

  /**
   * see self::cache_reset
   */
  protected function scache_reset($calling_method = null, $args = null)
  {
    unset(self::$_scache[self::scache_key($calling_method, $args)]);
  }

  /**
   * create a new cached object and call read on the new object
   *
   * See method read for parameters and return value.
   *
   * Note: this function can not be static because it needs $this to
   * find out the calling context.
   *
   * @param mixed
   * @return object
   */
  public function scache_read($id)
  {
    $class = get_class($this);
    return $this->scache($class . '::' . __METHOD__, function($id) use ($class) {
      $self = new $class;
      $status = $self->read($id);

      return ($status) ? $self : null;
    }, func_get_args());
  }

  /**
   * return a cached version of $class
   *
   * @param string (pass in __CLASS__)
   * @return object
   */
  protected static function self($class)
  {
    static $cache = array();
    if (!isset($cache[$class]))
    {
      $cache[$class] = new $class;
    }

    return $cache[$class];
  }

  /**
   * return the value of $this->_table if it exists, but this method may
   * be used in the static scope
   *
   * @param string (pass in __CLASS__)
   * @return string
   */
  protected static function table($class)
  {
    static $cache = array();
    if (!isset($cache[$class]))
    {
      $self = self::self($class);
      $cache[$class] = (isset($self->_table)) ? $self->_table : null;
    }

    return $cache[$class];
  }

  /**
   * checks if a given object exists and returns it's id.
   * If the parameter is not an instance of baseModel or any of it's descendants
   * it is concedered as a PK of some object and the function simply returns parameter's value.
   * Otherwise function returns 0
   *
   * @param {mixed} $object: a PK of the object to be checked or the object itself
   *
   * @return {number}
   */
  protected static function checkId( $object )
  {
    if( $object instanceof BaseModel || $object instanceof HTMLEscapeWrapper )
    {
      if( $object->exists() )
        return $object->getPK();
      else
        return 0;
    }
    elseif( !empty($object) )
      return (int)$object;
    else
      return 0;
  }

  /**
   * returns an active record's PK value (id)
   *
   * @return {integer}
   */
  public function getPK()
  {
    return $this->{$this->_pk};
  }

  /**
   * returns a child (usually product-specific) model for the current object
   *
   * @return {object}
   */
  public function childModel($className)
  {
    $ci = &get_instance();
    $ret = $ci->load->model_temp($className, true);

    if( $this->exists() ) $ret->read($this->getPK());

    return $ret;
  }

  /**
   * Saves data into the table: updates record in table if it exists, otherwise
   * adds it as a new record.
   *
   * Return false if the save fails for some reason.  One way save can
   * fail is if validation fails.
   *
   * @return boolean true
   */
  public function save()
  {
    if ( $this->validate() )
    {
      if ( $this->exists() )
      {
        return $this->update();
      }
      else
      {
        return $this->create();
      }
    }

    return false;
  }

  /**
   * reads row based on id
   *
   * @param $id integer
   * @return object if object is created or is current, otherwise false
   */
  public function read($id)
  {
    if ( $this->{$this->_pk} === $id )
    {
      return $this;
    }
    elseif( ( ! empty($id) ) && is_numeric($id) )
    {
      return $this->readFirstRow(array($this->_pk => $id));
    }
    elseif ( is_array($id) )
    {
      return $this->readFirstRow($id);
    }

    $this->clear();
    return false;
  }

  /**
   * reads the first row of the 'get' query based on a custom filter
   *
   * The custom filter $conditions should result in only one row being
   * matched.  If anything other than one row is matched, return false.
   *
   * @param {mixed} $conditions : filter
   *
   * @return object if object is created, otherwise false
   */
  public function readFirstRow( $conditions, $force = false )
  {
    $ci = &get_instance();

    $this->clear();

    $this->prepareFilters($conditions);
    $query = $ci->db->order_by($this->_pk, 'asc')->get($this->_table);
    if( $query && ($force || $query->num_rows() === 1) )
    {
      $this->populate( $query->row_array() );
      return $this;
    }

    return false;
  }

  /**
   * deletes the current record from the database
   *
   * @return {boolean} true
   */
  public function delete()
  {
    $ci = &get_instance();

    $ci->db->delete($this->_table, array($this->_pk => $this->{$this->_pk}));
    return true;
  }

  /**
   * Prepares filters for get/count functions.
   *
   * If the filter value is an object - grabs this object's ID,
   * otherwise grabs the value itself.
   *
   * Calls ci->db->where (and variations) according to $conditions.
   *
   * @param {array} $conditions : an array of filter conditions
   *  <field name> => <an object, a single id or an array of objects/IDs for filtering>
   */
  protected function prepareFilters($conditions)
  {
    if ((!isset($conditions)) || (!is_array($conditions)))
    {
      // nothing to do
      return;
    }

    $ci = &get_instance();
    foreach ($conditions as $field => $condition)
    {
      if (is_object($condition))
      {
        $ci->db->where($field, $condition->getPK());
      }
      elseif (is_array($condition))
      {
        // where_in buffer
        $where_in = array();

        foreach ($condition as $filterKey => $cur)
        {
          $val = (is_object($cur)) ? $cur->getPK() : $cur;

          // Old condition was (isset($val) && ($val != '')) to pass, or
          // ((!isset($val)) || ($val == '')) to skip to the next
          // iteration of the loop - which is different from the parent
          // level's elseif which compares null and strict equality to
          // the empty string.  Switch to that check for consistency and
          // because (0 != '') evaluates to false even though 0 should
          // be a valid value to query on.
          if (is_null($cur) || ($cur === ''))
          {
            continue;
          }

          // Numeric array indices need to be handled explicitly because
          // they will conflict with the following switch statement
          // (because e.g. 0 == 'min' is true).
          if (is_numeric($filterKey))
          {
            $where_in[$field][] = $val;
            continue;
          }

          switch ($filterKey)
          {
            case 'min' :
              $ci->db->where($field . ' >= ', $val);
              break;
            case 'max' :
              $ci->db->where($field . ' <= ', $val);
              break;
            case 'like' :
              $ci->db->like($field, $val);
              break;
            case 'neq' :
              $ci->db->where($field . ' <> ', $val);
              break;
            case 'is' :
              $ci->db->where($field . ' IS NULL', null, false);
              break;
            case 'isnot' :
              $ci->db->where($field . ' IS NOT NULL', null, false);
              break;
            case 'sql' :
              $ci->db->where($val, null, false);
              break;
            default :
              $where_in[$field][] = $val;
              break;
          }

        }

        // do where_in
        foreach ($where_in as $field => $vals)
        {
          if (count($vals) == 1)
          {
            $ci->db->where($field, $vals[0]);
          }
          else
          {
            $ci->db->where_in($field, $vals);
          }

        }

      }
      elseif ((!is_null($condition)) and ($condition !== ''))
      {
        // Even though $ci->db->where CAN handle null and the empty
        // string, the way this method is called REQUIRES that
        // $condition NOT be null nor the empty string.
        $ci->db->where($field, $condition);
      }

    }

  }

  /**
   * counts records in model's table
   *
   * @param {array} $conditions : filters
   * @param {string} $field : a table field to count. Set to 'id' by default
   * @param {boolean} $force : this flag forces the function to use an uncached value
   *
   * @return {integer}
   */
  public function count( $conditions = null, $field = null, $force = false )
  {
    $ci = &get_instance();

    // $force NEEDS to be evalulated after cache_get!
    if ($this->cache_get($value, __METHOD__, array_slice(func_get_args(), 0, 2)) && (!$force))
    {
      // Descendant classes could've set some extra joins and/or where conditions
      // before calling this function, so we need to remove them if we don't perform
      // the actual database request
      $ci->db->reset_query();

      return $value;
    }

    $field = (is_null($field)) ? $this->_pk : $field;
    $this->prepareFilters($conditions);

    return $this->cache_set(
      $ci->db
         ->select('COUNT(DISTINCT ' . $this->_table . '.' . $field . ') cnt')
         ->get($this->_table)->row()->cnt
    );
  }

  /**
   * Creates an index based on
   *   table name
   *   primary key value
   *   and provided arguments
   *
   * @return {string] unique index
   */
  public function createIndex()
  {
    $args = func_get_args();
    $index = '_' . $this->_table . '_' . $this->getPK();
    foreach($args as $arg)
    {
      if( is_array($arg) )
      {
        foreach($arg as $key => $val)
        {
          $index .= '_' . implode('_', (array)$val);
        }
      }
      else
      {
        $index .= '_' . $arg;
      }
    }

    return $index;
  }

  /**
   * returns all records in table matching specified conditions as a query
   * result object (or the query result as an array) in an optionally
   * specified order
   *
   * @param {array} $conditions    : filters
   * @param {array} $order_by      : ascending order of id's by default
   * @param {string} $return_type  : 'object' (by default) or 'array'
   * @param {string|array} $fields : model fields to be included in the result set
   *
   * @return {array}: query result object or pure array depending on $return_type
   */
  public function get( $conditions = null, $order_by = null, $return_type = 'object', $fields = null )
  {
    $ci = &get_instance();

    if ($this->cache_get($value, __METHOD__, func_get_args()))
    {
      // Descendant classes could've set some extra joins and/or where
      // conditions before calling this function, so we need to remove
      // them if we don't perform the actual database request
      $ci->db->reset_query();

      return $value;
    }

    $order_by = (is_null($order_by)) ? array($this->_pk => 'ASC') : $order_by;
    $this->prepareFilters($conditions);

    // Generate 'order by' clause
    foreach( $order_by as $key => $value )
    {
      if( strlen($key) > 1 ) $ci->db->order_by( $key, $value );
      else $ci->db->order_by( $key );
    }

    // Generate comma-separated list of fields
    if( empty($fields) )
      $fields = $this->_table.'.*';
    elseif( is_array($fields) )
    {
      $str = '';
      $separator = '';
      foreach( $fields as $name => $alias )
      {
        $str .= $separator .$name .' ' .$alias;
        $separator = ',';
      }
      $fields = $str;
    }

    // Execute database query
    $query = $ci->db->select( $fields )->get( $this->_table );

    if( $return_type == 'array' )
    {
      return $this->cache_set($query->result_array());
    }
    else
    {
      return $this->cache_set($query->result());
    }

  }

  /**
   * returns all records in table as a query result object (or the query
   * result as an array) in an optionally specified order
   *
   * @param string $return_type 'object' (query result object, default) or 'array'
   * @param array $order_by null by default
   * @return array: query result object or pure array depending on $return_type
   */
  public function all($return_type = 'object', $order_by = null)
  {
    $ci = &get_instance();

    if( isset($order_by) )
    {
      foreach($order_by as $key=>$value)
      {
        if( strlen($key) > 1 ) $ci->db->order_by($key, $value);
        else $ci->db->order_by($key);
      }
    }

    $query = $ci->db->get($this->_table);

    if( $return_type == 'array' ) return $query->result_array();
    else return $query->result();
  }

  /**
   * returns an array of properties that can be nullified
   *
   * @return array
   */
  public function attributes()
  {
    return $this->values(true);
  }

  /**
   * returns a model object for a given property of the current model
   * positioned on that property value
   *
   * @param {string} $modelClass : a name of the resulting model class
   * @param {string} $propertyName : a name of this object's property containing id for the resulting model
   *
   * @return {object}
   */
  protected function getRelatedModel($modelClass, $propertyName)
  {
    $className = $this->getClass();
    $ci = &get_instance();

    // Generate a unique name for this model so that it could coexist with other models of the same class within CI scope
    $modelName = '_'.$className.'_'.$modelClass.'_'.$this->$propertyName;

    // Check if this model has been already loaded
    if ( ! property_exists($ci, $modelName) )
      $ci->load->model($modelClass, $modelName);

    // Read the model object if it is not read or if it's id has been changed
    if( !$ci->$modelName->exists() or $ci->$modelName->getPK() !== $this->$propertyName )
      $ci->$modelName->read( $this->$propertyName );

    return $ci->$modelName;
  }

  /**
   * same semantics as getRelatedModel except we don't cache inside $ci,
   * but instead a temporary object that will be destroyed when the
   * containing object is cleared (stored in _custom_vars).
   */
  protected function getRelatedModelTemp($modelClass, $propertyName)
  {
    $model = $this->cache(__METHOD__, function($modelClass) {
      $ci = &get_instance();
      return $ci->load->model_temp($modelClass, true);
    }, array($modelClass));

    // Read the model object if it is not read or if it's id has been changed
    if ((!$model->exists()) ||( $model->getPK() !== $this->$propertyName))
    {
      $model->read($this->$propertyName);
    }

    return $model;
  }

  /**
   * fills in custom variables
   *
   * @param object|array $input
   */
  public function populate($input)
  {
    $fields = $this->fields();
    if( is_object($input) )
    {
      foreach($fields as $field)
      {
        $value = trim( $input->get_post($field, true) );
        if( $value !== false and $value != '' )
        {
          $this->$field = $value;
        }
      }
    }
    elseif( is_array($input) )
    {
      foreach($fields as $field)
      {
        if( isset($input[$field]) and trim($input[$field]) != '' )
        {
          $this->$field = $input[$field];
        }
      }
    }
  }

  /**
   * returns an object with names of custom variables
   *
   * @param object $object
   * @return object
   */
  public function load($object)
  {
    $fields = $this->fields();
    $this->clear();
    foreach($fields as $field)
    {
      if (is_object($object))
      {
        if( property_exists($object, $field) )
        {
          $this->$field = $object->$field;
        }
      }
      elseif (is_array($object))
      {
        if( key_exists($field, $object) )
        {
          $this->$field = $object[$field];
        }
      }
    }
    return $this;
  }

  /**
   * checks if the id exists
   *
   * @return boolean true if the id exists
   */
  public function exists()
  {
    return (is_numeric($this->{$this->_pk}) and !empty($this->{$this->_pk}));
  }

  /**
   * protects the property
   *
   * @param mixed $property
   */
  public function retain($property)
  {
    $this->_retain[$property] = true;
  }

  /**
   * clears custom variables, while protecting the fields from nullification
   */
  public function clear()
  {
    unset($this->_custom_vars);
    $this->_custom_vars = array();

    foreach($this->fields() as $field)
    {
      if( !isset( $this->_retain[$field] ) )
      {
        $this->$field = null;
      }
    }
  }

  /**
   * adds a new record into the table
   *
   * @return boolean true
   */
  protected function create()
  {
    $ci = &get_instance();

    $ci->db->insert($this->_table, $this->values());
    $this->{$this->_pk} = $ci->db->insert_id();

    return true;
  }

  /**
   * updates a record in the table
   *
   * @return boolean true
   */
  protected function update()
  {
    $ci = &get_instance();

    $ci->db->protect_identifiers($this->_table, true);
    $ci->db->update($this->_table, $this->values(), array($this->_pk => $this->{$this->_pk}));
    return true;
  }

  /**
   * returns an array of this model's variables that have related database
   * fields; prepares values for being used with the database
   *
   * @param boolean $allow_nulls false by default
   * @return array
   */
  public function values($allow_nulls = false, $override_fields = false)
  {
    $values = array();
    $fields = ($override_fields) ? $override_fields : $this->fields();

    foreach ($fields as $key)
    {
      if ( ! isset($this->$key) || (substr($key, 0, 1) === '_') )
      {
        continue;
      }

      $value = $this->$key;

      if ( !is_object($value) and !is_array($value) )
      {
        if( !is_null($value) )
        {
          // don't store html entities in the database anymore
          // - everything from the browser should be in UTF-8

          // NOTE!
          // because we don't do a htmlentities(html_entity_decode(...)),
          // $value keeps whatever type it was originally and is not
          // converted into a string
        }

        if( !$allow_nulls )
        {
          if( !is_null($value) )
          {
            $values[$key] = $value;
          }
        }
        else
        {
          $values[$key] = $value;
        }

        // the following comparison needs to be === because $value may
        // be the number 0
        if( $value === '(null)' )
        {
          $values[$key] = null;
        }

      }
    }

    return $values;
  }

  /**
   * returns names of custom (database) variables
   *
   * @return array
   */
  protected function fields()
  {
    $fields = array();
    foreach($this as $key => $value)
    {
      if( !is_object($value) && substr($key, 0, 1) != '_' )
      {
        $fields[] = $key;
      }
    }

    return $fields;
  }

  /**
   * identify class to subscription model
   *
   * Each subscription object (client) needs to be able to identify
   * itself so that it can be given as the reason why a subscription was
   * run
   *
   * $messageType is passed in to allow the object to determine the
   * class of message it should identify for.
   *
   * @param int
   * @param object $options
   * @return string
   */
  public function subscriptionIdentifyClass($messageType, $options = null)
  {
    return $this->getClass();
  }

  /**
   * get list of log entries to process
   *
   * Given the following parameters:
   * - messageType
   * - lastProcessed
   *
   * Determine which log entries need to be processed, and return the
   * result as an array.  The returned array may be empty.
   *
   * The default implementation returns all matching object and message
   * types.  The object type is queried from the SystemLog class.
   *
   * If lastProcessed is not null, the log should be filtered for
   * entries >= lastProcessed.
   *
   * This method should be overriden for classes like the job filter
   * which do additional processing according to the object_key.
   *
   * @return array (ci db results from SystemLog)
   */
  public function logMessageList($messageType, $lastProcessed = null, $options = null)
  {
    $objType = SystemLog::getObjectType($this->getClass());
    return SystemLog::getMatchingObjectMessages($objType, $messageType, $lastProcessed);
  }

  /**
   * This is a version of logMessageList may be called by an overridden
   * logMessageList.  It is currently used by contract, job, and
   * project.
   */
  protected function logMessageList2($messageType, $lastProcessed = null, $options = null)
  {
    if (!is_null($options))
    {
      $this->prepareFilters($options);
    }

    $ci = &get_instance();
    $obj = $ci->load->model_temp('systemlog');
    $table = $obj->_table;

    $objType = SystemLog::getObjectType($this->getClass());

    $conditions['successor'] = null;
    $conditions['object_type'] = $objType;
    $conditions['message_type'] = $messageType;
    if (!is_null($lastProcessed))
    {
      $conditions['modified >='] = $lastProcessed;
    }

    return $ci->db->where($conditions)->get($table)->result();
  }

  /**
   * log a custom message type to the activity log
   *
   * This is the same as logMessage except that it calls
   * SystemLog::getMessageOffset on $type.
   *
   * See documentation for function logMessage
   */
  public function logClassMessage($type, $text = null, $textOnly = false)
  {
    return $this->logMessage($type, $text, $textOnly, true);
  }

  /**
   * log a message to the activty log
   *
   * Calls SystemLog::log.  In order to get an optional global key, this
   * function should be called after a call to 'save'.
   *
   * type       - client-defined message type
   * text       - client-supplied message text
   * textOnly   - use message text only?
   * customType - translate type using SystemLog::getMessageOffset?
   *
   * @param int
   * @param string
   * @param bool
   * @param bool
   * @return mixed - result of SystemLog::log
   */
  public function logMessage($type, $text = null, $textOnly = false, $customType = false)
  {
    return $this->logMessageEx($this->logGetGlobalClass(), 0, $type, $text, $textOnly, $customType);
  }

  /**
   * helper for logMessage
   *
   * same parameters as logMessage, but also takes global class and key
   */
  protected function logMessageEx($globalClass, $globalKey, $type, $text = null, $textOnly = false, $customType = false)
  {
    // don't log empty objects
    if (!$this->exists())
    {
      return false;
    }

    // the class of the object calling the function
    // - should not be 'BaseModel'
    $objClass = $this->getClass();

    // need the activity log class only (not a model)
    $ci = &get_instance();
    $ci->load->model_only('SystemLog');

    return SystemLog::log($globalClass, $globalKey, $objClass, $this->{$this->_pk}, $type, $text, $textOnly, $customType);
  }

  /**
   * set successor for a custom message type to the activity log
   *
   * This is the same as setSuccessor except that it calls
   * SystemLog::getMessageOffset on $type.
   *
   * See documentation for function setSuccessor
   */
  public function logSetClassSuccessor($successor, $type, $exclude = false)
  {
    return $this->logSetSuccessor($successor, $type, $exclude, true);
  }

  /**
   * set successor
   *
   * $successor should be a valid system log id (this is currently not
   * enforced).
   *
   * $type and $customType are the same as in logMessageEx
   *
   * @param int
   * @param int
   * @param bool
   * @param bool
   * @return mixed - result of SystemLog::setSuccessor
   */
  public function logSetSuccessor($successor, $type, $exclude = false, $customType = false)
  {
    // don't log empty objects
    if (!$this->exists())
    {
      return false;
    }

    // the class of the object calling the function
    // - should not be 'BaseModel'
    $objClass = $this->getClass();

    // need the activity log class only (not a model)
    $ci = &get_instance();
    $ci->load->model_only('SystemLog');

    return SystemLog::setSuccessor($successor, $objClass, $this->{$this->_pk}, $type, $exclude, $customType);
  }

  /**
   * get last log entry for a custom message type
   *
   * This is the same as logLastClassMessage except that it calls
   * SystemLog::getMessageOffset on $type.
   *
   * See documentation for function logGetMessage
   */
  public function logLastClassMessage($type)
  {
    return $this->logLastMessage($type, true);
  }

  /**
   * get last log entry for a message type
   *
   * $type and $customType are the same as in logMessageEx
   *
   * @param int
   * @param bool
   * @return mixed - result of SystemLog::getLastMessage
   */
  public function logLastMessage($type, $customType = false)
  {
    // can't handle empty objects
    if (!$this->exists())
    {
      return false;
    }

    // the class of the object calling the function
    // - should not be 'BaseModel'
    $objClass = $this->getClass();

    // need the activity log class only (not a model)
    $ci = &get_instance();
    $ci->load->model_only('SystemLog');

    return SystemLog::getLastMessage($objClass, $this->{$this->_pk}, $type, $customType);
  }

  /**
   * get what the log expects as as the global class
   *
   * All base* models should implement their own version of this method
   * because we want the get_class() call to be in the context of that
   * model.  The method should exactly copy the method below.
   *
   * @return string
   */
  public function logGetGlobalClass()
  {
    return get_class();
  }

  /**
  * Return the class of this object
  *
  * @return string
  */
  public function getClass()
  {
    return get_class($this);
  }

  /**
   * find the differences between two objects derived from base model
   *
   * This is used mainly for unit testing to find the difference between
   * two objects derived from base model.
   *
   * $obj is the object to calculate the difference with
   *
   * If $boolmode is true, return if the objects are different as a
   * boolean.  If $boolmode is false, return an object (described
   * below).
   *
   * If there are no differences between the objects, always return
   * false.
   *
   * If an $ignore* flag is not false, ignore that particular
   * difference.
   *
   * The returned object has 'left', 'right', and 'diff' properties
   * where 'left' and 'right' are arrays that represent the elements
   * found only in $this and $obj respectively.  $diff is an array of
   * objects{'left', 'right'} that hold the contents of the values for
   * a particular key of $this and $obj respectively.
   *
   * @param object $obj
   * @param bool $boolmode
   * @param bool $ignoreLeft
   * @param bool $ignoreRight
   * @param bool $ignoreDiff
   * @return mixed object | boolean
   */
  function objDiff($obj, $boolmode = true, $ignoreLeft = false, $ignoreRight = false, $ignoreDiff = false)
  {
    // check early exit conditions
    // - $ignore* may all not be false, but if they are, we don't need
    //   to do anything else
    if (
        !is_object($obj) ||
        (($ignoreLeft !== false) && ($ignoreRight !== false) && ($ignoreDiff !== false))
       )
    {
      return false;
    }

    // return data arrays
    $left  = array();
    $right = array();
    $diff  = array();

    // scan left/diff
    if (($ignoreLeft === false) || ($ignoreDiff === false))
    {
      foreach ($this as $key => $value)
      {
        // check excluded properties
        if (substr($key, 0, 1) === '_')
        {
          continue;
        }

        // check differences
        if (!property_exists($obj, $key))
        {
          if ($ignoreLeft === false)
          {
            if ($boolmode === true)
            {
              return true;
            }

            $left[] = $key;
          }

        }
        else if ($value !== $obj->{$key})
        {
          if ($ignoreDiff === false)
          {
            if ($boolmode === true)
            {
              return true;
            }

            $diff[] =
              (object)array(
                'left' => $value,
                'right' => $obj->{$key}
              );
          }

        }

      }

    }

    // scan right only (diff already processed)
    if ($ignoreRight === false)
    {
      foreach ($obj as $key => $value)
      {
        // check excluded properties
        if (substr($key, 0, 1) === '_')
        {
          continue;
        }

        // check differences
        if (!property_exists($this, $key))
        {
          if ($ignoreRight === false)
          {
            if ($boolmode === true)
            {
              return true;
            }

            $right[] = $key;
          }

        }

      }

    }

    // check to see if there are differences
    if (count($left) || count($right) || count($diff))
    {
      return (object)array('left' => $left, 'right' => $right, 'diff' => $diff);
    }

    return false;
  }

  /**
   * get debug stack
   *
   * Get limited debug stack without the call arguments.
   *
   * $limit: number for frames to return
   * $fields: fields to extract
   * $compactFields: collapse fields into a comma separated list
   * $compactTrace: collapse trace into a semicolon separated list
   *
   * @param integer
   * @param array|string
   * @param bool
   * @param bool
   * @return array|string
   */
  protected static function stackTrace($limit = 0, $fields = null, $compactFields = true, $compactTrace = true)
  {
    $fields = (is_null($fields)) ? array('file', 'line', 'function') : $fields;
    $fields = (is_string($fields)) ? preg_split('/[\s,]+/', $fields, null, PREG_SPLIT_NO_EMPTY) : $fields;

    $compactFields = ($compactFields === true) ? ', ' : $compactFields;
    $compactTrace = ($compactTrace === true) ? '; ' : $compactTrace;

    $debug = debug_backtrace();
    $trace = array();
    foreach ($debug as $level => $frame)
    {
      $temp = array();
      foreach ($fields as $field)
      {
        if (isset($frame[$field]))
        {
          $temp[$field] = $frame[$field];
        }

      }

      $trace[] = ($compactFields) ? join($compactFields, $temp) : $temp;

      if ($level >= $limit)
      {
        break;
      }

    }

    return ($compactTrace) ? join($compactTrace, $trace) : $trace;
  }

  /****************************************************************
   * BACK-END VALIDATION
   ****************************************************************/
  public function validate()
  {
    $ci = &get_instance();
    $ci->load->library('form_validation');
    $this->_ov = &$ci->form_validation;
    // The validateChild functions are broken. We need to return true here to short circuit it.
    return true;
    return $this->validateChild();
  }

  public function validateChild()
  {
    return false;
  }

  /****************************************************************
   * Rating FUNCTIONALITY
   *
   * These functions are intended to be exposed as public by models that
   * tie into the rating system (currently Assignment and
   * ProjectWinner).
   *
   * Ideally, this section should have gone in BaseProject, but
   * ProjectWinner is subclassed from BaseModel.
   ****************************************************************/

  /**
   * creates a RatingProxy object
   *
   * @return object
   */
  protected function rating()
  {
    $self = $this;
    return $this->cache(__METHOD__, function() use ($self)
    {
      $ci = &get_instance();
      $ci->load->model_only('Rating');

      return new RatingProxy($self);
    }, array($this->getPK()));
  }

}
