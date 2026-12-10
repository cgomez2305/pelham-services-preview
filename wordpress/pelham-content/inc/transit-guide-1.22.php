<?php
/**
 * Guide «California to Florida freight transit times» (1.22.6), EN and ES.
 *
 * Demand: «shipping from california to florida time» (Google suggestions), «ltl transit time» (90/month)
 * and «how long does ltl shipping take» (30/month), with no page answering them. Every figure comes from
 * the published offer (pelham_ltl_levels) and the published guides: Expedited 3 days Homestead–West Palm
 * Beach; Regular 7 and Economy 10 to all Florida; FTL quoted per load; Tampa and Jacksonville are destinations.
 *
 * Created once, on the first administrator visit after updating. If either article already exists (same
 * slug), it is not touched. Content: data/article-transit-1.22.json.
 */
if(!defined('ABSPATH'))exit;

function pelham_transit_guide_create(){
 $data=json_decode(file_get_contents(__DIR__.'/../data/article-transit-1.22.json'),true);
 if(!is_array($data))return false;
 $category=term_exists('pelham-insights','category');
 $seed=fn($html)=>function_exists('pelham_18_seed')?pelham_18_seed($html):$html;
 $insert=function($a,$lang)use($category,$seed){
  $found=get_posts(['post_type'=>'post','name'=>$a['slug'],'post_status'=>'any','numberposts'=>1,'pelham_all_languages'=>true]);
  if($found)return (int)$found[0]->ID;
  $id=wp_insert_post(wp_slash(['post_type'=>'post','post_name'=>$a['slug'],'post_title'=>$a['title'],'post_excerpt'=>$a['excerpt'],'post_content'=>$seed($a['content']),'post_status'=>'publish','comment_status'=>'closed']),true);
  if(is_wp_error($id))return 0;
  if($lang==='es')update_post_meta($id,'pelham_lang','es');
  update_post_meta($id,'pelham_seo_title',wp_slash($a['seo_title']));
  update_post_meta($id,'pelham_seo_description',wp_slash($a['description']));
  update_post_meta($id,'pelham_primary_keyword',wp_slash($a['keyword']));
  if($category)wp_set_object_terms($id,(int)$category['term_id'],'category');
  return (int)$id;
 };
 $en=$insert($data['en'],'en');$es=$insert($data['es'],'es');
 if(!$en||!$es)return false;
 if(function_exists('pelham_i18n_link_pair'))pelham_i18n_link_pair($en,$es);
 $ids=get_option('pelham_i18n_ids',[]);$ids['news/'.$data['en']['slug']]=$es;update_option('pelham_i18n_ids',$ids,false);
 return true;
}
add_action('admin_init',function(){
 if(!current_user_can('manage_options')||get_option('pelham_transit_guide_release')==='1.22.6')return;
 if(pelham_transit_guide_create()){set_transient('pelham_transit_guide_notice',1,300);update_option('pelham_transit_guide_release','1.22.6',false);}
},35);
add_action('admin_notices',function(){
 if(!current_user_can('manage_options')||!get_transient('pelham_transit_guide_notice'))return;
 delete_transient('pelham_transit_guide_notice');
 echo '<div class="notice notice-success is-dismissible"><p><strong>Pelham:</strong> new guide published in English and Spanish: <a href="'.esc_url(home_url('/news/california-to-florida-freight-transit-times/')).'">California to Florida freight transit times</a>.</p></div>';
});
