<?php
/*
Plugin Name: Flip a Coin by Calculator.iO
Plugin URI: https://www.calculator.io/flip-a-coin/
Description: Flip a coin online with our free, random coin toss simulator. Get instant heads or tails results to make quick decisions, settle disputes, or test your luck.
Version: 1.0.0
Author: www.calculator.io / Flip a Coin
Author URI: https://www.calculator.io/
License: GPLv2 or later
Text Domain: calcio_flip_a_coin
*/

if (!defined('ABSPATH')) exit;

if (!function_exists('add_shortcode')) return "No direct call for Flip a Coin by www.calculator.io";

function calcio_flip_a_coin_shortcode(){
    $page = 'index.html';
    return '<h2><img src="' . esc_url(plugins_url('assets/images/icon-48.png', __FILE__ )) . '" width="48" height="48">Flip a Coin</h2><div><iframe style="background:transparent; overflow: scroll" src="' . esc_url(plugins_url($page, __FILE__ )) . '" width="100%" frameBorder="0" allowtransparency="true" onload="this.style.height = this.contentWindow.document.documentElement.scrollHeight + \'px\';" id="calcio_flip_a_coin_iframe"></iframe></div>';
}


add_shortcode( 'calcio_flip_a_coin', 'calcio_flip_a_coin_shortcode' );