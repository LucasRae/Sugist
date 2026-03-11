<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Alumno;
use App\Entity\Carreras;
use App\Repository\CursoRepository;
use App\Repository\CarrerasRepository;
use App\Repository\AlumnoRepository;
use App\Repository\CursadaRepository;
use App\Entity\Cursada;
use App\Entity\Nota;
use App\Form\CursadaType;
use App\Entity\InscripcionFinal;
use App\Form\InscripcionFinalType;
use App\Repository\InscripcionFinalRepository;
use App\Repository\UserRepository;
use App\Repository\TecnicaturaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class VistasestudianteController extends AbstractController
{
    #[Route('/vistasestudiante', name: 'app_vistasestudiante')]
    public function index(
        CursoRepository $cursoRepository,
        CarrerasRepository $carrerasRepository,
        TecnicaturaRepository $tecnicaturaRepository,
        AlumnoRepository $alumnoRepository,
        CursadaRepository $cursadaRepository,
        Request $request
    ): Response {
        $session = $request->getSession();
        $session->remove('tecId');
        $session->remove('comId');

        /** @var User|null $user */
        $user = $this->getUser();

        $alumno = null;
        $alumnoId = null;
        $tecnicaturaId = null;
        $estudianteNombre = null;
        $carreraNombre = null;
        $cursadas = [];
        $carreras = [];

        if ($user) {
            $persona = $user->getPersona();
            if ($persona) {
                $estudianteNombre = $persona->getNombre() . ' ' . $persona->getApellido();
            }

            if ($this->isGranted('ROLE_SUPER_ADMIN') || $this->isGranted('ROLE_ADMIN')) {
                $carreras = $carrerasRepository->findAll();
            } elseif ($this->isGranted('ROLE_ESTUDIANTE')) {
                if ($persona) {
                    $alumno = $alumnoRepository->findOneBy(['persona' => $persona]);
                    if ($alumno) {
                        $alumnoId = $alumno->getId();
                        $cursadas = $cursadaRepository->findBy(['alumno' => $alumno]);
                        $carreras = $carrerasRepository->findBy(['estudiante_id' => $alumno]);
                    }
                }
            }
        }

        return $this->render('vistasestudiante/index.html.twig', [
            'carreras' => $carreras ?? [],
            'cursos' => $cursoRepository->findAll(),
            'alumnoId' => $alumnoId,
            'tecnicaturaId' => $tecnicaturaId,
            'estudianteNombre' => $estudianteNombre,
            'carreraNombre' => $carreraNombre,
            'alumno' => $alumno,
            'cursadas' => $cursadas ?? [],
            'tecnicaturas' => $tecnicaturaRepository->findAll(),
            'resultados' => [], // evitar error Twig
        ]);

    }

 #[Route('/buscar-estudiante', name: 'buscar_estudiante', methods: ['GET'])]
public function buscarEstudiante(
    Request $request,
    EntityManagerInterface $em,
    CarrerasRepository $carrerasRepository,
    TecnicaturaRepository $tecnicaturaRepository // <-- inyectamos acá
): Response {
    $busqueda = trim($request->query->get('busqueda', ''));
    $resultados = [];

    if ($busqueda) {
        $qb = $em->createQueryBuilder();
        $qb->select('a', 'p')
            ->from('App\Entity\Alumno', 'a')
            ->join('a.persona', 'p');

        $conditions = [];
        if ($busqueda) {
            $conditions[] = $qb->expr()->like('LOWER(p.nombre)', ':busqueda');
            $conditions[] = $qb->expr()->like('LOWER(p.apellido)', ':busqueda');
            $conditions[] = $qb->expr()->like('p.dni_pasaporte', ':busqueda');
            $qb->setParameter('busqueda', '%' . strtolower($busqueda) . '%');
        }

        if ($conditions) {
            $qb->where(call_user_func_array([$qb->expr(), 'orX'], $conditions));
        }

        $alumnos = $qb->getQuery()->getResult();

        foreach ($alumnos as $alumno) {
            $carreras = $carrerasRepository->findBy(['estudiante_id' => $alumno]);
            $resultados[] = [
                'alumno' => $alumno,
                'carreras' => $carreras
            ];
        }
    }

   return $this->render('vistasestudiante/index.html.twig', [
    'resultados' => $resultados,
    'carreras' => [], // para que Twig no rompa
    'tecnicaturas' => $tecnicaturaRepository->findAll(),
]);

}


#[Route('/buscar_estudiantes_filtros', name: 'buscar_estudiantes_filtros', methods: ['GET'])]
public function buscarEstudiantesFiltros(
    Request $request,
    CarrerasRepository $carrerasRepository
): JsonResponse {
    $tecnicaturaId = $request->query->get('tecnicatura');
    $anioInicio = $request->query->get('anioInicio');
    $anioFin = $request->query->get('anioFin');

    // Filtrado inicial por tecnicatura si viene
    $criteria = [];
    if ($tecnicaturaId) {
        $criteria['tecnicatura_id'] = $tecnicaturaId;
    }

    $carreras = $carrerasRepository->findBy($criteria);
    $data = [];

    foreach ($carreras as $carrera) {
        $inicio = $carrera->getInicio()?->format('Y');
        $fin = $carrera->getFin()?->format('Y');

        // Filtrado opcional por años
        if ($anioInicio && $inicio !== $anioInicio) {
            continue;
        }
        if ($anioFin && $fin !== $anioFin) {
            continue;
        }

        $alumno = $carrera->getEstudianteId();
        $persona = $alumno?->getPersona();

        $data[] = [
            'id' => $carrera->getId(),
            'estudiante' => $persona ? $persona->getNombre() . ' ' . $persona->getApellido() : 'Sin datos',
            'tecnicatura' => $carrera->getTecnicaturaId()?->getNombre() ?? 'Sin tecnicatura',
            'estado' => $carrera->isEstado() ? 'Terminado' : 'Cursando',
            'inicio' => $inicio,
            'fin' => $carrera->getFin()?->format('d/m/Y'),
        ];
    }

    return new JsonResponse(['carreras' => $data]);
}

    #[Route('/miscursos/{Id}/{tecnicaturaId}', name: 'cursos_disponibles')]
    public function cursosDisponiblesAction(Request $request, $Id, $tecnicaturaId)
    {
        // Obtener el ID desde los atributos de la solicitud
        $id = $request->attributes->get('Id', null);
        $tecnicaturaId = $request->attributes->get('tecnicaturaId', null);
        
        // Buscar el alumno usando el ID proporcionado
        $alumno = $this->getDoctrine()->getRepository(Alumno::class)->find($id);
        
        if (!$alumno) {
            throw $this->createNotFoundException('Alumno no encontrado');
        }
        
        // Buscar la tecnicatura usando el ID proporcionado
        $tecnicatura = $this->getDoctrine()->getRepository(Tecnicatura::class)->find($tecnicaturaId);

        if (!$tecnicatura) {
            throw $this->createNotFoundException('Tecnicatura no encontrada');
        }

        // Buscar los cursos que pertenecen a la tecnicatura del alumno
        $cursos = $this->getDoctrine()->getRepository(Curso::class)->createQueryBuilder('c')
            ->innerJoin('c.comision', 'comision')
            ->innerJoin('comision.tecnicatura', 'tecnicatura')
            ->where('tecnicatura.id = :tecnicaturaId')
            ->setParameter('tecnicaturaId', $tecnicaturaId)
            ->getQuery()
            ->getResult();
        
        return $this->render('/vistasestudiante/modal_cursos_disponibles.html.twig', [
            'cursos' => $cursos,
            'id' => $id, 
            'alumno' => $alumno, // Pasar el objeto Alumno a la vista si es necesario
        ]);
    }


    #[Route('/MiCursada/{tecnicatura_id?}/MiComision/{comision_id?}', name: 'crear_MiCursada', methods: ['GET', 'POST'])]
    public function createCursada(Request $request, CursadaRepository $cursadaRepository): Response
    {
        $tecnicatura_id = $request->attributes->get('tecnicatura_id', null);
        $comision_id = $request->attributes->get('comision_id', null);

        $session = $request->getSession();
        if ($tecnicatura_id !== null) {
            $session->set('tecId', $tecnicatura_id);
        }
        if ($comision_id !== null) {
            $session->set('comId', $comision_id);
        }

        $tecId = $session->get('tecId', null);
        $comId = $session->get('comId', null);

        $cursada = new Cursada();
        $form = $this->createForm(CursadaType::class, $cursada);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Crear una nueva instancia de Nota
            $nota = new Nota();
            // Asignar valores iniciales a la Nota si es necesario
            $nota->setParcial(''); 
            $nota->setRecuperatorio1('');
            $nota->setParcial2('');
            $nota->setRecuperatorio2('');

            // Asignar la nota creada a la cursada
            $cursada->setNotaId($nota);

            // Guardar la cursada (y la nota asociada debido a la relación en cascada)
            $cursadaRepository->save($cursada, true);

            return $this->redirectToRoute('app_vistasestudiante');
        }

        if ($request->isXmlHttpRequest()) {
            return $this->render('vistasestudiante/create_form_cursada.html.twig', [
                'cursada' => $cursada,
                'form' => $form->createView(),
                'tecId' => $tecId,
                'comId' => $comId,
            ]);
        }

        return $this->renderForm('vistasestudiante/create_form_cursada.html.twig', [
            'cursada' => $cursada,
            'form' => $form,
            'tecId' => $tecId,
            'comId' => $comId,
        ]);
    }

    #[Route('/clave/{id}/edit', name: 'editar_usuario', methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id, UserRepository $userRepository, EntityManagerInterface $entityManager, UserPasswordEncoderInterface $passwordEncoder): Response
    {
        $user = $userRepository->find($id);
    
        if (!$user) {
            throw $this->createNotFoundException('No user found for id '.$id);
        }
    
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword(
                $passwordEncoder->encodePassword(
                    $user,
                    $form->get('password')->getData()
                )
            );
            $entityManager->flush();
            return $this->redirectToRoute('app_vistasestudiante', [], Response::HTTP_SEE_OTHER);
        }
    
        return $this->renderForm('vistasestudiante/editar_usuario.html.twig', [
            'user' => $user,
            'form' => $form,
            'id' => $id,
        ]);
    } 


    #[Route('/new', name: 'nuevo_final', methods: ['GET', 'POST'])]
    public function new(Request $request, InscripcionFinalRepository $inscripcionFinalRepository): Response
    {
        $inscripcionFinal = new InscripcionFinal();
        $form = $this->createForm(InscripcionFinalType::class, $inscripcionFinal);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $inscripcionFinalRepository->save($inscripcionFinal, true);

            return $this->redirectToRoute('app_vistasestudiante', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('vistasestudiante/create_form_final.html.twig', [
            'inscripcion_final' => $inscripcionFinal,
            'form' => $form,
        ]);
    }




} 
