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

  /**
   * marks a database record for the given file as deleted
   *
   * @param {integer} $id: id of the file to be soft-deleted
   */
  public function delete($id)
  {
    $this->file->read($id);

    if( !$this->file->exists() )
      $ret = array(
        'success' => false, 
        'error'   => 'not-found', 
        'message' => 'Specified file doesn\'t exist'
      );
    else
    {
      // Only the owner and the administrator can delete the file
      if( $this->auth_user->exists() and ($this->auth_user->isAdministrator() or $this->file->ownedBy($this->auth_user->id)) )
      {
        $this->file->delete();
        $ret = array('success' => true);
      }
      else
        $ret = array(
          'success' => false, 
          'error'   => 'permission-denied', 
          'message' => 'Permission denied'
        );
    }

    $this->load->view('ajax-response', array('data' => json_encode($ret)));
  }

  /**
   * tries to send pending files to S3 storage.
   *
   * @param {integer} $id: id of the file to be sent (optional)
   */
  public function sendToS3($fileId = 'all')
  {
    $conditions = array('status' => 0);
    if( $fileId != 'all' ) $conditions['id'] = $fileId;

    $files = $this->file->get($conditions);
    foreach( $files as $file )
    {
      $this->file->read($file->id);
      echo $this->file->name;
      if( $this->file->saveToS3() ) echo ' ...OK</br>';
      else echo ' ...FAILED</br>';
    }
    echo 'Done';
  }

  /**
   * queries S3 to check if the given file exists
   *
   * @param {integer} $id: id of the file to be sent (optional)
   */
  public function checkS3($fileId = 'all')
  {
    $conditions = array('status' => 0);
    if( $fileId != 'all' ) $conditions['id'] = $fileId;

    $files = $this->file->get($conditions);
    foreach( $files as $file )
    {
      $this->file->read($file->id);
      echo $this->file->name;
      if( $this->file->saveToS3() ) echo ' ...OK</br>';
      else echo ' ...FAILED</br>';
    }
    echo 'Done';
  }
}
