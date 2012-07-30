<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
  /**
   * because we shouldn't know what context $bp_browse_data is defined
   * in, return the array in the following function
   *
   * @return array
   */
  function bp_browse_data()
  {
    // define bp browse data definitions
    return array(
      (object)array(
        'label' => 'time since users were last online',
        'desc'  => 'number of users / time since users were last online',
        'table' => 'bp_user_stats',
        'field' => 'atdf_last_online',
        'data'  => array(
          60 * 60 => (object)array(
            'label' => 'hour',
            'data'  => array(24 * 7 => '1 week', 24 * 14 => '2 weeks')
          ),
          60 * 60 * 24 => (object)array(
            'label' => 'day',
            'data'  => array(30 => '1 month', 60 => '2 months')
          ),
          60 * 60 * 24 * 7 => (object)array(
            'label' => 'week',
            'data'  => array(8 => '2 months', 12 => '3 months', 16 => '4 months')
          ),
        ),
      ),
    );
  }
