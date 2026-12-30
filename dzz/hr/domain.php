<?php
if (!defined('IN_OAOOA')) exit('Access Denied');
require_once dirname(__DIR__) . '/crm/domain.php';

final class HrRules
{
    public static function statuses() { return array('trial'=>'试用','active'=>'在职','leaving'=>'待离职','left'=>'离职'); }
    public static function defaults()
    {
        return array('types'=>array('全职','兼职','实习','劳务','外包','其他'), 'remind_days'=>30,
            'documents'=>array(
                array('name'=>'入职登记表','required_types'=>array('全职','兼职','实习','劳务')),
                array('name'=>'身份证明','required_types'=>array('全职','兼职','实习','劳务')),
                array('name'=>'合同或协议','required_types'=>array('全职','兼职','实习','劳务','外包')),
                array('name'=>'学历证明','required_types'=>array()),
                array('name'=>'保密协议','required_types'=>array()),
                array('name'=>'其他资料','required_types'=>array())));
    }
    public static function birthday($value)
    {
        if ($value === '') return '';
        if (!is_string($value) || !preg_match('/^(19[0-9]{2}|20[0-9]{2})-([0-9]{2})-([0-9]{2})$/D',$value,$m) ||
            !checkdate((int)$m[2],(int)$m[3],(int)$m[1]) || $value > date('Y-m-d')) throw new InvalidArgumentException('出生日期不正确');
        return $value;
    }
    public static function settings($input)
    {
        if (!is_array($input) || !isset($input['types'],$input['documents']) ||
            !is_array($input['types']) || !is_array($input['documents']) ||
            count($input['types']) < 1 || count($input['types']) > 30 || count($input['documents']) > 30) {
            throw new InvalidArgumentException('用工类型和资料类别配置不正确');
        }
        $types = array();
        foreach ($input['types'] as $type) $types[] = CrmRules::text($type,'用工类型',40,true);
        if (count(array_unique($types)) !== count($types)) throw new InvalidArgumentException('用工类型不能重复');
        $documents = array();
        foreach ($input['documents'] as $doc) {
            if (!is_array($doc) || !isset($doc['required_types']) || !is_array($doc['required_types'])) throw new InvalidArgumentException('必交资料配置不正确');
            $required = array();
            foreach ($doc['required_types'] as $type) $required[] = CrmRules::choice($type,$types,'必交用工类型');
            $documents[] = array('name'=>CrmRules::text($doc['name'] ?? '', '资料类别',80,true),'required_types'=>array_values(array_unique($required)));
        }
        if (count(array_unique(array_column($documents,'name'))) !== count($documents)) throw new InvalidArgumentException('资料类别不能重复');
        return array('types'=>$types,'documents'=>$documents,'remind_days'=>CrmRules::integer($input['remind_days'] ?? 30,'提醒天数',180,1));
    }
    public static function salary($row, $trial)
    {
        $total = (int)$row[$trial ? 'probation_cents' : 'base_cents'] + (int)$row['position_cents'] + (int)$row['allowance_cents'];
        if ($total > CrmRules::MAX_MONEY) throw new InvalidArgumentException('薪酬总额超限');
        return $total;
    }
}
