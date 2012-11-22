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
  var $file_id;

  /** constructor */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'portfolio_items';
  }

  public function parentSet()
  {
    return $this->getRelatedModel('PortfolioSet', 'set_id');
  }

  public function isCover()
  {
    return ($this->parentSet()->cover_item_id == $this->id );
  }

  /**
   * isEntry checks if this item originated from a contest entry
   * 
   * @access public
   * @return void
   */
  public function isEntry()
  {
    return ($this->file()->type()->code == 'dce');
  }

  /**
   * entry returns the entry object from which this item originated
   * 
   * @access public
   * @return void
   */
  public function entry()
  {
    $index = '_portfolioitem_' . $this->id . '_entry';
    if ($this->isEntry() && !isset($this->_custom_vars[$index]))
    {
      $this->$index = NULL;
      $ci = &get_instance();
      $ci->load->model('entry', 'entry', true);
      $this->$index = $ci->entry->read($this->file()->source_id);
      $this->_custom_vars[$index] = $this->$index;
    }
    return $this->$index;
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
      $file->read(array('id' => $self->file_id, 'deleted' => 0));
      return $file;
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
