<?php

$dictionary = array(
	'TWITTERBOT_CONSUMER_KEY' => 'Consumer key',
	'TWITTERBOT_CONSUMER_SECRET' => 'Consumer secret',
	'TWITTERBOT_ACCESS_TOKEN' => 'Access token',
	'TWITTERBOT_ACCESS_TOKEN_SECRET' => 'Access token secret',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
