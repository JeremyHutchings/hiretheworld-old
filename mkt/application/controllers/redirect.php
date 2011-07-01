<?

class Redirect extends Controller {

	function Home()
	{
		parent::Controller();	
		$this->load->helper( array('form','date') );
	}

  function toPage($name,$campaign_code = NULL)
  {
    if( $name == 'bassano' )
      redirect(HTW.'viral-contests/'.$name.'/'.$campaign_code);
  }
}
?>
