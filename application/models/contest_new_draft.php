<?
// contest_new_draft model depends on the BaseProject model
$CI = & get_instance();
$CI->load->model_only('BaseProject');

class Contest_New_Draft extends BaseProject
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
    $this->_table = 'dt_projects';
    
    // We don't know what the project type is yet, so we'll figure out
    // what it is when we save.
    $this->_project_type = null;

    $this->_project_field_name = 'name';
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
      $this->db->delete('contest_answers', array ('project_id' => $this->id, 'question_id' => $question->id) );
      $answer = $this->input->post('question_' . $question->id);
      error_log(json_encode($answer));
      $values = array('project_id' => $this->id, 'question_id' => $question->id, 'answer' => $answer);     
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
      $this->db->where( array('project_id'=>$this->id) )->delete('dt_projects_styles');
      if ( $this->input->post('pref') == 1 ) 
        foreach( $style_ids as $style_id )
          $this->db->insert( 'dt_projects_styles', array('project_id'=>$this->id, 'style_id'=>$style_id) );
    }
  }
  
  public function hasStyle( $style = null)
  {
    if ( $style )
      $this->db->where('style_id',$style);
      
    return $this->db->where( array('project_id'=>$this->id) )->get('dt_projects_styles')->num_rows > 0;
  }
  
  public function getAnswer( $question_id )
  {
    $result = $this->db->select('answer')->where( array('project_id'=>$this->id,'question_id'=>$question_id) )->get('contest_answers');
    
    if ($result->num_rows() > 0)
    {
      return $result->row()->answer;
    }
    else
    {
      return null;
    }
  }
  
  // filling in baseproject abstract functions
  public function project_get_date() 
  { 
    return date('Y-m-d H:i:s');
  }

  public function project_get_amount()
  { 
    return 0;
  }
  
  public function project_get_total()
  {
    return 0;
  }
  
  public function project_get_entries()
  {
    return 0;
  }
  
  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_type()
  {
    // map contest types to config.site ids
    switch ($this->getContestType())
    {
      case 8:
        return $this->_project_type = $this->config->item('sites')->idea_contests;
      default:
        return $this->_project_type = $this->config->item('sites')->designtourney;
    }

  }
  
  public function getContestType()
  {
    $query = 'SELECT `type` FROM categories c
        INNER JOIN dt_project_types pt ON pt.category_id = c.id
        INNER JOIN dt_projects p ON p.project_type_id = pt.id
          WHERE p.id = ' . $this->id ;

    return $this->db->query($query)->row()->type;
  }
}