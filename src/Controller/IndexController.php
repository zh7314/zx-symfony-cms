<?php

namespace App\Controller;

use App\Repository\AdminRepository;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class IndexController extends AbstractController
{
    public function index(AdminRepository $repo): Response
    {


        return $this->json(1);
    }


}
