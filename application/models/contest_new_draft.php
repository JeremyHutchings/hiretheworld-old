<?

class Contest_New_Draft extends BaseModel
{
  // db attributes;
  /** @var integer dt_projects id */
  var $id;
  /** @var string */
  var $name;
  /** @var string */
  var $public_description;
  /** @var integer */
  var $project_type_id;
  /** @var integer */
  var $budget_type_id;
  /** @var string */
  var $tagline;
  /** @var string */
  var $organization_name;
  /** @var string */
  var $organization_description;
  /** @var string */
  var $length;
  /** @var integer */
  var $code;
  /** @var datetime */
  var $users_codes_id;
  /** @var datetime */
  var $saved;
  /** @var integer */
  var $promo_code_id;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  static $_TOURNEY_PERCENT = 0.1;
  /** @var static array */
  static $_FEATURES = array();
  /** @var static array */
  static $_BUDGET_TYPES = array();
  /** @var static array */
  static $_FEATURE_TYPES = array();
  /** @var static array */
  static $_QUESTION_TYPES = array('text'=>1,'slider'=>2); 
  /** @var static array */
  static $_TAXES = array(
    array('state'=>'AB', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'BC', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'MB', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NB', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NL', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NS', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NT', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NU', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'ON', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'PE', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'QC', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'SK', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'YT', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'AB', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'BC', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.12),
    array('state'=>'MB', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'NB', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.13),
    array('state'=>'NL', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.13),
    array('state'=>'NS', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.15),
    array('state'=>'NT', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'NU', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'ON', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.13),
    array('state'=>'PE', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'QC', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'SK', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'YT', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05)
  );

  /** contest_new_draft constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'contest_new_drafts';
  }
  
  public function validateChild()
	{
    return true;
  }
  
  public function saveAnswers()
  {
    $questions = $this->questions( null, null);
    foreach ($questions as $question)
    { 
      $this->db->delete('contest_answers', array ('project_id' => $this->id, 'question_id' => $question->id, 'belongs_to_draft'=>1) );
      $answer = $this->input->post('question_' . $question->id);
      error_log(json_encode($answer));
      $values = array('project_id' => $this->id, 'question_id' => $question->id, 'answer' => $answer, 'belongs_to_draft'=>1);     
      error_log(json_encode($values));
      $this->db->insert('contest_answers', $values);
    }
  }
  
  public function questions( $where = null, $type = 'text' )
  {
    if ( $where )
      switch ( $where )
      {
        case 'mandatory':
          $this->db->where( array('mandatory'=>1) );
          break;
        case 'optional':
          $this->db->where( array('mandatory'=>0) );
          break;
        default:
          break;
      }
  
  if ($type)
    $this->db->where('type', self::$_QUESTION_TYPES[$type]);
      
  $project_type_id = $this->input->post('project_type_id');
  return $this->db->select('question_name, question_text, id, brief_statement, max_length')->from('contest_questions')->where( array('project_type_id'=>$project_type_id) )->order_by('display_order')->get()->result();
  }
  
  public function saveFields()
  {
    $this->populate ( $this->input );
    $this->save();
  }
  
  public function saveStyles( $style_ids )
  { 
    if( $style_ids )
    { 
      $this->db->where( array('project_id'=>$this->id, 'belongs_to_draft'=>1) )->delete('dt_projects_styles');
      if ( $this->input->post('pref') == 1 ) 
        foreach( $style_ids as $style_id )
          $this->db->insert( 'dt_projects_styles', array('project_id'=>$this->id, 'style_id'=>$style_id, 'belongs_to_draft'=>1) );
    }
  }
  
  public function hasStyle( $style = null)
  {
    if ( $style )
      $this->db->where('style_id',$style);
      
    return $this->db->where( array('project_id'=>$this->id,'belongs_to_draft'=>1))->get('dt_projects_styles')->num_rows > 0;
  }
  
  public function getAnswer( $question_id )
  {
    $result = $this->db->select('answer')->where( array('project_id'=>$this->id,'question_id'=>$question_id,'belongs_to_draft'=>1))->get('contest_answers');
    
    if ($result->num_rows() > 0)
    {
      return $result->row()->answer;
    }
    else
    {
      return null;
    }
  }
}