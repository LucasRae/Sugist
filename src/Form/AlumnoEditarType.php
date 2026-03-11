<?php

namespace App\Form;

use App\Entity\Alumno;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class AlumnoEditarType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $currentYear = (int) date('Y');
        $years = range($currentYear, $currentYear - 30);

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
            ->add('titulo_sec', TextType::class, [
                'required' => true,
                'label' => 'Título secundario',
                'attr' => ['placeholder' => 'Ingrese el título obtenido'],
            ])
            ->add('escuela_sec', TextType::class, [
                'required' => true,
                'label' => 'Escuela secundaria',
                'attr' => ['placeholder' => 'Ingrese el nombre de la escuela'],
            ])
            ->add('anio_egreso', ChoiceType::class, [
                'required' => true,
                'label' => 'Año de egreso',
                'choices' => array_combine($years, $years),
                'placeholder' => 'Seleccione un año',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Alumno::class,
        ]);
    }
}