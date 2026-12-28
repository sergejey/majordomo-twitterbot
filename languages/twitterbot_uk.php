<?php

$dictionary = array(
	'TWITTERBOT_CONSUMER_KEY' => 'Ключ застосунку',
	'TWITTERBOT_CONSUMER_SECRET' => 'Секрет застосунку',
	'TWITTERBOT_ACCESS_TOKEN' => 'Токен доступу',
	'TWITTERBOT_ACCESS_TOKEN_SECRET' => 'Секрет токена доступу',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
