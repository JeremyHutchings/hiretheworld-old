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

/**
 * output $data into a table
 *
 * Works like view_csv_response, but output into table instead of a csv
 * file.
 *
 * $extra is an array with the following supported keys:
 * - table-class
 * - header-class
 *
 * @param array
 * @param bool
 * @param array
 */
function view_table_response($data, $header = false, $extra = null)
{
  $ci = &get_instance();

  if ((!empty($data)) && is_array($data))
  {
    $ci->load->view('table-response', array('data' => $data, 'header' => $header, 'extra' => (empty($extra)) ? array() : $extra));
  }

}

/**
 * output $data as either print_r or var_dump
 *
 * Use print_r if $method is false
 *
 * @param mixed
 * @param bool
 */
function view_debug_response($data, $method = false)
{
  if ($method)
  {
    ob_start();
    var_dump($data);
    $data = ob_get_clean();
  }
  else
  {
    $data = print_r($data, true);
  }

  $data = "\n<pre>\n" . $data . "\n</pre>\n";
  view_raw_response($data);
}

/**
 * output email as html response
 *
 * Same prameters as sendEmail, except $bcc is not used.
 */
function view_debug_email_response($data, $bcc = true)
{
  view_debug_response($data);

  $ci = &get_instance();
  $buffer = $ci->load->view('emails/email', $data, true);
  view_raw_response($buffer);
}
