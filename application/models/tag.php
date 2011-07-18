<?
class Tag extends BaseModel
{
  // db attributes;
  var $id;
  var $name;
  var $type;

  // Any NON-DB Attribute MUST start with _
  var $_table;
  static $_TYPES = array('video'=>1);

  function __construct()
  {
    parent::__construct();
    $this->_table = 'tags';
  }

  /** Loads the category object based on the name field.
   * @param string $name
   */
  public function readByName($name)
  {
    $this->load( $this->db->where( array('name'=>$name) )->get($this->_table)->row() );
  }

  public function save()
  {
    $this->readByName($this->name);
    parent::save();
  }

	public function validateChild()
	{
    $valid = true;
    return $valid;
	}
}