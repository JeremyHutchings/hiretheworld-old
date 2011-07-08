<div id="header-yellow">
  <div class="container">
    <h1>Fill Out Your Personal Information</h1>
  </div>
</div>
<div id="content" class="container">
  <form id="contact-form" method="post" action="<?= site_url('users/processContact') ?>">
    <div class="span-24 append-1 align-right last prepend-top">
      <a class="action large" href="<?= HTW.'users/profile/'.$this->auth_user->_html->user_name ?>">Cancel</a>
      <a class="btn-submit action large" href="#">Save</a>
    </div>
    <div class="portalBlock span-24 prepend-top">
      <div class="portalHeader span-24">
        <h3>Personal Information</h3>
      </div>
      <div class="portalContent container span-24">
			
        <? if ( $this->auth_user->hasRole('Client') ): ?>
          <div class="span-24 prepend-1 append-1">
            <div class="span-8 align-right header-lg">
              <?= form_label('Company Name:','company_name') ?>
            </div>
            <div class="span-16 last">
              <?= form_input('company_name',$this->auth_user->_html->company_name,'class="required help span-4"'); ?>
            </div>
            <div class="tooltip">
              If you do not have a company please use your name
            </div>
          </div>
				<? endif ?>
				
        <div class="span-24 prepend-1 append-1 <?= $this->auth_user->hasRole('Client') ? 'prepend-top' : ''; ?>">
          <div class="span-8 align-right header-lg">
						Email:
					</div>
          <div class="span-16 last">
            <strong class="header-lg">
							<?= $this->auth_user->_html->email_address ?>
						</strong>
          </div>
        </div>

        <div class="span-24 prepend-1 append-1 prepend-top">
          <div class="span-8 align-right header-lg">First Name:</div>
          <div class="span-9 last">
            <?= form_input('first_name',$this->auth_user->_html->first_name,'class="required span-4"') ?>
          </div>
        </div>

        <div class="span-24 prepend-1 append-1 prepend-top">
          <div class="span-8 align-right header-lg">Last Name:</div>
          <div class="span-7 last">
            <?= form_input('last_name',$this->auth_user->_html->last_name,'class="required span-4"') ?>
          </div>
        </div>
        
        <div class="span-22 prepend-1 append-1 prepend-top">
          <div class="span-8 align-right header-lg">
            <?= form_label('Country:','country_id', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-7 last">
            <?= form_dropdown('country_id',$countries,$this->auth_user->address()->country_id,'class="required span-8"') ?>
          </div>
        </div>
      
        <div class="span-22 prepend-1 append-1  prepend-top">
          <div class="span-8 align-right header-lg">
            <?= form_label('Address:','street', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-14 last">
            <?= form_input('street',$this->auth_user->address()->_html->street,'class="required span-8"') ?>
          </div>
        </div>
      
        <div class="span-22 prepend-1 append-1  prepend-top">
          <div class="span-8 align-right header-lg">
            <?= form_label('City:','city', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-14 last">
            <?= form_input('city',$this->auth_user->address()->_html->city,'class="required span-8"') ?>
          </div>
        </div>
      
        <div class="span-22 prepend-1 append-1  prepend-top">
          <div class="span-8 align-right header-lg">
            <?= form_label('Zip / Postal Code:','zip_code', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-14 last">
            <?= form_input('zip_code',$this->auth_user->address()->_html->zip_code,'class="required span-4"') ?>
          </div>
        </div>
      
        <div class="span-22 prepend-1 append-1  prepend-top">
          <div class="span-8 align-right header-lg">
            <?= form_label('State / Province:','state', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-14 last" id="state-div">
            <? if( $this->auth_user->address()->country()->code == 'CA' or $this->auth_user->address()->country()->code == 'US' ): ?>
              <?= form_dropdown('state',$provinces,$this->auth_user->address()->_html->state,'class="required span-8"') ?>
            <? else: ?>
              <?= form_input('state',$this->auth_user->address()->_html->state,'class="required span-4"') ?>
            <? endif ?>
          </div>
        </div>
        
        <div class="span-22 prepend-1 append-1  prepend-top">
          <div class="span-8 align-right header-lg">
          <?= form_label('Phone Number:','phone', array('class'=>'font-dark')) ?>
          </div>
          <div class="span-14 last">
            <div class="span-14 last" id="phone-tooltip">
              <div class="left">+&nbsp;</div>
              <?= form_input('country_code',$this->auth_user->address()->countryCode(),'class="span-1 required digits"') ?>
              <?= form_input('area_code',$this->auth_user->address()->areaCode(),'class="span-2 required digits"') ?>
              <?= form_input('number',$this->auth_user->address()->phoneNumber(),'class="span-5 required digits"') ?>
              <?= form_hidden('phone_number',$this->auth_user->address()->_html->phone_number) ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <? // Need to make this section optional ?>
    <? if( $this->auth_user->hasRole('Provider') ): ?>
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
              <?= form_input('title',$user->_html->title,'class="required span-10 help"') ?>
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
              <?= form_dropdown('role_id',$roles,$user->role_id,'class="required help"') ?>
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
              <?= form_input('availability',$this->auth_user->availability,'class="required number"') ?>
            </div>
          </div>
          
          <div class="span-24 last prepend-top">
            <div class="span-7 align-right header-lg">
              <?= form_label('Preferred Hourly Rate','hourly_rate') ?>&nbsp;<b class="hint">(USD/hour)</b><b>:</b>
            </div>
            <div class="span-5">
              <?= form_input('hourly_rate',$this->auth_user->hourly_rate,'class="required number"') ?>
            </div>        
          </div>
          
          <div class="span-24 last prepend-top">
            <div class="span-7 align-right header-lg">
              <?= form_label('About Me','description') ?>
            </div>
            <div class="span-16">
              <?= form_textarea('description',$this->auth_user->_html->description,'class="span-14 last", id="objective_edit_box", maxlength="200"') ?>
            </div>        
          </div>
            
          <div class="span-22 prepend-1 append-1 prepend-top">
            <div class="span-6 align-right header-lg">
              <?= form_label('English Proficiency:','english_lvl') ?>
            </div>
            <? foreach (htw_user::$_ENGLISH_LEVEL['values'] as $id => $name): ?>
              <div class="span-3 last align-right header-sm">
                <?= form_label($name,'english_lvl') ?>
                <?= form_radio('english_lvl',$id,set_radio('english_lvl',$id,($id==$this->auth_user->english_lvl))) ?>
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

      <div class="portalBlock span-24 prepend-top" id="interest-form">
        <div class="portalHeader span-24">
          <h3>Job Categories</h3>
        </div>
        <div class="portalContent container prepend-top span-24">
          <div class="notice span-21 append-bottom prepend-1 append-1"><strong id="counter"></strong></div>
          <? foreach($categories as $category): $category = $categoryObject->load($category) ?>
            <div class="prepend-1 span-23 last category">
              <strong><?= $category->_html->name ?></strong>
            </div>
            <div class="span-22 prepend-2 last append-bottom">
              <? foreach($category->subCategories(false) as $subcategory): $subcategory = $subcategoryObject->load($subcategory) ?>
                <div class="span-7 subcategory">
                  <?= form_checkbox('subcategory_id[]',$subcategory->id,$this->auth_user->has($subcategory),'id="subcategory_'.$subcategory->id.'" class="required"') ?>     
                  <?= form_label($subcategory->_html->name,'subcategory_'.$subcategory->id,array('class'=>'font-weight-normal')) ?>
                </div>
              <? endforeach ?>
            </div>
          <? endforeach ?> 
        </div>
      </div>
    <? endif ?> 
    <div class="span-24 align-right last prepend-top">
      <a class="action large" href="<?= HTW.'users/profile/'.$this->auth_user->_html->user_name ?>">Cancel</a>
      <a class="btn-submit action large" href="#">Save</a>
    </div>
    <?= form_hidden('redirect', $redirect) ?>
    <?= form_hidden('user_id',$this->auth_user->id) ?>
		<?= form_hidden('email_addr', $this->auth_user->_html->email_address) ?>
  </form>
</div>
