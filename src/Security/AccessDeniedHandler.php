<?php

namespace App\Security;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\Authorization\AccessDeniedHandlerInterface;

class AccessDeniedHandler implements AccessDeniedHandlerInterface
{
    public function __construct(
        private RouterInterface $router,
        private Security $security,
    ) {
    }

    /**
     * @inheritDoc
     */
    public function handle(Request $request, AccessDeniedException $accessDeniedException): RedirectResponse
    {
        $user = $this->security->getUser();

        // Utilisateur non connecté
        if (!$user) {
            return new RedirectResponse($this->router->generate('app_login'));
        }

        // Utilisateur en reset
        if (in_array('ROLE_PASSWORD_RESET', $user->getRoles(), true)) {
            return new RedirectResponse($this->router->generate('app_change_password'));
        }

        // Utilisateur connecté mais pas autorisé
        return new RedirectResponse($this->router->generate('app_accueil'));
    }
}
