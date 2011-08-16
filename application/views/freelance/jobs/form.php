<div id="header-yellow">
  <div class="container">
    <h1>Post a Job</h1>
  </div>
</div>
<div id="content" class="container">
  <div class="span-24 prepend-top">
<<<<<<< HEAD
    <?= form_hidden('all_skills', json_encode($skills) ) ?>
=======
    <?= form_hidden('all_skills',json_encode($skills) ) ?>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
    <div class="span-22 prepend-1 append-1 append-bottom last">
      <form id="job" id="job-form" action="<?= HTW.'freelance/jobs/add' ?>" method="post" enctype="multipart/form-data">
        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-lg">
<<<<<<< HEAD
          <?= form_label('Job Title:', 'title') ?>
          </div>
          <div class="span-10 last">
          <?= form_input('title', set_value('title', $job->title), 'class="span-10 required help"') ?>
=======
          <?= form_label('Job Title:','title') ?>
          </div>
          <div class="span-10 last">
          <?= form_input('title',set_value('title',$job->title),'class="span-10 required help"') ?>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
          </div>
          <div class="tooltip">
            The job title is the first thing that contractors see when looking at your job posting. Try to be as specific as possible.
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-lg">
<<<<<<< HEAD
          <?= form_label('Job Category:', 'category_id') ?>
          </div>
          <div class="span-10 last">
          <?= form_dropdown('category_id', $categories, set_value('category_id', $job->subcategory()->category()->id), 'class="required"') ?>
=======
          <?= form_label('Job Category:','category_id') ?>
          </div>
          <div class="span-10 last">
          <?= form_dropdown('category_id',$categories,set_value('category_id',$job->subcategory()->category()->id),'class="required"') ?>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-sm">
<<<<<<< HEAD
          <?= form_label('Sub Category:', 'subcategory_id') ?>
          </div>
          <div class="span-10 last">
          <?= form_hidden('selected_subcategory_id', set_value('subcategory_id', $job->subcategory_id)) ?>
=======
          <?= form_label('Sub Category:','subcategory_id') ?>
          </div>
          <div class="span-10 last">
          <?= form_hidden('selected_subcategory_id',set_value('subcategory_id',$job->subcategory_id)) ?>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
          <select name="subcategory_id" class="required">
            <option>Select One</option>
          </select>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-lg">
<<<<<<< HEAD
          <?= form_label('Job Description:', 'description') ?>
          </div>
          <div class="span-10 last">
          <?= form_textarea('description', set_value('description', $job->description), 'class="help"') ?>
=======
          <?= form_label('Job Description:','description') ?>
          </div>
          <div class="span-10 last">
          <?= form_textarea('description',set_value('description',$job->description),'class="help"') ?>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
          </div>
          <div class="tooltip">
            <ul>
              <li>Be clear and concise about what kind of help you're looking for.</li>
              <li>Specify detailed job responsibilities.</li>
              <li>Ask for portfolios and other work samples.</li>
              <li>Do not post your contact information.</li>
            </ul>
            <p>
            <strong>Job description template (example)</strong><br/><br/>
            This job's needs and requirements are: ...<br/><br/>
            Other scope or requirements that contractors will need to know include: ...<br/><br/>
            The specific expertise that I require for this project to be a success is/are: ...<br/><br/>
            My expected timeframe for delivery is: ...
            </p>
			    </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-lg">
<<<<<<< HEAD
          <?= form_label('Skills Required:', 'skills') ?>
          </div>
          <div class="span-10 last long-field">
          <?= form_input('skills', set_value('skills', commaDelimit($job->skills(), 'name'))) ?>
=======
          <?= form_label('Skills Required:','skills') ?>
          </div>
          <div class="span-10 last long-field">
          <?= form_input('skills',set_value('skills',commaDelimit($job->skills(),'name'))) ?>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
          <br/><span class="hint">Separate with commas.<br/>Ex.: Programming, Photoshop, HTML</span>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-lg">
          <?= form_label('Estimated Budget:','budget') ?>
          </div>
          <div class="span-10 last align-left">
<<<<<<< HEAD
            <strong>$</strong>&nbsp;<?= form_input('budget', set_value('budget', format_number($job->budget, 2))) ?> <strong>USD</strong>
=======
            <strong>$</strong>&nbsp;<?= form_input('budget',set_value('budget', format_number($job->budget, 2))) ?> <strong>USD</strong>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-lg">
<<<<<<< HEAD
             <?= form_label('Estimated Duration:', 'duration') ?>
          </div>
          <div class="span-10 last dependancy align-right">
            <div class="span-3 align-right header-sm">
            <?= form_label('Start Date:&nbsp;', 'estimated_start_date') ?>
            </div>
            <div class="span-6 last align-left">
            <?= form_input('estimated_start_date', set_value('estimated_start_date', format($job->estimated_start_date, 'Y-m-d')), 'class="dateISO estimated_start_date"') ?>
            </div>
            <div class="span-3 append-bottom align-right header-sm">
            <?= form_label('End Date:&nbsp;', 'estimated_end_date') ?>
            </div>
            <div class="span-6 last append-bottom align-left">
            <?= form_input('estimated_end_date', set_value('estimated_end_date', format($job->estimated_end_date,'Y-m-d')),'class="dateISO estimated_end_date"') ?>
=======
             <?= form_label('Estimated Duration:','duration') ?>
          </div>
          <div class="span-10 last dependancy align-right">
            <div class="span-3 align-right header-sm">
            <?= form_label('Start Date:&nbsp;','estimated_start_date') ?>
            </div>
            <div class="span-6 last align-left">
            <?= form_input('estimated_start_date',set_value('estimated_start_date',format($job->estimated_start_date,'Y-m-d')),'class="dateISO estimated_start_date"') ?>
            </div>
            <div class="span-3 append-bottom align-right header-sm">
            <?= form_label('End Date:&nbsp;','estimated_end_date') ?>
            </div>
            <div class="span-6 last append-bottom align-left">
            <?= form_input('estimated_end_date',set_value('estimated_end_date',format($job->estimated_end_date,'Y-m-d')),'class="dateISO estimated_end_date"') ?>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
            </div>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom align-right header-sm">
          <div class="span-4">
<<<<<<< HEAD
          <?= form_label('Make job posting private:', 'private') ?>
          </div>
          <div class="span-10 last">
          <?= form_checkbox(array('name' => 'private', 'id' => 'private', 'value' => '1', 'checked' => set_checkbox('private', '1', $job->isPrivate()))) ?>
=======
          <?= form_label('Make job posting private:','private') ?>
          </div>
          <div class="span-10 last">
          <?= form_checkbox(array('name'=>'private', 'id'=>'private','value'=>'1','checked'=>set_checkbox('private','1',$job->isPrivate()))) ?>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
          <label for="private" class="hint" style="font-weight:normal">When checked, only contractors you invite can view the job posting</label>
          </div>
        </div>

        <div class="span-22 prepend-1 append-1 last append-bottom">
          <div class="span-4 align-right header-sm">
<<<<<<< HEAD
          <?= form_label('Attachment:', 'attachment') ?>
=======
          <?= form_label('Attachment:','attachment') ?>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
          </div>
          <div class="span-10 last">
          <? if( isset($job->file) ): ?>
            <div class="span-11 last" id="file-container">
              <div class="span-9">
<<<<<<< HEAD
                <a href="<?= get_link($this->config->item('container_bucket'), job::$_FILE_BUCKET.'/'.$job->file) ?>" title="file"><?= $job->file ?></a>
=======
                <a href="<?= get_link($this->config->item('container_bucket'),job::$_FILE_BUCKET.'/'.$job->file) ?>" title="file"><?= $job->file ?></a>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
              </div>
              <div class="span-2 last">
                <a href="<?= HTW.'freelance/jobs/deleteFile/'.$job->id ?>" title="delete file" id="delete-file">delete</a>
              </div>
            </div>
          <? endif ?>
          <?= form_upload('attachment') ?>
          <span class="hint">&nbsp;Must be less than 4MB</span>
          </div>
        </div>

        <?= form_hidden('publish_date') ?>
<<<<<<< HEAD
        <?= form_hidden('id', $job->id) ?>
=======
        <?= form_hidden('id',$job->id) ?>
>>>>>>> e2412faab4a07226ec466aec01567657e52c5e7e
				<?= form_hidden('draft') ?>
        <div class="align-right append-1 last append-bottom">
          <a class="btn-submit action large" href="#">Publish</a>
          <? if ( !isset($job->status) or ($job->status == job::$_STATUS['draft']) ): ?>
            <a class="btn-save action large" href="#">Save for Later</a>
          <? endif ?>
        </div>
      </form>
    </div>
  </div>
</div>
