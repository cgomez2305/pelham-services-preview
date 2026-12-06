<?php
/**
 * Local SEO 1.22 (auditoría de producción del 11/11/2026, docs/SEO-LOCAL-AUDIT-PLAN-2026-11.md).
 *
 * 1. 301 de /contact-information/ (la web que enlaza el Perfil de Empresa de Google de Gardena,
 *    404 en Search Console desde el 13/11/2026) a la página de Gardena, conservando los UTM.
 *    Las demás URL heredadas, las categorías y el sitemap ya los resuelve 1.21.14 (seo-migration.php).
 * 2. (Desde 1.22.5 el bloque por sede está en unique-content-1.22.php.)
 */
if(!defined('ABSPATH'))exit;

/** Ruta antigua (sin barras) => ruta nueva. */
function pelham_local_seo_redirects(){
 return ['contact-information'=>'locations/gardena-ca'];
}
/** Destino de la ruta pedida, o '' si no hay redirección. */
function pelham_local_seo_destination($request_path){
 $path=trim(strtolower((string)$request_path),'/');
 $home=trim((string)wp_parse_url(home_url('/'),PHP_URL_PATH),'/');
 if($home!==''){if(!str_starts_with($path.'/',$home.'/'))return '';$path=trim(substr($path,strlen($home)),'/');}
 $map=pelham_local_seo_redirects();
 return isset($map[$path])?$map[$path]:'';
}
add_action('template_redirect',function(){
 if(is_admin()||!in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true)||isset($_GET['preview']))return;
 $dest=pelham_local_seo_destination(wp_parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH));
 if($dest==='')return;
 // Conserva solo los UTM, para medir el tráfico que llega desde el Perfil de Empresa de Google.
 $utm=array_intersect_key(wp_unslash($_GET),array_flip(['utm_source','utm_medium','utm_campaign','utm_term','utm_content']));
 $utm=array_filter($utm,fn($v)=>is_string($v)&&strlen($v)<=100);
 wp_safe_redirect(add_query_arg(array_map('rawurlencode',$utm),home_url('/'.$dest.'/')),301,'Pelham local SEO 1.22');exit;
},0);

// La sección por sede (plazos, guías) está en unique-content-1.22.php desde 1.22.5.

// /blog/ es la página de entradas (page_for_posts): url_to_postid() no la resuelve y seguía en el
// sitemap aunque 1.21.14 la redirige a /news/. Se excluye cualquier página heredada que redirija.
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
 if($type!=='page'||!function_exists('pelham_legacy_paths'))return $args;
 $ids=[];
 foreach(array_keys(pelham_legacy_paths()) as $path){$page=get_page_by_path(trim($path,'/'));if($page)$ids[]=$page->ID;}
 if($ids)$args['post__not_in']=array_values(array_unique(array_merge($args['post__not_in']??[],$ids)));
 return $args;
},20,2);
