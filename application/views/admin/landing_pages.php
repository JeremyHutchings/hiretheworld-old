<div class="append-bottom prepend-top">
  <h1 class="append-bottom"> Landing Page Management </h1>

    <div class="frame append-bottom">
      <h2>Basic:</h2>
      <br />
      <div class="append-bottom">
        <h3> List of Files: </h3>
        <br />
        <?= form_dropdown('files', prepare_for_dropdown($files, null, null, 'Create a new file', 0)); ?>
      </div>
      <div class="append-bottom">
        <h3>Layout Type:</h3>
        <br />
        <?= form_dropdown('layout_type', prepare_for_dropdown(array('Layout 1 (Logo Design)', 'Layout 2 (Book Cover Design)', 'Layout 3'))); ?>
        <br />
      </div>
      <div id="nicheList" class="hidden append-bottom span-12">
        <h3> List of Niches: </h3>
        <br />
        <?= form_dropdown('niche', prepare_for_dropdown($niches, null, null, 'Create a new landing page')); ?>
      </div>
      <div id="contest_selection" class="hidden append-bottom clear">
        <div class="span-4 first">
          <?= form_label('Sample Contests:', 'sample_contests') ?>
        </div>
        <br />
        <div id="contest_selection_list"></div>
      </div>
      <br />
      <div id="keywords" class="hidden append-bottom clear">
        <div class="span-4 first">
          <?= form_label('Keywords:', 'keywords') ?>
        </div>
        <div class="span-12">
          <?= form_textarea('keywords', '', 'class="span-10"'); ?>
        </div>
        <br />
      </div>
      <div id="url" class="hidden append-bottom clear">
        <div class="span-4 first">
          <?= form_label('URL Name:', 'url') ?>
        </div>
        <div class="span-12">
          <?= form_input('url', '', 'class="span-10"'); ?>
        </div>
        <br />
      </div>
      <div id="page_title" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Page Title:', 'page_title') ?>
        </div>
        <div class="span-12">
          <?= form_input('page_title', '', 'class="span-10"'); ?>
        </div>
        <br />
      </div>
      <div id="page_description" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Page Description:', 'page_description') ?>
        </div>
        <div class="span-12">
          <?= form_textarea('page_description'); ?>
        </div>
      </div>
      <div id="displayName" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Display Name:', 'displayName') ?>
        </div>
        <div class="span-12">
          <?= form_input('displayName', '', 'class="span-10"'); ?>
        </div>
        <br />
      </div>
      <div id="image" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Main Image File Location:', 'image') ?>
        </div>
        <div class="span-12">
          <?= form_input('image', '', 'class="span-10"'); ?>
        </div>
        <br />
      </div>
      <div id="alt_text" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Main Image Alternate Text:', 'alt_text') ?>
        </div>
        <div class="span-12">
          <?= form_input('alt_text', '', 'class="span-10"'); ?>
        </div>
        <br />
      </div>
      <div id="first_header" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Header 1:', 'first_header') ?>
        </div>
        <div class="span-12">
          <?= form_textarea('first_header'); ?>
        </div>
      </div>
      <br />
      <div id="second_header" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Header 2:', 'second_header') ?>
        </div>
        <div class="span-12">
          <?= form_textarea('second_header'); ?>
        </div>
        <br />
      </div>
      <div id="content_block_1" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Content Block 1:', 'content_block_1') ?>
        </div>
        <div class="span-12">
          <?= form_textarea('content_block_1'); ?>
        </div>
        <br />
      </div>
      <div id="content_block_2" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Content Block 2:', 'content_block_2') ?>
        </div>
        <div class="span-12">
          <?= form_textarea('content_block_2'); ?>
        </div>
        <br />
      </div>
      <div id="content_block_3" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Content Block 3:', 'content_block_3') ?>
        </div>
        <div class="span-12">
          <?= form_textarea('content_block_3'); ?>
        </div>
        <br />
      </div>
      <div id="content_block_middle" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Content Block Middle:', 'content_block_middle') ?>
        </div>
        <div class="span-12">
          <?= form_textarea('content_block_middle'); ?>
        </div>
        <br />
      </div>
      <div id="content_block_step_1" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Step 1:', 'content_block_step_1') ?>
        </div>
        <div class="span-12">
          <?= form_textarea('content_block_step_1'); ?>
        </div>
        <br />
      </div>
      <div id="content_block_step_2" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Step 2:', 'content_block_step_2') ?>
        </div>
        <div class="span-12">
          <?= form_textarea('content_block_step_2'); ?>
        </div>
        <br />
      </div>
      <div id="content_block_step_3" class="hidden append-bottom">
        <div class="span-4 first">
          <?= form_label('Step 3:', 'content_block_step_3') ?>
        </div>
        <div class="span-12">
          <?= form_textarea('content_block_step_3'); ?>
        </div>
        <br />
      </div>
      <div id="list_items" class="hidden append-bottom">
        <div class="align-center" id="basic_list_items_container"></div>
        <br />
        <div class="span-15">
          <a href="#" class="right add-list-item">Add a list Item</a>
          <br />
          <a href="#" class="right remove-list-item">Remove last list Item</a>
        </div>
        <br />
      </div>
      <?= form_submit('preview', 'Preview') ?>
      <?= form_submit('publish', 'Publish') ?>
      <?= form_submit('check_seo', 'Run SEO checks') ?>
    </div>

    <div class="frame hidden append-bottom">
      <h2>Preview:</h2>
      <br />
      <IFRAME src="" width=900 height=500></IFRAME>
    </div>

    <div class="frame append-bottom">
      <a id="advanced-link" href="#"><h2>Advanced:</h2></a>
      <br />
      <div id="advanced-config" class="hidden">
        <?= form_open('admin/landing_pages') ?>
          <?= form_hidden('CONFIG_INFO[layout_type]') ?>
          <?= form_hidden('CONFIG_INFO[niche]') ?>
          <h3>Header Configuration:</h3>
          <br />

          <div class="span-4 first">
            <?= form_label('Keywords:', 'KEYWORDS[keywords]') ?>
          </div>
          <div class="span-10">
            <?= form_input('KEYWORDS[keywords]'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Header Style', 'HEADER[header_style]') ?>
          </div>
          <div class="span-10">
            <?= form_dropdown('HEADER[header_style]', array('1' => '1', '2' => '2')); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Header 1:', 'HEADER[first_header]') ?>
          </div>
          <div class="span-10">
            <?= form_input('HEADER[first_header]'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Header 2:', 'HEADER[second_header]') ?>
          </div>
          <div class="span-10">
            <?= form_input('HEADER[second_header]'); ?>
          </div>
          <br />

          <br />
          <h3>Content Configuration:</h3>
          <br />

          <div class="span-4 first">
            <?= form_label('Content Block 1:', 'CONTENT[content_block_1]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_1]'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Content Block 2:', 'CONTENT[content_block_2]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_2]'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Content Block 3:', 'CONTENT[content_block_3]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_3]'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Content Block Middle:', 'CONTENT[content_block_middle]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_middle]'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Step 1:', 'CONTENT[content_block_step_1]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_step_1]'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Step 2:', 'CONTENT[content_block_step_2]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_step_2]'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Step 3:', 'CONTENT[content_block_step_3]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTENT[content_block_step_3]'); ?>
          </div>
          <br />

          <br />
          <h3>List Configuration:</h3>
          <br />

          <div class="span-4 first">
            <?= form_label('Number of List Items:', 'LIST[list_items_count]') ?>
          </div>
          <div class="span-10">
            <?= form_input('LIST[list_items_count]'); ?>
          </div>
          <br />

          <div id="list_items_container"></div>
          <br />
          <a href="#" class="add-list-item">Add a list Item</a>
          <a href="#" class="remove-list-item">Remove last list Item</a>
          <br />

          <div class="span-4 first">
            <?= form_label('Category Text:', 'CATEGORY[category_text]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CATEGORY[category_text]'); ?>
          </div>
          <br />

          <br />
          <h3>Page Information Configuration:</h3>
          <br />

          <div class="span-4 first">
            <?= form_label('Page Title:', 'PAGE_INFO[page_title]') ?>
          </div>
          <div class="span-10">
            <?= form_input('PAGE_INFO[page_title]'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Page Description:', 'PAGE_INFO[page_description]') ?>
          </div>
          <div class="span-10">
            <?= form_input('PAGE_INFO[page_description]'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Current:', 'PAGE_INFO[current]') ?>
          </div>
          <div class="span-10">
            <?= form_input('PAGE_INFO[current]'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Category:', 'PAGE_INFO[category]') ?>
          </div>
          <div class="span-10">
            <?= form_input('PAGE_INFO[category]'); ?>
          </div>
          <br />

          <br />
          <h3>Content Flags Configuration:</h3>
          <br />

          <div class="span-4 first">
            <?= form_label('Start Contest Now:', 'CONTENT_FLAGS[start_contest_now]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[start_contest_now]', 'true'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Get Now Button 1:', 'CONTENT_FLAGS[get_now_button_1]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[get_now_button_1]', 'true'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Three Simple Steps:', 'CONTENT_FLAGS[three_simple_steps]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[three_simple_steps]', 'true'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Contest Samples:', 'CONTENT_FLAGS[contest_samples]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[contest_samples]', 'true'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Under Samples Tagline:', 'CONTENT_FLAGS[under_samples_tagline]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[under_samples_tagline]', 'true'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Great Designs:', 'CONTENT_FLAGS[great_designs]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[great_designs]', 'true'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Recent Contests:', 'CONTENT_FLAGS[recent_contests]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[recent_contests]', 'true'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('FAQ:', 'CONTENT_FLAGS[faq]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[faq]', 'true'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Get Now Button 2:', 'CONTENT_FLAGS[get_now_button_2]') ?>
          </div>
          <div class="span-10">
            <?= form_checkbox('CONTENT_FLAGS[get_now_button_2]', 'true'); ?>
          </div>
          <br />

          <br />
          <h3>Sample Contest IDs:</h3>
          <br />

          <div class="span-4 first">
            <?= form_label('Sample Contests:', 'CONTESTS[ids]') ?>
          </div>
          <div class="span-10">
            <?= form_input('CONTESTS[ids]'); ?>
          </div>
          <br />

          <br />
          <h3>Main Image:</h3>
          <br />

          <div class="span-4 first">
            <?= form_label('Image:', 'MAIN_IMAGE[image]') ?>
          </div>
          <div class="span-10">
            <?= form_input('MAIN_IMAGE[image]'); ?>
          </div>
          <br />

          <div class="span-4 first">
            <?= form_label('Alternative Text:', 'MAIN_IMAGE[alt_text]') ?>
          </div>
          <div class="span-10">
            <?= form_input('MAIN_IMAGE[alt_text]'); ?>
          </div>
          <br />
          <br />
          <?= form_hidden('url_hidden') ?>
          <?= form_submit('preview', 'Preview') ?>
          <?= form_submit('publish', 'Publish') ?>
        <?= form_close() ?>
    </div>
  </div>
</div>
