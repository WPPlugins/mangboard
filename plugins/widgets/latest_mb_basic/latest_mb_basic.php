<?php 
/*
Plugin Name: MangBoard 최근게시물
Plugin URI: http://www.mangboard.com
Description: MangBoard 최근게시물
Version: 1.0
Author: Hometory
Author URI: http://www.hometory.com
*/

/*
플러그인 수정시 현재 파일에 있는 "latest_mb_basic"을 전부 수정해서 사용하시면 됩니다 (폴더이름 포함)
	플러그인 이름 : latest_아이디_스킨특징
여러개의 최근 게시물 플러그인을 사용해야 할 경우 아래의 코드에서 mb_latest를 수정해서 사용하시면 됩니다
	$mb_shortcode		= "mb_latest"; 
	예) $mb_shortcode		= "mb_latest_blue";
*/

//Shortcode Action 등록
function mbw_shortcode_latest_mb_basic($content){
	$mb_shortcode		= "mb_latest";
	if(stripos($content, '['.$mb_shortcode) !== false){
		mbw_latest_mb_basic_css();
		add_shortcode($mb_shortcode, 'mbw_create_latest_mb_basic');						
	}
}
add_action('mbw_shortcode', 'mbw_shortcode_latest_mb_basic',5); 


function mbw_create_latest_mb_basic($args){
	if(!empty($args['echo'])){
		echo mbw_get_latest_mb_basic("shortcode",$args);
	}else{
		return mbw_get_latest_mb_basic("shortcode",$args);
	}
}
function mbw_latest_mb_basic_css(){
	loadStyle(MBW_PLUGIN_URL."plugins/widgets/latest_mb_basic/css/style.css");
}

if(!function_exists('mbw_get_latest_mb_basic')){
	function mbw_get_latest_mb_basic($mode,$data){		
		global $mdb,$mstore,$mb_admin_tables,$mb_fields;
		$title_max_length		= 50;
		
		if(empty($data['name'])) return;
		else $name			= str_replace('"','',$data['name']);
		if(empty($data['post_id'])){
			$post_id				= $mdb->get_var("SELECT ".$mb_fields["board_options"]["fn_post_id"]." FROM ".$mb_admin_tables["board_options"]." where ".$mb_fields["board_options"]["fn_board_name2"]."='".$name."' limit 1");
		}else $post_id			= $data['post_id'];
		if(empty($data['list_size'])) $list_size			= "5";
        else $list_size			= $data['list_size'];
		if(empty($data['title'])) $title			= "";
        else $title			= $data['title'];

		if(empty($data['category1'])) $category1			= "";
        else $category1			= $data['category1'];
		if(empty($data['style'])) $div_style			= "";
        else $div_style			= " style='".str_replace("'",'"',$data['style'])."'";

		$board_field			= $mstore->get_board_select_fields(array("fn_pid","fn_title","fn_category1"),$name);

		$latest_permalink		= get_permalink($post_id);
		if(strpos($latest_permalink, '?') === false)	$latest_permalink		= $latest_permalink."?";
		else 	$latest_permalink		= $latest_permalink."&";
		if(!empty($category1)) $latest_permalink		= $latest_permalink."category1=".$category1."&";			
		$latest_permalink		= $latest_permalink."mode=view&board_pid=";
		
		$table_name				= mbw_get_table_name($name);
		$where_query				= "";

		if(!empty($category1)){
			$where_query		= " where ".$board_field["fn_category1"]."='".$category1."'";
		}
		$latest_list		= $mdb->get_results("SELECT * FROM " . $table_name . $where_query." order by ".$board_field["fn_pid"]." DESC limit 0,".$list_size, ARRAY_A);

		$latest_html	= '<div>';
		$latest_html	= $latest_html.'<div'.$div_style.' class="mb-latest mb-'.$mode.'">';
		if($mode!="widget" && !empty($title)) 
			$latest_html	= $latest_html.'<div class="mb-latest-title"><a href="'.get_permalink($post_id).'" title="'.esc_attr($title).'">'.$title.'</a></div>';

		$latest_html	= $latest_html.'<div class="mb-latest-box"><table  cellspacing="0" cellpadding="0" border="0" class="table table-latest">';
		$latest_html	= $latest_html.'<colgroup><col style="width:100%" /></colgroup>';
		$latest_html	= $latest_html.'<tbody>';

		if(!empty($latest_list)){
			foreach($latest_list as $latest_item){
				$post_title		= mbw_htmlspecialchars_decode($latest_item[$board_field["fn_title"]]);
				if(mb_strlen($post_title)>$title_max_length){
					$post_title		= mb_substr($post_title, 0, $title_max_length)."...";
				}
				$latest_html	= $latest_html.'<tr><td>';
				$latest_html	= $latest_html.'<a href="'.$latest_permalink.$latest_item[$board_field["fn_pid"]].'" title="'.esc_attr($latest_item[$board_field["fn_title"]]).'"><span>'.mbw_htmlspecialchars($post_title).'</span></a>';
				$latest_html	= $latest_html.'</td></tr>';
			}
		}else{
			$latest_html	= $latest_html.'<tr><td align="center" style="text-align:center;">'.__MM("MSG_LIST_ITEM_EMPTY").'</td></tr>';
		}

		$latest_html	= $latest_html."</tbody></table></div>";
		$latest_html	= $latest_html."</div></div>";
		return $latest_html;
	}
}


function register_latest_mb_basic() {	
    register_widget( 'mbw_latest_mb_basic' );
}
add_action( 'widgets_init', 'register_latest_mb_basic' );



class mbw_latest_mb_basic extends WP_Widget {

	//4.3.0 버젼부터 __construct() 함수로 사용해야 함
    function mbw_latest_mb_basic() {
		mbw_latest_mb_basic_css();
        $widget_ops = array('classname' => 'mbw_latest_mb_basic', 'description' => __('A Sidebar widget to display latest post entries in your sidebar.','mangboard') ); 
        $this->WP_Widget('mbw_latest_mb_basic', __('MangBoard Latest','mangboard'), $widget_ops);
    } 

    function widget($args, $instance) {
        extract($args);
		echo $before_widget;
        $title				= apply_filters('widget_title', $instance['title'] ); 
        if ( !empty( $title ) ) { echo $before_title . $title . $after_title; };
		echo mbw_get_latest_mb_basic("widget",$instance);
		echo $after_widget;
    }

     
    function form($instance) {
		global $wpdb;
        $defaults			= array( 'title' => '','list_size' => '5', 'post_id' => '', 'name' => '', 'category1' => '' ); 
		$size_options		= array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15); 
        $instance = wp_parse_args( (array) $instance, $defaults );
        $title = strip_tags($instance['title']);
		$name = strip_tags($instance['name']);
		$category1 = strip_tags($instance['category1']);
		$list_size = strip_tags($instance['list_size']);
        $post_id = strip_tags($instance['post_id']);

		$mbw_list = $wpdb->get_results("SELECT * FROM " . $wpdb->prefix . "posts where post_status='publish' and post_content like '%".MBW_SHORTCODE_BOARD." name=%' order by ID DESC");
        ?>
         
		<p><label><?php _e('Title','mangboard') ?>: <input class="widefat" name="<?php echo $this->get_field_name('title'); ?>"  type="text" value="<?php echo esc_attr($title); ?>" /></label></p>
		<p><label><?php _e('Size','mangboard') ?>: 
		<select class="widefat" name="<?php echo $this->get_field_name('list_size'); ?>">
			<?php
			$list_size = count($size_options);
			$option_html			= "";
			for ($i = 0; $i < $list_size; $i++){
				$option_html		= $option_html.'<option value="'.$size_options[$i].'"';
				if ($instance['list_size'] == $size_options[$i]) $option_html		= $option_html.' selected="selected"'; 
				$option_html		= $option_html.'>'.$size_options[$i].'</option>';
			}
			echo $option_html;
			?>
		</select></label></p>

		<p><label><?php _e('Target','mangboard') ?>: 
		<select class="widefat" name="<?php echo $this->get_field_name('post_id'); ?>" onchange='mb_latest_target_change(this);'>
			<?php
			$list_size = count($mbw_list);
			$option_html			= "";
			$board_names			= array();
			$title_max_length		= 13;
			
			for ($i = 0; $i < $list_size; $i++) {
				$post_content		= $mbw_list[$i]->post_content;
				$post_title			= $mbw_list[$i]->post_title;
				$index1				= strpos($post_content,"name=")+5;
				$index2				= strpos($post_content," ",$index1);
				if($index2===false)
					$index2				= strpos($post_content,'"',$index1+1);
				$board_name		= str_replace('"','',substr($post_content,$index1,$index2-$index1));				 

				if(mb_strlen($post_title)>$title_max_length){
					$post_title		= mb_substr($post_title, 0, $title_max_length)."...";
				}
				$post_title			= $post_title.' ['.$board_name.']';
				
				$option_html		= $option_html.'<option value="'.$mbw_list[$i]->ID.'"';
				if ($instance['post_id'] == $mbw_list[$i]->ID) $option_html		= $option_html.' selected="selected"'; 
				$option_html		= $option_html.'>'.$post_title.'</option>';

				if(empty($name)) $name		= $board_name;
				$board_names[]		= "'".$board_name."'";
			}
			echo $option_html;
			?>
		</select></label></p>		

		<p><label><?php _e('Category','mangboard') ?>: <input class="widefat" name="<?php echo $this->get_field_name('category1'); ?>"  type="text" value="<?php echo esc_attr($category1); ?>" /></label></p>

		<input class="mb-latest-name" name="<?php echo $this->get_field_name('name'); ?>" readonly type="hidden" value="<?php echo esc_attr($name); ?>" />
		<script type='text/javascript'>
			function mb_latest_target_change(objTarget){
				var names		= new Array(<?php echo implode(",",$board_names);?>);
				jQuery(".mb-latest-name").val(names[objTarget.selectedIndex]);
			}
		</script>
        <?php
    }
 
    function update($new_instance, $old_instance) {
        $instance = $old_instance;
        $instance['title']			= strip_tags($new_instance['title']);
		$instance['name']			= strip_tags($new_instance['name']);
		$instance['category1']		= strip_tags($new_instance['category1']);
		$instance['list_size']		= strip_tags($new_instance['list_size']);
        $instance['post_id']		= strip_tags($new_instance['post_id']); 
        return $instance;
    }    
}
?>