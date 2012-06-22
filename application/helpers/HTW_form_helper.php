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

  // ------------------------------------------------------------------------

  /**
   * Form Value
   *
   * Grabs a value from the default CI set_value function otherwise from flash data 
   * for the specified field so you can re-populate an input field or textarea.
   *
   * @access  public
   * @param string
   * @return  mixed
   */
  if ( ! function_exists('set_value'))
  {
    function set_value($field = '', $default = '')
    {
      $CI = &get_instance();
      $val = CI_set_value($field);

      if($val == '')
      {
        $flashpost = $CI->session->flashdata('flash_POST');
        if(isset($flashpost[$field]))
        {
          $val = $flashpost[$field];
        }
        else
        {
          $val = $default;
        }
      }
      return $val;
    }

  	function CI_set_value($field = '', $default = '')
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
  }

  function checked($value,$values)
  {
    while(is_array($values))
    {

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

//same as default form_dropdown except it will disable every item with a key '-' to create a separator, used for country dropdowns
function form_dropdown_with_separator($name = '', $options = array(), $selected = array(), $extra = '')
  {
    if ( ! is_array($selected))
    {
      $selected = array($selected);
    }

    // If no selected state was submitted we will attempt to set it automatically
    if (count($selected) === 0)
    {
      // If the form name appears in the $_POST array we have a winner!
      if (isset($_POST[$name]))
      {
        $selected = array($_POST[$name]);
      }
    }

    if ($extra != '') $extra = ' '.$extra;

    $multiple = (count($selected) > 1 && strpos($extra, 'multiple') === FALSE) ? ' multiple="multiple"' : '';

    $form = '<select name="'.$name.'"'.$extra.$multiple.">\n";

    foreach ($options as $key => $val)
    {
      $key = (string) $key;

      if (is_array($val) && ! empty($val))
      {
        $form .= '<optgroup label="'.$key.'">'."\n";

        foreach ($val as $optgroup_key => $optgroup_val)
        {
          $sel = (in_array($optgroup_key, $selected)) ? ' selected="selected"' : '';

          $form .= '<option value="'.$optgroup_key.'"'.$sel.($key=='-' ? ' disabled="disabled"' : '').'>'.(string) $optgroup_val."</option>\n";
        }

        $form .= '</optgroup>'."\n";
      }
      else
      {
        $sel = (in_array($key, $selected)) ? ' selected="selected"' : '';

        $form .= '<option value="'.$key.'"'.$sel.($key=='-' ? ' disabled="disabled"' : '').'>'.(string) $val."</option>\n";
      }
    }

    $form .= '</select>';

    return $form;
  }
