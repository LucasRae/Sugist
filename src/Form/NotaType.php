<?php

namespace App\Form;

use App\Entity\Nota;
use App\Entity\Evaluacion;
use App\Entity\Cursada;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class NotaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // Opciones para la calificación: "-" para vacía, "A" para ausente, 1-10
        $calificaciones = ['-' => '', 'A' => 'A'];
        for ($i = 1; $i <= 10; $i++) {
            $calificaciones[(string)$i] = (string)$i;
        }

        $builder
            ->add('evaluacion', EntityType::class, [
                'class' => Evaluacion::class,
                'choice_label' => fn(Evaluacion $evaluacion) => (string) $evaluacion,
                'label' => 'Evaluación',
                'placeholder' => 'Seleccione una evaluación',
                'required' => true,
            ])
            ->add('cursada', EntityType::class, [
                'class' => Cursada::class,
                'choice_label' => fn(Cursada $cursada) => (string) $cursada,
                'label' => 'Cursada',
                'placeholder' => 'Seleccione una cursada',
                'required' => true,
            ])
            ->add('calificacion', ChoiceType::class, [
                'label' => 'Calificación',
                'choices' => $calificaciones,
                'required' => false,
                'placeholder' => '-',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Nota::class,
        ]);
    }
}
