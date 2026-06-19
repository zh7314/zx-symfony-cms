<?php

namespace App\Controller;

use App\Entity\Admin;
use App\Repository\AdminRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class TestController extends AbstractController
{

    #[Route('/test1', name: 'test1')]
    public function test1(): Response
    {


        $number = random_int(0, 5555);

        return $this->json($number);
    }

    #[Route('/test2', name: 'test2')]
    public function test2(AdminRepository $repo): Response
    {
        // ========== 各种查询示例 ==========
        //1. 查询全部
        $all = $repo->findAll();

        //2. 根据主键id查询单条
        $admin = $repo->find(1);

        //2.1 获取随机一条数据
        $random = $repo->findRandomOne();

        //3. 条件查询【name=xxx】单条
//        $one = $repo->findOneBy(['name' => 'admin']);

        //4. 多条件筛选列表 status=10 正常用户，按sort升序
        $list = $repo->findBy(
            ['status' => 10],
            ['sort' => 'ASC']
        );

        //5. 分页：第1页，每页20条
        $page = 1;
        $limit = 20;
        $pageList = $repo->findBy([], [], $limit, ($page - 1) * $limit);

//        return $this->json($all);

        return $this->json($random);
    }
}
