<?php

namespace App\Form;

use App\Entity\ClaseHorario;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ClaseHorarioType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fecha')
            ->add('hora_inicio_custom')
            ->add('hora_fin_custom')
            ->add('tipo')
            ->add('observacion')
            ->add('curso')
            ->add('modalidad')
            ->add('horario')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ClaseHorario::class,
            'csrf_protection' => false, // desactivar CSRF , ni idea que es estom es algo de token
        ]);
    }
}
