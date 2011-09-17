<?php
/**
 * the Subscriptions controller
 *
 * test controller for subscriptions
 *
 * - create a couple of new jobs (or contests)
 * - manually create a new subscription and populate it with
 *   - object type = 100
 *   - object key = id of an active filter
 *   - message type = 50004
 *
 * @package HTW
 * @subpackage Test
 */
class Subscription extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model(array('Subscriptions', 'SystemLog'));
  }

  function index()
  {
    echo "<pre>";

    $r = $this->Subscriptions->runPendingSubscriptions();
    print_r($r);

    foreach ($r as $entry)
    {
      $logObj = $this->SystemLog->populate((array)$entry, true, true);
      print_r($logObj);
    }

  }

}
