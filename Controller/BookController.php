<?php

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

#[Route('/book')]
class BookController extends AbstractController
{
    #[Route('/list', name: 'book_list')]
    public function list(BookRepository $repo): Response
    {
        $books = $repo->findAll();
        return $this->render('book/list.html.twig', ['books' => $books]);
    }

    #[Route('/add', name: 'book_add')]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        $book = new Book();
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($book);
            $em->flush();
            return $this->redirectToRoute('book_list');
        }

        return $this->render('book/add.html.twig', ['form' => $form->createView()]);
    }

    #[Route('/edit/{id}', name: 'book_edit')]
    public function edit(Request $request, Book $book, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('book_list');
        }

        return $this->render('book/edit.html.twig', ['form' => $form->createView()]);
    }

    #[Route('/delete/{id}', name: 'book_delete')]
    public function delete(Book $book, EntityManagerInterface $em): Response
    {
        $em->remove($book);
        $em->flush();
        return $this->redirectToRoute('book_list');
    }
}

