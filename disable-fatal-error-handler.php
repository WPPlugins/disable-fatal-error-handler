<?php
/*
Plugin Name: Disable Fatal Error Handler
Description: Your website will not send any email in case of fatal errors.
Author: Jose Mortellaro
Author URI: https://josemortellaro.com/
Domain Path: /languages/
Version: 0.0.1
Text Domain: dfeh
Domain Path: /languages/

*/
/*  This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.
This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.
*/
defined( 'ABSPATH' ) ||  exit; // Exit if accessed directly

add_filter( 'wp_fatal_error_handler_enabled', '__return_false', PHP_INT_MAX ); //No more emails on fatal errors
