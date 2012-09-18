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

/**
 * output $data into the json-response view
 *
 * @param object
 * @param int
 */
function view_json_response($data, $options = 0)
{
  $ci = &get_instance();
  $ci->load->view('json-response', array('data' => json_encode($data, $options)));
}
