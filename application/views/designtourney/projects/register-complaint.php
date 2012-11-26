<div id="register-complaint">
  <div class="container">
  <!--- Page Header Starts -->
    <div class="page-header">
      <h1>Report a copyright infringement</h1>
    </div>
    <div class="row">
      <div class="span12">
        <div class="well well-white">
          <p>
             <h3>Important:</h3>
             Please remember, accusing a designer of copying a design is a serious matter. Any false or unwarranted complaints could get your account banned from HiretheWorld. If you're not sure about this, make sure to read our <a href="http://help.hiretheworld.com/entries/21309029-how-to-report-a-copied-design-copyright-infringement-policy">Guide to copyright infringement</a>.
           </p>
           <hr />
           <form id="register-complaint-form" method="post" action="<?= site_url('designtourney/projects/saveComplaint/') ?>">
            <div class="row">
              <p class="span11">
                I believe that entry # <input type="text" name="copied_entry" id="copied_entry" class="input-small required"> is not an original work and that it is
                <br />
                <label>
                  <input type="radio" name="copy_type">copying another entry in the same contest
                  <input type="text" name="orig_entry" id="orig_entry" class="span3 hide" placeholder="entry number">
                </label>
                <label>
                  <input type="radio" name="copy_type">copying artwork that is located on a website
                  <input type="text" name="orig_entry_url" id="orig_entry_url" class="span5 hide" placeholder="direct link to the image">
                </label>
              </p>
            </div>
            <div class="row">
              <p class="span11">
                <textarea id="comment" name="comment" placeholder="Describe the allegations" class="span8 required" rows="3"></textarea>
              </p>
            </div>
            <div class="row">
              <div class="span offset5">
                <button type="submit" class="btn btn-xlarge btn-primary pull-right">Submit Complaint</button>
              </div>
            </div>
            <input type="hidden" name="project_id" value="<?= $project_id ?>" />
           </form>
         </div>
       </div>
     </div>
  </div>
</div>