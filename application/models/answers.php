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

}
?>