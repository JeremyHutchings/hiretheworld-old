<div id="content" class="container">
    <div id="expectations">
        <h1>Welcome to HiretheWorld!</h1>
        <p>Awesome people make an awesome community. We just want to make sure we're all on the same page:</p>
        <hr />
        <div class="insidehr">
            <form id="expectations-form" action="<?= site_url("users/agreeToTerms/$application_id") ?>" method="post">

            <div class="heading">
                <? $this->load->helper('form'); ?>
                <?= form_checkbox(array('name'=>'cbox-1', 'id'=>'cbox-1', 'class'=>'required')); ?>
                <?= form_label('<b>1. I agree to receive all payments through HiretheWorld.</b>','cbox-1'); ?>
            </div>

            <div class="pgraph">
                <p>The 10% HTW fee allows us to advertise the HTW community and bring in more clients for you.</p>
                Serious violations include:
                <ul>
                    <li>Taking employers off-site</li>
                    <li>Accepting payment outside our systems</li>
                    <li>Failing to report another member who accepts payment off-site</li>
                </ul>
            </div>

            <div class="heading">
                <?= form_checkbox(array('name'=>'cbox-2', 'id'=>'cbox-2', 'class'=>'required')); ?>
                <?= form_label('<b>2. I agree to refrain from posting contact information in my cover letter.</b>','cbox-2'); ?>
            </div>

            <div class="pgraph">
                This includes:
                <ul>
                    <li>Skype</li>
                    <li>Phone</li>
                    <li>Email</li>
                    <li>Contact information in any uploaded files</li>
                    <li>External links to other sites</li>
                </ul>
            </div>

            <div class="heading">
                <?= form_checkbox(array('name'=>'cbox-3', 'id'=>'cbox-3', 'class'=>'required')); ?>
                <?= form_label('<b>3. I affirm that the information in my profile is accurate.</b>','cbox-3'); ?>
            </div>
            </form>

            <form id="disagree" action="<?= site_url("users/disagreeToTerms/$job_id") ?>"> </form>
            <div class="pgraph">
                <ul>
                    <li>Our members need to be able to trust each other.</li>
                    <li>Your profile needs to accurately reflect your abilities and experience, your hourly rate needs to be realistic and all work contained in your portfolio must be your own creation.</li>
                </ul>
            </div>
        </div>
        <hr />

        <p>To keep our community healthy, any members who are unable to respect these guidelines will face consequences ranging from a warning to an indefinite suspension. Please keep these guidelines in mind and help us make HiretheWorld an awesome place to work!</p>
        <div class="warng red">
            <p>Please note that you will not be able to apply to projects until you accept these terms.</p>
        </div>
        <a class="agree-btn action small multi-click" href="#">Agree</a>
        <a class="disagree-btn" href="#">Skip This</a>
    </div>
    <br />
</div>