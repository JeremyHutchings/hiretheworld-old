<?php
/**
 * the Expert Rating controller
 *
 * Manages Expert Rating integration features
 *
 * @package application
 * @subpackage controllers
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
    
  }

} // class Expert
