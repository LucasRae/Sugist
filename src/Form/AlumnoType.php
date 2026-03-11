<?php

namespace App\Form;

use App\Entity\Alumno;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;

class AlumnoType extends AbstractType
{
   // src/Form/AlumnoType.php
public function buildForm(FormBuilderInterface $builder, array $options): void
{
    $currentYear = (int) date('Y');
    $years = range($currentYear, $currentYear - 30);

    $builder
        ->add('persona') // ← Esto renderiza un select de Personas existentes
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