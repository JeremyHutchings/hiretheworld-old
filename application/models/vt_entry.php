<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class VT_Entry extends BaseModel
{
  var $id;
  var $user_id;
  var $contest_id;
  var $title;
  var $description;
  var $image;
  var $identifier;
  var $genre_id;
  var $rating_id;
  var $response_id;
  var $status;
  var $reason;
  var $rating;
  var $social_cap;
  var $date;

  var $_table;

  static $_FILES_BUCKET = 'vt-entries-thumbnails';
  static $_POINT_TYPES =
    array(
      array(
        'id'=>1,
        'name'=>'view',
        'multiplier'=>10,
        'hasRank'=>true
      ),
      array(
        'id'=>2,
        'name'=>'social',
        'multiplier'=>2,
        'hasRank'=>true
      ),
      array(
        'id'=>3,
        'name'=>'feedback',
        'multiplier'=>2,
        'hasRank'=>true
      ),
      array(
        'id'=>4,
        'name'=>'voter',
        'multiplier'=>null,
        'hasRank'=>false
      ),
      array(
        'id'=>5,
        'name'=>'client_bonus',
        'multiplier'=>null,
        'hasRank'=>true
      ),
      array(
        'id'=>6,
        'name'=>'total',
        'multiplier'=>null,
        'hasRank'=>true
      )
    );
  static $_STATUS = array(
    array(
      'id'=>1,
      'name'=>'queued',
      'message'=>'This entry is in the queue for approval. Once the client has approved the video, it will go live and the analytics will begin tracking. Good luck!'),
    array(
      'id'=>2,
      'name'=>'approved',
      'message'=>'Your entry has been approved by the employer!'),
    array(
      'id'=>3,
      'name'=>'rejected',
      'message'=>'This entry has been disapproved for the following reason:'),
    array(
      'id'=>4,
      'name'=>'withdrawn',
      'message'=>'This entry has been withdrawn from the contest and the anlaytics have stopped tracking.'),
    array(
      'id'=>5,
      'name'=>'processing',
      'message'=>'This entry has been uploaded and is being processed. It will become available within 15 minutes'),
    array(
      'id'=>6,
      'name'=>'failed',
      'message'=>'This entry failed to upload properly.'),
    array(
      'id'=>7,
      'name'=>'uploading',
      'message'=>'This video is currently being uploaded.')
    );
  static $_RESPONSE = array(
    array(
      'id'=>1,
      'title'=>'Contest Brief Noncompliance',
      'body'=>'Specific instructions mentioned in the contest brief were not followed.'),
    array(
      'id'=>2,
      'title'=>'Misleading Information',
      'body'=>'Information within the video is incorrect, confusing, or misleading.'),
    array(
      'id'=>3,
      'title'=>'Inappropriate Content',
      'body'=>'')
    );
  static $_BONUS_TYPE = array('view'=>1, 'social'=>2, 'feedback'=>3);
  static $_SOURCE_TYPES = array(
    array('id'=>1, 'source'=>'other', 'action'=>'saveClickThru', 'parents'=>array(), 'view_multiplier'=>0, 'hasURL'=>true),
    array('id'=>2, 'source'=>'facebook.com', 'action'=>'toYoutube', 'parents'=>array('social', 'view'), 'view_multiplier'=>1.5, 'hasURL'=>true),
    array('id'=>3, 'source'=>'hiretheworld.com', 'action'=>null, 'parents'=>array('view'), 'view_multiplier'=>1.5, 'hasURL'=>false),
    array('id'=>4, 'source'=>'twitter.com', 'action'=>null, 'parents'=>array('social'), 'view_multiplier'=>0, 'hasURL'=>false),
    array('id'=>5, 'source'=>'linkedin.com', 'action'=>null, 'parents'=>array('social'), 'view_multiplier'=>0, 'hasURL'=>false),
    array('id'=>6, 'source'=>'digg.com', 'action'=>null, 'parents'=>array('feedback'), 'view_multiplier'=>0, 'hasURL'=>false),
    array('id'=>7, 'source'=>'reddit.com', 'action'=>null, 'parents'=>array('feedback'), 'view_multiplier'=>0, 'hasURL'=>false),
    array('id'=>8, 'source'=>'stumbleupon.com', 'action'=>null, 'parents'=>array('feedback'), 'view_multiplier'=>0, 'hasURL'=>false),
    array('id'=>9, 'source'=>'email', 'action'=>'saveClickThru', 'parents'=>array(), 'view_multiplier'=>0, 'hasURL'=>false),
    array('id'=>10, 'source'=>'votes', 'action'=>null, 'parents'=>array('feedback'), 'view_multiplier'=>0, 'hasURL'=>false)
  );

  static $_SHARE_URL = 'share-video/(:video-title)/(:contest-id)/(:share-type)/(:video-identifier)';

  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_entries';
  }

  /**
   * intercept an entry save to update the related project
   */
  public function save()
  {
    if (parent::save())
    {
      // directly update SystemProject model
      $entries = $this->contest()->project_get_entries();

      $ci = &get_instance();
      $ci->load->model_only('SystemProject');
      SystemProject::update_job_entries($ci->config->item('sites')->viral_contests, $this->contest_id, $entries);
    }

  }

  public function date($format='F j, Y h:i:sa')
  {
    return date($format, strtotime($this->date));
  }

  public function points($type, $start_date, $end_date, $source='total')
  {
    if( $source != 'total' )
      $source_id = $source->id;
    else
      $source_id = $source;
    $index = '_analytics_'.$type.'_'.$start_date.'_'.$end_date.'_'.$this->id.'_'.$source_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      switch($type)
      {
        case 'total':
          $this->$index = $this->points('view', $start_date, $end_date, $source);
          $this->$index += $this->points('social', $start_date, $end_date, $source);
          $this->$index += $this->points('feedback', $start_date, $end_date, $source);
        break;
        case 'view':
          $this->$index = $this->viewPoints($start_date, $end_date, $source);
        break;
        case 'social':
          $this->$index = $this->socialPoints($start_date, $end_date, $source);
        break;
        case 'feedback':
          $this->$index = $this->feedbackPoints($start_date, $end_date, $source);
        break;
        case 'client_bonus':
          $this->$index = $this->clientBonusPoints($start_date, $end_date, $source);
        break;
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function saveImage($file)
  {
    $ci = &get_instance();
    $ci->load->library('image_lib');
    $ci->load->library('s3');
    $ci->load->helper('file');
    $config['image_library'] = 'gd2';
    $config['source_image'] = $file['full_path'];
    $config['maintain_ratio'] = true;
    $config['width'] = 272;
    $config['height'] = 204;
    $ci->image_lib->initialize($config);
    $ci->image_lib->resize();
    $ci->image_lib->clear();

    unset($config);
    $config['quality'] = 100;
    $config['source_image'] = './application/files/vt_entry.png';
    $config['wm_overlay_path'] = $file['full_path'];
    $config['wm_opacity'] = 100;
    $config['wm_vrt_alignment'] = 'middle';
    $config['wm_hor_alignment'] = 'center';
    $config['new_image'] = $file['full_path'];
    $ci->image_lib->clear();
    $ci->image_lib->initialize($config);
    $ci->image_lib->image_overlay();

    $contents = file_get_contents($file['full_path']);
    $ext = get_mime_by_info($file['full_path']);

    $file_name = strtolower( $file['file_name'] );

    if ( $ci->s3->putObject($file_name, $contents, self::$_FILES_BUCKET, 'public-read', $ext, null, true) )
      unlink($file['full_path']);
    $this->image = $file_name;
    $this->date = dbtime();
    $this->save();
  }

  public function saveTags( $tags )
  {
    $ci = &get_instance();

    $index = 'tags_'.now();
    $ci = &get_instance();
    $ci->load->model('tag', $index, true);
    foreach( $tags as $tag )
    {
      $ci->$index->clear();
      $tag = ucfirst(trim($tag));
      if( $tag and ctype_alnum($tag) )
      {
        $ci->$index->readByName($tag);
        if ( !$ci->$index->exists() )
        {
          $ci->$index->name = $tag;
          $ci->$index->type = tag::$_TYPES['video'];
          $ci->$index->save();
        }
        $ci->db->insert('vt_entries_tags', array('tag_id'=>$ci->$index->id, 'entry_id'=>$this->id));
      }
    }
  }

  public function user()
  {
    $index = '_user_'.$this->user_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('vt_user', $index, true);
      $ci->$index->read( $this->user_id );
      $this->$index = $ci->$index;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function thumbnail()
  {
    $ci = &get_instance();
    $ci->load->helper('s3_auth');
    $container = $this->config->item('container_bucket');
    $bucket = self::$_FILES_BUCKET;
    return get_link($container, $bucket.'/'.$this->image, false);
  }

  public function statusId($name)
  {
    foreach (self::$_STATUS as $status):
      if ($name == $status['name'])
      {
        return $status['id'];
      }
    endforeach;
  }

  public function numberOfComments()
  {
    $ci = &get_instance();

    $ci->db->join('comments', 'vt_entries_comments.comment_id=comments.id');
    return count($ci->db->where(array('entry_id'=>$this->id,'deleted' => '0'))->get('vt_entries_comments')->result());
  }

  public function numberOfVotes()
  {
    $ci = &get_instance();

    return count($ci->db->where(array('entry_id'=>$this->id))->get('vt_entries_votes')->result());
  }
  public function tags()
  {
    $ci = &get_instance();

    $index = '_tags_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $ci->db->select('tags.*')->join('tags', 'vt_entries_tags.tag_id = tags.id')->where( array('entry_id'=>$this->id) )->get('vt_entries_tags')->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }
  public function viralRank($date = null, $type = 'total', $source = null)
  {
    $ci = &get_instance();

    if (is_string($type))
      $type = self::pointType($type);
    if (!is_null($source))
      $source = self::sourceType($source);
    else
      $source = self::sourceType('other');
    $index = '_viral_rank_'.$this->id.'_'.$date.'_'.$type->id.'_'.$source->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( is_null($date) )
        $ci->db->where( '`date` IN ( SELECT MAX(`date`) FROM vt_entries_ranks WHERE entry_id = '.$this->id.')');
      else
        $ci->db->where( array('date'=>$date) );
      $this->$index = $ci->db->where (array('entry_id'=>$this->id, 'type'=>$type->id, 'source'=>$source->id) )->get('vt_entries_ranks')->row();
      if ( !$this->$index )
        $this->$index = 0;
      else
        $this->$index = $this->$index->rank;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function hasRank()
  {
    return $this->viralRank() > 0;
  }

  public function savePublicVote($rating, $user, $ip)
  {
    $ci = &get_instance();

    $ci->db->insert('vt_entries_votes', array('entry_id'=>$this->id, 'rating'=>$rating, 'user_id'=>$user->id, 'ip'=>$ip, 'voter_type'=>$user->voterType()));
  }

  public function publicVote($user, $ip)
  {
    $ci = &get_instance();

    $index = '_public_votes_'.$this->id.'_'.$user->id.'_'.$ip;
    if( !isset($this->_custom_vars[$index]) )
    {
      if ( $user->exists() )
      {
        $this->$index = $ci->db->where( array('entry_id'=>$this->id, 'user_id'=>$user->id) )->get('vt_entries_votes');
        if( $this->$index->num_rows() == 0 )
          $this->$index->rating = null;
        else
          $this->$index = $this->$index->row();
      }
      else
      {
        $this->$index = $ci->db->where( array('entry_id'=>$this->id, 'ip'=>$ip, 'user_id IS null'=>null) )->get('vt_entries_votes');
        if( $this->$index->num_rows() == 0 )
          $this->$index->rating = null;
        else
          $this->$index = $this->$index->row();
      }
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function votes($start_date, $end_date)
  {
    $ci = &get_instance();

    $start_date = dbdate(strtotime($start_date));
    $end_date = dbdate(strtotime($end_date));
    $index = '_votes_'.$start_date.'_'.$end_date.'_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $ci->db->where( array('entry_id'=>$this->id, 'date <'=>$end_date, 'date >='=>$start_date) )->get('vt_entries_votes')->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function feedbackPoints($start_date, $end_date, $source='total')
  {
    $ci = &get_instance();

    if (is_string($source))
      $source_name = $source;
    else
      $source_name = $source->source;
    $start_date = dbdate(strtotime($start_date));
    $end_date = dbdate(strtotime($end_date));
    $index = '_feedback_points_'.$start_date.'_'.$end_date.'_'.$this->id.'_'.$source_name;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      switch($source_name)
      {
        case 'total':
          $this->$index = 0;
          $this->$index += $this->feedbackPoints($start_date, $end_date, 'votes');
          $this->$index += $this->feedbackPoints($start_date, $end_date, 'stumbleupon.com');
          $this->$index += $this->feedbackPoints($start_date, $end_date, 'reddit.com');
          $this->$index += $this->feedbackPoints($start_date, $end_date, 'digg.com');
          $weekly_bonus_points = $ci->db->select('SUM(`points`) as points', false)->where( array('entry_id'=>$this->id, 'date >='=>$start_date, 'date <'=>$end_date, 'type'=>self::$_BONUS_TYPE['feedback']) )->get('vt_entries_bonuses')->row()->points;
          if ( is_numeric($weekly_bonus_points) )
            $this->$index += $weekly_bonus_points;
        break;
        case 'votes':
          $name = $index.'_model';
          $ci->load->model('vt_entry_vote', $name, true);
          $votes = $this->votes($start_date, $end_date);
          $vote_points = 0;
          foreach ( $votes as $vote )
          {
            $ci->$name->load($vote);
            $vote_points += $ci->$name->points();
          }
          $this->$index = $vote_points;
        break;
        case 'stumbleupon.com':
          $stumbles = $ci->db->select('SUM(count) as total', false)->join('vt_entry_url_shares', 'vt_entries_urls.id=vt_entry_url_shares.url_id')->where( array('vt_entry_url_shares.date >='=>$start_date, 'vt_entry_url_shares.date <'=>$end_date, 'vt_entry_url_shares.type'=>self::sourceType('stumbleupon.com')->id, 'entry_id'=>$this->id) )->get('vt_entries_urls')->row()->total;
          $this->$index = $stumbles * self::pointType('feedback')->multiplier;
        break;
        case 'reddit.com':
          $reddits = $ci->db->select('SUM(count) as total', false)->join('vt_entry_url_shares', 'vt_entries_urls.id=vt_entry_url_shares.url_id')->where( array('vt_entry_url_shares.date >='=>$start_date, 'vt_entry_url_shares.date <'=>$end_date, 'vt_entry_url_shares.type'=>self::sourceType('reddit.com')->id, 'entry_id'=>$this->id) )->get('vt_entries_urls')->row()->total;
          $this->$index = $reddits * self::pointType('feedback')->multiplier;
        break;
        case 'digg.com':
          $diggs = $ci->db->select('SUM(count) as total', false)->join('vt_entry_url_shares', 'vt_entries_urls.id=vt_entry_url_shares.url_id')->where( array('vt_entry_url_shares.date >='=>$start_date, 'vt_entry_url_shares.date <'=>$end_date, 'vt_entry_url_shares.type'=>self::sourceType('digg.com')->id, 'entry_id'=>$this->id) )->get('vt_entries_urls')->row()->total;
          $this->$index = $diggs * self::pointType('feedback')->multiplier;
        break;
      }
    }
    return $this->$index;
  }

  public function saveBonus($bonus, $type, $date)
  {
    $ci = &get_instance();

    $ci->db->insert('vt_entries_bonuses', array('entry_id'=>$this->id, 'points'=>$bonus, 'type'=>self::$_BONUS_TYPE[$type], 'date'=>$date));
  }

  public function bonus($type)
  {
    $ci = &get_instance();

    $bonuses = $ci->db->get_where('vt_entries_bonuses', array('entry_id'=>$this->id, 'type'=>self::$_BONUS_TYPE[$type]))->result();
    foreach($bonuses as $bonus)
    {
      $points += $bonus->points;
    }
    return $points;
  }

  public function saveClientRating($rating)
  {
    $ci = &get_instance();

    $ci->db->update('vt_entries', array('rating'=>$rating), array('id'=>$this->id));
  }

  public function contest()
  {
    $index = '_entry_contest_'.$this->contest_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('vt_contest', $index, true);
      $ci->$index->read( $this->contest_id );
      $this->_custom_vars[$index] = true;
      $this->$index = $ci->$index;
    }
    return $this->$index;
  }

  public function readByIdentifier($identifier)
  {
    $ci = &get_instance();

    $this->load( $ci->db->where( array('identifier'=>$identifier) )->get($this->_table)->row() );
  }

  public function numberOfRecordsPreceding()
  {
    $ci = &get_instance();

    return $ci->db->select('count(id) as records')->where( array('contest_id'=>$this->contest_id, 'status'=>$this->entry->statusId('approved'), 'id >='=>$this->id) )->order_by('date', 'desc')->get('vt_entries')->row()->records;
  }

  public function saveShareLinks()
  {
    $ci = &get_instance();

    foreach( self::$_SOURCE_TYPES as $type )
    {
      $type = (object)$type;
      if ($type->hasURL)
      {
        if ( $type->action == 'toYoutube' )
          $url = 'http://www.youtube.com/watch?v='.$this->identifier;
        else
          $url = $this->buildUrl( $type->source );
        $short_url = shorten( $url, true );
        $ci->db->insert('vt_entries_urls', array('entry_id' => $this->id, 'url' => $url, 'short_url'=>$short_url, 'type'=>$type->id));
      }
    }
  }

  public function buildUrl( $type )
  {
    $url = self::$_SHARE_URL;
    $url = str_replace('(:video-title)', url_title($this->title), $url);
    $url = str_replace('(:contest-id)', $this->contest_id, $url);
    $url = str_replace('(:share-type)', $type, $url);
    $url = str_replace('(:video-identifier)', $this->identifier, $url);
    return site_url( $url, true );
  }

  /**
   * Returns last available date in the database for this entry
   * if no date exists returns 30 days in the past from today
   */
  public function getLastAvailableViewsDate()
  {
    $ci = &get_instance();

    $result =  $ci->db->select('date')->order_by('date', 'desc')->where(array('entry_id' => $this->id))->limit(1)->get('vt_entries_views');
    if($result->num_rows() > 0)
    {
     return $result->row()->date;
    }
    else
    {
      return dbdate(strtotime('-30 days'));
    }
  }

  /**
   * Returns last available date in the database for this entry
   * if no date exists returns 30 days in the past from today
   */
  public function getLastAvailableReferrersDate()
  {
    $ci = &get_instance();

    $result =  $ci->db->select('date')->order_by('date', 'desc')->where(array('entry_id'=>$this->id))->limit(1)->get('vt_entries_referrers');
    if($result->num_rows() > 0)
    {
     return $result->row()->date;
    }
    else
    {
      return dbdate(strtotime('-30 days'));
    }
  }


  /**
   * Returns last available date in the database for this entry
   * if no date exists returns 30 days in the past from today
   */
  public function getLastAvailableViewTypesDate()
  {
    $ci = &get_instance();

    $result =  $ci->db->select('date')->order_by('date', 'desc')->where(array('entry_id'=>$this->id))->limit(1)->get('vt_entries_view_types');
    if($result->num_rows() > 0)
    {
     return $result->row()->date;
    }
    else
    {
      return dbdate(strtotime('-30 days'));
    }
  }

  /**
   * Saves the views from youtube into the database.
   *
   * @param array $data : An array of arrays that contains youtube stats
   *
   */
  public function saveViews($data)
  {
    $ci = &get_instance();
    $ci->load->model('country', 'country', true);

    $lastDate = $this->getLastAvailableViewsDate();
    foreach( $data as $row )
    {

      if( $row['Views'] > 0 && strtotime($row['Date']) > strtotime($lastDate) )
      {

        $ci->country->readByCode( $row['Region'] );
        if( !$ci->country->exists() )
        {
          $ci->country->readByCode('ZZ');
        }
        $values = array('entry_id'=>$this->id, 'country_id'=>$ci->country->id, 'views'=>$row['Views'], 'unique_users'=>$row['Unique users'], 'comments'=>$row['Comments'], 'date'=>$row['Date']);
        $ci->db->insert('vt_entries_views', $values);
      }
    }
  }

  public function numberOfViews($start_date = null, $end_date = null, $client_bonus = null)
  {
    $ci = &get_instance();

    $client_bonus_id = null;
    if( isset($start_date) )
      $start_date = dbdate(strtotime($start_date));
    if( isset($end_date) )
      $end_date = dbdate(strtotime($end_date));
    if( isset($client_bonus) )
      $client_bonus_id = $client_bonus->id;
    $index = '_views_'.$start_date.'_'.$end_date.'_'.$this->id.'_'.$client_bonus_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( isset($start_date) )
        $ci->db->where( array('date >='=>$start_date) );
      if( isset($end_date) )
        $ci->db->where( array('date <'=>$end_date) );
      if( isset($client_bonus) )
        $ci->db->where( array('country_id'=>$client_bonus->country_id) );
      $this->$index = $ci->db->select('SUM(views) as total_views', false)->where( array('entry_id'=>$this->id) )->get('vt_entries_views')->row()->total_views;
      if ( !is_numeric($this->$index) )
        $this->$index = 0;
      $this->_custom_vars[$index] = true;
    }
    return intval($this->$index);
  }

  public function referrals($start_date = null, $end_date = null, $source_type = null, $client_bonus = null)
  {
    $ci = &get_instance();

    $source_type_id = null;
    $client_bonus_id = null;
    if( isset($start_date) )
      $start_date = dbdate(strtotime($start_date));
    if( isset($end_date) )
      $end_date = dbdate(strtotime($end_date));
    if( isset($source_type) )
      $source_type_id = $source_type->id;
    if( isset($client_bonus) )
      $client_bonus_id = $client_bonus->id;
    $index = '_referrals_'.$start_date.'_'.$end_date.'_'.$source_type_id.'_'.$this->id.'_'.$client_bonus_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( isset($start_date) )
        $ci->db->where( array('date >='=>$start_date) );
      if( isset($end_date) )
        $ci->db->where( array('date <'=>$end_date) );
      if( isset($source_type) )
      {
        $ci->db->where( '(`type` = '.self::referralType('NO_LINK_EMBEDDED')->id.' OR `type` = '.self::referralType('EXT_URL')->id.')' );
        $ci->db->where( array('source'=>$source_type->id) );
      }
      if( isset($client_bonus) )
        $ci->db->where( array('country_id'=>$client_bonus->country_id) );
      $this->$index = $ci->db->select('SUM(views) as total_views', false)->where( array('entry_id'=>$this->id) )->get('vt_entries_referrers')->row()->total_views;
      if( !is_numeric( $this->$index ) )
        $this->$index = 0;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function clientBonusPoints($start_date, $end_date, $source = 'total')
  {
    $client_bonus = $this->contest()->clientBonuses();
    return $this->viewPoints($start_date, $end_date, $source, $client_bonus);
  }

  public function viewPoints($start_date, $end_date, $source = 'total', $countries = null)
  {
    $ci = &get_instance();

    $start_date = dbdate(strtotime($start_date));
    $end_date = dbdate(strtotime($end_date));
    $ci = &get_instance();
    $source_name = is_string($source) ? $source : $source->source;
    $client_bonus_only = false;
    $client_bonus_id = '';
    if ( isset($countries) )
    {
      $client_bonus_only = true;
      foreach( $countries as $country )
        $client_bonus_id .= $country->id.'_';
    }
    $index = '_view_points_'.$start_date.'_'.$end_date.'_'.$this->id.'_'.$source_name.'_'.$client_bonus_id;
    if ( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      $name = $index.'_model';
      $ci->load->model('vt_contest', $name, true);
      $ci->$name->read($this->contest_id);
      if ( !isset($countries) )
        $countries = $ci->$name->clientBonuses();
      $points = $total_bonus_views = $total_source_views = $total_views = 0;
      if ( !$client_bonus_only )
        $total_views = $this->numberOfViews($start_date, $end_date);
      $source_only = !($source == 'total');
      $sources = $source == 'total' ? self::children('view') : array($source);
      $total_combo_views_by_bonus = array();
      $total_combo_views_by_source = array();
      foreach ( $countries as $country )
      {
        if ( !$source_only )
        {
          $bonus_views = $this->numberOfViews($start_date, $end_date, $country);
          $total_bonus_views += $bonus_views;
        }
        foreach ( $sources as $source_type )
        {
          $combo_views = $this->referrals($start_date, $end_date, $source_type, $country);
          if ( !$client_bonus_only )
            $source_views[$source_type->source] = $this->referrals($start_date, $end_date, $source_type);
          if ( !array_key_exists($country->country_id, $total_combo_views_by_bonus) )
            $total_combo_views_by_bonus[$country->country_id] = 0;
          if ( !array_key_exists($source_type->source, $total_combo_views_by_source) )
            $total_combo_views_by_source[$source_type->source] = 0;
          $points += $combo_views * $source_type->view_multiplier * self::pointType('view')->multiplier * $country->multiplier;
          $total_combo_views_by_bonus[$country->country_id] += $combo_views;
          $total_combo_views_by_source[$source_type->source] += $combo_views;
        }
        if( !$source_only )
          $points += ( $bonus_views - $total_combo_views_by_bonus[$country->country_id] ) * $country->multiplier * self::pointType('view')->multiplier;
      }
      if ( !$client_bonus_only )
      {
        $total_combo_views = 0;
        foreach( $source_views as $source=>$source_view )
        {
          $points += ( $source_view - $total_combo_views_by_source[$source] ) * $source_type->view_multiplier * self::pointType('view')->multiplier;
          $total_source_views += $source_view;
          $total_combo_views += $total_combo_views_by_source[$source];
        }
      }
      if( !$client_bonus_only and !$source_only )
      {
        $points += ( $total_views - $total_bonus_views - $total_source_views + $total_combo_views ) * self::pointType('view')->multiplier;
        $weekly_bonus_points = $ci->db->select('SUM(`points`) as points', false)->where( array('entry_id'=>$this->id, 'date >='=>$start_date, 'date <'=>$end_date, 'type'=>self::$_BONUS_TYPE['view']) )->get('vt_entries_bonuses')->row()->points;
        if ( is_numeric($weekly_bonus_points) )
          $points += $weekly_bonus_points;
      }
      $this->$index = $points;
    }
    return $this->$index;
  }

  public function bonusPoints($start_date, $end_date, $type = null)
  {
    $ci = &get_instance();

    $start_date = dbdate(strtotime($start_date));
    $end_date = dbdate(strtotime($end_date));
    $index = '_bonus_points_'.$start_date.'_'.$end_date.'_'.$this->id.'_'.$type;
    if( !isset($this->_custom_vars[$index]) )
    {
      if( isset($type) )
        $ci->db->where( array('type'=>$type) );
      $this->$index = $ci->db->select('SUM(points) as total', false)->where( array('date >='=>$start_date, 'date <'=>$end_date, 'entry_id'=>$this->id) )->get('vt_entries_bonuses')->row()->total;
      if ( !is_numeric($this->$index) )
        $this->$index = 0;
      $this->_custom_vars[$index] = true;
    }
    return intval($this->$index);
  }

  public function shareUrls()
  {
    $ci = &get_instance();

    $index = '_share_urls_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $ci->db->where( array('entry_id'=>$this->id) )->get('vt_entries_urls')->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function shareUrl($type)
  {
    $type = self::sourceType($type)->id;
    foreach( $this->shareUrls() as $url )
    {
      if( $type == $url->type )
        return $url;
    }
    return false;
  }

  public function socialPoints($start_date, $end_date, $source='total')
  {
    $ci = &get_instance();

    if (is_string($source))
      $source_name = $source;
    else
      $source_name = $source->source;
    $start_date = dbdate(strtotime($start_date));
    $end_date = dbdate(strtotime($end_date));
    $index = '_social_points_'.$start_date.'_'.$end_date.'_'.$this->id.'_'.$source_name;
    if( !isset($this->_custom_vars[$index]) )
    {
      switch($source_name)
      {
        case 'total':
          $faces = $this->socialPoints($start_date, $end_date, $source = 'facebook.com');
          $tweets = $this->socialPoints($start_date, $end_date, $source = 'linkedin.com');
          $links = $this->socialPoints($start_date, $end_date, $source = 'twitter.com');
          $emails = $this->socialPoints($start_date, $end_date, $source = 'email');
          $others = $ci->db->select('SUM(count) as total', false)->join('vt_entry_url_shares', 'vt_entries_urls.id=vt_entry_url_shares.url_id')->where( array('vt_entry_url_shares.date >='=>$start_date, 'vt_entry_url_shares.date <'=>$end_date, 'vt_entry_url_shares.type'=>self::sourceType('other')->id, 'entry_id'=>$this->id) )->get('vt_entries_urls')->row()->total;
          $this->$index = $faces + $tweets + $links + $emails + $others * self::pointType('social')->multiplier;
          $weekly_bonus_points = $ci->db->select('SUM(`points`) as points', false)->where( array('entry_id'=>$this->id, 'date >='=>$start_date, 'date <'=>$end_date, 'type'=>self::$_BONUS_TYPE['social']) )->get('vt_entries_bonuses')->row()->points;
          if( is_numeric($weekly_bonus_points) )
            $this->$index += $weekly_bonus_points;
        break;
        case 'email':
          $emails = $ci->db->select('SUM(count) as total', false)->join('vt_entry_url_shares', 'vt_entries_urls.id=vt_entry_url_shares.url_id')->where( array('vt_entry_url_shares.date >='=>$start_date, 'vt_entry_url_shares.date <'=>$end_date, 'vt_entry_url_shares.type'=>self::sourceType('email')->id, 'entry_id'=>$this->id) )->get('vt_entries_urls')->row()->total;
          $this->$index = $emails * self::pointType('social')->multiplier;
        break;
        case 'linkedin.com':
          $links = $ci->db->select('SUM(count) as total', false)->join('vt_entry_url_shares', 'vt_entries_urls.id=vt_entry_url_shares.url_id')->where( array('vt_entry_url_shares.date >='=>$start_date, 'vt_entry_url_shares.date <'=>$end_date, 'vt_entry_url_shares.type'=>self::sourceType('linkedin.com')->id, 'entry_id'=>$this->id) )->get('vt_entries_urls')->row()->total;
          $this->$index = $links * self::pointType('social')->multiplier;
        break;
        case 'twitter.com':
          $tweets = $ci->db->select('SUM(count) as total', false)->join('vt_entry_url_shares', 'vt_entries_urls.id=vt_entry_url_shares.url_id')->where( array('vt_entry_url_shares.date >='=>$start_date, 'vt_entry_url_shares.date <'=>$end_date, 'vt_entry_url_shares.type'=>self::sourceType('twitter.com')->id, 'entry_id'=>$this->id) )->get('vt_entries_urls')->row()->total;
          $this->$index = $tweets * self::pointType('social')->multiplier;
        break;
        case 'facebook.com':
          $faces = $ci->db->select('SUM(count) as total', false)->join('vt_entry_url_shares', 'vt_entries_urls.id=vt_entry_url_shares.url_id')->where( array('vt_entry_url_shares.date >='=>$start_date, 'vt_entry_url_shares.date <'=>$end_date, 'vt_entry_url_shares.type'=>self::sourceType('facebook.com')->id, 'entry_id'=>$this->id) )->get('vt_entries_urls')->row()->total;
          $this->$index = $faces * self::pointType('social')->multiplier;
        break;
      }
      if( $this->$index > $this->social_cap )
        $this->$index = $this->social_cap * 1;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function savePoints( $url, $count, $date, $type )
  {
    $ci = &get_instance();

    if( $count > 0 )
    {
      $type = self::sourceType($type);
      $previous_count = $ci->db->select('SUM(count) as total', false)->where( array('url_id'=>$url->id, 'date <='=>$date, 'type'=>$type->id) )->get('vt_entry_url_shares')->row()->total;
      if( $count - $previous_count > 0)
        $ci->db->insert('vt_entry_url_shares', array('url_id'=>$url->id, 'count'=>$count - $previous_count, 'type'=>$type->id, 'date'=>$date));
    }
  }

  public function saveClickThru($type, $url)
  {
    $ci = &get_instance();

    if( count( $url ) > 0 )
    {
      $today = dbtime(strtotime('Today Midnight'));
      $todays_count = $ci->db->where( array('type'=>$type->id, 'url_id'=>$url->id, 'date'=>$today))->get('vt_entry_url_shares')->row();
      if ($todays_count)
        $ci->db->where( array('id'=>$todays_count->id) )->update('vt_entry_url_shares', array('count'=>($todays_count->count+1)));
      else
        $ci->db->insert('vt_entry_url_shares', array('url_id'=>$url->id, 'count'=>1, 'type'=>$type->id, 'date'=>$today));
    }
    return site_url('viral-contests/contests/entries/'.$this->contest_id.'/#'.$this->identifier, true);
  }

   /**
   * Saves the referring sites from youtube into the database.
   *
   * @param array $data : An array of arrays that contains youtube stats
   *
   */
  public function saveReferrers($data)
  {
    $ci = &get_instance();
    $ci->load->model('country', 'country', true);
    $lastDate = $this->getLastAvailableReferrersDate();

    foreach( $data as $row )
    {
      $source = url_cleanup($row['Detail']);
      $referrer = self::referralType( $row['Source type'] );
      if( $row['Referred views'] > 0 and isset( $referrer ) && strtotime($row['Date']) > strtotime($lastDate) )
      {
        $ci->country->readByCode( $row['Region'] );
        if( !$ci->country->exists() )
        {
          $ci->country->readByCode('ZZ');
        }
        $values = array('entry_id'=>$this->id, 'country_id'=>$ci->country->id, 'type'=>$referrer->id, 'source'=>self::sourceType($source)->id, 'views'=>$row['Referred views'], 'date'=>$row['Date']);
        $ci->db->insert('vt_entries_referrers', $values);
      }
    }
  }

  /**
   * Saves the referring sites from youtube into the database.
   *
   * @param array $data : An array of arrays that contains youtube stats
   *
   */
  public function saveViewTypes($data)
  {
    $ci = &get_instance();
    $ci->load->model('country', 'country', true);
    $lastDate = $this->getLastAvailableViewTypesDate();
    foreach( $data as $row )
    {
      if( $row['Views'] > 0  && strtotime($row['Date']) > strtotime($lastDate) )
      {
        $ci->country->readByCode( $row['Region'] );
        if( !$ci->country->exists() )
        {
          $ci->country->readByCode('ZZ');
        }
        $values = array('entry_id'=>$this->id, 'country_id'=>$ci->country->id, 'type'=>self::viewType($row['Player location'])->id, 'views'=>$row['Views'], 'date'=>$row['Date']);
        $ci->db->insert('vt_entries_view_types', $values);
      }
    }
  }

  /**
   * Saves the referring sites from youtube into the database.
   *
   * @param array $data : An array of arrays that contains youtube stats
   *
   */
  public function saveDemographics($data, $date)
  {
    $ci = &get_instance();

    foreach( $data as $row )
    {
      $percentage = (float)$row['Percentage'];
      if( $percentage > 0 )
      {
        $values = array('entry_id'=>$this->id, 'gender'=>$row['Gender'], 'age_group'=>$row['Age group'], 'percentage'=>$percentage, 'date'=>$date);
        $ci->db->insert('vt_entries_demographics', $values);
      }
    }
  }

  public function saveRank($type, $source, $rank, $date)
  {
    $ci = &get_instance();

    $ci->db->insert( 'vt_entries_ranks', array('entry_id'=>$this->id, 'rank'=>$rank, 'date'=>$date, 'type'=>$type->id, 'source'=>$source->id) );
  }

  public function is($status)
  {
    foreach( self::$_STATUS as $type )
    {
      $type = (object)$type;
      if( $type->name == $status )
        return ($this->status == $type->id);
    }
    return null;
  }

  public function status()
  {
    $index = '_status_'.$this->status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      foreach( self::$_STATUS as $type )
      {
        $type = (object)$type;
        if( $type->id == $this->status )
          $this->$index = $type;
      }
    }
    return $this->$index;
  }

  public function response()
  {
    $index = '_response_'.$this->status;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      foreach( self::$_RESPONSE as $type )
      {
        $type = (object)$type;
        if( $type->id == $this->response_id )
          $this->$index = $type;
      }
    }
    return $this->$index;
  }

  public function viewsByType($type, $start_date, $end_date)
  {
    $ci = &get_instance();

    $index = '_views_by_type_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      $this->$index =
        $ci->db
          ->select('SUM(views) as total', false)
          ->where( array(
            'entry_id'=>$this->id,
            'date >='=>$start_date,
            'date <'=>$end_date,
            'type'=>self::viewType($type)->id) )
          ->get('vt_entries_view_types')
          ->row()
          ->total;
    }
    return $this->$index;
  }

  public static function sourceType($source)
  {
    if (is_numeric($source))
    {
      foreach( self::$_SOURCE_TYPES as $type )
      {
        $type = (object)$type;
        if( $type->id == $source )
          return $type;
      }
    }
    else
    {
      // t.co is the twitter shortner
      if( $source == 't.co' ) $source = 'twitter.com';

      $other_type = null;
      foreach( self::$_SOURCE_TYPES as $type )
      {
        $type = (object)$type;
        if( $type->source == $source )
          return $type;
        elseif( $type->source == 'other' )
          $other_type = $type;
      }
      return $other_type;
    }
  }

  private static function referralType($code)
  {
    $referral_types = array(
      array('id'=>1, 'code'=>'ADVERTISING'),
      array('id'=>2, 'code'=>'ANNOTATION'),
      array('id'=>3, 'code'=>'EXT_URL'),
      array('id'=>4, 'code'=>'GOOGLE_SEARCH'),
      array('id'=>5, 'code'=>'NO_LINK_EMBEDDED'),
      array('id'=>6, 'code'=>'NO_LINK_MOBILE'),
      array('id'=>7, 'code'=>'NO_LINK_VIRAL'),
      array('id'=>8, 'code'=>'PROMOTED'),
      array('id'=>9, 'code'=>'RELATED_VIDEO'),
      array('id'=>10, 'code'=>'YT_CHANNEL'),
      array('id'=>11, 'code'=>'YT_OTHER_PAGE'),
      array('id'=>12, 'code'=>'YT_SEARCH'),
      array('id'=>13, 'code'=>'SUBSCRIBER')
    );

    foreach( $referral_types as $type )
    {
      $type = (object)$type;
      if( $type->code == $code )
        return $type;
    }
    return null;
  }

  public static function viewType($code)
  {
    $view_types = array(
      array('id'=>1, 'code'=>'CHANNEL'),
      array('id'=>2, 'code'=>'WATCH'),
      array('id'=>3, 'code'=>'EMBEDDED'),
      array('id'=>4, 'code'=>'MOBILE')
    );

    foreach( $view_types as $type )
    {
      $type = (object)$type;
      if( $type->code == $code )
        return $type;
    }
    return null;
  }

  public static function pointType($type_name)
  {
    foreach( self::$_POINT_TYPES as $type )
    {
      $type = (object)$type;
      if( $type->name == $type_name )
        return $type;
    }
  }

  public static function children($type)
  {
    $return = array();
    foreach(self::$_SOURCE_TYPES as $source)
    {
      foreach($source['parents'] as $parent)
      {
        if ( $type == $parent )
          $return[] = (object)$source;
      }
    }
    return $return;
  }



  public function validateChild()
  {
    $valid = true;
    /*
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->user_id ) )
    {
      $this->session->set_validationmsg('Invalid user ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->contest_id ) )
    {
      $this->session->set_validationmsg('Invalid contest ID');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->title, 60 ) )
    {
      $this->session->set_validationmsg('Title cannot exceed max length of 60');
      $valid = false;
    }
    // no validation for description
    if( !$this->_ov->required( $this->image ) )
    {
      $this->session->set_validationmsg('Image is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->image, 50) )
    {
      $this->session->set_validationmsg('Image name cannot exceed max length of 50');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->identifier, 15 ) )
    {
      $this->session->set_validationmsg('Identifier cannot exceed max length of 15');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->genre_id ) )
    {
      $this->session->set_validationmsg('Invalid genre ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->rating_id ) )
    {
      $this->session->set_validationmsg('Invalid rating ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->status ) )
    {
      $this->session->set_validationmsg('Invalid status ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->response_id ) )
    {
      $this->session->set_validationmsg('Invalid response ID');
      $valid = false;
    }
    // no validation for reason
    if( !$this->_ov->is_natural( $this->rating ) )
    {
      $this->session->set_validationmsg('Rating is required');
      $valid = false;
    }
    if( !$this->_ov->is_natural( $this->social_cap ) )
    {
      $this->session->set_validationmsg('Social cap is required');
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
    }*/
    return $valid;
  }
}
