<?php
/**
 * /services/ still showed the previous site's page in production (audit 26/11/2026): «Explore Our Services»
 * with Local, Interstate and Final Mile cards, «a fleet of over 30 trucks», GPS and facilities in Jacksonville
 * and Tampa. The 1.8 layout migration never covered this page, so its old content stayed.
 *
 * On the first administrator visit after updating, if the page still has that old content, it is replaced
 * with the current Services page from data/pages.json. The old content is kept in a revision and in the
 * meta field pelham_before_1_22. Edited pages without the old markers are not touched.
 */
if(!defined('ABSPATH'))exit;

function pelham_services_page_is_legacy($content){
 foreach(['Explore Our Services','Final Mile','slider_ph_','fleet of over 30 trucks'] as $marker)if(stripos((string)$content,$marker)!==false)return true;
 return false;
}
function pelham_services_page_update(){
 $entry=null;foreach(json_decode(file_get_contents(__DIR__.'/../data/pages.json'),true) as $e)if($e['route']==='services'){$entry=$e;break;}
 $page=get_page_by_path('services');
 if(!$entry||!$page||!pelham_services_page_is_legacy($page->post_content))return false;
 wp_save_post_revision($page->ID);
 add_post_meta($page->ID,'pelham_before_1_22',['content'=>$page->post_content,'title'=>$page->post_title,'time'=>current_time('mysql')]);
 $content=function_exists('pelham_18_seed')?pelham_18_seed($entry['content']):$entry['content'];
 wp_update_post(wp_slash(['ID'=>$page->ID,'post_content'=>$content,'post_title'=>$entry['title']]));
 return true;
}
add_action('admin_init',function(){
 if(!current_user_can('manage_options')||get_option('pelham_services_page_release')==='1.22.2')return;
 if(pelham_services_page_update())set_transient('pelham_services_page_notice',1,300);
 update_option('pelham_services_page_release','1.22.2',false);
},30);
add_action('admin_notices',function(){
 if(!current_user_can('manage_options')||!get_transient('pelham_services_page_notice'))return;
 delete_transient('pelham_services_page_notice');
 echo '<div class="notice notice-success is-dismissible"><p><strong>Pelham:</strong> the Services page still had the previous site\'s content (Local, Interstate, Final Mile). It now shows the current LTL, FTL and cross-docking services. The old version is saved in the page revisions.</p></div>';
});
