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

  function admin_revenue_parts($breakdown)
  {
    $result = array();
    $result['revenue'] = 0;
    $result['cogs'] = 0;
    $result['taxes'] = 0;
    $result['income'] = 0;

    foreach($breakdown as $type=>$amount)
    {
      if( is_numeric($amount) && is_numeric($type) )
      {
        $result['revenue'] += $amount;

        if($type == Ledger::$_TYPE['taxes'])
          $result['taxes'] += $amount;

        if($type == Ledger::$_TYPE['fees'] || $type == Ledger::$_TYPE['commission'] || $type == Ledger::$_TYPE['options'])
          $result['income'] += $amount;
      }
    }

    $result['cogs'] = $result['revenue'] - $result['taxes'] - $result['income'];

    return $result;
  }

  /**
   * unsigned 32 bit version of ip2long
   *
   * Because php only has the signed integer type, we need to return a
   * string for ip2long.  For 32 bit systems, ip2long may return what
   * will look like a negative number.  Since the database type that
   * stores ip addresses is an unsigned integer, trying to populate the
   * field with an unsigned integer will result in an error.
   *
   * Return the string representation of an unsigned long.  If we don't
   * need to manipulate the string in any way, if we pass the string
   * straight through to mysql, it should parse it properly as an
   * unsigned long.
   *
   * @param string
   * @return string
   */
  function ip2long_u32($ip_addr)
  {
    return sprintf('%u', ip2long($ip_addr));
  }
