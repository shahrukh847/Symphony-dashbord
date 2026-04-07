<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dashboard\Application\Query\GetDashboardTableHandler;
use App\Dashboard\Application\Query\GetDashboardTableQuery;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    public function __construct(
        private readonly GetDashboardTableHandler $handler,
        private readonly int $defaultPageSize,
    ) {
    }

    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->redirectToRoute('app_dashboard');
    }

    #[Route('/dashboard', name: 'app_dashboard', methods: ['GET'])]
    public function index(Request $request): Response
    {
        $page = max(1, $request->query->getInt('page', 1));
        $dashboard = ($this->handler)(new GetDashboardTableQuery($page, $this->defaultPageSize));

        $response = $this->render('dashboard/index.html.twig', [
            'dashboard' => $dashboard,
        ]);
        $response->headers->set('X-Dashboard-Query-Time-Ms', number_format((float) $dashboard->queryDurationMs, 2, '.', ''));

        return $response;
    }
}
