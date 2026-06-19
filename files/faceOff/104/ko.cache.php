<?php return (object) array(
   'layout' => 'default',
   'type' => '',
   'path' => './layouts/default/',
   'title' => '기본 레이아웃',
   'description' => '사이트 기본 레이아웃.',
   'version' => '1.7',
   'date' => '20131127',
   'homepage' => '',
   'license' => '',
   'license_link' => '',
   'author' => 
  array (
    0 => 
    (object) array(
       'name' => 'NAVER',
       'email_address' => 'developer@xpressengine.com',
       'homepage' => 'http://xpressengine.com/',
    ),
  ),
   'extra_var_count' => 15,
   'extra_var' => 
  (object) array(
     'LOGO_IMG' => 
    (object) array(
       'group' => NULL,
       'name' => 'LOGO_IMG',
       'type' => 'image',
       'title' => '사이트 로고 이미지',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'LOGO_TEXT' => 
    (object) array(
       'group' => NULL,
       'name' => 'LOGO_TEXT',
       'type' => 'text',
       'title' => '사이트 로고 문자',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'WEB_FONT' => 
    (object) array(
       'group' => NULL,
       'name' => 'WEB_FONT',
       'type' => 'select',
       'title' => '웹 폰트',
       'description' => '',
       'default' => '',
       'value' => NULL,
       'options' => 
      array (
        'NO' => 
        (object) array(
           'val' => '\'나눔고딕\' 웹 폰트 사용 안함',
        ),
        'YES' => 
        (object) array(
           'val' => '\'나눔고딕\' 웹 폰트 사용',
        ),
      ),
    ),
     'LAYOUT_TYPE' => 
    (object) array(
       'group' => NULL,
       'name' => 'LAYOUT_TYPE',
       'type' => 'select',
       'title' => '레이아웃 유형',
       'description' => '',
       'default' => '',
       'value' => NULL,
       'options' => 
      array (
        'MAIN_PAGE' => 
        (object) array(
           'val' => 'Main Page(1Column=GNB+Content)',
        ),
        'SUB_PAGE' => 
        (object) array(
           'val' => 'Sub Page(2Column=GNB+LNB+Content)',
        ),
      ),
    ),
     'VISUAL_USE' => 
    (object) array(
       'group' => NULL,
       'name' => 'VISUAL_USE',
       'type' => 'select',
       'title' => '비주얼 이미지와 텍스트 사용',
       'description' => '',
       'default' => '',
       'value' => NULL,
       'options' => 
      array (
        'YES' => 
        (object) array(
           'val' => '비주얼 이미지와 텍스트를 사용',
        ),
        'NO' => 
        (object) array(
           'val' => '비주얼 이미지와 텍스트를 사용하지 않음',
        ),
      ),
    ),
     'VISUAL_IMAGE_1' => 
    (object) array(
       'group' => NULL,
       'name' => 'VISUAL_IMAGE_1',
       'type' => 'image',
       'title' => '비주얼 이미지 1',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'VISUAL_TEXT_1' => 
    (object) array(
       'group' => NULL,
       'name' => 'VISUAL_TEXT_1',
       'type' => 'text',
       'title' => '비주얼 텍스트 1',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'VISUAL_LINK_1' => 
    (object) array(
       'group' => NULL,
       'name' => 'VISUAL_LINK_1',
       'type' => 'text',
       'title' => '비주얼 링크 1',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'VISUAL_IMAGE_2' => 
    (object) array(
       'group' => NULL,
       'name' => 'VISUAL_IMAGE_2',
       'type' => 'image',
       'title' => '비주얼 이미지 2',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'VISUAL_TEXT_2' => 
    (object) array(
       'group' => NULL,
       'name' => 'VISUAL_TEXT_2',
       'type' => 'text',
       'title' => '비주얼 텍스트 2',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'VISUAL_LINK_2' => 
    (object) array(
       'group' => NULL,
       'name' => 'VISUAL_LINK_2',
       'type' => 'text',
       'title' => '비주얼 링크 2',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'VISUAL_IMAGE_3' => 
    (object) array(
       'group' => NULL,
       'name' => 'VISUAL_IMAGE_3',
       'type' => 'image',
       'title' => '비주얼 이미지 3',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'VISUAL_TEXT_3' => 
    (object) array(
       'group' => NULL,
       'name' => 'VISUAL_TEXT_3',
       'type' => 'text',
       'title' => '비주얼 텍스트 3',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'VISUAL_LINK_3' => 
    (object) array(
       'group' => NULL,
       'name' => 'VISUAL_LINK_3',
       'type' => 'text',
       'title' => '비주얼 링크 3',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'FOOTER' => 
    (object) array(
       'group' => NULL,
       'name' => 'FOOTER',
       'type' => 'textarea',
       'title' => '사이트 풋터 문자',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
  ),
   'menu_count' => 1,
   'menu' => 
  (object) array(
     'GNB' => 
    (object) array(
       'name' => 'GNB',
       'title' => '전역 네비게이션 바',
       'maxdepth' => 2,
       'menu_srl' => NULL,
       'xml_file' => '',
       'php_file' => '',
    ),
  ),
   'menu_name_list' => NULL,
   'site_srl' => 0,
   'layout_srl' => 104,
   'layout_title' => '기본 레이아웃',
   'header_script' => '',
);
