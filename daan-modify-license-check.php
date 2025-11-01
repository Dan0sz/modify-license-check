<?php
/**
 * Plugin Name: Daan - Modify EDD Software Licensing's License Check
 * Description: Modifies EDD Software Licensing's license check response to include data from EDD Recurring Payments.
 * Version: 1.0.0
 * Author: Daan from Daan.dev
 * Author URI: https://daan.dev
 * GitHub Plugin URI: Dan0sz/modify-license-check
 * Primary Branch: master
 * License: MIT
 */

require_once __DIR__ . '/vendor/autoload.php';

$daan_modify_license_check = new \Daan\ModifyLicenseCheck\Plugin();