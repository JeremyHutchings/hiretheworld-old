<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the Designer Funnel controller
 *
 * Manages the Designer Funnel bits
 *
 * @package HTW
 * @subpackage Controllers
 */
class Designer_Funnel extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->load->model('designerfunnel', 'guy', true);
  }

  public function gettingStarted()
  {
    $this->guy->read($this->auth_user->id);
    $data['guy'] = $this->guy;

    $data['assets'] = get_assets('designerfunnel/getting-started');
    $data['page_description'] = '';
    $data['page_title'] = 'Getting Started';
    $data['view'] = 'designerfunnel/getting-started';
    $this->load->view('includes/main', $data);
  }

  public function copyright()
  {
    $data['assets'] = get_assets('designerfunnel/copyright');
    $data['page_description'] = '';
    $data['page_title'] = 'Copyright Infringement Policy';
    $data['view'] = 'designerfunnel/copyright';
    $this->load->view('includes/main', $data);
  }

  public function processCopyrightAgree()
  {
    $this->guy->read($this->input->post('id'));
    $this->guy->setCompleted('copyright_infringement');
    redirect(site_url('getting-started'));
  }

  public function codeOfConduct()
  {
  }

  public function processCodeOfConductAgree()
  {
  }

} // class Desiger_Funnel
