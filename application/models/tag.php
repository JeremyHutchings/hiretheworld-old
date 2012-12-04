<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class Tag extends BaseModel
{
  // db attributes;
  var $id;
  var $tag_name;
  var $tag_type;

  // Any NON-DB Attribute MUST start with _
  var $_table;
  var $_ci;

  static $_TYPES = array(
    'video' => 1,
    'industry' => 2,
    'adjective' => 3,
    'project_type' => 4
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
   * @return [type] [description]
   *
   */
  public function readByName($name, $type)
  {
    $this->load( $this->_ci->db->where( array('tag_name' => $name, 'tag_type' => $type) )->get($this->_table)->row() );
  }

  /**
   *
   * Return the system_projects that have been tagged with this tag
   *
   * @param  string $name     Which tag to you want? Optional - if not set will use the current tag
   * @param  int    $type     Which type of tag do you want? If you're passing in $name, pass this as well
   *
   * @return [type] [description]
   *
   */
  public function getTaggedThings($name, $type) {
    $index = '_things_for_tag_'.$name.'_type_'.$type;

    if ( !isset($this->_custom_vars[$index] ) )
    {
      if (!(isset($name) && isset($type)) || !isset($this->id)) {
        // No name+type passed in, no tag currently loaded, bail
        $this->index = null;
        return $index;
      }
      if (isset($name) && isset($type)) {
        // Name+type passed in, load that tag
        $this->readByName($name, $type);
      }

      // Load the system_projects that have been tagged with the current tag
      $ids = array();
      $r = $this->_ci->db->select('source_id')->from('tag_links')->where('tag_id', $this->id)->get();
      foreach ($r->result() as $row)
      {
         $ids[] = $row->source_id;
      }
      // TODO: not finished
      return $ids;
      // $systemproject = $this->_ci->load->model('systemproject', 'systemproject', true);
      // return $this->systemproject->get(array('project_id' => $ids));
    }
    return $this->index;
  }

  /**
   *
   * Returns a list of tags for a given system_project id
   *
   * @param  int   $id      The system project id of the thing you want the tags for
   * @param  int   $type    Which type of tag do you want? Optional.
   *
   * @return [type] [description]
   *
   */
  public function getTagsForThing($id, $type = null) {
    $index = '_tags_for_thing_'.$id.'_type_'.$type;

    if ( !isset($this->_custom_vars[$index] ) )
    {
      if ($type !== null) {
        $where = array('source_id' => $id, 'tag_type' => $type);
      } else {
        $where = array('source_id' => $id);
      }
      // return $where;
      $this->$index = $this->_ci->db->where($where)->join('tags','tags.id = tag_links.tag_id')->get('tag_links')->result();
      $this->_custom_vars[$index] = true;
    }

    return $this->$index;
  }



  /**
   *
   * Returns a list of tags for a given portfolioSet's items
   *
   * @param  int   $id      The system project id of the portfolioSet you want the tags for
   * @param  bool  $summary Return a summary of the tags, with a count of individual tags, or return all tag records,
   *                        including duplicates, with count = 1 for each.
   * @param  int   $type    Which type of tag do you want? Optional.
   *
   * @return [type] [description]
   *
   */
  public function getTagsForPortfolioSetItems($id, $type = null, $summary = true) {
    $index = '_tags_for_portfolio_set_'.$id.'_type_'.$type;

    if ( !isset($this->_custom_vars[$index] ) )
    {
      if ($type !== null) {
        $where = array('project_parent_id' => $id, 'tag_type' => $type);
      } else {
        $where = array('project_parent_id' => $id);
      }
      if ($summary) {
        $this->_ci->db->select('tag_id, tag_name, tag_type, tag_url, count(*) as tag_count');
        $this->_ci->db->group_by('tag_id, tag_name, tag_type, tag_url');
      } else {
        $this->_ci->db->select('tag_id, tag_name, tag_type, tag_url, 1 as tag_count');
      }
      $this->_ci->db->join('tags','tags.id = tag_links.tag_id');
      $this->_ci->db->join('projects', 'projects.project_job_id = tag_links.source_id');
      $this->_ci->db->where($where);
      $this->$index = $this->_ci->db->get('tag_links')->result();

      $this->_custom_vars[$index] = true;
    }

    return $this->$index;
  }

  /**
   *
   * Returns a list of tags for a given persons entire portfolio
   *
   * @param  int   $id      The system project id of the portfolioSet you want the tags for
   * @param  int   $type    Which type of tag do you want? Optional.
   *
   * @return [type] [description]
   *
   */
  public function getTagsForPortfolio($user_id, $type = null) {
    $index = '_tags_for_portfolio_'.$user_id.'_type_'.$type;

    if ( !isset($this->_custom_vars[$index] ) )
    {
      if ($type !== null) {
        $where = array('project_parent_id' => $user_id, 'tag_type' => $type);
      } else {
        $where = array('project_parent_id' => $user_id);
      }

      $this->_ci->db->select('projects.project_owner_id, tag_id, tag_name, tag_type, tag_url, count(*) as tag_count
        from tag_links
        inner join tags on tags.id = tag_links.tag_id
        inner join projects on projects.project_job_id = tag_links.source_id
        where
        projects.project_owner_id = '.$user_id.'
        group by project_owner_id, tag_id, tag_name, tag_type, tag_url

        union

        select projects.project_owner_id, tag_id, tag_name, tag_type, tag_url, count(*) as tag_count
        from tag_links
        inner join tags on tags.id = tag_links.tag_id
        inner join projects on projects.project_id = tag_links.source_id
        where
        projects.project_owner_id = '.$user_id.'
        group by project_owner_id, tag_id, tag_name, tag_type, tag_url;
        ', false);
      $this->$index = $this->_ci->db->get()->result();

      $this->_custom_vars[$index] = true;
    }

    return $this->$index;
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