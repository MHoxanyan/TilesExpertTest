<?php

namespace App\Controller;

use App\Entity\Image;
use App\Form\ImageForm;
use App\Services\ImageProcessor;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ImageStoreController extends AbstractController
{
    #[Route('/image', name: 'store_image', methods: ['POST'])]
    public function index(Request $request, ImageProcessor $processor, EntityManagerInterface $em): JsonResponse
    {
        $image = new Image();

        $form = $this->createForm(ImageForm::class, $image);
        $data = $request->request->all();
        $form->submit($data);

        if (!$form->isValid()) {
            $errors = [];
            foreach ($form->getErrors(true) as $error) {
                $errors[$error->getOrigin()->getName()] = $error->getMessage();
            }
            return new JsonResponse(['success' => false, 'errors' => $errors], 422);
        }

        try {
            $processedPath = $processor->processFromUrl(
                $image->url,
                $image->min_width,
                $image->min_height,
                $image->title,
            );
            $image->path = $processedPath;

            $em->persist($image);
            $em->flush();
        } catch (\Exception $e) {
            return new JsonResponse([
                'success' => false,
                'errors' => ['general' => $e->getMessage()],
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return new JsonResponse([
            'success' => true,
            'image' => [
                'id' => $image->id,
                'path' => $image->path,
                'title' => $image->title,
            ],
        ]);
    }
}
