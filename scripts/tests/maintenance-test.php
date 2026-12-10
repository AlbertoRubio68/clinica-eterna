<?php
// Isolated behavioral checks: no WordPress bootstrap, database, or network.
define('ABSPATH', __DIR__);
$theme = $argv[1] ?? dirname( __DIR__, 2 ) . '/wp-content/themes/clinica-eterna';
$hooks = $options = $meta = $posts = $calls = $revisions = [];
$allow = true; $allow_html = true; $edit_lock = false; $backup_fail = false; $during_write = null;
class WP_Error {
    public function __construct(public $code, public $message) {}
    public function get_error_message() { return $this->message; }
}
function add_action($name, $cb, ...$rest) { global $hooks; $hooks[]=$name; }
function add_filter(...$args) {}
function get_theme_file_path($path) { global $theme; return $theme.'/'.$path; }
function current_user_can($permission) { global $allow, $allow_html; return $permission==='unfiltered_html' ? $allow_html : $allow; }
function get_option($key,$default=false) { global $options; return $options[$key]??$default; }
function add_option($key,$value,...$rest) { global $options; if(isset($options[$key]))return false;$options[$key]=$value;return true; }
function delete_option($key) { global $options; unset($options[$key]); }
function get_post($value) { global $posts; return is_object($value) ? $value : (isset($posts[$value])?clone $posts[$value]:null); }
function get_post_meta($id,$key,...$rest) { global $meta; return $meta[$id][$key]??''; }
function metadata_exists($type,$id,$key) { global $meta; return isset($meta[$id][$key]); }
function update_post_meta($id,$key,$value) { global $meta; $meta[$id][$key]=$value; }
function add_post_meta($id,$key,$value,$unique=false) { global $meta,$backup_fail; if($backup_fail || ($unique&&isset($meta[$id][$key])))return false; $meta[$id][$key]=wp_unslash($value);return 1; }
function clean_post_cache($id) {}
function wp_check_post_lock($id) { global $edit_lock; return $edit_lock; }
function wp_slash($value) { return is_array($value)?array_map('wp_slash',$value):(is_string($value)?addslashes($value):$value); }
function wp_unslash($value) { return is_array($value)?array_map('wp_unslash',$value):(is_string($value)?stripslashes($value):$value); }
function wp_save_post_revision($id) { global $posts,$revisions; $revisions[]=$posts[$id]->post_content; }
function wp_update_post($data,$error=false) { global $posts,$calls,$during_write; $data=wp_unslash($data); $posts[$data['ID']]->post_content=$data['post_content'];$calls[]=$data;if($during_write)$during_write();return $data['ID']; }
function is_wp_error($value) { return $value instanceof WP_Error; }
function absint($value) { return abs((int)$value); }
function wp_strip_all_tags($value) { return strip_tags($value); }
function ce_v5_key($value) { return strtolower(preg_replace('/[^a-zA-Z0-9]+/','',strip_tags($value))); }
function get_posts($args) { global $calls; $calls[]=['query'=>$args];return []; }
require $theme.'/inc/original-images.php';
require $theme.'/inc/performance.php';
require $theme.'/inc/contact-data.php';
require $theme.'/inc/about-v6.php';
require $theme.'/inc/public-content.php';
require $theme.'/inc/maintenance.php';
$results=[];
function check($name,$pass) { global $results; $results[$name]=(bool)$pass;if(!$pass)throw new RuntimeException($name); }
function reset_fixture() {
    global $options,$meta,$posts,$calls,$revisions,$allow,$allow_html,$edit_lock,$backup_fail,$during_write,$original;
    $options=$meta=$calls=$revisions=[];$allow=$allow_html=true;$edit_lock=$backup_fail=false;$during_write=null;
    $original='<p>clinica@eternamedicinaestetica.com</p><iframe src="https://www.google.com/maps?x=1&amp;y=2" loading="lazy"></iframe><div class="wp-block-button"><a href="/contacto/">Cita</a></div><p>Ruta C:\\eterna y comillas \'dobles\'</p>';
    $posts=[1=>(object)['ID'=>1,'post_name'=>'contacto','post_content'=>$original],2=>(object)['ID'=>2,'post_name'=>'contacte','post_content'=>$original]];
}
function plan() { global $posts; return array_map(static fn($p)=>hash('sha256',$p->post_content),$posts); }
check('public_include_has_no_query_or_write',!$calls);
check('no_public_init_migration',!in_array('init',$hooks,true));
reset_fixture();$allow=false;$r=clinica_eterna_maintenance_apply(array_values($posts),plan());check('deny_without_admin',$r instanceof WP_Error && $r->code==='ce_permissions' && !$calls);
reset_fixture();$allow_html=false;$r=clinica_eterna_maintenance_apply(array_values($posts),plan());check('deny_without_unfiltered_html',$r instanceof WP_Error && $r->code==='ce_permissions' && !$calls);
reset_fixture();$hashes=plan();$hashes[2]='old';$r=clinica_eterna_maintenance_apply(array_values($posts),$hashes);check('stale_preview_changes_nothing',$r instanceof WP_Error && $r->code==='ce_stale' && !$calls && !$meta);check('error_releases_lock',!isset($options['ce_maintenance_lock_v1']));
reset_fixture();$options['ce_maintenance_lock_v1']=time();$r=clinica_eterna_maintenance_apply(array_values($posts),plan());check('simultaneous_batch_blocked',$r instanceof WP_Error && $r->code==='ce_locked' && !$calls && isset($options['ce_maintenance_lock_v1']));
reset_fixture();$edit_lock=99;$r=clinica_eterna_maintenance_apply(array_values($posts),plan());check('active_editor_not_overwritten',$r instanceof WP_Error && $r->code==='ce_editing' && !$calls);
reset_fixture();$backup_fail=true;$r=clinica_eterna_maintenance_apply(array_values($posts),plan());check('backup_failure_prevents_write',$r instanceof WP_Error && $r->code==='ce_backup' && !$calls);
reset_fixture();$during_write=static function(){global $posts;$posts[2]->post_content='<p>Edición simultánea</p>';};$r=clinica_eterna_maintenance_apply(array_values($posts),plan());check('concurrent_edit_between_posts_preserved',$r instanceof WP_Error && $r->code==='ce_stale' && count($calls)===1 && $posts[2]->post_content==='<p>Edición simultánea</p>');
reset_fixture();$r=clinica_eterna_maintenance_apply(array_values($posts),plan());check('authorized_batch_updates_two',$r===2 && count($calls)===2);check('exact_original_backups',$meta[1]['_ce_maintenance_before_v1']===$original && $meta[2]['_ce_maintenance_before_v1']===$original);check('revisions_saved_before_updates',count($revisions)===2 && $revisions[0]===$original);check('iframe_buttons_and_slashes_preserved',$posts[1]->post_content===str_replace('clinica@','info@',$original));$writes=count($calls);$r=clinica_eterna_maintenance_apply(array_values($posts),plan());check('second_apply_idempotent',$r===0 && count($calls)===$writes);check('success_releases_lock',!isset($options['ce_maintenance_lock_v1']));
reset_fixture();clinica_eterna_maintenance_batch(20);$q=$calls[0]['query'];check('bounded_multilingual_batch',$q['posts_per_page']===20 && $q['offset']===20 && $q['suppress_filters']===true && $q['lang']==='');
$fixture=(object)['ID'=>90,'post_name'=>'contacto','post_content'=>'<p>'.implode(' ',array_keys(clinica_eterna_original_images())).'</p>'];$first=clinica_eterna_maintenance_content($fixture);$fixture->post_content=$first;check('all_image_mapping_chains_idempotent',clinica_eterna_maintenance_content($fixture)===$first);
echo json_encode($results,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE),PHP_EOL;
