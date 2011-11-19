<?php
/**
 * the Files controller
 *
 * Manages common file storage operations
 *
 * @package HTW
 * @subpackage API
 */
class Files extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->model('file');
  }

  public function get($id)
  {
    // @TODO access control
    $this->file->read($id);
    redirect($this->file->link());
  }

  public function delete($id)
  {
    $this->file->read($id);

    // Only the owner and the administrator can delete the file
    if( !$this->auth_user->exists() or $this->auth_user->isAdministrator() or $this->file->ownedBy($this->auth_user->id) )
      $ret = array('success' => false, 'error' => 'permission-denied', 'message' => 'Permission denied');

    $this->file->delete();
    $ret = array('success' => true);

    $this->load->view('ajax-response', array('data' => json_encode($ret)));
  }
}
