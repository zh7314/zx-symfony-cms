<?php

namespace App\Service;

use App\Entity\Admin;
use App\Repository\AdminRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use App\Util\GlobalMsg;

class AdminService
{
    public function __construct(
        protected AdminRepository        $adminRepo,
        protected EntityManagerInterface $em
    )
    {
    }

    public function getList(array $where = [], int $page = 0, int $pageSize = 0): array
    {
        $qb = $this->adminRepo->createQueryBuilder('a');

        // 构建查询条件
        if (!empty($where['avatar'])) {
            $qb->andWhere('a.avatar = :avatar')->setParameter('avatar', $where['avatar']);
        }
        if (!empty($where['email'])) {
            $qb->andWhere('a.email = :email')->setParameter('email', $where['email']);
        }
        if (!empty($where['is_admin'])) {
            $qb->andWhere('a.isAdmin = :isAdmin')->setParameter('isAdmin', $where['is_admin']);
        }
        if (!empty($where['login_ip'])) {
            $qb->andWhere('a.loginIp = :loginIp')->setParameter('loginIp', $where['login_ip']);
        }
        if (!empty($where['mobile'])) {
            $qb->andWhere('a.mobile = :mobile')->setParameter('mobile', $where['mobile']);
        }
        if (!empty($where['name'])) {
            $qb->andWhere('a.name = :name')->setParameter('name', $where['name']);
        }
        if (!empty($where['real_name'])) {
            $qb->andWhere('a.realName = :realName')->setParameter('realName', $where['real_name']);
        }
        if (!empty($where['sex'])) {
            $qb->andWhere('a.sex = :sex')->setParameter('sex', $where['sex']);
        }
        if (!empty($where['sort'])) {
            $qb->andWhere('a.sort = :sort')->setParameter('sort', $where['sort']);
        }
        if (!empty($where['status'])) {
            $qb->andWhere('a.status = :status')->setParameter('status', $where['status']);
        }

        // 统计总数
        $countQb = clone $qb;
        $count = (int)$countQb->select('COUNT(a.id)')->getQuery()->getSingleScalarResult();

        // 分页
        if ($page > 0 && $pageSize > 0) {
            $qb->setFirstResult(($page - 1) * $pageSize)->setMaxResults($pageSize);
        }

        // 排序并获取结果
        $qb->orderBy('a.id', 'DESC');
        $result = $qb->getQuery()->getArrayResult();

        // 转换字段名为 snake_case
        $list = array_map(function ($row) {
            return [
                'id' => $row['id'],
                'name' => $row['name'],
                'password' => $row['password'],
                'salt' => $row['salt'],
                'sex' => $row['sex'],
                'email' => $row['email'],
                'mobile' => $row['mobile'],
                'login_ip' => $row['loginIp'],
                'status' => $row['status'],
                'avatar' => $row['avatar'],
                'real_name' => $row['realName'],
                'token_time' => $row['tokenTime']?->format('Y-m-d H:i:s'),
                'admin_group_ids' => $row['adminGroupIds'],
                'is_admin' => $row['isAdmin'],
                'sort' => $row['sort'],
                'create_at' => $row['createAt']?->format('Y-m-d H:i:s'),
                'update_at' => $row['updateAt']?->format('Y-m-d H:i:s'),
                'token' => $row['token'],
            ];
        }, $result);

        return ['count' => $count, 'list' => $list];
    }

    public function getAll(array $where = []): array
    {
        $qb = $this->adminRepo->createQueryBuilder('a');

        // 构建查询条件
        if (!empty($where['avatar'])) {
            $qb->andWhere('a.avatar = :avatar')->setParameter('avatar', $where['avatar']);
        }
        if (!empty($where['email'])) {
            $qb->andWhere('a.email = :email')->setParameter('email', $where['email']);
        }
        if (!empty($where['is_admin'])) {
            $qb->andWhere('a.isAdmin = :isAdmin')->setParameter('isAdmin', $where['is_admin']);
        }
        if (!empty($where['login_ip'])) {
            $qb->andWhere('a.loginIp = :loginIp')->setParameter('loginIp', $where['login_ip']);
        }
        if (!empty($where['mobile'])) {
            $qb->andWhere('a.mobile = :mobile')->setParameter('mobile', $where['mobile']);
        }
        if (!empty($where['name'])) {
            $qb->andWhere('a.name = :name')->setParameter('name', $where['name']);
        }
        if (!empty($where['real_name'])) {
            $qb->andWhere('a.realName = :realName')->setParameter('realName', $where['real_name']);
        }
        if (!empty($where['sex'])) {
            $qb->andWhere('a.sex = :sex')->setParameter('sex', $where['sex']);
        }
        if (!empty($where['sort'])) {
            $qb->andWhere('a.sort = :sort')->setParameter('sort', $where['sort']);
        }
        if (!empty($where['status'])) {
            $qb->andWhere('a.status = :status')->setParameter('status', $where['status']);
        }

        // 排序并获取结果
        $qb->orderBy('a.id', 'DESC');
        $result = $qb->getQuery()->getArrayResult();

        // 转换字段名为 snake_case
        return array_map(function ($row) {
            return [
                'id' => $row['id'],
                'name' => $row['name'],
                'password' => $row['password'],
                'salt' => $row['salt'],
                'sex' => $row['sex'],
                'email' => $row['email'],
                'mobile' => $row['mobile'],
                'login_ip' => $row['loginIp'],
                'status' => $row['status'],
                'avatar' => $row['avatar'],
                'real_name' => $row['realName'],
                'token_time' => $row['tokenTime']?->format('Y-m-d H:i:s'),
                'admin_group_ids' => $row['adminGroupIds'],
                'is_admin' => $row['isAdmin'],
                'sort' => $row['sort'],
                'create_at' => $row['createAt']?->format('Y-m-d H:i:s'),
                'update_at' => $row['updateAt']?->format('Y-m-d H:i:s'),
                'token' => $row['token'],
            ];
        }, $result);
    }

    public function getOne(int $id = 0): Admin
    {
        $admin = $this->adminRepo->find($id);
        if ($admin === null) {
            throw new Exception(GlobalMsg::GET_HAS_NO);
        }
        return $admin;
    }

    public function add(array $data = []): Admin
    {
        if (!empty($data['id'])) {
            throw new Exception(GlobalMsg::ADD_ID);
        }

        // 1. 创建实体
        $admin = new Admin();
            $data['name'] ?? $admin->setName($data['name']);
            $data['password'] ?? $admin->setPassword(md5(md5($data['password'])));
            $data['salt'] ?? $admin->setSalt($data['salt']);
            $data['sex'] ?? $admin->setSex($data['sex']);
            $data['email'] ?? $admin->setEmail($data['email']);
            $data['mobile'] ?? $admin->setMobile($data['mobile']);
            $data['login_ip'] ?? $admin->setLoginIp($data['login_ip']);
            $data['status'] ?? $admin->setStatus($data['status']);
            $data['avatar'] ?? $admin->setAvatar($data['avatar']);
            $data['real_name'] ?? $admin->setRealName($data['real_name']);
            $data['admin_group_ids'] ?? $admin->setAdminGroupIds($data['admin_group_ids']);
            $data['is_admin'] ?? $admin->setIsAdmin($data['is_admin']);
            $data['sort'] ?? $admin->setSort($data['sort']);
        // createAt 和 updateAt 由 Entity 的 #[ORM\PrePersist] 自动维护

        // 2. 交给EntityManager管理
        $this->em->persist($admin);

        // 3. 执行SQL写入数据库
        $this->em->flush();

        return $admin;
    }

    public function save(array $data = []): Admin
    {
        if (empty($data['id'])) {
            throw new Exception(GlobalMsg::SAVE_NO_ID);
        }

        $admin = $this->adminRepo->find($data['id']);
        if ($admin === null) {
            throw new Exception(GlobalMsg::SAVE_HAS_NO);
        }

        // 更新实体属性
            $data['name'] ?? $admin->setName($data['name']);
            $data['password'] ?? $admin->setPassword(md5(md5($data['password'])));
            $data['salt'] ?? $admin->setSalt($data['salt']);
            $data['sex'] ?? $admin->setSex($data['sex']);
            $data['email'] ?? $admin->setEmail($data['email']);
            $data['mobile'] ?? $admin->setMobile($data['mobile']);
            $data['login_ip'] ?? $admin->setLoginIp($data['login_ip']);
            $data['status'] ?? $admin->setStatus($data['status']);
            $data['avatar'] ?? $admin->setAvatar($data['avatar']);
            $data['real_name'] ?? $admin->setRealName($data['real_name']);
            $data['admin_group_ids'] ?? $admin->setAdminGroupIds($data['admin_group_ids']);
            $data['is_admin'] ?? $admin->setIsAdmin($data['is_admin']);
            $data['sort'] ?? $admin->setSort($data['sort']);
        // updateAt 由 Entity 的 #[ORM\PreUpdate] 自动维护

        $this->em->persist($admin);
        // 执行SQL写入数据库
        $this->em->flush();

        return $admin;
    }


    public function delete(int $id = 0): bool
    {
        $admin = $this->adminRepo->find($id);
        if ($admin === null) {
            throw new Exception(GlobalMsg::DEL_HAS_NO);
        }

        // 删除实体
        $this->em->remove($admin);
        $this->em->flush();

        return true;
    }
}
