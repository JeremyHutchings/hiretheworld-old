<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * the Task controller
 *
 * Script authentication by script_auth helper in constructor.
 *
 * @package HTW
 */
class Nurturing extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->load->library('email');

    $this->load->helper('script_auth');
    script_auth();

    // disable session batch write because we make echo a lot in this
    // controller, this controller isn't meant for normal users
    $ci->session->batch_write = false;

    // bump memory limit for the entire controller
    ini_set('memory_limit', '512M');
  }

  /**
  * Welcome email to potential employers
  */
  public function welcomeEmail($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 10, SystemLog::getMessageOffset('HTW_User', htw_user::$_LOG_TYPES['new_user']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);

      if( $this->dt_user->isClient() )
      {
        $data['subject'] = 'Welcome to HiretheWorld';
        $data['view'] = 'emails/new-employer';
        $data['user_name'] = $this->dt_user->user_name;
        $data['exclude_header'] = true;
        $data['exclude_footer'] = true;
        $data['email_type'] = 132;
        $data['user'] = $this->dt_user;
        $this->project->clear();
        if( $this->dt_user->numberOfContests('client', 'Draft') > 0 )
        {
          $this->project->read( array('owner_id'=>$this->dt_user->id, 'status'=>1, 'start_date IS NULL'=>null) );
          if( $this->project->exists() )
            $data['project'] = $this->project;
        }
      }
      else
      {
        // Send a confirmation email
        $data['user'] = $this->dt_user;
        $data['subject'] = 'HiretheWorld Account Information and Email Confirmation';
        $data['view'] = 'emails/confirmation';
        $data['email_type'] = 100;;
      }
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  /**
  * An email from the CEO after about 4 minutes of saving a draft
  */
  public function ceoEmail($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['ceo_checkin']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      // Personal emails should only go out monday - friday
      // 834am to 5:13pm PST
      if
      (
        date('l') == 'Saturday' ||
        date('l') == 'Sunday' ||
        time() < strtotime('today 8:34 am') ||
        time() > strtotime('today 5:13pm')
      )
      {
        $this->Subscription->trigger_time = dbtime( strtotime('tomorrow 8:34am') );
        $this->Subscription->save();
        continue;
      }

      if( !$this->project->exists() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }

      $data['subject'] = 'Allow me to introduce myself';
      $data['view'] = 'emails/ceo-email';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 133;
      $data['user'] = $this->dt_user;
      $data['from'] = 'terry@hiretheworld.com';
      $data['from_name'] = 'Terry Beech';
      $data['reply_to'] = 'terry@hiretheworld.com';
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
      $this->Subscription->clear();

      // Subscribe them to the next step of lead nurturing
      $this->Subscription->add($this->dt_user->id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_marketing_checkin']), $this->project->id, 1, true, dbtime( strtotime('+57 minutes')));
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  /**
  * First contest check in by the marketing team
  */
  public function firstContestCheckin($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_marketing_checkin']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      // Personal emails should only go out monday - friday
      // 834am to 5:13pm PST
      if
      (
        date('l') == 'Saturday' ||
        date('l') == 'Sunday' ||
        time() < strtotime('today 8:34 am') ||
        time() > strtotime('today 5:13pm')
      )
      {
        $this->Subscription->trigger_time = dbtime( strtotime('tomorrow 8:34am') );
        $this->Subscription->save();
        continue;
      }

      if( !$this->project->exists() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }
      $data['subject'] = 'Contest check in';
      $data['view'] = 'emails/contest-checkin-1';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 134;
      $data['user'] = $this->dt_user;
      $data['from'] = 'andrew@hiretheworld.com';
      $data['from_name'] = 'Andrew King';
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
      $this->Subscription->clear();

      // Subscribe them to the next step of lead nurturing
      $this->Subscription->add($this->dt_user->id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_reminder']), $this->project->id, 1, true, dbtime( strtotime('+45 hours')));
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  /**
  * Automate email from the system
  */
  public function firstContestReminder($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['first_reminder']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      if( !$this->project->exists() || $this->project->published() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }

      $data['subject'] = 'Only 3 steps to go!';
      $data['view'] = 'emails/contest-reminder-1';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 135;
      $data['user'] = $this->dt_user;
      $data['project'] = $this->project;
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
      $this->Subscription->clear();

      // Subscribe them to the next step of lead nurturing
      $this->Subscription->add($this->dt_user->id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['second_reminder']), $this->project->id, 1, true, dbtime( strtotime('+72 hours')));
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  /**
  * Automated email from the sytstem
  */
  public function secondContestReminder($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['second_reminder']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      if( !$this->project->exists() || $this->project->published() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }
      $data['subject'] = 'A Friendly Reminder: Your design project is minutes away from launching!';
      $data['view'] = 'emails/contest-reminder-2';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 136;
      $data['user'] = $this->dt_user;
      $data['project'] = $this->project;
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
      $this->Subscription->clear();

      // Subscribe them to the next step of lead nurturing
      $this->Subscription->add($this->dt_user->id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['second_marketing_checkin']), $this->project->id, 1, true, dbtime( strtotime('+45 hours')));
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  /**
  * Second time marketing gets in touch with the contest holder
  */
  public function secondContestCheckin($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['second_marketing_checkin']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      // Personal emails should only go out monday - friday
      // 834am to 5:13pm PST
      if
      (
        date('l') == 'Saturday' ||
        date('l') == 'Sunday' ||
        time() < strtotime('today 8:34 am') ||
        time() > strtotime('today 5:13pm')
      )
      {
        $this->Subscription->trigger_time = dbtime( strtotime('tomorrow 8:34am') );
        $this->Subscription->save();
        continue;
      }

      if( !$this->project->exists() || $this->project->published() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }
      $data['subject'] = 'Can I help you with anything?';
      $data['view'] = 'emails/contest-checkin-2';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 137;
      $data['user'] = $this->dt_user;
      $data['project'] = $this->project;
      $data['from'] = 'andrew@hiretheworld.com';
      $data['from_name'] = 'Andrew King';
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
      $this->Subscription->clear();

      // Subscribe them to the next step of lead nurturing
      $this->Subscription->add($this->dt_user->id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['third_reminder']), $this->project->id, 1, true, dbtime( strtotime('+10 days')));
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  public function thirdContestReminder($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['third_reminder']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      if( !$this->project->exists() || $this->project->published() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }
      $data['subject'] = 'We\'re feeling generous - Start and save!';
      $data['view'] = 'emails/contest-reminder-3';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 138;
      $data['user'] = $this->dt_user;
      $data['project'] = $this->project;
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);
      $this->Subscription->clear();

      // Subscribe them to the next step of lead nurturing
      $this->Subscription->add($this->dt_user->id, 'Project', SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['fourth_reminder']), $this->project->id, 1, true, dbtime( strtotime('+31 days')));
    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }

  public function fourthContestReminder($verification = null)
  {
    $this->load->helper('email');
    $this->load->model(array('HTW_User', 'dt_user', 'Subscription', 'SystemLog', 'project'));

    $subscriptions = Subscription::getPendingSubscriptions(null, 2, SystemLog::getMessageOffset('Project', Project::$_LOG_TYPES['fourth_reminder']));
    $numProcessed = 0;
    foreach($subscriptions as $subscription)
    {
      $this->Subscription->load($subscription);
      $this->dt_user->read($this->Subscription->user_id);
      $this->project->read( $this->Subscription->object_key );

      if( !$this->project->exists() || $this->project->published() )
      {
        $this->Subscription->remove($this->Subscription->id);
        continue;
      }
      $data['subject'] = 'Our generous offer still stands - Start and save!';
      $data['view'] = 'emails/contest-reminder-3';
      $data['user_name'] = $this->dt_user->user_name;
      $data['email_type'] = 139;
      $data['user'] = $this->dt_user;
      $data['project'] = $this->project;
      $data['exclude_header'] = true;
      $data['exclude_footer'] = true;
      sendEmail($data);;

      $numProcessed++;
      $this->Subscription->remove($this->Subscription->id);

    }
    //sendCronEmail(__FUNCTION__, $numProcessed);
  }
}
