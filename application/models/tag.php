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
   * If $allowMulti is true, allow (and force) an array return.  Else
   * return the first element of the return array.
   *
   * @param string
   * @param string|integer
   * @param bool
   * @param bool
   * @return integer|array
   */
  public static function getTagId($tag, $tagType = null, $createType = false, $allowMulti = false)
  {
    // array adapter
    if (is_array($tag))
    {
      $ret = array();

      foreach ($tag as $key)
      {
        $id = self::getTagId($key, $tagType, $createType, $allowMulti);
        if ($id !== false)
        {
          $ret[$key] = $id;
        }

      }

      return $ret;
    }

    // normal processing
    if (empty($tag))
    {
      return false;
    }

    $ci = &get_instance();

    $tagType = self::mapType($tagType);
    if ($tagType)
    {
      $tagType = (is_array($tagType)) ? $tagType : array($tagType);
      $ci->db->where_in('tag_type', $tagType);
    }

    $tagUrl = self::createTagURL($tag);
    $ci->db->from('tags')->where('tag_url', $tagUrl);

    // if an existing tag is found, return before we can try creating a
    // new tag
    if ($allowMulti)
    {
      // may return more than one integer, but the return value must be
      // an array
      $data = $ci->db->select('id')->get()->result();
      if (count($data))
      {
        return extract_subelements_from_array($data, 'id');
      }

    }
    else
    {
      // must only return a single integer
      $data = $ci->db->order_by('tag_type')->limit(1)->get()->row();
      if ($data && (!empty($data->id)))
      {
        return $data->id;
      }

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
   * If $tag_type is not provided, don't filter on tag type.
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
   * get browse-able tags by tag_type
   *
   * If $tag_type is not provided, don't filter on tag type.
   *
   * @param array
   */
  public static function getBrowseTagsByType($tagType = null)
  {
    return self::scache(__METHOD__, function($tagType = null) {
      $ci = &get_instance();

      $tagType = Tag::mapType($tagType);
      if ($tagType)
      {
        $tagType = (is_array($tagType)) ? $tagType : array($tagType);
        $ci->db->where_in('tag_type', $tagType);
      }

      $ci->db->order_by('tag_url');

      return $ci->db->get('bp_project_tags_available')->result();
    }, func_get_args());
  }

  /**
   * synthesize transformed name given an array of tag objects
   *
   * Return array is tag-url => synthesized-name.  The key part of the
   * array is run through createTagURL for consistency.
   *
   * @param array|string
   * @return array|string
   */
  public static function synthesizeTagNames($tags)
  {
    // string adapater
    if (is_string($tags))
    {
      // normalize everything to lowercase first for consistency
      $tags = strtolower($tags);

      // special handling for capitalizing words after periods
      $tags = str_replace('. ', '.', ucwords(str_replace('.', '. ', $tags)));

      // dashes and underscores had previously been transformed from
      // spaces
      $tags = preg_replace('/[-_]/', ' ', $tags);

      return $tags;
    }

    // array processing
    $ret = array();

    foreach ($tags as $key => $tag)
    {
      if (is_object($tag))
      {
        $ret[self::createTagURL($tag->tag_url)] = self::synthesizeTagNames($tag->tag_url);
      }
      else
      {
        $ret[self::createTagURL($key)] = self::synthesizeTagNames($tag);
      }

    }

    return $ret;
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
   * Optionally order by tag modification date, and optionally limit and
   * offset.
   *
   * @param integer
   * @param type
   * @return array
   */
  public static function getTaggedThings($tag_id, $order = null, $limit = null, $offset = null)
  {
    if (empty($tag_id))
    {
      return array();
    }

    return self::scache(__METHOD__, function($tag_id, $order = null, $limit = null, $offset = null) {
      $ci = &get_instance();

      $ci->db->join('bp_project_visibility AS v', 'tl.project_id = v.project_id');
      $ci->db
        ->where('v.project_auth_required', 0)
        ->where('v.project_visible', 1)
        ->where('v.project_deleted', 0);

      if ($order)
      {
        $ci->db->join('projects AS p', 'tl.project_id = p.project_id');
        $ci->db->order_by('p.project_tags_modified DESC');

        if ($limit)
        {
          $ci->db->limit($limit, (int)$offset);
        }

      }

      $tag_id = (is_array($tag_id)) ? $tag_id : array($tag_id);

      $data = $ci->db->select('tl.project_id')->from('tag_links AS tl')->where_in('tl.tag_id', $tag_id)->get()->result();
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
  public static function getTaggedThingsByName($name, $type = null, $order = null, $limit = null, $offset = null)
  {
    return self::getTaggedThings(self::getTagId($name, $type));
  }

  /**
   * Deletes the tags for a given system_project id
   *
   * $tagType is processed by mapType if it exists.  Otherwise, delete
   * all tags for $project_id.
   *
   * @param int
   * @param int
   * @return bool
   */
  public static function deleteTagsForThing($project_id, $tagType = null)
  {
    $project_id = (int)$project_id;

    $query = "
      DELETE tl.*
      FROM tag_links AS tl
      INNER JOIN tags AS t ON tl.tag_id = t.id AND tl.project_id = {$project_id}
    ";

    $tagType = Tag::mapType($tagType);
    if ($tagType)
    {
      $tagType = (is_array($tagType)) ? $tagType : array($tagType);
      $tagTypeStr = implode(',', sanitize_integer_array($tagType));

      $query .= " AND t.tag_type IN ({$tagTypeStr})";
    }

    $ci = &get_instance();
    return $ci->db->query($query);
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

      // save tag modification time
      $systemProject = $ci->load->model_temp('SystemProject', true);
      $systemProject->read($project_id);
      $systemProject->project_tags_modified = dbtime();
      $systemProject->save_project();
    }

  }

  /**
   * Saves a list of tags of a given type, for a given system_project id.
   * NB: Removes any existing tags of that type from that thing first.
   * If any of the tags in the $tags array don't already exist, it will create them.
   *
   * @param  int     $project_id  The system project id of the thing you want to save the tags for
   * @param  array   $tags        Array of tag names to save.
   * @param  int     $tagType     Which type of tags are these?
   */
  public static function setAllTagsForThingByType($project_id, $tags, $tagType)
  {
    self::saveTagsForThing($project_id, $tags, $tagType, $tagType);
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

  /**
   * generates joins for tag count methods
   *
   * If $join is not null, add the join condition to
   * bp_project_visibility (AS v).  $join is not escaped in any way, but
   * it will be prepended with 'ON'.
   *
   * If an element of $tag_ids is also an array, treat it as a series of
   * integer elements and handle with 'IN'.
   *
   * @param array
   * @param array
   * @param string
   * @return string
   */
  protected static function tagJoins($tag_ids, $project_type = null, $join = null)
  {
    $join = (empty($join)) ? '' : "ON {$join}";

    $buf = ' ';

    $buf .= (empty($join)) ? 'FROM' : 'INNER JOIN';
    $buf .= ' ';
    $buf .= "bp_project_visibility AS v {$join}\n";

    $tag_ids = (empty($tag_ids)) ? array() : $tag_ids;
    $tag_ids = (is_integer($tag_ids)) ? array($tag_ids) : $tag_ids;
    foreach ($tag_ids as $tag_id)
    {
      if (is_array($tag_id))
      {
        $tag_id_str = implode(',', sanitize_integer_array($tag_id));
        $tag_id = current($tag_id);
      }
      else
      {
        $tag_id = (int)$tag_id;
        $tag_id_str = $tag_id;
      }

      $buf .= "INNER JOIN bp_project_tags AS t{$tag_id} ON v.project_id = t{$tag_id}.project_id AND t{$tag_id}.tag_id IN ({$tag_id_str})\n";
    }

    $buf .= 'WHERE v.project_auth_required = 0 AND v.project_visible = 1 AND v.project_deleted = 0';

    if (!empty($project_type))
    {
      $project_type = (is_integer($project_type)) ? array($project_type) : sanitize_integer_array($project_type);
      $project_type_str = implode(',', $project_type);
      $buf .= ($project_type) ? " AND v.project_type IN ({$project_type_str})" : '';
    }

    return $buf;
  }

  /**
   * return how many project ids have $tag_ids.
   *
   * $tag_ids is an array of tag ids get count data on.  Optionally
   * filter by $project_type id.
   *
   * @param array
   * @param array
   * @return integer
   */
  public static function tagCountProjectIds($tag_ids = null, $project_type = null)
  {
    $query = 'SELECT COUNT(DISTINCT v.project_id) AS count' . self::tagJoins($tag_ids, $project_type);

    $ci = &get_instance();
    return $ci->db->query($query)->row()->count;
  }

  /**
   * return the number of tags that are associated with $tag_ids
   *
   * @param array
   * @param array
   * @return integer
   */
  public static function tagCountTags($tag_ids = null, $project_type = null)
  {
    $join = self::tagJoins($tag_ids, $project_type);
    $query = "
      SELECT COUNT(DISTINCT tl.tag_id) AS count FROM bp_project_tags AS tl
      INNER JOIN
      (
        SELECT DISTINCT v.project_id {$join}
      ) AS tmp ON tl.project_id = tmp.project_id;
    ";

    $ci = &get_instance();
    return $ci->db->query($query)->row()->count;
  }

  /**
   * return project id counts grouped by tags
   *
   * Ordered by tag name by default, but $order may be one of:
   * - name
   * - count
   *
   * $limit and $offset are optional and add a LIMIT to the generated
   * query.
   *
   * @param array
   * @param array
   * @param string
   * @param integer
   * @param integer
   * @return array
   */
  public static function tagGroupCountProjectIds($tag_ids = null, $project_type = null, $order = null, $limit = null, $offset = null)
  {
    $order = (empty($order)) ? '' : $order;
    $direction = '';
    if ((!empty($order)) && preg_match('/\s+(asc|desc)$/i', trim($order), $matches))
    {
      $direction = $matches[1];
    }

    switch ($order)
    {
      case 'count' :
        break;
      default :
        $order = 'tag_name';
    }

    $join = self::tagJoins($tag_ids, $project_type);
    $query = "
      SELECT
        t.*,
        tmp.count

      FROM tags AS t
      INNER JOIN
      (
        SELECT tl.tag_id, COUNT(*) AS count FROM bp_project_tags AS tl
        INNER JOIN
        (
          SELECT DISTINCT v.project_id {$join}
        ) AS tmp ON tl.project_id = tmp.project_id
        GROUP BY tl.tag_id
      ) AS tmp ON t.id = tmp.tag_id

      ORDER BY {$order} {$direction}
    ";

    if (is_integer($limit))
    {
      $offset = (is_integer($offset)) ? $offset : 0;
      $query .= "LIMIT {$offset}, {$limit}";
    }

    $ci = &get_instance();
    return $ci->db->query($query)->result();
  }

  /**
   * return matching tag project ids
   *
   * $tag_ids is an array of tag ids get count data on.  Optionally
   * filter by $project_type id.
   *
   * Ordered by project_date DESC.
   *
   * @param array
   * @param array
   * @param integer
   * @param integer
   * @return array
   */
  public static function tagGetProjectIds($tag_ids = null, $project_type = null, $limit = null, $offset = null)
  {
    $join = self::tagJoins($tag_ids, $project_type, 'p.project_id = v.project_id');
    $query = "
      SELECT DISTINCT p.project_id
      FROM projects AS p {$join}
      ORDER BY p.project_date DESC, p.project_id
    ";

    if (is_integer($limit))
    {
      $offset = (is_integer($offset)) ? $offset : 0;
      $query .= "LIMIT {$offset}, {$limit}";
    }

    $ci = &get_instance();
    $data = $ci->db->query($query)->result();

    return extract_subelements_from_array($data, 'project_id');
  }

  private static function fixTagName($name)
  {
    // Convert to lowercase
    $name = strtolower($name);
    // Replace spaces with dashes
    $name = str_ireplace(' ', '-', $name);
    // Strip all other non-alphanumeric chars; utf safe
    $name = preg_replace('/[^\p{L}\p{N}-\s\.]/u', '', $name);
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