<?php

/*

Template Name: Archives

*/

?>



<?php get_header(); ?>



<div class="page_archives_div">



<div class="ar_panel">

	<h2><span>Archives By Category:</span></h2>

	<ul>

		 <?php wp_list_categories('title_li='); ?>

	</ul>

</div>



<div class="ar_panel ar_panel2">

	<h2><span>Archives By Month:</span></h2>

	<ul class="dark">

		<?php wp_get_archives('type=monthly'); ?>

	</ul>

</div>



</div>
</div>

    </div>



	<div id="body_right">

    	<div id="body_right_content">

		

			<div id="main_search">

				<form method="get" id="searchform_top" action="<?php bloginfo('url'); ?>/">

					<div>



						<input type="text" value="Type your search here..." name="s" id="searchform_top_text" onclick="this.value='';" />

						<input type="image" src="<?php bloginfo('template_url')?>/images/go.png" id="gosearch" />

					</div>

				</form>

			</div>

            

            <?php if(function_exists('wp125_write_ads')) wp125_write_ads(); ?>

            

            <div id="sidebars">

                <?php get_sidebar(); ?>

            </div>



            

        </div>

    </div>



</div>

</div>

</div>


<?php get_footer(); ?>