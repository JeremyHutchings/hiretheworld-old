<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

  function commaDelimit($array, $property = null)
  {
    $comma = '';
    $return = '';
    if( isset($property) )
    {
      foreach( $array as $element)
      {
        $return .=$comma.trim($element->$property);
        $comma = ', ';
      }
    }
    else
    {
      foreach( $array as $element )
      {
        $return .=$comma.trim($element);
        $comma = ', ';
      }
    }
    return $return;
  }

  function for_url($var)
  {
    return url_title(strtolower($var));
  }

  /********* THIS PART IS FOR PROFILE KEYWORD DESCRIPTION *****/
  function add_html_tag($string, $open_tag, $close_tag)
  {
    $string = str_replace('[[', $open_tag, $string);
    $string = str_replace(']]', $close_tag, $string);
    return $string;
  }

  function add_symbol($string, $array)
  {
    if(!is_array($array)) return $string;
    foreach($array as $val)
    {
      if(!empty($val))
        $string = preg_replace("/(?<!\[\[)($val)(?!\]\])/", '[[$1]]', $string);
    }
    return $string;
  }

  function remove_symbol($string)
  {
    return str_replace(array('[[', ']]'), '', $string);
  }

  function get_keywords($string)
  {
    preg_match_all('/\[\[([^\[\]]+)\]\]/', $string, $matches);
    return join('|', $matches[1]).'|';
  }

  /********* PROFILE KEYWORD DESCRIPTION ENDS *********/

  function excerpt($var,$length=200)
  {
    return strip_tags( nl2br( substr($var,0,$length) ) );
  }

  function to_ul($text)
  {
    $output = '';
    $chars = array("\r\n", "\n", "\r");
    if( isset($text) and trim($text) != '' )
    {
      $output = '<ul><li>';
      $output .= str_replace($chars,'</li><li>',$text);
      $output .='</li></ul>';
      $output = str_replace('<li></li>','',$output);
    }
    return $output;
  }

  // Function converts a date/time difference object into string
  function diffToString($diffObject)
  {
    if (is_object($diffObject))
    {
      if( $diffObject->days > 0 )
        if( $diffObject->days == 1 )
          $ret = $diffObject->days.' day ago';
        else
          $ret = $diffObject->days.' days ago';
      elseif( $diffObject->hours > 0 )
        if( $diffObject->hours == 1 )
          $ret = $diffObject->hours.' hour ago';
        else
          $ret = $diffObject->hours.' hours ago';
      elseif( $diffObject->minutes > 0)
        if( $diffObject->minutes == 1)
          $ret = $diffObject->minutes.' minute ago';
        else
          $ret = $diffObject->minutes.' minutes ago';
      else
        $ret = 'seconds ago';

      return $ret;
    }
    else return '';
  }

  /**
   * render remaining time as string
   *
   * moved from projects::remainingTime.
   *
   * - if $date is either a date formatted string, or a unix time
   *   integer, the date helper must be loaded
   *   - if $date is an object, assume that it is the output of the
   *     'diff' function
   * - $format is 'short' or 'full'
   *
   * @param string|integer
   * @param string
   */
  function remainingTimeString($date, $format = 'full')
  {
    $date = (is_int($date)) ? dbdate($date) : $date;
    if (is_string($date))
    {
      $date = diff($date);
    }

    if (empty($date))
    {
      return '0';
    }

    $ret = '';

    // If the time remaining is more than 1 day, return should contain 2 numbers: days and hours
    // Otherwise we just return one number
    if( $date->days > 0 )
    {
      if( $format == 'short' )
        $ret = $date->days.' d';
      elseif( $date->days == 1 )
        $ret = $date->days.' day';
      else
        $ret = $date->days.' days';
    }

    if( $date->hours > 0 )
    {
      if( $format == 'short' )
        return $ret.(( !empty($ret) ) ? ' ' : '').$date->hours.' h';
      elseif( $date->hours == 1 )
        return $ret.(( !empty($ret) ) ? ' ' : '').$date->hours.' hour';
      else
        return $ret.(( !empty($ret) ) ? ' ' : '').$date->hours.' hours';
    }
    elseif( $date->minutes > 0 )
    {
      if( $format == 'short' )
        return $ret.(( !empty($ret) ) ? ' ' : '').$date->minutes.' m';
      elseif( $date->minutes == 1 )
        return $ret.(( !empty($ret) ) ? ' ' : '').$date->minutes.' minute';
      else
        return $ret.(( !empty($ret) ) ? ' ' : '').$date->minutes.' minutes';
    }
    elseif( $date->days > 0 )
    {
      return $ret;
    }
    else
    {
      return '0';
    }

  }

  function isNull($var,$check_for_blank = false)
  {
    if( is_string($var) )
      $var = html_entity_decode($var);
    if( $check_for_blank )
      return is_null($var) or (is_string($var) and strtoupper($var) == '(NULL)' or $var == '');
    else
      return is_null($var) or (is_string($var) and strtoupper($var) == '(NULL)');
  }

  /**
   * Invoice Description based on the subsystem and flags
   *
   * @param  [type] $financial [description]
   * @param  [type] $source    [description]
   * @return [type]
   */
  function financial_description( $financial, $source )
  {
    // Payment initiated by the employer
    if( $financial->isAction('subsystem_fr') && $financial->isAction('rel_employer') && $financial->isAction('fr_payment') )
    {
      return 'Credit transfer for assignment "<a href="' . site_url('freelance/assignments/view/' . $source->id) . '" title="go to assignment">'.$source->application()->_html->title().'</a>"';
    }
    // Releasing payment requested by the freelancer
    else if( $financial->isAction('subsystem_fr') && $financial->isAction('rel_freelancer') && $financial->isAction('fr_payment') )
    {
      return 'Credit transfer for assignment "<a href="' . site_url('freelance/assignments/view/' . $source->id) . '" title="go to assignment">'.$source->application()->_html->title().'</a>"';
    }
    else if( $financial->isAction('subsystem_fr') && $financial->isAction('fr_posting') )
    {
     return 'Fee for posting Freelance Job "<a href="' . site_url('freelance/jobs/' . $source->id) . '" title="go to job">' . $source->_html->title . '</a>"';
    }
    else if( $financial->isAction('subsystem_fr') && $financial->isAction('fr_autobill') )
    {
      return 'Autobill credit transfer for assignment "<a href="' . site_url('freelance/assignments/view/' . $source->id) . '" title="go to assignment">'.$source->application()->_html->title().'</a>"';
    }

    return '';
  }


  /**
   * Converts miliseconds into hours/minutes
   *   and constructs a string to view
   *
   * @param  integer $m time in seconds
   * @return object [hours,mins,string]
   */
  function secondsToString($t, $long_mins = false, $include_seconds = false)
  {
    if( !is_numeric($t) )
      return null;

    //interval is seconds
    $hours = (int)($t / 3600);
    $mins = ($t / 60) % 60;
    $seconds = $t % 60;

    // Round up if we are not showing the seconds
    if($seconds > 30 && !$include_seconds)
      $mins += 1;

    $str = '';
    if ( $hours > 0 )
      $str = ($hours == 1) ? $hours . ' hour' : $hours . ' hours';

    if( $hours > 0 && $mins > 0 )
      $str .= ' and ';

    if( $mins > 0 )
      $str .= ($long_mins) ? $mins . ' minutes' : $mins . ' mins';

    if( $include_seconds )
    {
      if( $mins > 0 && $seconds > 0)
        $str .= ' and ';

      if( $seconds > 0)
        $str .= $seconds . ' seconds';
    }


    if( $mins <= 0 and $hours <= 0 and (!$include_seconds or $seconds <= 0) )
      $str = ($long_mins) ? '0 minutes' : '0 mins';

    return (object)array('raw' => $t, 'hours' => $hours, 'mins'=> $mins, 'secs' => $seconds, 'string' => $str);
  }

  /**
   * Converts miliseconds into hours/minutes
   *   and constructs a string to view
   *
   * @param  integer $m time in miliseconds
   * @return object [hours,mins,string]
   */
  function milisecondsToString( $m, $long_mins = false)
  {
    if( !is_numeric($m) )
      return null;

    //interval is miliseconds
    $hours = (int)($m / 3600000);
    $mins = round((($m % 3600000) / 60000), 0);

    $str = '';
    if ( $hours > 0 )
      $str = ($hours == 1) ? $hours . ' hour' : $hours . ' hours';

    if( $hours > 0 && $mins > 0 )
      $str .= ' and ';

    if( $mins > 0 )
      $str .= ($long_mins) ? $mins . ' minutes' : $mins . ' mins';

    return (object)array('hours' => $hours, 'mins'=> $mins, 'string' => $str);
  }

  /**
   * randomString
   *
   * generates a random string of small lating characters and/or numbers
   *
   * @param {integer} $length the lenght of the result. 5 characters by default
   *
   * @return {string}
   */
   // randomString
   function randomString($length = 5, $number_only=false)
  {

    // start with a blank password
    $password = "";

    // define possible characters - any character in this string can be
    // picked for use in the password, so if you want to put vowels back in
    // or add special characters such as exclamation marks, this is where
    // you should do it
    $possible = "2346789bcdfghjkmnpqrtvwxyzBCDFGHJKLMNPQRTVWXYZ";

    if( $number_only ) {
      $possible = '1324096785';
    }

    // we refer to the length of $possible a few times, so let's grab it now
    $maxlength = strlen($possible);

    // check for length overflow and truncate if necessary
    if ($length > $maxlength) {
      $length = $maxlength;
    }

    // set up a counter for how many characters are in the password so far
    $i = 0;

    // add random characters to $password until $length is reached
    while ($i < $length) {

      // pick a random character from the possible ones
      $char = substr($possible, mt_rand(0, $maxlength-1), 1);

      // have we already used this character in $password?
      if (!strstr($password, $char)) {
        // no, so it's OK to add it onto the end of whatever we've already got...
        $password .= $char;
        // ... and increase the counter by one
        $i++;
      }

    }

    // done!
    return $password;

  }
?>
