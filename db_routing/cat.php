<?
  /**
   * rewriting module for categories
   */

  /**
   * freelance jobs view
   */
  function db_routing_handler_browse(&$mode, $key, $target, $request_uri)
  {
    // only handle 301 and 302 redirects
    switch ($mode)
    {
      case 301 :
      case 302 :
      case 303 :
      case 307 :
        break;
      default :
        return null;
    }

    // look up the entry number
    if (preg_match($key, $request_uri, $matches))
    {
      $sc_id = (int)$matches[1];
      $sql = "SELECT s.id, c.name AS cname, s.name AS sname FROM subcategories AS s INNER JOIN categories AS c ON s.category_id=c.id WHERE s.id=$sc_id LIMIT 1";
      $result = mysql_query($sql);
      if ($result)
      {
        $row = mysql_fetch_assoc($result, MYSQL_ASSOC);
        if ($row)
        {
          $category_name = $row['cname'];
          $subcategory_name = $row['sname'];

          $category_name = pre_ci_run_db_routing_helper_url_segment($category_name);
          $subcategory_name = pre_ci_run_db_routing_helper_url_segment($subcategory_name);

          $url = "contractor/$category_name/$subcategory_name";
          return $url;
        }

      }

      // rewrite mode to 307 (which will be re-written to 302 for
      // HTTP/1.0 clients
      $mode = 307;
      return 'contractors/browse-by-category';
    }

    return false;
  }

?>