<?php

namespace App\Controller;

use Psr\Log\LoggerInterface;
use App\Form\ClaseHorarioType;
use App\Entity\ClaseHorario;
use App\Repository\ClaseHorarioRepository;
use App\Repository\HorarioRepository;
use App\Repository\ModalidadRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Cursada;
use App\Repository\CursadaRepository;
use App\Entity\Asistencia;
use App\Form\AsistenciaType;
use App\Repository\AsistenciaRepository;
use App\Entity\Nota;
use App\Form\NotaType;
use App\Repository\NotaRepository;
use App\Entity\Curso;
use App\Form\CursoType;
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
use App\Entity\Evaluacion;
use App\Form\EvaluacionType;
use App\Repository\EvaluacionRepository;


class VistasdocenteController extends AbstractController
{
    #[Route('/vistasdocente', name: 'app_vistasdocente')]
    #[Route('/nuevalista', name: 'app_nuevalista')]
    public function index(
        CursoRepository $cursoRepository,
        CursadaDocenteRepository $cursadaDocenteRepository,
        EvaluacionRepository $evaluacionRepository,
        Request $request
    ): Response {
        $session = $request->getSession();

        // Obtener cursoId de sesión o query
        $cursoId = $session->get('cursoId') ?? $request->query->getInt('cursoId', 0);
        if ($cursoId > 0) {
            $session->remove('cursoId');
        } else {
            $cursoId = null;
        }

        $curso = null;
        $evaluaciones = [];

        if ($cursoId) {
            $curso = $cursoRepository->find($cursoId);

            if ($curso) {
                // Obtener todas las evaluaciones asociadas al curso, sin importar si tienen notas
                $evaluaciones = $evaluacionRepository->findBy(['curso' => $curso], ['fecha' => 'ASC']);
            }
        }

        return $this->render('vistasdocente/index.html.twig', [
            'cursos' => $cursoRepository->findAll(),
            'cursada_docentes' => $cursadaDocenteRepository->findAll(),
            'cursoId' => $cursoId,
            'curso' => $curso,
            'evaluaciones' => $evaluaciones,
        ]);
    }


    //actualizado
   #[Route('/evaluacion/nueva/{cursoId}', name: 'evaluacion_nueva', methods: ['GET','POST'])]
public function nuevaEvaluacion(Request $request, EntityManagerInterface $em, int $cursoId): Response
{
    $curso = $em->getRepository(Curso::class)->find($cursoId);
    if (!$curso) {
        throw $this->createNotFoundException('Curso no encontrado');
    }

    $evaluacion = new Evaluacion();
    $evaluacion->setCurso($curso);

    $form = $this->createForm(EvaluacionType::class, $evaluacion, [
        'curso' => $curso,
        'action' => $request->getUri(),
    ]);

    $form->handleRequest($request);

    if ($form->isSubmitted()) {

        // === Validación uno a uno para recuperatorio ===
        if ($evaluacion->getTipo() === 'recuperatorio' && $evaluacion->getRecuperatorio()) {
            $recuperatorioSeleccionado = $evaluacion->getRecuperatorio();
            $existing = $em->getRepository(Evaluacion::class)
                           ->findOneBy(['recuperatorio' => $recuperatorioSeleccionado]);

            if ($existing) {
                if ($request->isXmlHttpRequest()) {
                    return $this->json([
                        'status' => 'error',
                        'errors' => ["La evaluación seleccionada como recuperatorio ya está asociada a otra evaluación."]
                    ]);
                }

                $form->addError(new FormError('La evaluación seleccionada como recuperatorio ya está asociada a otra.'));
            }
        }

        if ($form->isValid()) {
            $em->persist($evaluacion);
            $em->flush();

            if ($request->isXmlHttpRequest()) {
                return $this->json([
                    'status' => 'success',
                    'message' => 'Evaluación creada correctamente',
                    'evaluacion' => [
                        'id' => $evaluacion->getId(),
                        'tipo' => $evaluacion->getTipo() ?: 'N/A',
                        'fecha' => $evaluacion->getFecha() ? $evaluacion->getFecha()->format('d/m/Y H:i') : 'Sin fecha',
                        'descripcion' => $evaluacion->getDescripcion() ?: 'Sin descripción',
                        'cuatrimestre' => $evaluacion->getCuatrimestre() ?: '-',
                        'recuperatorio' => $evaluacion->getRecuperatorio() ? [
                            'id' => $evaluacion->getRecuperatorio()->getId(),
                            'tipo' => $evaluacion->getRecuperatorio()->getTipo(),
                            'fecha' => $evaluacion->getRecuperatorio()->getFecha()->format('d/m/Y H:i'),
                            'descripcion' => $evaluacion->getRecuperatorio()->getDescripcion()
                        ] : null
                    ],
                    'cursoId' => $curso->getId()
                ]);
            }

            return $this->redirectToRoute('app_vistasdocente');
        }
    }

    return $this->render('vistasdocente/crear_evaluacion.html.twig', [
        'form' => $form->createView(),
        'curso' => $curso
    ]);
}

#[Route('/evaluacion/{id}/editar', name: 'editar_evaluacion', methods: ['GET','POST'])]
public function editarEvaluacion(Request $request, Evaluacion $evaluacion, EntityManagerInterface $em): Response
{
    $curso = $evaluacion->getCurso();

    $form = $this->createForm(EvaluacionType::class, $evaluacion, [
        'curso' => $curso,
    ]);
    $form->handleRequest($request);

    if ($form->isSubmitted()) {

        // === Validación uno a uno para recuperatorio ===
        if ($evaluacion->getTipo() === 'recuperatorio' && $evaluacion->getRecuperatorio()) {
            $recuperatorioSeleccionado = $evaluacion->getRecuperatorio();

            $existing = $em->getRepository(Evaluacion::class)
                           ->createQueryBuilder('e')
                           ->where('e.recuperatorio = :recuperatorio')
                           ->andWhere('e.id != :id')
                           ->setParameters([
                               'recuperatorio' => $recuperatorioSeleccionado,
                               'id' => $evaluacion->getId(),
                           ])
                           ->getQuery()
                           ->getOneOrNullResult();

            if ($existing) {
                if ($request->isXmlHttpRequest()) {
                    return $this->json([
                        'success' => false,
                        'errors' => ["La evaluación seleccionada como recuperatorio ya está asociada a otra evaluación."]
                    ]);
                }

                $form->addError(new FormError('La evaluación seleccionada como recuperatorio ya está asociada a otra.'));
            }
        }

        if ($form->isValid()) {
            $em->persist($evaluacion);
            $em->flush();

            if ($request->isXmlHttpRequest()) {
                return $this->json([
                    'success' => true,
                    'mensaje' => 'Evaluación actualizada correctamente',
                ]);
            }

            return $this->redirectToRoute('app_vistasdocente');
        } else {
            // Renderizar formulario con errores en AJAX
            if ($request->isXmlHttpRequest()) {
                return $this->render('vistasdocente/editar_evaluacion.html.twig', [
                    'form' => $form->createView(),
                    'evaluacion' => $evaluacion,
                ]);
            }
        }
    }

    return $this->render('vistasdocente/editar_evaluacion.html.twig', [
        'form' => $form->createView(),
        'evaluacion' => $evaluacion,
    ]);
}


#[Route('/evaluacion/{id}/eliminar', name: 'eliminar_evaluacion', methods: ['POST'])]
public function eliminarEvaluacion(Request $request, Evaluacion $evaluacion, EntityManagerInterface $em): Response
{
    if (!$this->isCsrfTokenValid('delete'.$evaluacion->getId(), $request->request->get('_token'))) {
        if ($request->isXmlHttpRequest()) {
            return $this->json([
                'success' => false,
                'mensaje' => 'Token CSRF inválido.'
            ]);
        }
        $this->addFlash('error', 'Token CSRF inválido.');
        return $this->redirectToRoute('app_vistasdocente');
    }

    if ($evaluacion->getNotas()->count() > 0) {
        if ($request->isXmlHttpRequest()) {
            return $this->json([
                'success' => false,
                'mensaje' => 'No se puede eliminar esta evaluación porque tiene notas asociadas.'
            ]);
        }
        $this->addFlash('error', 'No se puede eliminar esta evaluación porque tiene notas asociadas.');
        return $this->redirectToRoute('app_vistasdocente');
    }

    $em->remove($evaluacion);
    $em->flush();

    if ($request->isXmlHttpRequest()) {
        return $this->json([
            'success' => true,
            'mensaje' => 'Evaluación eliminada correctamente.'
        ]);
    }

    $this->addFlash('success', 'Evaluación eliminada correctamente');
    return $this->redirectToRoute('app_vistasdocente');
}




    #[Route('/editar', name: 'nota_editar', methods: ['POST'])]
    public function editarNota(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $cursadaId = $data['cursadaId'] ?? null;
        $evaluacionId = $data['evaluacionId'] ?? null;
        $calificacion = $data['calificacion'] ?? null;

        if ($cursadaId === null || $evaluacionId === null || $calificacion === null) {
            return new JsonResponse(['success' => false, 'error' => 'Datos incompletos']);
        }

        $cursada = $em->getRepository(Cursada::class)->find($cursadaId);
        $evaluacion = $em->getRepository(Evaluacion::class)->find($evaluacionId);

        if (!$cursada || !$evaluacion) {
            return new JsonResponse(['success' => false, 'error' => 'Cursada o Evaluación no encontrada']);
        }

        // Buscar si ya existe la nota
        $nota = $em->getRepository(Nota::class)->findOneBy([
            'cursada' => $cursada,
            'evaluacion' => $evaluacion
        ]);

        if (!$nota) {
            $nota = new Nota();
            $nota->setCursada($cursada);
            $nota->setEvaluacion($evaluacion);
        }

        // Normalizar calificación
         $calificacion = strtoupper(trim($calificacion));
    if ($calificacion === '' || $calificacion === '-') {
        $calificacion = null; // ✅ ahora se guarda como NULL
    }

        // Guardar como string
        $nota->setCalificacion($calificacion);

        $em->persist($nota);
        $em->flush();

        return new JsonResponse(['success' => true]);
    }

#[Route('/cursada/estado/editar', name: 'actualizar_estado_cursada', methods: ['POST'])]
    public function actualizarEstado(Request $request, EntityManagerInterface $em, CursadaRepository $cursadaRepo): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['cursadaId'], $data['estado'])) {
            return new JsonResponse(['success' => false, 'message' => 'Datos incompletos'], 400);
        }

        $cursada = $cursadaRepo->find($data['cursadaId']);
        if (!$cursada) {
            return new JsonResponse(['success' => false, 'message' => 'Cursada no encontrada'], 404);
        }

        $estadosValidos = ['cursando', 'aprobado-final', 'aprobado-promocion', 'desaprobado'];
        if (!in_array($data['estado'], $estadosValidos)) {
            return new JsonResponse(['success' => false, 'message' => 'Estado inválido'], 400);
        }

        $cursada->setEstado($data['estado']);
        $em->flush();

        return new JsonResponse(['success' => true]);
    }

    #[Route('/{id}/edit/curso/{curso_id}', name: 'editar_asistencias', methods: ['GET', 'POST'])]
    public function editarAsistencia(Request $request, Asistencia $asistencium, AsistenciaRepository $asistenciaRepository, int $curso_id): Response
    {

        // Recuperar `cursoId` de la sesión
        $session = $request->getSession();
        if ($curso_id !== null) {
            $session->set('cursoId2', $curso_id);
        }    
        $cursoId = $session->get('cursoId2');     


        $form = $this->createForm(AsistenciaType::class, $asistencium);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $asistenciaRepository->save($asistencium, true);

            return $this->redirectToRoute('app_vistasdocente', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('vistasdocente/editar_asistencias.html.twig', [
            'asistencium' => $asistencium,
            'form' => $form,
            'cursoId2' => $cursoId,
        ]);
    }

    #[Route('/nuevalista', name: 'app_nuevalista')]
    public function listaNueva(): Response
    {
        return $this->render('vistasdocente/nuevalista.html.twig');
    }
    
    #[Route('/pasarlista/{curso_id}', name: 'app_pasarlista')]
    public function pasarlista(int $curso_id, CursoRepository $cursoRepository, CursadaRepository $cursadaRepository): Response
    {
        $curso = $cursoRepository->find($curso_id);
    
        if (!$curso) {
            throw $this->createNotFoundException('Curso no encontrado');
        }
    
        $cursadas = $cursadaRepository->findBy(['curso' => $curso]);
    
        return $this->render('vistasdocente/pasarlista.html.twig', [
            'curso' => $curso,
            'cursadas' => $cursadas,
            
        ]);
    }


    #[Route('horarios/{cursoId}', name: 'horarios', methods: ['GET'], requirements: ['cursoId' => '\d+'])]
    public function getHorariosApi(int $cursoId, HorarioRepository $repo): JsonResponse
    {
        $clases = $repo->findByCurso($cursoId);

        $horarios = array_map(fn($c) => [
            'id' => $c->getId(),
            'dia' => $c->getDia(),
            'horario_inicio' => $c->getHorarioInicio(),
            'horario_fin' => $c->getHorarioFin()
        ], $clases);

        return $this->json($horarios);
    }


    #[Route('/clasehorario', name: 'app_nueva_clase_horario', methods: ['POST'])]
    public function newClaseHorario(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['status' => 'error', 'errors' => ['Datos inválidos']], 400);
        }

        if (empty($data['curso']) || empty($data['modalidad'])) {
            return new JsonResponse(['status' => 'error', 'errors' => ['Los campos curso y modalidad son requeridos']], 400);
        }

        $curso = $em->getRepository(\App\Entity\Curso::class)->find($data['curso']);
        $modalidad = $em->getRepository(\App\Entity\Modalidad::class)->find($data['modalidad']);
        $horario = !empty($data['horario']) ? $em->getRepository(\App\Entity\Horario::class)->find($data['horario']) : null;
        $tipo = $data['tipo'] ?? 0;

        if (!$curso || !$modalidad) {
            return new JsonResponse(['status' => 'error', 'errors' => ['Curso o modalidad no encontrados']], 400);
        }

        $fecha = new \DateTime($data['fecha'] ?? 'now');
        $mensaje = 'Clase creada exitosamente';
        $claseHorario = new ClaseHorario();

        if ($tipo !== 1) { // clase normal
            $fechaInicioDia = (clone $fecha)->setTime(0, 0, 0);
            $fechaFinDia = (clone $fecha)->setTime(23, 59, 59);

            $qb = $em->createQueryBuilder();
            $claseExistente = $qb->select('ch')
                ->from(\App\Entity\ClaseHorario::class, 'ch')
                ->where('ch.fecha BETWEEN :fechaInicio AND :fechaFin')
                ->andWhere('ch.horario = :horario OR (ch.horario IS NULL AND :horario IS NULL)')
                ->setParameter('fechaInicio', $fechaInicioDia)
                ->setParameter('fechaFin', $fechaFinDia)
                ->setParameter('horario', $horario)
                ->getQuery()
                ->getOneOrNullResult();

            if ($claseExistente) {
                $claseHorario = $claseExistente;
                $mensaje = 'Clase actualizada exitosamente';
            }
        }

        $claseHorario->setFecha($fecha);
        $claseHorario->setCurso($curso);
        $claseHorario->setModalidad($modalidad);
        $claseHorario->setHorario($horario);
        $claseHorario->setHoraInicioCustom(!empty($data['hora_inicio_custom']) ? new \DateTime($data['hora_inicio_custom']) : null);
        $claseHorario->setHoraFinCustom(!empty($data['hora_fin_custom']) ? new \DateTime($data['hora_fin_custom']) : null);
        $claseHorario->setTipo($tipo);
        $claseHorario->setObservacion($data['observacion'] ?? null);

        try {
            $em->persist($claseHorario);

            // ✅ Crear asistencia para todos los alumnos asociados al curso
            $cursadas = $em->getRepository(\App\Entity\Cursada::class)->findBy(['curso' => $curso]);
            $presentismoPresente = $em->getRepository(\App\Entity\Presentismo::class)
                ->findOneBy(['descripcion' => 'Presente']);

            if ($cursadas && $presentismoPresente) {
                foreach ($cursadas as $cursada) {
                    $asistencia = new \App\Entity\Asistencia();
                    $asistencia->setCursada($cursada);
                    $asistencia->setClaseHorario($claseHorario);
                    $asistencia->setPresentismo($presentismoPresente);
                    $em->persist($asistencia);
                }
            }

            $em->flush();

            return new JsonResponse([
                'status' => 'ok',
                'id' => $claseHorario->getId(),
                'message' => $mensaje,
                'updated' => isset($claseExistente) && $claseExistente !== null
            ], isset($claseExistente) && $claseExistente ? 200 : 201);

        } catch (\Exception $e) {
            return new JsonResponse([
                'status' => 'error',
                'errors' => ['Error al guardar la clase: ' . $e->getMessage()]
            ], 500);
        }
    }

    #[Route('/clasehorario/{id}/borrar', name: 'borrar_clase_horario', methods: ['DELETE'])]
    public function borrarClaseHorario(
        int $id, 
        EntityManagerInterface $em
    ): JsonResponse {
        // Buscar la clase
        $claseHorario = $em->getRepository(\App\Entity\ClaseHorario::class)->find($id);

        if (!$claseHorario) {
            return $this->json([
                'success' => false,
                'message' => 'ClaseHorario no encontrado'
            ], 404);
        }

        try {
            // Eliminar todas las asistencias asociadas
            $asistencias = $em->getRepository(\App\Entity\Asistencia::class)
                ->findBy(['claseHorario' => $claseHorario]);

            foreach ($asistencias as $asistencia) {
                $em->remove($asistencia);
            }

            // Eliminar la clase
            $em->remove($claseHorario);
            $em->flush();

            return $this->json([
                'success' => true,
                'message' => 'Clase y asistencias asociadas eliminadas correctamente'
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'message' => 'Error al eliminar la clase: ' . $e->getMessage()
            ], 500);
        }
    }



    #[Route('/clases-del-dia/{cursoId}', name: 'clases_del_dia_curso', methods: ['GET'], requirements: ['cursoId' => '\d+'])]
    public function getClasesDelDiaPorCurso(int $cursoId, EntityManagerInterface $em): JsonResponse
    {
        try {
            $zona = new \DateTimeZone('America/Argentina/Buenos_Aires');
            $hoyInicio = new \DateTimeImmutable('today', $zona);
            $hoyFin = $hoyInicio->setTime(23, 59, 59);

            $qb = $em->createQueryBuilder();
            $clases = $qb->select('ch', 'h', 'm', 'c')
                ->from(\App\Entity\ClaseHorario::class, 'ch')
                ->leftJoin('ch.horario', 'h')
                ->leftJoin('ch.modalidad', 'm')
                ->leftJoin('ch.curso', 'c')
                ->where('ch.curso = :cursoId')
                ->andWhere('ch.fecha BETWEEN :hoyInicio AND :hoyFin')
                ->setParameter('cursoId', $cursoId)
                ->setParameter('hoyInicio', $hoyInicio)
                ->setParameter('hoyFin', $hoyFin)
                ->orderBy('ch.fecha', 'ASC')
                ->getQuery()
                ->getResult();

            $data = [];

            foreach ($clases as $claseHorario) {
                $horaInicio = null;
                $horaFin = null;

                if (!$claseHorario->isTipo()) {
                    // Normal -> usa horario asociado
                    $horario = $claseHorario->getHorario();
                    if ($horario) {
                        $horaInicioObj = $horario->getHorarioInicio();
                        $horaFinObj = $horario->getHorarioFin();
                        
                        $horaInicio = $horaInicioObj instanceof \DateTimeInterface 
                            ? $horaInicioObj->format('H:i') 
                            : $horaInicioObj;
                            
                        $horaFin = $horaFinObj instanceof \DateTimeInterface 
                            ? $horaFinObj->format('H:i') 
                            : $horaFinObj;
                    }
                } else {
                    // Especial -> usa horas custom directamente de ClaseHorario
                    $horaInicioCustom = $claseHorario->getHoraInicioCustom();
                    $horaFinCustom = $claseHorario->getHoraFinCustom();
                    
                    if ($horaInicioCustom) {
                        $horaInicio = $horaInicioCustom instanceof \DateTimeInterface 
                            ? $horaInicioCustom->format('H:i') 
                            : (is_string($horaInicioCustom) ? $horaInicioCustom : null);
                    }
                    
                    if ($horaFinCustom) {
                        $horaFin = $horaFinCustom instanceof \DateTimeInterface 
                            ? $horaFinCustom->format('H:i') 
                            : (is_string($horaFinCustom) ? $horaFinCustom : null);
                    }
                }

                $horario = $claseHorario->getHorario();
                $data[] = [
                    'id'          => $claseHorario->getId(),
                    'curso'       => $claseHorario->getCurso()->getId(),
                    'modalidad'   => $claseHorario->getModalidad()->getId(),
                    'fecha'       => $claseHorario->getFecha()->format('Y-m-d'),
                    'hora_inicio' => $horaInicio,
                    'hora_fin'    => $horaFin,
                    'tipo'        => $claseHorario->isTipo(),
                    'observacion' => $claseHorario->getObservacion(),
                    'horario'     => $horario ? [
                        'id'             => $horario->getId(),
                        'dia'            => $horario->getDia(),
                        'horario_inicio' => $horario->getHorarioInicio() instanceof \DateTimeInterface 
                            ? $horario->getHorarioInicio()->format('H:i') 
                            : $horario->getHorarioInicio(),
                        'horario_fin'    => $horario->getHorarioFin() instanceof \DateTimeInterface 
                            ? $horario->getHorarioFin()->format('H:i') 
                            : $horario->getHorarioFin(),
                    ] : null,
                ];
            }

            return $this->json($data);

        } catch (\Exception $e) {
            error_log("ERROR en getClasesDelDiaPorCurso: " . $e->getMessage());

            return $this->json([
                'error'   => true,
                'message' => 'Error al obtener las clases del día',
                'debug'   => $e->getMessage(),
            ], 500);
        }
    }




    #[Route('guardar-asistencias', name: 'guardar_asistencias', methods: ['POST'])]
    public function guardarAsistencias(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $datos = json_decode($request->getContent(), true);

        if (!is_array($datos)) {
            return new JsonResponse(['status' => 'error', 'errors' => ['Datos inválidos']], 400);
        }

        foreach ($datos as $asistenciaData) {
            // Validar campos obligatorios
            if (empty($asistenciaData['cursada_id']) || 
                empty($asistenciaData['claseHorario_id']) || 
                empty($asistenciaData['presentismo_id'])) {
                return new JsonResponse(['status' => 'error', 'errors' => ['Faltan datos obligatorios']], 400);
            }

            // Buscar entidades
            $cursada = $em->getRepository(\App\Entity\Cursada::class)->find($asistenciaData['cursada_id']);
            $claseHorario = $em->getRepository(\App\Entity\ClaseHorario::class)->find($asistenciaData['claseHorario_id']);
            $presentismo = $em->getRepository(\App\Entity\Presentismo::class)->find($asistenciaData['presentismo_id']);

            if (!$cursada || !$claseHorario || !$presentismo) {
                return new JsonResponse([
                    'status' => 'error',
                    'errors' => ['Cursada, ClaseHorario o Presentismo no encontrados']
                ], 404);
            }

            // Buscar asistencia existente
            $asistencia = $em->getRepository(\App\Entity\Asistencia::class)->findOneBy([
                'cursada' => $cursada,
                'claseHorario' => $claseHorario,
            ]);

            if (!$asistencia) {
                $asistencia = new \App\Entity\Asistencia();
                $asistencia->setCursada($cursada);
                $asistencia->setClaseHorario($claseHorario);
            }

            // Setear presentismo y observación
            $asistencia->setPresentismo($presentismo);
            $asistencia->setObservacion($asistenciaData['observacion'] ?? null);

            $em->persist($asistencia);
        }

        $em->flush();

        return new JsonResponse([
            'status' => 'ok',
            'mensaje' => 'Asistencias guardadas correctamente'
        ]);
    }

    //endpoint de lista, guarda todas las asistencias editadas en lista por dia
    #[Route('/lista/guardar-asistencias', name: 'guardar_asistenciasLista', methods: ['POST'])]
    public function guardarAsistenciasListas(
        Request $request,
        EntityManagerInterface $em,
        CursadaRepository $cursadaRepo,
        ClaseHorarioRepository $claseHorarioRepo
    ): JsonResponse {
        try {
            $data = json_decode($request->getContent(), true);
            
            if (!$data || !isset($data['asistencias'])) {
                return $this->json(['error' => 'Datos inválidos'], 400);
            }

            $asistenciasModificadas = $data['asistencias'];
            $asistenciaRepository = $em->getRepository(\App\Entity\Asistencia::class);
            $presentismoRepository = $em->getRepository(\App\Entity\Presentismo::class);
            
            $guardadas = 0;
            $errores = [];

            foreach ($asistenciasModificadas as $item) {
                try {
                    // Validar datos requeridos
                    if (!isset($item['cursada_id'], $item['modulo_id'], $item['presentismo'])) {
                        $errores[] = "Datos faltantes para asistencia";
                        continue;
                    }

                    $cursadaId = $item['cursada_id'];
                    $moduloId = $item['modulo_id'];
                    $nuevoPresentismo = strtoupper(trim($item['presentismo']));
                    $nuevaObservacion = isset($item['observacion']) ? trim($item['observacion']) : '';

                    // Validar presentismo (ahora incluye AJ)
                    if (!in_array($nuevoPresentismo, ['P', 'A', 'T', 'J', 'AJ', 'N'])) {
                        $errores[] = "Presentismo inválido: {$nuevoPresentismo}";
                        continue;
                    }

                    // Buscar cursada y módulo
                    $cursada = $cursadaRepo->find($cursadaId);
                    $modulo = $claseHorarioRepo->find($moduloId);

                    if (!$cursada || !$modulo) {
                        $errores[] = "Cursada o módulo no encontrado (cursada: {$cursadaId}, módulo: {$moduloId})";
                        continue;
                    }

                    // Buscar asistencia existente
                    $asistencia = $asistenciaRepository->findOneBy([
                        'cursada' => $cursada,
                        'claseHorario' => $modulo
                    ]);

                    // Buscar el presentismo por su descripción/código
                    $presentismo = null;
                    switch ($nuevoPresentismo) {
                        case 'P':
                            $presentismo = $presentismoRepository->findOneBy(['descripcion' => 'Presente']);
                            break;
                        case 'A':
                            $presentismo = $presentismoRepository->findOneBy(['descripcion' => 'Ausente']);
                            break;
                        case 'T':
                            $presentismo = $presentismoRepository->findOneBy(['descripcion' => 'Media falta']);
                            break;
                        case 'J':
                            $presentismo = $presentismoRepository->findOneBy(['descripcion' => 'Justificada']);
                            break;
                        case 'AJ':
                            $presentismo = $presentismoRepository->findOneBy(['descripcion' => 'Ausente Justificado']);
                            break;
                        case 'N':
                            $presentismo = $presentismoRepository->findOneBy(['descripcion' => 'No marcado']);
                            break;
                    }

                    if (!$presentismo) {
                        $errores[] = "Tipo de presentismo no encontrado: {$nuevoPresentismo}";
                        continue;
                    }

                    // Si no existe la asistencia, crearla
                    if (!$asistencia) {
                        $asistencia = new \App\Entity\Asistencia();
                        $asistencia->setCursada($cursada);
                        $asistencia->setClaseHorario($modulo);
                        $em->persist($asistencia);
                    }

                    // Actualizar asistencia
                    $asistencia->setPresentismo($presentismo);
                    $asistencia->setObservacion($nuevaObservacion);

                    $guardadas++;

                } catch (\Exception $e) {
                    $errores[] = "Error procesando asistencia: " . $e->getMessage();
                }
            }

            // Guardar todos los cambios
            $em->flush();

            return $this->json([
                'success' => true,
                'message' => "Se guardaron {$guardadas} asistencias correctamente",
                'guardadas' => $guardadas,
                'errores' => $errores
            ]);

        } catch (\Exception $e) {
            return $this->json([
                'error' => 'Error interno del servidor: ' . $e->getMessage()
            ], 500);
        }
    }


    //EndPoint para buscar claseHorario segun el id del parametro, se usa para poder visualizar en un modal la informacion
    #[Route('/clasehorarioById/{id}', name: 'get_clase_horario_ById', methods: ['GET'])]
    public function getClaseHorario(int $id, EntityManagerInterface $em): JsonResponse
    {
        $claseHorario = $em->getRepository(\App\Entity\ClaseHorario::class)->find($id);

        if (!$claseHorario) {
            return new JsonResponse([
                'status' => 'error',
                'errors' => ['ClaseHorario no encontrado']
            ], 404);
        }

        $horario = $claseHorario->getHorario();

        // Diferenciar normal vs especial
        if ($claseHorario->isTipo() === 0) {
            // Normal - horas del Horario (strings)
            $horaInicio = $horario?->getHorarioInicio();
            $horaFin = $horario?->getHorarioFin();
        } else {
            // Especial -horas custom (DateTime)
            $horaInicio = $claseHorario->getHoraInicioCustom()?->format('H:i');
            $horaFin = $claseHorario->getHoraFinCustom()?->format('H:i');
        }

        return new JsonResponse([
            'id' => $claseHorario->getId(),
            'fecha' => $claseHorario->getFecha()?->format('Y-m-d'),
            'hora_inicio' => $horaInicio,
            'hora_fin' => $horaFin,
            'tipo' => $claseHorario->isTipo(),
            'observacion' => $claseHorario->getObservacion(),
            'modalidad' => $claseHorario->getModalidad()?->getId(),
            'horario' => $horario ? [
                'id' => $horario->getId(),
                'dia' => $horario->getDia(),
                'horario_inicio' => $horario->getHorarioInicio(), 
                'horario_fin' => $horario->getHorarioFin(),       
            ] : null
        ], 200);
    }




    // Funcion obtener alumnos, sin usar QueryBuilder
    #[Route('/obtener-alumnos/{curso_id}', name: 'obtener_alumnos_qb', methods: ['GET'])]
    public function obtenerAlumnosQB(
        int $curso_id,
        CursadaRepository $cursadaRepository,
        LoggerInterface $logger
    ): JsonResponse {
        try {
            $qb = $cursadaRepository->createQueryBuilder('c')
                ->select(
                    'c.id AS cursadaId',
                    'p.nombre',
                    'p.apellido',
                    'p.dni_pasaporte'
                )
                ->leftJoin('c.alumno', 'a')
                ->leftJoin('a.persona', 'p')
                ->where('c.curso = :curso')
                ->setParameter('curso', $curso_id);

            $cursadas = $qb->getQuery()->getArrayResult();

            $data = array_map(function($c) {
                return [
                    'id' => $c['cursadaId'],
                    'nombre' => $c['nombre'] ?? 'Sin nombre',
                    'apellido' => $c['apellido'] ?? 'Sin apellido',
                    'dni' => $c['dni_pasaporte'] ?? 'Sin DNI',
                ];
            }, $cursadas);

            return new JsonResponse(['data' => $data]);
        } catch (\Exception $e) {
            $logger->error('Error en obtenerAlumnosQB: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return new JsonResponse([
                'error' => 'Error al obtener alumnos',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }

    // Funcion actualizar lista alumnos, sin usar QueryBuilder
  
    #[Route('/actualizar-lista-alumnos/{curso_id}/{clase_horario_id?}', name: 'actualizar_lista_alumnos_qb', methods: ['GET'])]
    public function actualizarListaAlumnosQB(
        int $curso_id,
        CursadaRepository $cursadaRepository,
        LoggerInterface $logger,
        ?int $clase_horario_id = null
    ): JsonResponse {
        try {
            // Construimos el QueryBuilder
            $qb = $cursadaRepository->createQueryBuilder('c')
                ->select(
                    'c.id AS cursadaId',
                    'p.nombre',
                    'p.apellido',
                    'p.dni_pasaporte',        // <--- CORREGIDO
                    'pres.descripcion AS presentismo',
                    'asist.observacion',
                    'ch.fecha AS claseFecha'
                )
                ->leftJoin('c.alumno', 'a')
                ->leftJoin('a.persona', 'p')
                ->leftJoin('c.asistencias', 'asist')
                ->leftJoin('asist.claseHorario', 'ch')
                ->leftJoin('asist.presentismo', 'pres')
                ->where('c.curso = :curso')
                ->setParameter('curso', $curso_id);

            if ($clase_horario_id) {
                $qb->andWhere('ch.id = :clase_horario_id')
                ->setParameter('clase_horario_id', $clase_horario_id);
            } else {
                // Opcional: traer solo asistencias de hoy si no se pasa clase_horario_id
                $hoy = new \DateTime();
                $hoyStr = $hoy->format('Y-m-d');
                $qb->andWhere('ch.fecha = :hoy')
                ->setParameter('hoy', $hoyStr);
            }

            $cursadas = $qb->getQuery()->getArrayResult();

            return new JsonResponse([
                'status' => 'ok',
                'data' => array_map(function($c) {
                    return [
                        'id' => $c['cursadaId'],
                        'nombre' => $c['nombre'] ?? 'Sin nombre',
                        'apellido' => $c['apellido'] ?? 'Sin apellido',
                        'dni' => $c['dni_pasaporte'] ?? 'Sin DNI', 
                        'presentismo' => $c['presentismo'] ?? 'No marcado',
                        'observacion' => $c['observacion'] ?? ''
                    ];
                }, $cursadas)
            ]);
        } catch (\Exception $e) {
            $logger->error('Error en actualizarListaAlumnosQB: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return new JsonResponse([
                'status' => 'error',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }


/*    #[Route('/actualizar-lista-alumnos/{curso_id}/{clase_horario_id?}', name: 'actualizar_lista_alumnos', methods: ['GET'])]
    public function actualizarListaAlumnos(
        int $curso_id,
        CursadaRepository $cursadaRepository,
        LoggerInterface $logger,
        ?int $clase_horario_id = null
    ): JsonResponse {
        date_default_timezone_set('America/Argentina/Buenos_Aires');

        try {
            // Obtener todas las cursadas del curso
            $cursadas = $cursadaRepository->findBy(['curso' => $curso_id]);
            $data = [];
            $hoy = new \DateTime();
            $hoy->setTime(0, 0, 0);

            foreach ($cursadas as $cursada) {
                $alumno = $cursada->getAlumno();
                $persona = $alumno ? $alumno->getPersona() : null;
                $asistencias = $cursada->getAsistencias();
                $asistenciaSeleccionada = null;

                // Buscar la asistencia correspondiente
                foreach ($asistencias as $a) {
                    $claseHorario = $a->getClaseHorario();
                    if (!$claseHorario) continue;

                    if ($clase_horario_id && $claseHorario->getId() === $clase_horario_id) {
                        $asistenciaSeleccionada = $a;
                        break;
                    }

                    // Si no se pasó clase_horario_id, tomamos la de hoy
                    if (!$clase_horario_id && $claseHorario->getFecha() &&
                        $claseHorario->getFecha()->format('Y-m-d') === $hoy->format('Y-m-d')) {
                        $asistenciaSeleccionada = $a;
                        break;
                    }
                }

                $data[] = [
                    'id' => $cursada->getId(),
                    'nombre' => $persona?->getNombre() ?? 'Sin nombre',
                    'apellido' => $persona?->getApellido() ?? 'Sin apellido',
                    'dni' => $persona?->getDniPasaporte() ?? 'Sin DNI',
                    'presentismo' => $asistenciaSeleccionada?->getPresentismo()?->getDescripcion() ?? 'No marcado',
                    'observacion' => $asistenciaSeleccionada?->getObservacion() ?? '',
                ];
            }

            return new JsonResponse(['status' => 'ok', 'data' => $data]);

        } catch (\Exception $e) {
            $logger->error('Error en actualizarListaAlumnos: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);

            return new JsonResponse([
                'status' => 'error',
                'error' => 'Error al actualizar lista de alumnos',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }*/

 /*#[Route('/obtener-alumnos/{curso_id}', name: 'obtener_alumnos', methods: ['GET'])]
    public function obtenerAlumnos(
        int $curso_id,
        CursadaRepository $cursadaRepository,
        LoggerInterface $logger
    ): JsonResponse {
        try {
            $cursadas = $cursadaRepository->findBy(['curso' => $curso_id]);
            $data = [];

            foreach ($cursadas as $cursada) {
                $alumno = $cursada->getAlumno();
                $persona = $alumno?->getPersona();

                $data[] = [
                    'id' => $cursada->getId(),
                    'nombre' => $persona?->getNombre() ?? 'Sin nombre',
                    'apellido' => $persona?->getApellido() ?? 'Sin apellido',
                    'dni' => $persona?->getDniPasaporte() ?? 'Sin DNI',
                ];
            }

            return new JsonResponse(['data' => $data]);
        } catch (\Exception $e) {
            $logger->error('Error en obtenerAlumnos: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return new JsonResponse([
                'error' => 'Error al obtener alumnos',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }*/

    




///

    #[Route('/estadisticas/{curso_id}', name: 'estadisticas', methods: ['GET'])]
    public function actualizarestadisticas(
        int $curso_id,
        CursoRepository $cursoRepository,
        CursadaRepository $cursadaRepository
    ): JsonResponse {
        $curso = $cursoRepository->find($curso_id);

        if (!$curso) {
            return new JsonResponse(['error' => 'Curso no encontrado'], 404);
        }

        $cursadas = $cursadaRepository->findBy(['curso' => $curso]);

        $data = [];

        foreach ($cursadas as $cursada) {
            $alumno = $cursada->getAlumno();
            $asistencias = $cursada->getAsistencias();

            $presentes = 0;
            $ausentes = 0;
            $mediaFaltas = 0;
            $justificadas = 0;

            foreach ($asistencias as $a) {
                $estado = strtolower($a->getPresentismo() ? $a->getPresentismo()->getDescripcion() : 'no marcado');

                if ($estado === 'presente') {
                    $presentes++;
                } elseif ($estado === 'ausente') {
                    $ausentes++;
                } elseif ($estado === 'media falta') {
                    $mediaFaltas++;
                } elseif ($estado === 'justificada') {
                    $justificadas++;
                }
            }

            $total = $presentes + $ausentes + $mediaFaltas + $justificadas;
            $porcentajePresente = $total > 0 ? (($presentes + $mediaFaltas * 0.5) / $total) * 100 : 0;
            $porcentajeAusente = $total > 0 ? (($ausentes + $mediaFaltas * 0.5) / $total) * 100 : 0;
            $porcentajeJustificada = $total > 0 ? ($justificadas / $total) * 100 : 0;

            $data[] = [
                'id' => $cursada->getId(),
                'nombre' => $alumno->getNombre(),
                'apellido' => $alumno->getApellido(),
                'dni' => $alumno->getDniPasaporte(),
                'estadisticas' => [
                    'presentes' => $presentes,
                    'ausentes' => $ausentes,
                    'media_faltas' => $mediaFaltas,
                    'justificadas' => $justificadas,
                    'total' => $total,
                    'porcentaje_presente' => round($porcentajePresente, 2),
                    'porcentaje_ausente' => round($porcentajeAusente, 2),
                    'porcentaje_justificada' => round($porcentajeJustificada, 2),
                ],
            ];
        }

        return new JsonResponse($data);
    }


    //trae todas las clases y horarios
    #[Route('allclasehorario/{cursoId}', name: 'all_clase_horario', methods: ['GET'])]
    public function getAllClaseHorario(int $cursoId, ClaseHorarioRepository $repo): JsonResponse
    {
        //consulta personalizada
        $fechas = $repo->findFechasByCurso($cursoId);

        // Convertir las fechas a string
        $fechasFormateadas = array_map(function($item) {
            return [
                'id' => $item['id'],
                'fecha' => $item['fecha']->format('Y-m-d'),
            ];
        }, $fechas);

        return $this->json($fechasFormateadas);
    }

    //trae todas las asistencias por módulo
    #[Route('/lista/asistencias-por-modulo/{cursoId}', name: 'asistencias_por_modulo', methods: ['GET'])]
    public function asistenciasPorModulo(
        int $cursoId,
        CursoRepository $cursoRepo,
        CursadaRepository $cursadaRepo,
        ClaseHorarioRepository $claseHorarioRepo,
        EntityManagerInterface $em
    ): JsonResponse {
        $curso = $cursoRepo->find($cursoId);
        if (!$curso) {
            return $this->json(['error' => 'Curso no encontrado'], 404);
        }

        // Obtener todos los módulos del curso, ordenados por fecha
        $modulos = $claseHorarioRepo->findBy(['curso' => $curso], ['fecha' => 'ASC']);

        // Obtener todas las cursadas (alumnos) del curso
        $cursadas = $cursadaRepo->findBy(['curso' => $curso]);

        $data = [];

        foreach ($modulos as $modulo) {
            // Datos del módulo 
            $moduloData = [
                'id' => $modulo->getId(),
                'fecha' => $modulo->getFecha()->format('Y-m-d'),
                'tipo' => $modulo->isTipo() ? 'Especial' : 'Normal',
                'modalidad' => $modulo->getModalidad()?->getDescripcion(),
                'hora_inicio' => $modulo->isTipo()
                    ? $modulo->getHoraInicioCustom()?->format('H:i')
                    : ($modulo->getHorario()?->getHorarioInicio() ?? null),
                'hora_fin' => $modulo->isTipo()
                    ? $modulo->getHoraFinCustom()?->format('H:i')
                    : ($modulo->getHorario()?->getHorarioFin() ?? null),
                'presentismos' => []
            ];

            // Presentismos de cada alumno en este módulo
            foreach ($cursadas as $cursada) {
                $alumno = $cursada->getAlumno();
                $persona = $alumno?->getPersona();

                $asistencia = $em->getRepository(\App\Entity\Asistencia::class)
                    ->findOneBy([
                        'cursada' => $cursada,
                        'claseHorario' => $modulo
                    ]);

                $presentismo = 'N'; // Por defecto "No marcado"
                if ($asistencia && $asistencia->getPresentismo()) {
                    $descripcion = $asistencia->getPresentismo()->getDescripcion();
                    // Mapear según: P, A, T, J, N
                    switch (strtolower($descripcion)) {
                        case 'presente':
                        case 'asistió':
                            $presentismo = 'P';
                            break;
                        case 'ausente':
                        case 'falta':
                            $presentismo = 'A';
                            break;
                        case 'media falta':
                        case 'tarde':
                            $presentismo = 'T';
                            break;
                        case 'justificada':
                        case 'justificado':
                            $presentismo = 'J';
                            break;
                        default:
                            $presentismo = 'N';
                    }
                }

                $moduloData['presentismos'][] = [
                    'cursada_id' => $cursada->getId(),
                    'nombre' => $persona?->getNombre() ?? 'Sin nombre',
                    'apellido' => $persona?->getApellido() ?? 'Sin apellido',
                    'dni' => $persona?->getDniPasaporte() ?? 'Sin DNI',
                    'presentismo' => $presentismo, 
                    'observacion' => $asistencia?->getObservacion() ?? '',
                ];
            }

            // Agrega cada módulo directamente al array principal
            $data[] = $moduloData;
        }

        return $this->json($data);
    }



    #[Route('/api/asistencias-por-fecha/{cursoId}', name: 'asistencias_por_fecha', methods: ['GET'])]
    public function asistenciasPorFecha(
        int $cursoId,
        CursoRepository $cursoRepo,
        CursadaRepository $cursadaRepo,
        EntityManagerInterface $em
    ): JsonResponse {
        $curso = $cursoRepo->find($cursoId);
        if (!$curso) {
            return $this->json(['error' => 'Curso no encontrado'], 404);
        }

        $cursadas = $cursadaRepo->findBy(['curso' => $curso]);

        // Obtener todas las ClaseHorario del curso ordenadas por fecha
        $clasesHorario = $em->getRepository(\App\Entity\ClaseHorario::class)
            ->findBy(['curso' => $curso], ['fecha' => 'ASC']);

        $data = [];

        foreach ($cursadas as $cursada) {
            $alumno = $cursada->getAlumno();
            $persona = $alumno ? $alumno->getPersona() : null;

            $asistenciasPorFecha = [];

            foreach ($clasesHorario as $claseHorario) {
                $asistencia = null;
                foreach ($cursada->getAsistencias() as $a) {
                    if ($a->getClaseHorario() && $a->getClaseHorario()->getId() === $claseHorario->getId()) {
                        $asistencia = $a;
                        break;
                    }
                }

                $asistenciasPorFecha[] = [
                    'fecha' => $claseHorario->getFecha()->format('Y-m-d'),
                    'clase_id' => $claseHorario->getId(),
                    'hora_inicio' => $claseHorario->isTipo() 
                        ? ($claseHorario->getHoraInicioCustom() ? $claseHorario->getHoraInicioCustom()->format('H:i') : null)
                        : ($claseHorario->getHorario() ? $claseHorario->getHorario()->getHorarioInicio() : null),
                    'hora_fin' => $claseHorario->isTipo() 
                        ? ($claseHorario->getHoraFinCustom() ? $claseHorario->getHoraFinCustom()->format('H:i') : null)
                        : ($claseHorario->getHorario() ? $claseHorario->getHorario()->getHorarioFin() : null),
                    'tipo' => $claseHorario->isTipo() ? 'Especial' : 'Normal',
                    'modalidad' => $claseHorario->getModalidad() ? $claseHorario->getModalidad()->getDescripcion() : null,
                    'presentismo' => $asistencia && $asistencia->getPresentismo() 
                        ? $asistencia->getPresentismo()->getDescripcion() 
                        : 'No marcado',
                    'observacion' => $asistencia ? $asistencia->getObservacion() : '',
                ];
            }

            $data[] = [
                'id' => $cursada->getId(),
                'nombre' => $persona ? $persona->getNombre() : 'Sin nombre',
                'apellido' => $persona ? $persona->getApellido() : 'Sin apellido',
                'dni' => $persona ? $persona->getDniPasaporte() : 'Sin DNI',
                'asistencias' => $asistenciasPorFecha,
            ];
        }

        return $this->json($data);
    }


    #[Route('/lista/{curso_id}', name: 'app_lista')]
    public function listaAsistencia(int $curso_id, CursoRepository $cursoRepository): Response
    {
        $curso = $cursoRepository->find($curso_id);

        if (!$curso) {
            throw $this->createNotFoundException('Curso no encontrado');
        }

        return $this->render('vistasdocente/lista.html.twig', [
            'curso' => $curso,
        ]);
    }


    #[Route('/crear-clases-automatica/{cursoId}', name: 'crear_clases_automatica', methods: ['POST'])]
    public function crearClasesAutomatica(
        int $cursoId,
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {
        try {
            // 1️⃣ Curso
            $curso = $em->getRepository(\App\Entity\Curso::class)->find($cursoId);
            if (!$curso) {
                return new JsonResponse(['status' => 'error', 'errors' => ['Curso no encontrado']], 404);
            }

            // 2️⃣ Modalidades
            $modalidades = $em->getRepository(\App\Entity\Modalidad::class)->findAll();
            if (!$modalidades) {
                return new JsonResponse(['status' => 'error', 'errors' => ['No hay modalidades disponibles']], 404);
            }

            // 3️⃣ Alumnos
            $cursadas = $em->getRepository(\App\Entity\Cursada::class)->findBy(['curso' => $curso]);
            if (!$cursadas) {
                return new JsonResponse(['status' => 'error', 'errors' => ['No hay alumnos en este curso']], 404);
            }

            // 4️⃣ Presentismo
            $presentismoPresente = $em->getRepository(\App\Entity\Presentismo::class)
                ->findOneBy(['descripcion' => 'Presente']);
            if (!$presentismoPresente) {
                return new JsonResponse(['status' => 'error', 'errors' => ['No existe el tipo de presentismo "Presente"']], 500);
            }

            // 5️⃣ Fecha y día actual
            $fecha = new \DateTime('now', new \DateTimeZone('America/Argentina/Buenos_Aires'));
            $diasEspanol = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
            $diaActualEspanol = $diasEspanol[(int)$fecha->format('w')];

            // 6️⃣ Horarios normales
            $horarios = $em->getRepository(\App\Entity\Horario::class)->findBy([
                'curso' => $curso,
                'dia' => $diaActualEspanol
            ]);

            $payloadEspecial = json_decode($request->getContent(), true);
            $clasesCreadas = [];

            // 7️⃣ Clase especial
            if (!empty($payloadEspecial) && ($payloadEspecial['tipo'] ?? 0) == 1) {
                $modalidad = $em->getRepository(\App\Entity\Modalidad::class)->find($payloadEspecial['modalidad']);
                if (!$modalidad) {
                    return new JsonResponse(['status'=>'error','errors'=>['Modalidad no encontrada']],400);
                }

                if (empty($payloadEspecial['hora_inicio_custom']) || empty($payloadEspecial['hora_fin_custom'])) {
                    return new JsonResponse(['status'=>'error','errors'=>['Debe especificar hora inicio y fin para clase especial']],400);
                }

                $fechaClase = $payloadEspecial['fecha'] ?? $fecha->format('Y-m-d');
                $horaInicio = new \DateTime("{$fechaClase} {$payloadEspecial['hora_inicio_custom']}");
                $horaFin = new \DateTime("{$fechaClase} {$payloadEspecial['hora_fin_custom']}");

                // Verificar si ya existe clase especial idéntica
                $qb = $em->createQueryBuilder();
                $claseExistente = $qb->select('ch')
                    ->from(\App\Entity\ClaseHorario::class, 'ch')
                    ->where('ch.curso = :curso')
                    ->andWhere('ch.tipo = 1')
                    ->andWhere('ch.hora_inicio_custom = :horaInicio')
                    ->andWhere('ch.hora_fin_custom = :horaFin')
                    ->setParameters([
                        'curso' => $curso,
                        'horaInicio' => $horaInicio,
                        'horaFin' => $horaFin
                    ])
                    ->getQuery()
                    ->getOneOrNullResult();

                if ($claseExistente) {
                    $clasesCreadas[] = [
                        'id' => $claseExistente->getId(),
                        'fecha' => $fechaClase,
                        'hora_inicio' => $claseExistente->getHoraInicioCustom()->format('H:i:s'),
                        'hora_fin' => $claseExistente->getHoraFinCustom()->format('H:i:s'),
                        'tipo' => true,
                        'observacion' => $claseExistente->getObservacion(),
                        'modalidad' => $modalidad->getId(),
                        'horario' => null,
                        'duplicada' => true
                    ];
                } else {
                    $claseHorario = new \App\Entity\ClaseHorario();
                    $claseHorario->setCurso($curso);
                    $claseHorario->setModalidad($modalidad);
                    $claseHorario->setTipo(1);
                    $claseHorario->setObservacion($payloadEspecial['observacion'] ?? '');
                    $claseHorario->setHorario(null);
                    $claseHorario->setFecha(new \DateTime($fechaClase));
                    $claseHorario->setHoraInicioCustom($horaInicio);
                    $claseHorario->setHoraFinCustom($horaFin);

                    // SOLO persistir, NO hacer flush todavía
                    $em->persist($claseHorario);

                    // Crear la asistencia para todos los alumnos ANTES del flush
                    foreach ($cursadas as $cursada) {
                        $asistencia = new \App\Entity\Asistencia();
                        $asistencia->setCursada($cursada);
                        $asistencia->setClaseHorario($claseHorario);
                        $asistencia->setPresentismo($presentismoPresente);
                        $em->persist($asistencia);
                    }

                    $clasesCreadas[] = [
                        'id' => null, // Será asignado después del flush
                        'fecha' => $fechaClase,
                        'hora_inicio' => $horaInicio->format('H:i:s'),
                        'hora_fin' => $horaFin->format('H:i:s'),
                        'tipo' => true,
                        'observacion' => $claseHorario->getObservacion(),
                        'modalidad' => $modalidad->getId(),
                        'horario' => null
                    ];
                }

            } else {
                // 8️⃣ Clases normales
                if (!$horarios) {
                    return new JsonResponse(['status'=>'error','errors'=>["No hay horarios configurados para el día {$diaActualEspanol}"]],400);
                }

                foreach ($horarios as $horario) {
                    $modalidad = $modalidades[0];

                    // Verificar si ya existe clase normal para ese curso, fecha y horario
                    $qb = $em->createQueryBuilder();
                    $claseExistente = $qb->select('ch')
                        ->from(\App\Entity\ClaseHorario::class, 'ch')
                        ->where('ch.curso = :curso')
                        ->andWhere('ch.tipo = 0')
                        ->andWhere('ch.horario = :horario')
                        ->andWhere('ch.fecha BETWEEN :inicioDia AND :finDia')
                        ->setParameters([
                            'curso' => $curso,
                            'horario' => $horario,
                            'inicioDia' => (clone $fecha)->setTime(0,0,0),
                            'finDia' => (clone $fecha)->setTime(23,59,59)
                        ])
                        ->getQuery()
                        ->getOneOrNullResult();

                    if ($claseExistente) {
                        $clasesCreadas[] = [
                            'id' => $claseExistente->getId(),
                            'fecha' => $claseExistente->getFecha()->format('Y-m-d'),
                            'hora_inicio' => $horario->getHorarioInicio(),
                            'hora_fin' => $horario->getHorarioFin(),
                            'tipo' => false,
                            'observacion' => $claseExistente->getObservacion(),
                            'modalidad' => $modalidad->getId(),
                            'horario' => [
                                'id' => $horario->getId(),
                                'dia' => $horario->getDia(),
                                'horario_inicio' => $horario->getHorarioInicio(),
                                'horario_fin' => $horario->getHorarioFin()
                            ],
                            'duplicada' => true
                        ];
                        continue;
                    }

                    $claseHorario = new \App\Entity\ClaseHorario();
                    $claseHorario->setCurso($curso);
                    $claseHorario->setModalidad($modalidad);
                    $claseHorario->setFecha(clone $fecha);
                    $claseHorario->setTipo(0);
                    $claseHorario->setObservacion("");
                    $claseHorario->setHorario($horario);
                    $em->persist($claseHorario);

                    foreach ($cursadas as $cursada) {
                        $asistencia = new \App\Entity\Asistencia();
                        $asistencia->setCursada($cursada);
                        $asistencia->setClaseHorario($claseHorario);
                        $asistencia->setPresentismo($presentismoPresente);
                        $em->persist($asistencia);
                    }

                    $clasesCreadas[] = [
                        'id' => null, // Será asignado después del flush
                        'fecha' => $claseHorario->getFecha()->format('Y-m-d'),
                        'hora_inicio' => $horario->getHorarioInicio(),
                        'hora_fin' => $horario->getHorarioFin(),
                        'tipo' => false,
                        'observacion' => $claseHorario->getObservacion(),
                        'modalidad' => $modalidad->getId(),
                        'horario' => [
                            'id' => $horario->getId(),
                            'dia' => $horario->getDia(),
                            'horario_inicio' => $horario->getHorarioInicio(),
                            'horario_fin' => $horario->getHorarioFin()
                        ]
                    ];
                }
            }

            // Flush final para persistir TODAS las entidades (ClaseHorario + Asistencias)
            $em->flush();

            // Actualizar los IDs en el array de respuesta después del flush
            foreach ($clasesCreadas as &$clase) {
                if ($clase['id'] === null) {
                    // Buscar la clase recién creada para obtener su ID
                    if ($clase['tipo']) {
                        // Clase especial
                        $claseDB = $em->getRepository(\App\Entity\ClaseHorario::class)
                            ->findOneBy([
                                'curso' => $curso,
                                'tipo' => 1,
                                'fecha' => new \DateTime($clase['fecha'])
                            ]);
                    } else {
                        // Clase normal
                        $claseDB = $em->getRepository(\App\Entity\ClaseHorario::class)
                            ->findOneBy([
                                'curso' => $curso,
                                'tipo' => 0,
                                'fecha' => new \DateTime($clase['fecha'])
                            ]);
                    }
                    if ($claseDB) {
                        $clase['id'] = $claseDB->getId();
                    }
                }
            }

            return new JsonResponse([
                'status' => 'ok',
                'mensaje' => "Clases creadas correctamente",
                'clases_creadas' => $clasesCreadas,
                'total_clases' => count($clasesCreadas)
            ], 201);

        } catch (\Exception $e) {
            return new JsonResponse([
                'status' => 'error',
                'errors' => ['Error al crear las clases: ' . $e->getMessage()]
            ], 500);
        }
    }





    //edita la modalidad seleccionada
    #[Route('/clasehorario/{id}/editar-modalidad', name: 'editar_modalidad_clase', methods: ['POST'])]
    public function editarModalidadClase(Request $request, EntityManagerInterface $em, int $id): JsonResponse
    {
        $claseHorario = $em->getRepository(\App\Entity\ClaseHorario::class)->find($id);

        if (!$claseHorario) {
            return $this->json(['success' => false, 'message' => 'ClaseHorario no encontrado'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $modalidadId = $data['modalidad_id'] ?? null;

        if (!$modalidadId) {
            return $this->json(['success' => false, 'message' => 'No se recibió modalidad'], 400);
        }

        $modalidad = $em->getRepository(\App\Entity\Modalidad::class)->find($modalidadId);

        if (!$modalidad) {
            return $this->json(['success' => false, 'message' => 'Modalidad no encontrada'], 404);
        }

        $claseHorario->setModalidad($modalidad);
        $em->persist($claseHorario);
        $em->flush();

        return $this->json(['success' => true, 'message' => 'Modalidad actualizada correctamente']);
    }

    #[Route('/lista/meses-disponibles/{cursoId}', name: 'meses_disponibles', methods: ['GET'])]
    public function mesesDisponibles(
        int $cursoId,
        CursoRepository $cursoRepo,
        ClaseHorarioRepository $claseHorarioRepo
    ): JsonResponse {
        $curso = $cursoRepo->find($cursoId);
        if (!$curso) {
            return $this->json(['error' => 'Curso no encontrado'], 404);
        }

        $todosLosModulos = $claseHorarioRepo->findBy(['curso' => $curso], ['fecha' => 'ASC']);

        if (empty($todosLosModulos)) {
            return $this->json([]);
        }

        // 📌 Array con nombres de meses en español
        $mesesNombres = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo',
            4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
            7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre',
            10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        $mesesSet = [];
        foreach ($todosLosModulos as $modulo) {
            $fecha = $modulo->getFecha();
            $clave = $fecha->format('Y-m'); // p.ej: "2025-09"
            $numeroMes = (int) $fecha->format('n'); // 1 a 12
            $texto = $mesesNombres[$numeroMes] . ' ' . $fecha->format('Y'); // Ej: "Septiembre 2025"
            $mesesSet[$clave] = $texto;
        }

        $meses = [];
        foreach ($mesesSet as $valor => $texto) {
            $meses[] = ['valor' => $valor, 'texto' => $texto];
        }

        return $this->json($meses);
    }


    /**
     * Obtiene asistencias por módulo filtradas por mes
     */
    #[Route('/lista/asistencias-por-modulo-mensual/{cursoId}', name: 'asistencias_por_modulo_mensual', methods: ['GET'])]
    public function asistenciasPorModuloMensual(
        int $cursoId,
        CursoRepository $cursoRepo,
        CursadaRepository $cursadaRepo,
        ClaseHorarioRepository $claseHorarioRepo,
        EntityManagerInterface $em,
        Request $request
    ): JsonResponse {
        $curso = $cursoRepo->find($cursoId);
        if (!$curso) {
            return $this->json(['error' => 'Curso no encontrado'], 404);
        }

        // Obtener el parámetro de mes (formato YYYY-MM)
        $mesParam = $request->query->get('mes');
        
        // Si no se especifica mes, obtener todos los módulos para poblar el selector
        if (!$mesParam) {
            // Obtener todos los módulos para extraer los meses disponibles
            $todosLosModulos = $claseHorarioRepo->findBy(['curso' => $curso], ['fecha' => 'ASC']);
            
            if (empty($todosLosModulos)) {
                return $this->json([]);
            }

            // Obtener el primer mes disponible
            $primerModulo = $todosLosModulos[0];
            $primerFecha = $primerModulo->getFecha();
            $mesParam = $primerFecha->format('Y-m');
        }

        // Validar formato del mes
        if (!preg_match('/^\d{4}-\d{2}$/', $mesParam)) {
            return $this->json(['error' => 'Formato de mes inválido. Use YYYY-MM'], 400);
        }

        // Crear fechas de inicio y fin del mes
        [$año, $mes] = explode('-', $mesParam);
        
        try {
            $fechaInicio = new \DateTime("{$año}-{$mes}-01");
            $fechaFin = clone $fechaInicio;
            $fechaFin->modify('last day of this month')->setTime(23, 59, 59);
        } catch (\Exception $e) {
            return $this->json(['error' => 'Fecha inválida'], 400);
        }

        // Obtener módulos del mes específico, ordenados por fecha
        $queryBuilder = $claseHorarioRepo->createQueryBuilder('ch')
            ->where('ch.curso = :curso')
            ->andWhere('ch.fecha BETWEEN :fechaInicio AND :fechaFin')
            ->setParameter('curso', $curso)
            ->setParameter('fechaInicio', $fechaInicio)
            ->setParameter('fechaFin', $fechaFin)
            ->orderBy('ch.fecha', 'ASC')
            ->addOrderBy('ch.id', 'ASC');

        $modulos = $queryBuilder->getQuery()->getResult();

        // Si no hay módulos en el mes, devolver array vacío
        if (empty($modulos)) {
            return $this->json([]);
        }

        // Obtener todas las cursadas (alumnos) del curso
        $cursadas = $cursadaRepo->findBy(['curso' => $curso]);

        $data = [];

        foreach ($modulos as $modulo) {
            // Datos del módulo 
            $moduloData = [
                'id' => $modulo->getId(),
                'fecha' => $modulo->getFecha()->format('Y-m-d'),
                'tipo' => $modulo->isTipo() ? 'Especial' : 'Normal',
                'modalidad' => $modulo->getModalidad()?->getDescripcion(),
                'hora_inicio' => $this->obtenerHoraInicio($modulo),
                'hora_fin' => $this->obtenerHoraFin($modulo),
                'presentismos' => []
            ];

            // Presentismos de cada alumno en este módulo
            foreach ($cursadas as $cursada) {
                $alumno = $cursada->getAlumno();
                $persona = $alumno?->getPersona();

                $asistencia = $em->getRepository(\App\Entity\Asistencia::class)
                    ->findOneBy([
                        'cursada' => $cursada,
                        'claseHorario' => $modulo
                    ]);

                $presentismo = 'N'; // Por defecto "No marcado"
                if ($asistencia && $asistencia->getPresentismo()) {
                    $presentismo = $this->mapearPresentismo($asistencia->getPresentismo()->getDescripcion());
                }

                $moduloData['presentismos'][] = [
                    'cursada_id' => $cursada->getId(),
                    'nombre' => $persona?->getNombre() ?? 'Sin nombre',
                    'apellido' => $persona?->getApellido() ?? 'Sin apellido',
                    'dni' => $persona?->getDniPasaporte() ?? 'Sin DNI',
                    'presentismo' => $presentismo, 
                    'observacion' => $asistencia?->getObservacion() ?? '',
                ];
            }

            $data[] = $moduloData;
        }

        return $this->json($data);
    }

    /**
     * Obtiene la hora de inicio de un módulo
     */
    private function obtenerHoraInicio(\App\Entity\ClaseHorario $modulo): ?string
    {
        if ($modulo->isTipo()) {
            // Clase especial - usa hora custom
            $horaCustom = $modulo->getHoraInicioCustom();
            if ($horaCustom instanceof \DateTimeInterface) {
                return $horaCustom->format('H:i');
            }
            return $horaCustom;
        } else {
            // Clase normal - usa horario del curso
            $horario = $modulo->getHorario();
            if ($horario) {
                $horaInicio = $horario->getHorarioInicio();
                if ($horaInicio instanceof \DateTimeInterface) {
                    return $horaInicio->format('H:i');
                }
                return $horaInicio;
            }
        }
        return null;
    }

    /**
     * Obtiene la hora de fin de un módulo
     */
    private function obtenerHoraFin(\App\Entity\ClaseHorario $modulo): ?string
    {
        if ($modulo->isTipo()) {
            // Clase especial - usa hora custom
            $horaCustom = $modulo->getHoraFinCustom();
            if ($horaCustom instanceof \DateTimeInterface) {
                return $horaCustom->format('H:i');
            }
            return $horaCustom;
        } else {
            // Clase normal - usa horario del curso
            $horario = $modulo->getHorario();
            if ($horario) {
                $horaFin = $horario->getHorarioFin();
                if ($horaFin instanceof \DateTimeInterface) {
                    return $horaFin->format('H:i');
                }
                return $horaFin;
            }
        }
        return null;
    }

    /**
     * Mapea las descripciones de presentismo a códigos
     */
    private function mapearPresentismo(string $descripcion): string
    {
        $descripcionLower = strtolower(trim($descripcion));
        
        switch ($descripcionLower) {
            case 'presente':
            case 'asistió':
                return 'P';
            case 'ausente':
            case 'falta':
                return 'A';
            case 'media falta':
            case 'tarde':
                return 'T';
            case 'justificada':
            case 'justificado':
                return 'J';
            case 'ausente justificada':
            case 'ausente justificado':
                return 'AJ';
            default:
                return 'N';
        }
    }

    /**
     * Ruta actualizada para la vista de lista mensual
     */
    #[Route('/lista-mensual/{curso_id}', name: 'app_lista_mensual')]
    public function listaAsistenciaMensual(int $curso_id, CursoRepository $cursoRepository): Response
    {
        $curso = $cursoRepository->find($curso_id);

        if (!$curso) {
            throw $this->createNotFoundException('Curso no encontrado');
        }

        return $this->render('vistasdocente/lista_mensual.html.twig', [
            'curso' => $curso,
        ]);
    }
}




