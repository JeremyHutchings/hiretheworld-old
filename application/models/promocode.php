<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the promo-code model
 *
 * This class manages the table of promo-codes.
 *
 * @package HTW
 * @subpackage Financials
 * @todo verification of documentation
 */
class PromoCode extends BaseModel
{
  // db attributes;
  /** @var integer campaign id */
  var $id;
  /** @var string */
  var $code;
  /** @var string */
  var $description;
  /** @var datetime */
  var $expiry;
  /** @var float */
  var $amount;
  /** @var integer */
  var $type;
  /** @var string */
  var $domain;
  /** @var integer */
  var $project_id;
  /**  @var timestamp */
  var $created_date;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** @var static array */
  static $_TYPES = array(
    'percentage'              => 1,
    'credit'                  => 2
  );

  /**
   * calls parent constructor to construct a table named campaigns
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'promo_codes';
  }

  /**
   * gets the row of the specified code from the promo_codes table
   *
   * @param string $code
   */
  public function readByCode($code)
  {
    $ci = &get_instance();

    $this->load( $ci->db->where('code', $code)->get($this->_table)->row() );
  }

  /**
   * Generates a random code for this promo code
   *
   */
  public function randomCode()
  {
    do
    {
      $this->code = randomString(7);
      $temp = new self();
      $temp->readByCode($this->code);
    } while( $temp->exists() );
  }


  /**
   * gets the row of the specified domain from the promo_codes table
   * where the row is not expired
   *
   * @param string $domain
   */
  public function readByDomain($domain)
  {
    $ci = &get_instance();

    $now = dbdate();
    $this->load( $ci->db->where('domain', $domain)->where('expiry >=', $now)->get($this->_table)->row() );
  }

  /**
   * returns a string representation of this object
   */
  public function name()
  {
    return $this->description;
  }

  /**
   * returns the credit, if it is set.
   *
   * @return {mixed} : number | null
   */
  public function credit()
  {
    if ( $this->type == self::$_TYPES['credit'] ) return $this->amount;
    else return 0;
  }

  /**
   * checks the users_promo_codes table for this user and promo code. Returns true if this user has already used this promo code.
   *
   * @param object $user
   * @return boolean
   */
  public function usedBy($user)
  {
    $ci = &get_instance();

    if ( $ci->db->select('count(*) as num')->from('users_promo_codes')->where(array('user_id'=>$user->id, 'promo_code_id'=>$this->id))->get()->row()->num >= 1 )
      return true;
    else
      return false;
  }

  /**
   * generates an array of promo-codes that were used on the site. Indicates how many users used each promo-code.
   * This method is used in admin reports
   *
   * @return {array}
   */
  public function getUsed()
  {
    $ci = &get_instance();

    $res = $ci->db->select('promo_code_id, count(*) as cnt')->from('users_promo_codes')->group_by('promo_code_id')->get()->result();
    foreach( $res as $cur ) $ret[$cur->promo_code_id] = $cur->cnt;

    return $ret;
  }

  /**
   * reads a promo-code assigned to the given project
   *
   * @param {mixed} $project
   */
  public function readByProject($project)
  {
    $ci = &get_instance();

    if( is_object($project) ) $project_id = $project->getPK();
    else $project_id = $project;

    $this->clear();
    $res = $ci->db->where('project_id', $project_id)->get('users_promo_codes')->row();
    if( count($res) > 0 ) $this->read( $res->promo_code_id );
  }

  /**
   * Reads a promocode based on which project created it
   */
  public function readByOriginProject($project_id)
  {
    $ci = &get_instance();
    $this->load( $ci->db->where('project_id', $project_id)->get($this->_table)->row() );
  }

  /**
   * registers this promo-code as used by a given user for a given project
   *
   * @param {mixed} $user
   * @param {integer} $site
   * @param {mixed} $project
   */
  public function register($user, $site = 1, $project = null)
  {
    $ci = &get_instance();

    if( !$this->exists() or $this->expired() )
    {
      $ci = &get_instance();
      return false;
    }

    if( is_object($user) ) $user_id = $user->getPK();
    else $user_id = $user;

    if( is_object($project) ) $project_id = $project->getPK();
    else $project_id = $project;

    if( !empty($project_id) ) $conditions = array('project_id' => $project_id, 'site_id' => $site);
    else $conditions = array();

    $conditions['promo_code_id'] = $this->id;

    $current_promo_code = $ci->db->from('users_promo_codes')->where($conditions)->get();

    if( $current_promo_code->num_rows() == 0 )
    {
      $conditions['user_id'] = $user_id;
      $ci->db->insert('users_promo_codes', $conditions);
    }
    elseif( empty( $current_promo_code->row()->user_id ) and is_numeric( $user_id ) )
    {
      $ci->db->update( 'users_promo_codes', array('user_id'=>$user_id), $conditions );
    }

    return true;
  }

  /**
   * returns the percentage, if it is set.
   *
   * @return {mixed} : number | null
   */
  public function percentage()
  {
    if ( $this->type == self::$_TYPES['percentage'] ) return $this->amount;
    else return 0;
  }

  public function msgDoesntExist()
  {
    return 'This promo code doesn\'t exist';
  }

  /**
   * checks to see if a promo_code has already expired
   */
  public function expired()
  {
    return time_compare( $this->expiry, '<', dbdate() );
  }

  /**
   * expire
   *
   * Expires this promo code
   * Returns the success message that could be used on the front-end
   *
   * @return {string}
   */
  public function expire()
  {
    $this->expiry = dbdate(strtotime('yesterday'));
    $this->save();
    return 'Promo code "'.$this->code.'" is now expired!';
  } // expire

  /**
   * delete
   *
   * Soft-deletes this promo code by expiring it.
   * Returns the success message that could be used on the front-end
   *
   * @return {string}
   */
  public function delete()
  {
    return $this->expire();
  } // delete

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->code) )
    {
      $this->session->set_validationmsg('Code is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->code, 10 ) )
    {
      $this->session->set_validationmsg('Code cannot exceed max length of 10');
      $valid = false;
    }
    if( !$this->_ov->required( $this->description) )
    {
      $this->session->set_validationmsg('Description is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->code, 250 ) )
    {
      $this->session->set_validationmsg('Description cannot exceed max length of 250');
      $valid = false;
    }
    if( !$this->_ov->required( $this->expiry) )
    {
      $this->session->set_validationmsg('Expiration date is required');
      $valid = false;
    }
    elseif( !$this->_ov->valid_date( $this->expiry ) )
    {
      $this->session->set_validationmsg('Invalid Expiration date');
      $valid = false;
    }
    if( !$this->_ov->required( $this->amount) )
    {
      $this->session->set_validationmsg('Amount is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->amount ) )
    {
      $this->session->set_validationmsg('Invalid amount');
      $valid = false;
    }
    elseif( $this->type == self::$_TYPES['percentage'] and $this->amount > 100 )
    {
      $this->session->set_validationmsg('Invalid percentage amount');
      $valid = false;
    }
    return $valid;
  }
}
