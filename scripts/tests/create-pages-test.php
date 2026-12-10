<?php
// Run the actual legacy script against read-only, edited-page fixtures.
$root=$argv[1] ?? dirname( __DIR__, 2 );$argv=['create-pages.php','--apply','--publish-new'];
define('OBJECT','OBJECT');
$fixture=[];$checks=0;$mutations=0;
function get_page_by_path($slug,...$rest){global $fixture,$checks;$checks++;return $fixture[$slug]??= (object)['ID'=>$checks,'post_status'=>'draft','post_title'=>'Título editado','post_content'=>'<p>Contenido conservado</p>'];}
function get_option($name){return $name==='permalink_structure'?'/blog/%postname%/':123;}
function wp_insert_post(...$args){global $mutations;$mutations++;throw new RuntimeException('Unexpected insert');}
function wp_update_post(...$args){global $mutations;$mutations++;throw new RuntimeException('Unexpected page update');}
function update_post_meta(...$args){global $mutations;$mutations++;throw new RuntimeException('Unexpected template change');}
function update_option(...$args){global $mutations;$mutations++;throw new RuntimeException('Unexpected setting change');}
$src=file_get_contents($root.'/scripts/create-pages.php');$src=str_replace("require '/var/www/html/wp-load.php';",'', $src);
ob_start();eval(substr($src,5));ob_end_clean();
if($checks!==16||$mutations!==0)throw new RuntimeException('Invalid fixture result');
foreach($fixture as $post){if($post->post_status!=='draft'||$post->post_title!=='Título editado'||$post->post_content!=='<p>Contenido conservado</p>')throw new RuntimeException('Existing content changed');}
echo json_encode(['existing_16_drafts_titles_content_templates_and_settings_preserved'=>true]),PHP_EOL;
