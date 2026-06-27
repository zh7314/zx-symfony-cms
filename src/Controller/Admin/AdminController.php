<?php

namespace App\Controller\Admin;

use App\Controller\BaseController;
use App\Service\AdminService;
use App\Service\CommonService;
use Exception;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class AdminController extends BaseController
{
    public function getList(Request $request, AdminService $adminService): Response
    {
        try {
            $where = [];
            $where['avatar'] = $this->input($request, 'avatar', '', 'string');
            $where['email'] = $this->input($request, 'email', '', 'string');
            $where['is_admin'] = $this->input($request, 'is_admin', 0, 'int');
            $where['login_ip'] = $this->input($request, 'login_ip', '', 'string');
            $where['mobile'] = $this->input($request, 'mobile', '', 'string');
            $where['name'] = $this->input($request, 'name', '', 'string');
            $where['real_name'] = $this->input($request, 'real_name', '', 'string');
            $where['salt'] = $this->input($request, 'salt', '', 'string');
            $where['sex'] = $this->input($request, 'sex', 0, 'int');
            $where['status'] = $this->input($request, 'status', 0, 'int');
            $where['sort'] = $this->input($request, 'sort', 0, 'int');

            $page = $this->input($request, 'page', 0, 'int');
            $pageSize = $this->input($request, 'pageSize', 0, 'int');

            $data = $adminService->getList($where, $page, $pageSize);

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getAll(Request $request, AdminService $adminService): Response
    {
        try {
            $where = [];
            $where['avatar'] = $this->input($request, 'avatar', '', 'string');
            $where['email'] = $this->input($request, 'email', '', 'string');
            $where['is_admin'] = $this->input($request, 'is_admin', 0, 'int');
            $where['login_ip'] = $this->input($request, 'login_ip', '', 'string');
            $where['mobile'] = $this->input($request, 'mobile', '', 'string');
            $where['name'] = $this->input($request, 'name', '', 'string');
            $where['real_name'] = $this->input($request, 'real_name', '', 'string');
            $where['salt'] = $this->input($request, 'salt', '', 'string');
            $where['sex'] = $this->input($request, 'sex', 0, 'int');
            $where['status'] = $this->input($request, 'status', 0, 'int');
            $where['sort'] = $this->input($request, 'sort', 0, 'int');

            $data = $adminService->getAll($where);

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function getOne(Request $request, AdminService $adminService): Response
    {
        try {
            $id = $this->input($request, 'id', 0, 'int');
            if ($id <= 0) {
                throw new Exception('ID不能为空');
            }

            $data = $adminService->getOne($id);

            return $this->success($data);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function add(Request $request, AdminService $adminService): Response
    {
        try {
            $data = [];
            $data['avatar'] = $this->input($request, 'avatar', '', 'string');
            $data['email'] = $this->input($request, 'email', '', 'string');
            $data['is_admin'] = $this->input($request, 'is_admin', 0, 'int');
            $data['login_ip'] = $this->input($request, 'login_ip', '', 'string');
            $data['mobile'] = $this->input($request, 'mobile', '', 'string');
            $data['name'] = $this->input($request, 'name', '', 'string');
            $data['password'] = $this->input($request, 'password', '', 'string');
            $data['real_name'] = $this->input($request, 'real_name', '', 'string');
            $data['salt'] = $this->input($request, 'salt', '', 'string');
            $data['sex'] = $this->input($request, 'sex', 0, 'int');
            $data['status'] = $this->input($request, 'status', 0, 'int');
            $data['sort'] = $this->input($request, 'sort', 0, 'int');
            $data['admin_group_ids'] = $this->input($request, 'admin_group_ids', '', 'string');

            $result = $adminService->add($data);

            return $this->success($result);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function save(Request $request, AdminService $adminService): Response
    {
        try {
            $data = [];
            $data['id'] = $this->input($request, 'id', 0, 'int');
            $data['avatar'] = $this->input($request, 'avatar', '', 'string');
            $data['email'] = $this->input($request, 'email', '', 'string');
            $data['is_admin'] = $this->input($request, 'is_admin', 0, 'int');
            $data['login_ip'] = $this->input($request, 'login_ip', '', 'string');
            $data['mobile'] = $this->input($request, 'mobile', '', 'string');
            $data['name'] = $this->input($request, 'name', '', 'string');
            $data['password'] = $this->input($request, 'password', '', 'string');
            $data['real_name'] = $this->input($request, 'real_name', '', 'string');
            $data['salt'] = $this->input($request, 'salt', '', 'string');
            $data['sex'] = $this->input($request, 'sex', 0, 'int');
            $data['status'] = $this->input($request, 'status', 0, 'int');
            $data['sort'] = $this->input($request, 'sort', 0, 'int');
            $data['admin_group_ids'] = $this->input($request, 'admin_group_ids', '', 'string');

            $result = $adminService->save($data);

            return $this->success($result);
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }

    public function delete(Request $request, AdminService $adminService): Response
    {
        try {
            $id = $this->input($request, 'id', 0, 'int');
            if ($id <= 0) {
                throw new Exception('ID不能为空');
            }

            $adminService->delete($id);

            return $this->success(null, '删除成功');
        } catch (Throwable $e) {
            return $this->fail($e);
        }
    }
}
