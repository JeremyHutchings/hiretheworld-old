<?
  // work-around polluted namespace
  if (isset($data) && (!is_array($data)))
  {
    $data = array();
  }

  $project_date = (empty($project->start_date)) ? dbtime() : $project->start_date;
?>

<? // PAGE HEADER ?>
<div id="page-header" itemscope="itemscope" itemtype="http://schema.org/Event">
  <? // HIDDEN FIELDS ?>
  <input type="hidden" name="page_number" id="page_number" value="<?= isset($page_number)? $page_number : '1'?>" />
  <input type="hidden" name="project_id" value="<?= $project->id ?>" />
  <input type="hidden" name="is_blind" id="is_blind" value="<?= ($project->has('ps') && (!$project->ended())) ? 1 : 0 ?>" />
  <input type="hidden" name="entry_count" id="entry_count" value="<?= $project->numberOfEntries() ?>" />
  <?
    if( $project->status('Moderation') ) {
      echo '<input type="hidden" id="in_moderation" value="true" />';
      echo '<input type="hidden" id="verification_number" value="'.$project->owner()->address()->phone_number.'" />';
    }
  ?>
  <? if( $page == 'entries' ): ?>
    <input type="hidden" id="uri" value="project/<?= url_title($project->name) .'/'. $project->id ?>" />
  <? elseif( $page == 'rating' ): ?>
    <input type="hidden" id="uri" value="entries/rate/<?= $project->id ?>" />
    <?= form_hidden('owner_is_rating', '1') ?>
  <? elseif( $page == 'designer' ): ?>
    <input type="hidden" name="designer_id" value="<?= $user_id ?>" />
  <? endif ?>

  <? // PROJECT MICRODATA  ?>
  <meta itemprop="startDate" content="<?= $project->start_date ?>"/>
  <meta itemprop="endDate"   content="<?= date_format(date_add(date_create($project->start_date), date_interval_create_from_date_string($project->length.' days')), 'Y-m-d H:i:s') ?>"/>
  <meta itemprop="duration"  content="<?= $project->length?>"/>

  <? // Show project status bar and toolbar only for contest owners, contest winners and for open projects ?>
  <? // For other users on closed projects show marketing banner ?>
  <? if( $project->winnersSelected() and !$this->auth_user->owns($project) and !$this->auth_user->wins($project) and $page != 'entries' ): ?>
    <?  $this->load->view('projects/mkt_banner') ?>
  <? else: ?>

    <? // HELD BY, LAST RATED, HEALH STATUS ?>
    <div class="row">
      <div class="span first">Held by:
        <span itemprop="performers" itemscope="itemscope" itemType="http://schema.org/Person">
          <a itemprop="url" rel="author" href="<?= profileLink($project->owner()) ?>">
            <strong itemprop="name"><?= $project->owner()->_html->displayName() ?></strong></a>
        </span>
      </div>
      <?
        $health = $project->healthiness();
        if ((diff('now', $project->start_date)->days <= 2) && ($project->numberOfEntries() <= 20))
        {
          $health_color = 'info';
          $text_color = 'info';
          $health_text = 'AWAITING ENTRIES';
          if( $this->auth_user->owns($project) )
          {
            $health_title = 'Having a healthy contest attracts more designers.
            The health status of your contest is based on your
            engagement with the designers involved.
            A contest is considered healthy if it has comments and designs are
            rated frequently.';
          }
          else
          {
            $health_title = 'Health status of a contest is calculated based on
            a contest holder\'s engagement with the designers. I\'s too early
            to calculate this now, come back later.';
          }

          $health_active = false;
        }
        elseif( $health > 50 )
        {
          $health_color = 'success';
          $text_color = 'success';
          $health_text = 'HEALTHY';

          if( $this->auth_user->owns($project) )
          {
            $health_title = 'You\'ve been checking on your contest frequently,
            and have been providing regular feedback for your designers.
            Awesome job! You\'re on track for a great design!';
          }
          else
          {
            $health_title = 'This contest holder is super active, helping to make this contest more successful.';
          }

          $health_active = true;
        }
        elseif ($health > 40)
        {
          $health_color = 'warning';
          $text_color = 'warning';
          $health_text = 'NEEDS ATTENTION';
          if( $this->auth_user->owns($project) )
          {
            $health_title = 'A healthy contest encourages designers to submit
            more and better designs. You can improve the health of your contest
            by providing feedback and rating your designs more often.';
          }
          else
          {
            $health_title = 'The contest holder is taking a breather, hopefully they\'ll be back shortly.';
          }

          $health_active = true;
        }
        else
        {
          $health_color = 'important';
          $text_color = 'error';
          $health_text = 'UNHEALTHY';
          if( $this->auth_user->owns($project) )
          {
            $health_title = 'The more you put in, the more you get out.
            A healthy contest encourages designers to submit
            more and better designs. You can improve the health of your contest
            by providing feedback and rating your designs more often.';
          }
          else
          {
            $health_title = 'The contest holder isn\'t very active.';
          }

          $health_active = true;
        }
      ?>
      <div class="span">
        Last rated:
        <strong class="text-<?= $text_color ?> bold">
          <? if( is_null($project->last_rated) ): ?>
            Not rated yet
          <? else: ?>
             <abbr class="timeago" title="<?=$project->last_rated ?>"></abbr>
          <? endif?>
        </strong>
      </div>
      <div class="span label health label-<?= $health_color ?>" title="<?= $health_title ?>">
        <?= $health_text ?>
      </div>
    </div>
    <?= form_hidden('health', $health); ?>

    <? // STATUS BAR AND ACTIONS ?>
    <!-- <div id="status-bar" class="frame toolbar grey span"> -->
      <ul class="nav nav-tabs space-above">
        <? if( $this->auth_user->owns($project) ): ?>
          <li class="first">
            <a href="#add-winner" id="add-winner-link" class="action-link">
              <?
                $budgetType = (object) $project->budgetType();
              ?>
              <? if( $budgetType->code == 'Pro' ): ?>
                <img class="pro" src="<?= site_url('application/images/elite-badge.png') ?>" alt="Elite Project">
              <? elseif( $budgetType->code == 'Standard'): ?>
                <img class="pro" src="<?= site_url('application/images/pro-badge.png') ?>" alt="Professional Project">
              <? else: ?>
                <img class="pro" src="<?= site_url('application/images/budget-badge.png') ?>" alt="Budget Project">
              <? endif ?>
              <i class="icon-sort-down icon-large pull-right"></i>
              <br class="clearFix" />
              <span class="action-word">ADD WINNER</span>
            </a>
          </li>
          <li>
            <a href="#extend" id="add-time-link" class="action-link">
              <? if ( $project->status('Moderation') ): ?>
                <span class="large"><?= $project->length ?> days</span>
                <i class="icon-sort-down icon-large pull-right"></i>
                <br class="clearFix" />
                <span class="space-right">Remaining</span>
              <? elseif( $project->ended() ): ?>
                <span class="large"><?= dateShort($project->end_date()) ?></span>
                <i class="icon-sort-down icon-large pull-right"></i>
                <br class="clearFix" />
                Ended</span>
              <? else: ?>
                <span class="large"><?= $project->remainingTime('short') ?></span>
                <i class="icon-sort-down icon-large pull-right"></i>
                <br class="clearFix" />
                <span class="space-right">Remaining</span>
              <? endif ?>
              <? if( $project->extended ): ?>
                <span class="text-info">EXTENDED</span>
              <? else: ?>
                <span class="action-word">ADD TIME</span>
              <? endif ?>
            </a>
          </li>
          <li>
            <a href="#get-more-entries" id="add-prizes-link" class="action-link">
              <span class="large"><?= $project->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?> Entries</span>
              <i class="icon-sort-down icon-large pull-right"></i>
              <br class="clearFix" />
              <span class="action-word">MORE &amp; BETTER ENTRIES</span>
            </a>
          </li>
          <li>
            <? $hon_unlocked = $project->isHoNUnlocked() ?>
            <a href="#ask-dj" id="ask-dj-link" class="<?= $hon_unlocked ? 'action-link' : 'no-action' ?>">
              <span class="large">Design Jury</span>
              <? if( $hon_unlocked ): ?>
                <i class="icon-sort-down icon-large pull-right"></i>
              <? endif ?>
              <br />
              <? if( $hon_unlocked ): ?>
               <span class="action-word">FREE MARKET RESEARCH</spam>
              <? else: ?>
                Need <?= Project::$_HOT_OR_NOT_ENTRY_THRESHOLD - $project->numberOfEntries(null, array('dt_entries.deleted'=>0, 'dt_entries.withdrawn'=> 0)) ?> more entries
              <? endif ?>
            </a>
          </li>
          <? if( !$project->has('see') && !$project->has('nda') ): ?>
            <li>
              <a href="#share" id="social-sharing-link" class="action-link">
                <span class="large">Share</span>
                <img src="<?= site_url('application/images/design-jury-social-icons.png') ?>" class="dj-social-icons" />
                <i class="icon-sort-down icon-large pull-right"></i>
                <br />
                <span class="action-word">SHARE WITH YOUR FRIENDS</span>
              </a>
            </li>
          <? endif ?>
          <li class="last">
            <a href="#settings" id="change-settings-link" class="action-link">
              <span class="large">Settings</span>
              <i class="icon-sort-down icon-large pull-right"></i>
              <br />
              <span class="action-word">PRIVACY &amp; MORE</span>
            </a>
          </li>
        <? else: ?>
          <li class="first">
            <a href="#" class="no-action">
              <? if( $this->auth_user->isProvider() ): ?>
                <span class="large"><?= money( $project->combinedPrizeAmounts() - $project->tourneyCharge(), true ) ?></span>
                <br class="clearFix" />
                <span class="space-right">Prize</span>
                <? if( $project->numberOfPrizes() > 1 ): ?>
                  <?
                    $prize_title = '';
                    $index = 1;
                    foreach( $project->prizes() as $prize )
                    {
                      $prize_title .= ordinal($index).' place : '.money($prize->amount - $project->tourneyCharge($index), true).'<br />';
                      $index++;
                    }
                  ?>
                  <span class="action-word" id="more-prizes" title="<?= $prize_title ?>">MORE PRIZES</span>
                <? endif ?>
              <? else: ?>
                <?
                  $budgetType = (object) $project->budgetType();
                ?>
                <? if( $budgetType->code == 'Pro' ): ?>
                  <img class="pro" src="<?= site_url('application/images/elite-badge.png') ?>" alt="Elite Project">
                <? elseif( $budgetType->code == 'Standard'): ?>
                  <img class="pro" src="<?= site_url('application/images/pro-badge.png') ?>" alt="Professional Project">
                <? else: ?>
                  <img class="pro" src="<?= site_url('application/images/budget-badge.png') ?>" alt="Budget Project">
                <? endif ?>
                <br class="clearFix" />
                Package
              <? endif ?>
            </a>
          </li>
          <li>
            <a href="#"class="no-action">
              <? if( $project->ended() ): ?>
                <span class="large"><?= dateShort($project->end_date()) ?></span>
                <br class="clearFix" />
                Ended</span>
              <? else: ?>
                <span class="large"><?= $project->remainingTime('short') ?></span>
                <br class="clearFix" />
                <span class="space-right">Remaining</span>
              <? endif ?>
              <? if( $project->extended ): ?>
                <span class="text-info">EXTENDED</span>
              <? endif ?>
            </a>
          </li>
          <li>
            <a href="#" class="no-action">
              <span class="large"><?= $project->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?> Entries</span>
              <br class="clearFix" />
            </a>
          </li>
          <? if( !$project->has('see') && !$project->has('nda') ): ?>
            <li>
              <a href="#share" id="social-sharing-link" class="action-link">
                <span class="large">Share</span>
                <img src="<?= site_url('application/images/design-jury-social-icons.png') ?>" class="dj-social-icons" />
                <i class="icon-sort-down icon-large pull-right"></i>
                <br />
                <span class="action-word">SHARE WITH YOUR FRIENDS</span>
              </a>
            </li>
          <? endif ?>
          <li class="last">
            <a href="#stats" id="show-stats-link" class="action-link">
              <span class="large">Statistics</span>
              <i class="icon-sort-down icon-large pull-right"></i>
              <br />
              <span class="action-word">CONTEST STATISTICS</span>
            </a>
          </li>
        <? endif ?>
      </ul>
    <!-- </div> -->
    <? if( $this->auth_user->owns($project) ): ?>
      <div id="paypal-form-holder" class="hide"></div>
    <? endif ?>
    <div class="tab-content">
      <span class="hide" id="pmid"><?= $this->auth_user->primaryPaymentMethod() === false ? '' : $this->auth_user->primaryPaymentMethod()->id ?></span>
      <? if( $this->auth_user->owns($project) ): ?>
        <div class="tab-pane fade" id="add-winner">
          <div class="row">
            <div class="offset2 span">
              <h5 class="text-center">
                Every additional winner you award a prize to allows you to own an additional <?= $project->projectType()->name ?>
              </h5>
            </div>
          </div>
          <?
            $budgetType = (object) $project->budgetType();
            $min_prize = round($project->projectType()->minimum_price * $budgetType->prize_multiplier);
          ?>
          <? foreach( $project->prizes() as $key => $prize ): ?>
            <? if( $prize->amount >= $min_prize ): ?>
              <div class="row prize-row">
                <div class="span offset2 text-right">
                  <label class="upgrade-label"><?= ordinal($key+1) ?> prize</label>
                </div>
                <input type="text" disabled="disabled" value="<?= $prize->amount ?>" class="span1 prize-input" />
              </div>
            <? else: ?>
              <input type="hidden" value="<?= $prize->amount ?>" class="prize-input bonus-prize-input" />
            <? endif ?>
          <? endforeach ?>
          <div class="row">
            <div class="span offset2 pull-up">
              <a href="#" id="add-prize-link"><strong>Add Prize</strong></a>
            </div>
            <div class="span pull-right upgrade-totals hide">
              <div class="row">
                <div class="span">
                  <strong>Total Upgrade Price</strong>
                </div>
              </div>
              <div class="row">
                <div class="span upgrade-price">
                    <p class="total-amount">$0.00</p>
                  <div class="row">
                    <small class="span subtotal-amount">Subtotal: $0.00</small>
                  </div>
                  <div class="row">
                    <small class="span tax-amount hide">Tax: $0.00</small>
                  </div>
                </div>
              </div>
              <div class="row">
                <? if( $project->owner()->hasverifiedPaymentMethod() ): ?>
                  <div class="span">
                    <a href="<?= site_url('designtourney/projects/pay/'.$project->id.'/credit card/features') ?>" class="btn btn-primary btn-large upgrade-button">Upgrade</a>
                  </div>
                  <div class="span">
                    <small class="text-right">Use card on file:<br /> ****<?= $project->owner()->primaryPaymentMethod()->identifier ?><a href="<?= site_url('financials/payments') ?>">&nbsp;&nbsp;change</a></small>
                  </div>
                <? else: ?>
                  <a href="#" class="btn btn-primary btn-large paypal-button">Pay with PayPal</a>
                  <small><a href="<?= site_url('financials/payments') ?>">Add a credit card</a></small>
                <? endif ?>
              </div>
            </div>
          </div>
          <hr />
        </div>
        <div class="tab-pane fade" id="extend">
          <div class="row">
            <div class="offset2 span">
              <h5 class="text-center">
                Add more time to get more designs
              </h5>
            </div>
          </div>
          <div class="row">
            <div class="span offset2 space-above">
              <label class="checkbox">
                <input type="checkbox" name="extend" <?= $project->extended ? 'checked="checked" disabled="disabled"' : '' ?> /><strong>Add 5 Days ( <?= $project->extended ? 'Extended' : money( project::$_EXTENSION_FEE ) ?> )</strong>
              </label>
              Note: Only one 5-day extension is allowed per contest.
            </div>
            <? if( !$project->ended() ): ?>
              <div class="span8 offset2">
                  <hr />
              </div>
              <div class="span offset2 space-above">
                <strong>
                  <a href="<?= site_url('designtourney/projects/closeContest/'.$project->id) ?>" id="end-contest-early">End Contest Early</a> (Clicking on this link will end your contest now)
                </strong>
                <br />
                Have you already found your perfect design? If you want to award<br /> a winner and download the original files now, select this option.
              </div>
            <? endif ?>
            <div class="span pull-right upgrade-totals hide">
              <div class="row">
                <div class="span">
                  <strong>Total Upgrade Price</strong>
                </div>
              </div>
              <div class="row">
                <div class="span upgrade-price">
                    <p class="total-amount">$0.00</p>
                  <div class="row">
                    <small class="span subtotal-amount">Subtotal: $0.00</small>
                  </div>
                  <div class="row">
                    <small class="span tax-amount hide">Tax: $0.00</small>
                  </div>
                </div>
              </div>
              <div class="row">
                <? if( $project->owner()->hasverifiedPaymentMethod() ): ?>
                  <div class="span">
                    <a href="<?= site_url('designtourney/projects/pay/'.$project->id.'/credit card/features') ?>" class="btn btn-primary btn-large upgrade-button">Upgrade</a>
                  </div>
                  <div class="span">
                    <small class="text-right">Use card on file:<br /> ****<?= $project->owner()->primaryPaymentMethod()->identifier ?><a href="<?= site_url('financials/payments') ?>">&nbsp;&nbsp;change</a></small>
                  </div>
                <? else: ?>
                  <a href="#" class="btn btn-primary btn-large paypal-button">Pay with PayPal</a>
                  <small><a href="<?= site_url('financials/payments') ?>">Add a credit card</a></small>
                <? endif ?>
              </div>
            </div>
          </div>
          <hr />
        </div>
        <div class="tab-pane fade" id="get-more-entries">
          <div class="row">
            <div class="offset2 span">
              <h5 class="text-center">
                Upgrade your contest to get even more entries
              </h5>
            </div>
          </div>
          <div class="row">
            <div class="span offset2 space-above">
              <label class="checkbox">
                <? $feature = BaseProject::getFeatureObj('hl', $project_date) ?>
                <input type="checkbox" class="feature-checkbox" name="highlight" value="<?= ($feature) ? $feature->id : 0 ?>" <?= $project->has('hl') ? 'checked="checked" disabled="disabled"' : '' ?> /><strong>Highlight ( <?= $project->has('hl') ? 'Highlighted' : '$19' ?> )</strong>
              </label>
              Need to stand out? This option highlights your contest to our community.<br />
              (20% more entries on average)
            </div>
            <div class="span offset2 space-above">
              <label class="checkbox">
                <? $feature = BaseProject::getFeatureObj('f', $project_date) ?>
                <input type="checkbox" class="feature-checkbox" name="feature" value="<?= ($feature) ? $feature->id : 0 ?>" <?= $project->has('f') ? 'checked="checked" disabled="disabled"' : '' ?> /><strong>Feature ( <?= $project->has('f') ? 'Featured' : '$29' ?> )</strong>
              </label>
              Want to be on top? Featured contests appear at the top of all contest lists<br />
              (30% more entries on average)
            </div>
            <div class="span offset2 space-above">
              <label class="checkbox">
                <? $feature = BaseProject::getFeatureObj('ptd', $project_date) ?>
                <input type="checkbox" class="feature-checkbox" name="email-designers" value="<?= ($feature) ? $feature->id : 0 ?>" <?= $project->has('ptd') ? 'checked="checked" disabled="disabled"' : '' ?> /><strong>Email Elite Designers ( <?= $project->has('ptd') ? 'Email Sent' : '$99' ?> )</strong>
              </label>
              Want quality over quantity? This option will send a private email to our top<br />
              performing designers requesting them to specifically work on your contest.<br />
              (50% more elite designers per contest on average)
            </div>
            <div class="span offset2 space-above">
              <label class="checkbox">
                <? $feature = BaseProject::getFeatureObj('tp', $project_date) ?>
                <input type="checkbox" class="feature-checkbox" name="twitter-announcement" value="<?= ($feature) ? $feature->id : 0 ?>" <?= $project->has('tp') ? 'checked="checked" disabled="disabled"' : '' ?> /><strong>Twitter Announcement ( <?= $project->has('tp') ? 'Tweeted' : '$15' ?> )</strong>
              </label>
              Want a louder voice? Select this option to put a promotional message out on<br />
              HiretheWorld's main Twitter feed. (followed by our design community)
            </div>
            <div class="span offset2 space-above">
              <?
              $num_of_bonus_prizes = 0;
                foreach( $project->prizes() as $prize )
                {
                  if( $prize->amount < $min_prize )
                    $num_of_bonus_prizes++;
                }
              ?>
              <label>
                <strong>Bonus Prizes</strong>
              </label>
              Not everyone can win a contest, but you can reward the runner ups! Buy bonus<br /> prizes to
              encourage more designers to participate in your contest and to reward <br />individual designers
              for all their hard work. (Note: Bonus prizes do not allow you<br />to own artwork, you need to
              "Add Winners" to own the rights to individual designs)
              <label class="space-above">
                Number of Bonus Prizes&nbsp;
                <select name="bonus-prizes" class="span3">
                  <? for( $i = 0; $i <= 10; $i++ ): ?>
                    <option value="<?= $i ?>" <?= ( $i > 0 && $i <= $num_of_bonus_prizes )? 'disabled="disabled"' : '' ?>><?= $i == 0 ? 'Select one ...' : $i ?><?= ( $i > 0 && $i <= $num_of_bonus_prizes )? '( already added )' : '' ?></option>
                  <? endfor ?>
                </select> ( $50 each )
              </label>
            </div>

            <div class="span pull-right upgrade-totals hide">
              <div class="row">
                <div class="span">
                  <strong>Total Upgrade Price</strong>
                </div>
              </div>
              <div class="row">
                <div class="span upgrade-price">
                    <p class="total-amount">$0.00</p>
                  <div class="row">
                    <small class="span subtotal-amount">Subtotal: $0.00</small>
                  </div>
                  <div class="row">
                    <small class="span tax-amount hide">Tax: $0.00</small>
                  </div>
                </div>
              </div>
              <div class="row">
                <? if( $project->owner()->hasverifiedPaymentMethod() ): ?>
                  <div class="span">
                    <a href="<?= site_url('designtourney/projects/pay/'.$project->id.'/credit card/features') ?>" class="btn btn-primary btn-large upgrade-button">Upgrade</a>
                  </div>
                  <div class="span">
                    <small class="text-right">Use card on file:<br /> ****<?= $project->owner()->primaryPaymentMethod()->identifier ?><a href="<?= site_url('financials/payments') ?>">&nbsp;&nbsp;change</a></small>
                  </div>
                <? else: ?>
                  <a href="#" class="btn btn-primary btn-large paypal-button">Pay with PayPal</a>
                  <small><a href="<?= site_url('financials/payments') ?>">Add a credit card</a></small>
                <? endif ?>
              </div>
            </div>
          </div>
          <hr />
        </div>
        <? if( $project->isHoNUnlocked() ): ?>
          <div class="tab-pane fade" id="ask-dj">
            <div class="row">
              <div class="offset1 span">
                <h5 class="text-center">
                  Use Design Jury for Free market research by getting feedback from your friends and colleagues <small><a href="#" id="hide-tutorial">hide tutorial</a></small>
                </h5>
              </div>
            </div>
            <div class="row">
              <div class="span" id="dj-tutorial">
                <img src="<?= site_url('application/images/projects/dj-tutorial.png') ?>" alt="Design Jury Tutorial" />
              </div>
            </div>
            <div class="row">
              <div class="span offset1 space-above">
                <label>
                  <strong>
                    1. I only want my friends to rate entries that I've rated&nbsp;
                  </strong>
                  <?
                    $entry_conditions['dt_entries.deleted'] = 0;
                    $entry_conditions['dt_entries.withdrawn'] = 0;
                  ?>
                  <select name="dj-rating">
                      <option value="5" <?= $project->hot_or_not_entry_rating == 5 ? 'selected="selected"' : '' ?> <?= $project->numberOfEntries(5, $entry_conditions, true) <= 0 ? 'disabled="disabled"' : '' ?>>5 stars</option>
                      <option value="4" <?= $project->hot_or_not_entry_rating == 4 ? 'selected="selected"' : '' ?> <?= $project->numberOfEntries(4, $entry_conditions, true) <= 0 ? 'disabled="disabled"' : '' ?>>4 stars &amp; above</option>
                      <option value="3" <?= $project->hot_or_not_entry_rating == 3 ? 'selected="selected"' : '' ?> <?= $project->numberOfEntries(3, $entry_conditions, true) <= 0 ? 'disabled="disabled"' : '' ?>>3 stars &amp; above</option>
                      <option value="2" <?= $project->hot_or_not_entry_rating == 2 ? 'selected="selected"' : '' ?> <?= $project->numberOfEntries(2, $entry_conditions, true) <= 0 ? 'disabled="disabled"' : '' ?>>2 stars &amp; above</option>
                      <option value="1" <?= $project->hot_or_not_entry_rating == 1 ? 'selected="selected"' : '' ?> <?= $project->numberOfEntries(1, $entry_conditions, true) <= 0 ? 'disabled="disabled"' : '' ?>>1 star &amp; above</option>
                      <option value="0" <?= $project->hot_or_not_entry_rating == 0 ? 'selected="selected"' : '' ?>>All entries</option>
                  </select>
                </label>
              </div>
              <div class="span offset1 space-above">
                <label>
                  <strong>
                    2. Take this special URL and share it with your friends and colleagues:
                  </strong>
                </label>
                <? if( !empty($project->code) )
                  {
                    $data['assets']['share_ref'] = 'hot-or-not-page';
                    $data['assets']['share_link'] = hot_or_not_share( $project, $project->code );
                  }
                  else
                  {
                    $data['assets']['share_link'] = '';
                    $data['assets']['share_ref'] = '';
                  }
                ?>
                <input type="text" readonly="true" id="share_link" name="share_link" value="<?= $data['assets']['share_link'] ?>" class="span10" />
              </div>
              <div class="span offset1">
                <label>
                  <strong>
                    or one click share!
                  </strong>
                </label>
                <?
                  if( !empty($page) and $page == 'entries' )
                    $this->session->set_userdata('social_ref', 'single-entry');
                  else
                    $this->session->set_userdata('social_ref', 'contest-gallery');
                  $this->load->view('includes/social-widgets/social-widget-vert-v2', $data);
                ?>
              </div>
            </div>
            <hr />
          </div>
        <? endif ?>
      <? endif ?>
      <? if( !$project->has('see') && !$project->has('nda') ): ?>
        <div class="tab-pane fade" id="share">
          <div class="row">
            <div class="offset1 span">
              <h5 class="text-center">
                <? if( $this->auth_user->owns($project) ): ?>
                  Share your contest with your network of friends and followers and get more entries!
                <? else: ?>
                  Share this contest with your friends and followers to promote your work!
                <? endif ?>
              </h5>
            </div>
          </div>
          <div class="row">
            <div class="span offset1 space-above">
              <?
                if( !empty($page) and $page == 'entries' )
                {
                  $data['assets']['share_ref'] = 'single-entry';
                  $data['assets']['share_link'] = share_url( $entry );
                }
                else
                {
                  $data['assets']['share_ref'] = 'contest-gallery';
                  $data['assets']['share_link'] = share_url( $project );
                }
                $this->load->view('includes/social-widgets/social-widget-vert-v2', $data);
              ?>
            </div>
          </div>
          <hr />
        </div>
      <? endif ?>
      <? if( $this->auth_user->owns($project) ): ?>
        <div class="tab-pane fade" id="settings">
          <div class="row">
            <div class="offset2 span">
              <h5 class="text-center">
                Adjust your contest's settings:
              </h5>
            </div>
          </div>
          <div class="row">
            <div class="span offset2 space-above">
              <label class="checkbox">
                <? $feature = BaseProject::getFeatureObj('ps', $project_date) ?>
                <input type="checkbox" class="feature-checkbox" name="blind" value="<?= ($feature) ? $feature->id : 0 ?>" <?= $project->has('ps') ? 'checked="checked" disabled="disabled"' : '' ?> /><strong>Make Contest Blind ( <?= $project->has('ps') ? 'Your contest is blind' : '$49' ?> )</strong>
              </label>
              In a Blind contest, a designer can only see their own entries, not those of other designers.<br />
              This can help give you more original designs.
            </div>
            <div class="span offset2 space-above">
              <label class="checkbox">
                <? $feature = BaseProject::getFeatureObj('nda', $project_date) ?>
                <input type="checkbox" class="feature-checkbox" name="private" value="<?= ($feature) ? $feature->id : 0 ?>" <?= $project->has('nda') || $project->has('see') ? 'checked="checked" disabled="disabled"' : '' ?> /><strong>Make Contest Private ( <?= $project->has('nda') || $project->has('see') ? 'Your contest is private' : '$49' ?> )</strong>
              </label>
              Need to keep things quiet? Private contests are not used in <br />
              HiretheWorld's marketing material and are kept out of search engines<br />
              like Google or Bing. Every designer in the contest must sign a<br />
              non-disclosure agreement prior to viewing your project details.
            </div>
            <div class="span pull-right upgrade-totals hide">
              <div class="row">
                <div class="span">
                  <strong>Total Upgrade Price</strong>
                </div>
              </div>
              <div class="row">
                <div class="span upgrade-price">
                    <p class="total-amount">$0.00</p>
                  <div class="row">
                    <small class="span subtotal-amount">Subtotal: $0.00</small>
                  </div>
                  <div class="row">
                    <small class="span tax-amount hide">Tax: $0.00</small>
                  </div>
                </div>
              </div>
              <div class="row">
                <? if( $project->owner()->hasverifiedPaymentMethod() ): ?>
                  <div class="span">
                    <a href="<?= site_url('designtourney/projects/pay/'.$project->id.'/credit card/features') ?>" class="btn btn-primary btn-large upgrade-button">Upgrade</a>
                  </div>
                  <div class="span">
                    <small class="text-right">Use card on file:<br /> ****<?= $project->owner()->primaryPaymentMethod()->identifier ?><a href="<?= site_url('financials/payments') ?>">&nbsp;&nbsp;change</a></small>
                  </div>
                <? else: ?>
                  <a href="#" class="btn btn-primary btn-large paypal-button">Pay with PayPal</a>
                  <small><a href="<?= site_url('financials/payments') ?>">Add a credit card</a></small>
                <? endif ?>
              </div>
            </div>
          </div>
          <hr />
        </div>
      <? else: ?>
        <div class="tab-pane fade" id="stats">
          <div class="row">
            <div class="offset2 span">
              <h5 class="text-center">
                Contest Statistics
              </h5>
            </div>
          </div>
          <? get_instance()->load->view('designtourney/projects/statistics.php'); ?>
          <hr />
        </div>
      <? endif ?>
    </div>
    <div class="row">
      <div class="pull-right span">
        <a href="#" id="read-brief"><strong>Read Design Brief <i class="icon-caret-down"></i></strong></a>
      </div>
    </div>
  <? endif ?>
</div>
<? if ( ($project->numberOfEntries() > 0 && isset($rating) && !( $rating == 'yes' || $rating == 1 ) )
    && (
      $this->auth_user->owns($project)
      ||
      ($project->winnersSelected() && $this->auth_user->wins($project))
    )
  ): ?>
  <div class="row">
    <span class="hide" id="entries-order"><?= $order ?></span>
    <div class="span9" id="order-filter-links">
      <a href="<?= createProjectUrl($project) ?>?order=rating" class="nav-link <?= $order == 'rating'? 'active' : '' ?>">Highest Rated</a>
      <a href="<?= createProjectUrl($project) ?>?order=unrated" class="nav-link <?= $order == 'unrated' || $order == 'number'? 'active' : '' ?>">
        Unrated
      </a>
      <? if( $project->numberOfEntries('unrated', array('dt_entries.deleted'=>0, 'dt_entries.withdrawn'=>0)) > 0 ): ?>
        <span class="badge badge-info unrated"><?= $project->numberOfEntries('unrated', array('dt_entries.deleted'=>0, 'dt_entries.withdrawn'=>0)) ?></span>
      <? endif ?>
      <a href="<?= createProjectUrl($project) ?>?order=newest" class="nav-link <?= $order == 'newest'? 'active' : '' ?>">Recently Added</a>
      <? if( $project->isHoNUnlocked() ): ?>
        <a href="<?= createProjectUrl($project) ?>?order=dj" class="nav-link <?= $order == 'dj'? 'active' : '' ?>">Design Jury Rating</a>
      <? endif ?>
    </div>
  </div>
<? else: ?>
  <div class="row">
    <div class="span9" id="order-filter-links">
      <a href="<?= createProjectUrl($project) ?>" class="nav-link <?= $page == 'view'? 'active' : '' ?>">All Entries</a>
    </div>
  </div>
<? endif ?>
<? $this->load->view('projects/default-brief'); ?>

