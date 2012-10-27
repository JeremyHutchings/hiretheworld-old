<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

  function format($date = null, $format = 'M j, Y g:i:s A', $null_text = null)
  {
    if( is_null($date) and is_null($null_text) )
      $date = strtotime('now');
    elseif( is_null($date) and isset($null_text) )
      return $null_text;
    elseif($date == '')
      return '';
    else
      $date = strtotime($date);
    return date($format,$date);
  }

  function dateShort($date = null)
  {
    return format($date, "M d, Y");
  }

  function dateTime($date = null)
  {
    return format($date, "M d, Y g:i a");
  }

  function format_GMT($date, $format='M j, Y g:i:s A')
  {
    if($date == '')
      return '';
    $date = strtotime($date);
    $date = local_to_gmt($date);
    return date($format,$date);
  }

  /**
   * returns an object of days, hours, minutes
   */
  function diff( $end, $start='now' )
  {
    $date = new stdClass();
    $date->days    = 0;
    $date->hours   = 0;
    $date->minutes = 0;

    if( !is_null($start) )
    {
      $uts['end'] = strtotime($end);
      if( $start == 'now' )
        $uts['start'] = time();
      else
        $uts['start'] = strtotime($start);

      if( $uts['start']!==-1 && $uts['end']!==-1 && $uts['end'] >= $uts['start'] )
      {
        $diff    = $uts['end'] - $uts['start'];
        $days    = intval($diff/86400);
        $diff    = $diff % 86400;
        $hours   = intval($diff/3600);
        $diff    = $diff % 3600;
        $minutes = intval($diff/60);
        $date->days    = $days;
        $date->hours   = $hours;
        $date->minutes = $minutes;
      }

    }

    return $date;
  }

  function firstDayOfMonth($month = null, $year = null)
  {
    if( is_null($month) )
      $month = date('m');
    if( is_null($year) )
      $year = date('Y');
    return dbdate(strtotime($month.'/01/'.$year.' 00:00:00'));
  }

  function lastDayOfMonth($month = null, $year = null)
  {
    if( is_null($month) )
      $month = date('m');
    if( is_null($year) )
      $year = date('Y');
    return dbdate(strtotime('-1 second',strtotime('+1 month',strtotime($month.'/01/'.$year.' 00:00:00'))));
  }

  function is_date( $str )
  {

    $stamp = strtotime( $str );
    if (!is_numeric($stamp))
    {
      return false;
    }
    $month = date( 'm', $stamp );
    $day   = date( 'd', $stamp );
    $year  = date( 'Y', $stamp );

    if (checkdate($month, $day, $year))
    {
      return true;
    }

    return false;
  }

  function weekDays()
  {
    return array('Monday'=>1, 'Tuesday'=>2, 'Wednesday'=>3, 'Thursday'=>4, 'Friday'=>5, 'Saturday'=>6, 'Sunday'=>7);
  }

  function months($names = true)
  {
    if( $names )
      return array('01'=>'January','02'=>'February','03'=>'March','04'=>'April','05'=>'May','06'=>'June','07'=>'July','08'=>'August','09'=>'September','10'=>'October','11'=>'November','12'=>'December');
    else
      return array('01'=>'01', '02'=>'02', '03'=>'03', '04'=>'04', '05'=>'05', '06'=>'06', '07'=>'07', '08'=>'08', '09'=>'09', '10'=>'10', '11'=>'11', '12'=>'12');
  }

  function payment_years($num_years = 10)
  {
    $years = array();
    for( $i = 0; $i <= $num_years; $i++ )
    {
      $year = date('y') + $i;
      $years[$year] = date('Y') + $i;
    }

    return $years;
  }

  function years($start, $end = null)
  {
    if( is_null($end) )
      $end = date('Y');
    for($i = $end; $i >= $start; $i--)
      $years[$i] = $i;
    return $years;
  }

  function add_date($count, $type, $timestamp = null)
  {
    if( is_null($timestamp) )
      $timestamp = time();

    switch( $type )
    {
      case 'month':
      case 'Month':
      case 'months':
      case 'Months':
        $month = date('m', $timestamp) + $count;
        $day = date('d', $timestamp);
        $year = date('Y', $timestamp);
        while( $month > 12 )
        {
          $year++;
          $month -= 12;
        }
        $hour = date('H', $timestamp);
        $minute = date('i', $timestamp);
        $second = date('s', $timestamp);
        while( !checkdate( $month, $day, $year ) )
          $day--;
        return mktime($hour, $minute, $second, $month, $day, $year);
      break;
      case 'day':
      case 'Day':
      case 'days':
      case 'Days':
        return strtotime('+ '.$count.' days', $timestamp);
      break;

      case 'week':
      case 'Week':
      case 'weeks':
      case 'Weeks':
        return add_date($count * 7,'days', $timestamp);
      break;
    }


  }

  function subtract_date($count, $type, $timestamp = null)
  {
    if( is_null($timestamp) )
      $timestamp = time();

    switch( $type )
    {
      case 'month':
      case 'Month':
      case 'months':
      case 'Months':
        $month = date('m', $timestamp) - $count;
        $day = date('d', $timestamp);
        $year = date('Y', $timestamp);
        while( $month < 1 )
        {
          $year--;
          $month += 12;
        }
        $hour = date('H', $timestamp);
        $minute = date('i', $timestamp);
        $second = date('s', $timestamp);
        while( !checkdate( $month, $day, $year ) )
          $day--;
        return mktime($hour, $minute, $second, $month, $day, $year);
      break;

      case 'day':
      case 'Day':
      case 'days':
      case 'Days':
        return strtotime('- '.$count.' days', $timestamp);
      break;

      case 'week':
      case 'Week':
      case 'weeks':
      case 'Weeks':
        return subtract_date($count * 7,'days', $timestamp);
      break;
    }

  }

  function last_second_of_month($timestamp)
  {
    $month = date('m', $timestamp);
    $year = date('Y', $timestamp);

    return mktime( 0, 0, 0, $month + 1, 1, $year ) - 1;
  }

  /**
   * Given a unix timestamp, returns the difference between
   * now and that timestamp in a relative format ('two days ago')
   *
   * @params int Unix Timestamp
   * @return String
   */

  function time_elapsed($ptime) {
    $etime = time() - $ptime;

    if ($etime < 1) {
        return '0 seconds';
    }

    $a = array( 12 * 30 * 24 * 60 * 60  =>  'year',
                30 * 24 * 60 * 60       =>  'month',
                24 * 60 * 60            =>  'day',
                60 * 60                 =>  'hour',
                60                      =>  'minute',
                1                       =>  'second'
                );

    foreach ($a as $secs => $str) {
        $d = $etime / $secs;
        if ($d >= 1) {
            $r = round($d);
            return $r . ' ' . $str . ($r > 1 ? 's' : '');
        }
    }
  }

  function time_compare($t1, $op, $t2)
  {
    if( is_int($t1) ) $t1 = dbdate($t1);
    if( is_int($t2) ) $t2 = dbdate($t2);
    $t1 = new Datetime($t1);
    $t2 = new Datetime($t2);
    switch($op)
    {
      case '>':
        return($t1 > $t2);
      break;
      case '>=':
        return($t1 >= $t2);
      break;
      case '<':
        return($t1 < $t2);
      break;
      case '<=':
        return($t1 <= $t2);
      break;
      case '==':
        return($t1 == $t2);
      break;
    }
  }

  /**
   * Converts a local timestamp to UTC timestamp
   *  defualts to loggedin user's time offset
   * @param  string  $time
   * @param  string  $format            $time format
   * @param  boolean $use_server_offset
   */
  function convertUTCtoLocalString($time, $format = 'Y-m-d H:i:s', $use_server_offset = false)
  {
    if(empty($time))
      return null;

    $date = DateTime::createFromFormat($format, $time, new DateTimeZone('UTC'));

    // Server timezone offset
    $_DATE_HELPER_SERVER_TIME_OFFSET = 7;

    $ci = &get_instance();
    if($use_server_offset === false && $ci->auth_user->exists() && is_numeric($ci->auth_user->time_offset))
      $date->add(DateInterval::createFromDateString($ci->auth_user->time_offset.' seconds'));
    elseif($use_server_offset !== false)
      $date->add(DateInterval::createFromDateString(-1 * $_DATE_HELPER_SERVER_TIME_OFFSET * 3600 . ' seconds'));
    else
      $date->setTimeZone(new DateTimeZone('America/Vancouver'));

    return $date->format($format);
  }

  function convertLocaltoUTCString($time, $format = 'Y-m-d H:i:s', $use_server_offset = false)
  {
    if(empty($time))
      return null;

    $date = DateTime::createFromFormat($format, $time, new DateTimeZone('America/Vancouver'));

    // Server timezone offset
    $_DATE_HELPER_SERVER_TIME_OFFSET = 7;

    $ci = &get_instance();
    if($use_server_offset === false && $ci->auth_user->exists() && is_numeric($ci->auth_user->time_offset))
      $date->sub(DateInterval::createFromDateString($ci->auth_user->time_offset.' seconds'));
    elseif($use_server_offset !== false)
      $date->sub(DateInterval::createFromDateString(-1 * $_DATE_HELPER_SERVER_TIME_OFFSET * 3600 . ' seconds'));
    else
      $date->setTimeZone(new DateTimeZone('UTC'));

    return $date->format($format);
  }

  function shiftByOffset($time, $offset, $format = 'Y-m-d H:i:s')
  {
    if( empty($time) || empty($offset) )
      return null;

    $date = DateTime::createFromFormat($format, $time, new DateTimeZone('UTC'));

    $ci = &get_instance();
    $date->add(DateInterval::createFromDateString($offset . ' seconds'));
    return $date->format($format);
  }

  /**
   * convert time into database date format
   *
   * @param int
   * @return string
   */
  function dbdate($time = null)
  {
    return (empty($time)) ? date('Y-m-d') : date('Y-m-d', $time);
  }

  /**
   * convert time into database datetime format
   *
   * @param int
   * @return string
   */
  function dbtime($time = null)
  {
    return (empty($time)) ? date('Y-m-d H:i:s') : date('Y-m-d H:i:s', $time);
  }

  /**
   * convert time into database date format (gmtime version)
   *
   * @param int
   * @return string
   */
  function dbgmdate($time = null)
  {
    return (empty($time)) ? gmdate('Y-m-d') : gmdate('Y-m-d', $time);
  }

  /**
   * convert time into database datetime format (gmtime version)
   *
   * @param int
   * @return string
   */
  function dbgmtime($time = null)
  {
    return (empty($time)) ? gmdate('Y-m-d H:i:s') : gmdate('Y-m-d H:i:s', $time);
  }

  /**
   * sanitize date string
   *
   * A date string must be in one of the following three forms:
   * - yyyy-mm-dd
   * - yyyy-mm-dd hh:ii
   * - yyyy-mm-dd hh:ii:ss
   *
   * Anything else is rejected, and the current time string is returned.
   *
   * @param string
   * @return string
   */
  function sanitize_dbdate_str($date)
  {
    $date = trim($date);

    if
    (
      preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ||
      preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $date) ||
      preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $date)
    )
    {
      return $date;
    }

    // bad date format
    return dbtime();
  }
