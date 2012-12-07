<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');

/**
 * PortfolioItem
 *
 * @uses BaseModel
 * @package HTW
 * @subpackage portfolio
 */
class PortfolioItem extends BaseProject
{
  var $id;
  var $spid;
  var $user_id;
  var $set_id;
  var $title;
  var $url;
  var $description;
  var $sort_order;
  var $deleted;
  var $visible;
  var $file_id;

  // these will be dropped after portfolio migration
  var $image;
  var $category;
  var $featured;
  var $ddate;
  var $allow_comments;

  /** constructor */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'portfolio_items';

    // super class variables
    $this->_project_type = 82; // arbitrary number
    $this->_project_field_owner_id = 'user_id';
    $this->_project_field_deleted = 'deleted';
    $this->_project_field_status = '';
    $this->_project_field_name = 'title';
  }


  /**
   * changeItemsOrder does a bulk update on the items' sort_order field
   *
   * @param array $items an array of item IDs in the desired order
   * @access public
   * @return void
   */
  public static function changeItemsOrder($items = array())
  {
    $ci = &get_instance();
    $ci->db->update_batch('portfolio_items', $items, 'id');
  }

  public function delete()
  {
    if (!$this->isEntry())
    {
      $this->deleted = 1;
      $this->save();
    }
    else
    {
      header('HTTP/1.0 500 Can\'t delete an entry');
    }
  }

  /**
   * parentSet returns the set object containing this item
   *
   * @access public
   * @return void
   */
  public function parentSet()
  {
    return $this->getRelatedModel('PortfolioSet', 'set_id');
  }

  /**
   * isCover checks whether this item is a cover item
   *
   * @access public
   * @return void
   */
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
    $file = $this->file();
    return ($file->exists()) ? ($this->file()->type()->code == 'dce') : false;
  }

  /**
   * entry returns the entry object from which this item originated, or null
   * if the item was custom uploaded.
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
   * @param integer $type Which type of tags do you want? Optional.
   *
   * @access public
   * @return void
   */
  public function getTags($type = null)
  {
    $this->index = '_portfolioitem_tags_' . $this->id . '_tags_' . $type;

    if ( !isset($this->_custom_vars[$this->index] ) )
    {
      $ci = &get_instance();
      $ci->load->model('tag');
      if ($type !== null) {
        $this->index = $this->tag->getTagsForThing($this->spid, Tag::$_TYPES[$type]);
      } else {
        $this->index = $this->tag->getTagsForThing($this->spid);
      }
    }

    return $this->index;
  }

  public function setTags($tags, $type)
  {
    $ci = &get_instance();
    $ci->load->model('tag');
    return $this->tag->setAllTagsForThing($this->spid, $tags, $type);
  }

  // VISIBILITY FUNCTIONS

  public function isVisible()
  {
    return $this->visible;
  }

  public function setVisible($visible = true)
  {
    if ($this->isCover() && !$visible)
    {
      header('HTTP/1.0 500 Can\'t hide a cover item');
    }
    else
    {
      $this->visible = $visible;
      $this->save();
    }
  }

  public function hide()
  {
    $this->setVisible(false);
  }

  public function show()
  {
    $this->setVisible(true);
  }

  // HEART/EYEBALL/SOCIAL COUNTS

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
    // Items may have the visibility flag set, but this flag may not be
    // used indepently.  Always join with the parent and only show if
    // both this flag AND the parent's visiblity flag are not 0.
    return ($this->visible && (!$this->deleted)) ? 1 : 0;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_featured()
  {
    return $this->featured;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_global_status()
  {
    // status is not currently used
    return 0;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_parent_id()
  {
    $parent = $this->parentSet();
    return (empty($parent) || (!$parent->exists())) ? '(null)' : $parent->project_get_project_id();
  }

  /**
   * See superclass documentation.
   *
   * @return date
   */
  public function project_get_date()
  {
    return $this->ddate;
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
    // number of entries is always 1
    return 1;
  }

  /****************************************************************
   * BACK-END VALIDATION
   ****************************************************************/
  public function validateChild()
  {
    return true;
  }

}
