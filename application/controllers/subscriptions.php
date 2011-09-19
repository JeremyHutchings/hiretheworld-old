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
class Subscriptions extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model(array('Subscription', 'SystemLog'));
  }

  public function index()
  {
    echo "<pre>";

    $r = $this->Subscription->runPendingSubscriptions();
    print_r($r);

    foreach ($r as $entry)
    {
      $logObj = $this->SystemLog->populate((array)$entry, true, true);
      print_r($logObj);
    }

  }

  /**
   * add a new subscription
   *
   * see documentation for Subscription::add
   */
  public function add($objectClass, $messageType = 0, $objectKey = null)
  {
    if ($this->auth_user->loggedIn())
    {
      $this->Subscription->add($this->auth_user->id, $objectClass, $messageType, $objectKey);
    }

  }

  /**
   * modify existing subscription
   *
   * see documentation for Subscription::modify
   */
  public function modify($objectClass, $messageType = 0, $objectKey = null)
  {
    if ($this->auth_user->loggedIn())
    {
      $this->Subscription->modify($this->auth_user->id, $objectClass, $messageType, $objectKey);
    }

  }

  /**
   * delete existing subscription
   *
   * see documentation for Subscription::remove
   */
  public function remove($id)
  {
    if ($this->auth_user->loggedIn())
    {
      $this->Subscription->remove($id, $this->auth_user->id);
    }

  }

}
