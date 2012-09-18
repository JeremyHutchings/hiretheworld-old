<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the landing page creation controller
 *
 * Manages landing page creation pages
 *
 * @package HTW
 * @subpackage landing-pages
 */
class Landing_pages extends CI_Controller {

  var $layouts;

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->helper(array('form', 's3_auth'));
    $this->load->library('form_validation');
    $this->layouts = array('layout-1' => 'layout-1', 'layout-2' => 'layout-2', 'layout-3' => 'layout-3', 'layout-4' => 'new-homepage');
  }

  public function index()
  {
    $this->editor();
  }

  public function view($page_url)
  {
    $this->load->helper('landing_page');
    $this->load->helper('form');
    $page = $this->db->where('url', $page_url)->get('mkt_metadata_niche_landing_pages')->row();

    if(empty($page) || $page->published != 1 || empty($page->published_layout) || empty($page->published_page_config) || empty($page->published_page_text))
      show_404();

    $page_data['page_config'] = json_decode($page->published_page_config, true);
    $page_data['page_text'] = json_decode($page->published_page_text, true);

    $campaign = $this->input->get('c');
    $data['campaign'] = empty($campaign) ? '' : str_replace(array('\'', '"'), '', $campaign);
    $data['page_name'] = $page->name;
    $data['page_layout'] = $page->published_layout;
    $data['page_url'] = $page->url;
    $data['page_title'] = $page->title;
    $data['page_description'] = $page->description;
    $data['keywords'] = $page->keywords;
    $data['page_data'] = $page_data;
    $data['mode'] = 'view';
    $data['view'] = 'landing-pages/'.$page->published_layout;
    $data['external_domain'] = $page->external_domain;
    $data['assets'] = get_assets('landing-pages/'.$page->published_layout);

    if(empty($page->external_domain))
      $this->load->view('includes/main', $data);
    else
      $this->load->view('includes/external', $data);
  }

  public function editor($page_id = "new", $mode = "show")
  {
    if( $this->auth_user->isEditor() )
    {
      $this->load->helper('landing_page');
      $this->load->helper('form');

      switch ($mode) {
        case 'save':
          $post = $this->input->post();
          if(empty($post['name']))
          {
            $page_data['layout'] = $post['layout'];
            $page_data['url'] = $post['url'];
            $page_data['title'] = $post['title'];
            $page_data['description'] = $post['description'];
            $page_data['keywords'] = $post['keywords'];
            $page_data['page_text'] = json_encode($post['page_text']);
            $page_data['page_config'] = json_encode($post['page_config']);
            $this->db->where('id', $page_id)->update('mkt_metadata_niche_landing_pages', $page_data);

            $data = $page_id;
            $this->load->view('buffer-output', array('data' => $data));

            return true;
          }
          else
          {
            if(is_numeric($post['content_id']))
            {
              $page = $this->db->where('id', $post['content_id'])->get('mkt_metadata_niche_landing_pages')->row();
              $page_data['title'] = $page->title;
              $page_data['description'] = $page->description;
              $page_data['keywords'] = $page->keywords;
              $page_data['page_text'] = $page->page_text;
              $page_data['page_config'] = $page->page_config;
            }
            $page_data['layout'] = $post['layout'];
            $page_data['name'] = $post['name'];
            $this->db->insert('mkt_metadata_niche_landing_pages', $page_data);

            $data = $this->db->insert_id();
            $this->load->view('buffer-output', array('data' => $data));

            return true;
          }
          break;

        default:
           $page_list = $this->db->select('id, name')->get('mkt_metadata_niche_landing_pages')->result();
           $data['page_list']['new'] = "New Page";
           $data['content_list']['none'] = 'Blank';
           foreach ($page_list as $row) {
             $data['page_list'][$row->id] = $row->name;
             $data['content_list'][$row->id] = $row->name;
           }

          $data['layout_list'] = $this->layouts;
          $data['view'] = 'landing-pages/editor';
          $data['assets'] = get_assets('landing-pages/editor');
          $data['page_title'] = 'Landing Page Maker 2000';
          $data['page_description'] = 'Use this tool to make landing pages!';
          $data['page_id'] = $page_id;

          if($page_id == 'new')
          {
            $data['mode'] = 'new';
            $data['page_layout'] = "layout-1";
          }
          else
          {
            $page = $this->db->where('id', $page_id)->get('mkt_metadata_niche_landing_pages')->row();

            if(empty($page))
              show_404();

            $page_data['page_config'] = json_decode($page->page_config, true);
            $page_data['page_text'] = json_decode($page->page_text, true);

            $data['page_name'] = $page->name;
            $data['page_layout'] = $page->layout;
            $data['page_url'] = $page->url;
            $data['title'] = $page->title;
            $data['description'] = $page->description;
            $data['keywords'] = $page->keywords;
            $data['page_data'] = $page_data;
            $data['published'] = $page->published;
            $data['mode'] = $mode;
            $data['page'] = 'landing-pages/'.$page->layout;
            $page_assets = get_assets('landing-pages/'.$page->layout);
            $data['assets']['style_sheets'] = array_merge($data['assets']['style_sheets'], $page_assets['style_sheets']);
            $data['assets']['scripts'] = array_merge($data['assets']['scripts'], $page_assets['scripts']);
          }

          $this->load->view('includes/main', $data);
          break;
      }
    }
    else
    {
      $this->session->set_usermsg(4, 'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login');
      return;
    }

  }

  public function publish($page_id)
  {
    if( $this->auth_user->isEditor() )
    {
      $page = $this->db->where('id', $page_id)->get('mkt_metadata_niche_landing_pages')->row();

      if(empty($page))
        return false;

      if($page->published == 0)
        $this->db->where('id', $page_id)->update('mkt_metadata_niche_landing_pages', array('published' => 1, 'published_layout' => $page->layout, 'published_page_config' => $page->page_config, 'published_page_text' => $page->page_text));
      else
        $this->db->where('id', $page_id)->update('mkt_metadata_niche_landing_pages', array('published' => 0));
      redirect('landing_pages/editor/'.$page->id);
      return;
    }
    else
    {
      $this->session->set_usermsg(4, 'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login');
      return;
    }

  }

  /* checks the landing page with the id $page_id against some seo guidelines */
  public function seo_check($page_id)
  {
    if( $this->auth_user->isEditor() )
    {
      $errors = array();
      $page = $this->db->where('id', $page_id)->get('mkt_metadata_niche_landing_pages')->row();

      if(empty($page))
        return false;

      if(empty($page->keywords))
      {
        $errors['keywords'][] = 'There are no keywords!';
      }
      else
      {
        $keywords = explode(',', $page->keywords);

        $title = $page->title;
        $description = $page->description;
        $url = $page->url;

        if($page->layout == "layout-1")
        {
          $page_text = json_decode($page->page_text, true);
          $page_config = json_decode($page->page_config, true);
          $body = implode(' ', $page_text);
          $h1 = $page_text['header_2'];
          $image_alt = $page_config['main_image_alt'];
        }
        elseif($page->layout == "layout-2")
        {
          $page_text = json_decode($page->page_text, true);
          $page_config = json_decode($page->page_config, true);
          $body = implode(' ', $page_text);
          $h1 = $page_text['header_1'];
          $image_alt = $page_config['main_image_alt'];
        }

        //non keyword specific checks
        if(strlen($title) > 66)
            $errors['title'][] = 'Please keep the length of the page title to under 66 characters';

        if(strlen($description) > 156)
            $errors['description'][] = 'Please keep the length of the page description to under 156 characters';

        if(empty($body))
        {
          $errors['body'][] = 'The page has no body text!';
        }
        else
        {
          if(strlen($body) < 300)
            $errors['body'][] = 'The page should contain at least 300 characters.';
          if(str_word_count($body) < 50)
            $errors['body'][] = 'The page should contain at least 50 words.';
        }

        if(empty($h1))
          $errors['h1'][] = 'The page has no h1 tag!';

        if(empty($image_alt))
          $errors['main_image_alt'][] = 'There is no image alt text!';

        foreach ($keywords as $keyword) {
          $keyword = trim($keyword);
          if(empty($keyword))
            continue;

          $pattern = '/'.$keyword.'/i';
          //title checks
          preg_match_all($pattern, $title, $title_matches, PREG_OFFSET_CAPTURE);

          if(empty($title_matches[0]))
            $errors['title'][] = 'The title doesn\'t contain the keyword: '.$keyword;
          elseif(count($title_matches[0]) > 2)
            $errors['title'][] = 'The title contains the keyword, '.$keyword.', '.count($title_matches[0]).' times. Each keyword should appear in the page title at least once and no more than twice';

          foreach ($title_matches[0] as $match) {
            if(!isset($title_pos) || $match[1] < $title_pos)
              $title_pos = $match[1];
          }

          if(!empty($title_pos) && $title_pos > strlen($title)/4)
            $errors['title'][] = 'The page title doesn\'t contain the keyword, '.$keyword.', in the first 25%.';

          //description checks
          preg_match_all($pattern, $description, $description_matches);

          if(empty($description_matches[0]))
            $errors['description'][] = 'The page description does not contain the keyword: '.$keyword;
          elseif(count($description_matches[0]) > 3)
            $errors['description'][] = 'The page description contains the keyword, '.$keyword.', '.count($description_matches[0]).' times. Each keyword should appear in the page description at least once and no more than three times';

          //url checks
          if(empty($keyword_in_url))
          {
            preg_match_all($pattern, preg_replace('/\W/', ' ', $url), $url_matches);
            if(!empty($url_matches[0]))
              $keyword_in_url = true;
          }

          //body checks
          if(!empty($body))
          {
            preg_match_all($pattern, $body, $body_matches);

            if(empty($body_matches[0]))
              $errors['body'][] = 'The page body does not contain the keyword: '.$keyword;
            elseif(count($body_matches[0]) < 4)
              $errors['body'][] = 'The page body contains the keyword, '.$keyword.', '.count($body_matches[0]).' times. Each keyword should appear in the body at least 4 times.';

            if(empty($strong_in_body))
            {
              preg_match_all("/(<strong>[^>]*".$keyword."[^>]*<\/strong>)|(<em>[^>]*".$keyword."[^>]*<\/em>)/i", $body, $strong_body_matches);
              if(!empty($strong_body_matches[0]))
                $strong_in_body = true;
            }
          }
          //specific element checks
          if(!empty($h1))
          {
            preg_match_all($pattern, $h1, $h1_matches, PREG_OFFSET_CAPTURE);

            if(empty($h1_matches[0]))
              $errors['h1'][] = 'The header doesn\'t contain the keyword: '.$keyword;
            elseif(count($h1_matches[0]) > 2)
              $errors['h1'][] = 'The header contains the keyword, '.$keyword.', '.count($h1_matches[0]).' times. Each keyword should appear in the page header at least once and no more than twice';

            foreach ($h1_matches[0] as $match) {
              if(!isset($h1_pos) || $match[1] < $h1_pos)
                $h1_pos = $match[1];
            }

            if(!empty($h1_pos) && $h1_pos > strlen($h1)/4)
              $errors['h1'][] = 'The page header doesn\'t contain the keyword, '.$keyword.', in the first 25%.';

          }
          if(!empty($image_alt))
          {
            preg_match_all($pattern, $image_alt, $image_alt_matches);

            if(empty($image_alt_matches[0]))
              $errors['main_image_alt'][] = 'The image alt text doesn\'t contain the keyword: '.$keyword;
          }
        }

        if(empty($keyword_in_url))
          $errors['url'][] = 'The URL should contain one of the keywords.';

        if(empty($strong_in_body))
          $errors['body'][] = 'The page should contain a strong or em tag around a keyword.';
      }

      $data['data'] = json_encode($errors);
      $this->load->view('ajax-response', $data);
    }
    else
    {
      $this->session->set_usermsg(4, 'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login');
      return;
    }

  }

  /**
 * Gets the list of contests in a given niche, generates a view for contest selection, and returns the the view in an AJAX response
 *
 * @param[in]  niche  The niche id from which to get the contests
 *
 */
  public function contest_selection($niche = null, $type = null)
  {
    if( $this->auth_user->isEditor() )
    {
      if(is_numeric($niche))
        $this->db->select('DISTINCT mkt_metadata_source_id', false)->join('mkt_metadata_contest', 'mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_contest.contest_id')->where('mkt_metadata_type_id = 1')->where('mkt_metadata_niche_id', $niche)->from('mkt_metadata_all_niches');
      else
        $this->db->select('DISTINCT mkt_metadata_source_id', false)->join('mkt_metadata_contest', 'mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_contest.contest_id')->where('mkt_metadata_type_id = 1')->from('mkt_metadata_all_niches');
      if(is_numeric($type))
        $this->db->join('dt_projects', 'mkt_metadata_source_id = dt_projects.id')->where('project_type_id', $type);

      $query = $this->db->get();

      $contests = array();
      $data['contests'] = array();
      foreach ($query->result() as $row)
      {
        $data['contests'][] = $row->mkt_metadata_source_id;
      }

      $this->load->model('project');
      $data['view'] = $this->load->view('admin/contest-selection', $data, true);

      //AJAX return
      $data['data'] = json_encode($data, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_QUOT);
      $this->load->view('ajax-response', $data);
      return;
    }
    else
    {
      $this->session->set_usermsg(4, 'Sorry, only administrators and Darth Vader can see this page.');
      redirect('users/login');
      return;
    }

  }

}
