<?php

// check if $content has spam -------------------------------------------------------------------------- >
/*function is_spam_akismet($content) {
	global $akismet_api_host, $akismet_api_port;

// innocent until proven guilty
	$isSpam = FALSE;

	$content = (array) $content;

	if (function_exists('akismet_init')) {

		$wpcom_api_key = get_option('wordpress_api_key');

		if (!empty($wpcom_api_key)) {

// set remaining required values for akismet api
			$content['user_ip']    = preg_replace('/[^0-9., ]/', '', $_SERVER['REMOTE_ADDR']);
			$content['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
			$content['referrer']   = $_SERVER['HTTP_REFERER'];
			$content['blog']       = get_option('home');

			if (empty($content['referrer'])) {
				$content['referrer'] = get_permalink();
			}

			$queryString = '';

			foreach ($content as $key => $data) {
				if (!empty($data)) {
					$queryString .= $key . '=' . urlencode(stripslashes($data)) . '&';
				}
			}

			$response = akismet_http_post($queryString, $akismet_api_host, '/1.1/comment-check', $akismet_api_port);

			if ($response[1] == 'true') {
				update_option('akismet_spam_count', get_option('akismet_spam_count') + 1);
				$isSpam = TRUE;
			}
		}
	}
	return $isSpam;
}*/
/*
function is_spam_akismet($args) {
	global $akismet_api_host, $akismet_api_port;

	$args['user_email'] = (isset($args['user_email'])) ? $args['user_email'] : 'nobody@example.com';
	$args['user_name']  = (isset($args['user_name'])) ? $args['user_name'] : 'nobody';
// $args['referrer'] = (isset($args['referrer'])) ? $args['referrer'] : '';

	$query['user_ip']      = preg_replace('/[^0-9., ]/', '', $_SERVER['REMOTE_ADDR']);
	$query['user_agent']   = (isset($_SERVER['HTTP_USER_AGENT'])) ? $_SERVER['HTTP_USER_AGENT'] : '';
	$query['referrer']     = (isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER'] : '';
	$query['blog']         = get_option('home');
	$query['blog_lang']    = get_locale(); // default 'en_US'
	$query['blog_charset'] = get_option('blog_charset');
	$query['comment_type'] = 'forum-post'; //For more info http://bit.ly/2bVOMay

	$query['comment_content'] = $args["post_content"];
// $query['permalink']            = $args['referrer'];
	$query['comment_author']       = $args["user_name"];
	$query['comment_author_email'] = $args["user_email"];

//$query['is_test']  = "1";  // uncomment this when testing spam detection
	//$query['comment_author']  = "viagra-test-123";  // uncomment this to test spam detection

	$query_string = http_build_query($query);

	$spam = false;
	if (is_callable(array('Akismet', 'http_post'))) {
//Akismet v3.0+
		$response = Akismet::http_post($query_string, 'comment-check');
	} else {
		$response = akismet_http_post($query_string, $akismet_api_host,
			'/1.1/comment-check', $akismet_api_port);
	}
	if ('true' == $response[1]) {
		$spam = true;
	}

	return $spam;
}
*/