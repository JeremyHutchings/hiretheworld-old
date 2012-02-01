<?
  /**
   * rewriting module for design contests
   */

  /**
   * design contest entries
   */
  function db_routing_handler_entries($mode, $key, $target, $request_uri)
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
      $entry_id = (int)$matches[1];
      $sql = "SELECT d.name, u.user_name FROM dt_projects AS d INNER JOIN dt_entries AS e ON d.id=e.project_id INNER JOIN users AS u ON e.designer_id=u.id WHERE e.id=$entry_id LIMIT 1";
      $result = mysql_query($sql);
      if ($result)
      {
        $row = mysql_fetch_assoc($result, MYSQL_ASSOC);

        $contest_name = $row['name'];
        $designer_name = $row['user_name'];

        $contest_name = preg_replace('/\W+/', '-', $contest_name);

        $url = "logo-design/contests/$contest_name/$designer_name/entry/$entry_id";
        return $url;
      }

    }

    return false;
  }

?>