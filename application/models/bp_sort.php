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
  /** @var char sorting direction 'a' or 'd' */
  var $dir;

  // sort factor configuration
  // - f: field: must be prefixed with table alias
  // - w: weight: series is skipped if weight is 0, null, or otherwise
  //      empty
  // - m: null handling mode
  //      - empty: leave nulls as-is
  //      - c: convert null to sn value
  // - n: value of null
  // - u: user (sql) function
  var $f_01;
  var $w_01;
  var $m_01;
  var $n_01;
  var $u_01;

  var $f_02;
  var $w_02;
  var $m_02;
  var $n_02;
  var $u_02;

  var $f_03;
  var $w_03;
  var $m_03;
  var $n_03;
  var $u_03;

  var $f_04;
  var $w_04;
  var $m_04;
  var $n_04;
  var $u_04;

  var $f_05;
  var $w_05;
  var $m_05;
  var $n_05;
  var $u_05;

  var $f_06;
  var $w_06;
  var $m_06;
  var $n_06;
  var $u_06;

  var $f_07;
  var $w_07;
  var $m_07;
  var $n_07;
  var $u_07;

  var $f_08;
  var $w_08;
  var $m_08;
  var $n_08;
  var $u_08;

  // maximum number of weighting fields
  static $_WFIELDS = 8;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  // the category array to search on
  var $_categories = array();

  // the skill array to search on
  var $_skills = array();

  // keep track of last query
  var $_last_query;

  // debug flag
  var $_debug = false;

  // map of alias to table names
  static $_T_ALIAS = array(
    'fs'  => 'bp_freelancer_stats',
    'ea'  => 'bp_earned',
    'as'  => 'bp_application_summary',
    'cts' => 'bp_comment_time_stats',
    'cm'  => 'bp_comments',
    'frs' => 'bp_f_ratings_summary',
    'ers' => 'bp_e_ratings_summary',
    'sos' => 'bp_social_summary',
    'des' => 'bp_de_summary',
    'cs' =>  'bp_category_summary',
    'pcs' => 'bp_paid_category_summary',
    'ss'  => 'bp_session_stats',
    'ad'  => 'bp_addresses',
    'ec'  => 'bp_employer_count',
    'us'  => 'bp_user_stats',
    'usk' => 'bp_freelancer_paid_skills',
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
   * return $this->_last_query
   *
   * @return string
   */
  public function last_query()
  {
    return $this->_last_query;
  }

  /**
   * intercept a codeigniter query and puts the query into a temporary
   * table
   *
   * Expects $ci->db to be properly populated.  Calls the functions
   * db->_compile_select and db->_reset_select.  These may be protected
   * in future versions of CodeIgniter, and we'll have to deal with it
   * then (probably by making the functions public).
   *
   * The pre-populated state of $ci->db is required to select a single
   * field as `user_id`.  This field will be dumped into a temporary
   * table with primary key on user_id so user_id must be unique.
   *
   * Runs the extracted query through CREATE TEMPORARY TABLE, and join
   * the result into the sorting tables.  After extracting the result
   * array, delete the temporary table.
   *
   * This model is also expected to have a sort criteria loaded before
   * runSort is called.  This means that the table name should not be
   * embedded inside the 'get', but should be set by a calls to
   * db->from().  Apply limit and offset statements directly to the
   * final query string.
   *
   * If $sql is set, use $sql instead of $ci->db.  If $sql is an
   * array, use that to populate the temporary table.  If $sql is an
   * array, the array will be bulk inserted as a single sql statement.
   * This statement is subject to sql's maximum packet size (currently
   * 16MB).  This array will be passed into CodeIgniter's insert_batch
   * (which will be slower).
   *
   * If $return_array is true, run the return array through
   * extract_subelements_from_array.
   *
   * @param integer
   * @param integer
   * @param string|array
   * @param return_array boolean
   * @return array
   */
  public function runSort($offset = false, $limit = false, $sql = null, $return_array = false)
  {
    $ci = &get_instance();

    if( ENVIRONMENT == 'testing')
    {
      $ci->db->get();
      return $ci->db->select('users.id AS user_id')->get('users')->result();
    }


    if (empty($sql))
    {
      $sql = $ci->db->_compile_select();
      $ci->db->_reset_select();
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
    $temp_table = 'bp_tmp_sort_' . substr(md5(microtime()), 0, 8);

    // drop table if it exists - too bad for anyone we collided with...
    $ci->db->query("DROP TEMPORARY TABLE IF EXISTS $temp_table;");

    // create temporary table
    $buf = '';
    $buf .= "CREATE TEMPORARY TABLE $temp_table";
    $buf .= "(PRIMARY KEY (user_id))";
    $buf .= "ENGINE=MyISAM";
    $buf .= ' ';

    if (is_string($sql))
    {
      $buf .= $sql;
      $ci->db->query($buf);
    }
    elseif (is_array($sql))
    {
      // run create table query first
      $ci->db->query($buf);

      // insert array through code igniter's bulk insert
      $ci->db->insert_batch($temp_table, $sql);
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
    $buf .= "SELECT t.user_id";
    $buf .= ($this->_debug) ? ', u.user_name, ' . $this->getSortExpr(true) : '';
    $buf .= " FROM $temp_table AS t";
    $buf .= ($this->_debug) ? " INNER JOIN users AS u ON t.user_id = u.id" : '';
    $buf .= $this->createJoins();
    $buf .= $this->getGroupExpr();
    $buf .= $this->getSortExpr();

    // apply limit and offset
    $offset = (int)$offset;
    $limit = (int)$limit;
    if (empty($limit))
    {
      // no limit and offset needs to be generated
    }
    elseif (empty($offset))
    {
      $buf .= " LIMIT $limit";
    }
    else
    {
      $buf .= " LIMIT $limit OFFSET $offset";
    }

    $result = $ci->db->query($buf)->result();
    $this->_last_query = $buf;
    if ($this->_debug)
    {
      $this->_last_query = preg_replace('/bp_tmp_sort_\w+/', 'bp_freelancers', $this->_last_query);
    }

    // clean up - should be unnecessary, but it doesn't hurt
    $ci->db->query("DROP TEMPORARY TABLE IF EXISTS $temp_table;");

    if ($return_array)
    {
      $result = extract_subelements_from_array($result, 'user_id');
    }

    return $result;
  }

  /**
   * set the categories to search on
   *
   * This should be called before initProfile because categoryHelper
   * is called by initProfile, and categoryHelper needs to know the
   * categories to count.
   *
   * $categories is an array of integers.
   *
   * @param array
   */
  public function setCategories($categories)
  {
    if (is_string($categories))
    {
      $categories = preg_split('/\s,/', $categories, -1, PREG_SPLIT_NO_EMPTY);
    }

    if ((!empty($categories)) && is_array($categories))
    {
      $this->_categories = $categories;
    }
    else
    {
      $this->_categories = array();
    }

    // sanitize array to make sure we only get integers
    $temp = implode(',', $this->_categories);
    $this->_categories = preg_split('/\D/', $temp, -1, PREG_SPLIT_NO_EMPTY);
  }

  /**
   * set the skills to search on
   *
   * If this called before initProfile, then initProfilfe can access the
   * skill list if applicable.
   *
   * $skills is an array of integers.
   *
   * If $merge is true, then merge into the existing $_skills array.
   *
   * @param array
   * @param boolean
   */
  public function setSkills($skills, $merge = false)
  {
    if (is_string($skills))
    {
      $skills = preg_split('/\s,/', $skills, -1, PREG_SPLIT_NO_EMPTY);
    }

    if ((!empty($skills)) && is_array($skills))
    {
      if ((!$merge) || empty($this->_skills))
      {
        // overwrite existing skills if not in merge mode
        $this->_skills = $skills;
      }
      else
      {
        // merge new skills into existing skill list
        foreach ($skills as $skill)
        {
          if (!in_array($skill, $this->_skills))
          {
            $this->_skills[] = $skill;
          }

        }

      }

    }
    elseif (!$merge)
    {
      $this->_skills = array();
    }

    // sanitize array to make sure we only get integers
    $temp = implode(',', $this->_skills);
    $this->_skills = preg_split('/\D/', $temp, -1, PREG_SPLIT_NO_EMPTY);
  }

  /**
   * set skills from a search string
   *
   * Calls setSkills internally after splitting up the search string
   * and looking for matching skills.
   *
   * $search_str is the search string passed in from the browser.
   *
   * If $merge is true, then merge into the existing $_skills array.
   *
   * @param string
   * @param boolean
   * @param boolean
   */
  public function setSearchSkills($search_str, $merge = false, $fr_ready = false)
  {
    // split $search_str by \W (also sanitizes the input)
    $elements = preg_split('/\W/', $search_str, -1, PREG_SPLIT_NO_EMPTY);
    if (count($elements))
    {
      $ci = &get_instance();

      // handle each split element as a separate like
      foreach ($elements as $element)
      {
        // make a call to fr_ready AND x, relying on associativity to
        // group the 'ORs' together
        if ($fr_ready)
        {
          $ci->db->or_like('(fr_ready = 1) AND name', $element);
        }
        else
        {
          $ci->db->or_like('name', $element);
        }

      }

      // make a call directly to the skills and subcategories table
      // because we're only interested in skill ids
      $results = $ci->db->distinct()->select('id')->get('skills_and_subcategories')->result();
      $this->setSkills(extract_subelements_from_array($results, 'id'), $merge);
    }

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

    // get join tables
    $join_tables = $this->getJoinTables();

    $buf = '';
    foreach (self::$_T_ALIAS as $alias => $table)
    {
      if (isset($join_tables[$alias]))
      {
        $buf .= " LEFT JOIN $table AS $alias ON $temp_table.user_id = $alias.user_id";

        // need to handle user skills differently (or else we'll need to
        // handle it in a where clause
        $buf .= (($alias != 'usk') || empty($this->_skills) || (!is_array($this->_skills))) ? '' : ' AND usk.skill_id IN (' . implode(',', $this->_skills) . ')';
      }

    }

    return $buf;
  }

  /**
   * get join tables from weighting fields
   *
   * Return array of aliases ($table alias => 1).
   *
   * @return array
   */
  protected function getJoinTables()
  {
    $buf = array();
    for ($i = 1; $i <= self::$_WFIELDS; $i++)
    {
      $num = sprintf("%02d", $i);

      // only accept non-empty fields
      if (empty($this->{"f_$num"}) || empty($this->{"w_$num"}))
      {
        continue;
      }

      // extract alias
      if (preg_match('/^(\w+)\.(\w+)/', $this->{"f_$num"}, $matches))
      {
        $table = $matches[1];
        if (($table != 'usk') || ((!empty($this->_skills)) && is_array($this->_skills)))
        {
          $buf[$table] = 1;
        }

      }

    }

    return $buf;
  }

  /**
   * get grouping expression
   *
   * Only returns a grouping expression if $_skills is an array and we
   * want to join on bp_freelancer_paid_skills
   *
   * @return string
   */
  protected function getGroupExpr()
  {
    if (empty($this->_skills) || (!is_array($this->_skills)))
    {
      return '';
    }

    // find if we reference table 'usk'
    $found_usk = false;
    for ($i = 1; $i <= self::$_WFIELDS; $i++)
    {
      $num = sprintf("%02d", $i);

      // only accept non-empty fields
      if (empty($this->{"f_$num"}) || empty($this->{"w_$num"}))
      {
        continue;
      }

      // confirm valid alias
      if (preg_match('/^(\w+)\.(\w+)/', $this->{"f_$num"}, $matches))
      {
        $table = $matches[1];
        $field = $matches[2];

        if ($table == 'usk')
        {
          $found_usk = true;
          break;
        }

      }

    }

    if (!$found_usk)
    {
      return '';
    }

    // this isn't standard sql, but we can do this with mysql because
    // it doesn't complain about ungrouped fields
    return ' GROUP BY t.user_id';
  }

  /**
   * get sorting expression
   *
   * If $debug is true, generate expressions as fields.
   *
   * @return string
   */
  protected function getSortExpr($debug = false)
  {
    $buf = array();
    for ($i = 1; $i <= self::$_WFIELDS; $i++)
    {
      $num = sprintf("%02d", $i);

      // only accept non-empty fields
      if (empty($this->{"f_$num"}) || empty($this->{"w_$num"}))
      {
        continue;
      }

      // confirm valid alias
      if (preg_match('/^(\w+)\.(\w+)/', $this->{"f_$num"}, $matches))
      {
        $table = $matches[1];
        $field = $matches[2];

        // must be a valid field
        if
        (
          (!isset(self::$_T_ALIAS[$table])) ||
          (($table == 'usk') && (empty($this->_skills) || (!is_array($this->_skills))))
        )
        {
          continue;
        }

      }
      else
      {
        continue;
      }

      // add to sorting expression
      $f = $this->{"f_$num"};
      $w = $this->{"w_$num"};
      $m = $this->{"m_$num"};
      $n = $this->{"n_$num"};
      $u = $this->{"u_$num"};

      // n should not be null
      if (($n !== 0) && empty($n))
      {
        $n = 0;
      }

      if (empty($u))
      {
        switch ($m)
        {
          case 'c':
            $expr = "COALESCE($f, $n)";
            break;
          default :
            if ($table == 'usk')
            {
              switch ($field)
              {
                case 'uf':
                  $expr = "SUM(COALESCE($table.user_flag, 0))";
                  break;
                case 'puf':
                  // percentage mode
                  $expr = "(SUM(COALESCE($table.user_flag, 0)) / " . count($this->_skills) . ")";
                  break;
                case 'ufe':
                  $expr = "SUM(COALESCE($table.user_featured, 0))";
                  break;
                case 'pufe':
                  // percentage mode
                  $expr = "(SUM(COALESCE($table.user_featured, 0)) / " . count($this->_skills) . ")";
                  break;
                case 'pf':
                  $expr = "SUM(COALESCE($table.paid_flag, 0))";
                  break;
                case 'ppf':
                  // percentage mode
                  $expr = "(SUM(COALESCE($table.paid_flag, 0)) / " . count($this->_skills) . ")";
                  break;
                case 'bf':
                  $expr = "SUM(COALESCE($table.both_flag, 0))";
                  break;
                case 'pbf':
                  // percentage mode
                  $expr = "(SUM(COALESCE($table.both_flag, 0)) / " . count($this->_skills) . ")";
                  break;
                case 'cnt':
                  // raw count
                  $expr = "COUNT($table.skill_id)";
                  break;
                default :
                  // percentage mode
                  $expr = "(COUNT($table.skill_id) / " . count($this->_skills) . ")";
              }
            }
            else
            {
              $expr = $f;
            }

        }

      }
      else
      {
        switch ($m)
        {
          case 'c':
            $expr = "COALESCE($u, $n)";
            break;
          default :
            $expr = $u;
        }

      }

      if (!empty($expr))
      {
        $expr = '(' . $expr . ')' . '*' . $w;
        $buf[] = '(' . $expr . ')';
      }

    }

    // intercept expression buffer for debug
    if ($debug)
    {
      $sql = '';
      $i = 1;
      foreach ($buf as $expr)
      {
        $num = sprintf("%02d", $i);
        $i++;

        $sql .= (empty($sql)) ? '' : ', ';
        $sql .= $expr . " AS dbg_$num";
      }

      return ' ' . $sql . ', ' . implode('+', $buf) . ' AS dbg_total';
    }

    // finally handle global ordering
    $sql = ' ORDER BY ';
    if (!empty($buf))
    {
      $sql .= implode('+', $buf) . ' ';
      $sql .= (empty($this->dir) || (strtolower($this->dir) == 'a')) ? 'ASC' : 'DESC';
      $sql .= ', ';
    }

    // default ordering is by user_id
    $sql .= 't.user_id ASC ';

    return $sql;
  }

  /**
   * helper for initProfile generates sql expansion for summing up
   * category 'flags'
   *
   * Uses the category list passed in by setCategories.
   *
   * $sf_index is the sort factor index to use.  This will be used to
   * set e.g. f_{$sf_index} values.  $sf_weight is used to set
   * w_{$sf_index}.
   *
   * If $mode is:
   * - 'c': count c(x) columns
   * - 'l': adds up nl_c(x) columns
   * - 'p': adds up np_c(x) columns
   *
   * If $percentage is true, calculate the fraction using count($mode)
   * as the divisor.
   *
   * If $paid is true, use the bp_paid_category_summary table instead of
   * bp_category_summary.
   *
   * @param integer
   * @param float
   * @param string
   * @param boolean
   * @param boolean
   */
  protected function categoryHelper($sf_index, $sf_weight, $mode = 'c', $percentage = true, $paid = false)
  {
    if
    (
      empty($this->_categories) ||
      (!is_array($this->_categories)) ||
      ($sf_index <= 0) ||
      ($sf_index > self::$_WFIELDS) ||
      ($sf_weight == 0)
    )
    {
      return;
    }

    // create custom sql expression
    $buf = array();
    foreach ($this->_categories as $category)
    {
      $category = (int)$category;
      $table = ($paid) ? 'pcs' : 'cs';

      switch ($mode)
      {
        case 'l':
          $expr = "IF($table.nl_c$category IS NULL, 0, $table.nl_c$category)";
          break;
        case 'p':
          $expr = "IF($table.np_c$category IS NULL, 0, $table.np_c$category)";
          break;
        case 'c':
        default:
          $expr = "IF($table.c$category IS NULL, 0, 1)";
          break;
      }

      if ($percentage)
      {
        $expr = "($expr / " . count($this->_categories) . ")";
      }

      $buf[] = $expr;
    }

    // populate sort factory element set
    if (count($buf))
    {
      $num = sprintf("%02d", $sf_index);

      $this->{"f_$num"} = "$table.user_id"; // any field in the correct table
      $this->{"w_$num"} = $sf_weight;
      $this->{"u_$num"} = implode('+', $buf);
    }

  }

  /**
   * initialize default sorting profile
   *
   * If $name is null, load the default sorting profile.
   *
   * Matching user skills is done using a LEFT JOIN with
   * bp_freelancer_paid_skills, and counting the number of occurences.
   * This will be triggered if f_xx = 'usk.yyy'.  Where yyy is
   * - cnt: raw count of matches
   * - uf: raw count of 'user' flag
   * - ufe: raw count of user featured
   * - pf: raw count of 'paid' flag
   * - bf: raw count of 'both' flag
   *
   * if prefixed with 'p', then use the percentage version where the
   * divisor is the number of elements in $_skills
   *
   * @param string
   */
  public function initProfile($name = null)
  {
    $this->clear();

    switch ($name)
    {
      case 'overall':
        // employer ratings
        $this->f_01 = 'frs.nl_wa';
        $this->w_01 = -20;
        $this->m_01 = 'c';
        $this->n_01 = 0;

        // jobs completed
        $this->f_02 = 'fs.nl_worked_count';
        $this->w_02 = -20;
        $this->m_02 = 'c';
        $this->n_02 = 0;

        // social clicks
        $this->f_03 = 'sos.nl_atdf_date';
        $this->w_03 = -10;
        $this->m_03 = 'c';
        $this->n_03 = 0;
        $this->u_03 = 'sos.nl_total_clicks * (1-sos.nl_atdf_date)';

        // last active date
        $this->f_04 = 'fs.nl_atdf_last_active_date';
        $this->w_04 = -5;
        $this->m_04 = 'c';
        $this->n_04 = 0;
        $this->u_04 = '1 - fs.nl_atdf_last_active_date';

        // comment activity
        $this->f_05 = 'cm.nl_atdf_comment_date';
        $this->w_05 = -5;
        $this->m_05 = 'c';
        $this->n_05 = 0;
        $this->u_05 = 'cm.nl_comment_total * (1-cm.nl_atdf_comment_date)';

        $this->f_06 = 'usk.ppf';
        $this->w_06 = -30;

        $this->categoryHelper(7, -10, 'c', true, true);

        break;
      case 'jobs':
        // employer ratings
        $this->f_01 = 'frs.nl_wa';
        $this->w_01 = -50;
        $this->m_01 = 'c';
        $this->n_01 = 0;

        // jobs completed
        $this->f_02 = 'fs.nl_worked_count';
        $this->w_02 = -50;
        $this->m_02 = 'c';
        $this->n_02 = 0;
        break;
      case 'contests':
        // employer ratings
        $this->f_01 = 'frs.nl_wa';
        $this->w_01 = -50;
        $this->m_01 = 'c';
        $this->n_01 = 0;

        // jobs completed
        $this->f_02 = 'fs.nl_winners_count';
        $this->w_02 = -50;
        $this->m_02 = 'c';
        $this->n_02 = 0;
        break;
      case 'responsiveness':
        // next comment
        $this->f_01 = 'cts.nl_bayes_next';
        $this->w_01 = -90;
        $this->m_01 = 'c';
        $this->n_01 = 0;
        $this->u_01= 'cts.nl_count * (1-cts.nl_bayes_next)';

        // employer ratings
        $this->f_03 = 'frs.nl_wa';
        $this->w_03 = -10;
        $this->m_03 = 'c';
        $this->n_03 = 0;
        break;
      case 'popularity':
        //invited
        $this->f_01 = 'fs.nl_invited_count';
        $this->w_01 = -40;
        $this->m_01 = 'c';
        $this->n_01 = 0;

        //hired
        $this->f_02 = 'fs.nl_worked_count';
        $this->w_02 = -35;
        $this->m_02 = 'c';
        $this->n_02 = 0;

        // social clicks
        $this->f_03 = 'sos.nl_atdf_date';
        $this->w_03 = -20;
        $this->m_03 = 'c';
        $this->n_03 = 0;
        $this->u_03 = 'sos.nl_total_clicks * (1-sos.nl_atdf_date)';

        // employer ratings
        $this->f_04 = 'frs.nl_wa';
        $this->w_04 = -5;
        $this->m_04 = 'c';
        $this->n_04 = 0;
        break;
      case 'social':
        // social clicks
        $this->f_01 = 'sos.nl_atdf_date';
        $this->w_01 = -90;
        $this->m_01 = 'c';
        $this->n_01 = 0;
        $this->u_01 = 'sos.nl_total_clicks * (1-sos.nl_atdf_date)';

        // employer ratings
        $this->f_02 = 'frs.nl_wa';
        $this->w_02 = -10;
        $this->m_02 = 'c';
        $this->n_02 = 0;
        break;
      case 'cost':
        // freelance earned
        $this->f_01 = 'ea.nl_fr_amount';
        $this->w_01 = -45;
        $this->m_01 = 'c';
        $this->n_01 = 0;
        $this->u_01 = '(1-ea.nl_fr_amount) / ea.fr_count';

        $this->f_02 = 'us.nl_hourly_rate';
        $this->w_02 = -45;
        $this->m_02 = 'c';
        $this->n_02 = 0;
        $this->u_02 = '1-us.nl_hourly_rate';

        // employer ratings
        $this->f_03 = 'frs.nl_wa';
        $this->w_03 = -10;
        $this->m_03 = 'c';
        $this->n_03 = 0;
        break;
      default:
        $this->f_01 = 'frs.wa';
        $this->w_01 = -100;
        $this->m_01 = 'c';
        $this->n_01 = 0;

        $this->f_02 = 'usk.bf';
        $this->w_02 = -10;

        $this->f_03 = 'usk.pbf';
        $this->w_03 = -100;

        $this->categoryHelper(4, -100, 'c');
        $this->categoryHelper(5, -100, 'c', true, true);
    }
  }

}