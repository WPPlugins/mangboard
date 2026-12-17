<?php
$kcaptcha	= plugins_url('', __FILE__)."/";
mbw_set_option("kcaptcha_image_url", $kcaptcha.'kcaptcha_image.php');
mbw_set_option("kcaptcha_image_path", $kcaptcha.'kcaptcha_image.php');

if(!function_exists('mbw_api_header_kcaptcha')){	
	function mbw_api_header_kcaptcha(){	
		if ( !empty($_REQUEST["mode"]) ) {
			$mode		= $_REQUEST["mode"];
			if ( is_array($mode) ) {
				$mode		= implode("_", $mode);
			}
			if ( !empty($_REQUEST["board_action"]) ){
				$board_action	= $_REQUEST["board_action"];
				if ( is_array($board_action) ) {
					$board_action		= implode("_", $board_action);
				}
				$mode			= $mode."_".$board_action;
			}
		} else {
			$mode		= "mb";
		}
		if ( !mbw_is_login() && intval(mbw_get_option("kcaptcha_mode")) !=0 ) {
			if ( isset($_REQUEST['kcaptcha_img']) && $_REQUEST['kcaptcha_img'] == "" ) {
				mbw_error_message("MSG_FIELD_EMPTY_ERROR1", "W_KCAPTCHA","1201","kcaptcha_img");
			} else if ( !empty($_REQUEST['kcaptcha_img']) ) {
				$session = @session_id();
				if ( empty($session) ) {
					@session_start();
				}
				$mode	= preg_replace("/[^0-9a-zA-Z\_\-]/", "", $mode);
				if ( !empty($_SESSION[$mode.'_captcha_keystring']) ) {
					if ( $_SESSION[$mode.'_captcha_keystring'] !== $_REQUEST['kcaptcha_img'] ) {
						mbw_error_message("MSG_MATCH_ERROR", "W_KCAPTCHA","1206","kcaptcha_img");
					}
				}else{
					mbw_error_message("MSG_MATCH_ERROR", "W_KCAPTCHA","1206","kcaptcha_img");
				}
				
			}
		}
	}
}
add_action('mbw_board_api_header', 'mbw_api_header_kcaptcha');
add_action('mbw_comment_api_header', 'mbw_api_header_kcaptcha');


if(!function_exists('mbw_api_footer_kcaptcha')){	
	function mbw_api_footer_kcaptcha(){	
		if ( !empty($_REQUEST["mode"]) ) {
			$mode		= $_REQUEST["mode"];
			if ( is_array($mode) ) {
				$mode		= implode("_", $mode);
			}
			if ( !empty($_REQUEST["board_action"]) ){
				$board_action	= $_REQUEST["board_action"];
				if ( is_array($board_action) ) {
					$board_action		= implode("_", $board_action);
				}
				$mode			= $mode."_".$board_action;
			}
		} else {
			$mode		= "mb";
		}
		if ( !mbw_is_login() && intval(mbw_get_option("kcaptcha_mode")) !=0 ) {
			$session = @session_id();
			if ( empty($session) ) {
				@session_start();
			}
			$mode	= preg_replace("/[^0-9a-zA-Z\_\-]/", "", $mode);
			//사용이 완료된 세션 삭제
			if ( !empty($_SESSION[$mode.'_captcha_keystring']) ) {
				unset($_SESSION[$mode.'_captcha_keystring']);
			}
			if ( !empty($_SESSION[$mode.'_captcha_time']) ) {
				unset($_SESSION[$mode.'_captcha_time']);
			}
		}
	}
}
add_action('mbw_board_api_footer', 'mbw_api_footer_kcaptcha');
//댓글은 페이지 갱신이 안되기 때문에 세션을 삭제하지 않고 반복 사용 허용
//add_action('mbw_comment_api_footer', 'mbw_api_footer_kcaptcha');
?>