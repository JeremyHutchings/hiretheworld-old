<?

class Contest_New_Drafts extends BaseModel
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

  /** contest_new_drafts constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'contest_new_drafts';
  }
  
  public function validateChild()
	{
    return true;
  }
}