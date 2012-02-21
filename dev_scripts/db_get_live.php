#!/usr/bin/php
<?
  // get database from live (in sql form)
  // - should be run from local
  //
  // options:
  // - nosanitize: don't run sanitizing queries so that the local database is an exact copy of remote
  // - dumpnew: immediately dump a copy of the new database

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
  $BZIP = 'bzip2';

  //////////////////////////////////////////////////////////////////////

  $db_name_local = 'htw';

  // process parameters
  $params = array(
    'nosanitize' => false,
    'dumpnew' => false,
  );
  foreach ($argv as $index => $value)
  {
    if ($index && array_key_exists($value, $params))
    {
      $params[$value] = true;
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

  // synchronize local database with data from remote database
  echo "DROP DATABASE IF EXISTS `$db_name_local`;\nCREATE DATABASE `$db_name_local`;\n";
  echo "USE `$db_name_local`;\n";

  $cmd = "ssh htw@hiretheworld.com \"mysqldump -u'$username_remote' -p'$password_remote' --force --create-options $db_name_remote | bzip2\" | bunzip2 | perl -pe 's/^\/\*!50013 DEFINER.+\*\///'";
  $buf = `$cmd`;
  $buf .= "\n";
  echo $buf;

  if (!$params['nosanitize'])
  {
    echo "UPDATE users SET email_address=CONCAT(LEFT(MD5(user_name), 4),'@mailinator.com');\n";
    echo "UPDATE users SET password=MD5('1234');\nUPDATE security_questions SET answer=MD5('1234');\n";
    echo "TRUNCATE TABLE payment_methods;\nTRUNCATE TABLE payments;\nTRUNCATE TABLE ledger;\nTRUNCATE TABLE invoices;\n";
  }

  echo "ALTER DATABASE `$db_name_local` CHARACTER SET utf8;\n";
?>