<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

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
   * index an array of elements by using an element value as a key
   *
   * Overwrites on duplicate keys.
   *
   * @param array
   * @param string
   * @return array
   */
  function index_array_by_subelement($data, $subelement)
  {
    $ret = array();
    foreach ($data as $val)
    {
      if (is_object($val) && property_exists($val, $subelement) && (!is_null($val->$subelement)))
      {
        $ret[$val->$subelement] = $val;
      }
      elseif (is_array($val) && array_key_exists($subelement, $val) && (!is_null($val[$subelement])))
      {
        $ret[$val[$subelement]] = $val;
      }

    }

    return $ret;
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

    if (is_array($data) || is_object($data))
    {
      foreach ($data as $key => $val)
      {
        if (is_object($val) && property_exists($val, $subelement))
        {
          $ret[$key] = $val->$subelement;
        }
        elseif (is_array($val) && array_key_exists($subelement, $val))
        {
          $ret[$key] = $val[$subelement];
        }

      }

    }

    return $ret;
  }

  /**
   * create a key => value array by extracting fields from $data
   *
   * Works like a simplified version of prepare_for_dropdown.
   *
   * @param array $data
   * @param string $key_field
   * @param string $value_field
   * @return array
   */
  function extract_array_from_array($data, $key_field, $value_field)
  {
    $ret = array();

    if (is_array($data) || is_object($data))
    {
      foreach ($data as $val)
      {
        if (is_object($val) && property_exists($val, $key_field) && property_exists($val, $value_field))
        {
          $ret[$val->$key_field] = $val->$value_field;
        }
        elseif (is_array($val) && array_key_exists($key_field, $val) && array_key_exists($value_field, $val))
        {
          $ret[$val[$key_field]] = $val[$value_field];
        }

      }

    }

    return $ret;
  }

  /**
   * Build a property array that has an element for every key in
   * $key_list.  If the key does not exist in $data, assign the value
   * in $not_exist_value.  $data is an array of objects such as what is
   * returned by $ci->db->result().  $data gets passed into function
   * extract_array_from_array.
   *
   * If $key_list is an array, return an array, else return a scalar.
   *
   * @param mixed|array
   * @param array
   * @param string
   * @param string
   * @param mixed
   * @return mixed|array
   */
  function build_property_array_from_array($key_list, $data, $key_field, $value_field, $not_exist_value = false)
  {
    if (is_array($key_list))
    {
      $data = extract_array_from_array($data, $key_field, $value_field);

      $ret = array();
      foreach ($key_list as $key)
      {
        $ret[$key] = (isset($data[$key])) ? $data[$key] : $not_exist_value;
      }

      return $ret;
    }
    else
    {
      return (count($data)) ? $data[0]->$value_field : $not_exist_value;
    }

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
   */
  function prepare_array_for_view($array)
  {
    $ci = &get_instance();
    $ci->load->helper('encoding');

    if (is_object($array))
    {
      echo 'You passed in an object to prepare_array_for_view(). Please use prepare_object_for_view()';
      exit();
    }

    foreach($array as $key => $value)
    {
      if(empty($value))
        continue;
      elseif(is_array($value))
        $array[$key] = prepare_array_for_view($value);
      elseif(is_object($value))
        $array[$key] = prepare_object_for_view($value);
      else
        $array[$key] = _htmltransform($value);
    }
    return $array;
  }

  /**
   * Takes an object and escapes all properties for display as html
   *
   * @param object The object to clean
   */
  function prepare_object_for_view($object)
  {
    $ci = &get_instance();
    $ci->load->helper('encoding');
    $ci->load->model('HTMLEscapeWrapper');

    if (is_object($object) && $object instanceof BaseModel)
      return new HTMLEscapeWrapper($object);
    elseif(is_object($object) && get_class($object) != 'stdClass')
      return $object;
    elseif(is_array($object))
    {
      echo 'You passed in an array to prepare_object_for_view(). Please use prepare_array_for_view()';
      exit();
    }

    $array = get_object_vars($object);
    foreach($array as $key => $value)
    {
      if(empty($value))
        continue;
      elseif(is_array($value))
        $object->$key = prepare_array_for_view($value);
      elseif(is_object($value))
        $object->$key = prepare_object_for_view($value);
      else
        $object->$key = _htmltransform($value);
    }

    return $object;
  }

  /**
   * forces all the values in $arr to be integers
   *
   * @param array
   * @return array
   */
  function sanitize_integer_array($arr)
  {
    if (is_array($arr))
    {
      return
        array_map(function($v) {
          return (int)$v;
        }, $arr);
    }
    else
    {
      return array((int)$arr);
    }

  }

  /**
   * normalize the values in $arr to be between [0..1]
   *
   * $offset is a constant offset that is added to log(value).
   * log(value) is scaled out of $scale.  If log(value) is greater than
   * $scale, clamp to $scale.  $scale is adjusted according to $offset.
   *
   * @param array
   * @return array
   */
  function offset_log_normalize_numeric_array($arr, $offset = 0.20, $scale = 10)
  {
    if (is_array($arr))
    {
      return
        array_map(function($v) use ($offset, $scale) {
          $v = (float)$v;
          $log = ($v <= 0) ? 0 : log($v);
          $log = ($log < $scale) ? $log : $scale;

          return $offset + (($log / $scale) * (1 - $offset));
        }, $arr);
    }
    else
    {
      return normalize_numeric_array(array((float)$arr), $offset, $scale);
    }

  }
