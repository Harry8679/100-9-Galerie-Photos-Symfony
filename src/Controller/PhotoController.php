<?php

namespace App\Controller;

use App\Entity\Photo;
use App\Form\PhotoType;
use App\Repository\PhotoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PhotoController extends AbstractController
{
    // ─── GALERIE : toutes les photos ────────────────────────────────────────
    #[Route('/photos', name: 'app_photo_index')]
    public function index(PhotoRepository $repo): Response
    {
        // findBy([], ['createdAt' => 'DESC']) = toutes les photos, plus récentes en premier
        $photos = $repo->findBy([], ['createdAt' => 'DESC']);

        return $this->render('photo/index.html.twig', [
            'photos' => $photos,
        ]);
    }

    // ─── UPLOADER une nouvelle photo ────────────────────────────────────────
    #[Route('/photos/new', name: 'app_photo_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $photo = new Photo();
        $form  = $this->createForm(PhotoType::class, $photo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $photo->setCreatedAt(new \DateTimeImmutable());

            // VichUploader gère automatiquement le déplacement du fichier
            // vers le dossier configuré dans vich_uploader.yaml
            // On a juste besoin de persist + flush comme d'habitude
            $em->persist($photo);
            $em->flush();

            $this->addFlash('success', 'Photo ajoutée avec succès !');

            return $this->redirectToRoute('app_photo_index');
        }

        return $this->render('photo/new.html.twig', [
            'form' => $form,
        ]);
    }

    // ─── VOIR une photo en grand ─────────────────────────────────────────────
    #[Route('/photos/{id}', name: 'app_photo_show')]
    public function show(int $id, PhotoRepository $repo): Response
    {
        $photo = $repo->find($id);

        if (!$photo) {
            throw $this->createNotFoundException('Photo introuvable.');
        }

        return $this->render('photo/show.html.twig', [
            'photo' => $photo,
        ]);
    }

    // ─── MODIFIER une photo ──────────────────────────────────────────────────
    #[Route('/photos/{id}/edit', name: 'app_photo_edit')]
    public function edit(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $photo = $em->getRepository(Photo::class)->find($id);

        if (!$photo) {
            throw $this->createNotFoundException('Photo introuvable.');
        }

        $form = $this->createForm(PhotoType::class, $photo);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Si un nouveau fichier est uploadé, VichUploader le remplace automatiquement
            $em->flush();

            $this->addFlash('success', 'Photo modifiée avec succès !');

            return $this->redirectToRoute('app_photo_index');
        }

        return $this->render('photo/edit.html.twig', [
            'form'  => $form,
            'photo' => $photo,
        ]);
    }

    // ─── SUPPRIMER une photo ─────────────────────────────────────────────────
    #[Route('/photos/{id}/delete', name: 'app_photo_delete')]
    public function delete(int $id, EntityManagerInterface $em): Response
    {
        $photo = $em->getRepository(Photo::class)->find($id);

        if ($photo) {
            // VichUploader supprime automatiquement le fichier physique
            // quand l'entité est supprimée via Doctrine
            $em->remove($photo);
            $em->flush();

            $this->addFlash('success', 'Photo supprimée.');
        }

        return $this->redirectToRoute('app_photo_index');
    }
}