<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * This class is created for the purpose of displaying some text above all 
 * the other test cases. It contains a dummy test case which does nothing.
 */
echo '<p style="color: red;">These test cases are currently meant only for checking how emails look (i.e. they do nothing for saving notifications in the database, even though the reuseID conditional in event() should get tested). They override the default sendEmail() function in the HTW_email_helper in order to display the email on screen.</p>';
echo '<p style="color: red;">All test functions pass automatically (no asserts yet) -- please check actual email output manually. (Sorry.)</p>';

/**
 * DummyTest is created so that it can contain a dummy runnable test to 
 * assuage the simpletest engine.
 * 
 * @uses UnitTestCase
 * @license PHP Version 3.0 {@link http://www.php.net/license/3_0.txt}
 */
class DummyTest extends UnitTestCase
{
  function testdummy() {}
}

?>
