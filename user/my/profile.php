<?php
    if (!defined('IN_OAOOA')) {//所有的php文件必须加上此句，防止被外部调用
        exit('Access Denied');
    }
    $navtitle="资料修改";
    Hook::listen('check_login');
    global $_G;
    $uid = $_G['uid'];
    $do = isset($_GET['do']) ? trim($_GET['do']) : 'personal';
    require_once libfile('function/user', '', 'user');
	$ismobile = helper_browser::ismobile();

    if ($do == 'personal') {
        if (submitcheck('accountedit')) {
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
            $avatarError = profile_avatar_save($uid, $setarr);
            if ($avatarError !== '') {
                exit(json_encode(array('error' => true, 'msg' => $avatarError)));
            }
            C::t('user')->update($uid, $setarr);
            $themecolor = isset($_GET['themecolor']) ? trim($_GET['themecolor']) : '';
            C::t('user_setting')->update_by_skey('pichomeusertheme', $themecolor, $uid);
            exit(json_encode(array('success' => true)));
        } else {
            $uid = getglobal('uid');
            $userdata = C::t('user')->fetch($uid);
            if (empty($userdata['avatarstatus']) && is_file(DZZ_ROOT . 'data/avatar/' . get_avatar($uid, 'middle'))) {
                C::t('user')->update($uid, array('avatarstatus' => 1));
                $userdata['avatarstatus'] = 1;
            }
            $theme = GetThemeColor();
		
            
            if ($ismobile) {
                include template('mobile/page/profile');
            } else {
                include template('pc/page/profile');
                
            }
            
        }
    }
    elseif ($do == 'uploadimg') {//上传用户头像
        exit(json_encode(profile_avatar_stage_upload($uid)));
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
