<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * generate linear buckets
 *
 * Runs a summary query on $table.$field to split values into buckets.
 * Return array contains the number of items between $i * $interval and
 * ($i + 1) * $interval.  If $open_ended is true, the return[$count - 1]
 * element will contain the count of all values greater than
 * ($count - 1) * $interval.
 *
 * See bucket_values for more documentation.
 *
 * @param string
 * @param string
 * @param double
 * @param integer
 * @param boolean
 * @param boolean
 * @access public
 * @return array
 */
function bucket_linear($table, $field, $interval, $count, $open_ended = false, $ignore_null = true, $cumulative = false, $object = false, $offset = false)
{
  // $count needs to increase by 1 if not open_ended because we want to
  // generate the capping value
  $count += ($open_ended) ? 0 : 1;

  if ($offset === false)
  {
    $offset = ($ignore_null) ? 1 : 0;
  }

  $values = array();
  for ($i = 0; $i < $count; $i++)
  {
    $values[$i] = ($i * $interval) + $offset;
  }

  return bucket_values($table, $field, $values, $open_ended, $ignore_null, $cumulative, $object);
}

/**
 * generate buckets from input value array
 *
 * Meant to be called from bucket_linear.
 *
 * Runs a summary query on $table.$field to split values into buckets.
 * Return array contains the number of items between $value[n] and
 * $value[n+1].  If $open_ended is true, there will be a return element
 * containing the count of all values greater than $value[max(n)].
 *
 * Ignore null values in $field if $ignore_null is true.
 *
 * Calculate the cumulative distribution if $cumulative is true.
 *
 * If $object is true, return an object with the following fields:
 * - value
 * - label
 *
 * If $table is null, do not call db->from.  If $field is an expression,
 * the expression will be replicated across all buckets.  If $table
 * starts with 'SELECT *', query on that expression, but substitue the
 * '*' with $field.  $ignore_null will have no effect if $table is a
 * SELECT expression.
 *
 * To add extra filters, pre-populate the code-igniter db object.
 *
 * @param string
 * @param string
 * @param array
 * @param boolean
 * @param boolean
 * @access public
 * @return array
 */
function bucket_values($table, $field, $values, $open_ended = false, $ignore_null = true, $cumulative = false, $object = false)
{
  $count = count($values);
  if
  (
    (($count < 1) && $open_ended) ||
    (($count < 2) && (!$open_ended)) ||
    (empty($field))
  )
  {
    return array();
  }

  $ci = &get_instance();

  if (is_array($table))
  {
    if (isset($table['filter']))
    {
      $filter = $table['filter'];
    }

    if (isset($table['normalize']))
    {
      $normalize = $table['normalize'];
    }

    $table = $table['table'];
  }

  $table = trim($table);
  $raw = preg_match('/^SELECT\s+\*\s+/', $table);

  if (!$raw)
  {
    if (!empty($table))
    {
      $ci->db->from($table);
    }

    if (isset($filter))
    {
      $ci->db->where($filter);
    }

    if ($ignore_null)
    {
      $ci->db->where("($field) IS NOT NULL", null, false);
    }

  }

  // also populate a 'select' string for subsitution into a raw select
  // for $table
  $select_str = array();
  $labels_str = array();

  // don't offset $count if $open_ended
  $count -= ($open_ended) ? 0 : 1;
  for ($i = 0; $i < $count; $i++)
  {
    // set begin index according to $cumulative
    $i0 = ($cumulative) ? 0 : $i;

    if ($open_ended && ($i == ($count - 1)))
    {
      // last index for open-ended doesn't cap with max
      $expr = "SUM(IF(({$field}) >= {$values[$i0]}, 1, 0)) AS b{$i}";
      $label = "({$field}) >= {$values[$i0]}";
    }
    else
    {
      // sum on range
      $expr = "SUM(IF(({$field}) >= {$values[$i0]} AND ({$field}) < {$values[$i + 1]}, 1, 0)) AS b{$i}";
      $label = "({$field}) >= {$values[$i0]} AND ({$field}) < {$values[$i + 1]}";
    }

    $ci->db->select($expr, false);

    $select_str[] = $expr;
    $labels_str[] = $label;
  }

  if (isset($normalize))
  {
    $expr = "COUNT(DISTINCT {$normalize}) AS normalize_count";

    $ci->db->select($expr, false);

    $select_str[] = $expr;
    $labels_str[] = "count distinct";
  }

  // run query on database, and unpack summary fields into array
  if ($raw)
  {
    $query = 'SELECT ' . join(',', $select_str) . preg_replace('/^SELECT\s+\*\s+/', ' ', $table);
    $row = $ci->db->query($query)->row();
  }
  else
  {
    $row = $ci->db->get()->row();
  }

  $ret = array();
  for ($i = 0; $i < $count; $i++)
  {
    $value = (empty($row) || empty($row->{"b{$i}"})) ? 0 : $row->{"b{$i}"};
    if ($object)
    {
      $row_data = (object)array(
        'value' => $value,
        'label' => $labels_str[$i],
      );

      if (isset($normalize))
      {
        $row_data->normalize_count = $row->normalize_count;
      }

      $ret[$i] = $row_data;
    }
    else
    {
      $ret[$i] = $value;
    }

  }

  return $ret;
}

/**
 * generate a bar graph representation of $values
 *
 * $pprop is an array or object of properties:
 * - height       : height of the bar portion of the table
 * - values_top   : show bar graph data on top
 * - values_bottom: show bar graph data at the bottom
 * - scale        : use this as the maximum value, use full scale if
 *                   less than max($values)
 * - width        : width of the table
 * - cwidth       : column width
 * - gap          : gap between columns
 * - color        : bar color; sequences if there are more than one
 *
 * @param array
 * @param array|object
 * @access public
 * @return string
 */
function bargraph($values, $pprop = null)
{
  if (empty($values))
  {
    return '';
  }

  if (empty($pprop))
  {
    $pprop = array();
  }
  $pprop = (object)$pprop;

  // initialize properties
  $prop = (object)array(
    'height'        => 100,
    'values_top'    => false,
    'values_bottom' => false,
    'scale'         => 0,
    'width'         => 0,
    'cwidth'        => 0,
    'gap'           => 0,
    'color'         => '#000000 #444444',
    'stats'         => false,
  );

  foreach ($prop as $key => $value)
  {
    if (isset($pprop->$key))
    {
      $prop->$key = $pprop->$key;
    }

  }

  // get scale
  $max_scale = (is_object($values[0])) ? max(extract_subelements_from_array($values, 'value')) : max($values);
  $prop->scale = ($prop->scale < $max_scale) ? $max_scale : $prop->scale;

  // render graph
  $tr_bars = array();
  $tr_values = array();

  $width_str = ($prop->cwidth > 0) ? "width: {$prop->cwidth}px;" : '';
  $gap_l = (int)($prop->gap / 2);
  $gap_r = $prop->gap - $gap_l;

  $td_style = "style=\"padding: 0px {$gap_r}px 0px {$gap_l}px;text-align: center;$width_str\"";

  $prop->color = preg_split('/[^\w#]/', $prop->color, -1, PREG_SPLIT_NO_EMPTY);
  $max_color_idx = count($prop->color);

  $last_position = 0;
  $max_i = count($values);
  $i = 0;
  foreach ($values as $value)
  {
    $title = $value;
    if (is_object($value))
    {
      $title = array();

      $title[] = "value: {$value->value}";

      if (isset($value->normalize_count))
      {
        $normalized_value = round($value->value / $value->normalize_count, 2);
        $title[] = "normalized: {$normalized_value}";
      }

      $title[] = "bucket condition: {$value->label}";

      $title = join('; ', $title);

      // set $value to match expected semantics
      $value = $value->value;
    }

    $h1 = (int)(($value / $prop->scale) * $prop->height);
    $h1 = ($h1 < 1) ? 1 : $h1;
    $h2 = $prop->height - $h1;

    $color = $prop->color[$i % $max_color_idx];

    // if $width_str is not provided, manually specify a width for each
    // column so that we don't need to rely on the browser
    if (($prop->cwidth <= 0) && ($prop->width > 0))
    {
      $current_position = (int)($prop->width * ($i + 1) / $max_i);
      $applied_width = $current_position - $last_position - $prop->gap;
      $last_position = $current_position;

      $td_applied_style = preg_replace('/;"$/', ";width:{$applied_width}px;\"", $td_style);
    }
    else
    {
      $td_applied_style = $td_style;
    }

    $tr_bars[] = "<td title=\"$title\" $td_applied_style><div style=\"height: {$h2}px\">&nbsp;</div><div style=\"height: {$h1}px; background-color: $color\">&nbsp;</div></td>";
    $tr_values[] = "<td $td_style>$value</td>";

    $i++;
  }

  // final output
  $width_str = ($prop->width > 0) ? "width: {$prop->width}px;" : '';
  $buf = "<table style=\"border-collapse: collapse;$width_str\">";
  $buf .= ($prop->values_top) ? '<tr>' . join('', $tr_values) . '</tr>' : '';
  $buf .= '<tr style="font-size: 1px">' . join('', $tr_bars) . '</tr>';
  $buf .= ($prop->values_bottom) ? '<tr>' . join('', $tr_values) . '</tr>' : '';
  $buf .= '</table>';

  if (is_object($prop->stats))
  {
    if (isset($prop->stats->normalized_count))
    {
      $buf .= "<p>max: {$prop->stats->max} ({$prop->stats->normalized_max}); mean: {$prop->stats->mean} ({$prop->stats->normalized_mean}); median: {$prop->stats->median} ({$prop->stats->normalized_median}); stddev: {$prop->stats->stddev} ({$prop->stats->normalized_stddev}); count: {$prop->stats->count} ({$prop->stats->normalized_count})</p>";
    }
    else
    {
      $buf .= "<p>max: {$prop->stats->max}; mean: {$prop->stats->mean}; median: {$prop->stats->median}; stddev: {$prop->stats->stddev}; count: {$prop->stats->count}</p>";
    }

  }


  return $buf;
}

/**
 * generate a stats object for $values
 *
 * Results are rounded to $round places.
 *
 * @param array
 * @param integer
 * @return object
 */
function bucket_stats($values, $round = 1)
{
  $normalize = false;
  if (is_object($values[0]))
  {
    // decide if we want to normalize
    $normalize = (isset($values[0]->normalize_count)) ? $values[0]->normalize_count : false;

    // collapse objects into values if necessary
    $values = extract_subelements_from_array($values, 'value');
  }

  // stats
  sort($values);

  $count = array_sum($values);
  $length = count($values);

  $max = $values[$length - 1];
  $mean = $count / $length;
  $median = $values[$length / 2];

  $ssd =
    array_map(function($a) use($mean) {
      $v = $a - $mean;
      return $v * $v;
    }, $values);
  $stddev = sqrt(array_sum($ssd) / $length);

  $stats = (object)array(
    'count' => $count,
    'max' => round($max, $round),
    'mean' => round($mean, $round),
    'median' => round($median, $round),
    'stddev' => round($stddev, $round),
  );

  if ($normalize !== false)
  {
    $stats->normalized_count = round($count / $normalize, $round);
    $stats->normalized_max = round($max / $normalize, $round);
    $stats->normalized_mean = round($mean / $normalize, $round);
    $stats->normalized_median = round($median / $normalize, $round);
    $stats->normalized_stddev = round($stddev / $normalize, $round);
  }

  return $stats;
}

/**
 * generate a query that summarizes a table based on time intervals
 *
 * WARNING! This function does NOT escape any expressions!
 *
 * Time intervals are passed in as a parameter.
 *
 * - $intervals is an array of time intervals with the key being the
 *   interval start (exclusive), and the value being the interval end
 *   (inclusive).  Interval values are in unix time.
 * - $table is an sql expression and is the table to act on
 * - $expr is an sql expression to summarize on.  The expression
 *   EXPR_FIELD is substituted with the parameter $expr_pos or $expr_neg
 *   depending on the interval condition
 *   Examples are:
 *   - COUNT(DISTINCT EXPR_FIELD), user_id, NULL
 *   - SUM(EXPR_FIELD), update_count+1, 0
 * - $expr_pos and $expr_neg should either both be strings or both be
 *   arrays.  If $expr_pos and $expr_neg are arrays, they are substitued
 *   according to their array keys.  $expr_neg must contain all the
 *   array keys found in $expr_pos.
 * - $field_begin is required and is the field to check inside the
 *   interval
 * - $field_end is optional and is also used for interval checking if
 *   it is provided
 *
 * Return an array of time intervals with the associated expression.
 * Array format is (time interval => expr value)
 *
 * @param array
 * @param string
 * @param string
 * @param string|array
 * @param string|array
 * @param string
 * @param string
 * @return array
 */
function interval_query($intervals, $table, $expr, $expr_pos, $expr_neg, $field_begin, $field_end = null)
{
  $i = 0;
  $fields = array();
  foreach ($intervals as $begin => $end)
  {
    $begin = dbtime($begin);
    $end = dbtime($end);

    $conditions = array();
    $conditions[] = "(({$field_begin} > '{$begin}') AND ({$field_begin} <= '{$end}'))";
    if (!empty($field_end))
    {
      $conditions[] = "(({$field_end} > '{$begin}') AND ({$field_end} <= '{$end}'))";
      $conditions[] = "(({$field_begin} < '{$begin}') AND ({$field_end} >= '{$end}'))";
    }
    $conditions = implode(' OR ', $conditions);

    // convert a string expression into an array to make things
    // consistent
    if (is_string($expr_pos))
    {
      $expr_pos = array('EXPR_FIELD' => $expr_pos);
      $expr_neg = array('EXPR_FIELD' => $expr_neg);
    }

    // array substitution of $expr_pos and $expr_neg
    $expression = $expr;
    foreach ($expr_pos as $key => $expr_pos_val)
    {
      $expr_neg_val = $expr_neg[$key];

      $conditional_expression = "IF({$conditions}, {$expr_pos_val}, {$expr_neg_val})";
      $expression = str_replace($key, $conditional_expression, $expression);
    }

    $fields[] = "({$expression}) AS t{$i}";

    $i++;
  }
  $fields_str = implode(', ', $fields);

  // calculate range to be used to optimize the query;
  $min_key = min(array_keys($intervals));
  $max_key = max(array_keys($intervals));
  $min_val = min($intervals);
  $max_val = max($intervals);
  $min = dbtime(min($min_key, $min_val));
  $max = dbtime(max($max_key, $max_val));

  $where = '';
  if (empty($field_end))
  {
    $where = " WHERE {$field_begin} >= '{$min}' && {$field_begin} <= '{$max}'";
  }
  else
  {
    $where = " WHERE {$field_begin} <= '{$max}' && {$field_end} >= '{$min}'";
  }

  $sql = "SELECT {$fields_str} FROM {$table} {$where}";

  $ci = &get_instance();
  $results = $ci->db->query($sql)->row_array();

  $ret = array();
  $i = 0;
  foreach ($intervals as $begin => $end)
  {
    $ret[$begin] = $results["t{$i}"];
    $i++;
  }

  return $ret;
}

/**
 * generate interval arrays that can be passed into interval_query
 *
 * - $begin is the start time in unix time, or time() if null
 * - $end is the end time in unix time, or time() if null
 * - $interval is the interval time
 * - $cumulative is a boolean and will anchor $begin or $end depending
 *   on whether $begin < $end
 *
 * @param int
 * @param int
 * @param int
 * @return array
 */
function interval_create($begin, $end, $interval, $cumulative = false)
{
  $begin = (empty($begin)) ? time() : $begin;
  $end = (empty($end)) ? time() : $end;
  $interval = abs($interval);

  if (($begin == $end) or empty($interval))
  {
    return array();
  }

  $ret = array();
  if ($begin < $end)
  {
    while ($begin < $end)
    {
      if ($cumulative)
      {
        if ($begin < $end)
        {
          $ret[$begin] = $end;
        }

      }
      else
      {
        $ret[$begin] = $begin + $interval;
      }

      $begin += $interval;
    }

  }
  else
  {
    $cbegin = $begin;
    while ($begin > $end)
    {
      if ($cumulative)
      {
        $ret[$begin - $interval] = $cbegin;
      }
      else
      {
        $ret[$begin - $interval] = $begin;
      }

      $begin -= $interval;
    }

  }

  return $ret;
}
