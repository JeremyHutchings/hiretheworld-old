<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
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

  private static $_ERROR_CODES = array
  (
    1000 => 'Requested action is not supported',
    1001 => 'User name and password are required',
    1002 => 'Incorrect username',
    1003 => 'Incorrect password',
    1004 => 'Incorrect username or password',
    1005 => 'Client version is not supported',
    1010 => 'Requested action is not supported'
  );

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
    $this->user->readFromUsernameOrEmail($username);
    return $this->user->avatar($size);
  }

  /**********************************************/
  /*      API FOR INUTS CLIENT SOFTWARE         */
  /**********************************************/
  /**
   * API main entry point
   */
  public function call($action)
  {
    $action = mb_strtolower($action);

    // Check that we support this version of the client
    $version = $this->input->get_post('version');
    if(!$this->check_supported_client($version))
    {
      $ret = new response(array('serverUTC' => time()*1000));
      $ret->success = false;
      $ret->error_code = 1005;
      $ret->message = self::$_ERROR_CODES[1005];
    }
    else
    {
      // Special case: a dummy function
      if( $action == 'ping' )
        $ret = new response(array('success' => true, 'serverUTC' => time()*1000));
      else
        $ret = $this->doAction($action);
    }

    $this->load->view('api/response-json', array('data' => $ret->toJSON()));
  }

  protected function doAction($action)
  {
    //Send the current UTC time on the server to the client so the client can recompute its offset
    $ret = new response(array('serverUTC' => time()*1000));

    // Check if the request is signed with username and password
    $username = $this->input->post('user_name');
    $password = $this->input->post('password');
    if( empty($username) or empty($password) )
    {
      $ret->success = false;
      $ret->error_code = 1001;
      $ret->message = self::$_ERROR_CODES[1001];
      return $ret;
    }

    // Check if the username matches our records
    $username = preg_replace('/\s+/', '-', $username);
    if( !$this->api_user->readFromUsernameOrEmail($username) )
    {
      $ret->success = false;
      $ret->error_code = 1004;
      $ret->message = self::$_ERROR_CODES[1004];
      return $ret;
    }

    // Check if the password matches our records
    if( !$this->api_user->checkPassword($password) )
    {
      $ret->success = false;
      $ret->error_code = 1004;
      $ret->message = self::$_ERROR_CODES[1004];
      return $ret;
    }

    // Update user's virtual office version
    $this->api_user->updateVOLastUpdate($this->input->post('version'));

    // Parse requested action
    if( $action != 'checkModelAPI' and method_exists($this, $action) )
    {
      $ret = $this->$action();
      $ret->serverUTC = time()*1000;
    }
    else
    {
      $ret->success = false;
      $ret->error_code = 1000;
      $ret->message = self::$_ERROR_CODES[1000];
    }

    return $ret;
  }

  protected function authenticate()
  {
    $guid = $this->input->post('guid');

    if(!$guid || $guid == 'null')
      $guid = null;

    $loginLog = $this->api_user->logClassMessage(HTW_User::$_LOG_TYPES['virtual_office_login']);
    $this->api_user->logSetClassSuccessor($loginLog->id, HTW_User::$_LOG_TYPES['virtual_office_login']);

    if(empty($guid))
      $guid = $this->api_user->generateClientGUID();

    return new response(array(
      'success'   => true,
      'global_id' => $this->api_user->id,
      'guid' => $guid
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
    $this->api_user->auto_post = $this->input->post('auto_post');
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

    $this->load->model($className, $className, true);

    if( !method_exists($this->$className, $actionName) )
    {
      $ret->success = false;
      $ret->error_code = 1010;
      $ret->message = self::$_ERROR_CODES[1010];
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

    $conditions = $this->input->post('conditions');
    if(empty($conditions))
      $conditions = array();

    if( $ret->success )
    {
      $list = $this->$className->apiGet($this->api_user, $conditions);
      $ret->data = $list;

      if(method_exists($this->$className, 'apiClassName'))
        $ret->data_class = $this->$className->apiClassName();
      else
        $ret->data_class = $className;

      if(method_exists($this->$className, 'apiLastID'))
      {
        $ret->lastID = $this->$className->apiLastID();
        if(empty($ret->lastID))
          $ret->lastID = 0;
      }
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
    $ret = $this->checkModelAPI($className, 'apiGet');

    if( $ret->success )
    {
      $conditions['id'] = $this->input->post('id');
      $ret->success = false;
      if( $id )
      {
        $list = $this->$className->apiGet($this->api_user, $conditions);
        if( count($list) > 0 )
        {
          $ret->success = true;
          $ret->data_class = $className;
          $ret->data = $list;
        }
      }
    }

    return $ret;
  }


  protected function post()
  {
    $className = $this->input->post('class');
    $ret = $this->checkModelAPI($className, 'apiPost');

    if( $ret->success )
    {
      $res = $this->$className->apiPost($this->api_user, $this->input->post());
      if(is_array($res))
      {
        foreach($res as $key => $value)
        {
          $ret->$key = $value;
        }
        $res = true;
      }

      $ret->success = $res;
      if( $res ) $ret->global_id = $this->$className->id;
    }

    return $ret;
  }

  /**
   *  Check that we support the version of the client that is connecting
   *
   *  @return bool true if we support the client
   */
  protected function check_supported_client($version)
  {
    $res = $this->db->query('SELECT `value` FROM `config_properties` WHERE `key`="virtual_office_minimum_version";');
    return $version >= $res->row()->value;
  }

  /**
   * Returns the version string for the lastest version of iNUTS
   *
   * @return JSON
   */
  public function check_client_version()
  {
    $client_version = $this->input->post('version');
    $updater_version = $this->input->post('UpdaterVersion');
    if(empty($updater_version))
    {
      $updater_version = "00.000.0000.00000";
    }

    $windows = 'Virtual Office Updater/Windows';
    $osx = 'Virtual Office Updater/Mac OS X';

    $windows_design_studio = 'Virtual Design Studio Updater/Windows';
    $osx_design_studio = 'Virtual Design Studio Updater/Mac OS X';

    if(mb_substr($_SERVER['HTTP_USER_AGENT'], 0, mb_strlen($windows)) == $windows || mb_substr($_SERVER['HTTP_USER_AGENT'], 0, mb_strlen($windows_design_studio)) == $windows_design_studio) // Windows
      $bucket = 'windows';
    else if(mb_substr($_SERVER['HTTP_USER_AGENT'], 0, mb_strlen($osx)) == $osx || mb_substr($_SERVER['HTTP_USER_AGENT'], 0, mb_strlen($osx_design_studio)) == $osx_design_studio) // Mac OS X
      $bucket = 'osx';
    else // X11 (Linux, BSD, Solaris, etc.) or non updater
      $bucket = 'x11';

    $this->db->select('id')->where($bucket.'_updater_change > 0')->order_by('version', 'DESC')->limit(1);
    if($updater_version > $client_version)
    {
      $this->db->where('version > ', $updater_version);
    }
    else
    {
      $this->db->where('version > ', $client_version);
    }
    $query = $this->db->get('client_software_versions');
    $query = $query->result();
    if(count($query) > 0)
    {
      $updateUpdater = true;
      $updaterID = $query[0]->id;
    }
    else
      $updateUpdater = false;

    $this->db->select('id')->where('force_reinstall > 0')->order_by('version', 'DESC')->limit(1);
    if($updater_version > $client_version)
    {
      $this->db->where('version > ', $updater_version);
    }
    else
    {
      $this->db->where('version > ', $client_version);
    }
    $query = $this->db->get('client_software_versions');
    $query = $query->result();
    if(count($query) > 0)
      $forceReinstall = true;
    else
      $forceReinstall = false;

    $this->db->order_by('version', 'DESC')->limit(1);
    $query = $this->db->get('client_software_versions');
    $query = $query->result();
    if(count($query) > 0)
    {
      $version = $query[0]->version;
      $id = $query[0]->id;

      $this->load->model('file');
      $programLink = $this->file->get( array('source_id' => $id, 'deleted' => 0, 'type' => $this->file->type('client-software-windows')->id, 'mime_type' => 'application/zip') );
      $programLink = $this->file->load($programLink[0]);
      $programLinkName = $programLink->name;
      $programLink = $programLink->link();

      $programSigLink = $this->file->get( array('source_id' => $id, 'deleted' => 0, 'type' => $this->file->type('client-software-windows')->id, 'mime_type' => 'text/plain') );
      $programSigLink = $this->file->load($programSigLink[0]);
      $programSigLinkName = $programSigLink->name;
      $programSigLink = $programSigLink->link();

      $updaterLink = '';
      $updaterSigLink = '';
      $updaterLinkName = '';
      $updaterSigLinkName = '';

      if($updateUpdater)
      {
        $updaterLink = $this->file->get( array('source_id' => $updaterID, 'deleted' => 0, 'type' => $this->file->type('client-updater-'.$bucket)->id, 'mime_type' => 'application/zip') );
        $updaterSigLink = $this->file->get( array('source_id' => $updaterID, 'deleted' => 0, 'type' => $this->file->type('client-updater-'.$bucket)->id, 'mime_type' => 'text/plain') );

        if(count($updaterLink) > 0 && count($updaterSigLink) > 0)
        {
          $updaterLink = $this->file->load($updaterLink[0]);
          $updaterLinkName = $updaterLink->name;
          $updaterLink = $updaterLink->link();

          $updaterSigLink = $this->file->load($updaterSigLink[0]);
          $updaterSigLinkName = $updaterSigLink->name;
          $updaterSigLink = $updaterSigLink->link();
        }

        $ret = new response
        (
          array
          (
            'success' => true,
            'version' => $version,
            'updateUpdater' => $updateUpdater,
            'forceReinstall' => $forceReinstall,
            'link' => $programLink,
            'signatureLink' => $programSigLink,
            'updaterLink' => $updaterLink,
            'updaterSignatureLink' => $updaterSigLink,
            'name' => $programLinkName,
            'signatureName' => $programSigLinkName,
            'updaterName' => $updaterLinkName,
            'updaterSignatureName' => $updaterSigLinkName
          )
        );
      }
      else
      {
              $ret = new response
      (
        array
        (
          'success' => true,
          'version' => $version,
          'updateUpdater' => $updateUpdater,
          'forceReinstall' => $forceReinstall,
          'link' => $programLink,
          'signatureLink' => $programSigLink,
          'name' => $programLinkName,
          'signatureName' => $programSigLinkName,
        )
      );
      }
    }
    else
    {
      $ret = new response
      (
        array
        (
          'success' => false,
        )
      );
    }

    $this->load->view('api/response-json', array('data' => $ret->toJSON()));
  }
  public function post_error()
  {
    if($this->input->post('error'))
    {
      $data = array
      (
        'user_id' => $this->input->post('user'),
        'ip' => $_SERVER['REMOTE_ADDR'],
        'error' => $this->input->post('error'),
        'stacktrace' => $this->input->post('stacktrace'),
        'time' => $this->input->post('time'),
        'severity' => $this->input->post('severity'),
        'version' => $this->input->post('version'),
        'system_information' => $this->input->post('system_information')
      );

      $this->db->insert('client_software_errors', $data);
      $ret = new response( array('success' => true) );
    }
    else
    {
      $ret = new response( array('success' => false) );
    }

    $this->load->view('api/response-json', array('data' => $ret->toJSON()));
  }

  function get_mini_profile($username = null, $iframe = false, $scalable_content = false, $earned = true)
  {
    if(empty($username))
      return;

    $this->load->model( 'htw_user', 'user', true );
    $this->load->helper('miniprofile');
    $this->user->readFromUsernameOrEmail($username);

    if(empty($this->user->user_name))
      return;

    // Sanitize inputs
    $iframe = ($iframe === 'true') ? true : false ;
    $scalable_content = ($scalable_content === 'true') ? true : false ;
    $earned = ($earned === 'true') ? true : false ;

    if ($iframe == 'true')
    {
      // Expect to be inside an <iframe>, os output a complete HTML5 page, including required CSS, instead of just a fragment
      // todo: carbiner or otherwise minify & join these together
      $data = '';

      $data .= '<html>';
      $data .= '<head>';
      $data .= '<link rel="stylesheet" type="text/css" href="'.site_url('/application/css/HTW/').'screen.css" media="all" />';
      $data .= '<link rel="stylesheet" type="text/css" href="'.site_url('/application/css/HTW/').'custom.css" media="all" />';
      $data .= '<link rel="stylesheet" type="text/css" href="'.site_url('/application/css/HTW/').'buttons.css" media="all" />';
      $data .= '<link rel="stylesheet" type="text/css" href="'.site_url('/application/css/HTW/').'frames.css" media="all" />';
      $data .= '<link rel="stylesheet" type="text/css" href="'.site_url('/application/css/HTW/').'mini-profiles.css" media="all" />';
      $data .= '<link rel="canonical" href="'.site_url('profile').$username.'/" />';
      $data .= '</head>';
      $data .= '<body style="margin: 6px 6px 0 0;">';
      $data .= getMiniProfile($this->user, $scalable_content, $earned, '_parent');
      $data .= '</body>';
      $data .= '</html>';
    }
    else
    {
      // Expect to be inside a page on the HTW site, so just output a fragment. All required CSS must be loaded by the page doing the calling.
      $data = getMiniProfile($this->user, $scalable_content, $earned);
    }

    $this->load->view('buffer-output', array('data' => $data));
  }

  function get_project_posting($job_id)
  {
    if(empty($job_id))
      return;
    $this->load->model( 'job', 'job', true );
    $this->load->helper('project_posting');
    $this->job->read($job_id);
    if(empty($this->job->title))
      return;

    $data = getPosting($this->job->systemproject());
    $this->load->view('buffer-output', array('data' => $data));
  }

  /**
   * Called by Openfire to complete file upload
   * Insertion into the db and upload is handled by uploadFromServer
   *
   * @pre Openfire has saved the file to the application/tmp folder
   *
   * @see File model's uploadFromServer function
   *
   * @param $hashed_name The random md5 hash which the file has been named with the original extension
   * @param $url_original_filename The base64 encoded filename with extension
   * @param $comment_id The id of the comment to which this file belongs
   */
  function insertFileIntoDB($hashed_name, $url_original_filename, $comment_id, $verification)
  {
    $this->load->helper('script_auth');
    script_auth();

    $this->load->model('file');

    $original_filename = urldecode($url_original_filename);

    $file_data['file_name'] = $hashed_name;
    $file_data['orig_name'] = $original_filename;
    $file_data['full_path'] = './application/tmp/'.$file_data['file_name'];
    $file_data['file_path'] = './application/tmp/';
    $file_data['raw_name'] = $original_filename;

    $ret = $this->file->uploadFromServer($file_data, $comment_id, 'comment_files');

    $data = $ret['file']['link'];
    $this->load->view('buffer-output', array('data' => $data));
  }


  /**
   * Called by Openfire to get a list of files for a given comment
   * Used to support file upload AJAX fallback
   * Echos the filename on one line and the file link on the next
   *
   * We don't use xml since the overhead of generating and parsing isn't worth it
   *
   * @param $comment_id The id of the comment from which to get files
   */
  function getCommentFiles($comment_id, $verification = null)
  {
    $this->load->helper('script_auth');
    script_auth();

    $this->load->model(array('comment', 'file'));
    $this->comment->read($comment_id);

    if($this->comment->exists())
    {
      $data = '';

      $files = $this->comment->files();
      foreach($files as $key => $f)
      {
        $file = $this->file->load($f);

        $data .= $file->name."\r\n";
        $data .= $file->link()."\r\n";
      }

      $this->load->view('buffer-output', array('data' => $data));
    }

  }

}
