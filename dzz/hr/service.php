<?php
if (!defined('IN_OAOOA')) exit('Access Denied');
require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/domain.php';
require_once __DIR__ . '/storage.php';
require_once dirname(__DIR__,2) . '/core/function/function_roles.php';

final class HrService
{
    private $uid;
    private $admin;
    public function __construct($uid, $admin)
    {
        if (!$uid || (!$admin && !in_array(FilepressRoles::role($uid),array('finance','administration'),true))) {
            throw new RuntimeException('当前角色无权访问人力资源',403);
        }
        $this->uid = (int)$uid;
        $this->admin = (bool)$admin;
    }
    public function permissions()
    {
        return array('admin'=>$this->admin,'finance'=>$this->admin || FilepressRoles::role($this->uid)==='finance');
    }
    private function transaction($callback)
    {
        DB::query('SET TRANSACTION ISOLATION LEVEL READ COMMITTED');
        DB::query('START TRANSACTION');
        try { $value = $callback(); DB::query('COMMIT'); return $value; }
        catch (Throwable $e) { DB::query('ROLLBACK'); throw $e; }
    }
    private function audit($id,$action,$before=array(),$after=array())
    {
        DB::insert('hr_audit',array('employee_id'=>$id,'action'=>$action,'actor_uid'=>$this->uid,
            'before_json'=>json_encode($before,JSON_UNESCAPED_UNICODE),'after_json'=>json_encode($after,JSON_UNESCAPED_UNICODE),'created_at'=>time()));
    }
    private function employee($id,$lock=false)
    {
        $id = CrmRules::integer($id,'员工编号',4294967295,1);
        $row = DB::fetch_first('SELECT * FROM %t WHERE id=%d' . ($lock ? ' FOR UPDATE' : ''),array('hr_employee',$id));
        if (!$row) throw new RuntimeException('员工档案不存在',404);
        return $row;
    }
    private function version($row,$input)
    {
        if ((int)($input['version'] ?? 0) !== (int)$row['version']) throw new RuntimeException('档案已被更新，请刷新后重试',409);
    }
    public function settings($input=null)
    {
        if ($input === null) {
            $raw = DB::result_first('SELECT value FROM %t WHERE name=%s',array('hr_meta','settings'));
            return $raw ? json_decode($raw,true) : HrRules::defaults();
        }
        $value = HrRules::settings($input);
        return $this->transaction(function () use ($value) {
            foreach (DB::fetch_all('SELECT DISTINCT employment_type FROM %t',array('hr_employee')) as $row) {
                if (!in_array($row['employment_type'],$value['types'],true)) throw new InvalidArgumentException('已有员工使用的用工类型不能移除');
            }
            $before = $this->settings();
            DB::insert('hr_meta',array('name'=>'settings','value'=>json_encode($value,JSON_UNESCAPED_UNICODE)),false,true);
            $this->audit(0,'settings',$before,$value);
            return $value;
        });
    }
    public function users($q)
    {
        $q = CrmRules::text($q,'搜索词',80);
        return DB::fetch_all('SELECT uid,username FROM %t WHERE username LIKE %s ORDER BY uid LIMIT 30',
            array('user','%' . addcslashes($q,'%_\\') . '%'));
    }
    private function where($filter)
    {
        $where = '1=1';
        foreach (array('status','employment_type','department','position') as $key) {
            if (!empty($filter[$key])) {
                $value = CrmRules::text($filter[$key],'筛选项',80);
                if ($key==='status') CrmRules::choice($value,array_keys(HrRules::statuses()),'员工状态');
                $where .= DB::format(' AND e.' . $key . '=%s',array($value));
            }
        }
        if (!empty($filter['q'])) {
            $q = '%' . addcslashes(CrmRules::text($filter['q'],'搜索词',80),'%_\\') . '%';
            $where .= DB::format(' AND (e.name LIKE %s OR e.employee_no LIKE %s OR e.phone LIKE %s)',array($q,$q,$q));
        }
        foreach (array('start'=>'>=','end'=>'<=') as $key=>$operator) {
            if (!empty($filter[$key])) $where .= DB::format(' AND e.hire_date' . $operator . '%s',array(CrmRules::date($filter[$key])));
        }
        if (!empty($filter['start']) && !empty($filter['end']) && $filter['start']>$filter['end']) throw new InvalidArgumentException('入职开始日期不能晚于结束日期');
        return $where;
    }
    public function listing($filter,$export=false)
    {
        $where = $this->where($filter);
        $total = (int)DB::result_first('SELECT COUNT(*) FROM %t e WHERE %i',array('hr_employee',$where));
        if ($export && $total>20000) throw new InvalidArgumentException('单次最多导出 20000 条');
        $page = CrmRules::integer($filter['page'] ?? 1,'页码',1000000,1);
        $rows = DB::fetch_all('SELECT e.*,u.username FROM %t e LEFT JOIN %t u ON u.uid=e.uid WHERE %i ORDER BY e.id DESC LIMIT ' .
            ($export ? '20000' : (($page-1)*30) . ',30'),array('hr_employee','user',$where));
        $settings = $this->settings();
        foreach ($rows as &$row) {
            unset($row['profile_json']);
            $row['missing_documents'] = $this->missingDocuments($row,$settings);
            $row['salary'] = self::salaryAt($row,date('Y-m-d'));
        }
        unset($row);
        if ($export) $this->audit(0,'export',array(),array('filter'=>$filter,'count'=>$total));
        return array('rows'=>$rows,'total'=>$total);
    }
    private function missingDocuments($employee,$settings)
    {
        $complete = array_column(DB::fetch_all("SELECT DISTINCT category FROM %t WHERE employee_id=%d AND is_deleted=0 AND review_status='complete'",
            array('hr_attachment',$employee['id'])),'category');
        $missing = array();
        foreach ($settings['documents'] as $doc) {
            if (in_array($employee['employment_type'],$doc['required_types'],true) && !in_array($doc['name'],$complete,true)) $missing[] = $doc['name'];
        }
        return $missing;
    }
    public static function salaryAt($employee,$date)
    {
        $row = DB::fetch_first('SELECT * FROM %t WHERE employee_id=%d AND effective_date<=%s ORDER BY effective_date DESC LIMIT 1',
            array('hr_salary',$employee['id'],$date));
        $employment = DB::fetch_first("SELECT * FROM %t WHERE employee_id=%d AND hire_date<=%s AND (leave_date='' OR leave_date>=%s) ORDER BY id DESC LIMIT 1",
            array('hr_employment',$employee['id'],$date,$date));
        $trial = $employment && ($employment['regular_date']==='' || $employment['regular_date']>$date);
        $base = $row && $employment ? HrRules::salary($row,$trial) : 0;
        return array('base'=>CrmRules::decimal($base),'base_cents'=>$base,'trial'=>(bool)$trial,
            'effective_date'=>$row ? $row['effective_date'] : '', 'standard'=>$row);
    }
    public function detail($id)
    {
        $row = $this->employee($id);
        $row['profile'] = json_decode($row['profile_json'],true);
        unset($row['profile_json']);
        $attachments = DB::fetch_all('SELECT id,category,filename,mime,size,review_status,note,upload_uid,created_at,is_deleted FROM %t WHERE employee_id=%d ORDER BY id DESC',array('hr_attachment',$id));
        $salaries = DB::fetch_all('SELECT s.*,u.username AS actor_name FROM %t s LEFT JOIN %t u ON u.uid=s.actor_uid WHERE s.employee_id=%d ORDER BY s.effective_date DESC',array('hr_salary','user',$id));
        foreach ($salaries as &$salary) foreach (array('base','probation','position','allowance') as $key) $salary[$key] = CrmRules::decimal($salary[$key . '_cents']);
        unset($salary);
        return array('employee'=>$row,'attachments'=>$attachments,'salaries'=>$salaries,'salary'=>self::salaryAt($row,date('Y-m-d')),
            'missing_documents'=>$this->missingDocuments($row,$this->settings()),
            'employments'=>DB::fetch_all('SELECT * FROM %t WHERE employee_id=%d ORDER BY id DESC',array('hr_employment',$id)),
            'logs'=>DB::fetch_all('SELECT a.*,u.username AS actor_name FROM %t a LEFT JOIN %t u ON u.uid=a.actor_uid WHERE a.employee_id=%d ORDER BY a.id DESC LIMIT 100',array('hr_audit','user',$id)),
            'username'=>$row['uid'] ? DB::result_first('SELECT username FROM %t WHERE uid=%d',array('user',$row['uid'])) : '');
    }
    public function save($input)
    {
        $id = CrmRules::integer($input['id'] ?? 0,'员工编号',4294967295);
        $data = array();
        foreach (array('employee_no'=>40,'name'=>80,'department'=>80,'position'=>80,'manager'=>80,'location'=>120,'phone'=>40,'contract_type'=>80) as $field=>$max) {
            $data[$field] = CrmRules::text($input[$field] ?? '',$field==='name' ? '姓名' : '档案字段',$max,in_array($field,array('name','employee_no'),true));
        }
        $data['employment_type'] = CrmRules::choice($input['employment_type'] ?? '',$this->settings()['types'],'用工类型');
        $data['uid'] = CrmRules::integer($input['uid'] ?? 0,'关联账号',4294967295) ?: null;
        foreach (array('contract_start','contract_end') as $field) $data[$field] = CrmRules::date($input[$field] ?? '',false);
        if ($data['contract_end']!=='' && ($data['contract_start']==='' || $data['contract_start']>$data['contract_end'])) throw new InvalidArgumentException('合同结束日期应不早于开始日期');
        $profile = isset($input['profile']) && is_string($input['profile']) ? json_decode($input['profile'],true) : ($input['profile'] ?? array());
        if (!is_array($profile)) throw new InvalidArgumentException('个人信息格式不正确');
        $clean = array();
        foreach (array('gender'=>20,'id_card'=>40,'address'=>250,'emergency_name'=>80,'emergency_phone'=>40,'bank_name'=>100,'bank_account'=>100,'note'=>2000,'avatar_id'=>20) as $key=>$max) {
            $clean[$key] = CrmRules::text($profile[$key] ?? '', '个人信息',$max);
        }
        $clean['birthday'] = HrRules::birthday($profile['birthday'] ?? '');
        $data['profile_json'] = json_encode($clean,JSON_UNESCAPED_UNICODE);
        return $this->transaction(function () use ($input,$id,$data) {
            $old = $id ? $this->employee($id,true) : array();
            if ($old) $this->version($old,$input);
            if ($data['uid'] && !DB::fetch_first('SELECT uid FROM %t WHERE uid=%d FOR UPDATE',array('user',$data['uid']))) throw new InvalidArgumentException('关联账号不存在');
            if (DB::result_first('SELECT id FROM %t WHERE employee_no=%s AND id<>%d',array('hr_employee',$data['employee_no'],$id))) throw new InvalidArgumentException('员工编号已存在');
            if ($data['uid'] && DB::result_first('SELECT id FROM %t WHERE uid=%d AND id<>%d',array('hr_employee',$data['uid'],$id))) throw new InvalidArgumentException('该账号已关联其他员工');
            if ($old && (int)$old['uid']!==(int)$data['uid'] &&
                DB::result_first('SELECT id FROM %t WHERE employee_id=%d LIMIT 1',array('crm_payroll',$id))) throw new InvalidArgumentException('已有工资记录的员工不可更换关联账号');
            $data['updated_at'] = time();
            if ($id) {
                $data['version'] = (int)$old['version']+1;
                $stored = $data;
                if (!$stored['uid']) unset($stored['uid']);
                DB::update('hr_employee',$stored,array('id'=>$id));
                if (!$data['uid']) DB::query('UPDATE %t SET uid=NULL WHERE id=%d',array('hr_employee',$id));
            } else {
                $data['status'] = CrmRules::choice($input['status'] ?? 'trial',array('trial','active'),'入职状态');
                $data['hire_date'] = CrmRules::date($input['hire_date'] ?? '');
                if ($data['hire_date']>date('Y-m-d')) throw new InvalidArgumentException('实际入职日期不能晚于今天');
                $data['probation_end'] = CrmRules::date($input['probation_end'] ?? '',false);
                if ($data['probation_end']!=='' && $data['probation_end']<$data['hire_date']) throw new InvalidArgumentException('试用结束日期不能早于入职日期');
                $data['regular_date'] = $data['status']==='active' ? $data['hire_date'] : '';
                $data['created_at'] = time();
                $stored = $data;
                if (!$stored['uid']) unset($stored['uid']);
                $id = (int)DB::insert('hr_employee',$stored,true);
                DB::insert('hr_employment',array('employee_id'=>$id,'hire_date'=>$data['hire_date'],'regular_date'=>$data['regular_date'],
                    'probation_end'=>$data['probation_end'],'created_at'=>time()));
                if ($data['uid']) {
                    $base = (int)DB::result_first('SELECT base_cents FROM %t WHERE owner_uid=%d',array('crm_salary',$data['uid']));
                    if ($base) DB::insert('hr_salary',array('employee_id'=>$id,'effective_date'=>$data['hire_date'],
                        'base_cents'=>$base,'probation_cents'=>$base,'position_cents'=>0,'allowance_cents'=>0,
                        'reason'=>'沿用账号原有底薪','actor_uid'=>$this->uid,'created_at'=>time()));
                }
            }
            // Attach existing account payrolls; their amounts and snapshots stay fixed.
            if ($data['uid']) DB::query("UPDATE %t SET employee_id=%d WHERE owner_uid=%d AND employee_id IS NULL",array('crm_payroll',$id,$data['uid']));
            $this->audit($id,$old ? 'update' : 'create',$old,$data);
            return $id;
        });
    }
    public function change($input)
    {
        return $this->transaction(function () use ($input) {
            $row = $this->employee($input['id'] ?? 0,true);
            $this->version($row,$input);
            $action = CrmRules::choice($input['operation'] ?? '',array('regularize','notice','cancel_notice','leave','rehire'),'人事变动');
            $date = CrmRules::date($input['date'] ?? date('Y-m-d'));
            $reason = CrmRules::text($input['reason'] ?? '','变动原因',1000,true);
            $update = array('updated_at'=>time(),'version'=>(int)$row['version']+1);
            $employment = DB::fetch_first('SELECT * FROM %t WHERE employee_id=%d ORDER BY id DESC LIMIT 1 FOR UPDATE',array('hr_employment',$row['id']));
            if ($date<$row['hire_date'] || ($action!=='notice' && $date>date('Y-m-d'))) throw new InvalidArgumentException('变动日期不在有效任职范围内');
            if ($action==='regularize') {
                if ($row['status']!=='trial') throw new InvalidArgumentException('仅试用员工可以办理转正');
                $update += array('status'=>'active','regular_date'=>$date);
                DB::update('hr_employment',array('regular_date'=>$date),array('id'=>$employment['id']));
            } elseif ($action==='notice') {
                if (!in_array($row['status'],array('trial','active'),true)) throw new InvalidArgumentException('当前状态不能登记待离职');
                $update += array('status'=>'leaving','planned_leave'=>$date);
            } elseif ($action==='cancel_notice') {
                if ($row['status']!=='leaving') throw new InvalidArgumentException('员工不在待离职状态');
                $update += array('status'=>$row['regular_date'] ? 'active' : 'trial','planned_leave'=>'');
            } elseif ($action==='leave') {
                if ($row['status']==='left') throw new InvalidArgumentException('员工已经离职');
                if ($row['regular_date'] && $date<$row['regular_date']) throw new InvalidArgumentException('离职日期不能早于转正日期');
                $update += array('status'=>'left','leave_date'=>$date,'planned_leave'=>'');
                DB::update('hr_employment',array('leave_date'=>$date),array('id'=>$employment['id']));
            } else {
                if ($row['status']!=='left' || $date<=$row['leave_date']) throw new InvalidArgumentException('再次入职日期应晚于上次离职日期');
                $probation = CrmRules::date($input['probation_end'] ?? '',false);
                if ($probation!=='' && $probation<$date) throw new InvalidArgumentException('试用结束日期不能早于再次入职日期');
                $update += array('status'=>'trial','hire_date'=>$date,'probation_end'=>$probation,'regular_date'=>'','leave_date'=>'','planned_leave'=>'');
                DB::insert('hr_employment',array('employee_id'=>$row['id'],'hire_date'=>$date,'probation_end'=>$probation,'created_at'=>time()));
            }
            $checklist = array();
            foreach (array('handover','assets_returned','salary_checked') as $key) $checklist[$key] = ($input[$key] ?? '')==='1';
            DB::update('hr_employee',$update,array('id'=>$row['id']));
            $this->audit($row['id'],$action,$row,$update+array('reason'=>$reason,'checklist'=>$checklist));
            return $row['id'];
        });
    }
    public function salary($input)
    {
        $values = array('effective_date'=>CrmRules::date($input['effective_date'] ?? ''),'reason'=>CrmRules::text($input['reason'] ?? '','调薪原因',500,true));
        foreach (array('base','probation','position','allowance') as $field) $values[$field . '_cents'] = CrmRules::money($input[$field] ?? '0');
        HrRules::salary($values,false); HrRules::salary($values,true);
        return $this->transaction(function () use ($input,$values) {
            $employee = $this->employee($input['employee_id'] ?? 0,true);
            $this->version($employee,$input);
            if ($values['effective_date']<$employee['hire_date']) throw new InvalidArgumentException('生效日期不能早于本次入职日期');
            $old = DB::fetch_first('SELECT * FROM %t WHERE employee_id=%d AND effective_date=%s',array('hr_salary',$employee['id'],$values['effective_date']));
            $data = $values+array('employee_id'=>$employee['id'],'actor_uid'=>$this->uid,'created_at'=>time());
            if ($old) DB::update('hr_salary',$data,array('id'=>$old['id']));
            else DB::insert('hr_salary',$data);
            DB::update('hr_employee',array('version'=>(int)$employee['version']+1,'updated_at'=>time()),array('id'=>$employee['id']));
            $this->audit($employee['id'],'salary',$old ?: array(),$data);
            return true;
        });
    }
    public function dashboard($month)
    {
        if (!is_string($month) || !preg_match('/^20[0-9]{2}-(0[1-9]|1[0-2])$/D',$month)) throw new InvalidArgumentException('统计月份不正确');
        $settings = $this->settings(); $today = date('Y-m-d'); $limit = date('Y-m-d',strtotime('+' . $settings['remind_days'] . ' days'));
        $counts = array('headcount'=>0,'trial'=>0,'active'=>0,'leaving'=>0,'left'=>0,'joined'=>0,'departed'=>0,'missing'=>0,'contracts'=>0);
        $types = array(); $departments = array(); $todos = array(); $fixed = 0;
        foreach (DB::fetch_all('SELECT * FROM %t ORDER BY id DESC',array('hr_employee')) as $employee) {
            $counts[$employee['status']]++;
            if ($employee['status']==='left') continue;
            $counts['headcount']++;
            $types[$employee['employment_type']] = ($types[$employee['employment_type']] ?? 0)+1;
            $department = $employee['department'] ?: '未分配';
            $departments[$department] = ($departments[$department] ?? 0)+1;
            $fixed += self::salaryAt($employee,$today)['base_cents'];
            $missing = $this->missingDocuments($employee,$settings);
            if ($missing) { $counts['missing']++; $todos[] = array('employee_id'=>$employee['id'],'name'=>$employee['name'],'type'=>'资料待补','date'=>'','content'=>implode('、',$missing)); }
            foreach (array('probation_end'=>'试用到期','contract_end'=>'合同到期','planned_leave'=>'离职交接') as $field=>$label) {
                if ($employee[$field]==='' || $employee[$field]>$limit || ($field==='probation_end' && $employee['regular_date']!=='')) continue;
                if ($field==='contract_end') $counts['contracts']++;
                $todos[] = array('employee_id'=>$employee['id'],'name'=>$employee['name'],'type'=>$label,'date'=>$employee[$field],'content'=>$employee[$field]<$today ? '已到期，请处理' : '即将到期');
            }
        }
        $counts['joined'] = (int)DB::result_first('SELECT COUNT(*) FROM %t WHERE hire_date LIKE %s',array('hr_employment',$month . '-%'));
        $counts['departed'] = (int)DB::result_first('SELECT COUNT(*) FROM %t WHERE leave_date LIKE %s',array('hr_employment',$month . '-%'));
        usort($todos,function($a,$b) { return strcmp($a['date'] ?: '9999',$b['date'] ?: '9999'); });
        return array('counts'=>$counts,'types'=>$types,'departments'=>$departments,'todos'=>$todos,'fixed_salary'=>CrmRules::decimal($fixed));
    }
    public function changes($filter)
    {
        $page = CrmRules::integer($filter['page'] ?? 1,'页码',1000000,1);
        $where = "a.action IN ('create','update','regularize','notice','cancel_notice','leave','rehire','salary')";
        if (!empty($filter['q'])) {
            $q = '%' . addcslashes(CrmRules::text($filter['q'],'搜索词',80),'%_\\') . '%';
            $where .= DB::format(' AND (e.name LIKE %s OR e.employee_no LIKE %s)',array($q,$q));
        }
        return array('total'=>(int)DB::result_first('SELECT COUNT(*) FROM %t a LEFT JOIN %t e ON e.id=a.employee_id WHERE %i',array('hr_audit','hr_employee',$where)),
            'rows'=>DB::fetch_all('SELECT a.*,e.name,e.employee_no,u.username AS actor_name FROM %t a LEFT JOIN %t e ON e.id=a.employee_id LEFT JOIN %t u ON u.uid=a.actor_uid WHERE %i ORDER BY a.id DESC LIMIT ' .
                (($page-1)*30) . ',30',array('hr_audit','hr_employee','user',$where)));
    }
    public function upload($input,$file)
    {
        $employee = $this->employee($input['employee_id'] ?? 0);
        $category = CrmRules::choice($input['category'] ?? '',array_column($this->settings()['documents'],'name'),'资料类别');
        if (!is_array($file) || !isset($file['error'],$file['tmp_name'],$file['name']) || $file['error']!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) throw new InvalidArgumentException('上传失败，请检查文件大小限制');
        $size = filesize($file['tmp_name']);
        if ($size<1 || $size>20*1024*1024) throw new InvalidArgumentException('附件应大于零且不超过 20MB');
        $name = CrmRules::text(basename(str_replace('\\','/',$file['name'])),'文件名',200,true);
        $allowed = array('jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp','pdf'=>'application/pdf');
        $ext = strtolower(pathinfo($name,PATHINFO_EXTENSION)); $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowed[$ext]) || $allowed[$ext]!==$mime) throw new InvalidArgumentException('支持内容匹配的 JPG、PNG、WebP、PDF');
        $token = bin2hex(random_bytes(24));
        $storageId = HrStorage::put($file['tmp_name'],$token);
        try {
            return $this->transaction(function () use ($employee,$category,$name,$mime,$size,$token,$storageId) {
                $this->employee($employee['id'],true);
                if ((int)DB::result_first('SELECT COUNT(*) FROM %t WHERE employee_id=%d AND is_deleted=0',array('hr_attachment',$employee['id']))>=100) throw new InvalidArgumentException('每位员工最多保存 100 个有效附件');
                $id = (int)DB::insert('hr_attachment',array('employee_id'=>$employee['id'],'category'=>$category,'filename'=>$name,'mime'=>$mime,
                    'size'=>$size,'token'=>$token,'storage_id'=>$storageId,'upload_uid'=>$this->uid,'created_at'=>time()),true);
                $this->audit($employee['id'],'upload',array(),array('attachment_id'=>$id,'filename'=>$name,'category'=>$category));
                return $id;
            });
        } catch (Throwable $e) {
            try { HrStorage::discard($storageId,$token); } catch (Throwable $ignored) { error_log('[FilePress HR] Unreferenced attachment cleanup failed'); }
            throw $e;
        }
    }
    public function attachment($id,$operation='download',$input=array())
    {
        return $this->transaction(function () use ($id,$operation,$input) {
            $file = DB::fetch_first('SELECT * FROM %t WHERE id=%d FOR UPDATE',array('hr_attachment',CrmRules::integer($id,'附件编号',4294967295,1)));
            if (!$file) throw new RuntimeException('附件不存在',404);
            $this->employee($file['employee_id']);
            if ($operation==='review') {
                if ($file['is_deleted']) throw new InvalidArgumentException('历史附件不可核对');
                $data = array('review_status'=>CrmRules::choice($input['review_status'] ?? '',array('pending','complete','supplement'),'资料状态'),
                    'note'=>CrmRules::text($input['note'] ?? '','资料备注',500));
                DB::update('hr_attachment',$data,array('id'=>$id));
                $this->audit($file['employee_id'],'review',array('attachment_id'=>$id,'review_status'=>$file['review_status'],'note'=>$file['note']),$data);
                return true;
            }
            if ($operation==='archive') {
                DB::update('hr_attachment',array('is_deleted'=>1),array('id'=>$id));
                $this->audit($file['employee_id'],'archive',array('attachment_id'=>$id),array());
                return true;
            }
            $result = HrStorage::read((int)$file['storage_id'],$file['token']);
            $this->audit($file['employee_id'],$operation,array(),array('attachment_id'=>$id));
            return $result+array('filename'=>$file['filename'],'mime'=>$file['mime']);
        });
    }
}
