<? $this->load->view('projects/header') ?>
<div id="content">
  <div class="container">
    <? if( $this->auth_user->owns($entryObject->project()) ): ?>
      <div class="span-6 append-1">
        <a href="#" id="message-designer" class="action">Send freelancer a message</a>
        <?= form_hidden('receiver_id',$entryObject->designer()->id) ?>
        <?= form_hidden('receiver_name',$entryObject->designer()->_html->displayName()) ?>
      </div>
    <? endif ?>
    <? if( $this->auth_user->owns($entryObject->project()) or $this->auth_user->id == $entryObject->designer_id ): ?>
      <div class="span-5 append-11 last">
        <a href="#" id="comment" class="action">Leave a comment</a>
      </div>
    <? endif ?>
  <div id="text-entries" class="span-24 prepend-top">
    <? $entry = $entryObject->load($entry) ?>
    <div class="span-24 portalBlock pitch_frame" id="<?= $entryObject->id ?>" >
      <div class="portalHeader">
        <ul class="<?= ($entryObject->isWinner())? "left-items winner" : "left-items"?>">
          <div class="<?= ($entryObject->isWinner())? 'contest-winner' : 'contest-winner hidden' ?>">
            <img id="winner-ribbon" src="<?= site_url('application/images/idea-contest-winner.png') ?>">
          </div>
        <li class="entry-num">
          <span>
            #
            <?= $entryObject->number ?>
          </span>
        </li>
        <li class="entry-date">
          <span>
            Submitted
            <?= date('M d, Y H:i a', strtotime($entry->date)) ?>
            by:
          </span>
        </li>
        <li class="entry-user">
          <a href="<?= HTW.'profile/'.$entryObject->designer()->_html->user_name.'/' ?>" title="view <?= $entryObject->designer()->_html->user_name ?>'s profile">
            <?= $entryObject->designer()->_html->user_name ?>
          </a>
        </li>
        <? if ($entryObject->designer()->address()->country()->_html->name != ''): ?>
        <li class="country-div" title="<?= $entryObject->designer()->address()->country()->_html->name ?>">
          <img src="<?= site_url('/application/images/flags/'.$entryObject->designer()->address()->country()->_uri->flag()) ?>" alt="Flag of <?= $entryObject->designer()->address()->country()->_html->flag() ?>" />
        </li>
        <? endif ?>
      </ul>
    <? if ($this->auth_user->owns($entryObject->project())): ?>
          <div class="header-right">
            <ul>

                <? if( $entryObject->isWinner() ): ?>
                  <img src="<?= site_url('application/images/stars/stars-idea-5.png') ?>" />
                <? else: ?>
                <li><a href="<?= site_url('idea-contests/entries/view/'.$entryObject->id) ?>" class="entry-discussion-link">(view entry discussion)</a></li>
                <li class="far-right">
                  <span class="simplerating" data-rating="<?= $entryObject->rating?>">
                      <? for( $i=0; $i<5; $i++ ): ?>
                        <div></div>
                      <? endfor ?>
                  </span>
                <? endif ?>
                <? if (!$entryObject->isWinner() and !$entryObject->project()->winnersSelected() and $entryObject->project()->ended() and !$entryObject->project()->status('Complete')): ?>
                <ul class="winner-buttons">
                  <a href="#" class="action pick-winner"> Pick a Winner </a>
                    <a href="#" class="action cancel-winner hidden"> Cancel </a>
                  <a href="#" class="action confirm-winner hidden"> Confirm Winner </a>
                </ul>
                <? endif ?>

              </li>
            </ul>
          </div>

      <? elseif ($this->auth_user->owns($entryObject) ): ?>
      <div class="header-right">
      <ul>
            <li>
              <? if (!$entryObject->deleted and !$entryObject->isWinner()): ?>
              <div class="span-2 last">
                  <a href="<?= site_url('idea-contests/entries/delete/'.$entryObject->id) ?>" title="delete">delete</a>
              </div>
              <? endif ?>
            </li>
          </ul>
             </div>
          <? endif ?>

      </div>
      <? if ($this->auth_user->owns($entryObject) or $this->auth_user->owns($entryObject->project())): ?>
      <div class="portalContent">
            <div class="<?= ($entryObject->isWinner())? "description-body winner add-bottom" : "description-body add-bottom"?>">
              <div class= "excerpt">
                <?= $entryObject->_html->description; ?>
              </div>
            </div>
          </div>
      <? endif ?>
      </div>
        </div>


  <div class="discussion-div span-24 last">
    <?= $entry_discussion ?>
  </div>
  </div>
</div>
