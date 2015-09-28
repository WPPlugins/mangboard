<?php
$desktop_model					= array();
$tablet_model					= array();
$mobile_model				= array();
$desktop_model['version']		= "1.0.0";

$desktop_model['list']		= '
{"type":"list_check","width":"40px","level":"10","class":"list_check"},
{"field":"fn_pid","name":"번호","width":"60px","responsive":"mb-hide-mobile mb-hide-tablet"},
{"field":"fn_file_path","name":"이미지","width":"50px","height":"50px","search":"false","type":"img_ratio","size":"small"},

{"field":"fn_board_name","name":"게시판(Pid)","width":"120px","type":"admin_board_name_pid","responsive":"mb-hide-mobile"},
{"field":"fn_file_name","name":"파일 이름","width":"","type":"admin_file_name_size","td_class":"text-left"},
{"field":"fn_download_count","name":"다운로드 수","width":"80px"},
{"field":"fn_user_name","name":"회원/등록일","width":"140px","type":"admin_user_name_pid_date","responsive":"mb-hide-mobile"}
';

//글보기 스킨 수정
$desktop_model['view']		= '
{"tpl":"tag","tag_name":"table","type":"start","name":"글보기","width":"20%,*","mobile_width":"90px,*","class":"table table-view"},
{"field":"fn_pid","name":"번호","width":"60px"},
{"field":"fn_user_name","name":"회원 이름","width":"40px"},
{"field":"fn_board_name","name":"게시판 이름","width":"40px"},
{"field":"fn_board_pid","name":"게시판 번호","width":"40px"},
{"field":"fn_file_name","name":"파일 이름","width":"40px"},
{"field":"fn_file_caption","name":"파일 캡션","width":"40px"},
{"field":"fn_file_alt","name":"대체 텍스트","width":"40px"},
{"field":"fn_file_description","name":"파일 설명","width":"40px"},
{"field":"fn_file_size","name":"파일 용량","width":"40px"},
{"field":"fn_reg_date","name":"등록일","width":"40px"},
{"tpl":"tag","tag_name":"table","type":"end"}
';


//글작성 스킨 수정
$desktop_model['write']		= '
{"tpl":"tag","tag_name":"table","type":"start","name":"글쓰기","width":"20%,*","mobile_width":"90px,*","class":"table table-write"},
{"field":"fn_user_name","name":"회원 이름","width":"300px"},
{"field":"fn_board_name","name":"게시판 이름","width":"300px"},
{"field":"fn_board_pid","name":"게시판 번호","width":"300px"},
{"field":"fn_file_name","name":"파일 이름","width":"300px"},
{"field":"fn_file_caption","name":"파일 캡션","width":"300px"},
{"field":"fn_file_alt","name":"대체 텍스트","width":"300px"},
{"field":"fn_file_description","name":"파일 설명","width":"300px"},
{"field":"fn_file_size","name":"파일 용량","width":"300px"},
{"field":"fn_reg_date","name":"등록일","width":"300px"},
{"tpl":"tag","tag_name":"table","type":"end"}
';

$tablet_model									= $desktop_model;
$mobile_model								= $desktop_model;
mbw_set_fields("select_board",$mb_fields["files"]);


if(mbw_is_admin_page()){		//어드민 페이지에서만 실행
	if(mbw_get_request_mode()=="Frontend"){		// 게시판 모드일 경우에만
		add_action('mbw_board_skin_search', 'mbw_get_date_search_template');		// 기간 설정 템플릿 추가
	}
}

?>