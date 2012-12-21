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
    //enable_profiler(true);

    if (empty($tag))
    {
      redirect('tags/list/all');
      return;
    }

    $per_page = 25;
    $page_number = 1;

    $this->load->helper('form');
    $this->load->model('tag', 'tag', true);

    // parse url to get all elements
    // - assume that we're at tags/list/...
    $this->load->helper('url');
    $segments = explode('/', substr(current_url(), strlen(site_url('tags/list'))));
    $tag_ids = $this->tag->getTagId($segments);

    // load category list
    $raw_categories = $this->tag->getBrowseTagsByType('project_type');
    $categories = $this->tag->synthesizeTagNames($raw_categories);
    asort($categories);
    $categories = array_merge(array('all' => 'All Categories'), $categories);

    // remove category tag from list
    $last_tags = $tag_ids;
    if (in_array($tag, extract_subelements_from_array($raw_categories, 'tag_url')))
    {
      unset($last_tags[$tag]);
    }
    $last_tags = array_combine(array_keys($last_tags), array_values($this->tag->synthesizeTagNames(array_flip($last_tags))));
    $data['last_tags'] = $last_tags;

    $data['tags'] = $this->tag->synthesizeTagNames($this->tag->getBrowseTagsByType(array(2,3,5)), 'tag_url', 'tag_url');

    $data['category'] = $tag;
    $data['categories'] = $categories;
    $data['title'] = (isset($categories[$tag])) ? $categories[$tag] : "Browse Tags : $tag";

    $data['resultCount'] = $this->tag->tagCountTags($tag_ids);

    $tagGroupCounts = $this->tag->tagGroupCountProjectIds($tag_ids);
    $data['tagGroupCounts'] = $tagGroupCounts;
    $data['tagGroupNormalized'] = offset_log_normalize_numeric_array(extract_array_from_array($tagGroupCounts, 'tag_url', 'count'));

    $data['view'] = 'tags/list';
    $data['assets'] = get_assets('tags/list');
    $data['page_title'] ='List Tags';
    $data['page_description'] = 'List Tags';

    // paginator
    $this->load->library('pagination');

    $config['base_url'] = site_url("tags/list/");
    $config['total_rows'] = ceil($data['resultCount'] / $per_page);
    $config['num_links'] = 4;
    $config['per_page'] = 1;
    $config['cur_page'] = $page_number;
    $config['page_query_string'] = false;
    $this->pagination->initialize($config);
    $this->pagination->use_bootstrap();

    $this->load->view('includes/main', $data);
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
