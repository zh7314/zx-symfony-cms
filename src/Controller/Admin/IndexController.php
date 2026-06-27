<?php

namespace App\Controller\Admin;

use App\Controller\BaseController;
use App\Repository\AdminRepository;
use App\Service\LoginService;
use App\Service\CommonService;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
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

            $data = $loginService->logout($adminId);

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getInfo(Request $request, LoginService $loginService)
    {
        try {

            $adminId = parameterCheck($request->attributes->get('admin_id'), 'int', '');

            $data = $loginService->getInfo($adminId);

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getMenu(Request $request, LoginService $loginService)
    {
        try {

            $adminId = parameterCheck($request->attributes->get('admin_id'), 'int', '');

            $data = $loginService->getMenu($adminId);

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }


    public function uploadPic(Request $request, CommonService $commonService)
    {
        $file = $request->files->get('file');

        try {
            if ($file == null) {
                throw new Exception('未找到上传文件');
            }
            $data = $commonService->uploadFile($file, ['jpg', 'jpeg', 'png', 'mbp', 'gif']);
            $data['src'] = url_to($data['src']);

            return $this->success($data, '上传成功');
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function uploadFile(Request $request, CommonService $commonService)
    {
        $file = $request->files->get('file');

        try {
            if ($file == null) {
                throw new Exception('未找到上传文件');
            }
            $data = $commonService->uploadFile($file, ['xls', 'xlsx', 'pdf', 'xls', 'xlsx', 'doc', 'docx', 'ppt', 'zip', 'pptx', 'mp4', 'flv'], 'file');
            $data['src'] = url_to($data['src']);

            return $this->success($data, '上传成功');
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getVersion(Request $request, LoginService $loginService)
    {
        try {
            $data = $loginService->getVersion();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function changePwd(Request $request, LoginService $loginService)
    {

        $conn = $this->em->getConnection();
        $conn->beginTransaction(); // 等价 DB::beginTransaction()
        try {
            $where = [];
            $where['id'] = parameterCheck($request->attributes->get('admin_id'), 'int', '');

            $where['userPassword'] = $this->input($request, 'userPassword', '', 'string');
            $where['newPassword'] = $this->input($request, 'newPassword', '', 'string');
            $where['confirmNewPassword'] = $this->input($request, 'confirmNewPassword', '', 'string');

            $data = $loginService->changePwd($where);

            $conn->commit();
            return $this->success($data);
        } catch (Throwable $e) {
            $conn->rollBack();
            return $this->fail($e);
        }
    }

    public function getGroupTree(Request $request, CommonService $commonService)
    {
        try {

            $data = $commonService->getGroupTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getMenuTree(Request $request, CommonService $commonService)
    {
        try {

            $data = $commonService->getMenuTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getDownloadCateTree(Request $request, CommonService $commonService)
    {
        try {

            $data = $commonService->getDownloadCateTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getNewsCateTree(Request $request, CommonService $commonService)
    {
        try {

            $data = $commonService->getNewsCateTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getProductCateTree(Request $request, CommonService $commonService)
    {
        try {

            $data = $commonService->getProductCateTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getVideoCateTree(Request $request, CommonService $commonService)
    {
        try {

            $data = $commonService->getVideoCateTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getBannerCateTree(Request $request, CommonService $commonService)
    {
        try {

            $data = $commonService->getBannerCateTree();

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

}
