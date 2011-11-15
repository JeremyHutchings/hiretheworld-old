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
    $this->load->library('operation');
    $contests = $this->project->db->where('start_date IS NOT NULL', null)->get('dt_projects')->result();
    $index = 1; 
    foreach( $contests as $contest )
    {
      $this->project->load( $contest );
      $this->project->initializeProject($this->project->project_type_id, $this->project->budget_type_id);
      $this->operation->newDesignContest( $this->project, null, true );  
    }
  }

}
