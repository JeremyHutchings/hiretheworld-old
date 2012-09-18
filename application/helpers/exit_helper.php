<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * exit, but clean up as much as we can before calling exit();
 *
 * Optional parameter $status is pased onto the exit() call so that this
 * method follows the same semantics as the system exit call.
 *
 * @param int|string
 */
function exit_cleanup($status = null)
{
  // do whatever cleanup we need to do
  exit_flushSessionUpdates();

  // call system exit
  if (is_int($status) || is_string($status))
  {
    exit($status);
  }
  else
  {
    exit;
  }

}

/**
 * cleanup function called by post hook
 */
function exit_flushSessionUpdates()
{
  $ci = &get_instance();

  if ($ci->session->sess_use_database && isset($ci->session->batch_write) && $ci->session->batch_write)
  {
    $ci->session->batch_write = false;
    $ci->session->sess_write();
  }

}
