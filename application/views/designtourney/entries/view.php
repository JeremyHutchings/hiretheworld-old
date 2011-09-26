<? $this->load->view('projects/header') ?>
<div id="entry-page">
  <div id="content" itemscope="itemscope" itemType="http://schema.org/CreativeWork" >
    <div class="container">
      <h2><span itemprop="genre"><?= $entry->project()->projectType()->_html->name ?> Design </span> by <a rel="author" href="<?= site_url('freelancer-profile/'.$entry->designer()->_html->user_name) ?>"><span itemprop="author"><?= $entry->designer()->_html->user_name ?></span></a></h2>
    
      <? if( $this->auth_user->owns($entry->project()) ): ?>
        <div class="span-6 append-1 append-bottom">
          <a href="#" id="message-designer" class="action">Send designer a message</a>
          <?= form_hidden('receiver_id',$entry->designer()->id) ?>
          <?= form_hidden('receiver_name',$entry->designer()->displayName())  ?>
        </div>
      <? endif ?>
      
      <? if( $this->auth_user->owns($entry->project()) or $this->auth_user->id == $entry->designer_id ): ?>
        <div class="span-5 append-11 last append-bottom">
          <a href="#" id="comment" class="action">Leave a comment</a>
        </div>
      <? endif ?>

      

      <? $name = strtolower($project->projectType()->_html->name) ?>
      <? if( $entry->rank() ): ?>
        <? $ratingDescription = 'Best '.$name.' design' ?>
      <? elseif( $entry->rating == 5 ): ?>
        <? $ratingDescription = 'Amazing '.$name.' design' ?>
      <? elseif( $entry->rating == 4 ): ?>
        <? $ratingDescription = 'Great '.$name.' design' ?>
      <? elseif( $entry->rating == 3 ): ?>
        <? $ratingDescription = 'Good '.$name.' design' ?>
      <? else: ?>
        <? $ratingDescription = $project->projectType()->_html->name.' design' ?>
      <? endif ?>
      <?
        $bucket = $entry->project()->bucket();
        $container = $this->config->item('container_bucket');
      ?>
      <img src="<?= get_link($container,$bucket.'/'.$entry->name()) ?>" alt="<?= $entry->project()->winnersSelected() ? $ratingDescription.' by '.$entry->designer()->_html->user_name : 'Entry' ?>" class="prepend-top append-bottom entry hidden" />

      <? if(!empty($entry->description)): ?>
        <h5><?= $entry->project()->projectType()->_html->name ?> Description:</h5>
        <p><span itemprop="dsecription"><?= $entry->_html->description ?></span></p>
      <? endif ?>

      <? if(!empty($entry->disclaimer)): ?>
        <h5>Disclaimer:</h5>
        <p><?= nl2br($entry->_html->disclaimer) ?></p>
      <? endif ?>

      <? if( !$entry->project()->winnersSelected() ): ?>
        <div class="discussion-div span-24 last">
          <?= $entry_discussion ?>
        </div>
      <? endif ?>

      <? if( $entry->project()->winnersSelected() ): ?>
        <h3 class="align-center center">Want a unique <?= $name ?> design like this one?</h3>
        <div class="span-18 prepend-2 center last">
          <a class="action span-18 prepend-3 large" href="<?= site_url('designtourney/projects/new') ?>">Get Your Perfect <?= $project->projectType()->_html->name ?> Now!</a>
        </div>
      <? endif ?>
    </div>
  </div>
</div>