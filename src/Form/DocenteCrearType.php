<?php

namespace App\Form;

use App\Entity\Docente;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class DocenteCrearType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('persona', null, [
                'label' => 'Persona',
                'attr' => ['id' => 'docente_persona'], // ← ID que usa tu JS
                'placeholder' => '', // ← Opción en blanco
            ])
            ->add('foja', TextType::class, [
                'required' => true,
                'label' => 'Foja',
                'attr' => ['placeholder' => 'Ingrese la foja'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Docente::class,
        ]);
    }
}