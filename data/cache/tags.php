<?php 	
 return array (
  'config_read' => 
  array (
    0 => 'core\\dzz\\config',
  ),
  'pichomedatadeleteafter' => 
  array (
    0 => 'dzz\\aliBaiLian\\classes\\pichomedatadeleteafter',
    1 => 'dzz\\eagle\\classes\\deleteafter',
    2 => 'dzz\\local\\classes\\deleteafter',
    3 => 'dzz\\billfish\\classes\\deleteafter',
    4 => 'dzz\\collection\\classes\\deleteafter',
    5 => 'dzz\\aiXhimage\\classes\\pichomedatadeleteafter',
    6 => 'dzz\\ollama\\classes\\pichomedatadeleteafter',
    7 => 'dzz\\publish\\classes\\deleteafter',
    8 => 'dzz\\imageSearchAli\\classes\\imageSearchdel',
  ),
  'finalydelete' => 
  array (
    0 => 'dzz\\aliBaiLian\\classes\\attachmentDelAfter',
    1 => 'dzz\\aiXhimage\\classes\\attachmentDelAfter',
    2 => 'dzz\\ollama\\classes\\attachmentDelAfter',
  ),
  'imageAiData' => 
  array (
    0 => 'dzz\\aliBaiLian\\classes\\ImagetagAnddesc',
    1 => 'dzz\\aiXhimage\\classes\\ImagetagAnddesc',
    2 => 'dzz\\ollama\\classes\\ImagetagAnddesc',
  ),
  'editfilefilter' => 
  array (
    0 => 'dzz\\aliBaiLian\\classes\\ImageAIkey',
    1 => 'dzz\\aiXhimage\\classes\\ImageAIkey',
    2 => 'dzz\\ollama\\classes\\ImageAIkey',
  ),
  'mdtohtml' => 
  array (
    0 => 'dzz\\markdown\\classes\\mdtohtml',
  ),
  'check_login' => 
  array (
    0 => 'user\\classes\\checklogin',
  ),
  'safe_chk' => 
  array (
    0 => 'user\\classes\\safechk',
  ),
  'dzz_route' => 
  array (
    0 => 'core\\dzz\\route',
  ),
  'dzz_initbefore' => 
  array (
    0 => 'user\\classes\\init|user',
    1 => 'misc\\classes\\init|misc',
  ),
  'dzz_initafter' => 
  array (
    0 => 'user\\classes\\route|user',
    1 => 'core\\dzz\\ulimit',
  ),
  'app_run' => 
  array (
    0 => 'core\\dzz\\apprun',
  ),
  'mod_run' => 
  array (
    0 => 'core\\dzz\\modrun',
  ),
  'adminlogin' => 
  array (
    0 => 'admin\\login\\classes\\adminlogin',
  ),
  'mod_start' => 
  array (
    0 => 'core\\dzz\\modroute',
  ),
  'login_check' => 
  array (
    0 => 'user\\login\\classes\\logincheck|user',
  ),
  'login_valchk' => 
  array (
    0 => 'user\\login\\classes\\loginvalchk|user/login',
  ),
  'email_chk' => 
  array (
    0 => 'user\\profile\\classes\\emailchk|user',
  ),
  'register_before' => 
  array (
    0 => 'user\\register\\classes\\register|user',
  ),
  'check_val' => 
  array (
    0 => 'user\\register\\classes\\checkvalue|user',
  ),
  'register_common' => 
  array (
    0 => 'user\\register\\classes\\regcommon',
  ),
  'systemlog' => 
  array (
    0 => 'admin\\systemlog\\classes\\systemlog',
  ),
  'pichomegetinfo' => 
  array (
    0 => 'dzz\\imageColor\\classes\\getcolor',
    1 => 'dzz\\ffmpeg\\classes\\info',
  ),
  'getpichomethumb' => 
  array (
    0 => 'dzz\\billfish\\classes\\getpichomethumb',
  ),
  'pichomevappdelete' => 
  array (
    0 => 'dzz\\billfish\\classes\\pichomevappdelete',
    1 => 'dzz\\eagle\\classes\\pichomevappdelete',
    2 => 'dzz\\local\\classes\\pichomevappdelete',
    3 => 'dzz\\pichome\\classes\\pichomevappdelete',
    4 => 'dzz\\publish\\classes\\vappdeleteafter',
  ),
  'delpichomefolderafter' => 
  array (
    0 => 'dzz\\billfish\\classes\\delpichomefolderafter',
    1 => 'dzz\\eagle\\classes\\delpichomefolderafter',
  ),
  'sysreg' => 
  array (
    0 => 'core\\dzz\\sysreg',
  ),
  'pichomegetfileinfo' => 
  array (
    0 => 'dzz\\ffmpeg\\classes\\info',
    1 => 'dzz\\imageColor\\classes\\imageColor',
    2 => 'dzz\\qcos\\classes\\info',
  ),
  'pichomethumb' => 
  array (
    0 => 'dzz\\ffmpeg\\classes\\thumb',
    1 => 'dzz\\imageColor\\classes\\getthumb',
    2 => 'dzz\\onlyoffice_view\\classes\\thumb',
    3 => 'dzz\\qcos\\classes\\thumb',
  ),
  'addvappafter' => 
  array (
    0 => 'dzz\\pichome\\classes\\addvappafter',
  ),
  'addfileafter' => 
  array (
    0 => 'dzz\\pichome\\classes\\addfileafter',
    1 => 'dzz\\imageSearchAli\\classes\\imageSearchadd',
  ),
  'addstatsdata' => 
  array (
    0 => 'dzz\\stats\\classes\\addstatsdata',
  ),
  'statsviewaddafter' => 
  array (
    0 => 'dzz\\banner\\classes\\statsviewaddafter',
  ),
  'statskeywordaddafter' => 
  array (
    0 => 'dzz\\banner\\classes\\statskeywordaddafter',
  ),
  'statsTokenuse' => 
  array (
    0 => 'dzz\\stats\\classes\\addTokenuse',
  ),
  'getMyNavigation' => 
  array (
    0 => 'dzz\\shares\\classes\\mynavigation',
  ),
  'intelligentdeleteafter' => 
  array (
    0 => 'dzz\\publish\\classes\\intelligentdeleteafter',
  ),
  'alonepagedeleteafter' => 
  array (
    0 => 'dzz\\publish\\classes\\alonepagedeleteafter',
  ),
  'search_condition_filter' => 
  array (
    0 => 'dzz\\imageSearchAli\\classes\\imageSearch',
  ),
  'updatedataafter' => 
  array (
    0 => 'dzz\\imageSearchAli\\classes\\imageSearchupdate',
  ),
  'ResourceDataFilter' => 
  array (
    0 => 'dzz\\imageSearchAli\\classes\\allowSearch',
  ),
  'imageSearchTask' => 
  array (
    0 => 'dzz\\imageSearchAli\\classes\\imageSearchTask',
  ),
  'uc_add_user' => 
  array (
    0 => 'core\\dzz\\ucheck',
  ),
);