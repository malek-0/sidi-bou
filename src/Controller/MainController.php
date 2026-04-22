<?php

namespace App\Controller;

use App\Entity\Accounts;
use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use App\Entity\Menu;
use App\Repository\MenuRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\AccountsRepository;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpFoundation\Request;

class MainController extends AbstractController
{
    #[Route('/main', name: 'app_main')]
    public function index(): Response
    {
        return $this->render('main/index.html.twig', [
            'controller_name' => 'MainController',
        ]);
    }


    #[Route('/home', name: 'home')]
    public function home(): Response
    {
        return $this->render('home.html.twig');
    }
    

    #[Route('/menu', name: 'menu')]
    public function menu(): Response
    {
        return $this->render('menu.html.twig');
    }


    #[Route('/reserver', name: 'reserver')]
    public function reserver(Request $request, ReservationRepository $reservationRepositorys, SessionInterface $session, EntityManagerInterface $entityManager): Response
    {
    if ($request->isMethod('POST')) {
        $nom = $request->request->get('nom');
        $interet = $request->request->get('interet');
        $telephone = $request->request->get('telephone');
        $nbrPer = $request->request->get('nbrPer');
        $jour = $request->request->get('jour');
        $heure = $request->request->get('heure');

        $reservation = new Reservation();
        $reservation->setNom($nom);
        $reservation->setInteret($interet);
        $reservation->setTelephone($telephone);
        $reservation->setNbrPer($nbrPer);

        $jour = \DateTime::createFromFormat('Y-m-d', $jour); 

        if ($jour instanceof \DateTimeInterface) {
            $reservation->setJour($jour);
        } else {
            throw new \InvalidArgumentException('The $jour variable must be a valid DateTimeInterface.');
        }

        $heure = \DateTime::createFromFormat('H:i', $heure); 

        if ($heure instanceof \DateTimeInterface) {
            $reservation->setHeure($heure);
        } else {
            throw new \InvalidArgumentException('The $heure variable must be a valid DateTimeInterface.');
        }

        $entityManager->persist($reservation);
        $entityManager->flush();

        $this->addFlash('success', 'La réservation a été envoyée avec succès. S il te plaît, attends notre appel.');
        return $this->redirectToRoute('reserver');
    }

    return $this->render('reserver.html.twig');
}


    #[Route('/petitdej', name: 'petitdej')]
    public function petitdej(): Response
    {
        return $this->render('petitdej.html.twig');
    }


    #[Route('/boisson', name: 'boisson')]
    public function boisson(): Response
    {
        return $this->render('boisson.html.twig');
    }


    #[Route('/dessert', name: 'dessert')]
    public function dessert(): Response
    {
        return $this->render('dessert.html.twig');
    }


    #[Route('/plat', name: 'plat')]
    public function plat(): Response
    {
        return $this->render('plat.html.twig');
    }


    #[Route('/propos', name: 'propos')]
    public function propos(): Response
    {
        return $this->render('propos.html.twig');
    }


    #[Route('/login', name: 'login')]
    public function login(Request $request,AccountsRepository $accountsRepository,SessionInterface $session,EntityManagerInterface $entityManager): Response {
        if ($request->isMethod('POST')) {
            $username = $request->request->get('username');
            $password = $request->request->get('password');
            $passwordRepeat = $request->request->get('password_repeat');
            $email = $request->request->get('email');
    
            if ($passwordRepeat !== null) { 
                if($password === $passwordRepeat){
                    $login = new Accounts();
                    $login->setUsername($username);
                    $login->setPassword($password);
                    $login->setPasswordRepeat($passwordRepeat);
                    $login->setEmail($email);


                    $entityManager->persist($login);
                    $entityManager->flush();
    
                    $this->addFlash('success', 'Registration successful. Please log in.');
                    return $this->redirectToRoute('login');
                }else{
                    $this->addFlash('error', 'Invalid credentials.');
                }
            }else { 
                $username = $request->request->get('username');
                $password = $request->request->get('password');
                $user = $accountsRepository->findOneBy(['username' => $username, 'password' => $password]);

                if ($user) {
                    $session->set('username', $user->getUserName());
    
                    return $this->redirectToRoute('home');
                } else {
                    $this->addFlash('error', 'Invalid credentials.');
                }
            }
        }
        return $this->render('login.html.twig');

}

#[Route('/test', name: 'test')]
public function test(Request $request, EntityManagerInterface $em, MenuRepository $menuRepository): Response
{
    if ($request->isMethod('POST')) {
        $menu = new Menu();

        // Set nomArticle and prixArticle
        $nomArticle = $request->request->get('nomArticle');
        $prixArticle = $request->request->get('prixArticle');

        $menu->setNomArticle($nomArticle);
        $menu->setPrixArticle($prixArticle);

        // Handle file upload
        $pictureFile = $request->files->get('picture');
        if ($pictureFile) {
            $newFilename = uniqid() . '.' . $pictureFile->guessExtension();
            $pictureFile->move(
                $this->getParameter('pictures_directory'),
                $newFilename
            );
            $menu->setPicture($newFilename);
        }

        $em->persist($menu);
        $em->flush();

        $this->addFlash('success', 'Menu created successfully!');
        return $this->redirectToRoute('test');
    }

    // Retrieve all menu items
    $menus = $menuRepository->findAll();

    return $this->render('test.html.twig', ['menus' => $menus]);
}


#[Route('/menu/delete/{id}', name: 'menu_delete')]
public function deleteMenu(int $id, MenuRepository $menuRepository, EntityManagerInterface $em): Response
{
    $menu = $menuRepository->find($id);

    if ($menu) {
        // Delete the picture file from the server
        $picturePath = $this->getParameter('pictures_directory') . '/' . $menu->getPicture();
        if (file_exists($picturePath)) {
            unlink($picturePath);
        }

        // Remove the entity from the database
        $em->remove($menu);
        $em->flush();

        $this->addFlash('success', 'Menu deleted successfully!');
    }

    return $this->redirectToRoute('test');
}

#[Route('/menu/update/{id}', name: 'menu_update')]
public function updateMenu(int $id, Request $request, MenuRepository $menuRepository, EntityManagerInterface $em): Response
{
    $menu = $menuRepository->find($id);

    if (!$menu) {
        $this->addFlash('error', 'Menu not found!');
        return $this->redirectToRoute('test');
    }

    if ($request->isMethod('POST')) {
        // Update nomArticle and prixArticle
        $nomArticle = $request->request->get('nomArticle');
        $prixArticle = $request->request->get('prixArticle');

        $menu->setNomArticle($nomArticle);
        $menu->setPrixArticle($prixArticle);

        // Handle file upload
        $pictureFile = $request->files->get('picture');
        if ($pictureFile) {
            // Delete the old picture file
            $oldPicturePath = $this->getParameter('pictures_directory') . '/' . $menu->getPicture();
            if (file_exists($oldPicturePath)) {
                unlink($oldPicturePath);
            }

            // Save the new file
            $newFilename = uniqid() . '.' . $pictureFile->guessExtension();
            $pictureFile->move(
                $this->getParameter('pictures_directory'),
                $newFilename
            );
            $menu->setPicture($newFilename);
        }

        $em->flush();

        $this->addFlash('success', 'Menu updated successfully!');
        return $this->redirectToRoute('test');
    }

    return $this->render('update.html.twig', ['menu' => $menu]);
}



}