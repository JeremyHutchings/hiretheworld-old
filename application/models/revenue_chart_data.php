<?
class Revenue_Chart_Data extends BaseModel
{
  var $dates = array();
  var $numContests = array();
  var $income = array();
  var $revenue = array();
  var $monthObjects = array();
  var $weekObjects  = array();
  var $dayObjects = array();


  function __construct()
  {
    parent::__construct();
    $this->load->model('monthly_data','month',true);
    $this->load->model('nonmonthly_data','nonmonth',true);
  }

  function detNumMonths($startDate, $endDate)
  {
    $query = $this->db->query("SELECT COUNT(*) AS total, MONTH(t1.end_date) AS end_month, YEAR(t1.end_date) AS end_year, end_date FROM
        (
        SELECT last_rated AS end_date FROM dt_projects WHERE STATUS = 4
        HAVING end_date >= '".$startDate."' AND end_date <= '".$endDate."'
        ) AS t1
        GROUP BY end_year, end_month
        ORDER BY end_year, end_month");
    return $query->num_rows();
  }

  function detNumWeeks($startDate, $endDate)
  {
    $query = $this->db->query("SELECT COUNT(*) AS total, MONTH(t1.end_date) AS end_month, YEAR(t1.end_date) AS end_year, WEEK(t1.end_date) AS end_week FROM
        (
        SELECT last_rated AS end_date FROM dt_projects WHERE STATUS = 4
        HAVING end_date >= '".$startDate."' AND end_date <= '".$endDate."'
        ) AS t1
        GROUP BY end_week
        ORDER BY end_week");
    return $query->num_rows();
  }

  function detNumDays($startDate, $endDate)
  {
    return diff($endDate, $startDate)->days +1;
  }

  function detMonthStats($startDate, $endDate)
  {
    $query =$this->db->query("SELECT COUNT(*) AS total, MONTH(t1.end_date) AS end_month, YEAR(t1.end_date) AS end_year FROM
        (
        SELECT last_rated AS end_date FROM dt_projects WHERE STATUS = 4
        HAVING end_date >= '".$startDate."' AND end_date <= '".$endDate."'
        ) AS t1
        GROUP BY end_year, end_month
        ORDER BY end_year, end_month");

    foreach($query->result() as $monthData)
    {
      if($monthData->end_month < 10)
      {
        $endMonth = '0'.$monthData->end_month;
      }
      else
      {
        $endMonth = $monthData->end_month;
      }

      $month = new Monthly_Data();
      $month->setDate($monthData->end_year.'-'.$endMonth);
      $month->setName(date('M',strtotime($month->getDate())));
      $month->detProjectList($startDate, $endDate);
      $month->detIncome();
      $month->detRevenue();
      $month->setNumCompletedContests($monthData->total);
      $this->monthObjects[] = $month;
    }
  }

  function detWeekStats($startDate, $endDate)
  {
    $query =$this->db->query("SELECT COUNT(*) AS total, MONTH(t1.end_date) AS end_month, YEAR(t1.end_date) AS end_year, WEEK(t1.end_date) AS end_week, end_date FROM
        (
        SELECT last_rated AS end_date FROM dt_projects WHERE STATUS = 4
        HAVING end_date >= '".$startDate."' AND end_date <= '".$endDate."'
        ) AS t1
        GROUP BY end_date
        ORDER BY end_date");

    $startWeek = $query->first_row()->end_week;
    $j=0;
    for($i=$startWeek; $i<$startWeek+$this->detNumWeeks($startDate, $endDate); $i++)
    {
      $week = new NonMonthly_Data();
      foreach($query->result() as $weekData)
      {
        if($i == $weekData->end_week)
        {
          $week->setNumCompletedContests($week->getNumCompletedContests()+$weekData->total);
          $week->addDateToList($weekData->end_date);
        }
      }

      $week->setName("Week of ".date('M d, Y',add_date($j,'week',strtotime($startDate))));
      $week->detProjectList($startDate, $endDate);
      $week->detIncome();
      $week->detRevenue();
      $this->weekObjects[] = $week;
      $j++;
    }
  }

  function detDayStats($startDate, $endDate)
  {
    $query =$this->db->query("SELECT COUNT(*) AS total, MONTH(t1.end_date) AS end_month, YEAR(t1.end_date) AS end_year, WEEK(t1.end_date) AS end_week, DAY(t1.end_date) AS end_day, end_date FROM
        (
        SELECT last_rated AS end_date FROM dt_projects WHERE STATUS = 4
        HAVING end_date >= '".$startDate."' AND end_date <= '".$endDate."'
        ) AS t1
        GROUP BY end_year,end_month,end_day
        ORDER BY end_year,end_month,end_day");

    for($i=0; $i<$this->detNumDays($startDate, $endDate); $i++)
    {
      $day = new NonMonthly_Data();
      foreach($query->result() as $dayData)
      {
        if(date('Y-m-d',add_date($i,'day',strtotime($startDate))) == date('Y-m-d',strtotime($dayData->end_date)))
        {
          $day->setNumCompletedContests($day->getNumCompletedContests()+$dayData->total);
          $day->addDateToList($dayData->end_date);
        }
      }

      $day->setName(date('M d, Y',add_date($i,'day',strtotime($startDate))));
      $day->detProjectList($startDate, $endDate);
      $day->detIncome();
      $day->detRevenue();
      $this->dayObjects[] = $day;
    }
  }

	public function validate()
	{
	
		// add in validation rules
	
		/*$this->load->library('form_validation');
		$this->form_validation->set_rules('id', 'ID', 'is_natural_no_zero');
		...
		return ( $this->form_validation->run() );*/
		
		return true; // delete when validation rules exists
	}
}
?>