<?
class Answers extends BaseModel
{
  // db attributes;
  var $id;
  var $project_id;
  var $question_id;
  var $answer;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  function __construct()
  {
    parent::__construct();
    $this->_table = 'contest_answers';
  }

	function validateChild()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'ID', 'is_natural_no_zero');
		$this->form_validation->set_rules('project_id', 'Project', 'required|is_natural_no_zero');
		$this->form_validation->set_rules('question_id', 'Question', 'required|is_natural_no_zero');
		return ( $this->form_validation->run() );
	}
}