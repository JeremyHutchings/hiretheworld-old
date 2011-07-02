<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
  
  function to_array($object)
  {
    $return = arra();
    foreach( $object as $key=>$value )
      $return[$key] = $value;
    return $return; 
  }

  function get_array_key($array,$value)
  {
    foreach( $array as $key=>$val )
    {
      if( $value == $val )
        return $key;
    } 
    return false;
  }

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

 function get_array_value($haystack,$keys)
 {
    foreach( $keys as $key )
      $haystack = $haystack[$key]; 
    return $haystack;
 }

  function toList($array)
  {
    $comma = '';
    $list = '';
    foreach($array as $cell)
    {
      $list .=$comma.$cell;
      $comma = ',';
    }
    return $list;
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
  
?>
