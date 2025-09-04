<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Image;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class IndexController extends AbstractController
{
    #[Route('/')]
    public function index(EntityManagerInterface $em): Response
    {
        $images = $em->getRepository(Image::class)
            ->findBy([], ['created_at' => 'DESC']);

        return $this->render('index.html.twig', [
            'images' => $images
        ]);
    }
}
