<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the country model
 *
 * This class manages the table of countries.
 *
 * @package HTW
 * @todo verification of documentation
 */
class SocialClick extends BaseModel
{
  // db attributes;
  /** @var integer */
  var $id;
  /** @var integer */
  var $clicker_id;
  /** @var integer */
  var $receiver_id;
  /** @var datetime */
  var $created;
  /** @var integer */
  var $type;
  /** @var integer */
  var $page;
  /** @var string */
  var $ref;
  /** @var string */
  var $link;
  /** @var integer */
  var $source_id;
  /** @var integer */
  var $deleted;

  static $_TYPES = array(
    array('id'=>1, 'code'=>'fb', 'name'=>'facebook' ),
    array('id'=>2, 'code'=>'gp', 'name'=>'google plus' ),
    array('id'=>3, 'code'=>'tw', 'name'=>'twitter' ),
    array('id'=>4, 'code'=>'li', 'name'=>'linkedin' ),
  );

  static $_PAGES = array(
    array('id'=>1, 'code'=>'pr', 'name'=>'profile', 'ref'=>array('contractor-browse', 'profile-page')),
    array('id'=>2, 'code'=>'dc', 'name'=>'design contest', 'ref'=>array('contest-gallery', 'auto-share')),
    array('id'=>3, 'code'=>'fp', 'name'=>'project', 'ref'=>array('project-description', 'auto-share')),
    array('id'=>4, 'code'=>'de', 'name'=>'design entry', 'ref'=>array('single-entry', 'contest-gallery', 'graphic-design-jury', 'auto-share')),
    array('id'=>5, 'code'=>'bl', 'name'=>'blog article', 'ref'=>array('single-article', 'article-list')),
    array('id'=>6, 'code'=>'rf', 'name'=>'referrals', 'ref'=>array('invite-your-friends', 'contest-contest')),
    array('id'=>7, 'code'=>'dj', 'name'=>'design jury', 'ref'=>array('graphic-design-jury')),
    array('id'=>8, 'code'=>'dg', 'name'=>'design gallery', 'ref'=>array('design-examples')),
  );

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named countries
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'social_clicks';
  }

  /**
  * Returns an stdClass object of type
  * given the parameter
  */
  public static function getType($param)
  {
    if( is_numeric($param) )
    {
      foreach( self::$_TYPES as $type )
      {
        if( $type['id'] == $param )
          return (object) $type;
      }
    }
    else
    {
      foreach( self::$_TYPES as $type )
      {
        if( $type['code'] == $param || $type['name'] == $param )
          return (object) $type;
      }
    }
  }


  /**
   * Decode a url and return an object of decoded data
   *
   * Return object is:
   * - user: object
   * - source_id: integer
   *
   * Return false on error
   *
   * @param string
   * @param integer
   * @return object|false
   */
  public static function decodeUrl($url, $page)
  {
    static $cache_url = null;
    static $cache_page = null;
    static $cache_return = null;

    if (($cache_url === $url) && ($cache_page === $page))
    {
      return $cache_return;
    }

    $ci = &get_instance();
    $page = self::getPage( $page );
    if( $page->code != 'dj' && preg_match('/\/([^\/]+)\/?$/', $url, $matches) )
      $id = $matches[1];
    elseif( $page->code == 'dj' && preg_match('/.*\/contests\/[\w-]+\/(\d+)\/graphic-design-jury\/?(\d*)\/?[\w-]*\/?$/', $url, $matches) )
      $id = $matches[1];
    else
      return false;

    // object we're going to return
    $obj = false;

    switch( $page->code )
    {
      case 'pr':
        $user = $ci->load->model_temp('htw_user', true);
        $username = $id;
        $user->read( array('user_name'=>$username) );
        $obj = array('user' => $user, 'source_id' => $user->id);
      break;
      case 'de':
        $entry = $ci->load->model_temp('entry', true);
        $entry->read( $id );
        $obj = array('user' => $entry->designer(), 'source_id' => $entry->id);
      break;
      case 'dc':
        $contest = $ci->load->model_temp('project', true);
        $contest->read( $id );
        $obj = array('user' => $contest->owner(), 'source_id' => $contest->id);
      break;
      case 'dj':
        $contest = $ci->load->model_temp('project', true);
        $contest->read( $id );
        $obj = array('user' => $contest->owner(), 'source_id' => $contest->id);
      break;
      case 'fp':
        $project = $ci->load->model_temp('job', true);
        $project->read( $id );
        $obj = array('user' => $project->owner(), 'source_id' => $project->id);
      break;
      case 'bl':
        // Give the credit to HTW ( we assume receiver_id 0 is HTW )
        $receiver->id = 0;
        $obj = array('user' => $receiver, 'source_id' => null);
      break;
      case 'rf':
        if (preg_match('/referrals\/(\d+)\/[^\/]+\/?$/', $url, $matches))
        {
          $user = $ci->load->model_temp('htw_user', true);
          $user->read($matches[1]);
          $obj = array('user' => $user, 'source_id' => $user->id);
        }
        else
        {
          $obj = array('user' => $ci->auth_user, 'source_id' => $ci->auth_user->id);
        }
      break;
      case 'dg':
        $receiver->id = 0;
        $obj = array('user' => $receiver, 'source_id' => null);
      break;
    }

    $cache_url = $url;
    $cache_page = $page;
    $cache_return = ($obj === false) ? false : (object)$obj;

    return $cache_return;
  }

  /**
  * Returns a proper user object given
  * a link that's being shared
  */
  public static function getReceiver( $url, $page )
  {
    $obj = self::decodeUrl($url, $page);
    if ($obj === false)
    {
      return false;
    }

    return $obj->user;
  }

  /**
   * Return the source id of a given link
   *
   * Return false on error.
   *
   * @param string
   * @param integer
   * @return integer|false
   */
  public static function getSourceId($url, $page)
  {
    $obj = self::decodeUrl($url, $page);
    if ($obj === false)
    {
      return false;
    }

    return $obj->source_id;
  }

  /**
  * Returns a proper page that's being
  * shared, given a url
  */
  public static function getPageByUrl( $url )
  {
    if( preg_match('/.*\/entry\/(\d+)\/?$/', $url, $matches) )
    {
      return self::getPage('de');
    }
    elseif( preg_match('/.*\/profile\/([\w-]+)\/?$/', $url, $matches) )
    {
      return self::getPage('pr');
    }
    elseif( preg_match('/.*\/contests\/[\w-]+\/(\d+)\/?$/', $url, $matches) )
    {
      return self::getPage('dc');
    }
    elseif( preg_match('/.*\/contests\/[\w-]+\/(\d+)\/graphic-design-jury\/?(\d*)\/?[\w-]*\/?$/', $url, $matches) )
    {
      return self::getPage('dj');
    }
    elseif( preg_match('/.*\/projects\/[\w-]+\/view\/(\d+)\/?$/', $url, $matches) )
    {
      return self::getPage('fp');
    }
    elseif( preg_match('/.*\/blog\/.*\/?$/', $url, $matches) )
    {
      return self::getPage('bl');
    }
    elseif( preg_match('/.*\/referrals\/(\d+)\/.*\/?$/', $url, $matches) )
    {
      return self::getPage('rf');
    }
    elseif( preg_match('/.*\/graphic-design\/examples\/.*\/?$/', $url, $matches) )
    {
      return self::getPage('dg');
    }
    return false;

  }

  /**
  * Returns a proper page that's being
  * shared, given a parameter
  */
  public static function getPage( $param )
  {
    if( is_numeric($param) )
    {
      foreach( self::$_PAGES as $page )
      {
        if( $page['id'] == $param )
          return (object) $page;
      }
    }
    else
    {
      foreach( self::$_PAGES as $page )
      {
        if( $page['code'] == $param || $page['name'] == $param )
          return (object) $page;
      }
    }
  }

  /**
  * Overwrite the basemodel delete
  * to perform a soft delete
  */
  public function delete()
  {
    $this->deleted = 1;
    $this->save();
  }

  /**
  * Returns clicks from the database
  * given the parameters
  */
  public static function clicks( $params = null )
  {
    $ci = &get_instance();
    if( array_key_exists('by_page', $params) )
      return $ci->db
              ->select('count(*) as clicks, social_clicks.page')
              ->where('deleted', 0)
              ->where('page !=', 0)
              ->group_by('page')
              ->order_by('clicks DESC')
              ->get('social_clicks')
              ->result();

    if( array_key_exists('start_date', $params) )
    {
      $ci->db->where('created >=', $params['start_date']);
    }
    if( array_key_exists('group_by_network', $params) )
    {
      $ci->db->group_by('type');
    }
    if( array_key_exists('clicker_id', $params) )
    {
      if( $params['clicker_id'] == 'logged_out')
        $ci->db->where('clicker_id IS NULL', null);
      else
        $ci->db->where('clicker_id', $params['clicker_id']);
      return $ci->db
              ->select('IF(social_clicks.receiver_id = 0, \'HiretheWorld\',users.user_name) as owner_name', false)
              ->select('social_clicks.*')
              ->where('deleted', 0)
              ->where('page !=', 0)
              ->join('users', 'users.id = social_clicks.receiver_id', 'left')
              ->order_by('social_clicks.page')
              ->get('social_clicks')
              ->result();
    }
    if( array_key_exists('receiver_id', $params) )
    {
      return $ci->db
              ->select('IF(social_clicks.clicker_id IS NULL, \'Logged Out User\',users.user_name) as clicker_name', false)
              ->select('social_clicks.*')
              ->where('deleted', 0)
              ->where('page !=', 0)
              ->where('receiver_id', $params['receiver_id'])
              ->join('users', 'users.id = social_clicks.clicker_id', 'left')
              ->order_by('social_clicks.page')
              ->get('social_clicks')
              ->result();
    }
    if( array_key_exists('page', $params) )
      return $ci->db
              ->select('IF(social_clicks.clicker_id IS NULL, \'Logged Out Users\',users.user_name) as clicker_name', false)
              ->select('count(*) as clicks')
              ->select('social_clicks.clicker_id, social_clicks.ref, social_clicks.type')
              ->where('deleted', 0)
              ->where('page !=', 0)
              ->where('page', $params['page'])
              ->join('users', 'users.id = social_clicks.clicker_id', 'left')
              ->group_by('clicker_id, ref, type')
              ->order_by('clicks DESC, social_clicks.clicker_id, social_clicks.ref')
              ->get('social_clicks')
              ->result();
    elseif( array_key_exists('clicker', $params) )
      return $ci->db
              ->where('deleted', 0)
              ->where('page !=', 0)
              ->select('COUNT(*) as clicks')
              ->select('social_clicks.clicker_id, IF(social_clicks.clicker_id IS NULL, \'Logged Out Users\',users.user_name) as user_name', false)
              ->join('users', 'users.id = social_clicks.clicker_id', 'left')
              ->group_by('users.id')
              ->order_by('clicks DESC')
              ->get('social_clicks')
              ->result();
    elseif( array_key_exists('receiver', $params) )
      return $ci->db
              ->where('deleted', 0)
              ->where('page !=', 0)
              ->select('COUNT(*) as clicks')
              ->select('social_clicks.receiver_id, IF(social_clicks.receiver_id = 0, \'HiretheWorld\',users.user_name) as user_name', false)
              ->join('users', 'users.id = social_clicks.receiver_id', 'left')
              ->group_by('users.id')
              ->order_by('clicks DESC')
              ->get('social_clicks')
              ->result();
  }

  /**
  * Returns totals given the
  * parameter
  */
  public function totals( $type, $params = null )
  {
    $ci = &get_instance();
    if( $type == 'clickers' )
    {
      if( !empty($params['page']) )
        $ci->db->where('page', $params['page']);
      return $ci->db
              ->select('distinct clicker_id', false)
              ->where('deleted', 0)
              ->where('page !=', 0)
              ->group_by('social_clicks.clicker_id')
              ->get('social_clicks')
              ->num_rows();
    }
    elseif( $type == 'clicks' )
      return $ci->db
              ->select('count(*) as total')
              ->where('deleted', 0)
              ->where('page !=', 0)
              ->get('social_clicks')
              ->row()->total;
  }
}
