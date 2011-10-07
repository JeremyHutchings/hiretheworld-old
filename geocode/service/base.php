<?php
  /**
   * Base Service
   *
   * Superclass of all service objects.
   *
   * Services should hold return data in $this->obj.  Required member
   * variables of $this->obj are:
   * - response: value of 0 is failure
   *
   * Recommended fields:
   * - reason: if response == 0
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
      $this->obj->response = '0';

      $this->input = new InputLib;

      global $dbh;
      $this->dbh = & $dbh;
    } // function

  } // class