<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
/**
 * September 16, 2011 - THIS MODEL IS NOT CURRENTLY USED
 *
 * the feed log model
 *
 * The feed log contains a list of log entries that have been sent to a
 * user.  This is necessary because we don't want to re-send an email
 * to a user if a message had already been sent.  This log is also used
 * to decide when to display rss and dashboard feeds (with the want_rss
 * and want_dashboard flags).  Feed entries can be manually deleted by
 * users.
 *
 * Only original log entries should be sent or shown to users.  This
 * means that if two log entries for the same job exists, only the later
 * entry should be shown.
 *
 * Since the feed log has a foreign key into the system log, and the
 * system log will be rotated periodically, every time an entry is
 * deleted from the system log the corresponding entry in the feed log
 * will also be deleted (because the database is currently set to
 * cascade on delete).
 *
 * @package Application
 * @subpackage Models
 */
class FeedLog extends BaseModel
{
  // db attributes;
  /** @var integer */
  public $id;
  /** @var integer */
  public $user_id;
  /** @var integer */
  public $log_id;
  /** @var integer */
  public $subscription_id;
  /** @var date */
  public $emailed;
  /** @var boolean */
  public $want_rss;
  /** @var boolean */
  public $want_dashboard;

  // Any NON-DB Attribute MUST start with _

  /** @var string table name */
  public $_table;

  /**
   * standard constructor
   */
  public function __construct()
  {
    parent::__construct();
    $this->_table = 'feed_log';
  }

  /**
   * get a list of queued emails
   */

}
