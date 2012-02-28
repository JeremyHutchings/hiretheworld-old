<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
  
  function format_number($number,$decimal)
  {
    if( is_numeric($number) )
      return number_format($number,$decimal);
    else
      return $number; 
  }

  function money($number,$noDecimal = false)
  {
    if( is_numeric($number) )
    {
      if( !$noDecimal )
        return ($number >= 0 )? '$'.format_number($number,2): '($'.format_number(abs($number),2).')';
      else
        return ($number >= 0 )? '$'.format_number($number,0): '($'.format_number(abs($number),0).')';
    }
    else
    {
      return $number;
    }
  }
  
  function starRating($number)
  {
    $number = round($number,0);
    return '<img src="/application/images/stars/stars-'.$number.'.png" alt="'.$number.' stars" />';
  }

  function skillRating($number)
  {
    $number = round($number,0);
    return '<img src="/application/images/bars/bars-'.$number.'.png" alt="'.$number.' bars" />';
  }
  
  function to_number(&$money)
  {
    $money = str_replace(',', '', $money);
    $money = str_replace('$', '', $money);
    return floatval($money);
  }

  function pivotNumber($maxValue, $number, $value)
  {
    return ($number * $value > $maxValue) ? $maxValue : $number * $value;
  }
