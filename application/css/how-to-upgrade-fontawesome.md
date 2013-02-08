# How To: Upgrade Fontawesome


## Get the latest version

* [Download latest fontawesome from here](https://github.com/FortAwesome/Font-Awesome/zipball/master)

## Upgrade

* Delete all the font-awesome.* or fontawesome.* files in /application/css/type

### Extract all the files from the archive
* Copy all the ~/css/font-awesome.css to /application/css/type
* Copy all the ~/css/font-awesome.less to /application/css/type
* Copy all the ~/font/.* to /application/css/type


## Change the paths

Change the @fontAwesomePath at the top of /application/css/type/fontawesome.less to this:

    @FontAwesomePath: '/application/css/type';

Change the paths at the top of /application/css/type/fontawesome.css from this:

    src: url('../font/fontawesome-webfont.eot?v=3.0.1');

to this:

    src: url('/application/css/type/fontawesome-webfont.eot?v=3.0.1');

i.e. replace '../font/' with '/application/css/type/'

