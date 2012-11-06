# How To: Upgrade Bootstrap


## Get the latest version

* [Download latest bootstrap/master source from here](https://github.com/twitter/bootstrap/zipball/master)
* [Download latest bootstrap/master compiled from here](http://twitter.github.com/bootstrap/assets/bootstrap.zip)

## Upgrade

* Delete all the .less files in /application/css/bootstrap
* Delete all the .js files in /application/scripts/bootstrap

### Extract all the files from the source archive
* Copy all the .js files to /application/scripts/bootstrap
* Copy all the .less files to /application/css/bootstrap

### Extract all the files from the compiled archive
* Copy the two .js files to /application/scripts/bootstrap

## Put the HTW stuff back in

Add this to the bottom of /application/css/bootstrap/mixins.less:

    @import "../htw-mixins.less";

Add this to the bottom of /application/css/bootstrap/variables.less:

    @import "../htw-variables.less";

Replace sprites.less in /application/css/bootstrap/bootstrap.less (~line 31) with this:

    // Using fontawesome instead of glypicons
    // @import "sprites.less";
    @import "../type/font-awesome.less";
