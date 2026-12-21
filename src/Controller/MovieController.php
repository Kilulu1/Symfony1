<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MovieController extends AbstractController
{
    // Статический массив фильмов
    private function getMovies(): array
    {
        return [
            1 => [
                'id' => 1,
                'title' => 'Начало',
                'year' => 2010,
                'description' => 'Опытный вор, лучший в опасном искусстве извлечения секретов из глубин подсознания во время сна, получает шанс искупить свои грехи.',
            ],
            2 => [
                'id' => 2,
                'title' => 'Матрица',
                'year' => 1999,
                'description' => 'Хакер Нео узнаёт от загадочного Морфеуса, что его мир — это виртуальная реальность, созданная машинами.',
            ],
            3 => [
                'id' => 3,
                'title' => 'Интерстеллар',
                'year' => 2014,
                'description' => 'Группа исследователей отправляется в путешествие через червоточину в космосе в поисках нового дома для человечества.',
            ],
            4 => [
                'id' => 4,
                'title' => 'Дюна',
                'year' => 2021,
                'description' => 'Наследник знаменитого дома Атрейдесов отправляется на самую опасную планету во вселенной.',
            ],
            5 => [
                'id' => 5,
                'title' => 'Бойцовский клуб',
                'year' => 1999,
                'description' => 'Страдающий хронической бессонницей офисный работник создаёт подпольный бойцовский клуб.',
            ],
        ];
    }

    #[Route('/movies', name: 'movies_index')]
    public function index(): Response
    {
        $movies = $this->getMovies();

        return $this->render('movie/index.html.twig', [
            'movies' => $movies,
        ]);
    }

    #[Route('/movies/{id}', name: 'movies_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $movies = $this->getMovies();

        if (!isset($movies[$id])) {
            throw $this->createNotFoundException('Фильм не найден');
        }

        return $this->render('movie/show.html.twig', [
            'movie' => $movies[$id],
        ]);
    }

    #[Route('/movies/random', name: 'movies_random')]
    public function random(): Response
    {
        $movies = $this->getMovies();
        $randomMovie = $movies[array_rand($movies)];

        return $this->render('movie/show.html.twig', [
            'movie' => $randomMovie,
        ]);
    }
}
