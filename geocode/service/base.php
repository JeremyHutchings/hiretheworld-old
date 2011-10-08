<?php
  /**
   * Base Service (abstract)
   *
   * Superclass of all service objects.
   *
   * Services should hold return data in $this->obj.  Required member
   * variables of $this->obj are:
   * - response: value of 0 is failure
   *
   * Recommended fields:
   * - reason: if response == 0
   * - data:   if response  > 0; should be an array of objects
   *
   * The data array is to allow multiple responses.  If reason > 1,
   * there should be at least one entry in the data array to make
   * accessing the data array easier.
   */

  abstract class BaseService
  {
    // return object state
    public $obj;

    // input object
    protected $input;

    // database object
    protected $dbh;

    /**
     * initialize $obj and $input
     */
    public function __construct()
    {
      $this->obj = new StdClass;
      $this->obj->response = 0;

      $this->input = new InputLib;

      global $dbh;
      $this->dbh = &$dbh;
    } // function

    /**
     * sets (or gets) the current data array index by reference
     *
     * If a data element does not already exist, then create one.  If
     * $value !== null, then set $value to data[$key].
     *
     * @param string
     * @param mixed
     * @return mixed element|object
     */
    public function &data($key = null, $value = null)
    {
      if (!property_exists($this->obj, 'data'))
      {
        $this->newData();
      }

      $obj = &$this->obj->data[count($this->obj->data) - 1];
      if (is_null($key))
      {
        return $obj;
      }

      if (!property_exists($obj, $key))
      {
        $obj->$key = null;
      }

      if (!is_null($value))
      {
        $obj->$key = $value;
      }

      return $obj->$key;
    } // function

    /**
     * increments the data index
     */
    public function newData()
    {
      $this->obj->data[] = new Stdclass;
    } // function

  } // class