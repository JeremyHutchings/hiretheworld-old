<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------
| DATABASE CONNECTIVITY SETTINGS
| -------------------------------------------------------------------
| This file will contain the settings needed to access your database.
|
| For complete instructions please consult the 'Database Connection'
| page of the User Guide.
|
| -------------------------------------------------------------------
| EXPLANATION OF VARIABLES
| -------------------------------------------------------------------
|
|	['hostname'] The hostname of your database server.
|	['username'] The username used to connect to the database
|	['password'] The password used to connect to the database
|	['database'] The name of the database you want to connect to
|	['dbdriver'] The database type. ie: mysql.  Currently supported:
				 mysql, mysqli, postgre, odbc, mssql, sqlite, oci8
|	['dbprefix'] You can add an optional prefix, which will be added
|				 to the table name when using the  Active Record class
|	['pconnect'] TRUE/FALSE - Whether to use a persistent connection
|	['db_debug'] TRUE/FALSE - Whether database errors should be displayed.
|	['cache_on'] TRUE/FALSE - Enables/disables query caching
|	['cachedir'] The path to the folder where cache files should be stored
|	['char_set'] The character set used in communicating with the database
|	['dbcollat'] The character collation used in communicating with the database
|				 NOTE: For MySQL and MySQLi databases, this setting is only used
| 				 as a backup if your server is running PHP < 5.2.3 or MySQL < 5.0.7.
| 				 There is an incompatibility in PHP with mysql_real_escape_string() which
| 				 can make your site vulnerable to SQL injection if you are using a
| 				 multi-byte character set and are running versions lower than these.
| 				 Sites using Latin-1 or UTF-8 database character set and collation are unaffected.
|	['swap_pre'] A local table prefix that should be swapped with the dbprefix
|	['autoinit'] Whether or not to automatically initialize the database.
|	['stricton'] TRUE/FALSE - forces 'Strict Mode' connections
|							- good for ensuring strict SQL while developing
|
| The $active_group variable lets you choose which connection group to
| make active.  By default there is only one group (the 'default' group).
|
| The $active_record variables lets you determine whether or not to load
| the active record class
*/

if( ENVIRONMENT == 'production' )
  $active_group = 'prod';
elseif( ENVIRONMENT == 'stage' )
  $active_group = 'stage';
elseif( ENVIRONMENT == 'development' )
  $active_group = 'dev';
elseif( ENVIRONMENT == 'local' )
  $active_group = 'local';

if(defined('CIUnit_Version')){
  $active_group = 'local_test';
}

$active_record = TRUE;

// local_test group isn't used by the app ever, only by dev_scripts
$db['local_test']['hostname'] = 'localhost';
$db['local_test']['username'] = 'root';
$db['local_test']['password'] = '';
$db['local_test']['database'] = 'htw_test';
$db['local_test']['dbdriver'] = 'mysql';
$db['local_test']['dbprefix'] = '';
$db['local_test']['pconnect'] = TRUE;
$db['local_test']['db_debug'] = TRUE;
$db['local_test']['cache_on'] = FALSE;
$db['local_test']['cachedir'] = '';
$db['local_test']['char_set'] = 'utf8';
$db['local_test']['dbcollat'] = 'utf8_general_ci';
$db['local_test']['swap_pre'] = '';
$db['local_test']['autoinit'] = TRUE;
$db['local_test']['stricton'] = TRUE;

$db['local']['hostname'] = 'localhost';
$db['local']['username'] = 'root';
$db['local']['password'] = '';
$db['local']['database'] = 'htw';
$db['local']['dbdriver'] = 'mysql';
$db['local']['dbprefix'] = '';
$db['local']['pconnect'] = TRUE;
$db['local']['db_debug'] = TRUE;
$db['local']['cache_on'] = FALSE;
$db['local']['cachedir'] = '';
$db['local']['char_set'] = 'utf8';
$db['local']['dbcollat'] = 'utf8_general_ci';
$db['local']['swap_pre'] = '';
$db['local']['autoinit'] = TRUE;
$db['local']['stricton'] = TRUE;

$db['local_test']['hostname'] = 'localhost';
$db['local_test']['username'] = 'root';
$db['local_test']['password'] = '';
$db['local_test']['database'] = 'htw_test';
$db['local_test']['dbdriver'] = 'mysql';
$db['local_test']['dbprefix'] = '';
$db['local_test']['pconnect'] = TRUE;
$db['local_test']['db_debug'] = TRUE;
$db['local_test']['cache_on'] = FALSE;
$db['local_test']['cachedir'] = '';
$db['local_test']['char_set'] = 'utf8';
$db['local_test']['dbcollat'] = 'utf8_general_ci';
$db['local_test']['swap_pre'] = '';
$db['local_test']['autoinit'] = TRUE;
$db['local_test']['stricton'] = TRUE;

$db['dev']['hostname'] = 'localhost';
$db['dev']['username'] = 'htw_dev_usr';
$db['dev']['password'] = 'Dl9yDu}6P7no';
$db['dev']['database'] = 'htw_dev';
$db['dev']['dbdriver'] = 'mysql';
$db['dev']['dbprefix'] = '';
$db['dev']['pconnect'] = TRUE;
$db['dev']['db_debug'] = TRUE;
$db['dev']['cache_on'] = FALSE;
$db['dev']['cachedir'] = '';
$db['dev']['char_set'] = 'utf8';
$db['dev']['dbcollat'] = 'utf8_general_ci';
$db['dev']['swap_pre'] = '';
$db['dev']['autoinit'] = TRUE;
$db['dev']['stricton'] = TRUE;

$db['stage']['hostname'] = 'localhost';
$db['stage']['username'] = 'htw_stage_usr';
$db['stage']['password'] = '1~b_hS_rk@x2';
$db['stage']['database'] = 'htw_stage';
$db['stage']['dbdriver'] = 'mysql';
$db['stage']['dbprefix'] = '';
$db['stage']['pconnect'] = TRUE;
$db['stage']['db_debug'] = FALSE;
$db['stage']['cache_on'] = FALSE;
$db['stage']['cachedir'] = '';
$db['stage']['char_set'] = 'utf8';
$db['stage']['dbcollat'] = 'utf8_general_ci';
$db['stage']['swap_pre'] = '';
$db['stage']['autoinit'] = TRUE;
$db['stage']['stricton'] = FALSE;

$db['prod']['hostname'] = 'localhost';
$db['prod']['username'] = 'htw_usr';
$db['prod']['password'] = 'nwkLGO.K@A1]';
$db['prod']['database'] = 'htw_live';
$db['prod']['dbdriver'] = 'mysql';
$db['prod']['dbprefix'] = '';
$db['prod']['pconnect'] = TRUE;
$db['prod']['db_debug'] = FALSE;
$db['prod']['cache_on'] = FALSE;
$db['prod']['cachedir'] = '';
$db['prod']['char_set'] = 'utf8';
$db['prod']['dbcollat'] = 'utf8_general_ci';
$db['prod']['swap_pre'] = '';
$db['prod']['autoinit'] = TRUE;
$db['prod']['stricton'] = FALSE;

/* End of file database.php */
/* Location: ./application/config/database.php */
