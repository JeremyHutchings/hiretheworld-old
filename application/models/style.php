<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the style model
 *
 * This class manages the table for dt_styles.
 *
 * @package Application
 * @subpackage Models
 */
class Style extends BaseModel
{
  // db attributes;
  /** @var integer dt_styles id */
  var $id;
  /** @var string */
  var $name;
  /** @var string */
  var $description;
  /** @var string */
  var $image_name;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** dt_styles constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'dt_styles';
  }

	public function validateChild()
	{
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->name) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->name, 30 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 75');
      $valid = false;
    }
    if( !$this->_ov->required( $this->description) )
    {
      $this->session->set_validationmsg('Description is required');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->description, 500 ) )
    {
      $this->session->set_validationmsg('Description cannot exceed max length of 500');
      $valid = false;
    }
    return $valid;
	}
}