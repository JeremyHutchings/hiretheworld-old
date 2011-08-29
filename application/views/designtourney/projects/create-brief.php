<div class="container">
  <div class="span-24 box">
    <div class="span-18 last ribbon-img blue">
      <span class="ribbon-img-left"></span>
      <h1>You are creating a: <?=_htmltransform( $project_type->name ) ?> Design Contest</h1>
      <p>Not what what you want? <a href="#" id="go-back">Go back and choose a different design contest.</a></p>
      <span class="ribbon-img-right"></span>
    </div>
    <div class="boxContent">
      <div class="prepend-top span-22 best-logo append-bottom">
        <h3> Describe the best <?=_htmltransform($project_type->name)?> design for your brand. </h3>
        <p> To get a great <?= strtolower( $project_type->name ) ?> for your business or brand, we need to know exactly what you want.  For the best logo make sure to be as specific as you can.  Clarity helps attract the world's best designers. </p>
      </div>
      <?= form_hidden('project_type_id', $project_type->id ); ?>
      <?= form_hidden('project_type_name', $project_type->name ); ?>
      <?= form_hidden('project_generated_name', $project->name); ?>
      <div class="organization_name append-bottom span-10 append-13">
        <?= form_label('What is the name of your organization or brand?','organization_name'); ?>
        <?= form_input( array('id'=>'organization_name','name'=>'organization_name', 'class'=>'required project_field'), $project->organization_name ); ?>
      </div>
      <div class="organization_description append-bottom span-13 append-10">
        <?= form_label('Briefly describe what your organization or brand does in one or two sentences:','organization_description'); ?>
        <?= form_textarea( array('id'=>'organization_description','name'=>'organization_description', 'class'=>'required project_field'), $project->organization_description ); ?>
      </div>
      <hr/>
      <? if ( $project->project_type_id == 1 ): ?>
      <div class="logo-style span-24 append-bottom">
        <span class="span-24 append-bottom"><h3> What style of logo would you like?</h3></span>
        <div class="span-11">            
          <?= form_radio( array('id'=>'no-pref','name'=>'pref'), '0', !$project->styles() ); ?>
          <?= form_label('I have no preference','no-pref'); ?>
        </div>  
        <div class="span-11">
          <?= form_radio( array('id'=>'pref','name'=>'pref'), '1', $project->styles() ); ?>
          <?= form_label('I have a specific style in mind','pref'); ?>
        </div>
        <div id="all-styles" class="<?= $project->styles()? '' : 'hidden' ?> span-23 last prepend-top">
          <h3 class="span-24">Choose the style you would like your logo to be:</h3>
        <? foreach( $styles as $style): ?>
          <div class="span-10 grey-box logo-style-box append-bottom">
            <div class="span-1 left">
              <?= form_checkbox(array('name'=>'style_id[]', 'id'=>'style_id_'.$style->id, 'value'=>$style->id, 'checked'=>$project->hasStyle( $style ))); ?>
            </div>
            <div class="span-9 last">
              <label for="style_id_<?=$style->id?>"><?=_htmltransform($style->name)?></label>
            </div>
            <div class="prepend-1 span-9 append-bottom grey last">
              <?= $style->description ?>
            </div>
            <div class="span-10 center last">
              <label for="style_id_<?=$style->id?>"><img src="<?= HTW .'application/images/projects/'. $style->image_name ?>"/></label>
            </div>
          </div>
          <? endforeach ?>
        </div>
      </div>
      <hr/>
      <? endif ?>
      <div class="span-24 values append-bottom">
        <h3> What values should your <?= strtolower( $project_type->name ) ?> communicate </h3>
        <? foreach( $sliderQuestions as $slider ): $label = explode ( ', ', $slider->question_text ); ?>
            <div class="span-22 last prepend-top prepend-2">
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
      <hr/>
      <div id="mandatory-questions" class="span-23 last">
      <? foreach ( $mandatoryQuestions as $mquestion ): ?>
        <? if( $mquestion->type != project::$_QUESTION_TYPES['radio'] ): ?>
          <div class="<?= $mquestion->id ?> span-10 append-13 last append-bottom">
            <?= form_label( $mquestion->question_text, $mquestion->id ); ?>
            <?= form_textarea( array('name'=>'question_'.$mquestion->id,'id'=>$mquestion->id, 'class'=>'required contest_question','value'=>$project->getAnswer( $mquestion->id)) ); ?>
          </div>
        <? else: ?>
          <div class="<?= $mquestion->id ?> span-10 append-13 last append-bottom">
            <?= form_label( $mquestion->question_text, $mquestion->id ); ?>
            <? $options = (object) json_decode( $mquestion->options ); ?>
            <? foreach( $options as $option ): ?>
              <br />
              <?= form_radio( array('name'=>'question_'.$mquestion->id, 'id'=>'option_'.$option->value, 'class'=>'required contest_question', 'value'=>$option->value, 'checked'=>( $project->getAnswer( $mquestion->id ) == $option->value)) ) ?>
              <?= form_label( $option->text, 'option_'.$option->value ) ?>
            <? endforeach ?>
          </div>
        <? endif ?>
      <? endforeach ?>
      </div>
      <div class="show-more span-23 last"><a href="#" id ="show-more">Want to be more descriptive?</a></div>
      <div id="optional-questions" class="hidden span-23 last">
      <? foreach ( $optionalQuestions as $oquestion ): ?>
          <div class="<?= $oquestion->id ?> span-10 append-13 last  append-bottom">
            <?= form_label( $oquestion->question_text, $oquestion->id ); ?>
            <?= form_textarea( array('name'=>'question_'.$oquestion->id,'id'=>$oquestion->id, 'class'=>'contest_question', 'value'=>$project->getAnswer( $oquestion->id)) ); ?>
          </div>
        <? endforeach ?>
      </div>
      <div class="files span-13 append-10 last">
        <?= form_label('Upload File(s)') ?>
        <span> <br/>Upload any files you think would help our designers understand what you would like in a logo. <br/> </span>
        <? foreach($project->files() as $file): $file = $fileObj->load($file) ?>
          <a href="<?= $file->link() ?>" class="file" name="<?= $file->id ?>"><?= $file->name ?></a>
          <a href="#" class="file-remover" name="<?= $file->id?>">(-) Remove file</a>
          <hr />
        <? endforeach ?>
        <?= form_upload('file_1','','class="help"') ?>
      </div>
      <div class="span-24 align-left prepend-top append-bottom">
        <a href="#" id="from-create-brief" class="action large confirm last">Continue</a>
        <a href="#" class="action large save silver cancel">Save for Later</a>
      </div>
    </div>
    <div class="satisfaction-guaranteed-banner append-bottom">
      <img src="<?=HTW."application/images/banner-satisfaction-guarantee.png"?>"/>
    </div>
  </div>
</div>
