<?php
namespace core\dzz;

use \core as C;
use \core\dzz\Hook as Hook;
use \DB as DB;
use \IO as IO;
class ucheck{
    public function run(&$data){
        $limitusernum = filepress_user_limit();
        $unum=DB::result_first("select count(*) from ".DB::table('user'));
        if($limitusernum > 0 && $unum >= $limitusernum){
            $data['error']=lang('license_user_exceed');
        }
    }
}
