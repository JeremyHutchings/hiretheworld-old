<?
  /**
   * rewriting module for design contests
   */

  /**
   * design contest entries
   */
  function db_routing_handler_brief(&$mode, $key, $target, $request_uri)
  {
    // filter for valid modes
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
      $project_id = (int)$matches[1];
      $sql = "SELECT d.name AS dname, t.name AS tname FROM dt_projects AS d INNER JOIN dt_project_types AS t ON d.project_type_id=t.id WHERE d.id=$project_id LIMIT 1";
      $result = mysql_query($sql);
      if ($result)
      {
        $row = mysql_fetch_assoc($result, MYSQL_ASSOC);
        if ($row)
        {
          $contest_name = $row['dname'];
          $type_name = $row['tname'] . ' design';

          $contest_name = pre_ci_run_db_routing_helper_url_segment($contest_name);
          $type_name = pre_ci_run_db_routing_helper_url_segment($type_name);

          $url = "$type_name/contests/$contest_name/$project_id";

          // handle pagination link
          if (isset($matches[3]))
          {
            $filter = $matches[2];
            $page = (int)$matches[3];
            $url .= "/$filter/$page";
          }

          return $url;
        }

      }

      // rewrite mode to 307 (which will be re-written to 302 for
      // HTTP/1.0 clients
      $mode = 307;
      return 'browse/Design-Contests~(DESIGN)';
    }

    return false;
  }

  /**
   * design contest individual entries
   */
  function db_routing_handler_entries(&$mode, $key, $target, $request_uri)
  {
    // filter for valid modes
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
      $entry_id = (int)$matches[1];
      $sql = "SELECT d.name, u.user_name, t.name AS tname FROM dt_projects AS d INNER JOIN dt_entries AS e ON d.id=e.project_id INNER JOIN users AS u ON e.designer_id=u.id INNER JOIN dt_project_types AS t ON d.project_type_id=t.id WHERE e.id=$entry_id LIMIT 1";
      $result = mysql_query($sql);
      if ($result)
      {
        $row = mysql_fetch_assoc($result, MYSQL_ASSOC);
        if ($row)
        {
          $contest_name = $row['name'];
          $designer_name = $row['user_name'];
          $type_name = $row['tname'] . ' design';

          $contest_name = pre_ci_run_db_routing_helper_url_segment($contest_name);
          $designer_name = pre_ci_run_db_routing_helper_url_segment($designer_name);
          $type_name = pre_ci_run_db_routing_helper_url_segment($type_name);

          $url = "$type_name/contests/$contest_name/$designer_name/entry/$entry_id";
          return $url;
        }

      }

      // rewrite mode to 307 (which will be re-written to 302 for
      // HTTP/1.0 clients
      $mode = 307;
      return 'browse/Design-Contests~(DESIGN)';
    }

    return false;
  }

?>