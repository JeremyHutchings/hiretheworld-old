<!-- project description and comment part -->
<? if( !$project->winnersSelected() or $this->auth_user->isAdministrator() ): ?>
<div class="content">
  <div id="container">
    <input type="hidden" id="current_sorter" />
    <hr />
    <? if( $this->auth_user->loggedIn() ): ?>
      <div class="span-24">
        <div class="span-16 pad-projectDiscussion-title">
          <strong class="font-dark">Project Discussion</strong>
          <strong class="prepend-small hint"> Use # to tag an entry (eg. #112), or @ to tag a user (eg. @username)</strong>
        </div>
        <div class="span-7 prepend-small align-right last font-dark padding-dropDown">
          Show <?= form_dropdown('comment_sorter',array("desc"=>"newest first","asc"=>"oldest first","ph"=>"only contest holder")) ?>
        </div>
      </div>
      <div class="span-24">
        <form id="formcomment-form" action="<?= site_url('designtourney/project/add/comment') ?>" method="post">
          <?= form_textarea('body', '', 'class="span-23 chat box"') ?>
          <?= form_hidden('project_id',$project->id) ?>
          <?= form_hidden('user_id',$this->auth_user->id) ?>
        <div id="discussion_rules" class="span-20">
          <? if( $this->auth_user->owns($project) ): ?>
            <p>This is a public discussion with all of the designers in your contest. If you would like to speak privately with a designer, or about a specific design, click on an entry to find a private chat box.</p>
          <? else: ?>
            <p>This discussion is to communicate professionally and positively with the contest owner and other designers. Any disputes or complaints should be sent to HiretheWorld staff through <a href="http://hiretheworld.zendesk.com/anonymous_requests/new"
            title="Help Center" target="_blank">Help Center</a> or through support@hiretheworld.com.</p>
            <div id="filter-help" class="zenhelp">
              <img src=<?=site_url('application/images/icon/help.png') ?> alt="Help!"/>
              <div class="hidden zenhelp-content">Feel free to clarify any information from the contest brief and ask questions that might help you meet the contest holder’s expectations.</div>
            </div>
          <? endif ?>
        </div>
        <div class="prepend-small span-3 align-right prepend-top append-bottom last">
          <a class="btn-post-comment action" href="#">Submit</a>
        </div>
        </form>
      </div>
    <? endif ?>
    <div class="span-24 comments">
      <? foreach($comments as $comment): ?>
        <? $deleted = ($comment->deleted) ? 'deleted' : '' ?>
        <? $comment = $commentObject->load($comment) ?>
        <? if ($comment->author()->owns($project, true)): ?>
          <div class="span-24 comment owner">
        <? else: ?>
          <div class="span-24 comment">
        <? endif ?>
          <div class="comment-avatar">
            <a rel="author" href="<?= site_url('profile/'.$comment->author()->_uri->user_name.'/') ?>"><img src="<?= $comment->author()->avatar() ?>" alt="Avatar of <?= $comment->author()->_html->user_name ?>" /></a>
            <? $badge = $comment->author()->htwApproved(); ?>
            <? if ($badge): ?>
              <img src="<?= $badge->small_url(); ?>" class="approval_badge"/>
              <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
            <? endif ?>
          </div>
          <div class="span-21 last box <?= $deleted ?> <?= ($comment->user_id == $project->owner_id)? 'owner': '' ?>">
            <div class="span-19" id="comment-header">
              <? $profile = ($comment->author()->owns($project)) ? 'employer-profile' : 'freelancer-profile' ?>
              <? $label= '' ?>
              <? $highlight = '' ?>
              <? $label_text = '' ?>
              <? if ($comment->author()->owns($project, true)): ?>
                <? $label = 'holder-label' ?>
                <? $highlight = 'holder-highlight' ?>
                <? $label_text = 'CONTEST HOLDER' ?>
              <? endif ?>
              <? if ($comment->author()->isAdministrator()): ?>
                <? $label = 'admin-label' ?>
                <? $highlight = 'admin-highlight' ?>
                <? $label_text = 'ADMIN' ?>
              <? endif ?>
              <? if ($this->auth_user->owns($comment, true)): ?>
                <? $label = 'commenter-label' ?>
                <? $highlight = 'commenter-highlight' ?>
                <? $label_text = 'YOU' ?>
              <? endif ?>

              <a  rel="author" href="<?= site_url($profile.'/'.$comment->author()->_uri->user_name.'/') ?>" class="<?= $highlight ?>"><?= $comment->author()->_html->user_name ?></a>
              <? if ($label_text != ''): ?>
                <span id="<?= $label ?>"><?= $label_text ?></span>
              <? endif ?>
              <p class="comment-time"><?= dateTime($comment->date)?> </p>
            </div>
            <? if($this->auth_user->owns($comment) && ($deleted == '')): ?>
              <div class="span-2 last">
              <a href="<?= site_url('designtourney/comments/delete/'.$comment->id) ?>" class="icon-delete" title="delete">Delete</a>
              </div>
            <? endif ?>
            <hr />
            <div class="span-21">
              <? $entry_numbers = $comment->entry_numbers(); ?>
              <? $entries = $project->getEntryByNumber($entry_numbers); ?>
              <? $usernames = $comment->usernames(); ?>
              <? $users = $project->getValidUsers($usernames); ?>
              <?= nl2br(username_urls(entry_urls(auto_link($comment->_html->body,'url',true), $entries), $users)) ?>
            </div>
          </div>
        </div>
      <? endforeach ?>
    </div>
  </div>
</div>
<? endif ?>
