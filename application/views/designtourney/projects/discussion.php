<!-- project description and comment part -->
<? if( !$project->winnersSelected() or $this->auth_user->isAdministrator() ): ?>
<div class="content">
  <div id="container">
    <input type="hidden" id="current_sorter" />
    <hr />
    <div class="span-24 last">
      <div class="span-10 pad-projectDiscussion-title">
        <strong class="font-dark">Project Discussion</strong>
      </div>
      <div class="span-5 prepend-9 last font-dark padding-dropDown">
        Show <?= form_dropdown('comment_sorter',array("desc"=>"newest first","asc"=>"oldest first","ph"=>"only project holder")) ?>
      </div>
    </div>
    <div class="span-24 last comments">
    <? foreach($comments as $comment): ?>
      <?
      $comment = $commentObject->load($comment);
      ?>
      <div class="span-23 last box comment <?= ($comment->user_id == $project->owner_id)? 'owner': '' ?>">
      <div class="span-5 comment-profile-box" id="discussion">
        <div class="span-5">
          <? $profile = ($comment->author()->owns($project)) ? 'employer-profile' : 'freelancer-profile' ?>
          <a  rel="author" href="<?= site_url($profile.'/'.$comment->author()->_uri->user_name.'/') ?>" class="font-blue font-small"><?= $comment->author()->_html->user_name ?></a>
          <p><? print time_elapsed($comment->getUnixTime()->date) . ' ago' ?> </p>
        </div>
        <div class="span-5">
        <a rel="author" href="<?= site_url('profile/'.$comment->author()->_uri->user_name.'/') ?>" class="font-blue"><img src="<?= $comment->author()->avatar() ?>" alt="Avatar of <?= $comment->author()->_html->user_name ?>" /></a>
        <? $badge = $comment->author()->htwApproved(); ?>
        <? if ($badge): ?>
          <img src="<?= $badge->url(); ?>" class="approval_badge"/>
          <span class="approval_badge_tooltip"><?= $badge->_html->description ?></span>
        <? endif ?>
        </div>
      </div>
      <div class="span-16 append-bottom">
        <?= nl2br(auto_link($comment->_html->body,'url',true)) ?>
      </div>
      <? if( $this->auth_user->owns($comment) ): ?>
        <div class="span-2 last">
        <a href="<?= site_url('designtourney/comments/delete/'.$comment->id) ?>" title="delete">delete</a>
        </div>
      <? endif ?>
      </div>
    <? endforeach ?>
    </div>

    <? if( $this->auth_user->loggedIn() ): ?>
    <div class="span-24 last">
      <form id="formcomment-form" action="<?= site_url('designtourney/project/add/comment') ?>" method="post">
        <?= form_textarea('body', '', 'class="span-24"') ?>
        <?= form_hidden('project_id',$project->id) ?>
        <?= form_hidden('user_id',$this->auth_user->id) ?>
      <div class="span-24 prepend-top last">
        <a class="btn-post-comment action" href="#">Submit</a>
      </div>
      </form>
    </div>
    <? endif ?>
  </div>
</div>
<? endif ?>
