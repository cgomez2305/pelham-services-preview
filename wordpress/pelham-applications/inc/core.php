<?php
if(!defined('ABSPATH'))exit;
function pa_schema($kind){static $schema; $schema??=json_decode(file_get_contents(PA_DIR.'/inc/schema.json'),true);return $schema[$kind]??[];}
/** Interface text in the visitor's language (Pelham Content's dictionary). */
function pa_t($text){return function_exists('pelham_t')?pelham_t($text):$text;}
/** Page check that also matches the Spanish version of a page. */
function pa_is_page($slugs){return function_exists('pelham_is_page')?pelham_is_page($slugs):is_page($slugs);}
function pa_link($route){return function_exists('pelham_link')?pelham_link($route):home_url('/'.trim($route,'/').'/');}
/** Language a request was started in; emails to the applicant follow it. */
function pa_request_lang($id){return get_post_meta($id,'_pa_lang',true)==='es'?'es':'en';}
function pa_t_for($text,$lang){
 if($lang!=='es'||!function_exists('pelham_t'))return $text;
 $previous=$GLOBALS['pelham_lang_override']??null;$GLOBALS['pelham_lang_override']='es';$out=pelham_t($text);
 if($previous===null)unset($GLOBALS['pelham_lang_override']);else $GLOBALS['pelham_lang_override']=$previous;return $out;
}
/** Request kinds. 'application' (account application) and 'claim' are the forms; customer, credit and terms were the separate forms of 1.4.0, kept readable for records created with it. */
function pa_kinds(){return ['customer'=>'Customer Application','credit'=>'Credit Application','terms'=>'Terms and Agreements','claim'=>'Claim Form'];}
function pa_kind_valid($kind){return is_string($kind)&&(isset(pa_kinds()[$kind])||$kind==='application');}
function pa_kind_label($kind){return pa_kinds()[$kind]??'Account application';}
/** Public page of a request type in a language (Spanish registration page when it exists). */
function pa_page_url($kind,$lang){
 $route=$kind==='claim'?'claims':'register';$url=home_url($kind==='claim'?'/claims/':'/register/');
 if($lang==='es'){$ids=get_option('pelham_i18n_ids',[]);if(!empty($ids[$route])&&get_post_status($ids[$route])==='publish')$url=get_permalink($ids[$route]);}
 return $url;
}
function pa_error($message,$status=400,$fields=[]){return new WP_Error('pelham_application',$message,['status'=>$status,'fields'=>$fields]);}
function pa_key(){return hash('sha256',defined('PELHAM_APPLICATIONS_KEY')?PELHAM_APPLICATIONS_KEY:wp_salt('auth'),true);}
function pa_encrypt($value){
 if(!function_exists('openssl_encrypt'))throw new RuntimeException('OpenSSL is required for private application storage.');
 $iv=random_bytes(12);$tag='';$cipher=openssl_encrypt(wp_json_encode($value), 'aes-256-gcm',pa_key(),OPENSSL_RAW_DATA,$iv,$tag,'pelham-applications',16);
 if($cipher===false)throw new RuntimeException('Private storage unavailable.');return base64_encode($iv.$tag.$cipher);
}
function pa_decrypt($value){
 $raw=base64_decode((string)$value,true);if(!$raw||strlen($raw)<29)return [];
 $json=openssl_decrypt(substr($raw,28),'aes-256-gcm',pa_key(),OPENSSL_RAW_DATA,substr($raw,0,12),substr($raw,12,16),'pelham-applications');
 if($json===false)throw new RuntimeException('Cannot unlock this record. Check the application encryption key.');return json_decode($json,true)?:[];
}
function pa_get($id,$key='_pa_payload'){return pa_decrypt(get_post_meta($id,$key,true));}
function pa_put($id,$payload,$key='_pa_payload'){update_post_meta($id,$key,wp_slash(pa_encrypt($payload)));}
function pa_hash($value){return hash('sha256',wp_json_encode($value));}
function pa_secret_hash($value){return hash_hmac('sha256',$value,wp_salt('secure_auth'));}
function pa_reference($id){return (get_post_meta($id,'_pa_test',true)?'TEST-':'PEL-').str_pad((string)$id,6,'0',STR_PAD_LEFT);}
function pa_can_review(){return current_user_can('pelham_review_applications');}
function pa_documents(){
 $manifest=json_decode(file_get_contents(PA_DIR.'/documents/manifest.json'),true);$out=[];
 foreach(['customer'=>'Customer-Application','credit'=>'Credit-Application','terms'=>'Terms-and-Agreements-Pelham','claim'=>'Claim-Form'] as $key=>$name)$out[$key]=['title'=>str_replace('-',' ',$name),'sha256'=>$manifest[$name]['sha256'],'text'=>file_get_contents(PA_DIR.'/documents/'.$name.'.txt')];
 return $out;
}
function pa_signatures_needed($p){
 $customer=['customer'=>['name'=>'customer_signer','title'=>'customer_title','doc'=>'customer','label'=>'Business account application']];
 $terms=['terms'=>['name'=>'terms_signer','title'=>'terms_title','doc'=>'terms','label'=>'Transport terms and conditions']];
 $credit=['credit'=>['name'=>'credit_signer','title'=>'credit_title','doc'=>'credit','label'=>'Credit application'],'guarantee'=>['name'=>'guarantor','title'=>null,'doc'=>'credit','label'=>'Personal guaranty']];
 if($p['kind']==='claim')return ['claim'=>['name'=>'claim_signer','title'=>null,'doc'=>'claim','label'=>'Freight claim']];
 if($p['kind']==='customer')return $customer;
 if($p['kind']==='credit')return $credit;
 if($p['kind']==='terms')return $terms;
 // Combined account application: one signature for the account and transport agreement is stored for both documents.
 $s=['customer'=>['name'=>'customer_signer','title'=>'customer_title','doc'=>'customer','label'=>'Account and transport agreement'],'terms'=>['name'=>'terms_signer','title'=>'terms_title','doc'=>'terms','label'=>'Account and transport agreement']];
 if(($p['data']['request_credit']??'')==='Yes')$s+=['credit'=>['name'=>'credit_signer','title'=>'credit_title','doc'=>'credit','label'=>'Credit applicant signature'],'guarantee'=>['name'=>'guarantor','title'=>null,'doc'=>'credit','label'=>'Personal guarantor signature']];return $s;
}
function pa_clean_data($kind,$input,$email){
 $data=[];foreach(pa_schema($kind) as $f){$v=$input[$f['key']]??'';if(!is_scalar($v))$v='';$v=$f['type']==='checkbox'?(!empty($v)?'1':''):sanitize_textarea_field((string)$v);$data[$f['key']]=substr($v,0,$f['type']==='textarea'?5000:250);}
 $data['email']=$email;
 if(in_array($kind,['application','customer'],true)&&!empty($data['billing_same']))foreach(['address','city','state','zip'] as $key)$data['billing_'.$key]=$data[$key];
 if($kind==='application'){
  $credit=($data['request_credit']??'')==='Yes';
  if(!$credit)foreach(pa_schema($kind) as $f)if(($f['condition']??'')==='credit')$data[$f['key']]='';
  // One authorized signer and one set of initials (1.5): fill the per-document fields the original PDFs use.
  if($credit&&!empty($data['guarantor_same']))$data['guarantor']=$data['signer_name']??'';
  foreach(['customer','terms','credit'] as $doc){$data[$doc.'_signer']=$doc==='credit'&&!$credit?'':($data['signer_name']??'');$data[$doc.'_title']=$doc==='credit'&&!$credit?'':($data['signer_title']??'');}
  for($page=1;$page<=4;$page++)$data['terms_initials_'.$page]=$data['terms_initials']??'';
  $data['accept_customer']=$data['accept_terms']??'';
 }
 return $data;
}
function pa_validate($p){
 $errors=[];$data=$p['data'];foreach(pa_schema($p['kind']) as $f){
  if(($f['condition']??'')==='credit'&&($data['request_credit']??'')!=='Yes')continue;
  $v=$data[$f['key']]??'';
  if($f['required']&&trim((string)$v)===''){$errors[$f['key']]=$f['label'].' is required.';continue;}
  if($v==='')continue;
  $format=pa_field_format_error($f,$v,!empty($p['test']));if($format)$errors[$f['key']]=$format;
  if($f['type']==='email'&&!is_email($v))$errors[$f['key']]='Enter a valid email address.';
  if($f['type']==='select'&&!in_array($v,$f['options'],true))$errors[$f['key']]='Choose an available option.';
  if($f['type']==='number'&&(!is_numeric($v)||!is_finite((float)$v)||(float)$v<0))$errors[$f['key']]='Enter a valid non-negative number.';
  if($f['type']==='date'){ $d=DateTime::createFromFormat('!Y-m-d',$v);if(!$d||$d->format('Y-m-d')!==$v||$v>gmdate('Y-m-d'))$errors[$f['key']]='Enter a valid date that is not in the future.'; }
 }
 if(in_array($p['kind'],['application','customer'],true)&&($data['entity']??'')==='Other'&&empty($data['entity_other']))$errors['entity_other']='Describe the business structure.';
 if($p['kind']==='application'){
  if(($data['request_credit']??'')==='Yes')foreach([1,2] as $i)if(empty($data['ref'.$i.'_contact']))$errors['ref'.$i.'_contact']='A reference contact is required for credit.';
  if(($data['terms_initials']??'')!==''&&!pa_initials_match($data['terms_initials'],$data['signer_name']??''))$errors['terms_initials']='Your initials must match the authorized signer (for example GR for Gabriel Reverón).';
 }elseif($p['kind']==='claim'){
  if(str_contains(strtolower($data['incident']??''),'loss')&&empty($data['lost_pieces']))$errors['lost_pieces']='Describe the lost pieces.';
  if(str_contains(strtolower($data['incident']??''),'damage')&&empty($data['damage']))$errors['damage']='Describe the extent of damage.';
  if(empty($p['files']['invoice']))$errors['invoice']='Attach the cost invoice supporting the claim value.';
  if((float)($data['claim_amount']??0)<=0)$errors['claim_amount']='Enter the claim amount.';
 }
 return $errors;
}
/** Initials that belong to a name: the first name's initial, then initials of the following names in order (GR or GMR for Gabriel Miguel Reverón; ML, MJL or MJLG for María José López Gómez). */
function pa_initials_match($initials,$name){
 $letters=strtoupper(preg_replace('/[^A-Za-z]/','',remove_accents((string)$initials)));
 $words=array_values(array_filter(array_map(fn($w)=>preg_replace('/[^A-Z]/','',$w),preg_split('/[\s-]+/',strtoupper(remove_accents((string)$name)),-1,PREG_SPLIT_NO_EMPTY))));
 if(!$words||$letters===''||strlen($letters)>6||mb_strlen((string)$initials)>12||$letters[0]!==$words[0][0])return false;
 if(count($words)>1&&strlen($letters)<2)return false;
 $next=1;for($k=1;$k<strlen($letters);$k++){while($next<count($words)&&$words[$next][0]!==$letters[$k])$next++;if($next>=count($words))return false;$next++;}
 return true;
}
function pa_image($data){
 if(!is_string($data)||strlen($data)>1500000||!preg_match('#^data:image/(png|jpeg|webp);base64,([A-Za-z0-9+/=]+)$#D',$data,$m))return false;
 $bytes=base64_decode($m[2],true);$info=$bytes?@getimagesizefromstring($bytes):false;
 if(!$info||!in_array($info['mime'],['image/jpeg','image/png'],true)||strlen($bytes)>1000000||$info[0]>4096||$info[1]>4096||$info[0]<10||$info[1]<5)return false;
 return ['base64'=>base64_encode($bytes),'mime'=>$info['mime'],'sha256'=>hash('sha256',$bytes)];
}
function pa_lock($id){$key='pa_lock_'.$id;if(add_option($key,time()+40,'','no'))return true;$until=(int)get_option($key);if($until<time()){delete_option($key);return add_option($key,time()+40,'','no');}return false;}
function pa_unlock($id){delete_option('pa_lock_'.$id);}
function pa_rate($bucket,$limit=8){$key='pa_rate_'.pa_secret_hash($bucket);if(!pa_lock($key))return false;try{$n=(int)get_transient($key);if($n>=$limit)return false;set_transient($key,$n+1,15*MINUTE_IN_SECONDS);return true;}finally{pa_unlock($key);}}
/** Internal mailbox that receives a copy of the signed documents as PDF attachments (empty = off). */
function pa_documents_email(){$o=get_option('pa_settings',[]);return sanitize_email($o['documents_email']??'');}
/** The signed documents of a submitted revision, plus the customer's attachments that passed the security scan. */
function pa_documents_attachments($id,$revision){
 $p=pa_get($id,'_pa_revision_'.$revision);if(!$p)return [];
 $names=['customer'=>'Customer application','credit'=>'Credit application','terms'=>'Transport terms','claim'=>'Freight claim'];$out=[];
 foreach(pa_document_keys($p) as $doc)$out[]=['name'=>pa_reference($id).' - '.($names[$doc]??ucfirst($doc)).'.pdf','bytes'=>pa_designed_pdf($id,$revision,$doc),'mime'=>'application/pdf'];
 foreach($p['files']??[] as $slot=>$file)if(function_exists('pa_attachment_clean')&&pa_attachment_clean($file))$out[]=['name'=>pa_reference($id).' - '.ucfirst($slot).' - '.sanitize_file_name($file['name']),'bytes'=>base64_decode($file['base64']),'mime'=>$file['mime']];
 return $out;
}
function pa_sales_email(){ $o=get_option('pa_settings',[]);$legacy=get_option('pelham_company',[]);return sanitize_email($o['sales_email']??($legacy['recipient']??get_option('admin_email'))); }
/** Branded email for an applicant, in the language of the request. */
function pa_mail_for($lang,$title,$intro,$rows=[],$button=null,$footnote='',$notice=''){
 $t=fn($text)=>pa_t_for($text,$lang);
 return ['lang'=>$lang,'eyebrow'=>'','title'=>$title,'intro'=>$intro,'notice'=>$notice,'sections'=>$rows?[['title'=>$t('Your request'),'rows'=>$rows]]:[],'button'=>$button,'footnote'=>$footnote];
}
function pa_job_option($id,$key){return 'pa_mail_'.(int)$id.'_'.sanitize_key($key);}
function pa_jobs($id){$out=[];foreach(get_post_meta($id,'_pa_job_keys',true)?:[] as $key){$value=get_option(pa_job_option($id,$key));if($value)$out[$key]=pa_decrypt($value);}return $out;}
/** Queue an email; $mail is the branded version (Pelham Content's pelham_mail), $body the plain-text fallback. */
function pa_queue($id,$key,$to,$subject,$body,$mail=null,$attach=null){
 if(get_post_meta($id,'_pa_test',true))return;
 $job=['to'=>$to,'subject'=>$subject,'body'=>$body,'mail'=>$mail,'attach'=>$attach,'attempts'=>0,'status'=>'pending','updated'=>gmdate('c')];
 if(!add_option(pa_job_option($id,$key),pa_encrypt($job),'','no'))return;
 $keys=get_post_meta($id,'_pa_job_keys',true)?:[];$keys[]=$key;update_post_meta($id,'_pa_job_keys',$keys);
 wp_schedule_single_event(time()+1,'pa_send_mail',[$id,$key]);
 // Send now, in this request, so the customer is not waiting for the next cron run (up to 5 minutes on the server).
 // The scheduled event stays as the retry: if this attempt fails, it runs again with backoff.
 do_action('pa_send_mail',$id,$key);
}
add_action('pa_send_mail',function($id,$key){
 if(!get_post($id)||!pa_lock('mail_'.$id.'_'.$key))return;
 try{$raw=get_option(pa_job_option($id,$key));$job=$raw?pa_decrypt($raw):null;if(!$job||$job['status']==='accepted')return;
  // Documents are generated when the email is sent, so the queue never stores the PDFs themselves.
  $files=[];$attach=null;
  try{if(!empty($job['attach']['revision']))$files=pa_documents_attachments($id,(int)$job['attach']['revision']);}catch(Throwable $e){$files=[];}
  if($files){$attach=function($phpmailer)use($files){foreach($files as $f)$phpmailer->addStringAttachment($f['bytes'],$f['name'],'base64',$f['mime']);};add_action('phpmailer_init',$attach,20);}
  try{$sent=!empty($job['mail'])&&function_exists('pelham_mail')?pelham_mail($job['to'],$job['subject'],$job['mail']):wp_mail($job['to'],$job['subject'],$job['body']);}catch(Throwable $e){$sent=false;}
  finally{if($attach)remove_action('phpmailer_init',$attach,20);}
  if(!empty($job['attach'])&&!$files)$sent=false;
  $job['attempts']++;$job['status']=$sent?'accepted':($job['attempts']>=5?'failed':'pending');$job['updated']=gmdate('c');update_option(pa_job_option($id,$key),pa_encrypt($job),false);
  if($sent)wp_clear_scheduled_hook('pa_send_mail',[$id,$key]);
  if(!$sent&&$job['attempts']<5)wp_schedule_single_event(time()+min(3600,60*(2**$job['attempts'])),'pa_send_mail',[$id,$key]);
 }finally{pa_unlock('mail_'.$id.'_'.$key);}
},10,2);
add_action('before_delete_post',function($id){if(get_post_type($id)!=='pelham_application')return;foreach(get_post_meta($id,'_pa_job_keys',true)?:[] as $key){delete_option(pa_job_option($id,$key));wp_clear_scheduled_hook('pa_send_mail',[$id,$key]);}});
add_action('pa_cleanup',function(){
 $days=max(7,min(365,(int)(get_option('pa_settings',[])['draft_days']??30)));
 $ids=get_posts(['post_type'=>'pelham_application','post_status'=>'private','fields'=>'ids','numberposts'=>100,'date_query'=>[['column'=>'post_modified_gmt','before'=>gmdate('Y-m-d H:i:s',time()-$days*DAY_IN_SECONDS)]],'meta_query'=>[['key'=>'_pa_status','value'=>'draft']]]);
 foreach($ids as $id)wp_delete_post($id,true);
});
function pa_audit($id,$event){$entries=get_post_meta($id,'_pa_audit',true)?:[];$entries[]=['at'=>gmdate('c'),'user'=>get_current_user_id(),'event'=>$event];update_post_meta($id,'_pa_audit',array_slice($entries,-200));}

function pa_fingerprint($payload){$files=[];foreach($payload['files']??[] as $slot=>$file)$files[$slot]=$file['sha256'];return pa_hash(['data'=>$payload['data'],'files'=>$files,'documents'=>$payload['documents']]);}
