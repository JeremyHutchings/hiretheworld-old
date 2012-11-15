<?
  // output table data
  reset($data);
  if ($header)
  {
    $current = current($data);
    $keys = (is_object($current)) ? array_keys(get_object_vars($current)) : array_keys($current);
    foreach ($keys as &$lval)
    {
      $lval = preg_replace('/_+/', ' ', $lval);
    }

    array_unshift($data, $keys);
  }

  // render table
  $buf = '';
  foreach ($data as $key => $value)
  {
    $buf .= '<tr>';

    foreach ($value as $eval)
    {
      // trim leading and trailing whitespace
      $eval = preg_replace('/^\s+/', '', $eval);
      $eval = preg_replace('/\s+$/', '', $eval);

      $buf .= "<td>{$eval}</td>";
    }

    $buf .= '</tr>';
  }

  echo (empty($buf)) ? '' : "<table>{$buf}</table>";
