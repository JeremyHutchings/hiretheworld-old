#!/usr/bin/php
<?
  /**
   * Run all the files in the sql subdirectory
   * - files are run in alphabetical order
   * - file names must NOT contain a '.' UNLESS
   *   - it comes just before the sql extension OR
   *   - it is a environment-specific file
   *
   * Currently recognized environment names are:
   * - local
   * - dev
   * - stage
   * - prod
   *
   * The default name is 'local'.  To use this script on other
   * environments, supply the name as the first argument: e.g.
   *   db_upgrade_from_production.php dev
   *
   * The files in the sql subdirectory are moved to the 'sql/done'
   * subdirectory after they are run - only on the 'prod' environment.
   * These files may be deleted from the 'sql/done' directory after a
   * new revision of the production branch is deployed on live.
   *
   * Suggested names for .sql files are the same name as the branch, but
   * with _<number> suffixes if there are more than one (these will be
   * run in order).  i.e. <branch>_<number>.sql
   *
   * Note that with the current environment names, the bare .sql
   * extension will always run last.  If it needs to run in a different
   * order, use the suggested _<number> suffix form.
   */

  // restrict access to cli invocation only
  // - when we are on a server, we have a REQUEST_URI
  if (isset($_SERVER['REQUEST_URI']))
  {
    exit();
  }

  //////////////////////////////////////////////////////////////////////

  // get and verify environment name
  $environment = (isset($argv[1])) ? $argv[1] : 'local';
  switch ($environment)
  {
    case 'dev' :
    case 'stage' :
    case 'prod' :
      break;
    default :
      $environment = 'local';
  }

  echo "using environment $environment\n";

  // sql directory
  $sqldir = './sql';
  $donedir = './sql/done';

  // application directory
  $appdir = '../application';

  // mysql binary
  $MYSQL = 'mysql';

  // extra setup
  define('BASEPATH', 'dummy');
  define('ENVIRONMENT', 'dummy');

  //////////////////////////////////////////////////////////////////////

  // get database login credentials
  require_once("$appdir/config/database.php");

  $db_creds = $db[$environment];
  $db_database = $db_creds['database'];
  $db_hostname = $db_creds['hostname'];
  $db_username = $db_creds['username'];
  $db_password = $db_creds['password'];

  $db_hostname = '-h' . $db_hostname;
  $db_username = '-u' . $db_username;
  $db_password = ($db_password == '') ? '' : '-p' . $db_password;

  $db_cmd = "$MYSQL $db_hostname $db_username $db_password $db_database";

  // glob all the .sql files in the sql subdirectory
  $files = scandir($sqldir);
  sort($files);
  foreach ($files as $file)
  {
    if (preg_match('/\.sql/', $file))
    {
      if (preg_match('/\.([^\.]+)\.sql/', $file, $matches) && ($environment != $matches[1]))
      {
        // skip files that are not our environment
        continue;
      }

      $filepath = "$sqldir/$file";
      echo "running $filepath: ";
      $output = `$db_cmd < $filepath 2>&1`;
      if (preg_match('/^ERROR\s(\d+)/', $output, $matches))
      {
        $error = $matches[1];
        echo "FAILED with ERROR $error\n\nError output...\n\n$output\n";
        exit();
      }
      else
      {
        if ($environment == 'prod')
        {
          $done_filepath = "$donedir/$file";
          rename($filepath, $done_filepath);
        }

        echo "OK\n";
      }

    }

  }

  // done
  echo "done\n";
?>