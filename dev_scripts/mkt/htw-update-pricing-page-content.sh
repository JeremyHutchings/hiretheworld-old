#!/usr/bin/sh

# find out absolute path to the dev_script/mkt directory
DIR="$( cd -P "$( dirname "$0" )" && pwd )"

python ${DIR}/htw-get-pricing-page-content.py 3 > ${DIR}/../../mkt/static/includes/pricing/design-prices.html
python ${DIR}/htw-get-pricing-page-content.py 8 > ${DIR}/../../mkt/static/includes/pricing/idea-prices.html
