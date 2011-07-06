<?
class NonMonthly_Data extends BaseModel
{
  var $_name;
  var $numCompletedContests;
  var $revenue;
  var $income;
  var $date_list = array();
  var $project_list = array();

  function __construct()
  {
    parent::__construct();
    $this->load->model('project','project',true);
    $this->_name = '';
    $this->numCompletedContests = 0;
    $this->revenue = 0;
    $this->income = 0;
  }

  function setName($month)
  {
    $this->_name = $month;
  }

  function getName()
  {
    return $this->_name;
  }

  function addDateToList($date)
  {
    $this->date_list[] = $date;
  }

  function getDateList()
  {
    return $this->date_list;
  }

  function setNumCompletedContests($num)
  {
    $this->numCompletedContests = $num;
  }

  function getNumCompletedContests()
  {
    return $this->numCompletedContests;
  }

  function detProjectList($startDate, $endDate)
  {
    $projects = $this->project->get( array('status'=>project::$_STATUS['Complete'],'last_rated >='=>$startDate,'last_rated <='=>$endDate) );
    foreach($projects as $project)
    {
      $projectObject = new Project();
      $projectObject->load($project);
      foreach($this->getDateList() as $date)
      {
        if(date('Y-m-d', strtotime($project->last_rated)) == date('Y-m-d',strtotime($date)))
        {
          if(!$this->findProject($projectObject))
          {
          $this->project_list[] = $projectObject;
          }
        }
      }
    }
  }

  function getProjectList()
  {
    return $this->project_list;
  }

  function findProject($p)
  {
    foreach($this->project_list as $project)
    {
      if($p==$project)
      {
        return true;
      }
    }
    return false;
  }

  function detRevenue()
  {
    foreach($this->getProjectList() as $project)
    {
      $this->setRevenue($this->getRevenue()+ $project->amount());
    }
  }

  function setRevenue($num)
  {
    $this->revenue = $num;
  }

  function getRevenue()
  {
    return $this->revenue;
  }

  function detIncome()
  {
    foreach($this->getProjectList() as $project)
    {
     $this->setIncome($this->getIncome()+$project->fees()+$project->tourneyCharge());
    }
  }

  function setIncome($num)
  {
    $this->income = $num;
  }

  function getIncome()
  {
    return $this->income;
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