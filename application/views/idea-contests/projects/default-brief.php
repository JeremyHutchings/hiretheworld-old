<div class="span-24 append-bottom">
  <? if( !$this->auth_user->owns($project) and !$project->ended() ): ?>
    <div class="span-24 align-right last append-bottom">
      <a href="<?= site_url('idea-contests/entries/add/'.$project->id) ?>" class="action">Submit an Entry</a>
    </div>
  <? endif ?>
  <div class="span-23 box">
    <div class="span-23 last">
      <strong>Contest summary</strong>
    </div>
    <div class="span-23 last">
      <?= $project->_html->public_description ?>
    </div>
  </div>
  <div class="span-6 font-dark">
    <div class="span-6 box last">
      <div class="span-6 last">
        <strong class="font-dark">Project Type</strong>
      </div>
      <div class="span-6 font-dark append-bottom last">
        <?= ($project->projectType()->_html->description == '')? $project->projectType()->_html->name : $project->projectType()->_html->description ?>
      </div>
    </div>
    <div class="span-6 box last">
      <div class="span-6 font-dark">
        <strong class="font-dark">Project Name</strong>
      </div>
      <div class="span-6 font-dark append-bottom last">
        <?= $project->_html->name ?>
      </div>
    </div>
    <? $leftquestions = $project->briefQuestions(0); ?>
      <? foreach ($leftquestions as $question): ?>
        <? if ($project->getAnswer($question->id) != null): ?>
          <div class="span-6 box last">
            <div class="span-6 font-dark">
              <strong class="font-dark"><? echo _htmltransform($question->brief_statement) ?></strong>
            </div>
            <div class="span-6 font-dark append-bottom last">
              <?= $project->_html->getAnswer($question->id) ?>
            </div>
          </div>
        <? endif?>
      <? endforeach?>
    <? if( $project->ideaFiles() ): ?>
      <div class="span-6 box last">
        <div class="span-6 font-dark">
          <strong class="font-dark">Files</strong>
        </div>
        <div class="span-6 font-dark append-bottom last">
          <ol>
            <? foreach ( $project->ideaFiles() as $file ): $file = $fileObj->load( $file ) ?>
              <li>
                <a href="<?= $file->link() ?>" title="file"><?= $file->name ?></a>
              </li>
            <? endforeach ?>
          </ol>
        </div>
      </div>
    <? endif ?>
  </div>
    <div class="span-17 prepend-1 last">
      <? $rightquestions = $project->briefQuestions(1); ?>
      <? foreach ($rightquestions as $question): ?>
      <? if ($project->getAnswer($question->id) != null): ?>
        <div class="span-16 font-dark last">
          <div class="span-16 last box">
            <div class="span-15 last">
              <strong class="font-dark"><? echo _htmltransform($question->brief_statement) ?></strong>
            </div>
            <div class="span-15 append-bottom last">
              <?= nl2br(auto_link($project->_html->getAnswer($question->id),'url',true)) ?>
            </div>
          </div>
        </div>
      <? endif ?>
      <? endforeach ?>
        <? if ($project->project_type_id == '1' ): ?>
            <div class="span-16 last box">
      		  <div class="span-16 last append-bottom">
       		   <strong class="font-dark">Styles we are interested in</strong>
       		  </div>
	        <div class="span-16 append-bottom last">
	          <? foreach( $project->styles() as $style): ?>
	            <div class="span-16 last">
	              <strong><?= _htmltransform($style->name) ?></strong>
	            </div>
	            <div class="span-16 last">
	              <? eval("?>"._htmltransform($style->description)."<?"); ?>
	            </div>
	          <? endforeach ?>
	        </div>
	      </div>
        <? endif ?>
    </div>
 <? if( !$this->auth_user->owns($project) and !$project->ended() ): ?>
    <div class="span-24 align-right last">
      <a href="<?= site_url('idea-contests/entries/add/'.$project->id) ?>" class="action">Submit an Entry</a>
    </div>
  <? endif ?>
</div>
