#!/usr/bin/php
<?
  // get database from live (in sql form)
  // - should be run from local
  //
  // options:
  // - nosanitize: don't run sanitizing queries so that the local database is an exact copy of remote
  //   - keepledger: if this option is given, it will override nosanitize and keep financials, but clear authorizations and emails
  // - dumpnew: immediately dump a copy of the new database
  // - linkbase=xxx: if specified, replace https://www.hiretheworld.com with xxx
  // - live: grab data from the live production db (instead of snapshot)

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

  $MYSQL = '/usr/bin/mysql';
  $MYSQLDUMP = '/usr/bin/mysqldump';

  // bzip2 binary
  $BZIP = 'pbzip2';
  $BUNZIP = 'bzip2 -d';

  // mcrypt
  $MDECRYPT = 'mdecrypt --force -q -k htw';

  //////////////////////////////////////////////////////////////////////

  $db_name_local = 'htw';

  // process parameters
  $linkbase = '';
  $params = array(
    'nosanitize' => false,
    'keepledger' => false,
    'dumpnew' => false,
    'live' => false,
  );
  foreach ($argv as $index => $value)
  {
    if ($index && array_key_exists($value, $params))
    {
      $params[$value] = true;
    }
    elseif ($index && preg_match('/linkbase=(.+)/', $value, $matches))
    {
      $linkbase = $matches[1];
    }

    if (preg_match('/db=(\w+)/', $value, $matches))
    {
      $db_name_local = $matches[1];
    }

  }

  // get configuration values for both local and remote groups
  define('ENVIRONMENT', 'dummy');
  define('BASEPATH', 'dummy');
  require_once($configfile);

  $db_creds_remote = $db[$remote_group];
  $db_name_remote = $db_creds_remote['database'];

  $username_remote = $db_creds_remote['username'];
  $password_remote = $db_creds_remote['password'];

  $hostname_remote = 'www.hiretheworld.com';

  $LINKBASE = '';
  if (!empty($linkbase))
  {
    $linkbaseS = (preg_match('/^https?:\/\//', $linkbase)) ? $linkbase : 'http://' . $linkbase;
    $linkbaseS = preg_replace('/\/+$/', '/', $linkbaseS . '/');
    $linkbaseS = preg_replace('/\//', '\\\/', $linkbaseS);

    $linkbase = preg_replace('/^https/', 'http', $linkbaseS);

    $LINKBASE = "| perl -pe 's/https:\/\/www\.hiretheworld\.com\//$linkbaseS/g' | perl -pe 's/http:\/\/www\.hiretheworld\.com\//$linkbase/g'";
  }

  // synchronize local database with data from remote database
  echo "DROP DATABASE IF EXISTS `$db_name_local`;\nCREATE DATABASE `$db_name_local`;\n";
  echo "USE `$db_name_local`;\n";

  // by default, we grab data from the snapshot on cypress
  if ($params['live'])
  {
    $cmd = "ssh htw@hiretheworld.com \"mysqldump -u'$username_remote' -p'$password_remote' --force --single-transaction --create-options $db_name_remote | nice -n19 $BZIP\" | $BUNZIP | perl -pe 's/^\/\*!50013 DEFINER.+\*\///' $LINKBASE";
  }
  else
  {
    $cmd = "wget -q -O - misc.hiretheworld.com/htw_live.sql.bz2.nc | $MDECRYPT | $BUNZIP $LINKBASE";
  }

  $buf = `$cmd`;
  $buf .= "\n";
  echo $buf;

  if ($params['keepledger'])
  {
    echo "UPDATE users SET email_address=CONCAT(LEFT(MD5(user_name), 4), '@mailinator.com');\n";
    echo "UPDATE users SET password=MD5('1234');\nUPDATE security_questions SET answer=MD5('1234');\n";
    echo "UPDATE payment_methods SET identifier='0000', code='4A51FF19DE3240e797959FFEAD38361a';\n";
  }
  elseif (!$params['nosanitize'])
  {
    echo "UPDATE users SET email_address=CONCAT(LEFT(MD5(user_name), 4), '@mailinator.com');\n";
    echo "UPDATE users SET password=MD5('1234');\nUPDATE security_questions SET answer=MD5('1234');\n";

    echo "SET foreign_key_checks = 0;\n";
    echo "TRUNCATE TABLE payment_methods;\nTRUNCATE TABLE payments;\nTRUNCATE TABLE ledger;\nTRUNCATE TABLE invoices;\n";
    echo "SET foreign_key_checks = 1;\n";
  }

  echo "ALTER DATABASE `$db_name_local` CHARACTER SET utf8;\n";
?>