<?
/**
 * the application model
 *
 * A base class for all the product-specific applications and entries
 *
 * @package application
 * @subpackage models
 */
class Application extends BaseModel
{
  var $id;
  /** @var integer */
  var $project_id;
  /** @var integer */
  var $provider_id;
  /** @var string */
  var $status;

  /** @var array */
  static $_STATUS = array(
  );

  /**
   * constructor
   */
  function __construct()
  {
    parent::__construct();
  }

  public function validateChild()
	{
    $valid = true;
    return $valid;
	}
}
