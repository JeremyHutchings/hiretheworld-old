#!/bin/bash

PRODUCT_NAME=$1
LANDING_URL_NAME=$2

# find out absolute path to the dev_script/mkt directory
DIR="$( cd -P "$( dirname "$0" )" && pwd )"
MKTDIR="${DIR}/../../mkt"

# CONTEST_LIST=547,539,518,434,226,205,136,104,508,451
# script returns a random list of 10 contest_ids
#CONTEST_LIST=`python ${DIR}/htw-get-mkt-materials.py`

# generate the bits
#python ${DIR}/htw-get-sample-contest-list.py ${CONTEST_LIST} > ${MKTDIR}/static/includes/contests/sample-contests-list-for-${LANDING_URL_NAME}.php
#python ${DIR}/htw-get-sample-contest-thumbnails.py ${CONTEST_LIST}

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
echo '    $page_title = '\'change me!\'';' >> ${LANDING_PAGE}
echo '    $page_description = '\'change me!\'';' >> ${LANDING_PAGE}
echo '    $current = '\'design\'';' >> ${LANDING_PAGE}
echo '    include('\'mkt/static/includes/common-meta-tags.php\'');' >> ${LANDING_PAGE}
echo '  ?>' >> ${LANDING_PAGE}
echo '  </head>' >> ${LANDING_PAGE}
echo '' >> ${LANDING_PAGE}

# now for the default body bits
echo '   <? include('\'mkt/static/includes/header.php\''); ?>' >> ${LANDING_PAGE}
echo '   <div id="content" class="how-it-works contests">' >> ${LANDING_PAGE}
echo '     <div class="container">' >> ${LANDING_PAGE}
echo '       <div class="span-24 center">' >> ${LANDING_PAGE}
echo '         <h1>Hire the World'\''s Best '${PRODUCT_NAME}' Designers</h1>' >> ${LANDING_PAGE}
echo '         <p>Start an '${PRODUCT_NAME}' design contest from only $235 and get 50-200+ designs in days!</p>' >> ${LANDING_PAGE}
echo '       </div>' >> ${LANDING_PAGE}

# insert some copy

# insert some simple thumbs?

# add the 3-step proc box

# throw in a cta

# include a list of randomised design contests
echo '        <div class="span-24 recent-contests append-bottom">' >> ${LANDING_PAGE}
echo '          <h3>Recent Graphic Design Contests</h3>' >> ${LANDING_PAGE}
echo '' >> ${LANDING_PAGE}
echo '          <? include('\'mkt/static/includes/contests/sample-contests-list-for-${LANDING_URL_NAME}.php\''); ?>' >> ${LANDING_PAGE}
echo '' >> ${LANDING_PAGE}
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
echo ''
echo '    </div>' >> ${LANDING_PAGE}
echo '    <? include('\'mkt/static/includes/footer.php\''); ?>' >> ${LANDING_PAGE}
echo '  </body>' >> ${LANDING_PAGE}
echo '</html>' >> ${LANDING_PAGE}

