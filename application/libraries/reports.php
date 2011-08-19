<?php
/**
 * the reports library
 *
 * This library manages complex queries and data structures for reports
 *
 * @package reports
 * @subpackage admin_portal
 */
class reportPeriod {
  public $type;
  public $keyFormat;
  public $SQLkeyFormat;
  public $NameFormat;
  protected $startDate;
  protected $endDate;
  protected $firstDate;
  protected $lastDate;
  
  function __construct( $type, $startDate = null, $endDate = null )
  {
    $this->setType($type);
    if ( is_null($startDate) ) $this->startDate = strtotime('now');
    else $this->startDate = strtotime($startDate);
    if ( is_null($endDate) ) $this->endDate = strtotime('now');
    else $this->endDate = strtotime($endDate);
  }
  
  public function setType( $type )
  {
    $this->type = $type;
    if( $this->type == 'month' )  // Monthly report
    {
      $this->keyFormat = 'Y-m';
      $this->SQLkeyFormat = '%Y-%m';
      $this->NameFormat = 'M Y';
    }
    elseif( $this->type == 'week' ) // Weekly report
    {
      $this->keyFormat = 'Y-W';
      $this->SQLkeyFormat = '%x-%v';
      $this->NameFormat = 'm/d/y';
    }
    elseif( $this->type == 'day' ) // Daily report
    {
      $this->keyFormat = 'Y-m-d';
      $this->SQLkeyFormat = '%Y-%m-%d';
      $this->NameFormat = 'm/d/y';
    }
  }
  
  public function set( $date )
  {
    //return date('Y-m-d',strtotime($start_date.' -1 '.$period))
    if ( $this->type == 'month' )
    {
      $this->firstDate = strtotime( date( 'Y-m', strtotime($date) ) );
      $this->lastDate = strtotime( date( 'Y-m-d', $this->firstDate ).' +1 month -1 day' );
    }
    elseif( $this->type == 'week' )
    {
      $day = date('w', strtotime($date));
      if ( $day == 0 ) $day = 7; // Sunday
      $day--;
      $this->firstDate = strtotime( date( 'Y-m-d', strtotime($date) ).' -'.$day.' days' );
      $this->lastDate = strtotime( date( 'Y-m-d', strtotime($date) ).' +'.(6-$day).' days' );
    }
    elseif( $this->type == 'day' )
    {
      $this->firstDate = strtotime($date);
      $this->lastDate = strtotime($date);
    }
    
    if ( $this->firstDate < $this->startDate ) $this->firstDate = $this->startDate;
    if ( $this->lastDate > $this->endDate ) $this->lastDate = $this->endDate;
  }
  
  public function next()
  {
    if ( strtotime( date( 'Y-m-d', $this->firstDate ).' +1 '.$this->type ) > $this->endDate ) return false;
    $this->set( date( 'Y-m-d', $this->firstDate ).' +1 '.$this->type );
    return true;
  }
  
  public function countDays()
  {
    return round(1 + ($this->lastDate - $this->firstDate)/(60*60*24),0);
  }
  
  public function key()
  {
    return date( $this->keyFormat, $this->firstDate );
  }
  
  public function name()
  {
    return date( $this->NameFormat, $this->lastDate );
  }
  
  public function firstDate()
  {
    return date( 'Y-m-d', $this->firstDate );
  }
  
  public function lastDate()
  {
    return date( 'Y-m-d', $this->lastDate );
  }
}

class reports {
  /**********************************************
   * SUPPORT
   **********************************************/
  /**
   * prepareDates
   *
   * format start and end dates
   * 
   * @param {date} $start_date : a start date of the report
   * @param {date} $end_date : a end date of the report
   */
  protected function prepareDates(&$start_date, &$end_date)
  {
    // Check start date and set it to 'today' if it is not set yet
    if ( !$start_date ) $start_date = date('Y-m-d');
    else $start_date = date('Y-m-d', strtotime($start_date));

    // Check end date and set it to 'today' if it is not set yet
    if ( !$end_date ) $end_date = date('Y-m-d');
    else $end_date = date('Y-m-d', strtotime($end_date));
  }

  /**********************************************
   * USER ACCOUNTS STATISTICS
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
    $this->prepareDates($start_date, $end_date);
    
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
   * countUsersHistory
   *
   * Produces a set of historical data counting number of new users
   * signed up during each period of time (day, week, month) and a total
   * number of users as of the end of that period
   *
   * @param {string} $period : 'day', 'week' or 'month'
   * @param {date} $start_date : a start date of the report
   * @param {date} $end_date : a end date of the report
   *
   * @return {array:object} : ->period_name, ->total_users, ->new_users
   */
  function countUsersHistory($period = 'month', $start_date = NULL, $end_date = NUL)
  {
    $this->prepareDates($start_date, $end_date);
    
    // Calculate number of users as of the start date
    $startUsers = $this->countUsers(null, date('Y-m-d', strtotime($start_date.' -1 day')))->total_users;

    // Generate a proper retort period object.
    $period = new reportPeriod( $period, $start_date, $end_date );

    // Create resulting array
    $aRes = array();
    
    // Execute query
    $ci = &get_instance();    
    $query = "
      select date_format(registration_date, '".$period->SQLkeyFormat."') array_key,
             count(users.id) cnt, count(a.user_id) active_users
        from users
        left outer join user_activity a on a.user_id=users.id
       where date(registration_date) >= '$start_date' and date(registration_date) <= '$end_date'
       group by date_format(registration_date, '".$period->SQLkeyFormat."') asc";
    $result = $ci->db->query($query)->result();
    
    // Process query results
    $prevUsers = $startUsers;
    $period->set($start_date);
    if ( count($result) > 0 )
    {
      foreach( $result as $cur )
      {
        do
        {
          $key = $period->key();
          $aRes[$key] = (object)array(
            'period_name' => $period->name(),
            'new_users'   => round($cur->cnt/$period->countDays(),1),
            'total_users' => $prevUsers + $cur->cnt
          );
          $period->next();
        }
        while ( $key != $cur->array_key );
  
        $prevUsers += $cur->cnt;
      }
    }
    else
    {
      $key = $period->key();
      $aRes[$key] = (object)array(
        'period_name' => $period->name(),
        'new_users'   => 0,
        'total_users' => $prevUsers
      );
    }
    return $aRes;
  } // countUsersHistory
  
  /**
   * countUsersCategories
   *
   * Counts users by categories of expertise. 
   * Users that were registered before the end date are counted as total_users
   * users that were registered between the start and end dates - as new_users
   *
   * @param {date} $start_date : a start date of the report
   * @param {date} $end_date : a end date of the report
   *
   * @return {array:object} : ->category, ->total_users, ->new_users
   */
  function countUsersCategories($start_date = NULL, $end_date = NULL)
  {    
    $this->prepareDates($start_date, $end_date);
    
    $query = "
       select c.name category, c.id category_id, count(u.id) total_users,
              sum(if(date(u.registration_date) >= '$start_date', 1, 0)) as new_users,
              count(a.user_id) active_users,
              sum(if((date(u.registration_date) >= '$start_date' and a.user_id is not null), 1, 0)) as new_active_users
         from users u
         join 
         (select us.user_id, s.category_id
            from users_subcategories us, subcategories s
           where s.id = us.subcategory_id 
           group by us.user_id, s.category_id) z on u.id=z.user_id
         join categories c on z.category_id=c.id and c.type=1
         left outer join user_activity a on a.user_id=u.id and (a.entries>0 or a.applications>0)
       where date(u.registration_date) <= '$end_date'
       group by c.name asc with rollup";
     
    $ci = &get_instance();    
    $res = $ci->db->query($query)->result();
    return $res;
  } // countUsersCategories
  
  /**
   * summaryCampaigns
   *
   * Produces a summary report for campaigns. 
   *
   * @param {boolean} $all : true  - show all campaigns in the report,
   *                         false - show only active campaigns (that are not expired)
   * 
   * @return {array:object} : ->campaign, ->total_users, ->new_users
   */
  function summaryCampaigns($all = false)
  {
    if ( !$all )
    {
      $group = 'if(c.expiry > now(), c.description, \' EXPIRED CAMPAIGNS\')';
      $id = 'if(c.expiry > now(), c.id, -1)';
    }
    else
    {
      $group = 'c.description';
      $id = 'c.id';
    }
    
    $query = "
      select $group campaign, $id campaign_id, if(c.expiry > now(), 0, 1) campaign_expired,
             count(distinct uc.user_id) total_users, 
             count(distinct contests.owner_id)+count(distinct jobs.owner_id) active_clients,
             count(distinct applications.provider_id)+count(distinct entries.designer_id) active_contractors,
             count(distinct contests.id) contests_cnt,
             sum(contests.budget) contests_budget,
             count(distinct jobs.id) jobs_cnt,
             sum(jobs.budget) jobs_budget
      from campaigns c
      left outer join users_campaigns uc on uc.campaign_id=c.id
      left outer join (select d.owner_id, p.id, sum(p.amount) budget
                         from dt_projects d, dt_prizes p
                        where d.status in (2,3,4) and d.id=p.project_id
                        group by d.owner_id, d.id) contests 
                   on uc.user_id=contests.owner_id
      left outer join (select j.owner_id, j.id, sum(j.budget) budget
                         from fr_jobs j 
                        where j.status in (1, 2, 4) and j.deleted=0
                        group by j.owner_id, j.id) jobs 
                   on uc.user_id=jobs.owner_id
      left outer join (select cd.provider_id from fr_candidates cd 
                        where cd.status in (1, 2, 3, 5, 7) group by cd.provider_id) applications 
                   on uc.user_id=applications.provider_id
      left outer join (select e.designer_id from dt_entries e 
                        where e.deleted = 0 group by e.designer_id) entries 
                   on uc.user_id=entries.designer_id
       group by $group order by 3 asc, 1 asc";
     
    $ci = &get_instance();    
    $res = $ci->db->query($query)->result();
    return $res;
  } // summaryCampaigns
  
  /**
   * marketingSummary
   *
   * Produces a marketing summary report. 
   *
   * @return {array:object} 
   */
  function marketingSummary($groupBy = 'project_type')
  {
    $group = 'c.description';
    $id = 'c.id';
    
    $query = "
      select $group group_name, $id campaign_id, if(c.expiry > now(), 0, 1) campaign_expired,
             count(distinct uc.user_id) total_users, 
             count(distinct contests.owner_id)+count(distinct jobs.owner_id) active_clients,
             count(distinct applications.provider_id)+count(distinct entries.designer_id) active_contractors,
             count(distinct contests.id) contests_cnt,
             sum(contests.budget) contests_budget,
             count(distinct jobs.id) jobs_cnt,
             sum(jobs.budget) jobs_budget
      from campaigns c
      left outer join users_campaigns uc on uc.campaign_id=c.id
      left outer join (select d.owner_id, p.id, sum(p.amount) budget
                         from dt_projects d, dt_prizes p
                        where d.status in (2,3,4) and d.id=p.project_id
                        group by d.owner_id, d.id) contests 
                   on uc.user_id=contests.owner_id
      left outer join (select j.owner_id, j.id, sum(j.budget) budget
                         from fr_jobs j 
                        where j.status in (1, 2, 4) and j.deleted=0
                        group by j.owner_id, j.id) jobs 
                   on uc.user_id=jobs.owner_id
      left outer join (select cd.provider_id from fr_candidates cd 
                        where cd.status in (1, 2, 3, 5, 7) group by cd.provider_id) applications 
                   on uc.user_id=applications.provider_id
      left outer join (select e.designer_id from dt_entries e 
                        where e.deleted = 0 group by e.designer_id) entries 
                   on uc.user_id=entries.designer_id
       group by $group order by 3 asc, 1 asc";
     
    $ci = &get_instance();    
    $res = $ci->db->query($query)->result();
    return $res;
  } // marketingSummary
}