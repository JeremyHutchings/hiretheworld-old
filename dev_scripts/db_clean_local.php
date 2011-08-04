#!/usr/bin/php
<?php

// script to clean the database for unit testing.  Truncates tables which are 
// modified by app functionality but leaves "fixture" tables such as 
// categories untouched.  $tables array is currently updated manually because 
// there isn't a pattern to determine which tables are fixtures or not.

// restrict access to cli invocation only
// - when we are on a server, we have a REQUEST_URI
if (isset($_SERVER['REQUEST_URI']))
{
  exit();
}

// extra setup
define('BASEPATH', 'dummy');
define('ENVIRONMENT', 'dummy');

// application directory
$app_dir = '../application';

// find out where this script is run from, and update directories
// relative to the location of the script.

$script_path = dirname(realpath($argv[0]));
$app_dir = "$script_path/$app_dir";

// get database login credentials
require_once("$app_dir/config/database.php");

$db_creds = $db['local_test'];
$db_database = $db_creds['database'];
$db_hostname = $db_creds['hostname'];
$db_username = $db_creds['username'];
$db_password = $db_creds['password'];

// connect to the database
$link = mysql_connect($db_hostname, $db_username, $db_password);
if (!$link)
{
  die('Couldnae connect');
}

// select the db
$db_selected = mysql_select_db($db_database, $link);
if (!$db_selected) {
  die("Cannae use " . $db_database . ": " . mysql_error());
}

// Build $tables array, a list of tables to be truncated.
// This array needs to be updated manually.
$tables = array(
  'addresses',
  'campaigns',
  'client_comments',
  'client_ratings',
  'comments',
  'companies',
  'contest_answers',
  'dt_clients_logos',
  'dt_designs_comments',
  'dt_entries',
  'dt_entries_votes',
  'dt_files',
  'dt_ndas',
  'dt_prizes',
  'dt_projects',
  'dt_projects_comments',
  'dt_projects_features',
  'dt_projects_file_formats',
  'dt_projects_files',
  'dt_projects_styles',
  'dt_projects_watchers',
  'dt_projects_winners',
  'dt_users',
  'dt_winners_comments',
  'expenses',
  'fr_assignments',
  'fr_assignments_hours',
  'fr_candidates',
  'fr_candidates_comments',
  'fr_hours',
  'fr_jobs',
  'fr_jobs_files',
  'fr_jobs_skills',
  'fr_users',
  'fr_users_education',
  'fr_users_employments',
  'it_users',
  'messages',
  'notifications',
  'payment_methods',
  'payments',
  'projects',
  'portfolio',
  'provider_comments',
  'provider_ratings',
  'sessions',
  'site_comments',
  'site_ratings',
  'st_users',
  'surveys',
  'tags',
  'users',
  'users_badges',
  'users_campaigns',
  'users_codes',
  'users_skills',
  'users_subcategories',
  'users_tokens',
  'users_types',
  'vt_client_bonuses',
  'vt_contests',
  'vt_contests_participants',
  'vt_contests_shares',
  'vt_entries',
  'vt_entries_bonuses',
  'vt_entries_comments',
  'vt_entries_demographics',
  'vt_entries_ranks',
  'vt_entries_referrers',
  'vt_entries_tags',
  'vt_entries_urls',
  'vt_entries_views',
  'vt_entries_votes',
  'vt_entry_url_shares',
  'vt_pitches',
  'vt_pitches_specs',
  'vt_prizes',
  'vt_users',
  'withdrawal_methods',
  'withdrawals'
);

// flush all them tables first
echo "flushing tables...";
flush();
$result = mysql_query('FLUSH TABLES;');
if (!$result)
{
  echo "Problem: " . mysql_error() . "\n";
}
else
{
  echo "OK\n";
}

foreach( $tables as $table )
{
  set_time_limit(60);

  echo "truncating $table... ";
  flush();

  $sql = "TRUNCATE TABLE $table;";
  $result = mysql_query($sql);

  if (!$result)
  {
    echo "Problem: " . mysql_error() . "\n";
  }
  else
  {
    echo "OK\n";
  }
}

mysql_close($link);

?>
