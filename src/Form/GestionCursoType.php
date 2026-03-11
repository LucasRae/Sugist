<?php

namespace App\Form;

use App\Entity\Curso;
use App\Entity\Asignatura;
use App\Entity\Comision;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GestionCursoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Relación ManyToOne con Asignatura
            ->add('asignatura', EntityType::class, [
                'class' => Asignatura::class,
                'choice_label' => 'nombre',
                'placeholder' => 'Selecciona una asignatura',
                'required' => true,
            ])

            // Relación ManyToOne con Comision
            ->add('comision', EntityType::class, [
                'class' => Comision::class,
                'choice_label' => 'comision',
                'placeholder' => 'Selecciona una comisión',
                'required' => true,
            ])

            // Campo simple
            ->add('CUPOF')

            // Relación OneToMany con Horario
            ->add('horarios', CollectionType::class, [
                'entry_type' => HorarioType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false, // Importante para OneToMany
                'label' => 'Horarios',
                'prototype' => true,
            ])

            // Relación OneToMany con CursadaDocente
            ->add('cursadaDocentes', CollectionType::class, [
                'entry_type' => CursadaDocenteType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'label' => 'Docentes',
                'prototype' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Curso::class,
        ]);
    }
}
