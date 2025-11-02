<?php

namespace App\Controller;

use App\Entity\Student;
use App\Form\StudentType;
use App\Repository\StudentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;

use Symfony\Component\Routing\Attribute\Route;

final class StudentController extends AbstractController
{
    #[Route('/', name: 'index.student')]
    public function index(Request $request, StudentRepository $repository): Response
    {
        $students = $repository->findAll();

        return $this->render('students/index.html.twig', ['students' => $students]);
    }

    #[Route('/student/create', name:'student.create')]
    public function create(Request $request, StudentRepository $repository, EntityManagerInterface $em ): Response
    {
        $student = new Student();
        $form = $this->createForm(StudentType::class, $student);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($student);
            $em->flush();
            return $this->redirectToRoute('index.student');
        }
        return $this->render('students/create.html.twig', 
        ['form' => $form]);
    }

    #[Route('/student/{id}/edit', name:'student.edit' , methods: ['GET', 'POST'] )]
    public function edit(Student $student, Request $request, EntityManagerInterface $em, ): Response
    {
        $form = $this->createForm(StudentType::class, $student);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
           $em->flush();
           return $this->redirectToRoute('index.student');
        }
        return $this->render('students/edit.html.twig', 
        [
            'student'=> $student,
            'form' => $form]);
    }

    #[Route('/student/{id}/delete', name:'student.delete', methods: ['DELETE'] )]
    public function delete(Student $student, EntityManagerInterface $em): Response
    {
        $em->remove($student);
        $em->flush();
        return $this->redirectToRoute('index.student');
    }

    #[Route('/student/{id}', name:'student.show')]
    public function show(Student $student): Response
    {
        return $this->render('students/show.html.twig', ['student' => $student]);
    }

    
}
