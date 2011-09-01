#!/bin/bash

LANDING_NAME=$1
LANDING_URL_NAME=$2

# find out absolute path to the dev_script/mkt directory
DIR="$( cd -P "$( dirname "$0" )" && pwd )"
MKTDIR="${DIR}/../../mkt"

# CONTEST_LIST=547,539,518,434,226,205,136,104,508,451
# script returns a random list of 10 contest_ids
#CONTEST_LIST=`python ${DIR}/htw-get-mkt-materials.py`

# generate the bits
#python ${DIR}/htw-get-sample-contest-list.py ${CONTEST_LIST} > ${MKTDIR}/static/includes/contests/sample-contests-list-for-${2}.php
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

# whew. now for the default body bits
echo '   <? include('\'mkt/static/includes/header.php\''); ?>' >> ${LANDING_PAGE}
echo '   <div id="content" class="how-it-works contests">' >> ${LANDING_PAGE}
echo '     <div class="container">' >> ${LANDING_PAGE}
echo '       <div class="span-24 center">' >> ${LANDING_PAGE}
echo '         <h1>Hire the World\''s Best Icons &amp; Buttons Designers</h1>' >> ${LANDING_PAGE}
echo '         <p>Start an Icon &amp; Button design contest from only $235 and get 50-200+ designs in days!</p>' >> ${LANDING_PAGE}
echo '       </div>' >> ${LANDING_PAGE}

# thanks for watching! closing off container and body etc
echo '      </div> <!-- end container  -->' >> ${LANDING_PAGE}

echo '    </div>' >> ${LANDING_PAGE}
echo '    <? include('\'mkt/static/includes/footer.php\''); ?>' >> ${LANDING_PAGE}
echo '  </body>' >> ${LANDING_PAGE}
echo '</html>' >> ${LANDING_PAGE}

