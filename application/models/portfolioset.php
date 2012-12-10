<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');

/**
 * PortfolioSet
 *
 * @uses BaseModel
 * @package HTW
 * @subpackage portfolio
 */
class PortfolioSet extends BaseProject
{
  var $id;
  var $spid;
  var $user_id;
  var $cover_item_id;
  var $title;
  var $sort_order;
  var $description;
  var $url;
  var $featured;
  var $contest_id;
  var $last_modified;
  var $visible;
  var $deleted;

  var $_ci;

  public function __construct()
  {
    parent::__construct();
    $this->_table = 'portfolio_sets';
    $this->_ci = &get_instance();

    $this->_project_type = 81; // arbitrary number
    $this->_project_field_owner_id = 'user_id';
    $this->_project_field_status = '';
    $this->_project_field_name = 'title';
  }

  public function save()
  {
    $this->last_modified = dbtime();
    parent::save();
  }

  public function delete()
  {
    if (!$this->isContest())
    {
      $this->deleted = 1;
      $this->save();
      foreach($this->items() as $item)
      {
        $item = $this->pItem->load($item);
        $item->delete();
      }
      $this->_ci->load->model('tag');
      $this->tag->deleteTagsForThing($this->spid);
    }
    else
    {
      header('HTTP/1.0 500 Can\'t delete a contest set');
    }
  }

  /**
   * items returns all items in set, regardless of visibility
   *
   * @access public
   * @return void
   */
  public function items()
  {
    $index = '_portfolioset_items_' . $this->id;

    if ( !isset($this->_custom_vars[$index] ) )
    {
      $this->$index = $this->_ci->db->where('set_id = '.$this->id)->where('portfolio_items.deleted', 0)->join('portfolio_items','portfolio_sets.id = portfolio_items.set_id')->order_by('portfolio_items.sort_order', 'asc')->get('portfolio_sets')->result();
      $this->_custom_vars[$index] = true;
    }

    return $this->$index;
  }

  /**
   * numberOfItems returns number of visible items in set
   *
   * @access public
   * @return void
   */
  public function numberOfItems()
  {
    $index = '_portfolioset_numitems_' . $this->id;

    if ( !isset($this->_custom_vars[$index] ) )
    {
      $this->$index = $this->_ci->db->where('set_id = '.$this->id)->where('portfolio_items.deleted', 0)->where('portfolio_items.visible', 1)->join('portfolio_items','portfolio_sets.id = portfolio_items.set_id')->order_by('portfolio_items.sort_order', 'asc')->count_all_results('portfolio_sets');
      $this->_custom_vars[$index] = true;
    }

    return $this->$index;
  }

  /**
   * getNextNumber returns the next number for use by portfolio_item->sort_order
   *
   * @access public
   * @return void
   */
  public function getNextNumber()
  {
    $num = $this->_ci->db->select('MAX(sort_order)')->from('portfolio_items')->where('set_id', $this->id)->get()->result();
    return ++$num;
  }

  public function owner()
  {
    return $this->getRelatedModel('htw_user', 'user_id');
  }

  /**
   * coverItem retrieves cover item based on cover_item_id.
   *
   * @access public
   * @return void
   */
  public function coverItem()
  {
    return $this->getRelatedModel('portfolioItem', 'cover_item_id');
  }

  public function setCoverItem($cover_item)
  {
    if (is_numeric($cover_item))
    {
      $this->cover_item_id = $cover_item;
      $this->coverItem()->show(); // force items to be visible
    }
    $this->save();
  }

  public function shortDescription()
  {
    $string = $this->_html->description;
    if( strlen($string) > 140)
    {
      $string = preg_replace('/\s+?(\S+)?$/', '...', substr($string, 0, 140));
    }
    return $string;
  }

  public function isContest()
  {
    return (is_numeric($this->contest_id) and $this->contest_id !== 0);
  }

  /**
   * originContest returns a project object of the originating contest. if set is user-created, returns null.
   *
   * @access public
   * @return void
   */
  public function originContest()
  {
    $contest = null;

    if ($this->isContest())
    {
      $contest = $this->getRelatedModel('project', 'contest_id');
    }

    return $contest;
  }

  /**
   * getTags returns array of tags associated with set
   *
   * @param  string    $type    The type of tags you want, 'industry', 'product', 'adjective'. Optional
   * @access public
   * @return void
   */
  public function getTags($type = null)
  {
    $this->index = '_portfolioset_tags_' . $this->id . '_tags_' . $type;

    if ( !isset($this->_custom_vars[$this->index] ) )
    {
      $this->_ci->load->model('tag');
      if ($type !== null) {
        $this->index = $this->tag->getTagsForThing($this->spid, Tag::$_TYPES[$type]);
      } else {
        $this->index = $this->tag->getTagsForThing($this->spid);
      }
    }

    return $this->index;
  }

  public function setTags($tags)
  {

  }

  // VISIBILITY FUNCTIONS

  public function isVisible()
  {
    return $this->project_get_visible();
  }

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

  /**
   * Return all undeleted comments for this project.
   *
   * @return array : stdClass (comments)
   */
  public function comments($deleted = 0)
  {
    $index = '_comments_' . $this->id;
    if (!isset($this->_custom_vars[$index]))
    {
      $project_id = $this->project_get_project_id();

      $ci = &get_instance();
      $ci->db
        ->from('comments')
        ->where('project_id', $project_id)
        ->where('freelancer_id', null)
        ->where('feedback', 0)
        ->order_by('date', 'desc');

      if (empty($deleted))
      {
        $ci->db->where('deleted', 0);
      }

      $this->_custom_vars[$index] = $ci->db->get()->result();
    }

    return $this->_custom_vars[$index];
  }

  /****************************************************************
   * BaseProject FUNCTIONALITY
   ****************************************************************/

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_visible()
  {
    $visible = $this->visible;
    if ($this->isContest())
    {
      $ci = &get_instance();
      $ci->load->model('SystemProject', 'sp', true);

      $ci->sp->read_job(SystemProject::type_id("designtourney"), $this->contest_id);
      $visible = $visible && $ci->sp->project_visible;
    }
    return $visible;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_global_status()
  {
    // status is not currently used
    return 16;
  }

  /**
   * See superclass documentation.
   *
   * @return date
   */
  public function project_get_date()
  {
    return $this->last_modified;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_amount()
  {
    // amount is currently not used
    return 0;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_total()
  {
    // total is currently not used
    return 0;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_entries()
  {
    // return null so that we don't modify entries because we might want
    // to count the number of entries in this set
    return null;
  }

  /****************************************************************
   * BACK-END VALIDATION
   ****************************************************************/
  public function validateChild()
  {
    return true;
  }

}
