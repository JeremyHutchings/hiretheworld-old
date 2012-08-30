#!/usr/bin/php
<?
  // only dump openfire tables

  // pass through all mysqldump options; capture username, password,
  // and selected database

  // options:
  // - localgroup=xxx: override the $local_group variable

  // restrict access to cli invocation only
  // - when we are on a server, we have a REQUEST_URI
  if (isset($_SERVER['REQUEST_URI']))
  {
    exit();
  }

  //////////////////////////////////////////////////////////////////////

  // script constants
  $script_path = dirname(realpath($argv[0]));
  $app_path = realpath("$script_path/../application");
  $configfile = "$app_path/config/database.php";

  $MYSQL = '/usr/bin/mysql';
  $MYSQLDUMP = '/usr/bin/mysqldump';

  // parse command line for overrides
  // - recognize:
  //   - database name as the first argument that doesn't start with '-'
  $args = array();
  $found_dbname = false;

  foreach ($argv as $index => $value)
  {
    if ($index)
    {
      $value = trim($value);

      if (preg_match('/^localgroup=(.+)$/', $value, $matches))
      {
        $local_group = $matches[1];
      }
      elseif (preg_match('/^-(.*)$/', $value, $matches))
      {
        // process option
        $args[] = $value;
      }
      elseif (!$found_dbname)
      {
        // first non-option is database name
        $db_name_local = $value;
        $found_dbname = true;
      }

    }

  }

  $args_str = join(' ', $args);

  // log into database
  $local_group = (isset($local_group)) ? $local_group : 'local';

  define('ENVIRONMENT', 'dummy');
  define('BASEPATH', 'dummy');
  require_once($configfile);

  $db_creds_local = $db[$local_group];
  $db_name_local = $db_creds_local['database'];

  $username_local = $db_creds_local['username'];
  $password_local = $db_creds_local['password'];

  $hostname_local = $db_creds_local['hostname'];

  // local mysql login
  $MYSQL_LOGIN = "-u'$username_local'";
  $MYSQL_LOGIN .= (empty($password_local)) ? '' : " -p'$password_local'";

  // all table names in the database
  exec("$MYSQL $MYSQL_LOGIN -e 'SHOW TABLES' --batch $db_name_local", $tables, $return_var);

  // make a list of tables we're interested in
  $interested_table = array();
  foreach ($tables as $table)
  {
    if
    (
      preg_match('/^of[A-Z]/', $table)
    )
    {
      // always ignore openfire tables
      $interested_table[] = "$table";
    }

  }

  // mysqldump with only interested tables
  $interested_table_str = join(' ', $interested_table);
  passthru("$MYSQLDUMP $MYSQL_LOGIN $args_str $db_name_local $interested_table_str");
?>