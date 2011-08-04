<? $this->load->view('contests/header') ?>
<?= form_hidden('contest-start-date', $contest->date('start')) ?>
<?= form_hidden('contest-end-date', $contest->date('end')) ?>
<?= form_hidden('analytics-url', site_url('viral-contests/entries/analytics')) ?>
<div class="container prepend-top" id="my-pitches">
  <h2 class="align-left">My Entries</h2>
  <? if ( count($entries) or count($pitches) ): ?>
    <? foreach ( $entries as $entry ): ?>
      <? $entry = $entryObject->load($entry) ?>
      <div class="span-24 portalBlock">
        <?= form_hidden('entry-submit-date', $entry->date('F j, Y')) ?>
        <div class="portalHeader">
          <span class="prepend-half">
            <?= $entry->title ?>
          </span>
          <span class="right small append-1">
            <span class="bold">
              Submitted on
            </span>
            <?= $entry->date() ?>
          </span>
        </div>
        <div class="portalBlurp">
          <div class="span-2">
            <span class="prepend-half">
              <img src="<?= site_url('application/images/entry-'.$entry->status()->name.'.png') ?>" />
            </span>
          </div>
          <div class="span-22 last">
            <?= $entry->status()->message ?><br/>
            <?= $entry->is('rejected') ? $entry->response()->body : '' ?>
            <div class="bold">
              <?= ( !$entry->is('withdrawn') and !empty($entry->reason) ) ? 'Reason: '.$entry->reason : '' ?>
            </div>
          </div>
        </div>
        <div class="portalContent span-24">
          <? if( $entry->is('failed') or $entry->is('processing') ): ?>
            <div class="span-12 append-bottom">
              <img src="<?= $entry->thumbnail() ?>" class="preview" />
            </div>
          <? else: ?>
            <div class="span-12 append-bottom">
              <iframe width="470" height="297" src="//www.youtube.com/embed/<?= $entry->identifier ?>"></iframe>
            </div>
          <? endif ?>
          <div class="span-11 numbers last">
            <div class="span-5">
              <div class="medium">
                Viral Rank: <?= $entry->viralRank() ?>
              </div>
              <div class="prepend-top">
                Client Rating: <img class="" src="/application/images/stars/stars-<?= $entry->rating ?>.png" />
              </div>
            </div>
            <div class="span-3">
              <strong>Views: </strong><?= $entry->numberOfViews() ?>
              <strong>Comments: </strong><?= $entry->numberOfComments() ?>
              <strong>Votes: </strong><?= $entry->numberOfVotes() ?>
            </div>
            <div class="span-3 last">
              <? if ( $entry->is('approved') ): ?>
                <? $url = site_url('viral-contests/contests/entries/'.$entry->contest_id.'#'.$entry->identifier,true) ?>
                <a href="<?= $url ?>" class="action view-contest">View Contest</a>
              <? endif ?>
            </div>
          </div>
          <div class="span-11 prepend-top">
            <div class="small bold">Description:</div>
            <div><?= nl2br($entry->_html->description) ?></div>
          </div>
          <div class="span-11 prepend-top">
            <div class="small bold">Tags:</div>
            <div><?= commaDelimit( $entry->tags(), 'name' ) ?></div>
          </div>
          <? if ( $entry->is('approved') and time_compare( date('Y-m-d H:i:s'), '>', strtotime( $entry->date.' +1 day' ) ) ): ?>
            <div class="span-23 last analytics append-bottom">
              <?= form_hidden('entry_id',$entry->id) ?>
              <div class="total-pts-section section">
                <?= form_hidden('point-type','total') ?>
                <div class="analytics-title span-14">
                  Total Points: <?= $entry->points('total',date('Y-m-d', strtotime($entry->date)),date('Y-m-d')) ?>
                  <a class="action analytics-toggler total-pts" href="#">
                    Toggle Analytics
                  </a>
                </div>
                <div class="span-9 last align-right datepickers hidden">
                  <input type="text" class="datepicker" name="total_points_start" value="<?= date('F j, Y', strtotime($entry->date)) ?>"/>
                  to
                  <input type="text" class="datepicker" name="total_points_end" value="<?= date('F j, Y') ?>"/>
                </div>
                <div class="span-23 last chart-area append-bottom hidden"></div>
              </div>
              <div class="viewership-pts-section section">
                <?= form_hidden('point-type','view') ?>
                <div class="analytics-title span-14">
                  Viewership Points: <?= $entry->points('view',date('Y-m-d', strtotime($entry->date)),date('Y-m-d')) ?>
                  <a class="action analytics-toggler viewership-pts" href="#">
                    Toggle Analytics
                  </a>
                </div>
                <div class="span-9 last align-right datepickers hidden">
                  <input type="text" class="datepicker" name="total_points_start" value="<?= date('F j, Y', strtotime($entry->date)) ?>"/>
                  to
                  <input type="text" class="datepicker" name="total_points_end" value="<?= date('F j, Y') ?>"/>
                </div>
                <div class="span-22 last specific-stats hidden">
                  <?= form_dropdown('sources',$view_sources) ?>
                </div>
                <div class="span-23 last chart-area append-bottom hidden"></div>
              </div>
              <div class="social-pts-section section">
                <?= form_hidden('point-type','social') ?>
                <div class="analytics-title span-14">
                  Social Points: <?= $entry->points('social',date('Y-m-d', strtotime($entry->date)),date('Y-m-d')) ?>
                  <a class="action analytics-toggler viewership-pts" href="#">Toggle Analytics</a>
                </div>
                <div class="span-9 last align-right datepickers hidden">
                  <input type="text" class="datepicker" name="total_points_start" value="<?= date('F j, Y', strtotime($entry->date)) ?>"/>
                  to
                  <input type="text" class="datepicker" name="total_points_end" value="<?= date('F j, Y') ?>"/>
                </div>
                <div class="span-22 last specific-stats hidden">
                  <?= form_dropdown('sources',$social_sources) ?>
                </div>
                <div class="span-23 last chart-area append-bottom hidden"></div>
              </div>
              <div class="feedback-pts-section section">
                <?= form_hidden('point-type','feedback') ?>
                <div class="analytics-title span-14">
                  Feedback Points: <?= $entry->points('feedback',date('Y-m-d', strtotime($entry->date)),date('Y-m-d')) ?>
                  <a class="action analytics-toggler viewership-pts" href="#">
                    Toggle Analytics
                  </a>
                </div>
                <div class="span-9 last align-right datepickers hidden">
                  <input type="text" class="datepicker" name="total_points_start" value="<?= date('F j, Y', strtotime($entry->date)) ?>"/>
                  to
                  <input type="text" class="datepicker" name="total_points_end" value="<?= date('F j, Y') ?>"/>
                </div>
                <div class="span-22 last specific-stats hidden">
                  <?= form_dropdown('sources',$feedback_sources) ?>
                </div>
                <div class="span-23 last chart-area append-bottom hidden"></div>
              </div>
              <div class="bonus-pts-section section">
                <?= form_hidden('point-type','client_bonus') ?>
                <div class="analytics-title span-14">
                  Geographic View Bonus Points: <?= $entry->points('client_bonus',date('Y-m-d', strtotime($entry->date)),date('Y-m-d')) ?>
                  <a class="action analytics-toggler viewership-pts" href="#">
                    Toggle Analytics
                  </a>
                </div>
                <div class="span-9 last align-right datepickers hidden">
                  <input type="text" class="datepicker" name="total_points_start" value="<?= date('F j, Y', strtotime($entry->date)) ?>"/>
                  to
                  <input type="text" class="datepicker" name="total_points_end" value="<?= date('F j, Y') ?>"/>
                </div>
                <div class="span-23 last chart-area append-bottom hidden"></div>
              </div>
            </div>
          <? endif ?>
          <? if (!$entry->is('withdrawn') and !$entry->is('approved')): ?>
            <div class="span-23 listFilter">
              <a href="#" class="current withdraw_button">Withdraw Entry</a>
            </div>
            <div class="span-24 listFilter last withdraw_panel hidden">
              <form class="withdraw-entry" method="post" action="<?= HTW.'viral-contests/contests/withdrawEntry' ?>">
                <div class="portalHeaderEdit">
                  <div class="prepend-1 span-4">
                    Withdraw Entry
                  </div>
                  <div class="prepend-12 span-3">
                    <a href="#" class="current yes">Yes</a>
                  </div>
                  <div class="span-3 last">
                    <a href="#" class="action large no left">No</a>
                  </div>
                </div>
                <p class="prepend-1 prepend-top">
                  Are you sure you want to withdraw your video entry? This action cannot be undone.
                </p>
                <div class="listFilter span-24 last">
                  <div class="prepend-17 span-3">
                    <a href="#" class="current yes append-bottom">Yes</a>
                  </div>
                  <div class="span-3 last">
                    <a href="#" class="action large no append-bottom">No</a>
                  </div>
                </div>
                <?= form_hidden('id', $entry->id) ?>
                <?= form_hidden('url', 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']) ?>
              </form>
            </div>
          <? endif; ?>
        </div>
      </div>
    <? endforeach ?>
    <? foreach ($pitches as $pitch): $pitch = $pitchObject->load($pitch) ?>
      <div class="entry span-24 portalBlock last">
        <div class="portalHeader">
          <span class="prepend-half">
            <?= $pitch->_html->title ?>
          </span>
        </div>
        <div class="portalBlurp">
          <div class="span-2">
            <span class="prepend-half">
              <img src="/application/images/pitch-<?= $pitch->statusName($pitch->status) ?>.png" />
            </span>
          </div>
          <div class="span-22 last">
            <? if ($pitch->statusName($pitch->status) == 'queued' || $pitch->statusName($pitch->status) == 'withdrawn'): ?>
              <?= $pitch->statusMessage($pitch->status) ?>
            <? elseif ($pitch->statusName($pitch->status) == 'processed'): ?>
              <?= $pitch->responseMessage($pitch->response_id); ?>
            <? endif; ?>
            <br />
            <? if ( !empty($pitch->reason) ): ?>
              <strong>Reason: </strong>
              <?= $pitch->_html->reason ?>
            <? endif ?>
          </div>
        </div>
        <div class="portalContent">
          <div class="span-16 pitch_left">
            <strong>Posted by: </strong>
              <a href="<?= HTW.'freelancer-profile/'.$pitch->user()->_html->user_name ?>" title="view profile">
                <?= $pitch->user()->_html->user_name ?>
              </a>
            <strong class="prepend-2">Submitted on: </strong>
            <?= date("F j, Y ", strtotime($pitch->submit_date)); ?>
            <div class="prepend-top">
              <strong>Description: </strong>
            </div>
            <div class="description-body append-bottom">
              <?= nl2br($pitch->_html->description) ?>
            </div>
          </div>
          <div class="span-7 last pitch_right">
            <div>
              <strong>File attached:</strong>
              <br />
              <a href="<?= $pitch->file() ?>"><?= $pitch->file; ?></a>
            </div>
            <div class="prepend-top">
              <strong>Additional URLs:</strong>
              <br />
              <?= auto_link( nl2br($pitch->_html->additional_info) ); ?>
            </div>
          </div>
          <? if ($pitch->statusName($pitch->status) == 'queued'): ?>
            <div class="span-23 listFilter last">
              <a href="#" class="current withdraw_button append-bottom">
                  Withdraw Pitch
              </a>
            </div>
            <div class="span-24 listFilter last withdraw_panel hidden">
              <form class="withdraw-entry" method="post" action="<?= HTW.'viral-contests/contests/withdrawPitch' ?>">
                <div class="portalHeaderEdit">
                  <div class="prepend-1 span-4">
                    Withdraw Pitch
                  </div>
                  <div class="prepend-12 span-3">
                    <a href="#" class="current yes">
                      Yes
                    </a>
                  </div>
                  <div class="span-3 last">
                    <a href="#" class="action large no left">
                      No
                    </a>
                  </div>
                </div>
                <p class="prepend-1 prepend-top">
                  Are you sure you want to withdraw your pitch? This action cannot be undone.
                </p>
                <div class="listFilter span-24 last">
                  <div class="prepend-17 span-3">
                    <a href="#" class="current yes append-bottom">
                      Yes
                    </a>
                  </div>
                  <div class="span-3 last">
                    <a href="#" class="action large no append-bottom">
                      No
                    </a>
                  </div>
                </div>
                <?= form_hidden('id', $pitch->id) ?>
                <?= form_hidden('url', 'http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']) ?>
              </form>
            </div>
          <? endif; ?>
        </div>
      </div>
    <? endforeach; ?>
  <? else: ?>
    <div class="span-24 append-bottom prepend-top">
      You have not submited any entries or pitches.
    </div>
  <? endif ?>
</div>
