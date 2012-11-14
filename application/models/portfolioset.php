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
  var $contest_Id;
  var $last_modified;
  var $cover_item_id;

  public function __construct()
  {
    parent::__construct();
    $this->_table = 'portfolio_sets';
  }

  public function generateFromContest()
  {
  }

  public function items()
  {
  }

  /**
   * coverItem retrieves cover item based on cover_item_id.
   * 
   * @access public
   * @return void
   */
  public function coverItem()
  {
    $ci = &get_instance();
    $index = '_portfolio_' . $this->id . '_cover_item';

    if ( !isset($this->_custom_vars[$index] ) )
    {
      $this->$index = $ci->db->where('set_id = '.$this->id)->join('portfolio_items','portfolio_sets.cover_item_id = portfolio_items.id')->get('portfolio_sets')->row();
      $this->_custom_vars[$index] = true;
    }

    return $this->$index;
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

  public function setTags($tags)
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

  public function setVisible($visible = true)
  {
    $this->visible = $visible;
    $this->save();
  }

  /**
   * hide shorthand function for setVisible(false)
   * 
   * @access public
   * @return void
   */
  public function hide()
  {
    $this->setVisible(false);
  }

  /**
   * show shorthand function for setVisible(true)
   * 
   * @access public
   * @return void
   */
  public function show()
  {
    $this->setVisible(true);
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
