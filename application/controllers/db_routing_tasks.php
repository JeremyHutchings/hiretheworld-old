<?
/**
 * set of tasks to update the routes table (for db routing)
 *
 * Each generator method should have a unique generator id which should
 * be defined in a variable at the top of the method.
 */

class DB_Routing_Tasks extends CI_Controller {

  function __construct()
  {
    parent::__construct();

    // bump memory limit for the entire controller
    ini_set('memory_limit', '128M');
  }

  /**
   * call protected functions to update all db routing rules
   */
  public function run($verification = null)
  {
    // UPC code of crystal light.
    if($verification != '6810006839')
    {
      return;
    }

    $this->update_contractor_browse_by_category();
  }

  /**
   * update category browse lists
   */
  protected function update_contractor_browse_by_category()
  {
    $generator_id = 1;

    // SELECT s.id, c.name AS cname, s.name AS sname FROM subcategories AS s INNER JOIN categories AS c ON s.category_id=c.id
    $this->db->select('s.id, c.name AS cname, s.name AS sname')->from('subcategories AS s')->join('categories AS c', 's.category_id=c.id');
    $query = $this->db->get();
    foreach ($query->result() as $row)
    {
      $id = $row->id;
      $category_name = pre_ci_run_db_routing_helper_url_segment($row->cname);
      $subcategory_name = pre_ci_run_db_routing_helper_url_segment($row->sname);

      $uri = "contractor/$category_name/$subcategory_name";

      // create an entry in the database if this uri doesn't already
      // exist
      $count = $this->db->select('uri')->from('routes')->where('uri', $uri)->where('mode', null)->count_all_results();
      if ($count === 0)
      {
        $data = array(
          'uri' => $uri,
          'uri_length' => strlen($uri),
          'priority' => 0,
          'subsystem' => 0,
          'mode' => null,
          'key' => null,
          'target' => "users/browse/subcategories/$id",
          'auto' => $generator_id
        );

        $this->db->insert('routes', $data);
      }

    }

  }

}
