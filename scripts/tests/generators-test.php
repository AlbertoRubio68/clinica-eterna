<?php
// Isolated import helpers with edited ES/CA fixtures; never loads WordPress.
$root=$argv[1] ?? dirname( __DIR__, 2 );$results=[];$options=[];$menu_writes=[];$locations=['primary'=>91,'header_cta'=>92,'primary___ca'=>93];
define('OBJECT','OBJECT');
function check($name,$pass){global $results;$results[$name]=(bool)$pass;if(!$pass)throw new RuntimeException($name);}
function load_functions($file,$names){
    $tokens=token_get_all(file_get_contents($file));
    for($i=0;$i<count($tokens);$i++){
        if(!is_array($tokens[$i])||$tokens[$i][0]!==T_FUNCTION)continue;
        $j=$i+1;while(is_array($tokens[$j])&&$tokens[$j][0]===T_WHITESPACE)$j++;
        if(!is_array($tokens[$j])||$tokens[$j][0]!==T_STRING||!in_array($tokens[$j][1],$names,true))continue;
        $source='';$depth=0;$started=false;
        for(;$i<count($tokens);$i++){
            $t=$tokens[$i];$source.=is_array($t)?$t[1]:$t;
            if($t==='{'){$started=true;$depth++;}elseif($t==='}'){$depth--;if($started&&$depth===0)break;}
        }
        eval($source);
    }
}
function get_option($key,$default=false){global $options;return $options[$key]??$default;}
function add_option($key,$value,...$rest){global $options;if(array_key_exists($key,$options))return false;$options[$key]=$value;return true;}
function update_option($key,$value){global $options;$options[$key]=$value;}
function wp_get_nav_menu_items($id){return [(object)['ID'=>800,'title'=>'Tractaments editats','url'=>'/ca/tractaments/']];}
function wp_update_nav_menu_item(...$args){global $menu_writes;$menu_writes[]=$args;return 801;}
function wp_delete_post(...$args){throw new RuntimeException('Unexpected permanent deletion');}
function wp_get_nav_menu_object($name){return (object)['term_id'=>str_contains($name,'CTA')?12:11];}
function wp_create_nav_menu(...$args){throw new RuntimeException('Unexpected new menu');}
function get_nav_menu_locations(){global $locations;return $locations;}
function set_theme_mod($key,$value){global $locations;if($key==='nav_menu_locations')$locations=$value;}
function get_page_by_path($slug,...$rest){return(object)['ID'=>123,'post_name'=>$slug,'post_status'=>'draft','post_title'=>'Títol editorial','post_content'=>'<p>Text editat</p>'];}
function get_permalink($p){return '/'.(is_object($p)?$p->post_name:$p).'/';}
function home_url($path){return 'https://local.test'.$path;}
function clinica_eterna_skinlab_url(){return 'https://eternaskinlab.com/';}
function esc_url($url){return $url;}
function is_wp_error($v){return false;}
load_functions($root.'/scripts/populate-figma-pages.php',['ce_figma_replace_menu_items','ce_figma_page_url','ce_figma_get_or_create_menu','ce_figma_configure_navigation','ce_figma_footer_list','ce_figma_footer_widgets','ce_figma_configure_footer']);
check('existing_menu_ES_CA_not_deleted_or_replaced',ce_figma_replace_menu_items(11,[['title'=>'Old','url'=>'/old/']]) && !$menu_writes);
$before_locations=$locations;ce_figma_configure_navigation();check('edited_language_locations_preserved',$locations===$before_locations && !$menu_writes);
$widgets=[1=>['text'=>'<p>ES editado</p>'],7=>['text'=>'<p>CA editat</p>'],'_multiwidget'=>1];
$sidebars=['array_version'=>3,'sidebar-ca'=>['text-7']];foreach(ce_figma_footer_widgets() as $key=>$value)$sidebars[$key]=['text-1'];
$options=['widget_text'=>$widgets,'sidebars_widgets'=>$sidebars];ce_figma_configure_footer();
check('edited_widgets_and_sidebars_preserved',$options['widget_text']===$widgets && $options['sidebars_widgets']===$sidebars);
check('exact_options_backup',$options['ce_generator_widget_text_backup_v1']===$widgets && $options['ce_generator_sidebars_backup_v1']===$sidebars);
unset($options['sidebars_widgets']['footer-redes']);ce_figma_configure_footer();
check('missing_sidebar_added_without_id_collision',$options['sidebars_widgets']['footer-redes']===['text-8'] && $options['widget_text'][1]===$widgets[1] && $options['widget_text'][7]===$widgets[7] && $options['sidebars_widgets']['sidebar-ca']===['text-7']);
$after=$options;ce_figma_configure_footer();check('footer_repeat_idempotent',$options===$after);
echo json_encode($results,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),PHP_EOL;
