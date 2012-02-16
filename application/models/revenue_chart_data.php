<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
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
  }

  function detNum($startDate, $endDate, $interval)
  {
    switch( $interval )
    {
      case 'month':
      case 'months':
        $query = $this->db->query("SELECT COUNT(DISTINCT MONTH(last_rated)) AS total FROM dt_projects WHERE STATUS = 4 AND last_rated >= '$startDate' AND last_rated <= '$endDate'")->result();
        break;
      case 'week':
      case 'weeks':
        $query = $this->db->query("SELECT COUNT(DISTINCT WEEK(last_rated)) AS total FROM dt_projects WHERE STATUS = 4 AND last_rated >= '$startDate' AND last_rated <= '$endDate'")->result();
        break;
      case 'day':
      case 'days':
        return diff($endDate, $startDate)->days +1;
        break;
    }
    return $query[0]->total;
  }

  function detStats($startDate, $endDate, $interval)
  {
    $ci = & get_instance();
    $ci->load->model('project', 'project', true);
    $this->load->model('category', 'category', true);
    $this->load->model('payment', 'payment', true);
    $this->load->model('assignment', 'assignment', true);
    
    $query =$this->db->query("SELECT categories.type, dt_projects.id, MONTH(last_rated) AS end_month, YEAR(last_rated) AS end_year, WEEK(last_rated) AS end_week, last_rated
      FROM dt_projects 
              JOIN dt_project_types ON dt_projects.project_type_id = dt_project_types.id
              JOIN categories ON categories.id = dt_project_types.category_id
              WHERE STATUS = 4
              AND last_rated >= '$startDate' AND last_rated <= '$endDate'
              ORDER BY end_year, end_month, end_week, last_rated, categories.type ")->result();
              
    $payments = $this->db->query("SELECT payments.* FROM fr_assignments JOIN payments WHERE payments.source_id = fr_assignments.id AND payments.date >='$startDate' and payments.date <= '$endDate' ORDER BY payments.id ASC")->result();
    $assignments = $this->db->query("SELECT fr_assignments.* FROM fr_assignments JOIN payments WHERE payments.source_id = fr_assignments.id AND payments.date >='$startDate' and payments.date <= '$endDate' ORDER BY payments.id ASC")->result();
    
    $prevCount = 0;
    $counter = 1;
    $dt = (string)category::$_TYPES['dt_project'];
    $ic = (string)category::$_TYPES['idea_contest'];
    if( $interval == 'day' )
    {
      for($i=0; $i<$this->detNum($startDate, $endDate, 'day'); $i++)
      {
        $dataObject=
            array(
              'revenue'=>
                array(
                  'total' => 0,
                  $dt => 0,
                  $ic => 0
                ),
              'income'=>
                array(
                  'total'=>0,
                  $dt => 0,
                  $ic => 0
                ),
              'count'=>
                array(
                  'total'=>0,
                  $dt=>0,
                  $ic=>0
                ),
              'name'=>date('Y-m-d', add_date($i, 'day', strtotime($startDate)))
            );
        foreach($query as $data)
        {
          if(date('Y-m-d', add_date($i, 'day', strtotime($startDate))) == date('Y-m-d', strtotime($data->last_rated)))
          {
            $ci->project->read($data->id);
            $amount = $ci->project->amount();
            $income = $ci->project->fees()+$ci->project->tourneyCharge();
            if ( !isset($dataObject['revenue'][$data->type]) ) 
              $dataObject['revenue'][$data->type] = 0;
            if ( !isset($dataObject['income'][$data->type]) ) 
              $dataObject['income'][$data->type] = 0;
            if ( !isset($dataObject['count'][$data->type]) ) 
              $dataObject['count'][$data->type] = 0;
              
            $dataObject['revenue'][$data->type] += $amount;
            $dataObject['income'][$data->type] += $income;
            $dataObject['count'][$data->type] += 1;
            
            $dataObject['revenue']['total'] += $amount;
            $dataObject['income']['total'] += $income;
            $dataObject['count']['total'] += 1;
          }
        }
        $count = 0;
        foreach( $assignments as $assignment )
        {
          $this->payment = $this->payment->load($payments[$count]);
          $this->assignment = $this->assignment->load($assignment);
          $revenue = $this->payment->amount;
          $income = $this->assignment->fee( $this->payment ) ;
          $count++;
          if(date('Y-m-d', add_date($i, 'day', strtotime($startDate))) == date('Y-m-d', strtotime($this->payment->date)))
          {
            $dataObject['revenue']['total'] += $revenue;
            $dataObject['income']['total'] += $income;
          }
        }
        $this->dayObjects[] = $dataObject;
      }
    }
    else
    {
      foreach($query as $data)
      {
        switch( $interval )
        {
          case 'month':
            $end = $data->end_month;
            $endName = date('Y-m', strtotime($data->last_rated));
            break;
          case 'week':
            $end = $data->end_week;
            $endName = 'Week of '.date('Y-m-d', add_date($counter, 'week', strtotime($startDate)));
            break;
        }
        if ($prevCount != $end)
        {
          $counter++;
          if ($prevCount > 0)
          {
            switch( $interval )
            {
              case 'month':
                $count = 0;
                foreach( $assignments as $assignment )
                {
                  $this->payment = $this->payment->load($payments[$count]);
                  $this->assignment = $this->assignment->load($assignment);
                  $revenue = $this->payment->amount;
                  $income = $this->assignment->fee( $this->payment ) ;
                  $count++;
                  if(date('Y-m', strtotime($data->last_rated)) == date('Y-m', strtotime($this->payment->date)))
                  {
                    $dataObject['revenue']['total'] += $revenue;
                    $dataObject['income']['total'] += $income;
                  }
                }
                $this->monthObjects[] = $dataObject;
                break;
              case 'week':
                $count = 0;
                foreach( $assignments as $assignment )
                {
                  $this->payment = $this->payment->load($payments[$count]);
                  $this->assignment = $this->assignment->load($assignment);
                  $revenue = $this->payment->amount;
                  $income = $this->assignment->fee( $this->payment ) ;
                  $count++;
                  if(strtotime(date('Y-m-d', add_date($counter, 'week', strtotime($startDate)))) <= strtotime(date('Y-m-d', strtotime($this->payment->date))) && strtotime(date('Y-m-d', add_date($counter+1, 'week', strtotime($startDate)))) >= strtotime(date('Y-m-d', strtotime($this->payment->date))))
                  {
                    $dataObject['revenue']['total'] += $revenue;
                    $dataObject['income']['total'] += $income;
                  }
                }
                $this->weekObjects[] = $dataObject;
                break;
            }
          }
          
          $dataObject=
            array(
              'revenue'=>
                array(
                  'total' => 0,
                  $dt => 0,
                  $ic => 0
                ),
              'income'=>
                array(
                  'total'=>0,
                  $dt => 0,
                  $ic => 0
                ),
              'count'=>
                array(
                  'total'=>0,
                  $dt=>0,
                  $ic=>0
                ),
              'name'=>$endName
            );
          $prevCount = $end;
        }
        $ci->project->read($data->id);
        $amount = $ci->project->amount();
        $income = $ci->project->fees()+$ci->project->tourneyCharge();
        if ( !isset($dataObject['revenue'][$data->type]) ) 
          $dataObject['revenue'][$data->type] = 0;
        if ( !isset($dataObject['income'][$data->type]) ) 
          $dataObject['income'][$data->type] = 0;
        if ( !isset($dataObject['count'][$data->type]) ) 
          $dataObject['count'][$data->type] = 0;
          
        $dataObject['revenue'][$data->type] += $amount;
        $dataObject['income'][$data->type] += $income;
        $dataObject['count'][$data->type] += 1;
        
        $dataObject['revenue']['total'] += $amount;
        $dataObject['income']['total'] += $income;
        $dataObject['count']['total'] += 1;
      }
      $count = 0;
      foreach( $assignments as $assignment )
      {
        $this->payment = $this->payment->load($payments[$count]);
        $this->assignment = $this->assignment->load($assignment);
        $revenue = $this->payment->amount;
        $income = $this->assignment->fee( $this->payment ) ;
        $count++;
        if( $interval == 'month')
        {
          if(date('Y-m', strtotime($data->last_rated)) == date('Y-m', strtotime($this->payment->date)))
          {
            $dataObject['revenue']['total'] += $revenue;
            $dataObject['income']['total'] += $income;
          }
        }
        else
        {
          if(strtotime(date('Y-m-d', add_date($counter+1, 'week', strtotime($startDate)))) <= strtotime(date('Y-m-d', strtotime($this->payment->date))) && strtotime(date('Y-m-d', add_date($counter+2, 'week', strtotime($startDate)))) >= strtotime(date('Y-m-d', strtotime($this->payment->date))))
          {
            $dataObject['revenue']['total'] += $revenue;
            $dataObject['income']['total'] += $income;
          }
        }
      }
      switch( $interval )
      {
        case 'month':
          $this->monthObjects[] = $dataObject;
          break;
        case 'week':
          $this->weekObjects[] = $dataObject;
          break;
      }
    }
  }
  
  public function detNumContest($startDate, $endDate, $contestType)
  {
    $query = $this->db->query("SELECT COUNT(DISTINCT dt_projects.id) num
                            FROM dt_projects
                            JOIN dt_project_types ON dt_project_types.id = dt_projects.project_type_id
                            JOIN categories ON dt_project_types.category_id = categories.id
                            WHERE categories.type = $contestType AND `status` = 4
                            AND last_rated >= '$startDate' AND last_rated <= '$endDate'")->result();
    return $query[0]->num;
  }
  
  public function detNumFreelanceAssignments($startDate, $endDate)
  {
    $query = $this->db->query("SELECT COUNT(DISTINCT fr_assignments.id) num FROM fr_assignments WHERE end_date >= '$startDate' and end_date <= '$endDate'")->result();
    return $query[0]->num;
  }

	public function validateChild()
	{
    $valid = true;
    return $valid;
	}
}