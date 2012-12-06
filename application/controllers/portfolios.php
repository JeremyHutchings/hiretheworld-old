<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the portfolios controller
 *
 * Manages all portfolio-related requests
 *
 * @package HTW
 * @subpackage Portfolio
 */
class Portfolios extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->model('portfolioSet', 'pSet', true);
    $this->load->model('portfolioItem', 'pItem', true);
    $this->load->model('entry', 'entry', true);
  }

  /**
   * viewSet loads a portfolio set
   *
   * @param mixed $setId
   * @access public
   * @return void
   */
  public function viewSet($setId)
  {
    $this->load->helper('form');

    $this->load->model('comment', 'comment', true);
    $this->load->model('tag', 'tag', true);
    $this->load->model('campaign', 'campaign', true);

    $data['set'] = $this->pSet->read($setId);
    $data['owner'] = $this->pSet->owner();
    $data['owns'] = ($this->auth_user->exists()) && ($this->pSet->owner()->id == $this->auth_user->id);

    $data['pItemObj'] = $this->pItem;
    $data['entryObj'] = $this->entry;

    $this->load->model_only('project_love');
    $this->load->model_only('project_view');

    $this->load->helper('session');
    $user = get_rating_user();
    $project_id = $this->pSet->project_get_project_id();

    Project_View::add(null, $project_id);

    $data['project_global_id'] = $project_id;
    $data['loved'] = (Project_Love::statusByProject($user, $project_id)) ? 1 : 0;
    $data['viewed'] = (Project_View::statusByProject($user, $project_id)) ? 1 : 0;
    $data['commented'] = ($this->auth_user->exists()) ? Comment::countProjectComments($project_id, $this->auth_user->id) : 0;
    $data['love_count'] = Project_Love::countByProject($project_id);
    $data['view_count'] = Project_View::countByProject($project_id);
    $data['comment_count'] = Comment::countProjectComments($project_id);

    $this->comment->project_id = $this->pSet->project_get_project_id();
    $data['commentObject'] = $this->comment;
    $data['comments'] = $this->pSet->comments($this->auth_user->isAdministrator());
    $data['IncludeSessionID'] = true;

    $data['assets'] = get_assets('users/portfolio');
    $data['page_title'] = $this->pSet->title;
    $data['page_description'] = 'Portfolio set "'. $this->pSet->title . '" by ' . $this->pSet->owner()->displayName(false);

    // $this->tag->readByName('test', Tag::$_TYPES['industry']);
    $data['tags'][Tag::$_TYPES['industry']]       = $this->tag->getTagsforThing($this->pSet->spid, Tag::$_TYPES['industry']);
    $data['tags'][Tag::$_TYPES['adjective']]      = $this->tag->getTagsforThing($this->pSet->spid, Tag::$_TYPES['adjective']);
    $data['tags'][Tag::$_TYPES['project_type']]   = $this->tag->getTagsForPortfolioSetItems($this->pSet->spid, Tag::$_TYPES['project_type']);

    $data['view'] = 'portfolio/view-set';

    $this->load->view('includes/main', $data);
  }

  public function editSet($setId)
  {
    $set = $this->pSet->read($setId);
    if (empty($set))
    {
      //$this->session->set_usermsg(4, 'This set doesn\'t exist.');
      //redirect();
      show_404();
      return;
    }

    $owner = $this->pSet->owner();
    $owns = ($this->pSet->owner()->id == $this->auth_user->id);

    if (!$this->auth_user->loggedIn() || !$owns )
    {
      $this->session->set_usermsg(4, 'Please log in to make changes to this set.');
      redirect(createPortfolioURL($set));
      return;
    }

    $this->load->model_temp('ProjectType', true);
    $this->load->model('tag');

    $data['set'] = $set;
    $data['items'] = $set->items();
    $data['product_types'] = prepare_for_dropdown(ProjectType::contestTypes(), 'name', 'id', 'Product Type');
    $data['owns'] = $owns;
    $data['all_industry_tags']  = $this->tag->get(array('tag_type' => Tag::$_TYPES['industry']));

    $data['pItemObj'] = $this->pItem;
    $data['entryObj'] = $this->entry;

    $data['assets'] = get_assets('users/portfolio-edit');
    $data['page_title'] = $set->title;
    $data['page_description'] = 'Portfolio set "'. $set->title . '" by ' . $owner->displayName(false);

    $data['view'] = 'portfolio/edit-set';

    $this->load->view('includes/main', $data);
  }

  public function newSet()
  {
    $this->load->model_temp('ProjectType', true);

    $set = $this->pSet;
    $set->title = 'New Set';
    $set->user_id = $this->auth_user->id;
    $owner = $this->auth_user;

    $data['set'] = $set;
    $data['items'] = '';
    $data['product_types'] = prepare_for_dropdown(ProjectType::contestTypes(), 'name', 'id', 'Product Type');

    $data['pItemObj'] = $this->pItem;
    $data['entryObj'] = $this->entry;

    $data['assets'] = get_assets('users/portfolio-edit');
    $data['page_title'] = $set->title;
    $data['page_description'] = 'Portfolio set "'. $set->title . '" by ' . $owner->displayName(false);

    $data['view'] = 'portfolio/edit-set';

    $this->load->view('includes/main', $data);
  }

  private function checkOwnership()
  {
    $id = $this->input->post('id');
    if (is_numeric($id))
    {
      // user is editing a set, so check ownership
      $this->pSet->read($this->input->post('id'));
      $owns = ($this->pSet->owner()->id == $this->auth_user->id);
    }
    else
    {
      // user is creating a new set, doesn't matter
      $this->pSet->user_id = $this->auth_user->id;
      $this->pSet->save();
      $owns = true;
    }

    if (!$this->auth_user->loggedIn() || !$owns )
    {
      $this->session->set_usermsg(4, 'Please log in to make changes to this set.');
      redirect(site_url(createPortfolioURL($this->pSet) . 'edit'));
      return;
    }
  }

  public function saveSet()
  {
    // die(var_export($this->input->post('industry-tags')));

    $this->checkOwnership();

    if ( !empty( $_FILES ) )
    {
      $this->uploadFile();
      // this should only be called via ajax in the IE fallback, so we can return without saving the other fields
      return;
    }

    $this->pSet->populate($this->input);
    $this->pSet->save();

    foreach(array_keys($this->input->post()) as $field_name)
    {
      if (preg_match('/item-desc_./', $field_name))
      {
        $id = explode('_', $field_name);
        $id = $id[1];
        $this->pItem->read($id);
        $this->pItem->description = $this->input->post('item-desc_' . $id);
        $this->pItem->save();
      }
    }
    $this->session->set_usermsg(2, 'Set information saved.');
    redirect(createPortfolioURL($this->pSet));
  }


  /**
   *
   * saveSetTags saves the set of tags for a portfolio set
   *
   * @param string $type Which type of tags are you saving?
   *
   * @access public
   * @return void
   *
   */
  function saveSetTags($type)
  {

    if($this->auth_user->loggedIn())
    {
      // check against existing skills list...
      $skills = $this->auth_user->skills();
      $new_skills = $this->input->post('skills');
      $dead_skills = array();

      foreach($skills as $skill)
      {
        if( !in_array($skill->name, $new_skills ))
        {
          $dead_skills[] = $skill->id;
        }
      }

      // add new ones
      foreach($new_skills as $skill)
      {
        $this->auth_user->saveSkill($skill);
      }
      // delete dead ones
      foreach($dead_skills as $skill)
      {
        $this->auth_user->deleteSkill($skill);
      }
      $ret = array(
        'success'     => true,
        'new_skills'  => $new_skills,
        'dead_skills' => $dead_skills,
      );
    }
    else
      $ret = array(
          'success' => false,
          'action'  => 'login'
      );

    view_json_response($ret);
  }


  public function hideSet($set_id)
  {
    $this->pSet->read($set_id);
    $this->pSet->hide();
  }

  public function showSet($set_id)
  {
    $this->pSet->read($set_id);
    $this->pSet->show();
  }

  public function hideItem($item_id)
  {
    $this->pItem->read($item_id);
    $this->pItem->hide();
  }

  public function showItem($item_id)
  {
    $this->pItem->read($item_id);
    $this->pItem->show();
  }

  public function processItemsOrder()
  {
    $items = $this->input->post('item');
    $items_order = array();
    $index = 1;
    foreach($items as $item)
    {
      $items_order[] = array('id' => $item, 'sort_order' => $index++);
    }
    PortfolioItem::changeItemsOrder($items_order);

    // update cover item
    $this->pItem->read($items[0]);
    $this->pItem->parentSet()->setCoverItem($items[0]);
  }

  public function deleteSet($set_id)
  {
    $this->pSet->read($set_id);
    $this->pSet->delete();
    $this->session->set_usermsg(2, 'Set successfully deleted.');
    redirect(site_url('profile/' . $this->pSet->owner()->user_name));
  }

  public function deleteItem($item_id)
  {
    $this->pItem->read($item_id);
    $this->pItem->delete();

    $data['success'] = true;
    $data['id'] = $this->pItem->id;

    view_json_response($data);
  }

  public function uploadFile()
  {
    $this->checkOwnership();

    $data['success'] = false;
    if( !empty( $_FILES ) )
    {
      $this->load->model('file');
      foreach($_FILES as $key => $val)
      {
        $this->pItem->clear();
        $this->pItem->set_id = $this->pSet->id;
        $this->pItem->user_id = $this->auth_user->id;
        $this->pItem->save();

        $ret = $this->file->upload($key, $this->pItem, 'pf');
        if( !$ret['success'] )
        {
          $this->pItem->delete();
          $errors = $ret['message'];
          $data['error'] = $ret['message'];
        }
        else
        {
          $this->file->createThumb();
          $this->pItem->file_id = $ret['file']['id'];
          $this->pItem->sort_order = $this->pSet->getNextNumber();
          $this->pItem->save();

          $data['file'] = $ret['file'];
          $data['item'] = $this->pItem;
          $data['success'] = true;
        }

        // we only expect one file to be in the foreach - ever
        break;
      }
    }
    view_json_response($data);
  }

  public function generateSetsFromContest($contest_id)
  {
    $this->pSet->generateFromContest($contest_id);
  }
}
