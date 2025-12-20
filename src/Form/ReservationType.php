<?php

namespace App\Form;

use App\Entity\Reservation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReservationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lastname')
            ->add('firstname')
            ->add('email', EmailType::class)
            ->add('phone')
            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'When do you wish to come :',
            ])
            ->add('time', TimeType::class, [
                'widget' => 'choice',
                'hours' => [12, 13, 14, 19, 20, 21, 22],
                'with_minutes' => false,
                'label' => 'What time do you want to reserve :',
            ])
            ->add('nbPersons', IntegerType::class, [
                'attr' => ['min' => 1, 'max' => 20],
                'label' => 'Number of persons :',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reservation::class,
        ]);
    }
}
