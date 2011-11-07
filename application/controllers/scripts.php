<?
/**
 * the scripts controller
 *
 * Manages admin/maintanance scripts
 *
 * @package HTW-Admin
 * @subpackage scripts
 */
class Scripts extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    // ini_set('memory_limit', '64M');
  }

}
