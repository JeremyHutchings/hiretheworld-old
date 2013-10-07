<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the admin controller
 *
 * Manages administrative functionality and reports
 *
 * @package HTW
 * @subpackage admin_portal
 * @todo clean up
 */
class Admin extends CI_Controller {
  /**
   * __construct
   *
   * class constrictor
   */
  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    if( $this->session->userdata('admin_id') )
    {
      $this->session->set_userdata('auth_user_id', $this->session->userdata('admin_id'));
      $this->session->unset_userdata('admin_id');
    }
    // bump memory limit for the entire controller
    ini_set('memory_limit', '512M');
  }

  /**
   * Checks if the current user has access to admin reports.
   * Call this function in the beginning of your report
   */
  protected function checkAccess()
  {
    if( !$this->auth_user->isAdministrator() )
    {
      $this->session->set_usermsg(4, 'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login');

      // need to exit because this method is called from another method
      exit_cleanup();
    }

  }

  /**
   * prepareSortOrder
   *
   * fetches sort order settings from the filters
   *
   * @param {array} &$filter : an original filter array
   * @param {array} &$data : a data array optionally containing default sort parameters
   *
   * @return {array}
   */
  static protected function prepareSortOrder(&$filter, &$data)
  {
    if( isset($filter['sort_by']) )
    {
      if( !empty($filter['sort_by']) ) $data['sort_by'] = $filter['sort_by'];
      unset( $filter['sort_by'] );
    }
    if( isset($filter['sort_order']) )
    {
      if( !empty($filter['sort_order']) ) $data['sort_order'] = $filter['sort_order'];
      unset( $filter['sort_order'] );
    }

    return array($data['sort_by'] => $data['sort_order']);
  } // prepareSortOrder

  /**
   * preparePagination
   *
   * fetches pagination settings from the filters
   *
   * @param {array} &$data : a data array optionally containing default sort parameters
   *
   * @return {array}
   */
  static protected function preparePagination(&$data)
  {
    if( !isset($data['page_number']) ) $data['page_number'] = 1;

    $pageNumber = $data['page_number'];
    $data['total_links'] = 10;
    if ( round($data['total_pages'] ) < $data['total_pages'] )
      $data['total_pages'] = round($data['total_pages'])+1;
    else
      $data['total_pages'] = round($data['total_pages']);

    if ( $pageNumber == $data['total_pages'] and $data['total_pages'] > $data['total_links'] )
      $data['first_page'] = $pageNumber - $data['total_links'] + 1;
    elseif ( $pageNumber >= $data['total_links'] )
      $data['first_page'] = $pageNumber - $data['total_links'] + 2;
    else
      $data['first_page'] = 1;
  } // preparePagination

  /**
   * If start/end is not set returns beginning of this year until today
   *
   * @param  {string} $start_date
   * @param  {string} $end_date
   * @return {object}
   */
  protected function prepareDates($start_date = null, $end_date = null, $start_year = false)
  {
    if( is_null($start_date) )
    {
      $last_month = ($start_year) ? 1 : date('m', strtotime('last month'));
      $last_year = date('Y', strtotime('last month'));
      $start_date = mktime(0, 0, 0, $last_month, 1, $last_year);
    }
    else
    {
      $start_date = strtotime($start_date);
    }
    $start_date = dbtime(strtotime('midnight', $start_date));

    if( is_null($end_date) )
    {
      $end_date = strtotime('23:59:59');
    }
    else
    {
      $end_date = strtotime($end_date);
    }
    $end_date = dbtime(strtotime('23:59:59', $end_date));

    return (object)array(
      'start_date' => $start_date,
      'end_date' => $end_date
    );
  }

  /**
   * index
   *
   * a default method that is getting called when no action is specified
   */
  public function index()
  {
    $this->checkAccess();

    $data['assets'] = get_assets('admin/welcome');

    $data['page_description'] = 'Welcome to Part-time Customer Service Land! Population: You';
    $data['page_title'] = 'Welcome to Part-time Customer Service Land!';
    $data['view'] = 'admin/admin-welcome';
    $this->load->view('includes/main', $data);
  }

  public function employers($start_date = null, $end_date = null)
  {
    $this->checkAccess();

    $dates = $this->prepareDates($start_date, $end_date, true);

    $this->load->library('reports');
    $this->load->library('HTW_Debug');

    $this->load->model('htw_user');

    $period = new reportPeriod($dates->start_date, $dates->end_date);
    $period->setType('month');


    $active_employers = $this->db->query("
      select  date_format(z.date, '{$period->SQLkeyFormat}') array_key, count(distinct z.user_id) cnt
       from reports_employers z
      WHERE date(z.date) >= '{$dates->start_date}'
       and date(z.date) <= '{$dates->end_date}'
      GROUP BY date_format(z.date, '{$period->SQLkeyFormat}') ASC
    ")->result();

    $new_employers = $this->db->query("
      select date_format(date, '{$period->SQLkeyFormat}') array_key, count(distinct z.user_id) cnt
        from (select z1.user_id, min(z1.date) as date from reports_employers z1 group by z1.user_id) z
       WHERE date(z.date) >= '{$dates->start_date}'
        and date(z.date) <= '{$dates->end_date}'
       GROUP BY date_format(z.date, '{$period->SQLkeyFormat}') ASC
    ")->result();

    $repeat_employers = $this->db->query("
      select date_format(l.modified, '{$period->SQLkeyFormat}') array_key, count(distinct l.user_id) cnt
        from ledger l
      where l.credit = 0
        and l.status = 1
        and l.type IN (0, 16)
        and (l.x_user_id is null or l.user_id != l.x_user_id) and l.x_project_id is not null
        and l.user_id IS NOT NULL
        and (l.attr & 32768 = 0)
        and date(l.modified) >= '{$dates->start_date}' and date(l.modified) <= '{$dates->end_date}'
        and exists
        (
          select l2.user_id
          from ledger l2
          where l2.credit = 0
            and l2.status = 1
            and l2.type IN (0, 16)
            and (l2.x_user_id is null or l2.user_id!=l2.x_user_id) and l2.x_project_id is not null
            and l2.user_id IS NOT NULL
            and l2.user_id = l.user_id
            and (l2.attr & 32768 = 0)
            and date_format(l2.modified, '{$period->SQLkeyFormat}') < date_format(l.modified, '{$period->SQLkeyFormat}')
        )
        GROUP BY array_key ASC
     ")->result();

    $repeat_employers_freelance = $this->db->query("
      select date_format(l.modified, '{$period->SQLkeyFormat}') array_key, count(distinct l.user_id) cnt
        from ledger l
        join projects p on p.project_id = l.project_id
      where l.credit = 0
        and l.status = 1
        and l.type IN (0, 16)
        and (l.x_user_id is null or l.user_id != l.x_user_id) and l.x_project_id is not null
        and l.user_id IS NOT NULL
        and (l.attr & 32768 = 0)
        and date(l.modified) >= '{$dates->start_date}' and date(l.modified) <= '{$dates->end_date}'
        and p.project_type IN (3,101)
        and p.project_fraud = 0
        and exists
        (
          select l2.user_id
          from ledger l2
          where l2.credit = 0
            and l2.status = 1
            and l2.type IN (0, 16)
            and (l2.x_user_id is null or l2.user_id!=l2.x_user_id) and l2.x_project_id is not null
            and l2.user_id IS NOT NULL
            and l2.user_id = l.user_id
            and (l2.attr & 32768 = 0)
            and date_format(l2.modified, '{$period->SQLkeyFormat}') < date_format(l.modified, '{$period->SQLkeyFormat}')
        )
        GROUP BY array_key ASC
     ")->result();

    $new_inactive_employers = $this->db->query("
      SELECT date_format(date, '{$period->SQLkeyFormat}') array_key, count(*) cnt
       FROM users_system_messages u
      WHERE date(u.date) >= '{$dates->start_date}'
       and date(u.date) <= '{$dates->end_date}'
       and message_id = 10
       and action_id = 1
       and NOT EXISTS(
        select * from reports_employers e where e.user_id = u.user_id
           and date(e.date) >= '{$dates->start_date}'
           and date(e.date) <= '{$dates->end_date}')
      GROUP BY date_format(date, '{$period->SQLkeyFormat}') ASC
    ")->result();

    // Total number of employers
    $start_employer_count = $this->db->query("
      SELECT count(distinct user_id) cnt FROM employers e
      JOIN users u ON u.id = e.user_id
      WHERE date(registration_date) < '{$dates->start_date}'
    ")->row()->cnt;

    $total_employers = $this->db->query("
      select  date_format(u.registration_date, '{$period->SQLkeyFormat}') array_key, count(distinct user_id) cnt
       from employers e
       JOIN users u ON u.id = e.user_id
      WHERE date(u.registration_date) >= '{$dates->start_date}'
       and date(u.registration_date) <= '{$dates->end_date}'
      GROUP BY date_format(u.registration_date, '{$period->SQLkeyFormat}') ASC
    ")->result();


    $total_employers_key = array();
    $prev_val = $start_employer_count;
    foreach( $total_employers as $cur )
    {
      $total_employers_key[$cur->array_key] = $prev_val + $cur->cnt;
      $prev_val += $cur->cnt;
    }

    $start_user_count = $this->db->query("
      SELECT count(*) cnt FROM users
      WHERE date(registration_date) < '{$dates->start_date}'
      ")->row()->cnt;

    $new_users_per_month = $this->db->query("
      SELECT date_format(registration_date, '{$period->SQLkeyFormat}') array_key, count(*) cnt FROM users
      WHERE date(registration_date) >= '{$dates->start_date}' and date(registration_date) <= '{$dates->end_date}'
      GROUP BY date_format(registration_date, '{$period->SQLkeyFormat}') ASC
    ")->result();

    $total_users_key = array();
    $prev_val = $start_user_count;
    foreach( $new_users_per_month as $cur )
    {
      $total_users_key[$cur->array_key] = $prev_val + $cur->cnt;
      $prev_val += $cur->cnt;
    }

    $total_published_projects = $this->db->query("
      SELECT date_format(publish_date, '{$period->SQLkeyFormat}') array_key, count(*) cnt
       FROM fr_jobs
      WHERE date(publish_date) >= '{$dates->start_date}'  and publish_date > '0000-00-00 00:00:00'
       and date(publish_date) <= '{$dates->end_date}'
       and status IN (2,4) and deleted = 0
      GROUP BY date_format(publish_date, '{$period->SQLkeyFormat}') ASC
    ")->result();

    $total_published_projects_key = array();
    foreach( $total_published_projects as $cur )
    {
      $total_published_projects_key[$cur->array_key] = $cur->cnt;
    }

    $total_published_contests = $this->db->query("
      SELECT date_format(start_date, '{$period->SQLkeyFormat}') array_key, count(*) cnt
       FROM dt_projects
      WHERE date(start_date) >= '{$dates->start_date}'
       and date(start_date) <= '{$dates->end_date}'
       and status IN (2,3,4)
      GROUP BY date_format(start_date, '{$period->SQLkeyFormat}') ASC
    ")->result();

    $total_published_contests_key = array();
    foreach( $total_published_contests as $cur )
    {
      $total_published_contests_key[$cur->array_key] = $cur->cnt;
    }

    $total_spend = $this->db->query("
      select date_format(l.modified, '{$period->SQLkeyFormat}') array_key,
             sum(if(type in (1024, 1040, 1056), (l.debit - l.credit) , 0)) htw, sum( l.debit - l.credit ) total
        from ledger l
        join projects p on p.project_id = l.project_id
        join invoices inv on inv.id = l.invoice_id
       where
         (
           (
             l.credit = 0
             and ((attr = 4 and l.project_id=l.x_project_id and l.user_id=l.x_user_id)
             or ((x_user_id is null or l.user_id != l.x_user_id) and x_project_id is not null))
           )
           or
           (
             inv.action & 0xff000108 = 0x7d000108
             and l.x_user_id IS NULL
           )
         )

         and p.project_fraud = 0
         and l.status = 1
         and (attr & 32768 = 0)
         and date(l.modified) >= '{$dates->start_date}'
         and date(l.modified) <= '{$dates->end_date}'
      GROUP BY date_format(l.modified, '{$period->SQLkeyFormat}') ASC
    ")->result();

    $total_spend_key = array();
    foreach( $total_spend as $cur )
    {
      $total_spend_key[$cur->array_key] = array(
        'htw'   => $cur->htw,
        'total' => $cur->total
      );
    }


    $data['active_employers'] = $active_employers;
    $data['new_employers'] = $new_employers;
    $data['repeat_employers'] = $repeat_employers;
    $data['repeat_employers_freelance'] = $repeat_employers_freelance;
    $data['new_inactive_employers'] = $new_inactive_employers;

    $data['start_employer_count'] = $start_employer_count;
    $data['total_employers_key'] = $total_employers_key;

    $data['start_user_count'] = $start_user_count;
    $data['total_users_key'] = $total_users_key;

    $data['total_published_projects_key'] = $total_published_projects_key;
    $data['total_published_contests_key'] = $total_published_contests_key;
    $data['total_spend_key'] = $total_spend_key;

    $data['period'] = $period;

    $data['start_date'] = $dates->start_date;
    $data['end_date'] = $dates->end_date;
    $data['allow_no_dates'] = false;

    $data['assets'] = get_assets('admin/employers');

    $data['page'] = 'employers';
    $data['page_description'] = '';
    $data['page_title'] = 'Employers Report';
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/employers';

    $this->load->view('includes/main', $data);
  }

  public function freelancers($start_date = null, $end_date = null)
  {
    $this->checkAccess();

    $dates = $this->prepareDates($start_date, $end_date, true);

    $this->load->library('reports');
    $this->load->library('HTW_Debug');

    $period = new reportPeriod($dates->start_date, $dates->end_date);
    //$period->setType('month');

    // Total number of freelancers
    $start_freelancer_count = $this->db->query("
      SELECT count(distinct user_id) cnt FROM reports_freelancers c
      JOIN users u ON u.id = c.user_id
      WHERE date(registration_date) < '{$dates->start_date}'
      ")->row()->cnt;

    $total_freelancers = $this->db->query("
      select  date_format(u.registration_date, '{$period->SQLkeyFormat}') array_key, count(distinct user_id) cnt from reports_freelancers c
      JOIN users u ON u.id = c.user_id
      WHERE date(u.registration_date) >= '{$dates->start_date}' and date(u.registration_date) <= '{$dates->end_date}'
      GROUP BY date_format(u.registration_date, '{$period->SQLkeyFormat}') ASC
      ")->result();

    $new_inactive_freelancers = $this->db->query("
      SELECT date_format(date, '{$period->SQLkeyFormat}') array_key, count(*) cnt
       FROM users_system_messages u
      WHERE date(u.date) >= '{$dates->start_date}'
       and date(u.date) <= '{$dates->end_date}'
       and message_id = 10
       and action_id = 2
       and NOT EXISTS(
        select * from reports_freelancers e where e.user_id = u.user_id
           and date(e.date) >= '{$dates->start_date}'
           and date(e.date) <= '{$dates->end_date}')
      GROUP BY date_format(date, '{$period->SQLkeyFormat}') ASC
    ")->result();

    $active_freelancers = $this->db->query("
      select  date_format(f.date, '{$period->SQLkeyFormat}') array_key, count(distinct f.user_id) cnt from reports_freelancers f
      WHERE date(f.date) >= '{$dates->start_date}' and date(f.date) <= '{$dates->end_date}'
      GROUP BY date_format(f.date, '{$period->SQLkeyFormat}') ASC
      ")->result();

    $new_freelancers = $this->db->query("
      select  date_format(date, '{$period->SQLkeyFormat}') array_key, count(distinct z.user_id) cnt
      from (select z1.user_id, min(z1.date) as date from reports_freelancers z1 group by z1.user_id) z
      WHERE date(z.date) >= '{$dates->start_date}' and date(z.date) <= '{$dates->end_date}'
      GROUP BY date_format(z.date, '{$period->SQLkeyFormat}') ASC
      ")->result();

    $repeat_freelancers = $this->db->query("
      select  date_format(f1.date, '{$period->SQLkeyFormat}') array_key, count(distinct f1.user_id) cnt
        from reports_freelancers f1, reports_freelancers f2
       WHERE f1.user_id = f2.user_id
         and date(f1.date) >= '{$dates->start_date}' and date(f1.date) <= '{$dates->end_date}'
         and (
          ( MONTH(date(f2.date)) < MONTH(date(f1.date)) AND YEAR(date(f2.date)) = YEAR(date(f1.date)) )
          OR YEAR(date(f2.date)) < YEAR(date(f1.date))
         )
       GROUP BY date_format(f1.date, '{$period->SQLkeyFormat}') ASC
    ")->result();

    $start_user_count = $this->db->query("
      SELECT count(*) cnt FROM users
      WHERE date(registration_date) < '{$dates->start_date}'
      ")->row()->cnt;

    $new_users_per_month = $this->db->query("
      SELECT date_format(registration_date, '{$period->SQLkeyFormat}') array_key, count(*) cnt FROM users
      WHERE date(registration_date) >= '{$dates->start_date}' and date(registration_date) <= '{$dates->end_date}'
      GROUP BY date_format(registration_date, '{$period->SQLkeyFormat}') ASC
      ")->result();

    $total_freelancers_key = array();
    $prev_val = $start_freelancer_count;
    $freelancer_skills = array();
    foreach( $total_freelancers as $cur )
    {
      $total_freelancers_key[$cur->array_key] = $prev_val + $cur->cnt;
      $prev_val += $cur->cnt;
    }

    $total_users_key = array();
    $prev_val = $start_user_count;
    foreach( $new_users_per_month as $cur )
    {
      $total_users_key[$cur->array_key] = $prev_val + $cur->cnt;
      $prev_val += $cur->cnt;
    }

    $new_freelancers_key = array();
    foreach( $new_freelancers as $cur )
    {
      $new_freelancers_key[$cur->array_key] = $cur->cnt;
    }

    $new_inactive_freelancers_key = array();
    foreach( $new_inactive_freelancers as $cur )
    {
      $new_inactive_freelancers_key[$cur->array_key] = $cur->cnt;
    }

    $period->set($dates->start_date);
    foreach($period as $key => $name)
    {
      $gchart_xname_freelancers[] = $name;
      $gchart_freelancers['new'][] = isset($new_freelancers_key[$key]) ? $new_freelancers_key[$key] : 0 ;
      $gchart_freelancers['inactive'][] = isset($new_inactive_freelancers_key[$key]) ? $new_inactive_freelancers_key[$key] : 0;
    }


    $data['gchart_xname_freelancers'] = $gchart_xname_freelancers;
    $data['gchart_freelancers'] = $gchart_freelancers;
    $data['chartInterval'] = ucfirst($period->getType());


    $freelancer_breakdown = $this->reports->freelanceSkills($period);
    $skills = array();
    foreach($freelancer_breakdown as $key => $month_skills)
    {
      $skills = array_merge($skills, array_keys($month_skills));
    }

    $skills = array_unique($skills);

    $data['new_freelancers'] = $new_freelancers;
    $data['active_freelancers'] = $active_freelancers;
    $data['new_inactive_freelancers'] = $new_inactive_freelancers;
    $data['start_freelancer_count'] = $start_freelancer_count;
    $data['total_freelancers'] = $total_freelancers;
    $data['repeat_freelancers'] = $repeat_freelancers;

    $data['new_users_per_month'] = $new_users_per_month;
    $data['start_user_count'] = $start_user_count;

    $data['total_freelancers_key'] = $total_freelancers_key;
    $data['total_users_key'] = $total_users_key;

    $data['freelancer_skill_breakdown'] = $freelancer_breakdown;
    $data['skills'] = $skills;

    $data['period'] = $period;

    $data['start_date'] = $dates->start_date;
    $data['end_date'] = $dates->end_date;
    $data['allow_no_dates'] = false;

    $data['assets'] = get_assets('admin/freelancers');

    $data['page'] = 'freelancers';
    $data['page_description'] = '';
    $data['page_title'] = 'Freelancers Report';
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/freelancers';

    $this->load->view('includes/main', $data);
  }

  public function funnel($start_date = null, $end_date = null)
  {
    $this->checkAccess();

    $dates = $this->prepareDates($start_date, $end_date, true);

    $this->load->library('reports');
    $this->load->library('HTW_Debug');

    $period = new reportPeriod($dates->start_date, $dates->end_date);
    //$period->setType('month');

    //----------- Freelance projects funnel
    $funnel = $this->reports->freelanceFunnel($period);

    //----------- Freelance projects historycal count
    $history = $this->reports->freelanceHistory($period);

    $realtime = $this->reports->freelanceRealtime();

    $data['funnel'] = $funnel;
    $data['history'] = $history;
    $data['realtime'] = $realtime;

    $data['period'] = $period;

    $data['start_date'] = $dates->start_date;
    $data['end_date'] = $dates->end_date;
    $data['allow_no_dates'] = false;

    $data['assets'] = get_assets('admin/employers');

    $data['page'] = 'funnel';
    $data['page_description'] = '';
    $data['page_title'] = 'Projects Funnel';
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/funnel';

    $this->load->view('includes/main', $data);
  }

  public function revenue($start_date = null, $end_date = null, $chart_type = 'revenue', $export = false)
  {
    $this->checkAccess();

    $this->load->library('reports');
    $this->load->library('HTW_Debug');

    //----------- Filters
    if ( !$this->input->post() )
      $filter = $this->input->get();
    else
      $filter = $this->input->post();

    if( empty($filter) ) $filter['total'] = true;

    $data['filter'] = $filter;

    //----------- Groups: Design contest types and Freelance categories
    $this->load->model('projectType');
    $types = $this->projectType->get( array('minimum_price IS NOT null'=>null) );
    $contest_types = array();
    foreach($types as $type)
    {
      $contest_types[$type->id] = $type->name;
    }

    $this->load->model('category', 'category', true);
    $categories = $this->category->get();
    $job_types = array();
    foreach($categories as $category)
    {
      $job_types[$category->id] = $category->name;
    }

    $data['contest_types'] = $contest_types;
    $data['job_types'] = $job_types;


    //----------- Revenue history
    $dates = $this->prepareDates($start_date, $end_date, true);
    $period2 = new reportPeriod($dates->start_date, $dates->end_date);
    $period2->setType('month');

    $revenue = $this->reports->revenueHistory($period2);

    $data['period'] = $period2;
    $data['revenue'] = $revenue;


    //----------- Revenue Graph
    $period = new reportPeriod($dates->start_date, $dates->end_date);
    $types = array(
      'freelance',
      'contests',
      'total'
    );

    $aRes = $this->reports->revenueHistory($period);


    $period->set($dates->start_date);
    do
    {
      $gchart_xname[] = $period->name();
      foreach( $types as $curType )
      {
        if( $chart_type == 'revenue'|| $chart_type == 'taxes' )
          $gchart[$curType][] = 0 + $aRes[$period->key()][$curType]['all'][$chart_type];
        else
          $gchart[$curType][] = 0 + $aRes[$period->key()][$curType]['all']['total'];
      }
    }
    while( $period->next() );


    $data['gchart_xname'] = $gchart_xname;
    $data['gchart'] = $gchart;
    $data['chart_type'] = ucfirst($chart_type);
    $data['chartInterval'] = ucfirst($period->getType());

    $data['start_date'] = $dates->start_date;
    $data['end_date'] = $dates->end_date;
    $data['allow_no_dates'] = false;

    $data['assets'] = get_assets('admin/revenue');

    $data['page'] = 'revenue';
    $data['page_description'] = '';
    $data['page_title'] = 'Revenue Report';

    if( $export )
    {
      $this->load->view('admin/revenue-export', $data);
    }
    else
    {
      $data['view'] = 'admin/wrapper';
      $data['view_page'] = 'admin/revenue';
      $this->load->view('includes/main', $data);
    }
  }

  /**
   * usersList
   *
   * generates a list of registered users filtered by specific criteria
   *
   * @param {srting} $method : loads different views for ajax, non-ajax and export calls of this function
   */
  public function listUsers($method = 'view')
  {
    $this->checkAccess();

    $this->load->library('reports');
    $this->load->model('htw_user', 'user', true);
    $this->load->model('campaign', 'campaign', true);
    $this->load->model('category', 'category', true);
    $this->load->model('promoCode', 'promoCode', true);

    if ( !$this->input->post() )
      $filter = $this->input->get();
    else
      $filter = $this->input->post();

    $data['filter'] = $filter;
    if ( isset($filter['campaign_id']) and empty($filter['campaign_id']) ) unset($filter['campaign_id']);
    if ( isset($filter['category_id']) and empty($filter['category_id']) ) unset($filter['category_id']);
    if ( isset($filter['promo_code_id']) and empty($filter['promo_code_id']) ) unset($filter['promo_code_id']);

    // Sorting order
    $data['sort_by'] = 'id';
    $data['sort_order'] = 'DESC';
    $sortBy = self::prepareSortOrder($filter, $data);

    // Pagination
    if( isset($filter['page_number']) )
    {
      $data['page_number'] = $filter['page_number'];
      unset( $filter['page_number'] );
    }
    $data['total_pages'] = $this->user->count($filter)/20;
    $data['total_result'] = $this->user->count($filter);
    self::preparePagination($data);

    $filterText = '';

    $data['campaigns'] = prepare_for_dropdown($this->campaign->all(1), 'description', 'id');
    $data['categories'] = prepare_for_dropdown($this->category->all(1), 'name', 'id');

    // Get the list of used promo_codes
    $listUsed = $this->promoCode->getUsed();
    $listAll = $this->promoCode->all();

    foreach( $listAll as $cur )
      if( isset($listUsed[$cur->id]) )
        $promoCodes[] = (object)array('id' => $cur->id, 'name' => $cur->code);

    $data['promo_codes'] = prepare_for_dropdown($promoCodes, 'name', 'id');

    $data['page_title'] = 'Users: '.$filterText;
    $data['page_description'] = '';
    $data['userObject'] = $this->user;
    $data['assets'] = get_assets('admin/users-list');
    $data['page'] = 'listUsers';

    if( empty($filter) )
      $data['users'] = array();
    else
      $data['users'] = $this->user->get($filter, $sortBy, 20, ($data['page_number']-1)*20, true);

    foreach( $data['users'] as $key => $value )
    {
      $data['notifications'][$key] = $this->db->query("select sum(if(wants_email = 1, 1, 0)) subscribed, count(*) total from users_settings where user_id=".$value->id)->row(0);
    }

    //if( $method === 'export' )
    //{
      //$this->load->helper('csv');
      //query_to_csv($this->db->query($this->db->last_query()), true, 'users.csv');
    //}
    //else
    if( $method === 'ajax' )
      $this->load->view('admin/users-list', $data);
    else
    {
      $data['view'] = 'admin/wrapper';
      $data['view_page'] = 'admin/users-filter';
      $this->load->view('includes/main', $data);
    }
  } // listUsers

  /**
  * Set the designer levels
  */
  public function setDesignerLevel( $level, $id, $note = null )
  {
    $this->checkAccess();
    $this->load->model('htw_user', 'user');
    $this->user->read( $id );
    if( !$this->user->exists() )
    {
      redirect('REFERER');
      return;
    }

    $em['previous_level'] = $this->user->currentLevel();
    $this->user->designer_level = htw_user::designerLevel( $level )->id;
    $this->user->save();

    $em['user'] = $this->user;
    $em['subject'] = 'Your designer level on HiretheWorld has changed';
    $em['view'] = 'emails/designer-level-change';
    $em['email_type'] = 140;
    $em['note'] = $note;
    $this->load->helper('email');
    sendEmail($em);

    $this->session->set_usermsg(2, 'Updated '.$this->user->user_name.'\'s level to '.htw_user::designerLevel( $level )->name);
    redirect('REFERER');
  }
  /**
   * listPaymentMethods
   *
   * generates a list of registered payment methods filtered by specific criteria
   *
   * @param {srting} $method : loads different views for ajax, non-ajax and export calls of this function
   */
  public function listPaymentMethods($method = 'view')
  {
    $this->checkAccess();

    $this->load->library('reports');
    $this->load->model('paymentmethod', 'paymentmethod', true);
    $this->load->model('htw_user', 'user', true);

    if ( !$this->input->post() )
      $filter = $this->input->get();
    else
      $filter = $this->input->post();

    $data['filter'] = $filter;

    // If there is a user name in filters, search for the users first
    if( is_array($filter['user_name']) and !empty($filter['user_name']['like']) )
    {
      $usersFilter = array( 'user_name' => $filter['user_name'] );
      unset($filter['user_name']);

      $users = $this->htw_user->get($usersFilter);
      $filter['user_id'] = array();
      foreach( $users as $user ) $filter['user_id'][] = $user->id;
    }

    // For status filters we need only keys
    if( isset($filter['status']) ) $filter['status'] = array_keys($filter['status']);

    // Sorting order
    $data['sort_by'] = 'id';
    $data['sort_order'] = 'DESC';
    $sortBy = self::prepareSortOrder($filter, $data);

    // Pagination
    if( isset($filter['page_number']) )
    {
      $data['page_number'] = $filter['page_number'];
      unset( $filter['page_number'] );
    }
    $data['total_pages'] = $this->paymentmethod->count($filter)/20;
    self::preparePagination($data);

    // Get the list
    $data['page_title'] = 'Payment Methods';
    $data['page_description'] = '';
    $data['recordObject'] = $this->paymentmethod;
    $data['assets'] = get_assets('admin/users-list');
    $data['page'] = 'listPaymentMethods';

    $data['records'] = $this->paymentmethod->get($filter, $sortBy, 20, ($data['page_number']-1)*20, true);

    //if( $method === 'export' )
    //{
      //$this->load->helper('csv');
      //query_to_csv($this->db->query($this->db->last_query()), true, 'users.csv');
    //}
    //else
    if( $method === 'ajax' )
      $this->load->view('admin/paymentmethod-list', $data);
    else
    {
      $data['view'] = 'admin/wrapper';
      $data['view_page'] = 'admin/paymentmethod-filter';
      $this->load->view('includes/main', $data);
    }
  } // listPaymentMethods

  /**
   * jobs
   *
   * Genrates a list of all jobs. Accepts filters and sort orders via $_GET parameters
   */
  public function jobs()
  {
    $this->checkAccess();

    $this->load->model('job', 'job', true);
    $this->load->model('campaign', 'campaign', true);

    if ( !$this->input->post() )
      $filter = $this->input->get();
    else
      $filter = $this->input->post();

    // Save filters to the view data variable before we make any changes
    $data['filter'] = $filter;
    if ( isset($filter['campaign_id']) and empty($filter['campaign_id']) ) unset($filter['campaign_id']);

    // Parse 'deleted and/or live' filter
    $deleted = '';
    if( isset($filter['deleted']) and !isset($filter['live']) ) $deleted = 1;
    elseif( !isset($filter['deleted']) and isset($filter['live']) ) $deleted = 0;

    unset($filter['deleted']);
    unset($filter['live']);

    if( is_numeric($deleted) ) $filter['deleted'] = $deleted;

    // For status filters we need only keys
    if( isset($filter['status']) ) $filter['status'] = array_keys($filter['status']);

    // Sorting order
    $data['sort_by'] = 'publish_date';
    $data['sort_order'] = 'DESC';
    $sortBy = self::prepareSortOrder($filter, $data);

    // Pagination
    if( isset($filter['page_number']) )
    {
      $data['page_number'] = $filter['page_number'];
      unset( $filter['page_number'] );
    }
    $data['total_pages'] = $this->job->count($filter)/20;
    $data['total_rows'] = $this->job->count($filter);
    self::preparePagination($data);

    // Get the list
    $data['jobs'] = $this->job->get($filter, $sortBy, 20, ($data['page_number']-1)*20);
    $data['jobObject'] = $this->job;

    $data['campaigns'] = prepare_for_dropdown($this->campaign->all(1), 'description', 'id');

    $data['assets'] = get_assets('admin/jobs');
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/jobs-filter';
    $data['page'] = 'jobs';
    $data['page_description'] = '';
    $data['page_title'] = 'Jobs';

    $this->load->view('includes/main', $data);
  } // jobs

  /**
   * designContests
   *
   * Genrates a list of all design contests. Accepts filters and sort orders via $_GET parameters
   */
  public function designContests($excel = false)
  {
    $this->checkAccess();

    $this->load->model('project', 'project', true);
    $this->load->model('campaign', 'campaign', true);

    if ( !$this->input->post() )
      $filter = $this->input->get();
    else
      $filter = $this->input->post();

    // Save filters to the view data variable before we make any changes
    $data['filter'] = $filter;
    if ( isset($filter['campaign_id']) and empty($filter['campaign_id']) ) unset($filter['campaign_id']);

    // Parse 'deleted and/or live' filter
    $deleted = '';
    if( isset($filter['deleted']) and !isset($filter['live']) ) $deleted = 1;
    elseif( !isset($filter['deleted']) and isset($filter['live']) ) $deleted = 0;

    unset($filter['deleted']);
    unset($filter['live']);

    if( is_numeric($deleted) ) $filter['deleted'] = $deleted;

    // For status filters we need only keys
    if( isset($filter['status']) ) $filter['status'] = array_keys($filter['status']);

    // Sorting order
    $data['sort_by'] = 'end_date';
    $data['sort_order'] = 'DESC';
    $sortBy = self::prepareSortOrder($filter, $data);

    // Pagination
    if( isset($filter['page_number']) )
    {
      $data['page_number'] = $filter['page_number'];
      unset( $filter['page_number'] );
    }
    $data['total_pages'] = $this->project->count($filter)/20;
    self::preparePagination($data);

    // modify the filter to include all of today in star_date max
    if (isset($filter['start_date']['max']) && (!empty($filter['start_date']['max'])))
    {
      $filter['start_date']['max'] = dbtime(strtotime($filter['start_date']['max']) + (24 * 60 * 60) - 1);
    }

    // Get the list
    $data['projects'] = $this->project->get($filter, $sortBy, 20, ($data['page_number']-1)*20);
    $data['projectObject'] = $this->project;

    $data['campaigns'] = prepare_for_dropdown($this->campaign->all(1), 'description', 'id');

    $data['assets'] = get_assets('admin/designContests');
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/design-contests-filter';
    $data['page'] = 'design-contests';
    $data['page_description'] = '';
    $data['page_title'] = 'Design Contests';

    // if( $excel )
    // {
    //   header("Content-type: application/x-msdownload");
    //   header("Content-Disposition: attachment; filename=projects-unpaid.xls");
    //   $data['data'] = $this->load->view('admin/unpaid-data', $data, true);
    //   $this->load->view('ajax-response', $data);
    // }
    // else
    $this->load->view('includes/main', $data);
  } // designContests

  /**
   * Campaigns Management page: Campaigns summary report with options to add/edit/expire campaigns.
   *
   * @param  date    $startDate   Start of the date range for the summary campaigns list
   * @param  date    $endDate     End of the date range for the summary campaigns list
   * @param  boolean $all         Show all campaigns, including expired ones
   * @param  boolean $onlyWinning Display only sucessful campaigns - i.e. ones which generated new users
   */
  public function campaigns($startDate = null, $endDate = null, $all = false, $onlyWinning = false)
  {
    $this->checkAccess();

    $this->history->push('admin/campaigns');

    $this->load->helper('form');
    $this->load->library('reports');

    // Get data for the given time period
    $data['campaigns'] = $this->reports->summaryCampaigns($all, $startDate, $endDate, $onlyWinning);

    $data['start_date'] = $startDate;
    $data['end_date'] = $endDate;
    $data['allow_no_dates'] = true;

    $data['assets'] = get_assets('admin/campaigns');
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/campaigns';
    $data['page'] = 'campaigns';
    $data['page_description'] = '';
    $data['page_title'] = 'Campaigns';

    $this->load->view('includes/main', $data);
  } // campaigns

  /**
   * notifications
   *
   * email subscription for system notifications statistics page
   */
  public function notifications()
  {
    $this->checkAccess();

    $this->load->helper('form');
    $this->load->library('reports');

    // Get data for the given time period
    $data['notifications'] = $this->reports->notifications();

    $data['assets'] = get_assets('admin/notifications');
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/notifications';
    $data['page'] = 'notifications';
    $data['page_description'] = '';
    $data['page_title'] = 'Notifications';

    $this->load->view('includes/main', $data);
  } // notifications

  /**
   * promoCodes
   *
   * Displays a list of all valid promo codes
   */
  public function promoCodes()
  {
    $this->checkAccess();

    $this->history->push('admin/promoCodes');
    $this->load->model('promocode', 'promoCode', true);

    $now = dbtime();
    $data['promo_codes'] = $this->promoCode->get( array('expiry >='=>$now) );
    $data['used_codes'] = $this->promoCode->getUsed();
    $data['expired_codes'] = $this->promoCode->get( array('expiry < '=>$now) );

    $data['codeObject'] = $this->promoCode;
    $data['assets'] = get_assets('admin/promoCodes');
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/promo-codes';
    $data['page'] = 'promoCodes';
    $data['page_description'] = '';
    $data['page_title'] = 'Promo Codes';

    $this->load->view('includes/main', $data);
  } // promoCodes

  /**
   * Adds a new promo code to the database
   *
   */
  public function addPromo()
  {
    $this->checkAccess();

    $this->load->model('promocode', 'promoCode', true);
    $this->promoCode->populate( $this->input );
    $this->promoCode->date = dbtime();
    if( $this->promoCode->save() )
    {
      $this->session->set_usermsg(2, 'Promo code "'.$this->promoCode->code.'" is now active!');
    }

    redirect('admin/promoCodes');
  }

  public function uniqueCode($objectType)
  {
    $data = ($this->db->where('code', $this->input->get('code'))->get( $objectType )->num_rows() == 0);
    view_json_response($data);
  }

  /**
   * edit
   *
   * Opens a form for adding/editing records into admin tables through related models.
   * Currently supports following models (tables):
   * - campaigns
   *
   * @param {string} $listPage : a name of the parent list page
   *  (is used for breadcrumbs and redirection purposes)
   * @param {string} $objectType : a name of the model to be edited
   * @param {integer} $objectId
   */
  public function edit($listPage, $objectType, $objectId = null)
  {
    $this->checkAccess();

    $this->load->model($objectType, $objectType, true);
    if ($objectId) $this->$objectType->read( $objectId );
    $data[$objectType] = $this->$objectType;
    $data['curObject'] = $this->$objectType;

    $data['assets'] = get_assets('admin/edit');
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/'.$objectType.'-form';
    $data['page'] = $listPage;
    $data['page_title'] = 'Edit '.ucfirst($objectType);
    if ( $objectId )
      $data['page_description'] = $this->$objectType->name();
    else
      $data['page_description'] = 'New';

    $this->load->view('includes/main', $data);
  } // edit

  /**
   * process
   */
  public function process($objectType)
  {
    $this->checkAccess();

    $this->load->model($objectType, $objectType, true);
    $this->$objectType->populate( $this->input );
    if( $this->$objectType->save() )
    {
      if ( $this->input->post('id') )
        $this->session->set_usermsg(2, ucfirst($objectType).' '.$this->$objectType->code.' was successfully saved!');
      else
        $this->session->set_usermsg(2, ucfirst($objectType).' '.$this->$objectType->code.' is now active!');
    }

    redirect();
  } // process

  /**
   * delete
   */
  public function delete($objectType, $objectId = null)
  {
    $this->checkAccess();

    $this->load->model($objectType, $objectType, true);
    $this->$objectType->read( $objectId );
    if( $this->$objectType->exists() )
    {
      $msg = $this->$objectType->delete();
      $this->session->set_usermsg(2, $msg);
    }
    else
    {
      $this->session->set_usermsg(4, $this->$objectType->msgDoesntExist());
    }

    redirect();
  } // delete

  public function loginAs($id)
  {
    $this->checkAccess();

    $this->session->set_userdata('auth_user_id', $id);
    $this->session->set_userdata('admin_id', $this->auth_user->id);
    redirect('home');
  }

  public function withdrawals($all=false)
  {
    $this->checkAccess();

    $this->load->model('withdrawal', 'withdrawal', true);
    $this->load->model('htw_user', 'htw_user', true);
    $this->load->model('payment', 'payment', true);
    if( $all )
      $data['withdrawals'] = $this->withdrawal->get();
    else
      $data['withdrawals'] = $this->withdrawal->get( array('status'=>withdrawal::$_STATUS['Requested']) );
    $data['assets'] = get_assets('admin/withdrawals');
    $data['view'] = 'admin/withdrawals';
    $data['page'] = 'withdrawals';
    $data['page_description'] = '';
    $data['userObject'] = $this->htw_user;
          $data['financialObject'] = $this->payment;
    $data['page_title'] = 'Withdrawals';
    $data['withdrawalObject'] = $this->withdrawal;
    $this->load->view('includes/main', $data);
  }

  public function processWithdrawal($id, $mtcn = null)
  {
    $this->checkAccess();

    $this->load->model('withdrawal', 'withdrawal', true);
    $this->load->model('notification');
    $this->withdrawal->read($id);
    if( $this->withdrawal->exists() )
    {
      $this->withdrawal->status = withdrawal::$_STATUS['Processed'];
      $this->withdrawal->save();
      if (isset($mtcn))
      {
        $this->notification->withdrawProcessed($this->withdrawal, $mtcn);
      }
      else
      {
        $this->notification->withdrawProcessed($this->withdrawal);
      }

      // trust this user
      $this->load->model('htw_user', 'user', true);
      $this->user->read($this->withdrawal->method()->user_id);
      $this->user->setMinWithdrawableDate(null, 0);
    }

    redirect('admin/withdrawals');
  }

  public function processCancelWithdrawal($id)
  {
    $this->checkAccess();

    $this->load->model('withdrawal', 'withdrawal', true);
    $this->withdrawal->read($id);
    if( $this->withdrawal->exists() )
    {
      $this->withdrawal->status = withdrawal::$_STATUS['Cancelled'];
      $this->withdrawal->save();

      if (!empty($this->withdrawal->invoice_id))
      {
        $this->load->model_only('ledger');
        $this->load->model('invoice', 'invoice', true);

        // mark the invoice as cancelled
        if ($this->invoice->read($this->withdrawal->invoice_id))
        {
          $this->invoice->action |= Invoice::$_ACTION['rel_system'];
          $this->invoice->status = Ledger::$_STATUS['cancelled'];
          $this->invoice->save();

          // revert affected ledger rows
          Ledger::reverseTransactions(false, false, false, false, false, false, $this->invoice->id);
        }

      }

    }

    redirect('admin/withdrawals');
  }

  /**
  * addNiche
  *
  * Adds a niche to the niche list.
  */
  public function addNiche()
  {
    $this->checkAccess();

    $name = $this->input->post('name');
    $nicheUrl = $this->input->post('niche_url');
    $nicheType = $this->input->post('niche_type');
    $nicheCategory = $this->input->post('niche_category');
    $url = $this->input->post('url');

    if(strlen(trim($name))>0)
    {
      $this->db->insert('mkt_metadata_niches', array('niche_name' => $name, 'niche_url' => $nicheUrl, 'niche_type' => $nicheType, 'category_id' => $nicheCategory));
    }

    redirect($url);
  }

  /**
   * Saves niches for a contest - intended to be used via ajax
   * @return json Returns true if everything worked
   */
  public function updateContestNiches() 
  {
    $this->checkAccess();

    $niches = $this->input->post('niches');
    $contestId = $this->input->post('contest-id');
    $data['debug']['niches'] = json_encode($niches);
    $data['debug']['contestId'] = json_encode($contestId);

    if ($contestId) {
      $this->load->model('Mkt_Metadata_Contest', 'mkt_metadata_contest', true);
      $this->mkt_metadata_contest->read(array('contest_id' => $contestId));
      if (!$this->mkt_metadata_contest->exists())
      {
        $this->mkt_metadata_contest->contest_id = $contestId;
        $this->mkt_metadata_contest->save();
      }

      $this->db->delete('mkt_metadata_all_niches', array('mkt_metadata_source_id' => $contestId, 'mkt_metadata_type_id' => 1));

      if (!empty($niches))
      {
        foreach ($niches as $niche_id)
        {
          if($niche_id != 0)
            $this->db->insert('mkt_metadata_all_niches', array('mkt_metadata_source_id' => $contestId, 'mkt_metadata_niche_id' => $niche_id, 'mkt_metadata_type_id' => 1));
        }
      }
      $data['data'] = json_encode(true);
    } else {
      $data['data'] = json_encode(false);
    }

    view_json_response($data);
  }

  /**
   * updateMktMaterial
   *
   * Saves the individual item when you click yes/no in the mkt material tab
   *
   */
  public function updateMktMaterial()
  {
    $this->checkAccess();

    $add = $this->input->post('Yes');
    $update = $this->input->post('Update');
    $remove = $this->input->post('Remove');
    $niches = $this->input->post('niches');
    $contestId = $this->input->post('contest-id');
    $jobId = $this->input->post('job-id');
    $userId = $this->input->post('user-id');
    $url = $this->input->post('url');
    $first = $this->input->post('first-page');

    $first = (!empty($first));

    if($contestId) // Coming from /admin/mkt/contest/
    {
      // We've made a decision about this contest, flag it as checked.
      $this->db->where('id', $contestId)->update('dt_projects', array('mkt_material_checked' => 1));

      $this->load->model('Mkt_Metadata_Contest', 'mkt_metadata_contest', true);
      $this->mkt_metadata_contest->read(array('contest_id' => $contestId));
      $this->mkt_metadata_contest->contest_id = $contestId;
      $this->mkt_metadata_contest->first_page = $first;
      $this->mkt_metadata_contest->save();

      redirect($url);
      return;
    }
    elseif($jobId)
    {
      $candidate = explode('|', $this->input->post('candidates'));

      if( $add )
      {
        if(!empty($candidate[1]))
          $this->db->query('INSERT INTO `mkt_metadata_job`(job_id, user_name, total_earned) VALUES('.$jobId.',"'.$candidate[0].'",'.$candidate[1].')');
        else
          $this->db->query('INSERT INTO `mkt_metadata_job`(job_id) VALUES('.$jobId.')');
        if(!empty($niches))
        {
          foreach( $niches as $niche_id )
          {
            if( $niche_id != 0 )
              $this->db->insert('mkt_metadata_all_niches', array('mkt_metadata_source_id' => $jobId, 'mkt_metadata_niche_id' => $niche_id, 'mkt_metadata_type_id' => 2));
          }
        }
      }
      elseif( $update )
      {
        $this->db->delete('mkt_metadata_all_niches', array('mkt_metadata_source_id' => $jobId, 'mkt_metadata_type_id' => 2));
        if(!empty($niches))
        {
          foreach ($niches as $niche_id)
          {
            if($niche_id != 0)
              $this->db->insert('mkt_metadata_all_niches', array('mkt_metadata_source_id' => $jobId, 'mkt_metadata_niche_id' => $niche_id, 'mkt_metadata_type_id' => 2));
          }
        }
      }
      elseif($remove)
      {
        $this->db->delete('mkt_metadata_job', array('job_id' => $jobId));
        $this->db->delete('mkt_metadata_all_niches', array('mkt_metadata_source_id' => $jobId, 'mkt_metadata_type_id' => 2));
      }
      $this->db->where('id', $jobId)->update('fr_jobs', array('mkt_material_checked' => 1));

      redirect($url);
      return;
    }
    elseif($userId)
    {
      if($add)
      {
        $this->db->query('INSERT INTO `mkt_metadata_users`(user_id, last_checked_date) VALUES('.$userId.', \''.dbtime().'\'');
        if(!empty($niches))
        {
          foreach ($niches as $niche_id)
          {
            if($niche_id != 0)
              $this->db->insert('mkt_metadata_all_niches', array('mkt_metadata_source_id' => $userId, 'mkt_metadata_niche_id' => $niche_id, 'mkt_metadata_type_id' => 3));
          }
        }
      }
      elseif($update)
      {
        $this->db->delete('mkt_metadata_all_niches', array('mkt_metadata_source_id' => $userId, 'mkt_metadata_type_id' => 3));
        if(!empty($niches))
        {
          foreach ($niches as $niche_id)
          {
            if($niche_id != 0)
              $this->db->insert('mkt_metadata_all_niches', array('mkt_metadata_source_id' => $userId, 'mkt_metadata_niche_id' => $niche_id, 'mkt_metadata_type_id' => 3));
          }
        }
      }
      elseif($remove)
      {
        $this->db->delete('mkt_metadata_users', array('user_id' => $userId));
        $this->db->delete('mkt_metadata_all_niches', array('mkt_metadata_source_id' => $userId, 'mkt_metadata_type_id' => 3));
      }
      $this->db->where('id', $userId)->update('users', array('mkt_material_checked' => 1));

      redirect($url);
      return;
    }

  }

  /**
   * mkt
   *
   * Displays a list of all contest not checked for mkt material, allows you to review
   * and mark them as mkt material, assign to niches, etc...
   *
   */
  public function mkt($type = 'contest', $selected = 'waiting', $page = 1, $niche = null)
  {
    $this->checkAccess();

    $nichePost = $this->input->post('nicheFilter');
    if($nichePost && $nichePost != 0)
      $niche = $nichePost;
    $data['nicheFilter'] = $niche;
    if($type == 'contest' || $type == 'downloads')
    {
      $this->load->model('project', 'project', true);
      $this->load->model('entry', 'entry', true);
      $this->load->helper('s3_auth');
      $this->load->library('pagination');

      $projPerPage = 10;
      $data['first_page'] = $this->project->countOnFirstPage();

      // Get the list
      if($selected == 'selected' || $selected == 'rejected' || $selected == 'first')
      {
        $filter['mkt_material_checked'] = 1;

        if($selected == 'selected')
        {
          if(!empty($niche))
            $query = $this->db->query('SELECT `mkt_metadata_source_id` AS id, `mkt_metadata_contest_thumbs`.`x1` AS thumb FROM `mkt_metadata_all_niches` JOIN mkt_metadata_contest ON mkt_metadata_all_niches.mkt_metadata_source_id = mkt_metadata_contest.contest_id LEFT JOIN (`mkt_metadata_contest_thumbs` LEFT JOIN `dt_entries` ON mkt_metadata_contest_thumbs.entry_id = dt_entries.id) ON `mkt_metadata_all_niches`.`mkt_metadata_source_id` = `dt_entries`.`project_id` WHERE `mkt_metadata_niche_id` = '.$niche.' AND mkt_metadata_type_id = 1');
          else
            $query = $this->db->query('SELECT `dt_projects`.`id` AS id, `mkt_metadata_contest_thumbs`.`x1` AS thumb FROM `dt_projects` LEFT JOIN (`mkt_metadata_contest_thumbs` JOIN `dt_entries` ON `mkt_metadata_contest_thumbs`.`entry_id` = `dt_entries`.`id`) ON `dt_entries`.`project_id` = `dt_projects`.`id` WHERE `dt_projects`.`id` IN (SELECT `contest_id` FROM `mkt_metadata_contest`)');
        }
        elseif($selected == 'rejected')
          $query = $this->db->query('SELECT `id` FROM `dt_projects` WHERE `id` NOT IN (SELECT `contest_id` FROM `mkt_metadata_contest`)');
        elseif($selected == 'first')
          $query = $this->db->query('SELECT `id` FROM `dt_projects` WHERE `id`  IN (SELECT `contest_id` FROM `mkt_metadata_contest` WHERE first_page = 1)');
        $ids = array();
        $thumbs = array();
        if ($query->num_rows() > 0)
        {
          foreach ($query->result() as $row)
          {
            $ids[] = $row->id;
            if(isset($row->thumb))
              $thumbs[$row->id] = true;
            else
              $thumbs[$row->id] = false;
          }
        }
        else
        {
          $noResults = true;
        }

        $data['thumbs'] = $thumbs;
        $filter['`dt_projects`.`id`'] = $ids;
      }
      else
        $filter['mkt_material_checked'] = 0;

      $filter['status'] = 4;
      $filter['deleted'] = 0;
      $projects = (isset($noResults) ? array() : $this->project->get($filter, null, $projPerPage, ($page-1)*$projPerPage, true));

      $config['per_page'] = 1;
      $config['uri_segment'] = 5;
      $config['total_rows'] = (isset($noResults) ? 0 : ceil($this->project->count($filter)/$projPerPage));
      $config['base_url'] = site_url('admin/mkt/'.$type.'/'.$selected);
      $this->pagination->initialize($config);

      $data['projects'] = $projects;
      $data['projectObject'] = $this->project;
      $data['entryObject'] = $this->entry;

      if ($type == 'downloads')
      {
        $data['downloads'] = true;
      }
    }
    elseif($type == 'job')
    {
      $this->load->model('job', 'job', true);

      if($selected == 'selected' || $selected == 'rejected')
      {
        if($selected == 'selected')
        {
          if(!empty($niche))
            $this->db->where('job_id IN (SELECT `mkt_metadata_source_id` AS id FROM `mkt_metadata_all_niches` WHERE `mkt_metadata_niche_id` = '.$niche.' AND mkt_metadata_type_id = 2)');
          $data['jobs'] = $this->db->join('fr_jobs', 'fr_jobs.id = job_id')->get('mkt_metadata_job')->result();
        }
        elseif($selected == 'rejected')
        {
          $data['jobs'] = $this->db->where('fr_jobs.id NOT IN (SELECT job_id FROM mkt_metadata_job) AND fr_jobs.mkt_material_checked = 1')->get('fr_jobs')->result();
        }
      }
      else
      {
        $this->db->where('fr_jobs.mkt_material_checked', 0);
        $data['jobs'] = array_merge( $this->db->where(array('status' => 4, 'deleted' => 0, 'fr_jobs.private' => 0))->get('fr_jobs')->result(),$this->db
        ->select('users.user_name,
          (SELECT SUM(amt_total) FROM invoices
          JOIN projects ON invoices.project_id= projects.project_id
          JOIN fr_assignments ON projects.project_job_id = fr_assignments.id
          WHERE fr_assignments.job_id = fr_jobs.id AND (invoices.action & 0xFF000000) = 0x02000000 AND secondary_user_id IS NOT NULL) AS total_earned,
          fr_jobs.*', false)
        ->join('fr_candidates', 'fr_candidates.job_id = fr_jobs.id')
        ->join('users', 'fr_candidates.provider_id = users.id')
        ->where(array('fr_jobs.status' => 2, 'fr_jobs.deleted' => 0, 'fr_jobs.private' => 0, 'fr_candidates.status >=' => 9))
        ->where('IFNULL(fr_candidates.bid, 0) <= (SELECT SUM(amt_total) FROM invoices
          JOIN projects ON invoices.project_id= projects.project_id
          JOIN fr_assignments ON projects.project_job_id = fr_assignments.id
          WHERE fr_assignments.job_id = fr_jobs.id AND (invoices.action & 0xFF000000) = 0x02000000 AND secondary_user_id IS NOT NULL)')
        ->order_by('fr_jobs.publish_date', 'desc')
        ->get('fr_jobs')->result());
      }

      $data['jobObject'] = $this->job;
    }
    elseif($type == 'users')
    {
      $this->load->model('htw_user', 'user', true);

      if($selected == 'selected' || $selected == 'rejected')
      {
        $this->db->where('users.mkt_material_checked', 1);
        if($selected == 'selected')
        {
          if(!empty($niche))
            $this->db->where('users.id IN (SELECT `mkt_metadata_source_id` AS id FROM `mkt_metadata_all_niches` WHERE `mkt_metadata_niche_id` = '.$niche.' AND mkt_metadata_type_id = 3)');
          else
            $this->db->where('users.id IN (SELECT user_id FROM mkt_metadata_users)');
        }
        elseif($selected == 'rejected')
          $this->db->where('users.id NOT IN (SELECT user_id FROM mkt_metadata_users)');
      }
      else
      {
        $this->db->where('users.mkt_material_checked', 0);
      }

      $data['users'] = $this->db
      ->select('SUM(amt_freelancer) as total, users.*', false)
      ->join('users', 'invoices.secondary_user_id = users.id')
      ->where('secondary_user_id IS NOT NULL')
      ->group_by('secondary_user_id')
      ->order_by('total', 'desc')
      ->get('invoices')->result();

      $data['userObject'] = $this->user;
    }

    $data['niches'] = array('None');
    $niches = $this->db->query('SELECT id, niche_name FROM mkt_metadata_niches ORDER BY niche_name')->result();
    foreach ($niches as $value) {
      $data['niches'][$value->id] = $value->niche_name;
    }

    $nicheTypes = $this->db->get('mkt_metadata_niches_types')->result();
    foreach ($nicheTypes as $nicheType) {
      $data['nicheTypes'][$nicheType->id] = $nicheType->mkt_metadata_niche_type;
    }

    $nicheCategories = $this->db->where('fr_ready', 1)->order_by('display_order')->get('categories')->result();
    foreach ($nicheCategories as $nicheCategory) {
      $data['nicheCategories'][$nicheCategory->id] = $nicheCategory->name;
    }

    $data['assets'] = get_assets('admin/mkt');
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/mkt';
    $data['page'] = 'mkt';
    $data['pageNum'] = $page;
    $data['page_description'] = 'Marketing Material Review';
    $data['page_title'] = 'Marketing Stuff';
    $data['url'] = site_url('admin/mkt/'.$type.'/'.$selected.'/'.$page);

    $data['selected'] = $selected;

    $this->load->view('includes/main', $data);
  } // mkt

  public function create_contest_thumb($contest_id = null, $entry_id = null)
  {
    $this->checkAccess();

    $this->load->model('project');
    $this->load->model('entry');

    // Check POST to see if the user has selected a thumbnail
    if($this->input->post('entry_id') && $this->input->post('point1') && $this->input->post('point2'))
    {
      $entry_id = $this->input->post('entry_id');
      // Check entry exists
      if(!$this->entry->read($entry_id))
      {
        $this->session->set_usermsg(4, 'No such entry.');
        redirect('admin/mkt');
        return;
      }

      $point1 = $this->input->post('point1');
      $point2 = $this->input->post('point2');

      $point1 = explode(',', $point1);
      $point2 = explode(',', $point2);

      $x1 = substr($point1[0], 1);
      $y1 = substr($point1[1], 0, strlen($point1[1]) - 1);
      $x2 = substr($point2[0], 1);
      $y2 = substr($point2[1], 0, strlen($point2[1]) - 1);

      if(!is_numeric($x1) || !is_numeric($y1) || !is_numeric($x2) || !is_numeric($y2))
      {
        $this->session->set_usermsg(4, 'Error with crop coordinates');
        redirect('admin/mkt');
        return;
      }

      // Insert into database
      $this->db->query('INSERT INTO `mkt_metadata_contest_thumbs` (`entry_id`, `x1`, `y1`, `x2`, `y2`)
      VALUES ('.$entry_id.', '.$x1.', '.$y1.', '.$x2.', '.$y2.') ON DUPLICATE KEY UPDATE x1='.$x1.
      ', y1='.$y1.', x2='.$x2.', y2='.$y2.', changed=1;');

      redirect('admin/mkt');
      return;
    }

    // Grab contest_id and entry_id from POST if set
    if($this->input->post('contest_id'))
      $contest_id = $this->input->post('contest_id');

    if($this->input->post('entry_id'))
      $contest_id = $this->input->post('entry_id');

    // Grab the top winning entry if the entry is not specified
    if($entry_id == null)
    {
      if($contest_id == null)
      {
        $this->session->set_usermsg(4, 'No contest selected');
        redirect('admin/mkt');
        return;
      }

      $this->project->read($contest_id);
      $entry_id = $this->project->winners('1')->entry_id;
    }

    // Check entry exists
    if(!$this->entry->read($entry_id))
    {
      $this->session->set_usermsg(4, 'No such entry. Are you sure the contest has a winner selected?');
      redirect('admin/mkt');
      return;
    }

    // Show view
    $data['assets'] = get_assets('admin/mkt');
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/create_contest_thumb';
    $data['page'] = 'mkt';
    $data['entry'] = $this->entry;
    $data['page_description'] = 'Create cropped thumbnail for marketing';
    $data['page_title'] = 'Marketing Thumbnails';

    $this->load->view('includes/main', $data);
  }

  public function leaderboard($start_date = null, $end_date = null)
  {
    $this->checkAccess();

    $this->load->helper('form');

    $this->load->model('v_leaderboard', 'leaderboard', true);

    if( is_null($start_date) )
    {
      $start_date = mktime(0, 0, 0, date('m', strtotime('2011-4')), 20, date('Y', strtotime('2011-4')));
    }
    else
    $start_date = strtotime($start_date);
    $start_date = dbtime(strtotime('midnight', $start_date));

    if( is_null($end_date) )
    $end_date = strtotime('23:59:59');
    else
    $end_date = strtotime($end_date);
    $end_date = dbtime(strtotime('23:59:59', $end_date));

    $testYear = date('Y');
    for( $i = $testYear - 5; $i <= $testYear; $i++ )
      $years[$i] = $i;

    $months = array(1=>'January', 2=>'February', 3=>'March', 4=>'April', 5=>'May', 6=>'June', 7=>'July', 8=>'August', 9=>'September', 10=>'October', 11=>'November', 12=>'December');

    $month_count = $this->leaderboard->detNum($start_date, $end_date, 'month');
    $week_count = $this->leaderboard->detNum($start_date, $end_date, 'week');
    $day_count = $this->leaderboard->detNum($start_date, $end_date, 'day');

    $data['years'] = $years;
    $data['months'] = $months;

    $data['participants'] = $this->leaderboard->_participantNames;
    $data['leaderboardObject'] = $this->leaderboard;
    $data['assets'] = get_assets('admin/leaderboard');
    $data['view'] = 'admin/leaderboard';
    $data['page'] = 'leaderboard';
    $data['page_description'] = '';
    $data['page_title'] = 'Leaderboard';
    $data['start_date'] = $start_date;
    $data['end_date'] = $end_date;
    $data['month_count'] = $month_count;
    $data['week_count'] = $week_count;
    $data['day_count'] = $day_count;

    $this->leaderboard->detAmounts($start_date, $end_date);
    $this->leaderboard->detTotal();
    $this->leaderboard->detRanks();
    $this->leaderboard->detPercentages();

    $this->load->view('includes/main', $data);
  }

  public function exportAccountsToExcel($start_date = null, $end_date = null)
  {
    $this->checkAccess();

    $this->load->helper('form');

    if( is_null($start_date) )
    {
      $last_month = date('m', strtotime('last month'));
      $last_year = date('Y', strtotime('last month'));
      $start_date = mktime(0, 0, 0, $last_month, 1, $last_year);
    }
    else
      $start_date = strtotime($start_date);
    $start_date = dbtime(strtotime('midnight', $start_date));

    if( is_null($end_date) )
      $end_date = strtotime('23:59:59');
    else
      $end_date = strtotime($end_date);
    $end_date = dbtime(strtotime('23:59:59', $end_date));

    $testYear = date('Y');
    for( $i = $testYear - 5; $i <= $testYear; $i++ )
      $years[$i] = $i;

    $months = array(1=>'January', 2=>'February', 3=>'March', 4=>'April', 5=>'May', 6=>'June', 7=>'July', 8=>'August', 9=>'September', 10=>'October', 11=>'November', 12=>'December');

    $data['years'] = $years;
    $data['months'] = $months;
    $data['start_date'] = $start_date;
    $data['end_date'] = $end_date;

    $this->load->helper('csv');
    $query = $this->db->query("SELECT companies.id AS `Account Id`, companies.name AS `Account Name`, users.last_active AS `Modified Time`
      FROM companies JOIN users ON companies.owner_id = users.id
      WHERE users.registration_date >= '" . sanitize_dbdate_str($start_date) . "'
      AND users.registration_date <= '" . sanitize_dbdate_str($end_date) . "'
      GROUP BY companies.name
      ORDER BY companies.id");
    $data['assets'] = get_assets('admin/exportToExcel');
    $data['page_description'] = '';
    $data['page_title'] = 'User Accounts';
    $data['view'] = '';

    query_to_csv($query, true, 'accounts ['.$start_date.'-'.$end_date.'].csv');
  }

  public function exportContactsToExcel($start_date = null, $end_date = null)
  {
    $this->checkAccess();

    $this->load->helper('form');

    if( is_null($start_date) )
    {
      $last_month = date('m', strtotime('last month'));
      $last_year = date('Y', strtotime('last month'));
      $start_date = mktime(0, 0, 0, $last_month, 1, $last_year);
    }
    else
      $start_date = strtotime($start_date);
    $start_date = dbtime(strtotime('midnight', $start_date));

    if( is_null($end_date) )
    $end_date = strtotime('23:59:59');
    else
    $end_date = strtotime($end_date);
    $end_date = dbtime(strtotime('23:59:59', $end_date));

    $testYear = date('Y');
    for( $i = $testYear - 5; $i <= $testYear; $i++ )
      $years[$i] = $i;

    $months = array(1=>'January', 2=>'February', 3=>'March', 4=>'April', 5=>'May', 6=>'June', 7=>'July', 8=>'August', 9=>'September', 10=>'October', 11=>'November', 12=>'December');

    $data['years'] = $years;
    $data['months'] = $months;
    $data['start_date'] = $start_date;
    $data['end_date'] = $end_date;

    $this->load->helper('csv');
    $query = $this->db->query("SELECT users.id AS `Contact Id`, users.first_name AS `First Name`, users.last_name AS `Last Name`,
      companies.name AS `Account Name`, companies.id AS `Account Id`, users.email_address AS `Email`,
      users.registration_date AS `Created Time`, users.last_active AS `Modified Time`, users.user_name AS `User Name`
      FROM users LEFT OUTER JOIN companies ON companies.owner_id = users.id
      WHERE users.registration_date >= '" . sanitize_dbdate_str($start_date) . "'
      AND users.registration_date <= '" . sanitize_dbdate_str($end_date) . "'
      ORDER BY users.id");
    $data['assets'] = get_assets('admin/exportToExcel');
    $data['page_description'] = '';
    $data['page_title'] = 'User Accounts';
    $data['view'] = '';

    query_to_csv($query, true, 'contacts ['.$start_date.'-'.$end_date.'].csv');
  }

  /**
   * Upload function: uploads a file to the static bucket on s3
   *
   * Given a file, check to see if it exists on s3
   * if it exists, rename the file and try again
   * @todo  use new upload() method from the file model
   */
  public function upload()
  {
    $this->checkAccess();

    $data['link'] = false;
    if ( count($_FILES) and isset($_FILES['thing']) and $_FILES['thing']['size'] > 0 )
    {
      $bucket = $this->input->post('purpose');
      $config['upload_path'] = './application/tmp/';
      $config['allowed_types'] = '*';
      $this->load->library('upload');
      $this->load->library('s3');
      $this->load->helper('file');
      $this->load->helper('s3_auth');
      $this->upload->initialize($config);
      if ( !$this->upload->do_upload('thing') )
      {
        $data['link'] = 'the upload failed, might be because tmp folder doesn\'t exist';
      }
      else
      {
        $file = $this->upload->data();
        $contents = file_get_contents($file['full_path']);
        $ext = get_mime_by_info($file['full_path']);
        $raw_name = strtolower($file['raw_name']);
        $orig_name = strtolower($file['raw_name']);
        $file_ext = strtolower($file['file_ext']);
        $count = 1;
        while (true)
        {
          // while the filename is taken on s3
          $file_info_on_s3 = $this->s3->getObjectInfo($raw_name.$file_ext, $bucket);
          if ( isset($file_info_on_s3['content-length']) )
          {
            $raw_name = $orig_name.$count;
            $count++;
          }
          else
          {
            $contents = file_get_contents($file['full_path']);
            $ext = get_mime_by_info($file['full_path']);
            $this->s3->putObject($raw_name.$file_ext, $contents, $bucket, 'public-read', $ext, null, true);
            unlink($file['full_path']);
            $container = $this->config->item('container_bucket');
            $data['link'] = get_link($container, $bucket.'/'.$raw_name.$file_ext, false);
            break;
          }
        }
      }
    }
    $this->load->helper('form');
    $this->load->view('admin/upload', $data);
  }

  /**
   * Approve a paymentmethod
   */
  public function approvePaymentMethod($id)
  {
    $this->checkAccess();

    $this->load->model('paymentmethod', 'paymentMethod');
    $this->paymentMethod->read($id);
    if ($this->paymentMethod->verifyRatio($this->paymentMethod->ratio_amt_1, $this->paymentMethod->ratio_amt_2))
    {
      $this->paymentMethod->verifyRatioSuccess();

      $this->load->model('notification');
      $this->notification->paymentMethodVerified($this->paymentMethod);
      $this->session->set_usermsg(2, 'The payment method has been verified');
    }

    $this->history->push();
    redirect($this->history->pop());
  }

  /**
   * reset verification tries field in payment method
   */
  public function resetPaymentMethod($id)
  {
    $this->checkAccess();

    $this->load->model('paymentmethod', 'paymentMethod');
    $this->paymentMethod->read($id);
    $this->paymentMethod->tried = 0;
    $this->paymentMethod->save();

    $this->session->set_usermsg(2, 'The payment method has been reset');

    $this->history->push();
    redirect($this->history->pop());
  }

  /**
   * unlock payment method
   */
  public function unlockPaymentMethod($id)
  {
    $this->checkAccess();

    $this->load->model('paymentmethod', 'paymentMethod');
    $this->paymentMethod->read($id);
    $this->paymentMethod->unlock();

    $this->session->set_usermsg(2, 'The payment method has been unlocked');

    $this->history->push();
    redirect($this->history->pop());
  }

  public function affiliates()
  {
    $this->checkAccess();

    $this->load->model('dt_user', 'user', true);
    $affiliates = $this->user->getAffiliates();
    $data['page'] = 'affiliates';
    $data['affiliates'] = $affiliates;
    $data['userObject'] = $this->user;
    $data['header'] = $this->load->view('admin/user-header', $data, true);
    $data['main'] = $this->load->view('admin/affiliates', $data, true);
    $data['view'] = 'admin/users';
    $data['assets'] = get_assets('admin/affiliates');
    $data['page_title'] = 'Administrator Panel &raquo; Affiliates';
    $data['page_description'] = '';
    $this->load->view('includes/main', $data);
  }

  public function payUser($user_id, $project_id)
  {
    $this->checkAccess();

    $this->load->model('dt_user', 'user', true);
    $this->load->model('project', 'project', true);
    $this->project->read($project_id);
    $this->user->read($user_id);
    $this->user->pay($this->project);
    $this->session->set_usermsg(2, 'Payment recorded in the database. Don\'t forget to submit the actual payment in PayPal!');
    redirect('admin/userDetails/'.$this->user->id);
  }

  public function surveys($excel = false)
  {
    $this->checkAccess();

    $this->load->model('survey', 'survey', true);
    $conditions = array('date !='=>'null');
    if( !( !$this->input->post('year') or !$this->input->post('month') or $this->input->post('all') ))
    {
      $date_start = firstDayOfMonth($this->input->post('month'), $this->input->post('year'));
      $date_end = lastDayOfMonth($this->input->post('month'), $this->input->post('year'));
      $conditions += array('date >='=>$date_start, 'date <='=>$date_end);
      $data['date_start'] = $date_start;
      $data['date_end'] = $date_end;
    }

    $data['surveys'] = $this->survey->get($conditions);
    $data['surveyObject'] = $this->survey;
    $data['page'] = 'survey';
    $data['header'] = $this->load->view('admin/project-header', $data, true);
    $data['main'] = $this->load->view('admin/surveys', $data, true);
    $data['view'] = 'admin/projects';
    $data['assets'] = get_assets('admin/surveys');
    $data['page_title'] = 'Administrator Panel &raquo; Client Information &amp; Feedback';
    $data['page_description'] = '';
    if( $excel )
    {
      header("Content-type: application/x-msdownload");
      header("Content-Disposition: attachment; filename=clients.xls");
      $this->load->view('admin/archive-clients-excel', $data);
    }
    else
      $this->load->view('includes/main', $data);
  }

  /**
   * entry point for adding or removing credits into ledger
   *
   * @param integer (user id)
   */
  public function ledgerCredits($id)
  {
    $this->checkAccess();

    $this->load->model_only('ledger');
    $this->load->model('htw_user', 'user', true);

    if (!$this->user->read($id))
    {
      $this->session->set_usermsg(4, 'Invalid user.');
      $this->history->push();
      redirect($this->history->pop());
    }

    $data['assets'] = get_assets('admin/edit');
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/ledgercredits-form';
    $data['page'] = 'listUsers';
    $data['page_title'] = 'User Credits';
    $data['page_description'] = 'Add/Remove User Credits';

    $data['user'] = $this->user;
    $data['balance_current'] = Ledger::userBalance($id);
    $data['balance_xdebit'] = Ledger::balance($id, null, Ledger::$_TYPE['xdebit']);
    $data['balance_xcredit'] = Ledger::balance($id, null, Ledger::$_TYPE['xcredit']);
    $data['balance_credit'] = Ledger::balance($id, null, Ledger::$_TYPE['default'], null, null, Ledger::$_ATTR['htwcredit']);
    $data['balance_discount'] = Ledger::balance($id, null, Ledger::$_TYPE['default'], null, null, Ledger::$_ATTR['htwdiscount']);
    $data['balance_default'] = Ledger::balance($id, null, Ledger::$_TYPE['default'], null, null, Ledger::$_ATTR['default']);

    $this->load->view('includes/main', $data);
  }

  /**
   * helper for processLedgerCredits
   */
  private function transferLedgerCredits($amount, $user_id, $project_id, $type, $note)
  {
    $amount = (empty($amount) || (!is_numeric($amount))) ? 0 : floatval($amount);
    if (!empty($amount))
    {
      switch ($type)
      {
        case 2 :
        case 'credits' :
        case 'htwcredit' :
          $ledger_type = 'htwcredit';
          $ledger_attr = 'htwcredit';
          break;
        case 4 :
        case 'discounts' :
        case 'htwdiscount' :
          $ledger_type = 'htwcredit';
          $ledger_attr = 'htwdiscount';
          break;
        default :
          $ledger_type = 'default';
          $ledger_attr = 'default';
      }

      $this->invoice->systemInvoice($amount, $user_id, null, $type, $note);
      $this->invoice->save();

      if ($amount < 0)
      {
        if (!empty($project_id))
        {
          $status = Ledger::transfer(abs($amount), $user_id, $project_id, Ledger::$_TYPE['default'], Ledger::$_ATTR[$ledger_attr], $user_id, null, Ledger::$_TYPE['default'], null, null, $this->invoice->note, $this->invoice->id);
        }

        $status = Ledger::transfer(abs($amount), $user_id, null, Ledger::$_TYPE['default'], Ledger::$_ATTR[$ledger_attr], null, null, Ledger::$_TYPE[$ledger_type], null, null, $this->invoice->note, $this->invoice->id);
      }
      else
      {
        $status = Ledger::transfer($amount, null, null, Ledger::$_TYPE[$ledger_type], Ledger::$_ATTR[$ledger_attr], $user_id, null, Ledger::$_TYPE['default'], null, null, $this->invoice->note, $this->invoice->id);

        if (!empty($project_id))
        {
          $status = Ledger::transfer($amount, $user_id, null, Ledger::$_TYPE['default'], Ledger::$_ATTR[$ledger_attr], $user_id, $project_id, Ledger::$_TYPE['default'], null, null, $this->invoice->note, $this->invoice->id);
        }

      }

      if ($status === false)
      {
        $this->invoice->action |= Invoice::$_ACTION['flag_fail'];
      }
      else
      {
        $this->invoice->status = Ledger::$_STATUS['completed'];
      }

      $this->invoice->save();
    }

  }

  /**
   * processor for ledger
   *
   * @param integer (user id)
   */
  public function processLedgerCredits($id)
  {
    $this->checkAccess();

    $this->load->model_only('ledger');
    $this->load->model('invoice', 'invoice', true);
    $this->load->model('htw_user', 'user', true);

    if (!$this->user->read($id))
    {
      $this->session->set_usermsg(4, 'Invalid user.');
      $this->history->push();
      redirect($this->history->pop());
    }

    $credits = $this->input->post('credits');
    $discounts = $this->input->post('discounts');
    $default = $this->input->post('default');
    $note = $this->input->post('note');
    $is_refund = $this->input->post('refund');
    $is_refund_prize = $this->input->post('refund_prize');

    $note = trim($note);

    $this->transferLedgerCredits($credits, $id, null, 'credits', $note);
    $this->transferLedgerCredits($discounts, $id, null, 'discounts', $note);
    $this->transferLedgerCredits($default, $id, null, 'default', $note);

    // if this is a refund for a design contest
    if( $is_refund )
    {
      $project_id = $this->input->post('refund_project_id');
      $this->load->model('project');
      $this->project->read( $project_id );
      $global_project_id = $this->project->project_get_project_id();
      $parent_invoice_id = $this->db->select('invoices.id')->where(array('user_id'=>$this->user->id, 'project_id'=>$global_project_id) )->where('action&0x00008000 = 0', null, false)->get('invoices')->row()->id;

      $this->invoice->clear();
      $this->invoice->user_id = $this->user->id;
      $this->invoice->action =  Invoice::$_ACTION['subsystem_system'] | Invoice::$_ACTION['rel_system'] | Invoice::$_ACTION['sys_refund_dc'] | Invoice::$_ACTION['sys_refund'];
      $this->invoice->action |= invoice::$_ACTION['flag_fail'];
      $this->invoice->status |= Ledger::$_STATUS['reversed'];
      $this->invoice->amt_htw = $default * -1;
      $this->invoice->amt_total = $default * -1;
      $this->invoice->project_id = $global_project_id;
      $this->invoice->parent_invoice = $parent_invoice_id;
      $this->invoice->created = dbtime();
      $this->invoice->modified = dbtime();
      $this->invoice->note = $note;
      $this->invoice->save();
    }
    elseif( $is_refund_prize )
    {
      $project_id = $this->input->post('refund_project_id');
      $this->load->model('project');
      $this->project->read( $project_id );
      $this->load->helper('email');

      $data['user'] = $this->user;
      $data['subject'] = 'Consolation prize for a refunded contest';
      $data['view'] = 'emails/refunded-contest';
      $data['project'] = $this->project;
      $data['email_type'] = 143;
      sendEmail($data);
    }

    redirect('admin/ledgerCredits/' . $id);
  }

 /**
   * heard_about_us
   *
   * displays a list of users who have filled out heard about us
   *
   */
  public function heard_about_us()
  {
    $this->checkAccess();

    $input = array();
    $filter = array();

    $input['registration_date'] = false;
    $input['category_id'] = false;
    $input['order'] = array();

    if($this->input->post('filter'))
    {
      $array = explode('&', $this->input->post('filter'));
      foreach($array as $a)
      {
        $array2 = explode('=', $a);
        if($array2[0] == 'order')
          $input[$array2[0]] = array_merge($input[$array2[0]], explode(',', $array2[1]));
        else
          $input[$array2[0]] = $array2[1];
      }
    }

    if($this->input->get('registration_date'))
      $input['registration_date'] = $this->input->get('registration_date');

    if($this->input->get('category_id'))
      $input['category_id'] = $this->input->get('category_id');

    if($this->input->get('order'))
      $input['order'] = array_merge($input['order'], explode(',', $this->input->get('order')));

    if($this->input->post('order'))
      $input['order'][] = array_merge($input['order'], explode(',', $this->input->post('order')));

    if($this->input->post('ordering'))
      $input['order'][] = $this->input->post('ordering');


    if($input['registration_date'])
    {
      $date = $input['registration_date'];
      $filter['registration_date'] = 'registration_date='.$date;
      $this->db->where('u.registration_date', $date);
    }

    if($input['category_id'])
    {
      $category = $input['category_id'];
      $filter['category_id'] = 'category_id='.$category;
      $this->db->where('h.heard_id', $category);
    }

    $order = $input['order'];
    $orderings = array('Registration Date' => 'Registration Date', 'Category' => 'Category');

    if(count($order) == 0)
    {
      $this->db->order_by('u.registration_date', 'DESC');
      $order_list = 'Registration Date DESC';
    }
    else
    {
      foreach($order as $o)
      {
        $asc = 'asc';
        if(strstr($o, 'DESC'))
          $asc = 'desc';

        if(strstr($o, 'Registration Date'))
        {
          $this->db->order_by('u.registration_date', $asc);
          unset($orderings['Registration Date']);
        }
        else if(strstr($o, 'Category'))
        {
          $this->db->order_by('category', $asc);
          unset($orderings['Category']);
        }
      }
      $order_list = implode(',', $order);
    }

    $order_options = array();
    foreach($orderings as $option)
    {
      $order_options[$option.' ASC'] = $option.' ASC';
      $order_options[$option.' DESC'] = $option.' DESC';
    }

    if(count($order))
      $filter['order'] = 'order='.implode(',', $order);

    $data['assets'] = get_assets('admin/heard_about_us');
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/heard-about-us';
    $data['page'] = 'heard_about_us';
    $data['page_description'] = '';
    $data['page_title'] = 'Heard About Us Sources';

    $this->db->select('u.id, u.user_name, u.registration_date, c.name AS category, c.id AS category_id, h.description');
    $this->db->from('users_heard_about_us AS h');
    $this->db->join('heard_about_us_sources AS c', 'h.heard_id = c.id');
    $this->db->join('users AS u', 'h.user_id = u.id');

    $data['users'] = $this->db->get();
    $this->load->model('htw_user', 'user_object', true);
    $data['userObject'] = $this->user_object;
    $data['filter'] = $filter;
    $data['order_options'] = $order_options;
    $data['order_list'] = $order_list;

    $this->load->helper('form');
    $this->load->view('includes/main', $data);
  }

  /**
   * generate view for comments
   *
   * Comments should appear in reverse chronological order with option
   * to delete comments.
   *
   * $days is the number of days before today to fetch comments for.
   *
   * @param integer
   */
  public function comments($days = 3, $keywords = null)
  {
    $this->checkAccess();

    $days = (int)$days;
    $days = ($days <= 0) ? 3 : $days;

    $data['assets'] = get_assets('admin/comments');
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/comments';
    $data['page'] = 'comments';
    $data['page_description'] = '';
    $data['page_title'] = 'Comments Dashboard';

    $data['days'] = $days;
    $data['keywords'] = $keywords;

    $comment_date = dbtime(time() - ($days * 24 * 60 * 60));
    $data['comment_date'] = $comment_date;

    // get a starting point of projects to get comments for
    $this->db
      ->select('project_id, freelancer_id, MAX(id) AS comment_id, MAX(date) AS comment_date')
      ->from('comments')
      ->where('date >=', $comment_date)
      ->group_by('project_id, freelancer_id')
      ->order_by('comment_date');

    $keywords = preg_split('/\s+/', $keywords, null, PREG_SPLIT_NO_EMPTY);
    foreach ($keywords as $keyword)
    {
      if (preg_match('/^[!-](.*)$/', $keyword, $matches))
      {
        $this->db->not_like('body', $matches[1]);
      }
      else
      {
        $this->db->like('body', $keyword);
      }

    }

    $data['project_data'] = $this->db->get()->result();

    $this->load->view('includes/main', $data);
  }

  /**
   * (soft) delete comment by id
   *
   * This is intended to be an ajax function.
   *
   * $comment_id is the global comment id in the comments table.  If
   * $delete is false, undelete the comment.
   *
   * @param integer
   * @param bool
   */
  public function comments_delete($comment_id, $delete = true)
  {
    $this->checkAccess();

    $this->load->model('comment', 'comment', true);
    $this->comment->read($comment_id);

    if ($this->comment->exists())
    {
      if ($delete)
      {
        $this->comment->delete();
      }
      else
      {
        $this->comment->deleted = 0;
        $this->comment->save();
      }

      view_json_response(array('status' => true));
    }
    else
    {
      view_json_response(array('status' => false));
    }

  }

  /**
   * show online users
   *
   * Filter by modified within $minutes.
   *
   * @param int
   */
  public function online($minutes = 15)
  {
    $this->checkAccess();

    $minutes = (int)$minutes;
    $minutes = ($minutes <= 0) ? 15 : $minutes;

    $data['assets'] = get_assets('admin/online');
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/online';
    $data['page'] = 'online';
    $data['page_description'] = '';
    $data['page_title'] = 'Users online from the last <span>' . $minutes . '</span> minutes';

    $data['minutes'] = $minutes;

    $this->load->view('includes/main', $data);
  }

  /**
   * json data for show online users
   *
   * Filter by modified within $minutes.
   *
   * @param int
   */
  public function online_data($minutes = 1)
  {
    $this->checkAccess();

    $minutes = (int)$minutes;
    $minutes = ($minutes <= 0) ? 1 : $minutes;
    $time = dbtime(time() - ($minutes * 60));
    $query = '
      SELECT
        l.id,
        l.user_id,
        u.user_name,
        u.first_name,
        u.last_name,
        l.time_begin,
        l.modified,
        l.update_count,
        INET_NTOA(i2.ip_address) AS ip_address,
        g.id AS g_id,
        g.city,
        g.region,
        g.country,
        g.lat,
        g.long

      FROM
      (
        SELECT l1.*
        FROM session_length AS l1
        INNER JOIN
        (
          SELECT MAX(id) AS id
          FROM session_length
          WHERE modified >= "' . $time . '"
          GROUP BY user_id
        ) AS l2 ON l1.id = l2.id
      ) AS l
      INNER JOIN users AS u ON l.user_id = u.id
      LEFT JOIN
      (
        SELECT i.user_id, MAX(i.id) AS id
        FROM bp_iptrack AS i
        INNER JOIN
        (
          SELECT DISTINCT user_id FROM session_length
          WHERE modified >= "' . $time . '"
        ) AS u ON i.user_id = u.user_id
        GROUP BY i.user_id
      ) AS i1 ON l.user_id = i1.user_id
      LEFT JOIN bp_iptrack AS i2 ON i1.id = i2.id
      LEFT JOIN bp_ipgeo AS ig ON i2.ipgeo_id = ig.id
      LEFT JOIN bp_geo AS g ON ig.geo_id = g.id
      ORDER BY l.modified ASC;
    ';

    // create new fields u_begin and u_modified so that we don't have
    // to do time calculations on the client side
    $dbdata = $this->db->query($query)->result();
    foreach ($dbdata as &$row)
    {
      $row->u_begin = strtotime($row->time_begin);
      $row->u_modified = strtotime($row->modified);
    }

    $data['data'] = $dbdata;
    $data['time'] = strtotime(dbtime());
    $data['offset'] = $data['time'] - strtotime(dbgmtime());
    view_json_response($data);
  }

  /**
   * kick a user out of the sessions table (just for arash)
   *
   * $slid is the id we want to clear in the session length table.
   *
   * @param int
   * @param int
   * @param string
   */
  public function online_kick($slid, $user, $ip = false)
  {
    $this->checkAccess();

    // create like search string - something like:
    //   s:12:"auth_user_id";s:4:"3986";
    $user = (string)$user;
    $like_search = 's:12:"auth_user_id";s:' . strlen($user) . ':"' . $user . '";';

    if ((!empty($ip)) && ($ip != '0'))
    {
      $this->db->where('ip_address', $ip);
    }

    $data = $this->db
      ->select('session_id')
      ->like('user_data', $like_search)
      ->order_by('last_activity', 'DESC')
      ->limit(1)
      ->get('sessions')->row();

    if (empty($data))
    {
      view_json_response(array('status' => false));
      return;
    }

    $this->db->where('session_id', $data->session_id)->delete('sessions');
    $this->db->where('id', $slid)->delete('session_length');

    view_json_response(array('status' => true));
  }

  public function simulation($post = '', $id = 1)
  {
    $this->checkAccess();

    $this->load->helper('form');
    $this->load->model('notification', 'notification', true);

    // This part handles reloading the different forms for
    // different email events
    if($post == 'AJAX')
    {
      $data['id'] = $id;
      $this->load->view('admin/simulation/email/form', $data);
      return;
    }

    $id = $this->input->post('id');

  // This part handles sending an email
    if($post == 'email' && !empty($id))
    {
      $data['email_address'] = $this->input->post('email_address');

  // The id's here belong to the notification model's
  // and are the event ids
      if($id == '1')
      {
        $this->load->model('simulationfunctions', 'receiver');
        $this->load->model('simulationfunctions', 'sender');
        $this->load->model('simulationfunctions', 'message');
        $this->receiver->first_name = $this->input->post('fname');
        $this->sender->user_name = $this->input->post('uname');
        $this->message->subject = $this->input->post('subject');
        $this->message->body = $this->input->post('body');
        $this->message->id = $this->input->post('mid');
        $data['user'] = $this->receiver;
        $data['sender'] = $this->sender;
        $data['message'] = $this->message;
        $data['subject'] = 'You Have Received a New Private Message';
      }
      elseif($id == '2')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'candidate');
        $this->load->model('simulationfunctions', 'job');

        $this->candidate->name = $this->input->post('uname');

        $this->job->title = $this->input->post('title');
        $this->job->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['candidate'] = $this->candidate;
        $data['job'] = $this->job;
        $data['subject'] = 'New Candidate for "'.$this->job->title.'"';
      }
      elseif($id == '3')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'card');
        $this->card->type = $this->input->post('ctype');
        $this->card->identifier = $this->input->post('identifier');
        $this->card->inprogress = $this->input->post('inprogress');

        $data['user'] = $this->user;
        $data['paymentMethod'] = $this->card;
        $data['subject'] = 'Payment Method Added';
      }
      elseif($id == '4')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $data['user'] = $this->user;
        $data['balance'] = $this->input->post('balance');
        $data['subject'] = 'Please set up your payment method.';
      }
      elseif($id == '5')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'card');
        $this->card->type = $this->input->post('ctype');
        $this->card->identifier = $this->input->post('identifier');
        $this->card->inprogress = $this->input->post('inprogress');

        $data['user'] = $this->user;
        $data['paymentMethod'] = $this->card;
        $data['subject'] = 'Payment Method Removed';
      }
      elseif($id == '6')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'card');
        $this->card->identifier = $this->input->post('identifier');

        $data['user'] = $this->user;
        $data['paymentMethod'] = $this->card;
        $data['subject'] = 'Payment Method Verified';
      }
      elseif($id == '9')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'card');
        $this->card->type = $this->input->post('ctype');
        $this->card->identifier = $this->input->post('identifier');
        $this->card->inprogress = $this->input->post('inprogress');

        $data['user'] = $this->user;
        $data['paymentMethod'] = $this->card;
        $data['balance'] = $this->input->post('balance');
        $data['subject'] = 'Payment Received. Thank you!';
      }
      elseif($id == '10')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'withdrawalMethod');
        $this->withdrawalMethod->name = $this->input->post('wname');
        $this->withdrawalMethod->credentials = $this->input->post('credentials');

        $data['user'] = $this->user;
        $data['withdrawalMethod'] = $this->withdrawalMethod;
        $data['subject'] = 'Withdrawal Method Added';
      }
      elseif($id == '11')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'withdrawalMethod');
        $this->withdrawalMethod->name = $this->input->post('wname');
        $this->withdrawalMethod->credentials = $this->input->post('credentials');

        $data['user'] = $this->user;
        $data['withdrawalMethod'] = $this->withdrawalMethod;
        $data['subject'] = 'Withdrawal Method Removed';
      }
      elseif($id == '12')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'withdrawal');
        $this->withdrawal->name = $this->input->post('wname');
        $this->withdrawal->credentials = $this->input->post('credentials');
        $this->withdrawal->amount = $this->input->post('amount');

        $data['user'] = $this->user;
        $data['withdrawal'] = $this->withdrawal;
        $data['subject'] = 'Withdrawal Request Received';
      }
      elseif($id == '13')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');
        $this->user->owns = $this->input->post('owns');

        $this->load->model('simulationfunctions', 'assignment');
        $this->assignment->owner_name = $this->input->post('oname');
        $this->assignment->job_title = $this->input->post('title');
        $this->assignment->id = $this->input->post('aid');

        $data['user'] = $this->user;
        $data['assignment'] = $this->assignment;
        $data['subject'] = 'Assignment Started';
      }
      elseif($id == '14')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');
        $this->user->owns = $this->input->post('owns');

        $this->load->model('simulationfunctions', 'assignment');
        $this->assignment->provider_title = $this->input->post('provider_title');
        $this->assignment->client_name = $this->input->post('client_name');
        $this->assignment->id = $this->input->post('aid');

        $this->load->model('simulationfunctions', 'reason');
        $this->reason->name = $this->input->post('reason');

        $data['user'] = $this->user;
        $data['assignment'] = $this->assignment;
        $data['reason'] = $this->reason;
        $data['subject'] = 'Contract "'.$this->assignment->provider_title.'" Ended';
      }
      elseif($id == '15')
      {
        $this->load->model('category', 'category', true);

        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');
        $this->project->id = $this->input->post('pid');
        $this->project->contest_type = category::$_TYPES['dt_project'];

        $data['user'] = $this->user;
        $data['project'] = $this->project;
        $data['subject'] = 'Your Contest is Complete!';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
      }
      elseif($id == '16')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');
        $this->user->owns = $this->input->post('owns');

        $this->load->model('simulationfunctions', 'assignment');
        $this->assignment->provider_name = $this->input->post('pname');
        $this->assignment->provider_title = $this->input->post('title');
        $this->assignment->id = $this->input->post('aid');

        $data['user'] = $this->user;
        $data['assignment'] = $this->assignment;
        $data['subject'] = 'Project Started';
      }
      elseif($id == '17')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');
        $this->user->owns = $this->input->post('owns');

        $this->load->model('simulationfunctions', 'sender');
        $this->sender->name = $this->input->post('sname');

        $this->load->model('simulationfunctions', 'comment');
        $this->comment->body = $this->input->post('comment');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');
        $this->job->id = $this->input->post('aid');

        if( $this->user->owns($this->job) )
          $data['redirect_link'] = 'freelance/applications/view/'.$this->job->id.'/#interview-thread';
        else
          $data['redirect_link'] = 'freelance/jobs/applicants/'.$this->job->id;

        $data['user'] = $this->user;
        $data['sender'] = $this->sender;
        $data['job'] = $this->job;
        $data['comment'] = $this->comment;
        $data['subject'] = 'New Message in "'.$this->job->title.'"';
      }
      elseif($id == '18')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');

        $data['user'] = $this->user;
        $data['job'] = $this->job;
        $data['subject'] = 'Application for "'.$this->job->title.'" was Declined';
      }
      elseif($id == '19')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'assignment');
        $this->assignment->job_title = $this->input->post('title');

        $this->load->model('simulationfunctions', 'comment');
        $this->comment->body = $this->input->post('comment');

        $this->load->model('simulationfunctions', 'author');
        $this->author->name = $this->input->post('sname');

        $source_id = $this->input->post('sourceid');

        $data['user'] = $this->user;
        $data['author'] = $this->author;
        $data['comment'] = $this->comment;
        $data['assignment'] = $this->assignment;
        $data['source_id'] = $source_id;
        $data['subject'] = 'New Message for "'.$this->assignment->job()->title.'"';
      }
      elseif($id == '20')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->owner_name = $this->input->post('uname');
        $this->job->title = $this->input->post('title');
        $this->job->id = $this->input->post('jid');

        $msg = $this->input->post('msg');

        $data['user'] = $this->user;
        $data['job'] = $this->job;
        $data['msg'] = $msg;
        $data['subject'] = 'Job Invitation';
      }
      elseif($id == '21')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'card');
        $this->card->type = $this->input->post('ctype');
        $this->card->identifier = $this->input->post('identifier');

        $balance = $this->input->post('balance');

        $data['user'] = $this->user;
        $data['balance'] = $balance;
        $data['paymentMethod'] = $this->card;
        $data['subject'] = 'Payment Failed';
      }
      elseif($id == '23')
      {
        $this->load->model('category', 'category', true);

        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');
        $this->user->requiresRating = $this->input->post('rating');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');
        $this->project->owner_name = $this->input->post('owner');
        $this->project->id = $this->input->post('pid');
        $this->project->contest_type = category::$_TYPES['dt_project'];

        $rank = $this->input->post('rank');

        $data['user'] = $this->user;
        $data['projectWinner'] = $this->user;
        $data['prize_rank'] = $rank;
        $data['project'] = $this->project;
        $data['subject'] = 'Files Confirmed for your "' .$this->project->name. '" Contest';
      }
      elseif($id == '24')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');

        $data['user'] = $this->user;
        $data['subject'] = 'Files Confirmed for your "' .$this->project->name. '" Contest - Final Contract Attached';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
      }
      elseif($id == '25')
      {
        $this->load->model('category', 'category', true);

        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');
        $this->project->id = $this->input->post('pid');
        $this->project->contest_type = category::$_TYPES['dt_project'];

        $rank = $this->input->post('rank');

        $data['user'] = $this->user;
        $data['prize_rank'] = $rank;
        $data['project'] = $this->project;
        $data['subject'] = 'Files uploaded by designer for your "' .$this->project->name. '" Contest';
      }
      elseif($id == '26')
      {
        $this->load->model('category', 'category', true);

        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'designer');
        $this->designer->name = $this->input->post('dname');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');
        $this->project->id = $this->input->post('pid');
        $this->project->contest_type = category::$_TYPES['dt_project'];

        $this->load->model('simulationfunctions', 'entry');
        $this->entry->rank = $this->input->post('rank');

        $this->load->model('simulationfunctions', 'comment');
        $this->comment->body = $this->input->post('comment');

        $data['user'] = $this->user;
        $data['designer'] = $this->designer;
        $data['comment'] = $this->comment;
        $data['entry'] = $this->entry;
        $data['project'] = $this->project;
        $data['subject'] = 'Message from Winning Designer';
      }
      elseif($id == '27')
      {
        $this->load->model('category', 'category', true);

        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');
        $this->project->id = $this->input->post('pid');
        $this->project->owner_name = $this->input->post('oname');
        $this->project->contest_type = category::$_TYPES['dt_project'];

        $this->load->model('simulationfunctions', 'entry');
        $this->entry->rank = $this->input->post('rank');

        $this->load->model('simulationfunctions', 'comment');
        $this->comment->body = $this->input->post('comment');

        $data['user'] = $this->user;
        $data['comment'] = $this->comment;
        $data['entry'] = $this->entry;
        $data['project'] = $this->project;
        $data['subject'] = 'Comment on Your Winning Entry';
      }
      elseif($id == '28')
      {
        $data['subject'] = 'Contest Started';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
        $data['attachment'] = './application/files/How_to_get_more_Designs.pdf';
      }
      elseif($id == '29')
      {
        $this->load->model('category', 'category', true);

        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');
        $this->project->id = $this->input->post('pid');
        $this->project->owner_name = $this->input->post('oname');
        $this->project->contest_type = category::$_TYPES['dt_project'];
        $this->project->amount = $this->input->post('prize');

        $data['user'] = $this->user;
        $data['minimum_prize'] = $this->input->post('mprize');
        $data['project'] = $this->project;
        $data['prize_rank'] = '1';
        $data['subject'] = 'You Won the "' . $this->project->name .'" Contest';
      }
      elseif($id == '30')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $data['user'] = $this->user;
        $data['new_password'] = $this->input->post('password');
        $data['subject'] = 'HiretheWorld Password Change';
      }
      elseif($id == '31')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');
        $this->user->_password = $this->input->post('password');
        $this->user->user_name = $this->input->post('uname');

        $data['user'] = $this->user;
        $data['password'] = $this->input->post('password');
        $data['subject'] = 'HiretheWorld Password Reset';
      }
      elseif($id == '32')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'card');
        $this->card->type = $this->input->post('ctype');
        $this->card->identifier = $this->input->post('identifier');

        $data['user'] = $this->user;
        $data['paymentMethod'] = $this->card;
        $data['subject'] = 'Primary Payment Method Changed';
      }
      elseif($id == '33')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'sender');
        $this->sender->name = $this->input->post('sname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');
        $this->job->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['sender'] = $this->sender;
        $data['job'] = $this->job;
        $data['subject'] = 'Project Invitation Accepted';
      }
      elseif($id == '35')
      {
        $this->load->model('category', 'category', true);

        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');
        $this->project->contest_type = category::$_TYPES['dt_project'];

        $this->load->model('simulationfunctions', 'comment');
        $this->comment->body = $this->input->post('comment');

        $this->load->model('simulationfunctions', 'entry');
        $this->entry->id = $this->input->post('eid');

        $data['user'] = $this->user;
        $data['comment'] = $this->comment;
        $data['entry'] = $this->entry;
        $data['project'] = $this->project;
        $data['subject'] = 'Comment on your entry for "' .$this->project->name. '" Contest';
      }
      elseif($id == '36')
      {
        $this->load->model('category', 'category', true);

        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');

        $this->load->model('simulationfunctions', 'comment');
        $this->comment->body = $this->input->post('comment');

        $this->load->model('simulationfunctions', 'entry');
        $this->entry->id = $this->input->post('eid');
        $this->entry->contest_type = category::$_TYPES['dt_project'];

        $this->load->model('simulationfunctions', 'designer');
        $this->designer->name = $this->input->post('dname');

        $data['user'] = $this->user;
        $data['designer'] = $this->designer;
        $data['comment'] = $this->comment;
        $data['entry'] = $this->entry;
        $data['project'] = $this->project;
        $data['subject'] = 'Entry comment for your "' .$this->project->name. '" Contest';
      }
      elseif($id == '40')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');
        $this->job->owner_name = $this->input->post('owner');
        $this->job->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['job'] = $this->job;
        $data['subject'] = 'Project Offer';
      }
      elseif($id == '41')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');
        $this->job->id = $this->input->post('jid');

        $this->load->model('simulationfunctions', 'sender');
        $this->sender->name = $this->input->post('owner');

        $data['user'] = $this->user;
        $data['job'] = $this->job;
        $data['sender'] = $this->sender;
        $data['subject'] = 'Offer for "'.$this->job->title.'" was Declined';
      }
      elseif($id == '50')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');
        $this->job->owner_name = $this->input->post('owner');
        $this->job->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['job'] = $this->job;
        $data['subject'] = 'Job Criteria Change';
      }
      elseif($id == '51')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $data['user'] = $this->user;
        $data['subject'] = 'Saved Contest Draft';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
        $data['attachment'] = './application/files/How_to_get_more_Designs.pdf';
      }
      elseif($id == '52')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');

        $data['user'] = $this->user;
        $data['job'] = $this->job;
        $data['subject'] = 'Job Posting Deleted';
      }
      elseif($id == '53')
      {
        $this->load->model('category', 'category', true);

        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');
        $this->project->id = $this->input->post('pid');
        $this->project->contest_type = category::$_TYPES['dt_project'];

        $data['user'] = $this->user;
        $data['project'] = $this->project;
        $data['subject'] = 'Contest Ended Early';
      }
      elseif($id == '54')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');

        $data['user'] = $this->user;
        $data['job'] = $this->job;
        $data['subject'] = 'Job Posting Deleted';
      }
      elseif($id == '58')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'sender');
        $this->sender->name = $this->input->post('sname');

        $this->load->model('simulationfunctions', 'comment');
        $this->comment->body = $this->input->post('comment');
        $this->comment->exists = !empty($comment->body);

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');
        $this->job->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['sender'] = $this->sender;
        $data['job'] = $this->job;
        $data['comment'] = $this->comment;
        $data['subject'] = 'Job Bid Change';
      }
      elseif($id == '59')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');
        $this->job->owner_name = $this->input->post('owner');
        $this->job->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['job'] = $this->job;
        $data['subject'] = 'Application Restored';
      }
      elseif($id == '62')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'assignment');
        $this->assignment->provider_title = $this->input->post('title');
        $this->assignment->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['assignment'] = $this->assignment;
        $data['subject'] = 'Escrow Requested for '.$this->assignment->provider_title;
      }
      elseif($id == '63')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'assignment');
        $this->assignment->provider_title = $this->input->post('title');
        $this->assignment->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['assignment'] = $this->assignment;
        $data['subject'] = 'Release Funds Requested for '.$this->assignment->provider_title;
      }
      elseif($id == '64')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'assignment');
        $this->assignment->provider_title = $this->input->post('title');
        $this->assignment->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['assignment'] = $this->assignment;
        $data['subject'] = 'Escrow Funded for '.$this->assignment->provider_title;
      }
      elseif($id == '65')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'assignment');
        $this->assignment->provider_title = $this->input->post('title');
        $this->assignment->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['assignment'] = $this->assignment;
        $data['amount'] = $this->input->post('amount');
        $data['subject'] = 'Funds released for '.$this->assignment->provider_title;
      }
      elseif($id == '66')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'assignment');
        $this->assignment->provider_title = $this->input->post('title');
        $this->assignment->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['assignment'] = $this->assignment;
        $data['subject'] = 'Escrow Funded for '.$this->assignment->provider_title;
      }
      elseif($id == '67')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->first_name = $this->input->post('fname');

        $this->load->model('simulationfunctions', 'assignment');
        $this->assignment->provider_title = $this->input->post('title');
        $this->assignment->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['assignment'] = $this->assignment;
        $data['amount'] = $this->input->post('amount');
        $data['subject'] = 'Funds released for '.$this->assignment->provider_title;
      }
      elseif($id == '71')
      {
        $data['subject'] = 'Welcome to HiretheWorld!';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
      }
      elseif($id == '72')
      {
        $this->load->model('category', 'category', true);

        $this->load->model('simulationfunctions', 'user');
        $this->user->user_name = $this->input->post('uname');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');
        $this->project->id = $this->input->post('pid');
        $this->project->contest_type = category::$_TYPES['dt_project'];

        $data['subject'] = 'Your Contest Needs Your Feedback!';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
        $data['user']= $this->user;
        $data['project']=$this->project;
      }
      elseif($id == '73')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->user_name = $this->input->post('uname');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');
        $this->project->id = $this->input->post('pid');

        $data['subject'] = 'Your Contest is Nearing Completion';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
        $data['user']= $this->user;
        $data['project']=$this->project;
      }
      elseif($id == '74')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->user_name = $this->input->post('uname');

        $this->load->model('simulationfunctions', 'project');
        $this->project->name = $this->input->post('pname');
        $this->project->id = $this->input->post('pid');

        $data['subject'] = 'Reminder: Winning Files are Waiting for you!';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
        $data['user']= $this->user;
        $data['project']=$this->project;
      }
      elseif($id == '75')
      {
        $data['subject'] = 'Reminder: Your Draft Project at HiretheWorld';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
      }
      elseif($id == '76')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->user_name = $this->input->post('uname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');
        $this->job->id = $this->input->post('jid');

        $data['user'] = $this->user;
        $data['subject'] = 'You’ve Received Your First Applicant!';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
        $data['job'] = $this->job;
      }
      elseif($id == '77')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->user_name = $this->input->post('uname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');
        $this->job->id = $this->input->post('jid');
        $this->job->number_of_candidates = $this->input->post('number_of_candidates');

        $data['subject'] = 'Reminder: '.$this->job->number_of_candidates.' Applicants for '.$this->job->title;
        $data['numberOfApplicants'] = $this->job->number_of_candidates;
        $data['job'] = $this->job;
        $data['user'] = $this->user;
      }
      elseif($id == '78')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->user_name = $this->input->post('uname');

        $data['subject'] = 'Tips for Finding the Right Candidate';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
        $data['user'] = $this->user;
      }
      elseif($id == '79')
      {
        $this->load->model('job', 'job', true);
        $this->load->model('simulationfunctions', 'user');
        $this->user->user_name = $this->input->post('uname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');
        $this->job->id = $this->input->post('jid');
        $this->job->number_of_candidates = $this->input->post('number_of_candidates');

        $data['subject'] = 'Reminder: '.$this->job->title.' is about to expire';
        $data['numberOfApplicants'] = $this->job->number_of_candidates;
        $data['job'] = $this->job;
        $data['user'] = $this->user;
      }
      elseif($id == '80')
      {
        $this->load->model('job', 'job', true);
        $this->load->model('simulationfunctions', 'user');
        $this->user->user_name = $this->input->post('uname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');
        $this->job->id = $this->input->post('jid');
        $this->job->number_of_candidates = $this->input->post('number_of_candidates');

        $data['subject'] = 'Reminder: Your Job Posting has expired';
        $data['numberOfApplicants'] = $this->job->number_of_candidates;
        $data['job'] = $this->job;
        $data['user'] = $this->user;
        $data['expired'] = true;
      }
      elseif($id == '81')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->user_name = $this->input->post('uname');

        $this->load->model('simulationfunctions', 'job');
        $this->job->title = $this->input->post('title');
        $this->job->id = $this->input->post('jid');

        $data['subject'] = 'How to get Hired';
        $data['from'] = notification::$_CUSTOM_EMAIL;
        $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
        $data['signature'] = notification::$_CUSTOM_SIGNATURE;
        $data['exclude_footer'] = true;
        $data['exclude_header'] = true;
        $data['job'] = $this->job;
        $data['user'] = $this->user;
      }
      elseif($id == '82')
      {
        $this->load->model('simulationfunctions', 'user');
        $this->user->user_name = $this->input->post('uname');

        $data['user'] = $this->user;
        $data['subject'] = 'You got Paid!';
      }
      else
      {
        $this->session->set_usermsg(9, 'Email Not Implemented');
      }

      // Load the email view
      $data['view'] = notification::$_NOTIFICATIONS[$id]['email'];
      $data['email_type'] = $id;
      $this->session->set_usermsg(1, 'Email Sent');
      // Send the email
      $this->load->helper('email');
      sendEmail($data);
      // Take them back to the simulation page
      redirect('admin/simulation');
      return;
    }

    // Show the list of events and preload the form for event 1
    $data['notifications'] = notification::$_NOTIFICATIONS;

    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/simulation';
    $data['page'] = 'simulation';
    $data['assets'] = get_assets('admin/simulation');
    $data['page_title'] = 'Simulation';
    $data['page_description'] = 'Simulate Events';
    $this->load->view('includes/main', $data);
  }

/**
 * Saves the form data into a config file if post data is set
 * Shows a list of current generated landing pages and allows the admin to create a new landing page if $file is empty.
 * Returns the contents of the specified config file otherwise
 *
 * @requires Config_Lite
 *
 * @param[in]  file  The configuration file to attempt to read or preview to generate a preview of the page
 *
 */

  public function landing_pages($file = null)
  {
    $this->checkAccess();

    // Save Configuration from POST
    if($this->input->post('url_hidden'))
    {
      // Include Config/Lite
      require_once 'Config/Lite.php';

      // Sanity check on input
      if(!empty($file) && $file != 'preview')
        return;

      // Save input
      $type = $file;

      // Get the file name
      $file = $this->input->post('url_hidden').'-config.ini';
      $url = $this->input->post('url_hidden');

      // Prevent directory traversal
      $file = preg_replace('/[\/\\\\]/', '', $file);

      // Open the file
      $config = new Config_Lite('./dev_scripts/mkt/landing-pages/'.$file);

      // Get POST Data
      $input = $this->input->post();

      // Set checkboxes to false if they aren't in the POST
      if(!isset($input['CONTENT_FLAGS']['start_contest_now']))
        $input['CONTENT_FLAGS']['start_contest_now'] = false;
      if(!isset($input['CONTENT_FLAGS']['get_now_button_1']))
        $input['CONTENT_FLAGS']['get_now_button_1'] = false;
      if(!isset($input['CONTENT_FLAGS']['three_simple_steps']))
        $input['CONTENT_FLAGS']['three_simple_steps'] = false;
      if(!isset($input['CONTENT_FLAGS']['contest_samples']))
        $input['CONTENT_FLAGS']['contest_samples'] = false;
      if(!isset($input['CONTENT_FLAGS']['under_samples_tagline']))
        $input['CONTENT_FLAGS']['under_samples_tagline'] = false;
      if(!isset($input['CONTENT_FLAGS']['great_designs']))
        $input['CONTENT_FLAGS']['great_designs'] = false;
      if(!isset($input['CONTENT_FLAGS']['recent_contests']))
        $input['CONTENT_FLAGS']['recent_contests'] = false;
      if(!isset($input['CONTENT_FLAGS']['faq']))
        $input['CONTENT_FLAGS']['faq'] = false;
      if(!isset($input['CONTENT_FLAGS']['get_now_button_2']))
        $input['CONTENT_FLAGS']['get_now_button_2'] = false;

      // Set list_item_count to 0 if it isn't set
      if(empty($input['LIST']['list_items_count']))
        $input['LIST']['list_items_count'] = 0;

      // Strip Spaces
      if(!empty($input['CONTESTS']['ids']))
        $input['CONTESTS']['ids'] = preg_replace('/\s/', '', $input['CONTESTS']['ids']);

      // Get Contest IDs
      $contest_ids = $input['CONTESTS']['ids'];

      // Add all the form data
      foreach($input as $key => $value)
      {
        if(is_array($value))
        {
          foreach($value as $key2 => $value2)
          {
            $config->set($key, $key2, $value2);
          }
        }
      }

      // Save the file
      try
      {
        $config->save();
        $data['success'] = true;

        // Get the directory to save into
        if(!empty($type))
          $dir = $type.'/';
        else
          $dir = '';

        // Execute scripts to generate file
        if(!empty($contest_ids))
        {
          passthru('python2 ./dev_scripts/mkt/htw-get-sample-contest-list.py '.$contest_ids.' '.$file.' > ./mkt/static/'.$dir.'includes/contests/sample-contests-list-'.$url.'.php');
          passthru('python2 ./dev_scripts/mkt/htw-get-contest-thumbnail.py '.$contest_ids);
          passthru('python2 ./dev_scripts/mkt/htw-get-sample-contest-thumbnails.py '.$contest_ids);
        }
        passthru('python2 ./dev_scripts/mkt/htw-create-niche-landing-page.py ./dev_scripts/mkt/landing-pages/'.$file.' '.$type.' > ./mkt/static/'.$dir.$url.'.php');
        $data['url'] = site_url($dir.$url.'.php');

        // If we are publishing the page
        if(empty($type))
        {
          // Save DB record
          $niche = $input['CONFIG_INFO']['niche'];
          $display_name = $input['CATEGORY']['category_text'];
          $result = $this->db->query('INSERT INTO `mkt_metadata_niche_landing_pages` '.
            '(`niche`, `ini_file_name`, `url_file_name`, `display_name`) VALUES ('.$niche.', "'.$file.'", "'.$url.'", "'.$display_name.'") '.
            ' ON DUPLICATE KEY UPDATE `niche`="'.$niche.'", `ini_file_name`="'.$file.'", `url_file_name`="'.$url.'", `display_name`="'.$display_name.'"'
          );

          // Get Niche Type
          $this->db->select('t.id, t.mkt_metadata_niche_type')->where('n.id', $niche);
          $this->db->from('mkt_metadata_niches AS n');
          $this->db->join('mkt_metadata_niches_types AS t', 'n.niche_type = t.id');
          $query = $this->db->get();

          foreach ($query->result() as $row)
          {
            // Regenerate Niche Type Index Page
            passthru('python2 ./dev_scripts/mkt/htw-create-niche-type-index-page.py '.$row->id.' dev_scripts/mkt/landing-pages/ > ./mkt/static/'.$row->mkt_metadata_niche_type.'.php');
          }
        }
      }
      catch (Config_Lite_Exception $e)
      {
        $data['success'] = false;
        $data['error'] = $e->getMessage();
      }

      // AJAX return
      view_json_response($data, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_QUOT);
      return;
    }

    // Get the configuration from the file and return by ajax
    if(!empty($file))
    {
      // Prevent directory traversal
      $file = preg_replace('/[\/\\\\]/', '', $file);

      // Read the file
      $ini_array = parse_ini_file('./dev_scripts/mkt/landing-pages/'.$file, true);

      //AJAX return
      view_json_response($ini_array, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_QUOT);
      return;
    }

    // Get list of configuration files
    $data['files'] = array();
    if ($dh = opendir('./dev_scripts/mkt/landing-pages/'))
    {
      while (($file = readdir($dh)) !== false)
      {
          if(pathinfo('./dev_scripts/mkt/landing-pages/'.$file, PATHINFO_EXTENSION) == 'ini')
            $data['files'][$file] = substr($file, 0, -4);
      }
      closedir($dh);
    }

    // Get the list of niches
    $this->db->select('niche_name, id')->from('mkt_metadata_niches');
    $niches = array();
    $query = $this->db->get();
    $data['niches'] = array();
    foreach ($query->result() as $row)
    {
      $data['niches'][$row->id] = $row->niche_name;
    }

    // Load the form helper for the view
    $this->load->helper('form');

    // Information about this view
    $data['view_page'] = 'admin/landing_pages';
    $data['page'] = 'landing_pages';
    $data['assets'] = get_assets('admin/landing_pages');
    $data['page_title'] = 'Landing Page Generation';
    $data['page_description'] = 'Create and Edit Landing Pages';

    // Default admin panel view information
    $data['view'] = 'admin/wrapper';
    $this->load->view('includes/main', $data);
  }

/**
 * Gets the list of contests in a given niche, generates a view for contest selection, and returns the the view in an AJAX response
 *
 * @param[in]  niche  The niche id from which to get the contests
 *
 */

  public function contest_selection($niche = null, $type = null)
  {
    $this->checkAccess();

    if(is_numeric($niche))
      $this->db->select('DISTINCT mkt_metadata_source_id', false)->where('mkt_metadata_type_id = 1')->where('mkt_metadata_niche_id', $niche)->from('mkt_metadata_all_niches');
    else
      $this->db->select('DISTINCT mkt_metadata_source_id', false)->where('mkt_metadata_type_id = 1')->from('mkt_metadata_all_niches');
    if(is_numeric($type))
      $this->db->join('dt_projects', 'mkt_metadata_source_id = dt_projects.id')->where('project_type_id', $type);

    $query = $this->db->get();

    $contests = array();
    $data['contests'] = array();
    foreach ($query->result() as $row)
    {
      $data['contests'][] = $row->mkt_metadata_source_id;
    }

    $this->load->model('project');
    $data['view'] = $this->load->view('admin/contest-selection', $data, true);

    //AJAX return
    view_json_response($data, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_QUOT);
  }

  /**
   * Takes an updated version of the client software, uploads it to S3 and starts sending it to clients
   */
  public function client_software_updates()
  {
    $this->checkAccess();

    if( !empty( $_FILES ) and !empty($_FILES['main']['name']) )
    {
      $reinstall = 0;

      // Check for updater updates
      $windows_updater = !empty($_FILES['updaterWindows']['name']) && !empty($_FILES['updaterSigWindows']['name']);
      $osx_updater = !empty($_FILES['updaterOSX']['name']) && !empty($_FILES['updaterSigOSX']['name']);
      $x11_updater = !empty($_FILES['updaterX11']['name']) && !empty($_FILES['updaterSigX11']['name']);

      // Check for reinstall
      if($this->input->post('reinstall'))
        $reinstall = 1;

      // Check for signature files
      if(empty($_FILES['mainSig']['name']))
      {
        $this->session->set_usermsg('1', 'No signature file found for the main jar');
        redirect('admin/client_software_updates');
        return;
      }

      if($windows_updater && empty($_FILES['updaterSigWindows']['name']))
      {
        $this->session->set_usermsg('1', 'The Windows signature file was missing.');
        redirect('admin/client_software_updates');
        return;
      }

      if($osx_updater && empty($_FILES['updaterSigOSX']['name']))
      {
        $this->session->set_usermsg('1', 'The OS X signature file was missing.');
        redirect('admin/client_software_updates');
        return;
      }

      if($x11_updater && empty($_FILES['updaterSigX11']['name']))
      {
        $this->session->set_usermsg('1', 'The X11 signature file was missing.');
        redirect('admin/client_software_updates');
        return;
      }

      // Get Version
      $version = $this->input->post('version');
      if(empty($version))
      {
        $this->session->set_usermsg('1', 'No version specified');
        redirect('admin/client_software_updates');
        return;
      }
      else
      {
        $v = explode(".", $version);
        $version = "";
        for($i = 0; $i < 4; $i++)
        {
          $x = 0;
          if($i < count($v))
            $x = intval($v[$i]) % pow(10, 2 + $i);

          $version .= sprintf(".%0".(2 + $i)."d", $x);
        }
        $version = substr($version, 1);
      }

      // Create entry in DB
      $this->db->set('client_software', 'virtualoffice');
      $this->db->set('version', $version);
      $this->db->set('windows_updater_change', $windows_updater);
      $this->db->set('osx_updater_change', $osx_updater);
      $this->db->set('x11_updater_change', $x11_updater);
      $this->db->set('force_reinstall', $reinstall);
      $this->db->insert('client_software_versions');

      $id = $this->db->insert_id();

      // Upload Main Files
      $this->load->model('file');
      $ret = $this->file->upload('main', $id, 'client-software-windows');
      if( !$ret['success'] )
      {
        $error = true;
        $this->session->set_usermsg('1', 'Upload Error - Main Jar: '.$ret['message']);
      }

      $ret = $this->file->upload('mainSig', $id, 'client-software-windows');
      if( !$ret['success'] )
      {
        $error = true;
        $this->session->set_usermsg('1', 'Upload Error - Main Jar Signature: '.$ret['message']);
      }

      if($windows_updater)
      {
        $ret = $this->file->upload('updaterWindows', $id, 'client-updater-windows');
        if( !$ret['success'] )
        {
          $error = true;
          $this->session->set_usermsg('1', 'Upload Error - Windows Updater: '.$ret['message']);
        }

        $ret = $this->file->upload('updaterSigWindows', $id, 'client-updater-windows');
        if( !$ret['success'] )
        {
          $error = true;
          $this->session->set_usermsg('1', 'Upload Error - Windows Updater Signature: '.$ret['message']);
        }
      }

      if($osx_updater)
      {
        $ret = $this->file->upload('updaterOSX', $id, 'client-updater-osx');
        if( !$ret['success'] )
        {
          $error = true;
          $this->session->set_usermsg('1', 'Upload Error - OS X Updater: '.$ret['message']);
        }

        $ret = $this->file->upload('updaterSigOSX', $id, 'client-updater-osx');
        if( !$ret['success'] )
        {
          $error = true;
          $this->session->set_usermsg('1', 'Upload Error - OS X Updater Signature: '.$ret['message']);
        }
      }

      if($x11_updater)
      {
        $ret = $this->file->upload('updaterX11', $id, 'client-updater-x11');
        if( !$ret['success'] )
        {
          $error = true;
          $this->session->set_usermsg('1', 'Upload Error - X11 Updater: '.$ret['message']);
        }

        $ret = $this->file->upload('updaterSigX11', $id, 'client-updater-x11');
        if( !$ret['success'] )
        {
          $error = true;
          $this->session->set_usermsg('1', 'Upload Error - X11 Updater Signature: '.$ret['message']);
        }
      }

      if($error)
        $this->db->delete('client_software_versions', array('id' => $id));
      else
        $this->session->set_usermsg('1', 'Version '.$version.' uploaded successfully.');

      redirect('admin/client_software_updates');
      return;
    }

    // Get Latest Version From DB
    $this->db->order_by('version', 'DESC')->limit(1);
    $query = $this->db->get('client_software_versions');
    $query = $query->result();
    if(count($query) > 0)
      $data['version'] = $query[0]->version;
    else
      $data['version'] = 'No version in DB';

    // Load the form helper for the view
    $this->load->helper('form');

    // Information about this view
    $data['view_page'] = 'admin/client_software_updates';
    $data['page'] = 'client_software_updates';
    $data['assets'] = get_assets('admin/client_software_updates');
    $data['page_title'] = 'Client Software Update Uploader';
    $data['page_description'] = 'Upload updates for client software';

    // Default admin panel view information
    $data['view'] = 'admin/wrapper';
    $this->load->view('includes/main', $data);
  }

/**
 * View Errors returned by the client software
 */

  public function client_software_errors($ordering = "", $asc = "", $page = "")
  {
    $this->checkAccess();

    // Number of error per page
    $limit = 1000;

    // Pagination
    $page_number = 0;
    if(is_numeric($ordering))
      $page_number = $ordering;
    else if(is_numeric($asc))
      $page_number = $asc;
    else if(is_numeric($page))
      $page_number = $page;

    $query = $this->db->query('SELECT COUNT(*) AS c FROM client_software_errors');
    $data['total_pages'] = $query->row()->c/$limit;
    self::preparePagination($data);

    // Get Errors From DB
    if(!empty($ordering) && $asc == 'true')
      $this->db->order_by($ordering, 'ASC');
    else if(!empty($ordering))
      $this->db->order_by($ordering, 'DESC');

    $data['ordering'] = $ordering;
    $data['asc'] = $asc;

    if($ordering != 'version')
      $this->db->order_by('version', 'DESC');
    if($ordering != 'severity')
      $this->db->order_by('severity', 'DESC');
    if($ordering != 'time')
      $this->db->order_by('time', 'DESC');

    $this->db->limit($limit, ($data['page_number']-1)*$limit);
    $data['query'] = $this->db->get('client_software_errors');

    // Information about this view
    $data['view_page'] = 'admin/client_software_errors';
    $data['page'] = 'client_software_errors';
    $data['assets'] = get_assets('admin/client_software_errors');
    $data['page_title'] = 'Client Software Error Log';
    $data['page_description'] = 'View errors received from clients';

    // Default admin panel view information
    $data['view'] = 'admin/wrapper';
    $this->load->view('includes/main', $data);
  }

  /**
   * set ban state for user
   *
   * @param integer
   */
  public function ban($user_id, $state)
  {
    $this->checkAccess();

    $user = $this->load->model_temp('htw_user', true);
    $user->read($user_id);

    $user->setBanStatus( $state );
    redirect('REFERER');
  }

  /**
   * set ninja ban state for user
   *
   * @param integer
   */
  public function ninjaBan($user_id, $state)
  {
    $this->checkAccess();

    $user = $this->load->model_temp('htw_user', true);
    $user->read($user_id);

    $user->ninja_ban = (int)$state;
    $user->save();

    redirect('REFERER');
  }

  /**
   * Reset the users password
   *
   * @param integer User Id
   * @param string New password
   */
  public function reset_password($user_id, $new_password = '1234')
  {
    $this->checkAccess();

    $user = $this->load->model_temp('htw_user', true);
    $user->read($user_id);

    $user->changePassword($new_password);
    // Not sure what this does? Would be nice if it made them change this password next time they login, but it doesn't seem to do anything atm.
    $user->reset_password = 1;
    $user->save();

    redirect('REFERER');
  }

  /**
  * Display stats on social clicks
  */
  public function social()
  {
    $this->checkAccess();

    $this->load->model('socialclick', 'social');

    // If we are displaying the breakdown for a single clicker
    if( $clicker_id = $this->input->get('clicker_id') )
    {
      $data['clicker_'.$clicker_id] = socialclick::clicks(array('clicker_id'=>$clicker_id));
    }
    // If we are displaying the breakdown for a single type of content
    if( $page = $this->input->get('page') )
    {
      $data['page_'.$page] = socialclick::clicks( array('page'=>$page) );
      $data['content_clickers'] = socialclick::totals('clickers', array('page'=>$page));
    }
    // If we are displaying the breakdown for a single content owner
    if($this->input->get('receiver_id'))
    {
      $receiver_id = $this->input->get('receiver_id');
      $data['receiver_'.$receiver_id] = socialclick::clicks(array('receiver_id'=>$receiver_id));
    }
    $data['content_clicks'] = socialclick::clicks( array('by_page'=>true) );
    $data['clicker_clicks'] = socialclick::clicks( array('clicker'=>true) );
    $data['receiver_clicks'] = socialclick::clicks( array('receiver'=>true) );
    $data['total_clickers'] = socialclick::totals('clickers');
    $data['total_clicks'] = socialclick::totals('clicks');
    // Information about this view
    $data['view_page'] = 'admin/social-clicks';
    $data['page'] = 'social_clicks';
    $data['assets'] = get_assets('admin/social');
    $data['page_title'] = 'Social Click Stats';
    $data['page_description'] = '';

    // Default admin panel view information
    $data['view'] = 'admin/wrapper';
    $this->load->view('includes/main', $data);

  }

  public function sendToZoho($type, $id)
  {
    $this->checkAccess();

    $this->load->model('job');
    $this->load->model('project');
    switch ($type)
    {
      case 'contest':
        $this->project->read($id);
        if(empty($this->project->systemProject()->project_zoho_id))
          $this->project->createZohoPotential();
        else
          $this->project->updateZohoPotential();

        redirect('admin/designContests');
        return;

        break;
      case 'freelance':
        $this->job->read($id);
        if(empty($this->job->systemProject()->project_zoho_id))
          $this->job->createZohoPotential();
        else
          $this->job->updateZohoPotential();

        redirect('admin/jobs');
        return;

        break;
    }
  }

  /**
   * BP data visualization
   */
  public function bpdata()
  {
    $this->checkAccess();

    $this->load->helper('form');
    $this->load->helper('report');

    // available data
    // - label, optional description, table, field, bucket size => (<array> number of buckets)
    $this->load->helper('bp_browse_data');
    $data['bpdata'] = bp_browse_data();

    // selected dataset
    $data['selected_dataset'] = $this->input->post('dataset');
    $data['selected_bucketsize'] = $this->input->post('bucketsize');
    $data['selected_numbuckets'] = $this->input->post('numbuckets');
    $data['selected_mode'] = $this->input->post('mode');

    // Information about this view
    $data['view_page'] = 'admin/bp-data';
    $data['page'] = 'bp_data';
    $data['assets'] = get_assets('admin/bpdata');
    $data['page_title'] = 'BP Data';
    $data['page_description'] = '';

    // Default admin panel view information
    $data['view'] = 'admin/wrapper';
    $this->load->view('includes/main', $data);
  }

  /**
   * interval data visualization
   */
  public function intervaldata()
  {
    $this->checkAccess();

    $this->load->helper('form');
    $this->load->helper('report');

    // available data
    // - label, optional description, table, field, bucket size => (<array> number of buckets)
    $this->load->helper('bp_browse_data');
    $data['intervaldata'] = interval_browse_data();

    // selected dataset
    $data['selected_dataset'] = $this->input->post('dataset');
    $data['selected_bucketsize'] = $this->input->post('bucketsize');
    $data['selected_numbuckets'] = $this->input->post('numbuckets');

    // Information about this view
    $data['view_page'] = 'admin/interval-data';
    $data['page'] = 'interval_data';
    $data['assets'] = get_assets('admin/intervaldata');
    $data['page_title'] = 'Interval Data';
    $data['page_description'] = '';

    // Default admin panel view information
    $data['view'] = 'admin/wrapper';
    $this->load->view('includes/main', $data);
  }

  function imagezip($pid)
  {
    $this->checkAccess();

    $this->load->library('zip');
    $entry = $this->load->model_temp('entry');

    if(is_numeric($pid))
    {
      $entries = json_decode($this->input->post('entries-'.$pid));

      foreach ($entries as $index => $item)
      {
        $entry->load($item);
        $string = file_get_contents($entry->file()->link());
        $this->zip->add_data(($index+1).'.png', $string);
      }

      $this->zip->download('project-'.$pid.'.zip');
    }

    else
    {
      $sets = json_decode($this->input->post('all'));

      foreach($sets as $set)
      {
        $entries = json_decode($set);
        $dir = 'project-'.($entries[0]->project_id);

        foreach ($entries as $index => $item)
        {
          $entry->load($item);
          $string = file_get_contents($entry->file()->link());
          $this->zip->add_data($dir.'/'.($index+1).'.png', $string);
        }
      }

      $date = date("MdY-H-i-s");
      $this->zip->download('selection-'.$date.'.zip');
    }
  }

  function downloadAllImages($pid)
  {
    $this->checkAccess();

    $this->load->library('zip');
    $project = $this->load->model_temp('project');
    $entry = $this->load->model_temp('entry');
    $project->read($pid);
    $result = $project->entries(null, null, array('dt_entries.deleted' => 0, 'dt_entries.withdrawn' => 0));

    foreach ($result as $index => $item)
    {
      $entry->load($item);
      $string = file_get_contents($entry->file()->link());
      $this->zip->add_data(($index+1).'.png', $string);
    }

    $this->zip->download('all-project-'.$pid.'.zip');
  }

  /**
   * bump config version by one minor increment
   */
  function bumpVersion()
  {
    $this->checkAccess();

    // Information about this view
    $data['view_page'] = 'admin/bumpVersion';
    $data['page'] = 'bumpVersion';
    $data['assets'] = get_assets('admin/bumpVersion');
    $data['page_title'] = 'Bump Version';
    $data['page_description'] = '';

    // Default admin panel view information
    $data['view'] = 'admin/wrapper';
    $this->load->view('includes/main', $data);
  }

  function processBumpVersion()
  {
    $this->checkAccess();
    system('dev_scripts/update_config_version.pl');
    redirect('REFERER');
  }

  /**
   * security reports
   *
   * @param integer
   */
  function securityReports($user_id)
  {
    $this->checkAccess();

    $this->load->model('htw_user', 'user', true);
    $this->load->model('security_checks', 'security_checks', true);

    $this->user->read($user_id);
    if (!$this->user->exists())
    {
      // shouldn't happen
      return;
    }

    $data['user'] = $this->user;

    $data['percentile'][0]['10th percentile'] = number_format($this->security_checks->confidence_at_percentile(0.10), 3);
    $data['percentile'][0]['16th percentile'] = number_format($this->security_checks->confidence_at_percentile(0.16), 3);
    $data['percentile'][0]['25th percentile'] = number_format($this->security_checks->confidence_at_percentile(0.25), 3);
    $data['percentile'][0]['50th percentile'] = number_format($this->security_checks->confidence_at_percentile(0.50), 3);

    $p10 = $data['percentile'][0]['10th percentile'];
    $p16 = $data['percentile'][0]['16th percentile'];

    $data['percentile'][0]['10th percentile'] = '<span class="security-fail">' . $data['percentile'][0]['10th percentile'] . '</span>';
    $data['percentile'][0]['16th percentile'] = '<span class="security-warn">' . $data['percentile'][0]['16th percentile'] . '</span>';
    $data['percentile'][0]['25th percentile'] = '<span class="security-pass">' . $data['percentile'][0]['25th percentile'] . '</span>';

    $reports = $this->security_checks->getUserReports($user_id);
    foreach ($reports as $report)
    {
      $report->confidence = number_format($report->confidence, 3);

      $url = site_url('designtourney/entries/securityReport/' . $report->design_entry_id);

      $rdata = array();

      if ($report->confidence < $p10)
      {
        $class = 'fail';
      }
      elseif ($report->confidence < $p16)
      {
        $class = 'warn';
      }
      else
      {
        $class = 'pass';
      }

      $rdata['score'] = "<span class=\"security-{$class}\">{$report->confidence}</span>";
      $rdata['role'] = ($report->role == 'e') ? 'employer' : 'freelancer';
      $rdata['checked at'] = $report->checktime;
      $rdata['name'] = "<a href=\"{$url}\" target=\"_blank\">{$report->project_name}</a>";
      $rdata['pass'] = $report->pass_count;
      $rdata['run'] = $report->run_count;

      $data['reports'][] = $rdata;
    }

    $data['page_title'] = 'Security Reports: '. $this->user->displayName();
    $data['page_description'] = '';
    $data['assets'] = get_assets('admin/securityReports');
    $data['page'] = 'listUsers';
    $data['view'] = 'admin/wrapper';
    $data['view_page'] = 'admin/securityReports';

    // Get Copyright Complaint stats
    $winners = $this->user->winningEntries();
    $this->load->model('entry');
    $data['flagged_entries'] = array();
    foreach( $winners as $winner )
    {
      $this->entry->load($winner);
      if( $this->entry->isFlagged() )
      {
        foreach( $this->entry->complaints() as $complaint )
        {
          $data['flagged_entries']['contest'] = $this->entry->project()->name;
          $data['flagged_entries']['complaint_page'] = '<a href="'.site_url('designtourney/projects/showComplaint/'.$complaint->id).'">Complaint Page</a>';
        }
      }
    }
    $this->load->view('includes/main', $data);
  }

  /**
   * allow withdrawals for user
   *
   * @param integer
   */
  function allowWithdrawals($user_id)
  {
    $this->checkAccess();

    $this->db->set('withdrawal_date', dbtime(time() - 1))->where('id', $user_id)->update('users');

    redirect('REFERER');
  }

  /**
  * mark an existing complaint as
  * resolved.
  */
  public function resolveComplaint($id)
  {
    $this->checkAccess();
    $this->load->model('complaint');
    $this->complaint->read( $id );

    if( !$this->complaint->exists() )
    {
      redirect('admin/withdrawals');
      return;
    }
    $this->complaint->resolved = dbtime();
    $this->complaint->save();
    redirect('admin/securityReports/'.$this->complaint->copiedEntry()->designer()->id);
  }

}
