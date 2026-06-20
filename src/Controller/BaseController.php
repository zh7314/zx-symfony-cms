<?php

namespace App\Controller;


use App\Util\InputTrait;
use App\Util\ResponseTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class BaseController extends AbstractController
{
    use InputTrait;
    use ResponseTrait;

}
