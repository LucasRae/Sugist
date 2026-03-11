<?php

namespace App\Form;

use App\Entity\Docente;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class DocenteEditarType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nombre', TextType::class, [
                'label' => 'Nombre',
                'property_path' => 'persona.nombre',
                'required' => true,
                'attr' => ['placeholder' => 'Ingrese el nombre'],
            ])
            ->add('apellido', TextType::class, [
                'label' => 'Apellido',
                'property_path' => 'persona.apellido',
                'required' => true,
                'attr' => ['placeholder' => 'Ingrese el apellido'],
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