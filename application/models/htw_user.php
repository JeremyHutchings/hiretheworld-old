<?
/**
 * the htw_user model
 *
 * This class manages the table for users.
 *
 * @package application
 * @subpackage models
 */
class HTW_User extends BaseModel
{
	/**#@+
	 * @access public
	 */

	/** @var integer users id */
	var $id;
	/** @var string */
	var $first_name;
	/** @var string */
	var $last_name;
	/** @var string */
	var $user_name;
	/** @var string */
	var $password;
	/** @var string */
	var $email_address;
	/** @var integer */
	var $confirmed;
	/** @var integer */
	var $user_type_id;
	/** @var integer */
	var $avatar_type;
	/** @var date */
	var $registration_date;
	/** @var integer */
	var $show_name;
	/** @var string */
	var $notifications;
	/** @var datetime */
	var $last_active;
	/** @var integer */
	var $english_lvl;
	/** @var {integer} An ID of the project, created by this user during the employer bypass process */
	var $last_project;
	var $last_project_site;
	/** @var {string} A company name for users of the type 'Client' */
	var $company_name;
	/** @var integer */
	var $search_accept;
	var $rating_client;
	var $rating_provider;
	var $newsletters;
	/** @var integer */
	var $role_id;
	/** @var float */
	var $hourly_rate;
	/** @var integer */
	var $availability;
	/** @var string */
	var $title;
	/** @var string */
	var $description;
	/**#@-*/

	// Any NON-DB Attribute MUST start with _
	/** @var string table name */
	var $_table;
	/** @var static array */
	static $_AVATAR_TYPES = array('Gravatar.com'=>1,'Hiretheworld'=>2);
	/** @var static array */
	static $_DAYS_OF_WEEK = array('Monday'=>1,'Tuesday'=>2,'Wednesday'=>3,'Thursday'=>4,'Friday'=>5,'Saturday'=>6,'Sunday'=>7);
	/** @var static array */
	static $_LOGIN_ERRORS = array('invalid username'=>1,'invalid password'=>2,'unconfirmed account'=>3);
	/** @var static array */
	static $_USER_TYPES = array('Client'=>1,'Provider'=>2,'Administrator'=>3,'Moderator'=>4);
	/** @var static array */
	static $_ENGLISH_LEVEL = array(
		'values' => array(
			'5' => 'Excellent',
			'4' => 'Proficient',
			'3' => 'Moderate',
			'2' => 'Adequate',
			'1' => 'Minimal',
		),
		'default'=>1
	);
	/** @var static array */
	static $_SITES = array('hiretheworld'=>1,'designtourney'=>2,'freelance'=>3,'idea_contests'=>4);
	/** @var static array*/
	static $_MAILING_LIST_ID = array('htw' => '4f8bb88951');

  static $_TOKEN_TYPES = array('facebook'=>1,'twitter_oauth'=>2,'twitter_secret'=>3);

	// All the select filters applicable to this model
	/** @var array */
	static $_FILTERS = array(
		array(
			'name' => 'rate',
			"type" => "checkbox",
			"label" => "Hourly Rate",
			"all" => "Any Rate",
			"options" => array(
				"1" => array(
					"id" => 1,
					"name" => " $1 - $20 / Hour",
					"value" => "(`users`.`hourly_rate` between 1 and 20)"
				),
				"2" => array(
					"id" => 2,
					"name" => "$21 - $40 / Hour",
					"value" => "(`users`.`hourly_rate` between 21 and 40)"
				),
				"3" => array(
					"id" => 3,
					"name" => "$41 - $60 / Hour",
					"value" => "(`users`.`hourly_rate` between 41 and 60)"
				),
				"4" => array(
					"id" => 4,
					"name" => "More than $60 / Hour",
					"value" => "(`users`.`hourly_rate`>60)"
				)
			),
			'multiple'=> 'true'
		)
	);

	/**
	 * HTW_User
	 *
	 * @access public
	 * @return void
	 */
	function __construct()
	{
		parent::__construct();
		$this->_table = 'users';
	}

	/**
	 * call parent::populate
	 *
	 * @param object|array $input
	 */
	public function populate($input)
	{
		if (is_object($input))
		{
			$ci = &get_instance();
			// disallow setting user_type_id to 3 only for the input object
			$userType = $input->post('user_type_id');
			if ($userType && !$ci->form_validation->in($userType, "1,2"))
			{
				// we should log this?
				$this->session->set_usermsg(4,'You have supplied an invalid user type.');
				$input->unset_post('user_type_id');
			}

		}

		// fall through and pass $input to parent
		parent::populate($input);
	}

	/**
	 * checks if this user is (was) hired as a freelancer for the given job
	 *
	 * @return boolean
	 */
	public function isHired($job)
	{
		if (!$this->id) return false;

		if (is_object($job)) $job_id = $job->id;
		else $job_id = $job;

		return $this->db
			->select('count(*) cnt')
			->where('provider_id = '.$this->id)
			->where('job_id = '.$job_id)
			->get('fr_assignments')->row()->cnt > 0;
	}

	/**
	 * checks if this user is involved in the given contract as a freelancer or an employer
	 *
	 * @return boolean
	 */
	public function inContract($contract)
	{
		if (!$this->id) return false;

		if (is_object($contract)) $contract_id = $contract->id;
		else $contract_id = $contract;

		return $this->db
			->select('count(fr_assignments.id) cnt')
			->from('fr_assignments')
			->join('fr_jobs','fr_assignments.job_id = fr_jobs.id')
			->where('fr_assignments.provider_id = '.$this->id.' or fr_jobs.owner_id = '.$this->id)
			->where('fr_assignments.id = '.$contract_id)
			->get()->row()->cnt > 0;
	}

	/**
	 * returns an array of assignment objects for a provider or user in a descending order of end dates
	 *
	 * @return array: stdObject
	 */
	public function assignments($status = 'all', $userType = 'both')
	{
		$CI = &get_instance();
		$CI->load->model('assignment','assignment',true);
		return $CI->assignment->all($this->id, $status, $userType);
	}

	/**
	 * returns an array of project objects owned by this user
	 *
	 * @return array: stdObject
	 */
	public function projects($status = 'all')
	{
		$CI = &get_instance();
		$CI->load->model('project','project',true);
		return $CI->project->all($this->id, $status);
	}

  /**
   * Returns all jobs owned by this user with optional job status in parameter
   *
   * @param string $status job status
   * @access public
   * @return array
   */
  public function jobs($status = 'all', $includePrivate = false)
  {
    $CI = &get_instance();
    $CI->load->model('job', 'job', true);
    return $CI->job->get($this->id, $status, false, false, $includePrivate);
  }

	/**
	 * Counts the number of jobs owned by this user with optional job status in parameter
	 *
	 * @param mixed $status
	 * @access public
	 * @return integer
	 */
	public function numberOfJobs($status = 'all')
	{
		$CI = &get_instance();
		$CI->load->model('job', 'job', true);
		return $CI->job->count($this->id, $status);
	}

  /**
   * Returns up to the last five jobs by this user with option job status
   *
   * @param int $status job status
   * @access public
   * @return array
   */
  public function recentJobs($status = 'all', $includePrivate = false)
  {
    $this->db->limit(5);
    return $this->jobs($status, $includePrivate);
  }

	/**
	 * Returns the user's English level in human readable format
	 *
	 * @access public
	 * @return string
	 */
	function displayEnglishLevel()
	{
		if (!$this->english_lvl) $this->english_lvl = self::$_ENGLISH_LEVEL['default'];
		return self::$_ENGLISH_LEVEL['values'][$this->english_lvl];
	}

	/**
	 * Returns user's display name, optionally including username in paratheses
	 *
	 * @param boolean $showUsername
	 * @access public
	 * @return string
	 */
	public function displayName($showUsername = true)
	{
		if( $this->show_name )
		{
			if ($showUsername)
			{
				return ucfirst( $this->first_name ).' '.ucfirst( $this->last_name ).' ('.$this->user_name.')';
			}
			else
			{
				return ucfirst( $this->first_name ).' '.ucfirst( $this->last_name );
			}
		}
		else
		{
			return $this->user_name;
		}
	}

	/**
	 * determines whether user pays taxes (i.e., whether they live in canada)
	 *
	 * @access public
	 * @return boolean
	 */
	public function paysTax()
	{
		return strtolower( $this->address()->country()->code ) == 'ca';
	}

	/**
	 * Returns the user's payment method object with type 'paypal'. The payment method's results cannot have 'disabled' status.
	 *
	 * @return PaymentMethod Object
	 */
	public function paypalPaymentMethod()
	{
		$index = '_payPal_paymentMethod_'.$this->id;
		if( !isset($this->_custom_vars[$index]) )
		{
			$name = $index.'_model';
			$CI = &get_instance();
			$CI->load->model('paymentmethod',$name,true);
			$type = paymentMethod::getTypeByCode('PP');
			$result = $this->db->where( array('status !='=>paymentMethod::$_STATUSES['disabled'],'user_id'=>$this->id,'type'=>$type) )->get('payment_methods')->row();
			if( count($result) == 1 )
				$CI->$name->load($result);
			$this->$index = $CI->$name;
		}
		return $this->$index;
	}

	/**
	 * Returns the user's payment method object with type 'unknown'. The payment method's results cannot have 'disabled' status.
	 *
	 * @return PaymentMethod Object
	 */
	public function unknownPaymentMethod()
	{
		$index = '_unknown_paymentMethod_'.$this->id;
		if( !isset($this->_custom_vars[$index]) )
		{
			$name = $index.'_model';
			$CI = &get_instance();
			$CI->load->model('paymentmethod',$name,true);
			$type = paymentMethod::getTypeByCode('UN');
			$result = $this->db->where( array('status !='=>paymentMethod::$_STATUSES['disabled'],'user_id'=>$this->id,'type'=>$type) )->get('payment_methods')->row();
			if( count($result) == 1 )
				$CI->$name->load($result);
			$this->$index = $CI->$name;
		}
		return $this->$index;
	}

	/**
	 * Returns the user's payment methods in an array. The payment method's results cannot have 'disabled' status.
	 *
	 * @param string $status : If set, only payment methods with $status will be returned
	 *
	 * @return array : stdClass (payment_methods)
	 */
	public function paymentMethods($status=NULL)
	{
		$index = '_paymentMethods_'.$this->id;
		if( !isset($this->_custom_vars[$index]) )
		{
			$name = $index.'_model';
			$CI = &get_instance();
			$CI->load->model('paymentmethod',$name,true);
			if( isset($status) )
				$this->db->where('status = '.$status);
			$this->$index = $this->db->where('user_id = '.$this->id)->where('status !='.paymentMethod::$_STATUSES['disabled'])->get('payment_methods')->result();
		}
		return $this->$index;
	}

	/**
	 * Returns the user's primary payment method. Status must be 'active' unless $site is set.
	 *
	 * @param integer $site : If set to 2 ('designtourney') then status can also be 'unverified'. Default null.
	 *
	 * @return PaymentMethod Object
	 */
	public function primaryPaymentMethod($site = NULL)
	{
		$index = '_primary_paymentMethod_'.$this->id.'_'.$site;
		if( !isset($this->_custom_vars[$index]) )
		{
			$name = $index.'_model';
			$CI = &get_instance();
			$CI->load->model('paymentmethod',$name,true);
			if( $site == paymentMethod::$_SITES['designtourney'] )
				$result = $this->db->where( 'user_id = '.$this->id.' AND (`status` = '.paymentMethod::$_STATUSES['active'].' OR `status` = 1 ) AND `primary` = 1' )->get('payment_methods')->row();
			else
				$result = $this->db->where( array('status'=>paymentMethod::$_STATUSES['active'],'primary'=>1,'user_id'=>$this->id) )->get('payment_methods')->row();
			$this->$index = $CI->$name->load($result);
			$this->_custom_vars[$index] = true;
		}
		return $this->$index;
	}

	/**
	 * Returns 'true' if the user has a primary, verified payment method.
	 *
	 * @param integer $site : If set to 2 ('designtourney') then status can also be 'unverified'. Default null.
	 *
	 * @return boolean
	 */
	public function hasVerifiedPaymentMethod($site = NULL)
	{
		$index = '_has_verified_'.$this->id.'_'.$site;
		if( !isset($this->_custom_vars[$index]) )
		{
			$name = $index.'_model';
			$CI = &get_instance();
			$CI->load->model('paymentMethod',$name,true);
			if( $site == paymentMethod ::$_SITES['designtourney'] )
				$this->$index = $this->db->where( 'user_id = '.$this->id.' AND (`status` = '.paymentMethod::$_STATUSES['active'].' OR `status` = 1 ) AND `primary` = 1' )->get('payment_methods')->num_rows == 1;
			else
				$this->$index = $this->db->where( 'user_id = '.$this->id.' AND (`status` = '.paymentMethod::$_STATUSES['active'].' OR ( `status` = '.paymentMethod::$_STATUSES['unverified'].' AND `verification_amount` >0 ) ) AND `primary` = 1' )->get('payment_methods')->num_rows == 1;
		}
		return $this->$index;
	}

	/**
	 * Return the undeleted withdrawal methods of this user.
	 *
	 * @param $type : Can be used to specify the type of withdrawal method. Default null.
	 *
	 * @return array : stdClass (withdrawal methods)
	 */
	public function withdrawalMethods($type=NULL)
	{
		if( isset($type) )
			$this->db->where('type = '.$type);
		return $this->db->where('user_id = '.$this->id.' AND deleted = 0')->get('withdrawal_methods')->result();
	}

	/**
	 * Withdraw $amount of money, using $method_id method, from the user's account.
	 * The request is added to the withdrawals table, and then the payment is added to the payments table.
	 *
	 * @param float $amount : Specifies the amount to withdraw
	 * @param integer $method_id : Specifies the method of withdrawal
	 */
	public function withdraw($amount,$method_id)
	{
		$index_w = '_withdrawal_'.$this->id.'_'.$method_id;
		$CI = &get_instance();
		$CI->load->model('withdrawal',$index_w,true);

		$CI->$index_w->user_id = $this->id;
		$CI->$index_w->amount = $amount;
		$CI->$index_w->method_id = $method_id;
		$CI->$index_w->date = date('Y-m-d H:i:s');
		$CI->$index_w->status = withdrawal::$_STATUS['requested'];
		$CI->$index_w->save();

		$index_p = '_payment_'.$this->id.'_'.$method_id;
		$CI->load->model('payment',$index_p,true);
		$CI->$index_p->amount = $amount;
		$CI->$index_p->date = date('Y-m-d H:i:s');
		$CI->$index_p->source_id = $CI->$index_w->id;
		$CI->$index_p->type = payment::$_TYPES['withdrawal'];
		$CI->$index_p->save();
	}

	/**
	 * Returns the balance (total credits and total debits added).
	 *
	 * @param date $end_date : Specify the end date of the balance; if null, end_date is set to current date. Default null.
	 * @param integer $funded : Filters the search to whether the payments are funded. Default null.
	 *
	 * @return integer|float
	 */
	public function balance($end_date = NULL,$funded = NULL)
	{
		$index = '_balance_'.$end_date.'_'.$this->id.'_'.$funded;
		if( !isset($this->_custom_vars[$index]) )
		{
			if( is_null($end_date) )
				$end_date = date('Y-m-d H:i:s');
			$this->$index = $this->totalCredits($this->registration_date,$end_date,$funded) + $this->totalDebits($this->registration_date,$end_date);
			$this->_custom_vars[$index] = true;
		}
		return $this->$index;
	}

	/**
	 * Saves the notifications subscription for the user
	 */
	function saveNotifications()
	{
		$this->db->update('users',array('notifications'=>$this->notifications),array('id'=>$this->id));
	}

  /**
   * Saves the connect token ( facebook, twitter , etc ) for the user
   */
  function saveToken($token,$type)
  {
    $this->removeToken($type);
    $this->db->insert( 'users_tokens' , array('user_id'=>$this->id,'token'=>$token,'type'=>self::$_TOKEN_TYPES[$type]) );
  }

  /**
   * Saves the connect token ( facebook, twitter , etc ) for the user
   */
  function removeToken($type)
  {
    $this->db->delete('users_tokens',array('user_id'=>$this->id,'type'=>self::$_TOKEN_TYPES[$type]));
  }

	/**
	 * Returns default notifications settings for a new user
	 */
	function defaultNotifications()
	{
		$CI = &get_instance();
		$CI->load->model('notification','notification',true);
		if( $this->isProvider() )
			return $CI->notification->defaultFor('m','p').$CI->notification->defaultFor('f','p').$CI->notification->defaultFor('s','p').$CI->notification->defaultFor('t','p');
		else
			return $CI->notification->defaultFor(NULL,'c');
	}

	/**
	 * Returns true if the user prefers $preference.
	 *
	 * @param string|integer $preference : @todo
	 *
	 * @return boolean
	 */
	public function prefers($preference)
	{
		$CI = &get_instance();
		$CI->load->model('notification','notification',true);
		return $CI->notification->userWantsEmail($this->id, $preference);
	}

	/**
	 * Returns true if the user is interested in $product.
	 * This searches to see if the user is a user of $product.
	 *
	 * @param string $product : The product name
	 *
	 * @return boolean
	 */
	public function isInterestedIn($product)
	{
		$index = '_is_interested_in_'.$this->id.'_'.$product;
		if( !isset($this->_custom_vars[$index]) )
		{
			$this->db->where('user_id = '.$this->id);
			switch($product)
			{
			case 'freelance':
				$this->$index = $this->db->get('fr_users')->num_rows() > 0;
				break;
			case 'design':
				$this->$index = $this->db->get('dt_users')->num_rows() > 0;
				break;
			case 'video':
				$this->$index = $this->db->get('vt_users')->num_rows() > 0;
				break;
			case 'sound':
				$this->$index = $this->db->get('st_users')->num_rows() > 0;
				break;
			case 'idea':
				$this->$index = $this->db->get('it_users')->num_rows() > 0;
				break;
			}
			$this->_custom_vars[$index] = true;
		}
		return $this->$index;
	}

	/**
	 * Returns true if this user can message another user, $user.
	 *
	 * @param user object $user : Checking if we can message $user in the parameter
	 *
	 * @return boolean
	 */
	public function canMessage($user)
	{
		$index = 'can_message_'.$this->id.'_'.$user->id;
		if( !isset($this->_custom_vars[$index]) )
		{
			if( $this->isAdministrator() )
				$this->$index = true;
			elseif( !$this->loggedIn() )
				return false;
			else
			{ // Project owner can message designer, and designer can message project owner
				$this->$index = $this->db->select('dt_entries.designer_id')->from('dt_entries')->join('dt_projects','dt_projects.id = dt_entries.project_id')->where('(dt_projects.owner_id = '.$this->id.' AND dt_entries.designer_id = '.$user->id.') OR (dt_projects.owner_id = '.$user->id.' AND dt_entries.designer_id = '.$this->id.')')->get()->num_rows() > 0;
			}
			$this->_custom_vars[$index] = true;
		}
		return $this->$index;
	}

	/**
	 * Returns the credits the user has over a period of time.
	 *
	 * @param date $start_date : The start date of the credit records, used to set retrieval range.
	 * @param date $end_date : The end date of the credit records, used to set retrieval range.
	 * @param integer $limit : Limits the number of records returned. Default null.
	 * @param integer $funded : Filters the search to whether the payments are funded. Default null.
	 *
	 * @return array : stdClass (payments)
	 */
	public function credits($start_date, $end_date,$limit = NULL,$funded = NULL)
	{
		$start_date .=' 00:00:00';
		$end_date .=' 23:59:59';
		$index = '_credits_'.$this->id.'_'.$start_date.'_'.$end_date.'_'.$limit.'_'.$funded;
		if( !isset($this->_custom_vars[$index]) )
		{
			if( isset($funded) )
				$funded_string = 'AND payments.funded = '.$funded;
			else
				$funded_string = '';
			// CLIENT PART
			$assignments1 = '( SELECT payments.* FROM payments JOIN fr_assignments ON fr_assignments.id = payments.source_id JOIN fr_jobs ON fr_jobs.id = fr_assignments.job_id WHERE fr_jobs.owner_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['refund'].' ) '.$funded_string.' )';
			// PROVIDER PART
			$assignments2 = '( SELECT payments.* FROM payments JOIN fr_assignments ON fr_assignments.id = payments.source_id WHERE fr_assignments.provider_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['assignment'].' ) '.$funded_string.' )';

			$dt_projects = '( SELECT payments.* FROM payments JOIN dt_projects_winners ON dt_projects_winners.id = payments.source_id JOIN dt_entries ON dt_entries.id = dt_projects_winners.entry_id WHERE dt_entries.designer_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['design contest'].' OR payments.type = '.payment::$_TYPES['idea contest'] .' ) '.$funded_string.' )';

			$assignments2 = $assignments2.' UNION '.$dt_projects;
			$payment_methods = '( SELECT payments.* FROM payments JOIN payment_methods ON payment_methods.id = payments.source_id WHERE payment_methods.user_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['payment method'].' ) '.$funded_string.' )';

			$query = $assignments1.' UNION '.$assignments2.' UNION '.$payment_methods.' ORDER BY date ASC';
			if( isset($limit) )
				$query .=' LIMIT '.$limit;
			$this->_custom_vars[$index] = true;
			$this->$index = $this->db->query($query)->result();
		}
		return $this->$index;
	}

	/**
	 * Returns the total number of credits over a period of time.
	 *
	 * @param date $start_date : The start date of the credit records, used to set retrieval range.
	 * @param date $end_date : The end date of the credit records, used to set retrieval range.
	 * @param integer $funded : Filters the search to whether the payments are funded. Default null.
	 *
	 * @return integer|float
	 */
	public function totalCredits($start_date,$end_date,$funded = NULL)
	{
		$index = '_credit_'.$this->id.'_'.$start_date.'_'.$end_date.'_'.$funded;
		$name = $index.'_model';
		$total = 0;
		$CI = & get_instance();
		$CI->load->model('payment',$name,true);
		foreach( $this->credits($start_date,$end_date,NULL,$funded) as $credit )
		{
			$CI->$name->load($credit);
			$total += $CI->$name->amount($this);
		}
		return round($total,2);
	}

	/**
	 * Returns the total number of debits over a period of time.
	 *
	 * @param date $start_date : The start date of the credit records, used to set retrieval range.
	 * @param date $end_date : The end date of the credit records, used to set retrieval range.
	 * @param integer $funded : Filters the search to whether the payments are funded. Default null.
	 *
	 * @return integer|float
	 */
	public function totalDebits($start_date,$end_date,$funded = NULL)
	{
		$index = '_debit_'.$this->id.'_'.$start_date.'_'.$end_date.'_'.$funded;
		$name = $index.'_model';
		$total = 0;
		$CI = & get_instance();
		$CI->load->model('payment',$name,true);
		foreach( $this->debits($start_date,$end_date,$funded) as $debit )
		{
			$CI->$name->load($debit);
			$total += $CI->$name->amount($this);
		}
		return round($total,2);
	}

	/**
	 * Returns net amount user has spent (total spent - total refunded) across all sites
	 *
	 * @access public
	 * @return double
	 */
	public function totalSpent()
	{
		$index = '_total_spent_'.$this->id;
		if( !isset($this->_custom_vars[$index]) )
		{
			$name = $index.'_model';
			$CI = &get_instance();
			$CI->load->model('payment',$name,true);

			$freelance_payments = $this->db->select('payments.*')
                                   ->join('fr_assignments','fr_assignments.id = payments.source_id')
                                   ->join('fr_jobs','fr_jobs.id = fr_assignments.job_id')
                                   ->where('fr_jobs.owner_id = '.$this->id)
                                   ->where('( payments.type = '.payment::$_TYPES['assignment'].' OR payments.type = '.payment::$_TYPES['freelance final payment'].' )')
                                   ->get('payments')->result();

      $freelance_spent = 0;
      foreach ($freelance_payments as $freelance_payment)
      {
        $CI->$name->read($freelance_payment->id);
        $freelance_spent = $freelance_spent + $CI->$name->amount($this);
      }

			$freelance_refunds = $this->db->select('payments.*')
                                   ->join('fr_assignments','fr_assignments.id = payments.source_id')
                                   ->join('fr_jobs','fr_jobs.id = fr_assignments.job_id')
                                   ->where( array('fr_jobs.owner_id'=>$this->id,'payments.type'=>payment::$_TYPES['refund']) )
                                   ->get('payments')->result();
                                   
      $freelance_refunded = 0;
      foreach ($freelance_refunds as $freelance_refund)
      {
        $CI->$name->read($freelance_refund->id);
        $freelance_refunded = $freelance_refunded + $CI->$name->amount($this);
      }

      $project_payments = $this->db->select('payments.*')
                                  ->join('dt_projects','dt_projects.id = payments.source_id')
                                  ->where('dt_projects.owner_id = '.$this->id)
                                  ->where('( payments.type = '.payment::$_TYPES['design contest fee'].' OR payments.type = '.payment::$_TYPES['idea contest fee'].' )')
                                  ->get('payments')->result();
                                  
      $project_spent = 0;
      foreach ($project_payments as $project_payment)
      {
        $CI->$name->read($project_payment->id);
        $project_spent = $project_spent + $CI->$name->amount($this);
      }

      $this->$index = - ($freelance_spent + $project_spent - $freelance_refunded);
			$this->_custom_vars[$index] = true;
		}
		return $this->$index;
	}

	/**
	 * Returns net amount user has earned (total earned - total refunded) across all sites
	 *
	 * @access public
	 * @return double
	 */
	public function totalEarned()
	{
		$index = '_total_earned_'.$this->id;
		if( !isset($this->_custom_vars[$index]) )
		{
			$name = $index.'_model';
			$CI = &get_instance();
			$CI->load->model('payment',$name,true);

			$freelance_payments = $this->db->select('payments.id')
                                   ->join('fr_assignments','fr_assignments.id = payments.source_id')
                                   ->where( array('fr_assignments.provider_id'=>$this->id,'payments.type'=>payment::$_TYPES['assignment']) )
                                   ->get('payments')->result();

      $freelance_earned = 0;
      foreach ($freelance_payments as $freelance_payment)
      {
        $CI->$name->read($freelance_payment->id);
        $freelance_earned = $freelance_earned + $CI->$name->amount($this);
      }

			$freelance_refunds = $this->db->select('payments.id')
                                   ->join('fr_assignments','fr_assignments.id = payments.source_id')
                                   ->where( array('fr_assignments.provider_id'=>$this->id,'payments.type'=>payment::$_TYPES['refund']) )
                                   ->get('payments')->result();
                                   
      $freelance_refunded = 0;
      foreach ($freelance_refunds as $freelance_refund)
      {
        $CI->$name->read($freelance_refund->id);
        $freelance_refunded = $freelance_refunded + $CI->$name->amount($this);
      }

      $project_payments = $this->db->select('payments.id')
                                  ->join('dt_projects_winners','dt_projects_winners.id = payments.source_id')
                                  ->join('dt_entries','dt_entries.id = dt_projects_winners.entry_id')
                                  ->where('dt_entries.designer_id = '.$this->id)
                                  ->where('( payments.type = '.payment::$_TYPES['design contest'].' OR payments.type = '.payment::$_TYPES['idea contest'].' )')
                                  ->get('payments')->result();
                                  
      $project_earned = 0;
      foreach ($project_payments as $project_payment)
      {
        $CI->$name->read($project_payment->id);
        $project_earned = $project_earned + $CI->$name->amount($this);
      }

      $this->$index = $freelance_earned + $project_earned - $freelance_refunded;
			$this->_custom_vars[$index] = true;
		}
		return $this->$index;
	}

	/**
	 * Returns the debits the user has over a period of time.
	 *
	 * @param date $start_date : The start date of the debit records, used to set retrieval range.
	 * @param date $end_date : The end date of the debit records, used to set retrieval range.
	 * @param integer $funded : Filters the search to whether the payments are funded. Default null.
	 *
	 * @return array : stdClass (payments)
	 */
	public function debits($start_date, $end_date,$funded = NULL)
	{
		$start_date .=' 00:00:00';
		$end_date .=' 23:59:59';
		$index = '_debits_'.'_'.$start_date.'_'.$end_date.'_'.$funded;
		if( !isset($this->_custom_vars[$index]) )
		{
			if( isset($funded) )
				$funded_string = 'AND payments.funded = '.$funded;
			else
				$funded_string = '';
			// CLIENT PART
			$assignments1 = '( SELECT payments.* FROM payments JOIN fr_assignments ON fr_assignments.id = payments.source_id JOIN fr_jobs ON fr_jobs.id = fr_assignments.job_id WHERE fr_jobs.owner_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['assignment'].' ) '.$funded_string.' )';

			$dt_projects_fees = '( SELECT payments.* FROM payments JOIN dt_projects ON dt_projects.id = payments.source_id WHERE dt_projects.owner_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['design contest fee'].' OR payments.type = '.payment::$_TYPES['idea contest fee'].' ) '.$funded_string.' )';

			$assignments1 = $assignments1.' UNION '.$dt_projects_fees;
			// PROVIDER PART
			$assignments2 = '( SELECT payments.* FROM payments JOIN fr_assignments ON fr_assignments.id = payments.source_id WHERE fr_assignments.provider_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['refund'].' ) '.$funded_string.' )';

			$withdrawals = '( SELECT payments.* FROM payments JOIN withdrawals ON payments.source_id = withdrawals.id WHERE withdrawals.user_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND payments.type = '.payment::$_TYPES['withdrawal'].' '.$funded_string.' )';

			$query = $assignments1.' UNION '.$assignments2.' UNION '.$withdrawals.' ORDER BY date ASC';
			$this->_custom_vars[$index] = true;
			$this->$index = $this->db->query($query)->result();
		}
		return $this->$index;
	}

	/**
	 * @todo
	 *
	 * @param date $start_date
	 */
	public function fundDebits($start_date)
	{
		$index = '_financial_'.$this->id;
		$name = $index.'_model';
		$CI = &get_instance();
		$CI->load->model('payment',$name,true);
		foreach( $this->financials($start_date,date('Y-m-d H:i:s')) as $financial )
		{
			$CI->$name->load($financial);
			if( $CI->$name->amount($this) < 0 )
			{
				$CI->$name->funded = 1;
				$CI->$name->save();
			}
		}
	}

	/**
	 * Returns the oldest credit entry for this user. @todo is this correct, verify
	 *
	 * @return Payment Object
	 */
	public function lastCredit()
	{
		$index = '_last_credit_'.$this->id;
		if( !isset($this->_custom_vars[$index]) )
		{
			$name = $index.'_model';
			$CI = &get_instance();
			$CI->load->model('payment',$name,true);
			$credit = $this->credits($this->registration_date,date('Y-m-d H:i:s'),1,1);
			$this->_custom_vars[$index] = true;
			return $credit;
			if( count($credit) > 0 )
				$this->$index = $CI->$name->load($credit[0]);
			else
				$this->$index = $CI->$name;
		}
		return $this->$index;
	}

	/**
	 * determines whether user has rated the $object and $type
	 *
	 * @param mixed $object valid inputs are Assignment or ProjectWinner objects
	 * @param string $type valid inputs are 'user' and 'site'
	 * @access public
	 * @return boolean
	 */
	public function rated($object, $type = 'user', $site = NULL)
	{
		$index = '_rated_'.$type.'_'.$this->id.'_'.$object->id.'_'.$site;
		if( !isset($this->_custom_vars[$index]) )
		{
			if( $type == 'user' )
			{
				$CI = &get_instance();
				$CI->load->model('rating','rating',true);
				$this->$index = $CI->rating->rated($this->id, $object, $site);
			}
			elseif( $type == 'site' )
			{
				switch( get_class($object) )
				{
				case 'ProjectWinner':
					$projectWinner = $object;
					$this->$index = $this->db->from('site_ratings')->where( array('source_id'=>$projectWinner->id,'user_id'=>$this->id) )->get()->num_rows() > 0;
					break;
				}
			}
			$this->_custom_vars[$index] = true;
		}
		return $this->$index;
	}

	/**
	 * Get the average rating for this user.
	 *
	 * @return integer|float
	 */
	public function feedbackScore($userType)
	{
		if ($userType == 'client' or $userType == 'cl')
			return $this->rating_client;
		//return rating::clientAverage($this->id);
		elseif ($userType == 'provider' or $userType == 'pr')
			return $this->rating_provider;
		//return rating::providerAverage($this->id);
		else
			return 0;
	}

	/**
	 * Returns the user's rating summary separately for each criteria in an array.
	 * @param string $userType : client, provider, cl, pr
	 * @return array : stdClass (ratings)
	 */
	public function feedbackFull($userType)
	{
		$CI = &get_instance();
		$CI->load->model('rating','rating',true);
		if ($userType == 'client' or $userType == 'cl')
			return rating::clientRatings($this->id);
		elseif ($userType == 'provider' or $userType == 'pr')
			return rating::providerRatings($this->id);
		else
			return 0;
	}

	/**
	 * Returns all of the user's payment information over a period of time.
	 *
	 * @param date $start_date
	 * @param date $end_date
	 *
	 * @return array : stdClass (payment)
	 */
	public function financials($start_date,$end_date)
	{
		$start_date .=' 00:00:00';
		$end_date .=' 23:59:59';
		$index = '_financials_'.$start_date.'_'.$end_date.'_'.$this->id;
		if( !isset($this->_custom_vars[$index]) )
		{
			$name = $index.'_model';
			$CI = &get_instance();
			$CI->load->model('payment',$name,true);

			// Client part
			$assignments1 = '( SELECT payments.* FROM payments JOIN fr_assignments ON fr_assignments.id = payments.source_id JOIN fr_jobs ON fr_jobs.id = fr_assignments.job_id WHERE fr_jobs.owner_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['assignment'].' OR payments.type = '.payment::$_TYPES['refund'].' OR payments.type = '.payment::$_TYPES['freelance final payment'].' ) )';
			$dt_projects1 = '( SELECT payments.* FROM payments JOIN dt_projects ON dt_projects.id = payments.source_id WHERE dt_projects.owner_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['design contest fee'].' OR payments.type = '.payment::$_TYPES['idea contest fee'].' ) )';

			// Provider part
			$assignments2 = '( SELECT payments.* FROM payments JOIN fr_assignments ON fr_assignments.id = payments.source_id WHERE fr_assignments.provider_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['assignment'].' OR payments.type = '. payment::$_TYPES['refund'].' ) )';
			$dt_projects2 = '( SELECT payments.* FROM payments JOIN dt_projects_winners ON dt_projects_winners.id = payments.source_id JOIN dt_entries ON dt_entries.id = dt_projects_winners.entry_id WHERE dt_entries.designer_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['design contest'].' OR payments.type = '.payment::$_TYPES['idea contest'].' ) )';

			$withdrawals = '( SELECT payments.* FROM payments JOIN withdrawals ON payments.source_id = withdrawals.id WHERE withdrawals.user_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND payments.type = '.payment::$_TYPES['withdrawal'].' )';
			$payment_methods = '( SELECT payments.* FROM payments JOIN payment_methods ON payment_methods.id = payments.source_id WHERE payment_methods.user_id = '.$this->id.' AND payments.date >=\''.$start_date.'\' AND payments.date <=\''.$end_date.'\' AND ( payments.type = '.payment::$_TYPES['payment method'].' ) )';

			$query = $assignments1.' UNION '.$assignments2.' UNION '.$withdrawals.' UNION '.$payment_methods.' UNION '.$dt_projects1.' UNION '.$dt_projects2.' ORDER BY date DESC';
			$this->_custom_vars[$index] = true;
			$this->$index = $this->db->query($query)->result();
		}
		return $this->$index;
	}

	/**
	 * Grabs the relationship between this user and the auth_user. The parameter determines what kind of role the user is.
	 * @param string $role : The role of the user. Default 'provider'
	 * @return array $relationship : Holds an array for each of "previously contracted", "currently contracted" and "invited"
	 */
	public function relationship($role = 'provider')
	{
		if ($this->auth_user->loggedIn())
		{
      $index = '_relationship_'.$this->auth_user->id.'_'.$this->id.'_'.$role;
      if( !isset($this->_custom_vars[$index]) )
      {
        $this->load->model('candidate','candidate',true);
        if ($role == 'provider')
        {
          $owner_id = $this->auth_user->id;
          $provider_id = $this->id;
        }
        else if ($role == 'client')
        {
          $owner_id = $this->id;
          $provider_id = $this->auth_user->id;
        }

        $relationship = array();

        $relationship['previously_contracted'] = $this->db->select('fr_assignments.id as assignment_id, fr_jobs.title, fr_assignments.reason_id, fr_assignments.provider_id, fr_jobs.owner_id')
          ->join('fr_jobs','fr_jobs.id=fr_assignments.job_id')
          ->where('reason_id != 4') // 4 indicates rejected jobs
          ->where(array('fr_jobs.owner_id'=>$owner_id,'fr_assignments.provider_id'=>$provider_id))
          ->order_by('fr_assignments.start_date','desc')->get('fr_assignments')->result();

        $relationship['currently_contracted'] = $this->db->select('fr_assignments.id as assignment_id, fr_jobs.title, fr_assignments.reason_id, fr_assignments.provider_id, fr_jobs.owner_id')
          ->join('fr_jobs','fr_jobs.id=fr_assignments.job_id')
          ->where('reason_id IS NULL')->where(array('fr_jobs.owner_id'=>$owner_id,'fr_assignments.provider_id'=>$provider_id))
          ->join('fr_candidates','fr_candidates.job_id=fr_assignments.job_id AND fr_candidates.provider_id=fr_assignments.provider_id')
          ->where('fr_candidates.status != '.candidate::$_APP_STATUS['invited'])
          ->order_by('fr_assignments.start_date','desc')->group_by('fr_jobs.id')->get('fr_assignments')->result();

        $relationship['invited'] = $this->db->select('fr_jobs.title, fr_jobs.id as job_id, fr_candidates.provider_id, fr_jobs.owner_id')
          ->join('fr_jobs','fr_jobs.id=fr_candidates.job_id')
          ->where(array('fr_jobs.owner_id'=>$owner_id,'fr_candidates.provider_id'=>$provider_id,'fr_candidates.status'=>candidate::$_APP_STATUS['invited']))
          ->order_by('fr_candidates.activity_date','desc')->get('fr_candidates')->result();

        $this->$index = $relationship;
        $this->_custom_vars[$index] = true;
      }
      return $this->$index;
		}
	}

	public function hasRelationship($role = 'provider')
	{
		$relationship = $this->relationship($role);

		if( ( count($relationship['previously_contracted']) + count($relationship['currently_contracted']) + count($relationship['invited']) ) > 0 )
		{
			return true;
		}
		return false;
	}

	/**
	 * Searches for contractors, filtered by $condition.
	 *
	 * @param string $condition
	 * @param integer $page : Pagination purposes
	 *
	 * @return array : stdClass (users JOIN fr_users)
	 */
	public function contractors($condition, $subcategory, $page = NULL)
	{
		$index = '_contractors_'.$condition.'_'.$page;
		if( !isset($this->_custom_vars[$index]) )
		{
			if( is_numeric($page) )
				$this->db->limit( 20,($page - 1) * 20);
			$this->db->where('users_types.type = '.self::$_USER_TYPES['Provider']);
			if( !isNull($condition) )
				$this->db->where($condition,'',false);
			$this->db->where('search_accept',1); // select freelancers who meet the search acceptance criteria
      $subcategoryFilter = $this->prepareFilter($subcategory);
      $this->db->select('users.*,users_badges.badge_id')
				->join('users_subcategories','users_subcategories.user_id=users.id','left')
				->join('subcategories','subcategories.id=users_subcategories.subcategory_id','left')
				->join('categories','categories.id=subcategories.category_id','left')
				->join('users_skills','users_skills.user_id=users.id','left')
				->join('skills','skills.id=users_skills.skill_id','left')
				->join('users_badges','users_badges.user_id=users.id','left')
				->join('users_types','users_types.user_id=users.id')
				->where('(users_badges.badge_id IS NULL OR users_badges.badge_id = 1)')
				->group_by('users.id');
      if ($subcategory)
        $this->db->order_by('(subcategories.id in ('.$subcategoryFilter.'))','desc');
			$this->$index = $this->db
        ->order_by('users_badges.badge_id','desc')
        ->order_by('users.rating_weight_provider','desc')
        ->get('users')->result();
			// joining on users_badges only happens here because the information is needed for ordering the results
			// in numberOfContractors() order is not an issue so its query is not joined on users_badges
			$this->_custom_vars[$index] = true;
		}
		return $this->$index;
	}

	/**
	 * Returns the number of contractors, filtered by $conditions
	 *
	 * @param string $conditions
	 *
	 * @return integer
	 */
	public function numberOfContractors($condition)
	{
		$index = '_number_of_contractors_'.$condition;
		if( !isset($this->_custom_vars[$index]) )
		{
			$this->db->where('users_types.type = '.self::$_USER_TYPES['Provider']);
			if( !isNull($condition) )
				$this->db->where($condition,'',false);
			$this->db->where('search_accept',1); // select freelancers who meet the search acceptance criteria
			$this->$index =
				$this->db->select('count(distinct users.id) as num')
				->from('users')
				->join('users_subcategories','users_subcategories.user_id=users.id','left')
				->join('subcategories','subcategories.id=users_subcategories.subcategory_id','left')
				->join('categories','categories.id=subcategories.category_id','left')
				->join('users_skills','users_skills.user_id=users.id','left')
				->join('users_types','users_types.user_id=users.id')
				->join('skills','skills.id=users_skills.skill_id','left')->get()->row()->num;
			$this->_custom_vars[$index] = true;
		}
		return $this->$index;
	}

	/**
	 * Replaces the user's previously listed subcategories with the subcategories in $subcategories
	 *
	 * @param array $subcategories : Integer; a list of subcategory_ids
	 */
	public function saveSubcategories($subcategories)
	{
		$this->db->delete('users_subcategories','user_id = '.$this->id);
		foreach($subcategories as $subcategory)
			$this->db->insert('users_subcategories',array('user_id'=>$this->id,'subcategory_id'=>$subcategory));
	}

	/**
	 * Return the user's skill, where the skill has $skillId.
	 *
	 * @param integer $skillId : The skill id of the skill to be returned
	 *
	 * @return stdClass (skills)
	 */
	public function getSkill($skillId)
	{
		$query = "
			SELECT skills.name, users_skills.level, users_skills.experience, users_skills.last_used, users_skills.description
			FROM users_skills left outer join skills on skills.id=users_skills.skill_id
			WHERE skills.id = $skillId and users_skills.user_id = ".$this->id;
		return $this->db->query($query)->row();
	}

	/**
	 * Saves $skill into users_skills for the user.
	 *
	 * @param string $skill : The name of the skill
	 * @param array $data : Array of data from the users_skills table
	 */
	public function saveSkill($skill, $data)
	{
		$index = '_skill_'.$this->id;
		$name = $index.'_model';
		$CI = &get_instance();
		$CI->load->model('skill',$name,true);
		$CI->$name->readByName($skill);
		if( !$CI->$name->exists() )
		{
			$CI->$name->name = $skill;
			$CI->$name->save();
		}
		$data['user_id'] = $this->id;
		$data['skill_id'] = $CI->$name->id;
		$this->db->delete('users_skills','user_id = '.$this->id.' AND skill_id = '.$CI->$name->id);
		$this->db->insert('users_skills',$data);

	}

	/**
	 * Activates the user using the user_name and id. Returns 'false' on failure.
	 *
	 * @param string $info : String of information, delimited by '.' and should contain user_name and id.
	 *
	 * @return boolean
	 */
	public function activate($info)
	{
		$info = explode('.',$info);
		$user_name = $info[0];

		if( count($info) == 2 )
		{
			$id = $info[1];
			$this->read($id);
			if( $this->exists() and md5($this->user_name) == $user_name )
			{
				$this->confirmed = 1;
				$this->save();

				return true;
			}
		}
		return false;
	}

	/**
	 * Set up conditions with username, pass and make sure the account is activated.
	 * Run a query against the db and if the user is found, populate and return 'true'.
	 *
	 * @param string $username
	 * @param string $password
	 *
	 * @return boolean
	 */
	public function authenticate($username,$password)
	{
		$conditions['user_name'] = $username;
		$conditions['password'] = md5($password);

		$query = $this->db->get_where($this->_table,$conditions);

		if( $query->num_rows() == 1)
		{

			$this->populate( $query->row_array() );
			return true;
		}
		else
		{
			$query = $this->db->get_where($this->_table, array('user_name'=>$username));
			if( $query->num_rows() == 1 )
				$this->_login_error = self::$_LOGIN_ERRORS['invalid password'];
			else
			{
				$query = $this->db->get_where($this->_table, array('user_name'=>$username));
				if( $query->num_rows() == 0 )
					$this->_login_error = self::$_LOGIN_ERRORS['invalid username'];
			}
		}

		return false;
	}

	/**
	 * @todo
	 *
	 * @return integer|null
	 */
	public function loginError()
	{
		if( !isset($this->_login_error) )
			$this->_login_error = NULL;
		return $this->_login_error;
	}

	/**
	 * Reads all db attributes using the provided unique username
	 *
	 * @param string $username
	 * @access public
	 * @return boolean returns true if the user could be read, false otherwise
	 */
	public function readFromUsername($username)
	{
		$conditions['user_name'] = $username;

		$query = $this->db->get_where($this->_table,$conditions);

		if( $query->num_rows() == 1)
		{
			$this->populate( $query->row_array() );
			return true;
		}

		return false;
	}

	/**
	 * Returns path to the user's avatar or gravatar
	 *
	 * @param string $avatar_type useful values are NULL or 'Hiretheworld'
	 * @access public
	 * @return string if $avatar_type is 'Hiretheworld', returns path to local
	 *		avatar; if $avatar_type is NULL, returns path either to local avatar
	 *		or gravatar depending on user's preference; if $avatar_type is anything
	 *		else, returns path to gravatar
	 */
	public function avatar($avatar_type = NULL)
	{
		$CI = &get_instance();
		$pic = 'https://s3.amazonaws.com/'.$CI->config->item('container_bucket').'/avatars/'.$this->id.'.png?'.time();

		if( is_null($avatar_type) ) $avatar_type = $this->avatar_type;

		if( $avatar_type == self::$_AVATAR_TYPES['Hiretheworld'] )
			return $pic;
		else
			return 'https://secure.gravatar.com/avatar/'.md5( strtolower($this->email_address) ).'?d=mm';
	}

	/**
	 * returns user's address with optional date paramater
	 *
	 * @param string $date date at which we want the user's address. An address
	 *		is stored with a datestamp when it is changed. By default $date is now.
	 * @access public
	 * @return string
	 */
	public function address($date = NULL)
	{
		$CI = &get_instance();
		$CI->load->model('address','address',true);
		$CI->address->readForUser($this->id);
		return $CI->address;
	}

	/**
	 * Returns the subcategories the user belongs to.
	 * If $category is set, the subcategories must belong to $category to be returned.
	 *
	 * @param category object $category
	 *
	 * @return array : stdClass (subcategories)
	 */
	public function subcategories($category=NULL)
	{
		if( isset($category) )
			$this->db->where('subcategories.category_id = '.$category->id);
		$this->_subcategories = $this->db->select('subcategories.*')->join('users_subcategories','users_subcategories.subcategory_id = subcategories.id')->where('users_subcategories.user_id = '.$this->id)->get('subcategories')->result();
		$this->_custom_vars['_subcategories'] = true;
		return $this->_subcategories;
	}

	/**
	 * saves the user's interests into the users table
	 */
	public function saveInterests()
	{
		if( $this->db->where('users.id = '.$this->id)->get('users')->num_rows() == 1 )
			$this->db->update('users',array('role_id'=>$this->role_id,'hourly_rate'=>$this->hourly_rate,'availability'=>$this->availability,'title'=>$this->title,'description'=>$this->description),array('id'=>$this->id));
		else
			$this->db->insert('users',array('id'=>$this->id,'role_id'=>$this->role_id,'hourly_rate'=>$this->hourly_rate,'availability'=>$this->availability,'title'=>$this->title,'description'=>$this->description));
	}

	/**
	 * returns an instance of the role model object for the user's role
	 *
	 * @return object
	 */
	public function role()
	{
		$index = '_role_'.$this->role_id;
		if( !isset($this->_custom_vars[$index]) )
		{
			$name = $index.'_model';
			$CI = &get_instance();
			$CI->load->model('role',$name,true);
			$CI->$name->read($this->role_id);
			$this->_custom_vars[$index] = true;
			$this->$index = $CI->$name;
		}
		return $this->$index;
	}

	/**
	 * returns user's profile completeness index (0..1)
	 *
	 * A user's profile completeness is calculated based on rules defined in Feature #1073 (first defined in #607).
	 *
	 * @access public
	 * @return integer
	 */
	public function profileCompleteness()
	{
		$categoryCnt = count($this->categories());
		$skillsCnt = count($this->skills());
		$employmentCnt = count($this->employments());
		$educationCnt = count($this->education());
		$availability = $this->db->get_where( 'users', array('id'=>$this->id,'availability'=>NULL) )->num_rows();
		$title = $this->db->get_where( 'users', array('id'=>$this->id,'title'=>NULL) )->num_rows();
		$role = $this->db->get_where( 'users', array('id'=>$this->id,'role_id'=>NULL) )->num_rows();
		$about = $this->db->get_where( 'users', array('id'=>$this->id,'description'=>NULL) )->num_rows();
		$hourlyRate = $this->db->get_where( 'users', array('id'=>$this->id,'hourly_rate'=>NULL) )->num_rows();
		$english = $this->db->get_where( 'users', array('id'=>$this->id,'english_lvl'=>NULL) )->num_rows();
		$portfolioCnt = count($this->portfolio());

		$rate = .2; // start at 20% once they have verified emails etc
		$rate += ($categoryCnt > 0)?0.05:0;
		$rate += ($skillsCnt > 2)?0.15:$skillsCnt*0.05;
		$rate += ($employmentCnt > 1)?0.1:$employmentCnt*0.05;
		$rate += ($educationCnt > 0)?0.05:0;
		$rate += ($availability == 0)?0.05:0;
		$rate += ($title == 0)?0.05:0;
		$rate += ($role == 0)?0.05:0;
		$rate += ($about == 0)?0.05:0;
		$rate += ($hourlyRate == 0)?0.05:0;
		$rate += ($english == 0)?0.05:0;
		$rate += ($portfolioCnt > 2)?0.15:$portfolioCnt*0.05;

		return $rate;
	}

	/**
	 * Returns 'true' if the profile category given in the argument is completed.
	 * Default returns false.
	 *
	 * @param $profile : Default null, takes values 'categories','skills','employment','education','portfolio',...
	 *
	 * @return boolean
	 */
	public function profileSectionComplete($profile = null)
	{
		switch ($profile)
		{
		case 'categories':
			return ( count($this->categories()) > 0 );
		case 'skills':
			return ( count($this->skills()) > 2 );
		case 'employment':
			return ( count($this->employments()) > 1 );
		case 'education':
			return ( count($this->education()) > 0 );
		case 'availability':
			return ( $this->db->get_where( 'users', array('id'=>$this->id,'availability'=>NULL) )->num_rows() == 0 );
		case 'title':
			return ( $this->db->get_where( 'users', array('id'=>$this->id,'title'=>NULL) )->num_rows() == 0 );
		case 'role':
			return ( $this->db->get_where( 'users', array('id'=>$this->id,'role_id'=>NULL) )->num_rows() == 0 );
		case 'about':
			return ( $this->db->get_where( 'users', array('id'=>$this->id,'description'=>NULL) )->num_rows() == 0 );
		case 'hourlyRate':
			return ( $this->db->get_where( 'users', array('id'=>$this->id,'hourly_rate'=>NULL) )->num_rows() == 0 );
		case 'english':
			return ( $this->db->get_where( 'users', array('id'=>$this->id,'english_lvl'=>NULL) )->num_rows() == 0 );
		case 'portfolio':
			return ( count($this->portfolio()) > 2 );
		default:
			return false;
		}
	}

	/**
	 * Returns 'true' if user has filled out the minimum profile items, for search, as defined in Feature #1073.
	 *
	 * @return boolean
	 */
	public function minProfileCompleteness()
	{
		return( (count($this->skills()) > 0)
				and (count($this->education()) > 0)
				and (count($this->employments()) > 0) );
	}

	/**
	 * Returns 'true' if user has filled out all the preferences.
	 *
	 * @return boolean
	 */
	public function preferencesCompleteness()
	{
		return( !empty($this->title)
        and !empty($this->role_id)
        and !empty($this->availability)
        and !empty($this->hourly_rate)
        and !empty($this->description)
        and !empty($this->english_lvl) );
	}

	/**
	 * Updates the user's search acceptance flag in the 'users' table:
	 * 1 means can be searched; 0 means cannot be sesarched
	 *
	 * search_accept is for the purpose of filtering out, in search, freelancers who don't meet
	 * the search acceptance criteria as defined in Feature #1073
	 */
	public function searchAcceptance()
	{
		if( ($this->minProfileCompleteness()) and ($this->preferencesCompleteness()) )
			$this->db->update( 'users', array('search_accept'=>1), array('id'=>$this->id) );
		else
			$this->db->update( 'users', array('search_accept'=>0), array('id'=>$this->id) );
	}

	/**
	 * returns list of skills of user; can be optionally filtered by category
	 *
	 * @todo implement multiton properly with separate instances for defined categories
	 *
	 * @param mixed $category
	 * @access public
	 * @return array
	 */
	public function skills($category=NULL)
	{
		if( isset($category) and $category->exists() )
			$this->db->where('skills.category_id = '.$category->id);
		elseif( isset($category) )
			$this->db->where('skills.category_id IS NULL');
		$this->_skills = $this->db->select('skills.*,users_skills.*')->join('users_skills','users_skills.skill_id = skills.id')->where('users_skills.user_id = '.$this->id)->get('skills')->result();
		$this->_custom_vars['_skills'] = true;
		return $this->_skills;
	}

	/**
	 * Returns all the employment records the user is employed at.
	 *
	 * @return array : stdClass (fr_users_employments)
	 */
	public function employments()
	{
		if( !isset($this->_custom_vars['_employments']) )
		{
			$this->_employments = $this->db->where('user_id = '.$this->id)->get('fr_users_employments')->result();
			$this->_custom_vars['_employments'] = true;
		}
		return $this->_employments;
	}

	/**
	 * Returns all the education records of the user.
	 *
	 * @return array : stdClass (fr_users_education)
	 */
	public function education()
	{
		if( !isset($this->_custom_vars['_education']) )
		{
			$this->_education = $this->db->where('user_id = '.$this->id)->get('fr_users_education')->result();
			$this->_custom_vars['_education'] = true;
		}
		return $this->_education;
	}

	/**
	 * Returns all the portfolio records of the user.
	 *
	 * @return array : stdClass (portfolio)
	 */
	public function portfolio()
	{
		if( !isset($this->_custom_vars['_portfolio']) )
		{
			$this->_portfolio = $this->db->where('user_id = '.$this->id)->get('portfolio')->result();
			$this->_custom_vars['_portfolio'] = true;
		}
		return $this->_portfolio;
	}

	/**
	 * Deletes $skill from the list of skills the user has.
	 *
	 * @param skill object $skill
	 */
	public function deleteSkill($skill)
	{
		$this->db->delete('users_skills','user_id = '.$this->id.' AND skill_id = '.$skill->id);
	}

	/**
	 * Returns the categories this user belongs in.
	 * The result will be through joining on 'subcategories' if $type is 'subcategories'.
	 * Otherwise result will be through joining on 'skills'.
	 *
	 * @param string $type : Default 'subcategory'.
	 *
	 * @return array : stdClass (categories)
	 */
	public function categories($type='subcategory')
	{
		if( !isset($this->_custom_vars['_categories']) or !isset($this->_custom_vars['_categories_type']) or $this->_custom_vars['_categories_type'] != $type )
		{
			if( $type == 'subcategory' )
				$this->_categories = $this->db->select('categories.*')->join('subcategories','subcategories.category_id=categories.id')->join('users_subcategories','users_subcategories.subcategory_id = subcategories.id')->where('users_subcategories.user_id = '.$this->id)->group_by('categories.id')->get('categories')->result();
			else
				$this->_categories = $this->db->select('categories.*')->join('skills','skills.category_id=categories.id')->join('users_skills','users_skills.skill_id = skills.id')->where('users_skills.user_id = '.$this->id)->group_by('categories.id')->get('categories')->result();
			$this->_custom_vars['_categories'] = true;
			$this->_custom_vars['_categories_type'] = $type;
		}
		return $this->_categories;
	}

	/**
	 * Returns 'true' if the user has $object. Currently, $object has to be a subcategory object.
	 * Returns 'false' if $object is not a subcategory object.
	 *
	 * @param object $object : The code currently supports the case where $object's class is 'subcategory'
	 *
	 * @return boolean
	 */
	public function has($object)
	{
		switch( strtolower(get_class($object)) )
		{
		case 'subcategory':
			return $this->db->where('subcategory_id = '.$object->id.' AND user_id = '.$this->id)->get('users_subcategories')->num_rows() == 1;
			break;
		default:
			return false;
			break;
		}

	}

	/**
	 * Returns the number of new (unread and undeleted) messages the user has received.
	 *
	 * @return integer
	 */
	public function newMessages()
	{
		$query = '
			SELECT count(id) as number
			FROM messages
			WHERE `receiver_id` = ?
			AND `read` = ?
			AND `receiver_deleted` = ?';

		$result = $this->db->query( $query, array($this->id, '0','0') );
		return $result->row()->number;
	}

	/**
	 * Returns the number of new (unread and undeleted) notifications the user has received.
	 *
	 * @return integer
	 */
	public function newNotifications()
	{
		$query = '
			SELECT count(id) as number
			FROM notifications
			WHERE `user_id` = ?
			AND `read` = ?
			AND `deleted` = ?';

		$result = $this->db->query( $query, array($this->id, '0','0') );
		return $result->row()->number;
	}

	/**
	 * Return 'true' if the user sent $message (sender_id matches the user).
	 *
	 * @param message object $message
	 *
	 * @return boolean
	 */
	public function sent($message)
	{
		return $message->sender_id == $this->id;
	}

	/**
	 * Return 'true' if the user received message, if the object is a message (receiver_id matches the user)
	 *
	 * @param object message $message
	 *
	 * @return boolean
	 */
	public function received($message)
	{
		return $message->receiver_id == $this->id;
	}

	/**
	 * Return 'true' if the user should get credited for the transaction
	 *
	 * @param payment object $payment
	 *
	 * @return boolean
	 */
	public function getsCreditedFor($payment)
	{
		$source = $payment->source();
		if( $payment->is('assignment') or $payment->is('freelance final payment') )
			return $this->id == $source->provider_id;
		elseif( $payment->is('refund') )
			return $this->id == $source->job()->owner_id;
		elseif( $payment->is('payment method') )
			return true;
		elseif( $payment->is('withdrawal') )
			return false;
		elseif( $payment->is('design contest') or $payment->is('idea contest') )
			return $this->id == $source->entry()->designer_id;
		elseif( $payment->is('design contest fee') or $payment->is('idea contest fee'))
			return false;
	}

	/**
	 * Return 'true' if the user should get debited for the transaction
	 *
	 * @param payment object $payment
	 *
	 * @return boolean
	 */
	public function getsDebitedFor($payment)
	{
		$source = $payment->source();
		if( $payment->is('assignment') or $payment->is('freelance final payment') )
			return $this->id == $source->job()->owner_id;
		elseif( $payment->is('refund') )
			return $this->id == $source->provider_id;
		elseif( $payment->is('payment method') )
			return false;
		elseif( $payment->is('withdrawal') )
			return true;
		elseif( $payment->is('design contest') or $payment->is('idea contest') )
			return false;
		elseif( $payment->is('design contest fee') or $payment->is('idea contest fee') )
			return $this->id == $source->owner_id;
	}



	/**
	 * Returns the user's user_name, trimmed to five characters with "..." appended.
	 *
	 * @return string $user_name
	 */
	public function trimmedUsername()
	{
		$user_name = explode(' ',$this->user_name);
		$user_name = $user_name[0];
		if(strlen($user_name) > 6 )
		{
			$user_name = substr($user_name,0,5);
			$user_name .= '...';
		}
		return $user_name;

	}

	/**
	 * Return 'true' if the user is a provider.
	 *
	 * @return boolean
	 */
	public function isProvider()
	{
		return ( $this->user_type_id == self::$_USER_TYPES['Provider'] ) or ( $this->user_type_id== self::$_USER_TYPES['Moderator']) or ( $this->user_type_id== self::$_USER_TYPES['Administrator'] );
	}

	/**
	 * Return 'true' if the user is a client.
	 *
	 * @return boolean
	 */
	public function isClient()
	{
		return ( $this->user_type_id== self::$_USER_TYPES['Client'] ) or ( $this->user_type_id== self::$_USER_TYPES['Administrator'] );
	}

	/**
	 * Return 'true' if the user is an administrator.
	 *
	 * @return boolean
	 */
	public function isAdministrator()
	{
		return ( $this->user_type_id== self::$_USER_TYPES['Administrator'] );
	}

	/**
	 * Return 'true' if the user is a moderator.
	 *
	 * @return boolean
	 */
	public function isModerator()
	{
		return ( $this->user_type_id== self::$_USER_TYPES['Moderator'] or $this->user_type_id== self::$_USER_TYPES['Administrator']);
	}

	/**
	 * Returns 'true' if the user exists in the database. @todo any CodeIgniter properties?
	 *
	 * @return boolean
	 */
	public function loggedIn()
	{
		return $this->exists();
	}

	/**
	 * Returns 'true' if the user has the role activated for them
	 *
	 * @param type integer|string
	 *
	 * @return boolean
	 */
	public function hasRole($type)
	{
		if( !is_numeric($type) )
			$type = self::$_USER_TYPES[ucfirst($type)];
		$index = '_has_role_'.$this->id.'_'.$type;
		if( !isset( $this->_custom_vars[$index] ) )
		{
			$this->$index = $this->db->where( array('type'=>$type,'user_id'=>$this->id) )->get('users_types')->num_rows();
			$this->_custom_vars[$index] = true;
		}
		return $this->$index;
	}

	/**
	 * Returns 'true' if this user owns $object. Object may be of classes 'Job','PaymentMethod','Project','Entry','Comment','Payment' or 'Candidate'.
	 * If $object is 'Comment', return 'true' if the user is a moderator.
	 * If $object is any of the other listed classes, return 'true' if user is an administrator.
	 * If $object is 'Payment', its type has to be 'assignment' or 'design contest fee' or it will return 'false'.
	 * Otherwise, return 'false'.
	 *
	 * @param mixed object $object : 'Job','PaymentMethod','Project','Entry','Comment','Payment' or 'Candidate'
	 *
	 * @return boolean
	 */
	public function owns($object)
	{
		if( !$this->loggedIn() )
			return false;

		switch ( get_class($object) )
		{
		case 'Job':
			return ( $this->id == $object->owner_id ) or ( $this->isAdministrator() );
			break;
		case 'PaymentMethod':
			return ( $this->id == $object->user_id ) or ( $this->isAdministrator() );
			break;
		case 'Project':
			return ( $this->id == $object->owner_id ) or ( $this->isAdministrator() );
			break;
		case 'Entry':
			return ( $this->id == $object->designer_id ) or ( $this->isAdministrator() );
			break;
		case 'Comment':
			return ( $this->id == $object->user_id ) or ( $this->isModerator() );
			break;
		case 'Payment':
			$ci = &get_instance();
			$ci->load->model('payment','payment',true);
			if( $object->is(payment::$_TYPES['assignment']) or $object->is(payment::$_TYPES['freelance final payment']) )
				return ( $object->source()->job()->owner()->id == $this->id ) or ( $this->isAdministrator() );
			elseif( $object->is(payment::$_TYPES['design contest fee']) or $object->is('idea contest fee') )
				return ( $object->source()->owner()->id == $this->id ) or ( $this->isAdministrator() );
			else
				return false;
			break;
		case 'Candidate':
			return ( $object->provider_id == $this->id );
			break;
		case 'VT_Contest':
			return ( $this->id == $object->user_id ) or ( $this->isAdministrator() );
			break;
		case 'Address':
			return ( $this->id == $object->user_id ) or ( $this->isAdministrator() );
			break;
		default:
			return false;
			break;
		}
	}

	/**
	 * Returns 'true' if the user has completed the section $section.
	 * Currently $section can be 'registration', 'company', 'contact', or 'interests'.
	 *
	 * @param string $section
	 *
	 * @return boolean
	 */
	public function hasCompleted($section)
	{
		switch($section)
		{
		case 'registration':
			if( $this->isAdministrator() )
				return true;
			elseif( $this->isClient() )
				return $this->confirmed and $this->hasCompleted('company');
			elseif( $this->isProvider() )
			{
				/*if( $this->isInterestedIn('freelance') )
					return $this->confirmed and $this->hasCompleted('contact') and $this->hasCompleted('interests');
				else*/
					return $this->confirmed and $this->hasCompleted('contact');
			}
			break;
		case 'email':
			return $this->confirmed;
			break;
		case 'company':
			return $this->address()->exists();
			break;
		case 'contact':
			// uncommented if statement below since non-freelancers can fill out their preferences too
			//if ($this->isInterestedIn('freelance'))
			return ($this->address()->exists()
				and $this->db->where('id = '.$this->id)->where('first_name is not null')->get('users')->num_rows() > 0);
			break;
		case 'interests':
			return $this->db->where(array('user_id'=>$this->id))->get('users_subcategories')->num_rows() > 0;
			break;
		}
	}

	/**
	 * Creates an avatar for the user using the file with the filename $original.
	 *
	 * @param string $original : The filename of the image
	 */
	public function createAvatar($original)
	{
		$CI = &get_instance();
		$CI->load->library('s3');
		$CI->load->library('image_lib');
		$CI->load->helper('file');

		$config['image_library'] = 'gd2';
		$config['quality'] = 85;
		$config['source_image'] = $original;
		$config['maintain_ratio'] = FALSE;
		$config['width'] = 80;
		$config['height'] = 80;
		$CI->image_lib->clear();
		$CI->image_lib->initialize($config);
		$CI->image_lib->resize();
		$CI->image_lib->convert('png');
		$contents = file_get_contents($original);
		$fileType = get_mime_by_extension($original);
		if( $CI->s3->putObject($this->id.'.png',$contents, 'avatars', 'public-read', $fileType, NULL, true) )
		{
			unlink($original);
		}
	}

	/**
	 * Adds a payment method $params. @todo
	 *
	 * @param mixed $params : Can be string or array
	 *
	 * @return boolean
	 */
	public function addPaymentMethod($params)
	{
		$index = '_paymentMethod_'.$this->id;
		$name = $index.'_model';
		$CI = &get_instance();
		$CI->load->model('paymentmethod',$name,true);
		switch( $params )
		{
		case 'paypal':
			$CI->$name->type = paymentMethod::getTypeByCode('PP');
			$CI->$name->user_id = $this->id;
			$CI->$name->date = date('Y-m-d H:i:s');
			$CI->$name->status = paymentMethod::$_STATUSES['disabled'];
			$CI->$name->verification_amount = -1;
			$CI->$name->primary = 0;
			$CI->$name->save();
			return $CI->$name;
			break;
		case 'unknown':
			$CI->$name->type = paymentMethod::getTypeByCode('UN');
			$CI->$name->user_id = $this->id;
			$CI->$name->date = date('Y-m-d H:i:s');
			$CI->$name->status = paymentMethod::$_STATUSES['disabled'];
			$CI->$name->verification_amount = -1;
			$CI->$name->primary = 0;
			$CI->$name->save();
			return $CI->$name;
			break;
		default:
			$CI->load->library('beanstream');
			$CI->beanstream->populate($params);
			$result = $CI->beanstream->createProfile();
			if( $result['responseCode'] == '1')
			{
				$CI->$name->type = paymentMethod::getTypeByCode( $result['cardType'] );
				$CI->$name->identifier = paymentmethod::extractIdentifier( $result['trnCardNumber'] );
				$CI->$name->code = $result['customerCode'];
				$CI->$name->user_id = $this->id;
				if( array_key_exists('trnDate',$result) )
					$CI->$name->date = date( 'Y-m-d H:i:s',strtotime($result['trnDate']) );
				else
					$CI->$name->date = date( 'Y-m-d H:i:s' );
				$CI->$name->status = 1;
				$CI->$name->verification_amount = -1;
				$CI->$name->primary = 0;
				$CI->$name->save();
				return $CI->$name;
			}
			else
				return false;
			break;
		}
	}

	/**
	 * @todo
	 *
	 * @param boolean $allow_nulls
	 *
	 * @return array $values
	 */
	public function values($allow_nulls = false)
	{
		$values = parent::values($allow_nulls, array_keys(get_class_vars( 'HTW_User' )));
		unset($values['notifications']);
		return $values;
	}

	public function values_candidate($allow_nulls = false)
	{
		$values = parent::values($allow_nulls);
		unset($values['notifications']);
		return $values;
	}

	public function isActive()
	{
		$index = '_is_active_'.$this->id;
		if( !isset($this->_custom_vars[$index]) )
		{
			$this->$index = $this->totalCredits($this->registration_date,$this->last_active) > 0;
			$this->_custom_vars[$index] = true;
		}
		return $this->$index;
	}

	public function setType($type)
	{
		if ($this->user_type_id == 3) {
			return;
		}
		if (isset(htw_user::$_USER_TYPES[$type])) $type = htw_user::$_USER_TYPES[$type];
		elseif (!in_array($type, htw_user::$_USER_TYPES)) return;
		$this->user_type_id = $type;
		$this->save();
		$this->addType($type);
	}

	public function addType($type)
	{
		if (isset(htw_user::$_USER_TYPES[$type])) $type = htw_user::$_USER_TYPES[$type];
		elseif (!in_array($type, htw_user::$_USER_TYPES)) return;
		if( !$this->hasRole($type) )
			$this->db->insert('users_types',array('user_id'=>$this->id,'type'=>$type));
	}

	/**
	 * Saves the last project created by this user.
	 * Is being used with employer's bypass to redirect the user back to the last
	 * created contest's brief after the email confirmation
	 *
	 * @param {integer} $projectId : contest ID. Set $projectId to '' to clear the redirection
	 */
	function saveLastProject($projectId = '', $projectSite = '')
	{
		$this->db->update('users',array('last_project'=>$projectId, 'last_project_site' => $projectSite),array('id'=>$this->id));
	}

	/**
	 * Returns a sorted list of users; includes a first_char column to allow easy segmentation by letter
	 *
	 * @access public
	 * @return array
	 */
	public function getUsersList() {
		return $this->db->query('select id, coalesce(nullif(user_name, \'\'), \'NULL\') as user_name, coalesce(nullif(first_name, \'\'), \'NULL\') as first_name, coalesce(nullif(last_name, \'\'), \'NULL\') as last_name, coalesce(nullif(left(lcase(user_name), 1), \'\'), \'NULL\') as first_char from users order by first_char, user_name;')->result_array();
	}

	/**
	 * Returns '1' if the user has the HTW approval badge. Returns '0' otherwise.
	 * @return integer
	 */
	function htwApproved()
	{
		return $this->getBadge(1); // id #1 is the approval badge
	}

	/**
	 * Returns the badge object if the user has it. Returns null if user does not have badge.
	 * @param integer $badge_id
	 * @return badge object
	 */
	function getBadge($badge_id)
	{
		if (count( $this->db->select('users_badges.badge_id')->from('users_badges')->where(array('user_id'=>$this->id, 'badge_id'=>$badge_id))->limit(1)->get()->row() ))
		{
			$this->load->model('badge','badge',true);
			$this->badge->read($badge_id);
			return $this->badge;
		}
		else
		{
			return null;
		}
	}

  /**
   * returns the number of design contests which a user has won
   *
   * @return integer
   */
  public function numberOfTourneysWon()
  {
    $index = '_number_of_tourneys_won_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $this->db->select('count(distinct dt_projects.id) as nom')->from('dt_projects_winners')->join('dt_entries','dt_entries.id=dt_projects_winners.entry_id')->join('dt_projects','dt_projects.id=dt_projects_winners.project_id')->where( array('dt_entries.designer_id'=>$this->id) )->get()->row()->nom;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }
  
  /** Returns the connection tokens for the user ( facebook or twitter tokens ).
    * @param string $type
    * @return $tokens string
    */

  function token($type)
  {
    $index = '_tokens_'.$this->id.'_'.$type;
    if( !isset($this->_custom_vars[$index]) )
    {
      $type = self::$_TOKEN_TYPES[$type];
      $this->_custom_vars[$index] = $this->db->select('*')
        ->where( 'user_id',$this->id )
        ->where( 'type',$type )
        ->get('users_tokens')
        ->row();
    }
    return $this->_custom_vars[$index];
  }

  /** Returns true if the user has a token for facebook or twitter.
    * @param string $type
    * @return boolean
    */

  function isConnected($type)
  {
    if( $type == 'twitter' )
    {
      $type = 'twitter_oauth';
    }
    return count( $this->token($type) ) > 0;
  }

	public function getActivities($usertype = null)
	{
    if ( !isset($usertype) )
    {
      if ($this->isClient())
      {
        $usertype = "Client";
      }
      else if ($this->isProvider())
      {
        $usertype = "Provider";
      }
    }

		$index = '_activities_'.$this->id;
		if( $usertype == "Client" and !isset($this->_custom_vars[$index."_Client"]) )
		{
      $index = $index.'_'.$usertype;
			$this->$index = $this->db->query("SELECT * FROM
				(
					SELECT dt_projects.id, categories.type AS `activity_type`, dt_project_types.name AS `type`, dt_projects.`name`, tagline AS `description`, start_date, owner_id, `status`, SUM(amount) AS `budget`, start_date AS `date`
					FROM dt_projects
					JOIN dt_project_types ON dt_project_types.id = dt_projects.project_type_id
					JOIN categories ON dt_project_types.category_id = categories.id
					JOIN dt_prizes ON dt_prizes.project_id = dt_projects.id
					WHERE `status`=".project::$_STATUS['Open']." OR `status`=".project::$_STATUS['Wrap Up']." OR `status`=".project::$_STATUS['Complete']."
					GROUP BY dt_projects.id
					UNION
					SELECT fr_jobs.id, 'job' AS `activity_type`,`type`, title AS `name`, description, estimated_start_date AS `start_date`, owner_id, `status`, budget, publish_date as `date`
					FROM fr_jobs
					WHERE fr_jobs.deleted=0 and (`status`=".job::$_STATUS['open']." OR `status`=".job::$_STATUS['closed']." OR `status`=".job::$_STATUS['filled'].")
					GROUP BY fr_jobs.id
				) AS t1
				WHERE owner_id = ".$this->id."
				ORDER BY `date` DESC;")->result();
			$this->_custom_vars[$index] = true;
		}
		if( $usertype == "Provider" and !isset($this->_custom_vars[$index."_Provider"]) )
		{
      $index = $index.'_'.$usertype;
      $this->load->model('candidate','candidate',true);
			$this->$index = $this->db->query("SELECT * FROM
				(
					SELECT dt_projects.id, categories.type AS `activity_type`, dt_project_types.name AS `type`, dt_projects.`name`, tagline AS `description`, start_date, designer_id as `owner_id`, `status`, SUM(amount) AS `budget`, start_date AS `date`, null as `reason_id`
					FROM dt_projects
					JOIN dt_project_types ON dt_project_types.id = dt_projects.project_type_id
					JOIN categories ON dt_project_types.category_id = categories.id
					JOIN dt_prizes ON dt_prizes.project_id = dt_projects.id
          JOIN dt_projects_winners ON dt_projects_winners.project_id = dt_projects.id
          JOIN dt_entries ON dt_entries.id = dt_projects_winners.entry_id
					WHERE `dt_entries`.`designer_id` = $this->id AND (`status`=".project::$_STATUS['Open']." OR `status`=".project::$_STATUS['Wrap Up']." OR `status`=".project::$_STATUS['Complete'].")
					GROUP BY dt_projects.id

					UNION

					SELECT fr_jobs.id, 'job' AS `activity_type`,`type`, title AS `name`, description, estimated_start_date AS `start_date`, fr_candidates.provider_id as `owner_id`, `fr_candidates`.`status` AS `status`, budget, publish_date as `date`, reason_id
					FROM fr_jobs
          JOIN fr_candidates ON fr_candidates.job_id = fr_jobs.id
          JOIN fr_assignments ON fr_assignments.job_id = fr_jobs.id
          WHERE fr_candidates.provider_id = $this->id AND fr_jobs.deleted=0 AND fr_candidates.status IN (".candidate::$_APP_STATUS['hired'].", ".candidate::$_APP_STATUS['pending'].")

					GROUP BY fr_jobs.id
				) AS t1
				ORDER BY `date` DESC;")->result();
		}
		return $this->$index;
	}

	public function getRatings($usertype = null)
	{
    if ( !isset($usertype) )
    {
      if ($this->isClient())
      {
        $usertype = "Client";
      }
      else if ($this->isProvider())
      {
        $usertype = "Provider";
      }
    }

		$index = '_ratings_'.$this->id;
		if( $usertype == "Client" and !isset($this->_custom_vars[$index."_Client"]) )
		{
      $index = $index.'_'.$usertype;
			$this->$index = $this->db->query("SELECT * FROM
				(
					SELECT dt_projects.id, owner_id, categories.type AS `activity_type`, dt_projects_winners.id AS `assignment_id`, comments.body
					FROM dt_projects
					JOIN dt_project_types ON dt_project_types.id = dt_projects.project_type_id
					JOIN categories ON dt_project_types.category_id = categories.id
					JOIN dt_prizes ON dt_prizes.project_id = dt_projects.id
					LEFT OUTER JOIN dt_projects_winners ON dt_projects_winners.project_id = dt_projects.id
					LEFT OUTER JOIN ( SELECT * FROM client_comments WHERE client_comments.site=".config_item('sites')->designtourney." )AS t3 ON t3.source_id = dt_projects_winners.id
					LEFT OUTER JOIN comments ON t3.comment_id = comments.id
					WHERE `status`=".project::$_STATUS['Open']." OR `status`=".project::$_STATUS['Wrap Up']." OR `status`=".project::$_STATUS['Complete']."
					UNION
					SELECT fr_jobs.id, owner_id, 'job' AS `activity_type`, fr_assignments.id AS `assignment_id`, comments.body
					FROM fr_jobs
					LEFT OUTER JOIN fr_assignments ON fr_assignments.job_id = fr_jobs.id
					LEFT OUTER JOIN ( SELECT * FROM client_comments WHERE client_comments.site=".config_item('sites')->freelance." )AS t4 ON t4.source_id = fr_assignments.id
					LEFT OUTER JOIN comments ON t4.comment_id = comments.id
					WHERE fr_jobs.deleted=0 and (`status`=".job::$_STATUS['open']." OR `status`=".job::$_STATUS['closed']." OR `status`=".job::$_STATUS['filled'].")
				) AS t2
				WHERE owner_id = ".$this->user->id.";")->result();
			$this->_custom_vars[$index] = true;
		}

    if ( $usertype == "Provider" and !isset($this->_custom_vars[$index."_Provider"]))
    {
      $index = $index.'_'.$usertype;
			$this->$index = $this->db->query("SELECT * FROM
				(
					SELECT dt_projects.id, designer_id as `owner_id`, categories.type AS `activity_type`, dt_projects_winners.id AS `assignment_id`, comments.body
					FROM dt_projects
					JOIN dt_project_types ON dt_project_types.id = dt_projects.project_type_id
					JOIN categories ON dt_project_types.category_id = categories.id
					JOIN dt_prizes ON dt_prizes.project_id = dt_projects.id
					LEFT OUTER JOIN dt_projects_winners ON dt_projects_winners.project_id = dt_projects.id
					LEFT OUTER JOIN ( SELECT * FROM provider_comments WHERE provider_comments.site=".config_item('sites')->designtourney." )AS t3 ON t3.source_id = dt_projects_winners.id
					LEFT OUTER JOIN comments ON t3.comment_id = comments.id
          JOIN dt_entries ON dt_entries.id = dt_projects_winners.entry_id
					WHERE `dt_entries`.`designer_id` = $this->id AND `status`=".project::$_STATUS['Open']." OR `status`=".project::$_STATUS['Wrap Up']." OR `status`=".project::$_STATUS['Complete']."

					UNION

					SELECT fr_jobs.id, provider_id as `owner_id`, 'job' AS `activity_type`, fr_assignments.id AS `assignment_id`, comments.body
					FROM fr_jobs
					LEFT OUTER JOIN fr_assignments ON fr_assignments.job_id = fr_jobs.id
					LEFT OUTER JOIN ( SELECT * FROM provider_comments WHERE provider_comments.site=".config_item('sites')->freelance." )AS t4 ON t4.source_id = fr_assignments.id
					LEFT OUTER JOIN comments ON t4.comment_id = comments.id
					WHERE fr_jobs.deleted=0 and fr_assignments.provider_id = $this->id
				) AS t2 ")->result();
    }
		return $this->$index;
	}

	public function validateChild()
	{
		$valid = true;
		if( !$this->_ov->valid_id_not_required( $this->id ) )
		{
			$this->session->set_validationmsg('Invalid ID');
			$valid = false;
		}
		if( !$this->_ov->max_length( $this->first_name, 125 ) )
		{
			$this->session->set_validationmsg('First Name cannot exceed max length of 125');
			$valid = false;
		}
		if( !$this->_ov->max_length( $this->last_name, 125 ) )
		{
			$this->session->set_validationmsg('Last Name cannot exceed max length of 125');
			$valid = false;
		}
		if( !$this->_ov->required( $this->user_name ) )
		{
			$this->session->set_validationmsg('Username is required');
			$valid = false;
		}
		elseif( !$this->_ov->max_length( $this->user_name, 25 ) )
		{
			$this->session->set_validationmsg('Username cannot exceed max length of 25');
			$valid = false;
		}
		if( !$this->_ov->required( $this->password ) )
		{
			$this->session->set_validationmsg('Password is required');
			$valid = false;
		}
		elseif( !$this->_ov->max_length( $this->password, 100 ) )
		{
			$this->session->set_validationmsg('Password cannot exceed max length of 100');
			$valid = false;
		}
		if( !$this->_ov->required( $this->email_address ) )
		{
			$this->session->set_validationmsg('Email Address is required');
			$valid = false;
		}
		elseif( !$this->_ov->max_length( $this->email_address, 120 ) )
		{
			$this->session->set_validationmsg('Email Address cannot exceed max length of 120');
			$valid = false;
		}
		if( !$this->_ov->is_natural_no_zero_not_required( $this->user_type_id ) )
		{
			$this->session->set_validationmsg('Invalid User Type');
			$valid = false;
		}
		if( !$this->_ov->is_natural_not_required( $this->confirmed ) )
		{
			$this->session->set_validationmsg('Invalid Confirmation Status');
			$valid = false;
		}
		if( !$this->_ov->is_natural_no_zero_not_required( $this->avatar_type ) )
		{
			$this->session->set_validationmsg('Invalid Avatar');
			$valid = false;
		}
		if( !$this->_ov->valid_date_not_required( $this->registration_date ) )
		{
			$this->session->set_validationmsg('Invalid Registration Date');
			$valid = false;
		}
		if( !$this->_ov->is_natural_not_required( $this->show_name ) )
		{
			$this->session->set_validationmsg('Invalid Show Name Status');
			$valid = false;
		}
		if( !$this->_ov->max_length( $this->notifications, 250 ) )
		{
			$this->session->set_validationmsg('Notifications cannot exceed max length of 250');
			$valid = false;
		}
		if( !$this->_ov->required( $this->last_active ) )
		{
			$this->session->set_validationmsg('Last Active Date is required');
			$valid = false;
		}
		if( !$this->_ov->valid_datetime( $this->last_active ) )
		{
			$this->session->set_validationmsg('Invalid Last Active Date');
			$valid = false;
		}
		if( !$this->_ov->is_natural_no_zero_not_required( $this->english_lvl ) )
		{
			$this->session->set_validationmsg('Invalid English Level');
			$valid = false;
		}
		if( !$this->_ov->is_natural_no_zero_not_required( $this->last_project ) )
		{
			$this->session->set_validationmsg('Invalid Last Project');
			$valid = false;
		}
		if( !$this->_ov->is_natural_no_zero_not_required( $this->last_project_site ) )
		{
			$this->session->set_validationmsg('Invalid Last Project Site');
			$valid = false;
		}
		if( !$this->_ov->max_length( $this->company_name, 50 ) )
		{
			$this->session->set_validationmsg('Company Name cannot exceed max length of 50');
			$valid = false;
		}
		/*

		there should not be any weights coming thru

		if( !$this->_ov->is_numeric_not_required( $this->rating_weight_client ) )
		{
			$this->session->set_validationmsg('Invalid Client Rating Weight');
			$valid = false;
		}
		if( !$this->_ov->is_numeric_not_required( $this->rating_weight_provider ) )
		{
			$this->session->set_validationmsg('Invalid Provider Rating Weight');
			$valid = false;
		}*/
		if( !$this->_ov->is_numeric_not_required( $this->rating_client ) )
		{
			$this->session->set_validationmsg('Invalid Client Rating');
			$valid = false;
		}
		if( !$this->_ov->is_numeric_not_required( $this->rating_provider ) )
		{
			$this->session->set_validationmsg('Invalid Provider Rating');
			$valid = false;
		}
		if( !$this->_ov->is_natural_not_required( $this->search_accept ) )
		{
			$this->session->set_validationmsg('Invalid Search Acceptance Status');
			$valid = false;
		}
		if( !$this->_ov->is_natural_not_required( $this->newsletters ) )
		{
			$this->session->set_validationmsg('Invalid Newletter Status');
			$valid = false;
		}
		if( !$this->_ov->is_natural_no_zero_not_required( $this->role_id ) )
		{
			$this->session->set_validationmsg('Invalid Role');
			$valid = false;
		}
		if( !$this->_ov->is_natural_not_required( $this->hourly_rate ) )
		{
			$this->session->set_validationmsg('Invalid Hourly Rate');
			$valid = false;
		}
		if( !$this->_ov->is_positive_not_required( $this->availability ) )
		{
			$this->session->set_validationmsg('Invalid Availability');
			$valid = false;
		}
		if( !$this->_ov->max_length( $this->title, 75 ) )
		{
			$this->session->set_validationmsg('Title cannot exceed max length of 75');
			$valid = false;
		}
		if( !$this->_ov->max_length( $this->description, 750 ) )
		{
			$this->session->set_validationmsg('Description cannot exceed max length of 750');
			$valid = false;
		}
		return $valid;
	}
}
