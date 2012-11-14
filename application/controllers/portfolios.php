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
