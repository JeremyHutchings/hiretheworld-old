<?
/**
 * the participant model
 *
 *
 *
 * @package application
 * @subpackage models
 */
class Participant extends BaseModel
{
  /** @var string */
  var $_name;
  /** @var integer */
  var $_rank;
  /** @var integer : amount of recruitments */
  var $_amount;
  /** @var float */
  var $_percent;

  /** constructor */
  function __construct()
  {
    parent::__construct();
    $this->_name = '';
    $this->_rank = 1;
    $this->_amount = 0;
  }

  /**
   * Get name of participant.
   *
   * @return string
   */
  function getName()
  {
    return $this->_name;
  }

  /**
   * Set name of participant.
   *
   * @param string $name
   */
  function setName($name)
  {
    $this->_name = $name;
  }

  /**
   * Get rank of participant.
   *
   * @return integer
   */
  function getRank()
  {
    return $this->_rank;
  }

  /**
   * Set rank of participant.
   *
   * @param integer $rank
   */
  function setRank($rank)
  {
    $this->_rank = $rank;
  }

  /**
   *
   *
   * @return float
   */
  function getAmount()
  {
    return $this->_amount;
  }

  /**
   * Sets the user's amount.
   *
   * @param integer $amount
   */
  function setAmount($amount)
  {
    $this->_amount = $amount;
  }

  /**
   * Get percentage of user's amount, compared to the total amount from all participants.
   *
   * @return integer
   */
  function getPercent()
  {
    return $this->_percent;
  }

  /**
   * Set the percentage for participant.
   *
   * @param float $val
   * @param float $total
   */
  function setPercent($val,$total)
  {
    if($total<=0)
    {
      $total = 1;
    }

    $this->_percent = number_format(($val/$total)*100, 2)."%";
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