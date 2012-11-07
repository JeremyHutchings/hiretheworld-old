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

  public function thumbFile()
  {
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
