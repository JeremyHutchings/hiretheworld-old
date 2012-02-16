<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
class VT_Prize extends BaseModel
{
  var $id;
  var $contest_id;
  var $amount;
  var $type;
  var $award_date;
  var $date;

  var $_table;
  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_prizes';
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->contest_id) )
    {
      $this->session->set_validationmsg('Contest ID is required');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->amount) )
    {
      $this->session->set_validationmsg('Amount is required');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->type) )
    {
      $this->session->set_validationmsg('Type is required');
      $valid = false;
    }
    if( !$this->_ov->required( $this->date ) )
    {
      $this->session->set_validationmsg('Date is required');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime( $this->date) )
    {
      $this->session->set_validationmsg('Invalid date');
      $valid = false;
    }
    return $valid;
  }
}
