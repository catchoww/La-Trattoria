<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;

class LoginSuccessHandler implements AuthenticationSuccessHandlerInterface
{
    public function __construct(private RouterInterface $router)
    {
    }

    /**
     * @inheritDoc
     */
    public function onAuthenticationSuccess(Request $request, TokenInterface $token): ?Response
    {
        $user = $token->getUser();

        // Si l'utilisateur doit changer son mot de passe
        if ($user->isPasswordReset()) {
            return new RedirectResponse($this->router->generate('app_change_password'));
        }

        // Si proprio panel admin
        if ($user->isAdmin()) {
            return new RedirectResponse($this->router->generate('admin'));
        }

        // Si employé espace employé
        if ($user->isEmployee()) {
            return new RedirectResponse($this->router->generate('employee_dashboard'));
        }

        // Sinon accueil
        return new RedirectResponse($this->router->generate('app_accueil'));
    }

}
