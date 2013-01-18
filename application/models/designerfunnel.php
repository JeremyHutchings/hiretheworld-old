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
      $ci = &get_instance();
      if(!$this->profile && $ci->auth_user->avatar_type == htw_user::$_AVATAR_TYPES['Hiretheworld']
          && !empty($ci->auth_user->about))
            $this->profile = true;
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

  function setCompleted($section)
  {
    switch ($section)
    {
    case 'profile':
      if($this->profile) return;
      $this->profile = true;
      break;
    case 'copyright_infringement':
      if($this->copyright_infringement) return;
      $this->copyright_infringement = true;
      break;
    case 'code_of_conduct':
      if($this->code_of_conduct) return;
      $this->code_of_conduct = true;
      break;
    case 'portfolio':
      if($this->portfolio) return;
      $this->portfolio = true;
      break;
    case 'entry':
      if($this->entry) return;
      $this->entry = true;
      break;
    default:
      break;
    }

    $ci = &get_instance();
    if(empty($this->id) && $ci->auth_user->id > 0)
    {
      $this->id = $ci->auth_user->id;
      try
      {
        $this->create();
      }
      catch (Exception $e)
      {
        // Since we set the id, save will always attempt an update. If we fail here, the the save after will succed
      }
    }
    $this->save();
  }

  public function sectionsRemaining()
  {
    $ci = &get_instance();

    // php arithmetic!
    $sections = $this->copyright_infringement + $this->code_of_conduct + $this->portfolio + $this->entry;

    if($sections == 4 && $ci->auth_user->show_getting_started)
    {
      $user = $ci->load->model_temp('htw_user');
      $user->read($ci->auth_user->id);
      $user->show_getting_started = 0;
      $user->save();
    }

    return (4 - $sections);
  }

  public function validateChild()
  {
    $valid = true;
    return $valid;
  }
}
