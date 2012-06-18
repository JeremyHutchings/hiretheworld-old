<div id="content" class="container">
    <div id="expectations">
        <h1>HiretheWorld's Community Expectations</h1>
        <p>To keep our community fair and competitive, we need to ensure all of our members understand what is expected of them:</p>
        <hr />
        <div class="insidehr">
            <form id="expectations-form" action="<?= site_url("users/agreeToTerms/$application_id") ?>" method="post">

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
            </form>

            <form id="disagree" action="<?= site_url("users/disagreeToTerms/$job_id") ?>"> </form>
            <div class="pgraph">
                <ul>
                    <li>Don't be shy, tell us what we can do to help build the world's best online work community!</li>
                    <li>Feel free to call (1-888-771-9675), skype (evan.hiretheworld), or email (support@hiretheworld.com).</li>
                </ul>
            </div>
        </div>
        <hr />

        <p>To keep our community healthy, any members who are unable to respect these guidelines will face consequences ranging from a warning to an indefinite suspension. Please keep these guidelines in mind and help us make HiretheWorld an awesome place to work!</p>
        <div class="warng red">
            <p>Please note that you will not be able to apply to projects until you accept these terms.</p>
        </div>
        <a class="agree-btn action small multi-click" href="#">Yes, I Agree</a>
        <a class="disagree-btn" href="#">Skip This</a>
    </div>
    <br />
</div>