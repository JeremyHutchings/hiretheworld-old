<?php
/**
 * the API controller
 *
 * Manages site API
 *
 * @package HTW
 * @subpackage API
 */
class Api extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->helper('api');
  }

/* DO NOT REFORMAT text output of this function
refer to: http://vanillaforums.org/page/ProxyConnect_SSO */
  public function vanillaSSO()
  {
    if( $this->auth_user->loggedIn() ) {
    $data['data'] = 'UniqueID='.$this->auth_user->id.'
Name='.$this->auth_user->user_name.'
Email='.$this->auth_user->email_address;
    }
    else {
      $data['data'] = '';
    }
    $this->load->view('ajax-response', $data);
  }

  /**
   * Sets a user message into session data.
   */
  public function set_usermsg($code, $msg)
  {
    $code = intval($code);
    $msg = urldecode($msg);
    $this->session->set_usermsg($code, $msg);
  }

  public function avatar($username, $size = 120)
  {
    $this->load->model( 'htw_user', 'user', true );
    $this->user->readFromUsername($username);
    return $this->user->avatar($size);
  }

  public function get_link($folder, $file)
  {
    $this->load->helper('s3_auth');
    echo get_link($this->config->item('container_bucket'), $folder.'/'.$file);
  }

  /**********************************************/
  /*      API FOR iNUTS CLIENT SOFTWARE         */
  /**********************************************/
  
  /**
   * updates user's status and/or the assignment this user is currently working on
   * 
   * @param  integer $userId       user's ID
   * @param  integer $newStatus    a new status ID
   * @param  integer $assignmentId currently active assignment ID
   * 
   * @return JSON
   */
  public function update_status($userId, $newStatus, $assignmentId = null)
  {
    $this->load->model('htw_user', 'user', true);
    $this->user->read($userId);
    $this->user->updateStatus($newStatus, $assignmentId);

    $ret = array(
      'success' => true
    );

    $this->load->view('ajax-response', array('data' => json_encode($ret)));
  }

  /**
   * returns all the records of a given type available to the current user
   * 
   * @param  string $className : type of records to return
   * 
   * @return JSON
   */
  public function get_all($className)
  {
    
  }

  public function post()
  {
    $ret = new response();

    // We don't allow to post an object of unknown type.
    // For now it's not allowed to post anything but WorkDiary records
    // @todo : we need more sophisticated algorythm of checking API permissions 
    $modelClass = $this->input->post('class');
    if( !empty($modelClass) and strtolower($modelClass) == 'workdiary' ) 
    {
      $this->load->model($modelClass);      

      $recordId = $this->input->post('id');

      // @todo : have to check user's permissions on this specific record.
//      if( !empty($recordId) ) 
//        $this->$modelClass->read($recordId);
      
      $this->$modelClass->populate($this->input->post());
      if( empty($recordId) ) $this->$modelClass->id = 0;
      $this->$modelClass->save();

      // Save files if necessary
      if( !empty( $_FILES ) and !empty($_FILES['attachment']['name']) )
      {
        $this->load->model('file');
        // @todo : IMPORTANT! Here we have to handle any type of models. 
        // Currently the file type is hardcoded to 'wdf' - 'work_diary_files'
        $res = $this->file->upload('attachment', $this->$modelClass, 'wdf', '*', false);
      }

      $ret->success = true;
      $ret->global_id = $this->$modelClass->id;
    }

    $this->load->view('ajax-response', array('data' => $ret->toJSON()));
  }
}
