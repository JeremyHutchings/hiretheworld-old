#!/usr/bin/php
<?
  // synchronize local stage database from live
  // - should be run from cypress
  //
  // options:
  // - nobackup: don't create local backup
  // - nosanitize: don't run sanitizing queries so that the local database is an exact copy of remote
  //   - keepledger: if this option is given, it will override nosanitize and keep financials, but clear authorizations and emails
  // - dumpnew: immediately dump a copy of the new database
  // - linkbase=xxx: if specified, replace https://www.hiretheworld.com with xxx
  // - localdb=xxx: if specified, use an alternate local database name
  // - dumppath=xxx: if specified, use an alternate dump path (do not include .sql.bz2 extension)
  // - alt: use an alternate database suffix by defining DEV_DB_SUFFIX
  // - live: grab data from the live production db (instead of snapshot)

  // restrict access to cli invocation only
  // - when we are on a server, we have a REQUEST_URI
  if (isset($_SERVER['REQUEST_URI']))
  {
    exit();
  }

  //////////////////////////////////////////////////////////////////////

  $local_group = 'stage';
  $remote_group = 'prod';

  $script_path = dirname(realpath($argv[0]));
  $app_path = realpath("$script_path/../application");
  $configfile = "$app_path/config/database.php";

  $backup_dir = "db.dumps";

  $MYSQL = '/usr/bin/mysql';
  $MYSQLDUMP = '/usr/bin/mysqldump';

  // bzip2 binary
  $BZIP = 'bzip2';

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
  $linkbase = '';
  $localdb = '';
  $dumppath = '';
  $params = array(
    'nobackup' => false,
    'nosanitize' => false,
    'keepledger' => false,
    'dumpnew' => false,
    'live' => false,
  );
  foreach ($argv as $index => $value)
  {
    if ($index)
    {
      if (array_key_exists($value, $params))
      {
        $params[$value] = true;
      }
      elseif (preg_match('/linkbase=(.+)/', $value, $matches))
      {
        $linkbase = $matches[1];
      }
      elseif (preg_match('/localdb=(.+)/', $value, $matches))
      {
        $localdb = $matches[1];
      }
      elseif (preg_match('/dumppath=(.+)/', $value, $matches))
      {
        $dumppath = $matches[1];
      }
      elseif (preg_match('/^alt=(.+)$/', $value, $matches))
      {
        define('DEV_DB_SUFFIX', $matches[1]);
      }

    }
    
  }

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

  // local mysql login
  $MYSQL_LOGIN = "-u'$username_local'";
  if ($password_local != '' )
  {
    $MYSQL_LOGIN .= " -p'$password_local'";
  }

  // overrides
  if (!empty($localdb))
  {
    $db_name_local = $localdb;
  }

  // backup before sync
  if (!$params['nobackup'])
  {
    dumpLocalDb($db_name_local);
  }

  $LINKBASE = '';
  if (!empty($linkbase))
  {
    $linkbaseS = (preg_match('/^https?:\/\//', $linkbase)) ? $linkbase : 'http://' . $linkbase;
    $linkbaseS = preg_replace('/\/+$/', '/', $linkbaseS . '/');
    $linkbaseS = preg_replace('/\//', '\\\/', $linkbaseS);

    $linkbase = preg_replace('/^https/', 'http', $linkbaseS);

    $LINKBASE = "perl -pe 's/https:\/\/www\.hiretheworld\.com\//$linkbaseS/g' | perl -pe 's/http:\/\/www\.hiretheworld\.com\//$linkbase/g' | ";
  }

  // synchronize local database with data from remote database
  system("$MYSQL $MYSQL_LOGIN -e \"DROP DATABASE IF EXISTS $db_name_local; CREATE DATABASE $db_name_local;\"");

  // by default, we grab data from the snapshot on cypress
  if ($params['live'])
  {
    system("ssh htw@hiretheworld.com \"mysqldump -u'$username_remote' -p'$password_remote' --force --single-transaction $db_name_remote | nice -n19 pbzip2\" | bunzip2 | perl -pe 's/^\/\*!50013 DEFINER.+\*\///' | $LINKBASE $MYSQL $MYSQL_LOGIN $db_name_local");
  }
  else
  {
    system("wget -q -O - misc.hiretheworld.com/htw_live.sql.bz2.nc | $MDECRYPT | bunzip2 | $LINKBASE $MYSQL $MYSQL_LOGIN $db_name_local");
  }

  if ($params['keepledger'])
  {
    system("$MYSQL $MYSQL_LOGIN $db_name_local -e \"UPDATE users SET email_address=CONCAT(LEFT(MD5(user_name), 4),'@mailinator.com')\"");
    system("$MYSQL $MYSQL_LOGIN $db_name_local -e \"UPDATE users SET password=MD5('1234'); UPDATE security_questions SET answer=MD5('1234')\"");
    system("$MYSQL $MYSQL_LOGIN $db_name_local -e \"UPDATE payment_methods SET identifier='0000', code='4A51FF19DE3240e797959FFEAD38361a'\"");
  }
  elseif (!$params['nosanitize'])
  {
    system("$MYSQL $MYSQL_LOGIN $db_name_local -e \"UPDATE users SET email_address=CONCAT(LEFT(MD5(user_name), 4),'@mailinator.com')\"");
    system("$MYSQL $MYSQL_LOGIN $db_name_local -e \"UPDATE users SET password=MD5('1234'); UPDATE security_questions SET answer=MD5('1234')\"");
    system("$MYSQL $MYSQL_LOGIN $db_name_local -e \"TRUNCATE TABLE payment_methods; TRUNCATE TABLE payments; TRUNCATE TABLE ledger; TRUNCATE TABLE invoices;\"");
  }

  system("$MYSQL $MYSQL_LOGIN -e \"ALTER DATABASE $db_name_local CHARACTER SET utf8;\"");

  if ($params['dumpnew'] || (!empty($dumppath)))
  {
    dumpLocalDb($db_name_remote, $dumppath);
  }
?>