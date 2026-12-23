<?php
if (!defined('IN_OAOOA')) {//所有的php文件必须加上此句，防止被外部调用
    exit('Access Denied');
}
$navtitle=lang('my');
Hook::listen('check_login');

global $_G;
$uid = $_G['uid'];
require_once libfile('function/user', '', 'user');
$ismobile = helper_browser::ismobile();
$do=htmlspecialchars($_GET['do']);
if($do=='getNavigation'){
    $navlist=array();
    if (!$ismobile) {

        $navlist[]=array(
            'id'=>'home',
            'name'=>lang('my_account'),
            'url'=>'user.php?mod=my'
        );
    }
    if( defined('PICHOME_LIENCE')) {
        $navlist[] = ['id' => 'collection', 'name' => lang('my_collect'), 'url' => 'index.php?mod=collection&op=view', 'number' => $number];
    }
    if (defined('LICENSE_VERSION') && LICENSE_VERSION == 'Enterprise') {
        $number = DB::result_first("select count(clid) from %t where uid = %d and perm > %d",array('pichome_collectuser',$uid,0));
        if(!$ismobile) {
            $collectlis = Hook::listen('collectlist');
            if (isset($collectlis[0])) {
                if (isset($collectlis[0]['x']) && $collectlis[0]['x']) {
                    $navlist[] = ['id' => 'fileCollect1', 'name' => lang('my_archive'), 'url' => 'index.php?mod=fileCollect&type=1'];
                }
                if (isset($collectlis[0]['m']) && $collectlis[0]['m']) {
                    $navlist[] = ['id' => 'fileCollect2', 'name' => lang('my_audit'), 'url' => 'index.php?mod=fileCollect&type=2'];
                }
            }
            //我的收集
            if ($_G['adminid'] == 1 || C::t('pichome_vappmember')->checkuserperm_by_uid($_G['uid'])) {
                $navlist[] = array(
                    'id' => 'myCollect',
                    'name' => lang('my_collection'),
                    'url' => 'index.php?mod=fileCollect&op=setting'
                );
            }
        }

    }


    if(C::t('pichome_vappmember')->checkuserperm_by_uid($_G['uid'])){
        if($_G['adminid'] == 1){
            $number = DB::result_first("select count(DISTINCT appid) from %t  where  isdelete < %d",array('pichome_vapp',1));
        }else{
            $number = DB::result_first("select count(DISTINCT v.appid) from %t vm left join %t v on vm.appid = v.appid where vm.uid = %d and v.isdelete < %d",
                array('pichome_vappmember','pichome_vapp',$uid,1));
        }
        $navlist[] = ['id'=>'library','name'=>lang('my_libiary'),'url'=>'index.php?mod=pichome&op=view','number'=>$number];
    }
    $downloadnum =  DB::result_first("select count(id) from %t where  idtype = %d and uid = %d ",['stats_view',1,$uid]);
    $navlist[] = ['id'=>'downloads','name'=>lang('my_download'),'url'=>'index.php?mod=stats&op=downloads','number'=>$downloadnum];
    $viewsnum  = DB::result_first("select count(id) from %t where  idtype = %d and uid = %d ",['stats_view',0,$uid]);
    $navlist[] = ['id'=>'views','name'=>lang('view_record'),'url'=>'index.php?mod=stats&op=views','number'=>$viewsnum];
    $navlist[] = array('id'=>'finance-my','name'=>'我的报销','url'=>'index.php?mod=finance&scope=my');
    require_once DZZ_ROOT . 'dzz/finance/navigation.php';
    if (filepress_finance_staff($_G['uid'], (int) $_G['adminid'] === 1)) {
        $navlist[] = array('id'=>'finance','name'=>'财务管理','url'=>'index.php?mod=finance');
    }
    require_once DZZ_ROOT . 'dzz/crm/navigation.php';
    if (filepress_crm_staff($_G['uid'], (int) $_G['adminid'] === 1)) {
        $navlist[] = array('id'=>'crm','name'=>'销售 CRM','url'=>'index.php?mod=crm');
    }
    hook::listen('getMyNavigation',$navlist);
    $navlist = FilepressRoles::navigation($navlist);
    exit(json_encode($navlist));

}elseif ($do == 'uploadimg') {//上传用户头像
    exit(json_encode(profile_avatar_stage_upload($uid)));

}elseif (submitcheck('accountedit')) {
    $user = C::t('user')->fetch_by_uid($uid);
    if (!$uid) exit(json_encode(array('error' => true, 'msg' => lang('user_not_exist'))));

    //用户名验证
    $username = trim($_GET['username']);
    if (empty($username)) {
        exit(json_encode(array('error' => true, 'msg' => lang('name_will'))));
    }
    $nickname = trim($_GET['nickname']);

    $usernamelen = dstrlen($_GET['nickname']);
    if ($usernamelen < 3) {
        exit(json_encode(array('error' => true, 'msg' => lang('profile_nickname_tooshort'))));
    } elseif ($usernamelen > 30) {
        // showmessage('profile_nickname_toolong');
        exit(json_encode(array('error' => true, 'msg' => lang('profile_nickname_tooshort'))));
    } elseif (!check_username(addslashes(trim(stripslashes($nickname))))) {
        exit(json_encode(array('error' => true, 'msg' => lang('profile_username_illegal'))));
    }
    //如果输入用户名，检查用户名不能重复
    if (strtolower($nickname) != strtolower($user['nickname'])) {
        if (C::t('user')->fetch_by_nickname($nickname)) {
            exit(json_encode(array('error' => true, 'msg' => lang('user_registered_retry'))));
        }
    }

    //如果输入手机号码，检查手机号码不能重复
    $phone = trim($_GET['phone']);
    if ($phone) {
        if (!preg_match("/^\d+$/", $phone)) {
            exit(json_encode(array('error' => true, 'msg' => lang('user_phone_illegal'))));
        }
        if ($phone != $user['phone'] && C::t('user')->fetch_by_phone($phone)) {
            exit(json_encode(array('error' => true, 'msg' => lang('user_phone_registered'))));
        }
    }
    //如果输入微信号，检查微信号不能重复
    $weixinid = trim($_GET['weixinid']);
    if ($weixinid) {
        if (!preg_match("/^[a-zA-Z\d_]{5,}$/i", $weixinid)) {
            exit(json_encode(array('error' => true, 'msg' => lang('weixin_illegal'))));
        }
        if ($weixinid != $user['weixinid'] && C::t('user')->fetch_by_weixinid($weixinid)) {
            exit(json_encode(array('error' => true, 'msg' => lang('weixin_registered'))));

        }
    }
    //邮箱验证部分
    $email = strtolower(trim($_GET['email']));
    if (!isemail($email)) {
        exit(json_encode(array('error' => true, 'msg' => lang('profile_email_illegal'))));

    } elseif (!check_emailaccess($email)) {
        exit(json_encode(array('error' => true, 'msg' => lang('profile_email_domain_illegal'))));

    }
    if ($email != strtolower($user['email'])) {
        //邮箱不能重复
        if (C::t('user')->fetch_by_email($email)) {
            exit(json_encode(array('error' => true, 'msg' => lang('email_registered_retry'))));

        }
    }
    //密码验证部分
    if ($_GET['password']) {
        //验证原密码
        $password0=$_GET['password0'];
        if( md5(md5("").$user['salt'])!=$user['password']) {
            if(md5(md5($password0).$user['salt'])!=$user['password']){
                exit(json_encode(array('error' => true, 'msg' => lang('original_password_mistake'))));
            }
        }
        if ($_G['setting']['pwlength']) {
            if (strlen($_GET['password']) < $_G['setting']['pwlength']) {
                exit(json_encode(array('error' => true, 'msg' => lang('profile_password_tooshort'))));

            }
        }
        if ($_GET['password'] !== $_GET['password2']) {
            exit(json_encode(array('error' => true, 'msg' => lang('profile_passwd_notmatch'))));

        }
    }
    $password = $_GET['password'];
    if ($password) {
        $salt = substr(uniqid(rand()), -6);
        $setarr = array('salt' => $salt, 'password' => md5(md5($password) . $salt), 'nickname' => $nickname, 'username' => $username, 'phone' => $phone, 'weixinid' => $weixinid, 'secques' => '', 'email' => $email);

    } else {
        $setarr = array('nickname' => $nickname, 'username' => $username, 'email' => $email, 'phone' => $phone, 'weixinid' => $weixinid);
    }
    if ($_GET['timeoffset']) {
        $value=intval($_GET['timeoffset']);

        if ($value >= -12 && $value <= 12 || $value == 9999) {
           $setarr['timeoffset'] = intval($value);
        }
    }
   if ($_GET['lang']) {
       if($_GET['lang']=='auto'){
           $setarr['language'] = 'auto';
           dsetcookie('language', '');
       }else{
           $langList = $_G['language_list'];
           if (isset($langList[$_GET['lang']])) {
               $setarr['language'] = $_GET['lang'];
               dsetcookie('language', $_GET['lang'], 60 * 60 * 24 * 30);
           }
       }
   }

    $avatarError = profile_avatar_save($uid, $setarr);
    if ($avatarError !== '') {
        exit(json_encode(array('error' => true, 'msg' => $avatarError)));
    }
    C::t('user')->update($uid, $setarr);
    $themecolor = isset($_GET['themecolor']) ? trim($_GET['themecolor']) : '';
    C::t('user_setting')->update_by_skey('pichomeusertheme', $themecolor, $uid);
    exit(json_encode(array('success' => true)));


}else{
    $userdata = C::t('user')->fetch($uid);
    if (empty($userdata['avatarstatus']) && is_file(DZZ_ROOT . 'data/avatar/' . get_avatar($uid, 'middle'))) {
        C::t('user')->update($uid, array('avatarstatus' => 1));
        $userdata['avatarstatus'] = 1;
    }
    $theme = GetThemeColor();
    $langList = $_G['language_list'];

    if ($ismobile) {
        $collectlis = Hook::listen('collectlist');
        $collectlisarr = [];    
        $tabgroupdatas = [];
        $tabarr = [];
        Hook::listen('gettabgroupdata',$tabgroupdatas,'edits');

        if(count($tabgroupdatas)){
            foreach($tabgroupdatas as $value){
                $tabarr[] =['name'=>lang('creation').$value['name'],'value'=>$value['gid'],'type'=>'tab'];
            }

        }

        if(isset($collectlis[0])){
            if(isset($collectlis[0]['x']) && $collectlis[0]['x']){
                foreach($collectlis[0]['x'] as $value){
                    $collectlisarr[] =['name'=>$value['title'],'value'=>'index.php?mod=fileCollect&op=upload&cid='.$value['cid'],'type'=>'collect'];
                }
            }

        }
        if (FilepressRoles::current() !== 'admin') {
            $collectlisarr = array();
            $tabarr = array();
        }
        $collectlisarr = json_encode($collectlisarr);
        $tabarr = json_encode($tabarr);
        
        // $bannerdata = C::t('pichome_banner')->getbannerlist(0,1);
        // $bannerdata = json_encode($bannerdata);
        include template('mobile/page/index');
    } else {
        include template('pc/page/index');
    }
    exit();
}


function updatesetting($setting, $settingnew)
{
    $updatecache = false;
    $settings = array();
    foreach ($settingnew as $key => $val) {
        if ($setting[$key] != $val) {
            $updatecache = TRUE;
            if (in_array($key, array('timeoffset', 'regstatus', 'oltimespan', 'seccodestatus'))) {
                $val = (float)$val;
            }
            $settings[$key] = $val;
        }
    }
    if ($settings) {
        C::t('setting')->update_batch($settings);
    }
    if ($updatecache) {
        updatecache('setting');
    }
    return true;
}
