<div id="content" class="container">
  <? // TITLE ?>
  <div class="row">
    <div class="span12">
      <div id="page-title">
        <? if ($page == 'designer'): ?>
          <h1 itemprop="name"><?= $user_name."'s entries for ".$project->_html->name ?></h1>
        <? else: ?>
          <h1 itemprop="name"><?= $project->_html->name ?></h1>
        <? endif ?>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="span12">
      <div class="well well-small">
        <div class="row">
          <div class="span-full">
            <? $this->load->view('projects/header-v2') ?>

            <? if ( !isset($content_file) )
               {
                 $this->load->view('projects/entriesList');
               }
               else {
                 $this->load->view($content_file);
               }
            ?>


            <? if( $page == 'entries' || $page == 'view' ): ?>
              <div class="pagination pull-right append-bottom prepend-top"><?= $this->pagination->create_links() ?></div>
            <? endif ?>

            <? if( !$project->status('Moderation') && $page != 'download' && $page != 'add' && $page != 'designer' && $page != 'addons'): ?>
              <?= $this->load->view('projects/discussion', array(
                    'assets' => $assets
              )) ?>
            <? endif ?>

            <? if( $page == 'designer'): ?>
              <?= $this->load->view('projects/des_discussion', array(
                    'assets' => $assets
              )) ?>
            <? endif ?>

            <?= $this->load->view('projects/mkt') ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>