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

  /**
   * patch expiry dates of credit cards
   */
  function patchExpiryDates($pass = null)
  {
    if( $pass !== '6810006839' )
      return;

    $this->load->library('beanstream');
    $this->load->model('paymentmethod', 'paymentMethod', true);

    $results = $this->db->where('expired', null)->get('payment_methods')->result();
    foreach ($results as $data)
    {
      $this->paymentMethod->load($data);
      $response = $this->beanstream->queryProfile($this->paymentMethod->code);

      if (isset($response['trnCardExpiry']))
      {
        $expiryString = $response['trnCardExpiry'];
        if (preg_match('/(\d\d)(\d\d)/', $expiryString, $matches))
        {
          $month = $matches[1];
          $year = $matches[2];

          $this->paymentMethod->expired = date('Y-m-d', strtotime("20{$year}-{$month}-01 first day of next month"));
          $this->paymentMethod->save();
        }

      }

    }

  }

  /**
   * update user badges
   */
  function updateUserBadges($pass = null)
  {
    if( $pass !== '6810006839' )
      return;

    ini_set('memory_limit', '256M');

    $this->load->model('htw_user', 'user', true);
    $this->load->model('paymentmethod', 'paymentMethod', true);

    $users = $this->db->get('users')->result();
    foreach ($users as $data)
    {
      $this->user->load($data);

      if ($this->paymentMethod->readFirstRow(array(
        'user_id = ' => $this->user->id,
        'status = ' => PaymentMethod::$_STATUSES['active'])))
      {
        $this->user->setBadge('has-paid');
      }

      $this->user->updateVerifiedPaymentBadge();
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

