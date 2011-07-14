<?
class Tests extends CI_Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('hiretheworld');

    if( ENVIRONMENT == 'production' )
      show_404();
  }

  public function run($suite)
  {
    $params['testDir'] = 'application/tests/'.$suite;
    $params['testTitle'] = $suite;
    $params['fileExtension'] = 'php';
    $params['reporter'] = 'HtmlReporter';
    $this->load->library('simpletester',$params);
  }

}
?>
