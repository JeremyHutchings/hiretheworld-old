<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Beanstream
{
  var $ci = null;

  // DEV merchant ID
  var $_production_merchantId = '117493279';
  var $_development_merchantId = '117493342';
  var $_serviceVersion = '1.1';
  var $_operationTypes = array('new profile'=>'N','modify profile'=>'M','payment'=>'BACKEND','query'=>'Q');
  var $_passCode = 'F2Bd8215CFA94d4AaAcB5C3EaFe974f1';
  var $_hashCode = '447652a7c2b0482519dfbabc4a65db3e';
  var $_responseFormats = array('query string'=>'QS','XML'=>'XML');
  var $_statuses = array('active'=>'A','disabled'=>'D');

  var $orderNumber;
  var $amount;
  var $customerCode;
  var $cardOwner;
  var $cardNumber;
  var $expMonth;
  var $expYear;
  var $CVDNumber;
  var $email;
  var $name;
  var $phone;
  var $address1;
  var $address2;
  var $city;
  var $provinceCode;
  var $postalCode;
  var $countryCode;

  // Capture error reposonse
  var $error_id;
  var $error_messages;
  var $error_card_identifier;
  var $error_card_type;

  function Beanstream($config = array())
  {
    $this->CI = &get_instance();
  }

  /**
   * fix data that exists in the object
   */
  function fixData()
  {
    // phone numbers can't contain dashes or spaces
    $this->phone = preg_replace('/(\s|-)*/', '', $this->phone);

    // Remove spaces and dashes from credit card
    $this->cardNumber = preg_replace('/(\s|-)*/', '', $this->cardNumber);
  }

  function chargeProfile()
  {
    if( ENVIRONMENT == 'production' )
      $this->_merchantId = $this->_production_merchantId;
    else
      $this->_merchantId = $this->_development_merchantId;
    $pf = array(
      'merchant_id='. urlencode($this->_merchantId),
      'requestType='. urlencode($this->_operationTypes['payment']),
      'trnOrderNumber=' .urlencode($this->orderNumber),
      'trnAmount='. urlencode($this->amount),
      'customerCode='. urlencode($this->customerCode),
    );

    $post_str = implode('&', $pf);
    $hash_string = $post_str;
    $hash_string .= $this->_hashCode;
    $hash_string = md5($hash_string);
    $post_str = $post_str.'&hashValue='.urlencode($hash_string);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST,0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_URL, "https://www.beanstream.com/scripts/process_transaction.asp");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_str);
    $txResult = curl_exec($ch);
    curl_close($ch);

    $response = array();
    parse_str($txResult, $response);

    $this->saveErrrors($response);

    return $response;


  }

  function chargeCard()
  {
    // don't allow expired credit cards and don't rely on beanstream to
    // detect that
    if (empty($this->expMonth) || empty($this->expYear) || (date('my') > "{$this->expMonth}{$this->expYear}"))
    {
      return false;
    }

    if( ENVIRONMENT == 'production' )
      $this->_merchantId = $this->_production_merchantId;
    else
      $this->_merchantId = $this->_development_merchantId;
    $pf = array(
      'requestType='. urlencode($this->_operationTypes['payment']),
      'merchant_id='. urlencode($this->_merchantId),
      'trnOrderNumber=' .urlencode($this->orderNumber),
      'trnCardOwner='. urlencode($this->cardOwner),
      'trnCardNumber='. urlencode($this->cardNumber),
      'trnExpMonth='. urlencode($this->expMonth),
      'trnExpYear='. urlencode($this->expYear),
      'trnCardCvd='. urlencode($this->CVDNumber),
      'ordAddress1='. urlencode($this->address1),
      'ordAddress2='. urlencode($this->address2),
      'ordCity='. urlencode($this->city),
      'ordProvince='. urlencode($this->provinceCode),
      'ordCountry='. urlencode($this->countryCode),
      'ordPostalCode='. urlencode($this->postalCode),
      'ordEmailAddress='. urlencode($this->email),
      'ordPhoneNumber='. urlencode($this->phone),
      'trnAmount='. urlencode($this->amount),
      'ordName='. urlencode($this->cardOwner)
    );

    $post_str = implode('&', $pf);
    $hash_string = $post_str;
    $hash_string .= $this->_hashCode;
    $hash_string = md5($hash_string);
    $post_str = $post_str.'&hashValue='.urlencode($hash_string);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST,0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_URL, "https://www.beanstream.com/scripts/process_transaction.asp");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_str);
    $txResult = curl_exec($ch);
    curl_close($ch);
    $response = array();
    parse_str($txResult, $response);

    $this->saveErrrors($response);

    return $response;
  }

  function createProfile($card_validation = false)
  {
    if( ENVIRONMENT == 'production' )
      $this->_merchantId = $this->_production_merchantId;
    else
      $this->_merchantId = $this->_development_merchantId;

    $pf = array(
      'serviceVersion='. urlencode($this->_serviceVersion),
      'merchantId='. urlencode($this->_merchantId),
      'operationType='. urlencode($this->_operationTypes['new profile']),
      'passCode='. urlencode($this->_passCode),
      'responseFormat='. urlencode($this->_responseFormats['query string']),
      'trnOrderNumber=' .urlencode($this->orderNumber),
      'status='. urlencode($this->_statuses['active']),
      'trnCardOwner='. urlencode($this->cardOwner),
      'trnCardNumber='. urlencode($this->cardNumber),
      'trnExpMonth='. urlencode($this->expMonth),
      'trnExpYear='. urlencode($this->expYear),
      'trnCardCvd='. urlencode($this->CVDNumber),
      'ordAddress1='. urlencode($this->address1),
      'ordAddress2='. urlencode($this->address2),
      'ordCity='. urlencode($this->city),
      'ordProvince='. urlencode($this->provinceCode),
      'ordCountry='. urlencode($this->countryCode),
      'ordPostalCode='. urlencode($this->postalCode),
      'ordEmailAddress='. urlencode($this->email),
      'ordPhoneNumber='. urlencode($this->phone),
      'ordName='. urlencode($this->cardOwner),
      'cardValidation='.urlencode(($card_validation) ? 1 : 0)
    );

    $post_str = implode('&', $pf);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST,0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_URL, "https://www.beanstream.com/scripts/payment_profile.asp");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_str);
    $txResult = curl_exec($ch);
    curl_close($ch);

    $response = array();
    parse_str($txResult, $response);

    $this->saveErrrors($response);

    return $response;

  }

  function closeProfile()
  {
    if( ENVIRONMENT == 'production' )
      $this->_merchantId = $this->_production_merchantId;
    else
      $this->_merchantId = $this->_development_merchantId;
    $pf = array(
      'serviceVersion='. urlencode($this->_serviceVersion),
      'merchantId='. urlencode($this->_merchantId),
      'operationType='. urlencode($this->_operationTypes['modify profile']),
      'passCode='. urlencode($this->_passCode),
      'responseFormat='. urlencode($this->_responseFormats['query string']),
      'trnOrderNumber=' .urlencode($this->orderNumber),
      'status='. urlencode($this->_statuses['disabled']),
      'customerCode='. urlencode($this->customerCode)
    );

    $post_str = implode('&', $pf);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST,0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_URL, "https://www.beanstream.com/scripts/payment_profile.asp");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_str);
    $txResult = curl_exec($ch);
    curl_close($ch);

    $response = array();
    parse_str($txResult, $response);

    $this->saveErrrors($response);

    return $response;
  }

  function modifyProfile()
  {
    if( ENVIRONMENT == 'production' )
      $this->_merchantId = $this->_production_merchantId;
    else
      $this->_merchantId = $this->_development_merchantId;
    $pf = array(
      'serviceVersion='. urlencode($this->_serviceVersion),
      'merchantId='. urlencode($this->_merchantId),
      'operationType='. urlencode($this->_operationTypes['modify profile']),
      'passCode='. urlencode($this->_passCode),
      'responseFormat='. urlencode($this->_responseFormats['query string']),
      'trnOrderNumber=' .urlencode($this->orderNumber),
      'customerCode=' .urlencode($this->customerCode),
      'status='. urlencode($this->_statuses['active']),
      'trnExpMonth='. urlencode($this->expMonth),
      'trnExpYear='. urlencode($this->expYear),
      'trnCardCvd='. urlencode($this->CVDNumber),
      'ordAddress1='. urlencode($this->address1),
      'ordAddress2='. urlencode($this->address2),
      'ordCity='. urlencode($this->city),
      'ordProvince='. urlencode($this->provinceCode),
      'ordCountry='. urlencode($this->countryCode),
      'ordPostalCode='. urlencode($this->postalCode),
      'ordEmailAddress='. urlencode($this->email),
      'ordPhoneNumber='. urlencode($this->phone),
    );

    $post_str = implode('&', $pf);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST,0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_URL, "https://www.beanstream.com/scripts/payment_profile.asp");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_str);
    $txResult = curl_exec($ch);
    curl_close($ch);

    $response = array();
    parse_str($txResult, $response);

    $this->saveErrrors($response);

    return $response;
  }

  /**
   * retrieve a profile from beanstream
   */
  function queryProfile($code)
  {
    if( ENVIRONMENT == 'production' )
      $this->_merchantId = $this->_production_merchantId;
    else
      $this->_merchantId = $this->_development_merchantId;
    $pf = array(
      'serviceVersion='. urlencode($this->_serviceVersion),
      'merchantId='. urlencode($this->_merchantId),
      'operationType='. urlencode($this->_operationTypes['query']),
      'passCode='. urlencode($this->_passCode),
      'responseFormat='. urlencode($this->_responseFormats['query string']),
      'customerCode=' .urlencode($code),
    );

    $post_str = implode('&', $pf);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST,0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_URL, "https://www.beanstream.com/scripts/payment_profile.asp");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $post_str);
    $txResult = curl_exec($ch);
    curl_close($ch);

    $response = array();
    parse_str($txResult, $response);

    $this->saveErrrors($response);

    return $response;
  }

  private function fields()
  {
    $fields = array();
    foreach($this as $key => $value)
    {
      if(!is_object($value) and substr($key,0,1) != '_' )
      {
        $fields[] = $key;
      }
    }
    return $fields;
  }

  public function populate($params)
  {
    $fields = $this->fields();
    foreach($fields as $field)
    {
      if( array_key_exists($field,$params) )
      {
        $value = trim( $params[$field] );
        if( $value !== false and $value != '' )
          $this->$field = $value;
      }
    }

    $this->fixData();
  }

  public function clear()
  {
    foreach($this->fields() as $field)
      $this->$field = NULL;
  }

  // Call this function after getting a response from Beanstream
  // This function populates the error variables
  private function saveErrrors($response)
  {
    $ci = &get_instance();
    $paymentmethod = $ci->load->model_temp('paymentmethod', true);
    if(!empty($this->cardNumber))
    {
      $this->error_card_identifier = $paymentmethod->extractIdentifier($this->cardNumber);
    }

    if(isset($response['messageId']))
    {
      $this->error_id = $response['messageId'];
    }

    if(!empty($response['messageText']))
    {
      $this->error_messages = $response['messageText'];
    }

    if(!empty($response['cardType']))
    {
      $this->error_card_type = $response['cardType'];
    }
  }
}
?>
