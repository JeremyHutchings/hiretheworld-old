<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * MY_Validation Class
 *
 * Extends Validation library
 *
 * Adds one validation rule, "unique" and accepts a
 * parameter, the name of the table and column that
 * you are checking, specified in the forum table.column
 */
class HTW_Form_validation extends CI_Form_validation {

  function __construct( $rules = array() )
  {
    parent::__construct( $rules );
  }

  // --------------------------------------------------------------------
  // general purpose functions - check only
  // --------------------------------------------------------------------

  /**
   * less than
   *
   * @access  public
   * @param string
   * @param param
   * @return  bool
   */
  function less_than($str, $param)
  {
    return ($str < $param) ? TRUE : FALSE;
  }

  /**
   * greater than
   *
   * @access  public
   * @param string
   * @param param
   * @return  bool
   */
  function greater_than($str, $param)
  {
    return ($str > $param) ? TRUE : FALSE;
  }

  /**
   * range
   *
   * @access  public
   * @param string
   * @param param
   * @return  bool
   */
  function range($str, $param)
  {
    $ex = explode(',', $param);
    $low = $ex[0];
    $high = $ex[1];

    return ( ($str >= $low) && ($str <= $high) ) ? TRUE : FALSE;
  }

  /**
   * in - check to see if $str is in any of the comma separated values
   *      in $param - currently does not respect quoting
   *
   * @access  public
   * @param string
   * @param param
   * @return  bool
   */
  function in($str, $param)
  {
    $ex = explode(',', $param);

    foreach ($ex as $value)
    {
      if ($str == $value)
      {
        return TRUE;
      }
    }

    return FALSE;
  }

  // --------------------------------------------------------------------
  // general purpose functions - changes input
  // --------------------------------------------------------------------

  /**
   * clamp to range
   *
   * @access  public
   * @param string
   * @param param
   * @return  bool
   */
  function clamp_range(&$str, $param)
  {
    $ex = explode(',', $param);
    $low = $ex[0];
    $high = $ex[1];

    $str = ($str < $low) ? $low : $str;
    $str = ($str > $high) ? $high : $str;

    return TRUE;
  }

  /**
   * clamp to minimum value - &$str will be at least $param
   *
   * @access  public
   * @param string
   * @param param
   * @return  bool
   */
  function clamp_min(&$str, $param = 0)
  {
    $str = ($str < $param) ? $param : $str;

    return TRUE;
  }

  /**
   * clamp to maximum value - &$str will be at most $param
   *
   * @access  public
   * @param string
   * @param param
   * @return  bool
   */
  function clamp_max(&$str, $param = 0)
  {
    $str = ($str > $param) ? $param : $str;

    return TRUE;
  }

  /**
   * round with optional precision
   *
   * @access  public
   * @param string
   * @param param
   * @return  bool
   */
  function round(&$str, $param = 0)
  {
    $str = round($str, $param);

    return TRUE;
  }

  /**
   * set to null if str == 0
   *
   * @access  public
   * @param string
   * @param param
   * @return  bool
   */
  function zeroToNull(&$str)
  {
    if ($str == 0)
    {
      $str = null;
    }

    return TRUE;
  }

  function parseNumber(&$str)
  {
    $str = str_replace(',', '', $str);

    return TRUE;
  }

  function parseMoney(&$str)
  {
    $str = str_replace(',', '', $str);
    $str = str_replace('$', '', $str);

    return true;
  }

  // --------------------------------------------------------------------
  // application-specific functions
  // --------------------------------------------------------------------

  function valid_username($str)
  {
    $permitted_chars = 'a-z 0-9~.:_-';
    $ci = &get_instance();
    $ci->form_validation->set_message('valid_username', 'There are disallowed characters in the username.');
    if ( preg_match("|^[".str_replace(array('\\-', '\-'), '-', preg_quote($permitted_chars, '-'))."]+$|i", $str))
      return true;
    else
      return false;
  }

  function unique($str, $field)
  {
    $ci = &get_instance();

    list($table, $column) = explode(".", $field, 2);

    $ci->form_validation->set_message('unique', 'The %s already exists in our records. Please choose another one.');
    $query = "SELECT COUNT(*) as duplicate FROM $table WHERE $column = '$str'";

    if( $ci->auth_user->exists() )
      $query .=" AND id != ".$ci->auth_user->id;

    $query = $ci->db->query($query);
    $row = $query->row();
    return ($row->duplicate > 0) ? FALSE : TRUE;
  }

  function valid_date($str)
  {
    $ci = &get_instance();
    $date = explode("-", $str);
    $ci->form_validation->set_message('valid_date', 'The %s is not a valid date.');
    if (count($date) != 3)
      return false;
    foreach($date as $item)
    {
      if ( !is_int($item) and $item < 0 )
        return false;
    }
    list($year, $month, $day) = $date;
    return checkdate($month, $day, $year);
  }

  function valid_time($str)
  {
    $ci = &get_instance();
    $time = explode(":", $str);
    $ci->form_validation->set_message('valid_time', 'The %s is not a valid time.');
    if (count($time) != 3)
      return false;
    foreach($time as $item)
    {
      if ( !is_int($item) and $item < 0 )
        return false;
    }
    list($hour, $minute, $second) = $time;
    return ( ($hour < 24) and ($minute < 60) and ($second < 60) );
  }

  function valid_datetime($str)
  {
    $datetime = explode(" ", $str);
    if (count($datetime) != 2)
      return false;
    list($date, $time) = $datetime;
    return ($this->valid_date($date) and $this->valid_time($time));
  }

  function valid_datetime_not_required($str)
  {
    if ( isset($str) )
      return $this->valid_datetime($str);
    else
      return true;
  }

  function valid_length($str, $field)
  {
    $ci = &get_instance();
    if ( ! isset($_POST[$field]))
    {
      $ci->form_validation->set_message('valid_length', 'The %s Must be between 4 and 14 days.');
      return ($str >=4 and $str <= 14);
    }
    else
    {
      $ci->form_validation->set_message('valid_length', 'The %s Must be between 1 and 3 days for a Speed Tourney.');
      return ($str >=1 and $str <= 3);
    }

  }

  function valid_money(&$money)
  {
    to_number($money);
    return ( is_numeric($money) and $money >= 0 );
  }

  function valid_positive_money(&$money)
  {
    to_number($money);
    return ( is_numeric($money) and $money > 0 );
  }

  function valid_money_not_required(&$money)
  {
    to_number($money);
    if ( isset($money) )
      return $this->valid_money( $money );
    else
      return true;
  }

  function valid_positive_money_not_required(&$money)
  {
    to_number($money);
    if ( isset($money) )
      return $this->valid_positive_money( $money );
    else
      return true;
  }

  function email($email)
  {
    $return = true;
    $index = strrpos($email, "@");
    if ( is_bool($index) and !$index )
      return false;
    else
    {
      $domain = substr($email, $index+1);
      $local = substr($email, 0, $index);
      $localLen = strlen($local);
      $domainLen = strlen($domain);
      if ( $localLen < 1 or $localLen > 64 )
        $return = false;
      elseif ( $domainLen < 1 or $domainLen > 255 )
        $return = false;
      // local part starts or ends with '.'
      elseif ( $local[0] == '.' || $local[$localLen-1] == '.' )
        $return = false;
      // local part has two consecutive dots
      elseif ( preg_match('/\\.\\./', $local) )
        $return = false;
      // character not valid in domain part
      elseif ( !preg_match('/^[A-Za-z0-9\\-\\.]+$/', $domain) )
        $return = false;
      // domain part has two consecutive dots
      elseif ( preg_match('/\\.\\./', $domain) )
        $return = false;
      // character not valid in local part unless local part is quoted
      elseif ( !preg_match('/^(\\\\.|[A-Za-z0-9!#%&`_=\\/$\'*+?^{}|~.-])+$/', str_replace("\\\\", "", $local)) )
      {
        if ( !preg_match('/^"(\\\\"|[^"])+"$/', str_replace("\\\\", "", $local)) )
          $return = false;
      }
      // domain not found in DNS
      if ( $return and !( checkdnsrr($domain, "MX") or checkdnsrr($domain, "A") ) )
        $return = false;
      return $return;
    }
  }

  function valid_amount($str)
  {
    $ci = &get_instance();
    $ci->load->model('projectType','_validation_projectType',true);
    $ci->_validation_projectType->read($_POST['project_type_id']);
    if(isset($_POST['speed']))
    {
      $ci->form_validation->set_message('valid_amount', 'The %s Must be greater than $'.$ci->_validation_projectType->minimum_price * 1.5 . ' for a Speed Tourney');
      return $str >= $ci->_validation_projectType->minimum_price * 1.5;
    }
    if(isset($_POST['professional']))
    {
      $ci->form_validation->set_message('valid_amount', 'The %s Must be greater than $'.$ci->_validation_projectType->minimum_price * 1.5 . ' for a Professional Tourney');
      return $str >= $ci->_validation_projectType->minimum_price * 1.5;
    }
    else
    {
      $ci->form_validation->set_message('valid_amount', 'The %s Must be greater than $'.$ci->_validation_projectType->minimum_price);
      return $str >= $ci->_validation_projectType->minimum_price;
    }
  }

  function valid_code($str)
  {
    $ci = &get_instance();
    $ci->form_validation->set_message('valid_code', $str.' is not a valid %s');
    if( $str != '' )
    {
      $ci->db->select('COUNT(id) AS return_value')->where('code', $str);
      $result = $ci->db->get('users_codes');
      $result = $result->row();
      if( $result->return_value == 1 )
        return true;
    }
    return false;

  }

  function valid_designer_code($str)
  {
    $ci = &get_instance();
    $ci->form_validation->set_message('valid_designer_code', $str.' is not a valid %s');
    if( $str != '' )
    {
      $query = " SELECT count(id) as return_value FROM users WHERE id = '" . (int)$str . "' AND user_type_id = (SELECT id FROM user_types WHERE name = 'Designer')";
      $result = $ci->db->query($query);
      $result = $result->row();
      if( $result->return_value == 1 )
        return true;
    }
    return false;

  }

  function valid_phone_number(&$str)
  {
    $ci = &get_instance();
    $ci->form_validation->set_message('valid_phone_number',$str.' is not a valid phone number');
    $str = preg_replace("/[[:^digit:]]/", '', $str);
    if( strlen($str) > 8 )
      return true;
    return false;

  }

  function valid_id_not_required($id)
  {
    if ( isset($id) )
      return $this->is_natural_no_zero($id);
    else
      return true;
  }

  function is_natural_no_zero_not_required($num)
  {
    return $this->valid_id_not_required($num);
  }

  function is_natural_not_required($num)
  {
    if ( isset($num) )
      return $this->is_natural($num);
    else
      return true;
  }

  function valid_date_not_required($date)
  {
    if ( isset($date) )
      return $this->valid_date($date);
    else
      return true;
  }

  function is_numeric_not_required(&$num)
  {
    to_number( $num );
    if ( isset($num) )
      return $this->is_numeric($num);
    else
      return true;
  }

  function is_positive_not_required(&$num)
  {
    to_number( $num );
    if ( isset($num) )
      return ( $this->is_numeric($num) and $num>=0);
    else
      return true;
  }

  function valid_verification_amount(&$num)
  {
    to_number( $num );
    return ( is_numeric($num) );
  }

  function check_captcha($val)
  {
    $ci = &get_instance();
    $ci->load->library('recaptcha');
    $ci->lang->load('recaptcha');

    if ($ci->recaptcha->check_answer($ci->input->ip_address(), $ci->input->post('recaptcha_challenge_field'), $val))
    {
      return true;
    }

    $ci->form_validation->set_message('check_captcha', $ci->lang->line('recaptcha_incorrect_response'));

    return false;
  }

  // --------------------------------------------------------------------
  // bug fixes for codeigniter (overrides)
  // --------------------------------------------------------------------

  /**
   * Executes the Validation routines
   *
   * @access  private
   * @param array
   * @param array
   * @param mixed
   * @param integer
   * @return  mixed
   */
  function _execute($row, $rules, $postdata = NULL, $cycles = 0)
  {
    // If the $_POST data is an array we will run a recursive call
    if (is_array($postdata))
    {
      foreach ($postdata as $key => $val)
      {
        $this->_execute($row, $rules, $val, $key); // bug fix: can't use $cycles here because we can't assume that the array starts at 0
      }

      return;
    }

    // --------------------------------------------------------------------

    // If the field is blank, but NOT required, no further tests are necessary
    $callback = FALSE;
    if ( ! in_array('required', $rules) AND is_null($postdata))
    {
      // Before we bail out, does the rule contain a callback?
      if (preg_match("/(callback_\w+)/", implode(' ', $rules), $match))
      {
        $callback = TRUE;
        $rules = (array('1' => $match[1]));
      }
      else
      {
        return;
      }
    }

    // --------------------------------------------------------------------

    // Isset Test. Typically this rule will only apply to checkboxes.
    if (is_null($postdata) AND $callback == FALSE)
    {
      if (in_array('isset', $rules, TRUE) OR in_array('required', $rules))
      {
        // Set the message type
        $type = (in_array('required', $rules)) ? 'required' : 'isset';

        if ( ! isset($this->_error_messages[$type]))
        {
          if (FALSE === ($line = $this->CI->lang->line($type)))
          {
            $line = 'The field was not set';
          }
        }
        else
        {
          $line = $this->_error_messages[$type];
        }

        // Build the error message
        $message = sprintf($line, $this->_translate_fieldname($row['label']));

        // Save the error message
        $this->_field_data[$row['field']]['error'] = $message;

        if ( ! isset($this->_error_array[$row['field']]))
        {
          $this->_error_array[$row['field']] = $message;
        }
      }

      return;
    }

    // --------------------------------------------------------------------

    // Cycle through each rule and run it
    foreach ($rules As $rule)
    {
      $_in_array = FALSE;

      // We set the $postdata variable with the current data in our master array so that
      // each cycle of the loop is dealing with the processed data from the last cycle
      if ($row['is_array'] == TRUE AND is_array($this->_field_data[$row['field']]['postdata']))
      {
        // We shouldn't need this safety, but just in case there isn't an array index
        // associated with this cycle we'll bail out
        if ( ! isset($this->_field_data[$row['field']]['postdata'][$cycles]))
        {
          continue;
        }

        $postdata = $this->_field_data[$row['field']]['postdata'][$cycles];
        $_in_array = TRUE;
      }
      else
      {
        $postdata = $this->_field_data[$row['field']]['postdata'];
      }

      // --------------------------------------------------------------------

      // Is the rule a callback?
      $callback = FALSE;
      if (substr($rule, 0, 9) == 'callback_')
      {
        $rule = substr($rule, 9);
        $callback = TRUE;
      }

      // Strip the parameter (if exists) from the rule
      // Rules can contain a parameter: max_length[5]
      $param = FALSE;
      if (preg_match("/(.*?)\[(.*?)\]/", $rule, $match))
      {
        $rule = $match[1];
        $param  = $match[2];
      }

      // Call the function that corresponds to the rule
      if ($callback === TRUE)
      {
        if ( ! method_exists($this->CI, $rule))
        {
          continue;
        }

        // Run the function and grab the result
        $result = $this->CI->$rule($postdata, $param);

        // Re-assign the result to the master data array
        if ($_in_array == TRUE)
        {
          $this->_field_data[$row['field']]['postdata'][$cycles] = (is_bool($result)) ? $postdata : $result;
        }
        else
        {
          $this->_field_data[$row['field']]['postdata'] = (is_bool($result)) ? $postdata : $result;
        }

        // If the field isn't required and we just processed a callback we'll move on...
        if ( ! in_array('required', $rules, TRUE) AND $result !== FALSE)
        {
          continue;
        }
      }
      else
      {
        if ( ! method_exists($this, $rule))
        {
          // If our own wrapper function doesn't exist we see if a native PHP function does.
          // Users can use any native PHP function call that has one param.
          if (function_exists($rule))
          {
            $result = $rule($postdata);

            if ($_in_array == TRUE)
            {
              $this->_field_data[$row['field']]['postdata'][$cycles] = (is_bool($result)) ? $postdata : $result;
            }
            else
            {
              $this->_field_data[$row['field']]['postdata'] = (is_bool($result)) ? $postdata : $result;
            }
          }

          continue;
        }

        $result = $this->$rule($postdata, $param);

        if ($_in_array == TRUE)
        {
          $this->_field_data[$row['field']]['postdata'][$cycles] = (is_bool($result)) ? $postdata : $result;
        }
        else
        {
          $this->_field_data[$row['field']]['postdata'] = (is_bool($result)) ? $postdata : $result;
        }
      }

      // Did the rule test negatively?  If so, grab the error.
      if ($result === FALSE)
      {
        if ( ! isset($this->_error_messages[$rule]))
        {
          if (FALSE === ($line = $this->CI->lang->line($rule)))
          {
            $line = 'Unable to access an error message corresponding to your field name.';
          }
        }
        else
        {
          $line = $this->_error_messages[$rule];
        }

        // Is the parameter we are inserting into the error message the name
        // of another field?  If so we need to grab its "field label"
        if (isset($this->_field_data[$param]) AND isset($this->_field_data[$param]['label']))
        {
          $param = $this->_field_data[$param]['label'];
        }

        // Build the error message
        $message = sprintf($line, $this->_translate_fieldname($row['label']), $param);

        // Save the error message
        $this->_field_data[$row['field']]['error'] = $message;

        if ( ! isset($this->_error_array[$row['field']]))
        {
          $this->_error_array[$row['field']] = $message;
        }

        return;
      }
    }
  }

  // --------------------------------------------------------------------

  /**
   * Override the default set_value function
   * to get the value out of the session flashdata
   * if it exists
  */
  function set_value($field = '', $default = '')
  {
    $ci = &get_instance();
    $form_flash_data = $ci->session->flashdata('form_flash_data');
    $session_data = ( isset($form_flash_data[$field]) ? $form_flash_data[$field] : null );
    if( $session_data )
      $this->_field_data[$field]['postdata'] = $session_data;
    if ( ! isset($this->_field_data[$field]))
    {
      return $default;
    }

    // If the data is an array output them one at a time.
    //     E.g: form_input('name[]', set_value('name[]');
    if (is_array($this->_field_data[$field]['postdata']))
    {
      return array_shift($this->_field_data[$field]['postdata']);
    }

    return $this->_field_data[$field]['postdata'];
  }
}
