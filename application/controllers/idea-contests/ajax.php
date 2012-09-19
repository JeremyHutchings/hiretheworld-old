<?
/**
 * Ajax
 *
 * @uses CI_Controller
 * @package Idea-Contests
 */
class Ajax extends CI_Controller {

  function __construct()
  {
    parent::__construct();
  }

  function withdrawalFee($type)
  {
    $this->history->exclude();
    $this->load->model('withdrawal', 'withdrawal', true);
    $data = $this->withdrawal->fee($type);
    view_buffer_output($data);
  }

  function recipients($type=null)
  {
    $this->history->exclude();
    if( isset($type) )
    {
      $result = $this->auth_user->withdrawalMethods($type);
      view_json_response($result);
    }

  }

  function provinces($country_code)
  {
    $this->load->model('province', 'province', true);
    view_json_response($this->province->getByCountryCode($country_code));
  }

  function minAward($id)
  {
    $this->load->model('projecttype', 'projectType', true);
    $this->projectType->read($id);
    view_json_response($this->projectType->attributes());
  }

}
