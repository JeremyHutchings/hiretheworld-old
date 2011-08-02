<?
class Tasks extends CI_Controller {

	function __construct()
	{
		parent::__construct();
    $this->config->setSite('freelance');
		$this->load->helper( array('date', 'email') );	
	}

  function processTransactions($verification = null)
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->model('fr_user', 'user', true);
    $this->load->library('beanstream');
    $this->load->model('paymentmethod', 'paymentMethod', true);
    $this->load->model('notification', 'notification', true);
    $this->load->model('payment', 'payment', true);
    $payments = $this->payment->get( array('funded'=>0) );
    $processed_users = array();
    $user_count = 0;
    foreach( $payments as $payment )
    {
      $this->payment->load( $payment );
      if( $this->payment->is('assignment') )
      {
        $user = $this->payment->source()->job()->owner();
        if( $user->balance(null, 1) < 0 and !in_array($user->id, $processed_users) )
        {
          $processed_users[] = $user->id;
          foreach( $user->paymentMethods(paymentMethod::$_STATUSES['active']) as $paymentMethod )
          {
            $this->paymentMethod->clear();
            $this->paymentMethod = $this->paymentMethod->load($paymentMethod);
            if( $this->paymentMethod->primary )
            {
              $amount = number_format( abs( $user->balance(null, 1) ), 2 );
              if( $this->paymentMethod->chargeProfile($amount) )
              {
                $this->payment->clear();
                $this->payment->site = config_item('sites')->freelance; 
                $this->payment->amount = $amount;
                $this->payment->source_id = $this->paymentMethod->id;
                $this->payment->date = date( 'Y-m-d H:i:s' );
                $this->payment->type = payment::$_TYPES['payment method'];
                $this->payment->note = 'Credit Card payment for freelance contracts';
                $this->payment->save();
                $this->notification->paymentReceived($this->payment);

                $data['user']->email_address = 'payments@hiretheworld.com';
                $data['subject'] = 'ChiChing';
                $data['view'] = 'emails/admin/payment-received-admin';
                $data['payment'] = $this->payment;
                sendEmail($data);
                
                $user_count++;
                break;
              }
              else
                $this->notification->paymentFailed($this->paymentMethod, $amount);
            }
          }
          if( count( $user->paymentMethods(paymentMethod::$_STATUSES['active'])) == 0 )
            $this->notification->paymentMethodMissing($user);
        }
      }
    }
    $data['user_count'] = $user_count;
    $this->user->clear();
    $this->user->email_address = 'crons@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Process Transaction Cron Complete';
    sendEmail($data, false);
  }
}
?>
