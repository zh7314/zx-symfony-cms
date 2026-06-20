<?php

namespace App\Util;

use App\Util\GlobalCode;
use App\Util\GlobalMsg;
use Throwable;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RequestStack;


trait ResponseTrait
{
    protected RequestStack $requestStack;

    /**
     * 成功返回
     */
    public function success(mixed $data = '', string $msg = GlobalMsg::SUCCESS): JsonResponse
    {
        return new JsonResponse([
            GlobalCode::CODE => GlobalCode::SUCCESS,
            GlobalCode::MSG => $msg,
            GlobalCode::DATA => $data
        ]);
    }

    /**
     * 通用失败返回
     */
    public function fail(Throwable $e, int $status = 200, array $headers = []): JsonResponse
    {
        $debug = $this->getParameter('kernel.debug');
        $msg = $e->getMessage();
        $dumpData = $debug ? $e->getTraceAsString() : $msg;

        return new JsonResponse([
            GlobalCode::CODE => GlobalCode::FAIL,
            GlobalCode::MSG => $msg,
            GlobalCode::DATA => $dumpData
        ], $status, $headers);
    }

    /**
     * 权限不足返回
     */
    public function grant(Throwable $e): JsonResponse
    {
        $debug = $this->getParameter('kernel.debug');
        $msg = $e->getMessage();
        $dumpData = $debug ? $e->getTraceAsString() : $msg;

        return new JsonResponse([
            GlobalCode::CODE => GlobalCode::GRANT,
            GlobalCode::MSG => $msg,
            GlobalCode::DATA => $dumpData
        ]);
    }
}
