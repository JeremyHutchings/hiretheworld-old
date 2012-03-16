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

  function fixAvatars()
  {
    $this->load->model('file');
    $avs = $this->db->where('type', 14)->get('files')->result();
    $this->load->library('s3');
    $this->load->helper('file');
    $this->load->library('image_lib');
    $done = 0;
    $failed = 0;
    foreach ($avs as $av)
    {
      $this->file->clear();
      $this->file->load( $av );
      $content = $this->s3->getObject($this->file->hashed_name, $this->file->type()->bucket);
      $location = file::$_UPLOAD_PATH.$this->file->hashed_name;
      file_put_contents($location, $content);
      $mime = get_mime_by_info($location);
      if( $mime == 'application/xml')
      {
        $failed++;
        echo 'Couldnt find file id '.$this->file->id.' in s3<br />';
        continue;
      }
      if( $mime != 'image/png' )
      {
        $this->image_lib->clear();
        $config['quality'] = 100;
        $config['source_image'] = $location;

        $this->image_lib->initialize($config);
        $this->image_lib->convert();
        $content = file_get_contents($location);
        $mime = get_mime_by_info($location);
        $this->s3->putObject($this->file->hashed_name, $content, $this->file->type()->bucket, 'authenticated-read', $mime, null, true);
      }
      if( !$this->file->createThumb(120, './application/files/avatar.png') )
        echo 'failed for file id '.$this->file->id.'<br />';
      $done++;
    }
    echo 'looped over '.$done.'<br /> failed '.$failed;

  }
}

