<div id="freelance-info">
  <div id="step-1">
    <h3>As a designer, you may want to take advantage of our daily digest emails which let you know about new jobs and projects.</h3>
    <div id="checkboxes" class="last">
        <?= form_checkbox('','','checked','class="selectAll"') ?>
        <?= form_label('I want to hear about new projects!', 'jobs') ?>
        <?= form_checkbox('','','checked','class="selectAll"') ?>
        <?= form_label('I want to hear about new contests!', 'jobs') ?>
    </div>
    <h4>What day of the week would you like to recieve these emails?</h4>
    <div id="days-list" class="last append-bottom">
      <div id="sunday" class="day">Su</div>
      <div id="monday" class="day selected-button">Mo</div>
      <div id="tuesday" class="day">Tu</div>
      <div id="wednesday" class="day selected-button">We</div>
      <div id="thursday" class="day">Th</div>
      <div id="friday" class="day selected-button">Fr</div>
      <div id="saturday" class="day">Sa</div>
    </div>
    <hr />
    <h3>What design skills do you have?</h3>
    <div id="skills">
    <?
    foreach ($skills as $category => $skill_list):
      // Filter out 'Other' category
      if ($category != "Other Custom Project"):
      ?>
        <ul class="skilllists">
          <?
          foreach ($skill_list as $index => $skill):
            if ($index % $split_point == 0):
              if ((sizeof($skill_list) - $index) <= $split_point):
                if ((sizeof($skill_list) % $split_point) > 0):
                  $margin = (($split_point - (sizeof($skill_list) % $split_point)) * 40);
                else:
                  $margin = 0;
                endif;
                echo '<ul class="taglist span-5 last" style="margin-bottom:'.$margin.'px">';
              else:
                echo '<ul class="taglist span-5">';
              endif;
            endif;

            if ($index % $split_point == ($split_point - 1) || ($index == (sizeof($skill_list)-1))):
              echo '<li class="bottom-line">';
            else:
              echo '<li>';
            endif;

            $toecho = '<a class="taglink span-5" href="#">'
            .'<span class="skillname">'.$skill->name.'</span>'
            .'</a>'
            .'</li>';
            echo $toecho;

            if (($index % $split_point == ($split_point - 1)) || ($index == (sizeof($skill_list)-1))):
              echo '</ul>';
            endif;

          endforeach;
          ?>
        </ul>
      <?
      endif;
    endforeach;
    ?>
    </div>
    <div class="space">&nbsp;</div>
    <a href="#" id="next" class="action jesusbig multi-click">Next</a>
  </div>
  <div id="step-2" class="hidden">
    <div id="expectations">
        <h1>HiretheWorld's Community Expectations</h1>
        <p>To keep our community fair and competitive, we need to ensure all of our members understand what is expected of them:</p>
        <hr />
        <div class="insidehr">

            <div class="heading">
                <? $this->load->helper('form'); ?>
                <?= form_checkbox(array('name'=>'cbox-1', 'id'=>'cbox-1', 'class'=>'required')); ?>
                <?= form_label('<b>1. I agree to receive all payments through HiretheWorld.</b>','cbox-1'); ?>
            </div>

            <div class="pgraph">
                The following violations severely damage our community:
                <ul>
                    <li>Accepting or encouraging payment outside of HiretheWorld.</li>
                    <li>Failing to report any attempt by another member to pay or accept payment outside of HiretheWorld.</li>
                </ul>
                <p><strong>Note:</strong> Your commitment to keeping payments going through HiretheWorld continues for the length of your relationship with clients found on HTW.</p>
            </div>

            <div class="heading">
                <?= form_checkbox(array('name'=>'cbox-2', 'id'=>'cbox-2', 'class'=>'required')); ?>
                <?= form_label('<b>2. I agree to refrain from posting contact information in my cover letter.</b>','cbox-2'); ?>
            </div>

            <div class="pgraph">
                Help us keep applications fair by not sharing the following information in your application/cover letter:
                <ul>
                    <li>Messaging systems (Skype, Gchat etc.)</li>
                    <li>Phone</li>
                    <li>Email</li>
                    <li>Contact information in any uploaded files</li>
                    <li>External links to other sites</li>
                </ul>
                <p><strong>Note:</strong> Sharing this information after receiving a message from the employer is welcome.</p>
            </div>

            <div class="heading">
                <?= form_checkbox(array('name'=>'cbox-3', 'id'=>'cbox-3', 'class'=>'required')); ?>
                <?= form_label('<b>3. I agree to contact HiretheWorld if I have an idea, a suggestion or feedback.</b>','cbox-3'); ?>
            </div>

            <div class="pgraph">
                <ul>
                    <li>Don't be shy, tell us what we can do to help build the world's best online work community!</li>
                    <li>Feel free to call (1-888-771-9675), skype (evan.hiretheworld), or email (support@hiretheworld.com).</li>
                </ul>
            </div>
        </div>
        <div class="space">&nbsp;</div>
        <hr />

        <p>To keep our community healthy, any members who are unable to respect these guidelines will face consequences ranging from a warning to an indefinite suspension. Please keep these guidelines in mind and help us make HiretheWorld an awesome place to work!</p>
        <div class="warng red">
            <p>Please note that you will not be able to apply to projects until you accept these terms.</p>
        </div>
        <a class="agree-btn action jesusbig multi-click" href="#">Yes, I Agree</a>
        <a class="disagree-btn" href="#">Skip This</a>
    </div>
  </div>
</div>