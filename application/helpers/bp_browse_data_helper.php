<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
  /**
   * because we shouldn't know what context $bp_browse_data is defined
   * in, return the array in the following function
   *
   * @return array
   */
  function bp_browse_data()
  {
    // main buffer array to return
    $bp_data = array();

    // standard atdf values
    $std_atdf =
      array(
        60 * 60 => array(
          'label' => 'hour',
          'data'  => array(24 * 7 => '1 week', 24 * 14 => '2 weeks')
        ),
        60 * 60 * 24 => array(
          'label' => 'day',
          'data'  => array(30 => '1 month', 60 => '2 months', 90 => '3 months')
        ),
        60 * 60 * 24 * 7 => array(
          'label' => 'week',
          'data'  => array(8 => '2 months', 12 => '3 months', 26 => '6 months', 39 => '9 months', 52 => '12 months', 78 => '18 months', 104 => '24 months')
        ),
        60 * 60 * 24 * 30 => array(
          'label' => 'month',
          'data'  => array(12 => '1 year', 24 => '2 years', 36 => '3 years', 48 => '4 years')
        ),
      );

    // standard counts
    $std_count =
      array(
        1 => array(
          'label' => 1,
          'data'  => array(10 => 10, 25 => 25, 50 => 50, 100 => 100, 250 => 250)
        ),
        2 => array(
          'label' => 2,
          'data'  => array(10 => 10, 25 => 25, 50 => 50, 100 => 100, 250 => 250)
        ),
        5 => array(
          'label' => 5,
          'data'  => array(10 => 10, 25 => 25, 50 => 50, 100 => 100)
        ),
        10 => array(
          'label' => 10,
          'data'  => array(10 => 10, 25 => 25, 50 => 50)
        ),
      );

    // standard percents
    $std_percent =
      array(
        '0.01' => array(
          'label' => '1%',
          'data'  => array(100 => 100)
        ),
        '0.02' => array(
          'label' => '2%',
          'data'  => array(50 => 50)
        ),
        '0.05' => array(
          'label' => '5%',
          'data'  => array(20 => 20)
        ),
        '0.10' => array(
          'label' => '10%',
          'data'  => array(10 => 10)
        ),
        '0.142857' => array(
          'label' => '14% (100/7)',
          'data'  => array(7 => 7)
        ),
        '0.07142857' => array(
          'label' => '7% (100/14)',
          'data'  => array(14 => 14)
        ),
      );

    // define bp browse data definitions

    // bp_user_stats
    $bp_data[] =
      array(
        'label' => 'user stats: time since users were last online',
        'desc'  => 'number of users / time since users were last online',
        'table' => 'bp_user_stats',
        'field' => 'atdf_last_online',
        'data'  => $std_atdf,
      );

    // bp_freelancer_stats
    foreach(array('winners', 'entered', 'applicants', 'worked', 'invited') as $value)
    {
      $bp_data[] =
        array(
          'label' => "freelancer stats: {$value} count",
          'desc'  => "number of {$value} (for each freelancer) / count",
          'table' => "bp_freelancer_stats",
          'field' => "{$value}_count",
          'data'  => $std_count,
        );

      $bp_data[] =
        array(
          'label' => "freelancer stats: time since last {$value}",
          'desc'  => "number of {$value} (for each freelancer) / time since freelance last {$value}",
          'table' => "bp_freelancer_stats",
          'field' => "atdf_{$value}_date",
          'data'  => $std_atdf,
        );
    }

    foreach(array('entered', 'worked', 'won') as $value)
    {
      $bp_data[] =
        array(
          'label' => "freelancer stats: time from registration until {$value}",
          'desc'  => "number of {$value} (for each freelancer) / time from registration until {$value}",
          'table' => "bp_freelancer_stats",
          'field' => "time_to_{$value}",
          'data'  => $std_atdf,
        );
    }

    $bp_data[] =
      array(
        'label' => 'freelancer stats: number of entries before winning entry',
        'desc'  => 'number of users / number of entries before winning entry',
        'table' => 'bp_freelancer_stats',
        'field' => 'entries_before_winner',
        'data'  => $std_count,
      );

    $bp_data[] =
      array(
        'label' => 'freelancer stats: number of entries per winning entry',
        'desc'  => 'number of users / number of entries per winning entry',
        'table' => array(
          'table' => 'bp_project_time_to_entry',
          'normalize' => 'project_id',
        ),
        'field' => 'entries_per_winner',
        'data'  => $std_count,
      );

    $bp_data[] =
      array(
        'label' => 'project stats: time to entry',
        'desc'  => 'number of entries / time to entry',
        'table' => 'bp_project_time_to_entry',
        'field' => 'time_to_entry',
        'data'  => $std_atdf,
      );

    $bp_data[] =
      array(
        'label' => 'project stats: time to entry (skip entries without timestamp)',
        'desc'  => 'number of entries / time to entry',
        'table' => array(
          'table' => 'bp_project_time_to_entry',
          'filter' => array('percent_time_to_entry <' => 1),
          'normalize' => 'project_id',
        ),
        'field' => 'time_to_entry',
        'data'  => $std_atdf,
      );

    $bp_data[] =
      array(
        'label' => 'project stats: percent time to entry (skip entries without timestamp)',
        'desc'  => 'number of entries / percent time to entry',
        'table' => array(
          'table' => 'bp_project_time_to_entry',
          'filter' => array('percent_time_to_entry <' => 1),
          'normalize' => 'project_id',
        ),
        'field' => 'percent_time_to_entry',
        'data'  => $std_percent,
        'offset' => 0,
      );

    $bp_data[] =
      array(
        'label' => 'project stats: time to designer',
        'desc'  => 'number of designers / time to first entry',
        'table' => array(
          'table' => 'bp_project_time_to_designer',
          'normalize' => 'project_id',
        ),
        'field' => 'time_to_entry',
        'data'  => $std_atdf,
      );

    $bp_data[] =
      array(
        'label' => 'project stats: time to designer (skip entries without timestamp)',
        'desc'  => 'number of designers / time to first entry',
        'table' => array(
          'table' => 'bp_project_time_to_designer',
          'filter' => array('percent_time_to_entry <' => 1),
          'normalize' => 'project_id',
        ),
        'field' => 'time_to_entry',
        'data'  => $std_atdf,
      );

    $bp_data[] =
      array(
        'label' => 'project stats: percent time to designer (skip entries without timestamp)',
        'desc'  => 'number of designers / percent time to first entry',
        'table' => array(
          'table' => 'bp_project_time_to_designer',
          'filter' => array('percent_time_to_entry <' => 1),
          'normalize' => 'project_id',
        ),
        'field' => 'percent_time_to_entry',
        'data'  => $std_percent,
        'offset' => 0,
      );

    return $bp_data;
  }

  /**
   * interval browse data
   *
   * @return array
   */
  function interval_browse_data()
  {
    // main buffer array to return
    $interval_data = array();

    // standard atdf values
    $std_interval =
      array(
        1 * 60 => array(
          'label' => '1 minute',
          'data'  => array(60 => '1 hour', 120 => '2 hours', 180 => '3 hours', 240 => '4 hours', 300 => '5 hours', 360 => '6 hours', 420 => '7 hours', 480 => '8 hours', 540 => '9 hours', 600 => '10 hours', 660 => '11 hours', 720 => '12 hours', 780 => '13 hours', 840 => '14 hours', 900 => '15 hours', 960 => '16 hours', 1020 => '17 hours', 1080 => '18 hours', 1140 => '19 hours', 1200 => '20 hours', 1260 => '21 hours', 1320 => '22 hours', 1380 => '23 hours', 1440 => '24 hours'),
          'color' => '#000000 #111111 #222222 #333333 #444444 #555555 #666666 #777777 #888888 #999999 #aaaaaa #bbbbbb #cccccc #dddddd #eeeeee',
          'skip'  => 1,
        ),
        5 * 60 => array(
          'label' => '5 minutes',
          'data'  => array(12 * 24 => '1 day', 12 * 48 => '2 days', 12 * 72 => '3 days'),
          'color' => '#000000 #111111 #222222 #333333 #444444 #555555 #666666 #777777 #888888 #999999 #aaaaaa #bbbbbb',
        ),
        15 * 60 => array(
          'label' => '15 minutes',
          'data'  => array(4 * 24 => '1 day', 4 * 48 => '2 days', 4 * 72 => '3 days', 4 * 96 => '4 days', 4 * 120 => '5 days'),
          'color' => '#000000 #222222 #444444 #666666',
        ),
        60 * 60 => array(
          'label' => 'hour',
          'data'  => array(24 * 7 => '1 week', 24 * 14 => '2 weeks', 24 * 21 => '3 weeks', 24 * 28 => '4 weeks'),
          'color' => '#000000 #111111 #222222 #333333 #444444 #555555 #666666 #777777 #888888 #999999 #aaaaaa #bbbbbb',
        ),
        60 * 60 * 2 => array(
          'label' => '2 hours',
          'data'  => array(12 * 7 => '1 week', 12 * 14 => '2 weeks', 12 * 21 => '3 weeks', 12 * 28 => '4 weeks', 12 * 35 => '5 weeks', 12 * 42 => '6 weeks', 12 * 49 => '7 weeks', 12 * 56 => '8 weeks'),
          'color' => '#000000 #111111 #222222 #333333 #444444 #555555 #666666 #777777 #888888 #999999 #aaaaaa #bbbbbb',
        ),
        60 * 60 * 4 => array(
          'label' => '4 hours',
          'data'  => array(6 * 30 => '1 month', 6 * 60 => '2 months', 6 * 90 => '3 months', 6 * 120 => '4 months'),
          'color' => '#000000 #111111 #222222 #333333 #444444 #555555',
        ),
        60 * 60 * 12 => array(
          'label' => '12 hours',
          'data'  => array(2 * 30 => '1 month', 2 * 60 => '2 months', 2 * 90 => '3 months', 2 * 120 => '4 months'),
          'color' => '#000000 #111111 #222222 #333333 #444444 #555555 #666666 #777777 #888888 #999999 #aaaaaa #bbbbbb #cccccc #dddddd',
        ),
        60 * 60 * 24 => array(
          'label' => 'day',
          'data'  => array(30 => '1 month', 60 => '2 months', 90 => '3 months', 120 => '4 months', 150 => '5 months', 180 => '5 months', 210 => '7 months', 240 => '8 months'),
          'color' => '#000000 #111111 #222222 #333333 #444444 #555555 #666666',
        ),
        60 * 60 * 24 * 7 => array(
          'label' => 'week',
          'data'  => array(8 => '2 months', 12 => '3 months', 26 => '6 months', 39 => '9 months', 52 => '12 months', 78 => '18 months', 104 => '24 months'),
          'color' => '#000000 #222222 #444444 #666666',
        ),
        60 * 60 * 24 * 30 => array(
          'label' => 'month',
          'data'  => array(12 => '1 year', 24 => '2 years', 36 => '3 years', 48 => '4 years'),
          'color' => '#000000 #222222 #444444 #666666',
        ),
      );

    $interval_data[] =
      array(
        'label' => 'users online',
        'desc'  => 'number of users / interval',
        'table' => 'session_length',
        'expr' => 'COUNT(DISTINCT EXPR_FIELD)',
        'expr_pos' => 'user_id',
        'expr_neg' => 'NULL',
        'field_begin' => 'time_begin',
        'field_end' => 'modified',
        'data'  => $std_interval,
      );

    $interval_data[] =
      array(
        'label' => 'users actions',
        'desc'  => 'number of user actions / interval',
        'table' => 'session_length',
        'expr' => 'SUM(EXPR_FIELD)',
        'expr_pos' => 'update_count + 1',
        'expr_neg' => '0',
        'field_begin' => 'time_begin',
        'field_end' => 'modified',
        'data'  => $std_interval,
      );

    $interval_data[] =
      array(
        'label' => 'actions per user',
        'desc'  => 'number of actions per user / interval',
        'table' => 'session_length',
        'expr' => 'IF(COUNT(DISTINCT EXPR_FIELD2) > 0, SUM(EXPR_FIELD1) / COUNT(DISTINCT EXPR_FIELD2), 0)',
        'expr_pos' => array('EXPR_FIELD1' => 'update_count + 1', 'EXPR_FIELD2' => 'user_id'),
        'expr_neg' => array('EXPR_FIELD1' => '0', 'EXPR_FIELD2' => 'NULL'),
        'field_begin' => 'time_begin',
        'field_end' => 'modified',
        'data'  => $std_interval,
      );

    $interval_data[] =
      array(
        'label' => 'design contest entries',
        'desc'  => 'number of contest entries / interval',
        'table' => 'dt_entries',
        'expr' => 'COUNT(EXPR_FIELD)',
        'expr_pos' => 'id',
        'expr_neg' => 'NULL',
        'field_begin' => 'date',
        'data'  => $std_interval,
      );

    $interval_data[] =
      array(
        'label' => 'comments (including feedback)',
        'desc'  => 'number of comments / interval',
        'table' => 'comments',
        'expr' => 'COUNT(EXPR_FIELD)',
        'expr_pos' => 'id',
        'expr_neg' => 'NULL',
        'field_begin' => 'date',
        'data'  => $std_interval,
      );

    $interval_data[] =
      array(
        'label' => 'user: registration',
        'desc'  => 'number of registrations / interval',
        'table' => 'users',
        'expr' => 'COUNT(EXPR_FIELD)',
        'expr_pos' => 'id',
        'expr_neg' => 'NULL',
        'field_begin' => 'registration_date',
        'data'  => $std_interval,
      );

    $interval_data[] =
      array(
        'label' => 'user: last active',
        'desc'  => 'number of last active / interval',
        'table' => 'users',
        'expr' => 'COUNT(EXPR_FIELD)',
        'expr_pos' => 'id',
        'expr_neg' => 'NULL',
        'field_begin' => 'last_active',
        'data'  => $std_interval,
      );

    return $interval_data;
  }
