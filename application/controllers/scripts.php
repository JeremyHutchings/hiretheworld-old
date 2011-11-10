<?
/**
 * the scripts controller
 *
 * Manages admin/maintanance scripts
 *
 * @package HTW-Admin
 * @subpackage scripts
 */
class Scripts extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    ini_set('memory_limit', '512M');
  }

  function nonzeros()
  {
    $this->load->model('htw_user', 'user');
    $users = $this->user->all();
    foreach( $users as $user )
    {
      $this->user->load( $user );
      if( $this->user->balance() != 0 )
        echo '<a href="'.site_url('admin/loginAs/'.$this->user->id).'">'.$this->user->user_name.'</a> : '. $this->user->balance().'<br />'; 
    }
  }

  /*
  * Read all the design contests and make transfers
  * for every item
  *
  */
  function p2l()
  {
    $this->load->model('project');
    $this->load->model('ledger');
    $contests = $this->project->db->where('start_date IS NOT NULL', null)->get('dt_projects')->result();
    $index = 1; 
    foreach( $contests as $contest )
    {
      $this->project->load( $contest );
      $this->project->initializeProject($this->project->project_type_id, $this->project->budget_type_id);
      echo $index.' .<br />'; 
      echo '<strong>'.$this->project->name.' ( '. $this->project->project_get_project_id(). ') : </strong><br />';
      echo 'Listing fee: '. $this->project->adminFee().'<br />';
      // Transfer the listing fee to HTW
      ledger::transfer( $this->project->adminFee(), $this->project->owner_id, $this->project->project_get_project_id(), ledger::$_TYPE['fees'], null, null, null, null, null, null, 'Listing fee for '.$this->project->name );
      echo 'Commission: '. $this->project->tourneyCharge().'<br />';
      // Transfer the commision to HTW
      ledger::transfer( $this->project->tourneyCharge(), $this->project->owner_id, $this->project->project_get_project_id(), ledger::$_TYPE['commission'], null, null, null, null, null, null, 'Commission for '.$this->project->name );
      $p_i = 1;
      foreach( $this->project->prizes() as $prize )
      {
        $amount = $prize->amount - $prize->amount * project::$_TOURNEY_PERCENT;
        echo 'Prize '.$p_i.': '.$amount.'<br />';
        ledger::transfer( $amount , $this->project->owner_id, $this->project->project_get_project_id(), ledger::$_TYPE['prize'], null, null, null, null, null, null, 'Prize for '.$this->project->name );
        $p_i++;
        // Transfer the Prizes - commision to HTW?
      }
      foreach( $this->project->features('paid') as $feature )
      {
        echo $feature['name'].': '.$feature['price'].'<br />'; 
        ledger::transfer( $feature['price'], $this->project->owner_id, $this->project->project_get_project_id(), ledger::$_TYPE['options'], null, null, null, null, null, null, $feature['name'].' for '.$this->project->name );
        // Transfer the feature fee to HTW
      }
      echo 'Tax: '. $this->project->tax(). '<br />';
      if( $this->project->tax() > 0 )
        ledger::transfer( $this->project->tax(), $this->project->owner_id, $this->project->project_get_project_id(), ledger::$_TYPE['taxes'], null, null, null, null, null, null, 'Tax for '.$this->project->name );
      // Transfer the Tax to HTW
      echo '<br /><hr />';
      $index++;
    }
  }

}
