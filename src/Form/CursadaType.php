<?php

namespace App\Form;

use App\Entity\Alumno;
use App\Entity\Cursada;
use App\Entity\Modalidad;
use App\Entity\Curso;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CursadaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $tecnicatura = $options['tecnicatura'] ?? null;
        $curso = $options['curso'] ?? null;

        $builder
            ->add('condicion', ChoiceType::class, [
                'choices' => [
                    'Regular' => 'regular',
                    'Libre' => 'libre',
                    'Oyente' => 'oyente',
                    'Itinerante' => 'itinerante',
                ],
                'label' => 'Condición',
            ])
            ->add('estado', ChoiceType::class, [
                'choices' => [
                    'Cursando' => 'cursando',
                    'Aprobado - Final' => 'aprobado-final',
                    'Aprobado - Promoción' => 'aprobado-promocion',
                    'Desaprobado' => 'desaprobado',
                ],
                'label' => 'Estado',
                'data' => 'cursando', // valor por defecto
            ])
            ->add('alumno', EntityType::class, [
                'class' => Alumno::class,
                'choice_label' => 'nombre', // o como quieras mostrar
                'label' => 'Alumno',
            ])
            ->add('modalidad', EntityType::class, [
                'class' => Modalidad::class,
                'placeholder' => 'Seleccione una modalidad',
                'label' => 'Modalidad',
            ])
            ->add('curso', EntityType::class, [
                'class' => Curso::class,
                'choice_label' => 'id',
                'data' => $curso,
                'mapped' => true,
                'label' => false,
                'attr' => ['style' => 'display:none;'], // oculto para que no se edite
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Cursada::class,
            'tecnicatura' => null,
            'curso' => null,
        ]);
    }
}
