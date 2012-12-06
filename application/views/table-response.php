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
    $header_class = ($header && ($buf == '') && isset($extra['header-class'])) ? ' class="' . $extra['header-class'] . '"' : '';
    $buf .= "<tr{$header_class}>";

    foreach ($value as $eval)
    {
      // trim leading and trailing whitespace
      $eval = preg_replace('/^\s+/', '', $eval);
      $eval = preg_replace('/\s+$/', '', $eval);

      $buf .= "<td>{$eval}</td>";
    }

    $buf .= '</tr>';
  }

  $table_class = (isset($extra['table-class'])) ? ' class="' . $extra['table-class'] . '"' : '';
  echo (empty($buf)) ? '' : "<table{$table_class}>{$buf}</table>";
