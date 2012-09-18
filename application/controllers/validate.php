<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Validate extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
  }

  function password( $password = null )
  {
    if( empty( $password ) )
      $password = $this->input->get('password');

    if( md5($password) == $this->auth_user->password )
      $data['data'] = true;
    else
      $data['data'] = false ;
    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response', $data);
  }

  function securityAnswer()
  {
    if( $this->auth_user->needsPassword() && $this->auth_user->securityQuestion()->exists() )
    {
      if( md5($this->input->get('answer')) == $this->auth_user->securityQuestion()->answer )
        $data['data'] = true;
      else
        $data['data'] = false ;
      $data['data'] = json_encode($data['data']);
      $this->load->view('ajax-response', $data);
    }
    // If the users's answer to security quesion is his
    // password, then validate his password instead
    else
      self::password( $this->input->get('answer') );
  }

  function loggedIn()
  {
    if( !$this->auth_user->loggedIn() )
    {
      $this->session->set_usermsg(9, 'Please log in first.');
    }

    $data = $this->auth_user->loggedIn();
    $this->load->view('buffer-output', array('data' => $data));
  }

  function unique($type, $current_value = false)
  {
    $data['data'] = false;
    if( is_numeric( $current_value ) )
      $this->db->where( "id !=", $current_value);
    elseif( $current_value == 'current_user' and $this->auth_user->loggedIn() )
      $this->db->where('id !=', $this->auth_user->id );

    switch($type)
    {
      case 'user_name':
        if( $this->db->where( "user_name = '".$this->input->get('user_name')."'" )->from('users')->get()->num_rows() == 0 )
          $data['data'] = true;
      break;
      case 'email_address':
        $this->load->library('form_validation');

        if( !$email = $this->input->get('email_address') )
          $email = $this->input->get('email');
        if( !$this->db->where( "email_address = '".$email."' and id != ".(int)$this->auth_user->id )->from('users')->get()->num_rows() == 0 )
          $data['data'] = 'This email address is in use. If you own this address, please <a href="'.site_url('users/login').'"><strong>log in</strong></a> to continue';
        elseif( !$this->form_validation->email( $email ) )
          $data['data'] = 'Invalid email address. Make sure the spelling is correct';
        else
          $data['data'] = true;
      break;
      case 'promo_code':
        if( $this->db->where('code', $this->input->get('code'))->get('promo_codes')->num_rows() == 0 )
          $data['data'] = true;
      break;
    }
    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response', $data);
  }

  function username($current_user = false)
  {
    //preg_match("|^[a-z 0-9 \.\:\_\-]*[a-z0-9]+[a-z 0-9 \.\:\_\-]*$|i", $user_name);
    $user_name = $this->input->get('user_name');
    $permitted_chars = 'a-z0-9';
    $extra_chars = '._-';
    if ( preg_match("|^[".str_replace(array('\\-', '\-'), '-', preg_quote($permitted_chars, '-').preg_quote($extra_chars, '-'))."]+$|i", $user_name) )
    {
      if ( !preg_match("|^[".str_replace(array('\\-', '\-'), '-', preg_quote($permitted_chars, '-').preg_quote($extra_chars, '-'))."]*[".str_replace(array('\\-', '\-'), '-', preg_quote($permitted_chars, '-'))."]+[".str_replace(array('\\-', '\-'), '-', preg_quote($permitted_chars, '-').preg_quote($extra_chars, '-'))."]*$|i", $user_name) )
        $data['data'] = 'Username must contain at least one letter or number';
      else
      {
        if( $current_user == true and $this->auth_user->loggedIn() )
          $this->db->where('user_id !=', $this->auth_user->id);
        if( $this->db->where('user_name', $user_name)->from('users_aliases')->get()->num_rows() == 0 )
          $data['data'] = true;
        else
          $data['data'] = 'This username is already taken';
      }

    }
    else
      $data['data'] = 'Please use letters, numbers, dots, dashes and underscores only.';
    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response', $data);
  }

  function requiresEmail($withdrawal_method)
  {
    $data = true;
    $this->load->model('withdrawalmethod', 'withdrawalMethod', true);
    foreach( withdrawalMethod::$_TYPES as $method )
    {
      if( $method['name'] == 'Western Union' and $withdrawal_method == $method['type'] )
        $data = false;
    }

    $this->load->view('buffer-output', array('data' => $data));
  }

  function emailExists()
  {
    $this->load->model('fr_user', 'user', true);
    if( $this->user->db->where( array('email_address'=>$this->input->get('email_address')))->get('users')->num_rows() == 1 )
      $data['data'] = true;
    else
      $data['data'] = false;
    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response', $data);
  }

  function characters($type)
  {
    $value = $this->input->get('value');
    switch($type)
    {
      case 'letter':
        $permitted_chars = 'a-z ';
        if ( preg_match("|^[".str_replace(array('\\-', '\-'), '-', preg_quote($permitted_chars, '-'))."]+$|i", $value) )
          $data['data'] = true;
        else
          $data['data'] = false;
      break;
    }
    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response', $data);
  }

  function active_promo_domain_exists()
  {
    $data['data'] = false;
    $this->load->model('promocode', 'promoCode', true);
    $this->promoCode->readByDomain( $this->input->get('domain') );
    if( !$this->promoCode->exists() )
       $data['data'] = true;

    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response', $data);
  }

  /**
   * Filter name
   * - must not contain '#', '$', '%', '/', or '?'.
   * - must be between 1 and 60 characters.
   */
  function filterName()
  {
    $data['data'] = false;
    if ($this->auth_user->exists())
    {
      $filterName = trim($this->input->get('filter_name'));
      $length = strlen($filterName);

      if ($length == 0)
      {
        $data['data'] = "a filter may not be blank";
      }
      elseif ($length > 60)
      {
        $data['data'] = "a filter must contain less than 60 characters";
      }
      elseif (preg_match('/[#$%\/\?]/', $filterName))
      {
        $data['data'] = "a filter may not contain the following characters: '#,$,%,/,?'";
      }
      elseif ($this->db->get_where('users_filters', array('user_id' => $this->auth_user->id, 'name' => $filterName))->num_rows > 0)
      {
        $filterId = $this->input->get('filter_id');
        if ((!empty($filterId)) && ($this->db->get_where('users_filters', array('id' => $filterId, 'name' => $filterName))->num_rows > 0))
        {
          // ok if the name is the same as what it already is
          $data['data'] = true;
        }
        else
        {
          $data['data'] = "a filter with this name already exists";
        }

      }
      else
      {
        $data['data'] = true;
      }

    }

    $data['data'] = json_encode($data['data']);
    $this->load->view('ajax-response', $data);
  }

}
