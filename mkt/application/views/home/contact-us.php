<div id="header-yellow">
	<div class="container">
      <div id="need-help-banner">
        <div id="need-help-text">Need Help? </div>
        <div id="need-help-FAQ"><a href="http://hiretheworld.zendesk.com/entries/481729-frequently-asked-questions">FAQ</a></div>
        <div id="need-help-phone">1-888-771-9675</div>
        <div id="need-help-phone-hours">9am-4:30 PST Mon-Fri</div>
      </div>
	
		<h1> Contact Us</h1>
  </div>
</div>
<div class="container" id="contact-us">

  <!-- FAQ -->

    <header>
      <h3>How can we help you?</h3>
    </header>
    <div id='dropbox_content'>
      <form action="<?= HTW.'home/contactUsSubmit' ?>" method="post" id='ticket_submission' class='view'>
        <fieldset>
          <div id="subject-div" class="last">
            <div class="span-3"><label for="subject">Question<abbr title="Required">*</abbr></label></div>
            <input id="subject" name="subject" placeholder="Briefly describe your question" required="required" type="text" />
          </div>
          <div id="description-div" class="last">
            <div class="span-3"><label for="description" id="description-label">Details<abbr title="Required">*</abbr></label></div>
            <textarea id="description" name="description" placeholder="Fill in the details here. Please try to be as specific as possible." required="required" style="resize: none" rows="6"></textarea>
          </div>
          <div id="name-div">
            <label for="name">Name<abbr title="Required">*</abbr></label>
            <input id="name" name="name" required="required" type="text" />
          </div>
          <div id="email-div">
            <label for="email">Your email address<abbr title="Required">*</abbr></label>
            <input data-type="email" id="email" name="email" required="required" type="email" />
          </div>
          <div id="submit-div">
            <input id="set_tags" name="set_tags" type="hidden" value="dropbox" />
            <input id="via_id" name="via_id" type="hidden" value="17" />
            <input id="client" name="client" type="hidden" value="" />
            <input id="submitted_from" name="submitted_from" type="hidden" value="" />
          </div>
          <footer id="submit-footer">
            <input class="button" id="dropbox_submit" name="commit" type="submit" value="Submit">
          </footer>
        </fieldset>
      </form>
    </div>
    <footer class='powered_by'>
      <a href="http://www.zendesk.com?source=dropbox" target="_new">Help Desk Software</a>
      by Zendesk
    </footer>
  </div>
</div>