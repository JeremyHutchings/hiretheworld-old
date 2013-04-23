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

    $this->load->helper('form');
    $this->load->helper('url');
    $this->load->model('tag', 'tag', true);
  }

  /**
   * common processing for search header
   *
   * Pass in the 'base' url of the page so that we can extract the
   * segment list.
   *
   * @param array
   * @param string
   * @return array
   */
  protected function filter_data($base_url)
  {
    // get tag ids
    $segments = explode('/', substr(current_url(), strlen(site_url($base_url))));
    $tagIds = $this->tag->getTagId($segments, null, false, true);

    $data['tagIds'] = $tagIds;

    // assume that the tag is the first segment
    $tag = (empty($segments)) ? '' : $segments[0];

    // load category list
    $raw_categories = $this->tag->getBrowseTagsByType('project_type');
    $categories = $this->tag->synthesizeTagNames($raw_categories);
    asort($categories);
    $categories = array_merge(array('all' => 'All Categories'), $categories);

    $data['category'] = $tag;
    $data['categories'] = $categories;

    // create page title
    $data['title'] = (isset($categories[$tag])) ? $categories[$tag] : "Browse Tags : $tag";

    // remove category tag from list
    $lastTags = $tagIds;
    if (in_array($tag, extract_subelements_from_array($raw_categories, 'tag_url')))
    {
      unset($lastTags[$tag]);
    }

    // do something like array_combine(array_keys($lastTags), array_values($this->tag->synthesizeTagNames(array_flip($lastTags))));
    $lastTagsSynthesized = array();
    if (!empty($lastTags))
    {
      foreach ($lastTags as $key => $value)
      {
        $lastTagsSynthesized[$key] = $this->tag->synthesizeTagNames($key);
      }

      $lastTags = $lastTagsSynthesized;
    }

    $tagGroupCounts = $this->tag->tagGroupCountProjectIds($tagIds);
    $filterTags = $this->tag->synthesizeTagNames($tagGroupCounts, 'tag_url', 'tag_url');

    // shuffle filter list so that the tags come in order
    unset($filterTags[$tag]);
    foreach ($lastTags as $key => $tag)
    {
      unset($filterTags[$key]);
    }
    $filterTags = $lastTags + $filterTags;

    $data['tagGroupCounts'] = $tagGroupCounts;
    $data['filterTags'] = $filterTags;
    $data['lastTags'] = $lastTags;

    return $data;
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

    $per_page = 35;
    $page_number = $this->input->get('page');
    $page_number = (empty($page_number)) ? 0 : (int)$page_number - 1;
    $page_number = ($page_number < 0) ? 0 : $page_number;

    $data['per_page'] = $per_page;
    $data['page_number'] = $page_number + 1;

    // - assume that we're at tags/list/...
    $data = $data + $this->filter_data('tags/list');

    // since we already have tagGroupCounts for the filter, don't
    // bother querying the database again from the same data
    $data['resultCount'] = count($data['tagGroupCounts']);

    // take the relevant slice of the array to render
    // - array_slice may be slow in the future: rewrite as for-loop
    $data['tagGroupCounts'] = array_slice($data['tagGroupCounts'], $page_number * $per_page, $per_page, true);

    // if we have an invalid tag group count, redirect to a the default
    // list page to handle the error
    if (count($data['tagGroupCounts']) == 0)
    {
      redirect('tags/list/all');
      return;
    }

    $data['tagGroupNormalized'] = offset_log_normalize_numeric_array(extract_array_from_array($data['tagGroupCounts'], 'tag_url', 'count'));

    $data['change_url'] = site_url('tags/list');
    $data['view'] = 'tags/list';
    $data['assets'] = get_assets('tags/list');

    if (empty($data['lastTags'])) {
      $title = 'Designs in Category '.$data['category'].', list view';
    } else {
      $title = 'Designs in Category '.$data['category'].', Tagged with: '.implode(', ', array_values($data['lastTags'])).', in list view';
    }
    $data['page_title']       = $title;
    $data['page_description'] = $title;

    // paginator
    $this->load->library('pagination');
    $config['base_url'] = current_url();
    $config['total_rows'] = ceil($data['resultCount'] / $data['per_page']);
    $config['num_links'] = 4;
    $config['per_page'] = 1;
    $config['cur_page'] = $data['page_number'];
    $config['page_query_string'] = true;
    $config['query_string_segment'] = 'page';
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
  public function tag_grid($tag = null)
  {
    if (empty($tag))
    {
      redirect('tags/grid/all');
      return;
    }

    $per_page = 12;
    $page_number = $this->input->get('page');
    $page_number = (empty($page_number)) ? 0 : (int)$page_number - 1;
    $page_number = ($page_number < 0) ? 0 : $page_number;

    $data['per_page'] = $per_page;
    $data['page_number'] = $page_number + 1;

    // - assume that we're at tags/list/...
    $data = $data + $this->filter_data('tags/grid');

    // get a list of project ids
    $data['resultCount'] = Tag::tagCountProjectIds($data['tagIds']);
    $data['projectIds'] = Tag::tagGetProjectIds($data['tagIds'], null, $per_page, $page_number * $per_page);

    // if we have no projectIds, redirect to a the default grid page to
    // handle the error
    if (count($data['projectIds']) == 0)
    {
      redirect('tags/grid/all');
      return;
    }

    $data['change_url'] = site_url('tags/grid');
    $data['view'] = 'tags/grid';
    $data['assets'] = get_assets('tags/grid');

    if (empty($data['lastTags'])) {
      $title = 'Designs in Category '.$data['category'].', grid view';
    } else {
      $title = 'Designs in Category '.$data['category'].', Tagged with: '.implode(', ', array_values($data['lastTags'])).', in grid view';
    }
    $data['page_title']       = $title;
    $data['page_description'] = $title;

    // paginator
    $this->load->library('pagination');
    $config['base_url'] = current_url();
    $config['total_rows'] = ceil($data['resultCount'] / $data['per_page']);
    $config['num_links'] = 4;
    $config['per_page'] = 1;
    $config['cur_page'] = $data['page_number'];
    $config['page_query_string'] = true;
    $config['query_string_segment'] = 'page';
    $this->pagination->initialize($config);
    $this->pagination->use_bootstrap();

    $this->load->view('includes/main', $data);
  }

}
