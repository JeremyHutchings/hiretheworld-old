#!/usr/bin/php
<?
  // generate fixture for table
  // - usage:
  //   - no arguments: not support any more
  //     - use 'all' instead
  //   - arguments: generate for all arguments (as table names) if they
  //     appear in the tables array
  //   - if a valid path to a configration file is given, read the
  //     configuration file and output into that directory
  //     - a configuration file contains an sql statement
  //     - if the sql does not contain any spaces (after trimming),
  //       assume that it is a table name and replace with select * on
  //       that table name
  //   - if a valid directory name is given, search for *.fixcfg files
  //     in that directory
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
  if (!$link)
  {
    die('Could not connect: ' . mysql_error());
  }
  echo "Connected successfully\n";

  mysql_select_db($db_name_local, $link);

  // generate fixture file $fixname using $sql
  function generateFixture($fixname, $sql)
  {
    global $script_path;
    $outFile = "{$script_path}/{$fixname}_fixt.yml";
    $outPath = dirname($outFile);
    if (!is_dir($outPath))
    {
      // recursively create $outPath
      mkdir($outPath, 0777, true);
    }

    // pull data from db and dump to <table_name>_fixt.yml file
    $fh = fopen($outFile, 'w');
    $result = mysql_query($sql);
    if (!$result)
    {
      // bad query?
      echo "bad query: {$sql}\n";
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
          $buf .= "{$key}: |\n    {$value}\n";
        }
        else
        {
          $buf .= "{$key}: {$value}\n";
        }

      }

      fwrite($fh, $buf);
    }

    fclose($fh);
  }

  // read configuration file and generate arguments to pass into
  // generateFixture
  function generateFixtureFromFile($filename)
  {
    $sql = file_get_contents($filename);
    $sql = trim($sql);

    // strip extension from filename, but keep the path (basename
    // doesn't work...)
    $fixname = preg_replace('/^(.*?)\.[^\.]+$/', '$1', $filename);
    $sql = (preg_match('/\s/', $sql)) ? $sql : "SELECT * FROM `{$sql}`";

    echo "generating fixture for {$fixname}\n";
    generateFixture($fixname, $sql);
  }

  // argument processor: each argument is a table name to generate
  // - 'all' generates all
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
    if (is_dir($table))
    {
      // support for configuration directories
      $table = trim($table, '/\\');
      foreach (glob("{$table}/*.fixcfg") as $filename)
      {
        generateFixtureFromFile($filename);
      }

    }
    elseif (is_file($table))
    {
      // support for configuration files
      generateFixtureFromFile($table);
    }
    elseif (in_array($table, $tables))
    {
      echo "generating fixture for {$table}\n";
      generateFixture('fixtures/' . $table, "SELECT * FROM `{$table}`");
    }

  }
