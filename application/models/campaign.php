<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the campaign model
 *
 * This class manages the table of campaigns.
 *
 * @package Application
 * @subpackage Models
 * @todo verification of documentation
 */
class Campaign extends BaseModel
{
  // db attributes;
  /** @var integer campaign id */
  var $id;
  /** @var string */
  var $description;
  /** @var string */
  var $code;
  /** @var string */
  var $email_subject;
  /** @var string */
  var $email_file;
  /** @var string */
  var $email_attachment;
  /** @var datetime */
  var $expiry;
  /** @var integer */
  var $promo_code_id;

  /** db routing integration */

  /** @var integer */
  var $route_id;
  /** @var string */
  var $uri;
  /** @var string */
  var $redirect;
  /** @var string */
  var $utm_source;
  /** @var string */
  var $utm_medium;
  /** @var string */
  var $utm_campaign;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  static $_EMAIL_FOLDER = 'emails/campaigns/';
  /**
   * calls parent constructor to construct a table named campaigns
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'campaigns';
  }

  /**
   * override save function
   *
   * Override the save function for transparent integration into the
   * routes table.
   */
  public function save()
  {
    // allow fields to be set to null
    $fields = $this->fields();
    foreach ($fields as $field)
    {
      if (property_exists($this, $field) && empty($this->$field))
      {
        $this->$field = '(null)';
      }

    }

    $this->updateDBRoutes();
    return parent::save();
  }

  /**
   * update db routes
   */
  protected function updateDBRoutes()
  {
    $ci = &get_instance();
    $route = $ci->load->model_temp('routes', true);

    // delete route id if the uri goes away
    if (($this->uri == '(null)') && ($this->route_id != '(null)'))
    {
      $route->read($this->route_id);
      $route->delete();

      $this->route_id = '(null)';

      return;
    }

    // handle null route_id
    $this->route_id = (is_null($this->route_id)) ? '(null)' : $this->route_id;

    // insert or update the existing route
    if (($this->route_id === '(null)') || $route->read($this->route_id))
    {
      $target = $this->redirect;
      $target = (empty($target) || ($target === '(null)')) ? '' : $target;
      $target = preg_replace('/([^\/])$/', '$1/', $target);

      $joiner = '?';

      if (!empty($this->code))
      {
        $target .= $joiner . 'c=' . $this->_uri->code;
        $joiner = '&';
      }

      if (!empty($this->utm_source))
      {
        $target .= $joiner . 'utm_source=' . $this->_uri->utm_source;
        $joiner = '&';
      }

      if (!empty($this->utm_medium))
      {
        $target .= $joiner . 'utm_medium=' . $this->_uri->utm_medium;
        $joiner = '&';
      }

      if (!empty($this->utm_campaign))
      {
        $target .= $joiner . 'utm_campaign=' . $this->_uri->utm_campaign;
        $joiner = '&';
      }

      $route->init_campaign($this->uri, $target);
      $route->id = $this->route_id;
      $route->save();

      $this->route_id = $route->id;
    }

  }

  /**
   * gets the row of the specified code from the campaigns table
   *
   * @param string $code
   */
  public function readByCode($code)
  {
    $ci = &get_instance();

    $this->load( $ci->db->where( array('code'=>$code) )->get($this->_table)->row() );
  }

  /**
   * gets the promocode object using the campaign's promo_code field
   */
  public function promoCode()
  {
    $index = '_promo_code_'.$this->promo_code_id.'_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci = &get_instance();
      $ci->load->model('promocode', 'promocode', true);
      $ci->promocode->read($this->promo_code_id);
      $this->_custom_vars[$index] = true;
      $this->$index = $ci->promocode;
    }
    return $this->$index;
  }

  /**
   * checks to see if a campaign has already expired
   *
   */
  public function expired()
  {
    return time_compare( $this->expiry, '<', dbtime() );
  }

  /**
   * expire
   *
   * Expires this campaign
   * Returns the success mesage that could be used on the front-end
   *
   * @return {string}
   */
  public function expire()
  {
    $this->expiry = dbdate(strtotime('yesterday'));
    $this->save();
    return 'Campaign "'.$this->description.'" is now expired!';
  } // expire

  /**
   * delete
   *
   * Soft-deletes this campaign by expiring it.
   * Returns the success mesage that could be used on the front-end
   *
   * @return {string}
   */
  public function delete()
  {
    return $this->expire();
  } // delete

  /**
   * checks to see if this campaign has an email associated with it
   *
   */
  public function hasEmail()
  {
    return isset( $this->email_subject ) and isset( $this->email_file );
  }

  /**
   * addUser
   *
   * assigns a user to the current campaign.
   *
   * @param {object} $user
   *
   * @return {boolean}
   */
  public function addUser($user)
  {
    $ci = &get_instance();

    // We don't assign expired campaigns
    if( $this->exists() and !$this->expired() )
    {
      // Update DB
      $ci->db->insert('users_campaigns', array('date_added'=>dbtime(), 'user_id'=>$user->id, 'campaign_id'=>$this->id));

      // Send out an related email if it exists.
      if( $this->hasEmail() )
      {
        $data['user'] = $user;
        $data['subject'] = $this->email_subject;
        $data['view'] = self::$_EMAIL_FOLDER. $this->email_file;

        $ci = &get_instance();
        if( isset( $this->email_attachment ) )
        {
          $ci->load->library('s3');
          $attachment = $ci->s3->getObject($this->email_attachment, 'static');
          $attachment_name = time().'-'.$this->email_attachment;
          file_put_contents('./application/tmp/'.$attachment_name, $attachment);
          $data['attachment'] = './application/tmp/'.$attachment_name;
        }
        sendEmail($data);

        if( isset( $this->email_attachment ) )
          unlink('./application/tmp/'.$attachment_name);
      }

      // If the campaign has an associated promo code - give it to the user
      $promoCode = $this->promoCode();
      if( isset($promoCode) and $user->usePromoCode($promoCode) )
      {
        $ci = &get_instance();
        $ci->session->set_usermsg(2, 'The promo code has been accepted and credits have been added to your account.');
      }

      return true;
    }

    return false;
  } // addUser

  /**
   * returns a string representation of this object
   */
  public function name()
  {
    return $this->description;
  }

  public function msgDoesntExist()
  {
    return 'This campaign doesn\'t exist';
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->description ) )
    {
      $this->session->set_validationmsg('Description is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->description, 250 ) )
    {
      $this->session->set_validationmsg('Description cannot exceed max length of 250');
      $valid = false;
    }
    if( !$this->_ov->required( $this->code ) )
    {
      $this->session->set_validationmsg('Code is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->code, 10 ) )
    {
      $this->session->set_validationmsg('Code cannot exceed max length of 10');
      $valid = false;
    }
    return $valid;
  }
}
