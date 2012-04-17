<?php
/**
 * the reports library
 *
 * This library manages complex queries and data structures for reports
 *
 * @package HTW
 * @subpackage admin_portal
 */
class reportPeriod implements Iterator
{
  public $keyFormat;
  public $SQLkeyFormat;
  public $NameFormat;
  protected $type;
  protected $startDate;
  protected $endDate;
  protected $firstDate;
  protected $lastDate;

  function __construct( $startDate = null, $endDate = null )
  {
    if( is_null($startDate) ) $this->startDate = strtotime('now');
    else $this->startDate = strtotime($startDate);
    if( is_null($endDate) ) $this->endDate = strtotime('now');
    else $this->endDate = strtotime($endDate);

    $years = date('Y', $this->endDate) - date('Y', $this->startDate);
    $months = $years*12 + date('m', $this->endDate) - date('m', $this->startDate);
    $weeks = $years*52 + date('W', $this->endDate) - date('W', $this->startDate);

    if( $months >= 4 ) $this->setType('month');
    elseif( $weeks >=3 ) $this->setType('week');
    else $this->setType('day');
  }

  public function getType()
  {
    return $this->type;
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
    if ( strtotime( date( 'Y-m-d', $this->firstDate ).' +1 '.$this->type ) > $this->endDate )
    { 
      $this->lastDate = NULL;
      return NULL;
    }
    else
    {
      $this->set( date( 'Y-m-d', $this->firstDate ).' +1 '.$this->type );
      return $this->name();
    }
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
    if($this->lastDate !== null)
    {
      return date( $this->NameFormat, $this->lastDate );
    }
    else
    {
      return null;
    }
  }

  public function firstDate()
  {
    return date( 'Y-m-d', $this->firstDate );
  }

  public function lastDate()
  {
    return date( 'Y-m-d', $this->lastDate );
  }

  // Iteration
  public function rewind() {}

  public function current()
  {
    return $this->name();
  }

  public function valid()
  {
    return $this->name();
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
  function countUsers($start_date = null, $end_date = null)
  {
    $this->prepareDates($start_date, $end_date);
    $ci = &get_instance();

    $query = "
       select count(distinct u.id) total_users,
              count(distinct a.user_id) as total_active_users,
              count(distinct if(date(a.date) >= '$start_date' and date(a.date) <= '$end_date', u.id, null)) as active_users,
              count(distinct if(date(u.registration_date) >= '$start_date' and date(u.registration_date) <= '$end_date', u.id, null)) new_users,
              count(distinct
                if(date(a.date) >= '$start_date' and date(a.date) <= '$end_date', u.id, null),
                if(date(u.registration_date) >= '$start_date' and date(u.registration_date) <= '$end_date', u.id, null)
              ) new_active_users
         from users u
         left join user_activity_history a on a.user_id=u.id";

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
  function countUsersHistory($start_date = null, $end_date = null)
  {
    $this->prepareDates($start_date, $end_date);
    $ci = &get_instance();

    // Calculate number of users as of the start date
    $query = "
      select count(distinct users.id) cnt
        from users
       where date(registration_date) < '$start_date'";
    $result = $ci->db->query($query)->result();
    $startUsers = $result[0]->cnt;

    // Generate a proper retort period object.
    $period = new reportPeriod( $start_date, $end_date );

    // Create resulting array
    $aRes = array();

    // Execute query
    $query = "
      select date_format(registration_date, '{$period->SQLkeyFormat}') array_key,
             count(distinct users.id) cnt
        from users
       where date(registration_date) >= '$start_date' and date(registration_date) <= '$end_date'
       group by date_format(registration_date, '{$period->SQLkeyFormat}') asc";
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
            'new_users'   => round($cur->cnt/$period->countDays(), 1),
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

    return array('data' => $aRes, 'period' => $period->getType());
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
  function countUsersCategories($start_date = null, $end_date = null)
  {
    $this->prepareDates($start_date, $end_date);

    $query = "
       select c.name category, c.id category_id,
              count(distinct us.user_id) total_users,
              count(distinct a.user_id) as total_active_users,
              count(distinct u.id) new_users,
              count(distinct if(date(a.date) >= '$start_date' and date(a.date) <= '$end_date', us.user_id, null)) as active_users,
              count(distinct
                if(date(a.date) >= '$start_date' and date(a.date) <= '$end_date', us.user_id, null),
                if(date(u.registration_date) >= '$start_date' and date(u.registration_date) <= '$end_date', us.user_id, null)
              ) new_active_users
         from categories c
         join subcategories s on s.category_id=c.id
         join users_subcategories us on s.id = us.subcategory_id
         left join (select * from users where date(registration_date) >= '$start_date' and date(registration_date) <= '$end_date') u on u.id=us.user_id
         left join user_activity_history a on a.user_id=us.user_id
        where c.type=1
        group by c.name asc";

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
  function summaryCampaigns($all = false, $startDate = null, $endDate = null)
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

    // Apply date filters if necessary
    $jobDate = '';
    $contestDate = '';
    $userDate = '';
    if( $startDate )
    {
      $startDate = date('Y-m-d', strtotime($startDate));
      $jobDate .= " and jobs.project_date >= '$startDate'";
      $contestDate .= " and contests.project_date >= '$startDate'";
      $userDate .= " and u.registration_date >= '$startDate'";
    }

    if( $endDate )
    {
      $endDate = date('Y-m-d', strtotime($endDate));
      $jobDate .= " and jobs.project_date <= '$endDate'";
      $contestDate .= " and contests.project_date <= '$endDate'";
      $userDate .= " and u.registration_date <= '$endDate'";
    }

    if( $userDate ) $userDate = ' where exists (select * from users u where u.id=uc.user_id'.$userDate.')';

    $query = "
      select $group campaign, $id campaign_id, if(c.expiry > now(), 0, 1) campaign_expired, c.code,
             count(distinct uc.user_id) total_users,
             sum(if((contests.owner_id is not null or jobs.owner_id is not null),1,0)) active_clients,
             sum(if((applications.provider_id is not null or entries.designer_id is not null),1,0)) active_contractors,
             sum(contests.cnt_created) cnt_contests_created,
             sum(contests.cnt_open)+sum(contests.cnt_wrapup) cnt_contests_open,
             sum(contests.cnt_finished) cnt_contests_finished,
             sum(contests.budget) contests_budget,
             sum(contests.paid) contests_paid,
             sum(jobs.cnt_created) cnt_jobs_created,
             sum(jobs.cnt_deleted) cnt_jobs_deleted,
             sum(jobs.cnt_open) cnt_jobs_open,
             sum(jobs.cnt_closed) cnt_jobs_closed,
             sum(jobs.cnt_hired) cnt_jobs_hired,
             sum(jobs.cnt_finished) cnt_jobs_finished,
             sum(jobs.budget) jobs_budget,
             sum(jobs.paid) jobs_paid,
             sum(ifnull(contests.budget,0))+sum(ifnull(jobs.budget,0)) total_budget,
             sum(ifnull(contests.paid,0))+sum(ifnull(jobs.paid,0)) total_paid,
             (sum(ifnull(contests.paid,0))+sum(ifnull(jobs.paid,0)))/(count(distinct contests.owner_id)+count(distinct jobs.owner_id)) client_value
      from campaigns c
      left outer join users_campaigns uc on uc.campaign_id=c.id
      left outer join dt_combined_projects contests on uc.user_id=contests.owner_id $contestDate
      left outer join fr_combined_jobs jobs on uc.user_id=jobs.owner_id $jobDate
      left outer join (select cd.provider_id from fr_candidates cd
                        where cd.status > 1 group by cd.provider_id) applications
                   on uc.user_id=applications.provider_id
      left outer join (select e.designer_id from dt_entries e
                        where e.deleted = 0 group by e.designer_id) entries
                   on uc.user_id=entries.designer_id
      $userDate group by $group order by 3 asc, 1 asc";

    $ci = &get_instance();
    $res = $ci->db->query($query)->result();

    return $res;
  } // summaryCampaigns

  /**
   * notifications
   *
   * Generates users email notifications statistics
   *
   * @return {array:object} : ->event_id, ->event_name, ->total_users, ->subscribed_users, ->sharing_users
   */
  function notifications()
  {
    $ci = &get_instance();
    $ci->load->model('notification');

    $query = "
       select event_id, '' event_name, count(*) total_users, sum(if(wants_email=1,1,0)) subscribed_users, sum(if(wants_sharing=1,1,0)) sharing_users from users_settings group by event_id";

    $res = $ci->db->query($query)->result();
    foreach( $res as $key => $value )
    {
      if(isset(notification::$_SUB_GROUPS[$value->event_id]['label']))
        $value->event_name = notification::$_SUB_GROUPS[$value->event_id]['label'];

      // event #26 (new jobs and contests) is a special case: we should not rely on
      // the users_settings table because there is a number of ways to subscribe for
      // this event outside the settings page
      if( $value->event_id == 26 )
      {
        $query = "select count(*) cnt from subscriptions where message_type=50004";
        $value->subscribed_users = $ci->db->query($query)->row(0)->cnt;
      }
    }

    return $res;
  } // notifications
}