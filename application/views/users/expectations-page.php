<div id="content" class="container">
    <div class="expectations">
        <h1> Expectations! </h1>
        <p>To create a community where everybody can make a living working online, we need our members to follow these guidelines:</p>
        <hr />

        <form id="expectations-form" action="<?= site_url('users/agreeToTerms') ?>" method="post">

        <div class="heading">
            <? $this->load->helper('form'); ?>
            <?= form_checkbox(array('name'=>'cbox-1', 'id'=>'cbox-1', 'class'=>'required')); ?>
            <?= form_label('<b>1. I agree to receive all payments through HiretheWorld.</b>','cbox-1'); ?>
        </div>

        <p class="pgraph">The 10% contribution we receive from payments you earn allows us to advertise the HTW community and bring in more employers for you to work with. Taking employers off-site, accepting payment outside our systems, or failing to report any attempt of another member to take work off-site severely damages our community.</p>

        <div class="heading">
            <?= form_checkbox(array('name'=>'cbox-2', 'id'=>'cbox-2', 'class'=>'required')); ?>
            <?= form_label('<b>2. I agree to refrain from posting contact information in my cover letter.</b>','cbox-2'); ?>
        </div>

        <div class="pgraph">
            <p>Sharing contact information can be important when it comes to working together on a project, but the initial cover letter is not the place for this. To keep our community healthy we need our employers to get used to using HiretheWorld as their home base for communication. Immediately inviting employers to contact you through other methods causes confusion and can lead to employers leaving the site. This includes:</p>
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
        <form id="disagree" action="<?= site_url('users/disagreeToTerms') ?>"> </form>
        <p class="pgraph">Building a successful community requires trust. Many of our features are designed to build or enhance trust. For employers to feel comfortable working with you, your profile needs to accurately reflect your abilities and experience, your hourly rate needs to be realistic and all work contained in your portfolio must be your own creation.</p>
        <hr />
        <p>To keep our community healthy, any members who are unable to respect these guidelines will face consequences ranging from a warning to an indefinite suspension. Please keep these guidelines in mind and help us make HiretheWorld an awesome place to work!</p>
        <div class="warng red">
            <p>Please note that refusal of these terms will result in an account suspension and you will not be able to access your account without contacting HireTheWorld.</p>
        </div>
        <a class="agree-btn action small multi-click" href="#">Agree</a>
        <a class="disagree-btn action small multi-click" href="#">Disagree</a>
    </div>
    <br />
</div>