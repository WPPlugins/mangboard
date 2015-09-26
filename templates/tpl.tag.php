<?php

if(!function_exists('mbw_get_tag_template')){
	function mbw_get_tag_template($data){
		global $mb_tags;
		$template_tag	= "";
		if($data["tag_name"]=="table"){
			$template_start	= '<table  cellspacing="0" cellpadding="0" border="0" '.$data["ext"].__STYLE($data["style"]).'><caption>'.$data["name"].'</caption>';

			if(!empty($data["width"])){
				$template_start	.= '<colgroup>';
				$cols_width				= explode(",",$data["width"]);
				if(count($cols_width)>1){
					for($i=0;$i<count($cols_width);$i++){
						if($cols_width[$i]!="" && $cols_width[$i]!="*")
							$template_start	.= '<col style="width:'.$cols_width[$i].'"/>';
						else
							$template_start	.= '<col />';
					}
				}
				$template_start	.= '</colgroup>';
			}

			$template_start	.= '<tbody>';
			$template_end	= '</tbody></table>';			
		}else{
			$template_start	= '<'.$data["tag_name"].$data["ext"].__STYLE($data["style"]).'>';
			if(!empty($data["text"])) $template_start	.= $data["text"];
			$template_end	= '</'.$data["tag_name"].'>';
		}

		$template_tag				= $template_start.$template_end;
		if(isset($data["type"])){
			if($data["type"]=='start'){
				$template_tag		= $template_start;
				array_push($mb_tags, $data["tag_name"]);
			}else if($data["type"]=='end'){
				$template_tag		= $template_end;
				if(!empty($mb_tags)) array_pop($mb_tags);
			}else if($data["type"]=='start-end'){
				$template_tag		= $template_start.$template_end;
			}else if($data["type"]=='end-start'){
				$template_tag		= $template_end.$template_start;
			}
		}
		return $template_tag;
	}
}


?>