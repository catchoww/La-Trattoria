<?php

namespace App\Controller\Admin;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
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
}
