<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');

/**
 * PortfolioSet
 *
 * @uses BaseModel
 * @package HTW
 * @subpackage portfolio
 */
class PortfolioSet extends BaseModel
{
  var $id;
  var $user_id;
  var $title;
  var $description;
  var $url;
  var $visible;
  var $pinned;
  var $contestId;
  var $lastModified;

  public function __construct()
  {
    parent::__construct();
    $this->_table = 'portfolio_sets';
  }

  public function create()
  {
  }

  public function generateFromContest()
  {
  }

  /**
   * delete deletes the set and all its constituent items
   *
   * @access public
   * @return void
   */
  public function delete()
  {
  }

  public function items()
  {
  }

  public function coverItem()
  {
  }

  public function originContest()
  {
  }

  /**
   * tags returns array of tags associated with set
   * 
   * @param mixed $filter industry, product, adjective, or all
   * @access public
   * @return void
   */
  public function tags($filter = 'all')
  {
  }

  public function setTags($tags = [])
  {
  }

  /**
   * isWinner checks whether this set came from a winning contest
   * 
   * @access public
   * @return void
   */
  public function isWinner()
  {
  }

  public function setLastModified()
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

  // PINNING FUNCTIONS

  public function isPinned()
  {
  }

  public function setPinned()
  {
  }

  public function pin()
  {
  }

  public function unpin()
  {
  }

  // HEART/EYEBALL/SOCIAL COUNTS

  // TRAVERSING FUNCTIONS

  public previousSet()
  {
  }

  public nextSet()
  {
  }

  // MOVING FUNCTIONS

  public moveBefore()
  {
  }

  public moveAfter()
  {
  }
}
