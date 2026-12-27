<?php
namespace App\Controller; 
use Symfony\Component\HttpFoundation\Response; 
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Repository\AdminRepository;
use App\Repository\SortieRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Sortie;
use App\Entity\Admin;
use Symfony\Component\Validator\Constraints\DateTime;
use DateTimeInterface;

class Controller extends AbstractController
{ 
    public function index(SortieRepository $sortieRepository)
    {
        $sorties = $sortieRepository->findAll();
        return $this->render("home.html.twig", ["sorties"=>$sorties]);
    }
    
    public function ajout()
    {
        return $this->render("ajout.html.twig");
    }
    public function ajoutSortie(EntityManagerInterface $entityManager, Request $request)
    {
       
    $destination = $request->request->get("destination");
    $date = $request->request->get("date");
    $classe = $request->request->get("classe");
    $eleves = $request->request->get("eleves");

    $date = new \DateTime($date);

    $sortie = new Sortie();
    $sortie->setDestination($destination);
    $sortie->setDate($date);
    $sortie->setClasse($classe);
    $sortie->setEleves($eleves);
    $entityManager->persist($sortie);
    $entityManager->flush();

    return $this->render("ajoutSortie.html.twig");
}

    public function modifier(int $id,EntityManagerInterface $entityManager, Request $request)
    {
        $sortie=$entityManager->getRepository(Sortie ::class)->find($id);
        return $this->render('modifier.html.twig', ['sortie' => $sortie]);
    }
    public function modifierSortie(EntityManagerInterface $entityManager, Request $request)
    {
        $id= $request->request->get("id");

        $sortie = $entityManager->getRepository(Sortie::class)->find($id);
        $destination= $request->request->get("destination");
        $date= $request->request->get("date");
        $classe= $request->request->get("classe");
        $eleves= $request->request->get("eleves");


        $sortie->setDestination($destination);
        $sortie->setDate(new \DateTime($date));
        $sortie->setClasse($classe);
        $sortie->setEleves($eleves);
        $entityManager->persist($sortie);
        $entityManager->flush();

        return $this->redirect("/index");
        
    }
    public function supprimer(int $id, EntityManagerInterface $entityManager, Request $request)
    {
        $sortie = $entityManager->getRepository(Sortie::class)->find($id);
        
        $entityManager->remove($sortie);
        $entityManager->flush();

        return $this->redirect("/index");
        
    }
    public function ajouta()
    {
        return $this->render("ajouta.html.twig");
    }
    public function ajoutab(EntityManagerInterface $entityManager, Request $request)
    {
        $nom = $request->request->get("nom");
        $email = $request->request->get("email");

        $admin = new Admin();

        $admin->setNom($nom);
        $admin->setEmail($email);
        $entityManager->persist($admin);
        $entityManager->flush();

        return $this->render("ajoutab.html.twig");
    }
} 
?>
