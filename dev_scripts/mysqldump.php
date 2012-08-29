#!/usr/bin/php
<?
  // intended to ignore a list of tables by wildcard, but keep the
  // structure of ignored tables

  // pass through all mysqldump options; capture username, password,
  // and selected database

  // restrict access to cli invocation only
  // - when we are on a server, we have a REQUEST_URI
  if (isset($_SERVER['REQUEST_URI']))
  {
    exit();
  }

  //////////////////////////////////////////////////////////////////////

  $local_group = (isset($local_group)) ? $local_group : 'local';

  // script constants
  $script_path = dirname(realpath($argv[0]));
  $app_path = realpath("$script_path/../application");
  $configfile = "$app_path/config/database.php";

  $MYSQL = '/usr/bin/mysql';
  $MYSQLDUMP = '/usr/bin/mysqldump';

  // log into database
  define('ENVIRONMENT', 'dummy');
  define('BASEPATH', 'dummy');
  require_once($configfile);

  $db_creds_local = $db[$local_group];
  $db_name_local = $db_creds_local['database'];

  $username_local = $db_creds_local['username'];
  $password_local = $db_creds_local['password'];

  $hostname_local = $db_creds_local['hostname'];

  // parse command line for overrides
  // - recognize:
  //   - -u<username>
  //   - -p<password>
  //   - --filtered (use table filtering)
  //   - database name as the first argument that doesn't start with '-'
  $args = array();
  $arg_tables = array();

  $filtered = false;

  $found_dbname = false;
  $capture_user = false;
  $capture_pass = false;

  foreach ($argv as $index => $value)
  {
    if ($index)
    {
      $value = trim($value);

      if ($value == '--filtered')
      {
        $filtered = true;
      }
      elseif (preg_match('/^-(.*)$/', $value, $matches))
      {
        $capture_user = false;

        // process option
        if ($matches[1] == 'u')
        {
          $capture_user = true;
        }
        elseif ($matches[1] == 'p')
        {
          $capture_pass = true;
          $password_local = '';
        }
        elseif (preg_match('/^-u(.*)$/', $value, $matches))
        {
          $username_local = $matches[1];
        }
        elseif (preg_match('/^-p(.*)$/', $value, $matches))
        {
          $password_local = $matches[1];
        }
        else
        {
          $args[] = $value;
        }

      }
      elseif ($capture_user)
      {
        $username_local = $value;
        $capture_user = false;
      }
      elseif (!$found_dbname)
      {
        // first non-option is database name
        $db_name_local = $value;
        $found_dbname = true;
      }
      else
      {
        $arg_tables[] = $value;
      }

    }

  }

  $args_str = join(' ', $args);
  $arg_tables_str = join(' ', $arg_tables);

  // local mysql login
  $MYSQL_LOGIN = "-u'$username_local'";
  $MYSQL_LOGIN .= (empty($password_local) && (!$capture_pass)) ? '' : " -p'$password_local'";

  // all table names in the database
  exec("$MYSQL $MYSQL_LOGIN -e 'SHOW TABLES' --batch $db_name_local", $tables, $return_var);
  exec("$MYSQL $MYSQL_LOGIN -e 'SHOW FULL TABLES IN $db_name_local WHERE table_type LIKE \"view\"' --batch", $full_views, $return_var);

  // extract view names
  $views = array();
  foreach ($full_views AS $index => $line)
  {
    if ($index && preg_match('/^([^\s]+)/', $line, $matches))
    {
      $views[] = $matches[1];
    }

  }

  // make a list of ignored tables
  // - except that we can't ignore a view
  $ignored = array();
  $ignore_table = array();
  foreach ($tables as $table)
  {
    if
    (
      preg_match('/^of[A-Z]/', $table)
    )
    {
      // always ignore openfire tables
      $ignore_table[] = "--ignore-table $db_name_local.$table";
    }
    elseif
    (
      $filtered &&
      (
        preg_match('/^GDN_/', $table) ||
        //preg_match('/^bp_/', $table) ||
        preg_match('/^vt_/', $table) ||
        preg_match('/^wp_/', $table) ||
        preg_match('/^tmp_/', $table) ||
        preg_match('/^comments$/', $table) ||
        preg_match('/^messages$/', $table) ||
        preg_match('/^notifications$/', $table) ||
        preg_match('/^users_email_referrals$/', $table) ||
        preg_match('/^users_filters$/', $table) ||
        preg_match('/^sessions$/', $table) ||
        preg_match('/^system_log$/', $table)
      )
    )
    {
      if (!in_array($table, $views))
      {
        $ignored[] = $table;
      }

      $ignore_table[] = "--ignore-table $db_name_local.$table";
    }

  }

  // mysqldump with no data to initialize the database with empty table
  // structures
  if (!empty($ignored))
  {
    $ignored_str = join(' ', $ignored);
    passthru("$MYSQLDUMP $MYSQL_LOGIN $args_str --no-data $db_name_local $ignored_str");
  }

  // mysqldump with missing ignore tables
  $ignore_table_str = join(' ', $ignore_table);
  passthru("$MYSQLDUMP $MYSQL_LOGIN $args_str $ignore_table_str $db_name_local $arg_tables_str");

  // re-create views only
  if (!empty($views))
  {
    $views_str = join(' ', $views);
    passthru("$MYSQLDUMP $MYSQL_LOGIN $args_str $db_name_local $arg_tables_str $views_str");
  }
?>