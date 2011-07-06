<?
/**
 * the withdrawalmethod model
 *
 * This class manages the table for withdrawal_methods.
 *
 * @package application
 * @subpackage models
 */
class WithdrawalMethod extends BaseModel
{
  // db attributes;
  /** @var integer withdrawal_methods id */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var integer */
  var $type;
  /** @var datetime */
  var $date;
  /** @var integer */
  var $deleted;
  // User credentials for this method might have different captions (depend on a method's type)
  /** @var string */
  var $credential1;
  /** @var string */
  var $credential2;
  /** @var string */
  var $credential3;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;
  /** @var static {array} array */
  static $_TYPES = array(
    1 => array(
      'name'=>'PayPal','fee'=>1,'type'=>1,
      'credentials' => array(
        array('field' => 'credential1', 'label' => 'Registered Email Address:', 'validation' => 'email')
      )
    ),
    2 => array(
      'name'=>'Payoneer','fee'=>10,'type'=>2,
      'credentials' => array(
        array('field' => 'credential1', 'label' => 'Registered email address:', 'validation' => 'email'),
        array('field' => 'credential2', 'label' => 'Last 4 digits of your Payoneer Card:')
      )
    ),
    3 => array(
      'name'=>'Western Union','fee'=>10,'type'=>3,
      'credentials' => array(
        array('field' => 'credential1', 'label' => 'Registered Full Name:'),
        array('field' => 'credential2', 'label' => 'Registered Country:')
      )
    )
  );

  /** withdrawal_methods constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'withdrawal_methods';
  }

  /**
   * Returns the name of the withdrawal method (i.e. PayPal, Payoneer).
   *
   * @return string
   */
  public function name()
  {
    if( array_key_exists($this->type,self::$_TYPES) )
      return self::$_TYPES[$this->type]['name'];
    else
      return '';
  }

  /**
   * Returns the credentials of this withdrawal method.
   *
   * @return string
   */
  public function credentials()
  {
    if ( !$this->exists() )
    {
      return 'Unknown';
    }
    else
    {
      $format = & self::$_TYPES[$this->type]['credentials'];
      $ret = ''; $br = '';
      foreach ($format as $cur)
      {
        $ret .= $br.$this->{$cur['field']};
        $br = ', ';
      }
      return $ret;
    }
  }

  /**
   * Returns the fee for this withdrawal method.
   *
   * @return integer
   */
  public function fee()
  {
    return self::$_TYPES[$this->type]['fee'];
  }

  /**
   * Returns the user who is the owner of this withdrawal method.
   *
   * @return array : stdClass (users)
   */
  public function owner()
  {
    $index = '_owner_'.$this->user_id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $CI = &get_instance();
      $CI->load->model('htw_user',$name,true);
      $CI->$name->read($this->user_id);
      $this->$index = $CI->$name;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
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