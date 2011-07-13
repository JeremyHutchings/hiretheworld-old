<?
class Tests extends CI_Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('hiretheworld');
    $this->load->library('simpletester');
  }

  public function run($suite)
  {
    var_dump($suite);
    exit;
  }

}
?>
