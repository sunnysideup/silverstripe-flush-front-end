# Silverstripe flush-front-end module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-flush-front-end.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-flush-front-end)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-flush-front-end/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-flush-front-end/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-flush-front-end/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-flush-front-end?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/flush-front-end/version)](https://packagist.org/packages/sunnysideup/flush-front-end)
[![License](https://poser.pugx.org/sunnysideup/flush-front-end/license)](https://packagist.org/packages/sunnysideup/flush-front-end)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/flush-front-end/d/monthly)](https://packagist.org/packages/sunnysideup/flush-front-end)


## TL;DR

### easy way

`SS_FLUSH_ON_DEPLOY` and set this to a file that changes on deploy

### what it solves
https://github.com/silverstripe/silverstripe-framework/issues/3092

### How this works:

 1. when you run a `sake dev/build flush=all` on the command line, it creates a record in the database.
 2. at the end of the run, it opens a link on the front-end to flush from the front-end. 
 3. the front-end can run this savely, because it contains a secret hash
 4. this front-end request then runs a flush of sorts.

### how to use it

run `sake dev flush=all` from the command line and the front-end will be flushed.

## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/flush-front-end
```

### Configuration



In the `_config` folder you will find the `flush-front-end.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `flush-front-end.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
