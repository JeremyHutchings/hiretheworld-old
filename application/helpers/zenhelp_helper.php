<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * creates a help question mark element
 *
 * $id is suffixed with '-help' (unless it is already suffixed with
 * '-help').
 *
 * Includes a transform for '"' to &quot; for $title.
 *
 * @param string
 * @param string
 * @access public
 * @return string
 */
function zenhelp($id, $title)
{
  $id = (preg_match('/-help/', $id)) ? $id : $id . '-help';
  $title = preg_replace('/"/', '&quot;', $title);

  return "<a href=\"#\" id=\"$id\" class=\"zenhelp\" title=\"$title\"></a>";
}
