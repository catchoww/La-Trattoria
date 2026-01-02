<?php

namespace App\Controller\Admin;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserCrudController extends AbstractCrudController
{
    private UserPasswordHasherInterface $passwordHasher;
    private RequestStack $requestStack;

    public function __construct(UserPasswordHasherInterface $passwordHasher, RequestStack $requestStack)
    {
        $this->passwordHasher = $passwordHasher;
        $this->requestStack = $requestStack;
    }

    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('employé')
            ->setEntityLabelInPlural('employés')
            ->setPageTitle('index', 'Gestion des employés')
            ->setPageTitle('new', 'Créer un employé')
            ->setPageTitle('edit', 'Modifier un employé');
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),

            EmailField::new('email', 'Adresse email'),

            TextField::new('firstname', 'Prénom'),
            TextField::new('lastname', 'Nom'),

            TextField::new('password', 'Mot de passe')
                ->onlyOnForms()
                ->setFormType(PasswordType::class)
                ->setRequired(false)
                ->setFormTypeOption('mapped', false)
                ->setEmptyData('')
                ->setFormTypeOption('attr', [
                    'autocomplete' => 'new-password',
                ]),
        ];
    }

    /**
     * Factorisation du hachage du mot de passe.
     */
    private function setUserPassword(User $user): void
    {
        $request = $this->requestStack->getCurrentRequest();
        $formData = $request->get('User');

        if (!empty($formData['password'])) {
            $hashed = $this->passwordHasher->hashPassword($user, $formData['password']);
            $user->setPassword($hashed);
        }
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof User) {
            $this->setUserPassword($entityInstance);

            $entityInstance->setRoles(['ROLE_PASSWORD_RESET']);
        }

        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof User) {
            $oldPassword = $entityInstance->getPassword();

            $this->setUserPassword($entityInstance);

            if ($entityInstance->getPassword() !== $oldPassword) {
                $entityInstance->setRoles(['ROLE_PASSWORD_RESET']);
            }
        }

        parent::updateEntity($entityManager, $entityInstance);
    }

    // Bouton reset mot de passe dans modifier un employé
    public function configureActions(Actions $actions): Actions
    {
        $resetPassword = Action::new('resetPassword', 'Forcer reset mot de passe')
            ->linkToCrudAction('resetPasswordAction')
            ->setCssClass('btn btn-warning');

        return $actions
            ->add(Crud::PAGE_EDIT, $resetPassword);
    }

    public function resetPasswordAction(
        AdminUrlGenerator $adminUrlGenerator,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher,
    ): RedirectResponse {
        $id = $this->requestStack->getCurrentRequest()->query->get('entityId');
        $user = $em->getRepository(User::class)->find($id);

        if (!$user) {
            $this->addFlash('danger', 'Utilisateur introuvable.');

            return $this->redirect($adminUrlGenerator->setAction('index')->generateUrl());
        }

        // Génère un mot de passe aléatoire de 8 caractères hexa(0-9, a-f)
        $tempPassword = bin2hex(random_bytes(4));

        $hashed = $passwordHasher->hashPassword($user, $tempPassword);
        $user->setPassword($hashed);

        if (null === $user->getPreviousRole()) {
            $currentRoles = $user->getRoles();

            if (!empty($currentRoles)) {
                $user->setPreviousRole($currentRoles[0]);
            } else {
                $user->setPreviousRole('ROLE_USER');
            }
        }

        $user->setRoles(['ROLE_PASSWORD_RESET']);
        $em->flush();

        $this->addFlash('success', 'Le mot de passe temporaire est : '.$tempPassword);

        return $this->redirect(
            $adminUrlGenerator->setAction('edit')->setEntityId($id)->generateUrl()
        );
    }
}
