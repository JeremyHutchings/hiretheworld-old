<?

require_once 'cloudsponge/csimport.php';

class CloudSponge extends CSImport
{
    var $import_id;


  /**
   * Constructor
   *
   * @access  public
   *
   */
  public function __construct()
  {
    $this->import_id = false;
  }

  public function login($service, $username, $password)
  {
    $result = array('url'=>'', 'import' => null, 'message'=>'An Error has Occurred');
    $output = $this->begin_import($service, $username, $password, NULL);
    if (isset($output['import_id']))
    {
      $result['import'] = $output['import_id'];
      if (!is_null($output['consent_url'])) {
        $result['url'] = $output['consent_url'];
        $result['message'] = 'Please enter your info in the popup';
      } else if (!is_null($output['applet_tag'])) {
        $result['url'] = '';
        $result['message'] = $output['applet_tag'];
      }
    }
    return $result;
  }

  public function importContacts($import_id) {
    if(is_null($import_id))
    {
      echo 'no import_id<br/>';
      return false;
    }

    $processing = true;
    while($processing)
    {
      sleep(3);
      $status = $this->get_events($import_id);
      foreach ($status as $state)
      {

        if($state['status']=='ERROR')
        {
          echo 'ERROR!<br/>';
          return false;
        }

        if($state['event_type'] == "COMPLETE" && $state['status'] == "COMPLETED" && $state['value'] == 0)
        {
          $processing = false;
          break;
        }
      }
    }

    return $this->get_contacts($import_id);
  }

}


?>