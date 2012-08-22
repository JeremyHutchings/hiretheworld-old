<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the comment model
 *
 * This class manages the table of comments.
 *
 * @package Application
 * @subpackage Models
 * @todo verification of documentation
 */
class Comment extends BaseModel
{
  // db attributes;
  /** @var integer comment id */
  var $id;
  /** @var integer */
  var $thread_id;
  /** @var integer */
  var $parent_id;
  /** @var integer */
  var $project_id;
  /** @var integer */
  var $freelancer_id;
  /** @var integer */
  var $user_id;
  /** @var string */
  var $body;
  /** @var string */
  var $file;
  /** @var string */
  var $date;
  /** @var integer */
  var $deleted;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  static $_LOG_TYPES = array (
    'comment_to_designer'         => 51,    //Comment made to designer. Project id and entry id in message text
    'comment_to_owner'            => 52,    //Comment made to contest owner. Project id and entry id in message text
    'comment_reply'               => 53,    //Comment Reply.
    'wrapup_comment_to_designer'  => 61,    //Comment made to winning designer during wrapup. Project id and entry id in message text
    'wrapup_comment_to_owner'     => 62,    //Comment made to owner during wrapup. Project id and entry id in message text
    'comment_on_contest'          => 120,   //Contest has a public comment (not used yet)
    'chat_message'                => 140,   //A chat message has been sent. Check message text for job id, application id and sender id.
    'file_comment'                => 150,   //A comment with a file has been left outside of the workroom
    'file_comment_workroom'       => 160,   //A comment with a file has been left
    'assignment_comment'          => 170,   //A comment has been left on a contract. Job id, Assignment id and sender id in message text
    );

  static $_ANONYMOUS_COMMENT_STATUS = array(
    'not_anonymous'     => 0,
    'in_moderation'     => 1,
    'approved'          => 2
  );

  /**
   * calls parent constructor to construct a table named comments
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'comments';
  }

  /**
   * returns an array (of objects by default) of comments with specified conditions in a specified order of dates
   *
   * @param array $conditions
   * @param array $order_by descending order of dates by default
   * @param string $return_type 'object' (by default) or 'array'
   * @return array: stdObject (by default) or pure array
   */
  public function get($conditions, $order_by = array('comments.date'=>'desc'), $return_type = 'object')
  {
    $ci = &get_instance();

    $ci->db->join('users', 'users.id=comments.user_id');
    $ci->db->select('comments.*, users.user_name as commenter, users.email_address');
    return parent::get( $conditions, $order_by, $return_type );
  }

   /**
   * returns an array of comment objects for a design contest designer in a specified order of dates
   *
   * @param object $designer
   * @param array $order_by descending order of dates by default
   * @return array: stdObject
   */
  public function designs($designer, $order_by = array('comments.date'=>'desc'), $deleted = 0)
  {
    $ci = &get_instance();

    $ci->db->join('dt_designs_comments', 'dt_designs_comments.comment_id=comments.id');
    $conditions = array('dt_designs_comments.designer_id'=>$designer->id, 'dt_designs_comments.project_id'=>$this->project_id);
    if (empty($deleted))
    {
      $conditions['deleted'] = 0;
    }
    return $this->get( $conditions, $order_by );
  }

  /**
   * returns an array of comment objects for a design contest project in a specified order of dates
   *
   * @param object $project
   * @param array $order_by descending order of dates by default
   * @return array: stdObject
   */
  public function project($project, $order_by = array('comments.date'=>'desc'))
  {
    $ci = &get_instance();

    $ci->db->join('dt_projects_comments', 'dt_projects_comments.comment_id=comments.id');
    return $this->get( array('dt_projects_comments.project_id'=>$project->id, 'deleted'=>0), $order_by );
  }

  /**
   * returns an array of comment objects for a freelance candidate in a specified order of dates
   *
   * @param object $candidate
   * @param array $order_by ascending order of dates by default
   * @return array: stdObject
   */
  public function application($candidate, $order_by = array('comments.date'=>'asc'), $conditions = null, $limit = null)
  {
    $ci = &get_instance();

    $get_conditions = array(
      'fr_candidates_comments.job_id' => $candidate->job_id,
      'fr_candidates_comments.provider_id' => $candidate->provider_id,
      'deleted'=>0
    );

    // add any extra conditions
    if( is_array($conditions) )
      $get_conditions += $conditions;

    if( !empty($limit) )
      $ci->db->limit($limit);

    $ci->db->join('fr_candidates_comments', 'comment_id=comments.id');
    return $this->get( $get_conditions , $order_by );
  }

  public function newApplicationMessages($candidate, $user_id)
  {
    $ci = &get_instance();

    return $ci->db->select('count(*) cnt')
             ->where(array('fr_candidates_comments.job_id' => $candidate->job_id,
                           'fr_candidates_comments.provider_id' => $candidate->provider_id,
                           'deleted'=>0,
                           'fr_candidates_comments.seen'=> 0,
                           'comments.user_id !=' => $user_id))
             ->join('fr_candidates_comments', 'comment_id = comments.id')
             ->get('comments')->row()->cnt;
  }

  public function setSeen($candidate, $user_id)
  {
    $ci = &get_instance();

    $ci->db->where(array('fr_candidates_comments.job_id' => $candidate->job_id,
                           'fr_candidates_comments.provider_id' => $candidate->provider_id,
                           'fr_candidates_comments.seen'=> 0,
                           'comments.user_id != ' => $user_id))
             ->set('seen',1)
             ->update('(fr_candidates_comments JOIN comments ON fr_candidates_comments.comment_id = comments.id)');
  }

  /**
   * returns an array of comment objects for a design contest winner in a specified order of dates
   *
   * @param object $entry
   * @param array $order_by descending order of dates by default
   * @return array: stdObject
   */
  public function entry($entry, $order_by = array('comments.date'=>'desc'), $deleted = 0)
  {
    $ci = &get_instance();

    $conditions = array('dt_winners_comments.entry_id'=>$entry->id);
    if (empty($deleted))
    {
      $conditions['comments.deleted'] = 0;
    }

    $ci->db->join('dt_winners_comments', 'dt_winners_comments.comment_id=comments.id');
    return $this->get( $conditions, $order_by );
  }

  /**
   * Returns the comments for a project winner object; uses the dt_projects_winners, client_comments and provider_comments tables.
   *
   * @param {mixed} $source : either the id or the projectwinner object
   * @param string $user_type : Must be set to 'provider' or 'client'
   */
  public static function feedbackComments($source, $site, $user_type = 'client')
  {
    if (!isset($source)) return null;

    if (is_object($source)) $source_id = $source->id;
    else $source_id = $source;

    $ci = &get_instance();
    return $ci->db->join($user_type.'_comments', $user_type.'_comments.comment_id = comments.id')
              ->where($user_type.'_comments.source_id', $source_id)
              ->where($user_type.'_comments.site', $site)
              ->get('comments')->row();
  }

  /**
   * Returns the file corresponding to the job.
   * @param takes id of record in files table as parameter in order to delete a file, intially set to null @todo unverified
   *
   * @return $this->_custom_vars[$index] @todo unverified
   */
  public function files()
  {
    // if this job is not a populated object
    // return an empty array
    if( !$this->exists() )
      return array();
    $index = '_file_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $file = $ci->load->model_temp('file');
      $files = $file->get( array('source_id' => $this->id, 'type' => $file->type('cf')->id, 'deleted'=>0) );
      $this->_custom_vars[$index] = $files;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * returns an array with children comments
   * @return array
   */
  public function getChildren($deleted)
  {
    $ci = &get_instance();

    if (empty($deleted) )
    {
      $ci->db->where(array('comments.deleted'=> 0));
    }
    return $ci->db->where( array('thread_id'=>$this->id) )->order_by('date','asc')->get('comments')->result();
  }

   /**
   * adds a comment's data for a design contest designer into the dt_designs_comments table
   *
   * @param integer $designer_id
   * @param integer $project_id
   */
  public function toDesigns($designer_id, $project_id)
  {
    $ci = &get_instance();

    $this->save();
    $ci->db->insert( 'dt_designs_comments', array('comment_id'=>$this->id, 'designer_id'=>$designer_id, 'project_id'=>$project_id) );
  }

  /**
   * adds a comment's data for a freelance candidate into the fr_candidates_comments table
   *
   * @param object $candidate
   */
  public function toApplication($candidate)
  {
    $ci = &get_instance();

    $this->save();
    $ci->db->insert( 'fr_candidates_comments', array('comment_id'=>$this->id, 'job_id'=>$candidate->job_id, 'provider_id'=>$candidate->provider_id) );
  }

   /**
   * adds a comment's data for a design contest project into the dt_projects_comments table
   *
   * @param object $project
   */
  public function toProject($project)
  {
    $ci = &get_instance();

    $this->save();
    $ci->db->insert( 'dt_projects_comments', array('comment_id'=>$this->id, 'project_id'=>$project->id) );
  }

   /**
   * adds a comment's data for a job posting into the fr_job_comments table
   *
   * @param object $project
   */
  public function toJob($job, $isAnonymous=false)
  {
    $ci = &get_instance();

    $this->save();
    $values = array('comment_id'=>$this->id, 'job_id'=>$job->id);
    if($isAnonymous === true)
    {

      $values['anonymous'] = self::$_ANONYMOUS_COMMENT_STATUS['in_moderation'];
    }
    else
    {
      $values['anonymous'] = self::$_ANONYMOUS_COMMENT_STATUS['not_anonymous'];
    }

    $ci->db->insert( 'fr_job_comments', $values );
  }

  public function approveJobComment($job)
  {
    $ci->db->set(array('anonymous'=> self::$_ANONYMOUS_COMMENT_STATUS['approved']))->where(array('comment_id'=>$this->id, 'job_id'=> $job->id))->update('fr_job_comments');
  }

  /**
   * adds a comment's data for a design contest winner into the dt_winners_comments table
   *
   * @param object $winner
   */
  public function toWinner($winner)
  {
    $ci = &get_instance();

    $this->save();
    $ci->db->insert( 'dt_winners_comments', array('comment_id'=>$this->id, 'entry_id'=>$winner->id) );
  }

  /**
   * adds a comment's data for a provider into the provider_comments table
   *
   * @param integer $source_id
   * @param integer $site
   */
  public function toProvider($source_id, $site)
  {
    $ci = &get_instance();

    $this->save();
    $ci->db->insert('provider_comments', array('comment_id'=>$this->id, 'source_id'=>$source_id, 'site'=>$site));
  }

  /**
   * adds a comment's data for a client into the client_comments table
   *
   * @param integer $source_id
   * @param integer $site
   */
  public function toClient($source_id, $site)
  {
    $ci = &get_instance();

    $this->save();
    $ci->db->insert('client_comments', array('comment_id'=>$this->id, 'source_id'=>$source_id, 'site'=>$site));
  }

  /**
   * adds a comment's data for a site into the site_comments table
   *
   * @param integer $source_id
   * @param integer $site
   */
  public function toSite($source_id, $site)
  {
    $ci = &get_instance();

    $this->save();
    $ci->db->insert('site_comments', array('comment_id'=>$this->id, 'source_id'=>$source_id, 'site'=>$site));
  }

  /**
   * returns an instance of the user model object for the comment's author
   *
   * @return object
   */
  public function author()
  {
    return $this->getRelatedModel('htw_user', 'user_id');
  }

  /**
   * deletes the object
   */
  public function delete()
  {
    $this->deleted = 1;
    $this->save();
  }

  /**
   * Queries the database to return the comment timestamp as a Unix Timestamp
   *
   * @params void
   * @return string Unix Timestamp
   */

  function getUnixTime ()
  {
    $ci = &get_instance();

    $query = 'SELECT UNIX_TIMESTAMP(`date`) AS date FROM comments WHERE comments.id = ' . $this->id;
    return $ci->db->query($query)->row();
  }

  public function toVideo($entry)
  {
    $ci = &get_instance();

    $this->save();
    $ci->db->insert('vt_entries_comments', array('comment_id'=>$this->id, 'entry_id'=>$entry->id));
  }

  public function videos($entry, $order_by = array('comments.date'=>'desc'))
  {
    $ci = &get_instance();

    $ci->db->select('DATE_FORMAT(comments.date, \'%M %e, %Y\') as formatted_date', false);
    $ci->db->join('vt_entries_comments', 'vt_entries_comments.comment_id=comments.id');
    $ci->db->select('users.avatar_type, MD5(LOWER(users.email_address)) as gravatar_identifier, (users.user_type_id=3) as isAdmin');
    return $this->get( array('vt_entries_comments.entry_id'=>$entry->id, 'deleted'=>0), $order_by );
  }

  /**
   * Searches the comment body for all strings which are a number preceded with a hashtag (#), and returns the array containing them.
   *
   * @return array of strings
   */
  public function entry_numbers()
  {
    // the regular expression being searched evaulates to "# symbol + as many consecutive digits possible."
    if ( preg_match_all("/#([0-9]+)/", $this->body, $matches) )
    {
      /* $matches is a multidimensional array, the first position contains whole strings which the number with its hashtag, the second position only contains the substring which is just the numbers, which is why that's returned */
      return $matches[1];
    }

    return array();
  }

  /**
   * Searches the comment body for all strings which are a string (username) preceded with an At sign (@), and returns the array containing them.
   *
   * @return array of strings
   */
  public function usernames()
  {
    // the regular expression being searched evaluates to "@ symbol + as many characters possible before whitespace."
    if ( preg_match_all("/@([a-zA-Z0-9_-]+)/", $this->body, $matches) )
    {
      /* $matches is a multidimensional array, the first position contains whole strings which the username with its @, the second position only contains the substring which is just the username, which is why that's returned. */
      return $matches[1];
    }
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->user_id ) )
    {
      $this->session->set_validationmsg('User is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->user_id ) )
    {
      $this->session->set_validationmsg('Invalid user');
      $valid = false;
    }
    if( !$this->_ov->required( $this->body ) )
    {
      $this->session->set_validationmsg('Body required');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->file, 40 ) )
    {
      $this->session->set_validationmsg('File cannot exceed max length of 40');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime_not_required( $this->date ) )
    {
      $this->session->set_validationmsg('Invalid date');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->deleted ) )
    {
      $this->session->set_validationmsg('Unable to determine deletion status');
      $valid = false;
    }
    return $valid;
  }
}