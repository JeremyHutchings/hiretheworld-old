<?
/**
 * the rating model
 *
 * This class manages the table for ratings.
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
   * @return array : stdClaass (ratings)
   */
  public function provider()
  {
    return $this->db->where('type = '.self::$_TYPES['provider'])->get($this->_table)->result();
  }

  /**
   * Returns rating criteria for clients.
   *
   * @return array : stdClaass (ratings)
   */
  public function client()
  {
    return $this->db->where('type = '.self::$_TYPES['client'])->get($this->_table)->result();
  }

  /**
   * Returns rating criteria for the site.
   *
   * @return array : stdClaass (ratings)
   */
  public function site()
  {
    return $this->db->where('type = '.self::$_TYPES['site'])->get($this->_table)->result();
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
    if (is_object($user)) $user_id = $user->id;
    else $user_id = $user;

    if (is_object($source)) $sourceId = $source->id;
    else $sourceId = $source;

    if (is_object($project)) $projectId = $project->id;
    else $projectId = $project;

    if (!$site && is_object($source))
    {
      switch( get_class($source) )
      {
        case 'Job':
        case 'Assignment':
          $site = self::$_SITES['freelance'];
          break;
        case 'Project':
        case 'Entry':
        case 'ProjectWinner':
          $site = self::$_SITES['designtourney'];
          break;
      }
    }

    if ($grouped)
    {
      $beg = "SUM(v.value*r.weight*v.project_weight/20)/SUM(v.project_weight) value, SUM(5*r.weight*v.project_weight/20)/SUM(v.project_weight) max_value,
        COUNT(*) as rating_count";
      $end = "";
    }
    else
    {
      $beg = "r.name, SUM(v.value*v.project_weight)/SUM(v.project_weight) value,
        COUNT(*) as rating_count";
      $end = "GROUP BY r.id, r.name";
    }

    if ($enforce_rules) $end = "AND (DATEDIFF(NOW(), v.date)>=7 or exists (SELECT * FROM `summary_rating` p where p.source_id=v.source_id and p.user_type!=v.user_type)) $end";
    if ($projectId) $end = "AND v.project_id = $projectId $end";
    if ($sourceId) $end = "AND v.source_id = $sourceId $end";
    if ($userType) $end = "AND v.user_type = '$userType' $end";
    if ($site) $end = "AND v.site = $site $end";

    $query = "
      SELECT $beg
        FROM ratings r
        JOIN summary_rating v ON r.id=v.rating_id
       WHERE v.user_id = $user_id $end";

    $CI = &get_instance();
    $ret = $CI->db->query($query)->result();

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
    return self::average(false, $user, 'pr');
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
    return self::average(true, $user, 'pr');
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
    return self::average(false, $user, 'cl');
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
    return self::average(true, $user, 'cl');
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
    return self::average(false, $user);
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
    return self::average(false, $user);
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
    if (is_object($user)) $user_id = $user->id;
    else $user_id = $user;

    if (isset(self::$_SITES[$site])) $site = self::$_SITES[$site];
    
    $CI = &get_instance();
    $CI->db->select('count(*) cnt')->where('rated_by = '.$user_id);
    
    if (is_object($source))
    {      
      switch( get_class($source) )
      {
        case 'Assignment':
          $CI->db->where(array('source_id' => $source->getPK(), 'site' => self::$_SITES['freelance']));
          break;
        case 'ProjectWinner':
          $CI->db->where(array('source_id' => $source->getPK(), 'site' => self::$_SITES['designtourney']));
          break;
        case 'Project':  
          $CI->db->where(array('project_id' => $source->getPK(), 'site' => self::$_SITES['designtourney']));      
          break;
      }
    }
    else
      $CI->db->where(array('source_id' => $source, 'site' => $site));
    
    $ret = $CI->db->get('summary_rating')->row()->cnt;

    return $ret>0;
  }

  /**
   * returns detailed ratings for a given user on a given source
   *
   * @param {mixed} $user: a user ID/object to check ratings for
   * @param {mixed} $source: a source ID/object to check ratings for
   *
   * @return array: integer
   */
  public static function ratings($user, $source)
  {
    return self::average(false, $user, null, $source, 0, null, false);
  }

  /**
   * returns groupped average rating for a given user on a given source
   *
   * @param {mixed} $user: a user ID/object to check ratings for
   * @param {mixed} $source: a source ID/object to check ratings for
   *
   * @return array: integer
   */
  public static function score($user, $source, $project = null, $grouped = true)
  {
    return self::average($grouped, $user, null, $source, $project);
  }

  /**
   * Returns an array of feedback information for displaying on the profile/feedback pages, used on profile-employer and profile-provider-feedback pages.
   *
   * @param object $user : the user object, used to calculate the score
   * @param object $project : either a job or project object
   * @param string $site : either 'job' or 'contest'
   *
   * @return array $ratings : This array will hold stdObjects containing 'score' and 'comment', which are used to populate the feedback on the page.
   */
  public function feedback($user, $project, $site, $grouped)
  {
    $ratings = array();
    if ($user->owns($project)) $user_type = 'client';
    else $user_type = 'provider';
    switch ($site)
    {
      case 'job':
        if (isset($project->id))
        {
          $CI = &get_instance();
          $CI->load->model('comment', 'comment', true);

          $rating->score = self::score($user, $project, false, $grouped);
          $rating->comment = $CI->comment->feedbackComments($project->id, $user_type);

          if (is_object($rating->comment)) $rating->comment = $rating->comment->body;
          else $rating->comment = null;

          $ratings[] = $rating;
          unset($rating);
        }
        if ( count($ratings) < 1) // If no one has been hired for the job, this brings up an empty feedback display
        {
          $rating->score = 0;
          $ratings[] = $rating;
          unset($rating);
        }
      break;
      case 'contest':
        $CI = &get_instance();
        $CI->load->model('comment', 'comment', true);
        foreach($project->winners() as $source)
        {
          $this->load->model('projectwinner', 'projectwinner', true);
          $this->projectwinner->read($source->id);

          if ($user_type == 'client' or ($user->owns($this->projectwinner->entry())) ) // This is to filter out entries that do not belong to the provider from showing up
          {
            $rating->designer_id = $this->projectwinner->entry()->designer_id;
            $rating->score = self::score($user, $source, false, $grouped);
            $rating->comment = $CI->comment->feedbackComments($source->id, $user_type);

            if (is_object($rating->comment)) $rating->comment = $rating->comment->body; // extracting the comment string from the comment object
            else $rating->comment = null; // if it is not an object, then there is no comments for this rating, so return null

            /*
               if the current stdClass object $rating..
               1. has a score bigger than 0 and the designer is already in the array, this means that a previous feedback entry has been added for this designer. Since the designer can only have one rating, the previous $rating in the array must have a score of 0, so replace it.
               2. if the score is bigger than 0 and the designer is not in the array, it should be added to the $ratings array.
               3. if the score is 0, but the designer is not in the array, then $rating should be added to the $ratings array as a placeholder for this designer.
            */
            $designer_pos = self::designer_array_search($rating->designer_id, $ratings);
            if (($rating->score > 0) and ($designer_pos !== false)) // case 1
              $ratings[$designer_pos] = $rating;
            else if ($designer_pos === false) // case 2 and 3
              $ratings[] = $rating;
            unset($rating);
          }
        }
        if ( count($ratings) < 1) // If winners have not been chosen
        {
          $rating->score = 0; // Sets a 0-scored rating
          $ratings[] = $rating; // Set one feedback display for each prize
          unset($rating);
        }
      break;
    }
    return $ratings;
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
    if (!empty($designer_id) and !empty($ratings))
    {
      for ($i=0; $i<count($ratings); $i++)
      {
        if ($designer_id == $ratings[$i]->designer_id) return $i;
      }
    }
    return false;
  }

  /**
   * Returns the grouped average rating for a given user on a given project
   *
   * @param {mixed} $user: a user ID/object to check ratings for
   * @param {mixed} $source: a source ID/object to check ratings for
   *
   * @return array: integer
   */
  public static function projectScore($user, $project)
  {
    return self::average(true, $user, null, null, $project);
  }

  /**
   * adds a rating's data for a provider into the provider_ratings table
   *
   * @param object $rating
   */
  public function rateProvider($source_id, $user_id, $site, $ratings)
  {
    foreach($ratings as $key=>$value)
      $this->db->insert( 'provider_ratings', array( 'source_id'=>$source_id, 'rating_id'=>$key, 'value'=>$value, 'date'=>date('Y-m-d H:i:s'), 'site'=>$site ) );

    $wr = self::ratingWeight($user_id, 'pr');
    $this->db->where('id ='.$user_id);
    $this->db->update('users', array('rating_weight_provider'=>$wr['weight'], 'rating_provider'=>$wr['rating']));
 }

  /**
   * adds a rating's data for a client into the client_ratings table
   *
   * @param object $rating
   */
  public function rateClient($source_id, $user_id, $site, $ratings)
  {
    foreach($ratings as $key=>$value)
      $this->db->insert( 'client_ratings', array( 'source_id'=>$source_id, 'rating_id'=>$key, 'value'=>$value, 'date'=>date('Y-m-d H:i:s'), 'site'=>$site ) );

    $wr = self::ratingWeight($user_id, 'cl');
    $this->db->where('id ='.$user_id);
    $this->db->update('users', array('rating_weight_client'=>$wr['weight'], 'rating_client'=>$wr['rating']));
  }

  /**
   * Some math for correct sorting by rating
   */
  public static function ratingWeight($user, $userType, $power = 0.25)
  {
    $res = self::average(true, $user, $userType, 0, 0, null, false, true);
    $total = $res['total'];
    $positive = $res['positive'];

    return array('weight' => self::calculateWeight($total, $positive, $power), 'rating' => $res['positive']);
  }

  public static function calculateWeight($total, $positive, $power = 0.25)
  {
    if ($total == 0) return 0;

    $z = self::pnormaldist(1-$power/2, 0, 1);
    $p = 1.0 * $positive / $total;
    $s = ($p + $z*$z/(2*$total) - $z * sqrt(($p*(1-$p)+$z*$z/(4*$total))/$total))/(1+$z*$z/$total);

    return $s;
  }

  public static function pnormaldist($qn)
  {
    $b = array(
      1.570796288, 0.03706987906, -0.8364353589e-3,
      -0.2250947176e-3, 0.6841218299e-5, 0.5824238515e-5,
      -0.104527497e-5, 0.8360937017e-7, -0.3231081277e-8,
      0.3657763036e-10, 0.6936233982e-12);

    if ($qn < 0.0 || 1.0 < $qn)
      return 0.0;

    if ($qn == 0.5)
      return 0.0;

    $w1 = $qn;

    if ($qn > 0.5)
      $w1 = 1.0 - $w1;

    $w3 = - log(4.0 * $w1 * (1.0 - $w1));
    $w1 = $b[0];

    for ($i = 1;$i <= 10; $i++)
      $w1 += $b[$i] * pow($w3, $i);

    if ($qn > 0.5)
      return sqrt($w1 * $w3);

    return - sqrt($w1 * $w3);
  }

  /**
   * adds a rating's data for a site into the corresponding table
   *
   * @param object $source
   * @param array $ratings
   * @param integer $site
   */
  function rateSite($source, $ratings, $site)
  {
    $ci = &get_instance();

    foreach($ratings as $key=>$value)
    {
      $this->db->insert( 'site_ratings', array( 'source_id'=>$source->id, 'rating_id'=>$key, 'value'=>$value, 'user_id'=>$ci->auth_user->id, 'date'=>date('Y-m-d H:i:s'), 'site'=>$site ) );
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
