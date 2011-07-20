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
 * $config['expert_rating']['key']        = 'hex string from expert rating';
 * $config['expert_rating']['api_url']    = 'your company's API url from expert rating';
 *
 * @package application
 * @subpackage libraries
 */
	class expert_rating
  {
  public function generateTestTicket($testId)
  {
    $this->load->helper('expert_rating');

    $returnURL = site_url('api/response');

    // partner id isn't needed here anymore (except for debug view)
    $data = $this->config->item('expert_rating');
    $partner_id = $data['partner_id'];

    $data = array(
      'partnerId' => $partner_id,
      'ticket' => expert_rating_encode($this->auth_user->id, $testId, $returnURL)
    );

    $this->load->view('expert/test-list',$data);
  }
    
    /**
     * generateTestTicket
     *
     * Generates Encodes data into a format that can be passed to expert rating.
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
    function generateTestTicket($user_id, $test_id, $return_url = null, $partner_id = null, $key = null, $time = null)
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
    
      // add 'a' in front of the encoded string according to expert rating's
      // spec
      return 'a' . expert_rating_encode_encrypt($msg, $key);
    } // generateTestTicket()
    
    /**
     * expert_rating_decode
     *
     * Inverse of expert_rating_decode.  $msg is the return value from
     * expert_rating_encode.  $key is passed directly to
     * expert_rating_get_key.  Data will be be returned as a standard
     * object with the following fields:
     *
     * - user_id, test_id, return_url, partner_id, $time
     *
     * $time is a unix time
     *
     * @param string $msg
     * @param string $key
     * @return object
     */
    function expert_rating_decode($msg, $key = null)
    {
      // remove the 'a' in front of the encoded string that was added
      // according to expert rating's spec
      $msg = substr($msg, 1);
      $data = expert_rating_decode_decrypt($msg, $key);
    
      $arr = explode(',', $data);
    
      $ret['partner_id'] = $arr[0];
      $ret['user_id'] = $arr[1];
      $ret['test_id'] = $arr[2];
      $ret['return_url'] = $arr[3];
      $ret['time'] = $arr[4];
    
      $ret['return_url'] = rawurldecode($ret['return_url']);
      $ret['time'] = strtotime($ret['time']);
    
      return (object)$ret;
    }
    
    /**
     * expert_rating_encode_encrypt
     *
     * This function is intended to be called only by expert_rating_encode.
     *
     * Encode expert rating tickets.  This function encodes $data for use
     * with expert rating.  $data will be encoded according to expert
     * rating's observed behaviour - NOT according to expert rating's
     * documentation (which is wrong).
     *
     * This function ONLY encodes a formatted $data string (comma separated
     * data), but does not generate it.  $data must be a string recognized
     * by expert rating.
     *
     * $key is a hexadecimal string given by expert rating, encoded as HIGH
     * NIBBLE FIRST.  If $key is not provided, fall back to the predefined
     * key.
     *
     * @param string $data
     * @param string $key
     * @return string
     */
    function expert_rating_encode_encrypt($data, $key = null)
    {
      $key = expert_rating_get_key($key);
    
      // encrypt using BLOWFISH in ECB mode
      $cipher = MCRYPT_BLOWFISH;
      $mode = MCRYPT_MODE_ECB;
    
      $init_size = mcrypt_get_iv_size($cipher, $mode);
      $null_iv = str_repeat("\0", $init_size); // stops null iv warning
      $data = mcrypt_encrypt($cipher, $key, $data, $mode, $null_iv);
    
      // base64_encode for transport
      return base64_encode($data);
    }
    
    /**
     * expert_rating_decode_decrypt
     *
     * This function is intended to be called only by expert_rating_decode.
     *
     * Decode expert rating tickets.  This function decodes a $data string
     * that was encoded by expert_rating_encode_encrypt.  $data will be
     * decoded according to expert rating's observed behaviour - NOT
     * according to expert rating's documentation (which is wrong).
     *
     * @param string $data
     * @param string $key
     * @return string
     */
    function expert_rating_decode_decrypt($data, $key = null)
    {
      $key = expert_rating_get_key($key);
    
      // base64_decode from transport
      $data = base64_decode($data);
    
      // decrypt using BLOWFISH in ECB mode
      $cipher = MCRYPT_BLOWFISH;
      $mode = MCRYPT_MODE_ECB;
    
      $init_size = mcrypt_get_iv_size($cipher, $mode);
      $null_iv = str_repeat("\0", $init_size); // stops null iv warning
      return rtrim(mcrypt_decrypt($cipher, $key, $data, $mode, $null_iv), "\0");
    }
    
    /**
     * expert_rating_get_key
     *
     * Gets the key used for expert rating encryption
     *
     * $key is a hexadecimal string given by expert rating, encoded as HIGH
     * NIBBLE FIRST.  If $key is not provided, fall back to the predefined
     * key.
     *
     * Returns a string containing binary data.
     *
     * @param string $key
     * @return string
     */
    function expert_rating_get_key($key = null)
    {
      if (is_null($key))
      {
        $CI =& get_instance();
        $data = $CI->config->item('expert_rating');
        $key = $data['key'];
      }
    
      return pack("H*", $key);
    }
	}
  
/* End of file expert_rating.php */
/* Location: ./application/libraries/expert_rating.php */
?>