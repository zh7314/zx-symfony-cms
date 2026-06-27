<?php

namespace App\Service;

use App\Repository\AdminRepository;
use App\Service\CommonService;
use App\Util\GlobalCode;
use App\Util\RedisCode;
use App\Util\Url;
use Doctrine\ORM\EntityManagerInterface;
use Exception;

class LoginService
{
    public function __construct(
        protected AdminRepository        $adminRepo,
        protected EntityManagerInterface $em,
        private Url                      $url
    )
    {
    }

    //密码两次md5加密
    public function login(string $name = '', string $password = '', string $code = '', string $captchaKey = '')
    {
//        $request_ip = request()->ip() == '127.0.0.1' ? request()->header('x-real-ip', '127.0.0.1') : request()->ip();
//        $key = 'admin_login:' . sha1(request()->getHost() . '|' . $request_ip);
//        if (empty($code)) {
//            throw new Exception('验证码不能为空');
//        }
//        if (!captcha_api_check($code, $captchaKey)) {
//            throw new Exception('验证码错误');
//        }

        if (empty($name)) {
            throw new Exception('登录名不能为空');
        }
        if (empty($password)) {
            throw new Exception('密码不能为空');
        }

        $admin = $this->adminRepo->findOneBy(['name' => $name]);

        if (empty($admin)) {
            throw new Exception('登录名不存在');
        }
        if (md5(md5($password . $admin->salt)) !== (string)$admin->password) {
            throw new Exception('密码错误');
        }

        $token = getToken($admin->id);

        $admin->tokenTime = new \DateTime();
        $admin->token = $token;
        // 标记实体
        $this->em->persist($admin);
        // 执行SQL，但不会提交事务，由外层Controller统一控制
        $this->em->flush();

        $data = [];

        $data['token'] = $token;
        $data['userInfo']['dashboard'] = '';
        $data['userInfo']['role'][] = ["SA", "admin", "Auditor"];
        $data['userInfo']['userId'] = $admin->id;
//        $data['userInfo']['avatar'] = URL::to($admin->avatar);
//        $data['userInfo']['avatar'] = url_to($admin->avatar);
        $data['userInfo']['avatar'] = $this->url->asset($admin->avatar);
        $data['userInfo']['userName'] = $admin->realName;
        $data['tokenTime'] = GlobalCode::TOKEN_TIME;
        $data['tokenKey'] = GlobalCode::API_TOKEN;
//        throw new Exception('验证码错误');
        return $data;
    }

    public function logout(int $adminId = 0)
    {
        //清除token
//        $admin = Admin::where('id', $adminId)->first();

        $admin = $this->adminRepo->findOneBy(['id' => $adminId]);
        if ($admin == null) {
            return null;
        }
        $admin->token = '';
        $this->em->persist($admin);
        $this->em->flush();
//        $res = $admin->save();
//        if ($res == false) {
//            throw new Exception('退出失败，请联系管理员');
//        }
        return true;
    }

    public function getInfo(int $adminId = 0)
    {
        if (empty($adminId)) {
            throw new Exception('id参数缺失');
        }
        $admin = Admin::where('id', $adminId)->first();
        if ($admin == null) {
            throw new Exception('用户不存在');
        }

        $data = [];
        $data['name'] = $admin->real_name;
        $data['avatar'] = URL::to($admin->avatar);
        $data['introduction'] = 'admin';
        $data['roles'][] = 'admin';

        return $data;
    }

    public function getMenu(int $adminId = 0)
    {
        if (empty($adminId)) {
            throw new Exception('id参数缺失');
        }
        $admin = Admin::where('id', $adminId)->first();
        if ($admin == null) {
            throw new Exception('用户不存在');
        }

        $data = [];
        $data['dashboardGrid'] = ["welcome", "ver", "time", "progress", "echarts", "about"];
        $data['permissions'] = ["list.add", "list.edit", "list.delete", "user.add", "user.edit", "user.delete"];

        $data['menu'] = CommonService::getMenu($admin->id, $admin->is_admin);
        $data['menu'] = CommonService::orderedArray($data['menu']);

//        $t = [];
//        $t['0']['name'] = '首页';
//        $t['0']['path'] = '/home';
//        $t['0']['meta']['title'] = '首页';
//        $t['0']['meta']['icon'] = 'el-icon-eleme-filled';
//        $t['0']['meta']['type'] = 'menu';
//        $t['0']['children']['0']['name'] = '控制台';
//        $t['0']['children']['0']['path'] = '/home/index';
//        $t['0']['children']['0']['meta']['title'] = '控制台';
//        $t['0']['children']['0']['meta']['icon'] = 'el-icon-menu';
//        $t['0']['children']['0']['meta']['affix'] = 'true';
//        $t['0']['children']['0']['component'] = '/home/index';
//        $t['0']['children']['1']['name'] = '帐号信息';
//        $t['0']['children']['1']['path'] = '/usercenter/index';
//        $t['0']['children']['1']['meta']['title'] = '帐号信息';
//        $t['0']['children']['1']['meta']['icon'] = 'el-icon-user';
//        $t['0']['children']['1']['meta']['tag'] = 'bug';
//        $t['0']['children']['1']['meta']['fullpage'] = 'true';
//        $t['0']['children']['1']['meta']['hiddenBreadcrumb'] = 'true';
//        $t['0']['children']['1']['component'] = '/userCenter/index';
//        $data['menu'] = $t;

        return $data;
    }

    public function getVersion()
    {
        return '1.6.9';
    }

    public function changePwd(array $where = [])
    {
        if (empty($where['id'])) {
            throw new Exception('用户id不能为空');
        }
        if (empty($where['userPassword'])) {
            throw new Exception('用户密码不能为空');
        }
        if (empty($where['newPassword'])) {
            throw new Exception('用户新密码不能为空');
        }
        if (empty($where['confirmNewPassword'])) {
            throw new Exception('用户新确认密码不能为空');
        }
        $admin = Admin::where('id', $where['id'])->first();
        if ($admin == null) {
            throw new Exception('该用户不存在');
        }

        if (md5(md5($where['userPassword'] . $admin->salt)) !== (string)$admin->password) {
            throw new Exception('用户密码错误');
        }
        if ($where['newPassword'] != $where['confirmNewPassword']) {
            throw new Exception('新密码不一样');
        }
        $admin->password = md5(md5($where['userPassword'] . $admin->salt));
        $res = $admin->save();
        if ($res == false) {
            throw new Exception('修改密码失败');
        }
        return $res;
    }
}
