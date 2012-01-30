<div class="content" id="discussion-board">
  <hr />
    <div class="span-24">
      <div class="span-16">
        <strong class="font-dark board-title">Clarification Board</strong>
        <a href="#" id="filter-help" class="zenhelp" title='Feel free to clarify any information from the job posting and ask questions that might help you meet the employer’s expectations.'></a>
      </div>
      <!--<div class="span-7 prepend-small align-right last font-dark padding-dropDown">
        Show <?= form_dropdown('comment_sorter',array("desc"=>"newest first","asc"=>"oldest first","ph"=>"only contest holder")) ?>
      </div>-->
      </div>
  <? if( $this->auth_user->loggedIn() && $job->isVisible($this->auth_user) && $job->is('open') ): ?>
    <div class="span-24">
      <form id="formcomment-form" action="<?= site_url('freelance/comments/add') ?>" method="post">
        <?= form_textarea('body', '', 'class="span-23 chat box"') ?>
        <?= form_hidden('job_id',$job->id) ?>
        <?= form_hidden('user_id',$this->auth_user->id) ?>
        <div id="anonymous-checkbox" class="span-12">
          <?= form_label('Post anonymously?','anonymous') ?>
          <?= form_checkbox('anonymous','yes', FALSE, 'id="anonymous"') ?>
          <a href="#" id="filter-help" class="zenhelp" title="By checking this option, no one will not be able to see your information. However, your post will need to be approved by a moderator first."></a>
        </div>
      <div id="discussion_rules" class="span-20">
        <? if( $this->auth_user->owns($job) ): ?>
          <p>This is a public discussion with all of the designers in your contest. If you would like to speak privately with a designer, or about a specific design, click on an entry to find a private chat box.</p>
        <? else: ?>
          <p>This discussion is to communicate professionally and positively with the employer and other applicants. Any disputes or complaints should be sent to HiretheWorld staff through <a href="http://hiretheworld.zendesk.com/anonymous_requests/new"
          title="Help Center" target="_blank">Help Center</a> or through support@hiretheworld.com.</p>
        <? endif ?>
      </div>
      <div class="prepend-small span-3 align-right prepend-top append-bottom last">
        <a class="btn-post-comment action" href="#">Submit</a>
      </div>
      </form>
    </div>
  <? endif ?>
  <!-- COMMENTS -->
  <div class="span-24 comments">
  <? if(count($job_comments) <= 0) : ?>
    <p> No commets yet.</p>
  <? else : ?>    
    <? foreach($job_comments as $comment): ?>
      <? $job_commentObject->clear(); $commentModel = $job_commentObject->load($comment); $commentModel->id = $comment->id; ?>
      <?= $this->load->view('jobs/comment', array('commentArray'=>$comment,'job'=>$job, 'reply'=> false)) ?>
      <? $replies = $commentModel->getChildren($this->auth_user->isAdministrator());
        if(count($replies) > 0) :
            foreach($replies as $reply) : ?>
             <?= $this->load->view('jobs/comment', array('commentArray'=>$reply, 'parent'=>$comment, 'job'=>$job,'reply'=>true)) ?>
           <? endforeach ?>
        <? endif ?>
    <? endforeach ?>
  <? endif ?>
  </div>
  <!-- END COMMENTS -->
</div>