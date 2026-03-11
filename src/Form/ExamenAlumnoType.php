<?php

namespace App\Form;

use App\Entity\ExamenAlumno;
use App\Entity\Cursada;
use App\Entity\ExamenFinal;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

class ExamenAlumnoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nota', TextType::class, [
                'label' => 'Nota',
                'required' => true,
                'attr' => [
                    'pattern' => '^(10(\.0)?|[1-9](\.\d)?|[Aa])$',
                    'title' => 'Ingrese una nota entre 1 y 10 (puede tener decimal) o "A" para ausencia',
                    'placeholder' => 'Ej: 8.5, 10, A',
                    'maxlength' => 4
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'La nota es obligatoria'
                    ]),
                    new Regex([
                        'pattern' => '/^(10(\.0)?|[1-9](\.\d)?|[Aa])$/',
                        'message' => 'La nota debe ser un número entre 1 y 10 (con decimal opcional) o "A" para ausencia'
                    ])
                ],
                'help' => 'Valores válidos: 1-10, decimales permitidos (ej: 8.5), o "A" para ausencia'
            ])
            
            ->add('examenFinal_id', EntityType::class, [
                'class' => ExamenFinal::class,
                'choice_label' => function ($examenFinal) {
                    $curso = $examenFinal->getCurso();
                    $asignatura = $curso ? $curso->getAsignatura() : null;
                    $tecnicatura = $asignatura ? $asignatura->getTecnicatura() : null;
                    $fecha = $examenFinal->getFecha() ? $examenFinal->getFecha()->format('d/m/Y H:i') : 'Sin fecha';
                    
                    return sprintf('%s - %s (%s)', 
                        $tecnicatura ? $tecnicatura->getNombre() : 'Sin tecnicatura',
                        $asignatura ? $asignatura->getNombre() : 'Sin asignatura',
                        $fecha
                    );
                },
                'choice_attr' => function ($examenFinal) {
                    return [
                        'data-tomo' => $examenFinal->getTomo(),
                        'data-folio' => $examenFinal->getFolio(),
                        'data-fecha' => $examenFinal->getFecha() ? $examenFinal->getFecha()->format('Y-m-d H:i') : '',
                    ];
                },
                'label' => 'Mesa de Examen',
                'placeholder' => 'Seleccione una mesa de examen',
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => 'Debe seleccionar una mesa de examen'
                    ])
                ],
                'help' => 'Seleccione la mesa de examen correspondiente'
            ])

            ->add('cursada', EntityType::class, [
                'class' => Cursada::class,
                'choice_label' => function ($cursada) {
                    $alumno = $cursada->getAlumno();
                    $curso = $cursada->getCurso();
                    $asignatura = $curso ? $curso->getAsignatura() : null;
                    
                    return sprintf('%s %s - %s (%s)', 
                        $alumno ? $alumno->getPersona()->getNombre() : '',
                        $alumno ? $alumno->getPersona()->getApellido() : '',
                        $asignatura ? $asignatura->getNombre() : 'Sin asignatura',
                        ucfirst($cursada->getCondicion())
                    );
                },
                'choice_attr' => function ($cursada) {
                    return [
                        'data-condicion' => $cursada->getCondicion(),
                        'data-alumno' => $cursada->getAlumno() ? $cursada->getAlumno()->getId() : '',
                    ];
                },
                'label' => 'Cursada del Alumno',
                'placeholder' => 'Seleccione la cursada',
                'required' => true,
                'constraints' => [
                    new NotBlank([
                        'message' => 'Debe seleccionar una cursada'
                    ])
                ],
                'help' => 'Seleccione la cursada del alumno'
            ])
            
            ->add('fechaInscripcion', DateTimeType::class, [
                'label' => 'Fecha de Inscripción',
                'widget' => 'single_text',
                'html5' => true,
                'required' => true,
                'data' => new \DateTime(), // Fecha actual por defecto
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'La fecha de inscripción es obligatoria'
                    ])
                ],
                'help' => 'Fecha y hora de inscripción al examen'
            ])
            
            // Campos virtuales (no mapeados) para tomo y folio
            ->add('tomo', TextType::class, [
                'mapped' => false,
                'label' => 'Tomo',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Número de tomo',
                    'class' => 'form-control'
                ],
                'help' => 'Número de tomo del libro de actas'
            ])
            
            ->add('folio', TextType::class, [
                'mapped' => false,
                'label' => 'Folio',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Número de folio',
                    'class' => 'form-control'
                ],
                'help' => 'Número de folio en el tomo'
            ])

            // Botones de acción
            ->add('guardar', SubmitType::class, [
                'label' => 'Guardar Examen',
                'attr' => [
                    'class' => 'btn btn-success btn-lg'
                ]
            ])
            
            ->add('guardar_y_nuevo', SubmitType::class, [
                'label' => 'Guardar y Crear Otro',
                'attr' => [
                    'class' => 'btn btn-primary'
                ]
            ]);

        // Event listener para poblar campos automáticamente
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) {
            $examenAlumno = $event->getData();
            $form = $event->getForm();

            if ($examenAlumno && $examenAlumno->getExamenFinalId()) {
                $examenFinal = $examenAlumno->getExamenFinalId();
                
                // Pre-llenar tomo y folio desde el examen final
                $form->get('tomo')->setData($examenFinal->getTomo());
                $form->get('folio')->setData($examenFinal->getFolio());
            }
        });

        // Event listener para manejar el envío
        $builder->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event) {
            $examenAlumno = $event->getData();
            $form = $event->getForm();

            // Si hay datos de tomo y folio, actualizar el examen final
            $tomo = $form->get('tomo')->getData();
            $folio = $form->get('folio')->getData();

            if ($examenAlumno && $examenAlumno->getExamenFinalId() && ($tomo || $folio)) {
                $examenFinal = $examenAlumno->getExamenFinalId();
                if ($tomo) {
                    $examenFinal->setTomo($tomo);
                }
                if ($folio) {
                    $examenFinal->setFolio($folio);
                }
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ExamenAlumno::class,
            'attr' => [
                'novalidate' => false, // Habilitar validación HTML5
                'class' => 'form-examen-alumno'
            ]
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'examen_alumno';
    }
}