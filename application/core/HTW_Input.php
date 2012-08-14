<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class HTW_Input extends CI_Input {

  function HTW_Input()
  {
    parent::__construct();
  }

  /**
   * modification of code igniter post function to retain post data
   * even across a redirect
   *
   * if post is called without any parameters, conform to codeigniter 2
   * semantics and return the entire post array
   *
   * @access public
   * @param  string
   * @param  bool
   * @return string | array
   */
  function post($index = NULL, $xss_clean = false)
  {
    // Check if a field has been provided
    if ($index === NULL && ! empty($_POST))
    {
      $post = array();

      // Loop through the full _POST array and return it
      foreach (array_keys($_POST) as $key)
      {
        $post[$key] = $this->_fetch_from_array($_POST, $key, $xss_clean);
      }
      return $post;
    }

    $return = $this->_fetch_from_array($_POST, $index, $xss_clean);
    $ci = &get_instance();
    $ci->session->set_flashdata('form_field_'.$index, $return);

    return $return;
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
