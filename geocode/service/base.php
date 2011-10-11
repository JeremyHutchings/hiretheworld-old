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
   * - if response == 0
   *   - reason: reason for failure
   *   - rcode : http response code for failure
   * - if response > 0
   *   - type: type of service responding
   *   - data: should be an array of objects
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

    // type of this object
    // - set by subclass (in constructor)
    protected $type;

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
     * process input
     *
     * Process input arguments and place raw data in $this->obj.
     * Return true if service was successful.
     *
     * @return bool
     */
    abstract public function process();

    /**
     * service handler
     *
     * Service request and doing final processing on raw data in
     * $this->obj before it is returned to the client.  Calls 'process'
     * by default.
     *
     * Return true if service was successful.
     *
     * @return bool
     */
    public function service()
    {
      return $this->process();
    } // function

    /**
     * sets error reason
     *
     * $code is an http response code
     * $reason is the reason to display
     *
     * @param int
     * @param string
     */
    protected function setError($code, $reason)
    {
      $this->obj->rcode = $code;
      $this->obj->reason = $reason;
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
    protected function &data($key = null, $value = null)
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
     *
     * May take a type identifier for the data row, or use the 'type'
     * member variable.
     *
     * @param string
     */
    protected function newData($type = null)
    {
      $type = (is_null($type)) ? $this->type : $type;
      $this->obj->data[] = (object)array('type' => $type);
    } // function

  } // class