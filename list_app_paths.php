<?php
  // List all the paths that go into the application.  This will be
  // everything that apache serves directly, as well as everything
  // that codeigniter handles in a controller
  //
  // Intended usage is from the command line:
  // php list_app_paths.php > app_paths.php
  //
  // This should be done whenever a directory, controller, or custom
  // route is modified, added, or removed.
  //
  // Directory exclusions are case-insensitive, so we transform
  // everything into lowercase.

  // restrict access to cli invocation only
  // - when we are on a server, we have a REQUEST_URI
  if (isset($_SERVER['REQUEST_URI']))
  {
    exit();
  }

  // application directory
  $appdir = './application';

  //////////////////////////////////////////////////////////////////////

  // stores list of application directories
  // - stored in array keys for faster lookup
  $appdirs = array();

  // read top level directory
  // - include all files (not only directories) because marketing
  //   cannot use those names
  $files = scandir('.');
  foreach ($files as $file)
  {
    $key = trim(strtolower($file));
    if ($key != '')
    {
      $appdirs[$key] = true;
    }

  }

  // read names of controllers
  $files = scandir("$appdir/controllers");
  foreach ($files as $file)
  {
    // force excluded files
    switch ($file)
    {
      case 'index.html';
        continue 2;
    }

    $path_parts = pathinfo($file);
    $basename = $path_parts['filename'];

    $key = trim(strtolower($basename));
    if ($key != '')
    {
      $appdirs[$key] = true;
    }

  }

  // read config from routes
  define('BASEPATH', 'dummy');
  include("$appdir/config/routes.php");

  foreach ($route as $file => $mapped)
  {
    // we only care about $file, and not about $mapped
    $parts = preg_split('/[\/\\\]/', $file);

    $key = trim(strtolower($parts[0]));
    if ($key != '')
    {
      $appdirs[$key] = true;
    }

  }

  // exclude ., and ..
  unset($appdirs['.']);
  unset($appdirs['..']);

  // Dump out the application directories in a form that php can
  // eventually understand.  We output the application directories as
  // keys so that lookups can be done faster (using isset).

  ksort($appdirs);

  echo "<?php\n";

  foreach ($appdirs as $key => $value)
  {
    echo "\$appdirs['$key'] = 1;\n";
  }

  echo "?>";
?>