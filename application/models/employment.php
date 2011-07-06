<?
/**
 * the employment model
 *
 * This class manages the table of employments.
 *
 * @package application
 * @subpackage models
 * @todo verification of documentation
 */
class Employment extends BaseModel
{
  // db attributes;
  /** @var integer employment id */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var string */
  var $position;
  /** @var string */
  var $start_date;
  /** @var string */
  var $end_date;
  /** @var string */
  var $company;
  /** @var string */
  var $description;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named fr_users_employments
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'fr_users_employments';
  }

  /**
   * returns the start date of the employment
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
   * returns the end date of the employment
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