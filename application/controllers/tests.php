<?
/**
 * Tests 
 * 
 * @uses CI
 * @uses _Controller
 * @author Lois Chan-Pedley <lois@hiretheworld.com>
 * @license PHP Version 3.0 {@link http://www.php.net/license/3_0.txt}
 */
class Tests extends CI_Controller {

	function __construct()
	{
		parent::__construct();	
    $this->config->setSite('hiretheworld');

    // force 404 if on production!
    if( ENVIRONMENT == 'production' )
      show_404();
  }

  /**
   * Sets up the simpletester library to only run tests in the $suite directory.
   *
   * Automatically finds all php files under the $suite directory and runs them
   * with the simpletester library.
   * 
   * @param mixed $suite 
   * @access public
   * @return void
   */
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
