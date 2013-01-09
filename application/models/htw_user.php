<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the htw_user model
 *
 * This class manages the table for users.
 *
 * @package HTW
 * @subpackage users
 */
class HTW_User extends BaseProject
{
  /**#@+
   * @access public
   */

  /** @var integer users id */
  var $id;
  /** @var integer system project id*/
  var $spid;
  /** @var integer fb_id */
  var $fb_id;
  /** @var integer li_id */
  var $li_id;
  /** @var integer tw_id */
  var $tw_id;
  /** @var string */
  var $first_name;
  /** @var string */
  var $last_name;
  /** @var string */
  var $user_name;
  /** @var string */
  var $password;
  /** @var string */
  var $email_address;
  /** @var integer */
  var $confirmed;
  /** @var integer */
  var $user_type_id;
  /** @var integer */
  var $avatar_type;
  /** @var integer - user has a custom external avatar? undefined if avatar_type is hiretheworld */
  var $avatar_custom;
  /** @var date - last time we checked for an external avatar (don't want to get gravatar mad at us) */
  var $avatar_check_time;
  /** @var date */
  var $registration_date;
  /** @var date */
  var $withdrawal_date;
  /** @var integer */
  var $show_name;
  /** @var string */
  var $notifications;
  /** @var datetime */
  var $last_active;
  /** @var integer */
  var $english_lvl;
  /** @var {integer} An ID of the project, created by this user during the employer bypass process */
  var $last_project;
  var $last_project_site;
  /** @var {string} A company name for users of the type 'Client' */
  var $company_name;
  /** @var integer */
  var $profile_completeness;
  var $rating_client;
  var $rating_provider;
  var $newsletters;
  /** @var integer */
  var $role_id;
  /** @var float */
  var $hourly_rate;
  /** @var integer */
  var $availability;
  /** @var string */
  var $title;
  /** @var string */
  var $about;
  /** @var integer */
  var $forum_flag;
  /** @var integer */
  var $reset_password;
  /** $var bool */
  var $private;
  /** $var_string */
  var $status;
  /** $var_string */
  var $keyword_description;
  /** @var integer */
  var $unread_blog_posts;
  /** @var integer */
  var $new_projects;
  /** $var_string */
  var $vo_version;
  /** $var_datetime */
  var $vo_last_update;
  /** @var string */
  var $timezone;
  /** @var int */
  var $time_offset;
  /** @var int */
  var $referral_limit;
  /** @var int */
  var $zoho_id;
  /** $var bool */
  var $exclude_from_analytics;
  /** $var integer */
  var $designer_level;


  /**#@-*/
  /**
   * @var {date} date and tame of the last status update for this user
   * @access public
   */
  public $last_checkin;
  /**
   * @var {integer} current status of the user (online/offline/away, etc...). Refers to self::$_STATUS
   * @access public
   */
  public $work_status;
  /**
   * @var {integer} ID of the assignment this user is currently working on
   * @access public
   */
  public $current_assignment;
  /**
   * @var {integer} timeline updates delaying flag:
   *                  1 - don't delay user's timeline updates
   *                  0 - applay the delay as usual
   * @access public
   */
  public $auto_post;
  /** $var bool */
  var $banned;
  /** $var bool */
  var $ninja_ban;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static array */
  static $_AVATAR_TYPES = array('Gravatar.com'=>1, 'Hiretheworld'=>2);
  /** @var static array */
  static $_DAYS_OF_WEEK = array('Monday'=>1, 'Tuesday'=>2, 'Wednesday'=>3, 'Thursday'=>4, 'Friday'=>5, 'Saturday'=>6, 'Sunday'=>7);
  /** @var static array */
  static $_LOGIN_ERRORS = array('invalid username'=>1, 'invalid password'=>2, 'unconfirmed account'=>3);
  /** @var static array */
  static $_USER_TYPES = array('Client'=>1, 'Provider'=>2, 'Administrator'=>3, 'Moderator'=>4);
  /** @var static array */
  static $_ENGLISH_LEVEL = array(
    'values' => array(
      '5' => 'Excellent',
      '4' => 'Proficient',
      '3' => 'Moderate',
      '2' => 'Adequate',
      '1' => 'Minimal',
    ),
    'default'=>1
  );
  /** @var static array */
  static $_SITES = array('hiretheworld'=>1, 'designtourney'=>2, 'freelance'=>3, 'idea_contests'=>4);
  /** @var static array*/
  static $_MAILING_LIST_ID = array('htw' => '4f8bb88951');

  static $_TOKEN_TYPES = array('facebook'=>1, 'twitter_oauth'=>2, 'twitter_secret'=>3, 'linkedin_oauth'=>4, 'linkedin_secret'=>5);

  static $_SHARE_ACTIONS = array(
    array('id'=>1, 'label'=>'Share when I submit entries to a design contest', 'help'=>'We only post about your submitted entries once a day', 'code'=>'submitted-entry', 'log_index'=>'new_dc_entry'),
    array('id'=>2, 'label'=>'Share when I get hired for a project', 'help'=>'We only post about projects you get hired for once a day', 'code'=>'got-hired', 'log_index'=>'user_hired'),
    array('id'=>3, 'label'=>'Share when I get paid', 'help'=>'We only post about your earnings once a day and will never disclose the amount', 'code'=>'got-paid', 'log_index'=>'user_got_paid'),
    );

  /** @var static array */
  static $_STATUS = array(
    'none'                => 0,  // Invisible?
    'offline'             => 1,
    'online'              => 2,
    'away'                => 3,
    'working'             => 4
  );

  static $_DESIGNER_LEVELS = array(
    array('id'=>1, 'code'=>'basic', 'name'=>'basic'),
    array('id'=>2, 'code'=>'pro', 'name'=>'professional'),
    array('id'=>3, 'code'=>'elite', 'name'=>'elite')
  );

  static $_LOG_TYPES = array(
    'new_user'                      => 10,  //New user account has been created
    'user_confirmed'                => 11,  //User account confirmed
    'new_user_fb'                   => 12,  //New user account from facebook created
    'user_hired'                    => 15,  //User gets hired for a project
    'new_private_message'           => 20,  //User has received a new private message
    'password_changed'              => 50,  //Password Changed
    'password_reset'                => 51,  //Password Reset
    'change_email_attempt'          => 55,  //User is attempting to change their email. New email in message text
    'email_changed'                 => 56,  //User has successfully changed their email. New email in message text
    'email_changed_preconfirm'      => 57,  //User has changed their email before confirmation. New email in message text
    'draft_application'             => 64,  //User has made a draft application for a job
    'applied_to_job'                => 65,  //User has applied to a job
    'withdrew_from_job'             => 66,  //User has withdrawn from a job
    'got_an_application'            => 67,  //An employer has received an application from a freelancer
    'payment_method_missing'        => 104, //User doesn't have a payment method. New email in message text
    'user_got_paid'                 => 105, //User gets paid for a project or a contest
    'new_dc_entry'                  => 106, //User submitted a new design contest entry
    'dc_entry_deleted'              => 107, //User deleted a design contest entry
    'dc_entry_withdrawn'            => 108, //User withdrew a design contest entry
    'payment_method_unverified'     => 109, //User doesn't hasn't verified their payment method
    'payment_method_verified'       => 110, //User has verified their payment method
    'virtual_office_login'          => 200, // The user logins into Virtual Office
    'virtual_office_status_change'  => 201, // The user changes the assignment on which they are working
    'employer_sent_counter_offer'   => 300, // An employer has sent an offer during contract negotiation
    'employer_hires_freelancer'     => 301  // An employer has hired a freelancer during contract negotiation
  );

  static $_PROFILE_SECTIONS = array(
    'about'      => '1',
    'skills'     => '2',
    'employment' => '3',
    'education'  => '4',
    'links'      => '5'
  );

  static $_PRIVACY_LEVELS = array(
    'only_me'              => 1,
    'people_I_work_with'   => 2,
    'hiretheworld_members' => 3,
    'everyone'             => 4
  );

  /**
   * constructor
   *
   * @access public
   * @return void
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'users';

    $this->_project_type = 99; // arbitrary number
    $this->_project_field_owner_id = 'id';
    $this->_project_field_deleted = 'banned';
    $this->_project_field_name = 'user_name';
  }

  /**
  * This function returns a stdClass object
  * of the designer level, given the param
  */
  public static function designerLevel( $param )
  {
    foreach( self::$_DESIGNER_LEVELS as $level )
    {
      if( $level['code'] == $param || $level['id'] == $param )
        return (object) $level;
    }
  }

  /**
  * This function returns the current
  * level of this user
  */
  public function currentLevel()
  {
    if( $this->isElite() )
      return self::designerLevel( 'elite' );
    elseif( $this->isPro() )
      return self::designerLevel( 'pro' );
    else
      return self::designerLevel( 'basic' );
  }

  /**
   * Returns an image for the designer level badge for this user
   */
  public function designerLevelBadgeImg()
  {
    if($this->isElite() || $this->isPro())
    {
      return '<img src="'.site_url('application/images/') . $this->currentLevel()->code . '-badge.png" alt="' . $this->currentLevel()->name . '">';
    }
  }

  /**
   * Returns an image for the small version of the designer level badge for this user
   */
  public function designerLevelSmallBadgeImg()
  {
    if($this->isElite() || $this->isPro())
    {
      return '<img src="'.site_url('application/images/') . $this->currentLevel()->code . '-badge-small.png" alt="' . $this->currentLevel()->name . '">';
    }
  }

  /**
   * Returns true if the user has been loved at least once
   */
  function isLoved()
  {
    $ci = &get_instance();
    $ci->load->model_only("Project_Love");
    return (Project_Love::statusForUser($this->id)) ? 1 : 0;
  }

  /**
   * Return the heart icon and the number of loves this user has
   */
  public function displayLoves()
  {
    $ci = &get_instance();
    $ci->load->model_only("Project_Love");

    $loves = Project_Love::countForUser($this->id);
    return '<i class="icon-heart"></i> ' . $loves;
  }

  /**
   * Performs a database query to return all the rows corresponding to $usernames
   *
   * @param array $usernames
   * @return array of stdObject
   */
  public static function getValidUsers($usernames)
  {
    $ci = &get_instance();
    return (empty($usernames)) ? array() : $ci->db->where_in('user_name', $usernames)->order_by('LENGTH(user_name) DESC')->get('users')->result();
  }

  /**
   * prepares an array of filters for get/count functions
   *
   * @param {array} $conditions : filters
   * @param {boolean} $withStats :  if set to true - the stats table (user_activity_summary) will be joined to the get query
   *
   * @return {array}
   */
  protected static function parseConditions($conditions = null, $withStats = false)
  {
    if ( !is_array($conditions) ) $conditions = array();

    $ci = &get_instance();

    if ( isset($conditions['promo_code_id']) )
    {
      $ci->db->join('users_promo_codes', 'users.id = users_promo_codes.user_id');
      $conditions['users_promo_codes.promo_code_id'] = $conditions['promo_code_id'];
      unset($conditions['promo_code_id']);
    }

    // Campaign
    if ( isset($conditions['campaign_id']) )
    {
      $ci->db->join('users_campaigns', 'users.id = users_campaigns.user_id');
      $conditions['users_campaigns.campaign_id'] = $conditions['campaign_id'];
      unset($conditions['campaign_id']);
    }

    // Activity filters
    if( isset($conditions['activity']) )
    {
      $withStats = true;
      $fullKey = '';
      $div = '';
      foreach( $conditions['activity'] as $key => $value )
      {
        $fullKey = $fullKey.$div.$key;
        $div = ' + ';
      }
      $conditions['('.$fullKey.') > '] = 0;
      unset( $conditions['activity'] );
    }

    if( !empty($conditions['prospective_employer']['min']) and !empty($conditions['prospective_employer']['max']) )
    {
      $minDate = $conditions['prospective_employer']['min'];
      $maxDate = $conditions['prospective_employer']['max'];
      $conditions['prospective_employer'] = array('sql' => "(
        exists (SELECT * FROM users_system_messages
        WHERE date(users_system_messages.date) >= '{$minDate}' and date(users_system_messages.date) <= '{$maxDate}'
         and users_system_messages.message_id = 10 and users_system_messages.action_id = 1
         and users_system_messages.user_id = users.id)
        and NOT EXISTS(
          select * from reports_employers where reports_employers.user_id = users.id
           and date(reports_employers.date) >= '{$minDate}'
           and date(reports_employers.date) <= '{$maxDate}'
        )
      )");
    }

    if( !empty($conditions['prospective_freelancer']['min']) and !empty($conditions['prospective_freelancer']['max']) )
    {
      $minDate = $conditions['prospective_freelancer']['min'];
      $maxDate = $conditions['prospective_freelancer']['max'];
      $conditions['prospective_freelancer'] = array('sql' => "(
        exists (SELECT * FROM users_system_messages
        WHERE date(users_system_messages.date) >= '{$minDate}' and date(users_system_messages.date) <= '{$maxDate}'
         and users_system_messages.message_id = 10 and users_system_messages.action_id = 2
         and users_system_messages.user_id = users.id)
        and NOT EXISTS(
          select * from reports_freelancers where reports_freelancers.user_id = users.id
           and date(reports_freelancers.date) >= '{$minDate}'
           and date(reports_freelancers.date) <= '{$maxDate}'
        )
      )");
    }

    if( !empty($conditions['active_employer']['min']) and !empty($conditions['active_employer']['max']) )
    {
      $minDate = $conditions['active_employer']['min'];
      $maxDate = $conditions['active_employer']['max'];
      $onlyNew = !empty($conditions['active_employer']['new']) ? $conditions['active_employer']['new'] : '';
      $onlyRepeat = !empty($conditions['active_employer']['repeat']) ? $conditions['active_employer']['repeat'] : '';
      $onlyFreelance = !empty($conditions['active_employer']['freelance']) ? $conditions['active_employer']['freelance'] : '';

      $conditions['active_employer'] = array('sql' => "(
        exists (
          select * from reports_employers where reports_employers.user_id = users.id
           and date(reports_employers.date) >= '{$minDate}'
           and date(reports_employers.date) <= '{$maxDate}'
        )
      )");

      if( !empty($onlyNew) and $onlyNew == 'on' )
      {
        unset($conditions['active_employer']);
        $conditions['new_active_employer'] = array('sql' => "(
          not exists (
            select * from reports_employers where reports_employers.user_id = users.id
             and date(reports_employers.date) < '{$minDate}'
          )
        )");
      }

      if( !empty($onlyRepeat) and $onlyRepeat == 'on' )
      {
        unset($conditions['active_employer']);

        $freelance_join = '';
        $freelance_where = '';
        if( !empty($onlyFreelance) && $onlyFreelance == 'on' )
        {
          $freelance_join = ' join projects p on p.project_id = l.project_id ';
          $freelance_where = ' and p.project_type IN (3,101) ';
        }

        $conditions['new_active_employer'] = array('sql' => "(
          exists (
            select *
              from ledger l
              {$freelance_join}
            where l.credit = 0
              and l.status = 1
              and l.type IN (0, 16)
              and (l.x_user_id is null or l.user_id != l.x_user_id) and l.x_project_id is not null
              and l.user_id IS NOT NULL
              and (l.attr & 32768 = 0)
              and date(l.modified) >= '{$minDate}' and date(l.modified) <= '{$maxDate}'
              and l.user_id = users.id
              {$freelance_where}
              and exists
              (
                select l2.user_id
                from ledger l2
                where l2.credit = 0
                  and l2.status = 1
                  and l2.type IN (0, 16)
                  and (l2.x_user_id is null or l2.user_id!=l2.x_user_id) and l2.x_project_id is not null
                  and l2.user_id IS NOT NULL
                  and l2.user_id = l.user_id
                  and (l2.attr & 32768 = 0)
                  and date_format(l2.modified, '%Y-%m') < date_format(l.modified, '%Y-%m')
              )
          )
        )");
      }
    }

    if( !empty($conditions['active_freelancer']['min']) and !empty($conditions['active_freelancer']['max']) )
    {
      $minDate = $conditions['active_freelancer']['min'];
      $maxDate = $conditions['active_freelancer']['max'];

      $onlyNew = !empty($conditions['active_freelancer']['new']) ? $conditions['active_freelancer']['new'] : '';
      $onlyRepeat = !empty($conditions['active_freelancer']['repeat']) ? $conditions['active_freelancer']['repeat'] : '';

      $conditions['active_freelancer'] = array('sql' => "(
        exists (
          select * from reports_freelancers where reports_freelancers.user_id = users.id
           and date(reports_freelancers.date) >= '{$minDate}'
           and date(reports_freelancers.date) <= '{$maxDate}'
        )
      )");

      if( !empty($onlyNew) and $onlyNew == 'on' )
      {
        $conditions['new_active_freelancer'] = array('sql' => "(
          not exists (
            select * from reports_freelancers where reports_freelancers.user_id = users.id
             and date(reports_freelancers.date) < '{$minDate}'
          )
        )");
      }

      if( !empty($onlyRepeat) and $onlyRepeat == 'on' )
      {
        $conditions['new_active_freelancer'] = array('sql' => "(
          exists (
            select * from reports_freelancers where reports_freelancers.user_id = users.id
             and date(reports_freelancers.date) < '{$minDate}'
          )
        )");
      }
    }

    if(!empty($conditions['freelancers_only']) && $conditions['freelancers_only'] == 'on' )
    {
      $conditions['freelancers_only'] = array('sql' => "(
        exists (
          select * from reports_freelancers where reports_freelancers.user_id = users.id
        )
      )");
    }

    if(!empty($conditions['employers_only']) && $conditions['employers_only'] == 'on' )
    {
      $conditions['employers_only'] = array('sql' => "(
        exists (
          select * from reports_employers where reports_employers.user_id = users.id
        )
      )");
    }

    // Joining user activity statistics (view) if needed
    if( isset($conditions['last_record']) ) $withStats = true;
    if( $withStats )
    {
      $ci->db->select('user_activity_summary.*, earned.total_earned, spent.total_spent')
             ->join('user_activity_summary', 'user_activity_summary.user_id=users.id', 'left')
             ->join('(SELECT freelancer_id, sum(count * aamount) as total_earned from bp_payment_activity group by freelancer_id) as earned', 'earned.freelancer_id = users.id', 'left')
             ->join('(
                      SELECT
                        employer_id,
                        sum(total_spent) as total_spent
                      FROM (
                        SELECT employer_id, sum(count * aamount) as total_spent from bp_payment_activity group by employer_id
                        UNION SELECT employer_id, sum(count * aamount) as total_spent from bp_payment_fees group by employer_id
                      ) as t
                      group by t.employer_id
                     ) as spent', 'spent.employer_id = users.id', 'left');
    }

    // Search by name: username, first or last name
    if ( isset($conditions['name']) )
    {
      $keyword = $conditions['name'];
      if( !empty($keyword) )
        $conditions['name_search'] = array('sql' => "(concat(ifnull(first_name, ' '), ' ', ifnull(last_name, ' '), ' ', user_name) like '%$keyword%')");
      unset($conditions['name']);
    }

    // Search by skills
    if ( isset($conditions['skill']) )
    {
      $keyword = $conditions['skill'];
      if( !empty($keyword) )
        $conditions['skill_search'] = array('sql' => "(
          exists (
            select * from users_skills us, skills_and_subcategories ss where us.skill_id=ss.id and us.user_id=users.id and ss.name like '%$keyword%'
          )
        )");
      unset($conditions['skill']);
    }


    // Search by anything
    if ( isset($conditions['search']) )
    {
      $keyword = $conditions['skill'];
      if( !empty($keyword) )
        $conditions['search'] = array('sql' => "(CONCAT(COALESCE(first_name, ' '), ' ', COALESCE(last_name, ' '), ' ', COALESCE(user_name, ' ')) LIKE '%$keyword%' OR EXISTS (SELECT * FROM users_skills us, skills_and_subcategories ss WHERE us.skill_id=ss.id AND us.user_id=users.id ss.name LIKE '%$keyword%'))");
      unset($conditions['search']);
    }

    return $conditions;
  }

  /**
   * Checks if the user has agreed to the code of conduct for a site
   *
   * @param (mixed) $site : name or integer type of site
   *
   * @return (boolean) : whether the user has agreed to the code of conduct for that site
   */
  public function hasAgreedCodeOfConduct($site)
  {
    $ci = &get_instance();

    $site_id = $site;
    if(!is_numeric($site))
    {
      $site_id = config_item("sites")->$site;
    }

    return $ci->db->from('code_of_conduct')->where('user_id', $this->id)->where('site', $site_id)->get()->num_rows() == 1;
  }

  /**
   * Sets the code of conduct entry, as it has been accepted, provided it hasn't already been accepted
   *
   * @params (mixed) $site : Site for which the code of conduct is being accepted
   */
  public function isAgreeingCodeOfConduct($site)
  {
    $ci = &get_instance();

    if(!$this->hasAgreedCodeOfConduct($site))
    {
      $site_id = $site;
      if(!is_numeric($site))
      {
        $site_id = config_item("sites")->$site;
      }

      $ci->db->insert('code_of_conduct', array('user_id'=>$this->id, 'date'=>dbtime(), 'site'=>$site_id));
    }
  }

  /**
   * returns a list of all users filtered by given parameters
   *
   * @param {array} $conditions : filters
   * @param {array} $order_by ascending order of names by default
   * @param {integer} $limit :  limiting the result set (optional)
   * @param {integer} $start :  starting row for the result set (optional)
   * @param {boolean} $withStats :  if set to true - the stats tables (user_activity_summary, user_financial_activity) will be joined to the get query
   *
   * @return {array} : a list of jobs satisfying giving filters
   */
  public function get( $conditions = null, $order_by = null, $limit = null, $start = null, $withStats = false )
  {
    $ci = &get_instance();

    $conditions = self::parseConditions($conditions, $withStats);
    $ci->db->group_by($this->_table.'.id');
    if ( is_null($order_by) ) $order_by = array( 'first_name' => 'ASC', 'last_name' => 'ASC' );
    if ( !is_null($limit) )
    {
      if ( !is_null($start) ) $ci->db->limit( $limit, $start );
      else $ci->db->limit( $limit );
    }
    return parent::get( $conditions, $order_by );
  }

  /**
   * returns the number of users filtered by given parameters
   *
   * @param {array} $conditions : filters
   *
   * @return {array} : a list of jobs satisfying giving filters
   */
  public function count( $conditions = null )
  {
    $conditions = self::parseConditions( $conditions );
    return parent::count( $conditions );
  }

  /**
   * call parent::populate
   *
   * @param object|array $input
   */
  public function populate($input)
  {
    if (is_object($input))
    {
      $ci = &get_instance();
      // disallow setting user_type_id to 3 only for the input object
      $userType = $input->post('user_type_id');
      if ($userType && !$ci->form_validation->in($userType, "1, 2"))
      {
        // we should log this?
        $this->session->set_usermsg(4, 'You have supplied an invalid user type.');
        $input->unset_post('user_type_id');
      }
    }

    // fall through and pass $input to parent
    parent::populate($input);
  }

  /**
   * updates user's current work status.
   * For now is being used only for iNUTS.
   *
   * @param  {mixed}  $newStatus   : id or alias of the user's status
   * @param  integer $assignmentId : id of the assignment this user is currently working on (optional)
   * @return {void}
   */
  public function updateStatus($newStatus, $assignmentId = 0)
  {
    if( !$this->exists() ) return;

    if( isset(self::$_STATUS[$newStatus]) )
      $newStatus = self::$_STATUS[$newStatus];

    if( is_numeric($newStatus) )
      $this->work_status = $newStatus;

    if( is_numeric($assignmentId) )
      $this->current_assignment = $assignmentId;

    $this->last_checkin = dbtime();
    $this->save();

    $this->logClassMessage(HTW_User::$_LOG_TYPES['virtual_office_status_change']);
  }

  /**
   * Override BaseModel's save method to add check if we are adding first name
   *
   * @return boolean
   */
  public function save()
  {
    $ci = &get_instance();

    if( isset($this->first_name) && ($this->show_name == 0)  && !isset($ci->db->select('first_name')->where(array('id' => $this->id))->get('users')->row()->first_name))
    {
      $this->show_name = 1;
    }

    return parent::save();
  }

  /**
   * checks if this user is involved in the given contract as a freelancer or an employer
   *
   * @return boolean
   */
  public function inContract($contract)
  {
    if( !$this->exists() ) return false;

    if (is_object($contract)) $contract_id = $contract->id;
    else $contract_id = $contract;

    if( !$contract_id ) return false;

    $ci = &get_instance();
    $ci->load->model('assignment', 'assignment', true);
    $ci->assignment->read( $contract_id );

    if( $ci->assignment->provider_id == $this->id ) return true;
    elseif( $ci->assignment->job()->owner_id == $this->id ) return true;
    else return false;
  }

  /**
   * Returns the user's English level in human readable format
   *
   * @access public
   * @return string
   */
  function displayEnglishLevel()
  {
    if (!$this->english_lvl) $this->english_lvl = self::$_ENGLISH_LEVEL['default'];
    return self::$_ENGLISH_LEVEL['values'][$this->english_lvl];
  }

  /**
   * Returns user's display name, optionally including username in parentheses
   *
   * @param boolean $showUsername
   * @access public
   * @return string
   */
  public function displayName($showUsername = true, $careAboutPrivate = true)
  {
    $ci = &get_instance();
    if ( $this->isPrivate() && ($this->id != $ci->auth_user->id) && !$ci->auth_user->loggedIn() && $careAboutPrivate)
    {
      return 'Private User';
    }

    else
    {
      if( $this->show_name )
      {
        if ($showUsername)
        {
          return ucfirst( $this->first_name ).' '.ucfirst( $this->last_name ).' ('.$this->user_name.')';
        }

        else
        {
          return ucfirst( $this->first_name ).' '.ucfirst( $this->last_name );
        }
      }

      else
      {
        return $this->user_name;
      }
    }
  }

  /**
   * Returns user's legal name, optionally including username in parentheses
   *
   * @param boolean $showUsername
   * @access public
   * @return string
   */
  public function displayLegalName($showUsername = true)
  {
    if ($showUsername)
    {
      return ucfirst( $this->first_name ).' '.ucfirst( $this->last_name ).' ('.$this->user_name.')';
    }
    else
    {
      return ucfirst( $this->first_name ).' '.ucfirst( $this->last_name );
    }
  }

  /**
   * Saves the connect token ( facebook, twitter , etc ) for the user
   */
  public function saveToken($token, $type)
  {
    $ci = &get_instance();

    if ( $this->exists() )
    {
      $this->removeToken($type);
      $ci->db->insert( 'users_tokens', array('user_id'=>$this->id, 'token'=>$token, 'type'=>self::$_TOKEN_TYPES[$type], 'created'=>dbtime()) );
    }
  }

  /**
   * Removes the connect token ( facebook, twitter , etc ) for the user
   */
  public function removeToken($type)
  {
    $ci = &get_instance();

    if( $this->exists() )
    {
      $ci->db->where( 'user_id', $this->id )->where( 'type', self::$_TOKEN_TYPES[$type] );
      $ci->db->update( 'users_tokens', array('deleted'=>1, 'date_deleted'=>dbtime()) );
    }
  }

  /**
   * Create a default setting in users_settings for a new user
   */
  function defaultSettings()
  {
    $ci = &get_instance();
    $ci->load->model('notification', 'notification', true);
    $ci->notification->createDefaultSetting($this->id);
  }

  function defaultProfileOrder()
  {
    $ci = &get_instance();

    for($i=1;$i<=5;$i++){
      $ci->db->insert('users_profile_sections', array('user_id'=>$this->id, 'profile_section_id'=>$i, 'privacy_level_id'=>4, 'sort_order'=>$i));
    }
  }

  /**
   * returns all the records for this user in users_settings
   */
  function getUserSettings()
  {
    $ci = &get_instance();

    return $ci->db->where('user_id', $this->id)->get('users_settings')->result();
  }

  /**
   * @param {string} $column_name: which column to update -> wants_email
   * update the user setting of $column_name(wants_email,) column in the datebase
   */
  function updateSetting($notifications)
  {
    $ci = &get_instance();
    $ci->load->model('notification', 'notification', true);
    $ci->notification->updateEmailSetting($this->id, $notifications);
  }

  /**
   *
   *
   */
  function saveAddressFromPayment()
  {
    $ci = &get_instance();

    if(!$this->exists())
    {
      return false;
    }

    $fname = $this->input->post('first_name');
    $lname = $this->input->post('last_name');
    $name = $this->input->post('cardOwner');
    $country = $this->input->post('countryCode');
    $state = $this->input->post('state');
    $prov = $this->input->post('provinceCode');
    $city = $this->input->post('city');
    $postal = $this->input->post('postalCode');
    $phone = $this->input->post('phone');
    $address = $this->input->post('address1');

    if($this->input->post('different_billing'))
    {
      $ci->load->model('country');

      $country = $this->input->post('registration_countryCode');
      $state = $this->input->post('registration_provinceCode');
      $prov = $this->input->post('registration_provinceCode');
      $phone = $this->input->post('registration_phone');

      if(!empty($fname) && empty($this->first_name))
      {
        $this->first_name = $fname;
      }
      if(!empty($lname) && empty($this->last_name))
      {
        $this->last_name = $lname;
      }
      if(!empty($country) && !$this->address()->country()->exists())
      {
        $this->country->readByCode($country);
        $this->address()->country_id = $this->country->id;
      }
      if(!empty($state) && empty( $this->address()->state))
      {
        $this->address()->state = $state;
      }
      if(!empty($prov) && empty( $this->address()->state))
      {
        $this->address()->state = $prov;
      }
      if(!empty($phone) && empty($this->address()->phone_number))
      {
        $this->address()->phone_number = $phone;
      }
    }
    else
    {
      $ci->load->model('country');

      // full names are split such that last word is last name, and rest is first name
      if(!empty($name) && empty($this->first_name) && empty($this->last_name))
      {
        $this->first_name = implode(' ', explode(' ', $name, -1));
        $name = explode(' ', $name);
        $this->last_name = array_pop($name);
      }
      if(!empty($country) && !$this->address()->country()->exists())
      {
        $this->country->readByCode($country);
        $this->address()->country_id = $this->country->id;
      }
      if(!empty($state) && empty( $this->address()->state))
      {
        $this->address()->state = $state;
      }
      if(!empty($prov) && empty( $this->address()->state))
      {
        $this->address()->state = $prov;
      }
      if(!empty($city) && empty( $this->address()->city))
      {
        $this->address()->city = $city;
      }
      if(!empty($postal) && empty( $this->address()->zip_code ))
      {
        $this->address()->zip_code = $postal;
      }
      if(!empty($phone) && empty($this->address()->phone_number))
      {
        $this->address()->phone_number = $phone;
      }
      if(!empty($address) && empty($this->address()->street))
      {
        if ($this->input->post('address2'))
        {
          $address .= ' ' . $this->input->post('address2');
        }

        $this->address()->street = $address;
      }
    }
    $this->address()->date = dbtime();
    $this->address()->user_id = $this->id;

    // Save
    $this->address()->save();
    return $this->save();
  }

  /**
   * Returns true if the user is interested in $product.
   * This searches to see if the user is a user of $product.
   *
   * @param string $product : The product name
   *
   * @return boolean
   */
  public function isInterestedIn($product)
  {
    $ci = &get_instance();

    $index = '_is_interested_in_'.$this->id.'_'.$product;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci->db->where('user_id = '.$this->id);
      switch($product)
      {
      case 'freelance':
        $this->$index = $ci->db->get('fr_users')->num_rows() > 0;
        break;
      case 'design':
        $this->$index = $ci->db->get('dt_users')->num_rows() > 0;
        break;
      case 'video':
        $this->$index = $ci->db->get('vt_users')->num_rows() > 0;
        break;
      case 'sound':
        $this->$index = $ci->db->get('st_users')->num_rows() > 0;
        break;
      case 'idea':
        $this->$index = $ci->db->get('it_users')->num_rows() > 0;
        break;
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Returns true if this user can message another user, $user.
   *
   * @param user object $user : Checking if we can message $user in the parameter
   *
   * @return boolean
   */
  public function canMessage($user)
  {
    $ci = &get_instance();

    $index = 'can_message_'.$this->id.'_'.$user->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( $this->isAdministrator() )
        $this->$index = true;
      elseif( !$this->loggedIn() )
        return false;
      else
      { // Project owner can message designer, and designer can message project owner
        $this->$index = $ci->db->select('dt_entries.designer_id')->from('dt_entries')->join('dt_projects', 'dt_projects.id = dt_entries.project_id')->where('(dt_projects.owner_id = '.$this->id.' AND dt_entries.designer_id = '.$user->id.') OR (dt_projects.owner_id = '.$user->id.' AND dt_entries.designer_id = '.$this->id.')')->where('dt_projects.deleted', 0)->get()->num_rows() > 0;
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Return an object with earning stats for the user
   *
   * Fields are:
   * - count: number of projects with payments
   * - total: total earned amount (EXCLUDING tax)
   * - date: latest earning date
   *
   * @param string (employer or freelancer)
   * @param string (f[reelance] or d[esign tourney])
   * @return object
   */
  protected function bpEarnStats($group, $type = 'all')
  {
    $ci = &get_instance();

    $index = "_earn_stats_{$group}_{$type}_{$this->id}";
    if (!isset($this->_custom_vars[$index]))
    {
      // query the bp_*_earned table to get earned stats
      switch ($type)
      {
        case 'f' :
        case 'd' :
          $table = "bp_payment_activity";

          $row = $ci->db->select('COUNT(*) AS count')->select('SUM(count * aamount) AS total')->select_max('date')->where('type', $type)->where("{$group}_id", $this->id)->get($table)->row();
          $obj = new stdClass;
          if (empty($row) || empty($row->count))
          {
            $obj = new stdClass;
            $obj->count = 0;
            $obj->total = 0;
            $obj->date = 0;
          }
          else
          {
            $obj = new stdClass;
            $obj->count = $row->count;
            $obj->total = $row->total;
            $obj->date = $row->date;
          }

          break;
        default :
          // do all
          $fr = $this->bpEarnStats($group, 'f');
          $dt = $this->bpEarnStats($group, 'd');

          $obj = new stdClass;
          $obj->count = $fr->count + $dt->count;
          $obj->total = $fr->total + $dt->total;
          $obj->date = max($fr->date, $dt->date);
      }

      $this->$index = $obj;
    }

    return $this->$index;
  }

  /**
   * Return an object with payment stats for the user
   * (This isn't the actual amount 'spent', but actually the amount paid
   * to freelancers, and doesn't include the amount paid to htw.)
   *
   * Fields are:
   * - count: number of projects with payments
   * - total: total earned amount
   * - date: latest earning date
   *
   * @param string (f[reelance] or d[esign tourney])
   * @return object
   */
  public function payStats($type = 'all')
  {
    return $this->bpEarnStats('employer', $type);
  }

  /**
   * Return an object with earning stats for the user
   *
   * Fields are:
   * - count: number of projects with payments
   * - total: total earned amount
   * - date: latest earning date
   *
   * @param string (f[reelance] or d[esign tourney])
   * @return object
   */
  public function earnStats($type = 'all')
  {
    return $this->bpEarnStats('freelancer', $type);
  }

  /**
   * Returns net amount user has spent (total debits) across all sites
   *
   * This function uses bp_* tables, so is not realtime.
   *
   * @access public
   * @return double
   */
  public function totalSpent()
  {
    return $this->payStats()->total;
  }

  /**
   * Returns net amount user has earned (total credits) across all sites
   *
   * This function uses bp_* tables, so is not realtime.
   *
   * @access public
   * @return double
   */
  public function totalEarned()
  {
    return $this->earnStats()->total;
  }

  /*
  * Returns the total money earned from freelance jobs
  *
  * This function cannot use bp_* tables because it needs to be checked
  * in realtime.
  *
  * @return float
  */
  public function totalEarnedFreelance()
  {
    $ci = &get_instance();

    return (float)$ci->db->query('SELECT IFNULL(SUM(amt_freelancer), 0) AS total_paid FROM invoices
            WHERE secondary_user_id = '.$this->id.' AND
            (invoices.action & 0xFF000000) = 0x02000000')->row()->total_paid;
  }

  /**
   * Get the average rating for this user.
   *
   * Currently use the raw average for both employers (cl) and
   * freelancers (pr) to make the star ratings easier to understand.
   *
   * @return integer|float
   */
  public function feedbackScore($userType)
  {
    $userType = ($userType == 'client') ? 'cl' : $userType;
    $userType = ($userType == 'provider') ? 'pr' : $userType;

    $index = "_feedbackScore_{$userType}_{$this->id}";
    if (!isset($this->_custom_vars[$index]))
    {
      $ci = &get_instance();

      switch ($userType)
      {
        case 'cl' :
          $row = $ci->db->where('user_id', $this->id)->get('bp_e_ratings_summary')->row();
          $value = (empty($row) || empty($row->ra)) ? 0 : $row->ra;
          break;
        case 'pr' :
          $row = $ci->db->where('user_id', $this->id)->get('bp_f_ratings_summary')->row();
          $value = (empty($row) || empty($row->ra)) ? 0 : $row->ra;
          break;
        default :
          $value = 0;
      }

      $this->$index = $value;
    }

    return $this->$index;
  }

  /**
   * Returns the user's rating summary separately for each criteria in an array.
   *
   * @param string $userType : client, provider, cl, pr
   *
   * @return array : stdClass (ratings)
   */
  public function feedbackFull($userType=null)
  {
    $ci = &get_instance();
    $ci->load->model('rating', 'rating', true);

    if(!isset($userType))
      return rating::overallRatings($this->id);

    if ($userType == 'client' or $userType == 'cl')
      return rating::clientRatings($this->id);
    elseif ($userType == 'provider' or $userType == 'pr')
      return rating::providerRatings($this->id);
    else
      return array();
  }

  /**
   * Returns all of the user's payment information over a period of time.
   *
   * @param date $start_date
   * @param date $end_date
   *
   * @return array : stdClass (payment)
   */
  public function financials($start_date, $end_date)
  {
    $ci = &get_instance();

    $start_date .=' 00:00:00';
    $end_date .=' 23:59:59';
    $index = '_financials_'.$start_date.'_'.$end_date.'_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('payment', $name, true);

      // Client part
      $promo_codes1 = '( SELECT payments.* FROM payments JOIN users_promo_codes ON users_promo_codes.id = payments.source_id JOIN promo_codes ON users_promo_codes.promo_code_id = promo_codes.id WHERE users_promo_codes.user_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND payments.type = '.payment::$_TYPES['promo code credit'].')';
      $assignments1 = '( SELECT payments.* FROM payments JOIN fr_assignments ON fr_assignments.id = payments.source_id JOIN fr_jobs ON fr_jobs.id = fr_assignments.job_id WHERE fr_jobs.owner_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['assignment'].' OR payments.type = '.payment::$_TYPES['refund'].' OR payments.type = '.payment::$_TYPES['freelance final payment'].' ) )';
      $dt_projects1 = '( SELECT payments.* FROM payments JOIN dt_projects ON dt_projects.id = payments.source_id WHERE dt_projects.owner_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['design contest fee'].' OR payments.type = '.payment::$_TYPES['idea contest fee'].' ) )';
      $fr_jobs = '( SELECT payments.* FROM payments JOIN fr_jobs ON fr_jobs.id = payments.source_id WHERE fr_jobs.owner_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['freelance posting fee'].' ) )';
      $vt_contests1 = '( SELECT payments.* FROM payments JOIN vt_contests ON vt_contests.id = payments.source_id WHERE vt_contests.user_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['viral contest fee'].' ) )';

      // Provider part
      $assignments2 = '( SELECT payments.* FROM payments JOIN fr_assignments ON fr_assignments.id = payments.source_id WHERE fr_assignments.provider_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['assignment'].' OR payments.type = '. payment::$_TYPES['refund'].' ) )';
      $dt_projects2 = '( SELECT payments.* FROM payments JOIN dt_projects_winners ON dt_projects_winners.id = payments.source_id JOIN dt_entries ON dt_entries.id = dt_projects_winners.entry_id WHERE dt_entries.designer_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['design contest'].' OR payments.type = '.payment::$_TYPES['idea contest'].' ) )';

      $withdrawals = '( SELECT payments.* FROM payments JOIN withdrawals ON payments.source_id = withdrawals.id WHERE withdrawals.user_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND payments.type = '.payment::$_TYPES['withdrawal'].' )';
      $payment_methods = '( SELECT payments.* FROM payments JOIN payment_methods ON payment_methods.id = payments.source_id WHERE payment_methods.user_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['payment method'].' ) )';

      $query = $promo_codes1.' UNION '.$assignments1.' UNION '.$assignments2.' UNION '.$withdrawals.' UNION '.$payment_methods.' UNION '.$dt_projects1.' UNION '.$dt_projects2.' UNION '.$vt_contests1.' UNION '.$fr_jobs.' ORDER BY date DESC';
      $this->_custom_vars[$index] = true;
      $this->$index = $ci->db->query($query)->result();
    }
    return $this->$index;
  }

  /**
   * Grabs the relationship between this user and the auth_user. The parameter determines what kind of role the user is.
   * @param string $role : The role of the user. Default 'provider'
   * @return array $relationship : Holds an array for each of "previously contracted", "currently contracted" and "invited"
   */
  public function relationship($role = 'provider')
  {
    $ci = &get_instance();

    if ($this->auth_user->loggedIn())
    {
      $index = '_relationship_'.$this->auth_user->id.'_'.$this->id.'_'.$role;
      if( !isset($this->_custom_vars[$index]) )
      {
        $ci->load->model('contract', 'candidate', true);
        if ($role == 'provider')
        {
          $owner_id = $this->auth_user->id;
          $provider_id = $this->id;
        }
        elseif ($role == 'client')
        {
          $owner_id = $this->id;
          $provider_id = $this->auth_user->id;
        }

        $relationship = array();

        $relationship['previously_contracted'] = $ci->db->select('fr_assignments.id as assignment_id, fr_jobs.title, fr_assignments.reason_id, fr_assignments.provider_id, fr_jobs.owner_id')
          ->join('fr_jobs', 'fr_jobs.id=fr_assignments.job_id')
          ->where('reason_id != 4') // 4 indicates rejected jobs
          ->where(array('fr_jobs.owner_id'=>$owner_id, 'fr_assignments.provider_id'=>$provider_id))
          ->order_by('fr_assignments.start_date', 'desc')->get('fr_assignments')->result();

        $relationship['currently_contracted'] = $ci->db->select('fr_assignments.id as assignment_id, fr_jobs.title, fr_assignments.reason_id, fr_assignments.provider_id, fr_jobs.owner_id')
          ->join('fr_jobs', 'fr_jobs.id=fr_assignments.job_id')
          ->where('reason_id IS null')->where(array('fr_jobs.owner_id'=>$owner_id, 'fr_assignments.provider_id'=>$provider_id))
          ->join('fr_candidates', 'fr_candidates.job_id=fr_assignments.job_id AND fr_candidates.provider_id=fr_assignments.provider_id')
          ->where('fr_candidates.status != '.contract::$_STATUS['invited'])
          ->order_by('fr_assignments.start_date', 'desc')->group_by('fr_jobs.id')->get('fr_assignments')->result();

        $relationship['invited'] = $ci->db->select('fr_jobs.title, fr_jobs.id as job_id, fr_candidates.provider_id, fr_jobs.owner_id')
          ->join('fr_jobs', 'fr_jobs.id=fr_candidates.job_id')
          ->where(array('fr_jobs.owner_id'=>$owner_id, 'fr_candidates.provider_id'=>$provider_id, 'fr_candidates.status'=>contract::$_STATUS['invited']))
          ->order_by('fr_candidates.activity_date', 'desc')->get('fr_candidates')->result();

        $this->_custom_vars[$index] = $relationship;
      }
      return $this->_custom_vars[$index];
    }
  }

  public function hasRelationship($role = 'provider')
  {
    $relationship = $this->relationship($role);

    if( ( count($relationship['previously_contracted']) + count($relationship['currently_contracted']) + count($relationship['invited']) ) > 0 )
    {
      return true;
    }
    return false;
  }

  /**
   * Searches for contractors, filtered by $condition.
   *
   * @param string $condition
   * @param integer $page : Pagination purposes
   *
   * @return array : stdClass (users JOIN fr_users)
   */
  public function contractors($condition, $page = null)
  {
    $ci = &get_instance();

    if(is_array($condition))
      $index = '_contractors_'.arrayToUniqueString($condition).'_'.$page;
    else
      $index = '_contractors_'.$condition.'_'.$page;

    if( !isset($this->_custom_vars[$index]) )
    {
      if( is_numeric($page) )
        $ci->db->limit( 20, ($page - 1) * 20);
      if( !isNull($condition) )
        $ci->db->where($condition, '', false);

      $ci->db->select('users.*, users_badges.badge_id');

      $this->$index = $ci->db
        ->join('users_subcategories', 'users_subcategories.user_id=users.id', 'left')
        ->join('subcategories', 'subcategories.id=users_subcategories.subcategory_id', 'left')
        ->join('categories', 'categories.id=subcategories.category_id', 'left')
        ->join('users_skills', 'users_skills.user_id=users.id', 'left')
        ->join('skills', 'skills.id=users_skills.skill_id', 'left')
        ->join('users_badges', 'users_badges.user_id=users.id', 'left')
        ->where('(users_badges.badge_id IS null OR users_badges.badge_id = 1)')
        ->where(array('users.private' => 0, 'users.banned' => 0 ))
        ->group_by('users.id')
        ->order_by('users_badges.badge_id', 'desc')
        ->order_by('users.rating_weight_provider', 'desc')
        ->get('users')->result();

      // joining on users_badges only happens here because the information is needed for ordering the results
      // in numberOfContractors() order is not an issue so its query is not joined on users_badges
      $this->_custom_vars[$index] = true;
    }

    return $this->$index;
  }

  /**
   * Returns the number of contractors, filtered by $conditions
   *
   * @param string $conditions
   *
   * @return integer
   */
  public function numberOfContractors($condition)
  {
    $ci = &get_instance();

    if(is_array($condition))
      $index = '_number_of_contractors_'.arrayToUniqueString($condition);
    else
      $index = '_number_of_contractors_'.$condition;

    if( !isset($this->_custom_vars[$index]) )
    {
      if( !isNull($condition) )
        $ci->db->where($condition, '', false);

      $this->$index =
        $ci->db
        ->select('count(distinct users.id) as num')
        ->from('users')
        ->join('users_subcategories', 'users_subcategories.user_id=users.id', 'left')
        ->join('subcategories', 'subcategories.id=users_subcategories.subcategory_id', 'left')
        ->join('categories', 'categories.id=subcategories.category_id', 'left')
        ->join('users_skills', 'users_skills.user_id=users.id', 'left')
        ->join('users_types', 'users_types.user_id=users.id')
        ->join('skills', 'skills.id=users_skills.skill_id', 'left')
        ->where('users.private', 0)
        ->get()->row()->num;

      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Return the user's skill, where the skill has $skillId.
   *
   * @param integer $skillId : The skill id of the skill to be returned
   *
   * @return stdClass (skills)
   */
  public function getSkill($skillId)
  {
    $ci = &get_instance();

    $index = '_get_skills_'.$skillId.'_'.$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $query = "
      SELECT skills_and_subcategories.id, skills_and_subcategories.name, users_skills.level, users_skills.featured
      FROM users_skills left outer join skills_and_subcategories on skills_and_subcategories.id=users_skills.skill_id
      WHERE skills_and_subcategories.id = $skillId and users_skills.user_id = ".$this->id;
      $this->_custom_vars[$index] = $ci->db->query($query)->row();
    }
    return $this->_custom_vars[$index];
  }

  public function getFeaturedSkills()
  {
    $ci = &get_instance();

    $index = '_get_featured_skills_'.$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $this->_custom_vars[$index] = $ci->db->select('skills_and_subcategories.name, id, skill_url')->from('users_skills')->join('skills_and_subcategories', 'skills_and_subcategories.id = users_skills.skill_id')->where(array('users_skills.user_id'=>$this->id, 'users_skills.featured'=> 1))->order_by('level desc, skills_and_subcategories.name')->limit($this->numberOfFeaturedSkillAllowed())->get()->result();
    }
    return $this->_custom_vars[$index];
  }

  public function numberOfFeaturedSkills()
  {
    $ci = &get_instance();

    $index = '_number_of_featured_skills_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
       $this->_custom_vars[$index] = $ci->db->select('COUNT(*) cnt')->where(array('featured'=>1, 'user_id'=>$this->id))->get('users_skills')->row()->cnt;
    }
    return $this->_custom_vars[$index];
  }

  public function isFeaturedSkill($skill_id)
  {
    $ci = &get_instance();

    $index = '_is_featured_skill_'.$skill_id.'_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
       $this->_custom_vars[$index] = $ci->db->where(array('skill_id'=>$skill_id, 'user_id'=>$this->id))->get('users_skills')->row()->featured == 1;
    }
    return $this->_custom_vars[$index];
  }

  // @todo: allow different types of users to have different number of featured skills
  public function numberOfFeaturedSkillAllowed()
  {
    return 5;
  }

  /**
   * Saves $skill into users_skills for the user.
   *
   * @param string $skill : The name of the skill
   * @param array $data : Array of data from the users_skills table
   */
  public function saveSkill($skill_name, $data)
  {
    $ci = &get_instance();
    $skill = $ci->load->model_temp('skill', true);
    $existingSkill = $ci->db->where('skill_url', Skill::generateURL($skill_name))->get('skills_and_subcategories')->row();

    if( !empty($data['li_id']) )
      $li_id = $data['li_id'];
    else
      $li_id = 0;
    if(!empty($existingSkill->name))
      $skill_name = $existingSkill->name;

    $skill->readByName($skill_name);
    if( !$skill->exists() )
    {
      $skill->name = $skill_name;
      $skill->setSkillURL();
      if( !empty($data['li_id']) )
        $skill->in_li = 1;
      $skill->save();
    }
    // If we need to associate an existing skill with
    // linkedin, let's do it here
    elseif( !$skill->in_li && !empty($li_id) )
    {
      $skill->in_li = 1;
      $skill->save();
    }
    $ret['new_skill'] = false;
    $data['user_id'] = $this->id;

    if( empty($data['skill_id']) )
    {
      $ret['skill_id'] = $data['skill_id'] = $skill->id;
      if( !$this->hasSkill($skill->id) )
      {
        // adding a new skill
        $ret['new_skill'] = true;
        if( is_null($data['featured']) )
          $data['featured'] = 0;
        $ci->db->insert('users_skills', $data);
        return $ret;
      }
      // add an existing skill, update the featured or level
      $params = array('skill_id'=>$skill->id, 'li_id'=>$li_id);
      if( !is_null($data['featured']) )
        $params['featured'] = $data['featured'];
      if( !empty($data['level']) )
        $params['level']= $data['level'];

      $ci->db->update( 'users_skills', $params, array('skill_id'=>$data['skill_id'], 'user_id'=>$this->id) );
      return $ret;
    }

    // a passed in skill_id
    $ret['skill_id'] = $skill->id;
    if( is_null($data['featured']) )
      $ci->db->update( 'users_skills', array('skill_id'=>$skill->id, 'level'=>$data['level'], 'li_id'=>$li_id), array('skill_id'=>$data['skill_id'], 'user_id'=>$this->id) );
    else
      $ci->db->update( 'users_skills', array('skill_id'=>$skill->id, 'level'=>$data['level'], 'featured'=>$data['featured'], 'li_id'=>$li_id), array('skill_id'=>$data['skill_id'], 'user_id'=>$this->id) );
    return $ret;
  }

  /**
   * Gets the page description for user profiles.
   *
   * In order to make page descriptions more dynamic, this function
   * derives the page description from whether each user is a freelancer
   * or employer, and the skills they have or require.
   *
   * @param void
   * @return string : the final page description
   */
  public function getPageDescription()
  {
    $ci = &get_instance();

    $skill = $ci->load->model_temp('skill', true);
    $job = $ci->load->model_temp('job', true);
    $skills = array(); //Init. of skills array for printing at the end

    // Check whether the user is an employer or freelancer by using the views in the DB.
    $onFileEmployer = $this->hasRole(self::$_USER_TYPES['Client']);
    $onFileFreelancer = $this->hasRole(self::$_USER_TYPES['Provider']);

    // True if an employer, false if not.
    $isEmployer = false;

    // If user is both employer or freelancer, determine whether they are one or the other
    // by using how much the user has spent vs. how much the user has earned.  If this ties,
    // they are a freelancer.
    if ($onFileEmployer && $onFileFreelancer)
    {
      $isEmployer = ($this->totalSpent() > $this->totalEarned() ? true : false);
    }
    elseif ($onFileEmployer)
    {
      // If user is on file as an Employer, then set $isEmployer to true.  Otherwise, they are
      // a freelancer and it remains false.
      $isEmployer = true;
    }

    // If user is an employer, we get the list of skills they require from their list of jobs,
    // starting with the most recent one and working backwards.  We only include skills that are
    // HireTheWorld "approved" (i.e. they have a category ID).
    if ($isEmployer)
    {
      $joblist = $ci->db->select('id')->where(array('owner_id' => $this->id, 'private' => '0', 'deleted' => '0'))->where('status IN (2, 4)')->order_by('id', 'asc')->get('fr_jobs');

      foreach ($joblist->result() as $item)
      {
        $job->read($item->id);
        $result = $job->skills();
        foreach ($result as $result)
        {
          if (count($skills) < 3 && !in_array($result->name, $skills) && $result->category_id)
          {
            $skills[] = $result->name;
          }
        }
      }
    }

    // If user is a freelancer, we get the list of skills they have from, first, their featured
    // skills, and then from their regular list of skills in order of aptitude.  Again, we only
    // include skills that are HireTheWorld "approved" (i.e. they have a category ID).
    else
    {
      $featuredSkills = $this->getFeaturedSkills();
      $regularSkills = $this->skills(null, 'desc');

      foreach ($featuredSkills as $item)
      {
        if (count($skills) < 3)
        {
          $skill->read($item->id);
          if (!in_array($item->name, $skills) && $skill->category_id)
          {
            $skills[]=$item->name;
          }
        }
      }

      foreach ($regularSkills as $item)
      {
        if (count($skills) < 3 && !in_array($item->name, $skills) && $item->category_id)
        {
          $skills[]=$item->name;
        }
      }
    }

    // These switches determine whether a person is an employer or freelancer, and then creates
    // a string based off of the number of skills we've been able to find, and the skills array
    // itself.

    $emp_desc = ' Employer on HiretheWorld. Check out their profile & view their history, feedback and portfolio.';
    $free_desc = ' Freelancer on HiretheWorld. Check out their profile & view their history, feedback and portfolio.';
    $isa = ' is a ';
    if (count($skills) > 0 && preg_match('/^a|^e|^i|^o|^u|^h/i', substr($skills[0], 0, 1)))
    {
      $isa = ' is an ';
    }

    if ($isEmployer)
    {
      switch(count($skills))
      {
        case 0:
          $string = $this->displayName(false) . ' is an' . $emp_desc;
          break;
        case 1:
          $string = $this->displayName(false) . $isa . $skills[0] . $emp_desc;
          break;
        case 2:
          $string = $this->displayName(false) . $isa . $skills[0] ." & ". $skills[1] . $emp_desc;
          break;
        case 3:
          $string = $this->displayName(false) . $isa . $skills[0] .", ". $skills[1] ." & ". $skills[2] . $emp_desc;
          break;
      }
    }

    else
    {
      switch(count($skills))
      {
        case 0:
          $string = $this->displayName(false) . ' is a' . $free_desc;
          break;
        case 1:
          $string = $this->displayName(false) . $isa . $skills[0] . $free_desc;
          break;
        case 2:
          $string = $this->displayName(false) . $isa . $skills[0] ." & ". $skills[1] . $free_desc;
          break;
        case 3:
          $string = $this->displayName(false) . $isa . $skills[0] .", ". $skills[1] ." & ". $skills[2] . $free_desc;
          break;
      }
    }

    return $string;  //return the completed string
  }

  /**
   * searches user's keywords description area text for known skill names,
   * adds found skills to the user's profile and saves it
   *
   * @param {string} $description : text to be processed
   *
   * @return {array} a list of all the skills that have been added by this function run
   */
  public function processKeywords($description)
  {
    $ci = &get_instance();

    if( !$this->exists() ) return array();

    $query = '
      select s.id, s.name from
      skills s
       where s.category_id is not null and instr(\''.strtolower($description).'\', lower(s.name)) > 0';

    // Parse description to see if there is any new skills in it
    $skillNames = array();
    $addedSkills = array();
    $res = $ci->db->query($query)->result();
    foreach( $res as $cur )
    {
      $skillNames[] = $cur->name;
      // Add a skill if the user doesn't have it yet
      if( !$this->hasSkill($cur->id) )
      {
        $newSkill = array(
          'level'       => 4,
          'featured'    => 1
        );
        $this->saveSkill($cur->name, $newSkill);
        $newSkill['id'] = $cur->id;
        $newSkill['skill'] = $cur->name;
        $addedSkills[] = $newSkill;
      }
    }

    // Highlite found skills in the text and save current record
    $this->keyword_description = add_symbol($description, $skillNames);
    $this->save();
    $this->updateProfileCompleteness();

    return $addedSkills;
  }

  public function hasSkill($skill_id)
  {
    $ci = &get_instance();

    $index = '_has_skill_'.$skill_id.'_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
       $this->_custom_vars[$index] = $ci->db->select('COUNT(*) cnt')->from('users_skills')->where(array('skill_id'=>$skill_id, 'user_id'=>$this->id))->get()->row()->cnt > 0;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Activates the user using the user_name and id. Returns 'false' on failure.
   *
   * @param string $info : String of information, delimited by '.' and should contain user_name and id.
   *
   * @return boolean
   */
  public function activate($info)
  {
    $info = explode('.', $info);
    $user_name = $info[0];

    if( count($info) == 2 )
    {
      $id = $info[1];
      $this->read($id);
      if( $this->exists() and md5($this->user_name) == $user_name )
      {
        $this->confirmed = 1;
        $this->save();
        $this->updateProfileCompleteness();

        return true;
      }
    }
    return false;
  }

  public function setType($type)
  {
    if ($this->user_type_id == 3) {
      return;
    }
    if (isset(htw_user::$_USER_TYPES[$type])) $type = htw_user::$_USER_TYPES[$type];
    elseif (!in_array($type, htw_user::$_USER_TYPES)) return;
    $this->user_type_id = $type;
    $this->save();
    $this->addType($type);
  }

  /**
   * user authentication: checks if the username and password match the database record
   * and if they do - populates current user objects
   *
   * Usernames may contain spaces.  These are converted to dashes for
   * compatibility between old usernames which allow spaces, and new
   * usernames which do not.
   *
   * Convert multiple space runs in usernames to a single dash.
   * Verified that no current ACTIVE usernames contain double dashes.
   *
   * @param string $username
   * @param string $password
   *
   * @return boolean
   */
  public function authenticate($username, $password)
  {
    $ci = &get_instance();

    $username = preg_replace('/\s+/', '-', $username);

    if( strpos($username, '@') )
      $user_condition = array('email_address' => $username);
    else
      $user_condition = array('user_name' => $username);

    $conditions['banned'] = 0;
    $conditions['password'] = md5($password);
    $conditions += $user_condition;

    $query = $ci->db->get_where($this->_table, $conditions);

    if( $query->num_rows() == 1)
    {
      $this->populate( $query->row_array() );
      return true;
    }
    else
    {
      $query = $ci->db->get_where($this->_table, $user_condition);
      if( $query->num_rows() == 1 )
      {
        $this->_login_error = self::$_LOGIN_ERRORS['invalid password'];
      }
      elseif( $query->num_rows() == 0 )
      {
        $this->_login_error = self::$_LOGIN_ERRORS['invalid username'];
      }
    }

    return false;
  }

  /**
   * API function.
   * Checks if the password matches the database record for the current user.
   *
   * @param  [type] $password : md5-encrypted password
   *
   * @return {boolean}
   */
  public function checkPassword($password)
  {
    $ci = &get_instance();

    if( !$this->exists() ) return false;

    $cnt = $ci->db->select('count(*) cnt')
      ->where(array('password' => md5($password), 'id' => $this->id))
      ->get($this->_table)->row()->cnt;

    if( $cnt == 1)
      return true;
    else
      return false;
  }

  /**
   * changePassword
   *
   * sets a new password for the user
   */
  public function changePassword($newPassword)
  {
    $this->password = md5($newPassword);
    $this->reset_password = 0;
    $this->save();
  }

  /**
   * changeUsername
   *
   * Change the current user_name and add the old user_name into the
   * users_aliases table.
   *
   * Return true on success, false if the username is a duplicate.
   *
   * @param string
   * @return bool
   */
  public function changeUsername($newUsername)
  {
    if (!$this->exists())
    {
      return false;
    }

    $ci = &get_instance();
    $oldUsername = $this->user_name;

    if ($newUsername == $oldUsername)
    {
      return false;
    }

    $usernameExists = $this->checkUsernameExists($newUsername, true);
    if ($usernameExists === true)
    {
      return false;
    }

    $this->user_name = $newUsername;
    if ($this->save())
    {
      $ci->db->update('users_aliases', array('current' => 0), array('user_id' => $this->id));

      if (!$usernameExists)
      {
        // username currently does not exist
        $ci->db->insert('users_aliases', array('user_id' => $this->id, 'user_name' => $newUsername, 'current' => 1));
      }
      elseif ($usernameExists === 1)
      {
        // user had the same name in the past, so it's ok to switch back
        $ci->db->update('users_aliases', array('current' => 1), array('user_name' => $this->user_name));
      }

      // update forum username (if exist)
      $ci->db->update('GDN_User', array('name' => $newUsername), array('name' => $oldUsername));

      return true;
    }

    return false;
  }

  /**
   * returns the last login error if there is any
   *
   * @return integer|null
   */
  public function loginError()
  {
    if( !isset($this->_login_error) ) $this->_login_error = null;
    return $this->_login_error;
  }

  /**
   * Reads all db attributes using the provided unique username
   *
   * @param string $username
   * @access public
   * @return boolean returns true if the user could be read, false otherwise
   */
  public function readFromUsername($username)
  {
    $ci = &get_instance();

    $conditions['user_name'] = $username;

    $query = $ci->db->get_where($this->_table, $conditions);

    if( $query->num_rows() == 1)
    {
      $this->populate( $query->row_array() );
      return true;
    }

    return false;
  }

  /**
   * Reads all db attributes using the provided unique email address
   *
   * @param string $email
   * @access public
   * @return boolean returns true if the user could be read, false otherwise
   */
  public function readFromEmail($email)
  {
    $ci = &get_instance();

    $conditions['email_address'] = $email;

    $query = $ci->db->get_where($this->_table, $conditions);

    if( $query->num_rows() == 1)
    {
      $this->populate( $query->row_array() );
      return true;
    }

    return false;
  }

  public function readFromUsernameOrEmail($value)
  {
    if( strpos($value, '@') )
    {
      return $this->readFromEmail($value);
    }
    else
    {
      return $this->readFromUsername($value);
    }
  }

  /**
   * Returns path to the user's avatar or gravatar
   *
   * @param string $avatar_type useful values are null or 'Hiretheworld'
   * @access public
   * @return string if $avatar_type is 'Hiretheworld', returns path to local
   *    avatar; if $avatar_type is null, returns path either to local avatar
   *    or gravatar depending on user's preference; if $avatar_type is anything
   *    else, returns path to gravatar
   */
  public function avatar($size = 120, $avatar_type = null)
  {
    $ci = &get_instance();
    if ( $this->isPrivate() && ($this->id != $ci->auth_user->id) && !$ci->auth_user->loggedIn())
    {
      return site_url('/application/images/privateuser.png');
    }

    if( is_null($avatar_type) ) $avatar_type = $this->avatar_type;

    if( $avatar_type == self::$_AVATAR_TYPES['Hiretheworld'] )
      return $this->avatarFile()->thumb();
    else
      return 'https://secure.gravatar.com/avatar/'.md5( strtolower($this->email_address) ).'?s='.$size.'&d=mm';
  }

  /**
   * Returns the file object if the user has uploaded an avatar
   *
   * @access public
   * @return file if the user has uploaded an avatar to our site
   */
  public function avatarFile()
  {
    $index = '_file_avatar_'.$this->id;
    if( !isset($this->_custom_vars[$index]) or !$this->_custom_vars[$index]->exists() or ($this->_custom_vars[$index]->deleted == 1) )
    {
      $ci = &get_instance();
      $file = $ci->load->model_temp('file', true);
      $file->read( array('source_id' => $this->id, 'type' => $file->type('avatar')->id, 'deleted'=>0) );
      $this->_custom_vars[$index] = $file;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * returns user's address with optional date paramater
   *
   * @param string $date date at which we want the user's address. An address
   *    is stored with a datestamp when it is changed. By default $date is now.
   * @access public
   * @return string
   */
  public function address($date = null)
  {
    $index = '_address_'.$this->id.'_'.$date;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $ci = &get_instance();
      $address = $ci->load->model_temp('address', true);
      $address->readForUser($this->id, $date);
      $this->_custom_vars[$index] = $address;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * saves the user's interests into the users table
   */
  public function saveInterests()
  {
    $ci = &get_instance();

    if( $ci->db->where('users.id = '.$this->id)->get('users')->num_rows() == 1 )
      $ci->db->update('users', array('role_id'=>$this->role_id, 'hourly_rate'=>$this->hourly_rate, 'availability'=>$this->availability, 'title'=>$this->title, 'about'=>$this->about), array('id'=>$this->id));
    else
      $ci->db->insert('users', array('id'=>$this->id, 'role_id'=>$this->role_id, 'hourly_rate'=>$this->hourly_rate, 'availability'=>$this->availability, 'title'=>$this->title, 'about'=>$this->about));
  }

  /**
   * returns an instance of the role model object for the user's role
   *
   * @return object
   */
  public function role()
  {
    return $this->getRelatedModel('role', 'role_id');
  }

  /**
   * returns user's profile completeness index, from 0 to 1
   *
   * A user's profile completeness is calculated based on rules defined
   * in #2445, first defined in #607, then in #1073, #1389.
   *
   * If $this->id is not currently available, return 0.
   *
   * @access public
   * @return integer
   */
  public function profileCompleteness()
  {
    if (empty($this->id))
    {
      return 0;
    }

    $featuredSkillsCount = $this->numberOfFeaturedSkills();
    $skillsCount         = count($this->skills());
    $employmentCount     = count($this->employments());
    $educationCount      = count($this->education());
    $portfolioCount      = count($this->portfolio());

    // start with 5% for registering
    $rate = 0.05;

    // fill out personal info is worth 10%
    $rate += $this->hasCompleted('contact') ? 0.1 : 0;

    // confirm email is worth 5%
    $rate += $this->confirmed ? 0.05 : 0;

    if($skillsCount == 1)
      $rate += 0.10;
    elseif($skillsCount > 1)
      $rate += 0.15;

    //$rate += pivotNumber(0.20, $skillsCount, 0.05);
    $rate += pivotNumber(0.10, $employmentCount, 0.10);
    $rate += pivotNumber(0.05, $educationCount, 0.05);
    //$rate += pivotNumber(0.15, $portfolioCount, 0.05);
    $rate += pivotNumber(0.05, $featuredSkillsCount, 0.05);
    $rate += !empty($this->status) ? 0 : 0;
    $rate += !empty($this->about) ? 0.10 : 0;

    $rate += !empty($this->keyword_description) ? 0.10 : 0;
    $rate += !empty($this->hourly_rate) && $this->hourly_rate > 0 ? 0.05 : 0;
    $rate += $this->hasCompleted('avatar') ? 0.2 : 0;

    return $rate > 1 ? 1 : $rate;
  }

  /**
   * Updates the profile_completeness column in the database
   */
  public function updateProfileCompleteness()
  {
    $this->profile_completeness = $this->profileCompleteness() * 100;
    $this->save();
  }

  /**
   * Returns 'true' if the profile category given in the argument is completed.
   * Default returns false.
   *
   * @param $profile : Default null, takes values 'categories', 'skills', 'employment', 'education', 'portfolio', ...
   *
   * @return boolean
   */
  public function profileSectionComplete($profile = null)
  {
    switch ($profile)
    {
    case 'skills':
      return ( count($this->skills()) > 1 );
    case 'employment':
      return ( count($this->employments()) > 0 );
    case 'education':
      return ( count($this->education()) > 0 );
    case 'availability':
      return !empty($this->availability);
    case 'title':
      return !empty($this->title);
    case 'role':
      return !empty($this->role_id);
    case 'about':
      return !empty($this->about);
    case 'hourlyRate':
      return !empty($this->hourly_rate) && $this->hourly_rate > 0;
    case 'english':
      return !empty($this->english_lvl);
    case 'portfolio':
      return ( count($this->portfolio()) > 2 );
    case 'keyword':
      return !empty($this->keyword_description);
    case 'status':
      return !empty($this->status);
    case 'featured_skills':
      return ($this->numberOfFeaturedSkills() > 0);
    case 'avatar':
      return $this->hasCompleted('avatar');
    default:
      return false;
    }
  }

  /**
   * Returns 'true' if user has at least 75% profile completeness
   *
   * @return boolean
   */
  public function minProfileCompleteness()
  {
    return $this->profile_completeness >= 75;
  }

  /**
   * Returns 'true' if user has filled out all the preferences.
   *
   * @return boolean
   */
  public function preferencesCompleteness()
  {
    return( !empty($this->title)
        and !empty($this->role_id)
        and !empty($this->availability)
        and !empty($this->hourly_rate)
        and !empty($this->about)
        and !empty($this->english_lvl) );
  }

  /**
   * returns list of skills of user; can be optionally filtered by category
   *
   * If $this->id is not currently available, return the empty array.
   *
   * @todo implement multiton properly with separate instances for defined categories
   *
   * @param mixed $category
   * @access public
   * @return array
   */
  public function skills($category=null, $order_by = null, $level = null)
  {
    $ci = &get_instance();

    if (empty($this->id))
    {
      return array();
    }

    if( isset($category) and $category->exists() )
      $ci->db->where('skills_and_subcategories.category_id = '.$category->id);
    elseif( isset($category) )
      $ci->db->where('skills_and_subcategories.category_id IS null');

    if($order_by)
      $ci->db->order_by('users_skills.level DESC, users_skills.featured DESC');

    if( !is_null($level) )
      $ci->db->where('level', $level);

    $this->_skills = $ci->db->select('skills_and_subcategories.*, users_skills.*')->join('users_skills', 'users_skills.skill_id = skills_and_subcategories.id')->where('users_skills.user_id = '.$this->id)->get('skills_and_subcategories')->result();
    $this->_custom_vars['_skills'] = true;
    return $this->_skills;
  }

  /**
   * returns to see if the user wants to show up in the browse list
   *
   * @return bool
   */
  public function isPrivate()
  {
    return $this->private == 1;
  }

  /**
   * change the
   *
   * @return bool
   */
  public function changePrivacy($private)
  {
    if( empty($private) )
      $private = 0;
    $this->private = $private;
    $this->save();
  }

  /**
   * change the value of show_name
   */
  public function changeShowName($show_name)
  {
    if( empty($show_name) )
      $show_name = 0;
    $this->show_name = $show_name;
    $this->save();
  }

  /**
   * Returns all the employment records the user is employed at.
   *
   * If $this->id is not currently available, return the empty array.
   *
   * @return array : stdClass (fr_users_employments)
   */
  public function employments()
  {
    $ci = &get_instance();

    if (empty($this->id))
    {
      return array();
    }

    if( !isset($this->_custom_vars['_employments']) )
    {
      $this->_employments = $ci->db->where('user_id = '.$this->id)->get('fr_users_employments')->result();
      $this->_custom_vars['_employments'] = true;
    }
    return $this->_employments;
  }

  /**
   * Returns all the education records of the user.
   *
   * If $this->id is not currently available, return the empty array.
   *
   * @return array : stdClass (fr_users_education)
   */
  public function education()
  {
    $ci = &get_instance();

    if (empty($this->id))
    {
      return array();
    }

    if( !isset($this->_custom_vars['_education']) )
    {
      $this->_education = $ci->db->where('user_id = '.$this->id)->get('fr_users_education')->result();
      $this->_custom_vars['_education'] = true;
    }
    return $this->_education;
  }

  /********************************************************************
   * PORTFOLIO FUNCTIONS
   * *****************************************************************/

  /**
   * Returns individual portfolio items of a user.
   *
   * If $this->id is not currently available, return the empty array.
   *
   * @return array : stdClass (portfolio)
   * @deprecated user portfolio() instead
   */
  public function oldPortfolio()
  {
    $ci = &get_instance();

    if (empty($this->id))
    {
      return array();
    }

    if( !isset($this->_custom_vars['_portfolio']) )
    {
      $this->_portfolio = $ci->db->where('user_id = '.$this->id)->get('portfolio_items')->result();
      $this->_custom_vars['_portfolio'] = true;
    }
    return $this->_portfolio;
  }

  /**
   * Returns all the portfolio set records for the user.
   * Optionally filter by tag.
   *
   * Return the empty array if the current user does not exist.
   *
   * @param integer  $tag_id  Optional tag id to filter by
   * @return array : stdClass (portfolio_sets)
   */
  public function portfolio($tag_id = null)
  {
    if (!$this->exists())
    {
      return array();
    }

    $self = $this;
    return $this->cache(__METHOD__, function($tag_id = null) use ($self) {
      $ci = &get_instance();

      $user_id = (int)$self->id;
      $tag_id = (int)$tag_id;

      if (empty($tag_id))
      {
        // Don't filter by tag, just return all the users portfolio
        // sets, by recency
        $query = "
          SELECT
            s.*,
            IF(c.spid IS NULL, 0, p2.project_auth_required) as auth_required

          FROM portfolio_sets AS s

          -- detect for private contests
          LEFT JOIN dt_projects AS c ON s.contest_id = c.id
          LEFT JOIN projects AS p2 ON c.spid = p2.project_id AND p2.project_visible = 1 AND p2.project_deleted = 0

          WHERE s.deleted = 0 AND s.user_id = {$user_id}
          HAVING auth_required = 0
          ORDER BY s.last_modified DESC;
        ";
      }
      else
      {
        // Get all portfolioSets for a given user_id where the set has
        // the given tag+type
        // OR one of the sets items has the given tag+type
        //
        // First SELECT one gets the sets that have the given tag
        // Second SELECT get the sets whose items have the given tag
        $query = "
          SELECT s.*
          FROM portfolio_sets AS s
          INNER JOIN
          (
            -- first part: tags for portfolio sets
            SELECT
              s.id,
              IF(c.spid IS NULL, 0, p2.project_auth_required) as auth_required

            FROM portfolio_sets AS s

            -- filter by tags
            INNER JOIN tag_links AS tl ON tl.project_id = s.spid
            INNER JOIN tags AS t ON tl.tag_id = t.id AND t.id = {$tag_id}

            -- detect for private contests
            LEFT JOIN dt_projects AS c ON s.contest_id = c.id
            LEFT JOIN projects AS p2 ON c.spid = p2.project_id AND p2.project_visible = 1 AND p2.project_deleted = 0

            WHERE s.deleted = 0 AND s.user_id = {$user_id}
            HAVING auth_required = 0

            UNION

            -- second part: tags for portfolio items
            SELECT
              s.id,
              IF(c.spid IS NULL, 0, p2.project_auth_required) as auth_required

            FROM portfolio_sets AS s
            INNER JOIN portfolio_items AS i ON s.id = i.set_id AND i.deleted = 0

            -- filter by tags
            INNER JOIN tag_links AS tl ON tl.project_id = i.spid
            INNER JOIN tags AS t ON tl.tag_id = t.id AND t.id = {$tag_id}

            -- detect for private contests
            LEFT JOIN dt_projects AS c ON s.contest_id = c.id
            LEFT JOIN projects AS p2 ON c.spid = p2.project_id AND p2.project_visible = 1 AND p2.project_deleted = 0

            WHERE s.deleted = 0 AND s.user_id = {$user_id}
            HAVING auth_required = 0
          ) AS t ON s.id = t.id
          ORDER BY s.last_modified DESC;
        ";
      }

      return $ci->db->query($query)->result();
    }, func_get_args());
  }

  /**
   * Returns the number of portfolio records of the user.
   *
   * If $this->id is not currently available, return 0.
   *
   * @return int
   */
  public function countPortfolio()
  {
    $ci = &get_instance();

    if (empty($this->id))
    {
      return 0;
    }

    if( !isset($this->_custom_vars['_portfolio_count']) )
    {
      $this->_portfolio_count = $ci->db->select('count(*) AS cnt')->where('user_id', $this->id)->where('deleted', 0)->get('portfolio_sets')->row()->cnt;
      $this->_custom_vars['_portfolio_count'] = true;
    }
    return $this->_portfolio_count;
  }

  public function featuredPortfolio()
  {
    $ci = &get_instance();

    if (empty($this->id))
    {
      return 0;
    }

    if( !isset($this->_custom_vars['_featured_sets']) )
    {
      $this->_featured_sets = $ci->db->where('user_id', $this->id)->where('featured', 1)->where('deleted', 0)->order_by('sort_order', 'desc')->get('portfolio_sets')->result();
      $this->_custom_vars['_featured'] = true;
    }
    return $this->_featured_sets;
  }

  /**
   * Deletes $skill from the list of skills the user has.
   *
   * @param skill object $skill
   */
  public function deleteSkill($skill_id)
  {
    $ci = &get_instance();

    $ci->db->delete('users_skills', 'user_id = '.$this->id.' AND skill_id = '.$skill_id);
    $this->updateProfileCompleteness();
  }

  /**
   * Returns the user's user_name, trimmed to five characters with "..." appended.
   *
   * @return string $user_name
   */
  public function trimmedUsername()
  {
    $user_name = explode(' ', $this->user_name);
    $user_name = $user_name[0];
    if(strlen($user_name) > 6 )
    {
      $user_name = substr($user_name, 0, 5);
      $user_name .= '...';
    }
    return $user_name;
  }

  /**
   * Return 'true' if the user is a provider.
   *
   * @return boolean
   */
  public function isProvider()
  {
    return ( $this->hasRole('Provider') or ( $this->user_type_id == self::$_USER_TYPES['Moderator'] ) or ( $this->user_type_id == self::$_USER_TYPES['Administrator'] ) );
  }

  /**
   * Return 'true' if the user is a client.
   *
   * @return boolean
   */
  public function isClient()
  {
    return ( $this->hasRole('Client') or ( $this->user_type_id == self::$_USER_TYPES['Administrator'] ) );
  }

  /**
   * Return 'true' if the user is an administrator.
   *
   * @return boolean
   */
  public function isAdministrator()
  {
    return ( $this->user_type_id== self::$_USER_TYPES['Administrator'] );
  }

  /**
   * Return 'true' if the user is a moderator.
   *
   * @return boolean
   */
  public function isModerator()
  {
    return ( $this->user_type_id== self::$_USER_TYPES['Moderator'] or $this->user_type_id== self::$_USER_TYPES['Administrator']);
  }

  /**
   * Return 'true' if the user is an administrator, or if an
   * administrator is working on a user's account
   *
   * @return boolean
   */
  public function hasAdmin()
  {
    return ($this->isAdministrator() || $this->isHacked());
  }

  /**
   * Returns 'true' if the user id is set
   *
   * @return boolean
   */
  public function loggedIn()
  {
    return $this->exists();
  }

  /**
  * Returns true if an admin is working with this user's account
  * by logging into their account from the admin panel
  *
  * @return boolean
  */
  public function isHacked()
  {
    $ci = &get_instance();
    return $ci->session->userdata('admin_id') and $ci->session->userdata('admin_id') != $ci->session->userdata('auth_user_id');
  }

  /**
   * Returns 'true' if the user has the role activated for them
   *
   * @param type integer|string
   *
   * @return boolean
   */
  public function hasRole($type)
  {
    $ci = &get_instance();

    if( !$this->exists() ) return false;

    if( !is_numeric($type) ) $type = self::$_USER_TYPES[ucfirst($type)];

    $index = '_has_role_'.$this->id.'_'.$type;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      switch ($type)
      {
        case self::$_USER_TYPES['Client'] :
          $this->_custom_vars[$index] = ($this->user_type_id == $type) || ($ci->db->select('count(*) cnt')->where( array('user_id' => $this->id) )->get('employers')->row()->cnt > 0);
          break;
        case self::$_USER_TYPES['Provider'] :
          $this->_custom_vars[$index] = ($this->user_type_id == $type) ||(($ci->db->select('count(*) cnt')->where( array('user_id' => $this->id) )->get('contractors')->row()->cnt > 0) or !$this->mustSee('complete_subscription') );
          break;
        case self::$_USER_TYPES['Administrator'] :
        case self::$_USER_TYPES['Moderator'] :
          $this->_custom_vars[$index] = ($this->user_type_id == $type);
          break;
        default :
          $this->_custom_vars[$index] = false;
          break;
      }

    }

    return $this->_custom_vars[$index];
  }

  /**
   * Returns 'true' if this user owns $object or is an admin. Object may be of classes 'Job', 'PaymentMethod', 'Project', 'Entry', 'Comment', 'Payment' or 'Candidate'.
   * If $object is 'Comment', return 'true' if the user is a moderator.
   * If $object is any of the other listed classes, return 'true' if user is an administrator.
   * If $object is 'Payment', its type has to be 'assignment' or 'design contest fee' or it will return 'false'.
   * Otherwise, return 'false'. If $strict is set to true then only returns true if user actually is the owner, not an admin.
   *
   * @param mixed object $object : 'Job', 'PaymentMethod', 'Project', 'Entry', 'Comment', 'Payment' or 'Contract'
   * @param bool $strict : if set to true then function only returns true if user is actually the owner, not an admin
   *
   * @return boolean
   */
  public function owns($object, $strict = false)
  {
    if( !$this->loggedIn() )
      return false;

    switch ( $object->getClass() )
    {
    case 'Job':
      return ( $this->id == $object->owner_id ) or ( !$strict && $this->isAdministrator() );
      break;
    case 'Assignment':
      return ( $this->id == $object->job()->owner_id ) or ( !$strict && $this->isAdministrator() );
      break;
    case 'PaymentMethod':
      return ( $this->id == $object->user_id ) or ( !$strict && $this->isAdministrator() );
      break;
    case 'Project':
      return ( $this->id == $object->owner_id ) or ( !$strict && $this->isAdministrator() );
      break;
    case 'Entry':
      return ( $this->id == $object->designer_id ) or ( !$strict && $this->isAdministrator() );
      break;
    case 'Comment':
      return ( $this->id == $object->user_id ) or ( !$strict && $this->isModerator() );
      break;
    case 'Payment':
      $ci = &get_instance();
      $ci->load->model('payment', 'payment', true);
      if( $object->is(payment::$_TYPES['assignment']) or $object->is(payment::$_TYPES['freelance final payment']) )
        return ( $object->source()->job()->owner()->id == $this->id ) or ( !$strict && $this->isAdministrator() );
      elseif( $object->is(payment::$_TYPES['design contest fee']) or $object->is('idea contest fee') )
        return ( $object->source()->owner()->id == $this->id ) or ( !$strict && $this->isAdministrator() );
      elseif( $object->is('freelance posting fee') )
        return( $object->source()->owner()->id == $this->id ) or ( !$strict && $this->isAdministrator() );
      else
        return false;
      break;
    case 'Invoice':
      return ($object->user_id == $this->id) or ( !$strict && $this->isModerator() );
      break;
    case 'Contract':
      return ( $object->provider_id == $this->id );
      break;
    case 'contract_terms' :
      return ( $object->user_id == $this->id );
      break;
    case 'VT_Contest':
      return ( $this->id == $object->user_id ) or (!$strict && $this->isAdministrator() );
      break;
    case 'VT_Entry':
      return ( $this->id == $object->user_id);
      break;
    case 'Address':
      return ( $this->id == $object->user_id ) or (!$strict && $this->isAdministrator() );
      break;
    default:
      return false;
      break;
    }
  }

  /**
   * Returns 'true' if the user has completed the section $section.
   * Currently $section can be 'registration', 'company', 'contact', or 'interests'.
   *
   * @param string $section
   *
   * @return boolean
   */
  public function hasCompleted($section)
  {
    $ci = &get_instance();

    if( !$this->exists() ) return false;

    switch($section)
    {
    case 'email':
      return $this->confirmed;
      break;
    case 'company':
    case 'contact':
      // uncommented if statement below since non-freelancers can fill out their preferences too
      //if ($this->isInterestedIn('freelance'))
      return ( !empty( $this->first_name ) and !empty( $this->last_name ) and $this->address()->exists() and $this->address()->country()->exists() and !empty($this->address()->phone_number) );
      break;
    case 'interests':
      return $ci->db->where(array('user_id'=>$this->id))->get('users_subcategories')->num_rows() > 0;
      break;
    case 'avatar':
      if($this->avatar_type != self::$_AVATAR_TYPES['Gravatar.com'])
        return true;
      elseif(!isset($this->email_address))
        return false;
      else
      {
        $url = 'http://www.gravatar.com/avatar/'.md5(strtolower($this->email_address)).'?d=404';
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_exec($ch);
        $error = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($error == '200')
          return true;
        else
         return false;
      }
      break;
    }
  }

  /**
   * Checks to see if the use has earned any money on the site, between when they registered and their last_active date
   * @return boolean
   */
  public function isActive()
  {
    $index = '_is_active_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $this->totalCredits($this->registration_date, $this->last_active) > 0;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function addType($type)
  {
    $ci = &get_instance();

    if (isset(htw_user::$_USER_TYPES[$type])) $type = htw_user::$_USER_TYPES[$type];
    elseif (!in_array($type, htw_user::$_USER_TYPES)) return;
    if (!$this->hasRole($type))
    {
      $ci->db->insert('users_types', array('user_id'=>$this->id, 'type'=>$type));

      // subscribe new designer to new contests if not already
      // subscribed
      if ($type == 2)
      {
        $filter = $ci->load->model_temp('UserFilter', true);
        $filter->read(array('user_id' => $this->id));
        if (!$filter->exists())
        {
          // Put the default values for a filter into it
          $filter->defaultFilter('ALL');
          $filter->subcategory_list_contest = '{"3":3}';

          $filter->user_id = $this->id;
          $filter->name = 'My Personalized Filter';
          // Set status to open
          $filter->global_status_mask = userfilter::getStatusGroup('OPEN');
          $filter->save();

          $objectClass = $filter->getClass();
          $messageType = 50004; // This is for a new open system project

          // Subscribe to the filter we just created
          $subscription = $ci->load->model_temp('Subscription', true);
          $subscription->add($this->id, $objectClass, $messageType, $filter->id);

          // if user subscribe anything relates to new job/contest
          // 26 needs to be there
          $this->subscribe(26);
        }

      }

    }

  }

  /**
   * returns the number of design contests which a user has won
   *
   * @return integer
   */
  public function numberOfTourneysWon()
  {
    $ci = &get_instance();

    $index = '_number_of_tourneys_won_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $ci->db->select('count(distinct dt_projects.id) as nom')->from('dt_projects_winners')->join('dt_entries', 'dt_entries.id=dt_projects_winners.entry_id')->join('dt_projects', 'dt_projects.id=dt_projects_winners.project_id')->where( array('dt_entries.designer_id'=>$this->id, 'dt_projects.deleted'=>0))->get()->row()->nom;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /** Returns the connection tokens for the user ( facebook or twitter tokens ).
    * @param string $type
    * @return $tokens string
    */

  function token($type)
  {
    $ci = &get_instance();

    $index = '_tokens_'.$this->id.'_'.$type;
    if( !isset($this->_custom_vars[$index]) )
    {
      $type = self::$_TOKEN_TYPES[$type];
      $ret = $ci->db->select('*')
        ->where( 'user_id', $this->id )
        ->where( 'type', $type )
        ->where( 'deleted', 0 )
        ->get('users_tokens')
        ->result();
      if( count($ret) > 0 )
        $this->_custom_vars[$index] = $ret[0]->token;
      else
        $this->_custom_vars[$index] = '';
    }
    return $this->_custom_vars[$index];
  }

  /** Returns true if the user is connected to facebook or twitter
    * @param string $type : if the type is one, check to see if they're
    * at least connected to one network
    * @return boolean
    */
  function isConnected($type = 'one')
  {
    $ci = &get_instance();
    $ret = false;
    if( $type == 'twitter' || $type == 'one' )
    {
      $ci->load->library( 'twitter' );
      $tw_oauth = $this->token('twitter_oauth');
      $tw_secret = $this->token('twitter_secret');

      if( empty($tw_oauth) || empty($tw_secret) || !$ci->twitter->isConnected($tw_oauth, $tw_secret) )
      {
        $this->removeToken('twitter_oauth');
        $this->removeToken('twitter_secret');
        $ret = false;
      }
      else
        return true;
    }
    if( $type == 'facebook' || $type == 'one' )
    {
      $token = $this->token('facebook');
      if( empty($token) || !$ci->facebook->hasPermissions($token) )
      {
        $this->removeToken('facebook');
        $token = config_item('facebook');
        $ret = false;
      }
      else
      {
        $ci->facebook->logged_in();
        return true;
      }
    }
    if( $type == 'linkedin' || $type == 'one' )
    {
      $li_oauth = $this->token('linkedin_oauth');
      $li_secret = $this->token('linkedin_secret');
      $config['oauth_token'] = $li_oauth;
      $config['oauth_token_secret'] = $li_secret;
      $ci->load->library( 'linkedin' );
      $ci->linkedin->initialize( $config );
      if( empty($li_oauth) || empty($li_secret) || !$ci->linkedin->getProfile( null, 'first-name,last-name,picture-url' ) )
      {
        $this->removeToken('linkedin_oauth');
        $this->removeToken('linkedin_secret');
        $ret = false;
      }
      else
        return true;
    }
    return $ret;
  }

  /**
   * Returns an array of jobs and contests belonging to a user for use in the feedback section.
   */
  public function activities($limit_count = null, $limit_offset = null, $order_by = null, $conditions = null)
  {
    $ci = &get_instance();

    if( !$this->exists() ) return false;
    $index = '_activities_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( $limit_count )
        $ci->db->limit($limit_count, is_null($limit_offset)?'':$limit_offset);

      if($order_by == "asc")
        $ci->db->order_by('date', 'asc');
      elseif($order_by == "desc")
        $ci->db->order_by('date', 'desc');

      $ci->db->from('user_activity');
      $ci->db->select('user_activity.*, projects.project_id AS spid');
      $ci->db->join('projects', 'projects.project_job_id = user_activity.project_id AND projects.project_type = user_activity.project_type');
      if( !empty($conditions) )
      {
        if( isset($conditions['project_subcategory_id']) )
        {
          $inString = is_array($conditions['project_subcategory_id']) ? implode($conditions['project_subcategory_id'], ',') : $conditions['project_subcategory_id'];
          $ci->db->where('projects.project_subcategory_id in ('.$inString.')');
        }

        if( isset($conditions['type']) )
        {
          $inString = is_array($conditions['type']) ? implode($conditions['type'], ',') : $conditions['type'];
          $ci->db->where('user_activity.project_type in ('.$inString.')');
        }
        if( isset($conditions['status']) )
          $ci->db->where('user_activity.status = '.$conditions['status']);
      }
      $ci->db->where('user_activity.user_id = '.$this->id . ' and user_activity.deleted = 0 and user_activity.date is not null')->order_by('user_activity.date', 'desc');
      $this->_custom_vars[$index] = $ci->db->get()->result();
    }
    return $this->_custom_vars[$index];
  }

  public function numberOfActivities($conditions = null)
  {
    $ci = &get_instance();

    if( !$this->exists() ) return 0;

    $ci->db->from('user_activity');
    $ci->db->select('COUNT(*) cnt');

    if( !empty($conditions) )
    {
      if( isset($conditions['project_subcategory_id']) )
      {
        $ci->db->join('projects', 'projects.project_job_id = user_activity.project_id');
        $inString = is_array($conditions['project_subcategory_id']) ? implode($conditions['project_subcategory_id'], ',') : $conditions['project_subcategory_id'];
        $ci->db->where('projects.project_subcategory_id in ('.$inString.')');
      }

      if( isset($conditions['type']) )
      {
        $inString = is_array($conditions['type']) ? implode($conditions['type'], ',') : $conditions['type'];
        $ci->db->where('user_activity.project_type in ('.$inString.')');
      }
      if( isset($conditions['status']) )
        $ci->db->where('user_activity.status = '.$conditions['status']);
    }
    $ci->db->where('user_activity.user_id = '.$this->id . ' and user_activity.deleted = 0 and user_activity.date is not null')->order_by('user_activity.date', 'desc');
    return $ci->db->get()->row()->cnt;
  }

  /**
   * returns a prmo code object. if the user qualifies for a promocode object,
   * then it reads the promocode and returns it. Otherwise, it returns an empty promo code.
   *
   * @return promocode: promocode
   */
  public function promoCode()
  {
    $index = '_promo_code_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('promocode', $name, true);
      // explode the email and get the domain out of it
      $domain = explode('@', $this->email_address);
      if( count( $domain ) > 1 ) {
        $domain = $domain[1];
        $ci->$name->readByDomain($domain);

        //if the promocode is expired, clear it.
        if( $ci->$name->expired() )
          $ci->$name->clear();
      }

      $this->_custom_vars[$index] = $ci->$name;
    }
    return $this->_custom_vars[$index];
  }

  public function numberOfJobsStarted($conditions = array())
  {
    $ci = &get_instance();

    if( !$this->exists() ) return 0;

    if( isset($conditions['status']) )
        $ci->db->where('status in ('.$conditions['status'].')');

    if( isset($conditions['not_status']) )
        $ci->db->where('status not in ('.$conditions['not_status'].')');

    $ci->db->where('owner_id = '.$this->id);
    return $ci->db->select('COUNT(*) cnt')->get('fr_jobs')->row()->cnt;
  }

  /**
   * Counts the number of jobs owned by this user with optional job status in parameter
   *
   * @param mixed $status
   * @access public
   * @return integer
   */
  public function numberOfJobs($status = 'all', $includePrivate = false)
  {
    if( !$this->exists() ) return 0;

    $ci = &get_instance();
    $job = $ci->load->model_temp('job', true);

    $filter = array(
      'owner_id'  => $this->id,
      'status'    => $status,
      'deleted'   => 0
    );
    if ( !$includePrivate ) $filter['private'] = 0;


    $r = $job->count($filter);
    return $r;
  }

  /**
   * newsletterSubscription
   *
   * subscribes or unsubscribes HTW Newsletter for the current user
   *
   * @param {boolean} $subscription : true  subscribe the user, false - unsubscribe the user
   */
  public function newsletterSubscription($subscription)
  {
    $ci = &get_instance();
    $ci->load->library('MCAPI');
    $listID = self::$_MAILING_LIST_ID['htw'];
    $subscribed = $ci->mcapi->listsForEmail( $this->email_address );

    if( $subscription === true )
    {
      //adds the newsletter notification (55) if the user wants them
      $this->subscribe('24');
      if( empty( $subscribed ) )
      {
        //set up notification and subscribe the user to our $listID list (from mailchimp account)
        $ci->mcapi->listSubscribe( $listID, $this->email_address, array ('SOURCELOC'=>'HTW', 'HTWUSER'=>'1'), 'html', false );
      }
      else
      {
        //update the current email address to have the "HTWUSER" field filled
        $ci->mcapi->listUpdateMember( $listID, $this->email_address, array ('HTWUSER' => '1') );
      }
    }
    else
    {
      $this->unsubscribe('24');
      if( !empty( $subscribed ) )
        $ci->mcapi->listUnsubscribe( $listID, $this->email_address );
    }
  }

  /**
   * returns whether or not the email provided to the function is in use
   *
   * @return {boolean}
   */
  public function checkEmailExists($email)
  {
    $ci = &get_instance();

    return $ci->db->get_where('users', array('email_address'=>$email))->num_rows() > 0;
  }

  /**
   * returns whether or not the user name provided to the function is in use
   *
   * If $checkSelf is true, may return 1 if user_name has been used by
   * this user_id in the past.
   *
   * @return boolean|1
   */
  public function checkUsernameExists($username, $checkSelf = false)
  {
    $ci = &get_instance();

    $row = $ci->db->get_where('users_aliases', array('user_name' => $username))->row();
    if (empty($row))
    {
      return false;
    }
    elseif ($checkSelf)
    {
      return ($row->user_id == $this->id) ? 1 : false;
    }
    else
    {
      return true;
    }

  }

  /**
   * count the number of aliases for this user
   *
   * Valid users will return at least 1 because the currently active
   * username counts as one alias
   *
   * @return integer
   */
  public function countAliases()
  {
    if (!$this->exists())
    {
      return 0;
    }

    $ci = &get_instance();
    return (int)$ci->db->select('COUNT(*) cnt')->get_where('users_aliases', array('user_id' => $this->id))->row()->cnt;
  }

  /**
   * get the current alias for $username
   *
   * If the current alias for the user is the same as $username, return
   * true, else load the user for the current alias username and return
   * the user object.  Return false if $username does not exist.
   *
   * @param string
   * @return object|boolean
   */
  public function readCurrentAlias($username)
  {
    $ci = &get_instance();

    $row = $ci->db->get_where('users_aliases', array('user_name' => $username))->row();
    if (empty($row))
    {
      return false;
    }
    elseif ($row->current)
    {
      $this->readFromUsernameOrEmail($username);
      return true;
    }
    elseif ($this->read($row->user_id))
    {
      return $this;
    }

    return false;
  }

  /**
   * createNew
   *
   * creates a new user. The user created this way is a client by default
   *
   * @param string $emailAddr
   * @param object $input : an optional set of user attributes to populate the new record
   * @param boolean newsletter Does this user want to be subscribed to our newsletter or not?
   *
   * @return boolean
   */
  function createNew($emailAddr, $input = false, $newsletter = false)
  {
    $ci = &get_instance();

    // Check if the email address or user name already exists
    if ((!$this->checkEmailExists($emailAddr)) && (!$this->checkUsernameExists($this->user_name)))
    {
      // Creating a new user, use input data
      if( $input !== false ) $this->populate($input);
      $this->email_address = $emailAddr;
      $this->id = null;

      // Remember registration and last activity dates
      $this->registration_date = dbtime();
      $this->last_active = dbtime();

      // Newsletter subscription
      if( $newsletter === true ) $this->newsletterSubscription(true);

      // Default user's avatar to gravtar.com
      $this->avatar_type = self::$_AVATAR_TYPES['Gravatar.com'];

      // Generate a username if one wasn't specified in the input
      $nameGenerated = false;
      if( !isset($this->user_name) )
      {
        $name = $this->input->post('cardOwner');
        if(empty($this->first_name) && empty($this->last_name) && !empty($name))
        {
          $this->first_name = implode(' ', explode(' ', $name, -1));
          $name = explode(' ', $name);
          $this->last_name = array_pop($name);
        }

        $this->user_name = $this->generateUsername();
        $nameGenerated = true;
      }

      // Generate a random password if no password was specified in the input
      if( !isset($this->password) )
      {
        $password = (ENVIRONMENT == 'production') ? randomString(5) : '1234';
        $this->reset_password = 1;
      }
      else
        $password = $this->password;

      $this->password = md5( $password );

      if( !empty($this->fb_id) and is_numeric($this->fb_id) )
        $this->confirmed = 1;

      // Save the user
      if( $this->save() )
      {
        // add to users_aliases
        $ci->db->insert('users_aliases', array('user_id' => $this->id, 'user_name' => $this->user_name, 'current' => 1));

        $ci->session->set_userdata('auth_user_id', $this->id);
        $ci->auth_user = $this;

        // The user is a designer by default
        if( $this->input->post('user_type_id', true) == 1 || $this->session->userdata('user_type_id') == 1)
        {
          $this->setType(1);
          if( empty($this->fb_id) )
            $this->session->unset_userdata('user_type_id');
        }
        else
          $this->setType(2);

        // Default notification settings
        $this->defaultSettings();

        // Default profile sections
        $this->defaultProfileOrder();

        // Log that the user is created, so we can use for lead nurturing campaigns
        $ci->load->model(array('Subscription','SystemLog'));
        $ci->Subscription->add($this->id, 'HTW_User', SystemLog::getMessageOffset('HTW_User', self::$_LOG_TYPES['new_user']), $this->id, 1, true, dbtime( strtotime('+1 minute')));
        $this->logClassMessage(self::$_LOG_TYPES['new_user']);

        $ci->load->helper('user_helper');
        register_user_to_campaign($this);
        $this->updateProfileCompleteness();

        // If there is a job or a contest floating in the session, assign it to the new user
        $ci->load->helper('session');
        assignFloatingProjects();
        assignFloatingLoves();
        assignFloatingViews();

        // If this user is in a contest contest, give them one ballot.  If they don't come in through a referral link, the inviter
        // and invitee id is their ID.
        if ($ci->input->post('contest-ballot'))
        {
          $ci->db->query('INSERT IGNORE INTO users_cc_referrals (inviter_id, invitee_id, created) VALUES('.$this->id.', '.$this->id.', NOW())');
        }

        // If this user was referred, connect them
        $inviter = (int)$ci->input->cookie('referral');
        if($inviter)
        {
          if($ci->db->where('id', $inviter)->get('users')->num_rows() > 0)
          {
            $ci->db->query('INSERT IGNORE INTO users_referral_connections (inviter_id, invitee_id, created) VALUES('.$inviter.', '.$this->id.', NOW())');

            $ci->load->model('UserConnection', 'userconnection', true);
            $this->userconnection->primary_user_id = $inviter;
            $this->userconnection->secondary_user_id = $this->id;
            $this->userconnection->medium = UserConnection::$_MEDIA['referred'];
            $this->userconnection->setCreated();
            $this->userconnection->save();
          }
          $ci->load->helper('cookie');
          delete_cookie('referral');
        }

        // If this user was referred via the contest contest, connect them
        $contest_inviter = (int)$ci->input->cookie('contest-referral');
        if($contest_inviter)
        {
          if($ci->db->where('id', $contest_inviter)->get('users')->num_rows() > 0)
          {
            $ci->db->query('INSERT IGNORE INTO users_cc_referrals (inviter_id, invitee_id, created) VALUES('.$contest_inviter.', '.$this->id.', NOW())');

            $userConnection = $ci->load->model_temp('UserConnection', true);
            $userConnection->primary_user_id = $contest_inviter;
            $userConnection->secondary_user_id = $this->id;
            $userConnection->medium = UserConnection::$_MEDIA['referred'];
            $userConnection->setCreated();
            $userConnection->save();
          }
          $ci->load->helper('cookie');
          delete_cookie('contest-referral');
        }

        return $this;
      }
    }

    $this->clear();
    return $this;
  }

  /**
   * returns the array of objects to populate the dropdown field for 'heard about us' options
   *
   * @return array of objects
   */

  public static function heardAboutSources()
  {
    $ci = &get_instance();
    return $ci->db->select('id, name')->where('show >=', 1)->order_by('show asc, name asc')->get('heard_about_us_sources')->result();
  }

  /**
   * returns whether or not the user has told us before where they heard about HireTheWorld
   *
   * @return bool
   */

  public function hasHeardSource()
  {
    $ci = &get_instance();

    return $ci->db->where('user_id', $this->id)->get('users_heard_about_us')->num_rows() > 0;
  }

  /**
   * returns whether or not we should show this user the How Did You Hear About Us message on the dashboard
   *
   * @return bool
   */

  public function showHeardMessage()
  {
    return (($this->isClient() || $this->isProvider()) && !$this->hasHeardSource() && $this->mustSee('heard_about_us') && strtotime($this->registration_date) >= strtotime('now - 14 days'));
  }

  /**
   * saves the user's chosen source of where they heard about HireTheWorld if there isn't an existing record --
   *
   *
   * @param int $source_id: the id of the drop down selection
   * @param string $description: the additional text the user entered
   */

  public function saveHeardSource($source_id,  $description)
  {
    $ci = &get_instance();

    // Make sure we have max one row per user
    if ( $ci->db->where('user_id', $this->id)->get('users_heard_about_us')->num_rows() == 0 )
      $ci->db->insert('users_heard_about_us', array('user_id'=>$this->id, 'heard_id'=>$source_id, 'description'=>$description ) );
  }

  /**
   * returns whether or not we should show this user the Email Verification message on the dashboard
   *
   * @param int $source_id: the id of the drop down selection
   */
  public function showEmailVerify()
  {
    return ( !$this->hasCompleted('email') && time() > strtotime('+24 hours', strtotime($this->registration_date)) );
  }

  /**
   * gets all the user filters for the currently logged in user
   *
   * @return array of stdClass objects with user_filter member vars
   */
  public function filters()
  {
    $ci = &get_instance();

    return $ci->db->get_where('users_filters', array('user_id'=>$this->id))->result();
  }

  /**
  * Returns 'true' if the user has subscribed to the User Filter.
  *
  *
  * @param string $section
  *
  * @return boolean
  */

  public function hasSubscribed( $userFilter, $messageType )
  {
    $index = '_user_has_subscribed_'.$userFilter->id.'_'.$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $ci = &get_instance();
      $subscription = $ci->load->model_temp('subscription', true);
      $systemLog = $ci->load->model_temp('systemlog', true);
      $conditions['user_id'] = $this->id;
      $conditions['object_key'] = $userFilter->id;
      $conditions['object_type'] = SystemLog::getObjectType( $userFilter->getClass() );

      $subscription->read( $conditions );
      $this->_custom_vars[$index] = $subscription->exists();
    }
    return $this->_custom_vars[$index];
  }

  /**
  * Returns 'true' if this user is able to see the auth_user's $section of profile page
  *
  *
  * @param string $section, object $user
  *
  * @return boolean
  */
  public function sectionVisible($section)
  {

    $privacy = $this->privacyLevel($section, $this->id);
    // if privacy level is undefined, return false
    if( $privacy <= self::$_PRIVACY_LEVELS['only_me'] ) return false;
    // everyone should be able to see public profile
    if( $privacy == self::$_PRIVACY_LEVELS['everyone'] ) return true;

    if( !$this->auth_user->loggedIn() )
      return false;

    // auth_user logged in

    // owner should always be able to see their profile
    if( $this->auth_user->id == $this->id ) return true;

    if( $privacy == self::$_PRIVACY_LEVELS['hiretheworld_members'] )
      return true;
    // people this user has worked with
    elseif ( $privacy == self::$_PRIVACY_LEVELS['people_I_work_with'] )
      return $this->hasRelationship('provider') || $this->hasRelationship('client');
    return false;
  }

  /**
  * Returns $user's privacy level on $section
  *
  *
  * @param string $section, $user the user that profile belongs to
  *
  * @return int, 0 means undefined
  */
  public function privacyLevel($section, $user)
  {
    $ci = &get_instance();

    $user_id = self::checkId($user);
    if(!$user_id) return 0;

    $index = '_user_privacy_level_'.$section.'_'.$user_id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $section = strtolower($section);
      if( array_key_exists($section, self::$_PROFILE_SECTIONS) )
        $section_id = self::$_PROFILE_SECTIONS[$section];
      else
        return 0; // undefined section

      $this->_custom_vars[$index] = $ci->db->where(array('user_id'=>$user_id, 'profile_section_id'=>$section_id))->get('users_profile_sections')->row()->privacy_level_id;
    }
    return $this->_custom_vars[$index];

  }

  /**
  * change the user's privacy level on $section of profile page
  *
  * @param string $section, $level, the level to change to
  *
  * @return: false if the user doesn't exitst, true if update successfully
  */
  public function changePrivacyLevel($section, $level)
  {
    $ci = &get_instance();

    if(!$this->exists()) return false;

    if(!is_numeric($level)) return false;
    $section = strtolower($section);
    if( array_key_exists($section, self::$_PROFILE_SECTIONS) )
      $section_id = self::$_PROFILE_SECTIONS[$section];
    else
      return false; // undefined section

    if( !in_array($level, self::$_PRIVACY_LEVELS) )
      return false;

    $ci->db->where(array('user_id' => $this->id, 'profile_section_id' => $section_id));
    $ci->db->update('users_profile_sections', array('privacy_level_id' => $level));
    return true;
  }

  public function getProfileSectionOrder()
  {
    $ci = &get_instance();

    $index = '_get_profile_section_order_'.$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $this->_custom_vars[$index] = array();
      if($this->exists())
        $this->_custom_vars[$index] = $ci->db->select('sort_order, profile_section_id')->from('users_profile_sections')->where('user_id = ' .$this->id)->order_by('sort_order')->get()->result_array();
    }
    return $this->_custom_vars[$index];

  }

  public function overviewEmpty()
  {
     $skills = $this->skills(null, 'desc');
     $employment = $this->employments();
     $education = $this->education();
     if(empty($employment) and empty($education) and empty($skills) and (strlen($this->_html->about) <= 0))
        return true;
     return false;
  }

  public function changeProfileSectionOrder($origin, $next)
  {
    $ci = &get_instance();

    if(!$this->exists()) return false;

    // we can only move a section one step a time
    if(abs($origin-$next) != 1) return false;

    $section_id = $ci->db->where(array('user_id'=>$this->id, 'sort_order'=>$next))->get('users_profile_sections')->row()->profile_section_id;

    // update current section
    $ci->db->update('users_profile_sections', array('sort_order'=>$next), array('user_id'=>$this->id, 'sort_order'=>$origin));

    // update the section swapped with
    $ci->db->update('users_profile_sections', array('sort_order'=>$origin), array('user_id'=>$this->id, 'sort_order'=>$next, 'profile_section_id'=>$section_id));

    return true;
  }

  /**
  * GenerateUsername
  * This function generates a username
  * based on other information of this
  * user object
  *
  */
  public function generateUsername()
  {
    // Try to use company name
    if( $this->company_name ) $baseUsername[] = substr( $this->company_name, 0, 20 );
    // Combinations of firstname + last_name
    if( $this->first_name and $this->last_name )
    {
      $baseUsername[] = substr( substr( $this->first_name, 0, 1 ).$this->last_name, 0, 20 );
      $baseUsername[] = substr( $this->first_name.substr($this->last_name, 0, 1), 0, 20 );
      $baseUsername[] = substr( $this->first_name.$this->last_name, 0, 20 );
      $baseUsername[] = substr( $this->first_name.'.'.$this->last_name, 0, 20 );
    }
    // Try last name if there is no company name
    if( $this->last_name ) $baseUsername[] = substr( $this->last_name, 0, 20 );
    // Try first name if there is no last name
    if( $this->first_name ) $baseUsername[] = substr( $this->first_name, 0, 20 );
    // Try email
    if( $this->email_address ) $baseUsername[] = substr($this->email_address, 0, min(strpos($this->email_address, '@'), 20));

    // disallow characters
    $baseUsername = preg_replace('/[^\w._-]/', '', $baseUsername);

    // Use a word 'user' otherwise
    if(count( $baseUsername ) == 0)
      $baseUsername[] = 'htw-user';

    // Add a number to the user name. Keep trying different numbers until the name becomes unique
    $x = 0;
    while(true)
    {
      for( $i = 0 ; $i < count( $baseUsername ); $i++ )
      {
        $username = $baseUsername[$i].($x == 0 ? '' : $x);
        $username = preg_split('/\s+/', $username, -1, PREG_SPLIT_NO_EMPTY);
        $username = array_slice($username, 0, 2);
        $username = implode('-', $username);

        if( !$this->checkUsernameExists($username) )
          return strtolower( $username );
      }
      $x++;
    }
  }

  /**
  * securityQuestion
  * Returns this user's active security question
  * and answer
  *
  */
  public function securityQuestion()
  {
    $index = '_security_question_'.$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $ci = &get_instance();
      $sq = $ci->load->model_temp('securityquestion');
      $sq->read( array('user_id'=>$this->id, 'deleted'=>0) );
      $this->_custom_vars[$index] = $sq;
    }
    return $this->_custom_vars[$index];
  }

  /**
  * needsPassword
  * Returns true if the user has not
  * set a password for their account
  */
  public function needsPassword()
  {
    return $this->exists() && !empty( $this->fb_id ) && $this->reset_password == 1;
  }

  /**
  * question()
  * Returns a question, either a default question
  * or a user set question, based on wether they
  * need a security question or not
  */
  public function question()
  {
    if( $this->needsPassword() && $this->securityQuestion()->exists() )
      return $this->securityQuestion()->question;
    else
      return 'What is your HiretheWorld password?';
  }

  /*
  * getNiches
  * returns an array of all the niches for a user
  *
  * @return array of niche ids
  */
  public function getNiches()
  {
    $ci = &get_instance();

    $niches = $ci->db->select('mkt_metadata_niche_id')->where(array('mkt_metadata_source_id' => $this->id, 'mkt_metadata_type_id' => 3))->get('mkt_metadata_all_niches')->result();
    if(empty($niches))
      return array('0');
    $niche_array = array();
    foreach ($niches as $row) {
      $niche_array[] = $row->mkt_metadata_niche_id;
    }
    return $niche_array;
  }

  /**
  * Return log entries according to the options
  * refer to basemodel for better documentation
  */
  public function logMessageList($messageType, $lastProcessed = null, $options = null)
  {
    // If we don't have a populated object, we will exit
    // This is to make sure that we are only getting
    // log entries that belong to this user
    if( !$this->exists() )
      return array();
    $ci = &get_instance();
    $obj = $ci->load->model_temp('systemlog');
    $table = $obj->_table;

    $objType = SystemLog::getObjectType($this->getClass());

    $conditions['successor'] = null;
    $conditions['object_type'] = $objType;
    $conditions['message_type'] = $messageType;
    $conditions['object_key'] = $this->id;
    if (!is_null($lastProcessed))
    {
      $conditions['modified >='] = $lastProcessed;
    }

    return $ci->db->where($conditions)->get($table)->result();
  }

   /**
   * Uploads the users to zoho as a contact and assigns the zoho id.  If the record exists in zoho, the id will be assigned as well.
   *
   * @param  array additional data you want to send, the key of the array will be the field name in zoho and the value will be the value of the field
   * @return boolean true if successful, false if not
   */
   public function createZohoContact($additional_data = null)
   {
      if(empty($this->zoho_id))
      {
        $address = $this->address();

        $options = $additional_data;
        $options["Contact Owner"] = 'andrew.king@hiretheworld.com';

        if(!empty($this->last_name))
          $options["Last Name"] = $this->last_name;
        else //zoho forces you to have last name as a required field
          $options["Last Name"] = '*';

        if(!empty($this->first_name))
          $options["First Name"] = $this->first_name;
        if(!empty($this->user_name))
          $options["Username"] = $this->user_name;
        if(!empty($this->email_address))
          $options["Email"] = $this->email_address;
        if(!empty($this->company_name))
          $options["Account Name"] = $this->company_name;
        if(!empty($address->phone_number))
          $options["Phone"] = $address->phone_number;
        if(!empty($address->country()->name))
          $options["Mailing Country"] = $address->country()->name;
        if(!empty($address->state))
          $options["Mailing State"] = $address->state;
        if(!empty($address->street))
          $options["Mailing Street"] = $address->street;
        if(!empty($address->zip_code))
          $options["Mailing Zip Code"] = $address->zip_code;
        if(!empty($address->city))
          $options["Mailing City"] = $address->city;
        if(!empty($this->timezone))
          $options["Time Zone"] = $this->timezone;
        if(!empty($this->last_active))
          $options["Last Activity"] = $this->last_active;

        $ci = &get_instance();
        $ci->load->library('zoho');
        $zoho_id = $ci->zoho->insert_contact($options);
        if(!empty($zoho_id))
        {
          $this->zoho_id = $zoho_id;
          return $this->save();
        }
      }
      return false;
   }

  /**
   * Returns the time of the last contest entry for this user from the bp_entered table
   *
   * @return string The time of the last entry from this user
   */
  public function lastContestEntry()
  {
    $ci = &get_instance();

    if($this->private)
      return 'Private';
    if($this->banned)
      return 'Banned';

    $ci->db->select('date')->where('user_id', $this->id)->limit(1);
    $query = $ci->db->get('bp_entered');
    $result = $query->row();

    if(!empty($result) && !empty($result->date))
      return $result->date;

    return 'Never';
  }

  /**
   * Returns the last time the user did freelance work calculated as the maximum of:
   *    Last Virtual Office Update
   *    Last Started Project
   *    Last Finished Project
   *  From the bp_worked table
   *
   * @return string The time of the last freelance work from this user
   */
  public function lastFreelanceWork()
  {
    $ci = &get_instance();

    if($this->private)
      return 'Private';

    if($this->banned)
      return 'Banned';

    $ci->db->select('date')->where('user_id', $this->id)->limit(1);
    $query = $ci->db->get('bp_worked');
    $result = $query->row();
    if(!empty($result) && !empty($result->date))
      return $result->date;

    return 'Never';
  }

  /**
   * Gets the time of the last contest entry from the user and the last time they did freelancer work.
   *
   * @return string Returns the most recent of the two times
   */
  public function lastWorked()
  {
    if($this->private)
      return 'Private';

    if($this->banned)
      return 'Banned';

    $contestTime = $this->lastContestEntry();
    $freelanceTime = $this->lastFreelanceWork();
    if($contestTime == 'Never')
      return $freelanceTime;
    elseif($freelanceTime == 'Never')
      return $contestTime;
    if($contestTime >= $freelanceTime)
      return $contestTime;
    else
      return $freelanceTime;
  }

  /**
  * Determines permissions for landing page editor, either admin, or having a confirmed htw email and the exclude from analytics flag
  *
  **/
  public function isEditor()
  {
    if($this->isAdministrator())
      return true;

    if(preg_match('/@hiretheworld.com$/i', $this->email_address) && $this->confirmed && $this->exclude_from_analytics)
      return true;
  }

  /********************************************************************
   * REFERRALS FUNCTIONS
   ********************************************************************/

  /**
  * countEmailInvites
  * returns the number of emails sent by this user
  *
  * @return int number of emails sent
  **/
  public function countEmailInvites()
  {
    $ci = &get_instance();

    if( !$this->exists() ) return 0;

    $index = '_email_invite_count'.$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $this->_custom_vars[$index] = $ci->db->select('count(*) as cnt')->where('user_id', $this->id)->get('users_email_referrals')->row()->cnt;
    }

    return $this->_custom_vars[$index];
  }

  /**
  * countReferrals
  * returns the number of users referred by this user
  *
  * @return int number of users referred
  **/
  public function countReferrals()
  {
    $ci = &get_instance();

    if( !$this->exists() ) return 0;

    $index = '_referral_count'.$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $this->_custom_vars[$index] = $ci->db->select('count(*) as cnt')->where('inviter_id', $this->id)->get('users_referral_connections')->row()->cnt;
    }

    return $this->_custom_vars[$index];
  }

  /**
  * getReferralLink
  * returns link used by this user to refer people
  *
  * @return string the referral link
  **/
  public function getReferralLink()
  {
    return site_url('referrals/'.$this->id.'/'.$this->user_name);
  }

  /**
  * getReferralTotals
  * returns totals earned by this user through the referral system
  *
  * @return array the totals by category contest/employer/freelancer/total
  **/
  public function getReferralTotals()
  {
    $ci = &get_instance();
    $ci->load->model('invoice', 'invoice', true);
    $invoices = $ci->db->where('secondary_user_id', $this->id)
                         ->where('(invoices.action & ' . (invoice::$_ACTION['enumeration_mask'] | invoice::$_ACTION['referral_payment'] | invoice::$_ACTION['flag_fail'] ) .')=', invoice::$_ACTION['subsystem_referral'] | invoice::$_ACTION['referral_payment'])
                         ->get('invoices')->result();


    $project = $ci->load->model_temp('SystemProject', true);
    $totals['contest'] = 0;
    $totals['employer'] = 0;
    $totals['freelancer'] = 0;
    $totals['total'] = 0;

    foreach ($invoices as $invoice) {
      $project->read($invoice->project_id);
      $totals['total'] += $invoice->amt_total;

      switch ($project->project_type) {
        case 2://contest
          $totals['contest'] += $invoice->amt_total;
          break;

        case 3://job
          if($project->project_owner_id == $invoice->origin_user_id)
            $totals['employer'] += $invoice->amt_total;
          else
            $totals['freelancer'] += $invoice->amt_total;
          break;

        case 101://assignment
          if($project->project_owner_id == $invoice->origin_user_id)
            $totals['employer'] += $invoice->amt_total;
          else
            $totals['freelancer'] += $invoice->amt_total;
          break;

        default:
          break;
      }
    }
    return $totals;
  }

  /********************************************************************
   * 'MY FREELANCERS' FUNCTIONS
   ********************************************************************/

  /*
  * myFreelancers
  * Returns a list of users for the myFreelancers tab, filtered by the specified filter
  */
  public function myFreelancers($filter = 'name', $deleted = false, $limit = 10, $offset=0)
  {
    $ci = &get_instance();

    $ci->db->order_by('active_projects', 'desc');

    if($deleted)
      $ci->db->where('users_my_freelancers.deleted', 1);
    else
      $ci->db->where('users_my_freelancers.deleted', 0);

    switch ($filter) {
      case 'earned':
        $ci->db->order_by('total_earned','desc');
        break;
      case 'projects':
        $ci->db->order_by('projects_completed','desc');
        break;
      case 'contests':
        $ci->db->order_by('contests_won','desc');
        break;
      default:
        $ci->db->order_by('users.user_name');
        break;
    }

    $r = $ci->db->select('users.user_name, users_my_freelancers.freelancer_id,

                              -- Alltime stats
                              SUM(bp.count * bp.aamount) as htw_total_earned,
                              SUM(IF(bp.type = "f", 1, 0)) as htw_projects_completed,
                              SUM(IF(bp.type = "d", 1, 0)) as htw_contests_won,

                              -- Stats as my freelancer
                              SUM(IF(bp.employer_id = users_my_freelancers.employer_id, bp.count * bp.aamount, 0)) as total_earned,
                              SUM(IF(bp.employer_id = users_my_freelancers.employer_id AND bp.type = "f", 1, 0)) as projects_completed,
                              SUM(IF(bp.employer_id = users_my_freelancers.employer_id AND bp.type = "d", 1, 0)) as contests_won,

                              -- If has an active project with me at the moment
                              (SELECT IF(COUNT(*)>0, 1, 0) FROM fr_assignments JOIN fr_jobs ON fr_assignments.job_id = fr_jobs.id WHERE fr_assignments.provider_id = users_my_freelancers.freelancer_id AND fr_jobs.owner_id = users_my_freelancers.employer_id and fr_assignments.end_date IS NULL ) AS active_projects', false)
                    ->join('users', 'users.id = users_my_freelancers.freelancer_id')
                    ->join('bp_payment_activity as bp', 'bp.freelancer_id = users_my_freelancers.freelancer_id' , 'left')
                    ->where('users_my_freelancers.employer_id', $this->id)
                    ->group_by('users_my_freelancers.freelancer_id')
                    ->limit($limit, $offset)
                    ->get('users_my_freelancers')->result();
    return $r;
  }

  /*
  * countMyFreelancers
  * Returns the number of users for the myFreelancers tab, filtered by the specified filter
  */
  public function countMyFreelancers($deleted = false)
  {
    $ci = &get_instance();

    $index = '_count_my_freelancers_'.($deleted ? 'deleted' : '').$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $this->_custom_vars[$index] = $ci->db
        ->select('count(*) as count')
        ->where(array('employer_id' => $this->id, 'users_my_freelancers.deleted' => ($deleted ? 1 : 0)))
        ->get('users_my_freelancers')->row()->count;
    }
    return $this->_custom_vars[$index];
  }

  /**
  * addMyfreelancer
  * Adds a freelancer to users my freelancer list
  *
  * @param {mixed} $user : a freelancer or a user id to add
  */
  public function addMyFreelancer($user)
  {
    $ci = &get_instance();

    if( !$this->exists() ) return false;

    $user_id = self::checkId($user);
    if( !$user_id ) return false;

    $conditions = array('employer_id' => $this->id, 'freelancer_id' => $user_id);
    if( !$ci->db->select('count(*) as cnt')->where($conditions)->get('users_my_freelancers')->row()->cnt )
    {
      $ci->db->insert('users_my_freelancers', $conditions);
    }
    else
    {
      $ci->db->where($conditions)->update('users_my_freelancers', array('deleted' => 0));
    }

    return true;
  }

  /*
  * removeMyfreelancer
  * remove a freelancer to users my freelancer list
  */
  public function removeMyFreelancer($user)
  {
    $ci = &get_instance();

    if( !$this->exists() ) return false;

    $user_id = self::checkId($user);
    if( !$user_id ) return false;

    $conditions = array('employer_id' => $this->id, 'freelancer_id' => $user_id);
    if( $ci->db->select('count(*) as cnt')->where($conditions)->get('users_my_freelancers')->row()->cnt )
    {
      $ci->db->where($conditions)->update('users_my_freelancers', array('deleted' => 1));
    }

    return true;
  }

  /********************************************************************
   * BADGE FUNCTIONS
   ********************************************************************/

  /**
   * Returns the badge object if the user has it. Returns null if user
   * does not have badge.
   *
   * See Badge::getBadgeId for documentation on the $badge_id parameter.
   *
   * @param integer $badge_id
   * @return badge object
   */
  function getBadge($badge_id)
  {
    $ci = &get_instance();
    $ci->load->model_only('Badge');

    return Badge::getBadge($this->id, $badge_id);
  }

  /**
   * sets a badge
   *
   * Return false if the badge already exists.  See Badge::setBadge for
   * documentation on the $badge_id parameter.
   *
   * @param integer|string
   * @return bool
   */
  function setBadge($badge_id)
  {
    if ($this->getBadge($badge_id))
    {
      return false;
    }

    return Badge::setBadge($this->id, $badge_id);
  }

  /**
   * unsets a badge
   *
   * Return false if the badge doesn't exist.  See Badge::unsetBadge for
   * documentation on the $badge_id parameter.
   *
   * @param integer|string
   * @return bool
   */
  function unsetBadge($badge_id)
  {
    if (!$this->getBadge($badge_id))
    {
      return false;
    }

    return Badge::unsetBadge($this->id, $badge_id);
  }

  /**
   * update the verified payment badge
   *
   * Sets or unsets the verified payment badge according to if the user
   * has an active default payment method.
   */
  function updateVerifiedPaymentBadge()
  {
    $ci = &get_instance();
    $paymentMethod = $ci->load->model_temp('paymentmethod', 'paymentMethod', true);

    if ($paymentMethod->readPrimary($this->id) && ($paymentMethod->status == PaymentMethod::$_STATUSES['active']))
    {
      $this->setBadge('verified-payment');
    }
    else
    {
      $this->unsetBadge('verified-payment');
    }

  }

  /********************************************************************
   * SHARING FUNCTIONS
   ********************************************************************/

  /**
  * Returns true if the user
  * has decided to share this particular
  * action
  */
  public function isSharing( $action )
  {
    // If we have an action id, then get the action object
    if( is_numeric($action) )
    {
      $action = self::shareAction( $action );
    }
    $ci = &get_instance();
    $ci->load->model_only('systemlog');
    $messageType = SystemLog::getMessageOffset( 'HTW_User', htw_user::$_LOG_TYPES[$action->log_index] );
    return $this->hasSubscription('HTW_User', $this->id, $messageType );
  }

  /**
  * Returns all the auto share
  * Actions the user has saved in database
  */
  public function autoShares()
  {
    $index = '_shares_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model_only('systemlog');
      $ci->load->model_only('subscription');
      foreach ( self::$_SHARE_ACTIONS as $action )
      {
        $action = (object) $action;
        $message_types[] = SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES[$action->log_index]);
      }
      $this->_custom_vars[$index] = subscription::getSubscriptions( $this->id, $message_types );
    }
    return $this->_custom_vars[$index];
  }

  /**
  * Set the last_published_date
  * on the user_token given the
  * token type
  */
  public function autoShared( $type, $url )
  {
    $ci = &get_instance();

    if( !$this->exists() )
      return false;
    $token = $this->token( $type );
    $ci->db->where( 'user_id', $this->id )->where( 'type', self::$_TOKEN_TYPES[$type] )->where( 'deleted', 0 );
    $ci->db->update( 'users_tokens', array('date_last_published'=>dbtime()) );

    // Save this as a social click
    $ci = &get_instance();
    $sc = $ci->load->model_temp('socialclick', true);
    $ci->load->library('bitly');
    if( $type == 'facebook' )
      $type = 'fb';
    elseif( $type == 'twitter_oauth' )
      $type = 'tw';
    elseif( $type == 'linkedin_oauth' )
      $type = 'li';
    // If the token type is not one of the above
    // just exit;
    else
      return;
    $url = $ci->bitly->expand( array($url) );
    $sc->type = socialclick::getType($type)->id;
    $sc->clicker_id = $this->id;
    $sc->page = socialclick::getPageByUrl( $url )->id;
    $sc->receiver_id = socialclick::getReceiver( $url, $sc->page )->id;
    $sc->source_id = socialclick::getSourceId($url, $sc->page);
    $sc->ref = 'auto-share';
    $sc->link = $url;
    $sc->created = dbtime();
    $sc->save();
  }

  /**
  * Returns an array of information that are
  * required for social networks to share
  * the proper message, given an array of
  * log entries
  */
  public function autoShareData( $log_entries, $message_type )
  {
    $action = self::shareAction( $message_type, 'message_type' );
    $ci = &get_instance();
    $ret = array();
    switch( $action->id )
    {
      // Share submitted entries
      case 1:
        $project_types = array();
        $num_entries = count($log_entries->data);
        $ci->load->model( array('project', 'entry') );
        $ci->load->library('bitly');
        foreach( $log_entries->data as $data )
        {
          $data = json_decode($data->message_text);

          if( !$data->entry_private )
          {
            if( !$ci->project->exists() )
              $ci->project->read( $data->project_id );
            if( !$ci->entry->exists() )
              $ci->entry->read( $data->entry_id );

            if( !in_array($data->project_type, $project_types) )
              $project_types[] = $data->project_type;
          }
          else
            $num_entries--;
        }
        if( $num_entries > 0 )
        {
          $project_types = strtolower( str_ireplace('other', '', implode($project_types, ' and ')) );
          $project_types - str_ireplace( 'contest', '', $project_types );
          if( $num_entries == 1 )
          {
            $entries = 'entry';
            $contests = 'a design contest';
          }
          else
          {
            $entries = 'entries';
            $contests = 'design contests';
          }

          $message_fb = 'Checkout the '.$project_types.' design '.$entries.' I submitted to '.$contests.' on HiretheWorld.com';
          $message_tw = 'Checkout the '.$project_types.' design '.$entries.' I submitted to '.$contests.' on @hiretheworld';
          $message_li = 'Checkout the '.$project_types.' design '.$entries.' I submitted to '.$contests.' on HiretheWorld.com';
          $link = $ci->bitly->shorten( share_url($ci->entry) );
          $ret['fb']['link'] = $link;
          $ret['fb']['message'] = $message_fb;
          $ret['fb']['picture'] = $ci->entry->file()->thumb();
          set_OG_data($ci->entry, $ret['fb']);

          $ret['tw']['message'] = $message_tw;
          $ret['tw']['link'] = $link;

          $ret['li']['message'] = $message_li;
          $ret['li']['link'] = $link;
        }
        return $ret;
      break;

      // Share When I get Hired
      case 2:
        $job_types = array();
        $num_jobs = count($log_entries->data);
        $ci->load->model( array('job') );
        $ci->load->library('bitly');
        foreach( $log_entries->data as $data )
        {
          $data = json_decode($data->message_text);
          if( !$data->job_private )
          {
            if( !$ci->job->exists() )
              $ci->job->read( $data->job_id );

            if( !in_array($data->job_type, $job_types) )
              $job_types[] = $data->job_type;
          }
          else
            $num_jobs--;
        }
        if( $num_jobs > 0 )
        {
          $job_types = strtolower( str_ireplace('other', '', implode($job_types, ' and ')) );
          $job_types = str_ireplace( 'project', '', $job_types );
          if( $num_jobs == 1 )
          {
            $jobs = 'project';
            $num_jobs = '';
          }
          else
            $jobs = 'projects';

          $message_fb = 'Checkout the '.$job_types.' '.$jobs.' I got hired for on HiretheWorld.com';
          $message_tw = 'Checkout the '.$job_types.' '.$jobs.' I got hired for on @hiretheworld';
          $message_li = 'Checkout the '.$job_types.' '.$jobs.' I got hired for on HiretheWorld.com';
          $link = $ci->bitly->shorten( share_url($ci->job) );
          $ret['fb']['link'] = $link;
          $ret['fb']['message'] = $message_fb;
          $ret['fb']['picture'] = share_img_url();
          set_OG_data($ci->job, $ret['fb']);

          $ret['tw']['message'] = $message_tw;
          $ret['tw']['link'] = $link;

          $ret['li']['message'] = $message_li;
          $ret['li']['link'] = $link;
        }
        return $ret;
      break;

      // Share When I get paid
      case 3:
        $job_types = array();
        $project_types = array();
        $num_jobs = 0;
        $num_contests = 0;
        $ci->load->model( array('job', 'project', 'entry') );
        $ci->load->library('bitly');
        foreach( $log_entries->data as $data )
        {
          $data = json_decode($data->message_text);
          // This is a project that they got paid for
          if( property_exists($data, 'job_private') )
          {
            if( !$data->job_private )
            {
              if( !$ci->job->exists() )
                $ci->job->read( $data->job_id );

              if( !in_array($data->job_type, $job_types) )
                $job_types[] = $data->job_type;
              $num_jobs++;
            }
          }
          elseif( property_exists($data, 'project_private'))
          {
            if( !$data->project_private )
            {
              if( !$ci->project->exists() )
              {
                $ci->project->read( $data->project_id );
                $ci->entry->read( $data->entry_id );
              }

              if( !in_array($data->project_type, $project_types) )
                $project_types[] = $data->project_type;
              $num_contests++;
            }
          }
        }

        $message_fb = 'Checkout the ';
        $message_tw = 'Checkout the ';
        $message_li = 'Checkout the ';

        if( $num_jobs > 0 )
        {
          $job_types = strtolower( str_ireplace('other', '', implode($job_types, ' and ')) );
          $job_types = str_ireplace( 'project', '', $job_types );
          if( $num_jobs == 1 )
            $jobs = 'project';
          else
            $jobs = 'projects';

          $message_fb .= $job_types.' '.$jobs;
          $message_tw .= $job_types.' '.$jobs;
          $message_li .= $job_types.' '.$jobs;
        }
        if( $num_contests > 0 )
        {
          $project_types = strtolower( str_ireplace('other', '', implode($project_types, ' and ')) );
          $project_types - str_ireplace( 'contest', '', $project_types );
          if( $num_contests == 1 )
            $contests = 'contest';
          else
            $contests = 'contests';

          $message_fb .= ( ($num_jobs > 0) ? ' and the ' : '' ).$project_types.' '.$contests;
          $message_tw .= ( ($num_jobs > 0) ? ' and the ' : '' ).$project_types.' '.$contests;
          $message_li .= ( ($num_jobs > 0) ? ' and the ' : '' ).$project_types.' '.$contests;
        }

        $message_fb .=' I got paid for today on HiretheWorld.com';
        $message_tw .=' I got paid for today on @HireTheWorld';
        $message_li .=' I got paid for today on HiretheWorld.com';

        if( $num_jobs > 0 || $num_contests > 0 )
        {
          if( $ci->project->exists() )
          {
            $link = $ci->bitly->shorten( share_url($ci->project) );
            set_OG_data($ci->project, $ret['fb']);
            $ret['fb']['picture'] = $ci->entry->file()->thumb();
          }
          else
          {
            $link = $ci->bitly->shorten( share_url($ci->job) );
            set_OG_data($ci->job, $ret['fb']);
            $ret['fb']['picture'] = share_img_url();
          }
          $ret['fb']['link'] = $link;
          $ret['fb']['message'] = $message_fb;


          $ret['tw']['message'] = $message_tw;
          $ret['tw']['link'] = $link;

          $ret['li']['message'] = $message_li;
          $ret['li']['link'] = $link;
        }
        return $ret;
      break;
    }
  }

  /**
  * Returns an stdClass object
  * of a share action, given the
  * parameter
  */
  public static function shareAction( $param, $type = null )
  {
    // If a message type parameter
    // is provided, extract the action
    // out of the parameter
    if( $type == 'message_type' )
    {
      $ci = &get_instance();
      $ci->load->model_only('systemlog');
      foreach( self::$_SHARE_ACTIONS as $action )
      {
        $action = (object) $action;
        if( $param == SystemLog::getMessageOffset( 'HTW_User', htw_user::$_LOG_TYPES[$action->log_index] ) )
          return $action;
      }
      return false;
    }
    // If it's numeric, then look up by id
    if( is_numeric($param) )
    {
      foreach( self::$_SHARE_ACTIONS as $action )
      {
        if( $action['id'] == $param )
          return (object) $action;
      }
    }
    // Otherwise, lookup by code
    else
    {
      foreach( self::$_SHARE_ACTIONS as $action )
      {
        if( $action['code'] == $param )
          return (object) $action;
      }
    }
  }

  /********************************************************************
   * SUBSCRIPTION AND NOTIFICATION FUNCTIONS
   ********************************************************************/

  /**
   * subscribe
   *
   * subscribe the user for given notification emails
   *
   * @param {mixed} $notifications : a single code or an array of notification
   *   codes to add to the user's subscription
   */
  public function subscribe($notifications)
  {
    $ci = &get_instance();
    $ci->load->model('notification', 'notification', true);
    if( !is_array($notifications) ) $notifications = array($notifications);

    foreach( $notifications as $key=>$value )
    {
      $ci->db->update('users_settings', array('wants_email'=>'1'), array('user_id'=>$this->id, 'event_id'=>$value));
    }
  } // subscribe

  /**
   * unsubscribe
   *
   * unsubscribe the user from given notification emails
   *
   * @param {mixed} $notifications : a single code or an array of notification
   *   codes to add to the user's subscription
   */
  public function unsubscribe($notifications)
  {
    $ci = &get_instance();
    $ci->load->model('notification', 'notification', true);
    if( !is_array($notifications) ) $notifications = array($notifications);

    foreach( $notifications as $key=>$value )
    {
      $ci->db->update('users_settings', array('wants_email'=>'0'), array('user_id'=>$this->id, 'event_id'=>$value));
    }
  } // unsubscribe

  /**
   * Checks to see if the user is subscribed to a specific
   * subscription type of a specific object
   *
   * @param  string  $objectType
   * @param  int  $objectKey
   * @param  int  $messageType
   *
   * @return boolean
   */
  public function hasSubscription($objectType, $objectKey, $messageType)
  {
    $index = '_user_has_subscribed_' . $objectKey . '_' . $messageType;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $ci = &get_instance();
      $subscription = $ci->load->model_temp('subscription', true);
      $systemLog = $ci->load->model_temp('systemlog', true);
      $conditions['user_id'] = $this->id;
      $conditions['object_key'] = $objectKey;
      $conditions['object_type'] = SystemLog::getObjectType( $objectType );
      $conditions['message_type'] = $messageType;

      $subscription->read( $conditions );
      $this->_custom_vars[$index] = $subscription->exists() ? $subscription : false;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns true if the user wants to receive an emeil on the given notification.
   *
   * @param {string|integer} $preference : a notification code to check for
   *
   * @return {boolean}
   */
  public function prefers($preference)
  {
    $ci = &get_instance();
    $ci->load->model('notification', 'notification', true);
    return $ci->notification->userWantsEmail($this->id, $preference);
  }
  /**
   * Returns an array of days a user wants to get notified about for a specific
   * notification type.
   *
   * @param {integer} $preference : a notification code to check for
   *
   * @return {array}
   */
  public function preferredNotificationDays($preference)
  {
    $notifications = explode('|', $this->notifications);
    $pref_days = array();
    foreach( self::$_DAYS_OF_WEEK as $day )
    {
      if( in_array($preference.'_'.$day, $notifications) )
        $pref_days[] = $day;
    }
    return $pref_days;
  }

  /**
   * Saves the notifications subscription days for the user
   */
  function saveNotifications()
  {
    $ci = &get_instance();

    $ci->db->update('users', array('notifications'=>$this->notifications), array('id'=>$this->id));
  }

  /**
   * Returns the number of new (unread and undeleted) messages the user has received.
   *
   * @return integer
   */
  public function newMessages()
  {
    $ci = &get_instance();

    $query = '
      SELECT count(id) as number
      FROM messages
      WHERE `receiver_id` = ?
      AND sender_id is not null AND sender_id != 0
      AND `read` = ?
      AND `receiver_deleted` = ?';

    $result = $ci->db->query( $query, array($this->id, '0', '0') );
    return $result->row()->number;
  }

  /**
   * Returns the number of new (unread and undeleted) notifications the user has received.
   *
   * @return integer
   */
  public function newNotifications()
  {
    $ci = &get_instance();

    $query = '
      SELECT count(id) as number
      FROM notifications
      WHERE `user_id` = ?
      AND `read` = ?
      AND `deleted` = ?';
    $result = $ci->db->query( $query, array($this->id, '0', '0') );
    return $result->row()->number;
  }

  /**
   * systemMessages : checks for whether user needs to see sticky system messages
   *
   * @access public
   * @return {array} : array of
   */
  public function systemMessages()
  {
    $ci = &get_instance();
    $ci->load->model('SystemMessage');
    $system_msgs = '';

    return $system_msgs;
  }

  /**
   * mustSee : checks whether a user has done any action on a particular message.
   * If $type is set, it checks whether they have done a particular type of action on a
   * particular message.
   *
   * @param string
   * @param string
   * @return bool
   */
  public function mustSee($message, $type = null)
  {
    $ci = &get_instance();

    if( !$this->exists() or $this->isAdministrator() )  { return false; }

    $ci = &get_instance();
    $ci->load->model_only('SystemMessage');

    $message_id = (!is_numeric($message)) ? SystemMessage::$_TYPES[$message]['id'] : $message;

    if (isset($type))
    {
      $action = (!is_numeric($type)) ? SystemMessage::$_ACTIONS[$type] : $type;
      $cnt = $ci->db->select('count(*) cnt')->where(array('message_id' => $message_id, 'user_id' => $this->id, 'action_id' => $action))->get('users_system_messages')->row()->cnt;
      return ($cnt == 0);
    }

    else
    {
      $cnt = $ci->db->select('count(*) cnt')->where(array('message_id' => $message_id, 'user_id' => $this->id, 'action_id > ' => 0))->get('users_system_messages')->row()->cnt;
      return ($cnt == 0);
    }
  }

  /**
   * records action that this user did on the specific system message
   * (i.e. if the user closes the sticky note)
   */
  public function recordSystemMessageAction($message, $action)
  {
    if( $this->exists() )
    {
      if( !is_numeric($action) or !is_numeric($message) )
      {
        $ci = &get_instance();
        $ci->load->model('SystemMessage');
      }

      if( !is_numeric($action) ) $action_id = SystemMessage::$_ACTIONS[$action];
      else $action_id = $action;

      if( !is_numeric($message) ) $message_id = SystemMessage::$_TYPES[$message]['id'];
      else $message_id = $message;

      $record = array(
        'user_id' => $this->id,
        'message_id' => $message_id,
        'action_id' => $action_id,
        'date' => dbtime()
      );
      $ci->db->insert('users_system_messages', $record);
    }
  }

  public function getUserSystemMessage($message, $action = null)
  {
    $ci = &get_instance();

    if( !$this->exists() ) return false;

    if( !is_numeric($message) )
    {
      $ci = &get_instance();
      $ci->load->model('SystemMessage');
      $message_id = SystemMessage::$_TYPES[$message]['id'];
    }
    else
      $message_id = $message;

    if (isset($action))
    {
      if( !is_numeric($action) ) $action_id = SystemMessage::$_ACTIONS[$action];
      else $action_id = $action;
      $ci->db->where('action_id', $action_id);
    }

    return $ci->db->select('*')->where(array('message_id' => $message_id, 'user_id' => $this->id))->limit(1)->order_by('date DESC')->get('users_system_messages')->row();
  }

  /********************************************************************
   * PAYMENT FUNCTIONS
   ********************************************************************/

  /**
   * determines whether user pays taxes (i.e., whether they live in canada)
   *
   * @access public
   * @return boolean
   */
  public function paysTax()
  {
    return strtolower( $this->address()->country()->code ) == 'ca';
  }

  /**
   * Returns all the live user's payment methods in an array.
   *
   * @param {string} $status : If set, only payment methods with $status will be returned
   *
   * @return {array:stdClass}
   */
  public function paymentMethods($status = null)
  {
    if( !$this->exists() )
      return array();
    $ci = &get_instance();
    $pm = $ci->load->model_temp('paymentmethod', true);
    if( !is_numeric( $status ) and !empty($status) )
    {
      $status = paymentMethod::$_STATUSES[$status];
    }
    return $pm->get( array('user_id' => $this->id, 'status' => $status, 'external' => 0, 'deleted'=>0) );
  }

  /**
   * Returns the user's primary payment method if there is one.
   * Otherwise returns an empty 'PaymentMethod' object
   *
   * @return {object:PaymentMethod}
   */
  public function primaryPaymentMethod()
  {
    if( !$this->exists() )
      return false;

    $index = 'primaryPaymentMethod_'.$this->id;
    $ci = &get_instance();
    $ci->load->model('paymentmethod', $index, true);
    if ( $this->exists() )
      $ci->$index->readPrimary( $this->id );
    return $ci->$index;
  }

  /**
   * Returns 'true' if the user has a primary, verified payment method.
   *
   * @return boolean
   */
  public function hasVerifiedPaymentMethod()
  {
    if ( !$this->exists() ) return false;
    $index = '_has_verified_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $method = $this->primaryPaymentMethod();
      $this->_custom_vars[$index] = $method->isVerified() && $method->type()->code != 'PP';
    }
    return $this->_custom_vars[$index];
  }

  /**
   * returns the total unverified charges across all payment methods
   * belonging to $user_id
   *
   * @param integer
   * @return float
   */
  public function getTotalUnverified()
  {
    $ci = &get_instance();
    $ci->load->model_only('PaymentMethod');

    return PaymentMethod::getTotalUnverified($this->id);
  }

  /**
   * gets the total amount that can be charged to a project
   *
   * The total amount that can be charged to a project is the total
   * amount in the project account + the user's default amount - the
   * total unverified amounts on all payment methods.
   *
   * @param integer
   * @return float
   */
  public function getVerifiedBalance($project_id = null)
  {
    if( !$this->exists() )
      return 0;

    $ci = &get_instance();
    $ci->load->model_only('Ledger');

    $balance = 0;
    $balance += (empty($project_id)) ? 0 : Ledger::userBalance($this->id, $project_id);
    $balance += Ledger::userBalance($this->id, null);
    $balance -= $this->getTotalUnverified();

    return $balance;
  }

  /**
   * calls getVerifiedBalance to determine if $amount can be safely
   * charged to the user.
   *
   * If the user has a primary payment method that is not external,
   * always return true for canVerifyBalance.
   *
   * @param float
   * @param integer
   * @return bool
   */
  public function canVerifyBalance($amount, $project_id = null)
  {
    if( !$this->exists() )
      return false;

    $paymentMethod = $this->primaryPaymentMethod();
    if
    (
      $paymentMethod->exists() &&
      (!$paymentMethod->deleted) &&
      (!$paymentMethod->external) &&
      $paymentMethod->is('active') &&
      ($paymentMethod->queued == 0) &&
      (!$paymentMethod->isExpired())
    )
    {
      return true;
    }

    $ci = &get_instance();
    $ci->load->model_only('Ledger');

    return Ledger::le($amount, $this->getVerifiedBalance($project_id));
  }

  /**
   * Returns the user's payment method object with type 'paypal'.
   * The payment method's results cannot have 'disabled' status.
   *
   * @return PaymentMethod Object
   */
  public function paypalPaymentMethod()
  {
    $index = '_payPal_paymentMethod_'.$this->id;
    $ci = &get_instance();
    $ci->load->model('paymentmethod', $index, true);
    if ( $this->exists() )
      $ci->$index->makeExternal( $this->id, 'paypal' );
    return $ci->$index;
  }

  /**
   * Returns the user's payment method object with type 'unknown'.
   * The payment method's results cannot have 'disabled' status.
   *
   * @return PaymentMethod Object
   */
  public function unknownPaymentMethod()
  {
    $index = '_payPal_paymentMethod_'.$this->id;
    $ci = &get_instance();
    $ci->load->model('paymentmethod', $index, true);
    if ( $this->exists() )
      $ci->$index->makeExternal( $this->id );
    return $ci->$index;
  }

  /**
   * add a new payment method and immediately set it to active if
   * beanstream allows the charge
   *
   * Does not split $amount into two charges, and either creates a
   * payment method, or fails.
   *
   * @param array
   * @param float
   * @return object|false|0
   */
  public function addPaymentMethod($params, $amount)
  {
    $amount = Ledger::roundExternal($amount);
    if
    (
      (!$this->exists()) ||
      (!is_array($params)) ||
      (!is_numeric($amount)) ||
      ($amount <= 0)
    )
    {
      return false;
    }

    if(!isset($params['email']))
      $params['email'] = $this->email_address;

    if (isset($params['country_code']) && is_numeric($params['country_code']) && is_numeric($params['area_code']) && is_numeric($params['number']))
    {
      $params['phone'] = $params['country_code'] . '-' . $params['area_code'] . '-' . $params['number'];
    }

    // charge card
    $ci = &get_instance();
    $ci->load->library('beanstream');
    $paymentmethod = $ci->load->model_temp('paymentmethod', true, true);

    $orderNumber = time();

    // charge with amount
    $ci->beanstream->clear();
    $ci->beanstream->populate($params);

    // calculate fingerprint
    $paymentmethod->identifier = $paymentmethod->extractIdentifier($ci->beanstream->cardNumber);
    $paymentmethod->expired = $paymentmethod->calculateExpiredField($ci->beanstream->expMonth, $ci->beanstream->expYear);
    $paymentmethod->fingerprint = $paymentmethod->fingerprint($ci->beanstream->cardNumber, $ci->beanstream->CVDNumber, $ci->beanstream->expMonth . $ci->beanstream->expYear);
    if (!$paymentmethod->isUserUnique($this->id))
    {
      return 0;
    }

    $ci->beanstream->orderNumber = $this->id . 'T' . $orderNumber;
    $ci->beanstream->amount = $amount;

    $result = $ci->beanstream->chargeCard();
    if (array_key_exists('trnApproved', $result) && ($result['trnApproved'] == 1))
    {
      // Since we don't verify payment methods any more, force the
      // payment method status to 'active'.
      $profileOk = $paymentmethod->add($this->id, $params, true);
      if ($profileOk === false)
      {
        // we've already successfully charged the card, so even if the
        // profile isn't created successfully, we still need to create
        // a payment method record to record the charge operation
        $paymentmethod->clear();
        $paymentmethod->addFailed($this->id, $params);
      }

      // save avs address and postal match fields from beanstream
      $avs_addr_match = (array_key_exists('avsAddrMatch', $result) && ($result['avsAddrMatch'] == 1));
      $avs_postal_match = (array_key_exists('avsPostalMatch', $result) && ($result['avsPostalMatch'] == 1));

      $paymentmethod->avs_addr_match = ($avs_addr_match) ? 1 : 0;
      $paymentmethod->avs_postal_match = ($avs_postal_match) ? 1 : 0;
      $paymentmethod->avs_id = (array_key_exists('avsId', $result)) ? $result['avsId'] : null;

      $paymentmethod->save();

      // Update the user's address
      $this->auth_user->saveAddressFromPayment();

      return $paymentmethod;
    }

    // couldn't charge the payment method
    return false;
  }

  /**
   * add a new payment method that does a ratio verification
   *
   * Works like addPaymentMethod, except that the credit card is charged
   * twice before the profile is created.
   *
   * If ratio_amt_1 is properly set, a payment profile is initially
   * created with status 'preRatio'.  If ratio_amt_2 is properly set too
   * then the status is set to 'inProgress'.
   *
   * Ensure that $amount is at least 1.  It really should be at least 2,
   * and ideally at least 10.
   *
   * If the payment method object was created return the object EVEN IF
   * the second charge does NOT succeed.  If the second charge does not
   * succeed, ratio_amt_2 will be empty.
   *
   * If a matching credit card number already exists for the user,
   * return 0.
   *
   * @param array
   * @param float
   * @return object|false|0
   */
  public function addPaymentMethodRatio($params, $amount)
  {
    $amount = Ledger::roundExternal($amount);
    if
    (
      (!$this->exists()) ||
      (!is_array($params)) ||
      (!is_numeric($amount)) ||
      ($amount < 1.00)
    )
    {
      return false;
    }

    if(!isset($params['email']))
      $params['email'] = $this->email_address;

    // create amounts
    // - amount1 must be at least 0.20
    // - ratio should be <= 0.5
    $amount1 = 0;
    while ($amount1 < 0.20)
    {
      $ratio = rand() / getrandmax();
      $ratio = ($ratio <= 0.5) ? $ratio : (1 - $ratio);

      $amount1 = $ratio * $amount;
      $amount1 = Ledger::roundExternal($amount1);
    }

    $amount2 = Ledger::roundExternal($amount - $amount1);

    if (isset($params['country_code']) && is_numeric($params['country_code']) && is_numeric($params['area_code']) && is_numeric($params['number']))
    {
      $params['phone'] = $params['country_code'] . '-' . $params['area_code'] . '-' . $params['number'];
    }

    // charge card
    $ci = &get_instance();
    $ci->load->library('beanstream');
    $paymentmethod = $ci->load->model_temp('paymentmethod', true, true);

    $orderNumber = time();

    // charge with amount 1
    $ci->beanstream->clear();
    $ci->beanstream->populate($params);

    // calculate fingerprint
    $paymentmethod->identifier = $paymentmethod->extractIdentifier($ci->beanstream->cardNumber);
    $paymentmethod->expired = $paymentmethod->calculateExpiredField($ci->beanstream->expMonth, $ci->beanstream->expYear);
    $paymentmethod->fingerprint = $paymentmethod->fingerprint($ci->beanstream->cardNumber, $ci->beanstream->CVDNumber, $ci->beanstream->expMonth . $ci->beanstream->expYear);
    if (!$paymentmethod->isUserUnique($this->id))
    {
      return 0;
    }

    $ci->beanstream->orderNumber = $this->id . 'T' . $orderNumber;
    $ci->beanstream->amount = $amount1;

    $result = $ci->beanstream->chargeCard();
    if (array_key_exists('trnApproved', $result) && ($result['trnApproved'] == 1))
    {
      $profileOk = $paymentmethod->add($this->id, $params);
      if ($profileOk === false)
      {
        // we've already successfully charged the card, so even if the
        // profile isn't created successfully, we still need to create
        // a payment method record to record the charge operation
        $paymentmethod->clear();
        $paymentmethod->addFailed($this->id, $params);
      }

      // save avs address and postal match fields from beanstream
      $avs_addr_match = (array_key_exists('avsAddrMatch', $result) && ($result['avsAddrMatch'] == 1));
      $avs_postal_match = (array_key_exists('avsPostalMatch', $result) && ($result['avsPostalMatch'] == 1));

      $paymentmethod->avs_addr_match = ($avs_addr_match) ? 1 : 0;
      $paymentmethod->avs_postal_match = ($avs_postal_match) ? 1 : 0;
      $paymentmethod->avs_id = (array_key_exists('avsId', $result)) ? $result['avsId'] : null;

      // patch the payment method to preRatio status
      $paymentmethod->status = PaymentMethod::$_STATUSES['preRatio'];
      $paymentmethod->verification_amount = $amount;
      $paymentmethod->ratio_amt_1 = $amount1;

      $paymentmethod->save();

      if ($profileOk === false)
      {
        // don't want to do anything more with the payment method, but
        // since the payment method was created, we should return it for
        // the caller to handle
        return $paymentmethod;
      }

    }
    else
    {
      return false;
    }

    // charge with amount 2
    $ci->beanstream->clear();
    $ci->beanstream->populate($params);
    $ci->beanstream->orderNumber = $this->id . 'T' . ($orderNumber + 1);
    $ci->beanstream->amount = $amount2;

    $result = $ci->beanstream->chargeCard();
    if (array_key_exists('trnApproved', $result) && ($result['trnApproved'] == 1))
    {
      // both avs_*_match fields must have been '1' to store as '1' in
      // the payment method
      $avs_addr_match = (!$avs_addr_match) ? false : (array_key_exists('avsAddrMatch', $result) && ($result['avsAddrMatch'] == 1));
      $avs_postal_match = (!$avs_postal_match) ? false : (array_key_exists('avsPostalMatch', $result) && ($result['avsPostalMatch'] == 1));

      $payment_method = new stdClass;
      $payment_method->avs_addr_match = ($avs_addr_match) ? 1 : 0;
      $payment_method->avs_postal_match = ($avs_postal_match) ? 1 : 0;

      // patch the payment method to preRatio status
      $paymentmethod->status = PaymentMethod::$_STATUSES['inProgress'];
      $paymentmethod->ratio_amt_2 = $amount2;
      $paymentmethod->save();
    }

    // Update the user's address
    $this->auth_user->saveAddressFromPayment();

    // NOTE!  The second charge may NOT have succeeded.  Always check to
    // see if ratio_amt_2 is not empty!
    return $paymentmethod;
  }

  /**
   * Return true if the user has unverified payment methods
   *
   * This includes expired (and optionally preRatio) payment methods
   * that have not yet been verified, but does not include deleted
   * payment methods.
   */
  public function hasUnverifiedPaymentMethods($includePreRatio = false)
  {
    return (count($this->getUnverifiedPaymentMethods($includePreRatio)) > 0);
  }

  /**
   * return an array of unverified payment methods
   *
   * An unverified payment method is a payment method that has a non-
   * null or a non-empty ratio_amt_* field.
   *
   * This includes expired (and optionally preRatio) payment methods
   * that have not yet been verified, but does not include deleted
   * payment methods.
   *
   * @param boolean
   * @return array (of objects)
   */
  public function getUnverifiedPaymentMethods($includePreRatio = false)
  {
    $ci = &get_instance();
    $payment_method = $ci->load->model_temp('paymentmethod', true);

    $buf = array();

    $results = $ci->db->where('user_id', $this->id)->where('deleted', 0)->get('payment_methods')->result();
    foreach ($results as $row)
    {
      $payment_method->load($row);
      if
      (
        ($includePreRatio || ($payment_method->status != PaymentMethod::$_STATUSES['preRatio'])) &&
        (
          ((!empty($payment_method->ratio_amt_1)) && ($payment_method->ratio_amt_1 > 0)) ||
          ((!empty($payment_method->ratio_amt_2)) && ($payment_method->ratio_amt_2 > 0))
        )
      )
      {
        $buf[] = $row;
      }

    }

    return $buf;
  }

  /**
   * return an array of available payment methods
   *
   *
   * @param boolean
   * @return array (of objects)
   */
  public function getAvailablePaymentMethods($include_locked = false)
  {
    $ci = &get_instance();
    $payment_method = $ci->load->model_temp('paymentmethod', true);

    $status = array(PaymentMethod::$_STATUSES['unverified'], PaymentMethod::$_STATUSES['inProgress'], PaymentMethod::$_STATUSES['active']);

    if($include_locked)
      $status[] = PaymentMethod::$_STATUSES['locked'];

    $results = $ci->db->where('user_id', $this->id)->where('deleted', 0)
                      ->where_in('status',$status)
                      ->get('payment_methods')->result();

    return $results;
  }

  /**
   * clear project_has_unverified_funds
   */
  public function clear_project_has_unverified_funds()
  {
    $ci = &get_instance();
    $ci->load->model_only('SystemProject');
    SystemProject::clear_project_has_unverified_funds($this->id);
  }

  /**
   * Return true if the user has payment methods with queued amounts
   */
  public function hasQueuedPaymentMethods()
  {
    $ci = &get_instance();

    $ci->db->select('count(*) AS cnt')->where('user_id', $this->id)->where('queued >', 0);
    return ($ci->db->get('payment_methods')->row()->cnt > 0);
  }

  /**
   * Return the undeleted withdrawal methods of this user.
   *
   * @param $type : Can be used to specify the type of withdrawal method. Default null.
   *
   * @return array : stdClass (withdrawal methods)
   */
  public function withdrawalMethods($type = null)
  {
    $ci = &get_instance();
    $ci->load->model('withdrawalmethod', 'withdrawalMethod', true);
    return $ci->withdrawalMethod->get( array('type' => $type, 'user_id' => $this->id, 'deleted' => 0, 'type !='=>withdrawalmethod::$_UNKNOWN_TYPE) );
  }

  /**
   * Return the result of withdrawalMethods filtered by trusted
   *
   * If the user is trusted (withdrawal_date is before today), then all
   * his registered withdrawal methods are trusted.
   *
   * If the user is not trusted, then optionally include payment methods
   * with unknown trust.
   *
   * See withdrawalMethods for parameters and return values.  $date is
   * passed into method canWithdraw.
   *
   * @param bool
   * @param integer
   * @param integer|string
   */
  public function trustedWithdrawalMethods($include_unknown_trust = false, $type = null, $date = null)
  {
    $self = $this;
    return $this->cache(__METHOD__, function($include_unknown_trust = false, $type = null, $date = null) use ($self) {
      $data = $self->withdrawalMethods($type);
      if ($self->canWithdraw($date))
      {
        return $data;
      }

      $ci = &get_instance();
      $withdrawalMethod = $ci->load->model_temp('WithdrawalMethod', true);

      $methods = array();
      foreach ($data as $method)
      {
        $withdrawalMethod->load($method);
        if
        (
          ($include_unknown_trust && (!$withdrawalMethod->trust('n'))) ||
          $withdrawalMethod->trust('y')
        )
        {
          $methods[] = $method;
        }

      }

      return $methods;
    }, func_get_args());
  }

  /**
   * Return the greatest trust level for this user's withdrawal methods
   *
   * Return values are:
   * 'y' : trusted
   * 'u' : unknown trust
   * 'n' : untrusted
   *
   * @param integer
   * @param integer|string
   * @return string
   */
  public function withdrawalMethodTrustLevel($type = null, $date = null)
  {
    $self = $this;
    return $this->cache(__METHOD__, function($type = null, $date = null) use ($self) {
      if ($self->canWithdraw($date))
      {
        return 'y';
      }

      $data = $self->withdrawalMethods($type);

      $ci = &get_instance();
      $withdrawalMethod = $ci->load->model_temp('WithdrawalMethod', true);

      $level = 'n';
      foreach ($data as $method)
      {
        $withdrawalMethod->load($method);
        switch ($withdrawalMethod->trust())
        {
          case 'y' :
            $level = 'y';
            break;
          case 'u' :
            $level = ($level != 'y') ? 'u' : $level;
            break;
          case 'n' :
            // this is the default so we don't need to do anything
            break;
        }

      }

      return $level;
    }, func_get_args());
  }

  /**
   * set minimum withdrawable date
   *
   * The minimum withdrawable date is the date before which withdrawals
   * for this user are not allowed.
   *
   * $date should be no later than today because it will be offset by
   * $offset days into the future.
   *
   * If this user already has a withdrawable date less than $date +
   * $offset, use that date instead.
   *
   * Also set the same withdrawable date to all directly related
   * freelancers.  This implements shared trust where if we trust the
   * current user, we also trust his freelancers to the same degree.
   *
   * @param integer|string
   * @param integer
   */
  public function setMinWithdrawableDate($date = null, $offset = null)
  {
    if (!$this->exists())
    {
      return;
    }

    $offset = (empty($offset) && ($offset !== 0)) ? 48 : (int)$offset;

    $date = (empty($date) || ($date <= 0)) ? time() : $date;
    $date = (is_numeric($date)) ? $date : strtotime($date);
    $date = dbtime($date + ($offset * 24 * 60 * 60));

    if ((!empty($this->withdrawal_date)) && ($this->withdrawal_date < $date))
    {
      $date = $this->withdrawal_date;
    }
    else
    {
      $this->withdrawal_date = $date;
      $this->save();
    }

    // apply the same date to all directly related users
    $query = '
      UPDATE users AS u
      INNER JOIN
      (
        -- related designers
        SELECT e.designer_id AS user_id
        FROM dt_projects_winners AS w
        INNER JOIN dt_entries AS e on w.entry_id = e.id AND w.confirmed IS NOT NULL
        INNER JOIN dt_projects AS p ON w.project_id = p.id AND p.owner_id = ' . $this->id . '

        UNION

        -- related freelancers
        SELECT provider_id AS user_id
        FROM fr_assignments AS a
        INNER JOIN fr_jobs AS j ON a.job_id = j.id AND a.reason_id = 1 AND a.end_date IS NOT NULL AND j.owner_id = ' . $this->id . '
      ) AS t ON u.id = t.user_id AND (u.withdrawal_date IS NULL OR u.withdrawal_date > "' . $date . '")
      SET u.withdrawal_date = "' . $date . '";
    ';

    $ci = &get_instance();
    $ci->db->query($query);
  }

  /**
   * is the minimum withdrawable date less than $date?
   *
   * If $date is null, set $date to today.
   *
   * @param integer|string
   * @return bool
   */
  public function canWithdraw($date = null)
  {
    if (!$this->exists())
    {
      return false;
    }

    $date = (empty($date) || ($date <= 0)) ? time() : $date;
    $date = (is_numeric($date)) ? dbtime($date) : dbtime(strtotime($date));

    return ((!empty($this->withdrawal_date)) && ($this->withdrawal_date <= $date));
  }

  /*
   * Returns the amount of credits that are withdrawable.
   *
   * @return float
   */
  public function withdrawable()
  {
    if (!$this->exists())
    {
      return 0;
    }

    $ci = &get_instance();

    // users may only withdraw verified amounts
    $balance = $this->getVerifiedBalance();

    // specifically exclude credits and discounts
    $ci->load->model('ledger', 'ledger', true);
    $credits =  Ledger::userBalance($this->id, null, null, Ledger::$_ATTR['htwcredit'], false, false, null);
    $discounts =  Ledger::userBalance($this->id, null, null, Ledger::$_ATTR['htwdiscount'], false, false, null);

    $balance -= ($credits + $discounts);

    return ($balance < 0) ? 0 : $balance;
  }

  /**
   * Withdraw $amount of money, using $method_id method, from the user's account.
   * The request is added to the withdrawals table, and then the payment is added to the payments table.
   *
   * @param float $amount : Specifies the amount to withdraw
   * @param integer $method_id : Specifies the method of withdrawal
   */
  public function withdraw($amount, $method_id)
  {
    if ( $this->exists() )
    {
      $index_w = '_withdrawal_'.$this->id.'_'.$method_id;
      $ci = &get_instance();
      $ci->load->model('withdrawal', $index_w, true);

      $ci->$index_w->user_id = $this->id;
      $ci->$index_w->amount = $amount;
      $ci->$index_w->method_id = $method_id;
      $ci->$index_w->date = dbtime();
      $ci->$index_w->status = withdrawal::$_STATUS['requested'];
      $ci->$index_w->save();

      $index_p = '_payment_'.$this->id.'_'.$method_id;
      $ci->load->model('payment', $index_p, true);
      $ci->$index_p->amount = $amount;
      $ci->$index_p->date = dbtime();
      $ci->$index_p->source_id = $ci->$index_w->id;
      $ci->$index_p->type = payment::$_TYPES['withdrawal'];
      $ci->$index_p->save();
    }
  }

  /**
   * Uses the promo code if it exists, has not expired, and has not already been used. These would be cash credit promo codes. Percentage ones would be ignored.
   * @param object $promoCode : promocode object
   * @return boolean
   */
  public function usePromoCode($promoCode)
  {
    $ci = &get_instance();

    if( $promoCode->exists() and !$promoCode->expired() and !$promoCode->usedBy($this) and $promoCode->type == promocode::$_TYPES['credit'] )
    {
      $ci->db->insert('users_promo_codes', array( 'user_id'=>$this->id, 'promo_code_id'=>$promoCode->id ));

      // add credits to ledger/invoice
      $ci->load->model_only('ledger');
      $invoice = $ci->load->model_temp('invoice', true);

      $amount = $promoCode->amount;
      $type = 'credits';
      $note = 'Promo code credit for code '.$promoCode->code;
      $user_id = $this->id;

      $ledger_type = 'htwcredit';
      $ledger_attr = 'htwcredit';

      $invoice->systemInvoice($amount, $user_id, null, $type, $note);
      $invoice->save();

      $status = Ledger::transfer($amount, null, null, Ledger::$_TYPE[$ledger_type], Ledger::$_ATTR[$ledger_attr], $user_id, null, Ledger::$_TYPE['default'], null, null, $invoice->note, $invoice->id);

      if ($status === false)
      {
        $invoice->action |= Invoice::$_ACTION['flag_fail'];
      }
      else
      {
        $invoice->status = Ledger::$_STATUS['completed'];
      }

      $invoice->save();

      // payments are still recorded, but should not be used
      $ci->load->model('payment');
      $ci->payment->source_id = $ci->db->insert_id();
      $ci->payment->date = dbtime();
      $ci->payment->type = payment::$_TYPES['promo code credit'];
      $ci->payment->amount = $promoCode->amount;
      $ci->payment->note = 'Promo code credit for code '.$promoCode->code;
      $ci->payment->site = config_item('sites')->hiretheworld;
      $ci->payment->funded = 1;
      return $ci->payment->save();
    }
    return false;
  }

  /**
   * Returns the credits the user has over a period of time.
   *
   * @param date $start_date : The start date of the credit records, used to set retrieval range.
   * @param date $end_date : The end date of the credit records, used to set retrieval range.
   * @param integer $limit : Limits the number of records returned. Default null.
   * @param integer $funded : Filters the search to whether the payments are funded. Default null.
   *
   * @return array : stdClass (payments)
   */
  public function credits($start_date, $end_date, $limit = null, $funded = null, $include_promo_credits = true)
  {
    $ci = &get_instance();

    $start_date .=' 00:00:00';
    $end_date .=' 23:59:59';
    $index = '_credits_'.$this->id.'_'.$start_date.'_'.$end_date.'_'.$limit.'_'.$funded.'_'.$include_promo_credits;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( isset($funded) )
        $funded_string = 'AND payments.funded = '.$funded;
      else
        $funded_string = '';
      // CLIENT PART
      if ($include_promo_credits)
      {
        $promo_codes1 = '( SELECT payments.* FROM payments JOIN users_promo_codes ON users_promo_codes.id = payments.source_id JOIN promo_codes ON users_promo_codes.promo_code_id = promo_codes.id WHERE users_promo_codes.user_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND payments.type = '.payment::$_TYPES['promo code credit'].' )';
      }
      $assignments1 = '( SELECT payments.* FROM payments JOIN fr_assignments ON fr_assignments.id = payments.source_id JOIN fr_jobs ON fr_jobs.id = fr_assignments.job_id WHERE fr_jobs.owner_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['refund'].' ) '.$funded_string.' )';

      // PROVIDER PART
      $assignments2 = '( SELECT payments.* FROM payments JOIN fr_assignments ON fr_assignments.id = payments.source_id WHERE fr_assignments.provider_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['assignment'].' ) '.$funded_string.' )';

      $dt_projects = '( SELECT payments.* FROM payments JOIN dt_projects_winners ON dt_projects_winners.id = payments.source_id JOIN dt_entries ON dt_entries.id = dt_projects_winners.entry_id WHERE dt_entries.designer_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['design contest'].' OR payments.type = '.payment::$_TYPES['idea contest'] .' ) '.$funded_string.' )';

      $assignments2 = $assignments2.' UNION '.$dt_projects;
      $payment_methods = '( SELECT payments.* FROM payments JOIN payment_methods ON payment_methods.id = payments.source_id WHERE payment_methods.user_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['payment method'].' ) '.$funded_string.' )';

      if ($include_promo_credits) $query = $promo_codes1.' UNION '.$assignments1.' UNION '.$assignments2.' UNION '.$payment_methods.' ORDER BY date ASC';
      else $query = $assignments1.' UNION '.$assignments2.' UNION '.$payment_methods.' ORDER BY date ASC';

      if( isset($limit) )
        $query .=' LIMIT '.$limit;
      $this->_custom_vars[$index] = true;
      $this->$index = $ci->db->query($query)->result();
    }
    return $this->$index;
  }

  /**
   * Returns the debits the user has over a period of time.
   *
   * @param date $start_date : The start date of the debit records, used to set retrieval range.
   * @param date $end_date : The end date of the debit records, used to set retrieval range.
   * @param integer $funded : Filters the search to whether the payments are funded. Default null.
   *
   * @return array : stdClass (payments)
   */
  public function debits($start_date, $end_date, $funded = null, $include_withdrawal = true)
  {
    $ci = &get_instance();

    // pre-process the date so that it's something we expect
    $start_date = dbdate(strtotime($start_date));
    $end_date = dbdate(strtotime($end_date));

    $start_date .= ' 00:00:00';
    $end_date .= ' 23:59:59';
    $index = '_debits_'.$start_date.'_'.$end_date.'_'.$funded.'_'.$include_withdrawal;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( isset($funded) )
        $funded_string = 'AND payments.funded = '.$funded;
      else
        $funded_string = '';
      // CLIENT PART
      $assignments1 = '( SELECT payments.* FROM payments JOIN fr_assignments ON fr_assignments.id = payments.source_id JOIN fr_jobs ON fr_jobs.id = fr_assignments.job_id WHERE fr_jobs.owner_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['assignment'].' OR payments.type = '.payment::$_TYPES['freelance final payment'].'  ) '.$funded_string.' )';

      $dt_projects_fees = '( SELECT payments.* FROM payments JOIN dt_projects ON dt_projects.id = payments.source_id WHERE dt_projects.owner_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['design contest fee'].' OR payments.type = '.payment::$_TYPES['idea contest fee'].' ) '.$funded_string.' )';

      $fr_jobs_fees = '( SELECT payments.* FROM payments JOIN fr_jobs ON fr_jobs.id = payments.source_id WHERE fr_jobs.owner_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['freelance posting fee'].' ) )';

      $vt_contests_fees = '( SELECT payments.* FROM payments JOIN vt_contests ON vt_contests.id = payments.source_id WHERE vt_contests.user_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['viral contest fee'].' ) '.$funded_string.' )';

      $assignments1 = $assignments1.' UNION '.$dt_projects_fees.' UNION '.$vt_contests_fees.' UNION '.$fr_jobs_fees;
      // PROVIDER PART
      $assignments2 = '( SELECT payments.* FROM payments JOIN fr_assignments ON fr_assignments.id = payments.source_id WHERE fr_assignments.provider_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['refund'].' ) '.$funded_string.' )';

      if ($include_withdrawal)
      {
        $withdrawals = '( SELECT payments.* FROM payments JOIN withdrawals ON payments.source_id = withdrawals.id WHERE withdrawals.user_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND payments.type = '.payment::$_TYPES['withdrawal'].' '.$funded_string.' )';
      }

      if ($include_withdrawal) $query = $assignments1.' UNION '.$assignments2.' UNION '.$withdrawals.' ORDER BY date ASC';
      else $query = $assignments1.' UNION '.$assignments2.' ORDER BY date ASC';

      $this->_custom_vars[$index] = true;
      $this->$index = $ci->db->query($query)->result();
    }

    return $this->$index;
  }

  /**
   * @todo
   *
   * @param date $start_date
   */
  public function fundDebits($start_date)
  {
    $index = '_financial_'.$this->id;
    $name = $index.'_model';
    $ci = &get_instance();
    $ci->load->model('payment', $name, true);
    foreach( $this->financials($start_date, dbtime()) as $financial )
    {
      $ci->$name->load($financial);
      if( $ci->$name->amount($this) < 0 )
      {
        $ci->$name->funded = 1;
        $ci->$name->save();
      }
    }
  }

  /**
   * Returns the most recent credit entry for this user.
   *
   * @return Payment Object
   */
  public function lastCredit()
  {
    $index = '_last_credit_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('payment', $name, true);
      $credit = $this->credits($this->registration_date, dbtime(), 1, 1);
      $this->_custom_vars[$index] = true;
      return $credit;
      if( count($credit) > 0 )
        $this->$index = $ci->$name->load($credit[0]);
      else
        $this->$index = $ci->$name;
    }
    return $this->$index;
  }

  /**
   * Return 'true' if the user should get credited for the transaction
   *
   * @param payment object $payment
   *
   * @return boolean
   */
  public function getsCreditedFor($payment)
  {
    $source = $payment->source();
    if( $payment->is('assignment') )
      return $this->id == $source->provider_id;
    elseif( $payment->is('refund') )
      return $this->id == $source->job()->owner_id;
    elseif( $payment->is('payment method') )
      return true;
    elseif( $payment->is('withdrawal') )
      return false;
    elseif( $payment->is('design contest') or $payment->is('idea contest') )
      return $this->id == $source->entry()->designer_id;
    elseif( $payment->is('design contest fee') or $payment->is('idea contest fee'))
      return false;
  }

  /**
   * Checks if the user should get debited for the transaction
   *
   * True if:
   * - $payment is for a freelance project (milestone, bonus, or final payment) AND the user is the job's owner
   * - $payment is a refund AND the user is the provider
   * - $payment is a withdrawal
   * - $payment is a design or idea contest fee AND the user is the contest's owner
   * - $payment is a viral contest fee AND the user is the contest's owner
   *
   * False if:
   * - $payment is a payment method
   * - $payment is a design or idea contest prize
   *
   * @param payment object $payment
   *
   * @return boolean
   */
  public function getsDebitedFor($payment)
  {
    $source = $payment->source();
    if( $payment->is('assignment') or $payment->is('freelance final payment') )
      return $this->id == $source->job()->owner_id;
    elseif( $payment->is('refund') )
      return $this->id == $source->provider_id;
    elseif( $payment->is('payment method') )
      return false;
    elseif( $payment->is('withdrawal') )
      return true;
    elseif( $payment->is('design contest') or $payment->is('idea contest') )
      return false;
    elseif( $payment->is('design contest fee') or $payment->is('idea contest fee') or $payment->is('freelance posting fee') )
      return $this->id == $source->owner_id;
    elseif( $payment->is('viral contest fee') )
      return $this->id == $source->user_id;
  }

  /********************************************************************
   * WATCH FUNCTIONS
   ********************************************************************/

  /**
   * updates a user's last seen date to a project in the
   * projects_watchers table if s/he watches the project
   *
   * If $private is false, update last_seen_public, else update
   * last_seen_private.
   *
   * Because of the way this method is called, optimize so that we only
   * log one visit per run.
   *
   * @param object|int $project
   * @param bool
   */
  public function setVisit($project, $private = false)
  {
    $ci = &get_instance();

    // can't visit if not logged in
    if (!$this->exists())
    {
      return;
    }

    // keep track of if we've been called before
    static $setVisited = array();

    $project_id = (is_object($project)) ? $project->project_get_project_id() : $project;

    $last_seen_field = 'last_seen_';
    $last_seen_field .= (empty($private)) ? 'public' : 'private';

    // protect from multiple calls
    $key = "{$last_seen_field}-{$this->id}-{$project_id}";
    if (!isset($setVisited[$key]))
    {
      $ci->db->update('projects_watchers', array($last_seen_field => dbtime()), array('system_project_id' => $project_id, 'user_id' => $this->id));
      $setVisited[$key] = true;
    }

  }

  /**
   * records that a user is watching a project by adding his/her last
   * visit date into the projects_watchers table
   *
   * Because of the way this method is called, optimize so that we only
   * log one watch per run.
   *
   * @param object $project
   */
  public function watch($project)
  {
    $ci = &get_instance();

    // can't watch if not logged in
    if (!$this->exists())
    {
      return;
    }

    // keep track of if we've been called before
    static $setWatched = array();

    $project_id = $project->project_get_project_id();

    // protect from multiple calls
    $key = "{$this->id}-{$project_id}";
    if (!isset($setWatched[$key]))
    {
      $ci->db->query('INSERT INTO `projects_watchers` (system_project_id, user_id, last_seen_public) VALUES ("'.$project_id.'", "'.$this->id.'", "'.dbtime().'") ON DUPLICATE KEY UPDATE `last_seen_public` = "'.dbtime().'"');
      $setWatched[$key] = true;
    }

  }

  /**
  * Returns true if the current user
  * is of "elite" status. Currently
  * this means they have won at least
  * one contest to date.
  */
  public function isElite()
  {
    return ( !empty($this->designer_level) && self::designerLevel( 'elite' )->id == $this->designer_level ) || ( empty($this->designer_level) && $this->db->where('designer_id', $this->id)->where('is_winner', 1)->count_all_results('dt_entries') > 0 );
  }

  /**
  * Returns true if the current user
  * is of "pro" status.
  */
  public function isPro()
  {
    return !empty($this->designer_level) && self::designerLevel( 'pro' )->id == $this->designer_level;
  }

  /**
  * Returns true if the current user
  * is of "basic" status.
  */
  public function isBasic()
  {
    return !empty($this->designer_level) && self::designerLevel( 'basic' )->id == $this->designer_level;
  }

  /**
  * This function sets the banned
  * status of the user. It basically
  * bans or unbans the user
  */
  public function setBanStatus( $status )
  {
    if( !$this->exists() )
      return;
    $this->banned = (int)$status;
    if ($this->banned && (!preg_match('/\.disabled$/', $this->email_address)))
    {
      $this->email_address .= '.disabled';
      foreach( htw_user::$_TOKEN_TYPES as $key => $value )
      {
        $this->removeToken( $key );
      }
      $this->exclude_from_analytics = 1;
    }
    elseif ((!$this->banned) && (preg_match('/^(.+?)\.disabled$/', $this->email_address, $matches)))
    {
      $this->email_address = $matches[1];
      $this->exclude_from_analytics = 0;
    }

    $this->save();
  }

/*
   * checks if a user is watching a project
   *
   * @param object $project
   * @return boolean true if the user is watching the project, otherwise false
   */
  public function watches($project)
  {
    $ci = &get_instance();

    $ci->db->select('COUNT(*) AS cnt');
    $ci->db->where('system_project_id', $project->project_get_project_id());
    $ci->db->where('user_id', $this->id);
    $result = $ci->db->get('projects_watchers');

    if(count($result) > 0)
    {
      return $result->row()->cnt > 0;
    }

    return false;
  }

  /**
   * deletes a user's data in the projects_watchers table to indicate s/he has stopped watching a project
   *
   * @param object $project
   */
  public function stopWatching($project)
  {
    $ci = &get_instance();

    $project_id = $project->project_get_project_id();
    $ci->db->delete('projects_watchers', array('system_project_id'=>$project_id, 'user_id'=>$this->id));
  }

  /**
  * this function returns all winning
  * entries for this user
  */
  public function winningEntries()
  {
    return $this->db->select('dt_entries.*')->where('is_winner', 1)->where('designer_id', $this->id)->get('dt_entries')->result();
  }

  /**
  * returns true if this user
  * has a complaint against at least
  * one of their winning entries
  */
  public function hasComplaints()
  {
    return $this->db->join('complaints', 'complaints.copied_entry_id = dt_entries.id')->where('dt_entries.designer_id', $this->id)->where('dt_entries.is_winner', 1)->where('complaints.resolved is null', null)->count_all_results('dt_entries') > 0;
  }

  /********************************************************************
   * ACTIVITY LOGGING, BROWSE UPDATE COUNTER, BLOG & FORUM INTEGRATION
   ********************************************************************/

  /**
   * returns number of forum diiscussions unread by this user
   * @return {integer}
   */
  public function countUnreadDiscussions()
  {
    $ci = &get_instance();

    if( !$this->exists() ) return 0;

    $index = '_unread_discussions_'.$this->id;
    if( !isset( $this->_custom_vars[$index] ) )
    {
      $this->_custom_vars[$index] = $ci->db
        ->select('AVG(CountUnreadDiscussions) cnt')
        ->where(array('GDN_User.Name' => $this->user_name))
        ->get('GDN_User')->row()->cnt;
    }

    return $this->_custom_vars[$index];
  }

  /**
   * Records user's last activity date
   *
   * Counts new blog posts and projects modifications since the last time
   * this user checked browse page/blog and saves result in the database.
   *
   * We set these counters to zero only when the user goes to specific pages,
   * so we cannot count this data on the fly
   */
  public function recordActivity()
  {
    $ci = &get_instance();

    if( !$this->exists() ) return;

    if( isset($this->last_active) )
    {
      $lastBlogPosts = $ci->db
        ->select('count(*) cnt')
        ->where(array(
          'post_date >' => $this->last_active,
          'post_type' => 'post',
          'post_status' => 'publish'))
        ->get('wp_posts')->row()->cnt;
      $this->unread_blog_posts += $lastBlogPosts;

      $dateTime = new DateTime($this->last_active, new DateTimeZone('UTC'));

      $projCount = $ci->db
        ->select('count(*) cnt')
        ->where(array(
          'project_modified >' => $dateTime->format('Y-m-d H:i:s'),
          'project_status' => 4,
          'project_deleted' => 0,
          'project_visible' => 1))
        ->get('projects')->row()->cnt;
      $this->new_projects += $projCount;
    }

    $this->last_active = dbtime();
    $this->save();

    $this->recordSessionLength();
  }

  /**
   * record session length
   *
   * Called from recordActivity.  Table session_length does not have an
   * associated model and is only used for analysis.
   */
  protected function recordSessionLength()
  {
    $ci = &get_instance();

    // admin logged in as doesn't count
    if ($this->session->userdata('admin_id'))
    {
      return;
    }

    // session timeout is how many minutes the user is inactive before
    // we consider the session inactive (and start a new session)
    $session_timeout = 30 * 60;

    $now = time();
    $now_str = dbtime($now);

    // get the last user session time if it exists
    $row = $ci->db
      ->where('user_id', $this->id)
      ->order_by('modified', 'DESC')
      ->limit(1)
      ->get('session_length')->row();

    if (empty($row) || (strtotime($row->modified) + $session_timeout < $now))
    {
      // session doesn't exist or is expired
      $ci->db->insert('session_length', array(
        'user_id' => $this->id,
        'time_begin' => $now_str,
        'modified' => $now_str
      ));
    }
    else
    {
      // session exists: update current session
      $row->modified = $now_str;
      $row->update_count++;
      $ci->db->where('id', $row->id)->update('session_length', $row);
    }

  }

  /********************************************************************
   * VIRTUAL OFFICE FUNCTIONS
   ********************************************************************/

  /**
   * Creates a new GUID for client software and returns it.
   *
   * Use /dev/urandom for random data if possible for security reasons
   *
   * Generated version 4 UUID's
   * http://tools.ietf.org/html/rfc4122#section-4.4
   *
   * Based on code from http://php.net/manual/en/function.uniqid.php - Comment sean at seancolombo dot com 06-Jan-2009 07:56
   *
   * @return string $guid
   */
   public function generateClientGUID()
   {
      $rdata = null;
      $urandom = @fopen('/dev/urandom', 'rb');
      if($urandom == false)
      {
        $rdata = "";
        for($i = 0; $i < 16; $i++)
        {
            $rdata .= chr(mt_rand(0, 255));
        }
      }
      else
      {
        $rdata .= @fread($urandom, 16);
        @fclose($urandom);
      }

      $time_low = bin2hex(substr($rdata, 0, 4));
      $time_mid = bin2hex(substr($rdata, 4, 2));
      $time_hi_and_version = bin2hex(substr($rdata, 6, 2));
      $clock_seq_hi_and_reserved = bin2hex(substr($rdata, 8, 2));
      $node = bin2hex(substr($rdata, 10, 6));

      /**
       * Set the four most significant bits (bits 12 through 15) of the
       * time_hi_and_version field to the 4-bit version number from
       * Section 4.1.3.
       * @see http://tools.ietf.org/html/rfc4122#section-4.1.3
       */
      $time_hi_and_version = hexdec($time_hi_and_version);
      $time_hi_and_version = $time_hi_and_version >> 4;
      $time_hi_and_version = $time_hi_and_version | 0x4000;

      /**
       * Set the two most significant bits (bits 6 and 7) of the
       * clock_seq_hi_and_reserved to zero and one, respectively.
       */
      $clock_seq_hi_and_reserved = hexdec($clock_seq_hi_and_reserved);
      $clock_seq_hi_and_reserved = $clock_seq_hi_and_reserved >> 2;
      $clock_seq_hi_and_reserved = $clock_seq_hi_and_reserved | 0x8000;

      return strtoupper(sprintf('%08s-%04s-%04x-%04x-%012s', $time_low, $time_mid, $time_hi_and_version, $clock_seq_hi_and_reserved, $node));
   }

  /**
  * updateVOLastUpdate
  * updates the users last use update sent date for Virtual Office to now
  *
  * @param string version The string representation of the version as passed by the client
  *
  * @return true if save was successful
  **/
  public function updateVOLastUpdate($version = false)
  {
    if(!empty($version))
      $this->vo_version = $version;

    $this->vo_last_update = dbtime();
    return $this->save();
  }

  /****************************************************************
   * BaseProject FUNCTIONALITY
   ****************************************************************/

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_visible()
  {
    // entries should never be visible in browse
    return ((!$this->private) && (!$this->banned));
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_global_status()
  {
    // status is not currently used
    return 0;
  }

  /**
   * See superclass documentation.
   *
   * @return date
   */
  public function project_get_date()
  {
    return $this->registration_date;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_amount()
  {
    // amount is currently not used
    return 0;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_total()
  {
    // total is currently not used
    return 0;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_entries()
  {
    // return null so that we don't modify entries because we might want
    // to count the number of entries this user has submitted
    return null;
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
    if( !$this->_ov->max_length( $this->first_name, 125 ) )
    {
      $this->session->set_validationmsg('First name cannot exceed max length of 125');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->last_name, 125 ) )
    {
      $this->session->set_validationmsg('Last name cannot exceed max length of 125');
      $valid = false;
    }
    if( !$this->_ov->required( $this->user_name ) )
    {
      $this->session->set_validationmsg('Username is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->user_name, 25 ) )
    {
      $this->session->set_validationmsg('Username cannot exceed max length of 25');
      $valid = false;
    }
    if( !$this->_ov->required( $this->password ) )
    {
      $this->session->set_validationmsg('Password is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->password, 100 ) )
    {
      $this->session->set_validationmsg('Password cannot exceed max length of 100');
      $valid = false;
    }
    if( !$this->_ov->required( $this->email_address ) )
    {
      $this->session->set_validationmsg('Email address is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->email_address, 120 ) )
    {
      $this->session->set_validationmsg('Email address cannot exceed max length of 120');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->user_type_id ) )
    {
      $this->session->set_validationmsg('Invalid user type');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->confirmed ) )
    {
      $this->session->set_validationmsg('Invalid confirmation status');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->avatar_type ) )
    {
      $this->session->set_validationmsg('Invalid avatar');
      $valid = false;
    }
    if( !$this->_ov->valid_date_not_required( $this->registration_date ) )
    {
      $this->session->set_validationmsg('Invalid registration date');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->show_name ) )
    {
      $this->session->set_validationmsg('Invalid show name status');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->notifications, 350 ) )
    {
      $this->session->set_validationmsg('Notifications cannot exceed max length of 250');
      $valid = false;
    }
    if( !$this->_ov->required( $this->last_active ) )
    {
      $this->session->set_validationmsg('Last active date is required');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime( $this->last_active ) )
    {
      $this->session->set_validationmsg('Invalid last active date');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->english_lvl ) )
    {
      $this->session->set_validationmsg('Invalid English level');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->last_project ) )
    {
      $this->session->set_validationmsg('Invalid last project');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->last_project_site ) )
    {
      $this->session->set_validationmsg('Invalid last project site');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->company_name, 50 ) )
    {
      $this->session->set_validationmsg('Company name cannot exceed max length of 50');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->newsletters ) )
    {
      $this->session->set_validationmsg('Invalid newletter status');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->role_id ) )
    {
      $this->session->set_validationmsg('Invalid role');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->hourly_rate ) )
    {
      $this->session->set_validationmsg('Invalid hourly rate');
      $valid = false;
    }
    if( !$this->_ov->is_positive_not_required( $this->availability ) )
    {
      $this->session->set_validationmsg('Invalid availability');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->title, 75 ) )
    {
      $this->session->set_validationmsg('Title cannot exceed max length of 75');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->about, 16777215 ) )
    {
      $this->session->set_validationmsg('About cannot exceed max length of 16777215');
      $valid = false;
    }
    return $valid;
  }

  /**
   * determines whether user has rated the $object and $type
   *
   * DEPRECATED!
   *
   * This function should not be used anymore.  Use ratedBy instead
   * which is defined as protected in baseModel and made public by
   * models which may be rated.
   *
   * @deprecated use baseModel::ratedBy instead
   *
   * @param mixed $object valid inputs are Assignment or ProjectWinner objects
   * @param string $type valid inputs are 'user' and 'site'
   * @access public
   * @return boolean
   */
  public function rated($object, $type = 'user', $site = null)
  {
    error_log('use of deprecated function htw_user::rated');

    $ci = &get_instance();

    $index = '_rated_'.$type.'_'.$this->id.'_'.$object->id.'_'.$site;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model_only('rating');

      if( $type == 'user' )
      {
        $this->$index = Rating::rated($this->id, $object, $site);
      }
      elseif( $type == 'site' )
      {
        switch( $object->getClass() )
        {
        case 'ProjectWinner':
          $projectWinner = $object;
          $this->$index = $ci->db->from('site_ratings')->where( array('source_id'=>$projectWinner->id, 'site' => Rating::$_SITES['designtourney'], 'user_id'=>$this->id) )->get()->num_rows() > 0;
          break;
        case 'Project':
          $this->$index = Rating::rated($this->id, $object);
          break;
        }
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /*****************************************
    WE SHOULD NOT USE THIS FUNCTION ANYMORE
    USE Ledger::userBalance(user_id)
    KEEPING IT FOR SCRIPTS
  ******************************************/
  /**
   * Returns the balance (total credits and total debits added).
   *
   * @param date $end_date : Specify the end date of the balance; if null, end_date is set to current date. Default null.
   * @param integer $funded : Filters the search to whether the payments are funded. Default null.
   * @param boolean $include_promo_credits : Filters out promo code credits
   * @return integer|float
   */
  public function balance($end_date = null, $funded = null, $include_promo_credits = true)
  {

      $index = '_balance_'.$end_date.'_'.$this->id.'_'.$funded.'_'.$include_promo_credits;
      if( !isset($this->_custom_vars[$index]) )
      {
        if( is_null($end_date) )
          $end_date = dbtime();
        $this->$index = $this->totalCredits($this->registration_date, $end_date, $funded, true, $include_promo_credits) + $this->totalDebits($this->registration_date, $end_date);
        $this->_custom_vars[$index] = true;
      }
      return $this->$index;
  }

  /*************************************
    WE DONT USE THIS FUNCTION ANYWHERE
  ***************************************/
  /**
   * Returns the total number of promotional credits. Used to calculate withdrawable amounts.
   * @return float
   */
  public function promoCredits()
  {
    $ci = &get_instance();

    $total = 0;
    $ci = &get_instance();
    $ci->load->model('payment');

    $query = '( SELECT payments.* FROM payments JOIN users_promo_codes ON users_promo_codes.id = payments.source_id JOIN promo_codes ON users_promo_codes.promo_code_id = promo_codes.id WHERE users_promo_codes.user_id = '.$this->id.' AND payments.type = '.payment::$_TYPES['promo code credit'].' )';

    $promo_credits = $ci->db->query($query)->result();

    foreach( $promo_credits as $credit )
    {
      $ci->payment->load($credit);
      $total += $ci->payment->amount($this);
      $ci->payment->clear();
    }

    return round($total, 2);
  }

  /*************************************
    WE DONT USE THIS FUNCTION ANYWHERE
    KEEPING THIS FOR SCRIPTS
  ***************************************/
  /**
   * Returns the total number of credits over a period of time.
   *
   * @param date $start_date : The start date of the credit records, used to set retrieval range.
   * @param date $end_date : The end date of the credit records, used to set retrieval range.
   * @param boolean $funded : Filters the search to whether the payments are funded. Default null.
   * @param boolean $include_cc: Filters the search to whether the payments include credit card payments. Default true.
   *
   * @return integer|float
   */
  public function totalCredits($start_date, $end_date, $funded = null, $include_cc = true, $include_promo_credits = true)
  {
    $index = '_credit_'.$this->id.'_'.$start_date.'_'.$end_date.'_'.$funded.'_'.$include_promo_credits;
    $total = 0;
    $ci = &get_instance();
    $payment = $ci->load->model_temp('payment');
    foreach( $this->credits($start_date, $end_date, null, $funded, $include_promo_credits) as $credit )
    {
      $payment->load($credit);
      if( $include_cc or !$payment->is('payment method') )
        $total += $payment->amount($this);
    }
    return round($total, 2);
  }

  /*************************************
    WE DONT USE THIS FUNCTION ANYWHERE
    KEEPING THIS FOR SCRIPTS
  ***************************************/
  /**
   * Returns the total number of debits over a period of time.
   *
   * @param date $start_date : The start date of the credit records, used to set retrieval range.
   * @param date $end_date : The end date of the credit records, used to set retrieval range.
   * @param integer $funded : Filters the search to whether the payments are funded. Default null.
   *
   * @return integer|float
   */
  public function totalDebits($start_date, $end_date, $funded = null, $include_withdrawal = true)
  {
    $index = '_debit_'.$this->id.'_'.$start_date.'_'.$end_date.'_'.$funded.'_'.$include_withdrawal;
    $total = 0;
    $ci = &get_instance();
    $payment = $ci->load->model_temp('payment');
    foreach( $this->debits($start_date, $end_date, $funded, $include_withdrawal) as $debit )
    {
      $payment->load($debit);
      $total += $payment->amount($this);
    }
    return round($total, 2);
  }

  /********************************************************************
   * THIS SPACE IS FOR UNUSED CODE.  PLEASE DON'T ADD ANYTHING IN THIS
   * SECTION OR BELOW THIS LINE.  ADD IT TO JUST ABOVE THE FIRST GROUPED
   * SECTION.  SEARCH ON THE STRING '/***'
   ********************************************************************/
}
