<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

function page_text($data, $name, $mode = "show", $type = "input")
{
  $ci = &get_instance();
  $ci->load->helper('form');

  switch ($mode) { 
    case 'edit':
       echo form_label($name, $name);
       switch ($type) {
         case 'textarea':
           echo form_textarea('page_text['.$name.']', (empty($data[$name]) ? '' : $data[$name]), 'id='.$name);
           break;
         
         default:
           echo form_input('page_text['.$name.']', (empty($data[$name]) ? '' : $data[$name]), 'id='.$name);
           break;
       }
       break; 
    default:
      echo (empty($data[$name]) ? '' : $data[$name]);
      break;
  }
}