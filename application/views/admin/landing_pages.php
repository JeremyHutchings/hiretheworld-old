<div class="append-bottom align-center prepend-top">
  <h1 class="append-bottom"> Landing Page Management </h1>

    <div class="frame align-center append-bottom">
      <h2> List of Niches: </h2>
      <br />
      <?= form_dropdown('niche', prepare_for_dropdown($niches, null, null, 'Create a new landing page')); ?>
    </div>

    <div class="frame align-center append-bottom">
      <h2>Basic:</h2>
      <br />
      <div>
      </div>
    </div>

    <div class="frame align-center append-bottom">
      <a id="advanced-link" href="#"><h2>Advanced:</h2></a>
      <br />
      <div id="advanced-config" class="hidden">
        <?= form_open('admin/landing_pages') ?>
          <?= form_hidden('niche', '') ?>
          <h3>Header Configuration:</h3>
          <br />

          <div class="span-6">
            <?= form_label('Header Style', 'HEADER[header_style]') ?>
          </div>
          <div class="span-10">
            <?= form_dropdown('HEADER[header_style]', array('1' => '1', '2' => '2')); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Header 1:', 'HEADER[first_header]') ?>
          </div>
          <div class="span-10">
            <?= form_input('HEADER[first_header]'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Header 2:', 'HEADER[second_header') ?>
          </div>
          <div class="span-10">
            <?= form_input('HEADER[second_header]'); ?>
          </div>
          <br />

          <br />
          <h3>Content Configuration:</h3>
          <br />

          <div class="span-6">
            <?= form_label('Content Block 1:', 'CONTENT[content_block_1]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_1]'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Content Block 2:', 'CONTENT[content_block_2]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_2]'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Content Block 3:', 'CONTENT[content_block_3]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_3]'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Content Block Middle:', 'CONTENT[content_block_middle]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_middle]'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Step 1:', 'CONTENT[content_block_step_1]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_step_1]'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Step 2:', 'CONTENT[content_block_step_2]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_step_2]'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Step 3:', 'CONTENT[content_block_step_3]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_step_3]'); ?>
          </div>
          <br />

          <br />
          <h3>List Configuration:</h3>
          <br />

          <div class="span-6">
            <?= form_label('Number of List Items:', 'LIST[list_items_count]') ?>
          </div>
          <div class="span-10">
            <?= form_input('LIST[list_items_count]'); ?>
          </div>
          <br />

          <div class="align-center" id="list_items_container"></div>
          <br />

          <br />
          <h3>Category Configuration:</h3>
          <br />

          <div class="span-6">
            <?= form_label('Category Text:', 'CATEGORY[category_text]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CATEGORY[category_text]'); ?>
          </div>
          <br />

          <br />
          <h3>Page Information Configuration:</h3>
          <br />

          <div class="span-6">
            <?= form_label('Page Title:', 'PAGE_INFO[page_title]') ?>
          </div>
          <div class="span-10">
            <?= form_input('PAGE_INFO[page_title]'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Page Description:', 'PAGE_INFO[page_description]') ?>
          </div>
          <div class="span-10">
            <?= form_input('PAGE_INFO[page_description]'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Current:', 'PAGE_INFO[current]') ?>
          </div>
          <div class="span-10">
            <?= form_input('PAGE_INFO[current]'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Category:', 'PAGE_INFO[category]') ?>
          </div>
          <div class="span-10">
            <?= form_input('PAGE_INFO[category]'); ?>
          </div>
          <br />

          <br />
          <h3>Content Flags Configuration:</h3>
          <br />

          <div class="span-6">
            <?= form_label('Start Contest Now:', 'CONTENT_FLAGS[start_contest_now]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[start_contest_now]', 'true'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Get Now Button 1:', 'CONTENT_FLAGS[get_now_button_1]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[get_now_button_1]', 'true'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Three Simple Steps:', 'CONTENT_FLAGS[three_simple_steps]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[three_simple_steps]', 'true'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Contest Samples:', 'CONTENT_FLAGS[contest_samples]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[contest_samples]', 'true'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Under Samples Tagline:', 'CONTENT_FLAGS[under_samples_tagline]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[under_samples_tagline]', 'true'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Great Designs:', 'CONTENT_FLAGS[great_designs]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[great_designs]', 'true'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Recent Contests:', 'CONTENT_FLAGS[recent_contests]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[recent_contests]', 'true'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('FAQ:', 'CONTENT_FLAGS[faq]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[faq]', 'true'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Get Now Button 2:', 'CONTENT_FLAGS[get_now_button_2]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[get_now_button_2]', 'true'); ?>
          </div>
          <br />

          <br />
          <h3>Sample Contest IDs:</h3>
          <br />

          <div class="span-6">
            <?= form_label('Sample Contests:', 'CONTESTS[ids]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTESTS[ids]'); ?>
          </div>
          <br />

          <br />
          <h3>Main Image:</h3>
          <br />

          <div class="span-6">
            <?= form_label('Image:', 'MAIN_IMAGE[image]') ?>
          </div>
          <div class="span-10">
            <?= form_input('MAIN_IMAGE[image]'); ?>
          </div>
          <br />

          <div class="span-6">
            <?= form_label('Alternative Text:', 'MAIN_IMAGE[alt_text]') ?>
          </div>
          <div class="span-10">
            <?= form_input('MAIN_IMAGE[alt_text]'); ?>
          </div>
          <br />
          <br />
          <?= form_submit('save', 'Save') ?>
        <?= form_close() ?>
    </div>
  </div>
</div>
