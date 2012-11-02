<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class zoho
{
  var $auth;

  /**
   * Constructor
   *
   * @access  public
   *
   */
  public function __construct()
  {
    if ( ENVIRONMENT == 'production' )
    {
      //evans account
      $this->auth = '5a70b99f622f9b058f2acc9b1db0225f';
    }
    else
    {
      //for testing: account: testasaurus0192@gmail.com pass: qw12er34
      $this->auth = '24425f30b089af2e3e21e8ca19127b7f';
    }
  }

  /***************
  * Insert Functions
  ****************/

  function insert_lead($options)
  {
    $ci = &get_instance();
    $ci->load->library('simplexml');

    $xml ='<?xml version="1.0" encoding="UTF-8" ?><Leads><row no="1">';
    $xml .= $this->makeXML($options);
    $xml .='</row></Leads>';

    $response = $this->sendRequest('https://crm.zoho.com/crm/private/xml/Leads/insertRecords', "newFormat=1&duplicateCheck=1&authtoken={$this->auth}&scope=crmapi&xmlData={$xml}");
    $response = $ci->simplexml->xml_parse($response);

    if(!empty($response['result']) && ((strpos($response['result']['message'], 'successfully') !== false) || (strpos($response['result']['message'], 'exists') !== false)))
    {
      $zoho_id = intval($response['result']['recorddetail']['FL'][0]['@content']);
      return (!empty($zoho_id) ? $zoho_id : false);
    }
    return false;
  }

  function insert_contact($options)
  {
    $ci = &get_instance();
    $ci->load->library('simplexml');

    $xml ='<?xml version="1.0" encoding="UTF-8" ?><Contacts><row no="1">';
    $xml .= $this->makeXML($options);
    $xml .='</row></Contacts>';

    $response = $this->sendRequest('https://crm.zoho.com/crm/private/xml/Contacts/insertRecords', "newFormat=1&duplicateCheck=1&authtoken={$this->auth}&scope=crmapi&xmlData={$xml}");
    $response = $ci->simplexml->xml_parse($response);

    if(!empty($response['result']) && ((strpos($response['result']['message'], 'successfully') !== false) || (strpos($response['result']['message'], 'exists') !== false)))
    {
      $zoho_id = intval($response['result']['recorddetail']['FL'][0]['@content']);
      return (!empty($zoho_id) ? $zoho_id : false);
    }
    return false;
  }

  function insert_account($options)
  {
    $ci = &get_instance();
    $ci->load->library('simplexml');

    $xml ='<?xml version="1.0" encoding="UTF-8" ?><Account><row no="1">';
    $xml .= $this->makeXML($options);
    $xml .='</row></Account>';

    $response = $this->sendRequest('https://crm.zoho.com/crm/private/xml/Account/insertRecords', "newFormat=1&duplicateCheck=1&authtoken={$this->auth}&scope=crmapi&xmlData={$xml}");
    $response = $ci->simplexml->xml_parse($response);

    if(!empty($response['result']) && strpos($response['result']['message'], 'successfully') !== false)
    {
      $zoho_id = intval($response['result']['recorddetail']['FL'][0]['@content']);
      return (!empty($zoho_id) ? $zoho_id : false);
    }
    return false;
  }

  function insert_potential($options)
  {
    $ci = &get_instance();
    $ci->load->library('simplexml');

    $xml ='<?xml version="1.0" encoding="UTF-8" ?><Potentials><row no="1">';
    $xml .= $this->makeXML($options);
    $xml .='</row></Potentials>';

    $response = $this->sendRequest('https://crm.zoho.com/crm/private/xml/Potentials/insertRecords', "newFormat=1&duplicateCheck=1&authtoken={$this->auth}&scope=crmapi&xmlData={$xml}");
    $response = $ci->simplexml->xml_parse($response);

    if(!empty($response['result']) && strpos($response['result']['message'], 'successfully') !== false)
    {
      $zoho_id = intval($response['result']['recorddetail']['FL'][0]['@content']);
      return (!empty($zoho_id) ? $zoho_id : false);
    }
    return false;
  }

  function insert_note($id, $title, $note)
  {
    $ci = &get_instance();
    $ci->load->library('simplexml');

    $xml ='<?xml version="1.0" encoding="UTF-8" ?><Notes><row no="1">';
    $xml .= '<FL val="entityId"><![CDATA['.$id.']]></FL>';
    $xml .= '<FL val="Note Title"><![CDATA['.$title.']]></FL>';
    $xml .= '<FL val="Note Content"><![CDATA['.$note.']]></FL>';
    $xml .='</row></Notes>';

    $response = $this->sendRequest('https://crm.zoho.com/crm/private/xml/Notes/insertRecords', "newFormat=1&authtoken={$this->auth}&scope=crmapi&xmlData={$xml}");
    $response = $ci->simplexml->xml_parse($response);

    return (!empty($response['result']) && strpos($response['result']['message'], 'successfully') !== false);
  }

  /***************
  * Update Functions
  ****************/

  function update_lead($lead_id, $options)
  {
    $ci = &get_instance();
    $ci->load->library('simplexml');

    $xml ='<?xml version="1.0" encoding="UTF-8" ?><Leads><row no="1">';
    $xml .= $this->makeXML($options);
    $xml .='</row></Leads>';

    $response = $this->sendRequest('https://crm.zoho.com/crm/private/xml/Leads/updateRecords', "newFormat=1&authtoken={$this->auth}&scope=crmapi&id={$lead_id}&xmlData={$xml}");
    $response = $ci->simplexml->xml_parse($response);

    return (!empty($response['result']) && strpos($response['result']['message'], 'successfully') !== false);
  }

  function update_account($account_id, $options)
  {
    $ci = &get_instance();
    $ci->load->library('simplexml');

    $xml ='<?xml version="1.0" encoding="UTF-8" ?><Accounts><row no="1">';
    $xml .= $this->makeXML($options);
    $xml .='</row></Accounts>';

    $response = $this->sendRequest('https://crm.zoho.com/crm/private/xml/Accounts/updateRecords', "newFormat=1&authtoken={$this->auth}&scope=crmapi&id={$account_id}&xmlData={$xml}");
    $response = $ci->simplexml->xml_parse($response);

    return (!empty($response['result']) && strpos($response['result']['message'], 'successfully') !== false);
  }

  function update_contact($contact_id, $options)
  {
    $ci = &get_instance();
    $ci->load->library('simplexml');

    $xml ='<?xml version="1.0" encoding="UTF-8" ?><Contacts><row no="1">';
    $xml .= $this->makeXML($options);
    $xml .='</row></Contacts>';

    $response = $this->sendRequest('https://crm.zoho.com/crm/private/xml/Contacts/updateRecords', "newFormat=1&authtoken={$this->auth}&scope=crmapi&id={$contact_id}&xmlData={$xml}");
    $response = $ci->simplexml->xml_parse($response);

    return (!empty($response['result']) && strpos($response['result']['message'], 'successfully') !== false);
  }

  function update_potential($potential_id, $options)
  {
    $ci = &get_instance();
    $ci->load->library('simplexml');

    $xml ='<?xml version="1.0" encoding="UTF-8" ?><Potentials><row no="1">';
    $xml .= $this->makeXML($options);
    $xml .='</row></Potentials>';

    $response = $this->sendRequest('https://crm.zoho.com/crm/private/xml/Potentials/updateRecords', "newFormat=1&authtoken={$this->auth}&scope=crmapi&id={$potential_id}&xmlData={$xml}");
    $response = $ci->simplexml->xml_parse($response);

    return (!empty($response['result']) && strpos($response['result']['message'], 'successfully') !== false);
  }

  function convert_lead($lead_id)
  {
    $ci = &get_instance();
    $ci->load->library('simplexml');

    $xml ='<?xml version="1.0" encoding="UTF-8" ?><Potentials><row no="1"><option val="createPotential">false</option><option val="notifyLeadOwner">true</option></row></Potentials>';

    $response = $this->sendRequest('https://crm.zoho.com/crm/private/xml/Leads/convertLead', "newFormat=1&authtoken={$this->auth}&scope=crmapi&leadId={$lead_id}&xmlData={$xml}");
    $response = $ci->simplexml->xml_parse($response);

    if(!empty($response['Contact']))
    {
      $zoho_ids["contact"] = $response['Contact']['@content'];
      $zoho_ids["account"] = $response['Account']['@content'];
      return $zoho_ids;
    }

    return false;
  }

  /***************
  * Helper Functions
  ****************/

  //for zoho only, may fail on unescaped special characters like & zoho does not like &, must encode as %26
  function makeXML($options)
  {
    $xml = '';
    foreach ($options as $field => $value) {
      $xml .= '<FL val="'.$field.'"><![CDATA['.urlencode($value).']]></FL>';
    }
    return $xml;

  }

  function sendRequest($url, $options)
  {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $options);
    $response = curl_exec($ch);
    curl_close($ch);

    return $response;
  }

}
