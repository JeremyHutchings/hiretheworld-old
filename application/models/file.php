<?
class File extends BaseModel
{
  // db attributes;
  var $id;
  var $project_id;
  var $name;
  var $hashed_name;
  var $type;
  var $date;

  static $_BUCKETS = array(
    array(
      'id'=>1
      'purpose'=>'vt_contest_brief',
      'code'=>'vcb',
      'bucket'=>'vt-contests-files'  
    )
  );
  // Any NON-DB Attribute MUST start with _
  var $_table;
  function __construct()
  {
    parent::__construct();
    $this->_table = 'files';
  }

  /**
	 * call parent::populate
	 *
	 * @param object|array $input
	 */

  public function link()
  {
    $ci = & get_instance();
    $ci->load->helper('s3_auth');
    $files = array();
      return get_link(config_item('container_bucket'), $this->bucket().'/'.$file->file);
  }
  
  /**
	 * Returns a type object based on the given type parameter.
	 *
	 * @param string|int $type : string to search by code, int to search by id 
	 */
  public function type($type)
  {
    foreach( self::$_BUCKETS as $bucket )
    {
      $bucket = object($bucket);
      if ( $type == $bucket->id or $type == $bucket->code or $type == $bucket->purpose ) 
        return $bucket;
    }
    return false; 
  }

  /**
	 * Return the bucket as an object that's tied to the
   * type field of the file object.
	 *
	 */
  public function bucket()
  {
    foreach( self::$_BUCKETS as $bucket )
    {
      $bucket = object($bucket);
      if( $type == $bucket->id ) 
        return $bucket;
    }
    return false;
  }

	public function validateChild()
	{
    $valid = true;
    return $valid;
	}
}
