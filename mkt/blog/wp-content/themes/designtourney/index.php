<?php get_header(); ?>



	<div id="content" class="narrowcolumn">



	<?php if (have_posts()) : ?>



		<?php while (have_posts()) : the_post(); ?>



			<div class="post" id="post-<?php the_ID(); ?>">

                <div class="post-top">

                    <div class="post-title">

                        <h2><a href="<?php the_permalink() ?>" rel="bookmark" title="Permanent Link to <?php if ( function_exists('the_title_attribute')) the_title_attribute(); else the_title(); ?>"><?php the_title(); ?></a></h2>

						<h3>

							Posted by <span><?php the_author() ?></span>  |  Posted in <span><?php the_category(', ') ?></span>  |  Posted on <?php the_date() ?>

						</h3>

                    </div>

					<h4 class="comments"><a href="<?php the_permalink() ?>#comments" rel="bookmark" title="Permanent Link to <?php if ( function_exists('the_title_attribute')) the_title_attribute(); else the_title(); ?>"><?php comments_number('0', '1', '%'); ?></a></h4>

                </div>



				<div class="entry">

					<?php the_content('Read the rest of this entry &raquo;'); ?>

				</div>



                <div class="postmetadata">

                	<div class="alignright"><a href="<?php the_permalink() ?>" >Read More</a></div>

                </div>

			</div>



		<?php endwhile; ?>




	<?php else : ?>



		<h2 class="center">Not Found</h2>

		<p class="center">Sorry, but you are looking for something that isn't here.</p>

		<?php include (TEMPLATEPATH . "/searchform.php"); ?>



	<?php endif; ?>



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

