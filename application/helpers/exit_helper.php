<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * exit, but clean up as much as we can before calling exit();
 *
 * Optional parameter $status is pased onto the exit() call so that this
 * method follows the same semantics as the system exit call.
 *
 * If $all_hooks is true, then include the display and cache override
 * hooks.
 *
 * @param int|string
 * @param bool
 */
function exit_cleanup($status = null, $all_hooks = false)
{
  // do whatever cleanup we need to do
  // - call post hooks
  $hooks = &load_class('Hooks');

  $hooks->call_hook('post_controller');

  if ($all_hooks)
  {
    $hooks->call_hook('display_override');
    $hooks->call_hook('cache_override');
  }

  $hooks->call_hook('post_system');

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
