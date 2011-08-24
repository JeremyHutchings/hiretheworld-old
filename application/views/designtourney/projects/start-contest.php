<div id="start-contest" class="container">
  <div class="span-24 box">
    <div class="span-18 last ribbon-img blue">
      <span class="ribbon-img-left"></span>
      <h1> You are creating a: <?=_htmltransform($project_type->name)?> Design Contest </h1>
      <p>Not what what you want? <a href="#" id="go-back">Go back and choose a different design contest.</a></p>
      <span class="ribbon-img-right"></span>
    </div>
    <div class="boxContent">
      <div class="span-23 prepend-top append-bottom">
      	<h2> Your Contest is Ready to Start!</h2>
        <span> You may edit the title for your contest but you must have the words 'Logo Design' so designers can easily see what your contest is.<br/>  Keep in mind this is the first thing designers will see. </span>
      </div>
      <div class="button-container silver span-19 append-bottom">
      	<label for="name" class="span-10 last append-10">Contest Title:</label>
        <span class="contest-name"><?= $project->name ?></span>
      	<a href="#" id="edit-contest-name">Edit?</a>
        <br />
        <?= form_input('name',strip_tags( $project->name ),'class="hidden required span-15" contains="'.$project->projectType()->name.' Design"') ?>
      </div>
      <hr class="append-bottom"/>
      <div class="span-23 last">
        <div class="span-2">
          <?= form_radio(array('name'=>'payment_method_id','id'=>'add','value'=>'','checked'=>count( $this->auth_user->paymentMethods() ) == 0)) ?>
        </div>
        <div class="span-21 last">
          <?= form_label('Add a new Card', 'add')  ?>
        </div>
      </div>
      <div id="new-card" class="span-23 append-bottom">
        <div class="span-23">
          <div class="span-4 text-right">
            <?= form_label('Card Owner','cardOwner') ?>
          </div>
          <div class="span-19 last">
            <?= form_input('cardOwner','') ?>
          </div>
        </div>
        <div class="span-23">
          <div class="span-4 text-right">
            <?= form_label('Card Number','cardNumber') ?>
          </div>
          <div class="span-19 last">
            <?= form_input('cardNumber','','class="digits forget"') ?>
          </div>
        </div>
        <div class="span-23">
          <div class="span-4 text-right">
            <?= form_label('Expiry','expMonth') ?>
          </div>
          <div class="span-19 last">
            <?= form_dropdown('expMonth',$months) ?>
            <?= form_dropdown('expYear',$years) ?>
          </div>
        </div>
        <div class="span-23">
          <div class="span-4 text-right">
            <?= form_label('CVD / CVV','CVDNumber') ?>
          </div>
          <div class="span-19 last">
            <?= form_input('CVDNumber','','class="digits forget"') ?>
          </div>
        </div>
        <div class="span-23">
          <div class="span-4 text-right">
            <?= form_label('Country','countryCode') ?>
          </div>
          <div class="span-19 last">
            <?= form_dropdown('countryCode',$countries,$this->auth_user->address()->country()->_html->code) ?>
          </div>
        </div>
        <div class="span-23">
          <div class="span-4 text-right">
            <?= form_label('Address 1','address1') ?>
          </div>
          <div class="span-19 last">
            <?= form_input('address1','') ?>
          </div>
        </div>
        <div class="span-23">
          <div class="span-4 text-right">
            <?= form_label('Address 2','address2') ?>
          </div>
          <div class="span-19 last">
            <?= form_input('address2','') ?>
          </div>
        </div>
        <div class="span-23">
          <div class="span-4 text-right">
            <?= form_label('City','city') ?>
          </div>
          <div class="span-19 last">
            <?= form_input('city','') ?>
          </div>
        </div>
        <div class="span-23">
          <div id="province" class="hidden">
            <div class="span-4 text-right">
              <?= form_label('State / Province','provinceCode') ?>
            </div>
            <div class="span-19 last">
              <select name="provinceCode"></select>
            </div>
          </div>
        </div>
        <div class="span-23">
          <div class="span-4 text-right">
            <?= form_label('Zip / Postal Code','postalCode') ?>
          </div>
          <div class="span-19 last">
            <?= form_input('postalCode','') ?>
          </div>
        </div>
        <div class="span-23">
          <div class="span-4 text-right">
            <?= form_label('Phone','phone') ?>
          </div>
          <div class="span-19 last">
            <?= form_input('phone','','class="digits"') ?>
          </div>
        </div>
      </div>
    </div>
    <div class="satisfaction-guaranteed-banner append-bottom span-24">
      <img src="<?=HTW."application/images/banner-satisfaction-guarantee.png"?>"/>
    </div>
  </div>
</div>
