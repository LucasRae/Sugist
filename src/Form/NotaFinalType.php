<?php

namespace App\Form;

use App\Entity\ExamenAlumno;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;

class NotaFinalType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
             ->add('nota', IntegerType::class, [
                'label' => 'Nota',
                'required' => true,
                'attr' => [
                    'pattern' => '^(10(\.0)?|[1-9](\.\d)?)$',
                    'title' => 'Ingrese una nota entre 1 y 10 (puede tener decimal)',
                    'placeholder' => 'Ej: 8.5, 10',
                    'maxlength' => 4,
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'La nota es obligatoria'
                    ]),
                    new Regex([
                        'pattern' => '/^(10(\.0)?|[1-9](\.\d)?)$/',
                        'message' => 'La nota debe ser un número entre 1 y 10 (con decimal opcional)'
                    ])
                ],
                'help' => 'Valores válidos: 1-10, decimales permitidos (ej: 8.5)'
            ])
            ->add('condicion', ChoiceType::class, [
                'label' => 'Condición',
                'required' => true,
                'placeholder' => 'Seleccione la condición del Estudiante',
                'choices' => [
                    'P' => 'p',
                    'A' => 'A',
                    'Promoción' => 'Promocion'
                ],
                'attr' => [
                    'class' => 'form-control'
                ],
                'help' => 'Condición del alumno en el examen'
            ]);
        }
       

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ExamenAlumno::class,
            'attr' => [
                'novalidate' => false,
                'class' => 'form-nota-final'
            ]
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'nota_final';
    }
}