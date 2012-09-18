<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * output $data into the buffer-output view
 *
 * @param string
 */
function view_buffer_output($data)
{
  $ci = &get_instance();
  $ci->load->view('buffer-output', array('data' => $data));
}
