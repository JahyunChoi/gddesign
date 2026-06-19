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
<root><node node_srl="107" parent_srl="0" menu_name_key='member' text="<?php if(true) { $_names = array('ko' => 'member', 'en' => 'member', 'ja' => 'member', 'zh-CN' => 'member', 'zh-TW' => 'member', 'de' => 'member', 'es' => 'member', 'fr' => 'member', 'mn' => 'member', 'ru' => 'member', 'tr' => 'member', 'vi' => 'member', 'id' => 'member', ); print $_names[$lang_type]; }?>" url="<?php print(true?'member':"")?>" href="<?php print(true?getSiteUrl('', '','mid','member'):"")?>" is_shortcut='N' icon='' class='' desc='' open_window='N' expand='N' normal_btn='' hover_btn='' active_btn='' link="<?php if(true) {?><?php print $_names[$lang_type]; ?><?php }?>" /></root>