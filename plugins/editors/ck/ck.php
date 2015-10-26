<?php
$editor_type							= "C";
$editor_name							= "CK 에디터";
$mb_editors[$editor_type]			= array("type"=>$editor_type,"name"=>$editor_name,"script"=>"sendBoardWriteData(ckeditor.getData());");

function mbw_editor_ck_init(){
	if(mbw_get_param("mode")=="write"){
		if(mbw_get_vars("device_type")=="mobile"){
			wp_register_script('ck-editor-js', 'http://cdn.ckeditor.com/4.5.4/basic/ckeditor.js');	
		}else{
			wp_register_script('ck-editor-js', 'http://cdn.ckeditor.com/4.5.4/standard/ckeditor.js');	
		}	
		wp_enqueue_script('ck-editor-js');
		loadStyle(MBW_PLUGIN_URL."plugins/editors/ck/css/style.css");
	}
}
add_action('wp_enqueue_scripts', 'mbw_editor_ck_init',5);
add_action('admin_enqueue_scripts', 'mbw_editor_ck_init',5);


function mbw_editor_ck_template($action, $data){
	mbw_set_board_option("fn_editor_type","C");
	
	if(empty($data["width"])) $data["width"]			= '100%';
	if(empty($data["height"])) $data["height"]		= '360px';

	$item_html		= "";
	$item_html		.= '<input type="hidden" name="data_type" id="data_type" value="html" />';
	$item_html		.= '<textarea'.$data["ext"].__STYLE("width:".$data["width"].";height:".$data["height"].";".$data["style"]).' name="'.$data["item_name"].'" id="'.$data["item_id"].'" title="'.$data["name"].'">'.$data["value"].'</textarea>';
	$config_name		= "standard_config";
	if(mbw_get_vars("device_type")=="mobile") $config_name		= "basic_config";		
	$item_html		.= '<script>window.onload = function() {ckeditor = CKEDITOR.replace( "'.$data["item_id"].'",{customConfig: "'.MBW_PLUGIN_URL.'plugins/editors/ck/'.$config_name.'.js"} );};</script>';	

	echo $item_html;	
}
add_action('mbw_editor_'.$editor_type, 'mbw_editor_ck_template',1,2); 

?>