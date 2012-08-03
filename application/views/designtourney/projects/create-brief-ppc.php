<div id="create-brief">
  <div class="span-24 frame border">
    <div class="span-18 last ribbon-img blue">
      <span class="ribbon-img-left"></span>
      <h1>You are creating a <?=_htmltransform( $project_type->name ) ?> Design Contest <?= $project_type->name == 'Web Page' ? "(Uncoded)" : ""; ?></h1>
      <p>Not what you want? <a href="<?= site_url('designtourney/projects/new/?step=1', true) ?>" id="go-back">Go back and choose a different design contest.</a></p>
      <span class="ribbon-img-right"></span>
    </div>
    <? if( $project_type->name == 'Custom' ) $project_type->name = 'Custom design'; ?>
    <div class="boxContent">
      <div class="prepend-top span-22 best-logo append-bottom">
        <h3> Describe the best <?=_htmltransform( strtolower( $project_type->name ) )?> design for your brand. </h3>
        <p> To get a great <?= strtolower( $project_type->name ) ?> for your business or brand, we need to know exactly what you want.  For the best <?= strtolower( $project_type->name ) ?> make sure to be as specific as you can.  Clarity helps attract the world's best designers. </p>
      </div>
      <?= form_hidden('project_type_id', $project_type->id ); ?>
      <?= form_hidden('project_type_name', $project_type->name ); ?>
      <?= form_hidden('project_generated_name', $project->name); ?>
      <div class="organization_name append-bottom span-10 append-13">
        <?= form_hidden('old_organization_name', $project->organization_name) ?>
        <?= form_label('What is the name of your organization or brand?','organization_name'); ?>
        <?= zenhelp('name', 'This name will appear in the title of your contest.') ?>
        <?= form_input( array('id'=>'organization_name','name'=>'organization_name', 'class'=>'required project_field jesusbig', 'maxlength'=>50), $project->organization_name ); ?>
      </div>

      <div class="append-bottom span-13 append-10">
        <?= form_label('What Industry is your organization in?', 'industries') ?>
        <?= zenhelp('industries', ' Chose one or more industry or business areas. This helps designers find your contest - and points them in the right direction when designing.') ?>
        <? $project_industries = extract_subelements_from_array($project->industries(), 'niche_name') ?>
        <?= form_hidden('project_industries', json_encode($project_industries)) ?>
        <? $industries = extract_subelements_from_array($industries, 'niche_name') ?>
        <? $industries = array_unique(array_merge($industries, $project_industries)) ?>
        <select id="industries" class="industries-dropdown" multiple="multiple" name="industries[]" data-placeholder="Chose any that apply, to guide designers" style="width:420px">
          <? foreach($industries as $industry) : ?>
            <option value="<?= $industry ?>" <?= ( in_array($industry, $project_industries) ) ? 'selected' : '' ?> ><?= $industry ?></option>
          <? endforeach ?>
        </select>
      </div>

      <div class="append-bottom span-13 append-10">
        <? $org_desc = $project->question( 'organization_description' ); ?>
        <?= form_label( $org_desc->question_text, $org_desc->id ); ?>
        <?= zenhelp('organization', 'A thorough description will give your designers the best chance of creating something that fits your expectations.') ?>
        <?= form_textarea( array('name'=>'question_'.$org_desc->id,'id'=>$org_desc->id, 'class'=>'required contest_question jesusbig','value'=>$project->getAnswer( $org_desc->id ), 'maxlength'=>$org_desc->max_length) ); ?>
      </div>
      <? if( strtolower( $project_type->name ) == 'web page'): ?>
        <div class="append-bottom span-13 append-10">
          <? $ex_web = $project->question( 'existing_website' ); ?>
          <?= form_label( $ex_web->question_text, $ex_web->id ); ?>
          <?= form_input( array('name'=>'question_'.$ex_web->id,'id'=>$ex_web->id, 'class'=>'project_field contest_question jesusbig','value'=>$project->getAnswer( $ex_web->id ), 'maxlength'=>$ex_web->max_length) ) ?>
        </div>
        <hr />
      <? endif ?>
      <? if ( strtolower( $project_type->name ) == 'logo' ): ?>
      <div class="logo-style span-24 append-bottom">
        <span class="span-24 append-bottom">
          <h3>What style of logo would you like?</h3>
          <?= zenhelp('style', 'Show your designers what design styles you\'re looking for.') ?>
        </span>
        <div class="span-11">
          <?= form_radio( array('id'=>'no-pref','name'=>'pref'), '0', !$project->hasStylePrefs() ); ?>
          <?= form_label('I have no preference','no-pref'); ?>
        </div>
        <div class="span-11">
          <?= form_radio( array('id'=>'pref','name'=>'pref'), '1', $project->hasStylePrefs() ); ?>
          <?= form_label('I have a specific style in mind','pref'); ?>
        </div>
        <div id="all-styles" class="<?= $project->hasStylePrefs()? '' : 'hidden' ?> span-23 last prepend-top">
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
              <label for="style_id_<?=$style->id?>"><img src="<?= site_url('application/images/projects/'. $style->image_name) ?>"/></label>
            </div>
          </div>
          <? endforeach ?>
        </div>
      </div>
      <hr/>
      <? endif ?>
      <div class="span-18 append-13 values append-bottom">
        <h3> What values should your <?= strtolower( $project_type->name ) ?> communicate </h3>
        <?= zenhelp('values', 'Click and drag the sliders to indicate what values you\'d like in your design.') ?>
        <? foreach( $sliderQuestions as $slider ): $label = explode ( ', ', $slider->question_text ); ?>
          <?
            $slider_val = $project->getAnswer($slider->id);
            if ($slider_val == '') $slider_val = 50;
          ?>

            <div class="span-22 last prepend-top prepend-2">
              <div class="span-3"><?=$label[0]?></div>
              <div class="span-8 append-1">
              <div id="question_<?= $slider->id ?>" class="value-slider"></div>
              </div>
              <div class="span-3"><?=$label[1]?></div>
            </div>
            <input type="hidden" name="question_<?= $slider->id ?>" value="<?= $slider_val ?>">
        <? endforeach ?>
      </div>
      <? if ( strtolower( $project_type->name ) == 'web page' ): ?>
        <div class="append-bottom span-13 append-10" id="num-pages">
          <?
            $num_pages = $project->question( 'number_of_pages' );
            $options = (object) json_decode( $num_pages->options );
          ?>
          <strong><?= $num_pages->question_text ?></strong>
          <? foreach( $options as $option ): ?>
            <? $radio = form_radio( array('name'=>'question_'.$num_pages->id, 'id'=>'option_'.$option->value, 'class'=>'required flipIt', 'value'=>$option->value, 'checked'=>( $project->getAnswer( $num_pages->id ) == $option->value )) ) ?>
            <?= form_label( $radio.$option->text, 'option_'.$option->value) ?>
          <? endforeach ?>
        </div>
        <div class="append-bottom span-13 append-10">
          <?
            $pages_designed = $project->question( 'which_pages' );
          ?>
          <?= form_label( $pages_designed->question_text, $pages_designed->id ) ?>
          <?= form_textarea( array('name'=>'question_'.$pages_designed->id,'id'=>$pages_designed->id, 'class'=>'contest_question jesusbig', 'value'=>$project->getAnswer( $pages_designed->id), 'max_length'=>$pages_designed->max_length) ); ?>
        </div>
      <? endif ?>
      <div class="append-bottom span-13 append-10">
        <? $targ_aud = $project->question( 'audience_description' ); ?>
        <?= form_label( $targ_aud->question_text, $targ_aud->id ); ?>
        <?= zenhelp('audience', 'Your target audience will determine what your design needs to communicate.') ?>
        <?= form_textarea( array('name'=>'question_'.$targ_aud->id,'id'=>$targ_aud->id, 'class'=>'required contest_question jesusbig','value'=>$project->getAnswer( $targ_aud->id), 'maxlength'=>$targ_aud->max_length) ); ?>
      </div>
      <div class="show-more span-23 last"><a href="#" id ="show-more">Want to be more descriptive?</a></div>
      <div id="optional-questions" class="hidden span-23 last">
      <? foreach ( $optionalQuestions as $oquestion ): ?>
          <div class="<?= $oquestion->id ?> span-10 append-13 last  append-bottom">
            <?= form_label( $oquestion->question_text, $oquestion->id ); ?>
            <?= form_textarea( array('name'=>'question_'.$oquestion->id,'id'=>$oquestion->id, 'class'=>'contest_question jesusbig', 'value'=>$project->getAnswer( $oquestion->id), 'max_length'=>$oquestion->max_length) ); ?>
          </div>
        <? endforeach ?>
      </div>
      <hr/>
      <div class="files span-13 append-10 last prepend-top">
        <?= form_label('Upload File(s)') ?>
        <span> <br/>Upload any files you think would help our designers understand what you would like in a <?= strtolower( $project_type->name ) ?>. <br/> </span>
        <? foreach($project->files() as $file): $file = $fileObj->load($file) ?>
          <a href="<?= $file->link() ?>" class="file" name="<?= $file->id ?>" target="_blank"><?= $file->name ?></a>
          <a href="#" class="file-remover" name="<?= $file->id?>">(-) Remove file</a>
          <hr />
        <? endforeach ?>
        <?= form_upload('attachment','','class="help"') ?>
      </div>
      <? if( !$this->auth_user->loggedIn() ): ?>
        <div class="span-13 append-10 last prepend-top">
          <hr />
          <h3>Contact Information</h3>
          <p>We will use your email address to create you an account. You can skip this until the last step. Or even better, you can sign in with facebook!</p>
          <p>
            <a href="<?= site_url('users/fbLogin') ?>" class="fb-login">&nbsp;</a>
          </p>
          <p>
            <strong>OR</strong>
          </p>
          <?= form_label('Email Address', 'email_address') ?>
          <br />
          <?= form_input( array('id'=>'email_address','name'=>'email_address', 'class'=>'nosave jesusbig') ); ?>
        </div>
      <? endif ?>
      <div class="span-24 align-left prepend-top append-bottom">
        <a href="#" class="action multi-click save silver cancel">Save for Later</a>
        <a href="#" id="from-create-brief" class="action confirm last">Continue</a>
      </div>
    </div>
    <div class="satisfaction-guaranteed-banner append-bottom">
      <img src="<?=site_url("application/images/banner-satisfaction-guarantee.png")?>"/>
    </div>
  </div>
</div>
