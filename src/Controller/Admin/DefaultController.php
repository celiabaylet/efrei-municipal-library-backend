<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN', message: 'Vous devez être administrateur pour accéder à cette page.')]
class DefaultController extends AbstractController
{
    #[Route('/admin', name: 'admin_index')]
    public function index(): Response
    {
        // Vérifie que l'utilisateur a ROLE_ADMIN ou ROLE_SUPER_ADMIN
        if (!$this->isGranted('ROLE_ADMIN') && !$this->isGranted('ROLE_SUPER_ADMIN')) {
            $this->denyAccessUnlessGranted('ROLE_ADMIN', null, 'Vous devez être admin ou super admin pour accéder à cette page.');
        }

        $userRoles = $this->getUser() ? implode(', ', $this->getUser()->getRoles()) : 'ANONYMOUS';

        return $this->render('admin/index.html.twig', [
            'user_role' => $userRoles,
        ]);
    }

}
