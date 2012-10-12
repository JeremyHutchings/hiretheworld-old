<?
  // output CSV data

  header('Content-Type: text/csv; charset=utf-8');
  if ($filename)
  {
    header("Content-disposition: attachment;filename={$filename}");
  }

  reset($data);
  if ($header)
  {
    $current = current($data);
    $keys = array_keys($current);

    array_unshift($data, $keys);
  }

  // trim leading and trailing whitespace
  foreach ($data as $key => &$value)
  {
    $value = preg_replace('/^\s+/', '', $value);
    $value = preg_replace('/\s+$/', '', $value);
  }

  // don't pass $filename into array_to_csv because we already handle
  // the headers (slightly differently)
  echo array_to_csv($data);
