<?php
/**
 * Tasks 
 * 
 * @uses CI_Controller
 * @package Viral-Contests
 */
class Tasks extends CI_Controller {

  function __construct()
  {
    parent::__construct();  
    $this->config->setSite('viral_contests');
    $this->load->model('htw_user', 'user', true);
    $this->load->helper('email');
  }

  function youtubeStats( $verification = null )
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->library('youtube');
    $this->load->library('csv');
    $this->load->helper('array');

    $this->load->model('vt_entry', 'entry', true);
    $entries = $this->entry->get( array('status'=>$this->entry->statusId('approved') ) );
    $processed_objects = 0;

    foreach( $entries as $entry )
    {
      $this->entry->clear();
      $this->entry->load($entry);

      $url = $this->youtube->getInsightFile($this->entry->identifier, true);
      $url = parse_url($url);
      $query_array = explode_query_array($url['query']);
      $max_date = $query_array['endtime'] / 1000;
      $start_date = strtotime(' -30 days', $max_date);
      $end_date = $max_date;

      $query_array['user_starttime'] = number_format( $start_date * 1000, 0, '', '');
      $query_array['user_endtime'] = number_format( $end_date * 1000, 0, '', '');
      
      $url_query = implode_query_array($query_array);
      $url = $url['scheme'].'://'.$url['host'].$url['path'].'?'.$url_query;
      
      $file = './application/tmp/insight.zip';
      $file_contents = file_get_contents($url);
      file_put_contents($file, $file_contents);

      $zip_handler = zip_open($file);
      if( $zip_handler )
      {
        while( $zip_entry = zip_read($zip_handler) )
        {
          $file_name = zip_entry_name($zip_entry);
          
          $file_size = zip_entry_filesize($zip_entry);
          zip_entry_open($zip_handler, $zip_entry );
          $data = $this->csv->parse_text( zip_entry_read($zip_entry, $file_size) );

          if( strpos($file_name, '_views_1'))
            $this->entry->saveViews( $data ); 
          elseif( strpos($file_name, '_referrers_1') )
            $this->entry->saveReferrers( $data ); 
          elseif( strpos($file_name, '_locations_1') )
            $this->entry->saveViewTypes( $data ); 
          elseif( strpos($file_name, '_demographics_1') )
            $this->entry->saveDemographics( $data, date('Y-m-d', $start_date) ); 
        }
      }
      $processed_objects++;
    }

   /* if( $url_array['starttime'] > $url_array['user_starttime'] )
      $url_array['user_starttime'] = $url_array['starttime'];
    if( $url_array['endtime'] < $url_array['user_endtime'] )
      $url_array['user_endtime'] = $url_array['endtime'];
    $url_query = '';
    */
 
    $data['processed_objects'] = $processed_objects;
    $this->user->clear();
    $this->user->email_address = 'arash@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Youtube Stats Cron Complete';
    sendEmail($data, false);  
 
  }
  
  function weeklyBonus( $verification = null )
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->model('vt_contest', 'contest', true);
    $this->load->model('vt_entry', 'entry', true);
    $this->load->model('vt_entry', 'most_view', true);
    $this->load->model('vt_entry', 'most_social', true);
    $this->load->model('vt_entry', 'most_feedback', true);
    $this->load->model('vt_entry_vote', 'vote', true);
    $today = date('Y-m-d H:i:s');
    $contests = $this->contest->get(array('end_date >'=>$today));
    $processed_objects = 0;
    foreach($contests as $contest)
    {
      $this->contest->load($contest);
      $end_date = strtotime( $this->contest->date('ul_period', 'Y-m-d H:i:s') );
      $end_date = date('Y-m-d H:i:s', strtotime('+1 week', $end_date));
      $week_number=1;
      $entries = $this->contest->videos('approved');
      while($end_date <= $today)
      {
        $most_views = array();
        $most_socials = array();
        $most_feedbacks = array();
        $start_date = date('Y-m-d H:i:s', strtotime($end_date.'-1 week'));
        echo '<h4>Week '.$week_number.': '.$end_date.'</h4><br>';
        if( !$this->contest->bonusCalculated($end_date) )
        {
          foreach($entries as $entry)
          {
            $this->entry->load( $entry );
            echo 'Entry: '.$this->entry->title.'<br>';

            if( !$this->most_view->exists() )
            {
              $this->most_view->load( $this->entry );
              $most_views = array( $this->entry->id );
            }
            if( !$this->most_social->exists() )
            {
              $this->most_social->load( $this->entry );
              $most_views = array( $this->entry->id );
            }
            if( !$this->most_feedback->exists() )
            {
              $this->most_feedback->load( $this->entry );
              $most_views = array( $this->entry->id );
            }
            $viewPoints = $this->entry->points('view', $start_date, $end_date);
            $socialPoints = $this->entry->points('social', $start_date, $end_date);
            $feedbackPoints = $this->entry->points('feedback', $start_date, $end_date);
            
            echo 'View Pts: '.$viewPoints.'<br>';
            echo 'Social Pts: '.$socialPoints.'<br>';
            echo 'Feedback Pts: '.$feedbackPoints.'<br><br>';

            if ( $this->most_view->points('view', $start_date, $end_date) < $viewPoints )
            {
              $most_views = array( $this->entry->id );
              $this->most_view->load( $this->entry );
            }
            elseif ( $this->most_view->points('view', $start_date, $end_date) == $viewPoints )
            {
              $most_views[] = $this->entry->id;
            }
            
            if ( $this->most_social->points('social', $start_date, $end_date) < $socialPoints )
            {
              $most_socials = array( $this->entry->id );
              $this->most_social->load( $this->entry );
            }
            elseif( $this->most_social->points('social', $start_date, $end_date) == $socialPoints )
            {
              $most_socials[] = $this->entry->id;
            }

            if ( $this->most_feedback->points('feedback', $start_date, $end_date) < $feedbackPoints )
            {
              $most_feedbacks = array( $this->entry->id );
              $this->most_feedback->load( $this->entry );
            }
            elseif( $this->most_feedback->points('feedback', $start_date, $end_date) == $feedbackPoints )
            {
              $most_feedbacks[] = $this->entry->id;
            }
          }
          
          foreach( $most_views as $most_view_id )
          {
            $this->most_view->read( $most_view_id );
            echo 'Most View Pts: '.$this->most_view->title.' with '.$this->most_view->points('view', $start_date, $end_date).' pts.';
            $bonus = $this->contest->bonusForWeek($week_number, true) * $this->most_view->points('view', $start_date, $end_date);
            $this->most_view->saveBonus($bonus, 'view', $end_date);
            $this->load->model('notification', 'notification', true);
            $this->notification->weeklyViewBonus($this->most_view, $bonus, $this->most_view->points('view', $start_date, $end_date));
            echo '<br>'.$this->most_view->title.' gets '.$bonus.' in bonus view pts.<br><br>';
          }
          
          foreach( $most_socials as $most_social_id )
          {
            $this->most_social->read( $most_social_id );
            echo 'Most Social Pts: '.$this->most_social->title.' with '.$this->most_social->points('social', $start_date, $end_date).' pts.';
            $bonus = $this->contest->bonusForWeek($week_number, true) * $this->most_social->points('social', $start_date, $end_date);
            $this->most_social->saveBonus($bonus, 'social', $end_date);
            $this->load->model('notification', 'notification', true);
            $this->notification->weeklySocialBonus($this->most_view, $bonus, $this->most_social->points('social', $start_date, $end_date));
            echo '<br>'.$this->most_social->title.' gets '.$bonus.' in bonus social pts.<br><br>';
          }
          
          foreach( $most_feedbacks as $most_feedback_id )
          {
            $this->most_feedback->read( $most_feedback_id );
            echo 'Most Feedback Pts: '.$this->most_feedback->title.' with '.$this->most_feedback->points('feedback', $start_date, $end_date).' pts.';
            $bonus = $this->contest->bonusForWeek($week_number, true) * $this->most_feedback->points('feedback', $start_date, $end_date);
            $this->most_feedback->saveBonus($bonus, 'feedback', $end_date);
            $this->load->model('notification', 'notification', true);
            $this->notification->weeklyFeedbackBonus($this->most_view, $bonus, $this->most_feedback->points('feedback', $start_date, $end_date));
            echo '<br>'.$this->most_feedback->title.' gets '.$bonus.' in bonus feedback pts.<br><br>';
          }

        }
        $end_date = date('Y-m-d H:i:s', strtotime($end_date.'+1 week'));
        $week_number++;
      }
      $processed_objects++;
    }
    $data['processed_objects'] = $processed_objects;
    $this->user->email_address = 'arash@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Weekly Bonus Cron Complete';
    sendEmail($data, false);
  }

  function socialStats( $verification = null )
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->library( array('facebook', 'tweet', 'linkedin', 'simplexml') );
    $this->load->model('vt_contest', 'contest', true);
    $this->load->model('vt_entry', 'entry', true);
    $today = date('Y-m-d H:i:s');
    $yesterday = date('Y-m-d H:i:s', strtotime('-1 day', strtotime($today)));
    $two_days_ago = date('Y-m-d H:i:s', strtotime('-2 days', strtotime($today)));
    $entries = $this->entry->get( array('status'=>$this->entry->statusId('approved')) );
    $processed_objects = 0;
    foreach($entries as $entry)
    {
      $this->entry->load($entry);
      // for every view, you can share the video twice
      $this->entry->social_cap += $this->entry->numberOfViews($two_days_ago, $yesterday) * vt_entry::pointType('social')->multiplier * 2;
      $this->entry->save();
      foreach( $this->entry->shareUrls() as $url )
      {
        $fql = $this->facebook->fql( 'SELECT share_count, like_count FROM link_stat WHERE url="'.$url->url.'"' );
        $fb_data = $fql->data[0];
        $fb_shares = $fb_data->share_count;
        $fb_likes = $fb_data->like_count;
        $facebook_shares = $fb_shares + $fb_likes;
        $tweets = $this->tweet->count(array('url'=>$url->url))->count;
        $linkedin_shares = $this->linkedin->shares($url->url);
        $date = date('Y-m-d H:i:s', strtotime('Yesterday Midnight'));
        $this->entry->savePoints($url, $facebook_shares, $date, 'facebook.com');
        $this->entry->savePoints($url, $tweets, $date, 'twitter.com');
        $this->entry->savePoints($url, $linkedin_shares, $date, 'linkedin.com');
      }
      $processed_objects++;
    }
    $data['processed_objects'] = $processed_objects;
    $this->user->email_address = 'arash@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Social Stats Cron Complete';
    sendEmail($data, false);
  }

  function feedbackStats( $verification = null )
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->library( array('stumbleupon', 'reddit', 'digg') );
    $this->load->model('vt_contest', 'contest', true);
    $this->load->model('vt_entry', 'entry', true);
    $entries = $this->entry->get( array('status'=>$this->entry->statusId('approved')) );
    $processed_objects = 0;
    foreach($entries as $entry)
    {
      $this->entry->load($entry);
      foreach( $this->entry->shareUrls() as $url )
      {
        $url->url = urlencode( $url->url );
        $stumbles = $this->stumbleupon->stumbles($url->url);
        $reddits = $this->reddit->reddits($url->url);
        $diggs = $this->digg->diggs($url->url);
        $date = date('Y-m-d H:i:s', strtotime('Yesterday Midnight'));
        $this->entry->savePoints($url, $stumbles, $date, 'stumbleupon.com');
        $this->entry->savePoints($url, $reddits, $date, 'reddit.com');
        $this->entry->savePoints($url, $diggs, $date, 'digg.com');
      }
      $processed_objects++;
    }
    $data['processed_objects'] = $processed_objects;
    $this->user->email_address = 'arash@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Feedback Stats Cron Complete';
    sendEmail($data, false);
  }

  function dailyRanks( $verification = null )
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
      
    echo '<pre>';
    $this->load->model('vt_contest', 'contest', true);
    $this->load->model('vt_entry', 'entry', true);
    $this->load->model('vt_user', 'vt_user', true);
    $date = date('Y-m-d', strtotime('Yesterday Midnight'));
    
    $entries = $this->entry->get( array('status'=>$this->entry->statusId('approved')) );
    $ranks = array();
    $processed_objects = 0;
    foreach($entries as $entry)
    {
      $this->entry->load($entry);
      foreach(vt_entry::$_POINT_TYPES as $type)
      {
        $type = (object)$type;
        if ( $type->hasRank )
          $points[$type->name]['total'][$this->entry->id] = $this->entry->points($type->name, $this->entry->date, $date);
        foreach(vt_entry::children($type->name) as $source)
        {
          $points[$type->name][$source->source][$this->entry->id] = $this->entry->points($type->name, $this->entry->date, $date, $source);
        }
      }
      $processed_objects++;
    }
    foreach($points as $point_type => &$point)
    {
      foreach($point as $source_name => &$val)
      {
        $rank = 1;
        arsort($val);
        foreach($val as $id=>$entry)
        {
          if( $entry > 0 )
          {
            $this->entry->id = $id;
            $this->entry->saveRank(vt_entry::pointType($point_type), vt_entry::sourceType($source_name), $rank, $date);
            $rank++;
          }
        }
      }
    }

    // Sharing Ranks
    $contests = $this->contest->get(array('status'=>$this->contest->statusId('available')));
    foreach($contests as $contest)
    {
      $this->contest->load($contest);
      // These are sorted
      // so we just add ranks by index
      $sharesResults = $this->contest->sharesByDate($date, true);

      $rank = 1;
      foreach($sharesResults as $shares)
      {
        $this->vt_user->read($shares->user_id);
        $this->vt_user->saveShareRank($this->contest->id, $rank, $date);
        $rank++;
      }
    }

    print_r($points);
    $data['processed_objects'] = $processed_objects;
    $this->user->clear();
    $this->user->email_address = 'arash@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Daily Ranks Cron Complete';
    sendEmail($data, false);
  }
  
  function directorsPackage( $verification = null )
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->model('vt_contest', 'contest', true);
    $paid_contests = $this->contest->get ( array('status'=>$this->contest->statusId('paid') ) );
    $processed_objects = 0;
     
    foreach ( $paid_contests as $contest )
    {
      $this->contest->read( $contest->id );
      $this->load->model('file', 'file', true);
      $this->load->library('s3');
      $this->load->library('zip');
      $this->load->helper('file');

      //make our folder
      if ( !file_exists('./application/tmp/vcdp-'.$this->contest->id) )
        mkdir('./application/tmp/vcdp-'.$this->contest->id);
      
      //get our files 
      $files = $this->file->htw_files( $this->contest->contest_type );
      $bucket = $this->file->type('static')->bucket;      
      foreach( $files as $file )
      {
        $file_content = $this->s3->getObject( $file['name'], $bucket);
        file_put_contents('./application/tmp/vcdp-'.$this->contest->id.'/'.$file['name'], $file_content);
      }     
      
      //get their files
      $bucket = $this->file->type('vcbf')->bucket;
      $files = $this->contest->files();
      foreach( $files as $file ) 
      { 
        $file_content = $this->s3->getObject( $file->hashed_name, $bucket);
        file_put_contents('./application/tmp/vcdp-'.$this->contest->id.'/'.$file->name, $file_content);
      }
      
      //add files to zip
      $this->zip->read_dir('./application/tmp/vcdp-'.$this->contest->id.'/', false);
      $this->zip->archive('./application/tmp/vcdp-'.$this->contest->id.'.zip');
      
      if ( $this->s3->putObject( 'vcdp-'.$this->contest->id.'.zip', file_get_contents('./application/tmp/vcdp-'.$this->contest->id.'.zip'), $bucket, 'authenticated-read', get_mime_by_info('./application/tmp/vcdp-'.$this->contest->id.'.zip') ) )
      {
        unlink('./application/tmp/vcdp-'.$this->contest->id.'.zip');
        delete_directory('./application/tmp/vcdp-'.$this->contest->id);
        $this->contest->status = $this->contest->statusId('available');
        $this->contest->save();
      }
      $processed_objects++;
    }
    $data['processed_objects'] = $processed_objects;
    $this->user->email_address = 'crons@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Directors Package Cron Complete';
    sendEmail($data, false);
  }

  public function processVideos( $verification = null )
  {
    // UPC code of crystal light.
    if( $verification != '6810006839' )
      return;
    $this->load->library('youtube');
    $this->load->library('csv');
    $this->load->helper('array');

    $this->load->model('vt_entry', 'entry', true);
    $this->load->model('notification', 'notification', true);
    $entries = $this->entry->get( array('status'=>$this->entry->statusId('processing') ) );
    $processed_objects = 0;

    foreach( $entries as $entry )
    {
      $this->notification->clear();
      $this->entry->load($entry);
      $videoState = $this->youtube->videoState( $this->entry->identifier );
      if( $videoState->status === 'available' )
      {
        $this->entry->status = $this->entry->statusId('queued');
        $this->entry->save();
        $this->notification->entrySubmitted($this->entry);
      }
      elseif( $videoState->status === 'failed' or $videoState->status === 'rejected' )
      {
        $this->entry->status = $this->entry->statusId('failed');
        $this->entry->reason = $videoState->reason_explanation;
        $this->entry->save(); 
        $this->notification->entryFailed( $this->entry );
      }
      $processed_objects++;
    }
    $data['processed_objects'] = $processed_objects;
    $this->user->clear();
    $this->user->email_address = 'crons@hiretheworld.com';
    $data['user'] = $this->user;
    $data['view'] = 'emails/admin/cron-completed';
    $data['subject'] = 'Process Video Cron Complete';
    sendEmail($data, false); 
  }
}
