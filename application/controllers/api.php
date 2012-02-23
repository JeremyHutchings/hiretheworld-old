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
    $this->load->model('htw_user', 'api_user', true);
  }

  public function avatar($username, $size = 120)
  {
    $this->load->model( 'htw_user', 'user', true );
    $this->user->readFromUsername($username);
    return $this->user->avatar($size);
  }

  function test($user)
  {
    $this->load->model('assignment');
    echo json_encode($this->assignment->apiGet($user));
  }

  /**********************************************/
  /*      API FOR INUTS CLIENT SOFTWARE         */
  /**********************************************/
  /**
   * API main entry point
   */
  public function call($action)
  {
    $action = strtolower($action);

    // Special case: a dummy function
    if( $action == 'ping' ) 
      $ret = new response(array('success' => true));
    else
      $ret = $this->doAction($action);

    $this->load->view('api/response-json', array('data' => $ret->toJSON()));
  }

  protected function doAction($action)
  {
    $ret = new response();

    // Check if the request is signed with username and password
    $username = $this->input->post('user_name');
    $password = $this->input->post('password');
    if( empty($username) or empty($password) )
    {
      $ret->success = false;
      $ret->error_code = 1001;
      $ret->message = 'User name and password are required';
      return $ret;
    }

    // Check if the username matches our records
    $username = preg_replace('/\s+/', '-', $username);
    if( !$this->api_user->readFromUsername($username) )
    {
      $ret->success = false;
      $ret->error_code = 1002;
      $ret->message = 'Incorrect username';
      return $ret;
    }

    // Check if the password matches our records
    if( !$this->api_user->checkPassword($password) )
    {
      $ret->success = false;
      $ret->error_code = 1003;
      $ret->message = 'Incorrect password';
      return $ret;
    }

    // Parse requested action
    if( $action != 'checkModelAPI' and method_exists($this, $action) )
    {
      $ret = $this->$action();
    }
    else
    {
      $ret->success = false;
      $ret->error_code = 1000;
      $ret->message = 'Requested action is not supported';
    }

    return $ret;
  }

  protected function authenticate() 
  {
    return new response(array(
      'success' => true
    ));
  }

  /**
   * updates user's status and/or the assignment this user is currently working on
   * 
   * @param  integer $userId       user's ID
   * @param  integer $newStatus    a new status ID
   * @param  integer $assignmentId currently active assignment ID
   * 
   * @return JSON
   */
  protected function update_status()
  {
    $ret = new response(array(
      'success' => true
    ));

    $newStatus = $this->input->post('status');
    $assignmentId = $this->input->post('assignment_id');
    $this->api_user->updateStatus($newStatus, $assignmentId);

    return $ret;
  }

  /**
   * calls the given API function on the specific model object
   * 
   * @return JSON
   */
  protected function checkModelAPI($className, $actionName)
  {
    $ret = new response(array('success' => true));

    $className = $this->input->post('class');
    $this->load->model($className, $className, true);

    if( !method_exists($this->$className, $actionName) )
    {
      $ret->success = false;
      $ret->error_code = 1010;
      $ret->message = 'Requested action is not supported';
    }

    return $ret;    
  }

  /**
   * returns all records of a given type available to the current user
   * 
   * @return JSON
   */
  protected function get_all()
  {
    $className = $this->input->post('class');
    $ret = $this->checkModelAPI($className, 'apiGet');

    if( $ret->success )
    {
      $list = $this->$className->apiGet($this->api_user);
      $ret->data_class = $className;
      $ret->data = $list;
    }

    return $ret;    
  }

  /**
   * returns one record of a given type
   * 
   * @return JSON
   */
  protected function get()
  {
    $className = $this->input->post('class');
    $ret = $this->checkModelAPI($className, 'apiRead');

    if( $ret->success )
    {
      $id = $this->input->post('id');
      $res = $this->$className->apiRead($this->api_user, $id);
      if( $res )
        $ret->success = false;
      else
      {
        $ret->data = $this->$className;
        $ret->data_class = $className;
      }
    }

    return $ret;
  }

  /**
   * returns list of IDs and names for the records of a given type
   * 
   * @return JSON
   */
  protected function get_list()
  {
    $className = $this->input->post('class');
    $ret = $this->checkModelAPI($className, 'apiGet');

    if( $ret->success )
    {
      $records = $this->$className->apiGet($this->api_user);
      $list = array();
      foreach( $records as $record )
      {
        $this->$className->load($record);
        $list[] = array(
          'id'    => $this->$className->id, 
          'name'  => $this->$className->name()
        );
      }

      $ret->data_class = $className;
      $ret->data = $list;
    }

    return $ret;    
  }

  /**
   * returns the string representation of a given record
   * 
   * @return JSON
   */
  protected function get_name()
  {
    $className = $this->input->post('class');
    $ret = $this->checkModelAPI($className, 'apiRead');

    if( $ret->success )
    {
      $id = $this->input->post('id');
      $res = $this->$className->apiRead($this->api_user, $id);
      if( $res and method_exists($this->$className, 'name') )
      {
        $ret->data = $this->$className->name();
        $ret->data_class = $className;
      }
      else
        $ret->success = false;
    }

    return $ret;
  }

  protected function post()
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

    return $ret;
  }
}
