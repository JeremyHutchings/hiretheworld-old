<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

  function commaDelimit($array,$property=NULL)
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

  function financial_description( $financial, $user )
  {
    if( $user->getsDebitedFor( $financial ) )
    {
      if( $financial->is( 'assignment' ) or $financial->is('freelance final payment') )
        return 'Credit transfer to '.$financial->source()->provider()->displayName().' for <a href="'.HTW.'freelance/assignments/view/'.$financial->source()->id.'" title="go to assignment">'.$financial->source()->application()->provider_title.'</a>';
      elseif( $financial->is('design contest fee') or $financial->is('idea contest fee') )
        return 'Creative Contest fee for <a href="' . site_url(contest_uri( $financial->source() ) . 'project/'.url_title($financial->source()->name).'/brief/'.$financial->source()->id.'/') .'" title="view design contest">'. $financial->source()->name .'</a>';
      elseif( $financial->is('viral contest fee') )
        return 'Viral Contest fee for <a href="' . site_url('viral-contests/brief/'.url_title($financial->source()->name).'/'.$financial->source()->id.'/') .'" title="view viral contest">'. $financial->source()->name .'</a>';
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
        return 'Credit transfer from '. $financial->source()->project()->owner()->displayName() .' for <a href="' . site_url(contest_uri( $financial->source()->project() ) . 'project/'.url_title($financial->source()->project()->name).'/entries/'.$financial->source()->project()->id.'/') .'" title="go to project">'. $financial->source()->project()->name .'</a>';
      elseif( $financial->is('withdrawal') )
        return $financial->source()->method()->name() .' withdrawal to '. $financial->source()->method()->credentials();
      elseif( $financial->is('payment method') )
        return ($financial->note)?$financial->note:'Credit card payment';
      elseif( $financial->is('promo code credit') )
        return 'Promotional credits';
    }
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
  function randomString($length = 5)
  {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyz';
    $res = '';
    for ($i = 0; $i < $length; $i++)
      $res .= $characters[mt_rand(0, strlen($characters))];

    return $res;
  } // randomString
?>
