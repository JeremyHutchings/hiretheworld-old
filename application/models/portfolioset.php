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

  /**
   * save touches the timestamp before saving
   *
   * @access public
   * @return void
   */
  public function save()
  {
    $this->last_modified = dbtime();
    parent::save();
  }

  /**
   * saveWithoutTimestamp saves without touching timestamp; used for modifying set visibility and featuredness
   *
   * @access public
   * @return void
   */
  public function saveWithoutTimestamp()
  {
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
      Tag::deleteTagsForThing($this->spid);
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
    return $this->cache(__METHOD__, function($id) {
      $ci = &get_instance();
      return $ci->db->where('set_id', $id)->where('portfolio_items.deleted', 0)->join('portfolio_items', 'portfolio_sets.id = portfolio_items.set_id')->order_by('portfolio_items.sort_order', 'asc')->get('portfolio_sets')->result();
    }, array($this->id));
  }

  /**
   * preload data for method numberOfItems
   *
   * Takes an array of set ids, and returns a hash array keyed by set id
   * with count as value.
   *
   * @param array
   */
  public function preloadNumberOfItems($set_ids)
  {
    if (empty($set_ids))
    {
      $this->scache_reset('PortfolioSet::preloadNumberOfItems');
      return;
    }

    $set_ids = sanitize_integer_array($set_ids);
    $set_id_str = implode(',', $set_ids);

    $query = "
      SELECT set_id, COUNT(*) AS count
      FROM portfolio_sets
      JOIN portfolio_items ON portfolio_sets.id = portfolio_items.set_id
      WHERE set_id IN ({$set_id_str}) AND portfolio_items.deleted =  0 AND portfolio_items.visible =  1
      GROUP BY set_id;
    ";

    $ci = &get_instance();
    $data = $ci->db->query($query)->result();

    $this->scache_set(build_property_array_from_array($set_ids, $data, 'set_id', 'count', 0), 'PortfolioSet::preloadNumberOfItems');
  }

  /**
   * numberOfItems returns number of visible items in set
   *
   * Load from the prefetched data, or fall back to loading by query.
   *
   * @access public
   * @return integer
   */
  public function numberOfItems()
  {
    // try prefetched data first
    if ($this->scache_get($data, 'PortfolioSet::preloadNumberOfItems') && isset($data[$this->id]))
    {
      return $data[$this->id];
    }

    // fall back to query
    return $this->cache(__METHOD__, function($id) {
      $ci = &get_instance();
      return $ci->db->where('set_id', $id)->where('portfolio_items.deleted', 0)->where('portfolio_items.visible', 1)->join('portfolio_items','portfolio_sets.id = portfolio_items.set_id')->count_all_results('portfolio_sets');
    }, array($this->id));
  }

  /**
   * getNextItemNumber returns the next number for use by portfolio_item->sort_order
   *
   * @access public
   * @return void
   */
  public function getNextItemNumber()
  {
    $num = $this->_ci->db->select('MAX(sort_order) as num')->from('portfolio_items')->where('set_id', $this->id)->get()->row()->num;
    return ++$num;
  }

  /**
   * scache set owner
   */
  public function owner()
  {
    if ($this->scache_get($data, __METHOD__, array($this->user_id)))
    {
      return $data;
    }

    return $this->scache_set($this->getRelatedModelTemp('htw_user', 'user_id'), __METHOD__, array($this->user_id));
  }

  /**
   * preload system project visibility of origin contests
   *
   * The preloaded array of values is stored internally in the scache
   * and is retrieved by method project_get_visible.
   *
   * @param array
   */
  public function preloadSystemProjectVisible($set_ids)
  {
    if (empty($set_ids))
    {
      $this->scache_reset('PortfolioSet::preloadSystemProjectVisible');
      return;
    }

    $set_ids = sanitize_integer_array($set_ids);
    $set_id_str = implode(',', $set_ids);

    $query = "
      SELECT s.id, p.project_visible
      FROM portfolio_sets AS s
      INNER JOIN dt_projects AS dtp ON s.contest_id = dtp.id
      INNER JOIN projects AS p ON dtp.spid = p.project_id
      WHERE s.id IN ({$set_id_str});
    ";

    $ci = &get_instance();
    $data = $ci->db->query($query)->result();

    $this->scache_set(build_property_array_from_array($set_ids, $data, 'id', 'project_visible', 0), 'PortfolioSet::preloadSystemProjectVisible');
  }

  /**
   * preload files of set covers
   *
   * The preloaded array of files is stored internally in the scache and
   * is retrieved by method PortfolioItem::file.
   *
   * @param array
   */
  public function preloadCoverItemFiles($set_ids)
  {
    if (empty($set_ids))
    {
      $this->scache_reset('PortfolioSet::preloadCoverItemFiles');
      return;
    }

    $set_ids = sanitize_integer_array($set_ids);
    $set_id_str = implode(',', $set_ids);

    $query = "
      SELECT f.*
      FROM portfolio_sets AS s
      INNER JOIN portfolio_items AS i ON s.cover_item_id = i.id AND s.deleted = 0 AND s.visible = 1 AND i.deleted = 0 AND i.visible = 1
      INNER JOIN files AS f ON i.file_id = f.id AND f.deleted = 0
      WHERE s.id IN ({$set_id_str});
    ";

    $ci = &get_instance();
    $data = $ci->db->query($query)->result();

    $this->scache_set(index_array_by_subelement($data, 'id'), 'PortfolioSet::preloadCoverItemFiles');
  }

  /**
   * preload entries of set covers
   *
   * The preloaded array of dt_entries is stored internally in the
   * scache and is retrieved by method PortfolioItem::entry.
   *
   * @param array
   */
  public function preloadCoverItemEntries($set_ids)
  {
    if (empty($set_ids))
    {
      $this->scache_reset('PortfolioSet::preloadCoverItemEntries');
      return;
    }

    $set_ids = sanitize_integer_array($set_ids);
    $set_id_str = implode(',', $set_ids);

    $query = "
      SELECT e.*
      FROM portfolio_sets AS s
      INNER JOIN portfolio_items AS i ON s.cover_item_id = i.id AND s.deleted = 0 AND s.visible = 1 AND i.deleted = 0 AND i.visible = 1
      INNER JOIN files AS f ON i.file_id = f.id AND f.deleted = 0
      INNER JOIN dt_entries AS e ON f.source_id = e.id
      WHERE s.id IN ({$set_id_str});
    ";

    $ci = &get_instance();
    $data = $ci->db->query($query)->result();

    $this->scache_set(index_array_by_subelement($data, 'id'), 'PortfolioSet::preloadCoverItemEntries');
  }

  /**
   * preload an array of cover items given an array of set ids
   *
   * The preloaded array of cover items is stored internally in the
   * scache, and is retrieved by method coverItem.
   *
   * @param array
   */
  public function preloadCoverItems($set_ids)
  {
    if (empty($set_ids))
    {
      $this->scache_reset('PortfolioSet::preloadCoverItems');
      return;
    }

    $ci = &get_instance();
    $ci->db
      ->select('portfolio_items.*')
      ->from('portfolio_sets')
      ->join('portfolio_items', 'portfolio_sets.cover_item_id = portfolio_items.id')
      ->where_in('portfolio_sets.id', $set_ids)
      ->where('portfolio_sets.visible', 1)
      ->where('portfolio_sets.deleted', 0)
      ->where('portfolio_items.visible', 1)
      ->where('portfolio_items.deleted', 0);

    $data = $ci->db->get()->result();
    $this->scache_set(index_array_by_subelement($data, 'id'), 'PortfolioSet::preloadCoverItems');
  }

  /**
   * coverItem retrieves cover item based on cover_item_id.
   *
   * Load from the prefetched list of cover items, or fall back to
   * loading by getReloadedModel if not preloaded.
   *
   * If $obj is a portfolioItem object, return that object loaded with
   * data, or create a new temporary object if not.
   *
   * @param object
   * @return object
   */
  public function coverItem($obj = null)
  {
    if (!$this->scache_get($data, 'PortfolioSet::preloadCoverItems'))
    {
      return $this->getRelatedModelTemp('portfolioItem', 'cover_item_id');
    }

    if (!isset($data[$this->cover_item_id]))
    {
      return $this->getRelatedModelTemp('portfolioItem', 'cover_item_id');
    }

    if ((!empty($obj)) && is_object($obj) && ($obj instanceof PortfolioItem))
    {
      $load_obj = $obj;
    }
    else
    {
      $ci = &get_instance();
      $load_obj = $ci->load->model_temp('PortfolioItem', true);
    }

    $load_obj->load($data[$this->cover_item_id]);
    return $load_obj;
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
      $contest = $this->getRelatedModelTemp('project', 'contest_id');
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
    return $this->tag->setAllTagsForThingByType($this->spid, $tags, $type);
  }

  /**
   * Return all undeleted comments for this project.
   *
   * @return array : stdClass (comments)
   */
  public function comments($deleted = 0)
  {
    $self = $this;
    return $this->scache(__METHOD__, function($id, $deleted = 0) use ($self) {
      $ci = &get_instance();
      $ci->db
        ->from('comments')
        ->where('project_id', $self->spid)
        ->where('freelancer_id', null)
        ->where('feedback', 0)
        ->order_by('date', 'desc');

      if (empty($deleted))
      {
        $ci->db->where('deleted', 0);
      }

      return $ci->db->get()->result();
    }, array($this->id, $deleted));
  }


  /****************************************************************
   * VISIBILITY FUNCTIONALITY
   ****************************************************************/

  public function isVisible()
  {
    return $this->project_get_visible();
  }

  public function setVisible($visible = true)
  {
    $this->visible = $visible;
    $this->saveWithoutTimestamp();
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

  /****************************************************************
   * FEATURED FUNCTIONALITY
   ****************************************************************/

  /**
   * isFeatured returns featured status
   *
   * @access public
   * @return void
   */
  public function isFeatured()
  {
    return $this->featured;
  }

  /**
   * featureMe flips the featured flag and sets the sort_order to the highest number so it floats to the top
   *
   * @access public
   * @return void
   */
  public function featureMe()
  {
    $this->featured = 1;
    $this->sort_order = $this->getNextSetNumber();
    $this->saveWithoutTimestamp();
  }

  /**
   * unfeatureMe flips the featured flag and sets the sort_order to 0
   *
   * @access public
   * @return void
   */
  public function unfeatureMe()
  {
    $this->featured = 0;
    $this->sort_order = 0;
    $this->saveWithoutTimestamp();
  }

  /**
   * changeFeaturedSetsOrder batch updates the sort_order column in porfolio_sets
   *
   * @param array $sets
   * @access public
   * @return void
   */
  public function changeFeaturedSetsOrder($sets = array())
  {
    $ci = &get_instance();
    $ci->db->update_batch('portfolio_sets', $sets, 'id');
  }

  /**
   * getNextSetNumber returns the next number for use by portfolio_sets->sort_order
   *
   * @access public
   * @return void
   */
  public function getNextSetNumber()
  {
    $num = $this->_ci->db->select('MAX(sort_order) as num')->from('portfolio_sets')->where('user_id', $this->auth_user->id)->get()->row()->num;
    return ++$num;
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
    if ($visible && $this->isContest())
    {
      $data_visible = ($this->scache_get($data, 'PortfolioSet::preloadSystemProjectVisible') && isset($data[$this->id])) ? $data[$this->id] : $this->originContest()->systemProject()->project_visible;
      $visible = $visible && $data_visible;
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
    return ($this->last_modified) ? $this->last_modified : dbtime();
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
