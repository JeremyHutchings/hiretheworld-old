<?
/**
 * the v_leaderboard model
 *
 * This class the participant model.
 *
 * @package application
 * @subpackage models
 */
class V_Leaderboard extends BaseModel
{
  /** @var integer : total number of recruits */
  var $_total;
  /** @var array */
  var $_participantNames = array('Arash', 'Doug', 'Terry', 'Michelle', 'Lois', 'Ruben', 'Evan', 'Sam', 'Other');
  /** @var array */
  var $_participants = array();

  /** constructor */
  function __construct()
  {
    parent::__construct();
    $this->load->model('participant', 'participant', true);
    foreach ($this->_participantNames as $name)
    {
      $participant = new participant();
      $participant->setName($name);
      $this->_participants[] = $participant;
    }
  }

  function detNumMonths($start_date, $end_date)
  {
    $count = 0;
    while($start_date <= $end_date)
    {
      $count++;
      $start_date = date('Y-m-d', add_date(1,'month',strtotime($start_date)));
    }
    return $count;
  }

  function detNumWeeks($start_date, $end_date)
  {
    $count = 0;
    while($start_date <= $end_date)
    {
      $count++;
      $start_date = date('Y-m-d', add_date(1,'week',strtotime($start_date)));
    }
    return $count;;
  }

  function detNumDays($start_date, $end_date)
  {
    return diff($end_date, $start_date)->days +1;
  }


  /** Determine the amounts (number of recruitments) for each participant. */
  function detAmounts($start_date, $end_date)
  {
    foreach($this->_participants as $participant)
    {
      $participant->setAmount(0);
    }

    $query = $this->db->query("SELECT users.first_name, users.last_name, organisations.name AS school, campaigns.name, users.registration_date, users.email_address
        FROM users
        JOIN vt_users ON users.id = vt_users.user_id
         LEFT JOIN organisations ON organisations.id = vt_users.organisation_id
         LEFT JOIN users_campaigns ON users_campaigns.user_id = users.id
         LEFT JOIN campaigns ON campaigns.id = users_campaigns.campaign_id
            WHERE users.user_type_id = 2
        AND users.registration_date >= '".$start_date."'
        AND users.registration_date <= '".$end_date."'
        ORDER BY campaigns.name DESC, registration_date ASC");

    foreach ($query->result() as $recruit)
    {
      foreach ($this->_participants as $participant)
      {
        if ( $recruit->name == "")
        {
          if ( $participant->getName() == "Other")
          {
            $participant->setAmount($participant->getAmount()+1);
          }
        }
        if ( strpos($recruit->name, strtolower($participant->getName())) )
        {
          $participant->setAmount($participant->getAmount()+1);
        }
      }
    }
  }

  /** Determines the rank of each participant. */
  function detRanks()
  {
    foreach($this->_participants as $participant1)
    {
      foreach($this->_participants as $participant2)
      {
        if($participant1->getAmount() > $participant2->getAmount())
        {
          $participant2->setRank($participant2->getRank()+1);
        }
      }
    }
  }

  /** Determines the total amount of recruitments from all participants. */
  function detTotal()
  {
    $this->_total = 0;
    foreach ($this->_participants as $participant)
    {
      $this->_total += $participant->getAmount();
    }
  }

  /** Gets the total amount from all participants.
   *
   * @return float
   */
  function getTotal()
  {
    return $this->_total;
  }

  /** Determines the percentage of each participant's amount to the total amount from all participants. */
  function detPercentages()
  {
    foreach ($this->_participants as $participant)
    {
      $participant->setPercent($participant->getAmount(),$this->_total);
    }
  }

  /**
   * Compares the rank between two participants, $first and $second.
   * Returns 1 if $first's rank is higher than $second, -1 if $second's rank is higher than $first.
   * Returns 0 if the ranks are equal.
   *
   * @param participant object $first
   * @param participant object $second
   *
   * @return integer
   */
  function cmp($first, $second)
  {
    if ($first->getRank() == $second->getRank())
    {
      return 0;
    }
    elseif ($first->getRank() > $second->getRank())
    {
      return 1;
    }
    else
    {
      return -1;
    }
  }

  /** Sorts the participants according to rank. */
  function sortByRank()
  {
    usort($this->_participants, array("v_leaderboard","cmp"));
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