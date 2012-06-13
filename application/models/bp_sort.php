<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * sorting support for bp_* tables
 *
 * Database fields represent different sorting criteria and weighting.
 *
 * @package Application
 * @subpackage Models
 */
class bp_sort extends BaseModel
{
  // $t_* fields correspond to main aggregate tables to join on
  // - see browse people technical document

  // db attributes
  /** @var integer */
  var $id;
  /** @var boolean */
  var $t_fs; // freelancer stats
  /** @var boolean */
  var $t_ea; // earned
   /** @var boolean */
  var $t_cts; // comment time stats
  /** @var boolean */
  var $t_cm; // comments
  /** @var boolean */
  var $t_rs; // ratings summary
  /** @var boolean */
  var $t_sos; // social summary
  /** @var boolean */
  var $t_des; // design entry summary
  /** @var boolean */
  var $t_sks; // skill summary
  /** @var boolean */
  var $t_ad; // addresses
  /** @var boolean */
  var $t_ec; // employer count
  /** @var boolean */
  var $t_us; // user stats

  // sort factor configuration
  // - sf: field: must be prefixed with table alias
  // - sw: weight: series is skipped if weight is 0, null, or otherwise
  //       empty
  // - sm: null handling mode
  //       - empty: leave nulls as-is
  //       - c: convert null to sn value
  // - sn: value of null
  var $sf_01;
  var $sw_01;
  var $sm_01;
  var $sn_01;


  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  // map of alias to table names
  static $_T_ALIAS = array(
    'fs'  => 'bp_freelancer_stats',
    'ea'  => 'bp_earned',
    'cts' => 'bp_comment_time_stats',
    'cm'  => 'bp_comments',
    'rs'  => 'bp_ratings_summary',
    'sos' => 'bp_social_summary',
    'des' => 'bp_de_summary',
    'sks' => 'bp_skill_summary',
    'ad'  => 'bp_addresses',
    'ec'  => 'bp_employer_count',
    'us'  => 'bp_user_stats',
  );

  /**
   * calls parent constructor
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = '';
  }

  /**
   * intercept a codeigniter query and puts the query into a temporary
   * table
   *
   * Expects $this->db to be properly populated.  Calls the functions
   * db->_compile_select and db->_reset_select.  These may be protected
   * in future versions of CodeIgniter, and we'll have to deal with it
   * then (probably by making the functions public).
   *
   * The pre-populated state of $this->db is required to select a single
   * field as `user_id`.  This field will be dumped into a temporary
   * table with primary key on user_id so user_id must be unique.
   *
   * Runs the extracted query through CREATE TEMPORARY TABLE, and join
   * the result into the sorting tables.  After extracting the result
   * array, delete the temporary table.
   *
   * This model is also expected to have a sort criteria loaded before
   * runSort is called.  This means that the table name and limits
   * should not be embedded inside the 'get', but should be set by
   * calls to db->from() and db->limit().
   *
   * If $sql is set, use $sql instead of $this->db.  If $sql is an
   * array, use that to populate the temporary table.  If $sql is an
   * array, the array will be bulk inserted as a single sql statement.
   * This statement is subject to sql's maximum packet size (currently
   * 16MB).  This array will be passed into CodeIgniter's insert_batch
   * (which will be slower).
   *
   * If $return_array is true, run the return array through
   * extract_subelements_from_array.
   *
   * @param string|array
   * @param return_array boolean
   * @return array
   */
  public function runSort($sql = null, $return_array = false)
  {
    if (empty($sql))
    {
      $sql = $this->db->_compile_select();
      $this->db->_reset_select();
    }

    // just in case codeigniter decides to insert a trailing semi-colon
    // for some reason...
    if (is_string($sql))
    {
      $sql = preg_replace('/([^;])\s*$/', '$1;', $sql);
    }

    // Create a name for the temporary table we'll be using.  The name
    // doesn't really matter too much as long as two tables of the same
    // name do not exist for the same instance.
    $temp_table = 'tmp_bp_sort_' . substr(md5(microtime()), 0, 8);

    // drop table if it exists - too bad for anyone we collided with...
    $this->db->query("DROP TEMPORARY TABLE IF EXISTS $temp_table;");

    // create temporary table
    $buf = '';
    $buf .= "CREATE TEMPORARY TABLE $temp_table";
    $buf .= "(PRIMARY KEY (user_id))";
    $buf .= "ENGINE=MyISAM";
    $buf .= ' ';

    if (is_string($sql))
    {
      $buf .= $sql;
      $this->db->query($buf);
    }
    elseif (is_array($sql))
    {
      // run create table query first
      $this->db->query($buf);

      // insert array through code igniter's bulk insert
      $this->db->insert_batch($temp_table, $sql);
    }
    else
    {
      // unsupported
      return array();
    }

    // join temp table with sort tables
    // - we're doing non-standard stuff, so we're not going to use
    //   active record
    $buf = '';
    $buf .= "SELECT t.user_id FROM $temp_table AS t";
    $buf .= $this->createJoins();
echo $buf;
    $result = $this->db->query($buf)->result();

    // clean up - should be unnecessary, but it doesn't hurt
    $this->db->query("DROP TEMPORARY TABLE IF EXISTS $temp_table;");

    if ($return_array)
    {
      $result = extract_subelements_from_array($result, 'user_id');
    }

    return $result;
  }

  /**
   * initialize default sorting profile
   *
   * If $name is null, load the default sorting profile.
   *
   * @param string
   */
  public function initProfile($name = null)
  {
    $this->t_ea = true;
  }

  /**
   * create left joins for runSort
   *
   * Assume that the temporary master join table is aliased as 't'.
   *
   * @return string
   */
  protected function createJoins()
  {
    $temp_table = 't';

    $buf = '';
    foreach (self::$_T_ALIAS as $alias => $table)
    {
      if ($this->{"t_$alias"})
      {
        $buf .= " LEFT JOIN $table AS $alias ON $temp_table.user_id = $alias.user_id";
      }

    }

    return $buf;
  }

}