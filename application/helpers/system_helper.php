<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * don't allow profiler to be enabled for production unless user has
 * admin
 */
function enable_profiler($state = true)
{
  $ci = &get_instance();

  if ((ENVIRONMENT == 'production') && (!$ci->auth_user->hasAdmin()))
  {
    return;
  }

  $ci->output->enable_profiler($state);
}

/**
 * recursively make directory including all required parents
 *
 * Return true on success.
 *
 * @param string
 * @return bool
 */
function mkdir_p($dirname)
{
  if (empty($dirname) || is_dir($dirname) || is_file($dirname))
  {
    return false;
  }

  return mkdir($dirname, 0777, true);
}

/**
 * prune directory and all unnecessary parents
 *
 * If $dirname is a file, remove the file, and run rmdir_p "recursively"
 * on the containing directory.
 *
 * Rely on rmdir behavior where it will return false if a directory
 * can't be removed.
 *
 * Return true if at least one element (either a file or directory) was
 * deleted.
 *
 * @param string
 * @return bool
 */
function rmdir_p($dirname)
{
  $ret = false;

  if (is_file($dirname))
  {
    $ret = unlink($dirname);
    $dirname = dirname($dirname);
  }

  $status = true;
  while ($status && (!empty($dirname)) && is_dir($dirname))
  {
    $status = @rmdir($dirname);
    $dirname = dirname($dirname);

    $ret |= $status;
  }

  return $ret;
}
