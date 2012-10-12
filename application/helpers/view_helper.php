<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * output $data into the buffer-output view
 *
 * @param string
 */
function view_raw_response($data)
{
  $ci = &get_instance();
  $ci->load->view('raw-response', array('data' => $data));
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

/**
 * output $data into CSV format
 *
 * If $header is true, output a header of field names as the first row.
 * If $filename is provided, set content-disposition to $filename.
 *
 * @param array
 * @param bool
 * @param string
 */
function view_csv_response($data, $header = false, $filename = null)
{
  $ci = &get_instance();
  $ci->load->helper('csv');
  $ci->load->view('csv-response', array('data' => $data, 'header' => $header, 'filename' => $filename));
}
