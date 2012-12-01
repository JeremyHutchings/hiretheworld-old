<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * count controller
 *
 * Supports:
 * - loves / hearts
 * - views / eyeballs
 *
 * @package HTW
 * @subpackage
 */
class Count extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
  }

  public function love($project_id = null, $unlike = false)
  {
    $systemProject = $this->load->model_temp('SystemProject', true);
    $systemProject->read($project_id);
    if ($systemProject->exists())
    {
      $this->load->model('project_love');

      $result = Project_Love::add(null, $project_id, $unlike);

      $data['num_loves'] = Project_Love::countByProject($project_id);
      $data['success'] = $result;
      $data['unlove'] = ($unlike && $result) ? 0 : 1;
      $data['project_id'] = $project_id;
    }
    else
    {
      $data['success'] = false;
    }

    view_json_response($data);
  }

  /**
   * count a view to $project_id
   *
   * @param int
   */
  public function view($project_id = null)
  {
    $systemProject = $this->load->model_temp('SystemProject', true);
    $systemProject->read($project_id);
    if ($systemProject->exists())
    {
      $this->load->model_only('project_view');

      Project_View::add(null, $project_id);

      $data['num_views'] = Project_View::countByProject($project_id);
      $data['success'] = true;
    }
    else
    {
      $data['success'] = false;
    }

    view_json_response($data);
  }

}
