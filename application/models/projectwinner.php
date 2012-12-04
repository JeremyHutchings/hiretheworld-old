<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the projectwinner model
 *
 * This class manages the table for dt_projects_winners.
 *
 * @package Application
 * @subpackage Models
 */
class ProjectWinner extends BaseModel
{
  // db attributes;
  /** @var integer dt_projects_winnters id */
  var $id;
  /** @var integer */
  var $project_id;
  /** @var integer */
  var $entry_id;
  /** @var datetime */
  var $confirmed;
  /** @var string @todo not found in DB */
  var $file;
  /** @var integer */
  var $prize_rank;
  /** @var @todo not found in DB */
  var $stage;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  static $_LOG_TYPES = array(
    'winner_selected'             => 210,   //A winning entry has been selected. Project id in message text
    'wrapup_files_uploaded'       => 220,   //Wrapup files have been uploaded. Project id in message text
    'wrapup_files_confirmed'      => 221,   //Employer has confirmed wrapup files. Project id in message text
    'wrapup_complete_client'      => 230,   //Wrapup is complete for the contest owner. Project id in message text (handled in projects controller)
    'wrapup_complete_provider'    => 231,   //Wrapup is complete for the contest winner. Project id in message text (handled in projects controller)
    'wrapup_complete_no_feedback' => 235    //Wrapup complete, prize below minimum, feedback not needed. Project id in message text (handled in projects controller)
  );

  /** dt_projects_winners constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'dt_projects_winners';
  }

  /**
   * Get the project associated with this dt_projects_winners entry.
   *
   * @return array : stdClass (dt_projects)
   */
  public function project()
  {
    $index = '_project_'.$this->project_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('project', $name, true);
      $ci->$name->read($this->project_id);
      $this->_custom_vars[$index] = true;
      $this->$index = $ci->$name;
    }
    return $this->$index;
  }

  /**
   * Get the entry associated with this dt_projects_winners entry.
   *
   * @return array : stdClass (dt_entry)
   */
  public function entry()
  {
    return $this->getRelatedModel('entry', 'entry_id');
  }

  /**
   * Returns 'true' if the project winner requires a rating.
   *
   * @return boolean
   */
  public function requiresRating()
  {
    $ci = &get_instance();

    $index = '_requires_rating_user_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $budgetType = $this->project()->budgetType();
      if( !$this->mustConfirm() )
      {
        $this->$index = false;
      }
      elseif ( $this->project()->projectType()->category()->is('dt_project') )
      {
        $designer_id = $this->entry()->designer_id;
        $ci->db
          ->select('`dt_projects_winners`.`confirmed`, IF (`dt_projects_winners`.`confirmed` IS null, "2", "1") as isConfirmed', false)
          ->from('dt_projects_winners')
          ->join('dt_entries', 'dt_entries.id=dt_projects_winners.entry_id')
          ->where( array('dt_projects_winners.project_id'=>$this->project_id, 'dt_entries.designer_id' => $designer_id) )
          ->order_by('isConfirmed DESC, confirmed DESC');

        $this->$index = $ci->db->get()->row();
        $this->$index = ( $this->$index->isConfirmed == 1 and $this->$index->confirmed == $this->confirmed );
      }
      else
      {
        $ci->db->select('confirmed');
        $ci->db->order_by('confirmed ASC');
        $ci->db->where('`dt_entries`.`designer_id` IN ( SELECT `designer_id` FROM `dt_entries` WHERE `id` = '.$this->entry_id.')');
        $this->$index = $ci->db->from('dt_projects_winners')->join('dt_entries', 'dt_entries.id=dt_projects_winners.entry_id')->where( array('dt_projects_winners.project_id'=>$this->project_id) )->get()->row();
        $this->$index = ( $this->$index->confirmed == $this->confirmed );
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns feedback comments
   *
   * $user_type may be eitehr 'client' or 'provider'.
   *
   * @param string
   * @return string
   */
  public function feedbackComments($user_type)
  {
    $index = "_{$user_type}_{$this->id}";
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model_only('Comment');

      $res = Comment::feedbackComments($this, $user_type);
      $this->_custom_vars[$index] = (is_object($res)) ? $res->body : '';
    }

    return $this->_custom_vars[$index];
  }

  /**
   * returns feedback comments for the user
   *
   * $user maybe be either a client or provider.
   *
   * @param object $user
   * @return string
   */
  public function comments($user)
  {
    $user_id = self::checkId($user);
    if (empty($user_id))
    {
      return '';
    }
    elseif (!$user->owns($this->project()))
    {
      return $this->feedbackComments('provider');
    }
    else
    {
      return $this->feedbackComments('client');
    }

  }

  public function paid()
  {
    $index = '_project_winner_paid'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('payment', 'payment');
      $this->$index = $ci->db->where( array('source_id'=>$this->id, 'type'=>payment::$_TYPES['idea contest']) )->get('payments')->num_rows() == 1;
      $this->_custom_vars[$index] = true;

    }
    return $this->$index;
  }

  /**
   * Returns 'true' if this contest winner has uploaded any file
   *
   * @return boolean
   */
  public function fileUploaded()
  {
    if( !$this->exists() ) return false;

    if( !isset($this->_custom_vars['_fileUploaded']) )
    {
      $ci = &get_instance();
      $result = $ci->db->select('COUNT(*) cnt')->from('files')->where( array('files.type' => 6, 'files.source_id' => $this->id) )->get()->row()->cnt;
      $this->_custom_vars['_fileUploaded'] = true;
      $this->_fileUploaded = $result > 0;
    }
    return $this->_fileUploaded;
  }

  /**
  * This function returns true if
  * this winner must be confirmed
  * The criteria is for the prize
  * rank to either be 1 or the prize
  * amount be bigger than the minimum
  * for the praticular budgetType
  */
  public function mustConfirm()
  {
    $budgetType = $this->project()->budgetType();
    $min_prize = round( $budgetType['prize_multiplier'] * $this->project()->minimumPrize() );
    
    // REMOVE THE || $this->id == 593 after a couple of weeks. This is a hack
    return ( $this->prize_rank == 1 || $this->project()->prize($this->prize_rank)->amount >= $min_prize) || $this->id == 593 || $this->id == 597 || $this->id == 606;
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
    return parent::rating();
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
    if( !$this->_ov->is_natural_no_zero( $this->project_id) )
    {
      $this->session->set_validationmsg('Project ID is required');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->entry_id) )
    {
      $this->session->set_validationmsg('Entry ID is required');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime( $this->confirmed) )
    {
      $this->session->set_validationmsg('Invalid confirmed date');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->prize_rank) )
    {
      $this->session->set_validationmsg('Prize rank is required');
      $valid = false;
    }
    return $valid;
  }
}
