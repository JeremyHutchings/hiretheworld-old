<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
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

    $this->load->helper('script_auth');
    script_auth();

    ini_set('memory_limit', '512M');
  }

  function batchProcessWithdrawals($start_date, $end_date, $pass = null) 
  {
    $this->load->model('withdrawal', 'withdrawal', true);

    $withdrawals = $this->db->query("SELECT `withdrawals`.* FROM `withdrawals` where `withdrawals`.`status` = " .withdrawal::$_STATUS['Requested']. " AND `withdrawals`.`date` >= '". $start_date. "' and `withdrawals`.`date` <= '". $end_date. "'")->result();
    foreach( $withdrawals as $withdrawal ) 
    {
      $this->withdrawal->read($withdrawal->id);
      if( $this->withdrawal->exists() )
      {
        $this->withdrawal->status = withdrawal::$_STATUS['Processed'];
        $this->withdrawal->save();
      }
    }

  }

  function withdrawables($pass)
  {
    $users = $this->db->query("SELECT DISTINCT(secondary_user_id) as user_id FROM invoices where secondary_user_id is NOT NULL")->result();
    $this->load->model('dt_user', 'user', true);
    $total = 0;
    $fraud_user_ids = array(24970, 4402, 23986, 24595, 25783,25806, 25899, 24693, 25118, 25474, 26388, 25865, 25783, 25806,25899, 24693, 25118, 25474, 26388, 25865, 29685, 29310, 28422, 30511, 30129, 30871, 31006, 32063, 33254, 33510, 34289, 35014, 18621, 18622);

    echo '<table><tr><th>User ID</th><th>User Name</th><th>Amount</th><th>Has Fraud</th></tr>';
    foreach($users as $user)
    {
      $this->user->read($user->user_id);
      $this->user->withdrawable = $this->user->withdrawable();
      if ( $this->user->withdrawable > 0 ) {
        $this->user->hasFraud = false;
        $contests = $this->user->contests('provider');
        foreach($contests as $contest) {
          if( in_array($contest->owner_id, $fraud_user_ids) ) {
            $this->user->hasFraud = true;
          }
        }
        $total += $this->user->withdrawable;
        echo '<tr><td><a href="'.site_url('admin/loginAs/'.$this->user->id).'">'.$this->user->id.'</a></td><td>'.$this->user->user_name.'</td><td>'.$this->user->withdrawable.'</td><td>';
        if( $this->user->hasFraud ) {
          echo 'YES';
        } else {
          echo 'NO';
        }
        echo '</td></tr>';    
      }
    }
    echo '<tr><td>Total: </td><td>'.$total.'</td></tr>';
    echo '</table>';

  }
  function createEntryThumb($entryId, $pass = null)
  {
    $this->load->model('entry');
    $this->load->library('s3');
    $this->load->helper('s3_auth');

    $this->entry->read($entryId);
    $this->entry->file()->createThumb(350, './application/files/entry.png');
    $this->entry->file()->createThumb(100, './application/files/entry-small.png', 'small_thumb_bucket');
  }

  function saveJob($jobId, $pass = null)
  {
    $this->load->model('job');
    $this->job->read($jobId);
    $this->job->save();
  }

  function saveContest($contestId, $pass = null)
  {
    $this->load->model('project');
    $this->project->read($contestId);
    $this->project->save();
    if( $this->project->status == project::$_STATUS['Complete']
     or $this->project->status == project::$_STATUS['Wrap Up'] )
      $this->project->updateEntriesRanks();
  }

  function pickWinner( $entry_id, $rank, $pass = null )
  {
    $this->load->model('entry');
    $this->entry->read( $entry_id );
    $this->entry->setWinner($rank);
    $this->entry->project()->updateEntriesRanks();
    $this->entry->project()->refunded = 1;
    $this->entry->project()->complete();
  }

  function generateWorkDiary($assignment_id, $entries, $pass=null)
  {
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

      $rand_timestamp = mt_rand(strtotime('2012-04-02 00:00:00'),strtotime('+2 days'));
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

      $workdiary->start_timestamp = dbtime($start_timestamp);
      $workdiary->end_timestamp = dbtime($end_timestamp);
      $workdiary->timestamp = dbtime(mt_rand($start_timestamp, $end_timestamp));


      $workdiary->percent_complete = mt_rand(0,100);
      $workdiary->status = mt_rand(0,5);
      $workdiary->type = mt_rand(1, 2);
      $workdiary->deleted = mt_rand(0,1);
      $workdiary->interval = 100000;
      $workdiary->pay_period = date('YW', $start_timestamp);
      $workdiary->client_guid = 'SYSTEM';
      $workdiary->new_offset = 0;
      $workdiary->old_offset = 0;
      $workdiary->created_date = dbtime();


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
        $workdiary->start_timestamp = dbtime($start_time);
        $workdiary->end_timestamp = dbtime($last_end);
        $workdiary->timestamp = dbtime(mt_rand($start_time, $last_end));
        $workdiary->percent_complete = mt_rand(0,100);
        $workdiary->status = 3;
        $workdiary->type = 2;
        $workdiary->deleted = 0;
        $workdiary->interval = 100000;
        $workdiary->pay_period = date('YW', $start_time);
        $workdiary->client_guid = 'SYSTEM';
        $workdiary->new_offset = 0;
        $workdiary->old_offset = 0;
        $workdiary->created_date = dbtime();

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

  /**
   * patch expiry dates of credit cards
   */
  function patchExpiryDates($pass = null)
  {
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

      $this->paymentMethod->expired = dbdate(strtotime("20{$year}-{$month}-01 first day of next month"));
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
    ini_set('memory_limit', '512M');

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

  // Run once to update date columns which have not been set on older items
  // Need for lastmod date for sitemap
  function updateDatabaseDates()
  {
    $this->db->query('UPDATE `fr_jobs` SET `last_change_date` = `close_date` WHERE `last_change_date` IS NULL AND `close_date` IS NOT NULL');
    $this->db->query('UPDATE `fr_jobs` SET `last_change_date` = `estimated_end_date` WHERE `last_change_date` IS NULL AND `estimated_end_date` IS NOT NULL');
    $this->db->query('UPDATE `fr_jobs` SET `last_change_date` = `estimated_start_date` WHERE `last_change_date` IS NULL AND `estimated_start_date` IS NOT NULL');

    $this->db->where('`deleted` = 0 AND `draft` = 0 AND `status` IN (2,3,4) AND id NOT IN (SELECT `source_id` FROM `projects_features` WHERE `feature_id` IN (3, 4, 10, 11, 18))');
    $result = $this->db->get('dt_projects');
    foreach ($result->result() as $row)
    {
      $change_date = $row->start_date;
      $rated_date = $row->last_rated;
      $extend_date = $row->extended;

      $this->db->where(array('project_id' => $row->id));
      $this->db->order_by('date', 'desc');
      $result2 = $this->db->get('dt_entries');
      foreach ($result2->result() as $row2)
      {
        $entry_date = $row2->date;
      }

      if($rated_date > $change_date)
        $change_date = $rated_date;

      if($extend_date > $change_date)
        $change_date = $extend_date;

      if($entry_date > $change_date)
        $change_date = $entry_date;

      $this->db->where(array('project_id' => $row->id, 'deleted' => 0, 'withdrawn' => 0, 'date >' => 0));
      $this->db->query('UPDATE `dt_entries` SET `date` = "'.$change_date.'" WHERE `date` IS NULL AND `project_id`='.$row->id);
    }

    $this->db->query('UPDATE `users` SET `last_active` = `registration_date` WHERE registration_date IS NOT NULL AND `last_active` IS NULL ;');

    $this->db->query('UPDATE fr_jobs SET subcategory_id = NULL WHERE subcategory_id NOT IN (SELECT id FROM skills_and_subcategories)');
    echo "done";
  }

  /**
   * reverse a list of invoice ids
   *
   * manually populate elements inside $invids
   */
  function reverseInvoices()
  {
    // invoice ids to cancel
    $invids = array(
15956, 15957
);



    if (empty($invids))
    {
      return;
    }

    $this->load->model('ledger', 'ledger', true);
    $this->load->model('invoice', 'invoice', true);

    // call Invoice::cancelByTransactionId to cancel
    Invoice::cancelByInvoiceId($invids, false, false);
  }

  /**
   * cancel a list of invoices
   *
   * manually populate elements inside $trxIds
   */
  function cancelByTransactionId()
  {
    $trx_ids = array(36367, 36447);

    $this->load->model('ledger', 'ledger', true);
    $this->load->model('invoice');
    invoice::cancelByTransactionId($trx_ids);

  }

  /**
   * initial run all security checks
   */
  function runSecurityChecks()
  {
    // run security checks on all winning entries
    $this->load->model('security_checks', 'security_checks', true);
    $this->load->model('entry', 'entry', true);

    $count = 0;

    $entries = $this->db->where('is_winner', 1)->get('dt_entries')->result();
    foreach ($entries as $entry)
    {
      $count++;

      $entry_id = SystemProject::scache_project_id('entry', $entry->id);
      if (empty($entry_id))
      {
        echo "<p>skipped {$entry->id}</p>";
        continue;
      }

      $this->security_checks->reset();
      $confidence = $this->security_checks->run_check(null, $entry_id, $entry->date);
      $this->security_checks->save();

      view_raw_response("<p>entry {$entry->id}: {$confidence}</p>\n");
    }

  }

  function checkCSS()
  {
    $assets = array();
    $assets[]['style_sheets'] = array();

    /* Patterns */
    $listCSS = array('HTW/pagination.css', 'HTW/headers.css', 'HTW/button-tabs.css', 'HTW/icons.css', 'HTW/tables.css', 'HTW/sidebar.css', 'HTW/completeness-bar.css');
    $viewCSS = array('HTW/headers.css', 'HTW/button-tabs.css', 'HTW/icons.css', 'HTW/tables.css', 'HTW/tooltip.css', 'HTW/frames.css');
    $xmppJS = array('jquery/strophe.js', 'jquery/strophe.muc.js', 'jquery/strophe.cm.js', 'jquery/base64.js', 'HTW/xmpp.js', 'HTW/comments.js', 'jquery/modal.js');


    // DESIGN TOURNEY
    $assets[]['style_sheets'] = array_merge($viewCSS, array('designtourney/progressbar.css', 'designtourney/comments.css', 'HTW/slider.css', 'designtourney/stats.css', 'designtourney/header.css', 'designtourney/contest-brief.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('designtourney/progressbar.css', 'designtourney/comments.css', 'HTW/slider.css', 'designtourney/stats.css', 'designtourney/header.css', 'designtourney/contest-brief.css', 'forms/registration.css'));
    $assets[]['style_sheets'] = array('designtourney/progressbar.css', 'HTW/comments.css', 'HTW/headers.css', 'HTW/tables.css', 'HTW/frames.css', 'HTW/icons.css', 'HTW/button-tabs.css', 'HTW/rating.css', 'HTW/thumbnailScroller.css', 'designtourney/stats.css', 'designtourney/comments.css', 'HTW/did-you-know.css', 'designtourney/mkt.css', 'designtourney/entry.css', 'designtourney/header.css', 'designtourney/contest-brief.css', 'HTW/slider.css', 'HTW/mini-profiles.css');
    $assets[]['style_sheets'] = array('designtourney/codeofconduct.css');
    $assets[]['style_sheets'] = array('designtourney/payment.css', 'forms/new_credit_card.css');
    $assets[]['style_sheets'] = array('designtourney/list.css');
    $assets[]['style_sheets'] = array_merge($viewCSS, array('designtourney/progressbar.css', 'HTW/comments.css', 'scalable-content/skills-lists.css', 'HTW/pagination.css', 'HTW/rating.css', 'HTW/slider.css', 'designtourney/stats.css', 'designtourney/entries.css', 'designtourney/rate.css', 'designtourney/comments.css', 'HTW/did-you-know.css',  'designtourney/mkt.css', 'designtourney/mkt_banner.css' , 'designtourney/header.css', 'designtourney/contest-brief.css'));
    $assets[]['style_sheets'] = array('designtourney/progressbar.css', 'forms/new_credit_card.css', 'designtourney/add-ons.css', 'HTW/tooltip.css', 'HTW/headers.css', 'HTW/tables.css', 'HTW/frames.css', 'HTW/icons.css', 'HTW/button-tabs.css', 'designtourney/stats.css', 'designtourney/comments.css', 'designtourney/header.css', 'designtourney/contest-brief.css', 'HTW/slider.css');
    $assets[]['style_sheets'] = array('designtourney/progressbar.css', 'HTW/comments.css', 'HTW/tooltip.css', 'HTW/slider.css', 'HTW/tables.css', 'HTW/headers.css', 'HTW/button-tabs.css', 'HTW/icons.css', 'HTW/frames.css', 'designtourney/stats.css', 'designtourney/wrap-up.css', 'HTW/rating.css', 'designtourney/comments.css', 'HTW/did-you-know.css',  'designtourney/mkt.css', 'designtourney/header.css', 'designtourney/contest-brief.css');
    $assets[]['style_sheets'] = array('HTW/frames.css', 'HTW/tooltip.css', 'HTW/headers.css', 'designtourney/congrats.css', 'HTW/icons.css', 'designtourney/header.css');
    $assets[]['style_sheets'] = array_merge($listCSS, array('HTW/contests-vs-freelance.css'));
    $assets[]['style_sheets'] = array('designtourney/list.css');
    $assets[]['style_sheets'] = array('designtourney/add-ons.css', 'HTW/contact-us.css', 'HTW/chosen.css', 'HTW/frames.css', 'HTW/slider.css', 'HTW/modal.css', 'HTW/button-tabs.css', 'designtourney/budget-level.css', 'path-to-x.css', 'forms/new_credit_card.css');
    $assets[]['style_sheets'] = array_merge($viewCSS, array('designtourney/examples.css', 'HTW/portal.css', 'HTW/jquery.fancybox-1.3.4.css', 'HTW/pagination.css', 'HTW/modal.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS , array('designtourney/hon_entries.css', 'designtourney/hon_preview.css',  'HTW/pagination.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS , array('designtourney/hon_entries.css', 'designtourney/hon_rating.css', 'HTW/pagination.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS , array('designtourney/hon_entries.css', 'designtourney/hon_done.css', 'HTW/pagination.css'));

    // IDEA CONTEST
    $assets[]['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/header.css', 'designtourney/comments.css');
    $assets[]['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/header.css', 'HTW/rating.css', 'HTW/portal.css', 'idea-contests/text_gallery.css', 'idea-contests/simplerating.css', 'HTW/pagination.css');
    $assets[]['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/form.css');
    $assets[]['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/header.css', 'HTW/rating.css', 'HTW/portal.css', 'idea-contests/text_gallery.css', 'idea-contests/simplerating.css', 'HTW/pagination.css', 'idea-contests/discussion.css', 'designtourney/comments.css');
    $assets[]['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/header.css', 'designtourney/comments.css');
    $assets[]['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/header.css', 'designtourney/comments.css');
    $assets[]['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/header.css', 'idea-contests/wrap-up.css', 'HTW/rating.css', 'designtourney/comments.css');
    $assets[]['style_sheets'] = array('idea-contests/list.css', 'HTW/icons.css');
    $assets[]['style_sheets'] = array('idea-contests/list.css');
    $assets[]['style_sheets'] = array('HTW/pagination.css', 'idea-contests/list.css');
    $assets[]['style_sheets'] = array('HTW/tooltip.css', 'idea-contests/new.css');
    $assets[]['style_sheets'] = array('HTW/plot.css');
    $assets[]['style_sheets'] = array('viral-contests/contests/new.css', 'HTW/portal.css');
    $assets[]['style_sheets'] = array('viral-contests/contests/index.css', 'HTW/portal.css');
    $assets[]['style_sheets'] = array('HTW/modal.css', 'HTW/tooltip.css', 'viral-contests/contests/create.css', 'viral-contests/contests/ds-font.css', );
    $assets[]['style_sheets'] = array( 'HTW/portal.css', 'viral-contests/contests/brief-preview.css');
    $assets[]['style_sheets'] = array('HTW/portal.css', 'HTW/jqdialog.css', 'HTW/modal.css', 'viral-contests/contests/header.css', 'viral-contests/contests/payment.css');
    $assets[]['style_sheets']= array_merge( $viewCSS, array('HTW/portal.css', 'HTW/jqdialog.css', 'HTW/modal.css', 'viral-contests/contests/header.css', 'viral-contests/contests/brief.css'));
    $assets[]['style_sheets']= array_merge( $viewCSS, array('HTW/pagination.css', 'HTW/portal.css', 'HTW/jqdialog.css', 'HTW/modal.css', 'viral-contests/contests/header.css', 'viral-contests/contests/entries.css', 'viral-contests/contests/comments.css', 'HTW/rating.css', 'HTW/plot.css'));
    $assets[]['style_sheets']= array_merge( $viewCSS, array('HTW/pagination.css', 'HTW/portal.css', 'HTW/jqdialog.css', 'HTW/modal.css', 'viral-contests/contests/header.css', 'viral-contests/contests/client-analytics.css', 'HTW/rating.css', 'HTW/plot.css'));
    $assets[]['style_sheets']= array_merge( $viewCSS, array('HTW/portal.css', 'HTW/jqdialog.css', 'HTW/modal.css', 'viral-contests/contests/header.css', 'viral-contests/contests/my-pitches-page.css', 'HTW/tooltip.css'));
    $assets[]['style_sheets']= array_merge( $viewCSS, array('HTW/portal.css', 'HTW/jqdialog.css', 'HTW/modal.css', 'viral-contests/contests/header.css', 'viral-contests/contests/leaderboards.css', 'HTW/tooltip.css'));
    $assets[]['style_sheets']= array_merge( $viewCSS, array('HTW/jqdialog.css', 'HTW/modal.css', 'viral-contests/contests/header.css', 'viral-contests/contests/pitch-form.css', 'HTW/tooltip.css'));
    $assets[]['style_sheets']= array_merge( $viewCSS, array('HTW/jqdialog.css', 'HTW/modal.css', 'viral-contests/contests/header.css', 'viral-contests/contests/video-form.css', 'HTW/tooltip.css'));
    $assets[]['style_sheets']= array_merge( $viewCSS, array('HTW/portal.css', 'HTW/jqdialog.css', 'HTW/modal.css', 'viral-contests/contests/header.css', 'viral-contests/contests/approve-pitches.css', 'HTW/tooltip.css'));
    $assets[]['style_sheets']= array_merge( $viewCSS, array('HTW/portal.css', 'HTW/jqdialog.css', 'HTW/modal.css', 'viral-contests/contests/header.css', 'viral-contests/contests/approve-videos.css', 'HTW/tooltip.css', 'HTW/rating.css'));

    //
    $assets[]['style_sheets'] = array('users/announcement-widget.css', 'HTW/project-posting.css', 'users/relationship.css', 'HTW/modal.css', 'HTW/chosen.css', 'HTW/slider.css', 'HTW/frames.css', 'HTW/mini-profiles.css', 'projects/new-browse.css', 'HTW/portal.css', 'HTW/pagination.css');
    $assets[]['style_sheets']= array('users/announcement-widget.css', 'HTW/portal.css', 'HTW/slider.css', 'HTW/modal.css', 'HTW/pagination.css', 'projects/browse.css', 'HTW/widget.css');
    $assets[]['style_sheets'] = array('admin/admin-welcome.css');
    $assets[]['style_sheets'] = array('admin/report.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'HTW/sorter.css', 'HTW/tooltip.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'HTW/sorter.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'HTW/modal.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'HTW/pagination.css', 'admin/admin-header.css','admin/mkt.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'admin/admin-header.css', 'HTW/pagination.css', 'admin/report.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'admin/withdrawals.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'admin/leaderboard.css', 'HTW/modal.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'HTW/modal.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'HTW/modal.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'HTW/modal.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'admin/report.css', 'HTW/pagination.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'HTW/tooltip.css', 'admin/promo-codes.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'HTW/tooltip.css', 'admin/edit.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css','HTW/tooltip.css', 'admin/edit.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'HTW/jquery.Jcrop.css', 'admin/report.css', 'HTW/pagination.css', 'admin/admin-header.css','admin/mkt.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'HTW/pagination.css', 'admin/admin-header.css', 'admin/report.css');
    $assets[]['style_sheets'] = array('HTW/frames.css', 'HTW/button-tabs.css','admin/admin-header.css', 'admin/landing_pages.css', 'HTW/modal.css');
    $assets[]['style_sheets'] = array('HTW/frames.css', 'HTW/button-tabs.css','admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/pagination.css', 'HTW/frames.css', 'HTW/button-tabs.css','admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('HTW/button-tabs.css', 'admin/admin-header.css');
    $assets[]['style_sheets'] = array('home/how-it-works.css');
    $assets[]['style_sheets'] = array('home/careers.css');
    $assets[]['style_sheets'] = array('HTW/contact-us.css', 'home/contact-us.css', 'home/help.css');
    $assets[]['style_sheets'] = array('home/start-contest.css');
    $assets[]['style_sheets'] = array('HTW/frames.css', 'HTW/project-posting.css', 'home/freelance.css');
    $assets[]['style_sheets'] = array('HTW/widget.css', 'HTW/completeness-bar.css', 'HTW/icons.css', 'HTW/sidebar.css', 'HTW/frames.css', 'users/home.css', 'HTW/tri-state-checkbox.css', 'users/announcement-widget.css');
    $assets[]['style_sheets'] = array('HTW/widget.css', 'HTW/completeness-bar.css', 'HTW/icons.css', 'HTW/sidebar.css', 'HTW/frames.css', 'users/home.css', 'users/home-choose.css', 'users/announcement-widget.css');
    $assets[]['style_sheets'] = array('HTW/completeness-bar.css', 'HTW/icons.css', 'HTW/sidebar.css', 'users/path-freelance.css', 'HTW/tri-state-checkbox.css');
    $assets[]['style_sheets'] = array('home/login-registration.css', 'users/connect.css', 'home/help.css');
    $assets[]['style_sheets'] = array('home/test.less', 'home/login-registration.css', 'home/help.css');
    $assets[]['style_sheets'] = array();
    $assets[]['style_sheets'] = array('users/expectations-page.css');
    $assets[]['style_sheets'] = array('users/changes-page.css');
    $assets[]['style_sheets'] = array('users/relationship.css', 'HTW/modal.css', 'HTW/chosen.css', 'HTW/slider.css', 'HTW/frames.css', 'HTW/mini-profiles.css', 'users/browse.css', 'HTW/portal.css', 'HTW/pagination.css');
    $assets[]['style_sheets'] = array_merge($listCSS, array('users/my-freelancers.css', 'HTW/frames.css'));
    $assets[]['style_sheets'] = array('HTW/frames.css', 'HTW/chosen.css', 'HTW/icons.css', 'HTW/headers.css', 'HTW/button-tabs.css','HTW/modal.css', 'HTW/portal.css', 'HTW/tooltip.css', 'users/profile.css', 'users/relationship.css', 'users/profile-approval.css', 'HTW/pagination.css', 'path-to-x.css', 'freelance/posting-level.css', 'forms/new_credit_card.css', 'forms/registration.css', 'forms/login.css');
    $assets[]['style_sheets'] = array('HTW/frames.css', 'HTW/icons.css', 'HTW/headers.css', 'users/profile.css');
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/chosen.css', 'HTW/portal.css', 'HTW/pagination.css', 'users/profile.css', 'users/profile-approval.css'));
    $assets[]['style_sheets'] = array_merge($listCSS, array('users/connect.css', 'users/settings.css', 'HTW/popup.css'));
    $assets[]['style_sheets'] = array_merge($listCSS, array('HTW/tri-state-checkbox.css', 'users/settings.css', 'HTW/popup.css'));
    $assets[]['style_sheets'] = array_merge($listCSS, array('users/settings.css'));
    $assets[]['style_sheets'] = array_merge($listCSS, array('users/settings.css', 'HTW/frames.css'));
    $assets[]['style_sheets'] = array_merge($listCSS, array('users/financials.css', 'HTW/portal.css'));
    $assets[]['style_sheets'] = array_merge($listCSS, array('HTW/portal.css'));
    $assets[]['style_sheets'] = array_merge($listCSS, array('HTW/modal.css', 'HTW/portal.css', 'forms/new_credit_card.css'));
    $assets[]['style_sheets'] = $listCSS;
    $assets[]['style_sheets'] = array_merge($listCSS, array('HTW/modal.css', 'messages/messages.css'));
    $assets[]['style_sheets'] = array('HTW/headers.css', 'HTW/button-tabs.css', 'HTW/sidebar.css', 'HTW/tri-state-checkbox.css', 'HTW/completeness-bar.css', 'users/connect.css');

    //FREELANCE
    $assets[]['style_sheets'] = array_merge($listCSS, array('freelance/list.css', 'HTW/contests-vs-freelance.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('freelance/header.css', 'HTW/mini-profiles.css', 'HTW/jquery.fancybox-1.3.4.css', 'freelance/job-brief-expander.css', 'freelance/negotiation.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('freelance/header.css', 'HTW/mini-profiles.css', 'HTW/jquery.fancybox-1.3.4.css', 'freelance/job-brief-expander.css', 'freelance/negotiation.css', 'forms/registration.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/comments.css', 'freelance/header.css', 'HTW/jquery.fancybox-1.3.4.css', 'HTW/mini-profiles.css', 'freelance/application.css',  'freelance/message-box.css', 'freelance/discussion-board.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('freelance/header.css', 'HTW/jquery.fancybox-1.3.4.css', 'HTW/mini-profiles.css', 'freelance/negotiation.css', 'forms/new_credit_card.css'));
    $assets[]['style_sheets'] = array('HTW/contact-us.css', 'HTW/frames.css','HTW/chosen.css', 'HTW/modal.css', 'path-to-x.css', 'freelance/posting-level.css', 'forms/new_credit_card.css', 'forms/registration.css');
    $assets[]['style_sheets'] = array( 'HTW/new-contact-us.css', 'HTW/frames.css', 'HTW/chosen.css', 'HTW/modal.css', 'path-to-x-2.css', 'freelance/posting-level.css', 'forms/new_credit_card.css', 'forms/registration.css', 'HTW/slider.css');
    $assets[]['style_sheets'] = array('HTW/frames.css', 'path-to-x-2.css','forms/new_job_new_credit_card.css', 'forms/new_job_registration.css');
    $assets[]['style_sheets'] = array_merge($viewCSS, array('freelance/header.css', 'HTW/jquery.fancybox-1.3.4.css', 'HTW/mini-profiles.css', 'freelance/view.css', 'freelance/discussion-board.css', 'scalable-content/skills-lists.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/comments.css', 'freelance/header.css', 'HTW/jquery.fancybox-1.3.4.css', 'HTW/mini-profiles.css', 'freelance/candidates.css',  'freelance/message-box.css', 'freelance/discussion-board.css' ));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'forms/new_credit_card.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/comments.css', 'HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'freelance/message-box.css',  'forms/new_credit_card.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/comments.css', 'HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'freelance/files.css', 'freelance/message-box.css', 'forms/new_credit_card.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/jquery.fancybox-1.3.4.css', 'HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'freelance/workdiary.css', 'HTW/slider.css', 'forms/new_credit_card.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'forms/new_credit_card.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'path-to-x.css', 'forms/new_credit_card.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'forms/new_credit_card.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'forms/new_credit_card.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/sidebar.css', 'HTW/message-counter.css', 'freelance/assignment.css', 'forms/new_credit_card.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('freelance/end-contract.css', 'HTW/rating.css', 'HTW/modal.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('freelance/end-contract.css', 'HTW/rating.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('HTW/jquery.fancybox-1.3.4.css', 'HTW/credibility-bar.css', 'scalable-content/mkt.css', 'HTW/featured-in.css', 'HTW/frames.css','HTW/mini-profiles.css','HTW/project-posting.css','scalable-content/keyword-page.css', 'scalable-content/skills-lists.css'));
    $assets[]['style_sheets'] = array_merge($viewCSS, array('scalable-content/mkt.css', 'scalable-content/skills-lists.css'));
    $assets[]['style_sheets'] = array('scalable-content/mkt.css', 'scalable-content/contest-page.css', 'HTW/contest-posting.css', 'HTW/did-you-know.css', 'designtourney/mkt.css', 'scalable-content/skills-lists.css', 'HTW/featured-in.css', 'HTW/frames.css');
    $assets[]['style_sheets'] = array('HTW/contest-posting.css', 'HTW/pagination.css');
    $assets[]['style_sheets'] = array_merge(array('HTW/widget.css', 'referrals/invite-your-friends.css', 'HTW/frames.css', 'HTW/bootstrap.css'), $viewCSS);
    $assets[]['style_sheets'] = array_merge(array('HTW/widget.css', 'referrals/contest-contest.css', 'HTW/frames.css'), $viewCSS);
    $assets[]['style_sheets'] = array('landing-pages/landing-pages.css');
    $assets[]['style_sheets'] = array_merge(array('HTW/did-you-know.css', 'scalable-content/mkt.css', 'landing-pages/layout-1.css'), $viewCSS);
    $assets[]['style_sheets'] = array_merge(array('HTW/did-you-know.css', 'scalable-content/mkt.css', 'landing-pages/layout-2.css', 'HTW/featured-in.css', 'HTW/contest-posting.css', 'scalable-content/skills-lists.css'), $viewCSS);
    $assets[]['style_sheets'] = array_merge(array('HTW/did-you-know.css', 'scalable-content/mkt.css', 'landing-pages/layout-3.css', 'HTW/map.css', 'HTW/counter.css', 'HTW/contest-posting.css', 'HTW/featured-in.css'), $viewCSS);


    $base_styles = array(
      'header-footer/menu.css',
      'header-footer/list.css',
      'header-footer/icon.css',
      'header-footer/footer.css',
      'header-footer/navbar.css',
      'header-footer/dropdown-login-box.css',
      'HTW/screen.css',
      'HTW/custom.css',
      'HTW/dropdown.css',
      'HTW/ui.css',
      'HTW/buttons.css',
      'HTW/fallr.css',
      'HTW/qtip.css',
      'HTW/inputs.css',
      'HTW/message-counter.css',
      'HTW/social-widgets.css',
      'mkt/type/proximanova.css',
      'HTW/bootstrap-buttons.css'
    );

    set_time_limit(5000);

    $ci = &get_instance();
    $ci->load->library('lessc', 'lessc');

    $ci->lessc->setFormatter("compressed");

    $version = $this->config->item('version');

    foreach( $assets as $index => $styles)
    {
      if( count($styles['style_sheets']) )
      {
        $style_sheets = array_merge($styles['style_sheets'],$base_styles);
        $ci->lessc->clearFiles();

        foreach( $style_sheets as $sheet )
        {
          $ci->lessc->addFile($sheet);
        }

        echo $index . '=>' . $ci->lessc->compileAll(true, '1234') . '<br />';
      }
    }
  }

  function fiximages()
  {
    $this->load->model('entry');
    $this->load->model('project');
    $this->project->read( 3837 );
    $entries = $this->project->entries();

    $this->load->library('s3');
    $this->load->helper('s3_auth');
    foreach( $entries as $entry )
    {
      $this->entry->load( $entry );

      $this->entry->file()->createThumb(350, './application/files/entry.png');
      $this->entry->file()->createThumb(100, './application/files/entry-small.png', 'small_thumb_bucket');
    }
  }

}
