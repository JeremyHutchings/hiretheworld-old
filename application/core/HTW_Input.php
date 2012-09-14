<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class HTW_Input extends CI_Input {

  function HTW_Input()
  {
    parent::__construct();
  }

  /**
   * unorthodox method: modify post data
   *
   * @access public
   * @param  string
   * @param  string
   * @param  bool
   * @return void
   */
  function set_post($index, $value, $xss_clean = false)
  {
    $_POST[$index] = $value;

    // call post again to conform to our overridden post semantics
    $this->post($index, $xss_clean);
  }

  /**
   * unorthodox method: unset post data
   *
   * @access public
   * @param  string
   * @return void
   */
  function unset_post($index)
  {
    unset($_POST[$index]);

    // unset flashdata to conform to our overridden post semantics
    $ci = &get_instance();
    $ci->session->unset_flashdata('form_field_'.$index);
  }

}
