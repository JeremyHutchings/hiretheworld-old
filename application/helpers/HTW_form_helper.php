<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

  function prepare_for_dropdown($array_of_objects,$name_field=NULL,$value_field=NULL,$default_label='Select One ...',$default_value='')
  {
    $array = array($default_value=>$default_label);
    if( is_null($name_field) )
      return $array+$array_of_objects;
    else
    {
      foreach( $array_of_objects as $object )
      {
				if( is_array($name_field) )
				{
					$name_array = $name_field;
					for($i=1; $i<count($name_array); $i++)
						$name_array[0] = str_replace('$'.$i, $object->$name_array[$i], $name_array[0]);
					if( is_object($object) )
          	$array[$object->$value_field] = $name_array[0];
        	elseif( is_array($object) )
          	$array[$object[$value_field]] = $name_array[0];
				}
				
        else if( is_array($object))
          $array[$object[$value_field]] = $object[$name_field];
        else if( is_object($object))
				{
          $array[$object->$value_field] = $object->$name_field;
				}
      }
      return $array; 
    }
  }

if ( ! function_exists('set_value'))
{
	function set_value($field = '', $default = '')
	{
		if (FALSE === ($OBJ =& _get_validation_object()))
		{
			$ci = & get_instance();
			$session_field = $ci->session->flashdata('form_field_'.$field);
			if ( ! isset($_POST[$field]) and ! $session_field )
			{
				return $default;
			}
			elseif( isset($_POST[$field] ) )
				return form_prep($_POST[$field], $field);
			return form_prep($session_field);
		}
		return form_prep($OBJ->set_value($field, $default), $field);
	}

  function checked($value,$values)
  {
    while(is_array($values))
    {
       
    }
  }
}

function ordinal($n)
{
  $rem = $n%10;
  if ($rem === 1 && $n !== 11) {
    $str = $n.'st';
  } else if ($rem === 2 && $n !== 12) {
    $str =  $n.'nd';
  } else if ($rem === 3 && $n !== 13) {
    $str =  $n.'rd';
  } else {
    $str =  $n.'th';
  }
  return $str;
}