<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class VT_Sort extends BaseModel
{
  // db attributes;
  var $id;
  var $name;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_sort';
  }
	
	public function validateChild()
	{
    $valid = true;
    return $valid;
	}
}