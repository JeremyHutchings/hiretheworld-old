<?

require_once 'csimport.php';

class CloudSponge extends CSImport
{
    const DOMAIN_KEY = "YLACBA5HJU24RHEE48T6";
    const DOMAIN_PASSWORD = "EMf8cv9E6cjq8EJI";
    var $import_id;


  /**
   * Constructor
   *
   * @access  public
   *
   */
  public function __construct()
  {
    $import_id = false;
  }

  public function login($service, $username, $password)
  {
    $result = array('url'=>'', 'message'=>'An Error has Occurred';)
    $output = $this->begin_import($_GET['service'], $username, $password, NULL);
    if (isset($output['import_id']))
    {
      $import_id = $output['import_id'];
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

  public function importContacts() {
    if(!$import_id)
      return false;

    $import = $import_id;
    $import_id = false;

    $processing = true;
    while($processing)
    {
      sleep(2);
      if(isset($import))
        $status = $this->get_events($import);

      if($status['state']=='ERROR')
      {
        return false;
      }

      if($status['state']=='COMPLETED')
      {
        $processing = false;
      }
    }

    return $this->get_contacts($import);
  }

}


?>