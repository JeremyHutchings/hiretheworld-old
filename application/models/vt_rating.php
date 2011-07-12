<?
class VT_Rating extends BaseModel
{
  // db attributes;
  var $id;
  var $name;

  // Any NON-DB Attribute MUST start with _
  var $_table;
  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_ratings';
  }

	public function validateChild()
	{
    $valid = true;
    return $valid;
	}
}