<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');

/**
 * PortfolioItem
 *
 * @uses BaseModel
 * @package HTW
 * @subpackage portfolio
 */
class PortfolioItem extends BaseModel
{
  var $id;
  var $user_id;
  var $set_id;
  var $description;
  var $visible;
  var $image;

  /** constructor */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'portfolio_items';
  }

  public function parentSet()
  {
  }

  public function isCover()
  {
  }

  /**
   * Returns the file corresponding to the current entry item.
   *
   * @return {object} file model object
   */
  public function file()
  {
    $self = $this;
    return $this->scache(__METHOD__, function($id) use ($self) {
      $ci = &get_instance();
      $file = $ci->load->model_temp('file', true);
      $file->read(array('source_id' => $id, 'type' => $file->type('pf')->id, 'deleted' => 0));
      return $file;
    }, array($this->id));
  }

  /**
   * thumbFile 
   * 
   * @access public
   * @return void
   * TODO: if is contest entry, use entry->thumbFile instead?
   */
  public function thumbFile()
  {
    $self = $this;
    return $this->scache(__METHOD__, function($id) use ($self) {
      $ci = &get_instance();
      $file = $ci->load->model_temp('file', true);

      $ci->db
        ->from($file->_table)
        ->where('source_id', $id)
        ->where('type', $file->type('pf')->id)
        ->where('deleted', 0)
        ->limit(1);

      $query = $ci->db->get();
      if ($query->num_rows() < 1)
      {
        return '';
      }
      $file->load($query->row());

      $url = $file->thumb();
      return $url;
    }, array($this->id));
  }

  /**
   * tags returns array of tags associated with item
   *
   * @access public
   * @return void
   */
  public function tags()
  {
  }

  public function setTags($tags)
  {
  }

  // VISIBILITY FUNCTIONS

  public function isVisible()
  {
  }

  public function setVisible($visible = true)
  {
    $this->visible = $visible;
    $this->save();
  }

  public function hide()
  {
  }

  public function show()
  {
  }

  // HEART/EYEBALL/SOCIAL COUNTS

  // MOVING FUNCTIONS

  public function moveBefore()
  {
  }

  public function moveAfter()
  {
  }

  public function validateChild()
  {
    return true;
  }

}
