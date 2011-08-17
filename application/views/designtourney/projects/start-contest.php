<div id="start-contest" class="container">
  <div class="span-23 box">
    <div class="boxContent">
      <div class="title span-13 last append-bottom">
        <h2> You are creating a: Standard Logo Design Contest </h2>
        <p>Not what what you want? <a href="#" id="go-back">Go back and choose a different design contest.</a></p>
      </div>
      
      <div class="span-23 last append bottom">
      	<h2> Your Contest is Ready to Start!</h2>
        <span> You may edit the title for your contest but you must have the words 'Logo Design' so designer can easily see what your contest is.<br/>  Keep in mind this is the first thing designiers will see. </span>
      </div>
      
      <div class="grey box span-20">
      	<label for="name" class="span-10 last append-10">Contest Title:</label>
        <span class="contest-name"></span>
      	<a href="#" class="edit-contest-name">Edit?</a>
      </div>
          <div class="span-24 last">
            <div class="span-2">
              <?= form_radio(array('name'=>'payment_method_id','id'=>'add','value'=>'','checked'=>count( $this->auth_user->paymentMethods() ) == 0)) ?>
            </div>
            <div class="span-22 last">
              <?= form_label('Add a new Card', 'add')  ?>
            </div>
          </div>
          <div id="new-card" class="">
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Card Owner','cardOwner') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('cardOwner','') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Card Number','cardNumber') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('cardNumber','','class="digits forget"') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Expiry','expMonth') ?>
              </div>
              <div class="span-20 last">
                <?= form_dropdown('expMonth',$months,'','class="span-3"') ?>
                <?= form_dropdown('expYear',$years,'','class="span-3"') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('CVD / CVV','CVDNumber') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('CVDNumber','','class="digits forget"') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Country','countryCode') ?>
              </div>
              <div class="span-20 last">
                <?= form_dropdown('countryCode',$countries,$this->auth_user->address()->country()->_html->code) ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Address 1','address1') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('address1','') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Address 2','address2') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('address2','') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('City','city') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('city','') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div id="province" class="hidden">
                <div class="span-4">
                  <?= form_label('State / Province','provinceCode') ?>
                </div>
                <div class="span-20 last">
                  <select name="provinceCode"></select>
                </div>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Zip / Postal Code','postalCode') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('postalCode','') ?>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-4">
                <?= form_label('Phone','phone') ?>
              </div>
              <div class="span-20 last">
                <?= form_input('phone','','class="digits"') ?>
              </div>
            </div>
          </div>
      
      
      </form>
    
    </div>
  </div>
</div>
