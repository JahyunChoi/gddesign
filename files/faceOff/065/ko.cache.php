<?php return (object) array(
   'layout' => 'xedition',
   'type' => '',
   'path' => './layouts/xedition/',
   'title' => 'XEDITION',
   'description' => 'XE 1.8 기본 테마',
   'version' => '1.9',
   'date' => '20150625',
   'homepage' => '',
   'license' => '',
   'license_link' => '',
   'author' => 
  array (
    0 => 
    (object) array(
       'name' => 'NAVER',
       'email_address' => 'developer@xpressengine.com',
       'homepage' => 'https://www.xpressengine.com/',
    ),
  ),
   'extra_var_count' => 31,
   'extra_var' => 
  (object) array(
     'use_demo' => 
    (object) array(
       'group' => '기본',
       'name' => 'use_demo',
       'type' => 'select',
       'title' => '메인 페이지 데모 사용',
       'description' => '',
       'default' => '',
       'value' => 'Y',
       'options' => 
      array (
        'Y' => 
        (object) array(
           'val' => '사용함',
        ),
        'N' => 
        (object) array(
           'val' => '사용 안 함',
        ),
      ),
    ),
     'use_ncenter_widget' => 
    (object) array(
       'group' => '기본',
       'name' => 'use_ncenter_widget',
       'type' => 'select',
       'title' => '알림센터 로그인 위젯 사용',
       'description' => '',
       'default' => '',
       'value' => 'Y',
       'options' => 
      array (
        'Y' => 
        (object) array(
           'val' => '사용함',
        ),
        'N' => 
        (object) array(
           'val' => '사용 안 함',
        ),
      ),
    ),
     'layout_type' => 
    (object) array(
       'group' => '기본',
       'name' => 'layout_type',
       'type' => 'select',
       'title' => '레이아웃 타입',
       'description' => '',
       'default' => 'auto',
       'value' => 'sub',
       'options' => 
      array (
        'auto' => 
        (object) array(
           'val' => '자동 적용',
        ),
        'main' => 
        (object) array(
           'val' => '메인형',
        ),
        'sub' => 
        (object) array(
           'val' => '서브형',
        ),
      ),
    ),
     'menu_type_main' => 
    (object) array(
       'group' => '기본',
       'name' => 'menu_type_main',
       'type' => 'select',
       'title' => '메인형 메뉴 타입',
       'description' => '',
       'default' => '',
       'value' => 'basic',
       'options' => 
      array (
        'basic' => 
        (object) array(
           'val' => '기본형 : FIXED+SHRINKING',
        ),
        'startup' => 
        (object) array(
           'val' => '투명형 : TRANSPARENT HEADER',
        ),
        'magazine' => 
        (object) array(
           'val' => '매거진형 : HEADER WITH BOTTOM MENU',
        ),
      ),
    ),
     'menu_type_sub' => 
    (object) array(
       'group' => '기본',
       'name' => 'menu_type_sub',
       'type' => 'select',
       'title' => '서브형 메뉴 타입',
       'description' => '',
       'default' => '',
       'value' => 'basic',
       'options' => 
      array (
        'basic' => 
        (object) array(
           'val' => '기본형 : SIMPLE-TEXT HEADER',
        ),
        'basic_regular' => 
        (object) array(
           'val' => '기본형 : REGULAR HEADER',
        ),
        'onepage_parallax' => 
        (object) array(
           'val' => '투명형 : REGULAR RARALLAX',
        ),
        'magazine_simple' => 
        (object) array(
           'val' => '매거진형 : SIMPLE-TEXT HEADER',
        ),
        'magazine_regular' => 
        (object) array(
           'val' => '매거진형 : REGULAR HEADER',
        ),
      ),
    ),
     'content_fixed_width' => 
    (object) array(
       'group' => '기본',
       'name' => 'content_fixed_width',
       'type' => 'select',
       'title' => '고정폭 사용',
       'description' => '',
       'default' => 'index',
       'value' => 'Y',
       'options' => 
      array (
        'index' => 
        (object) array(
           'val' => '시작 모듈만 전체 폭',
        ),
        'N' => 
        (object) array(
           'val' => '전체 폭',
        ),
        'Y' => 
        (object) array(
           'val' => '고정폭',
        ),
      ),
    ),
     'menu_fixed' => 
    (object) array(
       'group' => '기본',
       'name' => 'menu_fixed',
       'type' => 'select',
       'title' => '메뉴 고정',
       'description' => '매거진형 메뉴에는 적용되지 않습니다',
       'default' => '',
       'value' => 'Y',
       'options' => 
      array (
        'Y' => 
        (object) array(
           'val' => '상단에 고정',
        ),
        'N' => 
        (object) array(
           'val' => '고정 안 함',
        ),
      ),
    ),
     'sidebar_position' => 
    (object) array(
       'group' => '기본',
       'name' => 'sidebar_position',
       'type' => 'select',
       'title' => '사이드바 위치',
       'description' => '레이아웃 타입 서브형에서만 사용되는 옵션입니다.',
       'default' => '',
       'value' => 'right',
       'options' => 
      array (
        'right' => 
        (object) array(
           'val' => '오른쪽',
        ),
        'left' => 
        (object) array(
           'val' => '왼쪽',
        ),
        'none' => 
        (object) array(
           'val' => '풀 페이지',
        ),
      ),
    ),
     'enable_intergration_search' => 
    (object) array(
       'group' => '기본',
       'name' => 'enable_intergration_search',
       'type' => 'select',
       'title' => '통합 검색',
       'description' => '',
       'default' => '',
       'value' => 'Y',
       'options' => 
      array (
        'Y' => 
        (object) array(
           'val' => '사용',
        ),
        'N' => 
        (object) array(
           'val' => '사용 안 함',
        ),
      ),
    ),
     'logo_img' => 
    (object) array(
       'group' => '기본',
       'name' => 'logo_img',
       'type' => 'image',
       'title' => '기본형 로고 이미지',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'logo_img_transparent' => 
    (object) array(
       'group' => '기본',
       'name' => 'logo_img_transparent',
       'type' => 'image',
       'title' => '투명형 로고 이미지',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'logo_img_magazine' => 
    (object) array(
       'group' => '기본',
       'name' => 'logo_img_magazine',
       'type' => 'image',
       'title' => '매거진형 로고 이미지',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'logo_text' => 
    (object) array(
       'group' => '기본',
       'name' => 'logo_text',
       'type' => 'text',
       'title' => '사이트 로고 문자',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'logo_url' => 
    (object) array(
       'group' => '기본',
       'name' => 'logo_url',
       'type' => 'text',
       'title' => '사이트 로고 링크 주소',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'footer_logo_img' => 
    (object) array(
       'group' => '기본',
       'name' => 'footer_logo_img',
       'type' => 'image',
       'title' => '푸터 로고 이미지',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'footer_logo_text' => 
    (object) array(
       'group' => '기본',
       'name' => 'footer_logo_text',
       'type' => 'text',
       'title' => '푸터 로고 문자',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'footer_logo_url' => 
    (object) array(
       'group' => '기본',
       'name' => 'footer_logo_url',
       'type' => 'text',
       'title' => '푸터 로고 링크 주소',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'footer_text' => 
    (object) array(
       'group' => '기본',
       'name' => 'footer_text',
       'type' => 'textarea',
       'title' => '푸터 내용',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'footer_copyright' => 
    (object) array(
       'group' => '기본',
       'name' => 'footer_copyright',
       'type' => 'textarea',
       'title' => '카피라이트 내용',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'use_login_widget' => 
    (object) array(
       'group' => '기본',
       'name' => 'use_login_widget',
       'type' => 'select',
       'title' => '로그인 위젯 사용',
       'description' => '',
       'default' => '',
       'value' => 'Y',
       'options' => 
      array (
        'Y' => 
        (object) array(
           'val' => '사용함',
        ),
        'N' => 
        (object) array(
           'val' => '사용 안 함',
        ),
      ),
    ),
     'use_slide' => 
    (object) array(
       'group' => '슬라이드',
       'name' => 'use_slide',
       'type' => 'select',
       'title' => '슬라이드 사용',
       'description' => '',
       'default' => '',
       'value' => 'Y',
       'options' => 
      array (
        'Y' => 
        (object) array(
           'val' => '사용함',
        ),
        'N' => 
        (object) array(
           'val' => '사용 안 함',
        ),
      ),
    ),
     'slide_img1' => 
    (object) array(
       'group' => '슬라이드',
       'name' => 'slide_img1',
       'type' => 'image',
       'title' => '슬라이드 이미지 1',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'slide_text1' => 
    (object) array(
       'group' => '슬라이드',
       'name' => 'slide_text1',
       'type' => 'textarea',
       'title' => '슬라이드 설명 1',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'slide_img2' => 
    (object) array(
       'group' => '슬라이드',
       'name' => 'slide_img2',
       'type' => 'image',
       'title' => '슬라이드 이미지 2',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'slide_text2' => 
    (object) array(
       'group' => '슬라이드',
       'name' => 'slide_text2',
       'type' => 'textarea',
       'title' => '슬라이드 설명 2',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'slide_img3' => 
    (object) array(
       'group' => '슬라이드',
       'name' => 'slide_img3',
       'type' => 'image',
       'title' => '슬라이드 이미지 3',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'slide_text3' => 
    (object) array(
       'group' => '슬라이드',
       'name' => 'slide_text3',
       'type' => 'textarea',
       'title' => '슬라이드 설명 3',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'slide_img4' => 
    (object) array(
       'group' => '슬라이드',
       'name' => 'slide_img4',
       'type' => 'image',
       'title' => '슬라이드 이미지 4',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'slide_text4' => 
    (object) array(
       'group' => '슬라이드',
       'name' => 'slide_text4',
       'type' => 'textarea',
       'title' => '슬라이드 설명 4',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'slide_img5' => 
    (object) array(
       'group' => '슬라이드',
       'name' => 'slide_img5',
       'type' => 'image',
       'title' => '슬라이드 이미지 5',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
     'slide_text5' => 
    (object) array(
       'group' => '슬라이드',
       'name' => 'slide_text5',
       'type' => 'textarea',
       'title' => '슬라이드 설명 5',
       'description' => '',
       'default' => '',
       'value' => NULL,
    ),
  ),
   'menu_count' => 3,
   'menu' => 
  (object) array(
     'GNB' => 
    (object) array(
       'name' => 'GNB',
       'title' => '메인 메뉴',
       'maxdepth' => 3,
       'menu_srl' => '48',
       'xml_file' => './files/cache/menu/48.xml.php',
       'php_file' => './files/cache/menu/48.php',
    ),
     'UNB' => 
    (object) array(
       'name' => 'UNB',
       'title' => '매거진형 추가 메뉴',
       'maxdepth' => 1,
       'menu_srl' => '57',
       'xml_file' => './files/cache/menu/57.xml.php',
       'php_file' => './files/cache/menu/57.php',
    ),
     'FNB' => 
    (object) array(
       'name' => 'FNB',
       'title' => '푸터 메뉴',
       'maxdepth' => 2,
       'menu_srl' => '60',
       'xml_file' => './files/cache/menu/60.xml.php',
       'php_file' => './files/cache/menu/60.php',
    ),
  ),
   'menu_name_list' => NULL,
   'site_srl' => 0,
   'layout_srl' => 65,
   'layout_title' => 'XEDITION',
   'header_script' => '',
);
