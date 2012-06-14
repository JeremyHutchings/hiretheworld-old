<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the address model
 *
 * This class manages the table of addresses.
 *
 * @package HTW
 * @subpackage users
 */
class Address extends BaseModel
{
  // db attributes
  /** @var integer address id */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var string */
  var $street;
  /** @var string */
  var $city;
  /** @var string */
  var $state;
  /** @var string */
  var $zip_code;
  /** @var integer */
  var $country_id;
  /** @var string */
  var $phone_number;
  /** @var date */
  var $date;
  /** @var date */
  var $change_date;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named addresses
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'addresses';
  }

  /**
   * reads an address for a given user and date
   *
   * @param {mixed} $user : a user to red the address for
   * @param {date}  $date : a maximum date for the address to be valid
   * (if null - returns the last address registered for the user)
   */
  public function readForUser($user, $date = null)
  {
    if (is_object($user)) $userId = $user->id;
    else $userId = $user;

    if ($this->user_id == $user and is_null($date))
      return true;

    if ($userId)
    {
      if( is_null($date) ) $date = date('Y-m-d H:i:s');

      $res = $this->db->where( array('user_id'=>$userId, 'date <='=>$date) )->order_by('change_date', 'desc')->limit(1)->get('addresses');
      if ($res->num_rows()>0)
      {
        $this->load($res->row());
        return true;
      }
      else
      {
        // try to load an address anyway if we have one: the address
        // that is closest to the date given
        $res = $this->db->where( array('user_id'=>$userId, 'date >='=>$date) )->order_by('change_date', 'asc')->limit(1)->get('addresses');
        if ($res->num_rows()>0)
        {
          $this->load($res->row());
          return true;
        }

      }

    }

    $this->clear();
    return false;
  }

  /**
   * returns an instance of the user model object for the address owner
   *
   * @return object
   */
  public function user()
  {
    return $this->getRelatedModel('htw_user', 'user_id');
  }

  /**
   * returns a country model positioned on the country of this address
   *
   * @return string
   */
  public function country()
  {
    return $this->getRelatedModel('country', 'country_id');
  }

  /**
   * returns a country code from the current phone number
   *
   * @return null|string null if the phone number is null, otherwise string for the country code
   */
  public function countryCode()
  {
    if( is_null($this->phone_number) )
    {
      return null;
    }
    else
    {
      $number = explode('-', $this->phone_number);
      return $number[0];
    }
  }

  /**
   * returns an area code from the current phone number
   *
   * @return null|string null if the phone number is null, otherwise string for the area code
   */
  public function areaCode()
  {
    $ret = null;
    if( ! is_null($this->phone_number) )
    {
      $number = explode('-', $this->phone_number);
      if( array_key_exists(1, $number) )
      {
        $ret = $number[1];
      }
    }
    return $ret;
  }

  /**
   * returns a phone number part from the current phone number
   *
   * @return null|string null if the phone number is null, otherwise string for the phone number part
   */
  public function phoneNumber()
  {
    $ret = null;
    if( ! is_null($this->phone_number) )
    {
      $number = explode('-', $this->phone_number);
      if ( array_key_exists(2, $number) )
      {
        $number = explode('x', $number[2]);
        $ret = $number[0];
      }
    }
    return $ret;
  }

  /**
   * returns a extension from the current phone number
   *
   * @return null|string null if the phone number is null or there is no extension, otherwise string for the extension
   */
  public function phoneExtension()
  {
    $ret = null;
    if( ! is_null($this->phone_number) )
    {
      $number = explode('-', $this->phone_number);
      if ( array_key_exists(2, $number) )
      {
        $number = explode('x', $number[2]);
        if ( array_key_exists(1, $number) )
        {
          $ret = $number[1];
        }
      }
    }
    return $ret;
  }

  /**
   * initialize object with user id
   */
  public function initialize($user_id)
  {
    $this->user_id = $user_id;
    $this->date = date('Y-m-d H:i:s');
  }

  /**
   * saves current address to the database
   *
   * @return boolean true if record exists in database
   */
  public function save()
  {
    if ($this->validate())
    {
      // Remember the date this record was updated
      $this->change_date = date('Y-m-d H:i:s');

      if($this->exists())
      {
        return $this->update();
      }
      else
      {
        $active_address = $this->db->where(array('user_id' => $this->user_id, 'date <' => date('Y-m-d H:i:s')))->order_by('date', 'desc')->limit(1)->get('addresses');
        if($active_address->num_rows() == 1)
        {
          $active_address = $active_address->row();
          if (($this->country_id != $active_address->country_id) || ($this->state != $active_address->state))
          {
            $this->date = date('Y-m-d H:i:s');
            return $this->create();
          }
          else
          {
            $this->id = $active_address->id;
            return $this->update();
          }
        }
        else
        {
          return $this->create();
        }
      }
    }
    return false;
  }

  /**
   * See superclass documentation.
   *
   * @return boolean true
   */
  protected function create()
  {
    $this->date = (empty($this->date)) ? $this->user()->registration_date : $this->date;
    return parent::create();
  }

  function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->user_id ) )
    {
      $this->session->set_validationmsg('User is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->user_id ) )
    {
      $this->session->set_validationmsg('Invalid user');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->state, 50 ) )
    {
      $this->session->set_validationmsg('State cannot exceed max length of 50');
      $valid = false;
    }
    if( !$this->_ov->required( $this->country_id) )
    {
      $this->session->set_validationmsg('Country is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->country_id ) )
    {
      $this->session->set_validationmsg('Invalid country');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->phone_number, 15 ) )
    {
      $this->session->set_validationmsg('Phone number cannot exceed max length of 15');
      $valid = false;
    }
    if( !$this->_ov->required( $this->date ) )
    {
      $this->session->set_validationmsg('Date is required');
      $valid = false;
    }
    elseif( !$this->_ov->valid_datetime( $this->date ) )
    {
      $this->session->set_validationmsg('Invalid date');
      $valid = false;
    }
    return $valid;
  }
}
