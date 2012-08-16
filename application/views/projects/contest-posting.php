<? if($size == 'large'): ?>
  <div class="contest-posting-tabs left">
    <a href="#" class="project-tab current"><div class="span-4 last">Project</div></a>
    <a href="#" class="brief-tab"><div class="span-4 last">View Brief</div></a>
  </div>
<? endif ?>
<div class="contest-posting <?=$size ?> span-24">
  <?= form_hidden('expand-img', site_url('application/images/icon/expand.png')) ?>
  <?= form_hidden('collapse-img', site_url('application/images/icon/collapse.png')) ?>
  <div class="project-summary span-24">
    <div class="winner left stack-<?=rand(1,4) ?>">
      <a href="<?= $proj_url ?>">
        <img src="<?= $winner->file()->thumb() ?>"/>
        <div class="winner-ribbon"></div>
      </a>
    </div>
    <div class="title-box span-14-5 last">
      <img src="<?= site_url('application/images/icon-contests-design-large.png') ?>" alt="<?= $contest->getContestTypeString() ?>" title="<?= $contest->getContestTypeString() ?>" class="project-icon left" />
      <a href="<?= $proj_url ?>" class="large"><?= $contest->name ?></a>
    </div>
    <div class="project-info span-14 last">
      <div class="span-4 v-divider">
        <div class="giant"><?= $contest->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?></div>
        <div class="hint">
          <img src="<?= site_url('application/images/browse-icons-entries.png') ?>" alt="" />
          Entries
        </div>
      </div>
      <div class="span-4 v-divider">
        <div class="giant"><?= $contest->length ?> days</div>
        <div class="hint">
          <img src="<?= site_url('application/images/browse-icons-time.png') ?>" alt="" />
          Time Spent
        </div>
      </div>
      <div class="span-4 v-divider last">
        <div class="giant"><?= money($contest->combinedPrizeAmounts(), true) ?></div>
        <div class="hint">
          <img src="<?= site_url('application/images/browse-icons-prize.png') ?>" alt="" />
          Prize
        </div>
      </div>
    </div>
    <? if($size == 'large'): ?>
      <div class="span-14 results last">
        <p><?=ucwords($contest->owner()->displayName(false)) ?> ran a successful <?=strtolower($contest->projectType()->_html->name) ?> design contest for only <?= money($contest->combinedPrizeAmounts(), true) ?>
          and received <?= $contest->numberOfEntries(null, array('dt_entries.deleted' => 0)) ?> custom <?=strtolower($contest->projectType()->_html->name) ?> designs in <?= $contest->length ?> days.</p>
      </div>
    <? else: ?>
      <a href="#" class="description-toggler closed right">
        View Brief
      </a>
    <? endif ?>
  </div>
  <div class="hidden public-description span-24 last">
    <!-- LEFT SECTION -->
    <div class="span-6 last">
      <h3>Project Type</h3>
      <?
        if( strtolower( $contest->projectType()->_html->name ) == 'web page' ) {
          $num_of_pages = $contest->getAnswer( $contest->question('number_of_pages')->id );
          $desc = str_replace( '1-5', $num_of_pages, $contest->projectType()->_html->description );
        }
        else
          $desc = $contest->projectType()->_html->description;
      ?>
      <p><?= $desc ?></p>
      <hr/>
      <h3>Project Name</h3>
      <p><?= $contest->_html->organization_name ?></p>
      <? $leftquestions = $contest->briefQuestions(0); ?>
      <? foreach( $leftquestions as $question ): ?>
        <? if( $contest->getAnswer($question->id ) != null): ?>
          <hr/>
          <h3><? echo _htmltransform($question->brief_statement) ?></h3>
          <p><?= $contest->_html->getAnswer($question->id) ?></p>
        <? endif?>
      <? endforeach?>
      <? foreach ($contest->industries() as $industry): ?>
        <? $industries[] = $industry->niche_name ?>
      <? endforeach ?>
      <? if( !empty($industries)): ?>
        <hr/>
        <h3>Industries</h3>
        <p><?=implode(', ', $industries) ?></p>
      <? endif ?>
    </div>
    <? // RIGHT SECTION ?>
    <div class="span-16 prepend-1 last">
      <h3>Contest summary</h3>
      <p><?= $contest->_html->public_description ?></p>
      <? $rightquestions = $contest->briefQuestions(1); ?>
      <? foreach ($rightquestions as $question): ?>
      <? if ($contest->getAnswer($question->id) != null): ?>
      <div class="span-17 append-bottom">
        <h3><? echo _htmltransform($question->brief_statement) ?></h3>
        <p><?= nl2br(auto_link($contest->_html->getAnswer($question->id),'url',true)) ?></p>
      </div>
      <? endif ?>
      <? endforeach ?>
    </div>
    <a href="<?=createProjectURL($contest) ?>" class="contest-link">View Contest</a>
  </div>
</div>