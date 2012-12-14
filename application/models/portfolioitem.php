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
    return $this->getRelatedModelTemp('PortfolioSet', 'set_id');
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
    static $temp_file = null;
    if (empty($temp_file))
    {
      $ci = &get_instance();
      $temp_file = $ci->load->model_temp('file', true);
    }

    $file = $this->file($temp_file);
    return ($file->exists()) ? ($this->file()->type()->code == 'dce') : false;
  }

  /**
   * entry returns the entry object from which this item originated, or null
   * if the item was custom uploaded.
   *
   * Try to read data from scache::PortfolioSet::preloadCoverItemEntries
   * first.
   *
   * If $obj is a dt_entry object, return that object loaded with data,
   * or create a new temporary object if not.
   *
   * @access public
   * @param object
   * @return object
   */
  public function entry($obj = null)
  {
    if (!$this->isEntry())
    {
      return null;
    }

    static $temp_file = null;
    if (empty($temp_file))
    {
      $ci = &get_instance();
      $temp_file = $ci->load->model_temp('file', true);
    }

    // try prefetched data first
    $source_id = $this->file($temp_file)->source_id;
    if ($this->scache_get($data, 'PortfolioSet::preloadCoverItemEntries') && (!empty($source_id)) && isset($data[$source_id]))
    {
      if ((!empty($obj)) && is_object($obj) && ($obj instanceof entry))
      {
        $load_obj = $obj;
      }
      else
      {
        $ci = &get_instance();
        $load_obj = $ci->load->model_temp('entry', true);
      }

      $load_obj->load($data[$source_id]);
      return $load_obj;
    }

    // fall back to query
    $self = $this;
    return $this->cache(__METHOD__, function($id) use ($self, $temp_file) {
      $ci = &get_instance();
      $entry = $ci->load->model_temp('entry', true);
      $entry->read($self->file($temp_file)->source_id);

      return $entry;
    }, array($this->id));
  }

  /**
   * Returns the file corresponding to the current entry item.
   *
   * Try to read data from scache::PortfolioSet::preloadCoverItemFiles
   * first.
   *
   * If $obj is a file object, return that object loaded with data, or
   * create a new temporary object if not.
   *
   * @param object
   * @return {object} file model object
   */
  public function file($obj = null)
  {
    // try prefetched data first
    if ($this->scache_get($data, 'PortfolioSet::preloadCoverItemFiles') && isset($data[$this->file_id]))
    {
      if ((!empty($obj)) && is_object($obj) && ($obj instanceof file))
      {
        $load_obj = $obj;
      }
      else
      {
        $ci = &get_instance();
        $load_obj = $ci->load->model_temp('file', true);
      }

      $load_obj->load($data[$this->file_id]);
      return $load_obj;
    }

    // fall back to query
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
    $self = $this;
    return $this->scache(__METHOD__, function($id, $type = null) use ($self) {
      $ci = &get_instance();
      $tag = $ci->load->model_temp('tag', true);
      if ($type !== null)
      {
        return $tag->getTagsForThing($self->spid, Tag::$_TYPES[$type]);
      }
      else
      {
        return $tag->getTagsForThing($this->spid);
      }
    }, array($this->id, $type));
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
