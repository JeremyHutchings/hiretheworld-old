<?php
/**
 * the mkt metadata model
 *
 * This class manages the table of mkt_metadata_contest, plus related functions
 *
 * @package HTW
 * @subpackage mkt
 */
class Mkt_Metadata_Contest extends BaseModel
{
  // db attributes
  /** @var integer mkt_metatdata_id */
  var $id;
  /** @var integer */
  var $contest_id;
  /** @var integer */
  var $entry_id;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /**
   * calls parent constructor to construct a table named addresses
   */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'mkt_metadata_contest';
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
