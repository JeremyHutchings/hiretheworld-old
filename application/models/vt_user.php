<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the vt_user model
 *
 * This class manages the table for vt_users.
 *
 * @package Application
 * @subpackage Models
 */
class VT_User extends HTW_User
{
  public $organisation_id;

  /** VT_User constructor */
  function __construct()
  {
    parent::__construct();
  }

  /**
   * Reads the vt_user with user id $id. @todo verify
   *
   * @param integer $id
   */
  function read($id)
  {
    $ci = &get_instance();

    parent::read($id);
    if( $this->exists() )
    {
      $htw_notifications = $this->notifications;
      $this->populate( $ci->db->where('user_id = '.$id)->get('vt_users')->row_array() );
      $this->notifications = $htw_notifications;
    }
  }

  /**
   * makes the user interested in video contests
   */
  public function addInterest()
  {
    $ci = &get_instance();

    if( !$ci->db->where('vt_users.user_id = '.$this->id)->get('vt_users')->num_rows() )
    {
      $ci->db->insert('vt_users', array('user_id'=>$this->id));
    }
  }

  /**
   * Saves $organisation as the user's organisation. @todo verify
   *
   * @param organisation object $organisation : Used to extract the organisation id
   */
  public function saveOrganisation($organisation)
  {
    $ci = &get_instance();

    $ci->db->update('vt_users', array('organisation_id'=>$organisation->id), array('user_id'=>$this->id));
  }

  public function joinContest($contest)
  {
    $ci = &get_instance();

    if( !$this->hasJoined($contest) )
    {
      $ci->db->insert('vt_contests_participants', array('contest_id'=>$contest->id, 'user_id'=>$this->id));
    }
  }

  public function hasJoined($contest)
  {
    $ci = &get_instance();

    ( is_numeric($contest) )? $contest_id = $contest : $contest_id = $contest->id;
    return $ci->db->where( array('contest_id'=>$contest_id, 'user_id'=>$this->id) )->get('vt_contests_participants')->num_rows() == 1;
  }

  public function hasShared($contest)
  {
    $ci = &get_instance();

    return $ci->db->where( array('contest_id'=>$contest->id, 'user_id'=>$this->id) )->limit(1)->get('vt_contests_shares')->num_rows() >= 1;
  }

  public function saveShareRank($contest_id, $rank, $date)
  {
    $ci = &get_instance();

    if($this->exists())
    {
      $ci->db->insert('vt_contests_share_ranks', array('user_id'=>$this->id, 'contest_id'=>$contest_id, 'rank'=>$rank, 'date'=>$date));
    }
  }

  public function getSharingRank($contest,$date)
  {
    $ci = &get_instance();

    if($this->exists())
    {
      $row = $ci->db->where(array('contest_id'=>$contest->id,'user_id'=>$this->id,'date'=>$date))->limit(1)->get('vt_contests_share_ranks')->row();
      if($row)
      {
        return $row->rank;
      }
      else
      {
        return 0;
      }
    }
  }

  public function pitches($contest)
  {
    $ci = &get_instance();

    return $ci->db->where( array('contest_id'=>$contest->id, 'user_id'=>$this->id) )->order_by('status asc, response_id asc, submit_date desc')->get('vt_pitches')->result();
  }

  public function videos($contest)
  {
    $ci = &get_instance();

    return $ci->db->where( array('contest_id'=>$contest->id, 'user_id'=>$this->id) )->order_by('status asc, date desc')->get('vt_entries')->result();
  }

  public function voterType()
  {
    $model = '_voter_type_vt_user_'.$this->id.'_model';
    $ci = &get_instance();
    $ci->load->model('vt_entry_vote', $model, true);

    if( !$this->exists() )
      return $ci->$model->voterType('non-member')->id;
    elseif( $this->isActive() )
      return $ci->$model->voterType('active')->id;
    else
      return $ci->$model->voterType('member')->id;
  }

  function hasContest($type, $status = 'draft')
  {
    $ci = &get_instance();

    if ( $status )
    {
      $array = vt_contest::$_STATUSES;
      $status = array_search('draft', $array);
      return $ci->db->get_where('vt_contests', array('user_id'=>$this->id, 'contest_type'=>$type, 'status'=>$status))->num_rows();
    }
    else
      return $ci->db->get_where('vt_contests', array('user_id'=>$this->id, 'contest_type'=>$type))->num_rows();
  }

  function contest($type, $status = 'draft')
  {
    $ci = &get_instance();

    if ( $status )
    {
      $array = vt_contest::$_STATUSES;
      $status = array_search('draft', $array);
      return $ci->db->get_where('vt_contests', array('user_id'=>$this->id, 'contest_type'=>$type, 'status'=>$status))->row();
    }
    else
      return $ci->db->get_where('vt_contests', array('user_id'=>$this->id, 'contest_type'=>$type))->row();
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->is_natural_no_zero( $this->user_id ) )
    {
      $this->session->set_validationmsg('User ID is required');
      $valid = false;
    }
    if( !$this->_ov->valid_id_not_required( $this->organisation_id) )
    {
      $this->session->set_validationmsg('Invalid organisation ID');
      $valid = false;
    }
    return $valid;
  }
}
