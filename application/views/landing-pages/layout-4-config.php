<?=form_label('Chalkboard Title:', 'chalkboard_title') ?>
<?=form_input('page_config[chalkboard_title]', (empty($page_data['page_config']['chalkboard_title']) ? '' : $page_data['page_config']['chalkboard_title']), 'id='.'"chalkboard_title"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>


<?=form_label('Chalkboard Description:', 'chalkboard_description') ?>
<?=form_textarea('page_config[chalkboard_description]', (empty($page_data['page_config']['chalkboard_description']) ? '' : $page_data['page_config']['chalkboard_description']), 'id='.'"chalkboard_description"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>

<?=form_label('Chalkboard Button Text:', 'chalkboard_button') ?>
<?=form_input('page_config[chalkboard_button]', (empty($page_data['page_config']['chalkboard_button']) ? '' : $page_data['page_config']['chalkboard_button']), 'id='.'"chalkboard_button"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>

<?=form_label('Main image URL:', 'main_image') ?>
<?=form_input('page_config[main_image]', (empty($page_data['page_config']['main_image']) ? '' : $page_data['page_config']['main_image']), 'id='.'"main_image"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>

<?=form_input('page_config[overlay_1]', (empty($page_data['page_config']['overlay_1']) ? '' : $page_data['page_config']['overlay_1']), 'id='.'"overlay_1"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?> <? include('./mkt/static/includes/credibility_numbers/countries.txt') ?> Countries <?=form_input('page_config[overlay_2]', (empty($page_data['page_config']['overlay_2']) ? '' : $page_data['page_config']['overlay_2']), 'id='.'"overlay_2"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?> <? include('./mkt/static/includes/credibility_numbers/entries.txt') ?> <?=form_input('page_config[overlay_3]', (empty($page_data['page_config']['overlay_3']) ? '' : $page_data['page_config']['overlay_3']), 'id='.'"overlay_3"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?> <?=form_input('page_config[overlay_4]', (empty($page_data['page_config']['overlay_4']) ? '' : $page_data['page_config']['overlay_4']), 'id='.'"overlay_4"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>

<?=form_label('Testimonials Title:', 'testimonials_title') ?>
<?=form_input('page_config[testimonials_title]', (empty($page_data['page_config']['testimonials_title']) ? '' : $page_data['page_config']['testimonials_title']), 'id='.'"testimonials_title"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>

<?=form_label('Joyce\'s Testimonial:', 'meliss_testimonial') ?>
<?=form_input('page_config[meliss_testimonial]', (empty($page_data['page_config']['meliss_testimonial']) ? '' : $page_data['page_config']['meliss_testimonial']), 'id='.'"meliss_testimonial"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>

<?=form_label('Nadine\'s Testimonial:', 'nadine_testimonial') ?>
<?=form_input('page_config[nadine_testimonial]', (empty($page_data['page_config']['nadine_testimonial']) ? '' : $page_data['page_config']['nadine_testimonial']), 'id='.'"nadine_testimonial"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>

<?=form_label('Bobbie\'s Testimonial:', 'bobbie_testimonial') ?>
<?=form_input('page_config[bobbie_testimonial]', (empty($page_data['page_config']['bobbie_testimonial']) ? '' : $page_data['page_config']['bobbie_testimonial']), 'id='.'"bobbie_testimonial"'.($mode != 'edit' ? ' disabled="disabled"' : '')) ?>