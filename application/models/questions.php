<?
class Questions extends BaseModel
{
  // db attributes;
  var $id;
  var $project_type_id;
  var $question_name;
  var $question_text;
  var $tooltip;
  var $brief_statement;
  var $mandatory;
  var $display_order;
  var $display_side;
  var $max_length;

  // Any NON-DB Attribute MUST start with _
  var $_table;

  function __construct()
  {
    parent::__construct();
    $this->_table = 'contest_questions';
  }

	public function validateChild()
	{
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->project_type_id) )
    {
      $this->session->set_validationmsg('Project type ID is required');
      $valid = false;
    }
    if( !$this->_ov->required( $this->question_name ) )
    {
      $this->session->set_validationmsg('Question name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->question_name, 30 ) )
    {
      $this->session->set_validationmsg('Question name cannot exceed max length of 30');
      $valid = false;
    }
    if( !$this->_ov->required( $this->question_text ) )
    {
      $this->session->set_validationmsg('Question text is required');
      $valid = false;
    }
    // no validation for tooltip
    if( !$this->_ov->required( $this->brief_statement ) )
    {
      $this->session->set_validationmsg('Brief statement is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->brief_statement, 255 ) )
    {
      $this->session->set_validationmsg('Brief statement cannot exceed max length of 255');
      $valid = false;
    }
    if( !$this->_ov->is_natural( $this->mandatory) )
    {
      $this->session->set_validationmsg('Mandatory flag is required');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->display_order) )
    {
      $this->session->set_validationmsg('Display order is required');
      $valid = false;
    }
    if( !$this->_ov->is_natural( $this->display_side) )
    {
      $this->session->set_validationmsg('Display side is required');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->max_length) )
    {
      $this->session->set_validationmsg('Invalid max length');
      $valid = false;
    }
    return $valid;
	}
}