<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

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
   * Invoice Description based on the subsystem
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
      return 'Credit transfer for assignment "<a href="' . site_url('freelance/assignments/view/' . $source->id) . '" title="go to assignment">'.$source->application()->provider_title.'</a>"';
    }
    // Releasing payment requested by the freelancer
    else if( $financial->isAction('subsystem_fr') && $financial->isAction('rel_freelancer') && $financial->isAction('fr_payment') )
    {
      return 'Credit transfer for assignment "<a href="' . site_url('freelance/assignments/view/' . $source->id) . '" title="go to assignment">'.$source->application()->provider_title.'</a>"';
    }
    else if( $financial->isAction('subsystem_fr') && $financial->isAction('fr_posting') )
    {
     return 'Fee for posting Freelance Job "<a href="' . site_url('freelance/jobs/' . $source->id) . '" title="go to job">' . $source->_html->title . '</a>"';
     //return 'Credit transfer for assignment "<a href="' . site_url('freelance/assignments/view/' . $assignment->id) . '" title="go to assignment">'.$assignment->application()->provider_title.'</a>"'; 
    }

    return '';
    /*
    if( $user->getsDebitedFor( $financial ) )
    {
      if( $financial->is( 'assignment' ) or $financial->is('freelance final payment') )
        return 'Credit transfer to '.$financial->source()->provider()->displayName().' for <a href="'.HTW.'freelance/assignments/view/'.$financial->source()->id.'" title="go to assignment">'.$financial->source()->application()->provider_title.'</a>';
      elseif( $financial->is('design contest fee') or $financial->is('idea contest fee') )
        return 'Creative Contest fee for <a href="' . site_url(contest_uri( $financial->source() ) . 'project/'.url_title($financial->source()->name).'/'.$financial->source()->id.'/') .'" title="view design contest">'. $financial->source()->name .'</a>';
      elseif( $financial->is('viral contest fee') )
        return 'Viral Contest fee for <a href="' . site_url('viral-contests/brief/'.url_title($financial->source()->name).'/'.$financial->source()->id.'/') .'" title="view viral contest">'. $financial->source()->name .'</a>';
      elseif( $financial->is('freelance posting fee') )
        return 'Job posting fee for <a href="' . site_url('freelance/jobs/view/'.$financial->source()->id) .'" title="view job">'. $financial->source()->_html->title .'</a>';
      elseif( $financial->is('withdrawal') )
        return $financial->source()->method()->name() .' withdrawal to '. $financial->source()->method()->credentials();
      elseif( $financial->is('payment method') )
        return ($financial->note)?$financial->note:'Credit card payment';
    }
    else
    {
      if( $financial->is( 'assignment' ) )
        return 'Credit transfer from '.$financial->source()->job()->owner()->displayName().' for <a href="'.HTW.'freelance/assignments/view/'.$financial->source()->id.'" title="go to assignment">'.$financial->source()->application()->provider_title.'</a>';
      elseif( $financial->is('design contest') or $financial->is('idea contest'))
        return 'Credit transfer from '. $financial->source()->project()->owner()->displayName() .' for <a href="' . site_url(contest_uri( $financial->source()->project() ) . 'project/'.url_title($financial->source()->project()->name).'/'.$financial->source()->project()->id.'/') .'" title="go to project">'. $financial->source()->project()->name .'</a>';
      elseif( $financial->is('withdrawal') )
        return $financial->source()->method()->name() .' withdrawal to '. $financial->source()->method()->credentials();
      elseif( $financial->is('payment method') )
        return ($financial->note)?$financial->note:'Credit card payment';
      elseif( $financial->is('promo code credit') )
        return 'Promotional credits';
    }
    */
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
   function randomString($length = 5)
  {

    // start with a blank password
    $password = "";

    // define possible characters - any character in this string can be
    // picked for use in the password, so if you want to put vowels back in
    // or add special characters such as exclamation marks, this is where
    // you should do it
    $possible = "2346789bcdfghjkmnpqrtvwxyzBCDFGHJKLMNPQRTVWXYZ";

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
