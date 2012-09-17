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
