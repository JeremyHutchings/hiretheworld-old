<? if( !$this->auth_user->owns($project) and !$project->ended() ): ?>
<div class="span-24 align-right last append-bottom">
  <a href="<?= HTW.'designtourney/entries/add/'.$project->id ?>" class="action">Submit Entry</a>
</div>
<? endif ?>
<div id="brief" class="span-24 last">
  <? // LEFT SECTION ?>
  <div class="span-6 frame grey">
    <h3>Project Type</h3>
    <?
      if( strtolower( $project->projectType()->_html->name ) == 'web page' ) {
        $num_of_pages = $project->getAnswer( $project->question('number_of_pages')->id );
        $desc = str_replace( '1-5', $num_of_pages, $project->projectType()->_html->description );
      }
      else
        $desc = $project->projectType()->_html->description;
    ?>
    <p><?= $desc ?></p>
    <hr/>
    <h3>Project Name</h3>
    <p><?= $project->_html->organization_name ?></p>
    <? $leftquestions = $project->briefQuestions(0); ?>
    <? foreach( $leftquestions as $question ): ?>
      <? if( $project->getAnswer($question->id ) != null): ?>
        <hr/>
        <h3><? echo _htmltransform($question->brief_statement) ?></h3>
        <p><?= $project->_html->getAnswer($question->id) ?></p>
      <? endif?>
    <? endforeach?>
    <? if( count( $project->files() ) ): ?>
      <hr/>
      <h3>Files</h3>
      <? foreach( $project->files() as $file ): $file = $fileObj->load( $file ) ?>
        <p><a href="<?= $file->link() ?>" title="Download <?= $file->name ?>"><?= $file->name ?></a></p>
      <? endforeach ?>
    <? endif ?>
  </div>
  <? // RIGHT SECTION ?>
  <div class="span-17 last">
    <h3>Contest summary</h3>
    <p><?= $project->_html->public_description ?></p>
    <? $rightquestions = $project->briefQuestions(1); ?>
    <? foreach ($rightquestions as $question): ?>
    <? if ($project->getAnswer($question->id) != null): ?>
    <div class="span-17 append-bottom">
      <h3><? echo _htmltransform($question->brief_statement) ?></h3>
      <p><?= nl2br(auto_link($project->_html->getAnswer($question->id),'url',true)) ?></p>
    </div>
    <? endif ?>
    <? endforeach ?>
    <? if ($project->project_type_id == '1' ): ?>
    <div class="span-17">
      <h3>Styles we are interested in:</h3>
      <? foreach( $project->styles() as $style): ?>
        <div class="span-16 last">
          <strong><?= _htmltransform($style->name) ?></strong>
        </div>
        <div class="span-16 last">
          <?= $style->description ?>
          <img src="<?= site_url('application/images/projects/'.$style->image_name) ?>" alt="example of <?= $style->name ?>" />
        </div>
      <? endforeach ?>
    </div>
    <? endif ?>
    <? $sliderQuestions = $project->questions( false, 'slider' ); ?>
    <? if( count($sliderQuestions) > 0 ): ?>
    <div class="span-24 values prepend-top append-bottom">
      <h3> What values should our <?= strtolower( $project_type->name ) ?> communicate </h3>
      <? foreach( $sliderQuestions as $slider ): $label = explode ( ', ', $slider->question_text ); ?>
          <div class="span-22 last prepend-top prepend-1">
            <div class="span-3"><?=$label[0]?></div>
            <div class="span-8 append-1">
              <div id="<?='question_'.$slider->id?>" class="value-slider"></div>
            </div>
            <div class="span-3 last"><?=$label[1]?></div>
          </div>
          <? $slider_val = $project->getAnswer($slider->id); if ($slider_val == ''): $slider_val = 50; endif; ?>
          <input type="hidden" name="<?='question_'.$slider->id?>" value="<?=$slider_val?>">
      <? endforeach ?>
    </div>
    <? endif ?>
  </div>
</div>
<? if( !$this->auth_user->owns($project) and !$project->ended() ): ?>
<div class="span-24 align-right prepend-top append-bottom last">
  <a href="<?= HTW.'designtourney/entries/add/'.$project->id ?>" class="action">Submit Entry</a>
</div>
<? endif ?>
