<?
/**
 * the portfolio model
 *
 * This class manages the table for portfolio.
 *
 * @package application
 * @subpackage models
 */
class Portfolio extends BaseModel
{
  // db attributes;
  /** @var integer portfolio id */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var string */
  var $title;
  /** @var integer */
  var $category;
  /** @var string */
  var $url;
  /** @var string */
  var $image;
  /** @var string */
  var $description;
  /** @var date */
  var $ddate;
  /** @var integer */
  var $featured;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static string */
  public static $_FILE_BUCKET = 'porfolio-images';

  /** portfolio constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'portfolio';
  }

  /**
   * Returns a list of all portfolio items of the given user, ordered by ddate.
   *
   * @param {mixed} $owner : portfolio owner user object or integer id
   *
   * @return array : stdClass (portfolio)
   */
  public function all($owner)
  {
    if (is_object($owner))
    {
      if( $owner->exists() )
        $this->db->where( 'user_id = '.$owner->id);
      else return array();
    }
    else $this->db->where( 'user_id = '.$owner);

    $this->db->order_by('ddate','DESC');

    return $this->db->from($this->_table)->get()->result();
  }

  /**
   * Returns an image name for a featured portfolio item of the given user.
   * If there is no featured item - returns the latest portfolio item.
   * If the portfolio is empty - returns false.
   *
   * @param {mixed} $owner : portfolio owner user object or integer id
   *
   * @return string
   */
  public function featured($owner)
  {
    if (is_object($owner))
    {
      if( $owner->exists() )
        $owner_id = $owner->id;
      else return false;
    }
    else $owner_id = $owner;

    $index = '_featured_'.$owner->id;
    if (isset($this->_custom_vars[$index])) return $this->$index;
    else
    {
      $this->db->where( 'user_id = '.$owner_id)->where('featured = 1')->order_by('ddate','DESC');
      $res = $this->db->from($this->_table)->get()->result();
      if (count($res) > 0) $this->$index = $res[0]->image;
      else
      {
        $this->db->where( 'user_id = '.$owner_id)->order_by('ddate','DESC');
        $res = $this->db->from($this->_table)->get()->result();
        if (count($res) > 0) $this->$index = $res[0]->image;
        else return false;
      }
      return $this->$index;
    }
  }

  /**
   * Saves an image file for current portfolio item. Returns 'true' if successful.
   *
   * @param {array} $file_data: file data to be saved
   *
   * @return boolean
   */
  public function saveImage($file_data)
  {
    $CI = &get_instance();
    $CI->load->library('s3');
    $contents = file_get_contents($file_data['full_path']);
    if( $this->s3->putObject($file_data['file_name'],$contents, self::$_FILE_BUCKET, 'authenticated-read', $file_data['file_type'], NULL, true) )
    {
      $this->image = $file_data['file_name'];
      $this->save();
      unlink($file_data['full_path']);
      return true;
    }
    else
    {
      return false;
    }
  }

  /**
   * Makes current portfolio item featured.
   * All the other items of the same portfolio will become not featured.
   */
  public function makeFeatured()
  {
    $this->db->update($this->_table,array('featured'=>0),array('user_id'=>$this->user_id));
    $this->featured = 1;
    $this->save();
  }

	public function validate()
	{
	
		// add in validation rules
	
		/*$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'ID', 'is_natural_no_zero');
		...
		return ( $this->form_validation->run() );*/
		
		return true; // delete when validation rules exists
	}
}
?>