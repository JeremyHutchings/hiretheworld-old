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
      $CI = &get_instance();
      $CI->load->model('project', $name, true);
      $CI->$name->read($this->project_id);
      $this->_custom_vars[$index] = true;
      $this->$index = $CI->$name;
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
    $index = '_entry_'.$this->entry_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('entry', $name, true);
      $CI->$name->read($this->entry_id);
      $this->_custom_vars[$index] = true;
      $this->$index = $CI->$name;
    }
    return $this->$index;
  }

  /**
   * Returns 'true' if the project winner requires a rating.
   *
   * @return boolean
   */
  public function requiresRating()
  {
    $index = '_requires_rating_user_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $budgetType = $this->project()->budgetType();
      if( $this->project()->prize($this->prize_rank)->amount < $budgetType['prize_multiplier'] * $this->project()->minimumPrize() )
      {
        $this->$index = false;
      }
      elseif ( $this->project()->projectType()->category()->is('dt_project') )
      {
        $designer_id = $this->entry()->designer_id;
        $this->db
          ->select('`dt_projects_winners`.`confirmed`, IF (`dt_projects_winners`.`confirmed` IS null, "2", "1") as isConfirmed', false)
          ->from('dt_projects_winners')
          ->join('dt_entries', 'dt_entries.id=dt_projects_winners.entry_id')
          ->where( array('dt_projects_winners.project_id'=>$this->project_id, 'dt_entries.designer_id' => $designer_id) )
          ->order_by('isConfirmed DESC, confirmed DESC');

        $this->$index = $this->db->get()->row();
        $this->$index = ( $this->$index->isConfirmed == 1 and $this->$index->confirmed == $this->confirmed );
      }
      else
      {
        $this->db->select('confirmed');
        $this->db->order_by('confirmed ASC');
        $this->db->where('`dt_entries`.`designer_id` IN ( SELECT `designer_id` FROM `dt_entries` WHERE `id` = '.$this->entry_id.')');
        $this->$index = $this->db->from('dt_projects_winners')->join('dt_entries', 'dt_entries.id=dt_projects_winners.entry_id')->where( array('dt_projects_winners.project_id'=>$this->project_id) )->get()->row();
        $this->$index = ( $this->$index->confirmed == $this->confirmed );
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * returns the feedback score for the given user on the current assignment
   *
   * @param {string} $userType : 'client' or 'provider'
   *
   * @return float
   */
  public function feedbackScore($userType)
  {
    $CI = &get_instance();
    $CI->load->model('rating', 'rating', true);
    if ($userType == 'client' or $userType == 'cl')
    {
      return rating::score($this->project()->owner_id, $this->id);
    }
    elseif ($userType == 'provider' or $userType == 'pr')
    {
      return rating::score($this->entry()->designer_id, $this->id);
    }
    else
    {
      return 0;
    }
  }

  /**
   * returns the user's feedback score for an assignment if it has been scored, otherwise returns a message stating it's awaiting feedback
   *
   * @param {string} $userType : 'client' or 'provider'
   *
   * @return string
   */
  public function feedbackScoreText($userType)
  {
    $score = $this->feedbackScore($userType);
    if ($score and ($userType == 'client' or $userType == 'cl'))
    {
      $text = 'Employer has scored '.round($score, 2).'/5 on this contest';
    }
    elseif ($score and ($userType == 'provider' or $userType == 'pr'))
    {
      $text = 'Designer has scored '.round($score, 2).'/5 on this contest';
    }
    else
    {
      $text = 'This contest is awaiting feedback';
    }

    return $text;
  }

  /**
   * Returns the designtourney feedback comments from $table.
   *
   * @param string $table : Indicates which table to access (provider comments or client comments)
   *
   * @return array : stdClass (provider_comments JOIN comments | client_comments JOIN comments)
   */
  protected function feedbackComments($table)
  {
    $index = '_'.$table.'_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = '';
      $res = $this->db->select('id')->from('dt_projects_winners')->where( array('entry_id'=>$this->id, 'project_id'=>$this->project_id) )->get()->row();

      if (is_object($res))
      {
        $winner_code = $res->id;
      }
      else
      {
        $winner_code = 0;
      }

      if ($winner_code)
      {
        $res = $this->db
          ->from($table)
          ->join('comments', $table.'.comment_id=comments.id')
          ->where('source_id = '.$this->id)
          ->where('site = 2')
          ->get()->row();
        if (is_object($res)) $this->$index = $res->body;
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Get designtourney feedback comments for providers.
   *
   * @return array : stdClass (provider_comments JOIN comments)
   */
  public function feedbackCommentsProvider()
  {
    return $this->feedbackComments('provider_comments');
  }

  /**
   * Get designtourney feedback comments for clients.
   *
   * @return array : stdClass (client_comments JOIN comments)
   */
  public function feedbackCommentsClient()
  {
    return $this->feedbackComments('client_comments');
  }

  /**
   * Returns the designtourney feedback comments for $user.
   *
   * @param user object $user
   *
   * @return array : stdClass (provider_comments JOIN comments | client_comments JOIN comments)
   */
  public function comments($user)
  {
    if (!$user->owns($this->project()))
    {
      return $this->feedbackComments('provider_comments');
    }
    else
    {
      return $this->feedbackComments('client_comments');
    }
  }

  public function paid()
  {
    $index = '_project_winner_paid'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('payment', 'payment');
      $this->$index = $this->db->where( array('source_id'=>$this->id, 'type'=>payment::$_TYPES['idea contest']) )->get('payments')->num_rows() == 1;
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
      $result = $this->db->select('COUNT(*) cnt')->from('files')->where( array('files.type' => 6, 'files.source_id' => $this->id) )->get()->row()->cnt;
      $this->_custom_vars['_fileUploaded'] = true;
      $this->_fileUploaded = $result > 0;
    }
    return $this->_fileUploaded;
  }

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
