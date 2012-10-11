<div id="content" class="invite-friends-container">

  <div class="board-area">

    <div class="container">

      <div class="row">
        <div class="page-header">
          <h1 class="span12 center">Affiliate Program</h1>
        </div>
      </div>

      <div class="blurb">

        <div class="row">
          <div class="span12">
            Get paid for referring your friends and colleagues to our site!
          </div>
        </div>

        <div class="row">
          <div class="span12">
            Earn 50% of the listing fee on all design contests started from a referral.*
          </div>
        </div>

        <div class="row">
          <div class="span12">
            Make money through your website, your blog, email, Facebook, Twitter or Instant Messaging!
          </div>
        </div>

        <? if (!$this->auth_user->exists()): ?>
          <div class="row">
            <div class="span12">
              <a href="<?= site_url('users/login?redirect=REFERER') ?>">Sign in</a> or <a href="<?= site_url('users/register?redirect=REFERER') ?>">create your free account</a> to start earning a passive income today.
            </div>
          </div>
        <? endif ?>

        <div class="row">
          <div class="span12">
            <img class="affiliate-steps" src="<?= site_url('application/images/invite-your-friends/affiliate-steps.png') ?>">
          </div>
        </div>

        <div class="steps">
          <div class="row">
            <div class="span10 offset1">
              <div class="row">

                <div class="span2">
                  <p class="step1">Sign up on HiretheWorld.com</p>
                </div>
                <div class="span3">
                  <p class="step2 span2">Select your method of Advertising</p>
                </div>
                <div class="span3">
                  <p class="step3">Use this method to invite people to our site</p>
                </div>
                <div class="span2">
                  <p class="step4">Earn cash!
                </div>

              </div>
            </div>
          </div>
        </div>

      </div>

      <div class="fine-print">
        <div class="row">
          <div class="span4 offset4">
            * Excludes contest prizes and add-ons
          </div>
        </div>
        <div class="row">
          <div class="span12 guarantee">
          </div>
        </div>
      </div>

    </div>

    <div class="overlay-container">
      <div class="bottom-overlay">
        <div class="container">

        <? if (!$this->auth_user->exists()): ?>
          <div class="row">
            <div class="span4 offset4">
              <a class="btn btn-primary btn-large" href="<?= site_url('users/register?redirect=REFERER') ?>">Create Your Free Account</a>
            </div>
          </div>
        <? endif ?>

        </div>
      </div>
    </div>

  </div>

  <? if (!$this->auth_user->loggedIn()): ?>
    <div class="container">
      <div class="row">
        <div class="span11 offset0-5">
          <div class="invite-logged-out">

            <div class="row">
              <div class="span10 header">
                <h2>Ways to Advertise</h2>
                HiretheWorld provides multiple ways of advertising so you can share your link in a way that works for you.
              </div>
            </div>

            <div class="row">
              <div class="span11 login-link">
                <a href="<?= site_url('users/login?redirect=REFERER') ?>">1. Advertisement Banners</a>
              </div>
            </div>

            <div class="row">
              <div class="span11 login-link">
                <a href="<?= site_url('users/login?redirect=REFERER') ?>">2. Direct Links</a>
              </div>
            </div>

            <div class="row">
              <div class="span11 login-link">
                <a href="<?= site_url('users/login?redirect=REFERER') ?>">3. Email, Facebook or Twitter</a>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
    <?
      // Explictly return so that we don't need to deal with he rest of
      // the page.  Close div for consistency.
      echo '</div>';
      return;
    ?>
  <? endif ?>

  <div class="container" id="#invite-friends">
    <div class="row">
      <div class="span11 offset0-5">
        <div class="invite-logged-in">

          <div class="row">
            <div class="span11 header">
              <h2>Ways to Advertise</h2>
              HiretheWorld provides multiple ways of advertising so ou can share your link in a way that works for you.
            </div>
          </div>

          <div class="row">
            <div class="span11 your-friends">

              <div class="your-friends-header">
                <h4>Affiliate Program Results for <?= $this->auth_user->user_name ?></h4>
              </div>
              <div class="your-friends-footer row">
                <table class="span10 offset0-5" cellpadding="0" cellspacing="0">
                  <? $totals = $this->auth_user->getReferralTotals() ?>
                  <tr>
                    <th class="invites">Email Invites</th>
                    <th class="registrations">Registrations</th>
                    <th class="employer-action" colspan="2">Employer Actions</th>
                    <th class="freelance-action">Designer Actions</th>
                    <th class="total-earned">Total Earned <?= zenhelp(false, 'These totals include your pending referral earnings. Pending earnings are made available after three weeks if you have an account in good standing.  To view what you have been paid out, visit your <a href="'.site_url('financials').'">financial activities page</a>.') ?></th>
                  </tr>
                  <tr class="summary-subheading">
                    <td class="invites"></td>
                    <td class="registrations"></td>
                    <td class="employer-action"><em>Contests</em></td>
                    <td class="employer-action"><em>Project Payments</em></td>
                    <td class="freelance-action"></td>
                    <td></td>
                  </tr>

                  <tr class="summary-numbers">
                    <td class="invites"><?=$this->auth_user->countEmailInvites() ?></td>
                    <td class="registrations"><?=$this->auth_user->countReferrals() ?></td>
                    <td class="employer-action"><?=money($totals['contest']) ?></td>
                    <td class="employer-action"><?=money($totals['employer']) ?></td>
                    <td class="freelance-action"><?=money($totals['freelancer']) ?></td>
                    <td class="total-earned"><?=money($totals['total']) ?></td>
                  </tr>
                </table>
              </div>

            </div>
          </div>

          <div class="row">
            <div class="span11 option-expand">

              <a id="title-1" class="accordian-toggle" data-toggle="collapse" data-parent="#accordian" href="#pgraph-1">1. Advertisement Banners</a>
              <div id="pgraph-1" class="collapse accordian-container">
                <div class="accordian-content">
                  <h3>Choose a target audience for your advertisement banner.</h3>
                  <div class="row" id="choosers">
                    <div class="span3 offset1">
                      <div class="well">
                        <a href="#" id="ec-choose" class="chooser">Employers - Contests</a>
                      </div>
                    </div>
                    <div class="span3">
                      <div class="well">
                        <a href="#" id="ep-choose" class="chooser">Employers - Projects</a>
                      </div>
                    </div>
                    <div class="span3">
                      <div class="well">
                        <a href="#" id="fl-choose" class="chooser">Freelancers</a>
                      </div>
                    </div>
                  </div>

                  <div id="empl-contest" class="contest-type row">
                    <div class="span10 offset0-5">
                      <div id="sq-small">
                        <div><b>300x250</b></div>
                        <img src="http://htw.s3.amazonaws.com/static/contest_300x250_animation.gif">
                        <div class="code well">
                          <div class="code-title">Copy and Paste this in to your code:</div>
                          &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/contest_300x250_animation.gif" width=300 height=250 alt="Start a Design Contest on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
                        </div>
                      </div>
                      <div id="sq-large">
                        <div><b>336x280</b></div>
                        <img src="http://htw.s3.amazonaws.com/static/contest_336x280_animation.gif">
                        <div class="code well">
                          <div class="code-title">Copy and Paste this in to your code:</div>
                          &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/contest_336x280_animation.gif" width=336 height=280 alt="Start a Design Contest on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
                        </div>
                      </div>
                      <div id="rc-small">
                        <div><b>468x60</b></div>
                        <img src="http://htw.s3.amazonaws.com/static/contest_468x60_animation.gif">
                        <div class="code well">
                          <div class="code-title">Copy and Paste this in to your code:</div>
                          &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/contest_468x60_animation.gif" width=468 height=60 alt="Start a Design Contest on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
                        </div>
                      </div>
                      <div id="rc-large">
                        <div><b>728x90</b></div>
                        <img src="http://htw.s3.amazonaws.com/static/contest_728x90_animation.gif">
                        <div class="code well">
                          <div class="code-title">Copy and Paste this in to your code:</div>
                          &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/contest_728x90_animation.gif" width=728 height=90 alt="Start a Design Contest on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
                        </div>
                      </div>
                    </div>
                  </div>

                  <div id="empl-project" class="contest-type row">
                    <div class="span10 offset0-5">
                      <div id="sq-small">
                        <div><b>300x250</b></div>
                        <img src="http://htw.s3.amazonaws.com/static/project_300x250_animation.gif">
                        <div class="code well">
                            <div class="code-title">Copy and Paste this in to your code:</div>
                            &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/project_300x250_animation.gif" width=300 height=250 alt="Hire Designers on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
                        </div>
                      </div>
                      <div id="sq-large">
                        <div><b>336x280</b></div>
                        <img src="http://htw.s3.amazonaws.com/static/project_336x280_animation.gif">
                        <div class="code well">
                            <div class="code-title">Copy and Paste this in to your code:</div>
                            &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/project_336x280_animation.gif" width=336 height=280 alt="Hire Designers on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
                        </div>
                      </div>
                      <div id="rc-small">
                        <div><b>468x60</b></div>
                        <img src="http://htw.s3.amazonaws.com/static/project_468x60_animation.gif">
                        <div class="code well">
                            <div class="code-title">Copy and Paste this in to your code:</div>
                            &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/project_468x60_animation.gif" width=468 height=60 alt="Hire Designers on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
                        </div>
                      </div>
                      <div id="rc-large">
                        <div><b>728x90</b></div>
                        <img src="http://htw.s3.amazonaws.com/static/project_728x90_animation.gif">
                        <div class="code well">
                            <div class="code-title">Copy and Paste this in to your code:</div>
                            &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/project_728x90_animation.gif" width=728 height=90 alt="Hire Designers on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
                        </div>
                      </div>
                    </div>
                  </div>

                  <div id="freelance" class="contest-type row">
                    <div class="span10 offset0-5">
                      <div id="sq-small">
                        <div><b>300x250</b></div>
                        <img src="http://htw.s3.amazonaws.com/static/designer_300x250_animation.gif">
                        <div class="code well">
                            <div class="code-title">Copy and Paste this in to your code:</div>
                            &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/designer_300x250_animation.gif" width=300 height=250 alt="Come design on Hiretheworld today!" border=0 /&gt;&lt;/a&gt;
                        </div>
                      </div>
                      <div id="sq-large">
                        <div><b>336x280</b></div>
                        <img src="http://htw.s3.amazonaws.com/static/designer_336x280_animation.gif">
                        <div class="code well">
                            <div class="code-title">Copy and Paste this in to your code:</div>
                            &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/designer_336x280_animation.gif" width=336 height=280 alt="Come design on Hiretheworld today!" border=0 /&gt;&lt;/a&gt;
                        </div>
                      </div>
                      <div id="rc-small">
                        <div><b>468x60</b></div>
                        <img src="http://htw.s3.amazonaws.com/static/designer_468x60_animation.gif">
                        <div class="code well">
                            <div class="code-title">Copy and Paste this in to your code:</div>
                            &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/designer_468x60_animation.gif" width=468 height=60 alt="Come design on Hiretheworld today!" border=0 /&gt;&lt;/a&gt;
                        </div>
                      </div>
                      <div id="rc-large">
                        <div><b>728x90</b></div>
                        <img src="http://htw.s3.amazonaws.com/static/designer_728x90_animation.gif">
                        <div class="code well">
                            <div class="code-title">Copy and Paste this in to your code:</div>
                            &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/designer_728x90_animation.gif" width=728 height=90 alt="Come design on Hiretheworld today!" border=0 /&gt;&lt;/a&gt;
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>

            </div>
          </div>

          <div class="row">
            <div class="span11 option-expand">

              <a id="title-2" class="accordian-toggle" data-toggle="collapse" data-parent="#accordian" href="#pgraph-2">2. Direct Links</a>
              <div id="pgraph-2" class="collapse accordian-container">
                <div class="accordian-content">
                  <div class="link row">
                    <div class="span7 offset2">
                      <h3>Share your Personal Referral Link to your friends to start collecting rewards:</h3>
                      <?= form_input('referral_link', $referralLink, 'id="referral_link" class="span6" readonly') ?>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>

          <div class="row">
            <div class="span11 option-expand">

              <a id="title-3" class="accordian-toggle" data-toggle="collapse" data-parent="#accordian" href="#pgraph-3">3. Email, Facebook or Twitter</a>
              <div id="pgraph-3" class="collapse accordian-container">
                <div class="accordian-content">

                  <div class="link">
                    <h3>Use these buttons to share your Personal Referral Link to your social networks:</h3>
                    <input type="hidden" id="short-link" value="<?=$shortReferralLink ?>" />
                  </div>
                  <div class="share">

                    <div class="row">
                      <div class="span2-5 offset0-5 mail-it btn-back<?=($this->auth_user->countEmailInvites() > 0 ? '' : ' current') ?>">
                        <div class="row">
                          <button class="span2-5 share-btn mail multi-click"><p>Mail it</p></button>
                        </div>
                      </div>
                      <div class="span2-5 btn-back white">
                        <div class="row">
                          <button class="span2-5 share-btn facebook multi-click facebook-share"><p>Share it on Facebook</p></button>
                        </div>
                      </div>
                      <div class="span2-5 btn-back white">
                        <div class="row">
                          <button class="span2-5 share-btn tweet multi-click twitter-share"><p>Tweet it</p></button>
                        </div>
                      </div>
                    </div>

                    <div class="row bottom">
                      <div class="span10 offset0-5 email-area">
                        <div class="row">
                          <div class="">
                            <table class="mail-providers span2-5">
                              <tr><td><a href="#" id="gmail" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'gmail.png' ?>" alt="Gmail" class="center" height="45" /></a></td></tr>
                              <tr><td><a href="#" id="yahoo" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'yahoo.png' ?>" alt="Yahoo" class="center" height="33" /></a></td></tr>
                              <tr><td><a href="#" id="windowslive" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'hotmail.png' ?>" alt="Hotmail" class="center" height="38" /></a></td></tr>
                              <tr><td><a href="#" id="aol" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'aol.png' ?>" alt="Aol" class="center" height="36" /></a></td></tr>
                              <tr><td><a href="#" id="plaxo" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'plaxo.png' ?>" alt="Plaxo" class="center" height="33" /></a></td></tr>
                              <? if($platform == 'windows'): ?>
                                <tr><td><a href="#" id="outlook" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'outlook.png' ?>" alt="Outlook" class="center" height="38" /></a></td></tr>
                              <? elseif($platform =='mac'): ?>
                                <tr><td><a href="#" id="addressbook" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'addressbook.png' ?>" alt="Address Book" class="center" height="38" /></a></td></tr>
                              <? endif ?>
                              <tr><td class="last"><a href="#" id="manual"><p>Enter emails manually</p></a></td></tr>
                            </table>
                          </div>
                          <div class="span7-5 mail-details">
                            <div class="row email-info">
                              <div class="span6-5 offset0-5 right-side">
                                <p><?=($this->auth_user->countEmailInvites() > 0 ? 'Invite more friends! ' : '') ?>Choose an email provider to import and select which contacts you'd like to invite.</p>
                                <img src="<?= site_url('application/images/invite-your-friends/invite-friends.png') ?>">
                                <p>Write them a personalized message then sit back and watch as your friends get works done - and you earn money!</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                  </div>

                </div>
              </div>

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

</div>






<!--
<div id="invite-friends" class="container prepend-top">

  <? if( $this->auth_user->loggedIn() ): ?>
  <div class="page-width widget your-friends prepend-top">
    <div class="widget-header">
      <h4>Affiliate Program Results for <?= $this->auth_user->user_name ?></h4>
    </div>
    <div class="foot">
      <table cellpadding="0" cellspacing="0">
        <? $totals = $this->auth_user->getReferralTotals() ?>
        <tr><th>Email Invites</th><th class="registrations">Registrations</th><th colspan="2" class="employer-action">Employer Actions</th><th class="freelance-action">Designer Actions</th><th>Total Earned <?= zenhelp(false, 'These totals include your pending referral earnings. Pending earnings are made available after three weeks if you have an account in good standing.  To view what you have been paid out, visit your <a href="'.site_url('financials').'">financial activities page</a>.') ?></th></tr>
        <tr><td></td><td class="registrations"></td><td class="employer-action"><em>Contests</em></td><td class="employer-action"><em>Project Payments</em></td><td class="freelance-action"></td><td></td></tr>
        <tr class="last"><td><?=$this->auth_user->countEmailInvites() ?></td><td class="registrations"><?=$this->auth_user->countReferrals() ?></td><td class="employer-action"><?=money($totals['contest']) ?></td><td class="employer-action"><?=money($totals['employer']) ?></td><td class="freelance-action"><?=money($totals['freelancer']) ?></td><td><?=money($totals['total']) ?></td></tr>
      </table>
    </div>
  </div>

  <div id="ways" class="page-width prepend-top">
    <h1 id="title" class="align-center bold">Increase your Affiliate Income</h1>
    <p id="explanation" class="center align-center">Use these tools to share your referral link.</p>
  </div>

  <div id="accordian" class="prepend-top append-bottom">
    <a id="title-1" class="accordian-toggle" data-toggle="collapse" data-parent="#accordian" href="#pgraph-1">1. Advertisement Banners</a>
    <div id="pgraph-1" class="collapse accordian-container">
      <div class="accordian-content">
        <h3 class="prepend-top"><b>Choose a target audience for your advertisement banner.</b></h3>
        <div id="choosers" class="span-24 prepend-top append-bottom">
          <a href="#" id="ec-choose" class="chooser">Employers - Contests</a>
          <a href="#" id="ep-choose" class="chooser">Employers - Projects</a>
          <a href="#" id="fl-choose" class="chooser">Freelancers</a>
        </div>
        <hr id="line" class="span-24 hidden" />

        <div id="empl-contest" class="contest-type span-24 hidden">
          <div id="sq-small" class="span-24">
            <div><b>300x250</b></div>
            <img src="http://htw.s3.amazonaws.com/static/contest_300x250_animation.gif">
            <div class="code">
              <div class="code-title">Copy and Paste this in to your code:</div>
              &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/contest_300x250_animation.gif" width=300 height=250 alt="Start a Design Contest on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
            </div>
          </div>
          <div id="sq-large" class="span-24">
            <div><b>336x280</b></div>
            <img src="http://htw.s3.amazonaws.com/static/contest_336x280_animation.gif">
            <div class="code">
              <div class="code-title">Copy and Paste this in to your code:</div>
              &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/contest_336x280_animation.gif" width=336 height=280 alt="Start a Design Contest on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
            </div>
          </div>
          <div id="rc-small" class="span-24">
            <div><b>468x60</b></div>
            <img src="http://htw.s3.amazonaws.com/static/contest_468x60_animation.gif">
            <div class="code">
              <div class="code-title">Copy and Paste this in to your code:</div>
              &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/contest_468x60_animation.gif" width=468 height=60 alt="Start a Design Contest on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
            </div>
          </div>
          <div id="rc-large" class="span-24">
            <div><b>728x90</b></div>
            <img src="http://htw.s3.amazonaws.com/static/contest_728x90_animation.gif">
            <div class="code">
              <div class="code-title">Copy and Paste this in to your code:</div>
              &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/contest_728x90_animation.gif" width=728 height=90 alt="Start a Design Contest on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
            </div>
          </div>
        </div>

        <div id="empl-project" class="contest-type span-24 hidden">
          <div id="sq-small" class="span-24">
            <div><b>300x250</b></div>
            <img src="http://htw.s3.amazonaws.com/static/project_300x250_animation.gif">
            <div class="code">
                <div class="code-title">Copy and Paste this in to your code:</div>
                &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/project_300x250_animation.gif" width=300 height=250 alt="Hire Designers on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
            </div>
          </div>
          <div id="sq-large" class="span-24">
            <div><b>336x280</b></div>
            <img src="http://htw.s3.amazonaws.com/static/project_336x280_animation.gif">
            <div class="code">
                <div class="code-title">Copy and Paste this in to your code:</div>
                &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/project_336x280_animation.gif" width=336 height=280 alt="Hire Designers on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
            </div>
          </div>
          <div id="rc-small" class="span-24">
            <div><b>468x60</b></div>
            <img src="http://htw.s3.amazonaws.com/static/project_468x60_animation.gif">
            <div class="code">
                <div class="code-title">Copy and Paste this in to your code:</div>
                &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/project_468x60_animation.gif" width=468 height=60 alt="Hire Designers on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
            </div>
          </div>
          <div id="rc-large" class="span-24">
            <div><b>728x90</b></div>
            <img src="http://htw.s3.amazonaws.com/static/project_728x90_animation.gif">
            <div class="code">
                <div class="code-title">Copy and Paste this in to your code:</div>
                &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/project_728x90_animation.gif" width=728 height=90 alt="Hire Designers on Hiretheworld Today!" border=0 /&gt;&lt;/a&gt;
            </div>
          </div>
        </div>

        <div id="freelance" class="contest-type span-24 hidden">
          <div id="sq-small" class="span-24">
            <div><b>300x250</b></div>
            <img src="http://htw.s3.amazonaws.com/static/designer_300x250_animation.gif">
            <div class="code">
                <div class="code-title">Copy and Paste this in to your code:</div>
                &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/designer_300x250_animation.gif" width=300 height=250 alt="Come design on Hiretheworld today!" border=0 /&gt;&lt;/a&gt;
            </div>
          </div>
          <div id="sq-large" class="span-24">
            <div><b>336x280</b></div>
            <img src="http://htw.s3.amazonaws.com/static/designer_336x280_animation.gif">
            <div class="code">
                <div class="code-title">Copy and Paste this in to your code:</div>
                &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/designer_336x280_animation.gif" width=336 height=280 alt="Come design on Hiretheworld today!" border=0 /&gt;&lt;/a&gt;
            </div>
          </div>
          <div id="rc-small" class="span-24">
            <div><b>468x60</b></div>
            <img src="http://htw.s3.amazonaws.com/static/designer_468x60_animation.gif">
            <div class="code">
                <div class="code-title">Copy and Paste this in to your code:</div>
                &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/designer_468x60_animation.gif" width=468 height=60 alt="Come design on Hiretheworld today!" border=0 /&gt;&lt;/a&gt;
            </div>
          </div>
          <div id="rc-large" class="span-24">
            <div><b>728x90</b></div>
            <img src="http://htw.s3.amazonaws.com/static/designer_728x90_animation.gif">
            <div class="code">
                <div class="code-title">Copy and Paste this in to your code:</div>
                &lt;a href="<?= $referralLink ?>"&gt;&lt;img src="http://htw.s3.amazonaws.com/static/designer_728x90_animation.gif" width=728 height=90 alt="Come design on Hiretheworld today!" border=0 /&gt;&lt;/a&gt;
            </div>
          </div>
        </div>

      </div>
    </div>
    <a id="title-2" class="accordian-toggle" data-toggle="collapse" data-parent="#accordian" href="#pgraph-2">2. Direct Links</a>
    <div id="pgraph-2" class="collapse accordian-container">
      <div class="accordian-content">
        <div class="span-24 link append-bottom">
          <?= form_label('Share your Personal Referral Link to your friends to start collecting rewards:', 'referral_link') ?><br/>
          <?= form_input('referral_link', $referralLink, 'id="referral_link" readonly') ?>
        </div>
      </div>
    </div>
    <a id="title-3" class="accordian-toggle" data-toggle="collapse" data-parent="#accordian" href="#pgraph-3">3. Email, Facebook or Twitter</a>
    <div id="pgraph-3" class="collapse accordian-container">
      <div class="accordian-content">

        <div class="span-24 link">
          <p>Use these buttons to share your Personal Referral Link to your social networks:</p>
          <input type="hidden" id="short-link" value="<?=$shortReferralLink ?>" />
        </div>
        <div class="span-24 share">
          <div class="span-5 btn-back<?=($this->auth_user->countEmailInvites() > 0 ? '' : ' current') ?>"><a href="#" class="action silver share-btn mail multi-click span-4"><img src="<?= site_url('application/images').'social-email.png' ?>" alt=""/>Mail it</a></div>
          <div class="span-5 btn-back white"><a href="#" class="action silver share-btn facebook multi-click span-4 facebook-share"><img src="<?= site_url('application/images').'social-facebook.png' ?>" alt=""/>Share it on Facebook</a></div>
          <div class="span-5 btn-back white"><a href="#" class="action silver share-btn tweet multi-click span-4 twitter-share"><img src="<?= site_url('application/images').'social-twitter.png' ?>" alt=""/>Tweet it</a></div>
          <div class="span-24 bottom<?=($this->auth_user->countEmailInvites() > 0 ? ' hidden' : '') ?>">
            <div class="span-6 side-table email">
              <table>
                <tr><td><a href="#" id="gmail" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'gmail.png' ?>" alt="Gmail" class="center" height="45" /></a></td></tr>
                <tr><td><a href="#" id="yahoo" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'yahoo.png' ?>" alt="Yahoo" class="center" height="33" /></a></td></tr>
                <tr><td><a href="#" id="windowslive" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'hotmail.png' ?>" alt="Hotmail" class="center" height="38" /></a></td></tr>
                <tr><td><a href="#" id="aol" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'aol.png' ?>" alt="Aol" class="center" height="36" /></a></td></tr>
                <tr><td><a href="#" id="plaxo" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'plaxo.png' ?>" alt="Plaxo" class="center" height="33" /></a></td></tr>
                <? if($platform == 'windows'): ?>
                  <tr><td><a href="#" id="outlook" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'outlook.png' ?>" alt="Outlook" class="center" height="38" /></a></td></tr>
                <? elseif($platform =='mac'): ?>
                  <tr><td><a href="#" id="addressbook" class="email-provider"><img src="<?= site_url('application/images/invite-your-friends').'addressbook.png' ?>" alt="Address Book" class="center" height="38" /></a></td></tr>
                <? endif ?>
                <tr><td class="last"><a href="#" id="manual"><p>Enter emails manually</p></a></td></tr>
              </table>
            </div>
            <div class="span-6 side-table empty hidden">
            </div>
            <div class="span-18 right-side last">
              <div class="span-15 email-info align-center">
                <h2><?=($this->auth_user->countEmailInvites() > 0 ? 'Invite more friends! ' : '') ?>Choose an email provider to import and select which contacts you'd like to invite.</h2>
                <p>Write them a personalized message then sit back and watch as your friends get works done - and you earn money!</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <? //IF NOT LOGGED IN ?>
  <? else: ?>
  <div id="mkt-how-it-works" class="bottom">
    <div id="hiw-1" class="span-5 mkt-how frame border">
      <h2 class="box-number">1</h2>
      <div class="bottom-box">
        <h3>Sign up on HiretheWorld.com</h3>
      </div>
    </div>
    <div class="arrow-right left">&nbsp;</div>
    <div id="hiw-2" class="span-5 mkt-how frame border">
      <h2 class="box-number">2</h2>
      <div class="bottom-box">
        <h3>Select your method of Advertising</h3>
      </div>
    </div>
    <div class="arrow-right left">&nbsp;</div>
    <div id="hiw-3" class="span-5 mkt-how frame border">
      <h2 class="box-number">3</h2>
      <div class="bottom-box">
        <h3>Use this method to invite people to our site.</h3>
      </div>
    </div>
    <div class="arrow-right left">&nbsp;</div>
      <div id="hiw-4" class="span-5 mkt-how frame border last">
      <h2 class="box-number">4</h2>
      <div class="bottom-box large-text">
        <h3>Earn cash!</h3>
      </div>
    </div>
    <em class="right prepend-top">*Excludes contest prizes and add-ons or project listing fees.</em>


  <hr class="page-width prepend-top horz-rule">

  <div id="ways" class="page-width prepend-top">
    <h1 id="title" class="align-center bold">Ways to Advertise</h1>
    <p id="explanation" class="center">HiretheWorld provides multiple ways of advertising so you can share your link in a way that works for you.</p>
  </div>


  <div id="accordian" class="prepend-top append-bottom">
    <a id="title-1" class="accordian-toggle" data-toggle="collapse" data-parent="#accordian" href="#pgraph-1">1. Advertisement Banners</a>
    <div id="pgraph-1" class="collapse accordian-container in">
      <div class="accordian-content">
        <p>Choose from several sizes of advertisements for use on your blog or website. Copy and paste the HTML code provided on to your webpage, and you're ready to start sharing!</p>
        <div class="example">EXAMPLE</div>
        <div id="rc-small" class="span-24">
          <div><b>468x60</b></div>
          <img src="http://htw.s3.amazonaws.com/static/contest_468x60_animation.gif">
          <div class="temp-code">&nbsp;</div>
        </div>
      </div>
    </div>
    <a id="title-2" class="accordian-toggle" data-toggle="collapse" data-parent="#accordian" href="#pgraph-2">2. Direct Links</a>
    <div id="pgraph-2" class="collapse accordian-container">
      <div class="accordian-content">
        <div class="span-24 link append-bottom">
          <p>Direct links allow you to manually copy and paste a unique URL provided to you onto any site for sharing.</p>
          <div class="example">EXAMPLE</div>
          <div class="temp-link">&nbsp;</div>
        </div>
      </div>
    </div>
    <a id="title-3" class="accordian-toggle" data-toggle="collapse" data-parent="#accordian" href="#pgraph-3">3. Email, Facebook or Twitter</a>
    <div id="pgraph-3" class="collapse accordian-container">
      <div class="accordian-content">

        <div class="span-24 link">
          <p>The provided tool allows you to automatically share your like via email, Facebook and/or Twitter!</p>
          <input type="hidden" id="short-link" value="<?=$shortReferralLink ?>" />
        </div>
        <div class="example">EXAMPLE</div>
        <div class="span-24 temp-share">&nbsp;</div>

      </div>
    </div>
  </div>

  <hr class="page-width prepend-top horz-rule">

  <div id="ways" class="page-width prepend-top">
    <h1 id="title" class="align-center bold">Keep Track of Your Earnings</h1>
    <p id="explanation" class="center">Your earnings are always visible so it's easy to track your progress. Log in to see a quick update on your dashboard or go to the Affiliate Program page for an in-depth breakdown of your earnings and new ways to increase your cash flow.</p>
  </div>

  <div class="page-width">
    <div class="example">EXAMPLE</div>
    <div class="info-example">&nbsp;</div>
  </div>
  </div>
  <? endif ?>
</div>
-->