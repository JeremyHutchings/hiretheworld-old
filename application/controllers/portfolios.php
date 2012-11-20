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
    $this->pSet->read($setId);
    $data['set'] = $this->pSet;
    $data['owner'] = $this->pSet->owner();

    $data['pItemObj'] = $this->pItem;
    $data['entryObj'] = $this->entry;

    $data['assets'] = get_assets('users/portfolio');
    $data['page_title'] = $this->pSet->title;
    $data['page_description'] = 'Portfolio set "'. $this->pSet->title . '" by ' . $this->pSet->owner()->displayName(false);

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
