#!/bin/bash

PRODUCT_NAME=$1
LANDING_URL_NAME=$2

# find out absolute path to the dev_script/mkt directory
DIR="$( cd -P "$( dirname "$0" )" && pwd )"
MKTDIR="${DIR}/../../mkt"

# CONTEST_LIST=547,539,518,434,226,205,136,104,508,451
# script returns a random list of 10 contest_ids
CONTEST_LIST=`python ${DIR}/htw-get-mkt-materials.py`

# generate the bits
python ${DIR}/htw-get-sample-contest-list.py ${CONTEST_LIST} > ${MKTDIR}/static/includes/contests/sample-contests-list-for-${LANDING_URL_NAME}.php
python ${DIR}/htw-get-sample-contest-thumbnails.py ${CONTEST_LIST}

LANDING_PAGE="${MKTDIR}/static/${LANDING_URL_NAME}.php"

# now spit out a php file!
# start with the top head stuff
echo '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">' > ${LANDING_PAGE}
echo '<html xmlns="http://www.w3.org/1999/xhtml"' >> ${LANDING_PAGE}
echo '      xmlns:og="http://ogp.me/ns#"' >> ${LANDING_PAGE}
echo '      xmlns:fb="http://www.facebook.com/2008/fbml"' >> ${LANDING_PAGE}
echo '      xml:lang="en" lang="en">' >> ${LANDING_PAGE}
echo '' >> ${LANDING_PAGE}
echo '  <head>' >> ${LANDING_PAGE}
echo '  <?' >> ${LANDING_PAGE}
echo "    \$page_title = 'Hire the World\'s Best ${PRODUCT_NAME} Designers';" >> ${LANDING_PAGE}
echo "    \$page_description = 'Start a ${PRODUCT_NAME} design contest in just 5 minutes and get hundreds of designs from thousands of designers. Find that one design that&#8217;s perfect for you!';" >> ${LANDING_PAGE}
echo "    \$current = 'design';" >> ${LANDING_PAGE}
echo "    include('mkt/static/includes/jquery.html');" >> ${LANDING_PAGE}
echo "    include('mkt/static/includes/tip-tip.html');" >> ${LANDING_PAGE}
echo "    include('mkt/static/includes/common-meta-tags.php');" >> ${LANDING_PAGE}
echo '  ?>' >> ${LANDING_PAGE}
echo '  </head>' >> ${LANDING_PAGE}
echo '' >> ${LANDING_PAGE}

# now for the default body bits
echo '   <? include('\'mkt/static/includes/header.php\''); ?>' >> ${LANDING_PAGE}
echo '   <div id="content" class="how-it-works contests">' >> ${LANDING_PAGE}
echo '     <div class="container">' >> ${LANDING_PAGE}
echo '       <div class="span-24 center">' >> ${LANDING_PAGE}
echo "         <h1>Hire the World's Best ${PRODUCT_NAME} Designers</h1>" >> ${LANDING_PAGE}
echo "         <p>Start a ${PRODUCT_NAME} design contest and get 50-200+ designs in days!</p>" >> ${LANDING_PAGE}
echo '       </div>' >> ${LANDING_PAGE}

# insert some copy
echo '        <div class="span-10 append-1">' >> ${LANDING_PAGE}
echo '          <p class="small prepend-top"></p>' >> ${LANDING_PAGE}
echo '' >> ${LANDING_PAGE}
echo '          <p class="small">Using the HiretheWorld process means:</p>' >> ${LANDING_PAGE}
echo '          <ul class="small">' >> ${LANDING_PAGE}
echo "            <li><em>Great Value:</em> Our global community of professional designers will submit hundreds of book cover designs customized to your personal preference, but you <strong>only pay for the one perfect ${PRODUCT_NAME}</strong> you love.</li>" >> ${LANDING_PAGE}
echo "            <li><em>Fast Results:</em> <strong>Within hours</strong> from starting your design contest you'll start getting great looking ${PRODUCT_NAME}s.</li>" >> ${LANDING_PAGE}
echo "            <li><em>Risk Free Process:</em> Since you get to choose from multiple designers you don't have to worry about not getting the style you like.  In addition, your contest is backed by our <strong>100% Satisfaction Guarantee</strong>.</li>" >> ${LANDING_PAGE}
echo '          </ul>' >> ${LANDING_PAGE}
echo '' >> ${LANDING_PAGE}
echo '        </div>' >> ${LANDING_PAGE}

# insert some simple thumbs?

# add the 3-step proc box
echo '        <div class="mini-how-it-works button-container silver span-24">' >> ${LANDING_PAGE}
echo '          <div class="top span-24">' >> ${LANDING_PAGE}
echo '            <h3 class="small">You can run a '${PRODUCT_NAME}' design contests in three simple steps:</h3>' >> ${LANDING_PAGE}
echo '            <img src="<?=$img_path?>/satisfaction-guarantee.png" class="guarantee" alt="100% satisfaction guarantee by HiretheWorld"/>' >> ${LANDING_PAGE}
echo '          </div>' >> ${LANDING_PAGE}
echo '          <div class="bottom span-24">' >> ${LANDING_PAGE}
echo '            <ol>' >> ${LANDING_PAGE}
echo '              <li>' >> ${LANDING_PAGE}
echo '                <div class="number">1</div>' >> ${LANDING_PAGE}
echo '                <div class="text">Take 5 minutes to tell our designers exactly what you want. <br/>' >> ${LANDING_PAGE}
echo '                <span class="tip-bottom" title="The design brief asks for some basic information to help our designers create your perfect design. It includes: <br/>' >> ${LANDING_PAGE}
echo '                <ul><li>Choosing your preferred design style and describing your organization and target audience</li>' >> ${LANDING_PAGE}
echo '                <li>Selecting a budget and timeline</li></ul>"><a href="#">More details here</a></span>' >> ${LANDING_PAGE}
echo '                </div>' >> ${LANDING_PAGE}
echo '              </li>' >> ${LANDING_PAGE}
echo '              <li>' >> ${LANDING_PAGE}
echo '                <div class="number">2</div>' >> ${LANDING_PAGE}
echo '                <div class="text">Within hours you start to receive '${PRODUCT_NAME}'s and can provide feedback. <br/>' >> ${LANDING_PAGE}
echo '                <span class="tip-bottom" title="Once your contest starts you'\''ll begin receiving custom '${PRODUCT_NAME}' designs. ' >> ${LANDING_PAGE}
echo '                Tell our community which designs you like and which ones you don'\''t with our simple star rating feedback system. ' >> ${LANDING_PAGE}
echo '                The community will adapt their designs to your preferences.<br/><br/>' >> ${LANDING_PAGE}
echo '                We often find it difficult to describe what we like, but know almost immediately what we don'\''t like. Our process makes it easy to do both!"><a href="#">More details here</a></span>' >> ${LANDING_PAGE}
echo '                </div>' >> ${LANDING_PAGE}
echo '              </li>' >> ${LANDING_PAGE}
echo '              <li>' >> ${LANDING_PAGE}
echo '                <div class="number">3</div>' >> ${LANDING_PAGE}
echo '                <div class="text">Once you have your perfect '${PRODUCT_NAME}', download it and use it immediately. <br/>' >> ${LANDING_PAGE}
echo '                <span class="tip-bottom" title="At the end of the contest you select your winning design and download the original files. ' >> ${LANDING_PAGE}
echo '                  You may also continue working with the designer for a few finishing touches or hire the designer directly for other design jobs you may need to get done. "><a href="#">More details here</a></span>' >> ${LANDING_PAGE}
echo '                </div>' >> ${LANDING_PAGE}
echo '              </li>' >> ${LANDING_PAGE}
echo '            </ol>' >> ${LANDING_PAGE}
echo '          </div>' >> ${LANDING_PAGE}
echo '        </div>' >> ${LANDING_PAGE}

# throw in a cta
echo '        <div class="span-10 prepend-6 center last append-bottom">' >> ${LANDING_PAGE}
echo '          <a class="action span-10 prepend-6" href="/users/register/?register_action=start-a-contest">Get Your Perfect Logo Now!</a>' >> ${LANDING_PAGE}
echo '        </div>' >> ${LANDING_PAGE}

# include a list of randomised design contests
echo '        <div class="span-24 recent-contests append-bottom">' >> ${LANDING_PAGE}
echo '          <h3>Recent Graphic Design Contests</h3>' >> ${LANDING_PAGE}
echo "          <? include('mkt/static/includes/contests/sample-contests-list-for-${LANDING_URL_NAME}.php'); ?>" >> ${LANDING_PAGE}
echo '        </div>' >> ${LANDING_PAGE}

# add a jesus big CTA
echo '        <div class="span-18 prepend-2 center last prepend-top">' >> ${LANDING_PAGE}
echo '          <a class="action span-18 prepend-3 large" href="/users/register/?register_action=start-a-contest">Get Your Perfect '${PRODUCT_NAME}' Now!</a>' >> ${LANDING_PAGE}
echo '        </div>' >> ${LANDING_PAGE}

# did you know?
echo '        <div class="span-23 prepend-top button-container silver more append-bottom">' >> ${LANDING_PAGE}
echo '          <em>Did you know?</em>  You can also use design contests for your:' >> ${LANDING_PAGE}
echo '          <ul class="links">' >> ${LANDING_PAGE}
echo '            <li><a href="/logo-design">Logos</a></li>' >> ${LANDING_PAGE}
echo '            <li><a href="/stationery-design">Stationery</a></li>' >> ${LANDING_PAGE}
echo '            <li><a href="/print-design">Print</a></li>' >> ${LANDING_PAGE}
echo '            <li><a href="/book-cover-design">Book Covers</a></li>' >> ${LANDING_PAGE}
echo '            <li><a href="/icons-buttons-design">Icons &amp; Buttons</a></li>' >> ${LANDING_PAGE}
echo '            <li><a href="/website-design">Websites</a></li>' >> ${LANDING_PAGE}
echo '            <li><a href="/packaging-design">Package Graphics</a></li>' >> ${LANDING_PAGE}
echo '          </ul>' >> ${LANDING_PAGE}
echo '        </div>' >> ${LANDING_PAGE}

# whew!  thanks for watching!
echo '      </div> <!-- end container  -->' >> ${LANDING_PAGE}
echo '' >> ${LANDING_PAGE}
echo '    </div>' >> ${LANDING_PAGE}
echo "    <? include('mkt/static/includes/footer.php'); ?>" >> ${LANDING_PAGE}
echo '  </body>' >> ${LANDING_PAGE}
echo '</html>' >> ${LANDING_PAGE}

