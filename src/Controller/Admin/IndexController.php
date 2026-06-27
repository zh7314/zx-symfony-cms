<?php

namespace App\Controller\Admin;

use App\Controller\BaseController;
use App\Repository\AdminRepository;
use App\Service\LoginService;
use App\Services\Admin\CommonService;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class IndexController extends BaseController
{
    public function __construct(
        protected EntityManagerInterface $em
    )
    {
    }

    /**
     * @throws Exception
     */

    public function login(Request $request, LoginService $loginService): Response
    {
        $conn = $this->em->getConnection();
        $conn->beginTransaction(); // 等价 DB::beginTransaction()

        try {

            $username = $this->input($request, 'username', '', 'string');
            $password = $this->input($request, 'password', '', 'string');

            $code = $this->input($request, 'code', '', 'string');
            $captchaKey = $this->input($request, 'captchaKey', '', 'string');

            $data = $loginService->login($username, $password, $code, $captchaKey);

            $conn->commit();
            return $this->success($data);
        } catch (Throwable $e) {
            $conn->rollBack();
            return $this->fail($e);
        }
    }

    public function logout(Request $request, LoginService $loginService)
    {
        try {

            $adminId = parameterCheck($request->attributes->get('admin_id'), 'int', '');

            return $this->success($adminId);

            $data = $loginService->logout($adminId);

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getInfo(Request $request)
    {
        try {

            $adminId = parameterCheck($request->admin_id, 'string', '');

            $data = LoginService::getInfo($adminId);

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getMenu(Request $request)
    {
        try {

            $adminId = parameterCheck($request->admin_id, 'string', '');

            $data = LoginService::getMenu($adminId);

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }


    public function uploadPic(Request $request)
    {
        $file = $request->file('file');

        try {
            if ($file == null) {
                throw new Exception('未找到上传文件');
            }
            $data = CommonService::uploadFile($file, ['jpg', 'jpeg', 'png', 'mbp', 'gif']);
            $data['src'] = URL::to($data['src']);

            return $this->success($data, '上传成功');
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function uploadFile(Request $request)
    {
        $file = $request->file('file');

        try {
            if ($file == null) {
                throw new Exception('未找到上传文件');
            }
            $data = CommonService::uploadFile($file, ['xls', 'xlsx', 'pdf', 'xls', 'xlsx', 'doc', 'docx', 'ppt', 'zip', 'pptx', 'mp4', 'flv'], 'file');
            $data['src'] = URL::to($data['src']);

            return $this->success($data, '上传成功');
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getVersion(Request $request)
    {
        try {

            $data = LoginService::getVersion();

//            return $this->grant(new Exception('sssss'));

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function changePwd(Request $request)
    {

        DB::beginTransaction();
        try {
            $where = [];
            $where['id'] = parameterCheck($request->input('admin_id'), 'int', 0);

            $where['userPassword'] = parameterCheck($request->input('userPassword'), 'string', '');
            $where['newPassword'] = parameterCheck($request->input('newPassword'), 'string', '');
            $where['confirmNewPassword'] = parameterCheck($request->input('confirmNewPassword'), 'string', '');

            $data = LoginService::changePwd($where);

            DB::commit();
            return $this->success($data);
        } catch (Throwable $e) {
            DB::rollBack();
            return $this->fail($e);
        }
    }

    public function getGroupTree(Request $request)
    {
        try {

            $data = CommonService::getGroupTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getMenuTree(Request $request)
    {
        try {

            $data = CommonService::getMenuTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getdownloadCateTree(Request $request)
    {
        try {

            $data = CommonService::getdownloadCateTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getNewsCateTree(Request $request)
    {
        try {

            $data = CommonService::getNewsCateTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getProductCateTree(Request $request)
    {
        try {

            $data = CommonService::getProductCateTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getVideoCateTree(Request $request)
    {
        try {

            $data = CommonService::getVideoCateTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getBannerCateTree(Request $request)
    {
        try {

            $data = CommonService::getBannerCateTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

}
