<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Expert Rating library
 *
 * This class provides a convenient way to interact with Expert Rating API
 * 
 * Requires the following elements to be available in the $config array
 * in config.php:
 * 
 * $config['expert_rating']['partner_id'] = 'partner id from expert rating';
 * $config['expert_rating']['partner_password'] = 'partner id from expert rating';
 * $config['expert_rating']['key']        = 'hex string from expert rating';
 * $config['expert_rating']['api_url']    = 'your company's API url from expert rating';
 * 
 * IMPORTANT: Some of the class methods work according to expert rating's observed
 * behaviour - NOT according to expert rating's documentation (which is wrong).
 *
 * @package application
 * @subpackage libraries
 */
	class expert_rating
  {
    public function requestTestList($apiUrl = null, $partnerId = null, $partnerPassword = null)
    {
			$CI =& get_instance();
			$data = $CI->config->item('expert_rating');
 
      if ( is_null($apiUrl) ) $apiUrl = $data['api_url'];
      if ( is_null($partnerId) ) $partnerId = $data['partner_id'];
      if ( is_null($partnerPassword) ) $partnerPassword = $data['partner_password'];
      
      $request = '
        <?xml version="1.0" encoding="UTF-8"?>
        <request>
          <authentication partnerid="'.$partnerId.'" password="'.$partnerPassword.'" />
          <method name="GetTestList" />
        </request>';
      
      $ch = curl_init($apiUrl);
      
      curl_setopt($ch, CURLOPT_HEADER, 0);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
      curl_setopt($ch, CURLOPT_POST, 1);
      curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
      $reply=curl_exec($ch);
      curl_close($ch);
      
      $reply = $this->xmlToArray($reply);
      $reply = $reply['response']['result']['records'];
      $list = array();
      foreach ($reply as $cur) $list[] = $cur['__attr'];
      
      return $list;
    }
    
    /**
     * createTestTicket
     *
     * Generates an Expert Rating encoded test ticket that can be posted to the
     * Expert Rating landing page.
     * 
     * - $user_id and $test_id are likely numeric, but will be treated as strings
     *
     * @param {string} $user_id : a unique id of the user as it is defined in your system
     * @param {string} $test_id : a unique id of the Expert Rating test as it defined in their database
     * @param {string} $return_url : optional according to expert rating's spec
     * @param {string} $partner_id : Expert Rating partner id. Optional: if not specified, a related config item will be used 
     * @param {string} $key : Expert Rating encryption key. Optional: if not specified, a related config item will be used 
     * @param {string} $time : should be a unix time; will be set to time() if null
     * 
     * @return {string}
     */
    public function createTestTicket($user_id, $test_id, $return_url = null, $partner_id = null, $key = null, $time = null)
    {
      if (is_null($partner_id))
      {
        $CI =& get_instance();
        $data = $CI->config->item('expert_rating');
        $partner_id = $data['partner_id'];
      }
    
      $return_url = (is_null($return_url)) ? '' : rawurlencode($return_url);
      $time = (is_null($time)) ? time() : $time;
    
      // format time as e.g. 2006-04-19T14:05:11Z
      $time_str = gmdate('Y-m-d', $time) . 'T' . gmdate('H:i:s', $time) . 'Z';
    
      $msg = "$partner_id,$user_id,$test_id,$return_url,$time_str";
    
      // add 'a' in front of the encoded string according to expert rating's spec
      return 'a' . $this->encryptData($msg, $key);
    } // createTestTicket
    
    /**
     * decodeTestTicket
     *
     * Inverse of createTestTicket.  $msg is the return value from
     * expert_rating_encode.  $key is passed directly to
     * getKey.  Data will be be returned as a standard
     * object with the following fields:
     *
     * @param {string} $msg : ticket body
     * @param {string} $key : Expert Rating encryption key. Optional: if not specified, a related config item will be used 
     * 
     * @return {object}
     */
    public function decodeTestTicket($msg, $key = null)
    {
      // remove the 'a' in front of the encoded string that was added
      // according to expert rating's spec
      $msg = substr($msg, 1);
      $data = $this->decryptData($msg, $key);
    
      $arr = explode(',', $data);
    
      $ret = array(
        'partner_id' => $arr[0],
        'user_id'    => $arr[1],
        'test_id'    => $arr[2],
        'return_url' => $arr[3],
        'time'       => $arr[4],
        'return_url' => rawurldecode($ret['return_url']),
        'time'       => strtotime($ret['time'])
      );
      
      return (object)$ret;
    } //decodeTestTicket
    
    /**********************************************************************
     * Protected methods. Following methods could be static, however, 
     * CI will instaitiate the library anyway.
     **********************************************************************/
    /**
     * xmlToArray
     *
     * Parses Expert Rating's API XML response into an array.
     * Node attributes go under the key '__attr'.
     * Node valuse goes under the key '__value'.
     * Children go in subarrays named by their tags, if the node has
     * children with similar tagnames, they will be grouped into the
     * numeric array.
     *
     * @param $xml {object|string} : an XML object or content to be parsed
     *
     * @return {array}
     */
    protected function xmlToArray($xml)
    {
      // This fnuction is being called recursively, so the $xml argument could
      // be already an object. In case of the first call - create an object
      if (is_object($xml)) $node = $xml;
      else
      {
        $node = new DOMDocument();
        $node->preserveWhiteSpace = false;
        $node->loadXML($xml);
      }

      $array = array();
      
      // Put current node's attributes into the specific array
      if ($node->hasAttributes())
      {
        foreach ($node->attributes as $attribute)
          $array['__attr'][$attribute->name] = $attribute->value;
      }
      
      // Parse child nodes
      if ($node->hasChildNodes())
      {
        foreach ($node->childNodes as $child)
        {
          if ($node->firstChild->nodeName == $node->lastChild->nodeName && $node->childNodes->length > 1)
            $array[] = $this->xmlToArray($child);
          else
            $array[$child->nodeName] = $this->xmlToArray($child);
        }
      }
      else
        $array['__value'] = $node->nodeValue;
  
      return $array;
    } // xmlToArray
  
    /**
     * getKey
     *
     * Gets the key used for expert rating encryption.
     * Returns a string containing binary data.
     * 
     * @param {string} $key : a hexadecimal string given by expert rating,
     * encoded as HIGH NIBBLE FIRST. If $key is not provided, fall back to
     * the predefined key.
     * 
     * @return {string}
     */
    protected function getKey($key = null)
    {
      if (is_null($key))
      {
        $CI =& get_instance();
        $data = $CI->config->item('expert_rating');
        $key = $data['key'];
      }
    
      return pack("H*", $key);
    } // getKey
	
    
    /**
     * encryptData
     *
     * Encode expert rating data.  This function encodes $data for use
     * with expert rating.  $data will be encoded according to expert
     * rating's observed behaviour - NOT according to expert rating's
     * documentation (which is wrong).
     *
     * This function ONLY encodes a formatted $data string (comma separated
     * data), but does not generate it.  $data must be a string recognized
     * by expert rating.
     *
     * @param {string} $data : a text string to be encrypted
     * @param {string} $key : a hexadecimal string given by expert rating,
     * encoded as HIGH NIBBLE FIRST. If $key is not provided, fall back to
     * the predefined key.
     * 
     * @return {string}
     */
    protected function encryptData($data, $key = null)
    {
      $key = $this->getKey($key);
    
      // encrypt using BLOWFISH in ECB mode
      $cipher = MCRYPT_BLOWFISH;
      $mode = MCRYPT_MODE_ECB;
    
      $init_size = mcrypt_get_iv_size($cipher, $mode);
      $null_iv = str_repeat("\0", $init_size); // stops null iv warning
      $data = mcrypt_encrypt($cipher, $key, $data, $mode, $null_iv);
    
      // base64_encode for transport
      return base64_encode($data);
    } //encryptData
    
    /**
     * decryptData
     *
     * Decode expert rating tickets.  This function decodes a $data string
     * that was encoded by encryptData().  $data will be decoded according
     * to expert rating's observed behaviour - NOT according to expert
     * rating's documentation (which is wrong).
     *
     * @param {string} $data : an encrypted string to be decrypted
     * @param {string} $key : a hexadecimal string given by expert rating,
     * encoded as HIGH NIBBLE FIRST. If $key is not provided, fall back to
     * the predefined key.
     * 
     * @return {string}
     */
    protected function decryptData($data, $key = null)
    {
      $key = $this->getKey($key);
    
      // base64_decode from transport
      $data = base64_decode($data);
    
      // decrypt using BLOWFISH in ECB mode
      $cipher = MCRYPT_BLOWFISH;
      $mode = MCRYPT_MODE_ECB;
    
      $init_size = mcrypt_get_iv_size($cipher, $mode);
      $null_iv = str_repeat("\0", $init_size); // stops null iv warning
      
      return rtrim(mcrypt_decrypt($cipher, $key, $data, $mode, $null_iv), "\0");
    } //decryptData
  }
/* End of file expert_rating.php */
/* Location: ./application/libraries/expert_rating.php */
?>