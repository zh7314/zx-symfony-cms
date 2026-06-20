<?php

namespace App\Controller;

use App\Repository\AdminRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;


class IndexController extends AbstractController
{
    public function login(Request $request): Response
    {
        // 路由参数两种写法
        $id = $request->attributes->get('id');
        // GET
        $from = $request->query->get('from', 'home');

        // POST表单
        $username = $request->request->get('username');
        $password = $request->request->get('password');

        // JSON提交
        $json = $request->getPayload()->all();
        $name = $request->getPayload()->get('username');
        $pwd = $request->getPayload()->get('password');

        $val = $request->get('key');
        $allMerge = $request->all();

        $file = $request->files->get('file');

        $data = [$id, $from, $username, $password, $json, $name, $pwd, $val, $allMerge, $file];
//        dump($id, $from, $nickname, $json);

        return $this->json($data);
    }


}
