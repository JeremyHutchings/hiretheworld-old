<?
/**
* Interface for gathering a users contacts using CloudSponge
*
**/
require_once 'twilio-php-master/Services/Twilio.php';

class Twilio
{
  var $sid;
  var $auth;
  var $client;
  var $from;
  /**
   * Constructor
   *
   * @access  public
   *
   */
  public function __construct()
  {
    $this->sid = 'AC275e5a0eef0a022b9f0f12316e9ed4cf';
    $this->auth = '51304b6fa978c0915a1ee5fc911529a5';
    $this->client = new Services_Twilio($this->sid, $this->auth);
    $this->from = '+18887719675';
  }

  public function call($to, $project_id)
  {
    try {
      $call = $this->client->account->calls->create(
        $this->from,
        $to,
        'https://hiretheworld.com/designtourney/projects/twilioURL/'.$project_id
      );
      return true;
    } catch( Exception $e ) {
      error_log($e);
      return false;
    }
  }
}

?>