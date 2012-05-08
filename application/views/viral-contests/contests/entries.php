<? $this->load->view('contests/header') ?>
<?= form_hidden('entries-home', site_url('viral-contests/contests/entries/'.$contest->id.'/1/1')) ?>
<div class="container prepend-top" id="entries">
  <? if ( $contest->numberOfVideos('approved') == 0 ): ?>
    <div class="no-entries span-24 append-bottom">
      <div class="no-entries-yet append-bottom">
        No entries have been uploaded yet.
      </div>
      <? if ( $this->auth_user->hasJoined($contest) ): ?>
        <div class="bold download-dp append-bottom">
          Download the <a href="<?= $contest->directorsPackage() ?>">director's package</a> to start creating your video or share this contest with your friends!
        </div>
      <? endif ?>
    </div>
  <? else: ?>
    <?= form_hidden('analytics-url', site_url('viral-contests/entries/analytics')) ?>
    <div class="span-24 video-title"></div>
    <div class="span-24 align-right datepickers hidden">
      <input type="text" class="datepicker" name="total_points_start" value=""/>
      to
      <input type="text" class="datepicker" name="total_points_end" value="<?= date('F j, Y') ?>"/>
    </div>
    <div class="span-24 chart-area hidden"></div>
    <div class="how-it-works hidden">
      To find out how the Virality Ranking System works, <a href="<?= site_url('viral-contests/contests/brief/'.$contest->id.'/#virality-ranking') ?>">click here.</a>
    </div>
    <div class="span-16">
      <div class="span-16 video-player">
        <iframe width="630" id="youtube-video-player" height="388" src="" frameborder="0" wmode="Opaque" allowfullscreen></iframe>
      </div>
      <div class="span-16 prepend-top">
        <div class="span-8 video-interact">
          <span class="rank">Rank: </span><span class="testing"></span>
          <br />
          Posted by: <span class="user"></span>
          <br/>
          Posted on: <span class="date"></span>
          <br />
          <br />
          <form id="client-rating-form" action="<?= site_url('viral-contests/entries/clientRate') ?>" method="post">
            <span class="float-left">Client Rating: </span>
            <span class="rating client-rate float-right"></span>
            <?= form_hidden('entry_id','') ?>
          </form>
          <br />
          Views: <span class="views"></span>
          <br />
          Comments: <span class="comments"></span>
        </div>
        <div class="span-8 video-interact last">
          <form id="public-voting-form" action="<?= site_url('viral-contests/entries/publicVote') ?>" method="post">
            <span class="vote-span">
              <span class="rate-blurp">Rate this video!</span>
              <span class="rate-it">
                <? for($i=0;$i<5;$i++): ?>
                  <input name="public_vote" value="<?= $i+1 ?>" type="radio" class="star" />
                <? endfor; ?>
              </span>
              <?= form_hidden('entry_id','') ?>
            </span>
          </form>
          <div class="listFilter span-8 last sharing-buttons">
            <div class="video-social-links span-5 last"></div>
            <a href="#" class="current share-button">Share</a>
          </div>
          <div class="share-bubble">
            <input type="text" name="share-url" value=""></input>
          </div>
        </div>
      </div>
      <div class="prepend-top span-24 append-4 comment-form">
        <? if ($this->auth_user->loggedIn()):?>
          <span class="comment-title">Comment</span>
          <form id="comment-form" action="<?= site_url('viral-contests/entries/addComment', true) ?>" method="post">
            <textarea class="comment span-24 box required" name="body"></textarea>
            <?= form_hidden('entry_id','') ?>
            <div class="span-20" id="rules">
              <p>This discussion is to communicate professionally and positively with the contest owner and other designers. Any disputes or complaints should be sent to HiretheWorld staff through <a target="_blank" title="Help Center" href="http://hiretheworld.zendesk.com/anonymous_requests/new">Help Center</a> or through support@hiretheworld.com.</p>
            </div>
            <div class="prepend-small span-3 align-right prepend-top append-bottom last">
              <a href="" class="submitter action">Submit</a>
            </div>
          </form>
        <? endif ?>
        <br />
        <span class="comment-title">Comments</span>
        <div class="span-24 last comments-div append-bottom"></div>
      </div>
    </div>
    <div class="span-8 last">
      <div id="entry-list">
        <? $this->load->view('contests/entry-list') ?>
        <?= form_hidden('valid-identifier', site_url('viral-contests/contests/validateIdentifier')) ?>
      </div>
    </div>
  <? endif ?>
</div>
