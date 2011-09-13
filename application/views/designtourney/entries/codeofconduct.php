<div id="code-of-conduct">
  <div id="header-yellow">
    <h1 class="container append-bottom">HiretheWorld Design Contests Code of Conduct</h1>
  </div>
  <div class="container">
    <div class="span-24 append-bottom">
      <h2>
        Welcome to HiretheWorld! Before entering this contest, we just have a few guidelines about our culture here. They are very important so please review them carefully before submitting your entry
      </h2>
      <ol>
        <li>
          <h3>Be Respectful</h3>
          <p>Being respectful of employers, other contractors, and the HiretheWorld team is the most important guideline to follow. Each and every person here is a valued member of the community and should be treated with the same respect you'd give to your friends and colleagues.<br />
          In general, do not use inappropriate or insulting language in public and private forums, and please use English when communicating to other members of the community. Do not message employers asking them to hire you or choose your entry as the winner. Feel free to message them with relevant conversations, but spam to employers or other contractors will not be tolerated. <br />
          As a large community, we understand that sometimes disagreements may occur. However, please avoid banter and arguments with others. Instead, if you have any concerns or wish to report any inappropriate behaviour, contact support@hiretheworld.com<br />
          Finally, please be respectful of the HiretheWorld service. Please do not attempt convince employers to work with you offsite. It is hard for us to protect you and ensure payment by employers of our site if you are doing work on the side with them offsite. Any scenarios regarding offsite work in any of our platforms will be dealt with immediately.</p>
        </li>
        <li>
          <h3>Be Fair</h3>
          <p>Logo contests are not allowed to have stock images, even if they are sourced. We take copyright instances very seriously and voiding copyright policies will result in immediate ramifications . Submit only original work. Do not copy work on the internet, especially that of other contractors.</p>
        </li>
        <li>
          <h3>Have Fun and Stay Professional</h3>
          <p>We believe that working at HiretheWorld is a great alternative to working at a traditional job. We have definitely focused on creating a community where members can be themselves and have a lot of fun while doing what they love. At the same time, remember to bring your professionalism to the site as well. By being courteous and professional, you're bound to make it big in the World!<br />
          Members who violate these guidelines may find their membership revoked or suspended.</p>
        </li>
      </ol>
      <p>Read our full list of <a href="http://hiretheworld.zendesk.com/entries/20247661-contractor-code-of-conduct">guidelines</a>.</p>
      <form id="code-of-conduct-form" action="<?= site_url('designtourney/entries/setCodeOfConduct/') ?>" method="post" enctype="multipart/form-data">
        <?= form_checkbox( array('id'=>'agree', 'value'=>'accept', 'checked' => FALSE, 'class'=>'required') ) ?>
        <?= form_label('I have read and agree','agree') ?>
      </form>
        <br />
      <a href="#" class="action">I agree</a>
    </div>
  </div>
</div>
