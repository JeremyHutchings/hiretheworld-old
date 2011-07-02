<?

class Redirect extends CI_Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('hiretheworld');
		$this->load->helper( array('form','date') );
	}

  function toPage($name,$campaign_code = NULL)
  {
    if( $name == 'bassano' )
      redirect('viral-contests/'.$name.'/'.$campaign_code);
  }
}
?>
