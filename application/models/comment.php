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
  var $feedback;
  /** @var integer */
  var $deleted;
  /** @var integer */
  var $anonymous;
  /** @var integer */
  var $seen;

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

  static $_FEEDBACK_TYPE = array(
    'employer_to_site'        => 2,
    'freelancer_to_site'      => 4,
    'employer_to_freelancer'  => 3,
    'freelancer_to_employer'  => 5,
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
   * return a description of the feedback type
   *
   * @return string
   */
  public function feedbackDescription($type = null)
  {
    $self = $this;
    return $this->scache(__METHOD__, function($type) use ($self) {
      foreach ($self::$_FEEDBACK_TYPE as $desc => $key)
      {
        if ($type == $key)
        {
          return preg_replace('/_+/', ' ', $desc);
        }

      }

      return '';
    }, func_get_args());

  }

  /**
   * return a system project object or null
   *
   * @return object|null
   */
  public function getSystemProject()
  {
    if ((!$this->exists()) || empty($this->project_id))
    {
      return null;
    }

    $systemProject = $this->load->model_temp('SystemProject', true);
    $systemProject->read($this->project_id);
    return ($systemProject->exists()) ? $systemProject : null;
  }

  /**
   * count the number of comments for a system project id
   *
   * Optionally count the number of comments to a project by a user.
   * Specifically excludes feedback comments (just in case).
   *
   * Optionally specify a freelancer_id for those projects that define a
   * freelancer_id.
   *
   * @param mixed (integer|object)
   * @param mixed (integer|object)
   * @param mixed (integer|object)
   * @return integer
   */
  public static function countProjectComments($project_id, $user_id = null, $freelancer_id = null)
  {
    $ci = &get_instance();

    $project_id = (is_object($project_id) && ($project_id instanceof BaseProject)) ? $project_id->project_get_project_id() : (int)$project_id;
    $user_id = (is_object($user_id) && ($user_id instanceof HTW_User)) ? $user_id->id : (int)$user_id;
    $freelancer_id = (is_object($freelancer_id) && ($freelancer_id instanceof HTW_User)) ? $freelancer_id->id : (int)$freelancer_id;

    if (!empty($project_id))
    {
      $ci->db->where('project_id', $project_id);
    }

    if (!empty($user_id))
    {
      $ci->db->where('user_id', $user_id);
    }

    if (!empty($freelancer_id))
    {
      $ci->db->where('freelancer_id', $freelancer_id);
    }

    $ci->db->where('feedback', 0)->where('deleted', 0);
    $count = $ci->db->count_all_results('comments');
    return $count;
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
    $ci->db->select('users.user_name as commenter, users.email_address');
    return parent::get( $conditions, $order_by, $return_type );
  }

   /**
   * returns an array of comment objects for a design contest designer in a specified order of dates
   *
   * $this->project_id MUST be set before this function is called, but
   * it is not defined as a class variable.
   *
   * @param object $designer
   * @param array $order_by descending order of dates by default
   * @return array: stdObject
   */
  public function designs($designer, $order_by = array('comments.date'=>'desc'), $deleted = 0)
  {
    $ci = &get_instance();

    $project = $ci->load->model_temp('project', true);
    $project->read($this->project_id);

    $project_id = $project->project_get_project_id();

    $conditions = array(
      'project_id' => $project_id,
      'freelancer_id' => $designer->id,
      'feedback' => 0,
      'deleted' => 0,
    );

    if (empty($deleted))
    {
      $conditions['deleted'] = 0;
    }

    return $this->get($conditions, $order_by);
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
    $project_id = $project->project_get_project_id();

    $conditions = array(
      'project_id' => $project_id,
      'freelancer_id' => null,
      'feedback' => 0,
      'deleted' => 0,
    );

    return $this->get($conditions, $order_by);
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

    $job = $ci->load->model_temp('Job', true);
    $job->read($candidate->job_id);

    $project_id = $job->project_get_project_id();

    $condition = (empty($conditions)) ? array() : $conditions;
    $conditions['project_id'] = $project_id;
    $conditions['freelancer_id'] = $candidate->provider_id;
    $conditions['feedback'] = 0;
    $conditions['deleted'] = 0;

    if (!empty($limit))
    {
      $ci->db->limit($limit);
    }

    return $this->get($conditions, $order_by);
  }

  /**
   * Set the deleted flag on all comments for this application
   * Used to clear the interview when a freelancer withdraws and reapplies
   *
   * @param object $candidate
   */
  public function deleteApplicationComments($candidate)
  {
    $ci = &get_instance();

    $job = $ci->load->model_temp('Job', true);
    $job->read($candidate->job_id);
    $project_id = $job->project_get_project_id();

    $ci->db->where('project_id', $project_id);
    $ci->db->where('freelancer_id', $candidate->provider_id);
    $ci->db->update($this->_table, array('deleted' => 1));
  }

  public function newApplicationMessages($candidate, $user_id)
  {
    $ci = &get_instance();

    $job = $ci->load->model_temp('Job', true);
    $job->read($candidate->job_id);

    $project_id = $job->project_get_project_id();

    return $ci->db
      ->from('comments')
      ->where('project_id', $project_id)
      ->where('freelancer_id', $candidate->provider_id)
      ->where('feedback', 0)
      ->where('deleted', 0)
      ->where('seen', 0)
      ->where('user_id !=', $user_id)
      ->count_all_results();
  }

  public function setSeen($candidate, $user_id)
  {
    $ci = &get_instance();

    $job = $ci->load->model_temp('Job', true);
    $job->read($candidate->job_id);

    $project_id = $job->project_get_project_id();

    $ci->db
      ->where('project_id', $project_id)
      ->where('freelancer_id', $candidate->provider_id)
      ->where('seen', 0)
      ->where('user_id !=', $user_id)
      ->set('seen', 1)
      ->update('comments');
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
    $project_id = $entry->project_get_project_id();

    $conditions = array(
      'project_id' => $project_id,
      'freelancer_id' => $entry->designer_id,
      'feedback' => 0,
    );

    if (empty($deleted))
    {
      $conditions['deleted'] = 0;
    }

    return $this->get($conditions, $order_by);
  }

  /**
   * Returns the file corresponding to the comment.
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
   * adds a comment's data for a design contest designer
   *
   * @param integer $designer_id
   * @param integer $project_id
   */
  public function toDesigns($designer_id, $project_id)
  {
    $ci = &get_instance();
    $project = $ci->load->model_temp('project', true);
    $project->read($project_id);

    $this->project_id = $project->project_get_project_id();
    $this->freelancer_id = $designer_id;
    $this->save();
  }

  /**
   * adds a comment's data for a freelance candidate
   *
   * @param object $candidate
   */
  public function toApplication($candidate)
  {
    $ci = &get_instance();
    $job = $ci->load->model_temp('Job', true);
    $job->read($candidate->job_id);

    $this->project_id = $job->project_get_project_id();
    $this->freelancer_id = $candidate->provider_id;
    $this->save();
  }

   /**
   * adds a comment's data for a design contest project
   *
   * @param object $project
   */
  public function toProject($project)
  {
    $this->project_id = $project->project_get_project_id();
    $this->save();
  }

   /**
   * adds a comment's data for a job posting
   *
   * @param object $project
   */
  public function toJob($job, $isAnonymous=false)
  {
    $this->project_id = $job->project_get_project_id();
    $this->anonymous = ($isAnonymous) ? self::$_ANONYMOUS_COMMENT_STATUS['in_moderation'] : self::$_ANONYMOUS_COMMENT_STATUS['not_anonymous'];
    $this->save();
  }

  public function approveJobComment()
  {
    $this->anonymous = self::$_ANONYMOUS_COMMENT_STATUS['approved'];
    $this->save();
  }

  /**
   * adds a comment's data for a design contest winner
   *
   * @param object $winner
   */
  public function toWinner($entry)
  {
    $this->project_id = $entry->project_get_project_id();
    $this->freelancer_id = $entry->designer_id;
    $this->save();
  }

  /**
   * Returns the comments for a project winner or assignment object
   *
   * - $source is either a 'ProjectWinner' or 'Assignment' object.
   * - $user_type is either 'client' or 'provider'
   *
   * @param object
   * @param string $user_type : Must be set to 'provider' or 'client'
   * @return object
   */
  public static function feedbackComments($source, $user_type = 'client')
  {
    $ci = &get_instance();

    switch ($source->getClass())
    {
      case 'ProjectWinner' :
        $project_id = $source->project()->project_get_project_id();
        $freelancer_id = $source->entry()->designer_id;
        break;
      case 'Assignment' :
        $project_id = $source->project_get_project_id();
        $freelancer_id = $source->provider_id;
        break;
      default :
        return null;
    }

    // need to check $user_type first to avoid polluting $ci->db
    switch ($user_type)
    {
      case 'client' :
      case 'client_comments' :
        $ci->db->where('feedback', self::$_FEEDBACK_TYPE['freelancer_to_employer']);
        break;
      case 'provider' :
      case 'provider_comments' :
        $ci->db->where('feedback', self::$_FEEDBACK_TYPE['employer_to_freelancer']);
        break;
      default :
        return null;
    }

    $ci->db
      ->from('comments')
      ->where('project_id', $project_id)
      ->where('freelancer_id', $freelancer_id);

    return $ci->db->get()->row();
  }

  /**
   * helper for toProvider, toClient, and toSite
   *
   * Populate $this->project_id, and $this->freeelancer_id according to
   * $source.
   *
   * @param object
   */
  private function toFeedbackHelper($source)
  {
    switch ($source->getClass())
    {
      case 'ProjectWinner' :
        $this->project_id = $source->project()->project_get_project_id();
        $this->freelancer_id = $source->entry()->designer_id;
        break;
      case 'Assignment' :
        $this->project_id = $source->project_get_project_id();
        $this->freelancer_id = $source->provider_id;
        break;
      default :
        $this->project_id = null;
        $this->freelancer_id = null;
        break;
    }

  }

  /**
   * adds a comment's data for a provider
   *
   * @param object
   */
  public function toProvider($source)
  {
    $this->toFeedbackHelper($source);
    $this->feedback = self::$_FEEDBACK_TYPE['employer_to_freelancer'];
    $this->save();
  }

  /**
   * adds a comment's data for a client
   *
   * @param object
   */
  public function toClient($source)
  {
    $this->toFeedbackHelper($source);
    $this->feedback = self::$_FEEDBACK_TYPE['freelancer_to_employer'];
    $this->save();
  }

  /**
   * adds a comment's data for a site
   *
   * @param object
   */
  public function toSite($source)
  {
    $this->toFeedbackHelper($source);
    $this->feedback = ($this->freelancer_id == $this->user_id) ? self::$_FEEDBACK_TYPE['freelancer_to_site'] : self::$_FEEDBACK_TYPE['employer_to_site'];
    $this->save();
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
   *
   * Returns the result of save()
   *
   * @return bool
   */
  public function delete()
  {
    $this->deleted = 1;
    return $this->save();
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