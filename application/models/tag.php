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
    'adjective' => 3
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
   * @param  string $name Which tag to you want? Optional - if not set will use the current tag
   * @param  int    $type Which type of tag do you want? If you're passing in $name, pass this as well
   * @return [type] [description]
   *
   */
  public function getTaggedThings($name, $type) {
    $this->_ci = &get_instance();

    if (!(isset($name) && isset($type)) || !isset($this->id)) {
      // No name+type passed in, no tag currently loaded, bail
      return null;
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

  /**
   *
   * Returns a list of tags for a given system_project id
   *
   * @param  int   $id  The system project id of the thing you want the tags for
   * @return [type]     [description]
   */
  public function getTagsforThing($id, $type) {
    $index = '_tags_for_thing_'.$id;

    if ( !isset($this->_custom_vars[$index] ) )
    {
      if (isset($type)) {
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