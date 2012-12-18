<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class Tag extends BaseModel
{
  // db attributes;
  var $id;
  var $tag_name;
  var $tag_type;
  var $tag_url;

  // Any NON-DB Attribute MUST start with _
  var $_table;
  var $_ci;

  // the custom type is for user-provided tags
  static $_TYPES = array(
    'video' => 1,
    'industry' => 2,
    'adjective' => 3,
    'project_type' => 4,
    'custom' => 5,
  );

  function __construct()
  {
    parent::__construct();
    $this->_table = 'tags';
    $this->_ci = &get_instance();
  }

  /**
   * Loads the tag object based on the name & types field.
   *
   * @param  string  $name  Which tag do you want?
   * @param  int     $type  Which type of tag do you want?
   *
   * @return boolean  Did it work?
   *
   */
  public function readByName($name, $type)
  {
    if (empty($name) || empty($type))
    {
      return false;
    }

    $tmp = $this->_ci->db->where( array('tag_name' => $this->fixTagName($name), 'tag_type' => $type) )->get($this->_table)->row();
    if ($tmp)
    {
      $this->load($tmp);
      return true;
    }

    return false;
  }

  /**
   * normalize the string $name into a tag url
   *
   * @param string
   * @return string
   */
  public static function createTagURL($name)
  {
    return pre_ci_run_db_routing_helper_url_segment(self::fixTagName($name));
  }

  /**
   * translate tag type from string to integer (if necessary)
   *
   * The default type is 'custom'.
   *
   * @param string|integer
   * @param string|integer
   * @return integer
   */
  public static function mapType($tagType, $defaultType = null)
  {
    // array adapter
    if (is_array($tagType))
    {
      $ret = array();
      foreach ($tagType as $key => $type)
      {
        $ret[$key] = self::mapType($type, $defaultType);
      }

      return $ret;
    }

    // normal handling
    if (empty($tagType))
    {
      return $tagType;
    }

    if ($tagType === true)
    {
      return (empty($defaultType)) ? self::$_TYPES['custom'] : self::mapType($defaultType);
    }

    return (isset(self::$_TYPES[$tagType])) ? self::$_TYPES[$tagType] : $tagType;
  }

  /**
   * get tag id from name string
   *
   * Return the tag id if it exists, else return false.  If $createType
   * is not false, create a new tag id with that type if it doesn't
   * exist.
   *
   * If $tagType is null, return the tag with the lowest type.
   *
   * @param string
   * @param bool
   * @return integer
   */
  public static function getTagId($tag, $tagType = null, $createType = false)
  {
    $ci = &get_instance();

    $tagType = self::mapType($tagType);
    if ($tagType)
    {
      $tagType = (is_array($tagType)) ? $tagType : array($tagType);
      $ci->db->where_in('tag_type', $tagType);
    }

    $tagUrl = self::createTagURL($tag);
    $data = $ci->db->where('tag_url', $tagUrl)->order_by('tag_type')->limit(1)->get('tags')->row();

    if ($data && (!empty($data->id)))
    {
      return $data->id;
    }

    if ($createType)
    {
      $createType = self::mapType($createType);
      $ci->db->insert('tags', array('tag_name' => $tagUrl, 'tag_type' => $createType, 'tag_url' =>$tagUrl));
      return $ci->db->insert_id();
    }

    return false;
  }

  /**
   * get an array of tags of tag_type
   *
   * If $tag_type is not provided, return tags of type (2, 3)
   *
   * @param array
   */
  public static function getTagsByType($tagType = null)
  {
    return self::scache(__METHOD__, function($tagType = null) {
      $ci = &get_instance();

      $tagType = Tag::mapType($tagType);
      if ($tagType)
      {
        $tagType = (is_array($tagType)) ? $tagType : array($tagType);
        $ci->db->where_in('tag_type', $tagType);
      }

      return $ci->db->get('tags')->result();
    }, func_get_args());
  }

  /**
   * is a system project id associated with a tag?
   *
   * @param integer
   * @param integer
   * @return bool
   */
  public static function getTagExistsForThing($project_id, $tag_id)
  {
    $self = new self;

    $ci = &get_instance();
    $data = $ci->db->where('project_id', $project_id)->where('tag_id', $tag_id)->count_all_results('tag_links');

    return ($data) ? true : false;
  }

  /**
   * Returns a list of tags for a given system_project id
   *
   * @param  int   $project_id  The system project id of the thing you want the tags for
   * @param  int   $tagType     Which type of tag do you want? Optional.
   *
   * @return [type] [description]
   *
   */
  public static function getTagsForThing($project_id, $tagType = null)
  {
    return self::scache(__METHOD__, function($project_id, $tagType = null) {
      $ci = &get_instance();

      $ci->db->where('project_id', $project_id);

      $tagType = Tag::mapType($tagType);
      if ($tagType)
      {
        $tagType = (is_array($tagType)) ? $tagType : array($tagType);
        $ci->db->where_in('tag_type', $tagType);
      }

      return $ci->db->join('tags', 'tags.id = tag_links.tag_id')->get('tag_links')->result();
    }, func_get_args());
  }

  /**
   * Return the system project ids that have been tagged with this id
   *
   * @param integer
   * @param type
   * @return array
   */
  public static function getTaggedThings($tag_id)
  {
    if (empty($tag_id))
    {
      return array();
    }

    return self::scache(__METHOD__, function($tag_id) {
      $ci = &get_instance();
      $data = $ci->db->select('project_id')->from('tag_links')->where('tag_id', $tag_id)->get();
      return extract_subelements_from_array($data, 'project_id');
    }, func_get_args());
  }

  /**
   * Return the system project ids that have been tagged with this name
   *
   * This calls getTaggedThings after mapping ($name, $type) to a tag
   * id.
   *
   * @param string
   * @param integer
   * @return array
   */
  public static function getTaggedThingsByName($name, $type = null)
  {
    return self::getTaggedThings(self::getTagId($name, $type));
  }

  /**
   * Deletes the tags for a given system_project id
   *
   * @param  int   $project_id  The system project id of the thing you want to delete the tags for
   * @param  int   $tagType     Which type of tag do you want? Optional.
   *
   * @return boolean        Did it work?
   */
  public static function deleteTagsForThing($project_id, $tagType = null)
  {
    $ci = &get_instance();

    $ci->db->where('project_id', $project_id);

    $tagType = Tag::mapType($tagType);
    if ($tagType)
    {
      $tagType = (is_array($tagType)) ? $tagType : array($tagType);
      $ci->db->where_in('tag_type', $tagType);
    }

    return $ci->db->delete('tag_links');
  }

  /**
   * save a list of tags, with the option to create new tags of
   * $createType
   *
   * Call deleteTagsForThings first with ($project_id, $tagType).  When
   * looking up existing tags, pass $tagType into getTagId.
   *
   * @param integer
   * @param array
   * @param integer
   * @param integer
   */
  public static function saveTagsForThing($project_id, $tags, $tagType = null, $createType = false)
  {
    self::deleteTagsForThing($project_id, $tagType);

    if(!count($tags))
    {
      return;
    }

    $processedTags = array();
    $addedTags = array();
    foreach ($tags as $tag)
    {
      $tagUrl = self::createTagURL($tag);
      if (isset($processedTags[$tagUrl]))
      {
        continue;
      }

      $processedTags[$tagUrl] = true;

      $tagId = self::getTagId($tag, $tagType, $createType);
      if (!self::getTagExistsForThing($project_id, $tagId))
      {
        $addedTags[$tagId] = array('tag_id' => $tagId, 'project_id' => $project_id);
      }

    }

    if (count($addedTags))
    {
      $ci = &get_instance();
      $ci->db->insert_batch('tag_links', $addedTags);
    }

  }

  /**
   * Saves a list of tags of a given type, for a given system_project id.
   * NB: Removes any existing tags of that type from that thing first.
   * If any of the tags in the $tags array don't already exist, it will create them.
   *
   * @param  int     $id      The system project id of the thing you want to save the tags for
   * @param  array   $tags    Array of tag names to save.
   * @param  int     $type    Which type of tags are these?
   *
   * @return boolean          Did it work?
   *
   */
  public function setAllTagsForThingByType($id, $tags, $type) {
    if (is_numeric($id) && is_array($tags) && is_numeric($type)) {
      // Make sure each tag exists
      $data = array();
      foreach ($tags as $tag) {
        if ($this->readByName($tag, $type)) {
          // Existing tag, do nothing
        } else {
          // New tag, create it
          $this->clear();
          $this->tag_name = $this->fixTagName($tag);
          $this->tag_type = $type;
          $this->tag_url = $this->createTagURL($tag);
          $this->save();
        }
        // Accumulate into data array
        $data[] = array(
          'tag_id' => $this->id,
          'project_id' => $id
        );
      }

      // if ($type == 4) {
      //   die(var_export($data));
      // }
      // Remove any existing tag of this type for this thing
      $this->db->query('delete tag_links from tag_links inner join tags on tag_id = id where tags.tag_type = '.$type.' and tag_links.project_id = '.$id.';');

      // Link the current tags to the Thing specified by $id
      return $this->db->insert_batch('tag_links', $data);

    } elseif (is_numeric($id) && is_null($tags) && is_numeric($type)) {
      // Shortcut! We're got a null tags array, so we asusme we're deleting all the tags
      // for this thing, for the given type.
      return $this->db->query('delete tag_links from tag_links inner join tags on tag_id = id where tags.tag_type = '.$type.' and tag_links.project_id = '.$id.';');
    } else {
      // wrong params, bail
      return false;
    }
  }

  ////////////////////////////////////////////////////////////////////
  //
  // Portfolio specific stuff
  //
  ////////////////////////////////////////////////////////////////////

  /**
   * Returns a list of tags for a given portfolioSet's items
   *
   * @param  int   $id      The system project id of the portfolioSet you want the tags for
   * @param  int   $type    Which type of tag do you want? Optional.
   * @param  bool  $summary Return a summary of the tags, with a count of individual tags, or return all tag records,
   *                        including duplicates, with count = 1 for each.
   *
   * @return [type] [description]
   *
   */
  public function getTagsForPortfolioSetItems($id, $type = null, $summary = true) {
    $index = '_tags_for_portfolio_set_items_'.$id.'_type_'.$type;

    if ( !isset($this->_custom_vars[$index] ) )
    {
      if ($type !== null) {
        $where = array('project_parent_id' => $id, 'tag_type' => $type);
      } else {
        $where = array('project_parent_id' => $id);
      }
      $where['project_type'] = 82;

      if ($summary) {
        $this->_ci->db->select('tag_id, tag_name, tag_type, tag_url, count(*) as tag_count');
        $this->_ci->db->group_by('tag_id, tag_name, tag_type, tag_url');
      } else {
        $this->_ci->db->select('tag_id, tag_name, tag_type, tag_url, 1 as tag_count');
      }
      $this->_ci->db->join('tag_links','tag_links.project_id = projects.project_id');
      $this->_ci->db->join('tags', 'tag_links.tag_id = tags.id');
      $this->_ci->db->where($where);
      $this->$index = $this->_ci->db->get('projects')->result();

      $this->_custom_vars[$index] = true;
    }

    return $this->$index;
  }

  /**
   * Returns a list of tags for a given person's entire portfolio
   *
   * @param  int   $user_id The user_id that owns the portfolio sets to get tags for
   * @param  int   $type    Which type of tag do you want? Optional.
   *
   * @return [type] [description]
   *
   */
  public static function getTagsForPortfolio($user_id, $type = null) {
    return self::scache(__METHOD__, function($user_id, $type = null) {
      $user_id = (int)$user_id;
      $type = (int)$type;

      $type_filter = (empty($type)) ? '' : "AND tag_type = {$type}";

      $query = "
        SELECT
          project_owner_id,
          tag_id,
          tag_name,
          tag_type,
          tag_url,
          SUM(tag_count) AS tag_count

        FROM
        (
          -- visible portfolio sets
          SELECT
            p.project_owner_id,
            t.id AS tag_id,
            t.tag_name,
            t.tag_type,
            t.tag_url,
            COUNT(*) AS tag_count,
            IF(c.spid IS NULL, 0, p2.project_auth_required) as auth_required

          FROM tag_links AS tl
          INNER JOIN tags AS t ON tl.tag_id = t.id {$type_filter}
          INNER JOIN projects AS p ON tl.project_id = p.project_id AND p.project_auth_required = 0 AND p.project_visible = 1 AND p.project_deleted = 0 AND p.project_type = 81 AND p.project_owner_id = {$user_id}

          -- detect for private contests
          INNER JOIN portfolio_sets AS s ON p.project_id = s.spid
          LEFT JOIN dt_projects AS c ON s.contest_id = c.id
          LEFT JOIN projects AS p2 ON c.spid = p2.project_id

          GROUP BY p.project_owner_id, t.id, t.tag_name, t.tag_type, t.tag_url

          HAVING auth_required = 0

          UNION

          -- visible portfolio items
          SELECT
            p.project_owner_id,
            t.id AS tag_id,
            t.tag_name,
            t.tag_type,
            t.tag_url,
            COUNT(*) AS tag_count,
            0 as auth_required

          FROM tag_links AS tl
          INNER JOIN tags AS t ON tl.tag_id = t.id {$type_filter}
          INNER JOIN projects AS p ON tl.project_id = p.project_id AND p.project_auth_required = 0 AND p.project_visible = 1 AND p.project_deleted = 0 AND p.project_type = 82 AND p.project_owner_id = {$user_id}

          INNER JOIN portfolio_items as ps on p.project_id = ps.spid
          INNER JOIN files as f on ps.file_id = f.id
          INNER JOIN dt_entries as e on f.source_id = e.id
          INNER JOIN projects AS pe on e.spid = pe.project_id AND pe.project_auth_required = 0 AND pe.project_visible = 1 AND pe.project_deleted = 0
          INNER JOIN dt_projects AS c ON e.project_id = c.id
          INNER JOIN projects AS pc ON c.spid = pc.project_id AND pc.project_auth_required = 0 AND pc.project_visible = 1 AND pc.project_deleted = 0

          GROUP BY p.project_owner_id, t.id, t.tag_name, t.tag_type, t.tag_url
        ) AS t
        GROUP BY project_owner_id, tag_id, tag_name, tag_type, tag_url;
      ";

      $ci = &get_instance();
      return $ci->db->query($query)->result();
    }, func_get_args());
  }

  /**
   * return the list of tags used in a contest
   *
   * $project_id is a system project id.
   *
   * @param integer
   * @return array
   */
  public static function getTagsForContest($project_id)
  {
    return self::scache(__METHOD__, function($project_id) {
      $project_id = (int)$project_id;
      $query = "
        SELECT DISTINCT t.*
        FROM projects AS p
        INNER JOIN tag_links AS tl ON p.project_id = tl.project_id
        INNER JOIN tags AS t ON tl.tag_id = t.id
        WHERE p.project_parent_id = {$project_id};
      ";

      $ci = &get_instance();
      return $ci->db->query($query)->result();
    }, func_get_args());
  }

  private static function fixTagName($name)
  {
    // Convert to lowercase
    $name = strtolower($name);
    // Replace spaces with dashes
    $name = str_ireplace(' ', '-', $name);
    // Strip all other non-alphanumeric chars; utf safe
    $name = preg_replace('/[^\p{L}\p{N}-\s]/u', '', $name);
    // Tidy up and runs of dashes
    $name = preg_replace('/[-+]/u', '-', $name);
    return $name;
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->tag_name) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->tag_name, 25 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 25');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->tag_type ) )
    {
      $this->session->set_validationmsg('Invalid type');
      $valid = false;
    }
    return $valid;
  }
}