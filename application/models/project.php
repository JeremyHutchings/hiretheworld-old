<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the project model
 *
 * This class manages the table for dt_projects.
 *
 * @package Application
 * @subpackage Models
 */
class Project extends BaseProject
{
  // db attributes;
  /** @var integer dt_projects id */
  var $id;
  /** @var integer system project id*/
  var $spid;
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
  var $audience_description;
  /** @var string */
  var $product_description;
  /** @var string */
  var $audience_comment;
  /** @var string */
  var $organization_uniqueness;
  /** @var string */
  var $specific_request;
  /** @var string */
  var $additional_comments;
  /** @var integer */
  var $number_of_pages;
  /** @var datetime */
  var $start_date;
  /** @var integer */
  var $length;
  /** @var integer */
  var $owner_id;
  /** @var string */
  var $code;
  /** @var datetime */
  var $extended;
  /** @var integer */
  var $users_codes_id;
  /** @var datetime */
  var $last_rated;
  /** @var integer */
  var $featured;
  /** @var datetime */
  var $saved;
  /** @var integer */
  var $status;
  /** @var integer */
  var $admin_status;
  /** @var integer */
  var $promo_code_id;
  /** @var integer */
  var $mkt_material_checked;
  /** @var integer */
  var $deleted;
  /** @var integer */
  var $refunded;
  /** @var string */
  var $owner_url;
  /** @var string */
  var $owner_url_title;
  /** @var string */
  var $owner_url_page_redirect;
  /** @var bool */
  var $hot_or_not_public;
  /** @var bool */
  var $hot_or_not_designers;
  /** @var bool */
  var $hot_or_not_friends;
  /** @var integer */
  var $hot_or_not_entry_rating;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  var $_budget_types;
  var $_feature_types;
  var $_features;

  /** @var static integer */
  static $_EXTENSION_LENGTH = 5;
  /** @var static integer */
  static $_EXTENSION_FEE = 39;
  /** @var static integer */
  static $_PER_PAGE = 15;
  /** @var static integer */
  static $_DEFAULT_PRIZE_COUNT = 2;
  /** @var static double */
  static $_TOURNEY_PERCENT = 0.2;
  /** @var static array */
  static $_STATUS = array('Draft'=>1, 'Open'=>2, 'Wrap Up'=>3, 'Complete'=>4, 'Refund'=>5, 'Moderation'=>6);
  /** @var static array */
  static $_ADMIN_STATUS = array(
    'new_contest'   => 1,
    'not_confident' => 2,
  );
  /** @var static array */
  static $_QUESTION_TYPES = array('text'=>1, 'slider'=>2, 'radio'=>3);
  /** @var static array */
  static $_GENERATED_TITLES = array(
    1 => 'Fun project_type_name Design for company_name',
    2 => 'company_name project_type_name Design',
    3 => 'Unique project_type_name Design Wanted for company_name',
    4 => 'New project_type_name Design for company_name',
    5 => 'Creative project_type_name Design for company_name',
    6 => 'Imaginative project_type_name Design for company_name',
    7 => 'Inspiring project_type_name Design for company_name',
    8 => 'Artistic project_type_name Design for company_name',
    9 => 'Captivating project_type_name Design for company_name',
  );

  // All log types for this model
  /** @var static array **/
  static $_LOG_TYPES = array(
    'new_project'                 => 10,    // New Contest has been made
    'first_project'               => 15,    // This is the users first project
    'feature_upgrade'             => 100,   // Contest owner has bought some feature upgrades. Fallback message type for feature upgrades
    'paid_extension'              => 101,   // Contest owner has bought an extension (succeeds feature_upgrade)
    'higher_total_prizes'         => 102,   // Contest owner has bought a prize increase (succeed feature_upgrade)
    'created_draft_project'       => 108,   // User has created a draft project
    'new_entries'                 => 110,   // Contest has received new entries
    'first_entry'                 => 111,   // Contest has received its first entry
    'feedback_reminder'           => 115,   // Contest has more than 15 entries after 48 hours and no feedback is given
    'comment_on_contest'          => 120,   // Contest has a public comment (not used yet)
    'contest_closed'              => 200,   // Contest has closed naturally
    'contest_closed_early'        => 201,   // Contest owner has closed contest early
    'all_winners_selected'        => 211,   // All winning entries have been selected (not used yet)
    'files_uploaded'              => 220,   // The first files have been uploaded
    'contest_complete'            => 240,   // Contest Complete.
    'hot_or_not_unlocked'         => 260,   // Hot Or Not is unlocked.
    'ceo_checkin'                 => 280,   // CEO checkin -- lead nurturing
    'first_marketing_checkin'     => 281,   // Marketing checkin -- lead nurturing
    'first_reminder'              => 282,   // System reminder for draft -- lead nurturing
    'second_reminder'             => 283,   // System reminder for draft -- lead nurturing
    'second_marketing_checkin'    => 284,   // Marketing checkin -- lead nurturing
    'third_reminder'              => 285,   // System reminder for draft -- lead nurturing
    'fourth_reminder'             => 286,   // System reminder for draft -- lead nurturing
    'set_generated'               => 300,   // Portfolio sets generated from completed contest
  );

  static $_REFUND_PRIZE_PCT = 0.05;
  static $_REFUND_PCT_EMP = 0.85;
  static $_MIN_REFUND_AMT = 20;

// min number of entries befor HON is unlocked
  public static $_HOT_OR_NOT_ENTRY_THRESHOLD = 20;

  // min number of hours before HON is unlocked
  public static $_HOT_OR_NOT_TIME_THRESHOLD = 48;

  /** dt_projects constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'dt_projects';

    // We don't know what the project type is yet, so we'll figure out
    // what it is when we save.
    $this->_project_type = null;

    $this->_project_field_name = 'name';
  }

  /**
   * Overrides the read method from the Application model and runs initializeProject() as well
   *
   * @param $id integer
   * @return boolean true if object is created, otherwise false
   */
  public function read($id)
  {
    if(parent::read($id))
    {
      $this->initializeProject($this->project_type_id, $this->budget_type_id);
      return true;
    }
    return false;
  }

  /**
   * Overrides the load method from the Application model and runs
   * initializeProject() as well
   *
   * @param $id integer
   * @return boolean true if object is created, otherwise false
   */
  public function load($data)
  {
    if(parent::load($data))
    {
      $this->initializeProject($this->project_type_id, $this->budget_type_id);
      return $this;
    }

    return false;
  }

  /**
   * handles aliases for complex statuses by generating a list of associated IDs
   *
   * @param {mixed} $status : a status to check
   */
  protected static function statusFilter( $status )
  {
    if( isset( $status ) and ($status != 'all') )
    {
      if (is_array($status))
      {
        $filter = array();
        foreach ($status as $cur)
        {
          $ret = self::statusFilter($cur);
          if( is_array($ret) ) $filter = array_merge($filter, $ret);
        }
        return $filter;
      }
      else
      {
        if( $status == 'wrapup' )
          return array(self::$_STATUS['Wrap Up']);
        elseif( $status == 'active' )
          return array(self::$_STATUS['Open'], self::$_STATUS['Wrap Up']);
        elseif( $status == 'draft' )
          return array(self::$_STATUS['Draft']);
        elseif( $status == 'archive' )
          return array(self::$_STATUS['Complete'], self::$_STATUS['Refund']);
        elseif( isset(self::$_STATUS[$status]) )
          return array(self::$_STATUS[$status]);
        elseif (is_numeric($status))
          return array($status);
      }
    }
    return array();
  }

  /**
   * prepares an array of filters for get/count functions
   *
   * @param {array} $conditions : filters
   *
   * @return {array} : a prepared list of filters
   */
  protected static function parseConditions($conditions = null)
  {
    if ( !is_array($conditions) ) $conditions = array();

    $ci = &get_instance();

    if ( isset($conditions['campaign_id']) )
    {
      $ci->db->join('users_campaigns', 'users_campaigns.user_id = dt_projects.owner_id', 'LEFT');
      $conditions['users_campaigns.campaign_id'] = $conditions['campaign_id'];
      unset($conditions['campaign_id']);
    }
    if ( isset($conditions['status']) )
      $conditions['status'] = self::statusFilter($conditions['status']);

    if ( isset($conditions['provider_id']) )
    {
      $ci->db->join('dt_entries', 'dt_entries.project_id = dt_projects.id')->join('dt_projects_winners', 'dt_projects_winners.entry_id = dt_entries.id', 'left')->select('max(dt_projects_winners.id) project_winner_id');
      $conditions['dt_entries.designer_id'] = $conditions['provider_id'];
      unset($conditions['provider_id']);
    }

    return $conditions;
  }

  /**
   * returns a list of all contests (including end date, sort and active fields)
   * filtered by given criteria
   *
   * @param {array}   $conditions:   filters
   * @param {array}   $order_by:     descending order of activity dates by default
   * @param {integer} $limit:        limiting the result set (optional)
   * @param {integer} $start:        starting row for the result set (optional)
   * @param {boolean} $hide_private: whether to return contests that have seach engine exclusion/nda
   *
   * @return {array} : a list of contests satisfying giving criteria
   */
  public function get( $conditions = null, $order_by = null, $limit = null, $start = null, $hide_private = false )
  {
    $ci = &get_instance();

    $conditions = self::parseConditions($conditions);

    if($hide_private)
      $ci->db->join('projects_features', 'dt_projects.id = projects_features.source_id AND site = 2 AND projects_features.feature_id IN (3, 4, 10, 11)', 'left')->where('projects_features.feature_id IS NULL');

    $ci->db->select('dt_projects.*, ADDDATE(dt_projects.start_date, dt_projects.length) as end_date, ABS( DATEDIFF( NOW(), ADDDATE(dt_projects.start_date, dt_projects.length) ) ) as sort, IF(ADDDATE(dt_projects.start_date, dt_projects.length) <= NOW(), "0", "1") as active', false);
    $ci->db->join('dt_project_types', 'dt_project_types.id = dt_projects.project_type_id');
    $ci->db->join('categories', 'dt_project_types.category_id = categories.id');
    $ci->db->group_by('dt_projects.id');

    if ( is_null($order_by) ) $order_by = array( 'end_date' => 'DESC' );
    if ( !is_null($limit) )
    {
      if ( !is_null($start) ) $ci->db->limit( $limit, $start );
      else $ci->db->limit( $limit );
    }

    return parent::get( $conditions, $order_by );
  }

  /**
   * returns the number of applications filtered by given parameters
   *
   * @param {array} $conditions : filters
   *
   * @return {integer}
   */
  public function count( $conditions = null )
  {
    $conditions = self::parseConditions($conditions);
    return parent::count( $conditions );
  }

  /**
   * Populates the global $_ARRAYS from the database, based on the project_type_id & budget_type_id passed in
   *
   * @param string new_project_type_id
   * @param string new_budget_type_id
   * @access public
   * @return null
   */
  public function initializeProject($new_project_type_id, $new_budget_type_id = 12)
  {
    $ci = &get_instance();

    $this->_budget_types = array();
    $this->_features = array();
    $this->_feature_types = array();

    // protect against sql injection attacks
    $new_project_type_id = intval($new_project_type_id);
    $new_budget_type_id = intval($new_budget_type_id);
    $date = (isset($this->start_date)) ? $this->start_date : dbdate();

    foreach ($this->get_feature_types() as $row)
    {
      $this->_feature_types[] = array('name'=> $row['name'], 'id'=> $row['id']);
    }

    $features = $this->available_budget_type_features($new_budget_type_id, $new_project_type_id, $date);
    foreach ( $features as $feature )
    {
      $this->_features[] = array('name'=>$feature['name'], 'code'=>$feature['code'], 'id'=>$feature['id'], 'can_edit'=>$feature['can_edit']==1, 'default'=>$feature['default']==1, 'price'=>$feature['price'], 'description'=>$feature['description']);
    }

    $budget_types = $this->get_budget_types($date);
    foreach ($budget_types as $type)
    {
      $cur_budget_type_features = $this->budget_type_features($type['id'], $new_project_type_id);;
      $this->_budget_types[] = array('id'=>$type['id'], 'name'=>$type['name'], 'code'=>$type['code'], 'fee'=>$type['fee'], 'deposit'=>$type['deposit'], 'features'=>$cur_budget_type_features, 'min_length'=>$type['min_length'], 'max_length'=>$type['max_length'], 'prize_multiplier'=>$type['prize_multiplier']);
    }

  }

  /**
   * return an array given by the query:
   *   SELECT id, name FROM feature_types
   *
   * @return array
   */
  private function get_feature_types()
  {
    $self = $this;
    return $this->scache(__METHOD__, function() use ($self) {
      $ci = &get_instance();

      return $ci->db->query('SELECT id, name FROM feature_types')->result_array();
    }, func_get_args());
  }

  /**
   * given a budget type id and project type id, return an array of
   * results of
   *   features_available
   *     inner join
   *   contest_budget_types_features_project_types
   *
   * Does not sanitize any values, including the date string, so make
   * sure that the date string is produced by a call to dbdate.
   *
   * @param int
   * @param int
   * @param date string
   * @return array
   */
  private function available_budget_type_features($budget_type_id, $project_type_id, $date)
  {
    $self = $this;
    return $this->scache(__METHOD__, function($budget_type_id, $project_type_id, $date) use ($self) {
      $ci = &get_instance();

      return $ci->db
        ->select('features_available.id, code, name, can_edit, price, default, description')
        ->from('features_available')
        ->join('contest_budget_types_features_project_types', ' features_available.id = contest_budget_types_features_project_types.feature_id')
        ->where('contest_budget_types_features_project_types.project_type_id', $project_type_id)
        ->where('contest_budget_types_features_project_types.budget_type_id', $budget_type_id)
        ->where('( features_available.start_date <= \''.$date.'\' AND ( features_available.end_date > \''.$date.'\' OR features_available.end_date IS NULL ) )')
        ->get()
        ->result_array();
    }, func_get_args());
  }

  /**
   * get budget types
   *
   * Does not sanitize $date
   *
   * @param date string
   * @return array
   */
  private function get_budget_types($date)
  {
    $self = $this;
    return $this->scache(__METHOD__, function($date) use ($self) {
      $ci = &get_instance();

      return $ci->db
        ->from('budget_types')
        ->where('( budget_types.site = '.config_item('sites')->designtourney.' AND budget_types.start_date <= \''.$date.'\' AND ( budget_types.end_date > \''.$date.'\' OR budget_types.end_date IS NULL ) )')
        ->get()
        ->result_array();
    }, func_get_args());
  }

  /**
   * given a budget type id and project type id, return an array of
   * feature ids
   *
   * @param int
   * @param int
   * @return array
   */
  private function budget_type_features($budget_type_id, $project_type_id)
  {
    $self = $this;
    return $this->scache(__METHOD__, function($budget_type_id, $project_type_id) use ($self) {
      $ci = &get_instance();

      $cur_budget_type_features = array();
      $features = $ci->db
        ->select('feature_id')
        ->from('contest_budget_types_features_project_types')
        ->where('budget_type_id', $budget_type_id)
        ->where('feature_type_id', 1)
        ->where('project_type_id', $project_type_id)
        ->get()
        ->result_array();

      foreach ( $features as $feature )
      {
        $cur_budget_type_features[] = $feature['feature_id'];
      }

      return $cur_budget_type_features;
    }, func_get_args());
  }

  /**
   * Returns 'true' if this project requires a rating.
   *
   * @return boolean
   */
  public function requiresRating()
  {
    $ci = &get_instance();

    $index = '_requires_rating_project_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $ci->db->from('dt_projects_winners')->where( array('dt_projects_winners.project_id'=>$this->id, 'dt_projects_winners.confirmed IS null'=>null) )->get()->num_rows() == 0;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns the file formats for this project.
   *
   * @return array : stdClass (dt_file_formats)
   */
  public function fileFormats()
  {
    $ci = &get_instance();

    $index = '_file_formats_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( $this->exists() )
      {
        $this->$index = $ci->db->select('dt_file_formats.*')->join('dt_file_formats', 'dt_file_formats.id = dt_projects_file_formats.file_format_id')->where('dt_projects_file_formats.project_id = '.$this->id)->get('dt_projects_file_formats')->result();
      }
      else
      {
        $this->$index = $ci->db->select('dt_file_formats.*')->join('dt_project_types_file_formats', 'dt_project_types_file_formats.file_format_id = dt_file_formats.id')->where('dt_project_types_file_formats.project_type_id = '.$this->project_type_id)->get('dt_file_formats')->result();
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns the styles in dt_styles that are associated with this project.
   *
   * @return array : stdClass (dt_styles)
   */
  public function styles()
  {
    $ci = &get_instance();

    if( $this->exists() )
    {
      $query = '
        SELECT dt_styles.*
        FROM dt_projects_styles
          JOIN dt_styles ON dt_projects_styles.style_id = dt_styles.id
          AND dt_projects_styles.project_id = '.$this->id;

      $query = $ci->db->query( $query );

      return $query->result();
    }

    return array();
  }

  /**
  * Returns true if the project has specific styles associated with it
  * If all the possible styles are selected for this project,
  * then it translates to "I don't have any preferences"
  *
  */
  public function hasStylePrefs()
  {
    $ci = &get_instance();

    $index = '_project_has_style_prefs_'.$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $num_project_styles = count( $this->styles() );
      $num_styles = $ci->db->count_all('dt_styles');
      $this->_custom_vars[$index] = ( $num_project_styles > 0 && $num_project_styles < $num_styles );
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Checks if the project has $style and returns 'true' if it does contain $style.
   *
   * @param style object $style : Using the id of this object to check if project has this style
   *
   * @return boolean
   */
  public function hasStyle($style)
  {
    if( !isset($this->styles) or !is_array($this->styles) )
      $this->styles = $this->styles();
    foreach($this->styles as $db_style)
    {
      if( $db_style->id == $style->id )
        return true;
    }
    return false;
  }

  public function saveFeatures($paid_features = null, $free_features = null, $date = null )
  {
    parent::saveFeatures(config_item('sites')->designtourney, $paid_features, $free_features, $date);
    $this->_custom_vars = array();
  }

  /**
  * save a single feature into the database
  */
  public function saveFeature( $feature_id, $feature_type, $date = null )
  {
    parent::saveFeature(config_item('sites')->designtourney, $feature_id, $feature_type, $date);
    $this->_custom_vars = array();
  }

  /**
  * Delete a singel feature from the database
  */
  public function deleteFeature( $feature_id )
  {
    parent::deleteFeature(config_item('sites')->designtourney, $feature_id);
    $this->_custom_vars = array();
  }

  /**
   * The styles in $style_ids are saved over the existing styles for this project.
   * The project deletes all its previous styles in dt_projects_styles, then saves each style in $style_ids.
   *
   * @param {array} $style_ids : Integer array of style ids
   */
  /**
   * Saves the answers of a form into contest_answers table, even if some form inputs are empty
   *
   * @return void
   * @param void
   */
  public function saveAnswers()
  {
    $ci = &get_instance();

    $questions = $this->questions( null, null );
    foreach ($questions as $question)
    {
      $ci->db->delete('contest_answers', array ('project_id' => $this->id, 'question_id' => $question->id) );
      $answer = $this->input->post('question_' . $question->id);
      if( $answer != false and trim($answer) != '' )
      {
        $values = array('project_id' => $this->id, 'question_id' => $question->id, 'answer' => $answer);
        $ci->db->insert('contest_answers', $values);
      }
    }
  }

  /**
  * Save a single answer into the database
  */
  public function saveAnswer( $question_id, $answer )
  {
    $ci = &get_instance();
    $this->deleteAnswer( $question_id );
    if( trim($answer) != '' )
      $ci->db->insert('contest_answers', array( 'project_id'=>$this->id, 'question_id'=>$question_id, 'answer'=>$answer ) );
  }

  /**
  * Delete a single answer from the database
  */
  public function deleteAnswer( $question_id )
  {
    $ci = &get_instance();
    $ci->db->delete('contest_answers', array ('project_id' => $this->id, 'question_id' => $question_id) );
  }

  public function saveStyles($style_ids)
  {
    $ci = &get_instance();

      $ci->db->where( array('project_id'=>$this->id) )->delete('dt_projects_styles');
    if( $style_ids )
    {
      foreach( $style_ids as $style_id )
        $ci->db->insert( 'dt_projects_styles', array('project_id'=>$this->id, 'style_id'=>$style_id) );
  }
  }

  /**
   * The file formats in $file_formats are saved over the existing file formats for this project.
   * The project deletes all its previous file formats from dt_project_file_formats.
   * Each format from $file_formats are then inserted into dt_project_file_formats with the project's id.
   *
   * @param {array} $file_formats : String array of dt_file_formats names
   */
  public function saveFileFormats($file_formats)
  {
    $ci = &get_instance();

    $ci->db->delete('dt_projects_file_formats', array('project_id'=>$this->id));
    $file_formats = explode(',', $file_formats);
    foreach( $file_formats as $format )
    {
      $format = trim( $format );
      if( $format != '' )
      {
        $result = $ci->db->where( array('name'=>$format) )->get('dt_file_formats');
        if( $result->num_rows() == 0 )
        {
          $ci->db->insert('dt_file_formats', array('name'=>$format));
          $format_id = $ci->db->insert_id();
        }
        else
          $format_id = $result->row()->id;

        $ci->db->insert('dt_projects_file_formats', array('project_id'=>$this->id, 'file_format_id'=>$format_id));
      }
    }
  }

  /**
   * Saves the prizes from $prizes into the project.
   * If $prizes not set but $date is set, then update all prizes in this project. Otherwise do nothing.
   *
   * @param integer array $prizes : A list of prize amounts that will be added into the project if set. Default null.
   * @param datetime $date : If set, $date will be updated into each prize. If $prizes is not set, all existing prizes for this project will be updated with $date. Default null.
   */
  public function savePrizes($prizes = null, $date = null)
  {
    $ci = &get_instance();

    if( is_array($prizes) )
    {
      $prize_rank = 1;
      rsort($prizes, SORT_NUMERIC);
      foreach( $prizes as $prize )
      {
        if( is_numeric($prize) )
        {
          $current_prize = $ci->db->select('dt_prizes.date, dt_prizes.prize_rank, sum(amount) as amount')->where( array('project_id'=>$this->id, 'prize_rank'=>$prize_rank) )->group_by('dt_prizes.prize_rank')->get('dt_prizes');
          if( $current_prize->num_rows() == 1 and isset( $current_prize->row()->date ) )
          {
            if( $prize - $current_prize->row()->amount > 0 )
              $ci->db->insert('dt_prizes', array('project_id'=>$this->id, 'amount'=>$prize - $current_prize->row()->amount, 'prize_rank'=>$prize_rank, 'date'=>$date));
          }
          elseif( $current_prize->num_rows() == 0 )
            $ci->db->insert('dt_prizes', array('project_id'=>$this->id, 'amount'=>$prize, 'prize_rank'=>$prize_rank, 'date'=>$date));
          else
            $ci->db->update('dt_prizes', array('amount'=>$prize, 'date'=>$date), array('project_id'=>$this->id, 'prize_rank'=>$prize_rank));
          $prize_rank++;
        }
      }
      $ci->db->delete('dt_prizes', array('project_id'=>$this->id, 'prize_rank >='=>$prize_rank));
    }
    if( !is_array($prizes) and isset($date) )
    {
      $ci->db->update('dt_prizes', array('date'=>$date), array('project_id'=>$this->id));
    }
  }

  /**
   * Approves this contest, setting it to open.
   *
   * After the contest is approved, approve all payment methods attached
   * to this contest.
   */
  public function approve()
  {
    $this->length += diff('now', $this->start_date)->days + 1;
    $this->status = self::$_STATUS['Open'];
    if ($this->save())
    {
      $ci = &get_instance();
      $ci->load->model_only('ProjectsPaymentMethod');

      return ProjectsPaymentMethod::setConfidences($this->project_get_project_id());
    }

    return false;
  }

  /**
   * Sets this contest as deleted.
   */
  public function delete()
  {
    $this->deleted = 1;
    return $this->save();
  }

  /**
   * Sets this contest as restored. Removes deletion and fraudulent contest flags.
   */
  public function restore()
  {
    $this->length += diff('now', $this->start_date)->days + 1;
    $this->deleted = 0;
    return $this->save();
  }

  /**
   * Returns 'true' if the prize with prize rank $prize_rank for this project is confirmed.
   *
   * @return boolean
   */
  public function isConfirmed($prize_rank)
  {
    $ci = &get_instance();

    $result = $ci->db->select('id')->from('dt_projects_winners')->where(array('project_id'=>$this->id, 'confirmed IS NOT null'=>null, 'prize_rank'=>$prize_rank))->get();
    return $result->num_rows() >= 1;
  }

  /**
   * Returns an array holding the dt_files entry and designer id that matches $file_id.
   * If $file_id is null, the function returns an array holding the dt_projects_files matching this project.
   * Returns 'false' on failure.
   *
   * @param integer $file_id
   *
   * @return {mixed} : boolean | stdClass (dt_files AND dt_entries.designer_id) | stdClass (dt_projects_files)
   */
  public function file( $file_id = null)
  {
    $ci = &get_instance();

    $index = '_file_'.$file_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( is_numeric($file_id) )
      {
        $this->$index = $ci->db->select('dt_files.*, dt_entries.designer_id')->join('dt_projects_winners', 'dt_projects_winners.id=dt_files.projects_winners_id')->join('dt_entries', 'dt_entries.id=dt_projects_winners.entry_id')->where( array('dt_files.id'=>$file_id) )->get('dt_files');
        if( $this->$index->num_rows() == 1 )
          $this->$index = $this->$index->row();
        else
          $this->$index = false;
      }
      else
      {
        $this->$index = $ci->db->where( array('project_id'=>$this->id) )->get('dt_projects_files');
        if( $this->$index->num_rows() == 1 )
          $this->$index = $this->$index->row();
        else
          $this->$index = false;
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /** Get design contest brief files **/

  public function files()
  {
    $index = '_project_files_'.$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $ci = &get_instance();
      $ci->load->model('file');
      if( $this->exists() )
        $this->_custom_vars[$index] = $ci->file->get( array('source_id'=>$this->id, 'type'=>$ci->file->type('dcbf')->id, 'deleted'=>0) );
      else
        $this->_custom_vars[$index] = array();
    }
    return $this->_custom_vars[$index];
  }

   /** Get idea contest brief files **/

  public function ideaFiles()
  {
    $index = '_project_files_'.$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $ci = &get_instance();
      $ci->load->model('file');
      if( $this->exists() )
        $this->_custom_vars[$index] = $ci->file->get( array('source_id'=>$this->id, 'type'=>$ci->file->type('icbf')->id, 'deleted'=>0) );
      else
        $this->_custom_vars[$index] = array();
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns the example completed projects of the types given
   *
   * If $randomize is true, order by effective ATDF, but add a
   * randomness of $n days.  If $firstPage is also true, all elements
   * marked for first page have an equal chance of being on the first
   * page.
   *
   * The random order is stable for 4 hour periods (i.e. the random
   * order changes at the beginning of every period (on the hour)).
   *
   * @param array $typeIDs contest type ids
   * @param int $limit the number of contest objects in the array
   * @param int $offset for pagination
   * @param int $exclude list of contest id's to exclude from the results
   * @param bool $randomize add randomness to result order
   * @return array :stdClass
   */
  public function exampleProjects($typeIds = null, $limit = null, $offset = 0, $exclude = -1, $firstPage = false, $randomize = false)
  {
    $ci = &get_instance();

    if ($randomize)
    {
      // generate a time-dependent stable random seed
      $random_seed = (int)(time() / (4 * 60 * 60));

      // get the number of projects marked as first page
      $first_page_count = $this->countOnFirstPage();
      $first_page_cutoff = 10;  // the number we want on the first page
      $first_page_cutoff_percent = $first_page_cutoff / $first_page_count;

      if ($firstPage)
      {
        $ci->db->order_by("IF(first_page AND (RAND({$random_seed}) <= {$first_page_cutoff_percent}), RAND({$random_seed}), 0)", 'DESC', false);
      }

      $ci->db->order_by("dt_projects.id + (RAND({$random_seed}) * 1000)", 'DESC', false);
    }
    else
    {
      if ($firstPage)
      {
        $ci->db->order_by('first_page', 'DESC');
      }

      $ci->db->order_by('start_date', 'DESC');
    }

    if (is_null($typeIds) or empty($typeIds))
    {
      $typeIds=array('1','33','13','17','18','9','11','34','7','15','35');
    }

    $results = $ci->db->select('dt_projects.*,
            bpd.num_entries entryCount,
            bpp.amount prize_amount,
            IF(pt.name = \'Business Card\', \'Bus. Card\', pt.name) project_type,
            projects.project_id as global_id', false)
            ->join('projects', 'projects.project_job_id = dt_projects.id AND projects.project_type = 2')
            ->join('mkt_metadata_contest', 'dt_projects.id=mkt_metadata_contest.contest_id')
            ->join('bp_dt_healthy bpd', 'bpd.project_id = projects.project_id')
            ->join('bp_payment_by_project bpp', 'bpp.project_id = projects.project_id')
            ->join('dt_project_types pt', 'pt.id = dt_projects.project_type_id')
            ->where('dt_projects.deleted',0)->where('dt_projects.refunded',0)
            ->where('dt_projects.id NOT IN (SELECT source_id FROM projects_features JOIN features_available ON features_available.id = projects_features.feature_id WHERE projects_features.site = '.config_item('sites')->designtourney.' AND features_available.code IN ( \'see\', \'nda\' ))')
            ->where_in('dt_projects.project_type_id',$typeIds)
            ->where_not_in('dt_projects.id',$exclude)
            ->limit($limit, $offset)
            ->get('dt_projects')->result();

    return $results;
  }

  public function exampleWrapupProjects($limit = 5)
  {
    $ci = &get_instance();

    $employer_ids = $ci->db->select('user_id')
      ->where('c_wcount >' , 1)->order_by('rand()')->limit($limit)
      ->get('bp_employer_stats')->result();

    $employer_ids = extract_subelements_from_array($employer_ids, 'user_id');

    $contests = $ci->db->where_in('owner_id', $employer_ids)->order_by('start_date ASC')->get('dt_projects')->result();

    $ordered_contests = array();

    foreach($contests as $contest)
    {
      $ordered_contests[$contest->owner_id][] = $contest;
    }

    return $ordered_contests;
  }

  /**
   * Returns the number of example completed projects of the types given
   *
   * @param array $typeIDs contest type ids
   * @return array :stdClass
   */
  public function countExampleProjects( $typeIds = null)
  {
    $ci = &get_instance();

    if(is_null($typeIds) or empty($typeIds))
      $typeIds=array('1','33','13','17','18','9','11','34','7','15','35');

    return $ci->db->select('count(*) cnt')
    ->join('mkt_metadata_contest', 'dt_projects.id=mkt_metadata_contest.contest_id')
            ->where_in('dt_projects.project_type_id',$typeIds)
            ->where('dt_projects.deleted',0)->where('dt_projects.refunded',0)
            ->where('dt_projects.id NOT IN (SELECT source_id FROM projects_features JOIN features_available ON features_available.id = projects_features.feature_id WHERE projects_features.site = '.config_item('sites')->designtourney.' AND features_available.code IN ( \'see\', \'nda\' ))')
            ->get('dt_projects')->row()->cnt;

  }

/**
 * Returns true if project is on the first page of the gallery
 *
 * @return bool
 */
  public function onFirstPage()
  {
    $ci = &get_instance();

    return $ci->db->select('count(*) as cnt')->where(array('contest_id' => $this->id, 'first_page' => 1))->get('mkt_metadata_contest')->row()->cnt > 0;
  }

  /**
 * Returns the number of projects on the first page of the gallery
 *
 * @return int
 */
  public function countOnFirstPage()
  {
    $ci = &get_instance();

    return $ci->db->select('count(*) as cnt')->where(array('first_page' => 1))->get('mkt_metadata_contest')->row()->cnt;
  }

  public function newsletterJobs( $limit=3 )
  {
    $ci = &get_instance();

    return $ci->db->select('mkt_metadata_job.user_name, mkt_metadata_job.total_earned, categories.name as category_name, fr_jobs.*')
      ->join('mkt_metadata_job', 'fr_jobs.id=mkt_metadata_job.job_id')
      ->join('skills_and_subcategories', 'fr_jobs.category_id=skills_and_subcategories.category_id')
      ->join('categories', 'skills_and_subcategories.category_id=categories.id')
      ->order_by('fr_jobs.publish_date')
      ->limit($limit)
      ->get('fr_jobs')
      ->result();
  }


  /**
   * Returns paid projects, filtered by $project_type and $status if set.
   * Paid projects are projects in the design contest (dt_projects) table.
   *
   * @param integer $page_number : Used for pagination purposes
   * @param integer $project_type_id
   * @param string $status : Used for filtering, indicates if the project has to be open
   *
   * @return array : stdClass (dt_projects)
   */
  public function paidProjects($page_number = null, $project_type_id = null, $status = null, $category_type = null)
  {
    $ci = &get_instance();

    $index = '_paid_projects_'.$page_number.'_'.$project_type_id.'_'.$status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $conditions['start_date !='] = 'null';
      $conditions['deleted'] = 0;
      if( is_numeric($page_number) )
        $ci->db->limit(self::$_PER_PAGE, ($page_number -1 ) * self::$_PER_PAGE);
      if( is_numeric($project_type_id) )
        $conditions['project_type_id'] = $project_type_id;
      if( $status == 'open' )
        $conditions['ADDDATE(dt_projects.start_date, dt_projects.length) >'] = dbtime();
      if ( is_numeric($category_type) )
        $conditions['categories.type'] = $category_type;
      $this->$index = $this->get( $conditions, array('active'=>'desc', 'sort'=>'asc') );
      $this->_custom_vars[$index] = true;

    }

    return $this->$index;
  }

  /**
   * Returns the number of paid projects, filtered by $project_type_id and $status if set.
   * Paid projects are projects in the design contest (dt_projects) table.
   *
   * @param integer $project_type_id
   * @param string $status
   *
   * @return integer
   */
  public function numberOfPaidProjects($project_type_id = null, $status = null, $category_type = null)
  {
    $ci = &get_instance();

    $index = '_number_of_paid_projects_'.$project_type_id.'_'.$status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $conditions['start_date !='] = 'null';
      $conditions['deleted'] = 0;
      if( is_numeric($project_type_id) )
        $conditions['project_type_id'] = $project_type_id;
      if( $status == 'open' )
        $conditions['ADDDATE(dt_projects.start_date, dt_projects.length) >'] = dbtime();
      if( is_numeric($category_type) )
      {
        $ci->db->join('dt_project_types', 'dt_project_types.id = dt_projects.project_type_id');
        $ci->db->join('categories', 'dt_project_types.category_id = categories.id');
        $conditions['categories.type'] = $category_type;
      }
      $this->$index = $ci->db->select('count(distinct dt_projects.id) as num')->from('dt_projects')->where( $conditions )->get()->row()->num;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Sets a 'where' clause in $ci->db to match to the $user->id to owner_id.
   *
   * @param user object $user
   */
  public function setOwner($user)
  {
    $ci = &get_instance();

    $ci->db->where( array('owner_id'=>$user->id) );
  }

  /**
   * Retrieves active (start date before current date, end date after current date) projects, ordered by $order_by.
   *
   * @param array $order_by : String array. Default value is array('dt_projects.id'=>'asc')
   *
   * @return array : stdClass (dt_projects)
   */
  public function active($order_by = array('dt_projects.id'=>'asc'))
  {
    return $this->get( array('ADDDATE(dt_projects.start_date, dt_projects.length) >='=>dbtime(), 'start_date <='=>dbtime()), $order_by);
  }

  /**
   * Retrieves future (null start date) projects, ordered by $order_by.
   *
   * @param array $order_by : String array. Default value is array('dt_projects.id'=>'asc')
   *
   * @return array : stdClass (dt_projects)
   */
  public function future($order_by = array('dt_projects.id'=>'asc'))
  {
    return $this->get( array('start_date'=>null), $order_by );
  }

  /**
   * Retrieves contests in moderation, ordered by $order_by
   *
   * $order_by is a string array.  Return an array of dt_project
   * objects.
   *
   * @param array
   * @return array
   */
  public function moderation($order_by = array('dt_projects.id'=>'asc'))
  {
    return $this->get(array('status' => self::$_STATUS['Moderation']), $order_by);
  }

  /**
   * Retrieves archived (ended contests with a winner selected) projects, ordered by $order_by.
   *
   * @param array $order_by : String array. Default value is array('dt_projects.id'=>'asc')
   *
   * @return array : stdClass (dt_projects)
   */
  public function archived($order_by = array('dt_projects.id'=>'asc'))
  {
    $ci = &get_instance();

    $ci->db->join('dt_projects_winners', 'dt_projects_winners.project_id=dt_projects.id', 'left');
    $ci->db->where('dt_projects_winners.entry_id !=', 'null');
    return $this->get( array('ADDDATE(dt_projects.start_date, dt_projects.length) <'=>dbtime(), 'dt_projects_winners.confirmed IS NOT null'=>null), $order_by );
  }

  /**
   * Retrieves recent (ended contests without a winner selected) projects, ordered by $order_by.
   *
   * @param array $order_by : String array. Default value is array('dt_projects.id'=>'asc')
   *
   * @return array : stdClass (dt_projects JOIN dt_projects_winners)
   */
  public function recent($order_by = array('dt_projects.id'=>'asc'))
  {
    $ci = &get_instance();

    $ci->db->select('dt_projects.*, dt_projects_winners.*');
    $ci->db->join('dt_projects_winners', 'dt_projects_winners.project_id=dt_projects.id', 'left');
    $ci->db->where('(dt_projects_winners.entry_id IS null OR dt_projects_winners.confirmed IS null)');
    return $this->get( array('ADDDATE(dt_projects.start_date, dt_projects.length) <'=>dbtime(), 'start_date !='=>'null'), $order_by );
  }

  /**
   * returns entries for a project. Maybe be filtered by 'rated' or 'unrated',
   * userid, and any custom conditions. results  by prize_rank, rating,
   *
   * @param mixed $filter specify rated or unrated entries only
   * @param int $page specify offset from page 1 (1 page = 40 entries (12 entries for closed contests));
   *    defaults to 1
   * @param mixed $condition any additional conditions to be added in an AND
   *    WHERE clause; defaults to null
   * @param mixed $or_condition any additional conditions added in on OR WHERE
   *    clause; defaults to null
   * @param dt_user $user specify entries by a particular user; defaults to
   *    null
   * @access public
   * @return array
   */
  public function entries($filter = null, $page = 1, $condition = null, $or_condition = null, $user = null, $order = 'rating', $limit = null)
  {
    $ci = &get_instance();

    $winners_selected = $this->winnersSelected();
    $sort_sql =
      array(
        'mkt'      => 'dt_entries.deleted asc, dt_entries.withdrawn asc, isWinner desc, dt_entries.winner_rank asc, dt_projects_winners.prize_rank asc, dt_entries.rating desc, dt_entries.position asc',
        'rating'   => 'dt_entries.deleted asc, dt_entries.withdrawn asc, isWinner desc, dt_projects_winners.prize_rank asc, dt_entries.rating desc, dt_entries.position asc',
        'number'   => 'dt_entries.deleted asc, dt_entries.withdrawn asc, dt_entries.number asc',
        'newest'   => 'dt_entries.deleted asc, dt_entries.withdrawn asc, dt_entries.date desc',
        'feedback' => 'dt_entries.deleted asc, dt_entries.withdrawn asc, total desc',
        'dj_public'    => '(dt_entries.public_rate_total / dt_entries.public_rate_num) DESC',
        'dj_friend'    => '(dt_entries.friends_rate_total / dt_entries.friends_rate_num) DESC',
        'dj_designers' => '(dt_entries.designers_rate_total / dt_entries.designers_rate_num) DESC',
        'dj'           => '((dt_entries.designers_rate_total + dt_entries.public_rate_total + dt_entries.friends_rate_total)
                            / (dt_entries.designers_rate_num + dt_entries.public_rate_num + dt_entries.friends_rate_num)) DESC',
      );

    if( !isset($sort_sql[$order]) )
      $order = 'rating';

    if ( !isset($user) )
    {
      $ci->db->select('IF(`dt_projects_winners`.`id` is not null, "1", "0") as isWinner', false);
      $ci->db->select('count(dt_entries_votes.name) as total');
      $ci->db->order_by($sort_sql[$order]);
    }
    elseif( $user->designedFor($this) )
    {
      $ci->db->select('IF(`dt_entries`.`designer_id` = '.$user->id.', `dt_entries`.`rating` + 1, "0") as isMine', false);
      $ci->db->select('IF(`dt_projects_winners`.`prize_rank` is not null, `dt_projects_winners`.`prize_rank`, "0") as prizeRank', false);
      $ci->db->select('IF(`dt_entries`.`rating` = -1, "1", "0") as notInterested', false);
      $ci->db->order_by('prizeRank desc, isMine desc, dt_entries.deleted asc, dt_entries.withdrawn asc, notInterested asc, dt_entries.number desc ');
    }
    else
    {
      $ci->db->select('IF(`dt_projects_winners`.`id` is not null, "1", "0") as isWinner', false);
      $ci->db->select('IF(`dt_entries`.`rating` = -1, "1", "0") as notInterested', false);
      $ci->db->order_by($sort_sql[$order]);
    }

    if( $filter == 'unrated' )
      $ci->db->where( array('dt_entries.rating'=>'0') );
    elseif( $filter == 'rated' )
      $ci->db->where( 'dt_entries.rating != 0' );
    else
    {
      $filter = explode('-', $filter);
      $filter = end($filter);
      if( is_numeric($filter) )
        $ci->db->where( array('dt_entries.group_id'=>$filter) );
    }
    if( isset($condition) )
      $ci->db->where( $condition );
    if( isset($or_condition) )
      $ci->db->or_where( $or_condition );

    if( isset($page) )
    {
      $ci = &get_instance();
      $ci->load->model('entry', 'entry', true);
      if( $winners_selected )
      {
        $start = ($page - 1) * entry::$_PER_PAGE_CLOSED;
        $offset = entry::$_PER_PAGE_CLOSED;
      }
      else
      {
        if( !empty($limit) )
        {
          $start = ($page - 1) * $limit;
          $offset = $limit;
        }
        else
        {
          $start = ($page - 1) * entry::$_PER_PAGE;
          $offset = entry::$_PER_PAGE;
        }
      }
      $ci->db->limit($offset, $start);
    }
    elseif( !empty( $limit ) )
      $ci->db->limit($limit);

    // ninja-banning
    if (is_object($user) && ($user instanceof HTW_User))
    {
      $ci->db->where('(users.ninja_ban = 0 OR users.id = ' . (int)$user->id . ')', null, true);
    }
    else
    {
      $ci->db->where('users.ninja_ban', 0);
    }

    $ci->db->select('dt_entries.*, users.user_name as designer');
    $ci->db->where('dt_entries.project_id = '.$this->id);
    $ci->db->where('users.banned', 0);
    $ci->db
      ->join('dt_entries_votes', 'dt_entries_votes.entry_id=dt_entries.id', 'left')
      ->join('users', 'users.id=dt_entries.designer_id')
      ->join('dt_projects_winners', 'dt_projects_winners.entry_id=dt_entries.id', 'left')
      ->group_by('dt_entries.id')
      ->from('dt_entries');

    return $ci->db->get()->result();
  }

  public function hot_or_not_entries($check_user = null, $page = false, $limit = null, $entry_rating = 0)
  {
    $ci = &get_instance();

    $check_user = $ci->db->escape($check_user);
    $ci->db->select("dt_entries.*, IF(dt_hot_or_not.id IS NULL, 0, 1) as rated, dt_hot_or_not.rating", false)
             ->join('dt_hot_or_not', " dt_entries.id = dt_hot_or_not.entry_id AND dt_hot_or_not.user = {$check_user}", 'left')
             ->where('dt_entries.project_id',$this->id)
             ->where('dt_entries.deleted', 0)
             ->where('dt_entries.withdrawn', 0)
             ->where('dt_entries.rating >=', (int)$entry_rating)
             ->group_by('dt_entries.id')
             ->order_by(' rated asc, dt_hot_or_not.modified asc, dt_entries.rating desc ');

    if( $page !== false)
    {
      if( !empty($limit) )
      {
        $start = ($page - 1) * $limit;
        $offset = $limit;
      }
      else
      {
        $start = ($page - 1) * entry::$_PER_PAGE;
        $offset = entry::$_PER_PAGE;
      }

      $ci->db->limit($offset, $start);
    }
    else if( $limit !== null )
    {
      $ci->db->limit($limit);
    }

    return $ci->db->get('dt_entries')->result();
  }

  /**
   * Returns total number of ratings on this project for this user
   *
   * @param  mixed $user can be the user_id/email/ or unique cookie
   */
  public function userVoteStats($user)
  {
    $ci = &get_instance();

    return $ci->db->select('count(*) cnt, MAX(dt_hot_or_not.modified) last_rated')
             ->where('user',$user)
             ->where('dt_projects.id', $this->id)
             ->join('dt_entries', 'dt_entries.id = dt_hot_or_not.entry_id')
             ->join('dt_projects', 'dt_projects.id = dt_entries.project_id')
             ->get('dt_hot_or_not')
             ->row();
  }

  /**
   * Returns entries for this project, filtered by six parameters and ordered by rating and position.
   *
   * @param boolean $five
   * @param boolean $four
   * @param boolean $three
   * @param boolean $two
   * @param boolean $one
   * @param boolean $unrated
   *
   * @return array : stdClass (dt_entries)
   */
  public function pdfEntries($five, $four, $three, $two, $one, $unrated)
  {
    $ci = &get_instance();

    $condition = '';
    if($five)
    {
      if($condition == '')
        $condition ='(rating=5';
      else
        $condition .=' OR rating=5';
    }
    if($four)
    {
      if($condition == '')
        $condition ='(rating=4';
      else
        $condition .=' OR rating=4';
    }
    if($three)
    {
      if($condition == '')
        $condition ='(rating=3';
      else
        $condition .=' OR rating=3';
    }
    if($two)
    {
      if($condition == '')
        $condition ='(rating=2';
      else
        $condition .=' OR rating=2';
    }
    if($one)
    {
      if($condition == '')
        $condition ='(rating=1';
      else
        $condition .=' OR rating=1';
    }
    if($unrated)
    {
      if($condition == '')
        $condition ='(rating=0';
      else
        $condition .=' OR rating=0';
    }
    $query = '
      SELECT *
      FROM dt_entries
      WHERE deleted=0
      AND project_id = '.$this->id;
    if($condition !='')
      $query .= ' AND '.$condition.')';
    $query .= ' order by dt_entries.rating, dt_entries.position';
    $result = $ci->db->query($query);
    return $result->result();
  }

  /**
   * Checks to see if Hot or Not is unlocked
   *
   * @return boolean
   */
  public function isHoNUnlocked()
  {
    if( !$this->exists() )
      return false;

    $num_entries = $this->numberOfEntries(null, array('dt_entries.deleted'=>0, 'dt_entries.withdrawn'=> 0));
    $now = strtotime('now');
    $contest_ending = strtotime($this->end_date());
    $hours = ($contest_ending - $now) / 3600;

    return ($num_entries >= self::$_HOT_OR_NOT_ENTRY_THRESHOLD || ($hours > 0 && $hours <= self::$_HOT_OR_NOT_TIME_THRESHOLD));
  }

  /**
   * Returns the number of entries for this project.
   *
   * @param string $filter
   * @param array $condition
   *
   * @return integer
   */
  public function numberOfEntries($filter = null, $condition = null, $include_higher = false)
  {
    $ci = &get_instance();

    $index = '_numberOfEntries_' . $this->id;
    if (isset($condition))
    {
      $index .= implode('_', $condition);
      $index .= implode('_', array_keys($condition));
    }

    $filter_index = '_numberOfEntries_' . $this->id . '_filter_' . ($include_higher ? 1 : 0);
    if( !isset($this->_custom_vars[$index]) or !isset($this->_custom_vars[$filter_index]) or ($this->_custom_vars[$filter_index] != $filter) )
    {
      if ( isset($condition) )
        $ci->db->where( $condition );

      if( $filter == 'unrated' )
        $ci->db->where( array('dt_entries.rating'=>'0') );
      elseif( $filter == 'rated' )
        $ci->db->where( 'dt_entries.rating !=', '0' );
      elseif( $filter == '1' || $filter == '2' || $filter == '3' || $filter == '4' || $filter == '5' || $filter == '-1' )
      {
        if( $include_higher )
          $ci->db->where( array('dt_entries.rating >='=>$filter) );
        else
          $ci->db->where( array('dt_entries.rating'=>$filter) );
      }

      $result = $ci->db->select('Count(id) as number')->from('dt_entries')->where( array('project_id'=>$this->id) )->get();
      $this->_custom_vars[$index] = true;
      $this->_custom_vars[$filter_index] = $filter;
      $this->$index = $result->row()->number;
    }
    return $this->$index;
  }

  /**
   * Returns the total number of undeleted comments for this project.
   *
   * @return integer
   */
  public function commentsCount()
  {
    return $this->countUserComments();
  }

  /*
  * countUserComments
  * returns the number of comments for the specified user
  *
  * @param int $user_id
  * @return int
  */
  public function countUserComments($user_id = null)
  {
    $ci = &get_instance();
    $ci->load->model_temp('SystemProject', true);

    $project_id = $this->project_get_project_id();

    $ci->db
      ->from('comments AS c')
      ->join('projects AS p', 'c.project_id = p.project_id AND p.project_type = ' . SystemProject::type_id('designtourney') . ' AND p.project_deleted = 0')
      ->where('c.freelancer_id', null)
      ->where('c.feedback', 0)
      ->where('c.deleted', 0)
      ->where('c.project_id', $project_id);

    if (!empty($user_id))
    {
      $ci->db->where('c.user_id', $user_id);
    }

    return $ci->db->count_all_results();
  }

  /**
   * Returns the total number of designers for this project.
   *
   * @return integer
   */
  public function designersCount()
  {
    $ci = &get_instance();

    return $ci->db->select('COUNT(DISTINCT `designer_id`) as designer_count')->from('dt_entries')->where(array('project_id'=>$this->id))->get()->row()->designer_count;
  }

  /**
   * Returns all of desingers in this project
   *
   * @return array designer_ids
   */
  public function designers()
  {
    $ci = &get_instance();

    return $ci->db->select('designer_id')
                    ->from('dt_entries')
                    ->where(array('project_id'=>$this->id))
                    ->group_by('designer_id')
                    ->get()->result();
  }

  /**
   * Returns the rounded average number of undeleted comments over all project. @todo unsure
   *
   * @return integer
   */
  public function averageComments()
  {
    $ci = &get_instance();

    $ci->load->model_only('SystemProject');

    $ci->db
      ->from('comments AS c')
      ->join('projects AS p', 'c.project_id = p.project_id AND p.project_type = ' . SystemProject::type_id('designtourney') . ' AND p.project_deleted = 0')
      ->where('c.freelancer_id', null)
      ->where('c.feedback', 0)
      ->where('c.deleted', 0);
    $total_comments = $ci->db->count_all_results();

    $ci->db
      ->from('projects AS p')
      ->where('p.project_type', SystemProject::type_id('designtourney'))
      ->where('p.project_deleted', 0);
    $total_projects = $ci->db->count_all_results();

    return (round($total_comments / $total_projects));
  }

  /**
   * Returns the rounded average number of entries over all project. @todo unsure
   *
   * @return integer
   */
  public function averageEntryCount($all = false)
  {
    $ci = &get_instance();

    return round($ci->db
    ->select('AVG(`designer_amount`) AS average_designers
          FROM (SELECT COUNT(`dt_entries`.`designer_id`) AS designer_amount
            FROM `dt_projects`
              JOIN `dt_project_types` ON `dt_projects`.`project_type_id` = `dt_project_types`.`id`
              JOIN `categories` ON `dt_project_types`.`category_id` = `categories`.`id`
              JOIN `dt_entries` ON `dt_entries`.`project_id`=`dt_projects`.`id`
                WHERE dt_entries.deleted = 0'.($all ? '' : ' AND categories.type = '.$this->projectType()->category()->type).'
                  GROUP BY `dt_projects`.`id`) AS t1')->get()->row()->average_designers);
  }

  /**
   * Returns the rounded average number of designers over all project. @todo unsure
   *
   * @return integer
   */
  public function averageDesignerCount($all = false)
  {
    $ci = &get_instance();

    return round($ci->db
    ->select('AVG(`designer_amount`) AS average_designers
          FROM (SELECT COUNT(DISTINCT `dt_entries`.`designer_id`) AS designer_amount
            FROM `dt_projects`
              JOIN `dt_project_types` ON `dt_projects`.`project_type_id` = `dt_project_types`.`id`
              JOIN `categories` ON `dt_project_types`.`category_id` = `categories`.`id`
              JOIN `dt_entries` ON `dt_entries`.`project_id`=`dt_projects`.`id`
                WHERE dt_entries.deleted = 0'.($all ? '' : ' AND categories.type = '.$this->projectType()->category()->type).'
                  GROUP BY `dt_projects`.`id`) AS t1')->get()->row()->average_designers);
  }

  /**
   * Returns the rounded average number of money awarded over all projects. @todo unsure
   *
   * @return integer
   */
  public function averageAwardAmount()
  {
    $ci = &get_instance();

    return round($ci->db
    ->select('AVG(`award_amount`) AS average_award_amount
          FROM (SELECT SUM(`dt_prizes`.`amount`) AS award_amount
            FROM `dt_projects`
              JOIN `dt_project_types` ON `dt_projects`.`project_type_id` = `dt_project_types`.`id`
              JOIN `categories` ON `dt_project_types`.`category_id` = `categories`.`id`
              JOIN `dt_prizes` ON `dt_prizes`.`project_id`=`dt_projects`.`id`
                 WHERE `categories`.`type` = '. $this->projectType()->category()->type .'
                  GROUP BY `dt_projects`.`id`) AS t1')->get()->row()->average_award_amount);
  }

  /**
   * Returns the length of the project. If length is not set, the function will return 7.
   *
   * @return integer
   */
  public function length()
  {
    if(!$this->exists())
      return 7;
    else
      return $this->length;
  }

  public function logMessageList($messageType, $lastProcessed = null, $options = null)
  {
    return $this->logMessageList2($messageType, $lastProcessed, $options);
  }

  /**
   * Returns 'true' if the project is published (if there is a start date).
   *
   * @return boolean
   */
  public function published()
  {
    return isset($this->start_date);
  }

  /**
   * Returns 'true' if the project has ended (if the end date ended already).
   *
   * @return boolean
   */
  public function ended()
  {
    return strtotime( $this->end_date() ) < strtotime('now');
  }

  /**
   * Returns 'true' if the project has been soft-deleted.
   *
   * @return boolean
   */
  public function isDeleted()
  {
    return $this->deleted;
  }

  /**
   * Returns the referral code for this project. Returns false on failure.
   *
   * @return string|false
   */
  public function referralCode()
  {
    $ci = &get_instance();

    if( isset($this->users_codes_id) )
    {
      return $ci->db->from('users_codes')->where( array('id'=>$this->users_codes_id) )->get()->row()->code;
    }
    return false;
  }

  /**
   * Returns the ids from users_codes where code field matches $referral_code. Returns null if not found.
   *
   * @param string $referral_code
   *
   * @return boolean
   */
  public function referralCodeId($referral_code)
  {
    $ci = &get_instance();

    if( trim($referral_code) == '' )
    {
      return null;
    }
    else
    {
      $result = $ci->db->from('users_codes')->where( array('code'=>$referral_code) )->get();
      if( $result->num_rows() > 0 )
      {
        $result = $result->result();
        return $result[0]->id;
      }
      else
      {
        return null;
      }
    }
  }

  /**
   * The total amount of budget on the project, including the combined prize amounts, administrator fees and feature fees.
   *
   * @param string $include_tax : If true, the total amount also includes tax fees. Default true.
   *
   * @return integer
   */
  public function amount( $include_tax = true, $include_adjustments = true)
  {
    $amount = $this->combinedPrizeAmounts() + $this->adminFee() + $this->featuresFee() + $this->extensionFee();
    if( $include_tax )
      $amount += $this->tax();
    if( $include_adjustments )
      $amount += $this->adjustment();
    return $amount;
  }

  /**
   * Returns the combined prize amounts (including prizes that are already won) for this project.
   *
   * @return integer
   */
  public function combinedPrizeAmounts()
  {
    $ci = &get_instance();

    if (!$this->exists())
    {
      return 0;
    }

    $ci->db->select('sum(dt_prizes.amount) as num')->from('dt_prizes')->where('dt_prizes.project_id = '.$this->id);
    if (!$this->status('Draft'))
    {
      // necessary to make sure that we display the correct prize amount
      // for contests that have started
      $ci->db->where('date IS NOT NULL');
    }

    return $ci->db->get()->row(0)->num;
  }

  /**
   * Returns the extension fee of the project. Returns 0 if there is no extension on this project.
   *
   * @return integer
   */
  public function extensionFee($forced = false)
  {
    if($this->extended or $forced)
      return self::$_EXTENSION_FEE;
    else
      return 0;
  }

  /**
   * Returns the service fee charged for this tourney/contest.
   *
   * @param integer $prize_rank : If defined, return only the service fee charged for this prize. Return service fee for all prizes if $prize_rank is null. Default null.
   *
   * @return integer
   */
  public function tourneyCharge($prize_rank = null)
  {
    if($prize_rank)
      return $this->prize($prize_rank)->amount * self:: $_TOURNEY_PERCENT;
    else
      return $this->combinedPrizeAmounts() * self:: $_TOURNEY_PERCENT;
  }

  /**
   * If there is a promo code, return the discounted price after applying the promotional discount.
   * Returns 0 if there is no promo code.
   *
   * @return integer
   */
  public function adjustment()
  {
    if( $this->hasPromoCode() )
    {
      if( $this->promoCode()->type == promocode:: $_TYPES['credit'] )
      {
        return - $this->promocode()->amount;
      }
      else
        return - $this->adminFee() * $this->promoCode()->percentage() / 100;
    }
    else
      return 0;
  }

  /**
   * Returns the total tax (tourney tax, feature tax, extension tax) for this project.
   *
   * @param string $item : Used to get specific tax types. Currently will work with 'extension_tax' for getting the extension tax. Default null.
   */
  public function tax($item=null, $state = null)
  {
    if( !$this->exists() )
      return false;

    $tourney_tax = 0;
    $feature_tax = 0;
    $extension_tax = 0;

    $date = ($this->published()) ? $this->start_date : dbtime();

    if( empty($state) and $this->owner()->address($date)->country()->code == 'CA' )
      $state = $this->owner()->address($date)->state;

    if( !empty( $state ) )
    {
      if( is_null($item) )
      {
        $tourney_tax = ( $this->adminFee() + $this->tourneyCharge() + $this->adjustment() ) * $this->taxRate( $state );
        $feature_tax = $this->featuresFee() * $this->taxRate( $state );
        $extension_tax = $this->extensionFee() * $this->taxRate( $state );
      }
      else
      {
        switch($item)
        {
          case 'extension_tax':
            $extension_tax = self::$_EXTENSION_FEE * $this->taxRate( $state );
            break;
        }
      }
    }

    return $tourney_tax + $feature_tax + $extension_tax;
  }

    /**
  * Call the parent taxRate with the proper date
  *
  */
  public function taxRate( $state = null )
  {
    if( $this->published() )
      $date = $this->start_date;
    else
      $date = dbtime();

    return parent::taxRate( $date, $state );
  }

  /**
   * Returns the total fees (administrative fees and features fees) related to this project.
   *
   * @return integer
   */
  public function fees()
  {
    return $this->adminFee() + $this->featuresFee() + $this->extensionFee();
  }

  /**
   * Returns the prize with prize rank $prize_rank for this project. Returns empty array if no entry found.
   *
   * @param integer $prize_rank
   *
   * @return array | stdClass (dt_prizes with fields 'id', 'project_id', 'prizes_rank', 'confirmed', 'date', sum(dt_prizes.amount) as 'amount')
   */
  function prize($prize_rank)
  {
    $ci = &get_instance();

    $index = '_prize_'.$this->id.'_'.$prize_rank;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $ci->db->select('dt_prizes.id, dt_prizes.project_id, dt_prizes.prize_rank, dt_prizes.confirmed, dt_prizes.date, SUM(dt_prizes.amount) as amount')->where(array('project_id'=>$this->id, 'prize_rank'=>$prize_rank ) )->group_by('dt_prizes.prize_rank')->get('dt_prizes')->row();
      $this->_custom_vars[$index] = true;
    }

    if (count($this->$index))
    {
      return $this->$index;
    }
    else
    {
      return (object)(array('id' => null, 'project_id' => null, 'prizes_rank' => null, 'confirmed' => null, 'date' => null, 'amount' => null));
    }
  }

  /**
   * Selects the prize rank of the prize with the id $prize_id.
   *
   * @param integer $prize_id
   *
   * @return integer
   */
  function prizeRankFromId($prize_id)
  {
    $ci = &get_instance();

    return $ci->db->select('dt_prizes.prize_rank')->from('dt_prizes')->where(array('dt_prizes.id'=>$prize_id))->get()->row();
  }

  /**
   * Returns 'true' if the prize with id $prize_id is already won by a user. @deprecated
   *
   * @param integer $prize_id
   *
   * @return boolean
   */
  function prizeIsGiven($prize_id)
  {
    $ci = &get_instance();

    return $ci->db->select('id')->from('dt_projects_winners')->where(array('prize_id'=>$prize_id))->get()->num_rows() == 1;
  }

  /**
   * Return the prizes entries for this project, with $available and $all as filters for the result.
   *
   * @param boolean $available : If true, filter out prizes that are already won by a user. Default false.
   * @param boolean $all : If true, select all fields from dt_prizes, else just the 'project_id, 'prize_rank', 'confirmed' 'date' and sum(amount) as 'amount' fields. Default false.
   *
   * @return array : stdClass (dt_prizes)
   */
  function prizes($available = false, $all = false)
  {
    $ci = &get_instance();

    $index = '_prizes'.$this->id.'_'.$available.'_'.$all;
    if( !isset($this->_custom_vars[$index]) )
    {
      if($available)
      {
        if( $all )
          $this->$index = $ci->db->select('dt_prizes.*')->from('dt_prizes')->where('dt_prizes.project_id ='.$this->id.' AND `dt_prizes`.`prize_rank` NOT IN (SELECT `prize_rank` FROM `dt_projects_winners` WHERE `project_id` = '.$this->id.')')->order_by('prize_rank', 'asc')->get()->result();
        else
          $this->$index = $ci->db->select('dt_prizes.project_id, dt_prizes.prize_rank, dt_prizes.confirmed, dt_prizes.date, sum(amount) as amount')->from('dt_prizes')->where('dt_prizes.project_id ='.$this->id.' AND `dt_prizes`.`prize_rank` NOT IN (SELECT `prize_rank` FROM `dt_projects_winners` WHERE `project_id` = '.$this->id.')')->group_by('prize_rank')->order_by('prize_rank', 'asc')->get()->result();
      }
      else
      {
        if( $all )
          $this->$index = $ci->db->select('dt_prizes.*')->where( array('project_id'=>$this->id))->order_by('prize_rank', 'asc')->get('dt_prizes')->result();
        else
          $this->$index = $ci->db->select('dt_prizes.project_id, dt_prizes.prize_rank, dt_prizes.confirmed, dt_prizes.date, sum(amount) as amount')->where( array('dt_prizes.project_id'=>$this->id))->group_by('prize_rank')->order_by('prize_rank', 'asc')->get('dt_prizes')->result();
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns the number of prizes for this project.
   *
   * @return integer
   */
  public function numberOfPrizes()
  {
    $ci = &get_instance();

    if (empty($this->id)) return self::$_DEFAULT_PRIZE_COUNT;
    else return $ci->db->select('count(distinct dt_prizes.prize_rank) as num')->from('dt_prizes')->where('dt_prizes.project_id = '.$this->id)->get()->row(0)->num;
  }

  /**
   * Returns 'true' if all the winners are selected.
   *
   * @return boolean
   */
  public function winnersSelected()
  {
    $ci = &get_instance();

    $index = '_closed_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $winners_result = $ci->db->select('id')->from('dt_projects_winners')->where( array('project_id'=>$this->id) )->get();
      $prizes_result = $ci->db->select('id')->from('dt_prizes')->where( array('project_id'=>$this->id) )->group_by('prize_rank')->get();
      $this->_custom_vars[$index] = true;
      $this->$index = ($prizes_result->num_rows() == $winners_result->num_rows());
    }
    return $this->$index;
  }

  /**
   * Returns the number of files uploaded by a specified winner or by all winners if user id is null
   * @return int
   */
  public function fileUploaded($user_id = null)
  {
    $ci = &get_instance();

    $ci->db->select('COUNT(*) cnt')->from('files')->join('dt_projects_winners', 'files.source_id = dt_projects_winners.id')->where('files.type = 6 AND dt_projects_winners.project_id = '.$this->id);

    if( !is_null($user_id) )
      $ci->db->join('dt_entries', 'dt_projects_winners.entry_id = dt_entries.id')->where( array('dt_entries.designer_id' => $user_id) );

    return $ci->db->get()->row()->cnt;
  }

  /**
   * Returns the winners of this project. Filters by $prize_rank if set.
   *
   * @param integer $prize_rank   Optional. The prize_rank to filter by.
   * @param integer $user_id      Optional. The user ise to filter by.
   *
   * @return array : stdClass (dt_projects_winners)
   */
  public function winners($prize_rank = null, $user_id = null)
  {
    $ci = &get_instance();

    $index = '_winners_'.$prize_rank.'_'.$this->id.'_'.$user_id;
    if( !isset($_custom_vars[$index] ) )
    {

      $result = $ci->db->select('dt_projects_winners.*, users.id as user_id')->from('dt_projects_winners')->join('dt_entries', 'dt_projects_winners.entry_id = dt_entries.id')->join('users', 'dt_entries.designer_id = users.id');
      if (isset($user_id)) {
        $result->where('users.id', $user_id);
      }

      if( isset($prize_rank) )
      {
        $name = $index.'_model';
        $ci = &get_instance();
        $ci->load->model('projectwinner', $name, true);

        $this->$index = $ci->$name->load($result->where( array('dt_projects_winners.project_id'=>$this->id, 'dt_projects_winners.prize_rank'=>$prize_rank) )->get()->row());
      }
      else
      {
        $result = $result->where( array('dt_projects_winners.project_id'=>$this->id) )->order_by('dt_projects_winners.prize_rank', 'ASC')->get();
        $this->$index = $result->result();
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * calculates marketing ranks for this contest's entries.
   * Gives a rating to the best entry for each designer based on the prize rank and entry star rating.
   * Does not use the same designer more than once except if he has several winning entries.
   *
   * @return void
   */
  public function updateEntriesRanks()
  {
    $ci = &get_instance();

    // Set rank for all the entries to the number of designers in this contest + 1
    $defaultRank = $ci->db->query("select count(distinct designer_id) cnt from dt_entries where project_id=?", array($this->id))->row()->cnt;
    $defaultRank = $defaultRank + 1;
    $ci->db->query('update dt_entries set is_winner = 0, winner_rank = ? where project_id=?', array($defaultRank, $this->id));

    // Find best entries. One top-rated entry for each participating designer
    $query = '
      select u.entry_id, u.is_winner, @num := @num+1 rownum from (
      select e1.designer_id, max(e1.id) entry_id,
             e1.rating + if(w1.id is null, 0, 1 + 5/w1.prize_rank) rank,
             max(if(w1.id is null, 0, 1)) is_winner
        from dt_entries e1
        left join dt_projects_winners w1 on w1.entry_id = e1.id and w1.project_id = e1.project_id
       where e1.deleted = 0 and e1.withdrawn = 0 and e1.project_id = ?
         and e1.rating + if(w1.id is null, 0, 1 + 5/w1.prize_rank) =
            (select max(e2.rating + if(w2.id is null, 0, 1 + 5/w2.prize_rank))
               from dt_entries e2
               left join dt_projects_winners w2 on w2.entry_id = e2.id and w2.project_id = e2.project_id
              where e1.project_id = e2.project_id and e1.designer_id = e2.designer_id
                and ifnull(w1.id,0) = ifnull(w2.id, 0) and e2.deleted = 0 and e2.withdrawn = 0)
            group by e1.designer_id, e1.rating+if(w1.id is null, 0, 5/w1.prize_rank)
       order by 3 desc) u';

    $ci->db->query('set @num := 0');
    $res = $ci->db->query($query, array($this->id))->result();

    // Set rank for qualified entries
    foreach( $res as $cur )
    {
      $ci->db->query('update dt_entries set is_winner = ?, winner_rank = ? where id = ?', array($cur->is_winner, $cur->rownum, $cur->entry_id));
    }
  }

  public function numberOfWinners($prize_rank = null)
  {
    $ci = &get_instance();

    $index = '_number_of_winners_'.$prize_rank.'_'.$this->id;
    if( !isset($_custom_vars[$index] ) )
    {
      $ci->db->select('COUNT(dt_projects_winners.id) cnt')->from('dt_projects_winners');
      if( !is_null($prize_rank) )
      {
        $ci->db->where(array('dt_projects_winners.prize_rank' => $prize_rank));
      }
      $this->$index = $ci->db->where( array('dt_projects_winners.project_id'=>$this->id) )->get()->row()->cnt;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns the dt_user object for the owner of this project.
   *
   * @return dt_user Object
   */
  public function owner($htw_user = false)
  {
    $index = '_owner_'.$this->owner_id. ($htw_user ? '_htw' : '');
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      if($htw_user)
      {
       $this->$index = $this->getRelatedModel( 'htw_user', 'owner_id' );
      }
      else if ($this->isType('dt_project'))
      {
        $this->$index = $this->getRelatedModel( 'dt_user', 'owner_id' );
      }
      else if ($this->isType('idea_contest'))
      {
        $this->$index = $this->getRelatedModel( 'it_user', 'owner_id' );
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns the dt_user object for the affiliate of this project.
   *
   * @return dt_user Object
   */
  public function affiliate()
  {
    $ci = &get_instance();

    $this->users_codes_id = 121;
    $index = '_affiliate_'.$this->users_codes_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $result = $ci->db->from('users_codes')->where( array('id'=>$this->users_codes_id) )->get();
      $result = $result->result();
      $ci = &get_instance();
      $ci->load->model('dt_user', $name, true);
      $ci->$name->read( $result[0]->user_id );
      $this->_custom_vars[$index] = true;
      $this->$index = $ci->$name;
    }
    return $this->$index;
  }

  /**
   * Returns the dt_files entries of the winning files, filtered by $prize_rank.
   *
   * @param integer $prize_rank
   *
   * @return array : stdClass (dt_files fields 'id', 'name' as 'file_name, 'designer_id')
   */
  public function winningFiles($prize_rank)
  {
    $index = '_winning_files_'.$prize_rank.'_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $pw = $ci->load->model_temp('projectwinner');
      $pw->read( array('project_id'=>$this->id, 'prize_rank'=>$prize_rank) );
      $file = $ci->load->model_temp('file');
      $this->_custom_vars[$index] = $file->get( array('source_id'=>$pw->id, 'type'=>$file->type('dcwu')->id, 'deleted'=>0) );
    }
    return $this->_custom_vars[$index];
  }

  /**
   * @deprecated may be deprecated, could not find usage
   *
   * @param integer $prize_rank
   */
  public function setConfirmed($prize_rank)
  {
    $ci = &get_instance();

    $ci->db->where( array('project_id'=>$this->id, 'prize_rank'=>$prize_rank) );
    $ci->db->update('dt_projects_winners', array('confirmed'=>dbtime()));
  }

  /**
   * Returns the projectType object of this project.
   *
   * @return ProjectType Object
   */
  public function projectType( $typeId = null )
  {
    if( is_null($typeId) )
      $typeId = $this->project_type_id;
    $index = '_temp_project_type'.$typeId;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $ci = &get_instance();
      $this->$index = $ci->load->model_temp('projectType', false, true);
      $this->$index->read( $typeId );
    }
    return $this->$index;
    // return $this->getRelatedModel('projecttype', 'project_type_id');
  }

  /**
   * Returns the minimum price of the project.
   *
   * @param: $typeId int
   * @return double
   */
  public function minimumPrize( $typeId = null, $true_minimum = false )
  {
    $ci = &get_instance();

    // If wer'e dealing with a project that's of type web page,
    // then the minimum prize amount is the minimum of the project type
    // + $150 for each additional pages.
    if( strtolower( $this->projectType( $typeId )->name ) == 'web page' && !$true_minimum )
    {
      $question_id = $ci->db->where('question_name', 'number_of_pages')->where('project_type_id', $this->projectType( $typeId )->id)->get('contest_questions')->row()->id;
      $number_of_pages = $this->getAnswer( $question_id );
      return $this->projectType( $typeId )->minimum_price + ( $number_of_pages - 1 ) * 150;
    }
    else
      return $this->projectType( $typeId )->minimum_price;
  }

  /**
   * returns the detailed feedback score for the given user on the current project
   *
   * @param {id} $user_id : the owner id of this project or the project winner's user id
   *
   * @return array
   */
  public function feedback( $user_id, $source_id )
  {
    if( !$this->exists() )
      return false;

    if( $this->owner_id == $user_id )
      $user_type = 'client';
    else
      $user_type = 'provider';

    $ci = &get_instance();
    $comment = $ci->load->model_only('comment');

    $htw_user = $ci->load->model_temp('htw_user', true);
    $projectwinner = $ci->load->model_temp('projectwinner', true);

    $ratings = array();
    foreach($this->winners() as $winner)
    {
      $projectwinner->read($winner->id);
      if ( $user_type == 'client' or $user_id == $projectwinner->entry()->designer_id ) // This is to filter out entries that do not belong to the provider from showing up
      {
        $htw_user->read($projectwinner->entry()->designer_id);

        $rating = new stdClass;
        $rating->designer_id = $htw_user->id;
        $rating->user_name = $htw_user->user_name;
        $rating->score = rating::average(false, $user_id, null, $projectwinner, $this->id);

        // extracting the comment string from the comment object
        $rating->comment = $projectwinner->feedbackComments($user_type);

        /*
           if the current stdClass object $rating..
           1. has a score bigger than 0 and the designer is already in the array, this means that a previous feedback entry has been added for this designer. Since the designer can only have one rating, the previous $rating in the array must have a score of 0, so replace it.
           2. if the score is bigger than 0 and the designer is not in the array, it should be added to the $ratings array.
           3. if the score is 0, but the designer is not in the array, then $rating should be added to the $ratings array as a placeholder for this designer.
        */
        $designer_pos = self::designer_array_search($rating->designer_id, $ratings);
        if ( !empty($rating->score) and ($designer_pos !== false) ) // case 1
          $ratings[$designer_pos] = $rating;
        else if ($designer_pos === false) // case 2 and 3
          $ratings[] = $rating;
        unset($rating);
      }
    }
    if ( count($ratings) < 1) // If winners have not been chosen
    {
      $rating = new stdClass;
      $rating->score = 0; // Sets a 0-scored rating
      $ratings[] = $rating; // Set one feedback display for each prize
      unset($rating);
    }
    return $ratings;
  }

  /**
   * Returns the trimmed name of this project, trimmed down to 40 characters with trailing ' ...' appended.
   *
   * @return string $name
   */
  public function trimmedName()
  {
    $name = $this->name;
    if(strlen($name) > 40 )
    {
      $name = substr($name, 0, 40);
      $name .= ' ...';
    }
    return $name;
  }

  /**
   * returns the payment method used to pay for the contest
   *
   * @return object payment method
   */
  public function contestPayMethod()
  {
    $ci = &get_instance();

    $contestPayment = $ci->db->get_where('payments', array('project_id'=>$this->id))->row();
    $contestPaymentMethod = $ci->db->get_where('payment_methods', array('id'=>$contestPayment->source_id, 'deleted'=>0))->row();
    $ci->load->model('paymentmethod', 'paymentMethod', true);
    return $this->paymentMethod->load($contestPaymentMethod);
  }


  /**
   * It inserts a record in the database, for the designer to sign the NDA on this project.
   *
   * @param user object $user : The designer user
   */
  public function signNDA($user)
  {
    $ci = &get_instance();

    $ci->db->insert('dt_ndas', array('designer_id'=>$user->id, 'project_id'=>$this->id));
  }

  /**
   * Returns 'true' if the project is extendable.
   * A project is extendable if it is published, it has not ended, and it has not been extended before.
   *
   * @return boolean
   */
  public function extendable()
  {
    return ( $this->published() and !$this->ended() and !$this->extended );
  }

  /**
   * Retrieves the code for this project.
   * If the project does not exist in the database, a new code is generated.
   *
   * @return string
   */
  public function getCode()
  {
    $ci = &get_instance();

    if( $this->exists() )
    {
      $result = $ci->db->select('code')->from('dt_projects')->where( array('id'=>$this->id) )->get();
      $result = $result->row();
      return $result->code;
    }
    else
    {
      $string = '';
      $length = 5;
      $characters = '0123456789abcdefghijklmnopqrstuvwxyz';
      for ($p = 0; $p < $length; $p++)
      {
        $string .= $characters[mt_rand(0, strlen($characters) - 1)];
      }
      return $string;
    }
  }

  /**
   * Returns 'true' if the code $code matches this project's code.
   *
   * @param string $code
   *
   * @return boolean
   */
  public function valid($code)
  {
    return $code == $this->code;
  }

  /**
   * Generates the end date for this project using the start_date and length of the project.
   *
   * @return datetime
   */
  public function end_date()
  {
    $date = $this->start_date;
    if( is_null($date) )
      $date = time();
    else
      $date = strtotime($date);
    $date = strtotime('+'.$this->length.' days', $date);
    return dbtime($date);
  }

  /**
   * Return all undeleted comments for this project.
   *
   * @return array : stdClass (comments)
   */
  public function comments($deleted = 0)
  {
    $index = '_comments_' . $this->id;
    if (!isset($this->_custom_vars[$index]))
    {
      $project_id = $this->project_get_project_id();

      $ci = &get_instance();
      $ci->db
        ->from('comments')
        ->where('project_id', $project_id)
        ->where('freelancer_id', null)
        ->where('feedback', 0)
        ->order_by('date', 'desc');

      if (empty($deleted))
      {
        $ci->db->where('deleted', 0);
      }

      $this->_custom_vars[$index] = $ci->db->get()->result();
    }

    return $this->_custom_vars[$index];
  }

  /**
   * Returns number of all entries for this project, since the last rated date.
   *
   * @return {integer}
   */
  public function entriesSinceLastRated()
  {
    $ci = &get_instance();

    $index = '_entries_since_last_rated_'.$this->id;

    if( !isset($this->_custom_vars[$index]) )
    {
      if( is_null( $this->last_rated ) )
        $this->last_rated = $this->start_date;

      if( !is_null( $this->last_rated ) )
        $ci->db->where( array('date >= ' => $this->last_rated) );

      $this->_custom_vars[$index] = $ci->db
        ->select('COUNT(*) cnt')
        ->where( array('project_id' => $this->id) )
        ->get('dt_entries')->row()->cnt;
    }

    return $this->_custom_vars[$index];
  }

  /**
   * Returns the promotional rate for this project.
   *
   * @return float
   */
  private function promotionalRate()
  {
    $ci = &get_instance();

    $result = $ci->db->select('rate')->from('users_codes')->where( array('id'=>$this->users_codes_id) )->get();
    return $result->row()->rate;
  }

  /**
   * Gets the corresponding answers (if they exist) to a given project ID
   *
   * @param $question_id int
   * @return $answer string
   */
  public function getAnswer($question_id = null)
  {
    $ci = &get_instance();

    $result = $ci->db->select('answer')->from('contest_answers')->where( array('question_id'=>$question_id) )->where( array('project_id'=>$this->id) )->get();

    //no answers are saved for this id or id is null
    if ($result->num_rows() > 0)
    {
      return $result->row()->answer;
    }
    else
    {
      return '';
    }
  }

  /**
   * Gets the corresponding question (if they exist) for a given question text or id
   *
   * @param $question_id mixed
   *
   * @return $question stdObject
   */
  public function question( $question_id )
  {
    $ci = &get_instance();

    if( is_numeric( $question_id ) )
      return $ci->db->from('contest_questions')->where( 'id', $question_id )->get()->row();
    else
      return $ci->db->from('contest_questions')->where( 'question_name', $question_id )->where( 'project_type_id', $this->project_type_id )->get()->row();
  }

  /**
   * Queries database for all questions with the display_side set to $side
   *
   * @param tinyint(1) $side
   * @return array of objects or empty on failure
   */
  public function briefQuestions( $side )
  {
    $ci = &get_instance();

    $result = $ci->db->select('question_name, question_text, id, brief_statement, display_side')->from('contest_questions')->where( array('display_side'=>$side) )->where( array('project_type_id'=>$this->project_type_id, 'type'=>self::$_QUESTION_TYPES['text']) )->order_by('display_order')->get();
    return $result->result();
  }

  /**
   * Queries database for all questions with a given project_type_id
   *
   * @param void
   * @return array of objects or empty on failure
   */
  public function questions( $where = null, $type = 'text, radio' )
  {
    $ci = &get_instance();

    if ( $where )
      switch ( $where )
      {
        case 'mandatory':
          $ci->db->where( array('mandatory'=>1) );
          break;
        case 'optional':
          $ci->db->where( array('mandatory'=>0) );
          break;
        default:
          break;
      }

    if ($type) {
      $types_array = explode(',', $type);
      foreach( $types_array as $type )
        $types[] = self::$_QUESTION_TYPES[ trim( $type ) ];
      $ci->db->where_in('type', $types);
    }

    return $ci->db->select('question_name, question_text, id, brief_statement, max_length, options, type')->from('contest_questions')->where( array('project_type_id'=>$this->project_type_id) )->order_by('display_order')->get()->result();

  }

  /**
   * Gets the contest type from the database
   *
   * @param void
   * @return string identifying contest type
   */
  public function getContestType()
  {
    if (!$this->exists())
    {
      return false;
    }

    return $this->cache(__METHOD__, function($id) {
      $id = (int)$id;
      $query = "
        SELECT `type` FROM categories c
        INNER JOIN dt_project_types pt ON pt.category_id = c.id
        INNER JOIN dt_projects p ON p.project_type_id = pt.id
        WHERE p.id = {$id};
      ";

      $ci = &get_instance();
      return $ci->db->query($query)->row()->type;
    }, array($this->getPK()));
  }

  /**
   * Gets the contest type name from the database
   *
   * @param void
   * @return string contest type name
   */
  public function getContestTypeName()
  {
    $ci = &get_instance();

    if( !$this->exists() )
      return false;

    $query = 'SELECT pt.`name` FROM categories c
        INNER JOIN dt_project_types pt ON pt.category_id = c.id
        INNER JOIN dt_projects p ON p.project_type_id = pt.id
          WHERE p.id = ' . $this->id ;

    return $ci->db->query($query)->row()->name;
  }

  /**
   * returns a CSS class with a background icon indicating this contest's type
   *
   * @return {string}
   */
  public function getTypeIcon()
  {
    $ci = &get_instance();
    $ci->load->model('category', 'category', true);

    $contestType = $this->getContestType();

    if( $contestType == category::$_TYPES['dt_project'] )
      return 'icon-design-contest';
    elseif( $contestType == category::$_TYPES['idea_contest'] )
      return 'icon-idea-contest';
    elseif( $contestType == category::$_TYPES['video_contest'] )
      return 'icon-video-contest';
    else //something broke, however we should show something
      return 'icon-idea-contest';
  }

  /**
   * returns a CSS class with a background icon indicating this contest's status
   *
   * @return {string}
   */
  public function getStatusIcon()
  {
    if( $this->status == self::$_STATUS['Open'] )
      return 'icon-status-green';
    elseif( $this->status == self::$_STATUS['Wrap Up'] )
      return 'icon-status-yellow';
    elseif( $this->status == self::$_STATUS['Draft'] )
      return 'icon-status-white';
    else
      return 'icon-status-red';
  }

  public function getContestTypeString()
  {
    $ci = &get_instance();
    $ci->load->model('category', 'category', true);
    $contestType = $this->getContestType();
    switch ($contestType)
    {
      case category::$_TYPES['dt_project']:
        return 'Design Contest';
        break;
      case category::$_TYPES['idea_contest']:
        return 'Idea Contest';
        break;
      case category::$_TYPES['video_contest'];
        return 'Video Contest';
        break;
      default: //something broke, we should probably go to home page
        return 'Contest';
    }
  }

  public function type($url = false)
  {
    if($url)
      return $this->projectType()->type_url;
    else
      return $this->projectType()->name;
  }

  public function typeFull()
  {
    return $this->projectType()->name.' '.$this->getContestTypeString();
  }

  public function budget()
  {
    return money($this->combinedPrizeAmounts());
  }

  /**
   * If $status is set, return 'true' if $status matches this project's status.
   * If $status is null, return the status text or null if not found.
   *
   * @param string $status : Default null
   *
   * @return boolean|string
   */
  public function status( $status = null )
  {
    if(is_null($status))
    {
      foreach (self::$_STATUS as $status_text=>$status_value)
      {
        if( $this->status == $status_value )
          return $status_text;
      }

      return null;
    }
    else
      return self::$_STATUS[$status] == $this->status;
  }

  /** Updates the status of the project to 'Complete' */
  public function complete()
  {
    $this->status = self::$_STATUS['Complete'];
    $this->save();
    $this->updateEntriesRanks();
    $this->logClassMessage(Project::$_LOG_TYPES['contest_complete']);
  }

  public function filesRequired()
  {
    switch ($this->project_type_id)
    {
      case 29:
      case 30:
      case 31:
      case 32:
      case 33:
        return false;
      break;

      default:
        return true;
      break;
    }
  }

  /*
   * Changes the projects status to 'Completed' and sets the refunded flag
   */
  public function refund()
  {
    $this->refunded = 1;
    $this->complete();
  }

  /**
   * Looks at the bp tables that has the pre calculated healthiness of contests
   *
   */
  public function healthiness()
  {
    $ci = &get_instance();
    $row = $ci->db->where('project_id', $this->project_get_project_id())
                  ->get('bp_dt_healthy')->row();

    if( !$row )
      return 0;

    return round($row->total_health);
  }

  /**
   * Retrieves all entries (that haven't been deleted) for a given contest, regardless of query result size
   * This is used in Idea Contests as pagination there is done via jquery
   *
   * @access public
   * @param void
   * @return array : stdClass (dt_entries)
   */
  public function getAllEntries()
  {
    $ci = &get_instance();

    $ci->db->order_by('isWinner desc, dt_projects_winners.prize_rank asc, dt_entries.deleted asc, dt_entries.withdrawn asc, dt_entries.rating desc, dt_entries.position asc');
    $ci->db->select('IF(`dt_projects_winners`.`id` is not null, "1", "0") as isWinner', false);

    $ci->db->select('dt_entries.*, users.user_name as designer');
    $ci->db->where('dt_entries.project_id', $this->id);
    $ci->db->where('dt_entries.deleted', 0);

    return $ci->db->join('users', 'users.id=dt_entries.designer_id')->join('dt_projects_winners', 'dt_projects_winners.entry_id=dt_entries.id', 'left')->get('dt_entries')->result();
  }

  /**
   * Retrieves all entries ordered by top rated/winner first with max 1 entry per user
   *
   * @access public
   * @param int : number of entries to return
   * @return array : stdClass (dt_entries)
   */
  public function getUniqueEntries($limit = 4)
  {
    $ci = &get_instance();

    $query = "
      SELECT u.user_name, e1.*
      FROM users u, dt_entries e1
      WHERE u.id = e1.designer_id
        AND e1.project_id = {$this->id}
        AND e1.deleted=0
        AND e1.withdrawn=0
        AND e1.rating >=0
        AND e1.winner_rank IN
        (
          SELECT MIN(e2.winner_rank)
          FROM dt_entries e2
          WHERE e1.project_id = e2.project_id
          AND e1.designer_id = e2.designer_id
        )
      GROUP BY u.user_name, e1.winner_rank
      ORDER BY winner_rank ASC
      LIMIT {$limit}";

      return $ci->db->query($query)->result();
  }

  /**
   * Retrieves all entries ordered by top rated/winner first with a filter for entries that we don't want
   *
   * @access public
   * @param array : array of entry ids to exclude
   * @param int : number of entries to return
   * @return array : stdClass (dt_entries)
   */
  public function getMoreEntries($filter, $limit = 1)
  {
    $ci = &get_instance();

    $query = 'SELECT u.user_name, e1.*
      FROM users u, dt_entries e1
      WHERE u.id = e1.designer_id AND e1.project_id='.$this->id.' AND e1.deleted=0 AND e1.withdrawn=0 AND e1.rating >=0
      AND e1.id NOT IN ('.implode(", ",$filter).')
      ORDER BY winner_rank ASC

      LIMIT '.$limit;

      return $ci->db->query($query)->result();
  }

  public function site()
  {
    if( $this->projectType()->category()->is('dt_project') )
      return 'designtourney';
    if( $this->projectType()->category()->is('idea_contest') )
      return 'idea_contests';
  }

  public function endContest()
  {
    $new_length = diff(dbtime(), $this->start_date)->days;

    $this->changeStatus(self::$_STATUS['Wrap Up']);
    $this->length = $new_length;
    $this->save();
  }

  public function listParticipants()
  {
    $ci = &get_instance();

    return $ci->db->select('users.*')->join('users', 'dt_entries.designer_id = users.id')->where( array('dt_entries.project_id'=>$this->id) )->group_by('users.id')->get('dt_entries')->result();
  }

  public function remainingTime($format = 'full')
  {
    return remainingTimeString($this->end_date(), $format);
  }

  /**
   * Returns true if the project is of the given type
   *
   * @access public
   * @param string $type: possible values are the types in the category class
   */

  public function isType($type)
  {
    $ci = &get_instance();
    $ci->load->model('category');
    $contest_type = $this->getContestType();
    return category::$_TYPES[$type] == $contest_type;
  }

  /**
   * Returns true if this project has a promo code associated with it
   *
   * @access public
   * @param void
   * @return boolean
  */

  public function hasPromoCode()
  {
    return $this->promoCode()->exists();
  }

  /**
   * Returns the promo code object associated with this project
   *
   * @access public
   * @param void
   * @return promocode promo_code
  */
  public function promoCode()
  {
    $index = '_promo_code_'.$this->id.'_'.$this->promo_code_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('promocode', $name, true);
      if( !$this->exists() ) return $ci->$name;

      $ci->$name->readByProject( $this->id );
      $this->_custom_vars[$index] = $ci->$name;
    }
    return $this->_custom_vars[$index];
  }

  public function has( $code )
  {
    return parent::has( $code, config_item('sites')->designtourney );
  }

  public function features($type, $date = null)
  {
    return parent::features($type, config_item('sites')->designtourney, $date);
  }

 /**
  * Gives the budget type name for the budget type id
  *
  * @param int
  * @return string
  */
  public function getBudgetNameFromID($id = null)
  {
    $ci = &get_instance();

    $id = (is_null($id)) ? $this->budget_type_id : $id;
    if( is_null($id) )
    {
      $budgetType = new stdClass();
      $budgetType->name = '';
      $budgetType->code = '';
      return $budgetType;
    }
    return $ci->db->select('name, code')->from('budget_types')->where('id', $id)->get()->row();
  }

 /**
  * Checks to see if the project is in it's last day before it ends.
  * @return bool
  */
  public function inLastDay()
  {
    $end_date = $this->end_date();
    $date = diff($end_date);

    if( $date->days == 0 && $date->hours < 24)
    {
      return true;
    }
    return false;
  }

  /** Returns true if the designer's entry is in the array. Used in the feedback function only. For displaying purposes.
   *
   * @param integer $designer_id
   * @param array $ratings
   *
   * @return integer | boolean
   */
  private function designer_array_search($designer_id, $ratings)
  {
    if (!empty($designer_id))
    {
      for ($i=0; $i<count($ratings); $i++)
      {
        if ($designer_id == $ratings[$i]->designer_id) return $i;
      }
    }
    return false;
  }

  /**
   * get the last entry submitted by $freelancer_id
   *
   * @return object|null
   */
  public function getLastEntry($freelancer)
  {
    $freelancer_id = (is_object($freelancer)) ? $freelancer->id : $freelancer;

    $ci = &get_instance();

    $ci->db->where('project_id', $this->id);
    $ci->db->where('designer_id', $freelancer_id);
    $ci->db->where('deleted', 0);
    $ci->db->select_max('id');
    $id = $ci->db->get('dt_entries')->row()->id;

    $entryObj = null;
    if (!empty($id))
    {
      $entryObj = $ci->load->model_temp('entry', true);
      $entryObj->read($id);

      if (!$entryObj->exists())
      {
        $entryObj = null;
      }

    }

    return $entryObj;
  }

  /**
   * Performs a database query load the entry corresponding to a certain entry number in this project
   * Exludes deleted entries
   *
   * @param $entry_number The number of the entry to get
   * @return The entry
   */
  public function getEntryByNumber($entry_number)
  {
    $ci = &get_instance();
    $entryObj = $ci->load->model_temp('entry', true);

    $ci->db->where('project_id', $this->id);
    $ci->db->where('deleted', 0);
    $ci->db->where('number', $entry_number);
    $result = $ci->db->get('dt_entries')->row();

    if(count($result) > 0)
    {
      $entryObj->load($result);
    }

    return $entryObj;
  }

  /**
   * Performs a database query to return all the rows corresponding to $entry_numbers
   * Exludes deleted entries
   *
   * @param array $entry_numbers
   * @return array of stdObject
   */
  public function getEntriesByNumber($entry_numbers)
  {
    $ci = &get_instance();

    return (empty($entry_numbers)) ? array() : $ci->db->where(array('project_id'=>$this->id, 'deleted'=>0))->where_in('number',$entry_numbers)->get('dt_entries')->result();
  }

  /**
   * get the lastest entry by a designer
   *
   * Get the latest non-deleted entry by $designer_id.  If all the
   * entries are deleted, return the latest deleted entry.
   *
   * @param integer
   * @param bool
   * @return object
   */
  public function latestEntryByDesigner($designer_id, $include_deleted = false)
  {
    $include_deleted = ($include_deleted) ? 1 : 0;

    $ci = &get_instance();
    $entryObj = $ci->load->model_temp('entry', true);

    $ci->db->where('project_id', $this->id);
    $ci->db->where('designer_id', $designer_id);
    $ci->db->where('deleted', $include_deleted);
    $ci->db->order_by('id', 'DESC');
    $ci->db->limit(1);
    $result = $ci->db->get('dt_entries')->row();

    if (count($result) > 0)
    {
      $entryObj->load($result);
      return $entryObj;
    }
    elseif (!$include_deleted)
    {
      return $this->latestEntryByDesigner($designer_id, true);
    }

    return null;
  }

  /**
   * Updates the status of the contest to the provided status
   *
   * @param integer $status
   */
  public function changeStatus($status)
  {
    $this->status = $status;
    $this->save();
    $ci = &get_instance();
    if($status == project::$_STATUS['Open'])
    {
      $ci->load->model_only('systemlog');
      $subscription = $ci->load->model_temp('Subscription');
      $subscription->add($this->owner_id, 'Project', SystemLog::getMessageOffset('Project', project::$_LOG_TYPES['new_entries']), $this->id, 1, true);
      $subscription->add($this->owner_id, 'Project', SystemLog::getMessageOffset('Project', project::$_LOG_TYPES['first_entry']), $this->id, 1, true);
      $subscription->add($this->owner_id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['hot_or_not_unlocked']), $this->id, 1, true);
    }
    else if($status == project::$_STATUS['Wrap Up'])
    {
      $ci->load->model_only('systemlog');
      $subscription = $ci->load->model_temp('Subscription');
      $subscription->removeAll('Project', SystemLog::getMessageOffset('Project', project::$_LOG_TYPES['new_entries']), $this->id);
      $subscription->removeAll('Project', SystemLog::getMessageOffset('Project', project::$_LOG_TYPES['first_entry']), $this->id);
      $subscription->removeAll('Project', SystemLog::getMessageOffset('Project', project::$_LOG_TYPES['hot_or_not_unlocked']), $this->id);
    }
  }

  /**
   * Returns the highest rated entry from this project
   */
  public function highestRatedEntry()
  {
    $ci = &get_instance();
    $entry = $ci->load->model_temp('entry', true);
    $row = $ci->db->where('project_id', $this->id)->where('deleted', 0)->where('withdrawn', 0)->order_by('rating', 'desc')->limit(1)->get('dt_entries')->row();
    $entry->load( $row );
    return $entry;
  }

  /*
   * getNiches
   *
   * Returns an array of all the niches for a contest. Returns 0 if no
   * niches are found to select the 'none' item in the admin mkt panel
   * select box.
   *
   * @return array of niche ids
   */
  public function getNiches()
  {
    $ci = &get_instance();

    $niches = $ci->db->select('mkt_metadata_niche_id')->where(array('mkt_metadata_source_id' => $this->id, 'mkt_metadata_type_id' => 1))->get('mkt_metadata_all_niches')->result();
    if(empty($niches))
      return array('0');
    $niche_array = array();
    foreach ($niches as $row) {
      $niche_array[] = $row->mkt_metadata_niche_id;
    }
    return $niche_array;
  }

  public function getNicheNames()
  {
    $ci = &get_instance();

    $niches = $ci->db->select('niche_name')->join('mkt_metadata_niches', 'mkt_metadata_niches.id = mkt_metadata_all_niches.mkt_metadata_niche_id')->where(array('mkt_metadata_source_id' => $this->id, 'mkt_metadata_type_id' => 1))->get('mkt_metadata_all_niches')->result();
    $niche_array = array();
    foreach ($niches as $row) {
      $niche_array[] = $row->niche_name;
    }
    return $niche_array;
  }

  /**
   * generateKeywords
   * Generate adwords keywords for this contest
   *
   * @param  int $number
   * @return array of keywords
   */
  public function generateKeywords($number = 10)
  {
    $ci = &get_instance();
    $ci->load->library('keyword_generator');

    $keywords = $this->keyword_generator->generateKeywordsFromFile($this->id, $number, 2);

    //$other_keywords = $this->description;
    // foreach ($this->skills() as $skill) {
    //   $other_keywords.= ' '.$skill->name;
    // }

    //if(empty($keywords))
      //$keywords = $this->keyword_generator->generateKeywordsForPage($this->title, $other_keywords, $number, $job->subcategory()->name);

    return $keywords;
  }

  /**
   * getKeywords
   *
   * Returns the list of keywords from the database for this job.
   *
   * @param int $limit the number of keywords to return
   * @return array of keywords
   */
  public function getKeywords($limit = 12)
  {
    $ci = &get_instance();
    return $ci->db->select('seo_keywords.id, seo_keywords.text')->join('seo_keywords', 'seo_parents.keyword_id = seo_keywords.id')->where(array('seo_parents.parent_id' => $this->id, 'seo_parents.parent_type' => 2, 'seo_keywords.blacklisted' => '0'))->limit($limit)->get('seo_parents')->result();
  }

  /**
   * industries
   *
   * Returns the list of industries from the database for this job.
   *
   * @return array of industries
   */
  public function industries()
  {
    $ci = &get_instance();
    return $ci->db->join('mkt_metadata_niches', 'mkt_metadata_niche_id = mkt_metadata_niches.id')->where_in('niche_type', array(1, 2))->where(array('mkt_metadata_source_id' => $this->id, 'mkt_metadata_type_id' => 1))->get('mkt_metadata_all_niches')->result();
  }

  /**
   * Saves any new industries from $industries to the niche db table.
   *
   * @param string $industries
   */
  public function saveIndustries($industries)
  {
    $ci = &get_instance();
    $this->deleteIndustries();
    if( count($industries) > 0 )
    {
      $ci->load->model('skill', 'skill', true);
      $addedIndustries = array();

      foreach( $industries as $industry )
      {
        $industry = trim($industry);

        if( $industry != '' && !in_array($industry, $addedIndustries))
        {
          $existingIndustry = $ci->db->where('niche_url', Skill::generateURL($industry))->where_in('niche_type', array(1,2))->get('mkt_metadata_niches')->row();

          if(!empty($existingIndustry->id))
          {
            $industry_id = $existingIndustry->id;
          }
          else
          {
            $ci->db->insert('mkt_metadata_niches', array('niche_name' => $industry, 'niche_type' => 2, 'niche_url' => Skill::generateURL($industry), 'category_id' => 25));
            $industry_id = $ci->db->insert_id();
          }

          if(!empty($industry_id))
          {
            $ci->db->insert('mkt_metadata_all_niches', array('mkt_metadata_source_id'=>$this->id, 'mkt_metadata_niche_id'=>$industry_id, 'mkt_metadata_type_id' => 1));
            $addedIndustries[] = $industry;
          }
        }
      }

      //Free memory
      unset($addedIndustries);
    }
  }

  /**
  * Delete industries from this project
  */
  public function deleteIndustries()
  {
    $ci = &get_instance();
    $ci->db->delete('mkt_metadata_all_niches', array('mkt_metadata_source_id'=>$this->id, 'mkt_metadata_type_id' => 1));
  }

  /**
   * generatePortfolioSets
   *
   * @access public
   * @return void
   */
  public function generatePortfolioSets()
  {
    $ci = &get_instance();

    $ci->load->model('portfolioSet', 'pSet', true);
    $ci->load->model('portfolioItem', 'pItem', true);
    $ci->load->model('dt_user', 'dt_user', true);
    $ci->load->model('entry', 'entry', true);
    $ci->load->model_temp('tag', true);

    $product_tag = $this->getContestTypeName();
    $niches = $this->getNicheNames();
    $designers = $this->designers(); // returns objects containing designer_ids

    foreach ($designers as $designer)
    {
      $ci->dt_user->read($designer->designer_id);
      $designer = $ci->dt_user;
      if ($designer->numberOfEntries($this, true, false) > 0)
      {
        $entries = $designer->entries($this, true, false);

        $ci->pSet->clear();

        // save some pSet fields first so it generates an ID
        $ci->pSet->user_id = $designer->id;
        $ci->pSet->contest_id = $this->id;
        $ci->pSet->save();
        $cover_item_id = null;

        $sort_order = 1;
        foreach($entries as $e)
        {
          $e = $ci->entry->load($e);

          // save each entry as a portfolio item
          $ci->pItem->clear();

          $ci->pItem->user_id = $designer->id;
          $ci->pItem->file_id = $e->file()->id;
          $ci->pItem->set_id = $ci->pSet->id;
          $ci->pItem->description = $e->description;
          $ci->pItem->sort_order = $sort_order++;
          $ci->pItem->save();

          // make with the product type tag
          $ci->pItem->setTags(array($product_tag), Tag::$_TYPES['project_type']);

          // convert niches to tags, if there are any
          // getNiches() returns an array containing '0' if no niches are found
          if (!empty($niches))
          {
            $ci->pItem->setTags($niches, Tag::$_TYPES['industry']);
          }

          $adjectives = array();
          // add a winning-entry tag to winners
          if ($e->isWinner())
          {
            $adjectives[] = "winning-entry";
          }
          if (!empty($adjectives))
          {
            $ci->pItem->setTags($adjectives, Tag::$_TYPES['adjective']);
          }

          if (!isset($cover_item_id)) $cover_item_id = $ci->pItem->id;
        }

        $ci->pSet->cover_item_id = $cover_item_id;
        $ci->pSet->title = $this->name;
        $ci->pSet->description = $this->public_description;
        $ci->pSet->url = createProjectURL($this);

        $ci->pSet->last_modified = $this->end_date();

        $ci->pSet->save();

      }
    }
    // only log once per contest
    //$this->logClassMessage(Project::$_LOG_TYPES['set_generated']);
  }


  /****************************************************************
   * BaseProject FUNCTIONALITY
   ****************************************************************/

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_subcategory_id()
  {
    return $this->project_type_id;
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

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_visible()
  {
    // if an owner url page redirect exists, then we should not show the
    // contest in browse
    if (!empty($this->owner_url_page_redirect))
    {
      return 0;
    }

    return parent::project_get_visible();
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_auth_required()
  {
    return ($this->has('see') || $this->has('nda')) ? 1 : 0;
  }

  /**
   * Set the project featured status to true if the budget type is Pro
   *
   * @return bool
   */
  public function project_get_featured()
  {
    return $this->has('f');
  }

  /**
   * Set the project highlight status to true if the budget type is Pro
   *
   * @return bool
   */
  public function project_get_display()
  {
    return $this->has('hl');
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_global_status()
  {
    $ci = &get_instance();
    $ci->load->model_only('SystemProject');

    if (is_null($this->start_date))
    {
      return SystemProject::$_GLOBAL_STATUS['draft'];
    }

    switch ((int)$this->status)
    {
      case self::$_STATUS['Draft'] : return SystemProject::$_GLOBAL_STATUS['draft'];
      case self::$_STATUS['Open'] : return SystemProject::$_GLOBAL_STATUS['open'];
      case self::$_STATUS['Wrap Up'] : return SystemProject::$_GLOBAL_STATUS['close'];
      case self::$_STATUS['Complete'] : return SystemProject::$_GLOBAL_STATUS['archive'];
      case self::$_STATUS['Refund'] : return SystemProject::$_GLOBAL_STATUS['unset'];
      case self::$_STATUS['Moderation'] : return SystemProject::$_GLOBAL_STATUS['draft'];
      default: return SystemProject::$_GLOBAL_STATUS['unset'];
    }

  }

  /**
   * See superclass documentation.
   *
   * @return date
   */
  public function project_get_date()
  {
    switch ($this->status)
    {
      case 1:
        return $this->start_date;
      default:
        return $this->end_date();
    }

  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_amount()
  {
    return $this->prize(1)->amount;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_total()
  {
    return $this->combinedPrizeAmounts();
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_entries()
  {
    return $this->numberOfEntries();
  }

  /****************************************************************
   * Rating FUNCTIONALITY
   ****************************************************************/

  /**
   * See superclass documentation.
   *
   * @return object
   */
  public function rating()
  {
    $self = $this;
    return $this->cache(__METHOD__, function() use ($self)
    {
      $ci = &get_instance();
      $ci->load->model_only('Rating');

      return new RatingProxyRestricted($self);
    }, array($this->getPK()));
  }

  /****************************************************************
   * BACK-END VALIDATION
   ****************************************************************/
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
    if( !$this->_ov->max_length( $this->name, 60) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 60');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->public_description, 160) )
    {
      $this->session->set_validationmsg('Public description cannot exceed max length of 160');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->budget_type_id) )
    {
      $this->session->set_validationmsg('Budget type ID is required');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->tagline, 200) )
    {
      $this->session->set_validationmsg('Tagline cannot exceed max length of 200');
      $valid = false;
    }
    // no validation for organization_description
    // no validation for audience_description
    // no validation for product_description
    // no validation for audience_comment
    // no validation for organization_uniqueness
    // no validation for specific_request
    if( !$this->_ov->is_natural_no_zero_not_required( $this->number_of_pages) )
    {
      $this->session->set_validationmsg('Invalid number of pages');
      $valid = false;
    }
    // no validation for additional_comments
    if( !$this->_ov->valid_datetime( $this->start_date) )
    {
      $this->session->set_validationmsg('Invalid start date');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->length) )
    {
      $this->session->set_validationmsg('Invalid length');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->owner_id) )
    {
      $this->session->set_validationmsg('Invalid owner ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->status) )
    {
      $this->session->set_validationmsg('Status is required');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->user_codes_id) )
    {
      $this->session->set_validationmsg('Invalid user code');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime( $this->last_rated) )
    {
      $this->session->set_validationmsg('Invalid last rated date');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->code, 5) )
    {
      $this->session->set_validationmsg('Code cannot exceed max length of 5');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->draft) )
    {
      $this->session->set_validationmsg('Invalid draft bit');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->featured) )
    {
      $this->session->set_validationmsg('Invalid featured bit');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->number_of_pages) )
    {
      $this->session->set_validationmsg('Invalid number of pages');
      $valid = false;
    }
    if( !$this->_ov->required( $this->saved ) )
    {
      $this->session->set_validationmsg('Saved date is required');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime( $this->saved) )
    {
      $this->session->set_validationmsg('Invalid saved date');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime( $this->extended) )
    {
      $this->session->set_validationmsg('Invalid extended date');
      $valid = false;
    }
    return $valid;
  }

}
