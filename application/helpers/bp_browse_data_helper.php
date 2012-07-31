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
          'data'  => array(30 => '1 month', 60 => '2 months')
        ),
        60 * 60 * 24 * 7 => array(
          'label' => 'week',
          'data'  => array(8 => '2 months', 12 => '3 months', 16 => '4 months')
        ),
      );

    // define bp browse data definitions

    $bp_data[] =
      array(
        'label' => 'time since users were last online',
        'desc'  => 'number of users / time since users were last online',
        'table' => 'bp_user_stats',
        'field' => 'atdf_last_online',
        'data'  => $std_atdf,
      );

    foreach(array('winners', 'entered', 'applicants', 'worked', 'invited') as $value)
    {
      $bp_data[] =
        array(
          'label' => "freelancer stats: {$value} count",
          'desc'  => "number of {$value} / count",
          'table' => "bp_freelancer_stats",
          'field' => "{$value}_count",
          'data'  => array(
            1 => array(
              'label' => 1,
              'data'  => array(10 => 10, 25 => 25, 50 => 50, 100 => 100)
            ),
            2 => array(
              'label' => 2,
              'data'  => array(10 => 10, 25 => 25, 50 => 50)
            ),
            5 => array(
              'label' => 5,
              'data'  => array(10 => 10, 25 => 25)
            ),
            10 => array(
              'label' => 10,
              'data'  => array(10 => 10)
            ),
          ),
        );
    }

    return $bp_data;
  }
