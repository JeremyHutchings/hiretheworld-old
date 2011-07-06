<?
/**
 * the vt_entry_vote model
 *
 * This class manages the table of vt_entries_votes.
 *
 * @package application
 * @subpackage models
 */
class VT_Entry_Vote extends BaseModel
{
  // db attributes;
  var $id;
  var $entry_id;
  var $user_id;
  var $ip;
  var $rating;
  var $date;
  var $voter_type;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  static $_VOTER_TYPES = array(
    array(
      'id'=>1,
      'name'=>'non-member',
      'points'=>array('1'=>1,'2'=>2,'3'=>3,'4'=>4,'5'=>5)),
    array(
      'id'=>2,
      'name'=>'member',
      'points'=>array('1'=>1,'2'=>2,'3'=>4,'4'=>10,'5'=>20)),
    array(
      'id'=>3,
      'name'=>'active',
      'points'=>array('1'=>1,'2'=>2,'3'=>10,'4'=>25,'5'=>50))
    );

  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_entries_votes';
  }

  public function voterType($name)
  {
    foreach (self::$_VOTER_TYPES as $type)
    {
      $type = (object) $type;
      if ($type->name == $name)
      {
        return $type;
      }
    }

    // NEEDS RETURN
  }

  public function points()
  {
    foreach (self::$_VOTER_TYPES as $type)
    {
      if ($this->voter_type == $type['id'])
      {
        return $type['points'][$this->rating];
      }
    }

    // NEEDS RETURN
  }

	public function validate()
	{
	
		// add in validation rules
	
		/*$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'ID', 'is_natural_no_zero');
		...
		return ( $this->form_validation->run() );*/
		
		return true; // delete when validation rules exists
	}
	
}
?>