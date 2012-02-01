<?
  /**
   * rewriting module for freelance jobs
   */

  /**
   * freelance jobs view
   */
  function db_routing_handler_view($mode, $key, $target, $request_uri)
  {
    // only handle 301 and 302 redirects
    switch ($mode)
    {
      case 301 :
      case 302 :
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

        $job_title = $row['title'];
        $category_name = $row['name'];

        $job_title = preg_replace('/\W+/', '-', $job_title);
        $category_name = preg_replace('/\W+/', '-', $category_name);

        $url = "$category_name/projects/$job_title/view/$job_id";
        return strtolower($url);
      }

    }

    return false;
  }

?>