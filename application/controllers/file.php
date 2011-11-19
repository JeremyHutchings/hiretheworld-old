<?php
/**
 * the Files controller
 *
 * Manages common file storage operations
 *
 * @package HTW
 * @subpackage API
 */
class File extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->model('file');
  }

  public function get($fileId)
  {
    $this->file->read($fileId);
    redirect($this->file->link());
  }
}
