# Silverstripe Elemental Switch Tabs module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-password-saver.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-password-saver)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-password-saver/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-password-saver/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-password-saver/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-password-saver?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/password-saver/version)](https://packagist.org/packages/sunnysideup/password-saver)
[![License](https://poser.pugx.org/sunnysideup/password-saver/license)](https://packagist.org/packages/sunnysideup/password-saver)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/password-saver/d/monthly)](https://packagist.org/packages/sunnysideup/password-saver)


## TL;DR

You can use this like any other password field


```php

class MyDataObject extends DataObject
{

    private static $db = [
        'Password' => 'Varchar'
    ];
}
```


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/password-saver
```

### Configuration



In the `_config` folder you will find the `password-saver.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `password-saver.yml.example` files into your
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
