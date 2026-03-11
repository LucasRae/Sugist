<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/alumno' => [[['_route' => 'app_alumno_index', '_controller' => 'App\\Controller\\AlumnoController::index'], null, ['GET' => 0], null, true, false, null]],
        '/alumno/alumno/new' => [[['_route' => 'app_alumno_new', '_controller' => 'App\\Controller\\AlumnoController::new'], null, null, null, false, false, null]],
        '/asignatura' => [[['_route' => 'app_asignatura_index', '_controller' => 'App\\Controller\\AsignaturaController::index'], null, ['GET' => 0], null, true, false, null]],
        '/asignatura/new' => [[['_route' => 'app_asignatura_new', '_controller' => 'App\\Controller\\AsignaturaController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/asistencia' => [[['_route' => 'app_asistencia_index', '_controller' => 'App\\Controller\\AsistenciaController::index'], null, ['GET' => 0], null, true, false, null]],
        '/asistencia/new' => [[['_route' => 'app_asistencia_new', '_controller' => 'App\\Controller\\AsistenciaController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/carreras' => [[['_route' => 'app_carreras_index', '_controller' => 'App\\Controller\\CarrerasController::index'], null, ['GET' => 0], null, true, false, null]],
        '/carreras/new' => [[['_route' => 'app_carreras_new', '_controller' => 'App\\Controller\\CarrerasController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/clase/horario' => [[['_route' => 'app_clase_horario_index', '_controller' => 'App\\Controller\\ClaseHorarioController::index'], null, ['GET' => 0], null, true, false, null]],
        '/clase/horario/new' => [[['_route' => 'app_clase_horario_new', '_controller' => 'App\\Controller\\ClaseHorarioController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/comision' => [[['_route' => 'app_comision_index', '_controller' => 'App\\Controller\\ComisionController::index'], null, ['GET' => 0], null, true, false, null]],
        '/comision/new' => [[['_route' => 'app_comision_new', '_controller' => 'App\\Controller\\ComisionController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/correlativa' => [[['_route' => 'app_correlativa_index', '_controller' => 'App\\Controller\\CorrelativaController::index'], null, ['GET' => 0], null, true, false, null]],
        '/correlativa/new' => [[['_route' => 'app_correlativa_new', '_controller' => 'App\\Controller\\CorrelativaController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/cursada' => [[['_route' => 'app_cursada_index', '_controller' => 'App\\Controller\\CursadaController::index'], null, ['GET' => 0], null, true, false, null]],
        '/cursada/new' => [[['_route' => 'app_cursada_new', '_controller' => 'App\\Controller\\CursadaController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/cursadadocente' => [[['_route' => 'app_cursada_docente_index', '_controller' => 'App\\Controller\\CursadaDocenteController::index'], null, ['GET' => 0], null, true, false, null]],
        '/cursadadocente/new' => [[['_route' => 'app_cursada_docente_new', '_controller' => 'App\\Controller\\CursadaDocenteController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/curso' => [[['_route' => 'app_curso_index', '_controller' => 'App\\Controller\\CursoController::index'], null, ['GET' => 0], null, true, false, null]],
        '/curso/new' => [[['_route' => 'app_curso_new', '_controller' => 'App\\Controller\\CursoController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/docente' => [[['_route' => 'app_docente_index', '_controller' => 'App\\Controller\\DocenteController::index'], null, ['GET' => 0], null, true, false, null]],
        '/docente/new' => [[['_route' => 'app_docente_new', '_controller' => 'App\\Controller\\DocenteController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/evaluacion' => [[['_route' => 'app_evaluacion_index', '_controller' => 'App\\Controller\\EvaluacionController::index'], null, ['GET' => 0], null, true, false, null]],
        '/evaluacion/new' => [[['_route' => 'app_evaluacion_new', '_controller' => 'App\\Controller\\EvaluacionController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/examen/alumno' => [[['_route' => 'app_examen_alumno_index', '_controller' => 'App\\Controller\\ExamenAlumnoController::index'], null, ['GET' => 0], null, true, false, null]],
        '/examen/alumno/new' => [[['_route' => 'app_examen_alumno_new', '_controller' => 'App\\Controller\\ExamenAlumnoController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/examen/final' => [[['_route' => 'app_examen_final_index', '_controller' => 'App\\Controller\\ExamenFinalController::index'], null, ['GET' => 0], null, true, false, null]],
        '/examen/final/new' => [[['_route' => 'app_examen_final_new', '_controller' => 'App\\Controller\\ExamenFinalController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/habilitante' => [[['_route' => 'app_habilitante_index', '_controller' => 'App\\Controller\\HabilitanteController::index'], null, ['GET' => 0], null, true, false, null]],
        '/habilitante/new' => [[['_route' => 'app_habilitante_new', '_controller' => 'App\\Controller\\HabilitanteController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/home' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\HomeController::index'], null, null, null, false, false, null]],
        '/horario' => [[['_route' => 'app_horario_index', '_controller' => 'App\\Controller\\HorarioController::index'], null, ['GET' => 0], null, true, false, null]],
        '/horario/new' => [[['_route' => 'app_horario_new', '_controller' => 'App\\Controller\\HorarioController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/instituto' => [[['_route' => 'app_instituto_index', '_controller' => 'App\\Controller\\InstitutoController::index'], null, ['GET' => 0], null, true, false, null]],
        '/instituto/new' => [[['_route' => 'app_instituto_new', '_controller' => 'App\\Controller\\InstitutoController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/localidad' => [[['_route' => 'app_localidad_index', '_controller' => 'App\\Controller\\LocalidadController::index'], null, ['GET' => 0], null, true, false, null]],
        '/localidad/new' => [[['_route' => 'app_localidad_new', '_controller' => 'App\\Controller\\LocalidadController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/modalidad' => [[['_route' => 'app_modalidad_index', '_controller' => 'App\\Controller\\ModalidadController::index'], null, ['GET' => 0], null, true, false, null]],
        '/modalidad/new' => [[['_route' => 'app_modalidad_new', '_controller' => 'App\\Controller\\ModalidadController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/nota' => [[['_route' => 'app_nota_index', '_controller' => 'App\\Controller\\NotaController::index'], null, ['GET' => 0], null, true, false, null]],
        '/nota/new' => [[['_route' => 'app_nota_new', '_controller' => 'App\\Controller\\NotaController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/pais' => [[['_route' => 'app_pais_index', '_controller' => 'App\\Controller\\PaisController::index'], null, ['GET' => 0], null, true, false, null]],
        '/pais/new' => [[['_route' => 'app_pais_new', '_controller' => 'App\\Controller\\PaisController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/persona' => [[['_route' => 'app_persona_index', '_controller' => 'App\\Controller\\PersonaController::index'], null, ['GET' => 0], null, true, false, null]],
        '/persona/new' => [[['_route' => 'app_persona_new', '_controller' => 'App\\Controller\\PersonaController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/presentismo' => [[['_route' => 'app_presentismo_index', '_controller' => 'App\\Controller\\PresentismoController::index'], null, ['GET' => 0], null, true, false, null]],
        '/presentismo/new' => [[['_route' => 'app_presentismo_new', '_controller' => 'App\\Controller\\PresentismoController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/provincia' => [[['_route' => 'app_provincia_index', '_controller' => 'App\\Controller\\ProvinciaController::index'], null, ['GET' => 0], null, true, false, null]],
        '/provincia/new' => [[['_route' => 'app_provincia_new', '_controller' => 'App\\Controller\\ProvinciaController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/region' => [[['_route' => 'app_region_index', '_controller' => 'App\\Controller\\RegionController::index'], null, ['GET' => 0], null, true, false, null]],
        '/region/new' => [[['_route' => 'app_region_new', '_controller' => 'App\\Controller\\RegionController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/revista' => [[['_route' => 'app_revista_index', '_controller' => 'App\\Controller\\RevistaController::index'], null, ['GET' => 0], null, true, false, null]],
        '/revista/new' => [[['_route' => 'app_revista_new', '_controller' => 'App\\Controller\\RevistaController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/rol' => [[['_route' => 'app_rol_index', '_controller' => 'App\\Controller\\RolController::index'], null, ['GET' => 0], null, true, false, null]],
        '/rol/new' => [[['_route' => 'app_rol_new', '_controller' => 'App\\Controller\\RolController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/tecnicatura' => [[['_route' => 'app_tecnicatura_index', '_controller' => 'App\\Controller\\TecnicaturaController::index'], null, ['GET' => 0], null, true, false, null]],
        '/tecnicatura/new' => [[['_route' => 'app_tecnicatura_new', '_controller' => 'App\\Controller\\TecnicaturaController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/telefono' => [[['_route' => 'app_telefono_index', '_controller' => 'App\\Controller\\TelefonoController::index'], null, ['GET' => 0], null, true, false, null]],
        '/telefono/new' => [[['_route' => 'app_telefono_new', '_controller' => 'App\\Controller\\TelefonoController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/titulo' => [[['_route' => 'app_titulo_index', '_controller' => 'App\\Controller\\TituloController::index'], null, ['GET' => 0], null, true, false, null]],
        '/titulo/new' => [[['_route' => 'app_titulo_new', '_controller' => 'App\\Controller\\TituloController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/turno' => [[['_route' => 'app_turno_index', '_controller' => 'App\\Controller\\TurnoController::index'], null, ['GET' => 0], null, true, false, null]],
        '/turno/new' => [[['_route' => 'app_turno_new', '_controller' => 'App\\Controller\\TurnoController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/user' => [[['_route' => 'app_user_index', '_controller' => 'App\\Controller\\UserController::index'], null, ['GET' => 0], null, true, false, null]],
        '/user/new' => [[['_route' => 'app_user_new', '_controller' => 'App\\Controller\\UserController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/vistas' => [[['_route' => 'app_vistas', '_controller' => 'App\\Controller\\VistasController::index'], null, null, null, false, false, null]],
        '/nuevatecnicatura' => [[['_route' => 'crear_tecnicatura', '_controller' => 'App\\Controller\\VistasController::create2'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/upload-pdf' => [[['_route' => 'upload_pdf', '_controller' => 'App\\Controller\\VistasController::uploadPdf'], null, ['POST' => 0], null, false, false, null]],
        '/asignatura-pdf' => [[['_route' => 'asignatura_pdf', '_controller' => 'App\\Controller\\VistasController::asignaturasPdf'], null, ['POST' => 0], null, false, false, null]],
        '/api/pdf-list' => [[['_route' => 'pdf_list', '_controller' => 'App\\Controller\\VistasController::list'], null, null, null, false, false, null]],
        '/vistascursada' => [[['_route' => 'app_vistascursada', '_controller' => 'App\\Controller\\VistascursadaController::index'], null, null, null, false, false, null]],
        '/vistasdocente' => [[['_route' => 'app_vistasdocente', '_controller' => 'App\\Controller\\VistasdocenteController::index'], null, null, null, false, false, null]],
        '/editar' => [[['_route' => 'nota_editar', '_controller' => 'App\\Controller\\VistasdocenteController::editarNota'], null, ['POST' => 0], null, false, false, null]],
        '/cursada/estado/editar' => [[['_route' => 'actualizar_estado_cursada', '_controller' => 'App\\Controller\\VistasdocenteController::actualizarEstado'], null, ['POST' => 0], null, false, false, null]],
        '/nuevalista' => [[['_route' => 'app_nuevalista', '_controller' => 'App\\Controller\\VistasdocenteController::listaNueva'], null, null, null, false, false, null]],
        '/clasehorario' => [[['_route' => 'app_nueva_clase_horario', '_controller' => 'App\\Controller\\VistasdocenteController::newClaseHorario'], null, ['POST' => 0], null, false, false, null]],
        '/guardar-asistencias' => [[['_route' => 'guardar_asistencias', '_controller' => 'App\\Controller\\VistasdocenteController::guardarAsistencias'], null, ['POST' => 0], null, false, false, null]],
        '/lista/guardar-asistencias' => [[['_route' => 'guardar_asistenciasLista', '_controller' => 'App\\Controller\\VistasdocenteController::guardarAsistenciasListas'], null, ['POST' => 0], null, false, false, null]],
        '/vistasestudiante' => [[['_route' => 'app_vistasestudiante', '_controller' => 'App\\Controller\\VistasestudianteController::index'], null, null, null, false, false, null]],
        '/buscar-estudiante' => [[['_route' => 'buscar_estudiante', '_controller' => 'App\\Controller\\VistasestudianteController::buscarEstudiante'], null, ['GET' => 0], null, false, false, null]],
        '/buscar_estudiantes_filtros' => [[['_route' => 'buscar_estudiantes_filtros', '_controller' => 'App\\Controller\\VistasestudianteController::buscarEstudiantesFiltros'], null, ['GET' => 0], null, false, false, null]],
        '/new' => [[['_route' => 'nuevo_final', '_controller' => 'App\\Controller\\VistasestudianteController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/vistasmesas' => [[['_route' => 'app_vistasmesas', '_controller' => 'App\\Controller\\VistasmesasController::index'], null, null, null, false, false, null]],
        '/mesa' => [[['_route' => 'crear_mesa_form', '_controller' => 'App\\Controller\\VistasmesasController::crearMesaForm'], null, null, null, false, false, null]],
        '/api/docentes' => [[['_route' => 'api_docentes', '_controller' => 'App\\Controller\\VistasmesasController::apiDocentes'], null, null, null, false, false, null]],
        '/api/docentes/libres' => [[['_route' => 'api_docentes_libres', '_controller' => 'App\\Controller\\VistasmesasController::apiDocentesLibres'], null, null, null, false, false, null]],
        '/vistaspersona' => [[['_route' => 'app_vistaspersona', '_controller' => 'App\\Controller\\VistaspersonaController::index'], null, null, null, false, false, null]],
        '/nuevapersona' => [[['_route' => 'crear_persona', '_controller' => 'App\\Controller\\VistaspersonaController::nuevapersona'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/nuevodocente' => [[['_route' => 'crear_docente', '_controller' => 'App\\Controller\\VistaspersonaController::nuevodocente'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/nuevoalumno' => [[['_route' => 'crear_alumno', '_controller' => 'App\\Controller\\VistaspersonaController::nuevoalumno'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/nuevacarreras' => [[['_route' => 'crear_carreras', '_controller' => 'App\\Controller\\VistaspersonaController::nuevacarreras'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/vistaspreinscriptos' => [[['_route' => 'app_vistaspreinscriptos', '_controller' => 'App\\Controller\\VistaspreinscriptosController::index'], null, null, null, false, false, null]],
        '/vistaspreinscriptos/clear_files' => [[['_route' => 'app_vistaspreinscriptos_clear_files', '_controller' => 'App\\Controller\\VistaspreinscriptosController::clearCsvFiles'], null, ['POST' => 0], null, false, false, null]],
        '/vistaspreinscriptos/generate_filtered' => [[['_route' => 'app_vistaspreinscriptos_generate_filtered', '_controller' => 'App\\Controller\\VistaspreinscriptosController::generateFilteredCsv'], null, ['POST' => 0], null, false, false, null]],
        '/vistaspreinscriptos/copy_and_modify' => [[['_route' => 'app_vistaspreinscriptos_copy_and_modify', '_controller' => 'App\\Controller\\VistaspreinscriptosController::copyAndModifyCsv'], null, ['POST' => 0], null, false, false, null]],
        '/vistaspreinscriptos/read_copied' => [[['_route' => 'app_vistaspreinscriptos_read_copied', '_controller' => 'App\\Controller\\VistaspreinscriptosController::readCopiedCsv'], null, ['POST' => 0], null, false, false, null]],
        '/vistaspreinscriptos/generate' => [[['_route' => 'app_vistaspreinscriptos_generate', '_controller' => 'App\\Controller\\VistaspreinscriptosController::generateCsvFiles'], null, null, null, false, false, null]],
        '/vistaspreinscriptos/list' => [[['_route' => 'app_vistaspreinscriptos_list', '_controller' => 'App\\Controller\\VistaspreinscriptosController::listFiles'], null, null, null, false, false, null]],
        '/_profiler' => [[['_route' => '_profiler_home', '_controller' => 'web_profiler.controller.profiler::homeAction'], null, null, null, true, false, null]],
        '/_profiler/search' => [[['_route' => '_profiler_search', '_controller' => 'web_profiler.controller.profiler::searchAction'], null, null, null, false, false, null]],
        '/_profiler/search_bar' => [[['_route' => '_profiler_search_bar', '_controller' => 'web_profiler.controller.profiler::searchBarAction'], null, null, null, false, false, null]],
        '/_profiler/phpinfo' => [[['_route' => '_profiler_phpinfo', '_controller' => 'web_profiler.controller.profiler::phpinfoAction'], null, null, null, false, false, null]],
        '/_profiler/open' => [[['_route' => '_profiler_open_file', '_controller' => 'web_profiler.controller.profiler::openAction'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/a(?'
                    .'|lumno/([^/]++)(?'
                        .'|(*:29)'
                        .'|/edit(*:41)'
                        .'|(*:48)'
                    .')'
                    .'|si(?'
                        .'|gnatura/([^/]++)(?'
                            .'|(*:80)'
                            .'|/edit(*:92)'
                            .'|(*:99)'
                        .')'
                        .'|stencia/([^/]++)(?'
                            .'|(*:126)'
                            .'|/edit(*:139)'
                            .'|(*:147)'
                        .')'
                    .')'
                    .'|ddcorrelativa/([^/]++)/otro/([^/]++)(*:193)'
                .')'
                .'|/c(?'
                    .'|arreras/([^/]++)(?'
                        .'|(*:226)'
                        .'|/edit(*:239)'
                        .'|(*:247)'
                    .')'
                    .'|lase/horario/([^/]++)(?'
                        .'|(*:280)'
                        .'|/edit(*:293)'
                        .'|(*:301)'
                    .')'
                    .'|o(?'
                        .'|mision(?'
                            .'|/([^/]++)(?'
                                .'|(*:335)'
                                .'|/edit(*:348)'
                                .'|(*:356)'
                            .')'
                            .'|es(?:/([^/]++))?(*:381)'
                        .')'
                        .'|rrelativa/([^/]++)(?'
                            .'|(*:411)'
                            .'|/edit(*:424)'
                            .'|(*:432)'
                        .')'
                    .')'
                    .'|urs(?'
                        .'|ada(?'
                            .'|/(?'
                                .'|([^/]++)(?'
                                    .'|(*:469)'
                                    .'|/edit(*:482)'
                                    .'|(*:490)'
                                .')'
                                .'|horario/(?'
                                    .'|nuevo/([^/]++)(*:524)'
                                    .'|editar/([^/]++)(*:547)'
                                .')'
                            .')'
                            .'|docente/([^/]++)(?'
                                .'|(*:576)'
                                .'|/edit(*:589)'
                                .'|(*:597)'
                            .')'
                            .'|s/curso/([^/]++)(*:622)'
                        .')'
                        .'|o(?'
                            .'|/([^/]++)(?'
                                .'|(*:647)'
                                .'|/(?'
                                    .'|edit(*:663)'
                                    .'|comision(?:/([^/]++))?(*:693)'
                                .')'
                                .'|(*:702)'
                            .')'
                            .'|docente(?:/([^/]++))?(*:732)'
                        .')'
                    .')'
                .')'
                .'|/docente/([^/]++)(?'
                    .'|(*:763)'
                    .'|/edit(*:776)'
                    .'|(*:784)'
                .')'
                .'|/e(?'
                    .'|valuacion/(?'
                        .'|([^/]++)(?'
                            .'|(*:822)'
                            .'|/edit(*:835)'
                            .'|(*:843)'
                        .')'
                        .'|nueva/([^/]++)(*:866)'
                        .'|([^/]++)/e(?'
                            .'|ditar(*:892)'
                            .'|liminar(*:907)'
                        .')'
                    .')'
                    .'|xamen/(?'
                        .'|alumno/([^/]++)(?'
                            .'|(*:944)'
                            .'|/edit(*:957)'
                            .'|(*:965)'
                        .')'
                        .'|final/(?'
                            .'|([^/]++)(?'
                                .'|(*:994)'
                                .'|/edit(*:1007)'
                            .')'
                            .'|api/([^/]++)/finalizar(*:1039)'
                            .'|([^/]++)(*:1056)'
                        .')'
                    .')'
                    .'|ditarc(?'
                        .'|urs(?'
                            .'|ada(?'
                                .'|docente/([^/]++)/([^/]++)(*:1113)'
                                .'|/([^/]++)/curso(?:([^/]++))?(*:1150)'
                            .')'
                            .'|o/([^/]++)(*:1170)'
                        .')'
                        .'|omision/([^/]++)/([^/]++)(*:1205)'
                    .')'
                .')'
                .'|/h(?'
                    .'|abilitante/([^/]++)(?'
                        .'|(*:1243)'
                        .'|/edit(*:1257)'
                        .'|(*:1266)'
                    .')'
                    .'|orario/([^/]++)(?'
                        .'|(*:1294)'
                        .'|/edit(*:1308)'
                        .'|(*:1317)'
                    .')'
                .')'
                .'|/instituto/([^/]++)(?'
                    .'|(*:1350)'
                    .'|/edit(*:1364)'
                    .'|(*:1373)'
                .')'
                .'|/localidad/([^/]++)(?'
                    .'|(*:1405)'
                    .'|/edit(*:1419)'
                    .'|(*:1428)'
                .')'
                .'|/modalidad/([^/]++)(?'
                    .'|(*:1460)'
                    .'|/edit(*:1474)'
                    .'|(*:1483)'
                .')'
                .'|/nota/([^/]++)(?'
                    .'|(*:1510)'
                    .'|/edit(*:1524)'
                    .'|(*:1533)'
                .')'
                .'|/p(?'
                    .'|ais/([^/]++)(?'
                        .'|(*:1563)'
                        .'|/edit(*:1577)'
                        .'|(*:1586)'
                    .')'
                    .'|ersona/([^/]++)(?'
                        .'|(*:1614)'
                        .'|/edit(*:1628)'
                        .'|(*:1637)'
                    .')'
                    .'|r(?'
                        .'|esentismo/([^/]++)(?'
                            .'|(*:1672)'
                            .'|/edit(*:1686)'
                            .'|(*:1695)'
                        .')'
                        .'|ovincia/([^/]++)(?'
                            .'|(*:1724)'
                            .'|/edit(*:1738)'
                            .'|(*:1747)'
                        .')'
                    .')'
                .')'
                .'|/r(?'
                    .'|e(?'
                        .'|gion/([^/]++)(?'
                            .'|(*:1784)'
                            .'|/edit(*:1798)'
                            .'|(*:1807)'
                        .')'
                        .'|vista/([^/]++)(?'
                            .'|(*:1834)'
                            .'|/edit(*:1848)'
                            .'|(*:1857)'
                        .')'
                    .')'
                    .'|ol/([^/]++)(?'
                        .'|(*:1882)'
                        .'|/edit(*:1896)'
                        .'|(*:1905)'
                    .')'
                .')'
                .'|/t(?'
                    .'|e(?'
                        .'|cnicat(?'
                            .'|ura/([^/]++)(?'
                                .'|(*:1949)'
                                .'|/edit(*:1963)'
                                .'|(*:1972)'
                            .')'
                            .'|(?:/([^/]++))?(*:1996)'
                        .')'
                        .'|lefono/([^/]++)(?'
                            .'|(*:2024)'
                            .'|/edit(*:2038)'
                            .'|(*:2047)'
                        .')'
                    .')'
                    .'|itulo/([^/]++)(?'
                        .'|(*:2075)'
                        .'|/edit(*:2089)'
                        .'|(*:2098)'
                    .')'
                    .'|urno/([^/]++)(?'
                        .'|(*:2124)'
                        .'|/edit(*:2138)'
                        .'|(*:2147)'
                    .')'
                .')'
                .'|/user/([^/]++)(?'
                    .'|(*:2175)'
                    .'|/edit(*:2189)'
                    .'|(*:2198)'
                .')'
                .'|/vi(?'
                    .'|stas/([^/]++)/tecnicatura(?:/([^/]++))?(*:2253)'
                    .'|ewcorrelativas/([^/]++)(*:2285)'
                .')'
                .'|/([^/]++)/edit/curso/([^/]++)(*:2324)'
                .'|/pasarlista/([^/]++)(*:2353)'
                .'|/horarios/(\\d+)(*:2377)'
                .'|/c(?'
                    .'|la(?'
                        .'|se(?'
                            .'|horario(?'
                                .'|/([^/]++)/(?'
                                    .'|borrar(*:2430)'
                                    .'|editar\\-modalidad(*:2456)'
                                .')'
                                .'|ById/([^/]++)(*:2479)'
                            .')'
                            .'|s\\-del\\-dia/(\\d+)(*:2506)'
                        .')'
                        .'|ve/([^/]++)/edit(*:2532)'
                    .')'
                    .'|rear\\-clases\\-automatica/([^/]++)(*:2575)'
                    .'|ursadaasignatura/([^/]++)/resolucion/([^/]++)/N2/([^/]++)/id/([^/]++)/anio/([^/]++)(*:2667)'
                .')'
                .'|/obtener\\-alumnos/([^/]++)(*:2703)'
                .'|/a(?'
                    .'|ctualizar\\-lista\\-alumnos/([^/]++)(?:/([^/]++))?(*:2765)'
                    .'|llclasehorario/([^/]++)(*:2797)'
                    .'|pi/asistencias\\-por\\-fecha/([^/]++)(*:2841)'
                .')'
                .'|/e(?'
                    .'|stadisticas/([^/]++)(*:2876)'
                    .'|ditar(?'
                        .'|alumno/([^/]++)(*:2908)'
                        .'|docente/([^/]++)(*:2933)'
                        .'|persona/([^/]++)(*:2958)'
                        .'|carreras/([^/]++)(*:2984)'
                    .')'
                    .'|xiste(?'
                        .'|Persona/([^/]++)(*:3018)'
                        .'|Alumno/([^/]++)(*:3042)'
                        .'|Carrera/([^/]++)(*:3067)'
                    .')'
                .')'
                .'|/lista(?'
                    .'|/(?'
                        .'|asistencias\\-por\\-modulo/([^/]++)(*:3124)'
                        .'|([^/]++)(*:3141)'
                        .'|meses\\-disponibles/([^/]++)(*:3177)'
                        .'|asistencias\\-por\\-modulo\\-mensual/([^/]++)(*:3228)'
                    .')'
                    .'|\\-mensual/([^/]++)(*:3256)'
                .')'
                .'|/m(?'
                    .'|iscursos/([^/]++)/([^/]++)(*:3297)'
                    .'|esa/([^/]++)/inscri(?'
                        .'|bir(*:3331)'
                        .'|ptos(*:3344)'
                    .')'
                .')'
                .'|/MiCursada/([^/]++)/MiComision(?:/([^/]++))?(*:3399)'
                .'|/v(?'
                    .'|istas(?'
                        .'|mesas/([^/]++)/guardar\\-inscriptos(*:3455)'
                        .'|preinscriptos/(?'
                            .'|edit(?'
                                .'|/([^/]++)(*:3497)'
                                .'|2/([^/]++)(*:3516)'
                                .'|3/([^/]++)(*:3535)'
                                .'|4/([^/]++)(*:3554)'
                                .'|5/([^/]++)(*:3573)'
                            .')'
                            .'|download/([^/]++)(*:3600)'
                        .')'
                    .')'
                    .'|erificarcomision/resolucion/([^/]++)/N2/([^/]++)/anio/([^/]++)(*:3673)'
                .')'
                .'|/nuev(?'
                    .'|a(?'
                        .'|\\-nota\\-final/([^/]++)(*:3717)'
                        .'|personaPre/([^/]++)/id/([^/]++)(*:3757)'
                        .'|/carreras/([^/]++)/dni/([^/]++)(*:3797)'
                    .')'
                    .'|oalumnoPre/([^/]++)/id/([^/]++)(*:3838)'
                .')'
                .'|/_(?'
                    .'|error/(\\d+)(?:\\.([^/]++))?(*:3879)'
                    .'|wdt/([^/]++)(*:3900)'
                    .'|profiler/([^/]++)(?'
                        .'|/(?'
                            .'|search/results(*:3947)'
                            .'|router(*:3962)'
                            .'|exception(?'
                                .'|(*:3983)'
                                .'|\\.css(*:3997)'
                            .')'
                        .')'
                        .'|(*:4008)'
                    .')'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        29 => [[['_route' => 'app_alumno_show', '_controller' => 'App\\Controller\\AlumnoController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        41 => [[['_route' => 'app_alumno_edit', '_controller' => 'App\\Controller\\AlumnoController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        48 => [[['_route' => 'app_alumno_delete', '_controller' => 'App\\Controller\\AlumnoController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        80 => [[['_route' => 'app_asignatura_show', '_controller' => 'App\\Controller\\AsignaturaController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        92 => [[['_route' => 'app_asignatura_edit', '_controller' => 'App\\Controller\\AsignaturaController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        99 => [[['_route' => 'app_asignatura_delete', '_controller' => 'App\\Controller\\AsignaturaController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        126 => [[['_route' => 'app_asistencia_show', '_controller' => 'App\\Controller\\AsistenciaController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        139 => [[['_route' => 'app_asistencia_edit', '_controller' => 'App\\Controller\\AsistenciaController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        147 => [[['_route' => 'app_asistencia_delete', '_controller' => 'App\\Controller\\AsistenciaController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        193 => [[['_route' => 'add_correlativa', '_controller' => 'App\\Controller\\VistasController::addCorrelativa'], ['asignatura_id', 'tecnicatura_id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        226 => [[['_route' => 'app_carreras_show', '_controller' => 'App\\Controller\\CarrerasController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        239 => [[['_route' => 'app_carreras_edit', '_controller' => 'App\\Controller\\CarrerasController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        247 => [[['_route' => 'app_carreras_delete', '_controller' => 'App\\Controller\\CarrerasController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        280 => [[['_route' => 'app_clase_horario_show', '_controller' => 'App\\Controller\\ClaseHorarioController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        293 => [[['_route' => 'app_clase_horario_edit', '_controller' => 'App\\Controller\\ClaseHorarioController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        301 => [[['_route' => 'app_clase_horario_delete', '_controller' => 'App\\Controller\\ClaseHorarioController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        335 => [[['_route' => 'app_comision_show', '_controller' => 'App\\Controller\\ComisionController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        348 => [[['_route' => 'app_comision_edit', '_controller' => 'App\\Controller\\ComisionController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        356 => [[['_route' => 'app_comision_delete', '_controller' => 'App\\Controller\\ComisionController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        381 => [[['_route' => 'crear_comision', 'tecnicatura_id' => null, '_controller' => 'App\\Controller\\VistascursadaController::createComision'], ['tecnicatura_id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        411 => [[['_route' => 'app_correlativa_show', '_controller' => 'App\\Controller\\CorrelativaController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        424 => [[['_route' => 'app_correlativa_edit', '_controller' => 'App\\Controller\\CorrelativaController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        432 => [[['_route' => 'app_correlativa_delete', '_controller' => 'App\\Controller\\CorrelativaController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        469 => [[['_route' => 'app_cursada_show', '_controller' => 'App\\Controller\\CursadaController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        482 => [[['_route' => 'app_cursada_edit', '_controller' => 'App\\Controller\\CursadaController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        490 => [[['_route' => 'app_cursada_delete', '_controller' => 'App\\Controller\\CursadaController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        524 => [[['_route' => 'app_vistascursada_horario_new', '_controller' => 'App\\Controller\\VistascursadaController::newHorarioDesdeCursada'], ['curso_id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        547 => [[['_route' => 'app_vistascursada_horario_edit', '_controller' => 'App\\Controller\\VistascursadaController::editHorario'], ['horario_id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        576 => [[['_route' => 'app_cursada_docente_show', '_controller' => 'App\\Controller\\CursadaDocenteController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        589 => [[['_route' => 'app_cursada_docente_edit', '_controller' => 'App\\Controller\\CursadaDocenteController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        597 => [[['_route' => 'app_cursada_docente_delete', '_controller' => 'App\\Controller\\CursadaDocenteController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        622 => [[['_route' => 'crear_cursada_directo', '_controller' => 'App\\Controller\\VistascursadaController::createCursada'], ['curso_id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        647 => [[['_route' => 'app_curso_show', '_controller' => 'App\\Controller\\CursoController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        663 => [[['_route' => 'app_curso_edit', '_controller' => 'App\\Controller\\CursoController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        693 => [[['_route' => 'crear_curso', 'tecnicatura_id' => null, 'comision_id' => null, '_controller' => 'App\\Controller\\VistascursadaController::createCurso'], ['tecnicatura_id', 'comision_id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        702 => [[['_route' => 'app_curso_delete', '_controller' => 'App\\Controller\\CursoController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        732 => [[['_route' => 'crear_cursada_docente', 'curso_id' => null, '_controller' => 'App\\Controller\\VistascursadaController::createCursadaDocente'], ['curso_id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        763 => [[['_route' => 'app_docente_show', '_controller' => 'App\\Controller\\DocenteController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        776 => [[['_route' => 'app_docente_edit', '_controller' => 'App\\Controller\\DocenteController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        784 => [[['_route' => 'app_docente_delete', '_controller' => 'App\\Controller\\DocenteController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        822 => [[['_route' => 'app_evaluacion_show', '_controller' => 'App\\Controller\\EvaluacionController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        835 => [[['_route' => 'app_evaluacion_edit', '_controller' => 'App\\Controller\\EvaluacionController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        843 => [[['_route' => 'app_evaluacion_delete', '_controller' => 'App\\Controller\\EvaluacionController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        866 => [[['_route' => 'evaluacion_nueva', '_controller' => 'App\\Controller\\VistasdocenteController::nuevaEvaluacion'], ['cursoId'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        892 => [[['_route' => 'editar_evaluacion', '_controller' => 'App\\Controller\\VistasdocenteController::editarEvaluacion'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        907 => [[['_route' => 'eliminar_evaluacion', '_controller' => 'App\\Controller\\VistasdocenteController::eliminarEvaluacion'], ['id'], ['POST' => 0], null, false, false, null]],
        944 => [[['_route' => 'app_examen_alumno_show', '_controller' => 'App\\Controller\\ExamenAlumnoController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        957 => [[['_route' => 'app_examen_alumno_edit', '_controller' => 'App\\Controller\\ExamenAlumnoController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        965 => [[['_route' => 'app_examen_alumno_delete', '_controller' => 'App\\Controller\\ExamenAlumnoController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        994 => [[['_route' => 'app_examen_final_show', '_controller' => 'App\\Controller\\ExamenFinalController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1007 => [[['_route' => 'app_examen_final_edit', '_controller' => 'App\\Controller\\ExamenFinalController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1039 => [[['_route' => 'api_finalizar_examen', '_controller' => 'App\\Controller\\ExamenFinalController::finalizarExamen'], ['id'], ['POST' => 0], null, false, false, null]],
        1056 => [[['_route' => 'app_examen_final_delete', '_controller' => 'App\\Controller\\ExamenFinalController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1113 => [[['_route' => 'editar_cursada_docente', '_controller' => 'App\\Controller\\VistascursadaController::editarCursadaDocente'], ['curso_id', 'cursada_docente_id'], null, null, false, true, null]],
        1150 => [[['_route' => 'editar_cursada', 'curso_id' => null, '_controller' => 'App\\Controller\\VistascursadaController::editarCursada'], ['cursada_id', 'curso_id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        1170 => [[['_route' => 'editar_curso', '_controller' => 'App\\Controller\\VistascursadaController::editarCurso'], ['curso_id'], ['GET' => 0, 'POST' => 1], null, true, true, null]],
        1205 => [[['_route' => 'editar_comision', '_controller' => 'App\\Controller\\VistascursadaController::editarComision'], ['comision_id', 'tecnicatura_id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        1243 => [[['_route' => 'app_habilitante_show', '_controller' => 'App\\Controller\\HabilitanteController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1257 => [[['_route' => 'app_habilitante_edit', '_controller' => 'App\\Controller\\HabilitanteController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1266 => [[['_route' => 'app_habilitante_delete', '_controller' => 'App\\Controller\\HabilitanteController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1294 => [[['_route' => 'app_horario_show', '_controller' => 'App\\Controller\\HorarioController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1308 => [[['_route' => 'app_horario_edit', '_controller' => 'App\\Controller\\HorarioController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1317 => [[['_route' => 'app_horario_delete', '_controller' => 'App\\Controller\\HorarioController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1350 => [[['_route' => 'app_instituto_show', '_controller' => 'App\\Controller\\InstitutoController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1364 => [[['_route' => 'app_instituto_edit', '_controller' => 'App\\Controller\\InstitutoController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1373 => [[['_route' => 'app_instituto_delete', '_controller' => 'App\\Controller\\InstitutoController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1405 => [[['_route' => 'app_localidad_show', '_controller' => 'App\\Controller\\LocalidadController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1419 => [[['_route' => 'app_localidad_edit', '_controller' => 'App\\Controller\\LocalidadController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1428 => [[['_route' => 'app_localidad_delete', '_controller' => 'App\\Controller\\LocalidadController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1460 => [[['_route' => 'app_modalidad_show', '_controller' => 'App\\Controller\\ModalidadController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1474 => [[['_route' => 'app_modalidad_edit', '_controller' => 'App\\Controller\\ModalidadController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1483 => [[['_route' => 'app_modalidad_delete', '_controller' => 'App\\Controller\\ModalidadController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1510 => [[['_route' => 'app_nota_show', '_controller' => 'App\\Controller\\NotaController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1524 => [[['_route' => 'app_nota_edit', '_controller' => 'App\\Controller\\NotaController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1533 => [[['_route' => 'app_nota_delete', '_controller' => 'App\\Controller\\NotaController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1563 => [[['_route' => 'app_pais_show', '_controller' => 'App\\Controller\\PaisController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1577 => [[['_route' => 'app_pais_edit', '_controller' => 'App\\Controller\\PaisController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1586 => [[['_route' => 'app_pais_delete', '_controller' => 'App\\Controller\\PaisController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1614 => [[['_route' => 'app_persona_show', '_controller' => 'App\\Controller\\PersonaController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1628 => [[['_route' => 'app_persona_edit', '_controller' => 'App\\Controller\\PersonaController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1637 => [[['_route' => 'app_persona_delete', '_controller' => 'App\\Controller\\PersonaController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1672 => [[['_route' => 'app_presentismo_show', '_controller' => 'App\\Controller\\PresentismoController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1686 => [[['_route' => 'app_presentismo_edit', '_controller' => 'App\\Controller\\PresentismoController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1695 => [[['_route' => 'app_presentismo_delete', '_controller' => 'App\\Controller\\PresentismoController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1724 => [[['_route' => 'app_provincia_show', '_controller' => 'App\\Controller\\ProvinciaController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1738 => [[['_route' => 'app_provincia_edit', '_controller' => 'App\\Controller\\ProvinciaController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1747 => [[['_route' => 'app_provincia_delete', '_controller' => 'App\\Controller\\ProvinciaController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1784 => [[['_route' => 'app_region_show', '_controller' => 'App\\Controller\\RegionController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1798 => [[['_route' => 'app_region_edit', '_controller' => 'App\\Controller\\RegionController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1807 => [[['_route' => 'app_region_delete', '_controller' => 'App\\Controller\\RegionController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1834 => [[['_route' => 'app_revista_show', '_controller' => 'App\\Controller\\RevistaController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1848 => [[['_route' => 'app_revista_edit', '_controller' => 'App\\Controller\\RevistaController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1857 => [[['_route' => 'app_revista_delete', '_controller' => 'App\\Controller\\RevistaController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1882 => [[['_route' => 'app_rol_show', '_controller' => 'App\\Controller\\RolController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1896 => [[['_route' => 'app_rol_edit', '_controller' => 'App\\Controller\\RolController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1905 => [[['_route' => 'app_rol_delete', '_controller' => 'App\\Controller\\RolController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1949 => [[['_route' => 'app_tecnicatura_show', '_controller' => 'App\\Controller\\TecnicaturaController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        1963 => [[['_route' => 'app_tecnicatura_edit', '_controller' => 'App\\Controller\\TecnicaturaController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        1972 => [[['_route' => 'app_tecnicatura_delete', '_controller' => 'App\\Controller\\TecnicaturaController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        1996 => [[['_route' => 'crear_asignatura', 'tecnicatura_id' => null, '_controller' => 'App\\Controller\\VistasController::create'], ['tecnicatura_id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        2024 => [[['_route' => 'app_telefono_show', '_controller' => 'App\\Controller\\TelefonoController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        2038 => [[['_route' => 'app_telefono_edit', '_controller' => 'App\\Controller\\TelefonoController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        2047 => [[['_route' => 'app_telefono_delete', '_controller' => 'App\\Controller\\TelefonoController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        2075 => [[['_route' => 'app_titulo_show', '_controller' => 'App\\Controller\\TituloController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        2089 => [[['_route' => 'app_titulo_edit', '_controller' => 'App\\Controller\\TituloController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        2098 => [[['_route' => 'app_titulo_delete', '_controller' => 'App\\Controller\\TituloController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        2124 => [[['_route' => 'app_turno_show', '_controller' => 'App\\Controller\\TurnoController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        2138 => [[['_route' => 'app_turno_edit', '_controller' => 'App\\Controller\\TurnoController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        2147 => [[['_route' => 'app_turno_delete', '_controller' => 'App\\Controller\\TurnoController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        2175 => [[['_route' => 'app_user_show', '_controller' => 'App\\Controller\\UserController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        2189 => [[['_route' => 'app_user_edit', '_controller' => 'App\\Controller\\UserController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        2198 => [[['_route' => 'app_user_delete', '_controller' => 'App\\Controller\\UserController::delete'], ['id'], ['POST' => 0], null, false, true, null]],
        2253 => [[['_route' => 'editar_asignatura', 'tecnicatura_id' => null, '_controller' => 'App\\Controller\\VistasController::edit'], ['id', 'tecnicatura_id'], null, null, false, true, null]],
        2285 => [[['_route' => 'view_correlativas', '_controller' => 'App\\Controller\\VistasController::viewCorrelativas'], ['asignatura_id'], ['GET' => 0], null, false, true, null]],
        2324 => [[['_route' => 'editar_asistencias', '_controller' => 'App\\Controller\\VistasdocenteController::editarAsistencia'], ['id', 'curso_id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        2353 => [[['_route' => 'app_pasarlista', '_controller' => 'App\\Controller\\VistasdocenteController::pasarlista'], ['curso_id'], null, null, false, true, null]],
        2377 => [[['_route' => 'horarios', '_controller' => 'App\\Controller\\VistasdocenteController::getHorariosApi'], ['cursoId'], ['GET' => 0], null, false, true, null]],
        2430 => [[['_route' => 'borrar_clase_horario', '_controller' => 'App\\Controller\\VistasdocenteController::borrarClaseHorario'], ['id'], ['DELETE' => 0], null, false, false, null]],
        2456 => [[['_route' => 'editar_modalidad_clase', '_controller' => 'App\\Controller\\VistasdocenteController::editarModalidadClase'], ['id'], ['POST' => 0], null, false, false, null]],
        2479 => [[['_route' => 'get_clase_horario_ById', '_controller' => 'App\\Controller\\VistasdocenteController::getClaseHorario'], ['id'], ['GET' => 0], null, false, true, null]],
        2506 => [[['_route' => 'clases_del_dia_curso', '_controller' => 'App\\Controller\\VistasdocenteController::getClasesDelDiaPorCurso'], ['cursoId'], ['GET' => 0], null, false, true, null]],
        2532 => [[['_route' => 'editar_usuario', '_controller' => 'App\\Controller\\VistasestudianteController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        2575 => [[['_route' => 'crear_clases_automatica', '_controller' => 'App\\Controller\\VistasdocenteController::crearClasesAutomatica'], ['cursoId'], ['POST' => 0], null, false, true, null]],
        2667 => [[['_route' => 'crear_asignaturasDe1', '_controller' => 'App\\Controller\\VistaspreinscriptosController::CrearCursadasDeAsignaturas'], ['dni', 'resolucion', 'N2', 'id', 'anio'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        2703 => [[['_route' => 'obtener_alumnos_qb', '_controller' => 'App\\Controller\\VistasdocenteController::obtenerAlumnosQB'], ['curso_id'], ['GET' => 0], null, false, true, null]],
        2765 => [[['_route' => 'actualizar_lista_alumnos_qb', 'clase_horario_id' => null, '_controller' => 'App\\Controller\\VistasdocenteController::actualizarListaAlumnosQB'], ['curso_id', 'clase_horario_id'], ['GET' => 0], null, false, true, null]],
        2797 => [[['_route' => 'all_clase_horario', '_controller' => 'App\\Controller\\VistasdocenteController::getAllClaseHorario'], ['cursoId'], ['GET' => 0], null, false, true, null]],
        2841 => [[['_route' => 'asistencias_por_fecha', '_controller' => 'App\\Controller\\VistasdocenteController::asistenciasPorFecha'], ['cursoId'], ['GET' => 0], null, false, true, null]],
        2876 => [[['_route' => 'estadisticas', '_controller' => 'App\\Controller\\VistasdocenteController::actualizarestadisticas'], ['curso_id'], ['GET' => 0], null, false, true, null]],
        2908 => [[['_route' => 'editar_alumno', '_controller' => 'App\\Controller\\VistaspersonaController::editarAlumno'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        2933 => [[['_route' => 'editar_docente', '_controller' => 'App\\Controller\\VistaspersonaController::editarDocente'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        2958 => [[['_route' => 'editar_persona', '_controller' => 'App\\Controller\\VistaspersonaController::editarPersona'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        2984 => [[['_route' => 'editar_carreras', '_controller' => 'App\\Controller\\VistaspersonaController::editarCarreras'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3018 => [[['_route' => 'persona_siguiente', '_controller' => 'App\\Controller\\VistaspreinscriptosController::siguientePersonaPer'], ['dni'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3042 => [[['_route' => 'alumno_siguiente', '_controller' => 'App\\Controller\\VistaspreinscriptosController::siguienteAlumno'], ['dni'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3067 => [[['_route' => 'carrera_siguiente', '_controller' => 'App\\Controller\\VistaspreinscriptosController::siguienteCarrera'], ['dni'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3124 => [[['_route' => 'asistencias_por_modulo', '_controller' => 'App\\Controller\\VistasdocenteController::asistenciasPorModulo'], ['cursoId'], ['GET' => 0], null, false, true, null]],
        3141 => [[['_route' => 'app_lista', '_controller' => 'App\\Controller\\VistasdocenteController::listaAsistencia'], ['curso_id'], null, null, false, true, null]],
        3177 => [[['_route' => 'meses_disponibles', '_controller' => 'App\\Controller\\VistasdocenteController::mesesDisponibles'], ['cursoId'], ['GET' => 0], null, false, true, null]],
        3228 => [[['_route' => 'asistencias_por_modulo_mensual', '_controller' => 'App\\Controller\\VistasdocenteController::asistenciasPorModuloMensual'], ['cursoId'], ['GET' => 0], null, false, true, null]],
        3256 => [[['_route' => 'app_lista_mensual', '_controller' => 'App\\Controller\\VistasdocenteController::listaAsistenciaMensual'], ['curso_id'], null, null, false, true, null]],
        3297 => [[['_route' => 'cursos_disponibles', '_controller' => 'App\\Controller\\VistasestudianteController::cursosDisponiblesAction'], ['Id', 'tecnicaturaId'], null, null, false, true, null]],
        3331 => [[['_route' => 'crear_inscripto_form', '_controller' => 'App\\Controller\\VistasmesasController::crearInscriptoForm'], ['mesa_id'], null, null, false, false, null]],
        3344 => [[['_route' => 'ver_inscriptos', '_controller' => 'App\\Controller\\VistasmesasController::verInscriptos'], ['mesa_id'], null, null, false, false, null]],
        3399 => [[['_route' => 'crear_MiCursada', 'tecnicatura_id' => null, 'comision_id' => null, '_controller' => 'App\\Controller\\VistasestudianteController::createCursada'], ['tecnicatura_id', 'comision_id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3455 => [[['_route' => 'guardar_inscriptos', '_controller' => 'App\\Controller\\VistasmesasController::guardarInscriptos'], ['mesa_id'], ['POST' => 0], null, false, false, null]],
        3497 => [[['_route' => 'app_vistaspreinscriptos_edit', '_controller' => 'App\\Controller\\VistaspreinscriptosController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3516 => [[['_route' => 'app_vistaspreinscriptos_edit2', '_controller' => 'App\\Controller\\VistaspreinscriptosController::edit2'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3535 => [[['_route' => 'app_vistaspreinscriptos_edit3', '_controller' => 'App\\Controller\\VistaspreinscriptosController::edit3'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3554 => [[['_route' => 'app_vistaspreinscriptos_edit4', '_controller' => 'App\\Controller\\VistaspreinscriptosController::edit4'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3573 => [[['_route' => 'app_vistaspreinscriptos_edit5', '_controller' => 'App\\Controller\\VistaspreinscriptosController::edit5'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3600 => [[['_route' => 'app_vistaspreinscriptos_download', '_controller' => 'App\\Controller\\VistaspreinscriptosController::download'], ['filename'], null, null, false, true, null]],
        3673 => [[['_route' => 'verificar_comision', '_controller' => 'App\\Controller\\VistaspreinscriptosController::verificarComision'], ['resolucion', 'N2', 'anio'], ['GET' => 0], null, false, true, null]],
        3717 => [[['_route' => 'nueva_notafinal_form', '_controller' => 'App\\Controller\\VistasmesasController::nuevaNotaFinalForm'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3757 => [[['_route' => 'crear_persona_pre', '_controller' => 'App\\Controller\\VistaspreinscriptosController::nuevapersonaPre'], ['dni', 'id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3797 => [[['_route' => 'crear_carrera_Pre', '_controller' => 'App\\Controller\\VistaspreinscriptosController::nuevacarreraPreinscripcion'], ['id', 'dni'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3838 => [[['_route' => 'crear_alumno_pre', '_controller' => 'App\\Controller\\VistaspreinscriptosController::nuevoalumnoPre'], ['dni', 'id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        3879 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        3900 => [[['_route' => '_wdt', '_controller' => 'web_profiler.controller.profiler::toolbarAction'], ['token'], null, null, false, true, null]],
        3947 => [[['_route' => '_profiler_search_results', '_controller' => 'web_profiler.controller.profiler::searchResultsAction'], ['token'], null, null, false, false, null]],
        3962 => [[['_route' => '_profiler_router', '_controller' => 'web_profiler.controller.router::panelAction'], ['token'], null, null, false, false, null]],
        3983 => [[['_route' => '_profiler_exception', '_controller' => 'web_profiler.controller.exception_panel::body'], ['token'], null, null, false, false, null]],
        3997 => [[['_route' => '_profiler_exception_css', '_controller' => 'web_profiler.controller.exception_panel::stylesheet'], ['token'], null, null, false, false, null]],
        4008 => [
            [['_route' => '_profiler', '_controller' => 'web_profiler.controller.profiler::panelAction'], ['token'], null, null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
