<? if ( $this->auth_user->hasCompleted('email') ) 
    $nextStep = HTW.'designtourney/projects/payment/'.$project->id; 
  else
    $nextStep = HTW.'designtourney/projects/waitEmailConfirmation/'.$project->id; ?>
<div id="contest-preview">
  <div id="header-yellow">
    <div class="container">
      <h1>Preview your contest</h1>
    </div>
  </div>
  <div class="container">
    <div class="span-24 prepend-top">
      <img src="<?= site_url('application/images/brief-progressbar-step2.png') ?>" alt="step 1" />
    </div>
    <div class="notice span-24">
      <div class="span-13 prepend-1">
        <strong>Below is a preview of how your contest brief will look like to designers.</strong>
      </div>
      <div class="span-9 align-right last">
        <a href="<?= HTW.'designtourney/projects/create/'.$project->projectType()->id.'/'.$budgetType['id'].'/'.$project->id ?>" class="action large" title="edit">Edit</a>
        <a href="<?= $nextStep ?>" class="action large" title="Continue to the next step">Continue to the next step</a>
      </div>
    </div>
    <div class="span-24 prepend-top">
      <div class="span-8">
        <strong>Prize(s): </strong>
      </div>
      <div class="span-5">
        <strong>Entries: </strong>
      </div>
      <div class="span-7 append-3 last">
        <strong>Ends in: </strong>
      </div>
    </div>
    <div class="span-24">
      <div class="span-8">
        <? if( count( $project->prizes() ) > 1 ): ?>
          <div class="span-4 big-text">
            <div class="small-font">Total</div>
            <?= money( $project->combinedPrizeAmounts(),true) ?>
          </div>
        <? endif ?>
        <div class="span-4 last big-text">
          <div class="small-font">1st Prize</div>
          <?= money( $project->prize(1)->amount,true ) ?>
          <? if( count( $project->prizes() ) > 1 ): ?>
            <? $title = ''; $i = 1; ?>
            <? foreach( $project->prizes() as $prize ): ?>
              <? $title .= '<strong>Prize '.$i.'</strong>: '.money($prize->amount).'<br />'; $i++; ?>
            <? endforeach ?>
            <div class="span-3 append-1 small-font">
              <a class="help" href="#" title="<?= $title ?>">+ <?= count( $project->prizes() ) - 1 ?> more prize<? if(count($project->prizes()) > 2): ?>s<? endif ?></a>
            </div>
          <? endif ?>
        </div>
      </div>
      <div class="span-5 big-text margin-top">
        <?= $project->numberOfEntries() ?>
      </div>
      <div class="span-7 big-text margin-top">
        <? $date = diff($project->end_date()) ?>
        <? if ($date): ?>
          <?= $date->days.' d '.$date->hours.' h '.$date->minutes.' m' ?>
        <? else: ?>
          Ended
        <? endif ?>
      </div>
    </div>
    <div class="span-24 prepend-top last">
      <hr />
    </div>
  </div>
  <div id="content">
    <div class="container">
      <div class="span-23 box">
        <div class="span-23 last">
          <strong>Contest summary</strong>
        </div>
        <div class="span-23 last">
          <?= $project->public_description ?>
        </div>
      </div>
      <div class="span-7 font-dark">
        <div class="span-6 box last">
          <div class="span-6 last">
            <strong class="font-dark">Project type</strong>
          </div>
          <div class="span-6 font-dark append-bottom last">
            <?= ($project->projectType()->description == '')? $project->projectType()->name : $project->projectType()->description ?>
          </div>
        </div>
        <div class="span-6 box last">
          <div class="span-6 font-dark">
            <strong class="font-dark">Project name</strong>
          </div>
          <div class="span-6 font-dark append-bottom last">
            <?= $project->name ?>
          </div>
        </div>
        <? $leftquestions = $project->getBriefQuestions(0); ?>
        <? foreach ($leftquestions as $question): ?>
          <? if ($project->getAnswer($question->id) != null): ?>
          <div class="span-6 box last">
            <div class="span-6 font-dark">

              <strong class="font-dark"><? echo $question->brief_statement ?></strong>
            </div>
            <div class="span-6 font-dark append-bottom last">
              <?= $project->getAnswer($question->id) ?>
            </div>
          </div>
          <? endif?>
        <? endforeach?>
        <? if( $project->file() ): ?>
          <div class="span-6 box last">
            <div class="span-6 font-dark">
              <strong class="font-dark">Files</strong>
            </div>
            <div class="span-6 font-dark append-bottom last">
              <a href="<?= get_link($this->config->item('container_bucket'),'dt-projects-files/'.$project->file()->file) ?>" title="file"><?= $project->file()->file ?></a>
            </div>
          </div>
        <? endif ?>
        <div class="span-6 box last">
          <div class="span-6 font-dark">
            <strong class="font-dark">Final file formats required</strong>
          </div>
          <div class="span-6 font-dark append-bottom last">
            <?= commaDelimit( $project->fileFormats(), 'name' ) ?>
          </div>
        </div>
      </div>
      <div class="span-15 prepend-1 last">
      <? $rightquestions = $project->getBriefQuestions(1); ?>
      <? foreach ($rightquestions as $question): ?>
      <? if ($project->getAnswer($question->id) != null): ?>

        <div class="span-15 font-dark append-bottom last">
          <div class="span-15 last box">
            <div class="span-15 last">
              <strong class="font-dark"><? echo $question->brief_statement?></strong>
            </div>
            <div class="span-15 append-bottom last">
              <?= nl2br(auto_link($project->getAnswer($question->id),'url',true)) ?>
            </div>
          </div>
        </div>

      <? endif ?>
      <? endforeach ?>


      <? if ($project->project_type_id == '1') :?>
        <div class="span-15 last box">
            <div class="span-15 last append-bottom">
              <strong class="font-dark">Styles we are interested in</strong>
            </div>
            <div class="span-15 append-bottom last">
              <? foreach( $project->styles() as $style): ?>
                <div class="span-15 last">
                  <strong><?= $style->name ?></strong>
                </div>
                <div class="span-15 last">
                  <? eval("?>".$style->description."<?"); ?>
                </div>
              <? endforeach ?>
            </div>
          </div>
       <? endif ?>
      </div>
      <div class="span-24 align-right">
        <a href="<?= HTW.'designtourney/projects/create/'.$project->projectType()->id.'/'.$budgetType['id'].'/'.$project->id ?>" class="action large" title="edit">Edit</a>
        <a href="<?= $nextStep ?>" class="action large" title="Continue to the next step">Continue to the next step</a>
      </div>
    </div>
  </div>
</div>
