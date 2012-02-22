<?
  /**
   * rewriting module for freelance jobs
   */

  /**
   * freelance jobs view
   */
  function db_routing_handler_view(&$mode, $key, $target, $request_uri)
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
      $job_id = (int)$matches[1];
      $sql = "SELECT j.title, c.name FROM fr_jobs AS j INNER JOIN subcategories AS s ON j.subcategory_id=s.id INNER JOIN categories AS c ON s.category_id=c.id WHERE j.id=$job_id LIMIT 1";
      $result = mysql_query($sql);
      if ($result)
      {
        $row = mysql_fetch_assoc($result, MYSQL_ASSOC);
        if ($row)
        {
          $job_title = $row['title'];
          $category_name = $row['name'];

          $job_title = pre_ci_run_db_routing_helper_url_segment($job_title);
          $category_name = pre_ci_run_db_routing_helper_url_segment($category_name);

          $url = "$category_name/projects/$job_title/view/$job_id";
          return $url;
        }

      }

      // rewrite mode to 307 (which will be re-written to 302 for
      // HTTP/1.0 clients
      $mode = 302;
      return 'browse/Freelance-Jobs~(FREELANCE)';
    }

    return false;
  }

?>