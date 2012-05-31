<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the country model
 *
 * This class manages the table of countries.
 *
 * @package HTW
 * @todo verification of documentation
 */
class SocialIncentive extends BaseModel
{
  // db attributes;
  /** @var integer */
  var $id;
  /** @var integer */
  var $source_id;
  /** @var integer */
  var $source_type;
  /** @var datetime */
  var $created;
  /** @var integer */
  var $incentive_id;
  /** @var integer */
  var $deleted;


  static $_INCENTIVES = array(
    array('id'=>1, 'code'=>'c5', 'name'=>'5 dollar credit' ),
    array('id'=>2, 'code'=>'ff', 'name'=>'featured posting' ),
  );

  static $_SOURCE_TYPES = array(
    // incentives for a freelance job
    array('id'=>1, 'code'=>'job', 'incentives'=>array('c5', 'ff')),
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
    $this->_table = 'social_incentives';
  }

  /**
  * Save the social incentive object
  * and also save the proper reward
  * for the incentive
  */
  public function saveForJob( $job )
  {
    switch( $this->incentive_id )
    {
      // Award a 5 dollar credt
      case 1:

      break;
      // Feature job for free
      case 2:
        // Get the feature as an object
        $features[] = $job->feature('f', true)->id;
        $job->saveFeatures( null, $features, date('Y-m-d H:i:s') );
        $job->save();
        $this->save();
      break;
    }
  }

  /**
  * Returns the social incentives
  * recorded for a job
  */
  public static function forJob( $job )
  {
    $ci = &get_instance();
    return $ci->db->where('deleted', 0)->where('source_id', $job->id)->where('source_type', self::sourceType('job')->id)->get('social_incentives')->result();
  }

  /**
  * Returns a stdClass object
  * of the source type given the parameter
  */
  public static function sourceType( $param )
  {
    // If we're passing in a number, then try
    // to look up the type by id
    if( is_numeric($param) )
    {
      foreach( self::$_SOURCE_TYPES as $type )
      {
        if( $type['id'] == $param )
          return (object) $type;
      }
    }
    // Otherwise, look by code
    else
    {
      foreach( self::$_SOURCE_TYPES as $type )
      {
        if( $type['code'] == $param )
          return (object) $type;
      }
    }
  }

  /**
  * Returns a stdClass object
  * of the incentive given the parameter
  */
  public static function incentive( $param )
  {
    // If we're passing in a number, then try
    // to look up the type by id
    if( is_numeric($param) )
    {
      foreach( self::$_INCENTIVES as $incentive )
      {
        if( $incentive['id'] == $param )
          return (object) $incentive;
      }
    }
    // Otherwise, look by code
    else
    {
      foreach( self::$_INCENTIVES as $incentive )
      {
        if( $incentive['code'] == $param )
          return (object) $incentive;
      }
    }
  }
}
