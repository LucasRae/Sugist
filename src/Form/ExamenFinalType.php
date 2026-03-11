<?php
namespace App\Form;

use App\Entity\ExamenFinal;
use App\Entity\Curso;
use App\Entity\Docente;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Doctrine\ORM\EntityRepository;

class ExamenFinalType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $cursoPreseleccionado = $options['curso_preseleccionado'] ?? false;

        // Si el curso viene preseleccionado, usar HiddenType
        if ($cursoPreseleccionado) {
            $builder->add('curso', HiddenType::class);
        } else {
            // Si no, mostrar el select normal
            $builder->add('curso', EntityType::class, [
                'class' => Curso::class,
                'choice_label' => fn(Curso $curso) => (string) $curso,
                'placeholder' => 'Seleccione un curso',
                'label' => 'Curso',
                'required' => true,
            ]);
        }

        $builder
            ->add('fecha', DateTimeType::class, [
                'label' => 'Fecha y hora',
                'widget' => 'single_text',
                'required' => true,
            ])
            ->add('presidente', EntityType::class, [
                'class' => Docente::class,
                'choice_label' => fn(Docente $docente) => (string) $docente,
                'placeholder' => 'Seleccione...',
                'label' => 'Presidente de Mesa',
                'required' => true,
            ])
            ->add('vocal1', EntityType::class, [
                'class' => Docente::class,
                'choice_label' => fn(Docente $docente) => (string) $docente,
                'placeholder' => 'Seleccione...',
                'label' => 'Primer Vocal',
                'required' => false,
            ])
            ->add('vocal2', EntityType::class, [
                'class' => Docente::class,
                'choice_label' => fn(Docente $docente) => (string) $docente,
                'placeholder' => 'Seleccione...',
                'label' => 'Segundo Vocal',
                'required' => false,
            ])
            ->add('modalidadMesa', TextType::class, [
                'label' => 'Modalidad de Mesa',
                'required' => true,
            ])
            ->add('condicion', TextType::class, [
                'label' => 'Condición',
                'required' => true,
            ])
            ->add('folio', TextType::class, [
                'label' => 'Folio',
                'required' => true,
            ])
            ->add('tomo', TextType::class, [
                'label' => 'Tomo',
                'required' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ExamenFinal::class,
            'curso_preseleccionado' => false,
        ]);
    }
}