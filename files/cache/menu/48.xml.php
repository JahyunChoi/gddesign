<?php 
require_once('/pllppd890/www/common/autoload.php');
Context::init(); 
Context::setCacheControl(0); 
header("Content-Type: text/xml; charset=UTF-8");
$lang_type = Context::getLangType();
$is_logged = Context::get('is_logged');
$logged_info = Context::get('logged_info');
$site_srl = 0;
$site_admin = false;
if($site_srl) {
  $oModuleModel = getModel('module');
  $site_module_info = $oModuleModel->getSiteInfo($site_srl);
  if($site_module_info) Context::set('site_module_info',$site_module_info);
  else $site_module_info = Context::get('site_module_info');
  $grant = $oModuleModel->getGrant($site_module_info, $logged_info);
  if($grant->manager ==1) $site_admin = true;
}
if($is_logged) {
  if($logged_info->is_admin=="Y") $is_admin = true;
  else $is_admin = false;
  $group_srls = array_keys($logged_info->group_list);
} else {
  $is_admin = false;
  $group_srls = array();
}
Context::close(); ?>
<root><node node_srl="50" parent_srl="0" menu_name_key='Welcome' text="<?php if(true) { $_names = array('ko' => 'Welcome', 'en' => 'Welcome', 'ja' => 'Welcome', 'zh-CN' => 'Welcome', 'zh-TW' => 'Welcome', 'de' => 'Welcome', 'es' => 'Welcome', 'fr' => 'Welcome', 'mn' => 'Welcome', 'ru' => 'Welcome', 'tr' => 'Welcome', 'vi' => 'Welcome', 'id' => 'Welcome', ); print $_names[$lang_type]; }?>" url="<?php print(true?'index':"")?>" href="<?php print(true?getSiteUrl('', '','mid','index'):"")?>" is_shortcut='N' icon='' class='' desc='' open_window='N' expand='N' normal_btn='' hover_btn='' active_btn='' link="<?php if(true) {?><?php print $_names[$lang_type]; ?><?php }?>" /><node node_srl="52" parent_srl="0" menu_name_key='Free Board' text="<?php if(true) { $_names = array('ko' => 'Free Board', 'en' => 'Free Board', 'ja' => 'Free Board', 'zh-CN' => 'Free Board', 'zh-TW' => 'Free Board', 'de' => 'Free Board', 'es' => 'Free Board', 'fr' => 'Free Board', 'mn' => 'Free Board', 'ru' => 'Free Board', 'tr' => 'Free Board', 'vi' => 'Free Board', 'id' => 'Free Board', ); print $_names[$lang_type]; }?>" url="<?php print(true?'board':"")?>" href="<?php print(true?getSiteUrl('', '','mid','board'):"")?>" is_shortcut='N' icon='' class='' desc='' open_window='N' expand='N' normal_btn='' hover_btn='' active_btn='' link="<?php if(true) {?><?php print $_names[$lang_type]; ?><?php }?>" /><node node_srl="54" parent_srl="0" menu_name_key='Q&amp;amp;A' text="<?php if(true) { $_names = array('ko' => 'Q&amp;A', 'en' => 'Q&amp;A', 'ja' => 'Q&amp;A', 'zh-CN' => 'Q&amp;A', 'zh-TW' => 'Q&amp;A', 'de' => 'Q&amp;A', 'es' => 'Q&amp;A', 'fr' => 'Q&amp;A', 'mn' => 'Q&amp;A', 'ru' => 'Q&amp;A', 'tr' => 'Q&amp;A', 'vi' => 'Q&amp;A', 'id' => 'Q&amp;A', ); print $_names[$lang_type]; }?>" url="<?php print(true?'qna':"")?>" href="<?php print(true?getSiteUrl('', '','mid','qna'):"")?>" is_shortcut='N' icon='' class='' desc='' open_window='N' expand='N' normal_btn='' hover_btn='' active_btn='' link="<?php if(true) {?><?php print $_names[$lang_type]; ?><?php }?>" /><node node_srl="56" parent_srl="0" menu_name_key='Notice' text="<?php if(true) { $_names = array('ko' => 'Notice', 'en' => 'Notice', 'ja' => 'Notice', 'zh-CN' => 'Notice', 'zh-TW' => 'Notice', 'de' => 'Notice', 'es' => 'Notice', 'fr' => 'Notice', 'mn' => 'Notice', 'ru' => 'Notice', 'tr' => 'Notice', 'vi' => 'Notice', 'id' => 'Notice', ); print $_names[$lang_type]; }?>" url="<?php print(true?'notice':"")?>" href="<?php print(true?getSiteUrl('', '','mid','notice'):"")?>" is_shortcut='N' icon='' class='' desc='' open_window='N' expand='N' normal_btn='' hover_btn='' active_btn='' link="<?php if(true) {?><?php print $_names[$lang_type]; ?><?php }?>" /></root>