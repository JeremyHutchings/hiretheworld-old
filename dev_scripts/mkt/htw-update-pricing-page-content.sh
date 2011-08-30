#!/usr/bin/sh

python ~/bin/htw-get-pricing-page-content.py 3 > ./includes/pricing/design-prices.html
python ~/bin/htw-get-pricing-page-content.py 8 > ./includes/pricing/idea-prices.html
