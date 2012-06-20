#!/usr/bin/php
<?php
  /**
   * Run all the files in the sql subdirectory
   * - a backup file is created in the ~/db.dumps directory
   * - files are run in alphabetical order
   * - file names must NOT contain a '.' UNLESS
   *   - it comes just before the sql extension OR
   *   - it is an environment-specific file
   *
   * Currently recognized environment names are:
   * - local
   * - test
   * - dev
   * - stage
   * - prod
   * - manual (* never run automatically)
   *
   * The default name is 'local'.  To use this script on other
   * environments, supply the name as the first argument: e.g.
   *   db_upgrade_from_production.php dev
   *
   * If a second argument is provided, that will be used as the suffix
   * to the database name.
   *
   * Options are given in the form opt_name=opt_value, and may be given
   * in any order.  Recognized options are:
   * - alt=xxx (same as second argument)
   * - backup=yes|no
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
   *
   * -------------------------------------------------------------------
   *
   * After the sql files in a branch have been run on production, delete
   * the sql files from the branch.  Merge the deletions to master, and
   * then to production to prevent the sql files from being used again.
   */

  // restrict access to cli invocation only
  // - when we are on a server, we have a REQUEST_URI
  if (isset($_SERVER['REQUEST_URI']))
  {
    exit();
  }

  //////////////////////////////////////////////////////////////////////

  $environment = '';
  $alt = '';

  $params = array(
    'backup' => 'yes',
  );

  foreach ($argv as $index => $value)
  {
    if ($index)
    {
      if (preg_match('/^([^=]+)=(.+)$/', $value, $matches))
      {
        // handle parameters
        $pkey = $matches[1];
        $pvalue = $matches[2];

        if ($pkey == 'alt')
        {
          define('DEV_DB_SUFFIX', $pvalue);
        }
        elseif (array_key_exists($pkey, $params))
        {
          $params[$pkey] = $pvalue;
        }

      }
      else
      {
        // handle original arguments for backward compatiblity
        if (empty($environment))
        {
          $environment = $value;
        }
        elseif (empty($alt))
        {
          $alt = $value;
        }

      }

    }

  }

  // get and verify environment name
  switch ($environment)
  {
    case 'dev' :
    case 'stage' :
    case 'prod' :
    case 'local_test' :
      break;
    default :
      $environment = 'local';
  }

  if ((!empty($alt)) && (!defined('DEV_DB_SUFFIX')))
  {
    define('DEV_DB_SUFFIX', $argv[2]);
  }

  $params = (object)$params;

  echo "using environment $environment $alt\n";

  // sql directory
  $sql_dir = 'sql';
  $done_dir = 'sql/done';

  // backup directory
  $backup_dir = "db.dumps";

  // application directory
  $app_dir = '../application';

  // mysql binary
  $MYSQL = 'mysql';
  $MYSQLDUMP = 'mysqldump';

  // mkdir binary
  $MKDIR = 'mkdir';

  // bzip2 binary
  $BZIP = 'nice -n19 ';
  $BZIP .= (file_exists('/usr/bin/pbzip2')) ? '/usr/bin/pbzip2' : 'bzip2';

  // extra setup
  define('BASEPATH', 'dummy');
  define('ENVIRONMENT', 'dummy');

  // find out where this script is run from, and update directories
  // relative to the location of the script.

  $script_path = dirname(realpath($argv[0]));

  $sql_dir = "$script_path/$sql_dir";
  $done_dir = "$script_path/$done_dir";
  $app_dir = "$script_path/$app_dir";

  //////////////////////////////////////////////////////////////////////

  // get database login credentials
  require_once("$app_dir/config/database.php");

  $db_creds = $db[$environment];
  $db_database = $db_creds['database'];
  $db_hostname = $db_creds['hostname'];
  $db_username = $db_creds['username'];
  $db_password = $db_creds['password'];

  $db_hostname = '-h' . $db_hostname;

  // local mysql login
  $MYSQL_LOGIN = "-u'$db_username'";
  if ($db_password != '' )
  {
    $MYSQL_LOGIN .= " -p'$db_password'";
  }

  // backup database before running .sql scripts
  if ($params->backup == 'yes')
  {
    $HOME = getenv("HOME");
    if ($HOME)
    {
      $backup_dir = "$HOME/$backup_dir";
      if (!is_dir($backup_dir))
      {
        mkdir($backup_dir);
      }

      $backup_file = "$backup_dir/" . date("Ymd_Hi") . "_{$db_database}.sql.bz2";
      system("$MYSQLDUMP $MYSQL_LOGIN --force --single-transaction $db_database | perl -pe 's/^\/\*!50013 DEFINER.+\*\///' | $BZIP > $backup_file");
      echo "backed up database $db_database into $backup_file\n";
    }

  }

  // db command to run
  $db_cmd = "$MYSQL $MYSQL_LOGIN $db_hostname $db_database";

  // glob all the .sql files in the sql subdirectory
  $files = scandir($sql_dir);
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

      $file_path = "$sql_dir/$file";
      echo "running $file_path: ";
      $output = `$db_cmd < $file_path 2>&1`;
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
          $done_file_path = "$done_dir/$file";
          rename($file_path, $done_file_path);
        }

        echo "OK\n";
      }

    }

  }

  // done
  echo "done\n";
?>