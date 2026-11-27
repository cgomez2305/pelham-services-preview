<?php
/**
 * Fuel surcharge guide (1.22.4): Search Console showed «how to calculate fuel surcharge» and «fsc meaning»
 * queries at positions 40–90. The guide named the per-mile method without its formula. This adds the
 * general industry formula with a labelled example. It is not a Pelham rate: Pelham's contract rates use
 * a percentage, as the guide already says. Rendered after the per-mile paragraph; the stored post is not changed.
 */
if(!defined('ABSPATH'))exit;
add_filter('the_content',function($content){
 if(!is_singular('post')||!in_the_loop()||!is_main_query()||get_post_field('post_name',get_the_ID())!=='how-a-freight-fuel-surcharge-works'||str_contains($content,'fuel-per-mile-formula'))return $content;
 $anchor='Follow the quote’s agreed basis rather than applying a percentage from elsewhere.</p>';
 if(!str_contains($content,$anchor))$anchor='Follow the quote&#8217;s agreed basis rather than applying a percentage from elsewhere.</p>';
 if(!str_contains($content,$anchor))return $content;
 $add='<p class="wp-block-paragraph fuel-per-mile-formula"><strong>Typical per-mile formula:</strong> (current diesel price − agreed baseline price) ÷ miles per gallon = surcharge per mile. <em>Example only:</em> if the weekly U.S. Energy Information Administration diesel average is $0.60 above the agreed baseline and the agreement assumes 6 miles per gallon, the surcharge is $0.10 per mile. The baseline, the index and the miles per gallon come from each carrier’s agreement.</p>';
 return str_replace($anchor,$anchor.$add,$content);
},25);
