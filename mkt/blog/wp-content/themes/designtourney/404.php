<?php get_header(); ?>



	<div id="content" class="narrowcolumn">



		<h2 class="center">Error 404 - Not Found</h2>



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
<img src="http://<?= $_SERVER['HTTP_HOST'] ?>/designtourney/system/application/images/bottom.png" alt="" />

</div>


<?php get_footer(); ?>
