#!/usr/bin/php
<?
  // generate fixture for table
  // - usage:
  //   - no arguments: generate for all tables in $tables array
  //   - arguments: generate for all arguments (as table names) if they
  //     appear in the tables array
  // - the $tables array is defined in 'generate_fixtures_tables.php'


  // restrict access to cli invocation only
  // - when we are on a server, we have a REQUEST_URI
  if (isset($_SERVER['REQUEST_URI']))
  {
    exit();
  }

  //////////////////////////////////////////////////////////////////////

  $local_group = 'local';

  $script_path = dirname(realpath($argv[0]));
  $app_path = realpath("$script_path/../application");
  $configfile = "$app_path/config/database.php";

  //////////////////////////////////////////////////////////////////////

  // get configuration values for both local and remote groups
  define('ENVIRONMENT', 'dummy');
  define('BASEPATH', 'dummy');
  require_once($configfile);

  $db_creds_local = $db[$local_group];
  $db_name_local = $db_creds_local['database'];

  $username_local = $db_creds_local['username'];
  $password_local = $db_creds_local['password'];

  $hostname_local = $db_creds_local['hostname'];

  $link = mysql_connect($hostname_local, $username_local, $password_local);
  if (!$link) {
      die('Could not connect: ' . mysql_error());
  }
  echo "Connected successfully\n";

  mysql_select_db($db_name_local, $link);

  // generate a fixture file for $table
  function generateFixture($table)
  {
    global $script_path;
    $outPath = "$script_path/fixtures";
    if (!is_dir($outPath))
    {
      mkdir($outPath);
    }

    // pull data from db and dump to <table_name>_fixt.yml file
    $fh = fopen("$outPath/{$table}_fixt.yml", 'w');

    $sql = "SELECT * FROM `$table`";
    $result = mysql_query($sql);

    // bad query?
    if (!$result)
    {
      echo "bad query: $sql\n";
      return;
    }

    while ($row = mysql_fetch_array($result, MYSQL_ASSOC))
    {
      // getting field names from database (because of MYSQL_ASSOC)
      $buf = '';
      foreach ($row as $key => $value)
      {
        // $value shouldn't be an array
        $value = (!is_string($value)) ? '' : $value;

        // strip out (possibly) invalid characters
        $value = trim($value);
        $value = preg_replace('/[^\x00-\x7F]/', '', $value);
        $value = preg_replace('/\n/', "\n    ", $value);

        $buf .= ($buf == '') ? '- ' : '  ';

        if (preg_match('/[\n:#]/', $value))
        {
          $buf .= "$key: |\n    $value\n";
        }
        else
        {
          $buf .= "$key: $value\n";
        }

      }

      fwrite($fh, $buf);
    }

    fclose($fh);
  }

  // argument processor: each argument is a table name to generate
  // - no arguments generates all
  require_once('generate_fixtures_tables.php');
  if (count($argv) > 1)
  {
    if ($argv[1] == 'all')
    {
      $argTables = $tables;
    }
    else
    {
      $argTables = array_slice($argv, 1);
    }

  }
  else
  {
    echo "use \"{$argv[0]} all\" to generate all fixtures\n";
    exit();
  }

  // loop through each table and generate fixture files
  // - write into the fixture directory as <table_name>_fixt.yml
  foreach ($argTables as $table)
  {
    if (in_array($table, $tables))
    {
      echo "generating fixture for $table\n";
      generateFixture($table);
    }

  }
?>
