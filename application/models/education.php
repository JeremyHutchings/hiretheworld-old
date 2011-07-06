<?
/**
 * the education model
 *
 * This class manages the table of educations.
 *
 * @package application
 * @subpackage models
 * @todo verification of documentation
 */
class Education extends BaseModel
{
  // db attributes;
  /** @var integer education id */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var string */
  var $school;
  /** @var string */
  var $area_of_study;
  /** @var string */
  var $degree;
  /** @var string */
  var $start_date;
  /** @var string */
  var $end_date;
  /** @var string */
  var $description;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named fr_users_education
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_users_education';
  }

  /**
   * returns the start date of the education
   *
   * @param object $type
   * @return string
   */
  function start($type)
  {
    if( is_null($this->start_date) )
      return '';
    if( $type == 'month')
      return date('n',strtotime($this->start_date));
    elseif( $type == 'year')
      return date('Y',strtotime($this->start_date));
  }

  /**
   * returns the end date of the education
   *
   * @param object $type
   * @return string
   */
  function end($type)
  {
    if( is_null($this->end_date) )
      return '';
    if($type == 'month')
      return date('n',strtotime($this->end_date));
    elseif( $type == 'year' )
      return date('Y',strtotime($this->end_date));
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