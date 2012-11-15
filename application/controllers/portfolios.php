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
  }

  /**
   * viewSet loads a portfolio set. Assumes unique set names per user.
   *
   * @param mixed $owner
   * @param mixed $set_name
   * @access public
   * @return void
   */
  public function viewSet($owner, $set_name)
  {
    // fetch set by owner and name

    $data['assets'] = get_assets('users/portfolio');
    $data['page_title'] = '';
    $data['page_description'] = '';

    $data['view'] = 'portfolio/view-set';

    $this->load->view('includes/main', $data);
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
}
