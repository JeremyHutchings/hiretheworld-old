<?
/**
 * the entry model
 *
 * This class manages the table for dt_entries.
 *
 * @package Application
 * @subpackage Models
 */
class Entry extends BaseModel
{
  // db attributes;
  /** @var integer dt_entries id */
  var $id;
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
  var $private;
  /** @var integer */
  var $total_vote;
  /** @var integer */
  var $featured;
  /** @var integer */
  var $position;
  /** @var datetime */
  var $date;
  /** @var string */
  var $disclaimer;

  /** @var integer */
  var $group_id;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static integer */
  static $_PER_PAGE = 40;
  /** @var static integer */
  static $_PER_PAGE_CLOSED = 12;  // for closed contests
  /** @var static array */
  static $_SITES = array('hiretheworld'=>1, 'designtourney'=>2, 'freelance'=>3);

  static $_LOG_TYPES = array(
    'comment_to_designer'         => 51,    //Comment made to designer. Project id in message text
    'comment_to_owner'            => 52,    //Comment made to contest owner. Project id in message text
    'wrapup_comment_to_designer'  => 61,    //Comment made to winning designer during wrapup. Project id in message text
    'wrapup_comment_to_owner'     => 62,    //Comment made to owner during wrapup. Project id in message text
    'winner_selected'             => 210,   //A winning entry has been selected. Project id in message text
    'wrapup_files_uploaded'       => 220,   //Wrapup files have been uploaded. Project id in message text
    'wrapup_files_confirmed'      => 221,   //Employer has confirmed wrapup files. Project id in message text
    'wrapup_complete_client'      => 230,   //Wrapup is complete for the contest owner. Project id in message text (handled in projects controller)
    'wrapup_complete_provider'    => 231,   //Wrapup is complete for the contest winner. Project id in message text (handled in projects controller)
    'wrapup_complete_no_feedback' => 235    //Wrapup complete, prize below minimum, feedback not needed. Project id in message text (handled in projects controller)
  );

  /** dt_entries constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'dt_entries';
  }

  /**
   * intercept an entry save to update the related project
   */
  public function save()
  {
    if (parent::save())
    {
      // directly update SystemProject model
      $CI = & get_instance();

      $project = $CI->load->model_temp('Project', true);
      $project->read($this->project_id);
      $entries = $project->project_get_entries();
      $type = $project->project_get_type();

      $CI->load->model_only('SystemProject');
      SystemProject::update_job_entries($type, $this->project_id, $entries);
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
    $this->db->select('dt_entries.*, users.user_name as designer'.$extra_select)->join('users', 'users.id=dt_entries.designer_id')->join('dt_projects_winners', 'dt_projects_winners.entry_id=dt_entries.id', 'left');
    return parent::get( $conditions, $order_by, $return_type );
  }

  /**
   * Returns the next unused entry number for this entry's project.
   *
   * @return integer
   */
  public function number()
  {
    if(! is_numeric($this->number) )
    {
      $this->db->select_max('dt_entries.number')->from('dt_entries')->where(array('dt_entries.project_id'=>$this->project_id));
      $query = $this->db->get();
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
      if ( $this->project()->isType( 'dt_project' ) )
        $this->$index = $this->getRelatedModel( 'dt_user', 'designer_id' );
      if ( $this->project()->isType( 'idea_contest' ) )
        $this->$index = $this->getRelatedModel( 'it_user', 'designer_id' );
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
    $index = '_entry_rank_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $result = $this->db->select('dt_projects_winners.prize_rank')->from('dt_projects_winners')->where('entry_id = '.$this->id)->get();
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
   * @param integer $prize_rank
   */
  public function setWinner($prize_rank, $site = null, $type = null)
  {
    if (!isset($site))
      $site = 'designtourney';
    if (!isset($type))
      $type = 'design contest';

    $budgetType = $this->project()->budgetType();
    if ($this->isWinner() == 0){ //In case of a double-click or similar double-entry problem
      if( $this->project()->prize($prize_rank)->amount < $this->project()->minimumPrize() * $budgetType['prize_multiplier'] )
      {
        $this->db->insert('dt_projects_winners', array('project_id'=>$this->project_id, 'entry_id'=>$this->id, 'prize_rank'=>$prize_rank, 'confirmed'=>date('Y-m-d H:i:s')));
        $this->project()->payWinner($prize_rank, $site, $type);
      }
      else
      {
        $this->db->insert('dt_projects_winners', array('project_id'=>$this->project_id, 'entry_id'=>$this->id, 'prize_rank'=>$prize_rank));
      }
    }
    /*if( !$this->project()->professional and !$this->project()->private and $this->project()->featured )
    {
      $this->featured = 1;
      $this->save();
    }*/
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
   * Returns the prize rank of this entry, given that this entry has won.
   * Gives an error if this entry is not found in dt_projects_winners.
   *
   * @return integer
   *
   * @deprecated use rank() instead
   */
  public function prizeRank()
  {
    return $this->db->select('dt_projects_winners.prize_rank')->from('dt_projects_winners')->where(array('dt_projects_winners.entry_id'=>$this->id))->get()->row()->prize_rank;
  }

  /**
   * Takes in the original file, $original, creates and saves a thumbnail versions of it.
   *
   * @param string $original : The name of the original file
   */
  public function createThumb($original)
  {
    $CI = &get_instance();
    $CI->load->library('image_lib');
    $CI->load->library('s3');
    $CI->load->helper('file');


    $folder_path = pathinfo($original);

    /*$folder_path = explode('/', $original);
    array_pop($folder_path);
    $folder_path = implode('/', $folder_path);*/

    $thumb = $folder_path['dirname'].'/'.$folder_path['filename'].'_thumb.'.$folder_path['extension'];
    $wmthumb = $folder_path['dirname'].'/'.$folder_path['filename'].'_watermark_thumb.'.$folder_path['extension'];
    //$folder_path = $folder_path['dirname'];
    /*
    $thumb = explode('/', $original);
    $thumb = array_pop($thumb);
    $thumb = explode('.', $thumb);
    $thumb[0] = $thumb[0].'_thumb';
    $thumb = implode('.', $thumb);
    $thumb = $folder_path.'/'.$thumb;*/

    // Resizes image to 350px max on height or width while maintaining aspect ratio
    unset($config);
    $config['image_library'] = 'gd2';
    $config['quality'] = 100;
    $config['source_image'] = $original;
    $config['maintain_ratio'] = true;
    $config['new_image'] = $thumb;
    $config['width'] = 350;
    $config['height'] = 350;
    $CI->image_lib->clear();
    $CI->image_lib->initialize($config);
    $CI->image_lib->resize();

    // Overlays the resized image onto a blank background (350x350)
    unset($config);
    $config['quality'] = 100;
    $config['source_image'] = './application/files/entry.png';
    $config['wm_overlay_path'] = $thumb;
    $config['wm_opacity'] = 100;
    $config['wm_vrt_alignment'] = 'middle';
    $config['wm_hor_alignment'] = 'center';
    $config['new_image'] = $wmthumb;
    $CI->image_lib->clear();
    $CI->image_lib->initialize($config);
    $CI->image_lib->image_overlay();

    $contents = file_get_contents($wmthumb);
    if( $CI->s3->putObject($this->name(), $contents, $this->project()->thumbsBucket(), 'authenticated-read', get_mime_by_extension($thumb), null, true) )
    {
      unlink($thumb);
    }
    // Resizes the 350x350 thumbnail to 100x100 for entry ratings
    unset($config);
    $config['image_library'] = 'gd2';
    $config['quality'] = 85;
    $config['source_image'] = $wmthumb;
    $config['maintain_ratio'] = false;
    $config['new_image'] = $thumb;
    $config['width'] = 100;
    $config['height'] = 100;
    $CI->image_lib->clear();
    $CI->image_lib->initialize($config);
    $CI->image_lib->resize();

    // Final tmp file cleanup
    $contents = file_get_contents($thumb);
    if( $return = $CI->s3->putObject($this->name(), $contents, $this->project()->thumbsBucket('small' ), 'authenticated-read', get_mime_by_extension($thumb), null, true) )
    {
      unlink($thumb);
      unlink($wmthumb);
    }
  }

  /** Creates a portfolio item for this entry's user using the data from this entry.
   * This is done by grabbing the image from the server's entry bucket, temporarily saving the image, then saving it to the portfolio bucket on the server.
   */
  public function saveToPortfolio()
  {
    $CI = &get_instance();
    $CI->load->model('portfolio', 'portfolio', true);
    $CI->load->model('category', 'category', true);
    $CI->load->model('file');
    $CI->load->helper('file');
    $CI->load->library('s3');
    $CI->category->readByName('Design');

    $bucket = $this->project()->bucket(); // The bucket of entry file images
    $image = $this->s3->getObject($this->name(), $bucket); // Grabbing the image object from the s3 server
    file_put_contents('./application/tmp/'.$this->name(), $image); // Temporarily saves $image to './application/tmp/'.$this->name()

    $file_data['file_name'] = $this->name();
    $file_data['orig_name'] = $this->name();
    $file_data['full_path'] = './application/tmp/'.$this->name(); // The temporarily stored image
    $file_data['file_type'] = get_mime_by_extension('./application/tmp/'.$this->name());

    $this->portfolio->clear();
    /* TODO: If possible, save the portfolio item only if image file save succeeds.
      Currently, the image file saves after the portfolip item, as it requires its id as its source id */
    $this->portfolio->user_id = $this->designer()->id;
    $this->portfolio->title = $this->project()->name;
    $this->portfolio->category = $CI->category->id; // the 'Design' category
    $this->portfolio->description = 'The winning entry of the contest \''.$this->project()->name.'\', automatically added to portfolio upon winning.';
    $this->portfolio->url = site_url('designtourney/project/'.url_title($this->project()->name).'/entries/'.$this->project()->id);
    $this->portfolio->ddate = date('Y-m-d');
    $this->portfolio->save();
    $this->file->type = $this->file->type('pf')->id;
    $this->file->source_id = $this->portfolio->id;
    $this->file->save($file_data, true);
  }
  /**
   * Adds a watermark to the big image and small image files of this entry.
   *
   * @param string $type : Type of watermark to add to the file of this entry
   */
  public function watermark($type)
  {
    $CI = &get_instance();
    $CI->load->library('s3');
    $CI->load->helper('file');
    $bucket = $this->project()->thumbsBucket();
    $bucket_small = $this->project()->thumbsBucket('small');
    if($type == 'withdrawn')
      $watermark_url = 'withdrawn';
    else if ($type == 'non-guaranteed')
      $watermark_url = 'nonguaranteed';
    $image = $this->s3->getObject($this->name(), $bucket);
    file_put_contents('./application/tmp/'.$this->name(), $image);

    $config['image_library'] = 'gd2';
    $config['source_image'] = './application/tmp/'.$this->name();
    $config['wm_overlay_path'] = './application/files/' . $watermark_url . '.png';
    $config['wm_type'] = 'overlay';
    $config['wm_opacity'] = '100';
    $config['quality'] = 100;

    $CI->load->library('image_lib');
    $CI->image_lib->clear();
    $CI->image_lib->initialize($config);
    $CI->image_lib->watermark();

    $contents = file_get_contents('./application/tmp/'.$this->name());
    $filetype = get_mime_by_extension('./application/tmp/'.$this->name());
    $CI->s3->putObject($this->name(), $contents, $bucket, 'authenticated-read', $filetype, null, true);
    unlink('./application/tmp/'.$this->name());
    //small image//
    unset($config);
    $CI->image_lib->clear();
    $image = $CI->s3->getObject($this->name(), $bucket_small);
    file_put_contents('./application/tmp/'.$this->name(), $image);
    $config['source_image'] = './application/tmp/'.$this->name();
    $config['wm_overlay_path'] = './application/files/' . $watermark_url . '-small.png';
    $config['wm_type'] = 'overlay';
    $config['wm_opacity'] = '100';
    $config['quality'] = 100;
    $CI->image_lib->initialize($config);
    $CI->image_lib->watermark();

    $contents = file_get_contents('./application/tmp/'.$this->name());
    $CI->s3->putObject($this->name(), $contents, $bucket_small, 'authenticated-read', $filetype, null, true);
    //small image//
    unlink('./application/tmp/'.$this->name());
  }

  /**
   * Returns the project object this entry belongs to.
   *
   * @return Project Object
   */
  public function project()
  {
    $index = '_project_'.$this->project_id;
    $name = $index.'_model';
    if( !isset($this->_custom_vars[$index]) )
    {
      $CI = &get_instance();
      $CI->load->model('project', $name, true);
      $CI->$name->read( $this->project_id );
      $this->_custom_vars[$index] = true;
      $this->$index = $CI->$name;
    }
    return $this->$index;
  }

  /**
   * Repositions the file. If $removing is 'true', the entry position decreases by 1. Else, position increases by 1.
   *
   * @param boolean $removing : Default 'false'
   */
  public function reposition($removing = false)
  {
    if($removing == false)
    {
      $this->db->set('position', 'position+1', false);
    }
    else
    {
      $this->db->set('position', 'position-1', false);
    }
    $this->db->where(array('project_id'=>$this->project_id, 'rating'=>$this->rating, 'position >='=>$this->position, 'id !='=>$this->id));
    $this->db->update('dt_entries');
  }

  /**
   * Returns 'true' if this entry is a winner.
   *
   * @return boolean
   */
  public function isWinner()
  {
    $index = '_is_winner_'.$this->id.'_'.$this->project_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $result = $this->db->select('prize_rank')->from('dt_projects_winners')->where( array('entry_id'=>$this->id, 'project_id'=>$this->project_id) )->get();
      $this->_custom_vars[$index] = true;
      $this->$index = ($result->num_rows() == 1)? $result->row()->prize_rank: 0;
    }
    return $this->$index;

  }

  /**
   * Registers a vote (from a person with name $name) for this entry.
   *
   * @param string $name : The name of the person who votes for this entry
   * @param $vote @deprecated unused parameter
   */
  public function registerVote($name)
  {
    $this->db->insert('dt_entries_votes', array('name'=>$name, 'entry_id'=>$this->id) );
  }

  /**
   * Counts the number of votes this entry has received.
   *
   * @return integer
   */
  public function numberOfVotes()
  {
    $index = '_number_of_votes_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $result = $this->db->select('count(name) as total')->from('dt_entries_votes')->where( array('entry_id'=>$this->id) )->get();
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
    $index = '_voters_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $result = $this->db->select('name')->from('dt_entries_votes')->where( array('entry_id'=>$this->id) )->get();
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
    $total = $end - $start;
    $this->db->limit($total, $start);
    return $this->db->select('dt_entries.*')->from('dt_entries')->where( array('dt_entries.featured'=>1) )->order_by('id', 'desc')->get()->result();
  }

  public function winner()
  {
    $index = '_entry_winner_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('projectwinner', $name, true);
      $this->$index = $ci->$name->load( $this->db->where( array('entry_id'=>$this->id) )->get('dt_projects_winners')->row() );

      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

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
