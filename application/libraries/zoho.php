<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class zoho
{
	var $auth = 'b1ef7361ba0c39f483af210850a74c3a';

	function insert_record($xml)
	{
	  //Initialize connection  
	  $ch = curl_init('https://crm.zoho.com/crm/private/xml/Leads/insertRecords');  
	  curl_setopt($ch, CURLOPT_VERBOSE, 1);//standard i/o streams  
	  curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);// Turn off the server and peer verification  
	  curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);  
	  curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);//Set to return data to string ($response)  
	  curl_setopt($ch, CURLOPT_POST, 1);//Regular post  
	  //Set post fields  
	  $query = "newFormat=1&duplicateCheck=1&authtoken={$this->auth}&scope=crmapi&xmlData={$xml}";  
	  curl_setopt($ch, CURLOPT_POSTFIELDS, $query);// Set the request as a POST FIELD for curl.  
	  //Execute cUrl session  
	  $response = curl_exec($ch);  
	  curl_close($ch);
	  echo $response;
	}

	function convertLead($lead_id, $xml)
	{

	}
}

?>