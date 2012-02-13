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

  function createEntryThumb($entryId)
  {
    $this->load->model('entry');
    $this->load->library('s3');
    $this->load->helper('s3_auth');

    $this->entry->read($entryId);

    $image = $this->s3->getObject($this->entry->name(), $this->entry->file()->type()->bucket);
    $link = './application/tmp/'.$this->entry->name();
    file_put_contents($link, $image);

    $this->entry->createThumb($link);
    unlink($link);
  }

  function saveJob($jobId)
  {
    $this->load->model('job');
    $this->job->read($jobId);
    $this->job->save();
  }

  function saveContest($contestId)
  {
    $this->load->model('project');
    $this->project->read($contestId);
    $this->project->save();
  }

  function migrateAvatars()
  {
    echo 'Migrating Avatars';
    $this->load->model('htw_user','user',true);
    $users = $this->user->get(array('avatar_type' => 1));
    $data = array();
    foreach ($users as $user)
    {
      $id = $user->id;
      $name = $id.'.png';

      $data[] = array
      (
        'name' => $name,
        'hashed_name' => $name,
        'type' => 14,
        'date' => date('Y-m-d H:i:s'),
        'source_id' => $id,
        'owner_id' => $id,
        'in_bucket' => 1,
        'mime_type' => 'image/png'
      );
    }
    $this->db->insert_batch('files', $data);
    echo 'Done!';
    exit();
  }

  function migrateEntries()
  {
    ini_set('memory_limit', '2G');
    echo 'Migrating Entries';
    $this->load->model('entry');
    $entries = $this->entry->all();
    $data = array();
    foreach ($entries as $entry)
    {
      $id = $entry->id;
      $name = $id.'.png';

      $data[] = array
      (
        'name' => $name,
        'hashed_name' => $name,
        'type' => 13,
        'date' => date('Y-m-d H:i:s'),
        'source_id' => $id,
        'owner_id' => $entry->designer_id,
        'in_bucket' => 1,
        'mime_type' => 'image/png'
      );
    }
    $this->db->insert_batch('files', $data);
    echo 'Done!';
    exit();
  }

  function createSecurityQuestions()
  {
    $this->load->model('htw_user', 'user');
    $this->load->model('securityquestion', 'sq');
    $users = $this->user->db->order_by('id')->get('users')->result();
    $i = 0;
    foreach ($users as $user) 
    {
      $i++;
      $this->user->load( $user );
      
      if( 
          !$this->user->securityQuestion()->exists() and 
          ( count( $this->user->withdrawalMethods() ) > 0 or 
            count( $this->user->paymentMethods() ) > 0 
          )
        )
      {
        $this->sq->question = 'What is your password';
        $this->sq->answer = $this->user->password;
        $this->sq->user_id = $this->user->id;
        $this->sq->date = date('Y-m-d H:i:s');
        $this->sq->deleted = 0;
        $this->sq->save();
        $this->sq->clear();
      }
    }
    echo 'processed '.$i.' users';
  }
}
