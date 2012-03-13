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
  /** @var integer */
  var $type;
  /** @var integer */
  var $page;
  /** @var string */
  var $ref;
  /** @var string */
  var $link;


  static $_TYPES = array(
    array('id'=>1, 'code'=>'fb', 'name'=>'facebook' ),
    array('id'=>2, 'code'=>'gp', 'name'=>'google plus' ),
    array('id'=>3, 'code'=>'tw', 'name'=>'twitter' ),
    array('id'=>4, 'code'=>'li', 'name'=>'linkedin' ),
  );

  static $_PAGES = array(
    array('id'=>1, 'code'=>'pr', 'name'=>'profile'),
    array('id'=>2, 'code'=>'dc', 'name'=>'design contest'),
    array('id'=>3, 'code'=>'fp', 'name'=>'project'),
    array('id'=>4, 'code'=>'de', 'name'=>'design entry'),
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
        if( $type['code'] == $param or $type['name'] == $param )
          return (object) $type;
      }
    }
  }


  /**
  * Returns a proper user object given
  * a link that's being shared
  */
  public static function getReceiver( $url, $page )
  {
    $ci = &get_instance();
    switch( self::getPage( $page )->code )
    {
      case 'pr':
        if( preg_match('/\/([^\/]+)\/?$/', $url, $matches) )
        {
          $user = $ci->load->model_temp('htw_user', true);
          $username = $matches[1];
          $user->read( array('user_name'=>$username) );
          return $user;
        }
        else
        {
          return false;
        }
      break;
    }
  }

  /**
  * Returns a proper page that's being
  * shared, given the id or code or name
  */
  public static function getPage( $param )
  {
    if( is_numeric($param) )
    {
      foreach( self::$_PAGES as $page )
      {
        if( $page['page'] == $param )
          return (object) $page;
      }
    }
    else
    {
      foreach( self::$_PAGES as $page )
      {
        if( $page['code'] == $param or $page['name'] == $param )
          return (object) $page;
      }
    }
  }
}
