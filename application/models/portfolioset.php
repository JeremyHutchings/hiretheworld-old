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
  var $featured;
  var $contest_id;
  var $last_modified;
  var $items_order;
  var $cover_item_id;

  var $_ci;

  public function __construct()
  {
    parent::__construct();
    $this->_table = 'portfolio_sets';
    $this->_ci = &get_instance();
  }


  public function items()
  {
    $index = '_portfolio_' . $this->id . '_items';

    if ( !isset($this->_custom_vars[$index] ) )
    {
      // if it was contest-generated, fetch entries
      if ( is_numeric($this->contest_id) )
      {
      }
      else
      {
        $this->$index = $this->_ci->db->where('set_id = '.$this->id)->join('portfolio_items','portfolio_sets.id = portfolio_items.set_id')->get('portfolio_sets')->result();
        $this->_custom_vars[$index] = true;
      }
    }

    return $this->$index;
  }

  public function owner()
  {
    $index = '_portfolio_' . $this->id . '_owner';

    if ( !isset($this->_custom_vars[$index] ) )
    {
      $owner = $this->_ci->load->model_temp('htw_user',true);
      $owner->read($this->user_id);
      $this->$index = $owner;
      $this->_custom_vars[$index] = true;
    }

    return $this->$index;
  }

  /**
   * coverItem retrieves cover item based on cover_item_id.
   *
   * @access public
   * @return void
   */
  public function coverItem()
  {
    $index = '_portfolio_' . $this->id . '_cover_item';

    if ( !isset($this->_custom_vars[$index] ) )
    {
      $this->$index = $this->_ci->db->where('set_id = '.$this->id)->join('portfolio_items','portfolio_sets.cover_item_id = portfolio_items.id')->get('portfolio_sets')->row();
      $this->_custom_vars[$index] = true;
    }

    return $this->$index;
  }

  /**
   * originContest returns a project object of the originating contest. if set is user-created, returns null.
   * 
   * @access public
   * @return void
   */
  public function originContest()
  {
    $index = '_portfolio_' . $this->id . '_origin_contest';

    if ( !isset($this->_custom_vars[$index] ) )
    {
      if (is_numeric($this->contest_id))
      {
        $this->load->model("project", "project", true);
        $this->project->read($this->contest_id);
        $this->$index = $this->project;
        $this->_custom_vars[$index] = true;
      }
    }

    return $this->$index;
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

  //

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
