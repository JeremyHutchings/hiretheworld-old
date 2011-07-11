<?
class VideoSpec extends BaseModel
{
  // db attributes;
  var $id;
  var $name;
  var $category_id;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  function __construct()
  {
    parent::__construct();
    $this->_table = 'video_specs';
  }

	public function validateChild()
	{
    $valid = true;
    return $valid;
	}
}