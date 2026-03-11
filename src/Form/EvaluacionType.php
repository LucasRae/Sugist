<?php

namespace App\Form;

use App\Entity\Evaluacion;
use App\Entity\Curso;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Doctrine\ORM\EntityRepository;

class EvaluacionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $curso = $options['curso']; // se inyecta desde el controlador

        $builder
            ->add('descripcion', TextType::class, [
                'label' => 'Descripción',
                'required' => true,
            ])
            ->add('fecha', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'Fecha y hora de evaluación',
                'required' => true,
            ])
            ->add('curso', EntityType::class, [
                'class' => Curso::class,
                'choice_label' => fn($curso) => (string)$curso,
                'label' => false,
                'required' => true,
                'attr' => ['style' => 'display:none'],
                'disabled' => false,
            ])
            ->add('tipo', ChoiceType::class, [
                'choices' => [
                    'Parcial' => 'parcial',
                    'Trabajo Práctico' => 'trabajo_practico',
                    'Recuperatorio' => 'recuperatorio',
                ],
                'label' => 'Tipo de Evaluación',
                'expanded' => true,   // radios
                'multiple' => false,
                'required' => true,
            ])
            ->add('cuatrimestre', ChoiceType::class, [
                'choices' => [
                    '1er Cuatrimestre' => '1er',
                    '2do Cuatrimestre' => '2do',
                ],
                'label' => 'Cuatrimestre',
                'placeholder' => null,
                'required' => false,
            ])
            ->add('recuperatorio', EntityType::class, [
                'class' => Evaluacion::class,
                'choice_label' => fn(Evaluacion $eval) => $eval->getDescripcion().' ('.$eval->getFecha()->format('d/m/Y').')',
                'label' => 'Recuperatorio de',
                'placeholder' => 'Seleccione una evaluación',
                'required' => false,
                // NO poner display:none ni disabled aquí
                'query_builder' => function (EntityRepository $er) use ($curso) {
                    return $er->createQueryBuilder('e')
                        ->where('e.curso = :curso')
                        ->andWhere('e.tipo != :recuperatorio')
                        ->setParameter('curso', $curso)
                        ->setParameter('recuperatorio', 'recuperatorio')
                        ->orderBy('e.fecha', 'ASC');
                },
            ]);

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Evaluacion::class,
            'curso' => null, // opción personalizada que se pasa desde el controlador
        ]);
    }
}