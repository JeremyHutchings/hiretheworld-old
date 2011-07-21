<?
class VT_Prize extends BaseModel
{
  var $id;
  var $contest_id;
  var $amount;
  var $type;
  var $date;

  var $_table;
  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_prizes';
  }

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }
}