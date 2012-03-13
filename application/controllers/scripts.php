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
    // ini_set('memory_limit', '64M');
  }

  function createEntryThumb($entryId, $pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->load->model('entry');
    $this->load->library('s3');
    $this->load->helper('s3_auth');

    $this->entry->read($entryId);
    $this->entry->file()->createThumb(350, './application/files/entry.png');
    $this->entry->file()->createThumb(100, './application/files/entry-small.png', 'small_thumb_bucket');
  }

  function saveJob($jobId, $pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->load->model('job');
    $this->job->read($jobId);
    $this->job->save();
  }

  function saveContest($contestId, $pass = null)
  {
    if( $pass !== '6810006839' )
      return;
    $this->load->model('project');
    $this->project->read($contestId);
    $this->project->save();
  }

  function generateWorkDiary($assignment_id, $entries, $pass=null)
  {
    if( $pass !== '6810006839' )
      return;
    
    $workdiary = $this->load->model_temp('workdiary');
    $lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus molestie lacinia libero. Aenean sit amet erat et nulla elementum lobortis. Aliquam viverra porta egestas. Maecenas ullamcorper, libero eu molestie porta, urna erat ultrices turpis, id faucibus metus magna ac sapien. Curabitur commodo magna sapien, egestas consequat erat. Quisque dapibus urna vitae est vehicula tincidunt. Sed facilisis ullamcorper consectetur. Ut vehicula ullamcorper lectus, vitae tempor odio tempus ac. Suspendisse fermentum vulputate urna non dignissim. Aliquam adipiscing sem vel neque dignissim cursus. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris a dolor non turpis porttitor mollis.';
    $lorem_len = strlen($lorem);

    $next_type = -1;

    for($i=0;$i<$entries;$i++)
    {
      $workdiary->clear();

      $workdiary->assignment_id = $assignment_id;
      $workdiary->type = ($next_type != -1) ? $next_type : rand(1, 5);
      $next_type = ($workdiary->type == 4) ? 5 : -1;
      if($workdiary->type == 3)
        continue;
      $workdiary->status = rand(0, 5);
      $start = mt_rand(0, $lorem_len-140);
      $workdiary->comment = substr($lorem, $start, $start+140); 
      $rand_date = mt_rand(strtotime('2012-03-01 00:00:00'),strtotime('2012-03-30 23:59:59'));
      $workdiary->timestamp = date('Y-m-d H:i:s', $rand_date);
      $workdiary->start_timestamp = date('Y-m-d H:i:s', $rand_date);
      $workdiary->end_timestamp = date('Y-m-d H:i:s', $rand_date);

      $workdiary->save();
    }

  function fixContests()
  {
    $this->load->model('project');
    $projects = $this->project->db->where('start_date is not null', null)->where('refunded', 0)->get('dt_projects')->result();

    foreach( $projects as $project )
    {
      $this->project->load( $project );
      $this->project->initializeProject($this->project->project_type_id, $this->project->budget_type_id);
      $gp_id = $this->project->project_get_project_id();
      $invoice = $this->db->where('secondary_user_id is null', null)->where('project_id', $gp_id)->like('note', 'starting')->get('invoices')->row();
      $p_fee = $this->project->tourneyCharge() + $this->project->fees();
      $i_fee = $invoice->amt_htw;
      if( $p_fee > $i_fee )
        $this->db->update('invoices', array('amt_htw'=> $p_fee), array('id'=> $invoice->id) );
    }
  }

  function fixMensHealth($pass)
  {
    if( $pass !== '6810006839' )
      return;

    // FIX SHARINGS
    $this->db->delete('vt_prizes', array('type'=>4, 'contest_id' => 1));
    $this->db->insert('vt_prizes', array(
      'contest_id' => 1,
      'amount'=>100,
      'type' =>4
      ));

    // EARLY BIRD
    $this->db->insert('vt_prizes', array(
      'contest_id'=> 1,
      'amount'=> 400,
      'type' => 2,
      'award_date' => '2012-03-31 23:59:59'
      ));

    // FIX TITLE
    $this->db->where(array('id'=> 1));
    $this->db->update('vt_contests', array('name', '$5000 Man Up <br />Viral Video Contest'));
  }
}

