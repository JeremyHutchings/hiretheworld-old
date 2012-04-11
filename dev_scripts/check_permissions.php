#!/usr/bin/php
<?php
  /**
   * returns an error line for every directory that has the wrong
   * permissions (or ownership)
   */

  // restrict access to cli invocation only
  // - when we are on a server, we have a REQUEST_URI
  if (isset($_SERVER['REQUEST_URI']))
  {
    exit();
  }

  //////////////////////////////////////////////////////////////////////

  // find out where this script is run from, and check directories
  // relative to the location of the script.

  $script_path = dirname(realpath($argv[0]));
  $base_path = dirname($script_path);

  //////////////////////////////////////////////////////////////////////

  // http://php.net/manual/en/function.fileperms.php
  function strPermissions($perms)
  {
    if (($perms & 0xC000) == 0xC000)
    {
      // Socket
      $info = 's';
    }
    elseif (($perms & 0xA000) == 0xA000)
    {
      // Symbolic Link
      $info = 'l';
    }
    elseif (($perms & 0x8000) == 0x8000)
    {
      // Regular
      $info = '-';
    }
    elseif (($perms & 0x6000) == 0x6000)
    {
      // Block special
      $info = 'b';
    }
    elseif (($perms & 0x4000) == 0x4000)
    {
      // Directory
      $info = 'd';
    }
    elseif (($perms & 0x2000) == 0x2000)
    {
      // Character special
      $info = 'c';
    }
    elseif (($perms & 0x1000) == 0x1000)
    {
      // FIFO pipe
      $info = 'p';
    }
    else
    {
      // Unknown
      $info = 'u';
    }

    // Owner
    $info .= (($perms & 0x0100) ? 'r' : '-');
    $info .= (($perms & 0x0080) ? 'w' : '-');
    $info .= (($perms & 0x0040) ?
              (($perms & 0x0800) ? 's' : 'x' ) :
              (($perms & 0x0800) ? 'S' : '-'));

    // Group
    $info .= (($perms & 0x0020) ? 'r' : '-');
    $info .= (($perms & 0x0010) ? 'w' : '-');
    $info .= (($perms & 0x0008) ?
              (($perms & 0x0400) ? 's' : 'x' ) :
              (($perms & 0x0400) ? 'S' : '-'));

    // World
    $info .= (($perms & 0x0004) ? 'r' : '-');
    $info .= (($perms & 0x0002) ? 'w' : '-');
    $info .= (($perms & 0x0001) ?
              (($perms & 0x0200) ? 't' : 'x' ) :
              (($perms & 0x0200) ? 'T' : '-'));

    return $info;
  }

  // return failed elements in array
  function checkPermissions($target, $subdirs)
  {
    global $base_path;

    $failed = array();

    $subdirs = explode(' ', $subdirs);
    foreach ($subdirs as $subdir)
    {
      $file_path = "$base_path/$target/$subdir";
      if (file_exists($file_path))
      {
        $permissions = strPermissions(fileperms($file_path));
        $userinfo = posix_getpwuid(fileowner($file_path));
        $username = $userinfo['name'];

        if (($username != 'www-data') || (!preg_match('/^drwx/', $permissions)))
        {
          $failed[] = "$permissions, $username: $file_path";
        }

      }
      else
      {
        $failed[] = "DELETED: $file_path";
      }

    }

    return $failed;
  }

  $failed = array();

  # app upload
  $failed = array_merge($failed, checkPermissions("application", "tmp"));

  # sitemap generation
  $failed = array_merge($failed, checkPermissions(".", "sitemaps"));

  # marketing images
  $failed = array_merge($failed, checkPermissions("mkt", "images"));

  # marketing credibility numbers
  $failed = array_merge($failed, checkPermissions("mkt", "static"));

  # marketing credibility numbers
  $failed = array_merge($failed, checkPermissions("dev_scripts/mkt", "landing-pages"));

  # blog
  $failed = array_merge($failed, checkPermissions("mkt/blog/wp-content/", "uploads"));

  # forum
  $failed = array_merge($failed, checkPermissions("forum", "cache conf uploads"));

  if (count($failed))
  {
    echo "permission check failed on the following paths:\n  - ";
    echo implode("\n  - ", $failed);
    echo "\nrun dev_scripts/set_permissions.sh\n";
  }
?>
