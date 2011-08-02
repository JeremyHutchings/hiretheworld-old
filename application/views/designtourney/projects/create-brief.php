<div id="create-brief">
	<div class="container">
    <div class="span-23 box">
      <div class="title span-13 append-bottom">
        <h2> You are creating a: Logo Design Contest </h2>
        <p>Not what what you want? <a href="#">Go back and choose a different design contest.</a></p>
      </div>
      <div class="best-logo append-bottom">
        <h3> Describe the best logo design for your brand. </h3>
        <p> To get a great logo for your business or brand, we need to know exactly what you want.  For the best logo make sure to be as specific as you can.  Calrity helps attract the world's best designers. </p>
      </div>
      <div class="organization append-bottom">
        <?= form_label('What is the name of your organization or brand?','organization'); ?>
        <?= form_textarea( array('id'=>'organization','name'=>'organization') ); ?>
      </div>
      <div class="describe append-bottom">
        <?= form_label('Briefly describe what your organization or brand does in one or two sentences:'); ?>
        <?= form_input( array('id'=>'organization','name'=>'describe') ); ?>
      </div>
      <hr/>
      <div class="logo-style span-23">
        <span class="span-23"><h3> What style of logo would you like?</h3></span>
        <div class="span-11">
          <?= form_label('I have no preference','no-pref'); ?>
          <?= form_radio( array('id'=>'no-pref','name'=>'pref'), '0', true ); ?>
        </div>
        <div class="span-11">
          <?= form_label('I have a specific style in mind','pref'); ?>
          <?= form_radio( array('id'=>'pref','name'=>'pref'), '1', false ); ?>
        </div>
      </div>
        <hr/>
        <div class="values">
          <h3> What values should your logo communicate </h3>
          <? // sliders ?>
        </div>
        <hr/>
        <div class="audience">
          <?= form_label('Describe the target audience for this logo', 'audience'); ?>
          <?= form_textarea( array('name'=>'audience','id'=>'audience') ); ?>
        </div>
        <a href=""></a>
        <div class="upload">
        </div>
      </div>
    </div>
	</div>
</div>