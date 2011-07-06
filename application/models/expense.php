<?
/**
 * the expense model
 *
 * This class manages the table of expenses.
 *
 * @package application
 * @subpackage models
 * @todo verification of documentation
 */
class Expense extends BaseModel
{
  // db attributes;
  /** @var integer expense id */
  var $id;
  /** @var integer */
  var $category_id;
  /** @var float */
  var $amount;
  /** @var string */
  var $date;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named expenses
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'expenses';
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