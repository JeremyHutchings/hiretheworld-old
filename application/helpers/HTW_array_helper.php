<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

  function search_array($needle, $haystack)
  {
    if(!is_array($haystack)) return false;
    foreach($haystack as $key=>$value)
    {
      $term = $value;
      if($needle===$term) return $key;
      else if(is_array($value) && search_array($needle, $value)!==false) return $key;
    }

  }

  function get_array_keys( $needle, $array, &$keys = array() )
  {
    foreach($array AS $key=>$value)
    {
      if($value === $needle)
      {
        $keys[] = $key;
        return $key;
      }
      if( is_array($value) )
      {
        if( ($result = get_array_keys($needle,$value,$keys) ) !== false )
        {
          $keys[] = $key;
          return array_reverse($keys);
        }
      }
    }
    return false;
  }

  // this looks stupid, but it actually works
  // - it is named badly, but does a walk through the result of xml parsing
  function get_array_value($haystack,$keys)
  {
    foreach( $keys as $key )
      $haystack = $haystack[$key];
    return $haystack;
  }

  function explode_query_array($query_string)
  {
    $return = array();
    $query_array = explode('&',$query_string);
    foreach( $query_array as $value)
    {
      $pair = explode('=',$value);
      $return[$pair[0]] = $pair[1];
    }
    return $return;
  }

  function implode_query_array($query_array)
  {
    $return = '';
    $delimiter = '';
    foreach($query_array as $key=>$value )
    {
      $return .= $delimiter.$key.'='.$value;
      $delimiter = '&';
    }
    return $return;
  }

  /**
   * extract subelement from array
   *
   * If we have an array of objects (or of arrays) ($data), build an
   * array of just the specified object member variable ($subelement).
   *
   * e.g. the following $data, with $subelement = 'id'
   *
   * Array
   *   [0] => stdClass Object
   *     (
   *         [id] => 10
   *     )
   *   [1] => stdClass Object
   *     (
   *         [id] => 8
   *     )
   *
   * returns: array(0 => 10, 1 => 8)
   *
   * @param array $data
   * @param mixed $subelement
   * @return array
   */
  function extract_subelements_from_array($data, $subelement)
  {
    $ret = array();
    foreach ($data as $key => $val)
    {
      $val = (object)$val;
      if (property_exists($val, $subelement))
      {
        $ret[$key] = $val->$subelement;
      }

    }

    return $ret;
  }

  /**
   * check to see if a property exists and that it is the correct type
   *
   * Return the property $name from object $data.  Return $default if
   * the property is not available.
   *
   * also check for the correct type by running the function name passed
   * in through $validation_func.  The validation function takes a
   * single parameter and is passed the member variable $data->$name.
   *
   * @param mixed (object|array)
   * @param string
   * @param string
   * @param mixed
   * @return mixed
   */
  function getObjProperty($data, $name, $validation_func = null, $default = false)
  {
    if (is_array($data))
    {
      $data = (object)$data;
    }
    elseif (!is_object($data))
    {
      return $default;
    }

    if (!property_exists($data, $name))
    {
      return $default;
    }

    // check type
    if (!function_exists($validation_func))
    {
      return $data->$name;
    }
    elseif ($validation_func($data->$name))
    {
      return $data->$name;
    }

    return $default;
  }

?>
