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
  if (empty($id))
  {
    $id = '';
  }
  else
  {
    $id = (preg_match('/-help/', $id)) ? $id : $id . '-help';
    $id = " id=\"$id\"";
  }

  $title = preg_replace('/"/', '&quot;', $title);

  return "<a href=\"#\"$id class=\"zenhelp\" title=\"$title\"></a>";
}
