<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * CodeIgniter
 *
 * An open source application development framework for PHP 5.2.4 or newer
 *
 * NOTICE OF LICENSE
 *
 * Licensed under the Academic Free License version 3.0
 *
 * This source file is subject to the Academic Free License (AFL 3.0) that is
 * bundled with this package in the files license_afl.txt / license_afl.rst.
 * It is also available through the world wide web at this URL:
 * http://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to obtain it
 * through the world wide web, please send an email to
 * licensing@ellislab.com so we can send you a copy immediately.
 *
 * @package   CodeIgniter
 * @author    EllisLab Dev Team
 * @copyright Copyright (c) 2008 - 2012, EllisLab, Inc. (http://ellislab.com/)
 * @license   http://opensource.org/licenses/AFL-3.0 Academic Free License (AFL 3.0)
 * @link    http://codeigniter.com
 * @since   Version 1.0
 * @filesource
 */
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
| ['dsn']      The full DSN string describe a connection to the database.
| ['hostname'] The hostname of your database server.
| ['username'] The username used to connect to the database
| ['password'] The password used to connect to the database
| ['database'] The name of the database you want to connect to
| ['dbdriver'] The database driver. e.g.: mysqli.
      Currently supported:
|        cubrid, ibase, mssql, mysql, mysqli, oci8,
|        odbc, pdo, postgre, sqlite, sqlite3, sqlsrv
| ['dbprefix'] You can add an optional prefix, which will be added
|        to the table name when using the  Query Builder class
| ['pconnect'] TRUE/FALSE - Whether to use a persistent connection
| ['db_debug'] TRUE/FALSE - Whether database errors should be displayed.
| ['cache_on'] TRUE/FALSE - Enables/disables query caching
| ['cachedir'] The path to the folder where cache files should be stored
| ['char_set'] The character set used in communicating with the database
| ['dbcollat'] The character collation used in communicating with the database
|        NOTE: For MySQL and MySQLi databases, this setting is only used
|          as a backup if your server is running PHP < 5.2.3 or MySQL < 5.0.7
|        (and in table creation queries made with DB Forge).
|          There is an incompatibility in PHP with mysql_real_escape_string() which
|          can make your site vulnerable to SQL injection if you are using a
|          multi-byte character set and are running versions lower than these.
|          Sites using Latin-1 or UTF-8 database character set and collation are unaffected.
| ['swap_pre'] A default table prefix that should be swapped with the dbprefix
| ['autoinit'] Whether or not to automatically initialize the database.
| ['stricton'] TRUE/FALSE - forces 'Strict Mode' connections
|             - good for ensuring strict SQL while developing
| ['failover'] array - A array with 0 or more data for connections if the main should fail.
|
| The $active_group variable lets you choose which connection group to
| make active.  By default there is only one group (the 'default' group).
|
| The $query_builder variables lets you determine whether or not to load
| the query builder class
*/

$active_group = 'default';
$query_builder = TRUE;

if( ENVIRONMENT == 'production' )
  $active_group = 'prod';
elseif( ENVIRONMENT == 'stage' )
  $active_group = 'stage';
elseif( ENVIRONMENT == 'development' )
  $active_group = 'dev';
elseif( ENVIRONMENT == 'local' )
  $active_group = 'local';
elseif( ENVIRONMENT == 'testing' )
  $active_group = 'local_test';

if(defined('CIUnit_Version')){
  $active_group = 'local_test';
}

$db['local'] = array(
  'dsn' => '',
  'hostname' => 'localhost',
  'username' => 'root',
  'password' => '',
  'database' => 'htw',
  'dbdriver' => 'mysqli',
  'dbprefix' => '',
  'pconnect' => TRUE,
  'db_debug' => TRUE,
  'cache_on' => FALSE,
  'cachedir' => '',
  'char_set' => 'utf8',
  'dbcollat' => 'utf8_general_ci',
  'swap_pre' => '',
  'autoinit' => TRUE,
  'stricton' => TRUE,
  'failover' => array()
);

// local_test group isn't used by the app ever, only by dev_scripts
$db['local_test'] = array(
  'dsn' => '',
  'hostname' => 'localhost',
  'username' => 'root',
  'password' => '',
  'database' => 'htw_test',
  'dbdriver' => 'mysqli',
  'dbprefix' => '',
  'pconnect' => TRUE,
  'db_debug' => TRUE,
  'cache_on' => FALSE,
  'cachedir' => '',
  'char_set' => 'utf8',
  'dbcollat' => 'utf8_general_ci',
  'swap_pre' => '',
  'autoinit' => TRUE,
  'stricton' => TRUE,
  'failover' => array()
);

$db['dev'] = array(
  'dsn' => '',
  'hostname' => 'localhost',
  'username' => 'htw_dev_usr',
  'password' => 'Dl9yDu}6P7no',
  'database' => (defined('DEV_DB_SUFFIX')) ? 'htw_dev_' . DEV_DB_SUFFIX : 'htw_dev',
  'dbdriver' => 'mysqli',
  'dbprefix' => '',
  'pconnect' => TRUE,
  'db_debug' => TRUE,
  'cache_on' => FALSE,
  'cachedir' => '',
  'char_set' => 'utf8',
  'dbcollat' => 'utf8_general_ci',
  'swap_pre' => '',
  'autoinit' => TRUE,
  'stricton' => TRUE,
  'failover' => array()
);

$db['stage'] = array(
  'dsn' => '',
  'hostname' => 'localhost',
  'username' => 'htw_stage_usr',
  'password' => '1~b_hS_rk@x2',
  'database' => 'htw_stage',
  'dbdriver' => 'mysqli',
  'dbprefix' => '',
  'pconnect' => TRUE,
  'db_debug' => TRUE,
  'cache_on' => FALSE,
  'cachedir' => '',
  'char_set' => 'utf8',
  'dbcollat' => 'utf8_general_ci',
  'swap_pre' => '',
  'autoinit' => TRUE,
  'stricton' => FALSE,
  'failover' => array()
);

$db['prod'] = array(
  'dsn' => '',
  'hostname' => 'b403f1da2b939a1942cdc9d6e333d4ec7051309b.rackspaceclouddb.com',
  'username' => 'htw_usr',
  'password' => 'nwkLGO.K@A1]',
  'database' => 'htw_live',
  'dbdriver' => 'mysqli',
  'dbprefix' => '',
  'pconnect' => TRUE,
  'db_debug' => FALSE,
  'cache_on' => FALSE,
  'cachedir' => '',
  'char_set' => 'utf8',
  'dbcollat' => 'utf8_general_ci',
  'swap_pre' => '',
  'autoinit' => TRUE,
  'stricton' => FALSE,
  'failover' => array()
);

/* End of file database.php */
/* Location: ./application/config/database.php */
