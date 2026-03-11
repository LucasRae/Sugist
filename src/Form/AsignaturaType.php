<?php

namespace App\Form;

use App\Entity\Asignatura;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class AsignaturaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre')
            ->add('anio')
            ->add('programa')
            ->add('cant_mod')
            ->add('duracion', ChoiceType::class, [
                'choices' => [
                    'Anual' => 'Anual',
                    '1er Cuatrimestre' => '1er Cuatrimestre',
                    '2do Cuatrimestre' => '2do Cuatrimestre',
                ],
                'expanded' => false,
                'multiple' => false,
                'label' => 'Duracion',
            ])
            ->add('regimen', ChoiceType::class, [
                'choices' => [
                    'Promocionable' => 'promocionable',
                    'Final' => 'final',
                ],
                'expanded' => false,
                'multiple' => false,
                'label' => 'Régimen',
            ])
            ->add('tecnicatura')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Asignatura::class,
        ]);
    }
}
