<?php

class Api extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    $this->load->model( 'htw_user', 'user', true );
  }

  function session_data()
  {
    if( $this->auth_user->loggedIn() )
    {
      echo "UniqueID={$this->auth_user->id}
      Name={$this->auth_user->user_name}
      Email={$this->auth_user->email_address}";
    }
  }

  function avatar($username)
  {
    $this->user->readFromUsername($username);
    echo $this->user->avatar();
  }

  function upload($file, $bucket='forum-files')
  {
    $this->load->library('s3');
    $this->load->helper('file');
    $contents = file_get_contents(HTW.'forum/uploads/'.$file);
    $this->s3->putObject($file, $contents, $bucket, 'authenticated-read', get_mime_by_extension(HTW.'forum/'.$file), NULL, true);
    $link = $this->get_link($bucket, $file);
    echo $link;
  }

  function get_link($folder, $file)
  {
    $this->load->helper('s3_auth');
    echo get_link($this->config->item('container_bucket'), $folder.'/'.$file);
  }

  public function generateTestTicket($testId)
  {
    $this->load->library('encrypt');

    $this->encrypt->set_cipher(MCRYPT_BLOWFISH);
    $key = '3434333334343333';
    $parentId = '919851';

    $test = 'XoYV8ljHIcnN0fz0YbuciD1yUEzz0555DkrAspZ63Ryky/lW+ZNufDPLf6smMiC1cUtp1+Cr2yLLORNa5SKoNp3OySKLlNJH';

//echo "<pre>";
//echo "$test\n";
//$test = expert_rating_decode_decrypt($test);
//echo "$test\n";
//$test = expert_rating_encode_encrypt($test);
//echo "$test\n";
//exit();

    $returnURL = 'localhost';
    $message = $parentId.','.$this->auth_user->id.','.$testId.','.urlencode($returnURL).','.strtotime('now');

    $data = array(
      'parentId' => $parentId,
      'ticket' => 'a'.urlencode(base64_encode($this->encrypt->encode($message, $key)))
    );
    $data['ticket'] = 'a' . expert_rating_encode_encrypt($message, $key);
    $data['ticket'] = expert_rating_encode(0, $testId, $returnURL);
    print_r(expert_rating_decode($data['ticket']));

    $this->load->view('expert/test-list',$data);
    return;





    $data['ticket'] = 'aXoYV8ljHIcnN0fz0YbuciD1yUEzz0555DkrAspZ63Ryky/lW+ZNufDPLf6smMiC1cUtp1+Cr2yLLORNa5SKoNp3OySKLlNJH';

    echo "$test\n";
//    $test = urldecode($test);
//    echo "$test\n";
    $test = base64_decode($test);
    echo "$test\n";

$mode = 'ecb';
$data = $test;
$key = hex2bin($key);
    $init_size = mcrypt_get_iv_size(MCRYPT_BLOWFISH, $mode);
//    $init_vect = substr($data, 0, $init_size);
//    $data = substr($data, $init_size);
//    $test = rtrim(mcrypt_decrypt(MCRYPT_BLOWFISH, $key, $data, $mode, $init_vect), "\0");
    $test = rtrim(mcrypt_decrypt(MCRYPT_BLOWFISH, $key, $data, $mode), "\0");
    echo "$test\n";
    echo "!!$key!!\n";

exit();


    $this->load->view('expert/test-list',$data);
  }

}

////////////////////////////////////////////////////////////
// functions to support expert rating
// - should be put in a helper?
////////////////////////////////////////////////////////////

/**
 * expert_rating_encode
 *
 * Encodes data into a format that can be passed to expert rating.
 *
 * - $user_id and $test_id are likely numeric, but will be treated as
 *   strings
 * - $return_url is optional according to expert rating's spec
 * - $partner_id will be set to the predefined partner id if null
 * - $key is passed directly to expert_rating_encode_encrypt
 * - $time will be set to time() if null; $time should be a unix time
 *
 * TODO: the predefined $partner_id should be read from the config
 *       object
 *
 * @param string $user_id
 * @param string $test_id
 * @param string $return_url
 * @param string $partner_id
 * @param string $key
 * @param string $time
 * @return string
 */
function expert_rating_encode($user_id, $test_id, $return_url = null, $partner_id = null, $key = null, $time = null)
{
  $partner_id = (is_null($partner_id)) ? '919851' : $partner_id;
  $return_url = (is_null($return_url)) ? '' : rawurlencode($return_url);
  $time = (is_null($time)) ? time() : $time;

  // format time as e.g. 2006-04-19T14:05:11Z
  $time_str = gmdate('Y-m-d', $time) . 'T' . gmdate('H:i:s', $time) . 'Z';

  $msg = "$partner_id,$user_id,$test_id,$return_url,$time_str";

  // add 'a' in front of the encoded string according to expert rating's
  // spec
  return 'a' . expert_rating_encode_encrypt($msg, $key);
}

/**
 * expert_rating_decode
 *
 * Inverse of expert_rating_decode.  $msg is the return value from
 * expert_rating_encode.  $key is passed directly to
 * expert_rating_decode_decrypt.  Data will be be returned as a standard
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
 * TODO: the predefined $key should be read from the config object.
 *
 * @param string $data
 * @param string $key
 * @return string
 */
function expert_rating_encode_encrypt($data, $key = null)
{
  $key = (is_null($key)) ? '3434333334343333' : $key;
  $key = hex2bin($key);

  // encrypt using BLOWFISH in ECB mode
  $cipher = MCRYPT_BLOWFISH;
  $mode = MCRYPT_MODE_ECB;

  $init_size = mcrypt_get_iv_size($cipher, $mode);
  $data = mcrypt_encrypt($cipher, $key, $data, $mode);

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
 * $key is a hexadecimal string given by expert rating, encoded as HIGH
 * NIBBLE FIRST.  If $key is not provided, fall back to the predefined
 * key.
 *
 * TODO: the predefined $key should be read from the config object.
 *
 * @param string $data
 * @param string $key
 * @return string
 */
function expert_rating_decode_decrypt($data, $key = null)
{
  $key = (is_null($key)) ? '3434333334343333' : $key;
  $key = hex2bin($key);

  // base64_decode from transport
  $data = base64_decode($data);

  // decrypt using BLOWFISH in ECB mode
  $cipher = MCRYPT_BLOWFISH;
  $mode = MCRYPT_MODE_ECB;

  $init_size = mcrypt_get_iv_size($cipher, $mode);
  return rtrim(mcrypt_decrypt($cipher, $key, $data, $mode), "\0");
}

/**
 * hex2bin
 *
 * Convert a hex-string to binary-string (inverse of bin2hex).  This
 * function is wrapped in a if ! function_exists because future
 * versions of PHP might implement it.
 *
 * (see http://www.php.net/manual/en/function.hex2bin.php)
 *
 * note: HIGH NIBBLE FIRST!
 *
 * undefined return value on invalid $data
 */
if ( ! function_exists('hex2bin') )
{
  function hex2bin($data)
  {
    return pack("H*", $data);
  }
} // if ( ! function_exists('hex2bin') )
