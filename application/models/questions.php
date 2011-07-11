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
  var $max_length;
  var $display_side;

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
    return $valid;
	}
}