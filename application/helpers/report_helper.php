<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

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
function bucket_linear($table, $field, $interval, $count, $open_ended = false, $ignore_null = true, $cumulative = false)
{
  // $count needs to increase by 1 if not open_ended because we want to
  // generate the capping value
  $count += ($open_ended) ? 0 : 1;

  $values = array();
  for ($i = 0; $i < $count; $i++)
  {
    $values[$i] = $i * $interval;
  }

  return bucket_values($table, $field, $values, $open_ended, $ignore_null, $cumulative);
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
 * If $table is null, do not call db->from.  If $field is an expression,
 * the expression will be replicated across all buckets.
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
function bucket_values($table, $field, $values, $open_ended = false, $ignore_null = true, $cumulative = false)
{
  $count = count($values);
  if
  (
    (($count < 1) && $open_ended) ||
    (($count < 2) && (!$open_ended))
  )
  {
    return array();
  }

  $ci = &get_instance();

  if (!empty($table))
  {
    $ci->db->from($table);
  }

  if ($ignore_null)
  {
    $ci->db->where("($field) IS NOT NULL", null, false);
  }

  // don't offset $count if $open_ended
  $count -= ($open_ended) ? 0 : 1;
  for ($i = 0; $i < $count; $i++)
  {
    // set begin index according to $cumulative
    $i0 = ($cumulative) ? 0 : $i;

    if ($open_ended && ($i == ($count - 1)))
    {
      // last index for open-ended doesn't cap with max
      $ci->db->select("SUM(IF(({$field}) >= {$values[$i0]}, 1, 0)) AS b{$i}", false);
    }
    else
    {
      // sum on range
      $ci->db->select("SUM(IF(({$field}) >= {$values[$i0]} AND ({$field}) < {$values[$i + 1]}, 1, 0)) AS b{$i}", false);
    }

  }

  // run query on database, and unpack summary fields into array
  $row = $ci->db->get()->row();

  $ret = array();
  for ($i = 0; $i < $count; $i++)
  {
    $ret[$i] = (empty($row) || empty($row->{"b{$i}"})) ? 0 : $row->{"b{$i}"};
  }

  return $ret;
}

/**
 * generate a bar graph representation of $values
 *
 * $height is the height of the bar portion of the table.  If
 * $showValues is true, also show bar graph data.  If $scale is 0, then
 * determine the full scale of $values automatically.  Otherwise, use
 * $scale as the maximum value.  If $scale is less than the actual
 * maximum value of $values, there will be rendering errors.
 *
 * If $width is provided, set the width style in the table
 *
 * @param array
 * @param integer
 * @param boolean
 * @param double
 * @param integer
 * @access public
 * @return string
 */
function bargraph($values, $height = 100, $showValues = true, $scale = 0, $width = 0)
{
  // get scale
  $scale = ($scale > 0) ? $scale : max($values);

  // render graph
  $tr_bars = array();
  $tr_values = array();

  $td_style = 'style="padding: 0px 1px 0px 0px;"';
  foreach ($values as $value)
  {
    $h1 = (int)(($value / $scale) * $height);
    $h2 = $height - $h1;

    $tr_bars[] = "<td $td_style><div style=\"height: {$h2}px\">&nbsp;</div><div style=\"height: {$h1}px; background-color: black\">&nbsp;</div></td>";
    $tr_values[] = "<td $td_style>$value</td>";
  }

  // final output
  $width_str = ($width >= 0) ? "width: {$width}px;" : '';
  $buf = "<table style=\"border-collapse: collapse;$width_str\">";
  $buf .= '<tr style="font-size: 1px">' . join('', $tr_bars) . '</tr>';
  $buf .= ($showValues) ? '<tr>' . join('', $tr_values) . '</tr>' : '';
  $buf .= '</table>';

  return $buf;
}
