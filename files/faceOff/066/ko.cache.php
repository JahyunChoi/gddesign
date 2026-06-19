<?php return (object) array(
   'layout' => 'default',
   'type' => '',
   'path' => './m.layouts/default/',
   'title' => 'XE 공식 사이트 모바일 레이아웃',
   'description' => 'XE 공식 모바일 레이아웃입니다.
        NAVER (developers@xpressengine.com)',
   'version' => '1.7',
   'date' => '20131127',
   'homepage' => 'http://xpressengine.com/',
   'license' => '',
   'license_link' => '',
   'author' => 
  array (
    0 => 
    (object) array(
       'name' => 'NAVER',
       'email_address' => 'developers@xpressengine.com',
       'homepage' => 'http://xpressengine.com/',
    ),
  ),
   'extra_var_count' => 3,
   'extra_var' => 
  (object) array(
     'index_title' => 
    (object) array(
       'group' => NULL,
       'name' => 'index_title',
       'type' => 'text',
       'title' => '홈페이지 Title',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'logo_image' => 
    (object) array(
       'group' => NULL,
       'name' => 'logo_image',
       'type' => 'image',
       'title' => '로고이미지',
       'description' => '레이아웃의 상단에 표시될 로고이미지를 입력하세요. (세로길이가 28px인 투명 이미지가 가장 어울립니다)',
       'default' => '',
       'value' => NULL,
    ),
     'index_url' => 
    (object) array(
       'group' => NULL,
       'name' => 'index_url',
       'type' => 'text',
       'title' => '홈 페이지 URL',
       'description' => '로고를 클릭시에 이동할 홈 페이지 URL을 입력해 주세요.',
       'default' => '',
       'value' => NULL,
    ),
  ),
   'menu_count' => 1,
   'menu' => 
  (object) array(
     'main_menu' => 
    (object) array(
       'name' => 'main_menu',
       'title' => '상단 메뉴',
       'maxdepth' => 3,
       'menu_srl' => 48,
       'xml_file' => './files/cache/menu/48.xml.php',
       'php_file' => './files/cache/menu/48.php',
    ),
  ),
   'menu_name_list' => NULL,
   'site_srl' => 0,
   'layout_srl' => 66,
   'layout_title' => 'welcome_mobile_layout',
   'header_script' => '',
);
