<?php

namespace App\Controller;

use App\Entity\Movie;
use App\Repository\MovieRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class HomeController extends AbstractController
{
    private const ALLOWED_TYPES = ['movie', 'series'];

    #[Route('/', name: 'app_home', methods: ["GET"])]
    public function index(MovieRepository $movieRepo): Response
    {
        return $this->render('home/index.html.twig', [
            'shows' => $movieRepo->findAll(),
        ]);
    }

    #[Route('/create', name: 'app_create', methods: ["POST"])]
    public function create(MovieRepository $movieRepo, Request $request): JsonResponse
    {
        $content = json_decode($request->getContent(), true);

        if (!is_array($content)) {
            return $this->json(['error' => 'Request body must be a valid JSON object.'], 400);
        }

        $name = $content['name'] ?? null;
        $type = $content['type'] ?? null;
        $synopsis = $content['synopsis'] ?? null;

        if (!is_string($name) || trim($name) === '') {
            return $this->json(['error' => 'The "name" field is required.'], 400);
        }
        if (!in_array($type, self::ALLOWED_TYPES, true)) {
            return $this->json(['error' => 'The "type" field must be one of: ' . implode(', ', self::ALLOWED_TYPES) . '.'], 400);
        }
        if ($synopsis !== null && !is_string($synopsis)) {
            return $this->json(['error' => 'The "synopsis" field must be a string.'], 400);
        }

        try {
            $movie = (new Movie())
                ->setName($name)
                ->setSynopsis($synopsis)
                ->setType($type)
                ->setCreationDate(new \DateTime('now'));

            $movieRepo->save($movie, true);
        } catch (\Throwable $exception) {
            return $this->json(['error' => 'An error occurred while creating the show.'], 500);
        }

        return $this->json($movie, 201);
    }

    #[Route('/get-all', name: 'app_get_all', methods: ["GET"])]
    public function getAll(MovieRepository $movieRepo): JsonResponse
    {
        return $this->json($movieRepo->findAll(), 200);
    }

    #[Route('/get/{id}', name: 'app_get', methods: ["GET"], requirements: ['id' => '\d+'])]
    public function get(MovieRepository $movieRepo, int $id): JsonResponse
    {
        $movie = $movieRepo->find($id);

        if ($movie === null) {
            return $this->json(['error' => 'Show not found.'], 404);
        }

        return $this->json($movie, 200);
    }
}
