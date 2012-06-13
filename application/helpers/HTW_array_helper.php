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
   * Also check for the correct type by running the function name passed
   * in through $validation_func_list.  A validation function takes a
   * single parameter and is passed the member variable $data->$name.
   *
   * $validation_func_list is a pipe-separated list.
   *
   * @param mixed (object|array)
   * @param string
   * @param string
   * @param mixed
   * @return mixed
   */
  function getObjProperty($data, $name, $validation_func_list = null, $default = false)
  {
    if (is_object($data))
    {
      $data = (array)$data;
    }
    elseif (!is_array($data))
    {
      return $default;
    }

    if (!array_key_exists($name, $data))
    {
      return $default;
    }

    if (is_null($validation_func_list))
    {
      return $data[$name];
    }

    // check type
    $validation_func_list = explode('|', $validation_func_list);
    foreach ($validation_func_list as $validation_func)
    {
      if (function_exists($validation_func) && $validation_func($data[$name]))
      {
        return $data[$name];
      }

    }

    return $default;
  }

  /**
   * Converts an array to a string and then takes the hash of it to generate a unique string
   *
   * @param mixed (array)
   * @return string
   */
  function arrayToUniqueString($array)
  {
    return md5(print_r($array, true));
  }

  /**
   * Takes an array and escapes all values for display as html
   *
   * @param array The array to clean
   * @param boolean Should we escape objects which aren't stdClass
   */
  function clean_array($array, $exclude_non_stdclass = true)
  {
    $temp = array();
    $CI = &get_instance();
    $CI->load->helper('encoding');
    $CI->load->model('BaseModel');

    if(!$exclude_non_stdclass && get_class($array) != 'stdClass')
      return $array;
    else if (is_object($array))
      return clean_object($array, $exclude_non_stdclass);

    foreach($array as $key => $value)
    {
      if($exclude_non_stdclass && $value instanceof BaseModel)
        continue;
      else if(empty($value))
        continue;
      else if(is_array($value))
      {
        $array[$key] = clean_array($value, $exclude_non_stdclass);
      }
      else if(is_object($value))
      {
        $array[$key] = clean_object($value, $exclude_non_stdclass);
      }
      else
        if(defined('ENT_SUBSTITUTE')) // PHP 5.4
          $array[$key] = htmlentities($value, ENT_SUBSTITUTE|ENT_QUOTES, "UTF-8", false);
        else
          $array[$key] = htmlentities($value, ENT_QUOTES, "UTF-8", false);
    }
    return $array;
  }

  /**
   * Takes an object and escapes all properties for display as html
   *
   * @param object The object to clean
   * @param boolean Should we escape objects which aren't stdClass
   */
  function clean_object($object, $exclude_non_stdclass = true)
  {
    $CI = &get_instance();
    $CI->load->helper('encoding');
    $CI->load->model('BaseModel');

    if($exclude_non_stdclass && get_class($object) != 'stdClass')
      return $object;
    else if (is_array($object))
      return clean_array($object, $exclude_non_stdclass);

    $array = get_object_vars($object);
    foreach($array as $key => $value)
    {
      if(!$exclude_non_stdclass && $value instanceof BaseModel)
        continue;
      else if(empty($value))
        continue;
      else if(is_array($value))
      {
        $object->$key = clean_array($value, $exclude_non_stdclass);
      }
      else if(is_object($value))
      {
        $object->$key = clean_object($value, $exclude_non_stdclass);
      }
      else
      {
        if(defined('ENT_SUBSTITUTE')) // PHP 5.4
          $object->$key = htmlentities($value, ENT_SUBSTITUTE|ENT_QUOTES, "UTF-8", false);
        else
          $object->$key = htmlentities($value, ENT_QUOTES, "UTF-8", false);

      }
    }

    return $object;
  }
?>
