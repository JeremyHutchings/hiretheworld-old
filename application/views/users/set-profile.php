<div id="create-profile">
  <div class="container">
    <!--- Page Header Starts -->
    <div class="page-header">
      <div class="row">
        <h1 class="span10">Create your profile</h1>
      </div>
    </div>

    <div class="row">
      <div class="modal hide" id="progress-modal">
        <div class="modal-body">
          <p class="bold status">Preparing to upload your file!</p>
          <div class="progress progress-striped">
            <div class="bar"></div>
          </div>
        </div>
      </div>
      <div class="span12">
        <div class="well well-white">
          <div class="row">
            <div class="span6 horiz-center">
              <form action="<?= site_url('users/setProfile/true') ?>" method="post" id="create-profile-form" enctype="multipart/fom-data">

                <div class="chars-remaining">100 characters remaining</div>
                <?= form_textarea( array('name'=>'about', 'id'=>'about', 'maxlength'=>'100', 'class'=>'span5', 'rows'=>4, 'placeholder'=>'Tell us a little bit about yourself') ) ?>

                <? $skills = extract_subelements_from_array($skills, 'name') ?>
                <select id="skills" class="skills-dropdown" multiple="multiple" name="skills[]" data-placeholder="Enter your areas of expertise (i.e. logo, website)" style="width:483px;" width="882">
                  <? foreach($skills as $skill) : ?>
                    <option value="<?= $skill ?>"><?= $skill ?></option>
                  <? endforeach ?>
                </select>

                <?= form_input( array('name'=>'school_name', 'id'=>'school_name', 'placeholder'=>'Your Company or School', 'class'=>'span5') ) ?>

                <?= form_dropdown( 'countryCode', $countries, $this->auth_user->address()->country_id, 'id="countryCode" class="span2-5"' ) ?>
                <?= form_dropdown( 'provinceCode-select', array(), null, 'id="provinceCode-select" class="span2-5 provinceCode hide"' ) ?>
                <?= form_input( array('name'=>'provinceCode-input', 'id'=>'provinceCode-input', 'class'=>'span2-5 provinceCode', 'placeholder'=>'Province/State') ) ?>
                <?= form_hidden('province') ?>
                <?= form_input( array('name'=>'city', 'id'=>'city', 'class'=>'span2-5', 'placeholder'=>'City', 'value'=>$this->auth_user->address()->city) ) ?>

                <label class="checkbox">
                  <?= form_checkbox('show_name', 1, true, 'id="show_name"') ?> <strong>Display my real name when people view my portfolio</strong>
                </label>

                <div class="row">
                  <div id="avatar-holder" class="span">
                  </div>
                  <div class="span4">
                    <div class="row">
                      <a href="#" id="upload-link" class="span3">Upload Your Avatar</a>
                      <?= form_upload( array('name'=>'image', 'id'=>'upload_button', 'class'=>'hide') ) ?>
                    </diV>
                    <div class="row visible-desktop">
                      <ul class="span4">
                        <li>Presenting a professional image makes you more appealing to the client.</li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="tips span5">
                  <p class="span3 text-right handwriting dark visible-desktop save-tip">
                    Don't worry: you can always<br /> change things later :)
                  </p>
                  <button class="btn btn-success btn-xlarge pull-right" id="submit-button">Done</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>