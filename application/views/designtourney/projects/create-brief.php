  <div class="container">
    <div class="span-23 box">
      <div class="title span-13 append-bottom">
        <h2> You are creating a: <?= _htmltransform( $project_type->name ) ?> Design Contest </h2>
        <p>Not what what you want? <a href="#">Go back and choose a different design contest.</a></p>
      </div>
      <div class="best-logo append-bottom">
        <h3> Describe the best logo design for your brand. </h3>
        <p> To get a great logo for your business or brand, we need to know exactly what you want.  For the best logo make sure to be as specific as you can.  Calrity helps attract the world's best designers. </p>
      </div>
      <div class="organization_name append-bottom span-10 append-13">
        <?= form_label('What is the name of your organization or brand?','organization_name'); ?>
        <?= form_textarea( array('id'=>'organization_name','name'=>'organization_name'), '' ); ?>
      </div>
      <div class="public_description append-bottom span-13 append-10">
        <?= form_label('Briefly describe what your organization or brand does in one or two sentences:','public_description'); ?>
        <?= form_input( array('id'=>'public_description','name'=>'public_description') ); ?>
      </div>
      <hr/>
      <div class="logo-style span-23">
        <span class="span-23 append-bottom"><h3> What style of logo would you like?</h3></span>
        <div class="span-11">
          <?= form_label('I have no preference','no-pref'); ?>
          <?= form_radio( array('id'=>'no-pref','name'=>'pref'), '0', true ); ?>
        </div>  
        <div class="span-11">
          <?= form_label('I have a specific style in mind','pref'); ?>
          <?= form_radio( array('id'=>'pref','name'=>'pref'), '1', false ); ?>
        </div>
        
        <div id="all-styles" class="hidden">
        <? foreach( $styles as $style): ?>
          <div class="span-9 box append-bottom">
            <div class="span-1 left">
              <?= form_checkbox(array('name'=>'style_id[]', 'id'=>'style_id[]', 'value'=>$style->id, 'checked'=>false)); ?>
            </div>
            <div class="span-8 last">
              <label for="style_id[]"><?=_htmltransform($style->name)?></label>
            </div>
            <div class="prepend-1 span-8 last">
              <?= $style->description ?>
            </div>
            <div class="span-9 last">
              <img src="<?= HTW .'application/images/projects/'. $style->image_name ?>"/>
            </div>
          </div>
          <? endforeach ?>
        </div>
      </div>
      
      <hr/>
      <div class="values">
        <h3> What values should your <?=$project_type->name ?> communicate </h3>
        <? foreach( $sliderQuestions as $slider ): $label = explode ( ', ', $slider->question_text ); ?>
            <div class="span-23 last append-bottom">
              <div class="span-3"><?=$label[0]?></div>
                <div id="<?='question_'.$slider->id?>" class="span-8 value-slider center">
              </div>
              <div class="span-3"><?=$label[1]?></div>
            </div>
            <input type="hidden" name="<?='question_'.$slider->id?>" value="50">
        <? endforeach ?>
        <div id="value-slider" class="prepend-top ui-slider-handle">
          <? //loaded via ajax on project_type pick ?>
        </div>
      </div>
      <hr/>
        
      <div class="audience span-10 append-13 last append-bottom">
        <?= form_label('Describe the target audience for this logo', 'audience'); ?>
        <?= form_textarea( array('name'=>'audience','id'=>'audience') ); ?>
      </div>
      <div class="descriptive span-23 last"><a href="#">Want to be more descriptive?</a></div>
      <a href=""></a>
      <div class="upload span-23 last">
        <?= form_label('Upload File(s)') ?>
        <span> <br/>Upload any files you think would help our designers understand what you would like in a logo. <br/> </span>
        <?= form_upload('file_1','','class="help"') ?>
      </div>
      <div class="span-24 align-left prepend-top">
        <a href="#" class="action large save cancel">Save for later</a>
        <a href="#" class="action large confirm last">Continue to next step</a>
      </div>
    </div>
  </div>

