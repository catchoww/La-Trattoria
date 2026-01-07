<?php

namespace App\Security;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\RouterInterface;

class ForcePasswordResetSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private Security $security,
        private RouterInterface $router,
    ) {
    }

    public function onKernelController(ControllerEvent $event): void
    {
        $user = $this->security->getUser();

        // Pas connecté
        if (!$user) {
            return;
        }

        // Pas en reset
        if (!in_array('ROLE_PASSWORD_RESET', $user->getRoles(), true)) {
            return;
        }

        $request = $event->getRequest();
        $currentRoute = $request->attributes->get('_route');

        // Redirige vers la page si en reset
        if ('app_change_password' !== $currentRoute) {
            $event->setController(function () {
                return new RedirectResponse(
                    $this->router->generate('app_change_password')
                );
            });
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::CONTROLLER => 'onKernelController',
        ];
    }
}
