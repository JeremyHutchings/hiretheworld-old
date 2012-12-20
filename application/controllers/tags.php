<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * tag controller
 *
 * Supports:
 * - index
 * - grid view
 *
 * @package HTW
 * @subpackage
 */
class Tags extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
  }

  /**
   * list of tags
   *
   * Takes a page number as a get variable: ?page=xx.  If $tag is not
   * provided, redirect to the special 'all' tag.
   *
   * @param string
   */
  public function tag_list($tag = null)
  {
    if (empty($tag))
    {
      redirect('tags/list/all');
      return;
    }

    $this->load->model('tag', 'tag', true);
    $this->tag->tagProjectIds(36, null, 10);
    $this->tag->tagGroupCount(36, null, 'name');

    echo $this->db->last_query();
  }

  /**
   * grid of tagged items
   *
   * Takes a page number as a get variable: ?page=xx
   *
   * $tagType is a type 4 tag, but if it is not provided, we will
   * redirect to the tag index.  If it is not a type 4 tag, then look
   * for a matching tag of another type.
   *
   * Support filtering on more than $tag: these are passed in as extra
   * parameters beyond $tag.
   *
   * @param string
   */
  public function tag_view($tag = null)
  {
    if (empty($tag))
    {
      redirect('tags/list/all');
      return;
    }

  }

}
