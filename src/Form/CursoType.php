<?php

namespace App\Form;

use App\Entity\Curso;
use App\Entity\Asignatura;
use App\Entity\Comision;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CursoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $tecnicaturaId = $options['tecnicatura_id'] ?? null;
        $comisionId = $options['comision_id'] ?? null;

        $builder
            // 🔹 Asignatura — solo las que pertenecen a la tecnicatura y al mismo año que la comisión
            ->add('asignatura', EntityType::class, [
                'class' => Asignatura::class,
                'choice_label' => 'nombre',
                'placeholder' => 'Selecciona una asignatura',
                'required' => true,
                'query_builder' => function (EntityRepository $er) use ($tecnicaturaId, $comisionId) {
                    $qb = $er->createQueryBuilder('a');

                    if ($tecnicaturaId && $comisionId) {
                        // Coincidir tecnicatura y año con la comisión seleccionada
                        $qb->join(Comision::class, 'c', 'WITH', 'a.anio = c.anio')
                           ->where('a.tecnicatura = :tecId')
                           ->andWhere('c.id = :comId')
                           ->setParameter('tecId', $tecnicaturaId)
                           ->setParameter('comId', $comisionId);
                    } elseif ($tecnicaturaId) {
                        $qb->where('a.tecnicatura = :tecId')
                           ->setParameter('tecId', $tecnicaturaId);
                    }

                    return $qb->orderBy('a.nombre', 'ASC');
                },
            ])

            // 🔹 Comisión — se muestra como select, pero puede ocultarse en el modal
            ->add('comision', EntityType::class, [
                'class' => Comision::class,
                'choice_label' => 'comision',
                'placeholder' => 'Selecciona una comisión',
                'expanded' => false,
                'required' => true,
            ])

            // 🔹 Campo CUPOF (capacidad)
            ->add('CUPOF');
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Curso::class,
            'tecnicatura_id' => null,
            'comision_id' => null,
        ]);
    }
}
