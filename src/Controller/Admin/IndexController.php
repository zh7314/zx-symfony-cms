<?php

namespace App\Controller\Admin;

use App\Controller\BaseController;
use App\Repository\AdminRepository;
use App\Service\LoginService;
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

    /**
     * @throws Exception
     */

    public function login(Request $request, LoginService $loginService): Response
    {
        try {
            $conn = $this->em->getConnection();
            $conn->beginTransaction(); // 等价 DB::beginTransaction()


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


}
