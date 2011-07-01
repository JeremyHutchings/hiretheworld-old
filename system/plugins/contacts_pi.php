<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
  // include class file
  
  	function setup()
	{
		require_once('contacts/contacts_importer.class.php');
	  
	  // creating new Contacts Importer object
	  $import = new ContactsImporter;
	
	  // set temp directory (necessary for storage Windows Live config)
	  $import->TempDir = '/tmp/';
	  
	  // set URL to which script will return after authorization (GMail and Windows Live)
	  $import->returnURL = 'http://designtourney.com/share/email';
	
	  // Windows Live requires policy file, it could be anything
	  $import->WLLPolicy = 'http://'.$_SERVER['SERVER_NAME'].'policy.php';
	  // set API key for created application on Windows Live
	  $import->WLLAPIid = '0000000040023C78';
	  // set your secret phrase for Windows Live application
	  $import->WLLSecret = '6AgBNydAKj7ViQ8BlOZiYdP2fe1YPpR8';
	
	  // set API key for Yahoo application
	  $import->YahooAPIid = '04BTbMHIkY6PP6QJD9AHUzT6Knx4wcksZHwKBWzEOvoh';
	  // set secret phrase for Yahoo application
	  $import->YahooSecret = '521416e88220d3a7d462202cba46657e';
	  return $import;
	}
	function getContacts()
	{
		$import = setup();
	  // fetches contacts from authorized mail service
	  return $import->getContacts();
	  
	}
	
	function gmailLink()
	{
		$import = setup();
		return $import->getGmailLink();
	}
	
	function yahooLink()
	{
		$import = setup();
		return $import->getYahooLink();
	}
	
	function msnLink()
	{
		$import = setup();
		return $import->getWLLLink();
	}
	
?>