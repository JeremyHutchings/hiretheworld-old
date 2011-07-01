<?
class Genre extends BaseModel
{
  // db attributes;
  var $id;
  var $name;
  var $public_description;
  var $logo;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  static $_LOGOS_BUCKET = 'vt-contests-logos';

  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_contests';
  }

}
?>