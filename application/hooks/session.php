<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * flush writes to session table if session is in batch_write mode
 */
function flushSessionUpdates()
{
  $ci = &get_instance();

  if ($ci->session->sess_use_database && isset($ci->session->batch_write) && $ci->session->batch_write && $ci->session->batch_write_dirty)
  {
    $ci->session->batch_write = false;
    $ci->session->sess_write();
  }

}
