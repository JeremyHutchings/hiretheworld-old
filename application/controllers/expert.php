<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the Expert Rating controller
 *
 * Manages Expert Rating integration features
 *
 * @package Application
 * @subpackage Controllers
 */
class Expert extends CI_Controller
{
  function __construct()
  {
    parent::__construct();
    $this->config->setSite( 'hiretheworld' );
    $this->load->library( 'expert_rating' );
  } // __construct

  public function listTests()
  {
    //header("Content-Type: text/xml");
    echo "<pre>";
    print_r($this->expert_rating->requestTestList());
    exit;
  }

  public function generateTestTicket($testId)
  {
    $this->load->helper('expert_rating');

    $returnURL = site_url('api/response');

    // partner id isn't needed here anymore (except for debug view)
    $data = $this->config->item('expert_rating');
    $partner_id = $data['partner_id'];

    $data = array(
      'partnerId' => $partner_id,
      'ticket' => expert_rating_encode($this->auth_user->id, $testId, $returnURL)
    );

    $this->load->view('expert/test-list', $data);
  }

} // class Expert
