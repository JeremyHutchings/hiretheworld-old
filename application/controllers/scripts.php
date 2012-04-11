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
    if( $this->project->status == project::$_STATUS['Complete']
     or $this->project->status == project::$_STATUS['Wrap Up'] )
      $this->project->updateEntriesRanks();
  }

  function generateWorkDiary($assignment_id, $entries, $pass=null)
  {
    if( $pass !== '6810006839' )
      return;

    $workdiary = $this->load->model_temp('workdiary');
    $lorem = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus molestie lacinia libero. Aenean sit amet erat et nulla elementum lobortis. Aliquam viverra porta egestas. Maecenas ullamcorper, libero eu molestie porta, urna erat ultrices turpis, id faucibus metus magna ac sapien. Curabitur commodo magna sapien, egestas consequat erat. Quisque dapibus urna vitae est vehicula tincidunt. Sed facilisis ullamcorper consectetur. Ut vehicula ullamcorper lectus, vitae tempor odio tempus ac. Suspendisse fermentum vulputate urna non dignissim. Aliquam adipiscing sem vel neque dignissim cursus. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris a dolor non turpis porttitor mollis.';
    $lorem_len = strlen($lorem);

    $next_type = -1;
    $last_end = -1;

    for($i=0;$i<$entries;$i++)
    {
      $add_screenshot = mt_rand(0,1);

      $workdiary->clear();

      $workdiary->assignment_id = $assignment_id;

      $comment_start = mt_rand(0, $lorem_len-140);
      $comment_length = mt_rand(0, 100);

      $workdiary->comment = trim(substr($lorem, $comment_start, $comment_length)); 
      
      $rand_timestamp = mt_rand(strtotime('2012-04-02 00:00:00'),strtotime('2012-04-10 23:59:59'));
      if( $last_end != -1 )
      {
        $j = mt_rand(0,1);
        if($j == 0)
        {
          $start_timestamp = $rand_timestamp;
        }
        else
        {
          $start_timestamp = $last_end;
        }
      }
      else
      {
        $start_timestamp = $rand_timestamp;
      }


      $end_timestamp = $start_timestamp + 600;
      $last_end = $end_timestamp;

      $workdiary->start_timestamp = date('Y-m-d H:i:s', $start_timestamp);
      $workdiary->end_timestamp = date('Y-m-d H:i:s', $end_timestamp);
      $workdiary->timestamp = date('Y-m-d H:i:s', mt_rand($start_timestamp, $end_timestamp));


      $workdiary->percent_complete = mt_rand(0,100);
      $workdiary->status = mt_rand(0,5);
      $workdiary->type = mt_rand(1, 2);
      $workdiary->deleted = mt_rand(0,1);
      $workdiary->interval = 100000;
      $workdiary->pay_period = date('YW', $start_timestamp);

      $workdiary->save();

      if( $add_screenshot )
      {
        $this->db->query("
          INSERT INTO files VALUES(NULL, 'sc51333396483813.png', 'a9fe9bafcefb54ff9f341fb4ef5e55c7.png', 16, '{$workdiary->timestamp}', 0, '{$workdiary->id}',  '/var/www/htw_dev/application/tmp/a9fe9bafcefb54ff9f341fb4ef5e55c7.png', NULL, 2, 'image/png')
        ");
      }
    }

    // Grouped ?
    $grouped = $entries / 6;
    for( $i = 0; $i < $grouped; $i++ )
    {
      $start_time = mt_rand(strtotime('2012-04-02 00:00:00'),strtotime('2012-04-10 23:59:59'));
      $last_end = $start_time + 600;
      $num_updates = mt_rand(2, 6);
      $add_screenshot = mt_rand(0,1);

      for( $j = 0; $j < $num_updates; $j++ )
      {
        $workdiary->clear();

        $workdiary->assignment_id = $assignment_id;
        $workdiary->comment = 'AUTO GENERATED UPDATE'; 
        $workdiary->start_timestamp = date('Y-m-d H:i:s', $start_time);
        $workdiary->end_timestamp = date('Y-m-d H:i:s', $last_end);
        $workdiary->timestamp = date('Y-m-d H:i:s', mt_rand($start_time, $last_end));
        $workdiary->percent_complete = mt_rand(0,100);
        $workdiary->status = 3;
        $workdiary->type = 2;
        $workdiary->deleted = 0;
        $workdiary->interval = 100000;
        $workdiary->pay_period = date('YW', $start_time);

        $workdiary->save();

        $start_time = $last_end;
        $last_end += 600;

        if( $add_screenshot )
        {
          $this->db->query("
            INSERT INTO files VALUES(NULL, 'sc51333396483813.png', 'a9fe9bafcefb54ff9f341fb4ef5e55c7.png', 16, '{$workdiary->timestamp}', 0, '{$workdiary->id}',  '/var/www/htw_dev/application/tmp/a9fe9bafcefb54ff9f341fb4ef5e55c7.png', NULL, 2, 'image/png')
          ");
        }
      }
    }
  }
}
