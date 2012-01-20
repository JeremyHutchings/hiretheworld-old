<?
/**
 * the portfolio model
 *
 * This class manages the table for portfolio.
 *
 * @package Application
 * @subpackage Models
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

  public static $_FILE_THUMB_BUCKET = 'portfolio-images/thumbs';

  /** portfolio constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'portfolio_item';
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

    $this->db->order_by('ddate DESC, id DESC');

    return $this->db->from($this->_table)->get()->result();
  }

  /**
   * Returns a number of portfolio items of the given user
   *
   * @param {mixed} $owner : portfolio owner user object or integer id
   *
   * @return int : stdClass (portfolio)
   */
  public function numberOfPortfolio($owner)
  {
    $user_id = self::checkId($owner);
    if(!$user_id) return 0;

    $index = '_has_verified_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->db->where( 'user_id = '.$user_id);
      $this->_custom_vars[$index] = $this->db->select('COUNT(*) cnt')->get($this->_table)->row()->cnt;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * Returns an image name for a featured portfolio item of the given user.
   * If there is no featured item - returns the latest portfolio item id.
   * If the portfolio is empty - returns false.
   *
   * @param {mixed} $owner : portfolio owner user object or integer id
   *
   * @return integer
   */
  public function featured($owner)
  {
    $owner_id = self::checkId($owner);
    if(!$owner_id) return false;

    $index = '_featured_'.$owner_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->db->where( 'user_id = '.$owner_id)->where('featured = 1');
      $res = $this->db->get($this->_table)->result();
      if (count($res) > 0) 
        $this->$index = $res[0]->id;
      else
      {
        $this->db->where( 'user_id = '.$owner_id)->order_by('ddate', 'DESC');
        $res = $this->db->from($this->_table)->get()->result();
        if (count($res) > 0) 
          $this->$index = $res[0]->id;
        else 
          $this->$index = 0;
      }
    }
   return $this->$index;
  }

  /**
   * Returns the file corresponding to the current portfolio item.
   * Ignores all the previous (deleted) files
   *
   * @return {object} file model object
   */
  public function file()
  {
    $index = '_file_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = & get_instance();
      $file = $ci->load->model_temp('file');
      $file->read( array('source_id' => $this->id, 'type' => $file->type('pf')->id, 'deleted'=>0) );
      $this->_custom_vars[$index] = $file;
    }
    return $this->_custom_vars[$index];
  }  
  
  /**
   * Makes current portfolio item featured.
   * All the other items of the same portfolio will become not featured.
   */
  public function makeFeatured()
  {
    $this->db->update($this->_table, array('featured'=>0), array('user_id'=>$this->user_id));
    $this->featured = 1;
    $this->save();
  }

  public function createThumb($original)
  {
    $CI = &get_instance();
    $CI->load->helper('file');
    $folder_path = pathinfo($original);
    
    $config['image_library'] = 'gd2';
    $config['quality'] = 100;
    $config['source_image'] = $original;

    $thumb = $folder_path['dirname'].'/'.$this->id.'.png';

    // Resizes image to 190px max on height or width while maintaining aspect ratio
    unset($config);
    $config['image_library'] = 'gd2';
    $config['quality'] = 100;
    $config['source_image'] = $original;
    $config['maintain_ratio'] = true;
    $config['new_image'] = $thumb;
    $config['width'] = 190;
    $config['height'] = 190;
    if( create_thumb($config, $this->id.'.png', self::$_FILE_THUMB_BUCKET) )
    {
      unlink($thumb);
    }
    // @todo: create a small thumbnail for sidebar portfolio section
  }

	public function validateChild()
	{
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->valid_id_not_required( $this->user_id ) )
    {
      $this->session->set_validationmsg('Invalid user');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->title, 128 ) )
    {
      $this->session->set_validationmsg('Title cannot exceed max length of 128');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->category ) )
    {
      $this->session->set_validationmsg('Unable to determine category status');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->url, 256 ) )
    {
      $this->session->set_validationmsg('URL cannot exceed max length of 256');
      $valid = false;
    }
    // no validation required for description
    if( !$this->_ov->valid_date_not_required( $this->ddate ) )
    {
      $this->session->set_validationmsg('Invalid date');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->image, 256 ) )
    {
      $this->session->set_validationmsg('Image name cannot exceed max length of 256');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->featured ) )
    {
      $this->session->set_validationmsg('Unable to determine featured status');
      $valid = false;
    }
    return $valid;
	}
}