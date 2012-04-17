#!/usr/bin/sh

# find out absolute path to the dev_script/mkt directory
DIR="$( cd -P "$( dirname "$0" )" && pwd )"
MKTDIR="${DIR}/../../mkt"

python ${DIR}/htw-get-pricing-page-content.py 3 > ${MKTDIR}/static/includes/pricing/design-prices.html
python ${DIR}/htw-get-pricing-page-content.py 8 > ${MKTDIR}/static/includes/pricing/idea-prices.html
