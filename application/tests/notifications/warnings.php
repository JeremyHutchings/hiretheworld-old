<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

echo '<p style="color: red;">This test case overrides the default sendEmail() function in the HTW_email_helper in order to display the email on screen.</p>';
echo '<p style="color: red;">All test functions pass automatically (no asserts yet) -- please check actual email output manually. (Sorry.)</p>';

/**
 * DummyTest is created so that it can contain a dummy runnable test to assuage the simpletest engine.
 * 
 * @uses UnitTestCase
 * @license PHP Version 3.0 {@link http://www.php.net/license/3_0.txt}
 */
class DummyTest extends UnitTestCase
{
  function testdummy() {}
}

?>
