<?php

$dictionary = array(
	'TWITTERBOT_CONSUMER_KEY' => 'Ключ приложения',
	'TWITTERBOT_CONSUMER_SECRET' => 'Секрет приложения',
	'TWITTERBOT_ACCESS_TOKEN' => 'Токен доступа',
	'TWITTERBOT_ACCESS_TOKEN_SECRET' => 'Секрет токена доступа',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
