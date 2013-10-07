<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/****************************************************************
 * also see RatingProxy as the SECOND class in this file
 ****************************************************************/

/**
 * the rating model
 *
 * This class manages the table for ratings.
 *
 * - providerRatings are left by employers for freelancers
 * - clientRatings are left by freelancers for employers
 * - siteRatings are left by employers or freelancers for the site
 *
 * @package Application
 * @subpackage Models
 */
class Rating extends BaseModel
{
  // db attributes;
  /** @var integer ratings id */
  var $id;
  /** @var string */
  var $name;
  /** @var integer */
  var $type;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static array */
  static $_TYPES = array('provider'=>1, 'site'=>2, 'client'=>3, 'user'=>0);
  static $_SITES = array('hiretheworld'=>1, 'designtourney'=>2, 'freelance'=>3, 'idea_contests'=>4);

  /** ratings constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'ratings';
  }

  /**
   * Returns rating criteria for providers.
   *
   * @return array : stdClass (ratings)
   */
  public static function provider()
  {
    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function() use ($self)
    {
      return get_instance()->db->where('type', $self::$_TYPES['provider'])->get($self->_table)->result();
    }, func_get_args());
  }

  /**
   * Returns rating criteria for clients.
   *
   * @return array : stdClass (ratings)
   */
  public static function client()
  {
    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function() use ($self)
    {
      return get_instance()->db->where('type', $self::$_TYPES['client'])->get($self->_table)->result();
    }, func_get_args());
  }

  /**
   * Returns rating criteria for the site.
   *
   * @return array : stdClass (ratings)
   */
  public static function site()
  {
    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function() use ($self)
    {
      return get_instance()->db->where('type', $self::$_TYPES['site'])->get($self->_table)->result();
    }, func_get_args());
  }

  /**
   * get site from source
   *
   * If $site is specified, return $site directly, else try to extract
   * the site id from $source.
   *
   * @param object
   * @return integer
   */
  public static function siteFromSource($source, $site = null)
  {
    $site = (isset(self::$_SITES[$site])) ? self::$_SITES[$site] : $site;
    if ((!empty($site)) || (!is_object($source)))
    {
      return $site;
    }

    switch (get_class($source))
    {
      case 'Job':
      case 'Assignment':
        return self::$_SITES['freelance'];
      case 'Project':
      case 'Entry':
      case 'ProjectWinner':
        return self::$_SITES['designtourney'];
    }

    return $site;
  }

  /**
   * Method performs average ratings calculation.
   *
   * @param boolean $grouped : If 'false', returns all the rating criterias separately. Default 'true'.
   * @param {mixed} $user
   * @param string $userType: 'client', 'cl', 'provider', 'pr', determines the user types
   * @param {mixed} $source : Filters by source, where source bould be winningEntry, assignment or 0 for everything (no filter when 0). Default 0.
   * @param (mixed) $project : project_id, job_id, or objects
   * @param (mixed) $site : id or string of the site (designtourney, idea_contests, viral, freelance)
   * $param boolean $enforce_rules : When 'true', it will only display ratings that have been given
   * $param boolean $getMax : internal flag used to determine the order of search results
   *
   * @return integer|float
   */
  public static function average($grouped, $user, $userType = null, $source = 0, $project = 0, $site = null, $enforce_rules = true, $getMax = false)
  {
    $user_id = (is_object($user)) ? $user->id : $user;
    $sourceId = (is_object($source)) ? $source->id : $source;
    $projectId = (is_object($project)) ? $project->id : $project;

    $site = self::siteFromSource($source, $site);

    // enforce !empty($site) if !empty($source)
    if ((!empty($source)) && empty($site))
    {
      error_log("no site provided for rating::average");

      $source = 0;
      $site = null;
    }

    if ($grouped)
    {
      $beg = "SUM(v.value*r.weight/20)/COUNT(v.value) value, SUM(5*r.weight/20)/COUNT(v.value) max_value,
        COUNT(*) as rating_count";
      $end = "";
    }
    else
    {
      $beg = "r.name, SUM(v.value)/COUNT(v.value) value,
        COUNT(*) as rating_count";
      $end = "GROUP BY r.id, r.name";
    }

    if ($enforce_rules) $end = "AND (DATEDIFF('".dbtime()."', v.date)>=7 or exists (SELECT * FROM `summary_rating` p where p.source_id=v.source_id and p.user_type!=v.user_type)) $end";
    if ($projectId) $end = "AND v.project_id = $projectId $end";
    if ($sourceId) $end = "AND v.source_id = $sourceId $end";
    if ($userType) $end = "AND v.user_type = '$userType' $end";
    if ($site) $end = "AND v.site = $site $end";

    $query = "
      SELECT $beg
        FROM ratings r
        JOIN summary_rating v ON r.id=v.rating_id
       WHERE v.user_id = $user_id $end";

    $ci = &get_instance();
    $ret = $ci->db->query($query)->result();

    if ($getMax)
    {
      return array('total' => $ret[0]->max_value, 'positive' => $ret[0]->value);
    }

    if ($grouped)
    {
      $ret = $ret[0]->value;
    }
    return $ret;
  }

  /**
   * returns detailed ratings for the user as a provider
   *
   * @param {mixed} $user: a user ID/object to check ratings for
   *
   * @return array: integer
   */
  public static function providerRatings($user)
  {
    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function($user) use ($self)
    {
      return $self::average(false, $user, 'pr');
    }, func_get_args());
  }

  /**
   * returns average rating for the user as a provider
   *
   * @param {mixed} $user: a user ID/object to check ratings for
   *
   * @return array: integer
   */
  public static function providerAverage($user)
  {
    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function($user) use ($self)
    {
      return $self::average(true, $user, 'pr');
    }, func_get_args());
  }

  /**
   * returns detailed ratings for the user as a client (employer)
   *
   * @param {mixed} $user: a user ID/object to check ratings for
   *
   * @return array: integer
   */
  public static function clientRatings($user)
  {
    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function($user) use ($self)
    {
      return $self::average(false, $user, 'cl');
    }, func_get_args());
  }

  /**
   * returns average rating for the user as a client (employer)
   *
   * @param {mixed} $user: a user ID/object to check ratings for
   *
   * @return array: integer
   */
  public static function clientAverage($user)
  {
    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function($user) use ($self)
    {
      return $self::average(true, $user, 'cl');
    }, func_get_args());
  }

  /**
   * returns average rating for the user
   *
   * @param {mixed} $user: a user ID/object to check ratings for
   *
   * @return array: integer
   */
  public static function overallAverage($user)
  {
    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function($user) use ($self)
    {
      return $self::average(false, $user);
    }, func_get_args());
  }

  /**
   * returns detailed ratings for the user
   *
   * @param {mixed} $user: a user ID/object to check ratings for
   *
   * @return array: integer
   */
  public static function overallRatings($user)
  {
    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function($user) use ($self)
    {
      return $self::average(false, $user);
    }, func_get_args());
  }

  /**
   * checks if a user has rated a project/assignment
   *
   * @param {mixed} $user: a user ID/object to check ratings for
   * @param {mixed} $source: a source ID/object to check ratings for
   *
   * @return boolean
   */
  public static function rated($user, $source, $site = null)
  {
    if
    (
      (is_object($user) && (!$user->exists())) ||
      (is_object($source) && (!$source->exists())) ||
      ((!is_object($source)) && empty($site))
    )
    {
      return false;
    }

    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function($user, $source) use ($self)
    {
      $ci = &get_instance();

      if (is_object($source))
      {
        switch ($source->getClass())
        {
          case 'Assignment':
          case 'ProjectWinner':
            $ci->db->where(array('source_id' => $source->getPK(), 'site' => $self::siteFromSource($source)));
            break;
          case 'Project':
            $ci->db->where(array('project_id' => $source->getPK(), 'site' => $self::$_SITES['designtourney']));
            break;
          default:
            error_log("invalid source object provided for rating::rated");
            return false;
        }

      }
      else
      {
        $site = (isset(self::$_SITES[$site])) ? self::$_SITES[$site] : $site;
        if (empty($site))
        {
          error_log("no site provided for rating::rated");
          $site = 0;
        }

        $ci->db->where(array('source_id' => $source, 'site' => $site));
      }

      $user_id = (is_object($user)) ? $user->id : $user;
      $ci->db->where('rated_by', $user_id);

      $ret = $ci->db->from('summary_rating')->count_all_results();

      return ($ret > 0);
    }, func_get_args());
  }

  /**
   * checks to see if a user has given site ratings associated with
   * $source
   *
   * @param mixed object|integer
   * @param object
   * @return boolean
   */
  public static function ratedSite($user, $source)
  {
    if
    (
      (is_object($user) && (!$user->exists())) ||
      (is_object($source) && (!$source->exists())) ||
      (!is_object($source))
    )
    {
      return false;
    }

    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function($user, $source) use ($self)
    {
      $ci = &get_instance();

      switch ($source->getClass())
      {
        case 'Assignment':
        case 'ProjectWinner':
          $ci->db->where(array('source_id' => $source->getPK(), 'site' => $self::siteFromSource($source)));
          break;
        default:
          error_log("invalid source object provided for rating::ratedSite");
          return false;
      }

      $user_id = (is_object($user)) ? $user->id : $user;
      $ci->db->where('user_id', $user_id);

      $ret = $ci->db->from('site_ratings')->count_all_results();

      return ($ret > 0);
    }, func_get_args());
  }

  /**
   * returns detailed ratings for a given user on a given source
   *
   * @param {mixed} $user: a user ID/object to check ratings for
   * @param {mixed} $source: a source object to check ratings for
   *
   * @return array: integer
   */
  public static function ratings($user, $source)
  {
    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function($user, $source) use ($self)
    {
      return $self::average(false, $user, null, $source, 0, null, false);
    }, func_get_args());
  }

  /**
   * returns groupped average rating for a given user on a given source
   *
   * @param {mixed} $user: a user ID/object to check ratings for
   * @param {mixed} $source: a source object to check ratings for
   *
   * @return array: integer
   */
  public static function score($user, $source, $project = null, $grouped = true)
  {
    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function($user, $source, $project = null, $grouped = true) use ($self)
    {
      return $self::average($grouped, $user, null, $source, $project);
    }, func_get_args());
  }

  /**
   * adds a rating's data for a provider into the provider_ratings table
   *
   * @param mixed object|integer
   * @param object
   * @param array
   */
  public static function rateFreelancer($user, $source, $ratings)
  {
    if
    (
      (is_object($source) && (!$source->exists())) ||
      (!is_object($source))
    )
    {
      return;
    }

    $ci = &get_instance();
    $site = self::siteFromSource($source);

    $res = $ci->db->get_where('provider_ratings', array('source_id'=>$source->id, 'site'=>$site));
    $resarray = $res->result();

    if (empty($resarray))
    {
      foreach($ratings as $key=>$value)
        $ci->db->insert( 'provider_ratings', array( 'source_id'=>$source->id, 'rating_id'=>$key, 'value'=>$value, 'date'=>dbtime(), 'site'=>$site ) );
    }
  }

  /**
   * adds a rating's data for a client into the client_ratings table
   *
   * @param mixed object|integer
   * @param object
   * @param array
   */
  public static function rateEmployer($user, $source, $ratings)
  {
    if
    (
      (is_object($source) && (!$source->exists())) ||
      (!is_object($source))
    )
    {
      return;
    }

    $ci = &get_instance();
    $site = self::siteFromSource($source);

    $res = $ci->db->get_where('client_ratings', array('source_id'=>$source->id, 'site'=>$site));
    $resarray = $res->result();

    if (empty($resarray))
    {
      foreach($ratings as $key=>$value)
        $ci->db->insert( 'client_ratings', array( 'source_id'=>$source->id, 'rating_id'=>$key, 'value'=>$value, 'date'=>dbtime(), 'site'=>$site ) );
    }
  }

  /**
   * adds a rating's data for a site into the corresponding table
   *
   * @param mixed object|integer
   * @param object
   * @param array
   */
  public static function rateSite($user, $source, $ratings)
  {
    if
    (
      (is_object($user) && (!$user->exists())) ||
      (is_object($source) && (!$source->exists())) ||
      (!is_object($source))
    )
    {
      return;
    }

    $ci = &get_instance();

    $user_id = (is_object($user)) ? $user->id : $user;
    $site = self::siteFromSource($source);

    foreach($ratings as $key=>$value)
    {
      $ci->db->insert( 'site_ratings', array( 'source_id'=>$source->id, 'rating_id'=>$key, 'value'=>$value, 'user_id'=>$user_id, 'date'=>dbtime(), 'site'=>$site ) );
    }
  }

  /**
   * Returns the number of projects a user has been rated for
   */
  public static function numberOfReviews($user)
  {
    $self = self::self(__CLASS__);
    return self::scache(__METHOD__, function($user) use ($self)
    {
      return get_instance()->db->select('count( distinct project_id ) as cnt')->from('summary_rating')->where('user_id', $user->id)->get()->row()->cnt;
    }, func_get_args());
  }

  /**
   * batch rating query
   *
   * $user_id is the id of the user we want to get ratings for.
   *
   * Takes an array of project ids.  Returns an array of objects keyed
   * by system project id:
   * - designer_id
   * - user_name
   * - score
   *   - name
   *   - value
   *   - rating count
   * - comment
   *
   * @param integer
   * @param array
   * @return array
   */
  public static function batch_ratings($user_id, $project_ids)
  {
    if (empty($project_ids))
    {
      return array();
    }

    $ci = &get_instance();

    $user_id = (int)$user_id;
    $project_ids = sanitize_integer_array($project_ids);
    $project_id_str = implode(',', $project_ids);

    // comments
    $query = "
      SELECT
        p.project_id,
        c.freelancer_id AS designer_id,
        u.user_name,
        c.body AS comment

      FROM projects AS p
      INNER JOIN comments AS c ON p.project_id = c.project_id AND c.feedback IN (3, 5) AND (p.project_owner_id = {$user_id} OR c.freelancer_id = {$user_id}) AND c.user_id != {$user_id}
      INNER JOIN users AS u ON c.freelancer_id = u.id
      WHERE p.project_id IN ({$project_id_str});
    ";

    $batch_comments = $ci->db->query($query)->result();
    $comments = array();
    foreach ($batch_comments as $comment)
    {
      $comments[$comment->project_id] = $comment;
    }

    // ratings
    $query = "
      SELECT p.project_id, e.designer_id, u.user_name, AVG(r.value) AS value, COUNT(*) AS rating_count, label.name, 'cl' AS left_by
      FROM projects AS p
      INNER JOIN dt_projects_winners AS w ON p.project_job_id = w.project_id AND p.project_type = 2
      INNER JOIN dt_entries AS e ON w.entry_id = e.id
      INNER JOIN users AS u ON e.designer_id = u.id
      INNER JOIN client_ratings AS r ON w.id = r.source_id
      INNER JOIN ratings AS label ON r.rating_id = label.id
      WHERE p.project_id IN ({$project_id_str}) AND p.project_owner_id != {$user_id}
      GROUP BY p.project_id, r.rating_id

      UNION

      SELECT p.project_id, e.designer_id, u.user_name, AVG(r.value) AS value, COUNT(*) AS rating_count, label.name, 'pr' AS left_by
      FROM projects AS p
      INNER JOIN dt_projects_winners AS w ON p.project_job_id = w.project_id AND p.project_type = 2
      INNER JOIN dt_entries AS e ON w.entry_id = e.id
      INNER JOIN users AS u ON e.designer_id = u.id
      INNER JOIN provider_ratings AS r ON w.id = r.source_id
      INNER JOIN ratings AS label ON r.rating_id = label.id
      WHERE p.project_id IN ({$project_id_str}) AND p.project_owner_id = {$user_id}
      GROUP BY p.project_id, r.rating_id

      UNION

      SELECT p.project_id, p.project_freelancer_id as designer_id, u.user_name, r.value, 1 AS rating_count, label.name, 'cl' AS left_by
      FROM projects AS p
      INNER JOIN users AS u ON p.project_freelancer_id = u.id
      INNER JOIN client_ratings AS r ON p.project_job_id = r.source_id AND r.site = 3
      INNER JOIN ratings AS label ON r.rating_id = label.id
      WHERE p.project_id IN ({$project_id_str}) AND p.project_owner_id != {$user_id}

      UNION

      SELECT p.project_id, p.project_freelancer_id as designer_id, u.user_name, r.value, 1 AS rating_count, label.name, 'pr' AS left_by
      FROM projects AS p
      INNER JOIN users AS u ON p.project_freelancer_id = u.id
      INNER JOIN provider_ratings AS r ON p.project_job_id = r.source_id AND r.site = 3
      INNER JOIN ratings AS label ON r.rating_id = label.id
      WHERE p.project_id IN ({$project_id_str}) AND p.project_owner_id = {$user_id};
    ";

    $batch_ratings = $ci->db->query($query)->result();
    $ratings = array();
    foreach ($batch_ratings as $rating)
    {
      $ratings[$rating->project_id][] = $rating;
    }

    // assemble return object
    $ret = array();
    foreach ($project_ids as $project_id)
    {
      $ret[$project_id] = (object)array(
        'designer_id' => 0,
        'user_name' => '',
        'score' => array(),
        'comment' => '',
      );

      if (isset($comments[$project_id]))
      {
        $ret[$project_id]->designer_id = $comments[$project_id]->designer_id;
        $ret[$project_id]->user_name = $comments[$project_id]->user_name;
        $ret[$project_id]->comment = $comments[$project_id]->comment;
      }

      if (isset($ratings[$project_id]))
      {
        $ret[$project_id]->designer_id = $ratings[$project_id][0]->designer_id;
        $ret[$project_id]->user_name = $ratings[$project_id][0]->user_name;
        $ret[$project_id]->score = $ratings[$project_id];
      }

    }

    return $ret;
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->name ) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->name, 50) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 50');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->weight) )
    {
      $this->session->set_validationmsg('Invalid weight');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->type) )
    {
      $this->session->set_validationmsg('Type is required');
      $valid = false;
    }
    return $valid;
  }
}

/****************************************************************
 * Rating Proxy
 ****************************************************************/

/**
 * rating proxy
 *
 * This class proxies calls to the rating model to make rating calls
 * more clear.  It also allows us to make calls using the same function
 * names as expected.
 *
 * Initializing classes should set the $source object through the
 * constructor, and future calls will use the stored $source.
 *
 * RatingProxyRestricted only supports method ratedBy
 *
 * @package Application
 * @subpackage STANDARD-CLASS!
 */
class RatingProxyRestricted
{
  protected $_source;

  public function __construct($source)
  {
    $this->_source = $source;
  }

  /**
   * determines whether this object has been rated by $user
   *
   * If $type is 'site', return if there is a site rating given by the
   * $user associated with this object.
   *
   * @param mixed object|integer
   * @param string
   * @access public
   * @return bolean
   */
  public function ratedBy($user, $type = 'user')
  {
    switch ($type)
    {
      case 'user' :
        return Rating::rated($user, $this->_source);
      case 'site' :
        return Rating::ratedSite($user, $this->_source);
        break;
      default :
        return false;
    }

  }

}

class RatingProxy extends RatingProxyRestricted
{
  public function __construct($source)
  {
    parent::__construct($source);
  }

  /**
   * rate the freelancer
   *
   * Store $ratings for freelancer from $user for this object.
   *
   * @param mixed object|integer
   * @param array
   */
  public function rateFreelancer($ratings)
  {
    Rating::rateFreelancer(null, $this->_source, $ratings);
  }

  /**
   * rate the employer
   *
   * Store $ratings for freelancer from $user for this object.
   *
   * @param mixed object|integer
   * @param array
   */
  public function rateEmployer($ratings)
  {
    Rating::rateEmployer(null, $this->_source, $ratings);
  }

  /**
   * rate the site
   *
   * Store $ratings for the site from $user for this object.  $user is
   * the user providing ratings to the site.
   *
   * @param mixed object|integer
   * @param array
   */
  public function rateSite($user, $ratings)
  {
    Rating::rateSite($user, $this->_source, $ratings);
  }

}
