<div id="header-yellow">
  <div class="container">
    <h1>Fill Out Your Preferences</h1>
  </div>
</div>
<div id="content" class="container">
  <form id="contact-form" method="post" action="<?= site_url('users/processPreferences') ?>">
    <div class="span-24 append-1 align-right last prepend-top">
      <a class="action large" href="<?= HTW.'users/profile/'.$this->auth_user->_html->user_name ?>">Cancel</a>
      <a class="btn-submit action large" href="#">Save</a>
    </div>
    <div class="portalBlock span-24 prepend-top">
      <div class="portalHeader span-24">
        <h3>Preferences</h3>
      </div>
      <div class="portalContent container span-24">
        <div class="span-24 last">
          <div class="span-7 align-right header-lg">
            <?= form_label('Position Title:','title') ?>
          </div>
          <div class="span-5">
            <?= form_input('title',$user->title,'class="span-10 help"') ?>
          </div>
          <div class="tooltip">
            Write your title carefully as it will be shown in results of employer's searches.
          </div>
        </div>

        <div class="span-24 last prepend-top">
          <div class="span-7 align-right header-lg">
            <?= form_label('Primary Role:','role_id') ?>
          </div>
          <div class="span-6">
            <?= form_dropdown('role_id',$roles,$user->role_id,'class="help"') ?>
          </div>
          <div class="tooltip">
            Please choose the role that best describes you.
          </div>
        </div>

        <div class="span-24 last prepend-top">
          <div class="span-7 align-right header-lg">
            <?= form_label('Availability','availability') ?>&nbsp;<b class="hint">(hours/week)</b><b>:</b>
          </div>
          <div class="span-5">
            <?= form_input('availability',$this->auth_user->availability,'class="number"') ?>
          </div>
        </div>

        <div class="span-24 last prepend-top">
          <div class="span-7 align-right header-lg">
            <?= form_label('Preferred Hourly Rate','hourly_rate') ?>&nbsp;<b class="hint">(USD/hour)</b><b>:</b>
          </div>
          <div class="span-5">
            <?= form_input('hourly_rate',$this->auth_user->hourly_rate,'class="number"') ?>
          </div>
        </div>

        <div class="span-24 last prepend-top">
          <div class="span-7 align-right header-lg">
            <?= form_label('About Me','description') ?>
          </div>
          <div class="span-16">
            <?= form_textarea('description',$this->auth_user->description,'class="span-14 last", id="objective_edit_box", maxlength="200"') ?>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 prepend-top">
          <div class="span-6 align-right header-lg">
            <?= form_label('English Proficiency:','english_lvl') ?>
          </div>
          <? foreach (htw_user::$_ENGLISH_LEVEL['values'] as $id => $name): ?>
            <div class="span-3 last align-right header-sm">
              <?= form_label($name,'english_lvl') ?>
              <?= form_radio(array('name'=>'english_lvl','id'=>'english_lvl','value'=>$id,'checked'=>set_radio('english_lvl',$id,($id==$this->auth_user->english_lvl)))) ?>
            </div>
          <? endforeach; ?>
        </div>
        <div id="objective_caption">You have 200 characters remaining.</div>
        <? if ($this->auth_user->isInterestedIn('video')): ?>
          <div id="organisations" class="span-22 prepend-1 append-1  prepend-top">
            <div class="span-8 align-right header-lg">
              <?= form_label('Are you associated with any Schools?','', array('class'=>'font-dark')) ?>
            </div>
            <div class="span-14 last">
              <select name="organisation_id">
                <option value="">No</option>
                 <? foreach( $locations as $location ): $location = $locationObject->load($location) ?>
                  <? if( $location->numberOfOrganisations() > 0 ): ?>
                    <optgroup label="<?= $location->_html->name ?>">
                      <? foreach( $location->organisations() as $organisation ): ?>
                        <option value="<?= $organisation->id ?>" <? if ($this->vt_user->organisation_id == $organisation->id) echo 'selected'; ?>><?= $organisation->_html->name ?></option>
                      <? endforeach ?>
                    </optgroup>
                  <? endif ?>
                 <? endforeach ?>
                 <option value="other">Other</option>
              </select>
            </div>
          </div>

          <div id="other-organisation" class="span-22 prepend-1 append-1  prepend-top hidden">
            <div class="span-8 align-right header-lg">
              <?= form_label('School Name:','', array('class'=>'font-dark')) ?>
            </div>
            <div class="span-14 last">
              <?= form_input('organisation','', 'class = "font-dark span-10"') ?>
            </div>
          </div>
        <? endif ?>
      </div>
    </div>
    <div class="span-24 align-right last prepend-top">
      <a class="action large" href="<?= HTW.'users/profile/'.$this->auth_user->_html->user_name ?>">Cancel</a>
      <a class="btn-submit action large" href="#">Save</a>
    </div>
    <?= form_hidden('redirect', $redirect) ?>
    <?= form_hidden('user_id',$this->auth_user->id) ?>
		<?= form_hidden('email_addr', $this->auth_user->email_address) ?>
  </form>
</div>
