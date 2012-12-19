<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * the DesignerFunnel
 *
 * This class manages the designer funnel bits.
 *
 * @package HTW
 * @subpackage users
 */
class DesignerFunnel extends BaseModel
{
  // db attributes;
  var $id;
  var $profile;
  var $copyright_infringement;
  var $code_of_conduct;
  var $portfolio;
  var $entry;

  /** portfolio constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'users_designer_funnel';
  }

  function hasCompleted($section)
  {
    switch ($section)
    {
    case 'profile':
      return $this->profile;
    case 'copyright_infringement':
      return $this->copyright_infringement;
    case 'code_of_conduct':
      return $this->code_of_conduct;
    case 'portfolio':
      return $this->portfolio;
    case 'entry':
      return $this->entry;
    default:
      return false;
    }
  }

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }
}
