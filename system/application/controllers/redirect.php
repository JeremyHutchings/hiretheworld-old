<?

class Redirect extends Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('hiretheworld');
		$this->load->helper( array('form','date') );
	}

  function toPage($name,$campaign_code = NULL)
  {
    if( $name == 'bassano' )
      redirect(HTW.'viral-contests/'.$name.'/'.$campaign_code);
  }
}
?>
