<?
class Budget_types extends BaseModel
{
  // db attributes;
  var $id;
  var $name;
  var $fee;
  var $min_length;
  var $max_length;
  var $prize_multiplier;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  function __construct()
  {
    parent::__construct();
    $this->_table = 'contest_budget_types';
  }

  /**
   * returns an array of all budget types
   *
   * @param integer $type
   * @return array: array
   */
  public function all()
  {
    return $this->db->get($this->_table)->result_array();
  }

  /**
   * returns an individual budget type
   *
   * @param integer $type
   * @return array: array
   */
  public function get($budget_type_id)
  {
    return $this->db->get_where($this->_table, array('id' => $budget_type_id))->row_array();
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