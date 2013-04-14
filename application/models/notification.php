<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Notification extends BaseModel
{
  // db attributes;
  /** @var integer notifications id */
  var $id;
  /** @var integer */
  var $user_id;
  /** @var integer */
  var $type;
  /** @var integer */
  var $source_id;
  /** @var integer */
  var $site;
  /** @var string */
  var $body;
  /** @var integer */
  var $deleted;
  /** @var integer */
  var $read;
  /** @var integer */
  var $sticky;
  var $date;

  // Any NON-DB Attribute MUST start with _
  /** @var string table name */
  var $_table;

  /** @var string email address to use for the sender field */
  static $_CUSTOM_EMAIL = 'evan@hiretheworld.com';
  /** @var string email address to use for the sender field */
  static $_CUSTOM_EMAIL_NAME = 'Evan Duxbury';

  /** @var string signature to add at the bottom of custom emails */
  static $_CUSTOM_SIGNATURE ='<p>--</p>
  <p>Evan Duxbury, Marketing & Community Engagement Officer<br />
  <a href="http://hiretheworld.com/?sig=hiretheworld">HiretheWorld.com</a> | Phone 888.771.9675</p>
  <p>Friend Us: <a href="facebook.com/Hiretheworld">facebook.com/Hiretheworld</a><br />
  Follow Us: <a href="twitter.com/hiretheworld">twitter.com/hiretheworld</a><br />
  Read our Small Business <a href="http://hiretheworld.com/blog/?sig=blog1">Blog</a></p>
  <p><a href="https://www.hiretheworld.com/how-it-works/?sig=DesignContest">Design Contest</a> | <a href="https://www.hiretheworld.com/how-it-works/freelance/?sig=Freelance">Hire a  Designer</a> | <a href="http://hiretheworld.com/blog/?sig=blog2">Blog</a></p>';

  /** @var static array Notifications groupings */
  static $_GROUPS = array(
    '1' => 'My Account',
    '8' => 'New Projects and Contests',
    '2' => 'Projects I have applied to',
    '3' => 'Projects I am managing',
    '4' => 'Contests I am competing in',
    '5' => 'Contests I am managing',
    '7' => 'Newsletters',
    '9' => 'Viral Contests'
  );
    //'6' => 'Forum',
    //'v' => 'Video Contests',

  /** @var static array */
  static $_PROVIDER_NOTIFICATIONS = array(
      'hiretheworld'=>array('private_message', 'financials', 'account_status', 'tips'),
      'freelance'=>array('invitations', 'interviews', 'new_jobs'),
      'designtourney'=>array('comments_for_provider', 'new_projects'),
      );
  /** @var static array */
  static $_CLIENT_NOTIFICATIONS = array(
      'hiretheworld'=>array('private_message', 'financials', 'account_status', 'tips'),
      'freelance'=>array('new_candidates', 'interviews'),
      'designtourney'=>array('contest_ends', 'comments_for_client'),
      );
  /** @var static array */
  static $_SUB_GROUPS = array (
      '1' => array(
        'label'        => 'Private messages',
        'group'         => '1',
        'user'         => 'p|c',
        'default'      => true,
        'display'      => true,
        'tip'          => 'Another user sends you a message'

      ),
      '2' => array(
        'label'        => 'Payments',
        'group'         => '1',
        'user'         => 'p|c',
        'default'      => true,
        'display'      => true,
        'email_forced' => true,
        'tip'          => 'You send or receive payments, or make changes to my payment & withdrawal methods <br/><em>This option is mandatory.</em>'
      ),
      '3' => array(
        'label'        => 'Project Offer',
        'group'         => '2',
        'user'         => 'p',
        'default'      => true,
        'email_forced' => true
      ),
      '4' => array(
        'label'        => 'Project Invitation',
        'group'         => '2',
        'user'         => 'p',
        'default'      => true,
        'email_forced' => true
      ),
      '5' => array(
        'label'        => 'Project Description Change',
        'group'         => '2',
        'user'         => 'p',
        'default'      => true,
        'display'      => true,
        'tip'          => 'A posting you have applied to has been modified by the employer'

      ),
      '6' => array(
        'label'        => 'Application Status Change',
        'group'         => '2',
        'user'         => 'p',
        'default'      => true,
        'display'      => true,
        'tip'          => 'Your application has been declined or restored'

      ),
      '7' => array(
        'label'        => 'New Message',
        'group'         => '2',
        'user'         => 'p',
        'default'      => true,
        'display'      => true,
        'tip'          => 'The employer has commented on your application'

      ),
      '8' => array(
        'label'        => 'Project Started',
        'group'         => '2',
        'user'         => 'p',
        'default'      => true,
        'display'      => true,
        'tip'          => 'You have accepted a project offer'
      ),
      '9' => array(
        'label'        => 'Project Ended',
        'group'        => '2',
        'user'         => 'p',
        'default'      => true,
        'display'      => true,
        'tip'          => 'The employer has ended the project you were working on.',
        'email_forced' => 'true'

      ),
      '10' => array(
        'label'        => 'Applicants Updates',
        'group'         => '3',
        'user'         => 'c',
        'default'      => true,
        'display'      => true,
        'email_forced' => true,
        'tip'          => 'You have new applicants for your project. This will be sent only once a day.<br/><em>This option is mandatory.</em>'
      ),
      '11' => array(
        'label'        => 'Project Invitation Accepted',
        'group'         => '3',
        'user'         => 'c',
        'default'      => true,
        'display'      => true,
        'tip'          => 'Your invited freelancer has applied to your project'

      ),
      '12' => array(
        'label'        => 'New Message',
        'group'         => '3',
        'user'         => 'c',
        'default'      => true,
        'display'      => true,
        'tip'          => 'Your freelancer has commented on your project'

      ),
      '13' => array(
        'label'        => 'Project Offer Declined',
        'group'         => '3',
        'user'         => 'c',
        'default'      => true,
        'display'      => true,
        'tip'          => 'One of your invited freelancers has declined your project offer'

      ),
      '14' => array(
        'label'        => 'Project Offer Accepted',
        'group'         => '3',
        'user'         => 'c',
        'default'      => true,
        'email_forced' => true
      ),
      '15' => array(
        'label'        => 'Comment on your Entries',
        'group'         => '4',
        'user'         => 'p',
        'default'      => true,
        'display'      => true,
        'email_forced' => true,
        'tip'          => 'The employer has commented on one of your entries.<br/><em>This option is mandatory.</em>'
      ),
      '16' => array(
        'label'        => 'Files Confirmed',
        'group'         => '4',
        'user'         => 'p',
        'default'      => true,
        'display'      => true,
        'tip'          => 'The employer has approved your final files and you need to provide feedback.'

      ),
      '17' => array(
        'label'        => 'Winner!',
        'group'         => '4',
        'user'         => 'p',
        'default'      => true,
        'email_forced' => true
      ),
      '18' => array(
        'label'        => 'Comments on Entries',
        'group'         => '5',
        'user'         => 'c',
        'default'      => true,
        'display'      => true,
        'tip'          => 'Your contest has received a comment.'

      ),
      '19' => array(
        'label'        => 'Contest Ends',
        'group'         => '5',
        'user'         => 'c',
        'default'      => true,
        'email_forced' => true
      ),
      '20' => array(
        'label'        => 'Files Uploaded',
        'group'         => '5',
        'user'         => 'c',
        'default'      => true,
        'display'      => true,
        'email_forced' => true,
        'tip'          => 'Your winning designer has uploaded the final files for your contest.<br/><em>This option is mandatory.</em>'
      ),
      '21' => array(
        'label'        => 'Files Confirmed',
        'group'         => '5',
        'user'         => 'c',
        'default'      => true,

        'email_forced' => true
      ),
      // '22' => array(
      //   'label'        => 'New Topics',
      //   'group'         => '6',
      //   'default'      => true,
      //   'display'      => true

      // ),
      // '23' => array(
      //   'label'        => 'My Topics',
      //   'group'        => '6',
      //   'default'      => true,
      //   'display'      => true

      // ),
      '24' => array(
        'label'        => 'Employer Newsletter',
        'group'        => '7',
        'user'         => 'c',
        'default'      => true,
        'display'      => true,
        'tip'          => 'HireTheWorld sends out your monthly newsletter.'

      ),
      '25' => array(
        'label'        => 'Admin',
        'user'        => 'p|c',
        'default'     => true,

        'email_forced'=> true
      ),
      // New Jobs and Contests digest subscription.
    // It's forced so the system will always check for subscription days even if the settings page sets event #26 to false
      '26' => array(
        'email_forced'  => true,
        'label'         => 'New projects and contests',
      //   'group'         => '8',
      //   'user'          => 'c',
         'default'       => true
      //   'display'       => true,
      ),
      '28' => array(
        'label'         => 'New message on wrap up',
        'group'         => '4',
        'user'          => 'p',
        'default'       => true,
        'email_forced'  => true
      ),
      '29' => array(
        'label'         => 'New message on wrap up',
        'group'         => '5',
        'user'          => 'c',
        'default'       => true,
        'email_forced'  => true
      ),
      '30' => array(
        'label'         => 'I picked a winner for my contest',
        'user'          => 'c',
        'default'       => true,
      ),
      // This one is for all VC notifications. We're forcing all VC related notifications for now
      '31' => array(
        'email_forced'  => true,
        'default'      => true
    ),
      '32' => array(
        'label'         => 'New Project Question',
        'user'          => 'c',
        'group'         => '3',
        'default'       => true,
        'display'       => true,
        'email_forced'  => true,
        'tip'          => 'A question is posted in the clarification board.'
      ),
      '33' => array(
        'label'        => 'Project Clarifiction Posted',
        'group'         => '2',
        'user'         => 'p',
        'default'      => true,
        'display'      => true,
        'tip'          => 'A question is posted in the clarification board.'
      ),
      '34' => array(
        'label'        => 'Question Reply or Answer',
        'group'        => '2',
        'user'         => 'p',
        'default'      => true,
        'display'      => true,
        'tip'          => 'A question receives a response.'
      ),
      '35' => array(
        'label' => 'Password Notifications',
        'email_forced'  => true,
        'default'      => true
      ),
      '36' => array(
        'label'        => 'Project Started',
        'group'         => '3',
        'user'         => 'c',
        'default'      => true,
        'display'      => true,
        'email_forced' => true,
        'tip'          => 'A freelancer accepts your project offer.'
      ),
      '37' => array(
        'label'        => 'New Entries',
        'group'         => '5',
        'user'         => 'c',
        'default'      => true,
        'display'      => true,
        'tip'          => 'Receive an email with the number of new entries for your contest'
      ),
      '38' => array(
        'label'        => 'Project Ended',
        'group'         => '3',
        'user'         => 'c',
        'default'      => true,
        'display'      => true,
        'tip'          => 'You have ended one of your projects.'
      ),
      '39' => array(
        'label'        => 'Forced Subscriptions',
        'default'      => true,
        'email_forces' => true
      ),
      '40' => array(
        'label'        => 'Project Reminders',
        'group'         => '3',
        'user'         => 'c',
        'default'      => true,
        'display'      => true,
        'tip'          => 'Your project requires your attention after a period of inactivity'
      ),
      '41' => array(
        'label'        => 'Counter Offer',
        'group'         => '3',
        'user'         => 'c',
        'default'      => true,
        'display'      => true,
        'tip'          => 'A freelancer has made a new offer for your job'
      ),
      '42' => array(
        'label'        => 'Counter Offer',
        'group'         => '2',
        'user'         => 'p',
        'default'      => true,
        'display'      => true,
        'tip'          => 'An employer has made a new offer for your job application'
      ),

    );
  /** @var static array Notification events description */
  static $_NOTIFICATIONS = array(
    '1' => array(
      'parent'  => '1',
      'email' => 'emails/private-message',
      'link'  => 'messages',
      'label' => 'Received Private Message'
    ),
    '2' => array(
      'parent'  => '10',
      'email' => 'emails/new-candidate',
      'label' => 'New Candidate'
    ),
    '3' => array(
      'parent'  => '2',
      'email' => 'emails/payment-method-added',
      'link'  => 'financials/payments',
      'label' => 'Payment Method Added'
    ),
    '4' => array(
      'parent'  => '2',
      'link'  => 'financials',
      'email' => 'emails/no-payment-method',
      'label' => 'Payment Method Missing'
    ),
    '5' => array(
      'parent'  => '2',
      'email' => 'emails/payment-method-deleted',
      'link'  => 'financials/payments',
      'label' => 'Payment Method Removed'
    ),
    '6' => array(
      'parent'  => '2',
      'email' => 'emails/payment-method-verified',
      'link'  => 'financials/payments',
      'label' => 'Payment Method Verified'
    ),
    '7' => array(),
    '8' => array(),
    '9' => array(
      'parent'  => '2',
      'link'  => 'financials',
      'email' => 'emails/payment-received',
      'label' => 'Payment Received'
    ),
    '10' => array(
      'parent'  => '2',
      'email' => 'emails/withdrawal-saved',
      'link'  => 'financials/withdrawals',
      'label' => 'Withdrawal Method Added'
    ),
    '11' => array(
      'parent'  => '2',
      'email' => 'emails/withdrawal-deleted',
      'link'  => 'financials/withdrawals',
      'label' => 'Withdrawal Method Deleted'
    ),
    '12' => array(
      'parent'  => '2',
      'email' => 'emails/withdrawal-request',
      'link'  => 'financials',
      'label' => 'Withdrawal Requested'
    ),
    '13' => array(
      'parent'  => '8',
      'email' => 'emails/assignment-started',
      'label' => 'Project Started'
    ),
    '14' => array(
      'parent'  => '9',
      'email' => 'emails/assignment-end',
      'label' => 'Project Ended'
    ),
    '15' => array(
      'parent'  => '19',
      'email' => 'emails/contest-complete',
      'label' => 'Contest Completed'
    ),
    '16' => array(
      'parent'  => '36',
      'email' => 'emails/assignment-started',
      'label' => 'Project Started - Owner'
    ),
    '17' => array(
      'parent'  => '7',
      'email' => 'emails/message-received',
      'label' => 'Project Message Received'
    ),
    '18' => array(
      'parent'  => '6',
      'email' => 'emails/application-rejected',
      'label' => 'Application Rejected'
    ),
    '19' => array(
      'parent'  => '7',
      'email' => 'emails/comment-on-contract',
      'label' => 'Comment for Job'
    ),
    '20' => array(
      'parent'  => '4',
      'email' => 'emails/job-invitation',
      'label' => 'Job Invitation'
    ),
    '21' => array(
      'parent'  => '2',
      'link'  => 'financials',
      'email' => 'emails/payment-failed',
      'label' => 'Payment Failed'
    ),
    '22' => array(),
    '23' => array(
      'parent'  => '16',
      'email' => 'emails/files-confirmed-designer',
      'label' => 'Files Confirmed - Designer'
    ),
    '24' => array(
      'parent'  => '21',
      'email' => 'emails/files-confirmed-owner',
      'label' => 'Files Confirmed - Owner'
    ),
    '25' => array(
      'parent'  => '20',
      'email' => 'emails/files-uploaded',
      'label' => 'Contest Final Files Uploaded'
    ),
    '26' => array(
      'parent'  => '18',
      'email' => 'emails/wrapup-comment-for-owner',
      'mass_email' => true,
      'label' => 'Message From Winning Designer',
    ),
    '27' => array(
      'parent'  => '15',
      'email' => 'emails/wrapup-comment-for-designer',
      'mass_email' => true,
      'label' => 'Comment on Your Winning Entry',
    ),
    '28' => array(
      'parent'  => '2',
      'email' => 'emails/contest-published',
      'label' => 'Contest Published'
    ),
    '29' => array(
      'parent'  => '17',
      'email' => 'emails/designer-wins',
      'label' => 'Designer Chosen As Winner'
    ),
    '30' => array(
      'parent'  => '35',
      'email' => 'emails/password-change',
      'link'  => '/profile',
      'label' => 'Password Change'
    ),
    '31' => array(
      'parent'  => '35',
      'email' => 'emails/password-reset',
      'link'  => '/profile',
      'label' => 'Password Reset'
    ),
    '32' => array(
      'parent'  => '2',
      'email' => 'emails/payment-method-primary',
      'link'  => 'financials/payments',
      'label' => 'Payment Method Change'
    ),
    '33' => array(
      'parent'  => '11',
      'email' => 'emails/job-invitation-accepted',
      'label' => 'Project Invitation Accepted'
    ),
    '34' => array(
      'parent'  => '12',
      'email'   => 'emails/message-received',
    ),
    '35' => array(
      'parent'  => '15',
      'email' => 'emails/comment-for-designer',
      'mass_email' => true,
      'label' => 'Comment on Your Entry',
    ),
    '36' => array(
      'parent'  => '18',
      'email' => 'emails/comment-for-owner',
      'mass_email' => true,
      'label' => 'Comment on Your Contest',
    ),
    '37' => array(
      'parent'  => '27',
      'email' => 'emails/batch-projects',
      'label' => 'Batch Projects',
      'days'  => true
    ),
    '38' => array(
      'parent'  => '12',
      'email' => 'emails/comment-on-contract',
    ),
    '39' => array(
      'parent'  => '38',
      'email' => 'emails/assignment-end'
    ),
    '40' => array(
      'parent'  => '3',
      'email' => 'emails/job-offer',
      'label' => 'Project Offer'
    ),
    '41' => array(
      'parent'  => '13',
      'email' => 'emails/job-offer-rejected',
      'label' => 'Project Offer Rejected'
    ),
    '42' => array(
      'parent'  => '31',
      'email' => 'emails/vt-pitch-new',
      'label' => 'vt-pitch-new'
    ),
    '43' => array(
      'parent'  => '31',
      'email' => 'emails/vt-entry-new',
      'label' => 'vt-entry-new'
    ),
    '44' => array(
      'parent'  => '31',
      'email' => 'emails/vt-pitch-replied',
      'label' => 'vt-pitch-replied'
    ),
    '45' => array(
      'parent'  => '31',
      'email' => 'emails/vt-entry-approved',
      'label' => 'vt-entry-approved'
    ),
    '46' => array(
      'parent'  => '31',
      'email' => 'emails/vt-entry-declined',
      'label' => 'vt-entry-declined'
    ),
    '47' => array(
      'parent'  => '31',
      'email' => 'emails/vt-weekly-bonus',
      'label' => 'vt-weekly-bonus'
    ),
    '48' => array(
      'parent'  => '31',
      'email' => 'emails/vt-weekly-bonus',
      'label' => 'vt-weekly-bonus'
    ),
    '49' => array(
      'parent'  => '31',
      'email' => 'emails/vt-weekly-bonus',
      'label' => 'vt-weekly-bonus'
    ),
    '50' => array(
      'parent'  => '5',
      'email' => 'emails/job-criteria-change',
      'label' => 'Modified Job Description'
    ),
    '51' => array(
      'label' => 'Contest Draft Saved',
      'parent'  => '0',
      'email' => 'emails/draft-reminder',
      'user'  => 'c',
      'default' => true
    ),
    '52' => array(
      'parent'  => '25',
      'email' => 'emails/admin-delete-job',
      'label' => 'Admin Delete Job - Owner'
    ),
    '53' => array(
      'parent'  => '19',
      'email' => 'emails/contest-complete-early',
      'label' => 'Contest Closed Early'
    ),
    '54' => array(
      'parent'  => '25',
      'email' => 'emails/admin-delete-job-freelance',
      'label' => 'Admin Delete Job - Freelancer'
    ),
    '55' => array(
      'parent'  => '24',
      'email' => 'emails/newsletter',
      'label' => 'Newsletter'
    ),
    '56' => array(),
    '57' => array(
      'label' => 'Entry Upload Failed',
      'parent'  => 'v',
      'email' => 'emails/vt-entry-upload-failed',
      'user'  => 'p',
      'default' => true
    ),
    '58' => array(
      'parent' => '10',
      'email' => 'emails/job-bid-changed',
      'label' => 'New Job Bid'
    ),
    '59' => array(
      'parent' => '6',
      'email' => 'emails/application-restored',
      'label' => 'Application Restored'
    ),
    '60' => array(
      'parent' => '30'
    ),
    '61' => array(),
    '62' => array(
      'label' => 'Escrow Requested',
      'parent'  => '2',
      'email'  => 'emails/escrow-requested'
    ),
    '63' => array(
      'label' => 'Payment Requested',
      'parent'  => '2',
      'email'  => 'emails/payment-requested'
    ),
    '64' => array(
      'label' => 'Escrow Fund Request Accepted',
      'parent'  => '2',
      'email'  => 'emails/escrow-request-accepted'
    ),
    '65' => array(
      'label' => 'Payment Request Accepted',
      'parent'  => '2',
      'email'  => 'emails/payment-request-accepted'
    ),
    '66' => array(
      'label' => 'Escrow Funded',
      'parent'  => '2',
      'email'  => 'emails/escrow-funded'
    ),
    '67' => array(
      'label' => 'Funds Released',
      'parent'  => '2',
      'email'  => 'emails/payment-released'
    ),
    '68' => array(
      'parent'  => '32',
      //'email'   => 'emails/question-posted'
    ),
    '69' => array(
      'parent'  => '33',
      //'email' => 'emails/job-clarification-posted',
    ),
    '70' => array(
      'parent' => '34',
      //'email' => 'emails/answered-question'
    ),
    '71' => array(
      'label' => 'Welcome',
      'parent'  => '',
      'email'  => 'emails/welcome'
    ),
    '72' => array(
      'label' => 'Contest Feedback Reminder',
      'parent'  => '20',
      'email'  => 'emails/contest-needs-feedback'
    ),
    '73' => array(
      'label' => 'Extension Reminder',
      'parent'  => '',
      'email'  => 'emails/contest-near-complete'
    ),
    '74' => array(
      'label' => 'Reminder to confirm Files',
      'parent'  => '',
      'email'  => 'emails/contest-upload-reminder'
    ),
    '75' => array(
      'label' => 'Draft Job Reminder',
      'parent'  => '',
      'email'  => 'emails/job-draft-saved'
    ),
    '76' => array(
      'label' => 'First Applicant',
      'parent'  => '',
      'email'  => 'emails/job-first-applicant'
    ),
    '77' => array(
      'label' => 'Reminder you have X applicants',
      'parent'  => '40',
      'email'  => 'emails/job-applicant-reminder'
    ),
    '78' => array(
      'label' => 'Tips for finding the right candidate',
      'parent'  => '',
      'email'  => 'emails/candidate-tips'
    ),
    '79' => array(
      'label' => 'Expiry Reminder',
      'parent'  => '40',
      'email'  => 'emails/job-expiry-reminder'
    ),
    '80' => array(
      'label' => 'Your job as expired',
      'parent'  => '40',
      'email'  => 'emails/job-expiry-reminder'
    ),
    '81' => array(
      'label' => 'How to get Hired',
      'parent'  => '',
      'email'  => 'emails/how-to-get-hired'
    ),
    '82' => array(
      'label' => 'You got paid',
      'parent'  => '',
      'email'  => 'emails/first-time-paid'
    ),
    '83' => array(
      'parent'  => '41',
      'email' => 'emails/employer-counter-offer',
      'label' => 'Counter Offer for Job'
    ),
    '84' => array(
      'parent'  => '42',
      'email' => 'emails/freelancer-counter-offer',
      'label' => 'Counter Offer for Job Application'
    ),
    '85' => array(
      'parent'  => '',
      'email' => 'emails/contest-approve',
      'label' => 'Contest is approved by admin'
    ),
    '86' => array(
      'parent' => '',
      'email' =>'emails/contest-moderation',
      'label' =>'User is notified of contest going to moderation'
    ),
    '87' => array(
      'parent' => '',
      'email' => 'emails/admin/contest-moderation',
      'label' => 'Admin is notified of contest going to moderation'
    ),
    '88' => array(
      'parent' => '',
      'email' => 'emails/job-first-applicant',
      'label' => 'Email from Admin on first applicant'
    ),
    '89' => array(
      'parent'  => '',
      'email' => 'emails/first-time-paid',
      'label' => 'User gets paid for the first time'
    ),
    '90' => array(
      'parent' => '',
      'email' => 'freelance-dispute-payment-request',
      'lable' => 'Email to admin upon dispute of escrow'
    ),
    '91' => array(
      'parent' => '',
      'email' => 'emails/freelance-dispute-generic',
      'lable' => 'Email to freelancer upon dispute of escrow'
    ),
    '92' => array(
      'parent' => '',
      'email' => 'emails/admin/anonymous-comment',
      'lable' => 'Email to Admin for anonymous comments'
    ),
    '93' => array(
      'parent' => '',
      'email' => 'emails/admin/new-job-posted',
      'label' => 'Email to Admin for a new job posted'
    ),
    '94' => array(
      'parent' => '',
      'email' => 'emails/admin/auto-bill-fail',
      'label' => 'Email to Admin for a failed autobill'
    ),
    '95' => array(
      'parent' => '',
      'email' => '',
      'label' => 'Email to zendesk for a support ticket'
    ),
    '96' => array(
      'parent' => '',
      'email' => 'emails/referral-limit',
      'label' => 'Email to admin when referral limit is reached'
    ),
    '97' => array(
      'parent' => '',
      'email' => 'emails/confirmation',
      'label' => 'Email for changing email address'
    ),
    '98' => array(
      'parent' => '',
      'email' => 'emails/admin/new-payment-method',
      'label' => 'Email to admin when new payment method is added'
    ),
    '99' => array(
      'parent' => '',
      'email' => 'emails/admin/payment-verification-failure',
      'label' => 'Email to admin when payment method verification fails'
    ),
    '100' => array(
      'parent' => '',
      'email' => 'emails/confirmation',
      'label' => 'Welcome and confirmation email'
    ),
    '101' => array(
      'parent' => '',
      'email' => 'emails/new-user',
      'label' => 'Email to a new user with username and password'
    ),
    '102' => array(
      'parent' => '',
      'email' => 'emails/admin/funduser-success',
      'label' => 'Email to admin when payment is made'
    ),
    '103' => array(
      'parent' => '',
      'email' => 'emails/admin/funduser-fail',
      'label' => 'Email to a admin when payment fails'
    ),
    '104' => array(
      'parent' => '',
      'email' => 'emails/admin/funding-recorded',
      'label' => 'Email to admin for payment made outside of site (e.g paypal)'
    ),
    '105' => array(
      'parent' => '',
      'email' => 'emails/contest-hon-invitation',
      'label' => 'Email to participants for hot or not invitation'
    ),
    '106' => array(
      'parent' => '',
      'email' => 'emails/batch-new-entries',
      'label' => 'Email to contest owner for new entries'
    ),
    '107' => array(
      'parent' => '',
      'email' => 'emails/batch-first-entry',
      'label' => 'Email to contest owner for first entry'
    ),
    '108' => array(
      'parent' => '',
      'email' => 'emails/contest-needs-feedback',
      'label' => 'Email to contest owner for feedback reminder'
    ),
    '109' => array(
      'parent' => '',
      'email' => 'emails/contest-near-complete',
      'label' => 'Email to contest owner for extension reminder'
    ),
    '110' => array(
      'parent' => '',
      'email' => 'emails/contest-upload-reminder',
      'label' => 'Email to contest owner for uploaded files reminder'
    ),
    '111' => array(
      'parent' => '',
      'email' => 'emails/contest-hon-unlocked',
      'label' => 'Email to contest owner forhot or not reminder'
    ),
    '112' => array(
      'parent' => '',
      'email' => 'emails/batch-job-activity-owner',
      'label' => 'Email to job owner and freelancers on clarification board updates'
    ),
    '113' => array(
      'parent' => '',
      'email' => 'emails/batch-comment-reply',
      'label' => 'Email to user for direct reply to clarification board comment'
    ),
    '114' => array(
      'parent' => '',
      'email' => 'emails/batch-job-first-comment',
      'label' => 'Email to project owner for first comment on clarification board'
    ),
    '115' => array(
      'parent' => '',
      'email' => 'emails/job-draft-saved',
      'label' => 'Email to project owner for saved draft'
    ),
    '116' => array(
      'parent' => '',
      'email' => 'emails/how-to-get-hired',
      'label' => 'Email to first applicants on tips on how to get hired'
    ),
    '117' => array(
      'parent' => '',
      'email' => 'emails/job-applicant-reminder',
      'label' => 'Email to project owner when more than 2 applicants and no reaction'
    ),
    '118' => array(
      'parent' => '',
      'email' => 'emails/candidate-tips',
      'label' => 'Email to project owner for tips on finding a good candidate'
    ),
    '119' => array(
      'parent' => '',
      'email' => 'emails/job-expiry-reminder',
      'label' => 'Email to project owner if project is left open'
    ),
    '120' => array(
      'parent' => '',
      'email' => 'emails/job-expiry-reminder',
      'label' => 'Email to project owner for stalled expired jobs'
    ),
    '121' => array(
      'parent' => '',
      'email' => 'emails/freelance-auto-bill-employer',
      'label' => 'Email to project owner autobill'
    ),
    '122' => array(
      'parent' => '',
      'email' => 'emails/freelance-auto-bill-freelancer',
      'label' => 'Email to freelancer for autobill'
    ),
    '123' => array(
      'parent' => '',
      'email' => 'emails/referral',
      'label' => 'Referral emails ( invite your friends )'
    ),
    '124' => array(
      'parent' => '',
      'email' => 'emails/batch-projects',
      'label' => 'Daily digest emails'
    ),
    '125' => array(
      'parent' => '',
      'email' => 'emails/welcome',
      'label' => 'Email to new sign ups after 24 hours of no activity'
    ),
    '126' => array(
      'parent' => '',
      'email' => 'emails/payment-method-expiring',
      'label' => 'Email for expiring credit cards'
    ),
    '127' => array(
      'parent' => '',
      'email' => 'emails/payment-method-expired',
      'label' => 'Email expired credit cards'
    ),
    '128' => array(
      'parent' => '',
      'email' => 'emails/payment-method-added',
      'label' => 'Email to new credit cards that havent been verified'
    ),
    '129' => array(
      'parent' => '',
      'email' => 'emails/admin/cron-completed',
      'label' => 'cron emails'
    ),
    '130' => array(
      'parent' => '',
      'email' => 'emails/change-to-design',
      'label' => 'Email people about the changeover to Design based jobs'
    ),
    '131' => array(
      'parent' => '2',
      'email' => 'emails/withdrawal-processed',
      'label' => 'Email to notify people that their withdrawal was processed.'
    ),
    '131' => array(
      'parent' => '',
      'email' => 'emails/messages-received',
      'label' => 'New message digest email.'
    ),
    '132' => array(
      'parent' => '',
      'email' => 'emails/new-employer',
      'label' => 'Welcome email to new employer'
    ),
    '133' => array(
      'parent' => '',
      'email' => 'emails/ceo-email',
      'label' => 'Checkin from the ceo -- lead nurturing'
    ),
    '134' => array(
      'parent' => '',
      'email' => 'emails/contest-checkin-1',
      'label' => 'checkin from marketing -- lead nurturing'
    ),
    '135' => array(
      'parent' => '',
      'email' => 'emails/contest-reminder-1',
      'label' => 'contest reminder -- lead nurturing'
    ),
    '136' => array(
      'parent' => '',
      'email' => 'emails/contest-reminder-2',
      'label' => 'contest reminder -- lead nurturing'
    ),
    '137' => array(
      'parent' => '',
      'email' => 'emails/contest-checkin-2',
      'label' => 'checkin from marketing -- lead nurturing'
    ),
    '138' => array(
      'parent' => '',
      'email' => 'emails/contest-reminder-2',
      'label' => 'contest reminder -- lead nurturing'
    ),
    '139' => array(
      'parent' => '',
      'email' => 'emails/contest-reminder-2',
      'label' => 'contest reminder -- lead nurturing'
    ),
    '140' => array(
      'parent' => '',
      'email' => 'emails/designer-level-change',
      'label' => 'designer level changed'
    ),
    '141' => array(
      'parent' => '',
      'email' => 'emails/complaint-received',
      'label' => 'designer submits a complaint for copyright'
    ),
    '142' => array(
      'parent' => '',
      'email' => 'emails/complaint-against',
      'label' => 'someone submitted copyright complaint against designer'
    ),
    '143' => array(
      'parent' => '',
      'email' => 'emails/refunded-contest',
      'label' => 'Prize for a refunded contest'
    )
  );

  /** @var static array */
  static $_SITES = array('hiretheworld'=>1, 'designtourney'=>2, 'freelance'=>3, 'idea_contests'=>4, 'viral_contests'=>5);

  /** notifications constructor */
  function __construct()
  {
    parent::__construct();
    $this->_table = 'notifications';
  }

  /**
  * Create a default setting
  * We want everything but new job and contests to be default
  */
  function createDefaultSetting($user_id)
  {
    $ci = &get_instance();

    foreach (self::$_SUB_GROUPS as $id => $val)
      $ci->db->insert('users_settings', array( 'user_id'=>$user_id, 'event_id'=>$id, 'wants_email'=>array_key_exists('default', $val) ));
  }

  /**
  * update the users_setting table wants_email field
  * @param {array}  $notification: the new notifications
  */
  function updateEmailSetting($user_id, $notifications)
  {
    $ci = &get_instance();

    $notifications = (is_array($notifications)) ? $notifications : array();
    foreach( self::$_SUB_GROUPS as $id => $val )
    {
      if( array_key_exists('email_forced', $val) ) continue;
      $ci->db->update('users_settings', array('wants_email'=>in_array($id, $notifications)?1:0), array('user_id'=>$user_id, 'event_id'=>$id));
    }
  }

  /**
   * Returns an array of notifications for the user $user.
   *
   * @param user object $user
   * @param integer $limit : If set, limits the number of results returned. Default null.
   * @param boolean $unreadOnly : if set, the funcion returns only unread notifications
   *
   * @return array : stdClass (notification)
   */
  function forUser($user, $limit=null, $unreadOnly = false)
  {
    $ci = &get_instance();

    $ci->db->where('`user_id` = '.$user->id.' AND `deleted` = 0 ');

    if( isset($limit) ) $ci->db->limit($limit);
    if( $unreadOnly ) $ci->db->where( 'read = 0' );

    $result = $ci->db->order_by('read ASC, date DESC')->get($this->_table)->result();

    // If we're not accessing the user's account through
    // the admin panel, mark the notification as read
    if ( !isset($limit) and !$ci->auth_user->isHacked() )
      $ci->db->where('`user_id` = '.$user->id.' AND `deleted` = 0')->update($this->_table, array('read' => 1) );

    return $result;
  }

  /**
   * Returns an array of notifications for the user $user.
   *
   * @param user object $user
   * @param integer $limit : If set, limits the number of results returned. Default null.
   *
   * @return array : stdClass (notification)
   */
  function inbox($user, $limit=null)
  {
    return $this->forUser($user, $limit);
  }

  /**
   * Returns an array of deleted notifications for the user $user.
   *
   * @param user object $user
   * @param integer $limit : If set, limits the number of results returned. Default null.
   *
   * @return array : stdClass (notification)
   */
  function trash($user, $limit=null)
  {
    $ci = &get_instance();

    if( isset($limit) )
      $ci->db->limit($limit);

    $ci->db->where('`user_id` = '.$user->id.' AND `deleted` = 1 AND ( `site` = '.self::$_SITES['freelance'].' OR `site` = '.self::$_SITES['hiretheworld'].' OR `site` = '.self::$_SITES['idea_contests'].' OR `site` = '.self::$_SITES['designtourney'].')');
    return $ci->db->order_by('read ASC, date DESC')->get($this->_table)->result();
  }

  /**
   * Returns 'true' if the user wants to be notified about the event by email
   *
   * @param user object $user
   * @param string $preference : The event code referencing to the array $_SUB_GROUPS
   *
   * @return boolean
   */
  public function userWantsEmail($user_id, $preference)
  {
    $ci = &get_instance();

    $preferenceCode = explode('_', $preference);
    $preferenceCode = $preferenceCode[0];

    if ( !isset(self::$_SUB_GROUPS[$preferenceCode]) ) return false;
    if ( array_key_exists('email_forced', self::$_SUB_GROUPS[$preferenceCode]) ) return true;

    $res = $ci->db->where(array('user_id'=>$user_id, 'event_id'=>$preferenceCode))->get('users_settings')->result();

    if( count($res) > 0 and $res[0]->wants_email == 1 )
      return true;
    else
      return false;
  }

  /**
   * Generates a notification for a certain event based on the given description.
   * If the reciever is signed up for email regarding this notification - the email will be sent.
   *
   * @param {integer} $type - event type number (a key for the event description in $_NOTIFICATIONS)
   * @param {integer} $site - a code of the site where this event has happened
   * @param {array}   $data - a set of parameters for the event
   * @param {boolean} $reuseId - if set to true the notification will use an existing record
   *  about the same type of event from the database (if any),
   *  if false - a new record will be created for every event
   */
  function event($type, $site, $data, $reuseId = false)
  {
    $ci = &get_instance();

    $userId = $data['user']->id;

    // Generate notification message if the body was defined
    if( isset($data['body']) and !empty($data['body']) )
    {
      $this->clear();
      $this->type = $type;
      $this->read = 0;
      $this->deleted = 0;
      $this->site = config_item('sites')->$site;
      $this->date = dbtime();
      if( isset($data['source_id']) ) $this->source_id = $data['source_id'];

      $this->user_id = $userId;
      $this->body = $data['body'];

      if( $reuseId )
      {
        $result = $ci->db->where( array('user_id'=>$userId, 'type'=>$this->type, 'site'=>$this->site) )->get($this->_table);
        if( $result->num_rows() > 0 ) $this->id = $result->row()->id;
      }
      $this->save();
    }

    $parent = self::$_NOTIFICATIONS[$type]['parent'];

    // Sending an email to the user if he wants to get email notifications about this event
    if (array_key_exists('email', self::$_NOTIFICATIONS[$type]) and $this->userWantsEmail($userId, $parent) )
    {
      if (!array_key_exists('view', $data))
      {
        $data['view'] = self::$_NOTIFICATIONS[$type]['email'];
      }

      $this->loadEmailHelper();
      $data['email_type'] = $type;

      if (isset(self::$_NOTIFICATIONS[$type]['mass_email']))
      {
        $view = (isset($data['view'])) ? $data['view'] : null;
        $data['recipients'] = $data['user']->email_address;

        sendMassEmail($view, $data);
      }
      else
      {
        sendEmail($data);
      }

    }
  }

  /**
   * Loads the email helper library. Is needed so unit tests can intercept the
   * sendEmail function so that emails aren't sent during tests.
   *
   * @access public
   * @return void
   */
  public function loadEmailHelper()
  {
    $ci = &get_instance();
    $ci->load->helper('email');
  }

  /**
   * Returns the user this notification belongs to.
   *
   * @return HTW_User Object
   */
  function user()
  {
    return $this->getRelatedModel('htw_user', 'user_id');
  }

  /**
   * Returns the link for this type of notification.
   *
   * @return string
   */
  function link()
  {
    $ci = &get_instance();

    // Some notifications always point to certain controllers
    if (array_key_exists('link', self::$_NOTIFICATIONS[$this->type]))
      return site_url(self::$_NOTIFICATIONS[$this->type]['link']);

    // Special cases
    switch($this->type)
    {
      case '70': //question reply
      case '68': //question posted
      case '2':
        return createFreelanceJobURL($this->source_id);
      break;
      case '34': // Interview process
      case '17':
        $ci = &get_instance();
        $ci->load->model_only('SystemProject');

        $index = '_link_interview_job';
        $name = $index.'_model';
        $comment =
          $this->db
            ->select('projects.project_job_id AS job_id')
            ->join('projects', 'projects.project_id = comments.project_id AND projects.project_type = ' . SystemProject::type_id('freelance'))
            ->where('comments.id', $this->source_id)
            ->where('comments.feedback', 0)
            ->where('comments.deleted', 0)
            ->get('comments')->row();
        $ci = &get_instance();
        $ci->load->model('job', $name, true);
        $ci->$name->read($comment->job_id);
        if( $this->user()->owns( $ci->$name ) )
          return site_url('freelance/jobs/applicants/'.$comment->job_id, true);
        else
          return site_url('freelance/applications/view/'.$comment->job_id.'/#interview-thread', true);
      break;
      case '20':  // Job Invitation
        return createFreelanceJobURL($this->source_id);
      break;
      case '33':  // Invitation Accepted
        $name = '_candidate_'.$this->source_id;
        $ci = &get_instance();
        $ci->load->model('contract', $name, true);
        $ci->$name->read( $this->source_id );
        return site_url('freelance/jobs/applicants/'.$ci->$name->job_id);
      break;
      case '13':
      case '16':  // Assignment Started
        return site_url('freelance/assignments/view/'.$this->source_id);
      break;
      case '14':  // Assignment Ended and feedback wanted
        return site_url('freelance/assignments/feedback/'.$this->source_id);
      break;
      case '18':  // Application Declined
      case '59':  // Application Restored
      case '84':  // Application Counter offer for freelancer
        return site_url('freelance/applications/view/'.$this->source_id);
      break;
      case '19': // Comments on Contract
        return site_url('freelance/assignments/discussion/'.$this->source_id, true);
      break;
      //source id here is a project id
      case '15':
        $ci = &get_instance();
        $ci->load->model('project', 'project', true);
        $ci->project->read($this->source_id);
        return site_url( contest_uri($ci->project ) . 'entries/rate/' . $this->source_id );
      break;
      //source id here is a projectwinner id
      case '23':
      case '24':
        $ci = &get_instance();
        $ci->load->model('projectWinner', 'projectWinner', true);
        $ci->projectWinner->read($this->source_id);
        $project = $ci->projectWinner->project();
        return site_url( contest_uri( $project ) . 'projects/wrap-up/' . $project->id );
      break;
      // source_id here is a project ID
      case '25':
      case '29':
        $ci = &get_instance();
        $ci->load->model('project', 'project', true);
        $ci->project->read($this->source_id);
        if( !$ci->project->refunded )
          return site_url( contest_uri( $ci->project ) . 'projects/wrap-up/' . $this->source_id );
        else
          return site_url('financials');
      break;
      // source_id here is an entry id
      case '27':
        $ci = &get_instance();
        $ci->load->model('entry', 'entry', true);
        $ci->entry->read($this->source_id);
        $ci->load->model('project', 'project', true);
        $ci->project = $ci->entry->project();
        return site_url( contest_uri( $ci->project ) . 'projects/wrap-up/'.$ci->project->id.'/#prize-'.$ci->entry->isWinner());
      break;
      case '26':
      case '35':
      case '36':
        $ci = &get_instance();
        $ci->load->model('entry', 'entry', true);
        $ci->entry->read($this->source_id);
        $ci->load->model('project', 'project', true);
        $ci->project = $ci->entry->project();
        return site_url( contest_uri( $ci->project ) . 'entries/view/' . $this->source_id );
      break;
      case '39': // Assignment Ended for employer
        return site_url('freelance/assignments/view/'.$this->source_id);
      break;
      case '69': // Job Clarification posted
      case '50': // Job Criteria Changed
      case '40': // Job Offer
        return createFreelanceJobURL($this->source_id);
      break;
      case '41': // Job Offer Declined
        return createFreelanceJobURL($this->source_id).'/archive';
      break;
      //source_id here is a project id
      case '28':
        $ci = &get_instance();
        $ci->load->model('project', 'project', true);
        $ci->project->read($this->source_id);
        return site_url( contest_uri( $ci->project ) .  'project/' . url_title($ci->project->name) . '/' . $this->source_id );
      break;
      case '42':
        return site_url('viral-contests/contests/approve-pitches/'.$this->source_id);
      break;
      case '43':
        return site_url('viral-contests/contests/approve-videos/'.$this->source_id);
      break;
      case '44':
      case '45':
      case '46':
      case '47':
      case '48':
      case '49':
      case '57':
        return site_url('viral-contests/contests/my-pitches/'.$this->source_id);
      break;
      case '51':
        $contest = $ci->db->select('id, project_type_id, budget_type_id')->where( array('id'=>$this->source_id) )->get('dt_projects')->row();
        $ci = &get_instance();
        $ci->load->model('project', 'project', true);
        $ci->project->read($contest->id);
        if( $ci->project->is('dt_project') )
          return site_url('start-a-design-contest/'.$ci->project->projectType()->url_name.'/'.$ci->project->id);
        else
          return site_url( contest_uri($ci->project).'projects/create/'.$contest->project_type_id.'/'.$contest->budget_type_id.'/'.$contest->id );
      break;
      case '53':
        $contest = $ci->db->select('id, name')->where( array('id'=>$this->source_id) )->get('dt_projects')->row();
        $ci = &get_instance();
        $ci->load->model('project', 'project', true);
        $ci->project->read($contest->id);
        return site_url( contest_uri($ci->project).'project/'.url_title($contest->name).'/'.$contest->id );
        break;
      case '52':
        return 'http://hiretheworld.zendesk.com/entries/20249796-job-posting-rules';
        break;
      case '54':
        return site_url('browse/projects');
        break;
      case '58':
        $ci = &get_instance();
        $ci->load->model('contract', 'application', true);
        $ci->application->read($this->source_id);
        return createFreelanceJobURL($ci->application->job());
      break;

    }
  }

  //**************************************************
  // Event handlers
  //**************************************************
  public function passwordChange($user, $new_password)
  {
    $data['user'] = $user;
    $data['body'] = 'You have changed your password';
    $data['new_password'] = $new_password;
    $data['subject'] = 'HiretheWorld Password Change';
    $user->logClassMessage(HTW_User::$_LOG_TYPES['password_changed']);
    $this->event('30', 'hiretheworld', $data);
  }

  public function passwordReset($user)
  {
    $data['user'] = $user;
    $data['body'] = 'Your password was reset';
    $data['subject'] = 'HiretheWorld Password Reset';
    $user->logClassMessage(HTW_User::$_LOG_TYPES['password_reset']);
    $this->event('31', 'hiretheworld', $data);
  }

  public function privateMessage($message)
  {
    // Extra security check to prevent spam
    $receiver = $message->receiver();
    $sender = $message->sender();
    if( !$receiver->exists() or !$sender->exists() ) return;

    $data['user'] = $receiver;
    $data['sender'] = $sender;
    $data['message'] = $message;
    $data['body'] = 'You have '.$data['user']->newMessages().' new messages';
    $data['subject'] = 'You Have Received a New Private Message';
    $data['user']->logClassMessage(HTW_User::$_LOG_TYPES['new_private_message'], json_encode(array('sender_id' => $data['sender']->id)));
    $this->event('1', 'hiretheworld', $data, true);
  }

  /**
   * Adds a new notification to the database. The body of the notification
   * can change, depending on the site parameter. If the notification is
   * generated from anywhere but the financials section of hiretheworld,
   * there is no need to verify the payment method.
   *
   * @param paymentmethod $paymentMethod: The recently added payment method object
   * @param string $site: The site that initiated the notification
   */

  public function newPaymentMethod($paymentMethod, $site = 'hiretheworld')
  {
    $data['user'] = $paymentMethod->owner();
    $data['paymentMethod'] = $paymentMethod;
    $data['source_id'] = $paymentMethod->id;
    if( $site == 'hiretheworld' and !$paymentMethod->is('active') )
      $data['body'] = $paymentMethod->cardType().' ending in '.$paymentMethod->identifier.' requires verification';
    else
      $data['body'] = $paymentMethod->cardType().' ending in '.$paymentMethod->identifier.' has been added to your account';
    $data['subject'] = 'Payment Method Added';
    $paymentMethod->logClassMessage(PaymentMethod::$_LOG_TYPES['new_payment_method'], json_encode(array('user_id' => $data['user']->id, 'card_type' => $paymentMethod->cardType() )));
    $this->event('3', $site, $data);
  }

  public function paymentMethodRemoved($paymentMethod)
  {
    $data['user'] = $paymentMethod->owner();
    $data['paymentMethod'] = $paymentMethod;
    $data['source_id'] = $paymentMethod->id;
    $data['body'] = $paymentMethod->cardType().' ending in '.$paymentMethod->identifier.' has been removed';
    $data['subject'] = 'Payment Method Removed';
    $paymentMethod->logClassMessage(PaymentMethod::$_LOG_TYPES['payment_method_deleted'], json_encode(array('user_id' => $data['user']->id, 'card_type' => $paymentMethod->cardType() )));
    $this->event('5', 'hiretheworld', $data);
  }

  public function paymentMethodVerified($paymentMethod, $auto=false)
  {
    $data['user'] = $paymentMethod->owner();
    $data['paymentMethod'] = $paymentMethod;
    $data['source_id'] = $paymentMethod->id;
    if( $auto )
      $data['auto'] = true;
    else
      $data['auto'] = false;
    $data['body'] = $paymentMethod->cardType().' ending in '.$paymentMethod->identifier.' has been verified';
    $data['subject'] = 'Payment Method Verified';
    $paymentMethod->logClassMessage(PaymentMethod::$_LOG_TYPES['payment_method_verified'], json_encode(array('user_id' => $data['user']->id, 'card_type' => $paymentMethod->cardType() )));
    $this->event('6', 'hiretheworld', $data);
  }

  public function paymentMethodAuto($paymentMethod)
  {
    $data['user'] = $paymentMethod->owner();
    $data['paymentMethod'] = $paymentMethod;
    $data['source_id'] = $paymentMethod->id;
    $data['body'] = $paymentMethod->cardType().' ending in '.$paymentMethod->identifier.' has been made primary and verified';
    $data['subject'] = 'Payment Method now Primary and Verified';
    $paymentMethod->logClassMessage(PaymentMethod::$_LOG_TYPES['payment_method_auto'], json_encode(array('user_id' => $data['user']->id, 'card_type' => $paymentMethod->cardType() )));
    $this->event('56', 'hiretheworld', $data);
  }

  public function paymentMethodPrimary($paymentMethod)
  {
    $data['user'] = $paymentMethod->owner();
    $data['paymentMethod'] = $paymentMethod;
    $data['source_id'] = $paymentMethod->id;
    $data['body'] = $paymentMethod->cardType().' ending in '.$paymentMethod->identifier.' has been made primary';
    $data['subject'] = 'Primary Payment Method Changed';
    $paymentMethod->logClassMessage(PaymentMethod::$_LOG_TYPES['payment_method_changed'], json_encode(array('user_id' => $data['user']->id, 'card_type' => $paymentMethod->cardType() )));
    $this->event('32', 'hiretheworld', $data);
  }

  public function withdrawalMethodAdded($withdrawalMethod)
  {
    $data['user'] = $withdrawalMethod->owner();
    $data['withdrawalMethod'] = $withdrawalMethod;
    $data['source_id'] = $withdrawalMethod->id;
    $data['body'] = 'You added a '.$withdrawalMethod->name().' withdrawal method to your account';
    $data['subject'] = 'Withdrawal Method Added';
    $withdrawalMethod->logClassMessage(WithdrawalMethod::$_LOG_TYPES['new_withdrawal_method'], json_encode(array('user_id' => $data['user']->id, 'method_name' => $withdrawalMethod->name() )));
    $this->event('10', 'hiretheworld', $data);
  }

  public function withdrawalMethodRemoved($withdrawalMethod)
  {
    $data['user'] = $withdrawalMethod->owner();
    $data['withdrawalMethod'] = $withdrawalMethod;
    $data['source_id'] = $withdrawalMethod->id;
    $data['body'] = 'You have removed a '.$withdrawalMethod->name().' withdrawal method from your account';
    $data['subject'] = 'Withdrawal Method Removed';
    $withdrawalMethod->logClassMessage(WithdrawalMethod::$_LOG_TYPES['withdrawal_method_deleted'], json_encode(array('user_id' => $data['user']->id, 'method_name' => $withdrawalMethod->name() )));
    $this->event('11', 'hiretheworld', $data);
  }

  public function withdrawRequested($withdrawal)
  {
    $data['user'] = $withdrawal->owner();
    $data['withdrawal'] = $withdrawal;
    $data['source_id'] = $withdrawal->id;
    $data['body'] = 'You requested a withdrawal of '.money($withdrawal->amount).' using '.$withdrawal->method()->name();
    $data['subject'] = 'Withdrawal Request Received';
    $withdrawal->logClassMessage(Withdrawal::$_LOG_TYPES['withdraw_request'], json_encode(array('user_id' => $data['user']->id, 'method_name' => $withdrawal->method()->name(), 'amount' => money($withdrawal->amount) )));
    $this->event('12', 'hiretheworld', $data);
  }

  public function withdrawProcessed($withdrawal, $mtcn = null)
  {
    $data['user'] = $withdrawal->owner();
    $data['withdrawal'] = $withdrawal;
    $data['source_id'] = $withdrawal->id;
    $data['body'] = 'Your withdrawal of '.money($withdrawal->amount).' using '.$withdrawal->method()->name().' has been processed.';
    $data['subject'] = 'Your withdrawal has been processed';
    if (isset($mtcn))
    {
      $data['mtcn'] = $mtcn;
    }
    $withdrawal->logClassMessage(Withdrawal::$_LOG_TYPES['withdraw_processed'], json_encode(array('user_id' => $this->withdrawal->user_id, 'method_id' => $this->withdrawal->method()->name(), 'amount' => $this->withdrawal->amount)));
    $this->event('131', 'hiretheworld', $data);
  }

  public function jobInvitation($job, $application)
  {
    $data['user'] = $application->provider();
    $data['job'] = $job;
    $data['sender'] = $job->owner();
    $data['source_id'] = $job->id;
    $data['body'] = 'You have been invited to apply for '.$job->title;
    $data['subject'] = 'Project Invitation';
    $data['msg'] = $application->inviteMsg();
    $data['job']->logClassMessage(Job::$_LOG_TYPES['new_invitee'], json_encode(array('invitee_id' => $data['user']->id)));
    $this->event('20', 'freelance', $data);
  }

  public function invitationAccepted($application)
  {
    $data['user'] = $application->job()->owner();
    $data['job'] = $application->job();
    $data['sender'] = $application->provider();
    $data['source_id'] = $application->id;
    $data['body'] = $application->provider()->displayName(true, false).' has accepted your invitation for '.$application->job()->title;
    $data['subject'] = 'Project Invitation Accepted';
    $application->logClassMessage(Contract::$_LOG_TYPES['invitation_accepted'], json_encode(array('job_id' => $data['job']->project_get_project_id())));
    $this->event('33', 'freelance', $data);
  }

  public function newCandidate($application)
  {
    $job = $application->job();
    $number = $job->numberOfCandidates('active');
    $data['user'] = $job->owner();
    $data['job'] = $job;
    $data['candidate'] = $application->provider();
    $data['source_id'] = $job->id;

    if ($number == 1)
    {
      $data['body'] = 'You have '.$number.' applicant for "'.$job->title.'"';
    }
    else
    {
      $data['body'] = 'You have '.$number.' applicants for "'.$job->title.'"';
    }

    $data['subject'] = 'New Candidate for "'.$job->title.'"';
    $application->logClassMessage(Contract::$_LOG_TYPES['new_candidate'], json_encode(array('job_id' => $data['job']->project_get_project_id())));
    $this->event('2', 'freelance', $data, true);
  }

  public function rejectApplication($application, $author)
  {
    $data['user'] = $application->provider();
    $data['job'] = $application->job();
    $data['source_id'] = $application->job()->id;
    $data['body'] = $author->displayName(true, false).' has rejected your application for '.$application->job()->title;
    $data['subject'] = 'Application for "'.$application->job()->title.'" was Declined';
    $application->logClassMessage(Contract::$_LOG_TYPES['application_declined'], json_encode(array('job_id' => $data['job']->project_get_project_id())));
    $this->event('18', 'freelance', $data, true);
  }

  public function interview($comment, $application)
  {
    $job = $application->job();
    $author = $comment->author();
    $data['job'] = $job;
    $data['comment'] = $comment;
    $data['sender'] = $author;
    $data['source_id'] = $comment->id;
    $data['subject'] = 'New Message in "'.$job->title.'"';
    $data['body'] = $author->displayName(true, false).' has commented on the project application for '.$job->title;

    if( $author->owns($job) )
    {
      $data['user'] = $application->provider();
      $data['redirect_link'] = 'freelance/applications/view/'.$job->id.'/#interview-thread';
    }
    else
    {
      $data['user'] = $job->owner();
      $data['redirect_link'] = 'freelance/jobs/applicants/'.$job->id;
    }
    $comment->logClassMessage(Comment::$_LOG_TYPES['chat_message'], json_encode(array('job_id' => $data['job']->project_get_project_id(), 'application_id' => $application->id, 'sender_id' => $data['sender']->id)));
    $this->event('17', 'freelance', $data);
  }

  public function jobCriteriaChange($job, $application)
  {
    $data['user'] = $application->provider();
    $data['job'] = $job;
    $data['sender'] = $job->owner();
    $data['source_id'] = $job->id;
    $data['body'] = 'The job criteria for job '.$job->title.' has been changed';
    $data['subject'] = 'Job Criteria Change';

    //Pre-event log in controller, as this message is sent to every user who has applied and the
    //log should only happen once per edit

    $this->event('50', 'freelance', $data);
  }

  public function jobOffer($job, $application)
  {
    $data['user'] = $application->provider();
    $data['job'] = $job;
    $data['sender'] = $application->job()->owner();
    $data['source_id'] = $job->id;
    $data['body'] = 'You have been offered the job '.$job->title;
    $data['subject'] = 'Project Offer';
    $application->logClassMessage(Contract::$_LOG_TYPES['job_offer_sent'], json_encode(array('job_id' => $data['job']->project_get_project_id())));
    $this->event('40', 'freelance', $data);
  }

  public function declineJobOffer($application, $author)
  {
    $data['user'] = $application->job()->owner();
    $data['job'] = $application->job();
    $data['sender'] = $author;
    $data['source_id'] = $application->job()->id;
    $data['body'] = $author->displayName(true, false).' has rejected your project offer for '.$application->job()->title;
    $data['subject'] = 'Offer for "'.$application->job()->title.'" was Declined';
    $application->logClassMessage(Contract::$_LOG_TYPES['job_offer_declined'], json_encode(array('job_id' => $data['job']->project_get_project_id())));
    $this->event('41', 'freelance', $data);
  }

  public function assignmentStarted($assignment)
  {
    $ci = &get_instance();

    $data['user'] = $assignment->provider();
    $data['assignment'] = $assignment;
    $data['source_id'] = $assignment->id;
    $data['body'] = 'Contract '.$assignment->application()->provider_title.' has started';
    $data['subject'] = 'Project Started';
    $assignment->logClassMessage(Assignment::$_LOG_TYPES['job_offer_accepted'], json_encode(array('job_id' => $assignment->application()->job()->project_get_project_id())));
    $assignment->application()->job()->owner()->logClassMessage(HTW_User::$_LOG_TYPES['employer_hires_freelancer'], json_encode(array('job_id' => $assignment->application()->job()->project_get_project_id())));
    $this->event('13', 'freelance', $data);

    // Log that the user is hired
    $ci->load->model_only('systemlog');
    $user = $assignment->provider();
    systemlog::log( $user->logGetGlobalClass(), 0, 'HTW_User', $user->id, htw_user::$_LOG_TYPES['user_hired'], json_encode(array('assignment_id'=>$assignment->id, 'job_id'=>$assignment->job()->id, 'job_private'=>$assignment->job()->has('sej'),'job_type'=>$assignment->job()->category()->name)), false, true );

    // Tweet that they were hired.
    if ( !$assignment->provider()->isPrivate() && !$assignment->job()->private )
    {
      $ci->load->library('bitly');
      $ci->load->helper('twitter_helper');

      $message = 'Congrats to ' . $assignment->provider()->user_name . ' who got #hired for the project ' . $assignment->job()->title . '! You can make money too at HiretheWorld.com!';
      tweet('design', $message);
    }

  }

  // notify the job owner the assignment has started
  public function assignmentStartedOwner($assignment)
  {
    $data['assignment'] = $assignment;
    $data['source_id'] = $assignment->id;
    $data['body'] = 'Project '.$assignment->application()->provider_title.' has started';
    $data['subject'] = 'Contract Started';
    $data['user'] = $assignment->client();
    $this->event('16', 'freelance', $data);
  }

  public function assignmentEnded($assignment, $commentText)
  {
    $ci = &get_instance();

    $provider_title = $assignment->application()->provider_title;

    $data['user'] = $assignment->client();
    $data['assignment'] = $assignment;
    $data['source_id'] = $assignment->id;
    $data['reason'] = $assignment->reason();
    $data['body'] = 'Contract '.$provider_title.' has ended';
    $data['subject'] = 'Contract "'.$provider_title.'" Ended';
    $assignment->logClassMessage(Assignment::$_LOG_TYPES['assignment_ended'], json_encode(array('job_id' => $assignment->application()->job()->project_get_project_id())));
    $this->event('39', 'freelance', $data);

    $data['user'] = $assignment->provider();
    $data['ratings'] = $assignment->feedbackRatings('provider');
    $data['comment'] = $commentText;
    $data['body'] = 'Contract '.$provider_title.' has ended. Please provide feedback to receive your final payment.';
    $this->event('14', 'freelance', $data);

    // Tweet that the user has completed an assignment.
    if ( !$assignment->provider()->isPrivate() && !$assignment->job()->private )
    {
      $ci->load->library('bitly');
      $ci->load->helper('twitter_helper');

      $message = 'Congrats to ' . $assignment->provider()->user_name . ' who finished the project ' . $assignment->job()->title . '! Start your project at HiretheWorld.com today!';
      tweet('design', $message);
      tweet('main', $message);
    }
  }

  public function commentOnContract($comment, $assignment)
  {
    $author = $comment->author();
    if( $author->owns($assignment->job()) )
      $data['user'] = $assignment->provider();
    else
      $data['user'] = $assignment->client();
    $data['comment'] = $comment;
    $data['author'] = $author;
    $data['assignment'] = $assignment;
    $data['source_id'] = $assignment->id;
    $data['body'] = $author->displayName(true, false).' has commented on the contract for '.$assignment->job()->title;
    $data['subject'] = 'New Message for "'.$assignment->job()->title.'"';
    $comment->logClassMessage(Comment::$_LOG_TYPES['assignment_comment'], json_encode(array('job_id' => $assignment->job()->project_get_project_id(), 'assignment_id' => $assignment->id, 'sender_id' => $author->id)));
    $this->event('19', 'freelance', $data);
  }

  public function counterOffer($application)
  {
    $latest_terms = $application->terms(0, 'all', false, true);

    if ($latest_terms->user_id == $application->provider_id)
    {
      $receiver = $application->job()->owner();
      $sender = $application->provider();
      $event = '83';
    }
    else
    {
      $sender = $application->job()->owner();
      $receiver = $application->provider();
      $event = '84';
      // SystemLog a message that an employer sent a counter offer.
      $sender->logClassMessage(HTW_User::$_LOG_TYPES['employer_sent_counter_offer'], json_encode(array('job_id' => $application->job()->id)));
    }

    $now = new DateTime(dbtime());
    $expiry = new DateTime($latest_terms->expiry_date);
    $time_diff = $expiry->diff($now);

    $data['body'] = $sender->displayName(true, false).' has sent a new offer for '.$application->job()->title;
    $data['subject'] = 'New Offer for "'.$application->job()->title.'"';
    $data['application'] = $application;
    $data['author'] = $receiver;
    $data['source_id'] = $application->job()->id;
    $data['user'] = $receiver;

    $application->logClassMessage(contract::$_LOG_TYPES['counter_offer'], json_encode(array('job_id' => $application->job()->project_get_project_id(), 'application_id' => $application->id, 'sender_id' => $sender->id)));
    $this->event($event, 'freelance', $data);
  }

  public function contestEnded($project)
  {
    $data['user'] = $project->owner();
    $data['project'] = $project;
    $data['source_id'] = $project->id;
    $data['body'] = 'Contest "'.$project->name.'" has ended';
    $data['subject'] = 'Your Contest is Complete!';
    $data['from'] = notification::$_CUSTOM_EMAIL;
    $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
    $data['signature'] = notification::$_CUSTOM_SIGNATURE;
    $data['exclude_footer'] = true;
    $data['exclude_header'] = true;
    $project->logClassMessage(Project::$_LOG_TYPES['contest_closed']);
    $this->event('15', $project->site(), $data);
  }

  public function winner($entry, $designer)
  {
    $ci = &get_instance();

    $data['user'] = $designer;
    $data['entry'] = $entry;
    $data['project'] = $entry->project();
    $data['prize_rank'] = $entry->rank();
    $budget = $entry->project()->budgetType();
    $data['minimum_prize'] = $entry->project()->minimumPrize() * $budget['prize_multiplier'];
    $data['source_id'] = $entry->project()->id;
    $data['body'] = 'You Won the "' . $entry->project()->name .'" Contest';
    $data['subject'] = 'You Won the "' . $entry->project()->name .'" Contest';
    $entry->winner()->logClassMessage(ProjectWinner::$_LOG_TYPES['winner_selected'], json_encode(array('contest_id' => $data['project']->id)));
    $this->event('29', $entry->project()->site(), $data);

    if( !$entry->project()->has('see') && !$entry->project()->has('nda') )
    {
      // Tweet the winner.
      $ci->load->library('bitly');
      $ci->load->helper('twitter_helper');

      $message = money($entry->project()->prize(1)->amount) . ' awarded to ' . $designer->user_name . ' for the best entry in ' . $this->project->name .'! '. $this->bitly->shorten(createProjectURL($this->project)) .' #contests';
      tweet('design', $message);
      tweet('main', $message);
    }
  }

  public function published($project, $attach = true)
  {
    $data['user'] = $project->owner();
    $data['project'] = $project;
    $data['source_id'] = $project->id;
    $data['body'] = 'Contest Started';
    $data['subject'] = 'Contest Started';
    $data['contest_name'] = $project->name;
    $data['from'] = notification::$_CUSTOM_EMAIL;
    $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
    $data['signature'] = notification::$_CUSTOM_SIGNATURE;
    $data['exclude_footer'] = true;
    $data['exclude_header'] = true;
    if($attach)
      $data['attachment'] = './application/files/How_to_get_more_Designs.pdf';
    //Pre-event log already handled as 50004
    $project->logMessage(project::$_LOG_TYPES['new_project']);

    $this->event('28', $project->site(), $data);
  }

  public function wrapupCommentForDesigner($entry, $comment)
  {
    $data['user'] = $entry->designer();
    $data['entry'] = $entry;
    $data['comment'] = $comment;
    $data['project'] = $entry->project();
    $data['source_id'] = $entry->id;
    $data['body'] = 'Comment on your Winning Entry';
    $data['subject'] = 'Comment on Your Winning Entry';
    $comment->logClassMessage(Comment::$_LOG_TYPES['wrapup_comment_to_designer'], json_encode(array('contest_id' => $data['project']->id, 'entry_id' => $entry->id)));
    $this->event('27', $entry->project()->site(), $data);
  }

  public function wrapupCommentForOwner($entry, $comment)
  {
    $data['user'] = $entry->project()->owner();
    $data['designer'] = $entry->designer();
    $data['entry'] = $entry;
    $data['comment'] = $comment;
    $data['project'] = $entry->project();
    $data['source_id'] = $entry->id;
    $data['body'] = 'Message from Winning Designer';
    $data['subject'] = 'Message from Winning Designer';
    $comment->logClassMessage(Comment::$_LOG_TYPES['wrapup_comment_to_owner'], json_encode(array('contest_id' => $data['project']->id, 'entry_id' => $entry->id)));
    $this->event('26', $entry->project()->site(), $data);
  }

  public function commentForDesigner($entry, $comment)
  {
    $data['user'] = $entry->designer();
    $data['entry'] = $entry;
    $data['comment'] = $comment;
    $data['project'] = $entry->project();
    $data['source_id'] = $entry->id;
    $data['body'] = 'Comment on your entry for "' .$entry->project()->name. '" Contest';
    $data['subject'] = 'Comment on your entry for "' .$entry->project()->name. '" Contest';
    $comment->logClassMessage(Comment::$_LOG_TYPES['comment_to_designer'], json_encode(array('contest_id' => $data['project']->id, 'entry_id' => $entry->id)));
    $this->event('35', $entry->project()->site(), $data);
  }

  public function commentForOwner($entry, $comment)
  {
    $data['user'] = $entry->project()->owner();
    $data['designer'] = $entry->designer();
    $data['entry'] = $entry;
    $data['comment'] = $comment;
    $data['project'] = $entry->project();
    $data['source_id'] = $entry->id;
    $data['body'] = 'Entry comment for your "' .$entry->project()->name. '" Contest';
    $data['subject'] = 'Entry comment for your "' .$entry->project()->name. '" Contest';
    $comment->logClassMessage(Comment::$_LOG_TYPES['comment_to_owner'], json_encode(array('contest_id' => $data['project']->id, 'entry_id' => $entry->id)));
    $this->event('36', $entry->project()->site(), $data);
  }

  public function questionForEmployer($job, $comment, $isAnonymous)
  {
    $data['user'] = $job->owner();
    $data['job'] = $job;
    $data['comment'] = $comment;
    $data['sender'] = $comment->author();
    $num_questions = $job->numberOfQuestions();
    $data['body'] = $num_questions . ' question(s) for your "' . $job->title . '" Project';
    $data['subject'] = $num_questions . ' question(s) for your "' . $job->title . '" Project';
    $data['isAnonymous'] = $isAnonymous;
    $data['source_id'] = $job->id;
    $job->logClassMessage(Job::$_LOG_TYPES['job_clarification_activity'], json_encode( array('job_id' => $data['job']->id, 'sender_id' => $comment->author()->id, 'comment_id'=> $comment->id, 'is_anonymous'=> $isAnonymous) ) );

    //Log the first comment
    if($num_questions == 1)
    {
      $job->logClassMessage(Job::$_LOG_TYPES['job_first_comment'], json_encode( array('job_id' => $data['job']->id, 'sender_id' => $comment->author()->id, 'comment_id'=> $comment->id, 'is_anonymous'=> $isAnonymous) ) );
    }

    $this->event('68', 'freelance', $data, true);
  }

  public function jobClarificationPosted($job, $application)
  {
    $data['user'] = $application->provider();
    $data['job'] = $job;
    $data['sender'] = $job->owner();
    $data['source_id'] = $job->id;
    $data['body'] = 'A new clarification for project '.$job->title.' has been posted';
    $data['subject'] = 'Project Clarification';
    //Log is done outside, before the call, to prevent logs per number of candidates
    $this->event('69', 'freelance', $data);
  }


  public function jobCommentReply($comment, $parent_comment, $job)
  {
    $data['user'] = $parent_comment->author();
    $data['sender'] = $comment->author();
    $data['comment'] = $comment;
    $data['parent_comment'] = $parent_comment;
    $data['job'] = $job;
    $data['source_id'] = $job->id;
    $data['body'] =  $comment->author()->_html->user_name . ' has replied to your question on project "' . $job->title . '"';
    $data['subject'] = $comment->author()->_html->user_name . ' has replied to your question on project "' . $job->title . '"';

    $comment->logClassMessage(Comment::$_LOG_TYPES['comment_reply'], json_encode( array('job_id'=>$job->id, 'parent_id' => $parent_comment->id, 'comment_id' => $comment->id, 'sender_id'=> $comment->author()->id, 'comment_class' => 'job', 'link'=> createFreelanceJobURL($job) )) );
    $this->event('70', 'freelance', $data, true);
  }

  public function filesUploaded($file)
  {
    $entry = $file->source()->entry();
    $data['user'] = $entry->project()->owner();
    $data['prize_rank'] = $entry->rank();
    $data['project'] = $entry->project();
    $data['source_id'] = $entry->project()->id;
    $data['body'] = 'Files uploaded by designer for your "' .$entry->project()->name. '" Contest';
    $data['subject'] = 'Files uploaded by designer for your "' .$entry->project()->name. '" Contest';
    $file->logClassMessage(File::$_LOG_TYPES['wrapup_files_uploaded'], json_encode(array('contest_id' => $data['project']->id)));
    $this->event('25', $entry->project()->site(), $data);
  }

  public function filesConfirmDesigner($projectWinner)
  {
    $ci = &get_instance();
    $data['user'] = $projectWinner->entry()->designer();
    $data['entry'] = $projectWinner->entry();
    $data['prize_rank'] = $projectWinner->prize_rank;
    $data['project'] = $projectWinner->project();
    $data['source_id'] = $projectWinner->id;
    $data['projectWinner'] = $projectWinner;
    $data['body'] = 'Files Confirmed for your "' .$projectWinner->project()->name. '" Contest';
    $data['subject'] = 'Files Confirmed for your "' .$projectWinner->project()->name. '" Contest';

    $contract_name = time().'.'.$ci->auth_user->id.'.pdf';
    $ci->load->model('file');
    $this->file->read( array('source_id' => $projectWinner->entry()->id, 'type' => $this->file->type('dt-contract')->id) );
    if($this->file->is('confirmed'))
    {
      $ci->load->library('s3');
      $contract = $ci->s3->getObject($projectWinner->entry()->contract()->hashed_name, $projectWinner->entry()->contract()->type()->bucket);
      file_put_contents('./application/tmp/'.$contract_name, $contract);
    }
    else
    {
      copy($this->file->link(), './application/tmp/'.$contract_name);
    }

    $projectWinner->logClassMessage(ProjectWinner::$_LOG_TYPES['wrapup_files_confirmed'], json_encode(array('contest_id' => $data['project']->id, 'entry_id' => $data['entry']->id)));
    $this->event('23', $projectWinner->project()->site(), $data);
    unlink('./application/tmp/'.$contract_name);
  }

  public function filesConfirmOwner($projectWinner)
  {
    $ci = &get_instance();
    $data['user'] = $projectWinner->project()->owner();
    $data['designer'] = $projectWinner->entry()->designer();
    $data['prize_rank'] = $projectWinner->prize_rank;
    $data['project'] = $projectWinner->project();
    $data['source_id'] = $projectWinner->id;
    $data['body'] = 'Files Confirmed for your "' .$projectWinner->project()->name. '" Contest - Final Contract Attached';
    $data['subject'] = 'Files Confirmed for your "' .$projectWinner->project()->name. '" Contest - Final Contract Attached';
    $data['from'] = notification::$_CUSTOM_EMAIL;
    $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
    $data['signature'] = notification::$_CUSTOM_SIGNATURE;
    $data['exclude_footer'] = true;
    $data['exclude_header'] = true;

    $contract_name = time().'.'.$ci->auth_user->id.'.pdf';
    $ci->load->model('file');
    $this->file->read( array('source_id' => $projectWinner->entry()->id, 'type' => $this->file->type('dt-contract')->id) );
    if($this->file->is('confirmed'))
    {
      $ci->load->library('s3');
      $contract = $ci->s3->getObject($projectWinner->entry()->contract()->hashed_name, $projectWinner->entry()->contract()->type()->bucket);
      file_put_contents('./application/tmp/'.$contract_name, $contract);
    }
    else
    {
      copy($this->file->link(), './application/tmp/'.$contract_name);
    }
    $data['attachment'] = './application/tmp/'.$contract_name;

    //Pre-event log is handled in controller, as there are two events which can trigger this

    $this->event('24', $projectWinner->project()->site(), $data);
    unlink('./application/tmp/'.$contract_name);
  }

  public function pitchSubmitted($pitch)
  {
    $data['user'] = $pitch->contest()->owner();
    $data['subject'] = 'A New Pitch Has been Submitted to Your Viral Contest';
    $data['source_id'] = $pitch->contest_id;
    $data['pitch'] = $pitch;
    $data['body'] = 'A new pitch has been submitted to your viral contest';
    if( $pitch->contest()->numberOfPitches('queued') > 1 )
      $data['body'] = $pitch->contest()->numberOfPitches('queued').' new pitches have been submitted to your viral contest';
    $this->event('42', 'viral_contests', $data, true);
  }

  public function entrySubmitted($entry)
  {
    $data['user'] = $entry->contest()->owner();
    $data['subject'] = 'There\'s a New Video Ready for You to Approve!';
    $data['source_id'] = $entry->contest_id;
    $data['entry'] = $entry;
    $data['body'] = 'There\'s a new video ready for you to approve!';
    if( $entry->contest()->numberOfVideos('queued') > 1 )
      $data['body'] = $entry->contest()->numberOfVideos('queued').' new videos ready for you to approve!';
    $this->event('43', 'viral_contests', $data, true);
  }

  public function entryFailed($entry)
  {
    $data['user'] = $entry->user();
    $data['subject'] = 'Your recent video entry failed to upload';
    $data['source_id'] = $entry->contest_id;
    $data['entry'] = $entry;
    $data['body'] = 'Your recent video entry failed to upload';
    $this->event('57', 'viral_contests', $data, true);
  }

  public function pitchReplied($pitch)
  {
    $data['user'] = $pitch->user();
    $data['subject'] = 'You have received new feedback for your pitch: '.$pitch->title;
    $data['source_id'] = $pitch->contest_id;
    $data['pitch'] = $pitch;
    $data['body'] = 'You have received new feedback for your pitch';
    $this->event('44', 'viral_contests', $data, true);
  }

  public function entryApproved($entry)
  {
    $data['user'] = $entry->user();
    $data['subject'] = 'Congratulations, your video '.$entry->title.' has been approved!';
    $data['source_id'] = $entry->contest_id;
    $data['entry'] = $entry;
    $data['body'] = 'Congratulations, your video has been approved!';
    $this->event('45', 'viral_contests', $data, true);
  }

  public function entryDeclined($entry)
  {
    $data['user'] = $entry->user();
    $data['subject'] = 'Status of Your Video Entry';
    $data['source_id'] = $entry->contest_id;
    $data['entry'] = $entry;
    $data['body'] = 'The status of your pending video entry has been updated';
    $this->event('46', 'viral_contests', $data, true);
  }

  public function weeklyViewBonus($entry, $bonus, $points)
  {
    $data['user'] = $entry->user();
    $data['subject'] = 'Congratulations! You\'ve Won the Weekly View Bonus!';
    $data['source_id'] = $entry->contest_id;
    $data['bonus'] = $bonus;
    $data['type'] = 'view';
    $data['points'] = $points;
    $data['entry'] = $entry;
    $data['body'] = 'Congratulations! You\'ve won the Weekly View Bonus and received '.$bonus.' extra points';
    $this->event('47', 'viral_contests', $data, true);
  }

  public function weeklySocialBonus($entry, $bonus, $points)
  {
    $data['user'] = $entry->user();
    $data['subject'] = 'Congratulations! You\'ve Won the Weekly Social Bonus!';
    $data['source_id'] = $entry->contest_id;
    $data['bonus'] = $bonus;
    $data['type'] = 'social';
    $data['points'] = $points;
    $data['entry'] = $entry;
    $data['body'] = 'Congratulations! You\'ve won the Weekly Social Bonus and received '.$bonus.' extra points';
    $this->event('48', 'viral_contests', $data, true);
  }

  public function weeklyFeedbackBonus($entry, $bonus, $points)
  {
    $data['user'] = $entry->user();
    $data['subject'] = 'Congratulations! You\'ve Won the Weekly Feedback Bonus!';
    $data['source_id'] = $entry->contest_id;
    $data['bonus'] = $bonus;
    $data['type'] = 'feedback';
    $data['points'] = $points;
    $data['entry'] = $entry;
    $data['body'] = 'Congratulations! You\'ve won the Weekly Feedback Bonus and received '.$bonus.' extra points';
    $this->event('49', 'viral_contests', $data, true);
  }

  public function paymentReceived($payment)
  {
    $data['user'] = $payment->source()->owner();
    $data['subject'] = 'Payment Received. Thank you!';
    $data['balance'] = $payment->amount;
    $data['paymentMethod'] = $payment->source();
    $data['body'] = 'Payment of '.money($payment->amount).' was received. Thank you!';
    $payment->logClassMessage(Payment::$_LOG_TYPES['payment_success'], json_encode(array('user_id' => $data['user']->id, 'payment_method_id' => $data['paymentMethod']->id)));
    $this->event('9', 'hiretheworld', $data);
  }

  public function paymentFailed($paymentMethod, $balance)
  {
    $data['user'] = $paymentMethod->owner();
    $data['subject'] = 'Payment Failed';
    $data['balance'] = $balance;
    $data['paymentMethod'] = $paymentMethod;
    $data['body'] = 'Payment of '.money($balance).' failed!';
    $paymentMethod->logClassMessage(PaymentMethod::$_LOG_TYPES['payment_failure'], json_encode(array('user_id' => $data['user']->id, 'balance' => $balance)));
    $this->event('21', 'hiretheworld', $data);
  }

  public function paymentMethodMissing($user)
  {
    $ci = &get_instance();

    $data['user'] = $user;
    $data['subject'] = 'Payment Method Missing.';
    $ci->load->model('ledger');
    $data['balance'] = Ledger::userBalance($user->id);
    $data['body'] = 'Please set up your payment method.';
    $user->logClassMessage(HTW_User::$_LOG_TYPES['payment_method_missing']);
    $this->event('4', 'hiretheworld', $data);
  }

  public function savedContestDraft($project)
  {
    $data['user'] = $project->owner();
    $data['project'] = $project;
    $data['source_id'] = $project->id;
    $data['subject'] = 'Saved Contest Draft';
    $data['body'] = 'You have saved '.$project->name.' as a draft.';
    $data['from'] = notification::$_CUSTOM_EMAIL;
    $data['from_name'] = notification::$_CUSTOM_EMAIL_NAME;
    $data['signature'] = notification::$_CUSTOM_SIGNATURE;
    $data['exclude_footer'] = true;
    $data['exclude_header'] = true;
    $data['attachment'] = './application/files/How_to_get_more_Designs.pdf';
    $project->logClassMessage(Project::$_STATUS['Draft']);
    $this->event('51', $project->site(), $data );
  }

  public function savedJobDraft($job)
  {
    $ci = &get_instance();

    if(!empty($job->owner_id) && $this->auth_user->exists())
    {
      $ci->load->model(array('Subscription', 'SystemLog'));

      $this->Subscription->add($job->owner_id, 'Job', SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['first_draft_job']), $job->id, 1, true, Subscription::generateTrigger(1));

      // check to see if there is a first_draft_job log entry before
      // adding another one
      $old_messages = SystemLog::getMatchingObjectKeyMessages('Job', SystemLog::getMessageOffset('Job', Job::$_LOG_TYPES['first_draft_job']), $job->id, false, false);
      if (count($old_messages) == 0)
      {
        $job->logClassMessage(Job::$_LOG_TYPES['first_draft_job']);
      }
    }
  }

  public function adminDelete($job, $user, $toOwner = true)
  {
    $data['user'] = $user;
    $data['job'] = $job;
    $data['subject'] = 'Project Posting Deleted';
    $job->logClassMessage(Job::$_LOG_TYPES['admin_delete']);
    if( $toOwner )
    {
      $data['body'] = 'Your project posting '.$job->title.' violated our guidelines and has been closed.';
      $this->event('52', 'hiretheworld', $data);
    }
    else
    {
      $data['body'] = 'Sorry, a project you applied for: '.$job->title.' has been closed due to violations.';
      $this->event('54', 'hiretheworld', $data);
    }
  }

  public function contestEndedEarly($project, $user)
  {
    $data['user'] = $user;
    $data['project'] = $project;
    $data['source_id'] = $project->id;
    $data['body'] = $project->name.' Has Ended Early';
    $data['subject'] = 'Contest Ended Early';

    //Pre-email log occurs in projects controller as this runs in a loop

    $this->event('53', $project->site(), $data);
  }

  public function jobBidChange($job, $application, $comment)
  {
    $data['user'] = $job->owner();
    $data['job'] = $job;
    $data['comment'] = $comment;
    $data['sender'] = $application->provider();
    $data['source_id'] = $application->id;
    $data['body'] = $application->provider()->displayName(true, false) . '\'s bid for project '.$job->title.' has been changed';
    $data['subject'] = 'Project Bid Change';
    $application->logClassMessage(Contract::$_LOG_TYPES['job_bid_changed'], json_encode(array('job_id' => $data['job']->project_get_project_id())));
    $this->event('58', 'freelance', $data);
  }

  public function applicationRestore($application, $author)
  {
    $data['user'] = $application->provider();
    $data['job'] = $application->job();
    $data['sender'] = $author;
    $data['source_id'] = $application->job()->id;
    $data['body'] = $author->displayName(true, false) . ' has restored your application for project ' . $application->job->title;
    $data['subject'] = 'Application Restored';
    $application->logClassMessage(Contract::$_LOG_TYPES['application_restored'], json_encode(array('job_id' => $data['job']->project_get_project_id())));
    $this->event('59', 'freelance', $data);
  }

  // this function is only for sharing
  public function pickWinner($entry)
  {
    $data['project'] = $entry->project();
    $data['user'] = $entry->project()->owner();
    $data['source_id'] = $entry->project->id;
    $this->event('60', $entry->project()->site(), $data);
  }

  public function requestEscrow($assignment, $amount)
  {
    $amount = money($amount);

    $data['assignment'] = $assignment;
    $data['source_id'] = $assignment->id;
    $data['body'] = "Freelancer has requested an escrow deposit of $amount for contract: " . $assignment->application()->provider_title;
    $data['subject'] = 'Escrow Requested for ' . $assignment->application()->provider_title;
    $data['user'] = $assignment->client();
    $data['requester'] = $assignment->provider();
    $this->event('62', 'freelance', $data);
  }

  public function requestPayment($assignment, $amount)
  {
    $amount = money($amount);

    $data['assignment'] = $assignment;
    $data['source_id'] = $assignment->id;
    $data['body'] = "Freelancer has requested a payment of $amount for contract: " . $assignment->application()->provider_title;
    $data['subject'] = 'Release Funds Requested for ' . $assignment->application()->provider_title;
    $data['user'] = $assignment->client();
    $data['requester'] = $assignment->provider();
    $this->event('63', 'freelance', $data);
  }

  public function acceptEscrow($assignment, $amount)
  {
    $amount = money($amount);

    $data['assignment'] = $assignment;
    $data['source_id'] = $assignment->id;
    $data['body'] = "Employer has approved an escrow request of $amount for contract: " . $assignment->application()->provider_title;
    $data['subject'] = 'Escrow Funded for ' . $assignment->application()->provider_title;
    $data['user'] = $assignment->provider();
    $this->event('64', 'freelance', $data);
  }

  public function acceptPayment($assignment, $amount)
  {
    $amount = money($amount);

    $data['amount'] = $amount;
    $data['assignment'] = $assignment;
    $data['source_id'] = $assignment->id;
    $data['body'] = "Employer has approved a payment request of $amount for contract: " . $assignment->application()->provider_title;
    $data['subject'] = 'Funds released for ' . $assignment->application()->provider_title;
    $data['user'] = $assignment->provider();
    $this->event('65', 'freelance', $data);

    // Log that the user is paid
    $ci = &get_instance();
    $ci->load->model_only('systemlog');
    $user = $this->assignment->provider();
    systemlog::log( $user->logGetGlobalClass(), 0, 'HTW_User', $user->id, htw_user::$_LOG_TYPES['user_got_paid'], json_encode(array('assignment_id'=>$assignment->id,'job_id'=>$assignment->job()->id, 'job_private'=>$assignment->job()->has('sej'), 'job_type'=>$assignment->job()->category()->name)), false, true );
  }

  public function fundEscrow($assignment, $amount)
  {
    $amount = money($amount);

    $data['assignment'] = $assignment;
    $data['source_id'] = $assignment->id;
    $data['body'] = "Employer has funded the escrow account with $amount for contract: " . $assignment->application()->provider_title;
    $data['subject'] = 'Escrow Funded for ' . $assignment->application()->provider_title;
    $data['user'] = $assignment->provider();
    $this->event('66', 'freelance', $data);
  }

  public function fundPayment($assignment, $amount)
  {
    $amount = money($amount);

    $data['assignment'] = $assignment;
    $data['source_id'] = $assignment->id;
    $data['amount'] = $amount;
    $data['body'] = "Employer has made a payment of $amount for contract: " . $assignment->application()->provider_title;
    $data['subject'] = 'Funds released for ' . $assignment->application()->provider_title;
    $data['user'] = $assignment->provider();
    $this->event('67', 'freelance', $data);

    // Log that the user is paid
    $ci = &get_instance();
    $ci->load->model_only('systemlog');
    $user = $this->assignment->provider();
    systemlog::log( $user->logGetGlobalClass(), 0, 'HTW_User', $user->id, htw_user::$_LOG_TYPES['user_got_paid'], json_encode(array('assignment_id'=>$assignment->id,'job_id'=>$assignment->job()->id, 'job_private'=>$assignment->job()->has('sej'), 'job_type'=>$assignment->job()->category()->name)), false, true );
  }

  public function newEntries($project)
  {
    $ci = &get_instance();

    $ci->load->library('bitly');
    $ci->load->helper('twitter_helper');

    $project->logClassMessage(Project::$_LOG_TYPES['new_entries']);
    if($project->numberOfEntries() == 1)
      $project->logClassMessage(Project::$_LOG_TYPES['first_entry']);

    if( !$project->has('see') && !$project->has('nda') )
    {
      //Tweet the entry milestones of the project (100, 150, 200 entries).

      if($project->numberOfEntries() == 100)
      {
        $message = $project->name .' has surpassed 100 entries! '. $this->bitly->shorten(createProjectURL($project)) .' #contests';
        tweet('design', $message);
        tweet('main', $message);
      }
      if($project->numberOfEntries() == 150)
      {
        $message = $project->name .' has surpassed 150 entries! '. $this->bitly->shorten(createProjectURL($project)) .' #contests';
        tweet('design', $message);
        tweet('main', $message);
      }
      if($project->numberOfEntries() == 200)
      {
        $message = $project->name .' has surpassed 200 entries! '. $this->bitly->shorten(createProjectURL($project)) .' #contests';
        tweet('design', $message);
        tweet('main', $message);
      }
    }
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->user_id ) )
    {
      $this->session->set_validationmsg('User is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->user_id ) )
    {
      $this->session->set_validationmsg('Invalid user');
      $valid = false;
    }
    if( !$this->_ov->required( $this->type ) )
    {
      $this->session->set_validationmsg('Type is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->type ) )
    {
      $this->session->set_validationmsg('Invalid type');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero_not_required( $this->source_id ) )
    {
      $this->session->set_validationmsg('Invalid source');
      $valid = false;
    }
    if( !$this->_ov->required( $this->site ) )
    {
      $this->session->set_validationmsg('Site is required');
      $valid = false;
    }
    elseif( !$this->_ov->is_natural_no_zero( $this->site ) )
    {
      $this->session->set_validationmsg('Invalid site');
      $valid = false;
    }
    if( !$this->_ov->required( $this->body ) )
    {
      $this->session->set_validationmsg('Body is required');
      $valid = false;
    }
    elseif( !$this->_ov->max_length( $this->body, 1000 ) )
    {
      $this->session->set_validationmsg('Body cannot exceed max length of 1000');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->deleted ) )
    {
      $this->session->set_validationmsg('Invalid deletion status');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->read ) )
    {
      $this->session->set_validationmsg('Invalid read status');
      $valid = false;
    }
    if( !$this->_ov->is_natural_not_required( $this->sticky ) )
    {
      $this->session->set_validationmsg('Invalid sticky status');
      $valid = false;
    }
    if( !$this->_ov->valid_datetime_not_required( $this->date ) )
    {
      $this->session->set_validationmsg('Invalid date');
      $valid = false;
    }
    return $valid;
  }
}
