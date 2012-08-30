<?
  // synchronize local database from live snapshot / live
  // - core called by the rest of the db_sync_* scripts
  //
  // options:
  // - nobackup: don't create local backup
  // - nosanitize: don't run sanitizing queries so that the local database is an exact copy of remote
  //   - keepledger: if this option is given, it will override nosanitize and keep financials, but clear authorizations and emails
  //   - userpass=xxx: sets the user password field to something other than the default '1234'
  // - dumpnew: immediately dump a copy of the new database
  // - live: grab data from the live production db (instead of snapshot)
  // - upgrade: calls db_upgrade_from_production.php with $local_group backup=no
  // - fulldata: calls mysqldump.php for a full data dump, instead of using mysqldump.php --filtered to ignore some tables
  // - linkbase=xxx: replace https://www.hiretheworld.com with xxx
  // - localdb=xxx: use an alternate local database name
  // - localusr=xxx: use an alternate local user name
  // - localpass=xxx: use an alternate local user password
  // - dumppath=xxx: use an alternate dump path (do not include .sql.bz2 extension)
  // - localgroup=xxx: override the $local_group variable
  // - remotegroup=xxx: override the $remote_group variable
  // - alt=xxx: use an alternate database suffix by defining DEV_DB_SUFFIX

  // restrict access to cli invocation only
  // - when we are on a server, we have a REQUEST_URI
  if (isset($_SERVER['REQUEST_URI']))
  {
    exit();
  }

  //////////////////////////////////////////////////////////////////////

  $local_group = (isset($local_group)) ? $local_group : 'local';
  $remote_group = (isset($remote_group)) ? $remote_group : 'prod';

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
  $MDECRYPT = 'mdecrypt --force -q -k htw';

  //////////////////////////////////////////////////////////////////////

  function dumpLocalDb($name, $dumppath = false)
  {
    global $backup_dir;
    global $db_name_local;
    global $MYSQLDUMP;
    global $MYSQL_LOGIN;
    global $BZIP;

    $HOME = getenv("HOME");
    if ($HOME)
    {
      $local_backup_dir = "$HOME/$backup_dir";
      if (!is_dir($local_backup_dir))
      {
        mkdir($local_backup_dir);
      }

      $backup_file = "$local_backup_dir/" . date("Ymd_Hi") . "_{$name}.sql.bz2";
      system("$MYSQLDUMP $MYSQL_LOGIN --force --single-transaction $db_name_local | perl -pe 's/^\/\*!50013 DEFINER.+\*\///' | $BZIP > $backup_file");

      // handle alternate dumpfile name
      if (!empty($dumppath))
      {
        $dumppath = (empty($dumppath)) ? '' : "$dumppath.sql.bz2";
        if (file_exists($dumppath))
        {
          unlink($dumppath);
        }

        rename($backup_file, $dumppath);
      }

    }

  }

  // process parameters
  $flags = array(
    'nobackup' => false,
    'nosanitize' => false,
    'keepledger' => false,
    'dumpnew' => false,
    'live' => false,
    'upgrade' => false,
    'fulldata' => false,
  );

  $params = array(
    'userpass' => '',
    'linkbase' => '',
    'localdb' => '',
    'localusr' => '',
    'localpass' => '',
    'dumppath' => '',
    'localgroup' => '',
    'remotegroup' => '',
  );

  foreach ($argv as $index => $value)
  {
    if ($index)
    {
      if (array_key_exists($value, $flags))
      {
        $flags[$value] = true;
      }
      elseif (preg_match('/^([^=]+)=(.+)$/', $value, $matches))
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

    }

  }

  $flags = (object)$flags;
  $params = (object)$params;

  // overrides
  $local_group = (empty($params->localgroup)) ? $local_group : $params->localgroup;
  $remote_group = (empty($params->remotegroup)) ? $remote_group : $params->remotegroup;

  // get configuration values for both local and remote groups
  define('ENVIRONMENT', 'dummy');
  define('BASEPATH', 'dummy');
  require_once($configfile);

  $db_creds_local = $db[$local_group];
  $db_name_local = $db_creds_local['database'];

  $username_local = $db_creds_local['username'];
  $password_local = $db_creds_local['password'];

  $hostname_local = $db_creds_local['hostname'];

  $db_creds_remote = $db[$remote_group];
  $db_name_remote = $db_creds_remote['database'];

  $username_remote = $db_creds_remote['username'];
  $password_remote = $db_creds_remote['password'];

  $hostname_remote = 'www.hiretheworld.com';

  // overrides
  $db_name_local = (empty($params->localdb)) ? $db_name_local : $params->localdb;
  if (!empty($params->localusr))
  {
    $username_local = $params->localusr;
    $password_local = $params->localpass;
  }

  // local mysql login
  $MYSQL_LOGIN = "-u'$username_local'";
  $MYSQL_LOGIN .= (empty($password_local)) ? '' : " -p'$password_local'";

  // backup before sync
  if (!$flags->nobackup)
  {
    dumpLocalDb($db_name_local);
  }

  $LINKBASE = '';
  if (!empty($params->linkbase))
  {
    $linkbaseS = (preg_match('/^https?:\/\//', $params->linkbase)) ? $params->linkbase : 'http://' . $params->linkbase;
    $linkbaseS = preg_replace('/\/+$/', '/', $linkbaseS . '/');
    $linkbaseS = preg_replace('/\//', '\\\/', $linkbaseS);

    $params->linkbase = preg_replace('/^https/', 'http', $linkbaseS);

    $LINKBASE = "perl -pe 's/https:\/\/www\.hiretheworld\.com\//$linkbaseS/g' | perl -pe 's/http:\/\/www\.hiretheworld\.com\//{$params->linkbase}/g' | ";
  }

  // save openfire tables (to be restored at the end of the script)
  system("php $script_path/mysqldump_openfire.php localgroup=$local_group > $script_path/openfire.tmp.sql");

  // synchronize local database with data from remote database
  system("$MYSQL $MYSQL_LOGIN -e \"DROP DATABASE IF EXISTS $db_name_local; CREATE DATABASE $db_name_local;\"");

  // by default, we grab data from the snapshot on cypress
  if ($flags->live)
  {
    $MYSQLDUMP_REMOTE = '/home/htw/public_html/hiretheworld.com/dev_scripts/mysqldump.php';
    $MYSQLDUMP_REMOTE .= ($flags->fulldata) ? '' : ' --filtered';
    system("ssh htw@hiretheworld.com \"$MYSQLDUMP_REMOTE -u'$username_remote' -p'$password_remote' --force --single-transaction $db_name_remote | nice -n19 pbzip2\" | $BUNZIP | perl -pe 's/^\/\*!50013 DEFINER.+\*\///' | $LINKBASE $MYSQL $MYSQL_LOGIN $db_name_local");
  }
  else
  {
    $DATAFILE = ($flags->fulldata) ? 'htw_live.full.sql.bz2.nc' : 'htw_live.sql.bz2.nc';
    system("wget -q -O - misc.hiretheworld.com/$DATAFILE | $MDECRYPT | $BUNZIP | $LINKBASE $MYSQL $MYSQL_LOGIN $db_name_local");
  }

  $userpass = (empty($params->userpass)) ? '1234' : $params->userpass;
  if ($flags->keepledger)
  {
    system("$MYSQL $MYSQL_LOGIN $db_name_local -e \"UPDATE users SET email_address=CONCAT(LEFT(MD5(user_name), 4),'@mailinator.com')\"");
    system("$MYSQL $MYSQL_LOGIN $db_name_local -e \"UPDATE users SET password=MD5('{$userpass}'); UPDATE security_questions SET answer=MD5('{$userpass}')\"");
    system("$MYSQL $MYSQL_LOGIN $db_name_local -e \"UPDATE payment_methods SET identifier='0000', code='D7d46b3F1cdF4A1fa3047905F38d5416'\"");
  }
  elseif (!$flags->nosanitize)
  {
    system("$MYSQL $MYSQL_LOGIN $db_name_local -e \"UPDATE users SET email_address=CONCAT(LEFT(MD5(user_name), 4),'@mailinator.com')\"");
    system("$MYSQL $MYSQL_LOGIN $db_name_local -e \"UPDATE users SET password=MD5('{$userpass}'); UPDATE security_questions SET answer=MD5('{$userpass}')\"");
    system("$MYSQL $MYSQL_LOGIN $db_name_local -e \"SET foreign_key_checks = 0; TRUNCATE TABLE payment_methods; TRUNCATE TABLE payments; TRUNCATE TABLE ledger; TRUNCATE TABLE invoices; SET foreign_key_checks = 1;\"");
  }

  system("$MYSQL $MYSQL_LOGIN -e \"ALTER DATABASE $db_name_local CHARACTER SET utf8;\"");

  if ($flags->dumpnew || (!empty($params->dumppath)))
  {
    dumpLocalDb($db_name_remote, $params->dumppath);
  }

  if ($flags->upgrade)
  {
    system("php $script_path/db_upgrade_from_production.php $local_group backup=no");
  }

  // restore openfire tables
  system("$MYSQL $MYSQL_LOGIN $db_name_local < $script_path/openfire.tmp.sql");
  unlink("$script_path/openfire.tmp.sql");
?>