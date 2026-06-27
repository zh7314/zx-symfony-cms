<?php

namespace App\Middleware;

use App\Repository\AdminRepository;
use App\Service\CommonService;
use App\Util\GlobalCode;
use Exception;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;

class AdminMiddleware
{
    public function __construct(
        private AdminRepository $adminRepository
    )
    {
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        $adminAuth = $request->attributes->get('_admin_auth');
        if (!$adminAuth) {
            return;
        }

        try {
            $token = $request->headers->get(GlobalCode::API_TOKEN, '');
            if (empty($token)) {
                $token = $request->query->get(GlobalCode::API_TOKEN, '');
                if (empty($token)) {
                    throw new Exception('token为空，请重新登录');
                }
            }

            $admin = $this->adminRepository->findOneByToken($token);
            if ($admin === null) {
                throw new Exception('token不存在');
            }

            $tokenTime = $admin->tokenTime;
            if ($tokenTime === null) {
                throw new Exception('token过期，请重新登录');
            }

            $expireTime = $tokenTime->getTimestamp() + (int)GlobalCode::TOKEN_TIME;
            if ((int)time() > $expireTime) {
                throw new Exception('token过期，请重新登录');
            }

            if ($admin->status !== GlobalCode::NORMAL) {
                throw new Exception('账号已被禁用');
            }

//            $requestUrl = $request->getPathInfo();
//            try {
//                CommonService::permissionCheck($admin->id, $requestUrl);
//            } catch (Exception $e) {
//                $response = new JsonResponse([
//                    GlobalCode::CODE => GlobalCode::GRANT,
//                    GlobalCode::MSG => $e->getMessage(),
//                    GlobalCode::DATA => null
//                ]);
//                $event->setResponse($response);
//                return;
//            }

            $request->attributes->set('admin_id', $admin->id);
            $request->attributes->set('admin', $admin);
            $request->attributes->set('token', $token);

        } catch (Exception $e) {
            $response = new JsonResponse([
                GlobalCode::CODE => GlobalCode::GRANT,
                GlobalCode::MSG => $e->getMessage(),
                GlobalCode::DATA => null
            ]);
            $event->setResponse($response);
        }
    }
}
