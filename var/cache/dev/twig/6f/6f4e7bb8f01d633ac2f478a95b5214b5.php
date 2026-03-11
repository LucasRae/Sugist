<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* vistascursada/index.html.twig */
class __TwigTemplate_e142a1fc05def7e1881798ce5894dac0 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'javascripts' => [$this, 'block_javascripts'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "vistascursada/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "vistascursada/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "vistascursada/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Hello VistascursadaController!";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 5
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
    <link rel=\"stylesheet\" href=\"";
        // line 6
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/Vistascursada.css"), "html", null, true);
        yield "\">
    ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 9
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 10
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
    

    ";
        // line 16
        yield "<script>
       

        function filterCursadas(comisionId) {
            let searchEstudiante = document.getElementById(\"searchAsignatura_\" + comisionId).value.toLowerCase();
            let table = document.getElementById(\"tablaCursada_\" + comisionId); // Obtener la tabla de cursadas específica
            let rows = table.getElementsByTagName(\"tr\");

            for (let i = 2; i < rows.length; i++) { // Comienza en 2 para omitir los encabezados
                let cells = rows[i].getElementsByTagName(\"td\");
                if (cells.length > 0) {
                    let estudiante = cells[1].textContent.toLowerCase(); // Cambiado a la columna de estudiante

                    if (estudiante.includes(searchEstudiante)) {
                        rows[i].style.display = \"\";
                    } else {
                        rows[i].style.display = \"none\";
                    }
                }
            }
        }


       document.addEventListener('DOMContentLoaded', function() {

    // 1️⃣ Ocultar todo al inicio
    document.querySelectorAll('[id^=\"contenedor-comisiones-\"], [id^=\"contenedorCursada_\"]').forEach(div => {
        div.style.display = 'none';
    });

    // Mostrar solo tecnicaturas
    const contenedorTec = document.getElementById('contenedor-tecnicaturas');
    if (contenedorTec) contenedorTec.style.display = 'block';

    const search = document.getElementById('searchs');
    if (search) search.style.display = 'block';

    // 2️⃣ Mostrar según Twig si existen variables definidas
    ";
        // line 54
        if ((array_key_exists("comId", $context) &&  !(null === (isset($context["comId"]) || array_key_exists("comId", $context) ? $context["comId"] : (function () { throw new RuntimeError('Variable "comId" does not exist.', 54, $this->source); })())))) {
            // line 55
            yield "        showCursada(";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("comId", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["comId"]) || array_key_exists("comId", $context) ? $context["comId"] : (function () { throw new RuntimeError('Variable "comId" does not exist.', 55, $this->source); })()), "null")) : ("null")), "html", null, true);
            yield ", ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("tecId", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["tecId"]) || array_key_exists("tecId", $context) ? $context["tecId"] : (function () { throw new RuntimeError('Variable "tecId" does not exist.', 55, $this->source); })()), "null")) : ("null")), "html", null, true);
            yield ");
    ";
        } elseif ((        // line 56
array_key_exists("tecId", $context) &&  !(null === (isset($context["tecId"]) || array_key_exists("tecId", $context) ? $context["tecId"] : (function () { throw new RuntimeError('Variable "tecId" does not exist.', 56, $this->source); })())))) {
            // line 57
            yield "        showComision(";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("tecId", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["tecId"]) || array_key_exists("tecId", $context) ? $context["tecId"] : (function () { throw new RuntimeError('Variable "tecId" does not exist.', 57, $this->source); })()), "null")) : ("null")), "html", null, true);
            yield ");
    ";
        }
        // line 59
        yield "
    ";
        // line 60
        if ((array_key_exists("cursoId", $context) &&  !(null === (isset($context["cursoId"]) || array_key_exists("cursoId", $context) ? $context["cursoId"] : (function () { throw new RuntimeError('Variable "cursoId" does not exist.', 60, $this->source); })())))) {
            // line 61
            yield "        showCurso(";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((array_key_exists("cursoId", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["cursoId"]) || array_key_exists("cursoId", $context) ? $context["cursoId"] : (function () { throw new RuntimeError('Variable "cursoId" does not exist.', 61, $this->source); })()), "null")) : ("null")), "html", null, true);
            yield ");
    ";
        }
        // line 63
        yield "});


// Mostrar tecnicaturas y ocultar todo lo demás
function showTecnicaturas() {
    // Ocultar todas las comisiones
    document.querySelectorAll('[id^=\"contenedor-comisiones-\"]').forEach(div => div.style.display = 'none');

    // Ocultar todas las cursadas
    document.querySelectorAll('[id^=\"contenedorCursada_\"]').forEach(div => div.style.display = 'none');

    // Mostrar contenedor de tecnicaturas
    const tecnicaturas = document.getElementById('contenedor-tecnicaturas');
    if (tecnicaturas) tecnicaturas.style.display = 'block';

    // Mostrar buscador
    const search = document.getElementById('searchs');
    if (search) search.style.display = 'block';
}

// Ocultar tecnicaturas
function hideTecnicaturas() {
    const tecnicaturas = document.getElementById('contenedor-tecnicaturas');
    if (tecnicaturas) tecnicaturas.style.display = 'none';

    const search = document.getElementById('searchs');
    if (search) search.style.display = 'none';
}

// Mostrar comisiones de una tecnicatura
function showComision(tecnicaturaId) {
    hideTecnicaturas();

    // Ocultar todas las cursadas
    document.querySelectorAll('[id^=\"contenedorCursada_\"]').forEach(div => div.style.display = 'none');

    // Mostrar comisiones de la tecnicatura seleccionada
    const comisiones = document.getElementById(`contenedor-comisiones-\${tecnicaturaId}`);
    if (comisiones) comisiones.style.display = 'block';
}

// Ocultar comisiones y volver a tecnicaturas
function hideComision(tecnicaturaId) {
    const comisiones = document.getElementById(`contenedor-comisiones-\${tecnicaturaId}`);
    if (comisiones) comisiones.style.display = 'none';

    showTecnicaturas();
}
// Mostrar cursada de una comisión
function showCursada(comisionId, tecnicaturaId) {
    // Oculta todas las comisiones y cursadas
    document.querySelectorAll('[id^=\"contenedor-comisiones-\"], [id^=\"contenedorCursada_\"]').forEach(div => div.style.display = 'none');

    // Muestra la cursada correcta
    const cursada = document.getElementById(`contenedorCursada_\${comisionId}_\${tecnicaturaId}`);
    if (cursada) cursada.style.display = 'block';

    // Ocultar buscador
    const search = document.getElementById('searchs');
    if (search) search.style.display = 'none';
}

// Ocultar cursada y volver a comisiones
function hideCursada(comisionId, tecnicaturaId) {
    const cursada = document.getElementById(`contenedorCursada_\${comisionId}_\${tecnicaturaId}`);
    if (cursada) cursada.style.display = 'none';

    const comisiones = document.getElementById(`contenedor-comisiones-\${tecnicaturaId}`);
    if (comisiones) comisiones.style.display = 'block';
}

// Mostrar cursada de un curso específico
function showCursoCursada(comisionId, tecnicaturaId, asignaturaId, cursoId) {
    // Ocultar todos los divs de cursos/cursadas
    document.querySelectorAll('[id^=\"contenedorCursoCursada_\"]').forEach(div => div.style.display = 'none');

    // Mostrar el div correcto
    const cursoDiv = document.getElementById(`contenedorCursoCursada_\${comisionId}_\${tecnicaturaId}_\${asignaturaId}_\${cursoId}`);
    if (cursoDiv) cursoDiv.style.display = 'block';

    // Ocultar el listado de cursadas de la comisión
    const cursadaDiv = document.getElementById(`contenedorCursada_\${comisionId}_\${tecnicaturaId}`);
    if (cursadaDiv) cursadaDiv.style.display = 'none';
}

// Volver de la cursada de un curso a la lista de cursadas de la comisión
function hideCursoCursada(comisionId, tecnicaturaId) {
    // Ocultar todos los cursos
    document.querySelectorAll('[id^=\"contenedorCursoCursada_\"]').forEach(div => div.style.display = 'none');

    // Mostrar de nuevo la lista de cursadas de la comisión
    const cursadaDiv = document.getElementById(`contenedorCursada_\${comisionId}_\${tecnicaturaId}`);
    if (cursadaDiv) cursadaDiv.style.display = 'block';
}

       

        
// OCULTAR TODAS LAS TABLAS
        

        function hideAllTables() {
            // Ocultar todas las tablas de Comisiones, Cursadas y Tecnicaturas
            let tables = document.querySelectorAll('.tabla_home, .tabla_comision, .tabla_cursada, .tabla_curso');
            tables.forEach(table => table.style.display = 'none');

            // Mostrar la tabla de tecnicaturas principal
            let tablaTecnicaturas = document.getElementById('tablaTecnicaturas');
            if (tablaTecnicaturas) {
                tablaTecnicaturas.style.display = '';
            }

            // Mostrar filtro de tecnicaturas
            let search = document.getElementById(`searchs`);
            if (search) {
                search.style.display = '';
            }

            // Ocultar el botón de regresar
            let backButton = document.getElementById(`backButton`);
            if (backButton) {
                backButton.style.display = 'none';
            }
        }

      

    </script>
   


    ";
        // line 195
        yield "    <script>
        function openModal1(tecnicaturaId) {
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 198
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("crear_comision", ["tecnicatura_id" => "__tecnicaturaId__"]);
        yield "\"
                .replace('__tecnicaturaId__', tecnicaturaId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-1').innerHTML = html;
                    document.getElementById('Modal1').style.display = 'block';


                    // Asignar valores y manipular campos
                    const anioInput = document.getElementById('comision_anio');
                    const comisionInput = document.getElementById('comision_comision');
                    const turnoInput = document.getElementById('comision_turno');
                    const tecnicaturaInput = document.getElementById('comision_tecnicatura');

                    // Ocultar label de tecnicatura
                    const labelTecnicatura = document.querySelector('label[for=\"comision_tecnicatura\"]');
                    if (labelTecnicatura) {
                        labelTecnicatura.style.display = 'none';
                    }

                    if (tecnicaturaInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        tecnicaturaInput.value = tecnicaturaId;
                        tecnicaturaInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        tecnicaturaInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                    
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }
        function closeModal1() {
            document.getElementById('Modal1').style.display = 'none';
            document.getElementById('modalBody-1').innerHTML = '';
        }
    </script>

    ";
        // line 236
        yield "    <script>
        function openModal11(comisionId, tecnicaturaId) {
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 239
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("editar_comision", ["comision_id" => "__comisionId__", "tecnicatura_id" => "__tecnicaturaId__"]), "html", null, true);
        yield "\"
                .replace('__comisionId__', comisionId)
                .replace('__tecnicaturaId__', tecnicaturaId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-11').innerHTML = html;
                    document.getElementById('Modal11').style.display = 'block';
                    // Asignar valores y manipular campos
                    const anioInput = document.getElementById('comision_anio');
                    const comisionInput = document.getElementById('comision_comision');
                    const turnoInput = document.getElementById('comision_turno');
                    const tecnicaturaInput = document.getElementById('comision_tecnicatura');

                    // Ocultar label de tecnicatura
                    const labelTecnicatura = document.querySelector('label[for=\"comision_tecnicatura\"]');
                    if (labelTecnicatura) {
                        labelTecnicatura.style.display = 'none';
                    }

                    if (tecnicaturaInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        tecnicaturaInput.value = tecnicaturaId;
                        tecnicaturaInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        tecnicaturaInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    } 
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }
        function closeModal11() {
            document.getElementById('Modal11').style.display = 'none';
            document.getElementById('modalBody-11').innerHTML = '';
        }
    </script>

     ";
        // line 275
        yield "<script>
function openModalHorario(cursoId) {
   const url = \"";
        // line 277
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_vistascursada_horario_new", ["curso_id" => "CURSO_ID"]);
        yield "\".replace('CURSO_ID', cursoId);


    fetch(url)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error al cargar el formulario: ' + response.statusText);
            }
            return response.text();
        })
        .then(html => {
            document.getElementById('modalBodyHorario').innerHTML = html;
            document.getElementById('ModalHorario').style.display = 'block';

            const cursoInput = document.getElementById('horario_curso');
            if (cursoInput) {
                cursoInput.value = cursoId;
                cursoInput.style.display = 'none';
                const label = document.querySelector('label[for=\"horario_curso\"]');
                if (label) label.style.display = 'none';
            }

            const form = document.getElementById('form-horario');
            if (form) {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();
                    const formData = new FormData(form);
                    fetch(url, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        if (response.ok) {
                            closeModalHorario();
                            location.reload();
                        } else {
                            return response.text().then(html => {
                                document.getElementById('modalBodyHorario').innerHTML = html;
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error al guardar el horario:', error);
                        alert('Hubo un error al guardar el horario.');
                    });
                });
            }
        })
        .catch(error => {
            console.error('Error al cargar el formulario de horario:', error);
            alert('No se pudo cargar el formulario de horario. Intenta nuevamente.');
        });
}

function closeModalHorario() {
    document.getElementById('ModalHorario').style.display = 'none';
    document.getElementById('modalBodyHorario').innerHTML = '';
}
</script>

";
        // line 338
        yield "    <script>
function openModalEditHorario(horarioId) {
    const url = \"";
        // line 340
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_vistascursada_horario_edit", ["horario_id" => "HORARIO_ID"]);
        yield "\".replace('HORARIO_ID', horarioId);

    fetch(url)
    .then(response => {
        if (!response.ok) throw new Error('Error al cargar formulario');
        return response.text();
    })
    .then(html => {
        document.getElementById('modalBodyEditHorario').innerHTML = html;
        document.getElementById('ModalEditHorario').style.display = 'block';

        // Ocultar el campo curso si existe
        const cursoInput = document.getElementById('horario_curso');
        if (cursoInput) {
            cursoInput.style.display = 'none';
            const labelCurso = document.querySelector('label[for=\"horario_curso\"]');
            if(labelCurso) labelCurso.style.display = 'none';
        }

        // Agregar manejador al submit
        const form = document.querySelector('#modalBodyEditHorario form');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(form);
                fetch(url, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (response.status === 204) {
                        closeModalEditHorario();
                        location.reload();
                    } else {
                        return response.text().then(html => {
                            document.getElementById('modalBodyEditHorario').innerHTML = html;
                        });
                    }
                })
                .catch(err => {
                    alert('Error al guardar horario');
                    console.error(err);
                });
            });
        }
    })
    .catch(error => {
        alert('No se pudo cargar el formulario de edición.');
        console.error(error);
    });
}

function closeModalEditHorario() {
    document.getElementById('ModalEditHorario').style.display = 'none';
    document.getElementById('modalBodyEditHorario').innerHTML = '';
}
</script>





    ";
        // line 406
        yield "    <script>
        function openModal4(cursoId) {
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 409
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("crear_cursada_docente", ["curso_id" => "__cursoId__"]);
        yield "\"
                .replace('__cursoId__', cursoId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-4').innerHTML = html;
                    document.getElementById('Modal4').style.display = 'block';
                    // Asignar valores y manipular campos
                    const tomaInput = document.getElementById('cursada_docente_toma');
                    const ceseInput = document.getElementById('cursada_docente_cese');
                    const docenteInput = document.getElementById('cursada_docente_docente');
                    const revistaInput = document.getElementById('cursada_docente_revista');
                    const licenciaInput = document.getElementById('cursada_docente_licencia');
                    const cursoInput = document.getElementById('cursada_docente_curso');

                    // Ocultar label de tecnicatura
                    const labelCurso = document.querySelector('label[for=\"cursada_docente_curso\"]');
                    if (labelCurso) {
                        labelCurso.style.display = 'none';
                    }

                    if (cursoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        cursoInput.value = cursoId;
                        cursoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        cursoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                    
                })  
                .catch(error => console.error('Error al cargar el formulario de cursada docente:', error));
        }
        function closeModal4() {
            document.getElementById('Modal4').style.display = 'none';
            document.getElementById('modalBody-4').innerHTML = '';
        }
    </script>

    ";
        // line 447
        yield "    <script>
        function openModal41(cursoId, cursadaDocenteId) {
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 450
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("editar_cursada_docente", ["curso_id" => "__cursoId__", "cursada_docente_id" => "__cursadaDocenteId__"]), "html", null, true);
        yield "\"
                .replace('__cursoId__', cursoId)
                .replace('__cursadaDocenteId__', cursadaDocenteId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-41').innerHTML = html;
                    document.getElementById('Modal41').style.display = 'block';


                    // Asignar valores y manipular campos
                    const tomaInput = document.getElementById('cursada_docente_toma');
                    const ceseInput = document.getElementById('cursada_docente_cese');
                    const docenteInput = document.getElementById('cursada_docente_docente');
                    const revistaInput = document.getElementById('cursada_docente_revista');
                    const licenciaInput = document.getElementById('cursada_docente_licencia');
                    const cursoInput = document.getElementById('cursada_docente_curso');

                    // Ocultar label de tecnicatura
                    const labelDocente = document.querySelector('label[for=\"cursada_docente_docente\"]');
                    if (labelDocente) {
                        labelDocente.style.display = 'none';
                    }

                    if (docenteInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        docenteInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        docenteInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }

                    // Ocultar label de tecnicatura
                    const labelCurso = document.querySelector('label[for=\"cursada_docente_curso\"]');
                    if (labelCurso) {
                        labelCurso.style.display = 'none';
                    }

                    if (cursoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        cursoInput.value = cursoId;
                        cursoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        cursoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                    
                })  
                .catch(error => console.error('Error al cargar el formulario de cursada docente:', error));
        }
        function closeModal41() {
            document.getElementById('Modal41').style.display = 'none';
            document.getElementById('modalBody-41').innerHTML = '';
        }
    </script>

    ";
        // line 502
        yield "    <script>
        function openModal3(tecnicaturaId, comisionId) {
            // Verificar si los IDs están correctos
            if (!tecnicaturaId || !comisionId) {
                console.error(\"IDs inválidos. Tecnicatura ID o Comisión ID está faltando.\");
                return;
            }
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 510
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("crear_curso", ["tecnicatura_id" => "__tecnicaturaId__", "comision_id" => "__comisionId__"]), "html", null, true);
        yield "\"
                .replace('__tecnicaturaId__', encodeURIComponent(tecnicaturaId))
                .replace('__comisionId__', encodeURIComponent(comisionId));
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-3').innerHTML = html;
                    document.getElementById('Modal3').style.display = 'block';


                    // Asignar valores y manipular campos
                    const cicloInput = document.getElementById('curso_ciclo_lectivo');
                    const horarioInput = document.getElementById('curso_horario');
                    const asignaturaInput = document.getElementById('curso_asignatura');
                    const comisionInput = document.getElementById('curso_comision');


                    
                    

                    // Ocultar label de nota se generan las notas vacias
                    const labelComision = document.querySelector('label[for=\"curso_comision\"]');
                    if (labelComision) {
                        labelComision.style.display = 'none';
                    }

                    if (comisionInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        comisionInput.value = comisionId;
                        comisionInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        comisionInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }                  
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }
        function closeModal3() {
            document.getElementById('Modal3').style.display = 'none';
            document.getElementById('modalBody-31').innerHTML = '';
        }
    </script>

    ";
        // line 552
        yield "    <script>
        function openModal31(cursoId, asignaturaId, comisionId) {
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 555
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("editar_curso", ["curso_id" => "__cursoId__"]);
        yield "\"
                .replace('__cursoId__', cursoId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-31').innerHTML = html;
                    document.getElementById('Modal31').style.display = 'block';

                    // Asignar valores y manipular campos
                    const cicloInput = document.getElementById('curso_ciclo_lectivo');
                    const horarioInput = document.getElementById('curso_horario');
                    const asignaturaInput = document.getElementById('curso_asignatura');
                    const comisionInput = document.getElementById('curso_comision');                 
                    // Ocultar label de tecnicatura
                    const labelAsignatura = document.querySelector('label[for=\"curso_asignatura\"]');
                    if (labelAsignatura) {
                        labelAsignatura.style.display = 'none';
                    }

                    if (asignaturaInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        asignaturaInput.value = asignaturaId;
                        asignaturaInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        asignaturaInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }

                    // Ocultar label de nota se generan las notas vacias
                    const labelComision = document.querySelector('label[for=\"curso_comision\"]');
                    if (labelComision) {
                        labelComision.style.display = 'none';
                    }

                    if (comisionInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        comisionInput.value = comisionId;
                        comisionInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        comisionInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }
        function closeModal31() {
            document.getElementById('Modal31').style.display = 'none';
            document.getElementById('modalBody-31').innerHTML = '';
        }
    </script>

        ";
        // line 602
        yield "    <script>
        function openModal21(cursadaId, cursoId) {
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 605
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("editar_cursada", ["cursada_id" => "__cursadaId__", "curso_id" => "__cursoId__"]), "html", null, true);
        yield "\"
                .replace('__cursadaId__', cursadaId)
                .replace('__cursoId__', cursoId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-21').innerHTML = html;
                    document.getElementById('Modal21').style.display = 'block';
                    // Asignar valores y manipular campos
                    const condicionInput = document.getElementById('cursada_condicion');                   
                    const alumnoInput = document.getElementById('cursada_alumno');
                    const modalidadInput = document.getElementById('cursada_modalidad');
                    const cursoInput = document.getElementById('cursada_curso');                  
                    const NOTAInput = document.getElementById('cursada_nota_id');          
                    // Ocultar label de alumno
                    const labelAlumno = document.querySelector('label[for=\"cursada_alumno\"]');
                    if (labelAlumno) {
                        labelAlumno.style.display = 'none';
                    }
                    if (alumnoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        
                        alumnoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        alumnoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                    // Ocultar label de tecnicatura
                    const labelCurso = document.querySelector('label[for=\"cursada_curso\"]');
                    if (labelCurso) {
                        labelCurso.style.display = 'none';
                    }
                    if (cursoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input                       
                        cursoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        cursoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                    // Ocultar label de nota se generan las notas vacias
                    const labelNOTA = document.querySelector('label[for=\"cursada_nota_id\"]');
                    if (labelNOTA) {
                        labelNOTA.style.display = 'none';
                    }
                    if (NOTAInput) {  //aqui evaluo la nota id de la posicion donde estoy y guardo en el input no lo necesita al crear cursada(nota empty) 
                        /*notaInput.value = '';  nada, ya que quiero guardar nota sin calificaciones se edita y agregan notas mas adelante*/
                        NOTAInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        NOTAInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }
        function closeModal21() {
            document.getElementById('Modal21').style.display = 'none';
            document.getElementById('modalBody-21').innerHTML = '';
        }
    </script> 

  ";
        // line 659
        yield "<script>
function openModal2(tecnicaturaId, comisionId, cursoId, asignaturaNombre, comisionNombre, cupof) {
    if (!cursoId) {
        console.error(\"ID de curso faltante.\");
        return;
    }

    // Generar título al estilo del __toString() de Curso
    const titulo = `\${asignaturaNombre} - \${comisionNombre} [CUPOF: \${cupof}]`;
    const tituloElemento = document.getElementById('modalTitleCurso');
    if (tituloElemento) {
        tituloElemento.textContent = `Añadir estudiante a \${titulo}`;
    }

    // Generar la URL pasando solo el cursoId
    const url = \"";
        // line 674
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("crear_cursada_directo", ["curso_id" => "__cursoId__"]);
        yield "\"
        .replace('__cursoId__', encodeURIComponent(cursoId));

    // Realizar la solicitud fetch
    fetch(url)
        .then(response => response.text())
        .then(html => {
            document.getElementById('modalBody-2').innerHTML = html;
            document.getElementById('Modal2').style.display = 'block';

            \$('#cursada_alumno').select2({
    placeholder: 'Seleccionar alumno',
    allowClear: true,
    width: '60%',
    minimumResultsForSearch: 5, // oculta buscador si hay pocos elementos
    dropdownCssClass: 'select2-minimal-dropdown',
    containerCssClass: 'select2-minimal'
});


            // Asignar valores y manipular campos
            const condicionInput = document.getElementById('cursada_condicion');                   
            const alumnoInput = document.getElementById('cursada_alumno');
            const modalidadInput = document.getElementById('cursada_modalidad');
            const cursoInput = document.getElementById('cursada_curso');                  
            const notaInput = document.getElementById('cursada_nota_id');

            // Ocultar label de curso
            const labelCurso = document.querySelector('label[for=\"cursada_curso\"]');
            if (labelCurso) {
                labelCurso.style.display = 'none';
            }

            if (cursoInput) {
                cursoInput.value = cursoId;
                cursoInput.setAttribute('readonly', true);
                cursoInput.style.display = 'none';
            }

            // Ocultar label de nota
            const labelNota = document.querySelector('label[for=\"cursada_nota_id\"]');
            if (labelNota) {
                labelNota.style.display = 'none';
            }

            if (notaInput) {
                notaInput.setAttribute('readonly', true);
                notaInput.style.display = 'none';
            }
        })  
        .catch(error => console.error('Error al cargar el formulario de edición:', error));
}

function closeModal2() {
    document.getElementById('Modal2').style.display = 'none';
    document.getElementById('modalBody-2').innerHTML = '';
}
</script>
<script src=\"https://code.jquery.com/jquery-3.6.0.min.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js\"></script>


    



";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 743
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 744
        yield "

    ";
        // line 746
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 746, $this->source); })()), "session", [], "any", false, false, false, 746), "flashbag", [], "any", false, false, false, 746), "all", [], "method", false, false, false, 746));
        foreach ($context['_seq'] as $context["label"] => $context["messages"]) {
            // line 747
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 748
                yield "            <div class=\"alert alert-";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["label"], "html", null, true);
                yield "\">
                ";
                // line 749
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["message"], "html", null, true);
                yield "
            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 752
            yield "    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['messages'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 753
        yield "

<!--SCRIPT PARA EL FILTRO DE CICLO LECTIVO-->
<script>
document.addEventListener(\"DOMContentLoaded\", function() {
    const inputCiclo = document.getElementById('ciclo-lectivo-input');

    if (inputCiclo) {
        const currentYear = new Date().getFullYear();
        inputCiclo.value = currentYear;

        inputCiclo.addEventListener('input', function() {
            this.value = this.value.replace(/\\D/g, '').slice(0, 4);
        });

        inputCiclo.addEventListener('keydown', function(event) {
            if (event.key === \"Enter\") {
                event.preventDefault();
                filtrarPorCicloLectivo();
            }
        });
    }

    window.filtrarPorCicloLectivo = function() {
        const cicloLectivo = inputCiclo.value;
        if (cicloLectivo.length === 4) {
            window.location.href = \"";
        // line 779
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getUrl("app_vistascursada");
        yield "?cicloLectivo=\" + cicloLectivo;
        } else {
            alert('Por favor, ingresa un ciclo lectivo válido de 4 dígitos.');
        }
    }
});

</script>





<script>
    
function toggleDropdownDocente(cursoId) {
  const dropdown = document.getElementById('dropdown-docentes-' + cursoId);
  if (!dropdown) return;

  // Cerrar otros dropdowns docentes
  document.querySelectorAll('.dropdown-docentes.show').forEach(menu => {
    if (menu !== dropdown) {
      menu.classList.remove('show');
      menu.style.display = 'none';
    }
  });
  // Cerrar dropdowns horarios para que no estén abiertos juntos
  document.querySelectorAll('.dropdown-horarios.show').forEach(menu => {
    menu.classList.remove('show');
    menu.style.display = 'none';
  });

  // Alternar el dropdown clickeado
  if (dropdown.classList.contains('show')) {
    dropdown.classList.remove('show');
    dropdown.style.display = 'none';
  } else {
    dropdown.classList.add('show');
    dropdown.style.display = 'block';
  }
}

function toggleDropdownHorario(cursoId) {
  const dropdown = document.getElementById('dropdown-horarios-' + cursoId);
  if (!dropdown) return;

  // Cerrar otros dropdowns horarios
  document.querySelectorAll('.dropdown-horarios.show').forEach(menu => {
    if (menu !== dropdown) {
      menu.classList.remove('show');
      menu.style.display = 'none';
    }
  });
  // Cerrar dropdowns docentes para que no estén abiertos juntos
  document.querySelectorAll('.dropdown-docentes.show').forEach(menu => {
    menu.classList.remove('show');
    menu.style.display = 'none';
  });

  // Alternar el dropdown clickeado
  if (dropdown.classList.contains('show')) {
    dropdown.classList.remove('show');
    dropdown.style.display = 'none';
  } else {
    dropdown.classList.add('show');
    dropdown.style.display = 'block';
  }
}

// Cerrar dropdowns si clic afuera
document.addEventListener('click', function(event) {
  if (!event.target.closest('.editar-container')) {
    document.querySelectorAll('.dropdown-horarios.show, .dropdown-docentes.show').forEach(menu => {
      menu.classList.remove('show');
      menu.style.display = 'none';
    });
  }
});


</script>


<script>
// FILTRO DE TECNICATURAS
function filterTableTecnicatura() {
    let searchNombre = document.getElementById(\"searchNombre\").value.toLowerCase();
    let searchReso = document.getElementById(\"searchResolucion\").value.toLowerCase();
    let table = document.getElementById(\"tablaTecnicaturas\");
    let rows = table.getElementsByTagName(\"tr\");

    for (let i = 1; i < rows.length; i++) {
        let cells = rows[i].getElementsByTagName(\"td\");
        if (cells.length === 0) continue; // Evita errores en filas vacías

        let contenido = cells[0].textContent.toLowerCase();

        // Buscar si el texto contiene ambos filtros
        if (contenido.includes(searchNombre) && contenido.includes(searchReso)) {
            rows[i].style.display = \"\";
        } else {
            rows[i].style.display = \"none\";
        }
    }
}
</script>
<script>

    function filtrarComisiones(tecnicaturaId) {
    const anio = document.getElementById(`filtroAnio_\${tecnicaturaId}`).value;
    const turno = document.getElementById(`filtroTurno_\${tecnicaturaId}`).value;
    const estado = document.getElementById(`filtroEstado_\${tecnicaturaId}`).value;

    const tabla = document.getElementById(`tablaComision_\${tecnicaturaId}`);
    const filas = tabla.querySelectorAll(\"tbody tr\");

    filas.forEach(fila => {
        const tdAnio = fila.cells[0].textContent.trim();
        const tdTurno = fila.cells[3].textContent.trim();
        const tdEstado = fila.cells[2].textContent.trim();

        let mostrar = true;

        if(anio && tdAnio !== anio) mostrar = false;
        if(turno && tdTurno !== turno) mostrar = false;
        if(estado && tdEstado !== estado) mostrar = false;

        fila.style.display = mostrar ? \"\" : \"none\";
    });
}

</script>







    <div id=\"body-vistas\">
       <div id=\"contenedor-tecnicaturas\" class=\"contenedor-bloque\">
         <!-- Campo de búsqueda de ciclo lectivo -->
<div class=\"ciclo-lectivo-container\">
    <form id=\"form-ciclo-lectivo\" class=\"form-inline navbar-search\" onsubmit=\"return false;\">
        <div class=\"input-group\">
            <input id=\"ciclo-lectivo-input\" type=\"text\" class=\"form-control\" 
                   placeholder=\"Ciclo Lectivo - Cohorte...\" aria-label=\"Search\" maxlength=\"4\">
            <div class=\"input-group-append\">
                <button class=\"btn btn-primary\" type=\"button\" onclick=\"filtrarPorCicloLectivo()\">
                    <i class=\"fas fa-search fa-sm\"></i>
                </button>
            </div>
        </div>
    </form>
</div>

    <h1 id=\"vistas\">Comisiones, Cursadas y Curso del Cohorte ";
        // line 935
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["cicloLectivo"]) || array_key_exists("cicloLectivo", $context) ? $context["cicloLectivo"] : (function () { throw new RuntimeError('Variable "cicloLectivo" does not exist.', 935, $this->source); })()), "html", null, true);
        yield "</h1>
    

    <div class=\"menu-acciones-filtros\">
        <div class=\"flitros\">
        <label for=\"searchNombre\">Buscar por Nombre:</label>
        <input type=\"text\" id=\"searchNombre\" onkeyup=\"filterTableTecnicatura()\" placeholder=\"Buscar por nombre...\">
        <label for=\"searchResolucion\">Buscar por Resolucion:</label>
        <input type=\"text\" id=\"searchResolucion\" onkeyup=\"filterTableTecnicatura()\" placeholder=\"Buscar por resolucion...\">
        </div>
    </div>

    <!-- TABLA DE TECNICATURAS PARA ACCEDER A COMISIONES -->
    <table class=\"tabla_home\" id=\"tablaTecnicaturas\">
        <thead>
            <tr>
                <th>Tecnicatura</th>
            </tr>
        </thead>
        <tbody>
            ";
        // line 955
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["tecnicaturas"]) || array_key_exists("tecnicaturas", $context) ? $context["tecnicaturas"] : (function () { throw new RuntimeError('Variable "tecnicaturas" does not exist.', 955, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["tecnicatura"]) {
            // line 956
            yield "                <tr onclick=\"showComision(";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 956), "html", null, true);
            yield ")\" class=\"fila-clicable\">
                    <td>";
            // line 957
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "nombre", [], "any", false, false, false, 957), "html", null, true);
            yield " — ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "numeroResolucion", [], "any", false, false, false, 957), "html", null, true);
            yield "</td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 959
        if (!$context['_iterated']) {
            // line 960
            yield "                <tr>
                    <td>No se encontraron registros</td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tecnicatura'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 964
        yield "        </tbody>
    </table>

</div>



<!-- FIN DE LA TABLA DE TECNICATURAS-->

<!-- TABLA DE COMISIONES -->

       

   ";
        // line 977
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["tecnicaturas"]) || array_key_exists("tecnicaturas", $context) ? $context["tecnicaturas"] : (function () { throw new RuntimeError('Variable "tecnicaturas" does not exist.', 977, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["tecnicatura"]) {
            // line 978
            yield "    <div id=\"contenedor-comisiones-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 978), "html", null, true);
            yield "\" class=\"contenedor-bloque\" style=\"display: none;\">
        
        <!-- TÍTULO -->
        <h2 class=\"titulo-tecnicatura\">
            ";
            // line 982
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "nombre", [], "any", false, false, false, 982), "html", null, true);
            yield " — Cohorte ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["cicloLectivo"]) || array_key_exists("cicloLectivo", $context) ? $context["cicloLectivo"] : (function () { throw new RuntimeError('Variable "cicloLectivo" does not exist.', 982, $this->source); })()), "html", null, true);
            yield "
        </h2>

       <!-- MENÚ DE ACCIONES Y FILTROS -->
<div class=\"menu-acciones-filtros\">
    <button type=\"button\" onclick=\"showTecnicaturas()\" class=\"btn btn-secondary\">
        Volver a Tecnicaturas
    </button>
    <button onclick=\"openModal1('";
            // line 990
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 990), "html", null, true);
            yield "')\" class=\"btn btn-primary\">
        Crear Comisión
    </button>

    <!-- FILTROS -->
    <div class=\"filtros\">
        <label for=\"filtroAnio_";
            // line 996
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 996), "html", null, true);
            yield "\">Año:</label>
        <input type=\"number\" id=\"filtroAnio_";
            // line 997
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 997), "html", null, true);
            yield "\" placeholder=\"Ej: 1\" oninput=\"filtrarComisiones(";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 997), "html", null, true);
            yield ")\">

        <label for=\"filtroTurno_";
            // line 999
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 999), "html", null, true);
            yield "\">Turno:</label>
        <select id=\"filtroTurno_";
            // line 1000
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1000), "html", null, true);
            yield "\" onchange=\"filtrarComisiones(";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1000), "html", null, true);
            yield ")\">
            <option value=\"\">Todos</option>
            <option value=\"Mañana\">Mañana</option>
            <option value=\"Tarde\">Tarde</option>
            <option value=\"Noche\">Noche</option>
        </select>

        <label for=\"filtroEstado_";
            // line 1007
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1007), "html", null, true);
            yield "\">Estado:</label>
        <select id=\"filtroEstado_";
            // line 1008
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1008), "html", null, true);
            yield "\" onchange=\"filtrarComisiones(";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1008), "html", null, true);
            yield ")\">
            <option value=\"\">Todos</option>
            <option value=\"Activo\">Activo</option>
            <option value=\"Inactivo\">Inactivo</option>
        </select>
    </div>
</div>


        <!-- TABLA DE COMISIONES -->
        <h3 style=\"margin-top: 20px;\">Comisiones</h3>
        <table id=\"tablaComision_";
            // line 1019
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1019), "html", null, true);
            yield "\" class=\"tabla_comision\" border=\"1\" width=\"100%\">
            <thead>
                <tr>
                    <th>Año</th>
                    <th>Comisión</th>
                    <th>Estado</th>
                    <th>Turno</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                ";
            // line 1030
            $context["comisionesFiltradas"] = Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "comision", [], "any", false, false, false, 1030), function ($__c__) use ($context, $macros) { $context["c"] = $__c__; return (CoreExtension::getAttribute($this->env, $this->source, (isset($context["c"]) || array_key_exists("c", $context) ? $context["c"] : (function () { throw new RuntimeError('Variable "c" does not exist.', 1030, $this->source); })()), "cicloLectivo", [], "any", false, false, false, 1030) == (isset($context["cicloLectivo"]) || array_key_exists("cicloLectivo", $context) ? $context["cicloLectivo"] : (function () { throw new RuntimeError('Variable "cicloLectivo" does not exist.', 1030, $this->source); })())); });
            // line 1031
            yield "                ";
            $context["comisionesOrdenadas"] = Twig\Extension\CoreExtension::sort($this->env, (isset($context["comisionesFiltradas"]) || array_key_exists("comisionesFiltradas", $context) ? $context["comisionesFiltradas"] : (function () { throw new RuntimeError('Variable "comisionesFiltradas" does not exist.', 1031, $this->source); })()), function ($__a__, $__b__) use ($context, $macros) { $context["a"] = $__a__; $context["b"] = $__b__; return (CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 1031, $this->source); })()), "anio", [], "any", false, false, false, 1031) <=> CoreExtension::getAttribute($this->env, $this->source, (isset($context["b"]) || array_key_exists("b", $context) ? $context["b"] : (function () { throw new RuntimeError('Variable "b" does not exist.', 1031, $this->source); })()), "anio", [], "any", false, false, false, 1031)); });
            // line 1032
            yield "
                ";
            // line 1033
            if ( !Twig\Extension\CoreExtension::testEmpty((isset($context["comisionesOrdenadas"]) || array_key_exists("comisionesOrdenadas", $context) ? $context["comisionesOrdenadas"] : (function () { throw new RuntimeError('Variable "comisionesOrdenadas" does not exist.', 1033, $this->source); })()))) {
                // line 1034
                yield "                    ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["comisionesOrdenadas"]) || array_key_exists("comisionesOrdenadas", $context) ? $context["comisionesOrdenadas"] : (function () { throw new RuntimeError('Variable "comisionesOrdenadas" does not exist.', 1034, $this->source); })()));
                foreach ($context['_seq'] as $context["_key"] => $context["comision"]) {
                    // line 1035
                    yield "                        <tr class=\"fila-clicable\" onclick=\"showCursada(";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1035), "html", null, true);
                    yield ", ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1035), "html", null, true);
                    yield ")\">
                            <td>";
                    // line 1036
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "anio", [], "any", false, false, false, 1036), "html", null, true);
                    yield "</td>
                            <td>";
                    // line 1037
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "comision", [], "any", false, false, false, 1037), "html", null, true);
                    yield "</td>
                            <td>";
                    // line 1038
                    yield ((CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "estado", [], "any", false, false, false, 1038)) ? ("Activo") : ("Inactivo"));
                    yield "</td>
                            <td>";
                    // line 1039
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "turno", [], "any", false, false, false, 1039), "html", null, true);
                    yield "</td>
                            <td>
                                <button onclick=\"event.stopPropagation(); openModal11(";
                    // line 1041
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1041), "html", null, true);
                    yield ", ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1041), "html", null, true);
                    yield ")\" class=\"btn btn-sm btn-outline-info\">
                                    Editar
                                </button>
                            </td>
                        </tr>
                    ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['comision'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 1047
                yield "                ";
            } else {
                // line 1048
                yield "                    <tr>
                        <td colspan=\"5\" style=\"text-align: center;\">No hay comisiones registradas para el ciclo ";
                // line 1049
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["cicloLectivo"]) || array_key_exists("cicloLectivo", $context) ? $context["cicloLectivo"] : (function () { throw new RuntimeError('Variable "cicloLectivo" does not exist.', 1049, $this->source); })()), "html", null, true);
                yield "</td>
                    </tr>
                ";
            }
            // line 1052
            yield "            </tbody>
        </table>
    </div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tecnicatura'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 1056
        yield "
<!-- FIN TABALA COMISIONES -->

<!-- DENTRO DE UNA COMISION DE LA TECNICATURA MUESTRA:
 TABLA DE CURSOS, CON SUS ASIGNATURAS, SUS CUPOF Y SUS HORARIOS. CURSADAxDOCENTE SE MUESTRA AQUI
 -->
";
        // line 1062
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["tecnicaturas"]) || array_key_exists("tecnicaturas", $context) ? $context["tecnicaturas"] : (function () { throw new RuntimeError('Variable "tecnicaturas" does not exist.', 1062, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["tecnicatura"]) {
            // line 1063
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "comision", [], "any", false, false, false, 1063));
            foreach ($context['_seq'] as $context["_key"] => $context["comision"]) {
                // line 1064
                yield "        <div id=\"contenedorCursada_";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1064), "html", null, true);
                yield "_";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1064), "html", null, true);
                yield "\" style=\"display:none;\">
                    <!-- TÍTULO -->
            <h2 class=\"titulo-tecnicatura\">
                ";
                // line 1067
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "nombre", [], "any", false, false, false, 1067), "html", null, true);
                yield " — Comisión ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "comision", [], "any", false, false, false, 1067), "html", null, true);
                yield " — Cohorte ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["cicloLectivo"]) || array_key_exists("cicloLectivo", $context) ? $context["cicloLectivo"] : (function () { throw new RuntimeError('Variable "cicloLectivo" does not exist.', 1067, $this->source); })()), "html", null, true);
                yield "
            </h2>

            <!-- MENÚ DE ACCIONES Y FILTROS -->
            <div class=\"menu-acciones-filtros\">
                <button type=\"button\" onclick=\"showComision(";
                // line 1072
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1072), "html", null, true);
                yield ")\" class=\"btn btn-secondary\">
                    Volver a Comisiones
                </button>
                <button onclick=\"openModal3( ";
                // line 1075
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1075), "html", null, true);
                yield ",";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1075), "html", null, true);
                yield ")\" class=\"btn btn-primary\">
                    Crear Curso
                </button>

                <!-- FILTROS -->
                <div class=\"filtros\">
                    <label for=\"filtroAsignatura_";
                // line 1081
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1081), "html", null, true);
                yield "_";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1081), "html", null, true);
                yield "\">Buscar por Asignatura:</label>
                    <input type=\"text\" id=\"filtroAsignatura_";
                // line 1082
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1082), "html", null, true);
                yield "_";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1082), "html", null, true);
                yield "\" 
                    oninput=\"filtrarCursosGlobal(this.id, 'tablaCurso_";
                // line 1083
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1083), "html", null, true);
                yield "_";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1083), "html", null, true);
                yield "')\" 
                    placeholder=\"Buscar por asignatura, CUPOF o docente...\">
                </div>
            </div>
            
         <table id=\"tablaCurso_";
                // line 1088
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1088), "html", null, true);
                yield "_";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1088), "html", null, true);
                yield "\" class=\"tabla_comision\" border=\"1\" width=\"100%\">
    <thead>
        <tr>
            <th>Asignatura</th>
        </tr>
    </thead>
    <tbody>
        ";
                // line 1095
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "cursos", [], "any", false, false, false, 1095));
                $context['_iterated'] = false;
                foreach ($context['_seq'] as $context["_key"] => $context["curso"]) {
                    // line 1096
                    yield "            <tr class=\"fila-clicable\" 
                data-comision=\"";
                    // line 1097
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1097), "html", null, true);
                    yield "\" 
                data-tecnicatura=\"";
                    // line 1098
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1098), "html", null, true);
                    yield "\" 
                data-asignatura=\"";
                    // line 1099
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "asignatura", [], "any", false, false, false, 1099), "id", [], "any", false, false, false, 1099), "html", null, true);
                    yield "\" 
                data-curso=\"";
                    // line 1100
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1100), "html", null, true);
                    yield "\" 
                style=\"cursor:pointer;\"
                onclick=\"showCursoCursada(";
                    // line 1102
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1102), "html", null, true);
                    yield ", ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1102), "html", null, true);
                    yield ", ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "asignatura", [], "any", false, false, false, 1102), "id", [], "any", false, false, false, 1102), "html", null, true);
                    yield ", ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1102), "html", null, true);
                    yield ")\">
                <td>
                    ";
                    // line 1104
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "asignatura", [], "any", false, false, false, 1104), "nombre", [], "any", false, false, false, 1104), "html", null, true);
                    yield " — ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "cupof", [], "any", false, false, false, 1104), "html", null, true);
                    yield "
                    <button class=\"btn btn-sm btn-outline-info\" style=\"float:right;\"
                        onclick=\"event.stopPropagation(); openModalDetallesCurso({
                            id: ";
                    // line 1107
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1107), "html", null, true);
                    yield ",
                            asignatura: '";
                    // line 1108
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "asignatura", [], "any", false, false, false, 1108), "nombre", [], "any", false, false, false, 1108), "html", null, true);
                    yield "',
                            CUPOF: '";
                    // line 1109
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "cupof", [], "any", false, false, false, 1109), "html", null, true);
                    yield "',
                            horarios: [
                                ";
                    // line 1111
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "horarios", [], "any", false, false, false, 1111));
                    $context['loop'] = [
                      'parent' => $context['_parent'],
                      'index0' => 0,
                      'index'  => 1,
                      'first'  => true,
                    ];
                    if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                        $length = count($context['_seq']);
                        $context['loop']['revindex0'] = $length - 1;
                        $context['loop']['revindex'] = $length;
                        $context['loop']['length'] = $length;
                        $context['loop']['last'] = 1 === $length;
                    }
                    foreach ($context['_seq'] as $context["_key"] => $context["h"]) {
                        // line 1112
                        yield "                                    { dia: '";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["h"], "dia", [], "any", false, false, false, 1112), "html", null, true);
                        yield "', horarioInicio: '";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["h"], "horarioInicio", [], "any", false, false, false, 1112), "html", null, true);
                        yield "', horarioFin: '";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["h"], "horarioFin", [], "any", false, false, false, 1112), "html", null, true);
                        yield "' }";
                        yield (( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 1112)) ? (",") : (""));
                        yield "
                                ";
                        ++$context['loop']['index0'];
                        ++$context['loop']['index'];
                        $context['loop']['first'] = false;
                        if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                            --$context['loop']['revindex0'];
                            --$context['loop']['revindex'];
                            $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                        }
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['h'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 1114
                    yield "                            ],
                            docentes: [
                                ";
                    // line 1116
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "cursadaDocentes", [], "any", false, false, false, 1116));
                    $context['loop'] = [
                      'parent' => $context['_parent'],
                      'index0' => 0,
                      'index'  => 1,
                      'first'  => true,
                    ];
                    if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                        $length = count($context['_seq']);
                        $context['loop']['revindex0'] = $length - 1;
                        $context['loop']['revindex'] = $length;
                        $context['loop']['length'] = $length;
                        $context['loop']['last'] = 1 === $length;
                    }
                    foreach ($context['_seq'] as $context["_key"] => $context["d"]) {
                        // line 1117
                        yield "                                    ";
                        if (((CoreExtension::getAttribute($this->env, $this->source, $context["d"], "revista", [], "any", false, false, false, 1117) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["d"], "revista", [], "any", false, false, false, 1117), "docente", [], "any", false, false, false, 1117)) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["d"], "revista", [], "any", false, false, false, 1117), "docente", [], "any", false, false, false, 1117), "persona", [], "any", false, false, false, 1117))) {
                            // line 1118
                            yield "                                        '";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["d"], "revista", [], "any", false, false, false, 1118), "docente", [], "any", false, false, false, 1118), "persona", [], "any", false, false, false, 1118), "apellido", [], "any", false, false, false, 1118), "html", null, true);
                            yield ", ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["d"], "revista", [], "any", false, false, false, 1118), "docente", [], "any", false, false, false, 1118), "persona", [], "any", false, false, false, 1118), "nombre", [], "any", false, false, false, 1118), "html", null, true);
                            yield "'
                                    ";
                        } else {
                            // line 1120
                            yield "                                        'Sin docente asignado'
                                    ";
                        }
                        // line 1122
                        yield "                                    ";
                        yield (( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 1122)) ? (",") : (""));
                        yield "
                                ";
                        ++$context['loop']['index0'];
                        ++$context['loop']['index'];
                        $context['loop']['first'] = false;
                        if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                            --$context['loop']['revindex0'];
                            --$context['loop']['revindex'];
                            $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                        }
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['d'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 1124
                    yield "                            ]
                        })\">
                        Ver detalles
                    </button>
                </td>
            </tr>
        ";
                    $context['_iterated'] = true;
                }
                // line 1130
                if (!$context['_iterated']) {
                    // line 1131
                    yield "            <tr>
                <td style=\"text-align:center;\">No hay cursos para esta comisión</td>
            </tr>
        ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['curso'], $context['_parent'], $context['_iterated']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 1135
                yield "    </tbody>
</table>

        </div>
    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['comision'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tecnicatura'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 1141
        yield "

<!-- Modal de Detalles de Curso -->
<div id=\"modalDetallesCurso\" class=\"modal\" style=\"display:none;\">
    <div class=\"modal-content\">
        <span class=\"modal-close\" onclick=\"cerrarModalDetalles()\">&times;</span>
        <div id=\"modalDetallesBody\">
            <!-- Contenido dinámico se cargará aquí -->
        </div>
    </div>
</div>

<script>
   function openModalDetallesCurso(curso) {
    const modalBody = `
        <h3>\${curso.asignatura}</h3>
        <p><strong>CUPOF:</strong> \${curso.CUPOF}</p>

        <div class=\"lista\">
            <h4>Horarios:</h4>
            <ul id=\"listaHorarios\">
                \${curso.horarios.map(h => `<li>\${h.dia}: \${h.horarioInicio} - \${h.horarioFin}</li>`).join('')}
            </ul>
            <button class=\"btn btn-sm btn-outline-success boton-acciones\" onclick=\"agregarHorario(\${curso.id})\">
                Añadir Horario
            </button>
        </div>

        <div class=\"lista\">
            <h4>Docentes:</h4>
            <ul id=\"listaDocentes\">
                \${curso.docentes.map(d => `<li>\${d}</li>`).join('')}
            </ul>
            <button class=\"btn btn-sm btn-outline-success boton-acciones\" onclick=\"agregarDocente(\${curso.id})\">
                Añadir Docente
            </button>
        </div>

        <button class=\"btn btn-primary\" onclick=\"editarCurso(\${curso.id})\">Editar Curso</button>
    `;

    document.getElementById('modalDetallesBody').innerHTML = modalBody;
    document.getElementById('modalDetallesCurso').style.display = 'flex';
}

function cerrarModalDetalles() {
    document.getElementById('modalDetallesCurso').style.display = 'none';
}

//Reutiliza el modal existente para agregar horario
function agregarHorario(cursoId) {
    // Simplemente llamamos a tu función de apertura del modal
    openModalHorario(cursoId);
}


function agregarDocente(cursoId) {
    openModal4(cursoId);
}

function editarCurso(cursoId) {
    alert(`Abrir modal para editar curso \${cursoId}`);
}


   function filtrarCursosGlobal(inputId, tablaId) {
    const filtro = document.getElementById(inputId).value.toLowerCase();
    const tabla = document.querySelector(`#\${tablaId} tbody`);
    const filas = tabla.querySelectorAll('tr');

    filas.forEach(fila => {
        const celda = fila.cells[0];
        if (!celda) return;

        // Tomamos todo el contenido de la celda (asignatura + CUPOF + docentes)
        const contenido = celda.textContent.toLowerCase();
        fila.style.display = contenido.includes(filtro) ? '' : 'none';
    });
}

function filtrarCursadasGlobal(inputId, tablaId) {
    const filtro = document.getElementById(inputId).value.toLowerCase();
    const tabla = document.querySelector(`#\${tablaId} tbody`);
    const filas = tabla.querySelectorAll('tr');

    filas.forEach(fila => {
        const celda = fila.cells[0];
        if (!celda) return;

        // Tomamos todo el contenido de la celda (asignatura + CUPOF + docentes)
        const contenido = celda.textContent.toLowerCase();
        fila.style.display = contenido.includes(filtro) ? '' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const filasCurso = document.querySelectorAll('.fila-curso');

    filasCurso.forEach(fila => {
        fila.addEventListener('click', () => {
            const comisionId = fila.dataset.comision;
            const tecnicaturaId = fila.dataset.tecnicatura;
            const asignaturaId = fila.dataset.asignatura;
            const cursoId = fila.dataset.curso;

            // Ocultar todas las tablas de cursos/cursadas
            document.querySelectorAll('.contenedor-curso').forEach(div => div.style.display = 'none');

            // Mostrar la tabla de cursadas correspondiente
            const contenedor = document.getElementById(`contenedorCursoCursada_\${comisionId}_\${tecnicaturaId}_\${asignaturaId}_\${cursoId}`);
            if (contenedor) contenedor.style.display = 'block';
        });
    });
});

</script>
<!-- FIN DE TABLA CURSADA-->

<!-- TABLA QUE MUESTRA LOS ALUMNOS QUE HAY EN LA CURSADA (CUPOF) SUS NOTAS Y TODO -->
";
        // line 1260
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["tecnicaturas"]) || array_key_exists("tecnicaturas", $context) ? $context["tecnicaturas"] : (function () { throw new RuntimeError('Variable "tecnicaturas" does not exist.', 1260, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["tecnicatura"]) {
            // line 1261
            yield "    ";
            $context["comisionesFiltradas"] = Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "comision", [], "any", false, false, false, 1261), function ($__c__) use ($context, $macros) { $context["c"] = $__c__; return (CoreExtension::getAttribute($this->env, $this->source, (isset($context["c"]) || array_key_exists("c", $context) ? $context["c"] : (function () { throw new RuntimeError('Variable "c" does not exist.', 1261, $this->source); })()), "cicloLectivo", [], "any", false, false, false, 1261) == (isset($context["cicloLectivo"]) || array_key_exists("cicloLectivo", $context) ? $context["cicloLectivo"] : (function () { throw new RuntimeError('Variable "cicloLectivo" does not exist.', 1261, $this->source); })())); });
            // line 1262
            yield "    ";
            $context["comisionesOrdenadas"] = Twig\Extension\CoreExtension::sort($this->env, (isset($context["comisionesFiltradas"]) || array_key_exists("comisionesFiltradas", $context) ? $context["comisionesFiltradas"] : (function () { throw new RuntimeError('Variable "comisionesFiltradas" does not exist.', 1262, $this->source); })()), function ($__a__, $__b__) use ($context, $macros) { $context["a"] = $__a__; $context["b"] = $__b__; return (CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 1262, $this->source); })()), "anio", [], "any", false, false, false, 1262) <=> CoreExtension::getAttribute($this->env, $this->source, (isset($context["b"]) || array_key_exists("b", $context) ? $context["b"] : (function () { throw new RuntimeError('Variable "b" does not exist.', 1262, $this->source); })()), "anio", [], "any", false, false, false, 1262)); });
            // line 1263
            yield "
    ";
            // line 1264
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["comisionesOrdenadas"]) || array_key_exists("comisionesOrdenadas", $context) ? $context["comisionesOrdenadas"] : (function () { throw new RuntimeError('Variable "comisionesOrdenadas" does not exist.', 1264, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["comision"]) {
                // line 1265
                yield "        ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable((isset($context["cursos"]) || array_key_exists("cursos", $context) ? $context["cursos"] : (function () { throw new RuntimeError('Variable "cursos" does not exist.', 1265, $this->source); })()));
                foreach ($context['_seq'] as $context["_key"] => $context["curso"]) {
                    // line 1266
                    yield "            ";
                    if (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "comision", [], "any", false, false, false, 1266), "id", [], "any", false, false, false, 1266) == CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1266)) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "comision", [], "any", false, false, false, 1266), "tecnicatura", [], "any", false, false, false, 1266), "id", [], "any", false, false, false, 1266) == CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1266)))) {
                        // line 1267
                        yield "                <div class=\"contenedor-curso contenedor-curso-cursada\" 
                     id=\"contenedorCursoCursada_";
                        // line 1268
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1268), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1268), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "asignatura", [], "any", false, false, false, 1268), "id", [], "any", false, false, false, 1268), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1268), "html", null, true);
                        yield "\" 
                     data-tecnicatura=\"";
                        // line 1269
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1269), "html", null, true);
                        yield "\"
                     style=\"display: none;\">

                    <!-- TÍTULO -->
                    <h2 class=\"titulo-tecnicatura\">
                        ";
                        // line 1274
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "asignatura", [], "any", false, false, false, 1274), "nombre", [], "any", false, false, false, 1274), "html", null, true);
                        yield " — ";
                        yield (((CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "cupof", [], "any", true, true, false, 1274) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "cupof", [], "any", false, false, false, 1274)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "cupof", [], "any", false, false, false, 1274), "html", null, true)) : ("No definido"));
                        yield "
                    </h2>

                    <!-- MENÚ DE ACCIONES Y FILTROS -->
                    <div class=\"menu-acciones-filtros\">
                        <button type=\"button\" 
                                onclick=\"hideCursoCursada(";
                        // line 1280
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1280), "html", null, true);
                        yield ", ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1280), "html", null, true);
                        yield ")\" 
                                class=\"btn btn-secondary\">
                            Volver a Cursadas
                        </button>

                        <button type=\"button\" 
                                onclick=\"openModal2(";
                        // line 1286
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1286), "html", null, true);
                        yield ", ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1286), "html", null, true);
                        yield ", ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1286), "html", null, true);
                        yield ", '";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "asignatura", [], "any", false, false, false, 1286), "nombre", [], "any", false, false, false, 1286), "js"), "html", null, true);
                        yield "', '";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "comision", [], "any", false, false, false, 1286), "js"), "html", null, true);
                        yield "', '";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "cupof", [], "any", false, false, false, 1286), "js"), "html", null, true);
                        yield "')\"
                                class=\"btn btn-primary\">
                            Inscribir estudiantes
                        </button>

                        <!-- FILTRO DE ALUMNOS -->
                        <div class=\"filtros\">
                            <label for=\"filtroAlumno_";
                        // line 1293
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1293), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1293), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1293), "html", null, true);
                        yield "\">Buscar por estudiante:</label>
                            <input type=\"text\" id=\"filtroAlumno_";
                        // line 1294
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1294), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1294), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1294), "html", null, true);
                        yield "\" 
                                   oninput=\"filtrarCursadasGlobal(this.id, 'tablaCursoCursada_";
                        // line 1295
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1295), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1295), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "asignatura", [], "any", false, false, false, 1295), "id", [], "any", false, false, false, 1295), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1295), "html", null, true);
                        yield "')\" 
                                   placeholder=\"Nombre y apellido\">
                        </div>
                    </div>

                    <!-- TABLA DE CURSADAS -->
                    <table id=\"tablaCursoCursada_";
                        // line 1301
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["comision"], "id", [], "any", false, false, false, 1301), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 1301), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "asignatura", [], "any", false, false, false, 1301), "id", [], "any", false, false, false, 1301), "html", null, true);
                        yield "_";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1301), "html", null, true);
                        yield "\" 
                        class=\"tabla_comision\" border=\"1\">
                        <thead>
                            ";
                        // line 1305
                        yield "                            <tr class=\"encabezado-docente\">
                                <th colspan=\"";
                        // line 1306
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((4 + Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "evaluacions", [], "any", false, false, false, 1306))), "html", null, true);
                        yield "\">
                                    ";
                        // line 1307
                        $context["docenteActivo"] = Twig\Extension\CoreExtension::first($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "cursadaDocentes", [], "any", false, false, false, 1307), function ($__cd__) use ($context, $macros) { $context["cd"] = $__cd__; return  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["cd"]) || array_key_exists("cd", $context) ? $context["cd"] : (function () { throw new RuntimeError('Variable "cd" does not exist.', 1307, $this->source); })()), "licencia", [], "any", false, false, false, 1307); }));
                        // line 1308
                        yield "                                    Docente activo: 
                                    ";
                        // line 1309
                        if (((((isset($context["docenteActivo"]) || array_key_exists("docenteActivo", $context) ? $context["docenteActivo"] : (function () { throw new RuntimeError('Variable "docenteActivo" does not exist.', 1309, $this->source); })()) && CoreExtension::getAttribute($this->env, $this->source, (isset($context["docenteActivo"]) || array_key_exists("docenteActivo", $context) ? $context["docenteActivo"] : (function () { throw new RuntimeError('Variable "docenteActivo" does not exist.', 1309, $this->source); })()), "revista", [], "any", false, false, false, 1309)) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["docenteActivo"]) || array_key_exists("docenteActivo", $context) ? $context["docenteActivo"] : (function () { throw new RuntimeError('Variable "docenteActivo" does not exist.', 1309, $this->source); })()), "revista", [], "any", false, false, false, 1309), "docente", [], "any", false, false, false, 1309)) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["docenteActivo"]) || array_key_exists("docenteActivo", $context) ? $context["docenteActivo"] : (function () { throw new RuntimeError('Variable "docenteActivo" does not exist.', 1309, $this->source); })()), "revista", [], "any", false, false, false, 1309), "docente", [], "any", false, false, false, 1309), "persona", [], "any", false, false, false, 1309))) {
                            // line 1310
                            yield "                                        ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["docenteActivo"]) || array_key_exists("docenteActivo", $context) ? $context["docenteActivo"] : (function () { throw new RuntimeError('Variable "docenteActivo" does not exist.', 1310, $this->source); })()), "revista", [], "any", false, false, false, 1310), "docente", [], "any", false, false, false, 1310), "persona", [], "any", false, false, false, 1310), "apellido", [], "any", false, false, false, 1310), "html", null, true);
                            yield ", ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["docenteActivo"]) || array_key_exists("docenteActivo", $context) ? $context["docenteActivo"] : (function () { throw new RuntimeError('Variable "docenteActivo" does not exist.', 1310, $this->source); })()), "revista", [], "any", false, false, false, 1310), "docente", [], "any", false, false, false, 1310), "persona", [], "any", false, false, false, 1310), "nombre", [], "any", false, false, false, 1310), "html", null, true);
                            yield "
                                        (Desde: ";
                            // line 1311
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["docenteActivo"]) || array_key_exists("docenteActivo", $context) ? $context["docenteActivo"] : (function () { throw new RuntimeError('Variable "docenteActivo" does not exist.', 1311, $this->source); })()), "revista", [], "any", false, false, false, 1311), "toma", [], "any", false, false, false, 1311), "d/m/Y"), "html", null, true);
                            yield ")
                                    ";
                        } else {
                            // line 1313
                            yield "                                        <span class=\"text-danger\">Sin docente activo</span>
                                    ";
                        }
                        // line 1315
                        yield "                                </th>
                            </tr>

                            ";
                        // line 1319
                        yield "                            <tr>
                                <th>Estudiante</th>
                                ";
                        // line 1321
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "evaluacions", [], "any", false, false, false, 1321));
                        foreach ($context['_seq'] as $context["_key"] => $context["evaluacion"]) {
                            // line 1322
                            yield "                                    <th>";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "tipo", [], "any", false, false, false, 1322), "html", null, true);
                            yield "<br>";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "fecha", [], "any", false, false, false, 1322), "d/m/Y"), "html", null, true);
                            yield "</th>
                                ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['evaluacion'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 1324
                        yield "                                <th>Condición</th>
                                <th>Modalidad / Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            ";
                        // line 1330
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "cursadas", [], "any", false, false, false, 1330));
                        foreach ($context['_seq'] as $context["_key"] => $context["cursada"]) {
                            // line 1331
                            yield "                                ";
                            if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "curso", [], "any", false, false, false, 1331), "comision", [], "any", false, false, false, 1331), "cicloLectivo", [], "any", false, false, false, 1331) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "comision", [], "any", false, false, false, 1331), "cicloLectivo", [], "any", false, false, false, 1331))) {
                                // line 1332
                                yield "                                    <tr>
                                        <td>";
                                // line 1333
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "alumno", [], "any", false, false, false, 1333), "html", null, true);
                                yield "</td>

                                        ";
                                // line 1335
                                $context['_parent'] = $context;
                                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "evaluacions", [], "any", false, false, false, 1335));
                                foreach ($context['_seq'] as $context["_key"] => $context["evaluacion"]) {
                                    // line 1336
                                    yield "                                            ";
                                    $context["nota"] = Twig\Extension\CoreExtension::first($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "notas", [], "any", false, false, false, 1336), function ($__n__) use ($context, $macros) { $context["n"] = $__n__; return (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["n"]) || array_key_exists("n", $context) ? $context["n"] : (function () { throw new RuntimeError('Variable "n" does not exist.', 1336, $this->source); })()), "cursada", [], "any", false, false, false, 1336), "id", [], "any", false, false, false, 1336) == CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "id", [], "any", false, false, false, 1336)); }));
                                    // line 1337
                                    yield "                                            <td>";
                                    yield (((isset($context["nota"]) || array_key_exists("nota", $context) ? $context["nota"] : (function () { throw new RuntimeError('Variable "nota" does not exist.', 1337, $this->source); })())) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["nota"]) || array_key_exists("nota", $context) ? $context["nota"] : (function () { throw new RuntimeError('Variable "nota" does not exist.', 1337, $this->source); })()), "calificacion", [], "any", false, false, false, 1337), "html", null, true)) : ("—"));
                                    yield "</td>
                                        ";
                                }
                                $_parent = $context['_parent'];
                                unset($context['_seq'], $context['_key'], $context['evaluacion'], $context['_parent']);
                                $context = array_intersect_key($context, $_parent) + $_parent;
                                // line 1339
                                yield "
                                        <td>";
                                // line 1340
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "condicion", [], "any", false, false, false, 1340), "html", null, true);
                                yield "</td>
                                        <td>";
                                // line 1341
                                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "modalidad", [], "any", true, true, false, 1341) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "modalidad", [], "any", false, false, false, 1341)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "modalidad", [], "any", false, false, false, 1341), "html", null, true)) : ("—"));
                                yield " / ";
                                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "estado", [], "any", true, true, false, 1341) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "estado", [], "any", false, false, false, 1341)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "estado", [], "any", false, false, false, 1341), "html", null, true)) : ("—"));
                                yield "</td>
                                        <td>
                                            <button class=\"btn btn-sm btn-outline-info\" 
                                                    onclick=\"openModal21(";
                                // line 1344
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "id", [], "any", false, false, false, 1344), "html", null, true);
                                yield ", ";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1344), "html", null, true);
                                yield ")\">
                                                Editar
                                            </button>
                                        </td>
                                    </tr>
                                ";
                            }
                            // line 1350
                            yield "                            ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['cursada'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 1351
                        yield "                        </tbody>
                    </table>
                </div>
            ";
                    }
                    // line 1355
                    yield "        ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['curso'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 1356
                yield "    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['comision'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tecnicatura'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 1358
        yield "





        <!-- Modal1  para crear comisiones-->
        <div id=\"Modal1\" class=\"modal\" style=\"display: none;\"> 
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeModal1()\">&times;</span>
                <div id=\"modalBody-1\" class=\"submodal\"></div>
            </div>
        </div>

        <!-- Modal11  para editar comisiones-->
        <div id=\"Modal11\" class=\"modal\" style=\"display: none;\"> 
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeModal11()\">&times;</span>
                <div id=\"modalBody-11\" class=\"submodal\"></div>
            </div>
        </div>

        <!-- Modal2 para crear cursadas!!!-->
        <div id=\"Modal2\" class=\"modal\" style=\"display: none;\">
    <div class=\"modal-content\">
        <div id=\"modal-cursadas\">

            <!--  TÍTULO del modal (se llena dinámicamente) -->
           <h3 id=\"modalTitleCurso\" style=\"text-align: center; margin-top: 15px;\"></h3>

            <!--  Contenido dinámico + botón cerrar -->
            <div class=\"modal-content2\">
                <span class=\"close\" onclick=\"closeModal2()\">&times;</span>
                <div id=\"modalBody-2\" class=\"submodal\"></div>
            </div>

        </div>
    </div>
</div>

        <!-- Modal21 para editar cursada!!!-->
        <div id=\"Modal21\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div class=\"modal-content21\">
                    <span class=\"close\" onclick=\"closeModal21()\">&times;</span>
                    <div id=\"modalBody-21\" class=\"submodal\"></div>
                </div>
            </div>    
        </div>

        <!-- Modal3  para crear cursos!!!!-->
        <div id=\"Modal3\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div class=\"modal-content3\">
                    <span class=\"close\" onclick=\"closeModal3()\">&times;</span>
                    <div id=\"modalBody-3\" class=\"submodal\"></div>
                </div>
            </div>    
        </div>

        <!-- Modal31  para editar cursos!!!!-->
        <div id=\"Modal31\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div class=\"modal-content31\">
                    <span class=\"close\" onclick=\"closeModal31()\">&times;</span>
                    <div id=\"modalBody-31\" class=\"submodal\"></div>
                </div>
            </div>    
        </div>

        <!-- Modal4  para crear cursada docente!!!!-->
        <div id=\"Modal4\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div class=\"modal-content4\">
                    <span class=\"close\" onclick=\"closeModal4()\">&times;</span>
                    <div id=\"modalBody-4\" class=\"submodal\"></div>
                </div>
            </div>    
        </div>

        <!-- Modal41  para editar cursada docente!!!!-->
        <div id=\"Modal41\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div class=\"modal-content41\">
                    <span class=\"close\" onclick=\"closeModal41()\">&times;</span>
                    <div id=\"modalBody-41\" class=\"submodal\"></div>
                </div>
            </div>    
        </div>
                    <!-- ModalHorario para cargar horarios -->
            <div id=\"ModalHorario\" class=\"modal\" style=\"display: none;\">
                <div class=\"modal-content\">
                    <div class=\"modal-content-horario\">
                        <span class=\"close\" onclick=\"closeModalHorario()\">&times;</span>
                        <div id=\"modalBodyHorario\" class=\"submodal\"></div>
                    </div>
                </div>    
            </div>
            <!-- Modal Editar Horario -->
            <div id=\"ModalEditHorario\" class=\"modal\" style=\"display:none;\">
                <div class=\"modal-content\">
                    <span class=\"close\" onclick=\"closeModalEditHorario()\">&times;</span>
                    <div id=\"modalBodyEditHorario\"class=\"submodal\">
                        <!-- Aquí se cargará el formulario AJAX -->
                    </div>
                </div>
            </div>




       

    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "vistascursada/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  2078 => 1358,  2068 => 1356,  2062 => 1355,  2056 => 1351,  2050 => 1350,  2039 => 1344,  2031 => 1341,  2027 => 1340,  2024 => 1339,  2015 => 1337,  2012 => 1336,  2008 => 1335,  2003 => 1333,  2000 => 1332,  1997 => 1331,  1993 => 1330,  1985 => 1324,  1974 => 1322,  1970 => 1321,  1966 => 1319,  1961 => 1315,  1957 => 1313,  1952 => 1311,  1945 => 1310,  1943 => 1309,  1940 => 1308,  1938 => 1307,  1934 => 1306,  1931 => 1305,  1919 => 1301,  1904 => 1295,  1896 => 1294,  1888 => 1293,  1868 => 1286,  1857 => 1280,  1846 => 1274,  1838 => 1269,  1828 => 1268,  1825 => 1267,  1822 => 1266,  1817 => 1265,  1813 => 1264,  1810 => 1263,  1807 => 1262,  1804 => 1261,  1800 => 1260,  1679 => 1141,  1665 => 1135,  1656 => 1131,  1654 => 1130,  1644 => 1124,  1627 => 1122,  1623 => 1120,  1615 => 1118,  1612 => 1117,  1595 => 1116,  1591 => 1114,  1568 => 1112,  1551 => 1111,  1546 => 1109,  1542 => 1108,  1538 => 1107,  1530 => 1104,  1519 => 1102,  1514 => 1100,  1510 => 1099,  1506 => 1098,  1502 => 1097,  1499 => 1096,  1494 => 1095,  1482 => 1088,  1472 => 1083,  1466 => 1082,  1460 => 1081,  1449 => 1075,  1443 => 1072,  1431 => 1067,  1422 => 1064,  1417 => 1063,  1413 => 1062,  1405 => 1056,  1396 => 1052,  1390 => 1049,  1387 => 1048,  1384 => 1047,  1370 => 1041,  1365 => 1039,  1361 => 1038,  1357 => 1037,  1353 => 1036,  1346 => 1035,  1341 => 1034,  1339 => 1033,  1336 => 1032,  1333 => 1031,  1331 => 1030,  1317 => 1019,  1301 => 1008,  1297 => 1007,  1285 => 1000,  1281 => 999,  1274 => 997,  1270 => 996,  1261 => 990,  1248 => 982,  1240 => 978,  1236 => 977,  1221 => 964,  1212 => 960,  1210 => 959,  1201 => 957,  1196 => 956,  1191 => 955,  1168 => 935,  1009 => 779,  981 => 753,  975 => 752,  966 => 749,  961 => 748,  956 => 747,  952 => 746,  948 => 744,  935 => 743,  857 => 674,  840 => 659,  784 => 605,  779 => 602,  730 => 555,  725 => 552,  681 => 510,  671 => 502,  617 => 450,  612 => 447,  572 => 409,  567 => 406,  499 => 340,  495 => 338,  432 => 277,  428 => 275,  390 => 239,  385 => 236,  345 => 198,  340 => 195,  207 => 63,  201 => 61,  199 => 60,  196 => 59,  190 => 57,  188 => 56,  181 => 55,  179 => 54,  139 => 16,  132 => 10,  119 => 9,  106 => 6,  102 => 5,  89 => 4,  66 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Hello VistascursadaController!{% endblock %}
{% block stylesheets %}
{{ parent() }}
    <link rel=\"stylesheet\" href=\"{{ asset('css/Vistascursada.css') }}\">
    {% endblock %}

{% block javascripts %}
    {{ parent() }}
    

    {#Scripts de filtros, vistas de tablas y la session iniciada -vista del usuario-#}

    
    <script>
       

        function filterCursadas(comisionId) {
            let searchEstudiante = document.getElementById(\"searchAsignatura_\" + comisionId).value.toLowerCase();
            let table = document.getElementById(\"tablaCursada_\" + comisionId); // Obtener la tabla de cursadas específica
            let rows = table.getElementsByTagName(\"tr\");

            for (let i = 2; i < rows.length; i++) { // Comienza en 2 para omitir los encabezados
                let cells = rows[i].getElementsByTagName(\"td\");
                if (cells.length > 0) {
                    let estudiante = cells[1].textContent.toLowerCase(); // Cambiado a la columna de estudiante

                    if (estudiante.includes(searchEstudiante)) {
                        rows[i].style.display = \"\";
                    } else {
                        rows[i].style.display = \"none\";
                    }
                }
            }
        }


       document.addEventListener('DOMContentLoaded', function() {

    // 1️⃣ Ocultar todo al inicio
    document.querySelectorAll('[id^=\"contenedor-comisiones-\"], [id^=\"contenedorCursada_\"]').forEach(div => {
        div.style.display = 'none';
    });

    // Mostrar solo tecnicaturas
    const contenedorTec = document.getElementById('contenedor-tecnicaturas');
    if (contenedorTec) contenedorTec.style.display = 'block';

    const search = document.getElementById('searchs');
    if (search) search.style.display = 'block';

    // 2️⃣ Mostrar según Twig si existen variables definidas
    {% if comId is defined and comId is not null %}
        showCursada({{ comId|default('null') }}, {{ tecId|default('null') }});
    {% elseif tecId is defined and tecId is not null %}
        showComision({{ tecId|default('null') }});
    {% endif %}

    {% if cursoId is defined and cursoId is not null %}
        showCurso({{ cursoId|default('null') }});
    {% endif %}
});


// Mostrar tecnicaturas y ocultar todo lo demás
function showTecnicaturas() {
    // Ocultar todas las comisiones
    document.querySelectorAll('[id^=\"contenedor-comisiones-\"]').forEach(div => div.style.display = 'none');

    // Ocultar todas las cursadas
    document.querySelectorAll('[id^=\"contenedorCursada_\"]').forEach(div => div.style.display = 'none');

    // Mostrar contenedor de tecnicaturas
    const tecnicaturas = document.getElementById('contenedor-tecnicaturas');
    if (tecnicaturas) tecnicaturas.style.display = 'block';

    // Mostrar buscador
    const search = document.getElementById('searchs');
    if (search) search.style.display = 'block';
}

// Ocultar tecnicaturas
function hideTecnicaturas() {
    const tecnicaturas = document.getElementById('contenedor-tecnicaturas');
    if (tecnicaturas) tecnicaturas.style.display = 'none';

    const search = document.getElementById('searchs');
    if (search) search.style.display = 'none';
}

// Mostrar comisiones de una tecnicatura
function showComision(tecnicaturaId) {
    hideTecnicaturas();

    // Ocultar todas las cursadas
    document.querySelectorAll('[id^=\"contenedorCursada_\"]').forEach(div => div.style.display = 'none');

    // Mostrar comisiones de la tecnicatura seleccionada
    const comisiones = document.getElementById(`contenedor-comisiones-\${tecnicaturaId}`);
    if (comisiones) comisiones.style.display = 'block';
}

// Ocultar comisiones y volver a tecnicaturas
function hideComision(tecnicaturaId) {
    const comisiones = document.getElementById(`contenedor-comisiones-\${tecnicaturaId}`);
    if (comisiones) comisiones.style.display = 'none';

    showTecnicaturas();
}
// Mostrar cursada de una comisión
function showCursada(comisionId, tecnicaturaId) {
    // Oculta todas las comisiones y cursadas
    document.querySelectorAll('[id^=\"contenedor-comisiones-\"], [id^=\"contenedorCursada_\"]').forEach(div => div.style.display = 'none');

    // Muestra la cursada correcta
    const cursada = document.getElementById(`contenedorCursada_\${comisionId}_\${tecnicaturaId}`);
    if (cursada) cursada.style.display = 'block';

    // Ocultar buscador
    const search = document.getElementById('searchs');
    if (search) search.style.display = 'none';
}

// Ocultar cursada y volver a comisiones
function hideCursada(comisionId, tecnicaturaId) {
    const cursada = document.getElementById(`contenedorCursada_\${comisionId}_\${tecnicaturaId}`);
    if (cursada) cursada.style.display = 'none';

    const comisiones = document.getElementById(`contenedor-comisiones-\${tecnicaturaId}`);
    if (comisiones) comisiones.style.display = 'block';
}

// Mostrar cursada de un curso específico
function showCursoCursada(comisionId, tecnicaturaId, asignaturaId, cursoId) {
    // Ocultar todos los divs de cursos/cursadas
    document.querySelectorAll('[id^=\"contenedorCursoCursada_\"]').forEach(div => div.style.display = 'none');

    // Mostrar el div correcto
    const cursoDiv = document.getElementById(`contenedorCursoCursada_\${comisionId}_\${tecnicaturaId}_\${asignaturaId}_\${cursoId}`);
    if (cursoDiv) cursoDiv.style.display = 'block';

    // Ocultar el listado de cursadas de la comisión
    const cursadaDiv = document.getElementById(`contenedorCursada_\${comisionId}_\${tecnicaturaId}`);
    if (cursadaDiv) cursadaDiv.style.display = 'none';
}

// Volver de la cursada de un curso a la lista de cursadas de la comisión
function hideCursoCursada(comisionId, tecnicaturaId) {
    // Ocultar todos los cursos
    document.querySelectorAll('[id^=\"contenedorCursoCursada_\"]').forEach(div => div.style.display = 'none');

    // Mostrar de nuevo la lista de cursadas de la comisión
    const cursadaDiv = document.getElementById(`contenedorCursada_\${comisionId}_\${tecnicaturaId}`);
    if (cursadaDiv) cursadaDiv.style.display = 'block';
}

       

        
// OCULTAR TODAS LAS TABLAS
        

        function hideAllTables() {
            // Ocultar todas las tablas de Comisiones, Cursadas y Tecnicaturas
            let tables = document.querySelectorAll('.tabla_home, .tabla_comision, .tabla_cursada, .tabla_curso');
            tables.forEach(table => table.style.display = 'none');

            // Mostrar la tabla de tecnicaturas principal
            let tablaTecnicaturas = document.getElementById('tablaTecnicaturas');
            if (tablaTecnicaturas) {
                tablaTecnicaturas.style.display = '';
            }

            // Mostrar filtro de tecnicaturas
            let search = document.getElementById(`searchs`);
            if (search) {
                search.style.display = '';
            }

            // Ocultar el botón de regresar
            let backButton = document.getElementById(`backButton`);
            if (backButton) {
                backButton.style.display = 'none';
            }
        }

      

    </script>
   


    {#script para crear comisiones#}
    <script>
        function openModal1(tecnicaturaId) {
            // Generar la URL con los IDs correctos
            const url = \"{{ path('crear_comision', { 'tecnicatura_id': '__tecnicaturaId__' }) }}\"
                .replace('__tecnicaturaId__', tecnicaturaId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-1').innerHTML = html;
                    document.getElementById('Modal1').style.display = 'block';


                    // Asignar valores y manipular campos
                    const anioInput = document.getElementById('comision_anio');
                    const comisionInput = document.getElementById('comision_comision');
                    const turnoInput = document.getElementById('comision_turno');
                    const tecnicaturaInput = document.getElementById('comision_tecnicatura');

                    // Ocultar label de tecnicatura
                    const labelTecnicatura = document.querySelector('label[for=\"comision_tecnicatura\"]');
                    if (labelTecnicatura) {
                        labelTecnicatura.style.display = 'none';
                    }

                    if (tecnicaturaInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        tecnicaturaInput.value = tecnicaturaId;
                        tecnicaturaInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        tecnicaturaInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                    
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }
        function closeModal1() {
            document.getElementById('Modal1').style.display = 'none';
            document.getElementById('modalBody-1').innerHTML = '';
        }
    </script>

    {#script para editar comisiones#}
    <script>
        function openModal11(comisionId, tecnicaturaId) {
            // Generar la URL con los IDs correctos
            const url = \"{{ path('editar_comision', { 'comision_id': '__comisionId__', 'tecnicatura_id': '__tecnicaturaId__' }) }}\"
                .replace('__comisionId__', comisionId)
                .replace('__tecnicaturaId__', tecnicaturaId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-11').innerHTML = html;
                    document.getElementById('Modal11').style.display = 'block';
                    // Asignar valores y manipular campos
                    const anioInput = document.getElementById('comision_anio');
                    const comisionInput = document.getElementById('comision_comision');
                    const turnoInput = document.getElementById('comision_turno');
                    const tecnicaturaInput = document.getElementById('comision_tecnicatura');

                    // Ocultar label de tecnicatura
                    const labelTecnicatura = document.querySelector('label[for=\"comision_tecnicatura\"]');
                    if (labelTecnicatura) {
                        labelTecnicatura.style.display = 'none';
                    }

                    if (tecnicaturaInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        tecnicaturaInput.value = tecnicaturaId;
                        tecnicaturaInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        tecnicaturaInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    } 
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }
        function closeModal11() {
            document.getElementById('Modal11').style.display = 'none';
            document.getElementById('modalBody-11').innerHTML = '';
        }
    </script>

     {# Script para crear horarios #}
<script>
function openModalHorario(cursoId) {
   const url = \"{{ path('app_vistascursada_horario_new', { 'curso_id': 'CURSO_ID' }) }}\".replace('CURSO_ID', cursoId);


    fetch(url)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error al cargar el formulario: ' + response.statusText);
            }
            return response.text();
        })
        .then(html => {
            document.getElementById('modalBodyHorario').innerHTML = html;
            document.getElementById('ModalHorario').style.display = 'block';

            const cursoInput = document.getElementById('horario_curso');
            if (cursoInput) {
                cursoInput.value = cursoId;
                cursoInput.style.display = 'none';
                const label = document.querySelector('label[for=\"horario_curso\"]');
                if (label) label.style.display = 'none';
            }

            const form = document.getElementById('form-horario');
            if (form) {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();
                    const formData = new FormData(form);
                    fetch(url, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        if (response.ok) {
                            closeModalHorario();
                            location.reload();
                        } else {
                            return response.text().then(html => {
                                document.getElementById('modalBodyHorario').innerHTML = html;
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error al guardar el horario:', error);
                        alert('Hubo un error al guardar el horario.');
                    });
                });
            }
        })
        .catch(error => {
            console.error('Error al cargar el formulario de horario:', error);
            alert('No se pudo cargar el formulario de horario. Intenta nuevamente.');
        });
}

function closeModalHorario() {
    document.getElementById('ModalHorario').style.display = 'none';
    document.getElementById('modalBodyHorario').innerHTML = '';
}
</script>

{#Script para editar horarios#}
    <script>
function openModalEditHorario(horarioId) {
    const url = \"{{ path('app_vistascursada_horario_edit', {'horario_id': 'HORARIO_ID'}) }}\".replace('HORARIO_ID', horarioId);

    fetch(url)
    .then(response => {
        if (!response.ok) throw new Error('Error al cargar formulario');
        return response.text();
    })
    .then(html => {
        document.getElementById('modalBodyEditHorario').innerHTML = html;
        document.getElementById('ModalEditHorario').style.display = 'block';

        // Ocultar el campo curso si existe
        const cursoInput = document.getElementById('horario_curso');
        if (cursoInput) {
            cursoInput.style.display = 'none';
            const labelCurso = document.querySelector('label[for=\"horario_curso\"]');
            if(labelCurso) labelCurso.style.display = 'none';
        }

        // Agregar manejador al submit
        const form = document.querySelector('#modalBodyEditHorario form');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(form);
                fetch(url, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    if (response.status === 204) {
                        closeModalEditHorario();
                        location.reload();
                    } else {
                        return response.text().then(html => {
                            document.getElementById('modalBodyEditHorario').innerHTML = html;
                        });
                    }
                })
                .catch(err => {
                    alert('Error al guardar horario');
                    console.error(err);
                });
            });
        }
    })
    .catch(error => {
        alert('No se pudo cargar el formulario de edición.');
        console.error(error);
    });
}

function closeModalEditHorario() {
    document.getElementById('ModalEditHorario').style.display = 'none';
    document.getElementById('modalBodyEditHorario').innerHTML = '';
}
</script>





    {#script para crear cursada docente#}
    <script>
        function openModal4(cursoId) {
            // Generar la URL con los IDs correctos
            const url = \"{{ path('crear_cursada_docente', { 'curso_id': '__cursoId__' }) }}\"
                .replace('__cursoId__', cursoId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-4').innerHTML = html;
                    document.getElementById('Modal4').style.display = 'block';
                    // Asignar valores y manipular campos
                    const tomaInput = document.getElementById('cursada_docente_toma');
                    const ceseInput = document.getElementById('cursada_docente_cese');
                    const docenteInput = document.getElementById('cursada_docente_docente');
                    const revistaInput = document.getElementById('cursada_docente_revista');
                    const licenciaInput = document.getElementById('cursada_docente_licencia');
                    const cursoInput = document.getElementById('cursada_docente_curso');

                    // Ocultar label de tecnicatura
                    const labelCurso = document.querySelector('label[for=\"cursada_docente_curso\"]');
                    if (labelCurso) {
                        labelCurso.style.display = 'none';
                    }

                    if (cursoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        cursoInput.value = cursoId;
                        cursoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        cursoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                    
                })  
                .catch(error => console.error('Error al cargar el formulario de cursada docente:', error));
        }
        function closeModal4() {
            document.getElementById('Modal4').style.display = 'none';
            document.getElementById('modalBody-4').innerHTML = '';
        }
    </script>

    {#script para editar cursada docente#}
    <script>
        function openModal41(cursoId, cursadaDocenteId) {
            // Generar la URL con los IDs correctos
            const url = \"{{ path('editar_cursada_docente', { 'curso_id': '__cursoId__', 'cursada_docente_id': '__cursadaDocenteId__' }) }}\"
                .replace('__cursoId__', cursoId)
                .replace('__cursadaDocenteId__', cursadaDocenteId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-41').innerHTML = html;
                    document.getElementById('Modal41').style.display = 'block';


                    // Asignar valores y manipular campos
                    const tomaInput = document.getElementById('cursada_docente_toma');
                    const ceseInput = document.getElementById('cursada_docente_cese');
                    const docenteInput = document.getElementById('cursada_docente_docente');
                    const revistaInput = document.getElementById('cursada_docente_revista');
                    const licenciaInput = document.getElementById('cursada_docente_licencia');
                    const cursoInput = document.getElementById('cursada_docente_curso');

                    // Ocultar label de tecnicatura
                    const labelDocente = document.querySelector('label[for=\"cursada_docente_docente\"]');
                    if (labelDocente) {
                        labelDocente.style.display = 'none';
                    }

                    if (docenteInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        docenteInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        docenteInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }

                    // Ocultar label de tecnicatura
                    const labelCurso = document.querySelector('label[for=\"cursada_docente_curso\"]');
                    if (labelCurso) {
                        labelCurso.style.display = 'none';
                    }

                    if (cursoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        cursoInput.value = cursoId;
                        cursoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        cursoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                    
                })  
                .catch(error => console.error('Error al cargar el formulario de cursada docente:', error));
        }
        function closeModal41() {
            document.getElementById('Modal41').style.display = 'none';
            document.getElementById('modalBody-41').innerHTML = '';
        }
    </script>

    {#Script para agregar curso#}
    <script>
        function openModal3(tecnicaturaId, comisionId) {
            // Verificar si los IDs están correctos
            if (!tecnicaturaId || !comisionId) {
                console.error(\"IDs inválidos. Tecnicatura ID o Comisión ID está faltando.\");
                return;
            }
            // Generar la URL con los IDs correctos
            const url = \"{{ path('crear_curso', { 'tecnicatura_id': '__tecnicaturaId__', 'comision_id': '__comisionId__' }) }}\"
                .replace('__tecnicaturaId__', encodeURIComponent(tecnicaturaId))
                .replace('__comisionId__', encodeURIComponent(comisionId));
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-3').innerHTML = html;
                    document.getElementById('Modal3').style.display = 'block';


                    // Asignar valores y manipular campos
                    const cicloInput = document.getElementById('curso_ciclo_lectivo');
                    const horarioInput = document.getElementById('curso_horario');
                    const asignaturaInput = document.getElementById('curso_asignatura');
                    const comisionInput = document.getElementById('curso_comision');


                    
                    

                    // Ocultar label de nota se generan las notas vacias
                    const labelComision = document.querySelector('label[for=\"curso_comision\"]');
                    if (labelComision) {
                        labelComision.style.display = 'none';
                    }

                    if (comisionInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        comisionInput.value = comisionId;
                        comisionInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        comisionInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }                  
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }
        function closeModal3() {
            document.getElementById('Modal3').style.display = 'none';
            document.getElementById('modalBody-31').innerHTML = '';
        }
    </script>

    {#script para editar curso#}
    <script>
        function openModal31(cursoId, asignaturaId, comisionId) {
            // Generar la URL con los IDs correctos
            const url = \"{{ path('editar_curso', { 'curso_id': '__cursoId__'}) }}\"
                .replace('__cursoId__', cursoId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-31').innerHTML = html;
                    document.getElementById('Modal31').style.display = 'block';

                    // Asignar valores y manipular campos
                    const cicloInput = document.getElementById('curso_ciclo_lectivo');
                    const horarioInput = document.getElementById('curso_horario');
                    const asignaturaInput = document.getElementById('curso_asignatura');
                    const comisionInput = document.getElementById('curso_comision');                 
                    // Ocultar label de tecnicatura
                    const labelAsignatura = document.querySelector('label[for=\"curso_asignatura\"]');
                    if (labelAsignatura) {
                        labelAsignatura.style.display = 'none';
                    }

                    if (asignaturaInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        asignaturaInput.value = asignaturaId;
                        asignaturaInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        asignaturaInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }

                    // Ocultar label de nota se generan las notas vacias
                    const labelComision = document.querySelector('label[for=\"curso_comision\"]');
                    if (labelComision) {
                        labelComision.style.display = 'none';
                    }

                    if (comisionInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        comisionInput.value = comisionId;
                        comisionInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        comisionInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }
        function closeModal31() {
            document.getElementById('Modal31').style.display = 'none';
            document.getElementById('modalBody-31').innerHTML = '';
        }
    </script>

        {#script para editar cursada#}
    <script>
        function openModal21(cursadaId, cursoId) {
            // Generar la URL con los IDs correctos
            const url = \"{{ path('editar_cursada', { 'cursada_id': '__cursadaId__', 'curso_id': '__cursoId__'}) }}\"
                .replace('__cursadaId__', cursadaId)
                .replace('__cursoId__', cursoId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-21').innerHTML = html;
                    document.getElementById('Modal21').style.display = 'block';
                    // Asignar valores y manipular campos
                    const condicionInput = document.getElementById('cursada_condicion');                   
                    const alumnoInput = document.getElementById('cursada_alumno');
                    const modalidadInput = document.getElementById('cursada_modalidad');
                    const cursoInput = document.getElementById('cursada_curso');                  
                    const NOTAInput = document.getElementById('cursada_nota_id');          
                    // Ocultar label de alumno
                    const labelAlumno = document.querySelector('label[for=\"cursada_alumno\"]');
                    if (labelAlumno) {
                        labelAlumno.style.display = 'none';
                    }
                    if (alumnoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        
                        alumnoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        alumnoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                    // Ocultar label de tecnicatura
                    const labelCurso = document.querySelector('label[for=\"cursada_curso\"]');
                    if (labelCurso) {
                        labelCurso.style.display = 'none';
                    }
                    if (cursoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input                       
                        cursoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        cursoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                    // Ocultar label de nota se generan las notas vacias
                    const labelNOTA = document.querySelector('label[for=\"cursada_nota_id\"]');
                    if (labelNOTA) {
                        labelNOTA.style.display = 'none';
                    }
                    if (NOTAInput) {  //aqui evaluo la nota id de la posicion donde estoy y guardo en el input no lo necesita al crear cursada(nota empty) 
                        /*notaInput.value = '';  nada, ya que quiero guardar nota sin calificaciones se edita y agregan notas mas adelante*/
                        NOTAInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        NOTAInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }
        function closeModal21() {
            document.getElementById('Modal21').style.display = 'none';
            document.getElementById('modalBody-21').innerHTML = '';
        }
    </script> 

  {# Script para agregar cursadas #}
<script>
function openModal2(tecnicaturaId, comisionId, cursoId, asignaturaNombre, comisionNombre, cupof) {
    if (!cursoId) {
        console.error(\"ID de curso faltante.\");
        return;
    }

    // Generar título al estilo del __toString() de Curso
    const titulo = `\${asignaturaNombre} - \${comisionNombre} [CUPOF: \${cupof}]`;
    const tituloElemento = document.getElementById('modalTitleCurso');
    if (tituloElemento) {
        tituloElemento.textContent = `Añadir estudiante a \${titulo}`;
    }

    // Generar la URL pasando solo el cursoId
    const url = \"{{ path('crear_cursada_directo', { 'curso_id': '__cursoId__' }) }}\"
        .replace('__cursoId__', encodeURIComponent(cursoId));

    // Realizar la solicitud fetch
    fetch(url)
        .then(response => response.text())
        .then(html => {
            document.getElementById('modalBody-2').innerHTML = html;
            document.getElementById('Modal2').style.display = 'block';

            \$('#cursada_alumno').select2({
    placeholder: 'Seleccionar alumno',
    allowClear: true,
    width: '60%',
    minimumResultsForSearch: 5, // oculta buscador si hay pocos elementos
    dropdownCssClass: 'select2-minimal-dropdown',
    containerCssClass: 'select2-minimal'
});


            // Asignar valores y manipular campos
            const condicionInput = document.getElementById('cursada_condicion');                   
            const alumnoInput = document.getElementById('cursada_alumno');
            const modalidadInput = document.getElementById('cursada_modalidad');
            const cursoInput = document.getElementById('cursada_curso');                  
            const notaInput = document.getElementById('cursada_nota_id');

            // Ocultar label de curso
            const labelCurso = document.querySelector('label[for=\"cursada_curso\"]');
            if (labelCurso) {
                labelCurso.style.display = 'none';
            }

            if (cursoInput) {
                cursoInput.value = cursoId;
                cursoInput.setAttribute('readonly', true);
                cursoInput.style.display = 'none';
            }

            // Ocultar label de nota
            const labelNota = document.querySelector('label[for=\"cursada_nota_id\"]');
            if (labelNota) {
                labelNota.style.display = 'none';
            }

            if (notaInput) {
                notaInput.setAttribute('readonly', true);
                notaInput.style.display = 'none';
            }
        })  
        .catch(error => console.error('Error al cargar el formulario de edición:', error));
}

function closeModal2() {
    document.getElementById('Modal2').style.display = 'none';
    document.getElementById('modalBody-2').innerHTML = '';
}
</script>
<script src=\"https://code.jquery.com/jquery-3.6.0.min.js\"></script>
<script src=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js\"></script>


    



{% endblock %}


{% block body %}


    {% for label, messages in app.session.flashbag.all() %}
        {% for message in messages %}
            <div class=\"alert alert-{{ label }}\">
                {{ message }}
            </div>
        {% endfor %}
    {% endfor %}


<!--SCRIPT PARA EL FILTRO DE CICLO LECTIVO-->
<script>
document.addEventListener(\"DOMContentLoaded\", function() {
    const inputCiclo = document.getElementById('ciclo-lectivo-input');

    if (inputCiclo) {
        const currentYear = new Date().getFullYear();
        inputCiclo.value = currentYear;

        inputCiclo.addEventListener('input', function() {
            this.value = this.value.replace(/\\D/g, '').slice(0, 4);
        });

        inputCiclo.addEventListener('keydown', function(event) {
            if (event.key === \"Enter\") {
                event.preventDefault();
                filtrarPorCicloLectivo();
            }
        });
    }

    window.filtrarPorCicloLectivo = function() {
        const cicloLectivo = inputCiclo.value;
        if (cicloLectivo.length === 4) {
            window.location.href = \"{{ url('app_vistascursada') }}?cicloLectivo=\" + cicloLectivo;
        } else {
            alert('Por favor, ingresa un ciclo lectivo válido de 4 dígitos.');
        }
    }
});

</script>





<script>
    
function toggleDropdownDocente(cursoId) {
  const dropdown = document.getElementById('dropdown-docentes-' + cursoId);
  if (!dropdown) return;

  // Cerrar otros dropdowns docentes
  document.querySelectorAll('.dropdown-docentes.show').forEach(menu => {
    if (menu !== dropdown) {
      menu.classList.remove('show');
      menu.style.display = 'none';
    }
  });
  // Cerrar dropdowns horarios para que no estén abiertos juntos
  document.querySelectorAll('.dropdown-horarios.show').forEach(menu => {
    menu.classList.remove('show');
    menu.style.display = 'none';
  });

  // Alternar el dropdown clickeado
  if (dropdown.classList.contains('show')) {
    dropdown.classList.remove('show');
    dropdown.style.display = 'none';
  } else {
    dropdown.classList.add('show');
    dropdown.style.display = 'block';
  }
}

function toggleDropdownHorario(cursoId) {
  const dropdown = document.getElementById('dropdown-horarios-' + cursoId);
  if (!dropdown) return;

  // Cerrar otros dropdowns horarios
  document.querySelectorAll('.dropdown-horarios.show').forEach(menu => {
    if (menu !== dropdown) {
      menu.classList.remove('show');
      menu.style.display = 'none';
    }
  });
  // Cerrar dropdowns docentes para que no estén abiertos juntos
  document.querySelectorAll('.dropdown-docentes.show').forEach(menu => {
    menu.classList.remove('show');
    menu.style.display = 'none';
  });

  // Alternar el dropdown clickeado
  if (dropdown.classList.contains('show')) {
    dropdown.classList.remove('show');
    dropdown.style.display = 'none';
  } else {
    dropdown.classList.add('show');
    dropdown.style.display = 'block';
  }
}

// Cerrar dropdowns si clic afuera
document.addEventListener('click', function(event) {
  if (!event.target.closest('.editar-container')) {
    document.querySelectorAll('.dropdown-horarios.show, .dropdown-docentes.show').forEach(menu => {
      menu.classList.remove('show');
      menu.style.display = 'none';
    });
  }
});


</script>


<script>
// FILTRO DE TECNICATURAS
function filterTableTecnicatura() {
    let searchNombre = document.getElementById(\"searchNombre\").value.toLowerCase();
    let searchReso = document.getElementById(\"searchResolucion\").value.toLowerCase();
    let table = document.getElementById(\"tablaTecnicaturas\");
    let rows = table.getElementsByTagName(\"tr\");

    for (let i = 1; i < rows.length; i++) {
        let cells = rows[i].getElementsByTagName(\"td\");
        if (cells.length === 0) continue; // Evita errores en filas vacías

        let contenido = cells[0].textContent.toLowerCase();

        // Buscar si el texto contiene ambos filtros
        if (contenido.includes(searchNombre) && contenido.includes(searchReso)) {
            rows[i].style.display = \"\";
        } else {
            rows[i].style.display = \"none\";
        }
    }
}
</script>
<script>

    function filtrarComisiones(tecnicaturaId) {
    const anio = document.getElementById(`filtroAnio_\${tecnicaturaId}`).value;
    const turno = document.getElementById(`filtroTurno_\${tecnicaturaId}`).value;
    const estado = document.getElementById(`filtroEstado_\${tecnicaturaId}`).value;

    const tabla = document.getElementById(`tablaComision_\${tecnicaturaId}`);
    const filas = tabla.querySelectorAll(\"tbody tr\");

    filas.forEach(fila => {
        const tdAnio = fila.cells[0].textContent.trim();
        const tdTurno = fila.cells[3].textContent.trim();
        const tdEstado = fila.cells[2].textContent.trim();

        let mostrar = true;

        if(anio && tdAnio !== anio) mostrar = false;
        if(turno && tdTurno !== turno) mostrar = false;
        if(estado && tdEstado !== estado) mostrar = false;

        fila.style.display = mostrar ? \"\" : \"none\";
    });
}

</script>







    <div id=\"body-vistas\">
       <div id=\"contenedor-tecnicaturas\" class=\"contenedor-bloque\">
         <!-- Campo de búsqueda de ciclo lectivo -->
<div class=\"ciclo-lectivo-container\">
    <form id=\"form-ciclo-lectivo\" class=\"form-inline navbar-search\" onsubmit=\"return false;\">
        <div class=\"input-group\">
            <input id=\"ciclo-lectivo-input\" type=\"text\" class=\"form-control\" 
                   placeholder=\"Ciclo Lectivo - Cohorte...\" aria-label=\"Search\" maxlength=\"4\">
            <div class=\"input-group-append\">
                <button class=\"btn btn-primary\" type=\"button\" onclick=\"filtrarPorCicloLectivo()\">
                    <i class=\"fas fa-search fa-sm\"></i>
                </button>
            </div>
        </div>
    </form>
</div>

    <h1 id=\"vistas\">Comisiones, Cursadas y Curso del Cohorte {{ cicloLectivo }}</h1>
    

    <div class=\"menu-acciones-filtros\">
        <div class=\"flitros\">
        <label for=\"searchNombre\">Buscar por Nombre:</label>
        <input type=\"text\" id=\"searchNombre\" onkeyup=\"filterTableTecnicatura()\" placeholder=\"Buscar por nombre...\">
        <label for=\"searchResolucion\">Buscar por Resolucion:</label>
        <input type=\"text\" id=\"searchResolucion\" onkeyup=\"filterTableTecnicatura()\" placeholder=\"Buscar por resolucion...\">
        </div>
    </div>

    <!-- TABLA DE TECNICATURAS PARA ACCEDER A COMISIONES -->
    <table class=\"tabla_home\" id=\"tablaTecnicaturas\">
        <thead>
            <tr>
                <th>Tecnicatura</th>
            </tr>
        </thead>
        <tbody>
            {% for tecnicatura in tecnicaturas %}
                <tr onclick=\"showComision({{ tecnicatura.id }})\" class=\"fila-clicable\">
                    <td>{{ tecnicatura.nombre }} — {{ tecnicatura.numeroResolucion }}</td>
                </tr>
            {% else %}
                <tr>
                    <td>No se encontraron registros</td>
                </tr>
            {% endfor %}
        </tbody>
    </table>

</div>



<!-- FIN DE LA TABLA DE TECNICATURAS-->

<!-- TABLA DE COMISIONES -->

       

   {% for tecnicatura in tecnicaturas %}
    <div id=\"contenedor-comisiones-{{ tecnicatura.id }}\" class=\"contenedor-bloque\" style=\"display: none;\">
        
        <!-- TÍTULO -->
        <h2 class=\"titulo-tecnicatura\">
            {{ tecnicatura.nombre }} — Cohorte {{ cicloLectivo }}
        </h2>

       <!-- MENÚ DE ACCIONES Y FILTROS -->
<div class=\"menu-acciones-filtros\">
    <button type=\"button\" onclick=\"showTecnicaturas()\" class=\"btn btn-secondary\">
        Volver a Tecnicaturas
    </button>
    <button onclick=\"openModal1('{{ tecnicatura.id }}')\" class=\"btn btn-primary\">
        Crear Comisión
    </button>

    <!-- FILTROS -->
    <div class=\"filtros\">
        <label for=\"filtroAnio_{{tecnicatura.id}}\">Año:</label>
        <input type=\"number\" id=\"filtroAnio_{{tecnicatura.id}}\" placeholder=\"Ej: 1\" oninput=\"filtrarComisiones({{tecnicatura.id}})\">

        <label for=\"filtroTurno_{{tecnicatura.id}}\">Turno:</label>
        <select id=\"filtroTurno_{{tecnicatura.id}}\" onchange=\"filtrarComisiones({{tecnicatura.id}})\">
            <option value=\"\">Todos</option>
            <option value=\"Mañana\">Mañana</option>
            <option value=\"Tarde\">Tarde</option>
            <option value=\"Noche\">Noche</option>
        </select>

        <label for=\"filtroEstado_{{tecnicatura.id}}\">Estado:</label>
        <select id=\"filtroEstado_{{tecnicatura.id}}\" onchange=\"filtrarComisiones({{tecnicatura.id}})\">
            <option value=\"\">Todos</option>
            <option value=\"Activo\">Activo</option>
            <option value=\"Inactivo\">Inactivo</option>
        </select>
    </div>
</div>


        <!-- TABLA DE COMISIONES -->
        <h3 style=\"margin-top: 20px;\">Comisiones</h3>
        <table id=\"tablaComision_{{ tecnicatura.id }}\" class=\"tabla_comision\" border=\"1\" width=\"100%\">
            <thead>
                <tr>
                    <th>Año</th>
                    <th>Comisión</th>
                    <th>Estado</th>
                    <th>Turno</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                {% set comisionesFiltradas = tecnicatura.comision|filter(c => c.cicloLectivo == cicloLectivo) %}
                {% set comisionesOrdenadas = comisionesFiltradas|sort((a, b) => a.anio <=> b.anio) %}

                {% if comisionesOrdenadas is not empty %}
                    {% for comision in comisionesOrdenadas %}
                        <tr class=\"fila-clicable\" onclick=\"showCursada({{ comision.id }}, {{ tecnicatura.id }})\">
                            <td>{{ comision.anio }}</td>
                            <td>{{ comision.comision }}</td>
                            <td>{{ comision.estado ? 'Activo' : 'Inactivo' }}</td>
                            <td>{{ comision.turno }}</td>
                            <td>
                                <button onclick=\"event.stopPropagation(); openModal11({{ comision.id }}, {{ tecnicatura.id }})\" class=\"btn btn-sm btn-outline-info\">
                                    Editar
                                </button>
                            </td>
                        </tr>
                    {% endfor %}
                {% else %}
                    <tr>
                        <td colspan=\"5\" style=\"text-align: center;\">No hay comisiones registradas para el ciclo {{ cicloLectivo }}</td>
                    </tr>
                {% endif %}
            </tbody>
        </table>
    </div>
{% endfor %}

<!-- FIN TABALA COMISIONES -->

<!-- DENTRO DE UNA COMISION DE LA TECNICATURA MUESTRA:
 TABLA DE CURSOS, CON SUS ASIGNATURAS, SUS CUPOF Y SUS HORARIOS. CURSADAxDOCENTE SE MUESTRA AQUI
 -->
{% for tecnicatura in tecnicaturas %}
    {% for comision in tecnicatura.comision %}
        <div id=\"contenedorCursada_{{ comision.id }}_{{ tecnicatura.id }}\" style=\"display:none;\">
                    <!-- TÍTULO -->
            <h2 class=\"titulo-tecnicatura\">
                {{ tecnicatura.nombre }} — Comisión {{ comision.comision }} — Cohorte {{ cicloLectivo }}
            </h2>

            <!-- MENÚ DE ACCIONES Y FILTROS -->
            <div class=\"menu-acciones-filtros\">
                <button type=\"button\" onclick=\"showComision({{ tecnicatura.id }})\" class=\"btn btn-secondary\">
                    Volver a Comisiones
                </button>
                <button onclick=\"openModal3( {{ tecnicatura.id }},{{ comision.id }})\" class=\"btn btn-primary\">
                    Crear Curso
                </button>

                <!-- FILTROS -->
                <div class=\"filtros\">
                    <label for=\"filtroAsignatura_{{ comision.id }}_{{ tecnicatura.id }}\">Buscar por Asignatura:</label>
                    <input type=\"text\" id=\"filtroAsignatura_{{ comision.id }}_{{ tecnicatura.id }}\" 
                    oninput=\"filtrarCursosGlobal(this.id, 'tablaCurso_{{ comision.id }}_{{ tecnicatura.id }}')\" 
                    placeholder=\"Buscar por asignatura, CUPOF o docente...\">
                </div>
            </div>
            
         <table id=\"tablaCurso_{{ comision.id }}_{{ tecnicatura.id }}\" class=\"tabla_comision\" border=\"1\" width=\"100%\">
    <thead>
        <tr>
            <th>Asignatura</th>
        </tr>
    </thead>
    <tbody>
        {% for curso in comision.cursos %}
            <tr class=\"fila-clicable\" 
                data-comision=\"{{ comision.id }}\" 
                data-tecnicatura=\"{{ tecnicatura.id }}\" 
                data-asignatura=\"{{ curso.asignatura.id }}\" 
                data-curso=\"{{ curso.id }}\" 
                style=\"cursor:pointer;\"
                onclick=\"showCursoCursada({{ comision.id }}, {{ tecnicatura.id }}, {{ curso.asignatura.id }}, {{ curso.id }})\">
                <td>
                    {{ curso.asignatura.nombre }} — {{ curso.cupof }}
                    <button class=\"btn btn-sm btn-outline-info\" style=\"float:right;\"
                        onclick=\"event.stopPropagation(); openModalDetallesCurso({
                            id: {{ curso.id }},
                            asignatura: '{{ curso.asignatura.nombre }}',
                            CUPOF: '{{ curso.cupof }}',
                            horarios: [
                                {% for h in curso.horarios %}
                                    { dia: '{{ h.dia }}', horarioInicio: '{{ h.horarioInicio }}', horarioFin: '{{ h.horarioFin }}' }{{ not loop.last ? ',' : '' }}
                                {% endfor %}
                            ],
                            docentes: [
                                {% for d in curso.cursadaDocentes %}
                                    {% if d.revista and d.revista.docente and d.revista.docente.persona %}
                                        '{{ d.revista.docente.persona.apellido }}, {{ d.revista.docente.persona.nombre }}'
                                    {% else %}
                                        'Sin docente asignado'
                                    {% endif %}
                                    {{ not loop.last ? ',' : '' }}
                                {% endfor %}
                            ]
                        })\">
                        Ver detalles
                    </button>
                </td>
            </tr>
        {% else %}
            <tr>
                <td style=\"text-align:center;\">No hay cursos para esta comisión</td>
            </tr>
        {% endfor %}
    </tbody>
</table>

        </div>
    {% endfor %}
{% endfor %}


<!-- Modal de Detalles de Curso -->
<div id=\"modalDetallesCurso\" class=\"modal\" style=\"display:none;\">
    <div class=\"modal-content\">
        <span class=\"modal-close\" onclick=\"cerrarModalDetalles()\">&times;</span>
        <div id=\"modalDetallesBody\">
            <!-- Contenido dinámico se cargará aquí -->
        </div>
    </div>
</div>

<script>
   function openModalDetallesCurso(curso) {
    const modalBody = `
        <h3>\${curso.asignatura}</h3>
        <p><strong>CUPOF:</strong> \${curso.CUPOF}</p>

        <div class=\"lista\">
            <h4>Horarios:</h4>
            <ul id=\"listaHorarios\">
                \${curso.horarios.map(h => `<li>\${h.dia}: \${h.horarioInicio} - \${h.horarioFin}</li>`).join('')}
            </ul>
            <button class=\"btn btn-sm btn-outline-success boton-acciones\" onclick=\"agregarHorario(\${curso.id})\">
                Añadir Horario
            </button>
        </div>

        <div class=\"lista\">
            <h4>Docentes:</h4>
            <ul id=\"listaDocentes\">
                \${curso.docentes.map(d => `<li>\${d}</li>`).join('')}
            </ul>
            <button class=\"btn btn-sm btn-outline-success boton-acciones\" onclick=\"agregarDocente(\${curso.id})\">
                Añadir Docente
            </button>
        </div>

        <button class=\"btn btn-primary\" onclick=\"editarCurso(\${curso.id})\">Editar Curso</button>
    `;

    document.getElementById('modalDetallesBody').innerHTML = modalBody;
    document.getElementById('modalDetallesCurso').style.display = 'flex';
}

function cerrarModalDetalles() {
    document.getElementById('modalDetallesCurso').style.display = 'none';
}

//Reutiliza el modal existente para agregar horario
function agregarHorario(cursoId) {
    // Simplemente llamamos a tu función de apertura del modal
    openModalHorario(cursoId);
}


function agregarDocente(cursoId) {
    openModal4(cursoId);
}

function editarCurso(cursoId) {
    alert(`Abrir modal para editar curso \${cursoId}`);
}


   function filtrarCursosGlobal(inputId, tablaId) {
    const filtro = document.getElementById(inputId).value.toLowerCase();
    const tabla = document.querySelector(`#\${tablaId} tbody`);
    const filas = tabla.querySelectorAll('tr');

    filas.forEach(fila => {
        const celda = fila.cells[0];
        if (!celda) return;

        // Tomamos todo el contenido de la celda (asignatura + CUPOF + docentes)
        const contenido = celda.textContent.toLowerCase();
        fila.style.display = contenido.includes(filtro) ? '' : 'none';
    });
}

function filtrarCursadasGlobal(inputId, tablaId) {
    const filtro = document.getElementById(inputId).value.toLowerCase();
    const tabla = document.querySelector(`#\${tablaId} tbody`);
    const filas = tabla.querySelectorAll('tr');

    filas.forEach(fila => {
        const celda = fila.cells[0];
        if (!celda) return;

        // Tomamos todo el contenido de la celda (asignatura + CUPOF + docentes)
        const contenido = celda.textContent.toLowerCase();
        fila.style.display = contenido.includes(filtro) ? '' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const filasCurso = document.querySelectorAll('.fila-curso');

    filasCurso.forEach(fila => {
        fila.addEventListener('click', () => {
            const comisionId = fila.dataset.comision;
            const tecnicaturaId = fila.dataset.tecnicatura;
            const asignaturaId = fila.dataset.asignatura;
            const cursoId = fila.dataset.curso;

            // Ocultar todas las tablas de cursos/cursadas
            document.querySelectorAll('.contenedor-curso').forEach(div => div.style.display = 'none');

            // Mostrar la tabla de cursadas correspondiente
            const contenedor = document.getElementById(`contenedorCursoCursada_\${comisionId}_\${tecnicaturaId}_\${asignaturaId}_\${cursoId}`);
            if (contenedor) contenedor.style.display = 'block';
        });
    });
});

</script>
<!-- FIN DE TABLA CURSADA-->

<!-- TABLA QUE MUESTRA LOS ALUMNOS QUE HAY EN LA CURSADA (CUPOF) SUS NOTAS Y TODO -->
{% for tecnicatura in tecnicaturas %}
    {% set comisionesFiltradas = tecnicatura.comision|filter(c => c.cicloLectivo == cicloLectivo) %}
    {% set comisionesOrdenadas = comisionesFiltradas|sort((a, b) => a.anio <=> b.anio) %}

    {% for comision in comisionesOrdenadas %}
        {% for curso in cursos %}
            {% if curso.comision.id == comision.id and curso.comision.tecnicatura.id == tecnicatura.id %}
                <div class=\"contenedor-curso contenedor-curso-cursada\" 
                     id=\"contenedorCursoCursada_{{ comision.id }}_{{ tecnicatura.id }}_{{ curso.asignatura.id }}_{{ curso.id }}\" 
                     data-tecnicatura=\"{{ tecnicatura.id }}\"
                     style=\"display: none;\">

                    <!-- TÍTULO -->
                    <h2 class=\"titulo-tecnicatura\">
                        {{ curso.asignatura.nombre }} — {{ curso.cupof ?? 'No definido' }}
                    </h2>

                    <!-- MENÚ DE ACCIONES Y FILTROS -->
                    <div class=\"menu-acciones-filtros\">
                        <button type=\"button\" 
                                onclick=\"hideCursoCursada({{ comision.id }}, {{ tecnicatura.id }})\" 
                                class=\"btn btn-secondary\">
                            Volver a Cursadas
                        </button>

                        <button type=\"button\" 
                                onclick=\"openModal2({{ tecnicatura.id }}, {{ comision.id }}, {{ curso.id }}, '{{ curso.asignatura.nombre|e('js') }}', '{{ comision.comision|e('js') }}', '{{ curso.cupof|e('js') }}')\"
                                class=\"btn btn-primary\">
                            Inscribir estudiantes
                        </button>

                        <!-- FILTRO DE ALUMNOS -->
                        <div class=\"filtros\">
                            <label for=\"filtroAlumno_{{ comision.id }}_{{ tecnicatura.id }}_{{ curso.id }}\">Buscar por estudiante:</label>
                            <input type=\"text\" id=\"filtroAlumno_{{ comision.id }}_{{ tecnicatura.id }}_{{ curso.id }}\" 
                                   oninput=\"filtrarCursadasGlobal(this.id, 'tablaCursoCursada_{{ comision.id }}_{{ tecnicatura.id }}_{{ curso.asignatura.id }}_{{ curso.id }}')\" 
                                   placeholder=\"Nombre y apellido\">
                        </div>
                    </div>

                    <!-- TABLA DE CURSADAS -->
                    <table id=\"tablaCursoCursada_{{ comision.id }}_{{ tecnicatura.id }}_{{ curso.asignatura.id }}_{{ curso.id }}\" 
                        class=\"tabla_comision\" border=\"1\">
                        <thead>
                            {# Docente activo #}
                            <tr class=\"encabezado-docente\">
                                <th colspan=\"{{ 4 + curso.evaluacions|length }}\">
                                    {% set docenteActivo = curso.cursadaDocentes|filter(cd => not cd.licencia)|first %}
                                    Docente activo: 
                                    {% if docenteActivo and docenteActivo.revista and docenteActivo.revista.docente and docenteActivo.revista.docente.persona %}
                                        {{ docenteActivo.revista.docente.persona.apellido }}, {{ docenteActivo.revista.docente.persona.nombre }}
                                        (Desde: {{ docenteActivo.revista.toma|date('d/m/Y') }})
                                    {% else %}
                                        <span class=\"text-danger\">Sin docente activo</span>
                                    {% endif %}
                                </th>
                            </tr>

                            {# Encabezado dinámico de evaluaciones #}
                            <tr>
                                <th>Estudiante</th>
                                {% for evaluacion in curso.evaluacions %}
                                    <th>{{ evaluacion.tipo }}<br>{{ evaluacion.fecha|date('d/m/Y') }}</th>
                                {% endfor %}
                                <th>Condición</th>
                                <th>Modalidad / Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {% for cursada in curso.cursadas %}
                                {% if cursada.curso.comision.cicloLectivo == curso.comision.cicloLectivo %}
                                    <tr>
                                        <td>{{ cursada.alumno }}</td>

                                        {% for evaluacion in curso.evaluacions %}
                                            {% set nota = evaluacion.notas|filter(n => n.cursada.id == cursada.id)|first %}
                                            <td>{{ nota ? nota.calificacion : '—' }}</td>
                                        {% endfor %}

                                        <td>{{ cursada.condicion }}</td>
                                        <td>{{ cursada.modalidad ?? '—' }} / {{ cursada.estado ?? '—' }}</td>
                                        <td>
                                            <button class=\"btn btn-sm btn-outline-info\" 
                                                    onclick=\"openModal21({{ cursada.id }}, {{ curso.id }})\">
                                                Editar
                                            </button>
                                        </td>
                                    </tr>
                                {% endif %}
                            {% endfor %}
                        </tbody>
                    </table>
                </div>
            {% endif %}
        {% endfor %}
    {% endfor %}
{% endfor %}






        <!-- Modal1  para crear comisiones-->
        <div id=\"Modal1\" class=\"modal\" style=\"display: none;\"> 
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeModal1()\">&times;</span>
                <div id=\"modalBody-1\" class=\"submodal\"></div>
            </div>
        </div>

        <!-- Modal11  para editar comisiones-->
        <div id=\"Modal11\" class=\"modal\" style=\"display: none;\"> 
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeModal11()\">&times;</span>
                <div id=\"modalBody-11\" class=\"submodal\"></div>
            </div>
        </div>

        <!-- Modal2 para crear cursadas!!!-->
        <div id=\"Modal2\" class=\"modal\" style=\"display: none;\">
    <div class=\"modal-content\">
        <div id=\"modal-cursadas\">

            <!--  TÍTULO del modal (se llena dinámicamente) -->
           <h3 id=\"modalTitleCurso\" style=\"text-align: center; margin-top: 15px;\"></h3>

            <!--  Contenido dinámico + botón cerrar -->
            <div class=\"modal-content2\">
                <span class=\"close\" onclick=\"closeModal2()\">&times;</span>
                <div id=\"modalBody-2\" class=\"submodal\"></div>
            </div>

        </div>
    </div>
</div>

        <!-- Modal21 para editar cursada!!!-->
        <div id=\"Modal21\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div class=\"modal-content21\">
                    <span class=\"close\" onclick=\"closeModal21()\">&times;</span>
                    <div id=\"modalBody-21\" class=\"submodal\"></div>
                </div>
            </div>    
        </div>

        <!-- Modal3  para crear cursos!!!!-->
        <div id=\"Modal3\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div class=\"modal-content3\">
                    <span class=\"close\" onclick=\"closeModal3()\">&times;</span>
                    <div id=\"modalBody-3\" class=\"submodal\"></div>
                </div>
            </div>    
        </div>

        <!-- Modal31  para editar cursos!!!!-->
        <div id=\"Modal31\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div class=\"modal-content31\">
                    <span class=\"close\" onclick=\"closeModal31()\">&times;</span>
                    <div id=\"modalBody-31\" class=\"submodal\"></div>
                </div>
            </div>    
        </div>

        <!-- Modal4  para crear cursada docente!!!!-->
        <div id=\"Modal4\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div class=\"modal-content4\">
                    <span class=\"close\" onclick=\"closeModal4()\">&times;</span>
                    <div id=\"modalBody-4\" class=\"submodal\"></div>
                </div>
            </div>    
        </div>

        <!-- Modal41  para editar cursada docente!!!!-->
        <div id=\"Modal41\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div class=\"modal-content41\">
                    <span class=\"close\" onclick=\"closeModal41()\">&times;</span>
                    <div id=\"modalBody-41\" class=\"submodal\"></div>
                </div>
            </div>    
        </div>
                    <!-- ModalHorario para cargar horarios -->
            <div id=\"ModalHorario\" class=\"modal\" style=\"display: none;\">
                <div class=\"modal-content\">
                    <div class=\"modal-content-horario\">
                        <span class=\"close\" onclick=\"closeModalHorario()\">&times;</span>
                        <div id=\"modalBodyHorario\" class=\"submodal\"></div>
                    </div>
                </div>    
            </div>
            <!-- Modal Editar Horario -->
            <div id=\"ModalEditHorario\" class=\"modal\" style=\"display:none;\">
                <div class=\"modal-content\">
                    <span class=\"close\" onclick=\"closeModalEditHorario()\">&times;</span>
                    <div id=\"modalBodyEditHorario\"class=\"submodal\">
                        <!-- Aquí se cargará el formulario AJAX -->
                    </div>
                </div>
            </div>




       

    </div>
{% endblock %}", "vistascursada/index.html.twig", "C:\\xampp\\htdocs\\local\\templates\\vistascursada\\index.html.twig");
    }
}
