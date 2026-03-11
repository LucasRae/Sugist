<?php

namespace App\Form;

use App\Entity\Revista;
use App\Entity\Asignatura;
use App\Entity\Docente;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RevistaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('descripcion', TextType::class, [
                'label' => 'Descripción',
                'attr' => [
                    'placeholder' => 'Ej: Titular, Suplente, Interino...',
                ],
            ])
            ->add('toma', DateType::class, [
                'label' => 'Fecha de toma',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('cese', DateType::class, [
                'label' => 'Fecha de cese',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('asignatura', EntityType::class, [
                'class' => Asignatura::class,
                'choice_label' => 'nombre',
                'label' => 'Asignatura',
                'placeholder' => 'Seleccionar asignatura',
                'required' => true,
            ])
            ->add('docente', EntityType::class, [
                'class' => Docente::class,
                'choice_label' => function (Docente $docente) {
                    return $docente->getPersona()
                        ? $docente->getPersona()->getApellido() . ', ' . $docente->getPersona()->getNombre()
                        : 'Docente sin persona vinculada';
                },
                'label' => 'Docente',
                'placeholder' => 'Seleccionar docente',
                'required' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Revista::class,
        ]);
    }
}
