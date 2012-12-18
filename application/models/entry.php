<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the entry model
 *
 * This class manages the table for dt_entries.
 *
 * @package Application
 * @subpackage Models
 */
class Entry extends BaseProject
{
  // db attributes;
  /** @var integer dt_entries id */
  var $id;
  /** @var integer system project id*/
  var $spid;
  /** @var integer */
  var $project_id;
  /** @var integer */
  var $designer_id;
  /** @var integer */
  var $number;
  /** @var string */
  var $description;
  /** @var string */
  var $extension;
  /** @var integer */
  var $rating;
  /** @var integer */
  var $deleted;
  /** @var integer */
  var $withdrawn;
  /** @var integer */
  var $old_withdrawn;
  /** @var integer */
  var $private;
  /** @var string */
  var $total_vote;
  /** @var integer */
  var $featured;
  /** @var integer */
  var $position;
  /** @var datetime */
  var $date;
  /** @var string */
  var $disclaimer;

  var $is_winner;
  var $winner_rank;

  /** @var integer */
  var $group_id;

  /** @var integer */
  var $friends_rate_total;
  /** @var integer */
  var $friends_rate_num;
  /** @var integer */
  var $designers_rate_total;
  /** @var integer */
  var $designers_rate_num;
  /** @var integer */
  var $public_rate_total;
  /** @var integer */
  var $public_rate_num;



  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static integer */
  static $_PER_PAGE = 40;
  /** @var static integer */
  static $_PER_PAGE_CLOSED = 12;  // for closed contests

  // Voting types assigned to each vote
  public static $_VOTE_TYPES = array(
    'public'    => 0,
    'designer'  => 1,
    'friend'    => 2
  );

  /** dt_entries constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'dt_entries';

    $this->_project_type = 102; // arbitrary number
    $this->_project_field_status = '';
    $this->_project_field_deleted = '';
    $this->_project_field_freelancer_id = 'designer_id';
    $this->_project_field_name = 'number';
  }

  /**
   * intercept an entry save to update the related project
   */
  public function save()
  {
    if (parent::save())
    {
      // directly update SystemProject model
      $ci = &get_instance();

      $project = $ci->load->model_temp('Project', true);
      $project->read($this->project_id);
      $entries = $project->project_get_entries();
      $type = $project->project_get_type();

      $ci->load->model_only('SystemProject');
      SystemProject::update_job_entries($type, $this->project_id, $entries);
    }

  }

  /**
   * save tags to entry
   *
   * @param array
   */
  public function saveTags($tags)
  {
    $ci = &get_instance();

    $ci->db->delete('tag_links', array('project_id' => $this->spid));
    if(!count($tags))
    {
      return;
    }

    $ci = &get_instance();
    $tagObj = $ci->load->model_temp('tag', true);

    $processedTags = array();
    $addedTags = array();
    foreach ($tags as $tag)
    {
      $tagUrl = Tag::createTagURL($tag);
      if (isset($processedTags[$tagUrl]))
      {
        continue;
      }

      $processedTags[$tagUrl] = true;

      $tagId = Tag::getTagId($tag, 'custom');
      if (!Tag::getTagExistsForThing($this->spid, $tagId))
      {
        $addedTags[$tagId] = array('tag_id' => $tagId, 'project_id' => $this->spid);
      }

    }

    if (count($addedTags))
    {
      $ci->db->insert_batch('tag_links', $addedTags);
    }

  }

  /**
   * Gets the dt_entries, filtered by $conditions.
   *
   * @param string $conditions
   * @param array $order_by : Default array('id'=>'asc')
   * @param string $return_type : Default 'object'
   *
   * @return array|stdClass : (dt_entries)
   */
  public function get($conditions, $order_by = array('id'=>'asc'), $return_type = 'object')
  {
    $ci = &get_instance();

    $ci->db->select('dt_entries.*, users.user_name as designer'.$extra_select)->join('users', 'users.id=dt_entries.designer_id')->join('dt_projects_winners', 'dt_projects_winners.entry_id=dt_entries.id', 'left');
    return parent::get( $conditions, $order_by, $return_type );
  }

  /**
   * Returns the next unused entry number for this entry's project.
   *
   * @return integer
   */
  public function number()
  {
    $ci = &get_instance();

    if(! is_numeric($this->number) )
    {
      $ci->db->select_max('dt_entries.number')->from('dt_entries')->where(array('dt_entries.project_id'=>$this->project_id));
      $query = $ci->db->get();
      if($query->num_rows() == 1)
        $this->number = $query->row()->number+1;
      else
        $this->number = 1;
    }
    return $this->number;
  }

    /**
   * Returns the dt_user object of the designer who made this entry.
   *
   * @return dt_user Object
   */
  public function designer()
  {
    $index = '_designer_'.$this->designer_id.'_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      // if ( $this->project()->isType( 'dt_project' ) )
      //   $this->$index = $this->getRelatedModel( 'dt_user', 'designer_id' );
      // if ( $this->project()->isType( 'idea_contest' ) )
      //   $this->$index = $this->getRelatedModel( 'it_user', 'designer_id' );
      $this->$index = $this->getRelatedModel( 'dt_user', 'designer_id' );
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Return the prize rank for this entry. Returns false on failure.
   *
   * @return integer|false
   */
  public function rank()
  {
    $ci = &get_instance();

    $index = '_entry_rank_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $result = $ci->db->select('dt_projects_winners.prize_rank')->from('dt_projects_winners')->where('entry_id = '.$this->id)->get();
      if( $result->num_rows() == 1 )
        $this->$index = $result->row()->prize_rank;
      else
        $this->$index = false;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
   * Set this entry as the winner of the associated project, with a prize rank of $prize_rank.
   *
   * $site and $type don't need to be set for design contests (and
   * currently only need to be set for idea contests)
   *
   * @param integer $prize_rank
   * @param string
   * @param string
   */
  public function setWinner($prize_rank, $site = null, $type = null)
  {
    //In case of a double-click or similar double-entry problem
    if ($this->isWinner())
    {
      return;
    }

    $ci = &get_instance();

    $site = (empty($site)) ? 'designtourney' : $site;
    $type = (empty($type)) ? 'design contest' : $type;

    $data = array(
      'project_id' => $this->project_id,
      'entry_id' => $this->id,
      'prize_rank' => $prize_rank,
    );

    $ci->db->insert('dt_projects_winners', $data);
    if (!$this->winner()->mustConfirm())
    {
      $ci->db->update('dt_projects_winners', array('confirmed'=>dbtime()), array('id'=>$this->winner()->id));
    }

  }

  /**
   * Returns the name of the file of the entry, in an 'id'.'extension' format.
   *
   * @returns string
   */
  public function name()
  {
    return $this->id.$this->extension;
  }

  /**
   * Returns the contract corresponding to the current entry item.
   *
   * @return {object} file model object
   */
  public function contract()
  {
    $index = '_file_contract_'.$this->id;
    if( !isset($this->_custom_vars[$index]) or !$this->_custom_vars[$index]->exists() or ($this->_custom_vars[$index]->deleted == 1) )
    {
      $ci = &get_instance();
      $file = $ci->load->model_temp('file');
      $file->read( array('source_id' => $this->id, 'type' => $file->type('dt-contract')->id, 'deleted'=>0) );
      $this->_custom_vars[$index] = $file;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns the prize rank of this entry, given that this entry has won.
   * Gives an error if this entry is not found in dt_projects_winners.
   *
   * @return integer
   *
   * @deprecated use rank() instead
   */
  public function prizeRank()
  {
    $ci = &get_instance();

    return $ci->db->select('dt_projects_winners.prize_rank')->from('dt_projects_winners')->where(array('dt_projects_winners.entry_id'=>$this->id))->get()->row()->prize_rank;
  }


  /**
   * Takes in the original file, $original, creates and saves a thumbnail versions of it.
   *
   * @param string $original : The name of the original file
   */
  public function createThumb($original)
  {
    $folder_path = pathinfo($original);

    $thumb = $folder_path['dirname'].'/'.$folder_path['filename'].'_thumb.'.$folder_path['extension'];
    $wmthumb = $folder_path['dirname'].'/'.$folder_path['filename'].'_watermark_thumb.'.$folder_path['extension'];

    // Resizes image to 350px max on height or width while maintaining aspect ratio
    unset($config);
    $config['image_library'] = 'gd2';
    $config['quality'] = 100;
    $config['source_image'] = $original;
    $config['maintain_ratio'] = true;
    $config['new_image'] = $thumb;
    $config['width'] = 350;
    $config['height'] = 350;

    // Overlays the resized image onto a blank background (350x350)
    unset($watermark_config);
    $watermark_config['quality'] = 100;
    $watermark_config['source_image'] = './application/files/entry.png';
    $watermark_config['wm_overlay_path'] = $thumb;
    $watermark_config['wm_opacity'] = 100;
    $watermark_config['wm_vrt_alignment'] = 'middle';
    $watermark_config['wm_hor_alignment'] = 'center';
    $watermark_config['new_image'] = $wmthumb;

    if( create_thumb($config, $this->name(), $this->project()->thumbsBucket(), $watermark_config) )
    {
      $ci = &get_instance();
      $file = $ci->load->model_temp('file');
      $file->read( array('source_id' => $this->id, 'type' => $file->type('dt-contract')->id, 'deleted'=>0) );
      $this->_custom_vars[$index] = $file;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns the file corresponding to the current entry item.
   *
   * @return {object} file model object
   */
  public function file()
  {
    $self = $this;
    return $this->scache(__METHOD__, function($id) use ($self) {
      $ci = &get_instance();
      $file = $ci->load->model_temp('file', true);
      $file->read(array('source_id' => $id, 'type' => $file->type('dce')->id, 'deleted' => 0));
      return $file;
    }, array($this->id));
  }

  /**
   * returns the thumbnail file url corresponding to the current entry
   * item or the full size entry file url if the thumbnail file does not
   * exist
   *
   * @return string
   */
  public function thumbFile()
  {
    $self = $this;
    return $this->scache(__METHOD__, function($id) use ($self) {
      $ci = &get_instance();
      $file = $ci->load->model_temp('file', true);

      // rely on the fact that type of 'dccf' > type of 'dce'
      // order by type desc so that if a dccf record exists, we will
      // return that instead of the dce record
      $ci->db
        ->from($file->_table)
        ->where('source_id', $id)
        ->where_in('type', array($file->type('dce')->id, $file->type('dccf')->id))
        ->where('deleted', 0)
        ->order_by('type', 'DESC')
        ->limit(1);

      $query = $ci->db->get();
      if ($query->num_rows() < 1)
      {
        return '';
      }
      $file->load($query->row());

      $url = ($file->type == $file->type('dce')->id) ? $file->thumb() : $file->link();
      return $url;
    }, array($this->id));
  }

  /** Creates a portfolio item for this entry's user using the data from this entry.
   * This is done by grabbing the image from the server's entry bucket, temporarily saving the image, then saving it to the portfolio bucket on the server.
   */
  public function saveToPortfolio()
  {
    $ci = &get_instance();
    $ci->load->model('portfolio', 'portfolio', true);
    $ci->load->model('category', 'category', true);
    $ci->load->model('file');
    $ci->load->library('s3');
    $ci->category->readByName('Design');

    if( $this->file()->is('confirmed') )
      $image = $this->s3->getObject($this->file()->hashed_name, $this->file()->type()->bucket);
      // Grabbing the image object from the s3 server
    else
      $image = file_get_contents($this->file()->temp_path);

    file_put_contents('./application/tmp/WinningDesign_'.$this->name(), $image); // Temporarily saves $image to './application/tmp/WinningDesign'.$this->name()

    $file_data['file_name'] = 'WinningDesign_'.$this->name();
    $file_data['orig_name'] = 'Winning Design_'.$this->name();
    $file_data['full_path'] = './application/tmp/WinningDesign_'.$this->name(); // The temporarily stored image
    $file_data['file_path'] = './application/tmp/';
    $file_data['raw_name'] = 'WinningDesign'.$this->id;

    $this->portfolio->clear();
    /* TODO: If possible, save the portfolio item only if image file save succeeds.
      Currently, the image file saves after the portfolip item, as it requires its id as its source id */
    $this->portfolio->user_id = $this->designer()->id;
    $this->portfolio->title = $this->project()->name;
    $this->portfolio->category = $ci->category->id; // the 'Design' category
    $this->portfolio->description = 'The winning entry of the contest \''.$this->project()->name.'\', automatically added to portfolio upon winning.';
    $this->portfolio->url = createProjectURL($this->project());
    $this->portfolio->ddate = dbdate();
    $this->portfolio->save();
    $ret = $this->file->uploadFromServer($file_data, $this->portfolio, 'portfolio_files', false);
    if($ret['success'])
    {
      if($this->portfolio->file()->isImage())
      {
        $this->portfolio->file()->createThumb();
      }
      $this->file->release();
    }
    else
    {
      $this->portfolio->delete();
    }
  }

  /**
   * Returns the project object this entry belongs to.
   *
   * @return Project Object
   */
  public function project()
  {
    return $this->getRelatedModel('project', 'project_id');
  }

  /**
   * Repositions the file. If $removing is 'true', the entry position decreases by 1. Else, position increases by 1.
   *
   * @param boolean $removing : Default 'false'
   */
  public function reposition($removing = false)
  {
    $ci = &get_instance();

    if($removing == false)
    {
      $ci->db->set('position', 'position+1', false);
    }
    else
    {
      $ci->db->set('position', 'position-1', false);
    }
    $ci->db->where(array('project_id'=>$this->project_id, 'rating'=>$this->rating, 'position >='=>$this->position, 'id !='=>$this->id));
    $ci->db->update('dt_entries');
  }

  /**
   * Returns 'true' if this entry is a winner.
   *
   * @return boolean
   */
  public function isWinner()
  {
    return $this->is_winner;
  }

  /**
   * Returns user's rating for this entry
   *
   */
  public function userVote($user)
  {
    $ci = &get_instance();

    return $ci->db->where(array('user' => $user, 'entry_id' => $this->id))->get('dt_hot_or_not')->row();
  }

  /**
   * Returns total average voting for this entry
   *
   * @return [avg: rating, num: total number of people]
   */
  public function getAverageVoteRating()
  {
    if( !$this->exists() )
      return;

    $total_total = $this->friends_rate_total + $this->designers_rate_total + $this->public_rate_total;
    $total_num = $this->friends_rate_num + $this->designers_rate_num + $this->public_rate_num;

    if( $total_num > 0 )
      $total = $total_total / $total_num;
    else
      $total = 0;

    return (object)array(
      'avg' => $total,
      'num' => $total_num
    );
  }

  /**
   * Registers a vote for this entry
   *   re-calculates average numbers
   *
   * @param  integer $rating
   * @param  string  $user
   * @param  boolean $is_cookie
   * @param  integer $type
   */
  public function registerVote($rating, $user, $is_cookie, $type)
  {
    $ci = &get_instance();

    $prev_rating = $ci->db->where(array('user' => $user, 'entry_id' => $this->id))->get('dt_hot_or_not')->row();

    if( $prev_rating )
      $prev_rating = $prev_rating->rating;
    else
      $prev_rating = 0;

    switch ($type)
    {
      case self::$_VOTE_TYPES['friend']:
      {
        $new_num = ($prev_rating == 0) ? $this->friends_rate_num + 1 : $this->friends_rate_num;
        $this->friends_rate_total = $this->friends_rate_total + $rating - $prev_rating;
        $this->friends_rate_num = $new_num;
        break;
      }
      case self::$_VOTE_TYPES['designer']:
      {
        $new_num = ($prev_rating == 0) ? $this->designers_rate_num + 1 : $this->designers_rate_num;
        $this->desingers_rate_total = $this->desingers_rate_total + $rating - $prev_rating;
        $this->designers_rate_num = $new_num;
        break;
      }
      case self::$_VOTE_TYPES['public']:
      {
        $new_num = ($prev_rating == 0) ? $this->public_rate_num + 1 : $this->public_rate_num;
        $this->public_rate_total = $this->public_rate_total + $rating - $prev_rating;
        $this->public_rate_num = $new_num;
        break;
      }
    }

    $this->save();

    if($prev_rating != 0)
    {
      $ci->db->where(array('entry_id'  => $this->id,'user' => $user))
               ->set('rating', $rating)
               ->set('modified', dbtime())
               ->update('dt_hot_or_not');
    }
    else
    {
      $ci->db->insert('dt_hot_or_not', array(
        'entry_id'  => $this->id,
        'user'      => $user,
        'is_cookie' => $is_cookie,
        'rating'    => $rating,
        'type'      => $type,
        'modified'  => dbtime()
      ));
    }
  }


  /**
   * Changes all the votes for a user to a new user
   *
   * @param $old_user
   * @param $new_user
   * @param boolean $is_cookie
   */
  public static function ChangeVoter($old_user, $new_user, $is_cookie = true)
  {
    $ci = &get_instance();

    // Remove any old ratings they have and update with new ones
    $ci->db->where('user', $new_user)
           ->delete('dt_hot_or_not');

    // Update user
    $ci->db->set('user', $new_user)
           ->set('is_cookie', ($is_cookie ? 1 : 0))
           ->where('user', $old_user)
           ->update('dt_hot_or_not');
  }

  /**
   * Counts the number of votes this entry has received.
   *
   * @return integer
   */
  public function numberOfVotes()
  {
    $ci = &get_instance();

    $index = '_number_of_votes_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $result = $ci->db->select('count(name) as total')->from('dt_entries_votes')->where( array('entry_id'=>$this->id) )->get();
      $this->_custom_vars[$index] = true;
      $this->$index = ($result->row()->total);
    }
    return $this->$index;
  }

  /**
   * Get a string of voters' names who voted for this entry.
   *
   * @return string
   */
  public function voters()
  {
    $ci = &get_instance();

    $index = '_voters_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $result = $ci->db->select('name')->from('dt_entries_votes')->where( array('entry_id'=>$this->id) )->get();
      $this->_custom_vars[$index] = true;
      $result = $result->result();
      $separator = '';
      $voters = '';
      foreach($result as $result)
      {
        $voters .= $separator.$result->name;
        $separator = ', ';
      }

      $this->$index = $voters;
    }
    return $this->$index;
  }

  /**
   * Returns the a subset of the featured entries.
   *
   * @param integer $start : The result offset of the query; pagination purposes
   * @param integer $end : The end of the returned results; pagination purposes
   *
   * @return array : stdClass (dt_entries)
   */
  public function featured($start, $end)
  {
    $ci = &get_instance();

    $total = $end - $start;
    $ci->db->limit($total, $start);
    return $ci->db->select('dt_entries.*')->from('dt_entries')->where( array('dt_entries.featured'=>1) )->order_by('id', 'desc')->get()->result();
  }

  public function winner()
  {
    $ci = &get_instance();

    $index = '_entry_winner_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('projectwinner', $name, true);
      $this->$index = $ci->$name->load( $ci->db->where( array('entry_id'=>$this->id) )->get('dt_projects_winners')->row() );

      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  /**
  * this function returns all
  * complaints for this entry
  */
  public function complaints()
  {
    return $this->db->select('complaints.*')->join('dt_entries', 'dt_entries.id = complaints.copied_entry_id')->where('resolved is null', null)->where('dt_entries.id', $this->id)->get('complaints')->result();
  }

  /**
  * returns true if there is at least one
  * unresolved complaint against this
  * entry
  */
  public function isFlagged()
  {
    return $this->db->where('copied_entry_id', $this->id)->where('resolved is null', null)->count_all_results('complaints') > 0;
  }

  /**
   * This function returns a random entry from the projects that are
   * elibigle for marketing
   */
  public static function randomEntry()
  {
    $ci = &get_instance();
    $entry = $ci->load->model_temp('entry', true);
    $single_entry = $ci->db->select('dt_entries.*')->from('dt_entries')->join('mkt_metadata_contest', 'dt_entries.project_id = mkt_metadata_contest.contest_id')->where('dt_entries.is_winner', 1)->order_by('dt_entries.id DESC')->limit(1)->get()->row();
    $entry->load( $single_entry );
    return $entry;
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
    // Entries may have the visibility flag set, but this flag may not
    // be used indepently.  Always join with the parent and only show if
    // all of this flag AND the parent's visiblity flag AND the parent's
    // auth_required are not 0.
    return ($this->deleted || $this->withdrawn || $this->old_withdrawn) ? 0 : 1;
  }

  /**
   * return deleted flag
   *
   * @return int (0|1)
   */
  public function project_get_deleted()
  {
    return ($this->deleted || $this->withdrawn || $this->old_withdrawn) ? 1 : 0;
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
   * @return  int
   */
  public function project_get_owner_id()
  {
    return $this->project()->owner_id;
  }

  /**
   * See superclass documentation.
   *
   * @return  int
   */
  public function project_get_parent_id()
  {
    return $this->project()->project_get_project_id();
  }

  /**
   * See superclass documentation.
   *
   * @return date
   */
  public function project_get_date()
  {
    return $this->date;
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
    // number of entries is always 1
    return 1;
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
    if( !$this->_ov->required( $this->project_id ) )
    {
      $this->session->set_validationmsg('Project is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->project_id ) )
    {
      $this->session->set_validationmsg('Invalid project');
      $valid = false;
    }
    if( !$this->_ov->required( $this->designer_id ) )
    {
      $this->session->set_validationmsg('Designer is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->designer_id ) )
    {
      $this->session->set_validationmsg('Invalid designer');
      $valid = false;
    }
    if( !$this->_ov->required( $this->number ) )
    {
      $this->session->set_validationmsg('Number is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->number ) )
    {
      $this->session->set_validationmsg('Invalid number');
      $valid = false;
    }
    /* if( !$this->_ov->required( $this->extension ) )
    {
      $this->session->set_validationmsg('Extension is required // if in idea contest, ignore this - david');
      // $valid = false; // idea contest uses this for some reason
    } */
    if( !$this->_ov->max_length( $this->extension, 4 ) )
    {
      $this->session->set_validationmsg('Extension cannot exceed max length of 4');
      $valid = false;
    }
    if( !$this->_ov->integer( $this->rating ) )
    {
      $this->session->set_validationmsg('Invalid rating');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->deleted ) )
    {
      $this->session->set_validationmsg('Invalid deletion status');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->private ) )
    {
      $this->session->set_validationmsg('Invalid privacy status');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->total_vote ) )
    {
      $this->session->set_validationmsg('Invalid total vote');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->featured ) )
    {
      $this->session->set_validationmsg('Invalid featured status');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->position ) )
    {
      $this->session->set_validationmsg('Invalid position');
      $valid = false;
    }
    if( !$this->_ov->required( $this->date ) )
    {
      $this->session->set_validationmsg('Date is required');
      $valid = false;
    }
    elseif( !$this->_ov->valid_datetime( $this->date ) )
    {
      $this->session->set_validationmsg('Invalid date');
      $valid = false;
    }
    return $valid;
  }

}
