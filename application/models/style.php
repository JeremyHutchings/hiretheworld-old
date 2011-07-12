<?
/**
 * the style model
 *
 * This class manages the table for dt_styles.
 *
 * @package application
 * @subpackage models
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
    return $valid;
	}
}