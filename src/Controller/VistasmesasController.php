<?php

namespace App\Controller;

use App\Entity\Alumno;
use App\Entity\Nota;
use App\Form\NotaType;
use App\Repository\NotaRepository;
use App\Entity\Asignatura;
use App\Form\AsignaturaType;
use App\Repository\AsignaturaRepository;
use App\Entity\Tecnicatura;
use App\Form\TecnicaturaType;
use App\Repository\TecnicaturaRepository;
use App\Entity\Comision;
use App\Form\ComisionType;
use App\Repository\ComisionRepository;
use App\Entity\Cursada;
use App\Form\CursadaType;
use App\Repository\CursadaRepository;
use App\Entity\Curso;
use App\Form\CursoType;
use App\Entity\Horario;
use App\Form\HorarioType;
use App\Repository\HorarioRepository;
use App\Repository\CursoRepository;
use App\Entity\CursadaDocente;
use App\Form\CursadaDocenteType;
use App\Repository\CursadaDocenteRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\ExamenAlumno;
use App\Entity\ExamenFinal;
use App\Form\ExamenAlumnoType;
use App\Form\ExamenFinalType;
use App\Form\NotaFinalType;
use App\Repository\ExamenAlumnoRepository;
use App\Repository\ExamenFinalRepository;
use App\Repository\DocenteRepository;
use Symfony\Component\Routing\RouterInterface;

class VistasmesasController extends AbstractController
{
    #[Route('/vistasmesas', name: 'app_vistasmesas')]
    public function index(
        CursadaDocenteRepository $cursadaDocenteRepository, 
        CursoRepository $cursoRepository, 
        CursadaRepository $cursadaRepository, 
        ComisionRepository $comisionRepository, 
        ExamenFinalRepository $examenFinalRepository,
        ExamenAlumnoRepository $examenAlumnoRepository,
        TecnicaturaRepository $tecnicaturaRepository, 
        AsignaturaRepository $asignaturaRepository, 
        Request $request
    ): Response {
        $cicloLectivo = $request->query->get('cicloLectivo', date('Y'));
        $cursos = $cicloLectivo
            ? $cursoRepository->findByCicloLectivo($cicloLectivo)
            : $cursoRepository->findAll();

        return $this->render('vistasmesas/index.html.twig', [
            'tecnicaturas' => $tecnicaturaRepository->findAll(),
            'asignaturas' => $asignaturaRepository->findAll(),
            'comisiones' => $comisionRepository->findAll(),
            'examen_finals' => $examenFinalRepository->findAll(),
            'examen_alumnos' => $examenAlumnoRepository->findAll(),
            'cursadas' => $cursadaRepository->findAll(),
            'cursos' => $cursos,
            'cursada_docentes' => $cursadaDocenteRepository->findAll(),
            'cicloLectivo' => $cicloLectivo,
        ]);
    }

#[Route('/mesa', name: 'crear_mesa_form')]
public function crearMesaForm(
    Request $request,
    CursoRepository $cursoRepo,
    DocenteRepository $docenteRepo,
    EntityManagerInterface $em
): Response {
    $mesa = new ExamenFinal();
    $cursoId = $request->query->get('curso_id');
    $asignaturaNombre = null;
    $docenteActivo = null;
    $cursoPreseleccionado = false;
    
    if ($cursoId) {
        $curso = $cursoRepo->find($cursoId);
        if ($curso) {
            $mesa->setCurso($curso);
            $cursoPreseleccionado = true; // Marcar que el curso está preseleccionado
            
            if ($curso->getAsignatura()) {
                $asignaturaNombre = $curso->getAsignatura()->getNombre();
            }
            
            foreach ($curso->getCursadaDocentes() as $cursada) {
                if (!$cursada->isLicencia() && $cursada->getRevista()) {
                    $docenteActivo = $cursada->getRevista()->getDocente();
                    if ($docenteActivo) {
                        $mesa->setPresidente($docenteActivo);
                        break;
                    }
                }
            }
        }
    }
    
    // Pasar la opción al formulario
    $form = $this->createForm(ExamenFinalType::class, $mesa, [
        'curso_preseleccionado' => $cursoPreseleccionado
    ]);
    
    $form->handleRequest($request);
    
    if ($form->isSubmitted() && $form->isValid()) {
        if ($docenteActivo && $mesa->getPresidente()->getId() !== $docenteActivo->getId()) {
            return $this->json([
                'success' => false,
                'errors' => ['El presidente debe ser el docente asignado al curso.']
            ]);
        }
        
        $fecha = $mesa->getFecha();
        $errores = [];
        
        if (!$docenteRepo->isDocenteDisponible($mesa->getPresidente(), $fecha)) {
            $errores[] = 'El presidente ya tiene una mesa asignada en un rango de 2 horas.';
        }
        if ($mesa->getVocal1() && !$docenteRepo->isDocenteDisponible($mesa->getVocal1(), $fecha)) {
            $errores[] = 'El primer vocal ya tiene una mesa asignada en un rango de 2 horas.';
        }
        if ($mesa->getVocal2() && !$docenteRepo->isDocenteDisponible($mesa->getVocal2(), $fecha)) {
            $errores[] = 'El segundo vocal ya tiene una mesa asignada en un rango de 2 horas.';
        }
        
        if (!empty($errores)) {
            return $this->json([
                'success' => false,
                'errors' => $errores
            ]);
        }
        
        $em->persist($mesa);
        $em->flush();
        
        return $this->json([
            'success' => true,
            'redirect' => $this->generateUrl('app_vistasmesas')
        ]);
    }
    
    return $this->render('vistasmesas/crear_mesa_form.html.twig', [
        'form' => $form->createView(),
        'asignaturaNombre' => $asignaturaNombre,
        'docentePresidente' => $docenteActivo,
        'docentePresidenteId' => $docenteActivo ? $docenteActivo->getId() : null,
        'curso_preseleccionado' => $cursoPreseleccionado
    ]);
}

   #[Route('/mesa/{mesa_id}/inscribir', name: 'crear_inscripto_form')]
    public function crearInscriptoForm(
        int $mesa_id,
        Request $request,
        ExamenFinalRepository $mesaRepo,
        EntityManagerInterface $em
    ): Response {
        $mesa = $mesaRepo->find($mesa_id);
        
        if (!$mesa) {
            throw $this->createNotFoundException('Mesa no encontrada');
        }

        $curso = $mesa->getCurso();
        
        if (!$curso) {
            return $this->json([
                'success' => false,
                'errors' => ['La mesa no tiene un curso asociado.']
            ]);
        }

        // Log para debug
        error_log("=== INICIO INSCRIPCION ===");
        error_log("Mesa ID: " . $mesa_id);
        error_log("Curso ID: " . $curso->getId());
        
        $cursadas = $curso->getCursadas();
        error_log("Total cursadas en el curso: " . count($cursadas));
        
        $alumnosInscritosIds = $mesa->getExamenAlumnos()
            ->map(fn($ea) => $ea->getCursada()?->getAlumno()?->getId())
            ->filter(fn($id) => $id !== null)
            ->toArray();
        
        error_log("Alumnos ya inscriptos: " . count($alumnosInscritosIds));

        $alumnosDisponibles = [];
        foreach ($cursadas as $cursada) {
            $alumno = $cursada->getAlumno();
            if ($alumno && !in_array($alumno->getId(), $alumnosInscritosIds)) {
                $alumnosDisponibles[] = $alumno;
            }
        }
        
        error_log("Alumnos disponibles para inscribir: " . count($alumnosDisponibles));

        $form = $this->createFormBuilder()
            ->add('alumnos', EntityType::class, [
                'class' => Alumno::class,
                'choices' => $alumnosDisponibles,
                'choice_label' => fn($a) => ($a->getPersona()?->getApellido() ?? '') . ', ' . ($a->getPersona()?->getNombre() ?? ''),
                'multiple' => true,
                'expanded' => true,
                'label' => 'Seleccione los alumnos a inscribir:',
            ])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            error_log("Formulario enviado");
            error_log("¿Es válido? " . ($form->isValid() ? 'SI' : 'NO'));
            
            if (!$form->isValid()) {
                $errors = [];
                foreach ($form->getErrors(true) as $error) {
                    $errors[] = $error->getMessage();
                    error_log("Error de validación: " . $error->getMessage());
                }
                return $this->json([
                    'success' => false,
                    'errors' => $errors
                ]);
            }
            
            $alumnosSeleccionados = $form->getData()['alumnos'] ?? [];
            error_log("Alumnos seleccionados: " . count($alumnosSeleccionados));

            if (empty($alumnosSeleccionados)) {
                return $this->json([
                    'success' => false,
                    'errors' => ['Debe seleccionar al menos un alumno.']
                ]);
            }

            $inscriptosCount = 0;
            $erroresInscripcion = [];

            foreach ($alumnosSeleccionados as $alumno) {
                error_log("Procesando alumno: " . $alumno->getId());
                
                $cursadaDelAlumno = $em->getRepository(Cursada::class)->findOneBy([
                    'alumno' => $alumno,
                    'curso' => $curso,
                ]);

                if (!$cursadaDelAlumno) {
                    $msg = "No se encontró cursada para alumno ID: " . $alumno->getId();
                    error_log($msg);
                    $erroresInscripcion[] = $msg;
                    continue;
                }
                
                error_log("Cursada encontrada ID: " . $cursadaDelAlumno->getId());

                try {
                    $examenAlumno = new ExamenAlumno();
                    $examenAlumno->setExamenFinalId($mesa);
                    $examenAlumno->setCursada($cursadaDelAlumno);
                    $examenAlumno->setFechaInscripcion(new \DateTime());
                    
                    $em->persist($examenAlumno);
                    $inscriptosCount++;
                    
                    error_log("ExamenAlumno creado y persistido para alumno ID: " . $alumno->getId());
                } catch (\Exception $e) {
                    $msg = "Error al crear ExamenAlumno para alumno " . $alumno->getId() . ": " . $e->getMessage();
                    error_log($msg);
                    $erroresInscripcion[] = $msg;
                }
            }

            if ($inscriptosCount > 0) {
                try {
                    error_log("Intentando hacer flush con $inscriptosCount inscriptos");
                    $em->flush();
                    error_log("FLUSH EXITOSO!");
                    
                    return $this->json([
                        'success' => true,
                        'message' => "Se inscribieron {$inscriptosCount} alumno(s) correctamente."
                    ]);
                } catch (\Exception $e) {
                    error_log("ERROR EN FLUSH: " . $e->getMessage());
                    error_log("Stack trace: " . $e->getTraceAsString());
                    
                    return $this->json([
                        'success' => false,
                        'errors' => ['Error al guardar en base de datos: ' . $e->getMessage()]
                    ]);
                }
            }

            $errorMsg = 'No se pudo inscribir a ningún alumno.';
            if (!empty($erroresInscripcion)) {
                $errorMsg .= ' Detalles: ' . implode('; ', $erroresInscripcion);
            }
            
            return $this->json([
                'success' => false,
                'errors' => [$errorMsg]
            ]);
        }

        $cursadas = $mesa->getCurso()->getCursadas();

        return $this->render('vistasmesas/Crear_Inscripto.html.twig', [
            'form' => $form->createView(),
            'mesa' => $mesa,
            'cursadas' => $cursadas,$mesa,
                ]);
    }

   #[Route('/vistasmesas/{mesa_id}/guardar-inscriptos', name: 'guardar_inscriptos', methods: ['POST'])]
    public function guardarInscriptos(
        int $mesa_id,
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {
        try {
            $mesa = $em->getRepository(ExamenFinal::class)->find($mesa_id);
            if (!$mesa) {
                return new JsonResponse(['success' => false, 'message' => 'Mesa no encontrada'], 404);
            }

            // Recibir los IDs de cursadas seleccionadas
            $alumnos = $request->request->all('alumnos');
            $examenAlumnosData = $request->request->all('examenAlumnos');

            if (empty($alumnos)) {
                return new JsonResponse([
                    'success' => false, 
                    'message' => 'Debe seleccionar al menos un alumno'
                ], 400);
            }

            $repoCursada = $em->getRepository(Cursada::class);
            $repoExamenAlumno = $em->getRepository(ExamenAlumno::class);
            $inscriptosCount = 0;

            foreach ($alumnos as $cursadaId) {
                $cursada = $repoCursada->find($cursadaId);
                if (!$cursada) {
                    error_log("Cursada no encontrada: ID $cursadaId");
                    continue;
                }

                // Verificar si ya existe un ExamenAlumno para esta mesa y cursada
                $examenAlumno = $repoExamenAlumno->findOneBy([
                    'examenFinal_id' => $mesa,
                    'cursada' => $cursada
                ]);

                // Si no existe, crear uno nuevo
                if (!$examenAlumno) {
                    $examenAlumno = new ExamenAlumno();
                    $examenAlumno->setExamenFinalId($mesa);
                    $examenAlumno->setCursada($cursada);
                    $examenAlumno->setFechaInscripcion(new \DateTime());
                    $em->persist($examenAlumno);
                    $inscriptosCount++;
                }

                // Asignar o actualizar campos adicionales (sin nota)
                $data = $examenAlumnosData[$cursadaId] ?? [];
                if (isset($data['condicion']) && !empty($data['condicion'])) {
                    $examenAlumno->setCondicion($data['condicion']);
                }
                if (isset($data['tomo']) && !empty($data['tomo'])) {
                    $examenAlumno->setTomo($data['tomo']);
                }
                if (isset($data['folio']) && !empty($data['folio'])) {
                    $examenAlumno->setFolio($data['folio']);
                }
                // Si tienes el método setOtroCampo en tu entidad
                // if (isset($data['otroCampo'])) $examenAlumno->setOtroCampo($data['otroCampo']);
            }

            $em->flush();

            return new JsonResponse([
                'success' => true, 
                'message' => $inscriptosCount > 0 
                    ? "Se inscribieron {$inscriptosCount} alumno(s) correctamente." 
                    : "Los alumnos ya estaban inscriptos. Se actualizaron los datos."
            ]);

        } catch (\Exception $e) {
            error_log("Error en guardarInscriptos: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            
            return new JsonResponse([
                'success' => false, 
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
        }
    }

    #[Route('/mesa/{mesa_id}/inscriptos', name: 'ver_inscriptos')]
    public function verInscriptos(int $mesa_id, EntityManagerInterface $em): Response
    {
        $mesa = $em->getRepository(ExamenFinal::class)->find($mesa_id);

        if (!$mesa) {
            throw $this->createNotFoundException('Mesa no encontrada');
        }

        $inscriptos = $mesa->getExamenAlumnos();

        // Crea una plantilla específica para ver inscriptos
        return $this->render('vistasmesas/ver_inscriptos.html.twig', [
            'mesa' => $mesa,
            'inscriptos' => $inscriptos,
        ]);
    }

    #[Route('/nota-final/nueva/{id}', name: 'nueva_notafinal_form', methods: ['GET', 'POST'])]
    public function crearNotaFinal(
        Request $request,
        ExamenAlumno $examenAlumno,
        ExamenAlumnoRepository $repo
    ): Response {
        $form = $this->createForm(NotaFinalType::class, $examenAlumno, [
            'attr' => ['id' => 'form-crea-MiNotaFinal']
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $repo->save($examenAlumno, true);

            if ($request->isXmlHttpRequest()) {
                return $this->json(['success' => true]);
            }

            return $this->redirectToRoute('app_vistasmesas');
        }

        return $this->render('vistasmesas/nueva_notafinal_form.html.twig', [
            'form' => $form->createView(),
            'examenAlumno' => $examenAlumno
        ]);
    }

   #[Route('/nueva-nota-final/{id}', name: 'nueva_notafinal_form', methods: ['GET', 'POST'])]
    public function nuevaNotaFinalForm(Request $request, ExamenAlumno $examenAlumno, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(NotaFinalType::class, $examenAlumno);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($examenAlumno);
            $em->flush();

            return $this->json(['success' => true]);
        }

        return $this->render('vistasmesas/nueva_notafinal_form.html.twig', [
            'form' => $form->createView(),
            'examenAlumno' => $examenAlumno,
        ]);
}

    #[Route('/api/docentes', name: 'api_docentes')]
    public function apiDocentes(DocenteRepository $repo): JsonResponse
    {
        $docentes = $repo->findAll();
        $data = [];

        foreach ($docentes as $docente) {
            $data[] = [
                'id' => $docente->getId(),
                'nombre' => (string) $docente
            ];
        }
        return new JsonResponse($data);
    }

    #[Route('/api/docentes/libres', name: 'api_docentes_libres')]
    public function apiDocentesLibres(DocenteRepository $repo): JsonResponse
    {
        $docentes = $repo->findDocentesLibres();
        $data = [];

        foreach ($docentes as $docente) {
            $data[] = [
                'id' => $docente->getId(),
                'nombre' => (string) $docente
            ];
        }

        return new JsonResponse($data);
    }



}