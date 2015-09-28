<?php
$desktop_model				= array();
$tablet_model				= array();
$mobile_model			= array();
$desktop_model['version']	= "1.0.0";

$desktop_model['list']		= '
{"type":"list_check","width":"50px","level":"10","class":"list_check"},
{"field":"fn_user_id","name":"ID","width":"","width":"100px","mobile_width":"70px","link":"view"},
{"field":"fn_user_name","name":"이름","width":"100px","mobile_width":"70px","type":"view"},
{"field":"fn_user_level","name":"레벨","width":"30px"},
{"field":"fn_user_group","name":"그룹","width":"50px","responsive":"mb-hide-mobile mb-hide-tablet"},
{"field":"fn_login_count","name":"로그인","width":"40px","responsive":"mb-hide-mobile"},
{"field":"fn_write_count","name":"글쓰기","width":"40px","responsive":"mb-hide-mobile"},
{"field":"fn_reply_count","name":"답변","width":"40px","responsive":"mb-hide-mobile"},
{"field":"fn_comment_count","name":"댓글","width":"40px","responsive":"mb-hide-mobile"},
{"field":"fn_user_point","name":"포인트","width":"85px","responsive":"mb-hide-mobile mb-hide-tablet"},
{"field":"fn_reg_date","name":"가입/최종 접속일","width":"130px","type":"admin_reg_date_last_login","responsive":"mb-hide-mobile mb-hide-tablet"},
{"field":"admin_btn","name":"","name_btn":"수정","width":"60px","type":"admin_user_modify"}
';



$desktop_model['view']		= '
{"tpl":"tag","tag_name":"table","type":"start","name":"글보기","width":"15%,*","mobile_width":"90px,*","class":"table table-view"},
{"field":"fn_user_id","name":"회원 ID","width":"300px"},
{"field":"fn_user_name","name":"이름","width":"300px","type":"view"},
{"field":"fn_user_state","name":"상태 메시지","width":"300px"},
{"field":"fn_user_level","name":"레벨","width":"300px"},
{"field":"fn_user_group","name":"그룹","width":"300px"},
{"field":"fn_user_email","name":"이메일","width":"300px"},
{"field":"fn_user_point","name":"포인트","width":"300px"},
{"field":"fn_user_money","name":"코인","width":"300px"},
{"field":"fn_user_birthday","name":"생년월일","width":"300px"},
{"field":"fn_user_phone","name":"연락처","width":"300px"},
{"field":"fn_user_picture","name":"사진","width":"300px"},
{"field":"fn_user_icon","name":"아이콘","width":"300px"},
{"field":"fn_user_messenger","name":"메신져","width":"300px"},
{"field":"fn_user_homepage","name":"홈페이지","width":"300px"},
{"field":"fn_user_blog","name":"블로그","width":"300px"},
{"field":"fn_home_address","name":"집 주소","width":"300px"},
{"field":"fn_home_tel","name":"집 전화","width":"300px"},

{"field":"fn_allow_mailing","name":"이메일 허용","width":"300px"},
{"field":"fn_allow_message","name":"쪽지 허용","width":"300px"},
{"field":"fn_login_count","name":"로그인수","width":"300px"},
{"field":"fn_write_count","name":"글쓰기수","width":"300px"},
{"field":"fn_reply_count","name":"답변수","width":"300px"},
{"field":"fn_comment_count","name":"댓글수","width":"300px"},
{"field":"fn_reg_mail","name":"메일 인증","width":"300px"},
{"field":"fn_reg_date","name":"가입 시간","width":"300px"},
{"field":"fn_last_login","name":"최종 접속일","width":"300px"},
{"field":"fn_user_memo","name":"회원 메모","width":"300px"},
{"field":"fn_admin_memo","name":"관리자 메모","level":"10","width":"300px"},
{"tpl":"tag","tag_name":"table","type":"end"}
';


$desktop_model['write']		= '
{"tpl":"tag","tag_name":"table","type":"start","name":"회원 정보 편집","width":"15%,*","mobile_width":"90px,*","class":"table table-write"},
{"field":"fn_user_id","name":"회원 ID","width":"300px","required":"(*)","unique":"","modify":"text_static","maxlength":"20","pattern":"pattern_en_num_4ge","pattern_error":"회원 ID는 영문으로 시작하는 4~20자<br> \'영문\',\'숫자\',\'_\' 조합이여야 합니다"},
{"field":"fn_user_name","name":"이름","width":"300px","required":"(*)","maxlength":"30","pattern":"pattern_2ge","pattern_error":"이름은 최소 2자리 이상 입력하셔야 합니다"},
{"field":"fn_passwd","name":"비밀번호","width":"300px","type":"password","required":"(*)","maxlength":"16","pattern":"pattern_4ge","pattern_error":"비밀번호는 최소 4자리 이상 입력하셔야 합니다"},
{"field":"fn_user_group","name":"그룹","width":"300px","maxlength":"50"},
{"field":"fn_user_level","name":"레벨","width":"100px","type":"select","data":"0,1,2,3,4,5,6,7,8,9,10","default":"0","description":""},
{"field":"fn_user_email","name":"이메일","width":"300px","maxlength":"100"},
{"field":"fn_user_phone","name":"연락처","width":"300px"},
{"field":"fn_user_birthday","name":"생년월일","width":"300px"},
{"field":"fn_user_picture","name":"사진","width":"200px","type":"user_picture_upload"},
{"field":"fn_user_messenger","name":"메신져","width":"300px"},
{"field":"fn_user_homepage","name":"홈페이지","width":"600px"},
{"field":"fn_user_blog","name":"블로그","width":"600px"},
{"field":"fn_home_tel","name":"집 전화","width":"300px"},
{"type":"user_address_info","name":"주소","width":"100%"},
{"field":"fn_user_state","name":"상태 메시지","width":"600px","maxlength":"100"},
{"field":"fn_user_memo","name":"회원 메모","width":"600px","type":"textarea"},
{"field":"fn_admin_memo","name":"관리자 메모","level":"10","width":"600px","type":"textarea"},
{"tpl":"tag","tag_name":"table","type":"end"}
';


$tablet_model									= $desktop_model;
$mobile_model								= $desktop_model;
mbw_set_fields("select_board",$mb_fields["users"]);

mbw_set_pattern("pattern_en_num_4ge","/^[a-z]+[a-z0-9_]{3,19}$/i");
mbw_set_pattern("pattern_2ge","/^.{2,}$/");
mbw_set_pattern("pattern_4ge","/^.{4,}$/");

$mb_words["Write"]		= "W_USER_INSERT";



?>