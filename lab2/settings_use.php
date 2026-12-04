<?php
spl_autoload_register();

use Singleton\Settings;

Settings::get()->items_per_page = 20;
Settings::get()->site_title = 'Мой сайт';
Settings::get()->debug_mode = true;

echo Settings::get()->items_per_page . '<br />';
echo Settings::get()->site_title . '<br />';
var_dump(Settings::get()->debug_mode);