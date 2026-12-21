<?php

namespace App\Controller;

use App\Entity\Film;
use App\Form\FilmType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/films')]
class FilmController extends AbstractController
{
    private const UPLOAD_DIR = 'public/uploads/posters';

    public function __construct(
        private EntityManagerInterface $em,
        private SluggerInterface $slugger,
    ) {
    }

    #[Route('/', name: 'film_index', methods: ['GET'])]
    public function index(): Response
    {
        $films = $this->em->getRepository(Film::class)->findBy([], ['createdAt' => 'DESC']);

        return $this->render('film/index.html.twig', ['films' => $films]);
    }

    #[Route('/new', name: 'film_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $film = new Film();
        $form = $this->createForm(FilmType::class, $film);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->handlePoster($film, $form->get('poster')->getData());
            $this->em->persist($film);
            $this->em->flush();

            $this->addFlash('success', 'Фильм «'.$film->getTitle().'» успешно создан! 🎬');

            return $this->redirectToRoute('film_show', ['id' => $film->getId()]);
        }

        return $this->render('film/new.html.twig', ['form' => $form]);
    }

    #[Route('/{id}', name: 'film_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Film $film): Response
    {
        return $this->render('film/show.html.twig', ['film' => $film]);
    }

    #[Route('/{id}/edit', name: 'film_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Film $film): Response
    {
        $oldPoster = $film->getPoster();
        $form = $this->createForm(FilmType::class, $film);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($this->handlePoster($film, $form->get('poster')->getData(), $oldPoster)) {
            }
            $this->em->flush();
            $this->addFlash('success', 'Фильм «'.$film->getTitle().'» обновлён ✏️');

            return $this->redirectToRoute('film_show', ['id' => $film->getId()]);
        }

        return $this->render('film/edit.html.twig', ['form' => $form, 'film' => $film]);
    }

    #[Route('/{id}', name: 'film_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Film $film): Response
    {
        if ($this->isCsrfTokenValid('delete'.$film->getId(), $request->request->get('_token'))) {
            $this->deletePoster($film->getPoster());
            $this->em->remove($film);
            $this->em->flush();
            $this->addFlash('warning', 'Фильм «'.$film->getTitle().'» удалён 🗑️');
        }

        return $this->redirectToRoute('film_index');
    }

    private function handlePoster(Film $film, ?\Symfony\Component\HttpFoundation\File\UploadedFile $file, ?string $old = null): bool
    {
        if (!$file) {
            return false;
        }
        $name = $this->slugger->slug($film->getTitle())->lower().'-'.uniqid().'.'.$file->guessExtension();
        $dir = $this->getParameter('kernel.project_dir').'/'.self::UPLOAD_DIR;
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $file->move($dir, $name);
        $film->setPoster($name);

        if ($old && $old !== $name) {
            $this->deletePoster($old);
        }

        return true;
    }

    private function deletePoster(?string $name): void
    {
        if (!$name) {
            return;
        }
        $path = $this->getParameter('kernel.project_dir').'/'.self::UPLOAD_DIR.'/'.$name;
        if (is_file($path)) {
            unlink($path);
        }
    }
}
