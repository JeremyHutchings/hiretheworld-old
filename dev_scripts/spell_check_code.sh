#!/bin/sh

LIST=`find . -type f \( -name \*html\* -o -name \*php\* \)`

for file in $LIST
do
  #MISSPELLINGS=`html2text $file|sed 's/\*//g'|aspell -H list`
  MISSPELLINGS=`cat $file|aspell -H list`
  if [ -n "$MISSPELLINGS" ]; then
    echo 'Mispellings for: '$file
    echo '--------------------------------'
    echo $MISSPELLINGS
    echo
  fi
done
