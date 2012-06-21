#!/usr/bin/php
<?
  // get raw mysqldump from live
  // - meant to be run in a cron job
  // - grab the new dumpfile into a temporary file and then do a delete
  //   and rename on the original file name

  // restrict access to cli invocation only
  // - when we are on a server, we have a REQUEST_URI
  if (isset($_SERVER['REQUEST_URI']))
  {
    exit();
  }

  //////////////////////////////////////////////////////////////////////

  $remote_group = 'prod';

  $script_path = dirname(realpath($argv[0]));
  $app_path = realpath("$script_path/../application");
  $configfile = "$app_path/config/database.php";

  $backup_dir = "db.dumps";

  $MYSQL = '/usr/bin/mysql';
  $MYSQLDUMP = '/usr/bin/mysqldump';

  // bzip2 binary
  $BZIP = 'nice -n19 ';
  $BZIP .= (file_exists('/usr/bin/pbzip2')) ? '/usr/bin/pbzip2' : 'bzip2';

  // bunzip2 binary
  $BUNZIP = 'nice -n19 ';
  $BUNZIP .= (file_exists('/usr/bin/pbzip2')) ? '/usr/bin/pbzip2 -d' : 'bunzip2';

  // mcrypt
  $MCRYPT = 'mcrypt --force -q -k htw';

  //////////////////////////////////////////////////////////////////////

  // get configuration values for both local and remote groups
  define('ENVIRONMENT', 'dummy');
  define('BASEPATH', 'dummy');
  require_once($configfile);

  $db_creds_remote = $db[$remote_group];
  $db_name_remote = $db_creds_remote['database'];

  $username_remote = $db_creds_remote['username'];
  $password_remote = $db_creds_remote['password'];

  // synchronize local database with data from remote database
  $tempfile = md5(time()) . '.sql.bz2.nc';
  $dumpfile = 'htw_live.sql.bz2.nc';

  system("ssh htw@hiretheworld.com \"/home/htw/public_html/hiretheworld.com/dev_scripts/mysqldump.php -u'$username_remote' -p'$password_remote' --force --single-transaction $db_name_remote | nice -n19 $BZIP\" | $BUNZIP | perl -pe 's/^\/\*!50013 DEFINER.+\*\///' | $BZIP | $MCRYPT > $tempfile");

  if (file_exists($dumpfile))
  {
    unlink($dumpfile);
  }

  rename($tempfile, $dumpfile);

  // synchronize local database with data from remote database
  // - fulldata version
  $tempfile = md5(time()) . '.full.sql.bz2.nc';
  $dumpfile = 'htw_live.full.sql.bz2.nc';

  system("ssh htw@hiretheworld.com \"mysqldump -u'$username_remote' -p'$password_remote' --force --single-transaction $db_name_remote | nice -n19 $BZIP\" | $BUNZIP | perl -pe 's/^\/\*!50013 DEFINER.+\*\///' | $BZIP | $MCRYPT > $tempfile");

  if (file_exists($dumpfile))
  {
    unlink($dumpfile);
  }

  rename($tempfile, $dumpfile);
?>