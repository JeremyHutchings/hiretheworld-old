#!/bin/sh

# You can either pass in a filename and just check that, or just run it and it'll
# check the folder it's in, plus all subfolder, recursively.

if [ -n "$1" ]; then
  # Assume that it's just one file or a list of files, check that.
  LIST=$1
else
  LIST=`find . -type f \( -name \*html\* -o -name \*php\* \)`
fi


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
