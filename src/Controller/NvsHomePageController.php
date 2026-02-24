<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NvsHomePageController extends AbstractController
{
    #[Route('/nvs/home/page', name: 'app_nvs_home_page')]
    public function index(): Response
    {
        return $this->render('nvs_home_page/index.html.twig', [
            'controller_name' => 'NvsHomePageController',
        ]);
    }
}
