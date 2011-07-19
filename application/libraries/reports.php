<?php
/**
 * the reports library
 *
 * This class manages complex queries and data structures for site-wide reports
 *
 * @package application
 * @subpackage libraries
 */
class Reports {
  /**********************************************
   * ADMIN PORTAL REPORTS 
   **********************************************/
  /**
   * countUsers
   *
   * Counts users' accounts that were created before the end date (total_users)
   * and between the start and end dates (new_users)
   *
   * @param {date} $start_date : a start date of the report
   * @param {date} $end_date : a end date of the report
   *
   * @return {object} : ->total_users, ->new_users
   */
  function countUsers($start_date = NULL, $end_date = NULL)
  {
    if ( !$start_date ) $start_date = date('Y-m-d');
    else $start_date = date('Y-m-d', strtotime($start_date));

    if ( !$end_date ) $end_date = date('Y-m-d');
    else $end_date = date('Y-m-d', strtotime($end_date));
    
    $query =
      "SELECT COUNT(*) as total_users, 
              sum(if(date(users.registration_date) >= '$start_date', 1, 0)) as new_users
        FROM users 
       WHERE date(users.registration_date) <= '$end_date'";
    
    $ci = &get_instance();    
    $res = $ci->db->query($query)->result();
    return $res[0];
  } // countUsers
  
  /**
   * countUsersDetails
   *
   * Counts users by categories and subcategories producing a full report with subtotals.
   * Null value in the 'subcategory' means that this row contains a subtotal for
   * the current category, null values in both grouping columns indicate a grand total row.
   * Method counts users that were registered before the end date (total_users)
   * and between the start and end dates (new_users)
   *
   * @param {date} $start_date : a start date of the report
   * @param {date} $end_date : a end date of the report
   *
   * @return {array:object} : ->category, ->subcategory, ->total_users, ->new_users
   */
  function countUsersDetails($start_date = NULL, $end_date = NULL)
  {
    if ( !$start_date ) $start_date = date('Y-m-d');
    else $start_date = date('Y-m-d', strtotime($start_date));

    if ( !$end_date ) $end_date = date('Y-m-d');
    else $end_date = date('Y-m-d', strtotime($end_date));
    
    $query = "
      select c.name category, s.name subcategory, count(distinct u.id) total_users,
              sum(if(date(u.registration_date) >= '$start_date', 1, 0)) as new_users
        from users_subcategories us, categories c, subcategories s, users u
       where s.id = us.subcategory_id and s.category_id=c.id and u.id=us.user_id
         and date(u.registration_date) <= '$end_date'
       group by c.name, s.name with rollup";
     
    $ci = &get_instance();    
    $res = $ci->db->query($query)->result();
    return $res;
  } // countUsersDetails

}