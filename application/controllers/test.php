<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Test extends CI_Controller {

  function __construct()
  {
    parent::__construct();
  }

  function xmpp()
  {
    $this->load->helper('form');

    header('Access-Control-Allow-Origin: *');

    $data['view'] = 'test/xmpp';
    $data['page'] = 'xmpp';
    $data['page_title'] = 'XMPP Test Page';
    $data['page_description'] = '';
    $data['assets'] = get_assets('test/xmpp');
    $data['sidebar'] = '';

    $data['IncludeSessionID'] = true;

    $this->load->view('includes/main', $data);
  }

}
