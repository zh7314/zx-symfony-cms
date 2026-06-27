<?php

namespace App\Service;

use App\Repository\AdminPermissionRepository;
use App\Repository\AdminRepository;
use App\Repository\AdminGroupRepository;
use App\Repository\DownloadCateRepository;
use App\Repository\NewsCateRepository;
use App\Repository\ProductCateRepository;
use App\Repository\VideoCateRepository;
use App\Repository\BannerCateRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use App\Util\GlobalCode;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use ZX\Tools\File\MimeTypes;

class CommonService
{
    public function __construct(
        protected AdminPermissionRepository $adminPermissioRepo,
        protected AdminRepository $adminRepo,
        protected AdminGroupRepository $adminGroupRepo,
        protected DownloadCateRepository $downloadCateRepo,
        protected NewsCateRepository $newsCateRepo,
        protected ProductCateRepository $productCateRepo,
        protected VideoCateRepository $videoCateRepo,
        protected BannerCateRepository $bannerCateRepo,
        #[Autowire('%kernel.project_dir%')]
        protected string $projectDir,
    ) {
    }

    //公共url
    protected static $allowUrl = ['/api/admin/main', '/api/admin/login', '/api/admin/main', '/api/admin/logout', '/api/admin/upload', '/api/admin/adminPermission/getMenu', '/api/admin/adminPermission/getPermissionTree', '/api/admin/getInfo'];

    //获取菜单数据
    public function getMenu(int $adminId = 0, int $isAdmin = 10): array
    {
        if (empty($adminId)) {
            throw new Exception('管理员ID为空');
        }

        // 使用 Doctrine QueryBuilder 查询
        $qb = $this->adminPermissioRepo->createQueryBuilder('p')
            ->select('p.id', 'p.parentId', 'p.name', 'p.path', 'p.icon', 'p.isMenu', 'p.component', 'p.hidden')
            ->where('p.isMenu = :isMenu')
            ->setParameter('isMenu', 10)
            ->orderBy('p.sort', 'ASC')
            ->addOrderBy('p.id', 'ASC');

        $result = $qb->getQuery()->getArrayResult();

        // 将字段名转换为 snake_case（兼容原有逻辑）
        $permission = [];
        foreach ($result as $row) {
            $permission[] = [
                'id' => $row['id'],
                'parent_id' => $row['parentId'],
                'name' => $row['name'],
                'path' => $row['path'],
                'icon' => $row['icon'],
                'is_menu' => $row['isMenu'],
                'component' => $row['component'],
                'hidden' => $row['hidden'],
            ];
        }

        if (empty($permission)) {
            return [];
        }
        //获取菜单树数组
        $menu = self::treeMenu($permission);
        //店铺管理员或者超级管理员都有全部权限
        if ($isAdmin == 10) {
            return $menu;
        } else {
            return $this->filterMenu($menu, $adminId);
        }
    }

    //过滤菜单，只做到3层过滤，超过4层不支持，第三层作为具体菜单层
    public function filterMenu(array $menu = [], int $adminId = 0): ?array
    {
        $permission = $this->getCurrentAdminPermission($adminId);
        if (empty($permission)) {
            //如果在 admin_group  admin_permission  admin 三表关系有问题查询会有问题，就会返回false，就直接返回空，没有菜单
            return null;
        }

        foreach ($menu as $k => &$v) {
            if (!empty($v['children'])) {
                foreach ($v['children'] as $kk => &$vv) {
                    if (!in_array($vv['id'], $permission)) {
                        if (empty($vv['children'])) {
                            unset($menu[$k]['children'][$kk]);
                        }
                    }
                    if (empty($v['children'])) {
                        unset($menu[$k]);
                    }
                }
            }
        }
        return $menu;
    }

    //获取当前用户的权限ID集合数组
    public function getCurrentAdminPermission(int $adminId = 0, bool $father = true): ?array
    {
        $admin = $this->adminRepo->find($adminId);
        if ($admin === null) {
            return null;
        }
        if (empty($admin->getAdminGroupIds())) {
            return null;
        }

        $adminGroupIds = $admin->getAdminGroupIds();

        // 使用 Doctrine QueryBuilder 查询 AdminGroup
        $qb = $this->adminGroupRepo->createQueryBuilder('g')
            ->select('g.permissionIds')
            ->where('g.id IN (:ids)')
            ->setParameter('ids', $adminGroupIds);

        $adminGroupResult = $qb->getQuery()->getArrayResult();

        if (empty($adminGroupResult)) {
            throw new Exception('系统权限组设置有问题');
        }
        //合并 permission_ids 在做查询，减少查询，提高性能
        $permission_ids = [];
        foreach ($adminGroupResult as $k => &$v) {
            //空，unset防止出错
            if (empty($v['permissionIds'])) {
                unset($v);
            } else {
                foreach ($v['permissionIds'] as $kk => $vv) {
                    $permission_ids[] = $vv;
                }
            }
        }

        $ids_unique = array_unique($permission_ids);
        //防止数据出错

        // 使用 Doctrine QueryBuilder 查询 AdminPermission
        $qb = $this->adminPermissioRepo->createQueryBuilder('p')
            ->select('p.id', 'p.parentId')
            ->where('p.id IN (:ids)')
            ->setParameter('ids', $ids_unique);

        $adminPermissionResult = $qb->getQuery()->getArrayResult();

        if (empty($adminPermissionResult)) {
            throw new Exception('未获得权限数据');
        }

        $return_array = [];
        foreach ($adminPermissionResult as $key => $value) {
            if ($father) {
                $return_array[] = $value['parentId'];
            } else {
                $return_array[] = $value['id'];
            }
        }

        return array_unique($return_array);
    }

    //递归数据
    public static function treeMenu(array $menu = null, int $parent = 0, string $parentKey = 'parent_id'): array
    {
        $tree = [];
        foreach ($menu as $v) {
            if ($v[$parentKey] == $parent) {
                $v['children'] = self::treeMenu($menu, $v['id'], $parentKey);
                if (empty($v['children'])) {
                    unset($v['children']);
                }
                $tree[] = $v;
            }
        }
        return $tree;
    }

    //生成下拉菜单树数据
    public function pullTree(array $arr = [], int $parent = 0, string $parentKey = 'parent_id', int $level = 0, string $nameKey = 'name'): array
    {
        static $pullTree = [];
        foreach ($arr as $v) {
            if ($v[$parentKey] == $parent) {
                // 找到子节点
                $v['label'] = str_repeat("++++", $level) . $v[$nameKey];
                $pullTree[] = $v;
                //继续寻找当前下级
                self::pullTree($arr, $v['id'], $parentKey, $level + 1, $nameKey);
            }
        }
        return $pullTree;
    }

    /*
     * 注意超级管理员最好只有一个，可以通过更改store_id 登录所有的店铺后台，这个权限最好不要随便给，因为删除的权限给的都是ID=1的账号
     */

    public function permissionCheck(int $adminId = 0, string $requestUrl = ''): void
    {
        $admin = $this->adminRepo->find($adminId);
        if ($admin === null) {
            throw new Exception('管理员信息丢失，联系管理员');
        }
        if ($admin->getIsAdmin() !== 10) {
            if (!in_array($requestUrl, self::$allowUrl)) {
                //不在$allow_url，再查询在授权数据里面是否有
                $permission_ids_array = $this->getCurrentAdminPermission($adminId, false);
                if (empty($permission_ids_array)) {
                    throw new Exception('没有权限1');
                } else {
                    $permissions = $this->getPermissionUrl($permission_ids_array);

                    if (empty($permissions)) {
                        throw new Exception('没有权限2');
                    } else {
                        $resultArray = [];
                        foreach ($permissions as $k => $v) {
                            if (!empty($v['path'])) {
                                $resultArray[] = $v['path'];
                            }
                        }
                        $resultArray = array_unique($resultArray);
                        if (!in_array($requestUrl, $resultArray)) {
                            throw new Exception('没有权限3');
                        }
                    }
                }
            }
        }
    }

    //根据权限ids获取权限url数组
    public function getPermissionUrl(array $idsArray = []): array
    {
        if (empty($idsArray)) {
            return [];
        }

        $qb = $this->adminPermissioRepo->createQueryBuilder('p')
            ->where('p.id IN (:ids)')
            ->setParameter('ids', $idsArray);

        $result = $qb->getQuery()->getArrayResult();

        // 转换字段名
        $permissions = [];
        foreach ($result as $row) {
            $permissions[] = [
                'id' => $row['id'],
                'path' => $row['path'],
                'name' => $row['name'],
            ];
        }

        return $permissions;
    }

    //兼容
    public static function orderedArray(array $array = []): array
    {
        foreach ($array as $k => &$v) {
            if (!empty($v['children'])) {
                foreach ($v['children'] as $kk => &$vv) {
                    if (!empty($vv['children'])) {
                        foreach ($vv['children'] as $kkk => &$vvv) {
                            $vvv['meta']['title'] = $vvv['name'];
                            $vvv['meta']['icon'] = $vvv['icon'];
                            $vvv['meta']['hidden'] = $vvv['hidden'] == 10 ? false : true;
                        }
                        $vv['children'] = array_values($vv['children']);
                    }
                    $vv['meta']['title'] = $vv['name'];
                    $vv['meta']['icon'] = $vv['icon'];
                    $vv['meta']['hidden'] = $vv['hidden'] == 10 ? false : true;
                }
                $v['children'] = array_values($v['children']);
            }
            $v['meta']['title'] = $v['name'];
            $v['meta']['icon'] = $v['icon'];
            $v['meta']['hidden'] = $v['hidden'] == 10 ? false : true;
        }
        return array_values($array);
    }

    //全局通用文件上传组件
    public function uploadFile(UploadedFile $uploadedFile, array $acceptExt, string $fileType = 'image'): array
    {
        $ext = $uploadedFile->getClientOriginalExtension();
        if (!in_array($ext, $acceptExt)) {
            throw new Exception('文件名后缀不允许');
        }
        //图片检测安全
        if ($fileType == 'image') {
            $res = $this->checkMimeType($uploadedFile, $ext);
            if ($res == false) {
                throw new Exception('文件安全检测未通过');
            }
        }

        $date = date('Ymd');
        $filePath = GlobalCode::UPLOAD_URL . DIRECTORY_SEPARATOR . $fileType . DIRECTORY_SEPARATOR . $date . DIRECTORY_SEPARATOR;
        $publicDir = $this->projectDir . DIRECTORY_SEPARATOR . 'public';
        $allDir = $publicDir . DIRECTORY_SEPARATOR . $filePath;

        if (!is_dir($allDir)) {
            if (!mkdir($allDir, 0755, true)) {
                throw new Exception('创建文件夹失败');
            }
        }

        $fileName = getToken() . '.' . $ext;
        $uploadedFile->move($allDir, $fileName);

        // 将路径中的 DIRECTORY_SEPARATOR 替换为 '/'，确保 URL 格式正确
        $urlPath = str_replace(DIRECTORY_SEPARATOR, '/', $filePath . $fileName);

        return ['id' => uniqid(), 'src' => $urlPath, 'fileName' => $fileName];
    }

    //检测文件是否合法
    public function checkMimeType(UploadedFile $uploadedFile, string $ext = ''): bool
    {
        try {
            $filePath = $uploadedFile->getPathname();
            $fileMimeType = mime_content_type($filePath);
            $mimeTypes = MimeTypes::getImage();
            $isExist = array_key_exists($fileMimeType, $mimeTypes);

            if (!$isExist) {
                throw new Exception('非允许mime types类型');
            }

            $imageInfo = @getimagesize($filePath);
            if ($imageInfo === false || $imageInfo[0] <= 0 || $imageInfo[1] <= 0) {
                return false;
            }

            return true;

        } catch (Exception $e) {
            return false;
        }
    }

    //格式化菜单，兼容 scui
    public function formatMenu(array $array = []): array
    {
        $menu = [];
        foreach ($array as $k => &$v) {
            if (!empty($v['children'])) {
                foreach ($v['children'] as $kk => &$vv) {
                    if (!empty($vv['children'])) {
                        foreach ($vv['children'] as $kkk => &$vvv) {
                        }
                        $vv['children'] = array_values($vv['children']);
                    }
                }
                $v['children'] = array_values($v['children']);
            }
        }
        return array_values($array);
    }

    public function getGroupTree(): array
    {
        $qb = $this->adminGroupRepo->createQueryBuilder('g')
            ->orderBy('g.sort', 'ASC')
            ->addOrderBy('g.id', 'ASC');

        $result = $qb->getQuery()->getArrayResult();

        // 转换字段名
        $group = [];
        foreach ($result as $row) {
            $group[] = [
                'id' => $row['id'],
                'parent_id' => $row['parentId'] ?? 0,
                'name' => $row['name'],
                'sort' => $row['sort'],
                'permission_ids' => $row['permissionIds'] ?? [],
            ];
        }

        if (empty($group)) {
            return [];
        }

        return self::treeMenu($group);
    }

    public function getMenuTree(): array
    {
        $qb = $this->adminPermissioRepo->createQueryBuilder('p')
            ->orderBy('p.sort', 'ASC')
            ->addOrderBy('p.id', 'ASC');

        $result = $qb->getQuery()->getArrayResult();

        // 转换字段名
        $permission = [];
        foreach ($result as $row) {
            $permission[] = [
                'id' => $row['id'],
                'parent_id' => $row['parentId'] ?? 0,
                'name' => $row['name'],
                'path' => $row['path'],
                'icon' => $row['icon'],
                'sort' => $row['sort'],
                'is_menu' => $row['isMenu'],
                'component' => $row['component'],
                'hidden' => $row['hidden'],
            ];
        }

        if (empty($permission)) {
            return [];
        }
        //获取菜单树数组
        return self::treeMenu($permission);
    }

    public function getDownloadCateTree(): array
    {
        $qb = $this->downloadCateRepo->createQueryBuilder('c')
            ->orderBy('c.sort', 'ASC')
            ->addOrderBy('c.id', 'ASC');

        $result = $qb->getQuery()->getArrayResult();

        // 转换字段名
        $cate = [];
        foreach ($result as $row) {
            $cate[] = [
                'id' => $row['id'],
                'parent_id' => $row['parentId'] ?? 0,
                'name' => $row['name'],
                'sort' => $row['sort'],
            ];
        }

        if (empty($cate)) {
            return [];
        }
        //获取菜单树数组
        return self::treeMenu($cate);
    }

    public function getNewsCateTree(): array
    {
        $qb = $this->newsCateRepo->createQueryBuilder('c')
            ->orderBy('c.sort', 'ASC')
            ->addOrderBy('c.id', 'ASC');

        $result = $qb->getQuery()->getArrayResult();

        // 转换字段名
        $cate = [];
        foreach ($result as $row) {
            $cate[] = [
                'id' => $row['id'],
                'parent_id' => $row['parentId'] ?? 0,
                'name' => $row['name'],
                'sort' => $row['sort'],
            ];
        }

        if (empty($cate)) {
            return [];
        }
        //获取菜单树数组
        return self::treeMenu($cate);
    }

    public function getProductCateTree(): array
    {
        $qb = $this->productCateRepo->createQueryBuilder('c')
            ->orderBy('c.sort', 'ASC')
            ->addOrderBy('c.id', 'ASC');

        $result = $qb->getQuery()->getArrayResult();

        // 转换字段名
        $cate = [];
        foreach ($result as $row) {
            $cate[] = [
                'id' => $row['id'],
                'parent_id' => $row['parentId'] ?? 0,
                'name' => $row['name'],
                'sort' => $row['sort'],
            ];
        }

        if (empty($cate)) {
            return [];
        }
        //获取菜单树数组
        return self::treeMenu($cate);
    }

    public function getVideoCateTree(): array
    {
        $qb = $this->videoCateRepo->createQueryBuilder('c')
            ->orderBy('c.sort', 'ASC')
            ->addOrderBy('c.id', 'ASC');

        $result = $qb->getQuery()->getArrayResult();

        // 转换字段名
        $cate = [];
        foreach ($result as $row) {
            $cate[] = [
                'id' => $row['id'],
                'parent_id' => $row['parentId'] ?? 0,
                'name' => $row['name'],
                'sort' => $row['sort'],
            ];
        }

        if (empty($cate)) {
            return [];
        }
        //获取菜单树数组
        return self::treeMenu($cate);
    }

    public function getBannerCateTree(): array
    {
        $qb = $this->bannerCateRepo->createQueryBuilder('c')
            ->orderBy('c.sort', 'ASC')
            ->addOrderBy('c.id', 'ASC');

        $result = $qb->getQuery()->getArrayResult();

        // 转换字段名
        $cate = [];
        foreach ($result as $row) {
            $cate[] = [
                'id' => $row['id'],
                'parent_id' => $row['parentId'] ?? 0,
                'name' => $row['name'],
                'sort' => $row['sort'],
            ];
        }

        if (empty($cate)) {
            return [];
        }
        //获取菜单树数组
        return self::treeMenu($cate);
    }
}
