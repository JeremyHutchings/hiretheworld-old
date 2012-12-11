<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the portfolio model
 *
 * This class manages the table for portfolio.
 *
 * @package HTW
 * @subpackage users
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

  /** portfolio constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'portfolio_items';
  }

  /**
   * Returns a featured portfolio item of the given user.
   * If there is no featured item - returns the latest portfolio item.
   * If the portfolio is empty - returns an empty item.
   *
   * @param {mixed} $owner : portfolio owner user object or integer id
   *
   * @return {mixed} : instance of the Portfolio class or boolean false
   */
  public static function featuredItem($owner)
  {
    $ownerId = self::checkId($owner);
    if( !$ownerId ) return false;

    $ci = &get_instance();
    $ci->load->model('portfolio');

    // Trying to find a featured item
    $conditions = array('user_id' => $ownerId, 'deleted' => 0, 'featured' => 1);
    $cnt = $ci->portfolio->count( $conditions );
    if( $cnt > 0 )
    {
      $data = $ci->portfolio->get($conditions, array('ddate' => 'DESC'));
      $ci->portfolio->load($data[rand(0, $cnt-1)]);
    }
    else
    {
      // No featured items? Is there any item in this portfolio?
      $conditions = array('user_id' => $ownerId, 'deleted' => 0);
      $cnt = $ci->portfolio->count( $conditions );
      if( $cnt > 0 )
      {
        $ci->db->limit(1);
        $data = $ci->portfolio->get( $conditions, array('ddate' => 'DESC') );
        $ci->portfolio->load($data[0]);
      }
      else $ci->portfolio->clear();
    }

    return $ci->portfolio;
  }

  /**
   * Returns the file corresponding to the current portfolio item.
   * Ignores all the previous (deleted) files
   *
   * @return {object} file model object
   */
  public function file()
  {
    $index = '_file_portfolio_'.$this->id;
    if( !isset($this->_custom_vars[$index]) or !$this->_custom_vars[$index]->exists() or ($this->_custom_vars[$index]->deleted == 1) )
    {
      $ci = &get_instance();
      $file = $ci->load->model_temp('file', true);
      $file->read( array('source_id' => $this->id, 'type' => $file->type('pf')->id, 'deleted'=>0) );
      $this->_custom_vars[$index] = $file;
    }
    return $this->_custom_vars[$index];
  }

  /**
   * soft-delete current portfolio item
   */
  public function delete()
  {
    $this->deleted = 1;
    return $this->save();
  }

  /**
   * Makes current portfolio item featured.
   * All the other items of the same portfolio will become not featured.
   */
  public function makeFeatured()
  {
    $ci = &get_instance();

    $ci->db->update($this->_table, array('featured'=>0), array('user_id'=>$this->user_id));
    $this->featured = 1;
    $this->save();
  }

  /**
   * getTags returns array of tags that belong to all the stuff in this portfoio.
   *
   * @param mixed $filter industry, product, adjective, or all
   * @access public
   * @return void
   */
  public function getTags($type = 'all')
  {
    // TODO: filters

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
