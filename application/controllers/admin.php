<?
/**
 * the admin controller
 *
 * Manages administrative functionality and reports 
 *
 * @package application
 * @subpackage controllers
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
      $this->session->set_userdata('auth_user_id',$this->session->userdata('admin_id'));
      $this->session->unset_userdata('admin_id');
    }
    $this->load->helper('date');
  }
  
  /**
   * index
   *
   * a default method that is getting called when no action is specified
   */
  function index()
  {
    redirect('admin/unpaidProjects'); 
  }
  
  /**
   * users
   *
   * generates a users stats/activity summary report
   *
   * @param {date} $start_date
   * @param {date} $end_date
   */
  function users($start_date = NULL, $end_date = NULL)
  {
    if( $this->auth_user->isAdministrator() )
    {
      $months = array(1=>'January', 2=>'February', 3=>'March', 4=>'April', 5=>'May', 6=>'June', 7=>'July', 8=>'August', 9=>'September', 10=>'October', 11=>'November', 12=>'December');
      $this->load->helper('form');

      if( is_null($start_date) )
      {
        $last_month = date('m',strtotime('last month'));
        $last_year = date('Y',strtotime('last month'));
        $start_date = mktime(0,0,0,$last_month,1,$last_year);
      }
      else
        $start_date = strtotime($start_date);
      
      $start_date = date('Y-m-d H:i:s', strtotime('midnight', $start_date));

      if( is_null($end_date) )
        $end_date = strtotime('23:59:59');
      else
        $end_date = strtotime($end_date);
      
      $end_date = date('Y-m-d H:i:s',strtotime('23:59:59',$end_date));

      $last_month = date('Y-m-d H:i:s',strtotime('-1 month midnight'));
      $last_week = date('Y-m-d H:i:s',strtotime('-1 week midnight'));
      $last_day = date('Y-m-d H:i:s',strtotime('-1 day midnight'));
      
      for( $i = date('Y')- 5; $i <= date('Y'); $i++ )
      $years[$i] = $i;
      
      $year_count = date('Y', strtotime($end_date)) - date('Y', strtotime($start_date));
      $month_count = $year_count*12 + date('m', strtotime($end_date)) - date('m', strtotime($start_date));
      $week_count = $year_count*52 + date('W', strtotime($end_date)) - date('W', strtotime($start_date));
      $day_count = diff($end_date, $start_date)->days +1;
      
      $total_new_users = 0;
      $total_active_new_users = 0;
      $total_users = 0;
      $total_active_users = 0;
            
      $total_new_users = $this->db->query("SELECT COUNT(*) AS total FROM users 
                            WHERE user_type_id = 2
                         AND users.registration_date >= '$start_date'
                         AND users.registration_date <= '$end_date'")->result();
            
      $total_active_new_users = $this->db->query("SELECT COUNT(*) AS total FROM users
                                                     WHERE user_type_id = 2
                                                  AND users.registration_date >= '$start_date'
                                                  AND users.registration_date <= '$end_date'
                                                  AND users.last_active >='".date('Y-m-d',subtract_date(30,'days',strtotime($end_date)))."'")->result();

      $total_users = $this->db->query("SELECT COUNT(*) AS total FROM users
                                        WHERE user_type_id = 2
                                     AND registration_date <= '$end_date'")->result();

      $total_active_users = $this->db->query("SELECT COUNT(*) AS total FROM users 
                                                  WHERE user_type_id = 2
                                               AND users.registration_date <= '$end_date'
                                               AND users.last_active >='".date('Y-m-d',subtract_date(30,'days',strtotime($end_date)))."'")->result();

      $categories = array();
      $total_categories = array();
      $total_active_categories = array();
      $total_new_categories = array();
      $total_new_active_categories = array();
      
      $category_names = $this->db->query("SELECT COUNT(*) AS total, subcategories.name FROM users_subcategories INNER JOIN subcategories 
                                ON users_subcategories.subcategory_id = subcategories.id
                                GROUP BY subcategories.name
                                ORDER BY total  DESC")->result();
      foreach ($category_names as $category){
        $categories[] = $category->name;
      }
      
      $subcategories = $this->db->query("SELECT COUNT(*) AS total, subcategories.name FROM users_subcategories INNER JOIN subcategories INNER JOIN users
                                      ON users_subcategories.subcategory_id = subcategories.id AND users.id = users_subcategories.user_id
                                      WHERE users.registration_date >= '2000-01-01' AND users.registration_date <= '$end_date'
                                      GROUP BY subcategories.name
                                      ORDER BY total  DESC")->result();
      foreach ($subcategories as $subcategory){
       $total_categories[$subcategory->name] = $subcategory->total;
      }
      
      $subcategories = $this->db->query("SELECT COUNT(*) AS total, subcategories.name FROM users_subcategories INNER JOIN subcategories INNER JOIN users
                                      ON users_subcategories.subcategory_id = subcategories.id AND users.id = users_subcategories.user_id
                                      WHERE users.registration_date >= '$start_date' AND users.registration_date <= '$end_date'
                                      GROUP BY subcategories.name
                                      ORDER BY total  DESC")->result();
      foreach ($subcategories as $subcategory){
        $total_new_categories[$subcategory->name] = $subcategory->total;
      }
      
      $subcategories = $this->db->query("SELECT COUNT(*) AS total, subcategories.name FROM users_subcategories INNER JOIN subcategories INNER JOIN users
                                  ON users_subcategories.subcategory_id = subcategories.id AND users.id = users_subcategories.user_id
                                  WHERE users.registration_date >= '2000-01-01' AND users.registration_date <= '$end_date'
                                  AND users.last_active >='".date('Y-m-d',subtract_date(30,'days',strtotime($end_date)))."'
                                  GROUP BY subcategories.name
                                  ORDER BY total  DESC")->result();
      foreach ($subcategories as $subcategory){
        $total_active_categories[$subcategory->name] = $subcategory->total;
      }
            
      $subcategories = $this->db->query("SELECT COUNT(*) AS total, subcategories.name FROM users_subcategories INNER JOIN subcategories INNER JOIN users
                                  ON users_subcategories.subcategory_id = subcategories.id AND users.id = users_subcategories.user_id
                                  WHERE users.registration_date >= '$start_date' AND users.registration_date <= '$end_date'
                                  AND users.last_active >='".date('Y-m-d',subtract_date(30,'days',strtotime($end_date)))."'
                                  GROUP BY subcategories.name
                                  ORDER BY total  DESC")->result();
            foreach ($subcategories as $subcategory){
             $total_new_active_categories[$subcategory->name] = $subcategory->total;
            }
            
            if($month_count >= 4){
             for($i=0; $i<$month_count; $i++){
              $gchart_xname[] = "'".date('M',add_date($i,'month',strtotime($start_date)))."'";
              $gchart_total_new_query = $this->db->query("SELECT COUNT(*) AS total FROM users
                                      WHERE user_type_id = 2
                                AND YEAR(registration_date) = '".date('Y',strtotime(date('Y-m-d',add_date($i,'month',strtotime($start_date)))))."' 
                                AND MONTH(registration_date) = '".date('m',strtotime(date('Y-m-d',add_date($i,'month',strtotime($start_date)))))."'")->result();
              $gchart_total_new[] = $gchart_total_new_query[0]->total;
              $gchart_total_new_active_query = $this->db->query("SELECT COUNT(*) AS total FROM users
                                          WHERE user_type_id = 2
                                    AND YEAR(registration_date) = '".date('Y',strtotime(date('Y-m-d',add_date($i,'month',strtotime($start_date)))))."' 
                                    AND MONTH(registration_date) = '".date('m',strtotime(date('Y-m-d',add_date($i,'month',strtotime($start_date)))))."'
                                    AND users.last_active >='".date('Y-m-d',subtract_date(30,'days',strtotime(date('Y-m-d',add_date($i,'month',strtotime($start_date))))))."'")->result();
              $gchart_total_new_active[] = $gchart_total_new_active_query[0]->total;
              $gchart_total_query = $this->db->query("SELECT COUNT(*) AS total FROM users 
                                      WHERE user_type_id = 2
                              AND DATEDIFF(`registration_date`, '" .date('Y-m-d',add_date($i,'month',strtotime($start_date))) ."') < 0")->result();
              $gchart_total[] = $gchart_total_query[0]->total;
              $gchart_total_active_query = $this->db->query("SELECT COUNT(*) AS total FROM users 
                                          WHERE user_type_id = 2
                                  AND DATEDIFF(`registration_date`, '" .date('Y-m-d',add_date($i,'month',strtotime($start_date))) ."') < 0
                                  AND users.last_active >='".date('Y-m-d',subtract_date(30,'days',strtotime(date('Y-m-d',add_date($i,'month',strtotime($start_date))))))."'")->result();
              $gchart_total_active[] = $gchart_total_active_query[0]->total;
             }
            }
            elseif($week_count >=3){
             for($i=0; $i<$week_count; $i++){
              $gchart_xname[] = "'Week of ".date('Y-m-d',add_date($i,'week',strtotime($start_date)))."'";
              $gchart_total_new_query = $this->db->query("SELECT COUNT(*) AS total FROM users 
                                                         WHERE user_type_id = 2
                                                      AND users.registration_date >= '".date('Y-m-d',add_date($i,'week',strtotime($start_date)))."'
                                                      AND users.registration_date <= '".date('Y-m-d',add_date($i+1,'week',strtotime($start_date)))."'")->result();
              $gchart_total_new[] = $gchart_total_new_query[0]->total;
              $gchart_total_new_active_query = $this->db->query("SELECT COUNT(*) AS total FROM users
                                      WHERE user_type_id = 2
                                     AND users.registration_date >= '".date('Y-m-d',add_date($i,'week',strtotime($start_date)))."'
                                   AND users.registration_date <= '".date('Y-m-d',add_date($i+1,'week',strtotime($start_date)))."'
                                   AND users.last_active >='".date('Y-m-d',subtract_date(30,'days',strtotime(date('Y-m-d',add_date($i+1,'week',strtotime($start_date))))))."'")->result();
              $gchart_total_new_active[] = $gchart_total_new_active_query[0]->total;
              $gchart_total_query = $this->db->query("SELECT COUNT(*) AS total FROM users
                                  WHERE user_type_id = 2
                               AND registration_date <= '".date('Y-m-d',add_date($i+1,'week',strtotime($start_date)))."'")->result();
              $gchart_total[] = $gchart_total_query[0]->total;
              $gchart_total_active_query = $this->db->query("SELECT COUNT(*) AS total FROM users 
                                    WHERE user_type_id = 2
                                 AND users.registration_date <= '".date('Y-m-d',add_date($i+1,'week',strtotime($start_date)))."'
                                 AND users.last_active >='".date('Y-m-d',subtract_date(30,'days',strtotime(date('Y-m-d',add_date($i+1,'week',strtotime($start_date))))))."'")->result();
              $gchart_total_active[] = $gchart_total_active_query[0]->total;
             }
            }
            elseif($day_count >=2){
             for($i=0; $i<$day_count; $i++){
              $gchart_xname[] = "'".date('Y-m-d',add_date($i,'day',strtotime($start_date)))."'";
              $gchart_total_new_query = $this->db->query("SELECT COUNT(*) AS total FROM users 
                                                         WHERE user_type_id = 2
                                                      AND users.registration_date >= '".date('Y-m-d',add_date($i,'day',strtotime($start_date)))."'
                                                      AND users.registration_date <= '".date('Y-m-d',add_date($i+1,'day',strtotime($start_date)))."'")->result();
              $gchart_total_new[] = $gchart_total_new_query[0]->total;
              $gchart_total_new_active_query = $this->db->query("SELECT COUNT(*) AS total FROM users
                                      WHERE user_type_id = 2
                                     AND users.registration_date >= '".date('Y-m-d',add_date($i,'day',strtotime($start_date)))."'
                                   AND users.registration_date <= '".date('Y-m-d',add_date($i+1,'day',strtotime($start_date)))."'
                                   AND users.last_active >='".date('Y-m-d',subtract_date(30,'days',strtotime(date('Y-m-d',add_date($i+1,'day',strtotime($start_date))))))."'")->result();
              $gchart_total_new_active[] = $gchart_total_new_active_query[0]->total;
              $gchart_total_query = $this->db->query("SELECT COUNT(*) AS total FROM users
                                  WHERE user_type_id = 2
                               AND registration_date <= '".date('Y-m-d',add_date($i+1,'day',strtotime($start_date)))."'")->result();
              $gchart_total[] = $gchart_total_query[0]->total;
              $gchart_total_active_query = $this->db->query("SELECT COUNT(*) AS total FROM users 
                                    WHERE user_type_id = 2
                                 AND users.registration_date <= '".date('Y-m-d',add_date($i+1,'day',strtotime($start_date)))."'
                                 AND users.last_active >='".date('Y-m-d',subtract_date(30,'days',strtotime(date('Y-m-d',add_date($i+1,'day',strtotime($start_date))))))."'")->result();
              $gchart_total_active[] = $gchart_total_active_query[0]->total;
             }
            }
      
      $this->load->model('htw_user','user',true);
      
      $data['month_count'] = $month_count;
      $data['week_count'] = $week_count;
      $data['day_count'] = $day_count;
      $data['years'] = $years;
      $data['months'] = $months;
      
      $data['users'] = $this->user->getUsersList();
      $data['assets'] = get_assets('admin/users');
      $data['view'] = 'admin/users';
      $data['page_description'] = '';
      $data['page_title'] = 'Users';
      $data['userObject'] = $this->user;
      $data['start_date'] = $start_date;
      $data['end_date'] = $end_date;
      
      $data['total_new_users'] = $total_new_users[0]->total;
      $data['total_active_new_users'] = $total_active_new_users[0]->total;
      $data['total_users'] = $total_users[0]->total;
      $data['total_active_users'] = $total_active_users[0]->total;
      $data['categories'] = $categories;
      $data['total_categories'] = $total_categories;
      $data['total_new_categories'] = $total_new_categories;
      $data['total_active_categories'] = $total_active_categories;
      $data['total_new_active_categories'] = $total_new_active_categories;
      
      $data['gchart_xname'] = $gchart_xname;
      $data['gchart_total_new'] = $gchart_total_new;
      $data['gchart_total_new_active'] = $gchart_total_new_active;
      $data['gchart_total'] = $gchart_total;
      $data['gchart_total_active'] = $gchart_total_active;
      
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login'); 
    }
  }

  function loginAs($id)
  {
    if( $this->auth_user->isAdministrator() )
    {
      $this->session->set_userdata('auth_user_id',$id);
      $this->session->set_userdata('admin_id',$this->auth_user->id);
      redirect('home'); 
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login'); 
    }
  }

  function unpaidProjects()
  {
    if( $this->auth_user->isAdministrator() )
    {
      $this->load->model('project','project',true);
      $data['projects'] = $this->project->get( array('start_date'=>NULL), array('id'=>'DESC') );
      $data['projectObject'] = $this->project;
      $data['assets'] = get_assets('admin/unpaidProjects');
      $data['view'] = 'admin/unpaidProjects';
      $data['page_description'] = '';
      $data['page_title'] = 'Unpaid Projects';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login'); 
    }
  }
  
  function withdrawals($all=false)
  {
    if( $this->auth_user->isAdministrator() )
    {
      $this->load->model('withdrawal','withdrawal',true);
      $this->load->model('htw_user','htw_user',true);
      $this->load->model('payment','payment',true);
      if( $all )
        $data['withdrawals'] = $this->withdrawal->get();
      else
        $data['withdrawals'] = $this->withdrawal->get( array('status'=>withdrawal::$_STATUS['Requested']) );
      $data['assets'] = get_assets('admin/withdrawals');
      $data['view'] = 'admin/withdrawals';
      $data['page_description'] = '';
      $data['userObject'] = $this->htw_user;
            $data['financialObject'] = $this->payment;
      $data['page_title'] = 'Withdrawals';
      $data['withdrawalObject'] = $this->withdrawal;
      $this->load->view('includes/main',$data); 
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login'); 
    }
  }

  function processWithdrawal($id)
  {
    if( $this->auth_user->isAdministrator() )
    {
      $this->load->model('withdrawal','withdrawal',true);
      $this->withdrawal->read($id);
      if( $this->withdrawal->exists() )
      {
        $this->withdrawal->status = withdrawal::$_STATUS['Processed'];
        $this->withdrawal->save();
      }
      redirect('admin/withdrawals');
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login'); 
    }
  }

  function revenue($start_date = NULL, $end_date = NULL)
  {
    if( $this->auth_user->isAdministrator() )
    {

      $this->load->helper('form');

      if( is_null($start_date) )
      {
        $last_month = date('m',strtotime('last month'));
        $last_year = date('Y',strtotime('last month'));
        $start_date = mktime(0,0,0,$last_month,1,$last_year);
      }
      else
        $start_date = strtotime($start_date);
      $start_date = date('Y-m-d H:i:s',strtotime('midnight',$start_date));

      if( is_null($end_date) )
        $end_date = strtotime('23:59:59');
      else
        $end_date = strtotime($end_date); 
      $end_date = date('Y-m-d H:i:s',strtotime('23:59:59',$end_date));
      
      $last_month = date('Y-m-d H:i:s',strtotime('-1 month midnight'));
      $last_week = date('Y-m-d H:i:s',strtotime('-1 week midnight'));
      $last_day = date('Y-m-d H:i:s',strtotime('-1 day midnight')); 
      
      $this->load->model('project','project',true);
      $this->load->model('job','job',true);
      $this->load->model('assignment','assignment',true);
      $this->load->model('subcategory','subcategory',true);
      $this->load->model('projectType','projectType',true);
      $this->load->model('withdrawal','withdrawal',true);
      $this->load->model('payment','payment',true);
      $this->load->model('expense','expense',true);
      $this->load->model('category','category',true);
      $this->load->model('revenue_chart_data', 'chartData', true);
      
      $subcategories = $this->subcategory->get();
      $data['subcategories'] = $subcategories;
      
      $data['fr']['revenue'] = 0;
      $data['fr']['transactions'] = 0;
      $data['fr']['cogs'] = 0;
      $data['fr']['income'] = 0;
      $data['fr']['tax'] = 0;
      $data['fr']['monthly_income'] = 0;
      $data['fr']['weekly_income'] = 0;
      $data['fr']['daily_income'] = 0;
      
      $payments = $this->db->query("SELECT payments.* FROM fr_assignments JOIN payments WHERE payments.source_id = fr_assignments.id AND payments.date >='$start_date' and payments.date <= '$end_date' ORDER BY payments.id ASC")->result();
      $assignments = $this->db->query("SELECT fr_assignments.* FROM fr_assignments JOIN payments WHERE payments.source_id = fr_assignments.id AND payments.date >='$start_date' and payments.date <= '$end_date' ORDER BY payments.id ASC")->result();
      
      foreach( $subcategories as $subcategory)
      {
        $this->subcategory->load($subcategory);
        $data['fr'][$subcategory->id]['name'] = $subcategory->name;
        $data['fr'][$subcategory->id]['revenue'] = 0;
        $data['fr'][$subcategory->id]['transactions'] = 0;
        $data['fr'][$subcategory->id]['cogs'] = 0;
        $data['fr'][$subcategory->id]['income'] = 0;
        $data['fr'][$subcategory->id]['tax'] = 0;
      }
      $count = 0;
      foreach( $assignments as $assignment )
      {
        $this->payment = $this->payment->load($payments[$count]);
        $this->assignment = $this->assignment->load($assignment);
        $revenue = $this->payment->amount;
        $tax = $this->assignment->tax($this->payment);
        $income = $this->assignment->fee( $this->payment ) ;
        $cogs = $revenue - $income - $tax;
        $transactions = 1;
        $count++;
        
        $data['fr'][$this->assignment->job()->subcategory_id]['revenue'] += $revenue;
        $data['fr'][$this->assignment->job()->subcategory_id]['transactions'] += $transactions;
        $data['fr'][$this->assignment->job()->subcategory_id]['cogs'] += $cogs;
        $data['fr'][$this->assignment->job()->subcategory_id]['income'] += $income;
        $data['fr'][$this->assignment->job()->subcategory_id]['tax'] += $tax;
        
        $data['fr']['transactions'] += $transactions;
        $data['fr']['revenue'] += $revenue;
        $data['fr']['cogs'] += $cogs;
        $data['fr']['income'] += $income;
        $data['fr']['tax'] += $tax;
      }
      
      //Sort the Subcategories by highest revenue -> lowest revenue
      $tempArray = array();
      $count = 0;
      foreach( $data['fr'] as $test)
      {
        if( is_array($test) )
          $tempArray[] = $test;
      }
      $tmp = array();
      foreach($tempArray as $key=>$subs)
      {
        if (isset($tmp[$subs['revenue']]))
          $tmp[$subs['revenue']][] = $key;
        else
          $tmp[$subs['revenue']]=array($key);
      }
      krsort(&$tmp);
      $sortedSubcategories = array();
      foreach($tmp as $subtmp)
      {
        foreach($subtmp as $banana)
          $sortedSubcategories[] = $tempArray[$banana];
      }      
      $data['sortedSubcategories'] = $sortedSubcategories;
      
      
      $projectTypes = $this->projectType->get( array('minimum_price IS NOT NULL'=>NULL) );
      $data['projectTypes'] = $projectTypes;

      $data['dt']['revenue'] = 0;
      $data['dt']['transactions'] = 0;
      $data['dt']['cogs'] = 0;
      $data['dt']['income'] = 0;
      $data['dt']['tax'] = 0;
      $data['ic']['revenue'] = 0;
      $data['ic']['transactions'] = 0;
      $data['ic']['cogs'] = 0;
      $data['ic']['income'] = 0;
      $data['ic']['tax'] = 0;
      
      $data['dt']['monthly_income'] = 0;
      $data['dt']['weekly_income'] = 0;
      $data['dt']['daily_income'] = 0;

      $projects = $this->project->get( array('status'=>project::$_STATUS['Complete'],'last_rated >='=>$start_date,'last_rated <='=>$end_date) );

      foreach( $projectTypes as $projectType )
      {
        $this->projectType = $this->projectType->load($projectType);
        $data['dt'][$projectType->id]['name'] = $this->projectType->name;
        $data['dt'][$projectType->id]['transactions'] = 0;
        $data['dt'][$projectType->id]['revenue'] = 0;
        $data['dt'][$projectType->id]['cogs'] = 0;
        $data['dt'][$projectType->id]['income'] = 0;
        $data['dt'][$projectType->id]['tax'] = 0;
        $data['dt'][$projectType->id]['type'] = $this->projectType->category()->type;
      }
      
      foreach( $projects as $project)
      {
        $this->project = $this->project->load($project);
        $this->project->initializeProject($this->project->id, $this->project->budget_type_id);
        $revenue = $this->project->amount();
        $cogs = $this->project->combinedPrizeAmounts() - $this->project->tourneyCharge();
        $income = $this->project->fees() + $this->project->tourneyCharge();
        $tax = $this->project->tax();
        $transactions = $this->project->numberOfPrizes();

        $data['dt'][$project->project_type_id]['transactions'] += $transactions;
        $data['dt'][$project->project_type_id]['revenue'] += $revenue;
        $data['dt'][$project->project_type_id]['cogs'] += $cogs;
        $data['dt'][$project->project_type_id]['income'] += $income;
        $data['dt'][$project->project_type_id]['tax'] += $tax;
        
        if ($this->project->projectType()->category()->type == category::$_TYPES['dt_project'])
        {
          $data['dt']['transactions'] += $transactions;
          $data['dt']['revenue'] += $revenue;
          $data['dt']['cogs'] += $cogs;
          $data['dt']['income'] += $income;
          $data['dt']['tax'] += $tax;
        }
        else
        {
          $data['ic']['transactions'] += $transactions;
          $data['ic']['revenue'] += $revenue;
          $data['ic']['cogs'] += $cogs;
          $data['ic']['income'] += $income;
          $data['ic']['tax'] += $tax;
         }

        if( $project->last_rated >= $last_day )
          $data['dt']['daily_income'] += $income;
        if( $project->last_rated >= $last_week )
          $data['dt']['weekly_income'] += $income;
        if( $project->last_rated >= $last_month )
          $data['dt']['monthly_income'] += $income;
      }
      
      //Sort the Project Types by highest revenue -> lowest revenue
      $tempArray = array();
      $count = 0;
      foreach( $data['dt'] as $test)
      {
        if( is_array($test) )
          $tempArray[] = $test;
      }
      $tmp = array();
      foreach($tempArray as $key=>$subs)
      {
        if (isset($tmp[$subs['revenue']]))
          $tmp[$subs['revenue']][] = $key;
        else
          $tmp[$subs['revenue']]=array($key);
      }
      krsort(&$tmp);
      $sortedProjectTypes = array();
      foreach($tmp as $subtmp)
      {
        foreach($subtmp as $banana)
          $sortedProjectTypes[] = $tempArray[$banana];
      }      
      $data['sortedProjectTypes'] = $sortedProjectTypes;
      
      if( $start_date >= $last_month or $end_date <= date('Y-m-d H:i') )
      {
        $data['dt']['daily_income'] = 0;
        $data['dt']['weekly_income'] = 0;
        $data['dt']['monthly_income'] = 0;

        $projects = $this->project->get( array('status'=>project::$_STATUS['Complete'],'last_rated >='=>$last_month,'last_rated <='=>date('Y-m-d H:i:s')) );
        
        foreach( $projects as $project )
        {
          $this->project = $this->project->load($project);
          $income = $this->project->fees() + $this->project->tourneyCharge();

          if( $project->last_rated >= $last_day )
            $data['dt']['daily_income'] += $income;
          if( $project->last_rated >= $last_week )
            $data['dt']['weekly_income'] += $income;
          if( $project->last_rated >= $last_month )
            $data['dt']['monthly_income'] += $income;
        }
        
        foreach( $assignments as $assignment )
        {
          $this->payment = $this->payment->load($payments[key($assignments)]);
          $this->assignment = $this->assignment->load($assignment);
          $income = $this->assignment->fee( $this->payment );
          
          if( $this->payment->date >= $last_day )
            $data['fr']['daily_income'] += $income;
          if( $this->payment->date >= $last_week )
            $data['fr']['weekly_income'] += $income;
          if( $this->payment->date >= $last_month )
            $data['fr']['monthly_income'] += $income;
        }
      }

      $categories =  $this->category->get( array('type'=>category::$_TYPES['expense']) );
      foreach( $categories as $category )
        $expenses[$category->id] = 0;
      $expenses['total'] = 0;
      
      $start = strtotime($start_date);
      $end = strtotime($end_date);

      $month = date('m',add_date(1,'month',$start));
      $year = date('Y',add_date(1,'month',$start));
      $start = mktime(0,0,0,$month,1,$year); 
      $start = strtotime('-1 second',$start);
      
      $month = date('m',add_date(1,'month',$end));
      $year = date('Y',add_date(1,'month',$end));
      $end = mktime(0,0,0,$month,1,$year); 
      $end = strtotime('-1 second',$end);

      $data_unavailable = false;

      while($start <= $end)
      {
        $expense_date = date('Y-m-d H:i:s',last_second_of_month( $start ));
        $all_expenses = $this->expense->db->where( array('date'=>$expense_date) )->get('expenses');
        if( $all_expenses->num_rows() == 0 )
        {
          $data_unavailable = true;
          break; 
        }
        foreach( $all_expenses->result() as $expense )
        {
          $expense_int = strtotime($expense_date);
          $start_int = strtotime($start_date);
          $end_int = strtotime($end_date);

          if( date('m',$expense_int) == date('m',$start_int) and date('Y',$expense_int) == date('Y',$start_int) )
            $amount = $expense->amount * ( date('d',$expense_int) - date('d',$start_int) + 1 ) / date('d',$expense_int);
          elseif( date('m',$expense_int) == date('m',$end_int) and date('Y',$expense_int) == date('Y',$end_int) )
            $amount = $expense->amount * date('d',$end_int) / date('d',$expense_int); 
          else
            $amount = $expense->amount;
          $expenses[$expense->category_id] += $amount;
          $expenses['total'] += $amount;
        }
        $start = add_date(1,'month',$start); 
      } 

      $monthly_burn = $this->expense->db->select('SUM(amount) as amount')->where( array('date IN ( SELECT MAX(date) FROM expenses)'=>NULL) )->get('expenses')->row()->amount;

      $withdrawals = $this->db->where( array('date >='=>$last_month,'date <'=>date('Y-m-d H:i:s')) )->get('withdrawals')->result();

      $data['withdrawal_fees']['daily'] = 0;
      $data['withdrawal_fees']['weekly'] = 0;
      $data['withdrawal_fees']['monthly'] = 0;

      foreach( $withdrawals as $withdrawal )
      {
        $this->withdrawal->load( $withdrawal );
        if( $this->withdrawal->date >= $last_day )
          $data['withdrawal_fees']['daily'] += $this->withdrawal->fee( $this->withdrawal->method()->type );
        if( $this->withdrawal->date >= $last_week )
          $data['withdrawal_fees']['weekly'] += $this->withdrawal->fee( $this->withdrawal->method()->type );
        if( $this->withdrawal->date >= $last_month )
          $data['withdrawal_fees']['monthly'] += $this->withdrawal->fee( $this->withdrawal->method()->type );

      }
      $numDesignContests = 0;
      $numIdeaContests = 0;
      $numFreelancers = 0;
      
      $month_count = $this->chartData->detNum($start_date, $end_date, 'month');
      $week_count = $this->chartData->detNum($start_date, $end_date, 'week');
      $day_count = $this->chartData->detNum($start_date, $end_date, 'day');
      
      if($month_count >= 4){
        $this->chartData->detStats($start_date, $end_date, 'month');
      }
      elseif($week_count >=3){
       $this->chartData->detStats($start_date, $end_date, 'week');
      }
      elseif($day_count >=2){
       $this->chartData->detStats($start_date, $end_date, 'day');
      }
      

      for( $i = date('Y')- 5; $i <= date('Y'); $i++ )
        $years[$i] = $i;
      $months = array(1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'); 
      
      $data['years'] = $years;
      $data['months'] = $months;
      $data['form_categories'] = prepare_for_dropdown($categories,'name','id');
      $data['expenses'] = $expenses;
      $data['monthly_burn'] = $monthly_burn;
      
      $data['categories'] = $categories;
      $data['projectObject'] = $this->project;
      $data['projectTypeObject'] = $this->projectType;
      
      $data['jobObject'] = $this->job;
      $data['subcategoryObject'] = $this->subcategory;
      
      $data['withdrawal_fees']['total'] = $this->withdrawal->fees($start_date,$end_date);
      
      $data['start_date'] = $start_date;
      $data['end_date'] = $end_date;
      $data['month_count'] = $month_count;
      $data['week_count'] = $week_count;
      $data['day_count'] = $day_count;
      
      $data['data_unavailable'] = $data_unavailable;
      $data['chartDataObject'] = $this->chartData;
      
      $data['numDesignContests'] = $this->chartData->detNumContest($start_date, $end_date, category::$_TYPES['dt_project']);
      $data['numIdeaContests'] = $this->chartData->detNumContest($start_date, $end_date, category::$_TYPES['idea_contest']);
      $data['numFreelanceAssignments'] = $this->chartData->detNumFreelanceAssignments($start_date, $end_date);
      
      $data['assets'] = get_assets('admin/revenue');
      $data['page_description'] = '';
      $data['page_title'] = 'Revenue Report';
      $data['view'] = 'admin/revenue';

      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login'); 
    }
  }

  function saveExpenses($category_id,$amount,$date)
  {
    $this->load->model('expense','expense',true);
    $date = last_second_of_month(strtotime($date));
    $date = date('Y-m-d H:i:s',$date);
    $this->expense->category_id = $category_id;
    $this->expense->amount = $amount;
    $this->expense->date = $date;
    $this->expense->save();
    
    $result = array('result'=>true);
    $data['data'] = json_encode($result);
    $this->load->view('ajax-response',$data);
  } 

  function addCategory($name,$type)
  {
    $this->load->model('category','category',true);

    $this->category->type = category::$_TYPES[$type];
    if( $this->category->db->where( array('name'=>$name,'type'=>category::$_TYPES[$type]) )->get('categories')->num_rows() == 0 )
    {
      $this->category->name = ucfirst($name); 
      $this->category->save();
      
      $result = array('result'=>true,'id'=>$this->category->id,'name'=>$this->category->name);
    }
    else
      $result = array('result'=>false);
    $data['data'] = json_encode($result);
    $this->load->view('ajax-response',$data);
  }
  
  function refunds() {
    if( $this->auth_user->isAdministrator() )
    {
      $this->load->model('project','project',true);
      $data['projects'] = $this->project->get( array('start_date !=' => 'NULL', 'ADDDATE(dt_projects.start_date,dt_projects.length) <' => date('Y-m-d H:i:s'), 'status' => project::$_STATUS['Open']), array('id'=>'DESC') );
      $data['projects_in_refund'] = $this->project->get( array('status' => project::$_STATUS['Refund']), array('id'=>'DESC') );
      
      $data['projectObject'] = $this->project;
      $data['assets'] = get_assets('admin/refunds');
      $data['view'] = 'admin/refunds';
      $data['page_description'] = '';
      $data['page_title'] = 'Refunds';
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login'); 
    }
  }

  function financial_summary($start_date = NULL, $end_date = NULL)
  {
    if( $this->auth_user->isAdministrator() )
    {
      $this->load->helper('form');
      
      if( is_null($start_date) )
      {
        $start_date = mktime(0,0,0,date('m',strtotime('2009-01')),01,date('Y',strtotime('2009-01')));
      }
      else
      $start_date = strtotime($start_date);
      $start_date = date('Y-m-d H:i:s',strtotime('midnight',$start_date));

      if( is_null($end_date) )
      $end_date = strtotime('23:59:59');
      else
      $end_date = strtotime($end_date);
      $end_date = date('Y-m-d H:i:s',strtotime('23:59:59',$end_date));

      $last_month = date('Y-m-d H:i:s',strtotime('-1 month midnight'));
      $last_week = date('Y-m-d H:i:s',strtotime('-1 week midnight'));
      $last_day = date('Y-m-d H:i:s',strtotime('-1 day midnight'));
      
      for( $i = date('Y')- 5; $i <= date('Y'); $i++ )
      $years[$i] = $i;
      $months = array(1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December');

      
      $data['financial_summary'] = $this->db->query("SELECT b.*, 
  (b.total_refunds + b.total_assignments + b.total_contest_income + b.total_payments) AS credits,
  (b.total_negative_assignments + b.total_contest_fees + b.total_negative_refunds + b.total_completed_withdrawls) AS debits,
  (b.total_refunds + b.total_assignments + b.total_contest_income + b.total_payments) - 
  (b.total_negative_assignments + b.total_contest_fees + b.total_negative_refunds + b.total_completed_withdrawls) AS balance,
  IF ((b.total_refunds + b.total_assignments + b.total_contest_income + b.total_payments + b.potential_refunds + b.total_outstanding_withdrawals) - 
  (b.total_negative_assignments + b.total_contest_fees + b.total_negative_refunds + b.total_completed_withdrawls) > 0, (b.total_refunds + b.total_assignments + b.total_contest_income + b.total_payments + b.potential_refunds + b.total_outstanding_withdrawals) - 
  (b.total_negative_assignments + b.total_contest_fees + b.total_negative_refunds + b.total_completed_withdrawls), 0) AS liability
  FROM
  (
    SELECT
      user_id, user_name,
      COALESCE(a.total_refunds, 0) AS total_refunds,
      COALESCE(a.total_assignments, 0) AS total_assignments,
      COALESCE(a.total_contest_income, 0) AS total_contest_income,
      COALESCE(a.total_payments, 0) AS total_payments,
      
      COALESCE(a.total_negative_assignments, 0) AS total_negative_assignments,
      COALESCE(a.total_contest_fees, 0) AS total_contest_fees,
      COALESCE(a.total_negative_refunds, 0) AS total_negative_refunds,
      COALESCE(a.total_completed_withdrawls, 0) AS total_completed_withdrawls,
      COALESCE(a.total_outstanding_withdrawals, 0) AS total_outstanding_withdrawals,
      COALESCE(a.potential_refunds, 0) AS potential_refunds
    FROM
    (
      SELECT id AS user_id, user_name,
      (
        SELECT SUM(payments.amount) AS amount
        FROM payments 
        JOIN fr_assignments ON fr_assignments.id = payments.source_id 
        JOIN fr_jobs ON fr_jobs.id = fr_assignments.job_id 
        WHERE 
        payments.date BETWEEN '".$start_date."' AND '".$end_date."' 
        AND payments.type = 2
        AND  fr_jobs.owner_id = users.id
        GROUP BY fr_jobs.owner_id
      ) AS total_refunds,
      (
        SELECT SUM(payments.amount) AS amount
        FROM payments 
        JOIN fr_assignments ON fr_assignments.id = payments.source_id 
        WHERE 
        payments.date BETWEEN '".$start_date."' AND '".$end_date."'
        AND ( payments.type = 1 )
        AND fr_assignments.provider_id = users.id 
        GROUP BY fr_assignments.provider_id
      ) AS total_assignments,
      (
        SELECT SUM(payments.amount) AS amount
        FROM payments 
        JOIN dt_projects_winners ON dt_projects_winners.id = payments.source_id 
        JOIN dt_entries ON dt_entries.id = dt_projects_winners.entry_id 
        WHERE
        payments.date BETWEEN '".$start_date."' AND '".$end_date."'
        AND ( payments.type = 5 OR payments.type = 8 )
        AND dt_entries.designer_id = users.id 
      ) AS total_contest_income,
      (
        SELECT SUM(payments.amount) AS amount
        FROM payments 
        JOIN payment_methods ON payment_methods.id = payments.source_id 
        WHERE
        payments.date BETWEEN '".$start_date."' AND '".$end_date."'
        AND ( payments.type = 3 )
        AND payment_methods.user_id = users.id
      ) AS total_payments,
      (
        SELECT SUM(payments.amount) AS amount
        FROM payments 
        JOIN fr_assignments ON fr_assignments.id = payments.source_id 
        JOIN fr_jobs ON fr_jobs.id = fr_assignments.job_id 
        WHERE
        payments.date BETWEEN '".$start_date."' AND '".$end_date."'
        AND ( payments.type = 1 )
        AND fr_jobs.owner_id = users.id 
      ) AS total_negative_assignments,
      (
        SELECT SUM(payments.amount) AS amount
        FROM payments 
        JOIN dt_projects ON dt_projects.id = payments.source_id 
        WHERE 
        payments.date BETWEEN '".$start_date."' AND '".$end_date."'
        AND ( payments.type = 6 OR payments.type = 9 )
        AND dt_projects.owner_id = users.id 
      ) AS total_contest_fees,
      (
        SELECT SUM(payments.amount) AS amount
        FROM payments 
        JOIN fr_assignments ON fr_assignments.id = payments.source_id 
        WHERE
        payments.date BETWEEN '".$start_date."' AND '".$end_date."'
        AND ( payments.type = 2 )
        AND fr_assignments.provider_id = users.id
      ) AS total_negative_refunds,
      (
        SELECT SUM(payments.amount) AS amount
        FROM payments 
        JOIN withdrawals ON payments.source_id = withdrawals.id 
        WHERE
        payments.date BETWEEN '".$start_date."' AND '".$end_date."'
        AND payments.type = 4
        AND withdrawals.user_id = users.id 
      ) AS total_completed_withdrawls,
      (
        SELECT SUM(withdrawals.amount) AS amount
        FROM withdrawals
        WHERE 
        withdrawals.date BETWEEN '".$start_date."' AND '".$end_date."'
        AND withdrawals.status = 1
        AND withdrawals.user_id = users.id
      ) AS total_outstanding_withdrawals,
      (
        SELECT 0.9*SUM(dt_prizes.amount) AS amount
        FROM dt_prizes
        JOIN dt_projects ON dt_prizes.project_id = dt_projects.id 
        WHERE 
        dt_projects.start_date BETWEEN '".$start_date."' AND '".$end_date."'
        AND dt_projects.status = 2
        AND dt_projects.owner_id = users.id
      ) AS potential_refunds
      FROM users
    ) AS a
    WHERE
    total_refunds != 0
    OR total_assignments != 0
    OR total_contest_income != 0
    OR total_payments != 0
    OR total_negative_assignments != 0
    OR total_contest_fees != 0
    OR total_negative_refunds != 0
    OR total_completed_withdrawls != 0
    OR total_outstanding_withdrawals != 0
    OR potential_refunds != 0
  ) AS b
  ORDER BY liability DESC, user_id ASC;")->result();
      $data['assets'] = get_assets('admin/financial_summary');
      $data['view'] = 'admin/financial_summary';
      $data['page_description'] = '';
      $data['page_title'] = 'Financial Summary';
      $data['years'] = $years;
      $data['months'] = $months;
      $data['start_date'] = $start_date;
      $data['end_date'] = $end_date;
      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login');
    }
  }

  function leaderboard($start_date = NULL, $end_date = NULL)
  {
    if( $this->auth_user->isAdministrator() )
    {
        $this->load->helper('form');
        
        $this->load->model('v_leaderboard','leaderboard',true);

      if( is_null($start_date) )
      {
        $start_date = mktime(0,0,0,date('m',strtotime('2011-4')),20,date('Y',strtotime('2011-4')));
      }
      else
      $start_date = strtotime($start_date);
      $start_date = date('Y-m-d H:i:s',strtotime('midnight',$start_date));

      if( is_null($end_date) )
      $end_date = strtotime('23:59:59');
      else
      $end_date = strtotime($end_date);
      $end_date = date('Y-m-d H:i:s',strtotime('23:59:59',$end_date));

      $last_month = date('Y-m-d H:i:s',strtotime('-1 month midnight'));
      $last_week = date('Y-m-d H:i:s',strtotime('-1 week midnight'));
      $last_day = date('Y-m-d H:i:s',strtotime('-1 day midnight'));
      
      for( $i = date('Y')- 5; $i <= date('Y'); $i++ )
      $years[$i] = $i;
      $months = array(1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December');

      $month_count = $this->leaderboard->detNum($start_date, $end_date, 'month');
      $week_count = $this->leaderboard->detNum($start_date, $end_date, 'week');
      $day_count = $this->leaderboard->detNum($start_date, $end_date, 'day');
      
      $data['years'] = $years;
      $data['months'] = $months;
      
      $data['participants'] = $this->leaderboard->_participantNames;
      $data['leaderboardObject'] = $this->leaderboard;
      $data['assets'] = get_assets('admin/leaderboard');
      $data['view'] = 'admin/leaderboard';
      $data['page_description'] = '';
      $data['page_title'] = 'Leaderboard';
      $data['start_date'] = $start_date;
      $data['end_date'] = $end_date;      
      $data['month_count'] = $month_count;
      $data['week_count'] = $week_count;
      $data['day_count'] = $day_count;
              
      $amount_array = array();
      $name_array = array();
      
      $this->leaderboard->detAmounts($start_date, $end_date);
      $this->leaderboard->detTotal();
      $this->leaderboard->detRanks();
      $this->leaderboard->detPercentages();
        
      $this->load->view('includes/main',$data);

    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login');
    }
  }
  
  function exportRevenueToExcel($start_date = NULL, $end_date = NULL)
  {
    if( $this->auth_user->isAdministrator() )
    {

      $this->load->helper('form');

      if( is_null($start_date) )
      {
        $last_month = date('m',strtotime('last month'));
        $last_year = date('Y',strtotime('last month'));
        $start_date = mktime(0,0,0,$last_month,1,$last_year);
      }
      else
        $start_date = strtotime($start_date);
      $start_date = date('Y-m-d H:i:s',strtotime('midnight',$start_date));

      if( is_null($end_date) )
        $end_date = strtotime('23:59:59');
      else
        $end_date = strtotime($end_date); 
      $end_date = date('Y-m-d H:i:s',strtotime('23:59:59',$end_date));
      
      $last_month = date('Y-m-d H:i:s',strtotime('-1 month midnight'));
      $last_week = date('Y-m-d H:i:s',strtotime('-1 week midnight'));
      $last_day = date('Y-m-d H:i:s',strtotime('-1 day midnight')); 
      
      $this->load->model('project','project',true);
      $this->load->model('job','job',true);
      $this->load->model('assignment','assignment',true);
      $this->load->model('subcategory','subcategory',true);
      $this->load->model('projectType','projectType',true);
      $this->load->model('withdrawal','withdrawal',true);
      $this->load->model('payment','payment',true);
      $this->load->model('expense','expense',true);
      $this->load->model('category','category',true);
      $this->load->model('revenue_chart_data', 'chartData', true);
      
      $subcategories = $this->subcategory->get();
      $data['subcategories'] = $subcategories;
      
      $data['fr']['revenue'] = 0;
      $data['fr']['transactions'] = 0;
      $data['fr']['cogs'] = 0;
      $data['fr']['income'] = 0;
      $data['fr']['tax'] = 0;
      $data['fr']['monthly_income'] = 0;
      $data['fr']['weekly_income'] = 0;
      $data['fr']['daily_income'] = 0;
      
      $payments = $this->db->query("SELECT payments.* FROM fr_assignments JOIN payments WHERE payments.source_id = fr_assignments.id AND payments.date >='$start_date' and payments.date <= '$end_date' ORDER BY payments.id ASC")->result();
      $assignments = $this->db->query("SELECT fr_assignments.* FROM fr_assignments JOIN payments WHERE payments.source_id = fr_assignments.id AND payments.date >='$start_date' and payments.date <= '$end_date' ORDER BY payments.id ASC")->result();
      
      foreach( $subcategories as $subcategory)
      {
        $this->subcategory->load($subcategory);
        $data['fr'][$subcategory->id]['name'] = $subcategory->name;
        $data['fr'][$subcategory->id]['revenue'] = 0;
        $data['fr'][$subcategory->id]['transactions'] = 0;
        $data['fr'][$subcategory->id]['cogs'] = 0;
        $data['fr'][$subcategory->id]['income'] = 0;
        $data['fr'][$subcategory->id]['tax'] = 0;
      }
      $count = 0;
      foreach( $assignments as $assignment )
      {
        $this->payment = $this->payment->load($payments[$count]);
        $this->assignment = $this->assignment->load($assignment);
        $revenue = $this->payment->amount;
        $tax = $this->assignment->tax($this->payment);
        $income = $this->assignment->fee( $this->payment ) ;
        $cogs = $revenue - $income - $tax;
        $transactions = 1;
        $count++;
        
        $data['fr'][$this->assignment->job()->subcategory_id]['revenue'] += $revenue;
        $data['fr'][$this->assignment->job()->subcategory_id]['transactions'] += $transactions;
        $data['fr'][$this->assignment->job()->subcategory_id]['cogs'] += $cogs;
        $data['fr'][$this->assignment->job()->subcategory_id]['income'] += $income;
        $data['fr'][$this->assignment->job()->subcategory_id]['tax'] += $tax;
        
        $data['fr']['transactions'] += $transactions;
        $data['fr']['revenue'] += $revenue;
        $data['fr']['cogs'] += $cogs;
        $data['fr']['income'] += $income;
        $data['fr']['tax'] += $tax;
      }
      
      //Sort the Subcategories by highest revenue -> lowest revenue
      $tempArray = array();
      $count = 0;
      foreach( $data['fr'] as $test)
      {
        if( is_array($test) )
          $tempArray[] = $test;
      }
      $tmp = array();
      foreach($tempArray as $key=>$subs)
      {
        if (isset($tmp[$subs['revenue']]))
          $tmp[$subs['revenue']][] = $key;
        else
          $tmp[$subs['revenue']]=array($key);
      }
      krsort(&$tmp);
      $sortedSubcategories = array();
      foreach($tmp as $subtmp)
      {
        foreach($subtmp as $banana)
          $sortedSubcategories[] = $tempArray[$banana];
      }      
      $data['sortedSubcategories'] = $sortedSubcategories;
      
      
      $projectTypes = $this->projectType->get( array('minimum_price IS NOT NULL'=>NULL) );
      $data['projectTypes'] = $projectTypes;

      $data['dt']['revenue'] = 0;
      $data['dt']['transactions'] = 0;
      $data['dt']['cogs'] = 0;
      $data['dt']['income'] = 0;
      $data['dt']['tax'] = 0;
      $data['ic']['revenue'] = 0;
      $data['ic']['transactions'] = 0;
      $data['ic']['cogs'] = 0;
      $data['ic']['income'] = 0;
      $data['ic']['tax'] = 0;
      
      $data['dt']['monthly_income'] = 0;
      $data['dt']['weekly_income'] = 0;
      $data['dt']['daily_income'] = 0;

      $projects = $this->project->get( array('status'=>project::$_STATUS['Complete'],'last_rated >='=>$start_date,'last_rated <='=>$end_date) );

      foreach( $projectTypes as $projectType )
      {
        $this->projectType = $this->projectType->load($projectType);
        $data['dt'][$projectType->id]['name'] = $this->projectType->name;
        $data['dt'][$projectType->id]['transactions'] = 0;
        $data['dt'][$projectType->id]['revenue'] = 0;
        $data['dt'][$projectType->id]['cogs'] = 0;
        $data['dt'][$projectType->id]['income'] = 0;
        $data['dt'][$projectType->id]['tax'] = 0;
        $data['dt'][$projectType->id]['type'] = $this->projectType->category()->type;
      }
      
      foreach( $projects as $project)
      {
        $this->project = $this->project->load($project);
        $this->project->initializeProject($this->project->id, $this->project->budget_type_id);
        $revenue = $this->project->amount();
        $cogs = $this->project->combinedPrizeAmounts() - $this->project->tourneyCharge();
        $income = $this->project->fees() + $this->project->tourneyCharge();
        $tax = $this->project->tax();
        $transactions = $this->project->numberOfPrizes();

        $data['dt'][$project->project_type_id]['transactions'] += $transactions;
        $data['dt'][$project->project_type_id]['revenue'] += $revenue;
        $data['dt'][$project->project_type_id]['cogs'] += $cogs;
        $data['dt'][$project->project_type_id]['income'] += $income;
        $data['dt'][$project->project_type_id]['tax'] += $tax;
        
        if ($this->project->projectType()->category()->type == category::$_TYPES['dt_project'])
        {
          $data['dt']['transactions'] += $transactions;
          $data['dt']['revenue'] += $revenue;
          $data['dt']['cogs'] += $cogs;
          $data['dt']['income'] += $income;
          $data['dt']['tax'] += $tax;
        }
        else
        {
          $data['ic']['transactions'] += $transactions;
          $data['ic']['revenue'] += $revenue;
          $data['ic']['cogs'] += $cogs;
          $data['ic']['income'] += $income;
          $data['ic']['tax'] += $tax;
         }

        if( $project->last_rated >= $last_day )
          $data['dt']['daily_income'] += $income;
        if( $project->last_rated >= $last_week )
          $data['dt']['weekly_income'] += $income;
        if( $project->last_rated >= $last_month )
          $data['dt']['monthly_income'] += $income;
      }
      
      //Sort the Project Types by highest revenue -> lowest revenue
      $tempArray = array();
      $count = 0;
      foreach( $data['dt'] as $test)
      {
        if( is_array($test) )
          $tempArray[] = $test;
      }
      $tmp = array();
      foreach($tempArray as $key=>$subs)
      {
        if (isset($tmp[$subs['revenue']]))
          $tmp[$subs['revenue']][] = $key;
        else
          $tmp[$subs['revenue']]=array($key);
      }
      krsort(&$tmp);
      $sortedProjectTypes = array();
      foreach($tmp as $subtmp)
      {
        foreach($subtmp as $banana)
          $sortedProjectTypes[] = $tempArray[$banana];
      }      
      $data['sortedProjectTypes'] = $sortedProjectTypes;
      
      if( $start_date >= $last_month or $end_date <= date('Y-m-d H:i') )
      {
        $data['dt']['daily_income'] = 0;
        $data['dt']['weekly_income'] = 0;
        $data['dt']['monthly_income'] = 0;

        $projects = $this->project->get( array('status'=>project::$_STATUS['Complete'],'last_rated >='=>$last_month,'last_rated <='=>date('Y-m-d H:i:s')) );
        
        foreach( $projects as $project )
        {
          $this->project = $this->project->load($project);
          $income = $this->project->fees() + $this->project->tourneyCharge();

          if( $project->last_rated >= $last_day )
            $data['dt']['daily_income'] += $income;
          if( $project->last_rated >= $last_week )
            $data['dt']['weekly_income'] += $income;
          if( $project->last_rated >= $last_month )
            $data['dt']['monthly_income'] += $income;
        }
        
        foreach( $assignments as $assignment )
        {
          $this->payment = $this->payment->load($payments[key($assignments)]);
          $this->assignment = $this->assignment->load($assignment);
          $income = $this->assignment->fee( $this->payment );
          
          if( $this->payment->date >= $last_day )
            $data['fr']['daily_income'] += $income;
          if( $this->payment->date >= $last_week )
            $data['fr']['weekly_income'] += $income;
          if( $this->payment->date >= $last_month )
            $data['fr']['monthly_income'] += $income;
        }
      }

      $categories =  $this->category->get( array('type'=>category::$_TYPES['expense']) );
      foreach( $categories as $category )
        $expenses[$category->id] = 0;
      $expenses['total'] = 0;
      
      $start = strtotime($start_date);
      $end = strtotime($end_date);

      $month = date('m',add_date(1,'month',$start));
      $year = date('Y',add_date(1,'month',$start));
      $start = mktime(0,0,0,$month,1,$year); 
      $start = strtotime('-1 second',$start);
      
      $month = date('m',add_date(1,'month',$end));
      $year = date('Y',add_date(1,'month',$end));
      $end = mktime(0,0,0,$month,1,$year); 
      $end = strtotime('-1 second',$end);

      $data_unavailable = false;

      while($start <= $end)
      {
        $expense_date = date('Y-m-d H:i:s',last_second_of_month( $start ));
        $all_expenses = $this->expense->db->where( array('date'=>$expense_date) )->get('expenses');
        if( $all_expenses->num_rows() == 0 )
        {
          $data_unavailable = true;
          break; 
        }
        foreach( $all_expenses->result() as $expense )
        {
          $expense_int = strtotime($expense_date);
          $start_int = strtotime($start_date);
          $end_int = strtotime($end_date);

          if( date('m',$expense_int) == date('m',$start_int) and date('Y',$expense_int) == date('Y',$start_int) )
            $amount = $expense->amount * ( date('d',$expense_int) - date('d',$start_int) + 1 ) / date('d',$expense_int);
          elseif( date('m',$expense_int) == date('m',$end_int) and date('Y',$expense_int) == date('Y',$end_int) )
            $amount = $expense->amount * date('d',$end_int) / date('d',$expense_int); 
          else
            $amount = $expense->amount;
          $expenses[$expense->category_id] += $amount;
          $expenses['total'] += $amount;
        }
        $start = add_date(1,'month',$start); 
      } 

      $monthly_burn = $this->expense->db->select('SUM(amount) as amount')->where( array('date IN ( SELECT MAX(date) FROM expenses)'=>NULL) )->get('expenses')->row()->amount;

      $withdrawals = $this->db->where( array('date >='=>$last_month,'date <'=>date('Y-m-d H:i:s')) )->get('withdrawals')->result();

      $data['withdrawal_fees']['daily'] = 0;
      $data['withdrawal_fees']['weekly'] = 0;
      $data['withdrawal_fees']['monthly'] = 0;

      foreach( $withdrawals as $withdrawal )
      {
        $this->withdrawal->load( $withdrawal );
        if( $this->withdrawal->date >= $last_day )
          $data['withdrawal_fees']['daily'] += $this->withdrawal->fee( $this->withdrawal->method()->type );
        if( $this->withdrawal->date >= $last_week )
          $data['withdrawal_fees']['weekly'] += $this->withdrawal->fee( $this->withdrawal->method()->type );
        if( $this->withdrawal->date >= $last_month )
          $data['withdrawal_fees']['monthly'] += $this->withdrawal->fee( $this->withdrawal->method()->type );

      }
      $numDesignContests = 0;
      $numIdeaContests = 0;
      $numFreelancers = 0;
      
      $month_count = $this->chartData->detNumMonths($start_date, $end_date);
      $week_count = $this->chartData->detNumWeeks($start_date, $end_date);
      $day_count = $this->chartData->detNumDays($start_date, $end_date);
      
      if($month_count >= 4){
        $this->chartData->detStats($start_date, $end_date, 'month');
      }
      elseif($week_count >=3){
       $this->chartData->detStats($start_date, $end_date, 'week');
      }
      elseif($day_count >=2){
       $this->chartData->detStats($start_date, $end_date, 'day');
      }
      

      for( $i = date('Y')- 5; $i <= date('Y'); $i++ )
        $years[$i] = $i;
      $months = array(1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'); 
      
      $data['years'] = $years;
      $data['months'] = $months;
      $data['form_categories'] = prepare_for_dropdown($categories,'name','id');
      $data['expenses'] = $expenses;
      $data['monthly_burn'] = $monthly_burn;
      
      $data['categories'] = $categories;
      $data['projectObject'] = $this->project;
      $data['projectTypeObject'] = $this->projectType;
      
      $data['jobObject'] = $this->job;
      $data['subcategoryObject'] = $this->subcategory;
      
      $data['withdrawal_fees']['total'] = $this->withdrawal->fees($start_date,$end_date);
      
      $data['start_date'] = $start_date;
      $data['end_date'] = $end_date;
      $data['month_count'] = $month_count;
      $data['week_count'] = $week_count;
      $data['day_count'] = $day_count;
      
      $data['data_unavailable'] = $data_unavailable;
      $data['chartDataObject'] = $this->chartData;
      
      $data['numDesignContests'] = $this->chartData->detNumContest($start_date, $end_date, category::$_TYPES['dt_project']);
      $data['numIdeaContests'] = $this->chartData->detNumContest($start_date, $end_date, category::$_TYPES['idea_contest']);
      $data['numFreelanceAssignments'] = $this->chartData->detNumFreelanceAssignments($start_date, $end_date);
      
      $data['assets'] = get_assets('admin/revenue');
      $data['page_description'] = '';
      $data['page_title'] = 'Revenue Report';
      $data['view'] = 'admin/revenue';

      $this->load->view('includes/main',$data);
    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login'); 
    }
  
  }
  
  function exportAccountsToExcel($start_date = NULL, $end_date = NULL)
  {
    if( $this->auth_user->isAdministrator() )
    {

      $this->load->helper('form');

      if( is_null($start_date) )
      {
        $last_month = date('m',strtotime('last month'));
        $last_year = date('Y',strtotime('last month'));
        $start_date = mktime(0,0,0,$last_month,1,$last_year);
      }
      else
      $start_date = strtotime($start_date);
      $start_date = date('Y-m-d H:i:s',strtotime('midnight',$start_date));

      if( is_null($end_date) )
      $end_date = strtotime('23:59:59');
      else
      $end_date = strtotime($end_date);
      $end_date = date('Y-m-d H:i:s',strtotime('23:59:59',$end_date));

      $last_month = date('Y-m-d H:i:s',strtotime('-1 month midnight'));
      $last_week = date('Y-m-d H:i:s',strtotime('-1 week midnight'));
      $last_day = date('Y-m-d H:i:s',strtotime('-1 day midnight'));
      
      for( $i = date('Y')- 5; $i <= date('Y'); $i++ )
      $years[$i] = $i;
      $months = array(1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December');

      $data['years'] = $years;
      $data['months'] = $months;
      $data['start_date'] = $start_date;
      $data['end_date'] = $end_date;
      
      $this->load->helper('csv');
      $query = $this->db->query("SELECT companies.id AS `Account Id`, companies.name AS `Account Name`, users.last_active AS `Modified Time`
                                                  FROM companies JOIN users ON companies.owner_id = users.id
                                                  WHERE users.registration_date >= '".$start_date."'
                                                  AND users.registration_date <= '".$end_date."'
                                                  GROUP BY companies.name
                                                  ORDER BY companies.id");
      $data['assets'] = get_assets('admin/exportToExcel');
      $data['page_description'] = '';
      $data['page_title'] = 'User Accounts';
      $data['view'] = '';
            
      query_to_csv($query, true, 'accounts ['.$start_date.'-'.$end_date.'].csv');
    }
      else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login');
    }
  }
  
function exportContactsToExcel($start_date = NULL, $end_date = NULL)
  {
    if( $this->auth_user->isAdministrator() )
    {

      $this->load->helper('form');

      if( is_null($start_date) )
      {
        $last_month = date('m',strtotime('last month'));
        $last_year = date('Y',strtotime('last month'));
        $start_date = mktime(0,0,0,$last_month,1,$last_year);
      }
      else
      $start_date = strtotime($start_date);
      $start_date = date('Y-m-d H:i:s',strtotime('midnight',$start_date));

      if( is_null($end_date) )
      $end_date = strtotime('23:59:59');
      else
      $end_date = strtotime($end_date);
      $end_date = date('Y-m-d H:i:s',strtotime('23:59:59',$end_date));

      $last_month = date('Y-m-d H:i:s',strtotime('-1 month midnight'));
      $last_week = date('Y-m-d H:i:s',strtotime('-1 week midnight'));
      $last_day = date('Y-m-d H:i:s',strtotime('-1 day midnight'));
      
      for( $i = date('Y')- 5; $i <= date('Y'); $i++ )
      $years[$i] = $i;
      $months = array(1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December');

      $data['years'] = $years;
      $data['months'] = $months;
      $data['start_date'] = $start_date;
      $data['end_date'] = $end_date;
      
      $this->load->helper('csv');
      $query = $this->db->query("SELECT users.id AS `Contact Id`, users.first_name AS `First Name`, users.last_name AS `Last Name`,
                                                  companies.name AS `Account Name`, companies.id AS `Account Id`, users.email_address AS `Email`,
                                                  users.registration_date AS `Created Time`, users.last_active AS `Modified Time`, users.user_name AS `User Name`
                                                  FROM users LEFT OUTER JOIN companies ON companies.owner_id = users.id
                                                  WHERE users.registration_date >= '".$start_date."'
                                                  AND users.registration_date <= '".$end_date."'
                          ORDER BY users.id");
      $data['assets'] = get_assets('admin/exportToExcel');
      $data['page_description'] = '';
      $data['page_title'] = 'User Accounts';
      $data['view'] = '';
            
      query_to_csv($query, true, 'contacts ['.$start_date.'-'.$end_date.'].csv');
    }
      else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login');
    }
  }
  
  function jobs()
  {
    if( $this->auth_user->isAdministrator() )
    {
      $this->load->model('job','job',true);

      $job_list = $this->db->query("SELECT fr_jobs.* FROM fr_jobs WHERE `status`=".job::$_STATUS['open'])->result();
      
      $data['assets'] = get_assets('admin/jobs');
      $data['view'] = 'admin/jobs';
      $data['page_description'] = '';
      $data['page_title'] = 'Open Jobs';
      
      $data['jobs'] = $job_list;
      $data['jobObject'] = $this->job;
        
      $this->load->view('includes/main',$data);

    }
    else
    {
      $this->session->set_usermsg(4,'Sorry, only administrators and Yoda can see this page.');
      redirect('users/login');
    }
  }
}  
?>
