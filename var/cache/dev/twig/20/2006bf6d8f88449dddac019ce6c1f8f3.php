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

/* vistas/index.html.twig */
class __TwigTemplate_02940d64c38827153c5305f0a387561e extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "vistas/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "vistas/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "vistas/index.html.twig", 1);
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

        yield "Vistas!";
        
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
        // line 12
        yield "    <script>
        function filterTableTecnicatura() {
            let searchNombre = document.getElementById(\"searchNombre\").value.toLowerCase();
            let searchReso = document.getElementById(\"searchResolucion\").value.toLowerCase();
            let table = document.getElementById(\"tablaTecnicaturas\"); // Obtener la tabla de tecnicaturas
            let rows = table.getElementsByTagName(\"tr\");       
            for (let i = 1; i < rows.length; i++) {
                let cells = rows[i].getElementsByTagName(\"td\");
                let nombre = cells[0].textContent.toLowerCase();
                let resolucion = cells[3].textContent.toLowerCase();
                if (nombre.includes(searchNombre) && resolucion.includes(searchReso)) {
                    rows[i].style.display = \"\"; 
                } else {
                    rows[i].style.display = \"none\"; 
                }
            }
        }

       function showAsignaturas(tecnicaturaId) {
    // 🔹 Ocultar el contenedor principal
    let contenedorPrincipal = document.getElementById('contenedor-tecnicaturas');
    if (contenedorPrincipal) {
        contenedorPrincipal.style.display = 'none';
    }

    // 🔹 Mostrar el contenedor de la tecnicatura seleccionada
    let contenedorAsignaturas = document.getElementById(`contenedor-comisiones-\${tecnicaturaId}`);
    if (contenedorAsignaturas) {
        contenedorAsignaturas.style.display = '';
    }

    // 🔹 Mostrar la tabla de asignaturas correspondiente
    let asignaturasTable = document.getElementById(`tablaAsignaturas_\${tecnicaturaId}`);
    if (asignaturasTable) {
        asignaturasTable.style.display = '';
    }

    // 🔹 Ocultar filtros de tecnicaturas
    let search = document.getElementById('searchs');
    if (search) {
        search.style.display = 'none';
    }

    // 🔹 Crear botón de volver (si no existe)
    if (!document.getElementById('dynamicBackButton')) {
        let backButton = document.createElement('button');
        backButton.textContent = 'Regresar';
        backButton.id = 'dynamicBackButton';
        backButton.style = `
            background-color: rgb(61, 85, 235);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin: 20px auto;
            display: block;
        `;
        backButton.onclick = function() {
            hideAsignaturas(tecnicaturaId);
        };
        document.getElementById('body-vistas').appendChild(backButton);
    }
}

function hideAsignaturas(tecnicaturaId) {
    // 🔹 Ocultar el contenedor de asignaturas
    let contenedorAsignaturas = document.getElementById(`contenedor-comisiones-\${tecnicaturaId}`);
    if (contenedorAsignaturas) {
        contenedorAsignaturas.style.display = 'none';
    }

    // 🔹 Mostrar el contenedor principal
    let contenedorPrincipal = document.getElementById('contenedor-tecnicaturas');
    if (contenedorPrincipal) {
        contenedorPrincipal.style.display = '';
    }

    // 🔹 Mostrar los filtros
    let search = document.getElementById('searchs');
    if (search) {
        search.style.display = '';
    }

    // 🔹 Eliminar botón de volver
    let backButton = document.getElementById('dynamicBackButton');
    if (backButton) {
        backButton.remove();
    }
}



function showTecnicaturas() {
    // Ocultar todos los contenedores de asignaturas
    const asignaturasDivs = document.querySelectorAll('[id^=\"contenedor-comisiones-\"]');
    asignaturasDivs.forEach(div => div.style.display = 'none');

    // Mostrar el contenedor principal de tecnicaturas
    const contenedorTecnicaturas = document.getElementById('contenedor-tecnicaturas');
    if (contenedorTecnicaturas) {
        contenedorTecnicaturas.style.display = '';
    }

    // Mostrar nuevamente el filtro de búsqueda
    const search = document.getElementById('searchs');
    if (search) {
        search.style.display = '';
    }

    // Eliminar botón dinámico de volver si existe
    const backButton = document.getElementById('dynamicBackButton');
    if (backButton) {
        backButton.remove();
    }
}

    </script>

    ";
        // line 133
        yield "    <script>
        function openEditModal(asignaturaId, tecnicaturaId, anios) {
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 136
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("editar_asignatura", ["id" => "__asignaturaId__", "tecnicatura_id" => "__tecnicaturaId__"]), "html", null, true);
        yield "\"
                .replace('__asignaturaId__', asignaturaId)
                .replace('__tecnicaturaId__', tecnicaturaId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalContent').innerHTML = html;
                    document.getElementById('editModal').style.display = 'block';
                    hideFields('modalContent', tecnicaturaId, anios);
                })
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }

        // Función para cerrar el modal
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
            document.getElementById('modalContent').innerHTML = '';
        }

        function openCreateModal(tecnicaturaId, anio) {
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 158
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("crear_asignatura", ["tecnicatura_id" => "__tecnicaturaId__"]);
        yield "\"
                .replace('__tecnicaturaId__', tecnicaturaId);

            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody').innerHTML = html;
                    document.getElementById('asignaturaModal').style.display = 'block';

                    hideFields('modalBody', tecnicaturaId, anio);
                })
                .catch(error => console.error('Error al cargar el formulario de creación:', error));
        }

        function hideFields(containerId, tecnicaturaId, anio) {
            const container = document.getElementById(containerId);
            // Ocultar labels
            const labelTecnicatura = container.querySelector('label[for=\"asignatura_tecnicatura\"]');
            if (labelTecnicatura) {
                labelTecnicatura.style.display = 'none';
            }

            const labelAnio = container.querySelector('label[for=\"asignatura_anio\"]');
            if (labelAnio) {
                labelAnio.style.display = 'none';
            }

            const labelProgram = container.querySelector('label[for=\"asignatura_programa\"]');
            if (labelProgram) {
                labelProgram.style.display = 'none';
            }

            // Ocultar y asignar valores a los inputs
            const tecnicaturaInput = container.querySelector('#asignatura_tecnicatura');
            if (tecnicaturaInput) {
                tecnicaturaInput.value = tecnicaturaId;
                tecnicaturaInput.setAttribute('readonly', true);
                tecnicaturaInput.style.display = 'none';
            }

            const programInput = container.querySelector('#asignatura_programa');
            if (programInput) {
                programInput.value = tecnicaturaId;
                programInput.setAttribute('readonly', true);
                programInput.style.display = 'none';
            }

            const anioInput = container.querySelector('#asignatura_anio');
            if (anioInput) {
                anioInput.value = anio;
                anioInput.setAttribute('readonly', true);
                anioInput.style.display = 'none';
            }
        }


        function closeModalAsignatura() {
            document.getElementById('asignaturaModal').style.display = 'none';
             document.getElementById('modalBody').innerHTML = '';
        }

        //crear tecnicatura nueva
        function openCreateModalTec() {
            fetch(\"";
        // line 222
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("crear_tecnicatura");
        yield "\")
            .then(response => response.text())
                .then(html => {
                    // Mostrar el contenido en el modal
                    document.getElementById('tecnicaturaBody').innerHTML = html;
                    document.getElementById('tecnicaturaModal').style.display = 'block';
                })
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }

        function closeModalTecnicatura() {
            document.getElementById('tecnicaturaModal').style.display = 'none';
             document.getElementById('tecnicaturaBody').innerHTML = '';
        }
    </script>

    
    ";
        // line 240
        yield "    <script>
        document.addEventListener(\"DOMContentLoaded\", function() {
            // Realiza una solicitud para obtener la lista de PDFs
            fetch(\"";
        // line 243
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("pdf_list");
        yield "\")
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la respuesta del servidor');
                    }
                    return response.json();
                })
                .then(data => {
                    // Inicializar arrays vacíos para almacenar los PDFs
                    let tecnicaturasPdfs = [];
                    let asignaturasPdfs = [];

                    // Construir tecnicaturasPdfs
                    if (Array.isArray(data.tecnicaturas)) {
                        data.tecnicaturas.forEach(item => {
                            if (typeof item === 'string') {
                                tecnicaturasPdfs.push(item.split('/').pop());
                            } else if (typeof item === 'object' && Object.values(item).length > 0) {
                                Object.values(item).forEach(pdf => {
                                    tecnicaturasPdfs.push(pdf.split('/').pop());
                                });
                            }
                        });
                    } else if (typeof data.tecnicaturas === 'string') {
                        tecnicaturasPdfs.push(data.tecnicaturas.split('/').pop());
                    } else if (typeof data.tecnicaturas === 'object' && Object.values(data.tecnicaturas).length > 0) {
                        Object.values(data.tecnicaturas).forEach(pdf => {
                            tecnicaturasPdfs.push(pdf.split('/').pop());
                        });
                    }

                    // Construir asignaturasPdfs
                    if (Array.isArray(data.asignaturas)) {
                        data.asignaturas.forEach(item => {
                            if (typeof item === 'string') {
                                asignaturasPdfs.push(item.split('/').pop());
                            } else if (typeof item === 'object' && Object.values(item).length > 0) {
                                Object.values(item).forEach(pdf => {
                                    asignaturasPdfs.push(pdf.split('/').pop());
                                });
                            }
                        });
                    } else if (typeof data.asignaturas === 'string') {
                        asignaturasPdfs.push(data.asignaturas.split('/').pop());
                    } else if (typeof data.asignaturas === 'object' && Object.values(data.asignaturas).length > 0) {
                        Object.values(data.asignaturas).forEach(pdf => {
                            asignaturasPdfs.push(pdf.split('/').pop());
                        });
                    }

                    // Log para verificar el contenido de las listas de PDFs (opcional)
                    console.log('PDFs de Tecnicauras:', tecnicaturasPdfs);
                    console.log('PDFs de Asignaturas:', asignaturasPdfs);

                    // Selecciona todos los enlaces con la clase 'pdf-link'
                    const pdfLinks = document.querySelectorAll('.pdf-link');

                    pdfLinks.forEach(function(link) {
                        const pdfPath = link.getAttribute('data-pdf-path');
                        let pdfExists = false;

                        // Verifica si el archivo existe en alguna de las listas de PDFs
                        if (pdfPath.includes('tecnicaturas')) {
                            pdfExists = tecnicaturasPdfs.includes(pdfPath.split('/').pop());
                        } else if (pdfPath.includes('asignaturas')) {
                            pdfExists = asignaturasPdfs.includes(pdfPath.split('/').pop());
                        }

                        if (!pdfExists) {
                            // Si el archivo no existe, oculta el enlace y muestra el mensaje alternativo
                            link.style.display = 'none';
                            link.nextElementSibling.style.display = 'inline'; // Muestra \"No hay PDF\"
                        } else {
                            // Si el archivo existe, habilita el botón \"Abrir PDF\"
                            link.querySelector('button').disabled = false;
                        }
                    });
                })
                .catch(error => {
                    // Maneja cualquier error en la solicitud
                    console.error('Error al obtener la lista de PDFs:', error);

                    // Oculta todos los enlaces de PDFs y muestra el mensaje alternativo en caso de error
                    const pdfLinks = document.querySelectorAll('.pdf-link');
                    pdfLinks.forEach(function(link) {
                        link.style.display = 'none';
                        link.nextElementSibling.style.display = 'inline'; // Muestra \"No hay PDF\"
                    });
                });
        });
    </script>



";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 339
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

        // line 340
        yield "    ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 340, $this->source); })()), "session", [], "any", false, false, false, 340), "flashbag", [], "any", false, false, false, 340), "all", [], "method", false, false, false, 340));
        foreach ($context['_seq'] as $context["label"] => $context["messages"]) {
            // line 341
            yield "        ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable($context["messages"]);
            foreach ($context['_seq'] as $context["_key"] => $context["message"]) {
                // line 342
                yield "            ";
                // line 345
                yield "        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['message'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 346
            yield "    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['label'], $context['messages'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 347
        yield "
    <div id=\"body-vistas\">
        <div id=\"contenedor-tecnicaturas\" class=\"contenedor-bloque\">
            <h1 id=\"vistas\">Tecnicaturas y Asignaturas</h1>

            <div class=\"menu-acciones-filtros\">
                <div class=\"flitros\">
                <label for=\"searchNombre\">Buscar por Nombre:</label>
                <input type=\"text\" id=\"searchNombre\" onkeyup=\"filterTableTecnicatura()\" placeholder=\"Buscar por nombre...\">
                <label for=\"searchResolucion\">Buscar por Resolucion:</label>
                <input type=\"text\" id=\"searchResolucion\" onkeyup=\"filterTableTecnicatura()\" placeholder=\"Buscar por resolucion...\">
                </div>
                <button onclick=\"openCreateModalTec()\" class=\"btn btn-primary\">Crear Tecnicatura</button>
            </div>

            <table class=\"tabla_home\" id=\"tablaTecnicaturas\" border=\"1\" width=\"100%\">
            <thead>
                <tr>
                    <th>Tecnicaturas</th>
                </tr>
            </thead>
            <tbody>
                ";
        // line 369
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["tecnicaturas"]) || array_key_exists("tecnicaturas", $context) ? $context["tecnicaturas"] : (function () { throw new RuntimeError('Variable "tecnicaturas" does not exist.', 369, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["tecnicatura"]) {
            // line 370
            yield "                    <tr class=\"fila-clicable\"
                        style=\"cursor: pointer;\"
                        onclick=\"showAsignaturas(";
            // line 372
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 372), "html", null, true);
            yield ")\">
                        <td>
                            <strong>";
            // line 374
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "nombre", [], "any", false, false, false, 374), "html", null, true);
            yield "</strong><br>
                            Duración: ";
            // line 375
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "duracion", [], "any", false, false, false, 375), "html", null, true);
            yield " años<br>
                            Asignaturas: ";
            // line 376
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "cantidadAsignaturas", [], "any", false, false, false, 376), "html", null, true);
            yield "<br>
                            Resolución Nº ";
            // line 377
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "numeroResolucion", [], "any", false, false, false, 377), "html", null, true);
            yield "
                        </td>
                    </tr>
                ";
            $context['_iterated'] = true;
        }
        // line 380
        if (!$context['_iterated']) {
            // line 381
            yield "                    <tr>
                        <td style=\"text-align:center;\">No se encontraron registros</td>
                    </tr>
                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tecnicatura'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 385
        yield "            </tbody>
        </table>

       </div>

        
";
        // line 391
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["tecnicaturas"]) || array_key_exists("tecnicaturas", $context) ? $context["tecnicaturas"] : (function () { throw new RuntimeError('Variable "tecnicaturas" does not exist.', 391, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["tecnicatura"]) {
            // line 392
            yield "<div id=\"contenedor-comisiones-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 392), "html", null, true);
            yield "\" class=\"contenedor-bloque\" style=\"display: none;\">

    <!-- 🔹 TÍTULO PRINCIPAL -->
    <h2 class=\"titulo-tecnicatura\">";
            // line 395
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "nombre", [], "any", false, false, false, 395), "html", null, true);
            yield "</h2>

    <!-- 🔹 BOTONES GENERALES DE LA TECNICATURA -->
    <div class=\"menu-acciones-filtros\" style=\"margin-bottom: 20px;\">
        <button type=\"button\" onclick=\"showTecnicaturas()\" class=\"btn btn-secondary\">
            Volver a Tecnicaturas
        </button>

        <button id=\"guardar-resolucion-dinamico\" class=\"btn btn-primary\"
                onclick=\"document.getElementById('upload-file-dinamico').click();\">
            Guardar Resolución
        </button>

        <form id=\"upload-form-dinamico\" action=\"";
            // line 408
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("upload_pdf");
            yield "\" method=\"post\"
              enctype=\"multipart/form-data\" style=\"display:none;\">
            <input type=\"hidden\" name=\"tecnicatura_id\" id=\"tecnicatura_id_hidden\" value=\"\">
            <input type=\"file\" id=\"upload-file-dinamico\" name=\"pdf_file\" accept=\"application/pdf\"
                   onchange=\"document.getElementById('upload-form-dinamico').submit();\">
        </form>

        <a href=\"#\" target=\"_blank\" id=\"abrir-pdf-dinamico\" class=\"pdf-link\">
            <button type=\"button\" class=\"btn btn-info\">Abrir PDF</button>
        </a>
        <span class=\"pdf-not-found\" style=\"display: none;\">No hay PDF</span>
    </div>

    <!-- 🔹 BLOQUES DE ASIGNATURAS POR AÑO -->
    <div id=\"bloquesAsignaturas_";
            // line 422
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 422), "html", null, true);
            yield "\" class=\"bloques-asignaturas\">

        ";
            // line 424
            $context["anios"] = [1 => Twig\Extension\CoreExtension::filter($this->env,             // line 425
(isset($context["asignaturas"]) || array_key_exists("asignaturas", $context) ? $context["asignaturas"] : (function () { throw new RuntimeError('Variable "asignaturas" does not exist.', 425, $this->source); })()), function ($__a__) use ($context, $macros) { $context["a"] = $__a__; return ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 425, $this->source); })()), "tecnicatura", [], "any", false, false, false, 425), "id", [], "any", false, false, false, 425) == CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 425)) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 425, $this->source); })()), "anio", [], "any", false, false, false, 425) == 1)); }), 2 => Twig\Extension\CoreExtension::filter($this->env,             // line 426
(isset($context["asignaturas"]) || array_key_exists("asignaturas", $context) ? $context["asignaturas"] : (function () { throw new RuntimeError('Variable "asignaturas" does not exist.', 426, $this->source); })()), function ($__a__) use ($context, $macros) { $context["a"] = $__a__; return ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 426, $this->source); })()), "tecnicatura", [], "any", false, false, false, 426), "id", [], "any", false, false, false, 426) == CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 426)) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 426, $this->source); })()), "anio", [], "any", false, false, false, 426) == 2)); }), 3 => Twig\Extension\CoreExtension::filter($this->env,             // line 427
(isset($context["asignaturas"]) || array_key_exists("asignaturas", $context) ? $context["asignaturas"] : (function () { throw new RuntimeError('Variable "asignaturas" does not exist.', 427, $this->source); })()), function ($__a__) use ($context, $macros) { $context["a"] = $__a__; return ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 427, $this->source); })()), "tecnicatura", [], "any", false, false, false, 427), "id", [], "any", false, false, false, 427) == CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 427)) && (CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 427, $this->source); })()), "anio", [], "any", false, false, false, 427) == 3)); })];
            // line 429
            yield "
        ";
            // line 430
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["anios"]) || array_key_exists("anios", $context) ? $context["anios"] : (function () { throw new RuntimeError('Variable "anios" does not exist.', 430, $this->source); })()));
            foreach ($context['_seq'] as $context["anio"] => $context["asignaturasAnio"]) {
                // line 431
                yield "            <div class=\"bloque-anio\">
                <!-- Encabezado del Año -->
                <div class=\"encabezado-anio\">
                    <h3>";
                // line 434
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["anio"], "html", null, true);
                yield "° Año</h3>
                    <button onclick=\"openCreateModal(";
                // line 435
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 435), "html", null, true);
                yield ", ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["anio"], "html", null, true);
                yield ")\" class=\"btn-primary\">
                        + Crear asignatura
                    </button>
                </div>

                <!-- Lista de Asignaturas -->
                ";
                // line 441
                if ( !Twig\Extension\CoreExtension::testEmpty($context["asignaturasAnio"])) {
                    // line 442
                    yield "                    <div class=\"lista-asignaturas\">
                        ";
                    // line 443
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable($context["asignaturasAnio"]);
                    foreach ($context['_seq'] as $context["_key"] => $context["asignatura"]) {
                        // line 444
                        yield "                            <div class=\"asignatura-card\">
                                <div class=\"asignatura-detalle\">
                                    <strong class=\"asignatura-nombre\">";
                        // line 446
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "nombre", [], "any", false, false, false, 446), "html", null, true);
                        yield "</strong>
                                    <div class=\"asignatura-info\">
                                        <span>Régimen: ";
                        // line 448
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "regimen", [], "any", false, false, false, 448), "html", null, true);
                        yield "</span>
                                        <span>Duración: ";
                        // line 449
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "duracion", [], "any", false, false, false, 449), "html", null, true);
                        yield "</span>
                                        <span>Módulos: ";
                        // line 450
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "cantmod", [], "any", false, false, false, 450), "html", null, true);
                        yield "</span>
                                    </div>
                                </div>

                                <div class=\"asignatura-botones\">
                                    <button type=\"button\" class=\"btn-primary\"
                                            onclick=\"openEditModal(";
                        // line 456
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "id", [], "any", false, false, false, 456), "html", null, true);
                        yield ", ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 456), "html", null, true);
                        yield ", ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["anio"], "html", null, true);
                        yield ")\">
                                        Editar
                                    </button>

                                    <button class=\"btn-primary\"
                                            onclick=\"document.getElementById('upload-file-asignatura-";
                        // line 461
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "id", [], "any", false, false, false, 461), "html", null, true);
                        yield "').click();\">
                                        Guardar PDF
                                    </button>

                                    <!-- Form oculto -->
                                    <form id=\"upload-form-asignatura-";
                        // line 466
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "id", [], "any", false, false, false, 466), "html", null, true);
                        yield "\"
                                          action=\"";
                        // line 467
                        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("asignatura_pdf");
                        yield "\"
                                          method=\"post\" enctype=\"multipart/form-data\"
                                          style=\"display:none;\">
                                        <input type=\"hidden\" name=\"asignatura_id\" value=\"";
                        // line 470
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "id", [], "any", false, false, false, 470), "html", null, true);
                        yield "\">
                                        <input type=\"hidden\" name=\"tecnicatura_id\" value=\"";
                        // line 471
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "tecnicatura", [], "any", false, false, false, 471), "id", [], "any", false, false, false, 471), "html", null, true);
                        yield "\">
                                        <input type=\"file\" id=\"upload-file-asignatura-";
                        // line 472
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "id", [], "any", false, false, false, 472), "html", null, true);
                        yield "\"
                                               name=\"pdf_file\" accept=\"application/pdf\"
                                               onchange=\"document.getElementById('upload-form-asignatura-";
                        // line 474
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "id", [], "any", false, false, false, 474), "html", null, true);
                        yield "').submit();\">
                                    </form>

                                    <a href=\"";
                        // line 477
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl((("archivos/asignaturas/" . CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "id", [], "any", false, false, false, 477)) . ".pdf")), "html", null, true);
                        yield "\"
                                       target=\"_blank\" class=\"pdf-link\">
                                        <button type=\"button\" class=\"btn-primary\">Abrir PDF</button>
                                    </a>

                                    ";
                        // line 482
                        if (($context["anio"] != 1)) {
                            // line 483
                            yield "                                        <a href=\"javascript:void(0)\"
                                           onclick=\"openModalCorrelativa('add', ";
                            // line 484
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "id", [], "any", false, false, false, 484), "html", null, true);
                            yield ", ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 484), "html", null, true);
                            yield ")\">
                                            <button type=\"button\" class=\"btn-primary\">Agregar correlativa</button>
                                        </a>

                                        <a href=\"javascript:void(0)\"
                                           onclick=\"openModalCorrelativa('view', ";
                            // line 489
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asignatura"], "id", [], "any", false, false, false, 489), "html", null, true);
                            yield ", ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 489), "html", null, true);
                            yield ")\">
                                            <button type=\"button\" class=\"btn-primary\">Ver correlativas</button>
                                        </a>
                                    ";
                        }
                        // line 493
                        yield "                                </div>
                            </div>
                        ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['asignatura'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 496
                    yield "                    </div>
                ";
                } else {
                    // line 498
                    yield "                    <div class=\"sin-asignaturas\">
                        <p>No hay asignaturas cargadas para este año.</p>
                    </div>
                ";
                }
                // line 502
                yield "            </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['anio'], $context['asignaturasAnio'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 504
            yield "    </div>
</div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tecnicatura'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 507
        yield "



        <script>
        
            function openModalCorrelativa(action, asignaturaId, tecnicaturaId) {
                let url = '';
                if (action === 'add') {
                    url = \"";
        // line 516
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_correlativa", ["asignatura_id" => "__asignaturaId__", "tecnicatura_id" => "__tecnicaturaId__"]), "html", null, true);
        yield "\"
                        .replace('__asignaturaId__', asignaturaId)
                        .replace('__tecnicaturaId__', tecnicaturaId);
                                        fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalCorre').innerHTML = html;
                        document.getElementById('correlativaModal').style.display = 'block';

                            const correInput = document.getElementById('correlativa_asignatura');

                            // Ocultar label de tecnicatura
                            const labelCorre = document.querySelector('label[for=\"correlativa_asignatura\"]');
                            if (labelCorre) {
                                labelCorre.style.display = 'none';
                            }

                            if (correInput) { 
                                correInput.value = asignaturaId;
                                correInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                                correInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                            }


                    })
                    .catch(error => console.error('Error al cargar el contenido del modal:', error));

                } else if (action === 'view') {
                    url = \"";
        // line 544
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("view_correlativas", ["asignatura_id" => "__asignaturaId__"]);
        yield "\"
                        .replace('__asignaturaId__', asignaturaId);
                    fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalCorre').innerHTML = html;
                        document.getElementById('correlativaModal').style.display = 'block';
                    })
                    .catch(error => console.error('Error al cargar el contenido del modal:', error));    
                }
                
            }

            function closeCorrelativaModal() {
                document.getElementById('correlativaModal').style.display = 'none';
                document.getElementById('modalCorre').innerHTML = '';
            }
    
        </script>

        <!-- Modal Correlativa -->
        <div id=\"correlativaModal\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeCorrelativaModal()\">&times;</span>
                <div id=\"modalCorre\" class=\"submodal\"></div>
            </div>
        </div>





        <!-- Modal para editar asignatura -->
        <div id=\"editModal\" class=\"modal\" style=\"display:none\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeEditModal()\">&times;</span>
                <div id=\"modalContent\" class=\"submodal\"></div>
            </div>
        </div>

        <!-- Modal HTML para Crear Asignatura -->
        <div id=\"asignaturaModal\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeModalAsignatura()\">&times;</span>
                <div id=\"modalBody\" class=\"submodal\"></div>
            </div>
        </div>

        <!-- Modal HTML para Crear tecnicatura -->
        <div id=\"tecnicaturaModal\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeModalTecnicatura()\">&times;</span>
                <div id=\"tecnicaturaBody\" class=\"submodal\"></div>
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
        return "vistas/index.html.twig";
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
        return array (  873 => 544,  842 => 516,  831 => 507,  823 => 504,  816 => 502,  810 => 498,  806 => 496,  798 => 493,  789 => 489,  779 => 484,  776 => 483,  774 => 482,  766 => 477,  760 => 474,  755 => 472,  751 => 471,  747 => 470,  741 => 467,  737 => 466,  729 => 461,  717 => 456,  708 => 450,  704 => 449,  700 => 448,  695 => 446,  691 => 444,  687 => 443,  684 => 442,  682 => 441,  671 => 435,  667 => 434,  662 => 431,  658 => 430,  655 => 429,  653 => 427,  652 => 426,  651 => 425,  650 => 424,  645 => 422,  628 => 408,  612 => 395,  605 => 392,  601 => 391,  593 => 385,  584 => 381,  582 => 380,  574 => 377,  570 => 376,  566 => 375,  562 => 374,  557 => 372,  553 => 370,  548 => 369,  524 => 347,  518 => 346,  512 => 345,  510 => 342,  505 => 341,  500 => 340,  487 => 339,  381 => 243,  376 => 240,  356 => 222,  289 => 158,  264 => 136,  259 => 133,  137 => 12,  132 => 10,  119 => 9,  106 => 6,  102 => 5,  89 => 4,  66 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Vistas!{% endblock %}
{% block stylesheets %}
{{ parent() }}
    <link rel=\"stylesheet\" href=\"{{ asset('css/Vistascursada.css') }}\">
    {% endblock %}

{% block javascripts %}
    {{ parent() }}
    {# Script de filtros y muestra de tecnicatura seleccionada #}
    <script>
        function filterTableTecnicatura() {
            let searchNombre = document.getElementById(\"searchNombre\").value.toLowerCase();
            let searchReso = document.getElementById(\"searchResolucion\").value.toLowerCase();
            let table = document.getElementById(\"tablaTecnicaturas\"); // Obtener la tabla de tecnicaturas
            let rows = table.getElementsByTagName(\"tr\");       
            for (let i = 1; i < rows.length; i++) {
                let cells = rows[i].getElementsByTagName(\"td\");
                let nombre = cells[0].textContent.toLowerCase();
                let resolucion = cells[3].textContent.toLowerCase();
                if (nombre.includes(searchNombre) && resolucion.includes(searchReso)) {
                    rows[i].style.display = \"\"; 
                } else {
                    rows[i].style.display = \"none\"; 
                }
            }
        }

       function showAsignaturas(tecnicaturaId) {
    // 🔹 Ocultar el contenedor principal
    let contenedorPrincipal = document.getElementById('contenedor-tecnicaturas');
    if (contenedorPrincipal) {
        contenedorPrincipal.style.display = 'none';
    }

    // 🔹 Mostrar el contenedor de la tecnicatura seleccionada
    let contenedorAsignaturas = document.getElementById(`contenedor-comisiones-\${tecnicaturaId}`);
    if (contenedorAsignaturas) {
        contenedorAsignaturas.style.display = '';
    }

    // 🔹 Mostrar la tabla de asignaturas correspondiente
    let asignaturasTable = document.getElementById(`tablaAsignaturas_\${tecnicaturaId}`);
    if (asignaturasTable) {
        asignaturasTable.style.display = '';
    }

    // 🔹 Ocultar filtros de tecnicaturas
    let search = document.getElementById('searchs');
    if (search) {
        search.style.display = 'none';
    }

    // 🔹 Crear botón de volver (si no existe)
    if (!document.getElementById('dynamicBackButton')) {
        let backButton = document.createElement('button');
        backButton.textContent = 'Regresar';
        backButton.id = 'dynamicBackButton';
        backButton.style = `
            background-color: rgb(61, 85, 235);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin: 20px auto;
            display: block;
        `;
        backButton.onclick = function() {
            hideAsignaturas(tecnicaturaId);
        };
        document.getElementById('body-vistas').appendChild(backButton);
    }
}

function hideAsignaturas(tecnicaturaId) {
    // 🔹 Ocultar el contenedor de asignaturas
    let contenedorAsignaturas = document.getElementById(`contenedor-comisiones-\${tecnicaturaId}`);
    if (contenedorAsignaturas) {
        contenedorAsignaturas.style.display = 'none';
    }

    // 🔹 Mostrar el contenedor principal
    let contenedorPrincipal = document.getElementById('contenedor-tecnicaturas');
    if (contenedorPrincipal) {
        contenedorPrincipal.style.display = '';
    }

    // 🔹 Mostrar los filtros
    let search = document.getElementById('searchs');
    if (search) {
        search.style.display = '';
    }

    // 🔹 Eliminar botón de volver
    let backButton = document.getElementById('dynamicBackButton');
    if (backButton) {
        backButton.remove();
    }
}



function showTecnicaturas() {
    // Ocultar todos los contenedores de asignaturas
    const asignaturasDivs = document.querySelectorAll('[id^=\"contenedor-comisiones-\"]');
    asignaturasDivs.forEach(div => div.style.display = 'none');

    // Mostrar el contenedor principal de tecnicaturas
    const contenedorTecnicaturas = document.getElementById('contenedor-tecnicaturas');
    if (contenedorTecnicaturas) {
        contenedorTecnicaturas.style.display = '';
    }

    // Mostrar nuevamente el filtro de búsqueda
    const search = document.getElementById('searchs');
    if (search) {
        search.style.display = '';
    }

    // Eliminar botón dinámico de volver si existe
    const backButton = document.getElementById('dynamicBackButton');
    if (backButton) {
        backButton.remove();
    }
}

    </script>

    {#Seccion de modales edit create  #}
    <script>
        function openEditModal(asignaturaId, tecnicaturaId, anios) {
            // Generar la URL con los IDs correctos
            const url = \"{{ path('editar_asignatura', { 'id': '__asignaturaId__', 'tecnicatura_id': '__tecnicaturaId__' }) }}\"
                .replace('__asignaturaId__', asignaturaId)
                .replace('__tecnicaturaId__', tecnicaturaId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalContent').innerHTML = html;
                    document.getElementById('editModal').style.display = 'block';
                    hideFields('modalContent', tecnicaturaId, anios);
                })
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }

        // Función para cerrar el modal
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
            document.getElementById('modalContent').innerHTML = '';
        }

        function openCreateModal(tecnicaturaId, anio) {
            // Generar la URL con los IDs correctos
            const url = \"{{ path('crear_asignatura', { 'tecnicatura_id': '__tecnicaturaId__' }) }}\"
                .replace('__tecnicaturaId__', tecnicaturaId);

            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody').innerHTML = html;
                    document.getElementById('asignaturaModal').style.display = 'block';

                    hideFields('modalBody', tecnicaturaId, anio);
                })
                .catch(error => console.error('Error al cargar el formulario de creación:', error));
        }

        function hideFields(containerId, tecnicaturaId, anio) {
            const container = document.getElementById(containerId);
            // Ocultar labels
            const labelTecnicatura = container.querySelector('label[for=\"asignatura_tecnicatura\"]');
            if (labelTecnicatura) {
                labelTecnicatura.style.display = 'none';
            }

            const labelAnio = container.querySelector('label[for=\"asignatura_anio\"]');
            if (labelAnio) {
                labelAnio.style.display = 'none';
            }

            const labelProgram = container.querySelector('label[for=\"asignatura_programa\"]');
            if (labelProgram) {
                labelProgram.style.display = 'none';
            }

            // Ocultar y asignar valores a los inputs
            const tecnicaturaInput = container.querySelector('#asignatura_tecnicatura');
            if (tecnicaturaInput) {
                tecnicaturaInput.value = tecnicaturaId;
                tecnicaturaInput.setAttribute('readonly', true);
                tecnicaturaInput.style.display = 'none';
            }

            const programInput = container.querySelector('#asignatura_programa');
            if (programInput) {
                programInput.value = tecnicaturaId;
                programInput.setAttribute('readonly', true);
                programInput.style.display = 'none';
            }

            const anioInput = container.querySelector('#asignatura_anio');
            if (anioInput) {
                anioInput.value = anio;
                anioInput.setAttribute('readonly', true);
                anioInput.style.display = 'none';
            }
        }


        function closeModalAsignatura() {
            document.getElementById('asignaturaModal').style.display = 'none';
             document.getElementById('modalBody').innerHTML = '';
        }

        //crear tecnicatura nueva
        function openCreateModalTec() {
            fetch(\"{{ path('crear_tecnicatura')}}\")
            .then(response => response.text())
                .then(html => {
                    // Mostrar el contenido en el modal
                    document.getElementById('tecnicaturaBody').innerHTML = html;
                    document.getElementById('tecnicaturaModal').style.display = 'block';
                })
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }

        function closeModalTecnicatura() {
            document.getElementById('tecnicaturaModal').style.display = 'none';
             document.getElementById('tecnicaturaBody').innerHTML = '';
        }
    </script>

    
    {# Seccion de ocultar los botones cuando no hay pdf y mostrar un label -no hay pdf- #}
    <script>
        document.addEventListener(\"DOMContentLoaded\", function() {
            // Realiza una solicitud para obtener la lista de PDFs
            fetch(\"{{ path('pdf_list')}}\")
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la respuesta del servidor');
                    }
                    return response.json();
                })
                .then(data => {
                    // Inicializar arrays vacíos para almacenar los PDFs
                    let tecnicaturasPdfs = [];
                    let asignaturasPdfs = [];

                    // Construir tecnicaturasPdfs
                    if (Array.isArray(data.tecnicaturas)) {
                        data.tecnicaturas.forEach(item => {
                            if (typeof item === 'string') {
                                tecnicaturasPdfs.push(item.split('/').pop());
                            } else if (typeof item === 'object' && Object.values(item).length > 0) {
                                Object.values(item).forEach(pdf => {
                                    tecnicaturasPdfs.push(pdf.split('/').pop());
                                });
                            }
                        });
                    } else if (typeof data.tecnicaturas === 'string') {
                        tecnicaturasPdfs.push(data.tecnicaturas.split('/').pop());
                    } else if (typeof data.tecnicaturas === 'object' && Object.values(data.tecnicaturas).length > 0) {
                        Object.values(data.tecnicaturas).forEach(pdf => {
                            tecnicaturasPdfs.push(pdf.split('/').pop());
                        });
                    }

                    // Construir asignaturasPdfs
                    if (Array.isArray(data.asignaturas)) {
                        data.asignaturas.forEach(item => {
                            if (typeof item === 'string') {
                                asignaturasPdfs.push(item.split('/').pop());
                            } else if (typeof item === 'object' && Object.values(item).length > 0) {
                                Object.values(item).forEach(pdf => {
                                    asignaturasPdfs.push(pdf.split('/').pop());
                                });
                            }
                        });
                    } else if (typeof data.asignaturas === 'string') {
                        asignaturasPdfs.push(data.asignaturas.split('/').pop());
                    } else if (typeof data.asignaturas === 'object' && Object.values(data.asignaturas).length > 0) {
                        Object.values(data.asignaturas).forEach(pdf => {
                            asignaturasPdfs.push(pdf.split('/').pop());
                        });
                    }

                    // Log para verificar el contenido de las listas de PDFs (opcional)
                    console.log('PDFs de Tecnicauras:', tecnicaturasPdfs);
                    console.log('PDFs de Asignaturas:', asignaturasPdfs);

                    // Selecciona todos los enlaces con la clase 'pdf-link'
                    const pdfLinks = document.querySelectorAll('.pdf-link');

                    pdfLinks.forEach(function(link) {
                        const pdfPath = link.getAttribute('data-pdf-path');
                        let pdfExists = false;

                        // Verifica si el archivo existe en alguna de las listas de PDFs
                        if (pdfPath.includes('tecnicaturas')) {
                            pdfExists = tecnicaturasPdfs.includes(pdfPath.split('/').pop());
                        } else if (pdfPath.includes('asignaturas')) {
                            pdfExists = asignaturasPdfs.includes(pdfPath.split('/').pop());
                        }

                        if (!pdfExists) {
                            // Si el archivo no existe, oculta el enlace y muestra el mensaje alternativo
                            link.style.display = 'none';
                            link.nextElementSibling.style.display = 'inline'; // Muestra \"No hay PDF\"
                        } else {
                            // Si el archivo existe, habilita el botón \"Abrir PDF\"
                            link.querySelector('button').disabled = false;
                        }
                    });
                })
                .catch(error => {
                    // Maneja cualquier error en la solicitud
                    console.error('Error al obtener la lista de PDFs:', error);

                    // Oculta todos los enlaces de PDFs y muestra el mensaje alternativo en caso de error
                    const pdfLinks = document.querySelectorAll('.pdf-link');
                    pdfLinks.forEach(function(link) {
                        link.style.display = 'none';
                        link.nextElementSibling.style.display = 'inline'; // Muestra \"No hay PDF\"
                    });
                });
        });
    </script>



{% endblock %}

{% block body %}
    {% for label, messages in app.session.flashbag.all() %}
        {% for message in messages %}
            {#<div class=\"alert alert-{{ label }}\">
                {{ message }}
            </div>#}
        {% endfor %}
    {% endfor %}

    <div id=\"body-vistas\">
        <div id=\"contenedor-tecnicaturas\" class=\"contenedor-bloque\">
            <h1 id=\"vistas\">Tecnicaturas y Asignaturas</h1>

            <div class=\"menu-acciones-filtros\">
                <div class=\"flitros\">
                <label for=\"searchNombre\">Buscar por Nombre:</label>
                <input type=\"text\" id=\"searchNombre\" onkeyup=\"filterTableTecnicatura()\" placeholder=\"Buscar por nombre...\">
                <label for=\"searchResolucion\">Buscar por Resolucion:</label>
                <input type=\"text\" id=\"searchResolucion\" onkeyup=\"filterTableTecnicatura()\" placeholder=\"Buscar por resolucion...\">
                </div>
                <button onclick=\"openCreateModalTec()\" class=\"btn btn-primary\">Crear Tecnicatura</button>
            </div>

            <table class=\"tabla_home\" id=\"tablaTecnicaturas\" border=\"1\" width=\"100%\">
            <thead>
                <tr>
                    <th>Tecnicaturas</th>
                </tr>
            </thead>
            <tbody>
                {% for tecnicatura in tecnicaturas %}
                    <tr class=\"fila-clicable\"
                        style=\"cursor: pointer;\"
                        onclick=\"showAsignaturas({{ tecnicatura.id }})\">
                        <td>
                            <strong>{{ tecnicatura.nombre }}</strong><br>
                            Duración: {{ tecnicatura.duracion }} años<br>
                            Asignaturas: {{ tecnicatura.cantidadAsignaturas }}<br>
                            Resolución Nº {{ tecnicatura.numeroResolucion }}
                        </td>
                    </tr>
                {% else %}
                    <tr>
                        <td style=\"text-align:center;\">No se encontraron registros</td>
                    </tr>
                {% endfor %}
            </tbody>
        </table>

       </div>

        
{% for tecnicatura in tecnicaturas %}
<div id=\"contenedor-comisiones-{{ tecnicatura.id }}\" class=\"contenedor-bloque\" style=\"display: none;\">

    <!-- 🔹 TÍTULO PRINCIPAL -->
    <h2 class=\"titulo-tecnicatura\">{{ tecnicatura.nombre }}</h2>

    <!-- 🔹 BOTONES GENERALES DE LA TECNICATURA -->
    <div class=\"menu-acciones-filtros\" style=\"margin-bottom: 20px;\">
        <button type=\"button\" onclick=\"showTecnicaturas()\" class=\"btn btn-secondary\">
            Volver a Tecnicaturas
        </button>

        <button id=\"guardar-resolucion-dinamico\" class=\"btn btn-primary\"
                onclick=\"document.getElementById('upload-file-dinamico').click();\">
            Guardar Resolución
        </button>

        <form id=\"upload-form-dinamico\" action=\"{{ path('upload_pdf') }}\" method=\"post\"
              enctype=\"multipart/form-data\" style=\"display:none;\">
            <input type=\"hidden\" name=\"tecnicatura_id\" id=\"tecnicatura_id_hidden\" value=\"\">
            <input type=\"file\" id=\"upload-file-dinamico\" name=\"pdf_file\" accept=\"application/pdf\"
                   onchange=\"document.getElementById('upload-form-dinamico').submit();\">
        </form>

        <a href=\"#\" target=\"_blank\" id=\"abrir-pdf-dinamico\" class=\"pdf-link\">
            <button type=\"button\" class=\"btn btn-info\">Abrir PDF</button>
        </a>
        <span class=\"pdf-not-found\" style=\"display: none;\">No hay PDF</span>
    </div>

    <!-- 🔹 BLOQUES DE ASIGNATURAS POR AÑO -->
    <div id=\"bloquesAsignaturas_{{ tecnicatura.id }}\" class=\"bloques-asignaturas\">

        {% set anios = {
            1: asignaturas|filter(a => a.tecnicatura.id == tecnicatura.id and a.anio == 1),
            2: asignaturas|filter(a => a.tecnicatura.id == tecnicatura.id and a.anio == 2),
            3: asignaturas|filter(a => a.tecnicatura.id == tecnicatura.id and a.anio == 3)
        } %}

        {% for anio, asignaturasAnio in anios %}
            <div class=\"bloque-anio\">
                <!-- Encabezado del Año -->
                <div class=\"encabezado-anio\">
                    <h3>{{ anio }}° Año</h3>
                    <button onclick=\"openCreateModal({{ tecnicatura.id }}, {{ anio }})\" class=\"btn-primary\">
                        + Crear asignatura
                    </button>
                </div>

                <!-- Lista de Asignaturas -->
                {% if asignaturasAnio is not empty %}
                    <div class=\"lista-asignaturas\">
                        {% for asignatura in asignaturasAnio %}
                            <div class=\"asignatura-card\">
                                <div class=\"asignatura-detalle\">
                                    <strong class=\"asignatura-nombre\">{{ asignatura.nombre }}</strong>
                                    <div class=\"asignatura-info\">
                                        <span>Régimen: {{ asignatura.regimen }}</span>
                                        <span>Duración: {{ asignatura.duracion }}</span>
                                        <span>Módulos: {{ asignatura.cantmod }}</span>
                                    </div>
                                </div>

                                <div class=\"asignatura-botones\">
                                    <button type=\"button\" class=\"btn-primary\"
                                            onclick=\"openEditModal({{ asignatura.id }}, {{ tecnicatura.id }}, {{ anio }})\">
                                        Editar
                                    </button>

                                    <button class=\"btn-primary\"
                                            onclick=\"document.getElementById('upload-file-asignatura-{{ asignatura.id }}').click();\">
                                        Guardar PDF
                                    </button>

                                    <!-- Form oculto -->
                                    <form id=\"upload-form-asignatura-{{ asignatura.id }}\"
                                          action=\"{{ path('asignatura_pdf') }}\"
                                          method=\"post\" enctype=\"multipart/form-data\"
                                          style=\"display:none;\">
                                        <input type=\"hidden\" name=\"asignatura_id\" value=\"{{ asignatura.id }}\">
                                        <input type=\"hidden\" name=\"tecnicatura_id\" value=\"{{ asignatura.tecnicatura.id }}\">
                                        <input type=\"file\" id=\"upload-file-asignatura-{{ asignatura.id }}\"
                                               name=\"pdf_file\" accept=\"application/pdf\"
                                               onchange=\"document.getElementById('upload-form-asignatura-{{ asignatura.id }}').submit();\">
                                    </form>

                                    <a href=\"{{ asset('archivos/asignaturas/' ~ asignatura.id ~ '.pdf') }}\"
                                       target=\"_blank\" class=\"pdf-link\">
                                        <button type=\"button\" class=\"btn-primary\">Abrir PDF</button>
                                    </a>

                                    {% if anio != 1 %}
                                        <a href=\"javascript:void(0)\"
                                           onclick=\"openModalCorrelativa('add', {{ asignatura.id }}, {{ tecnicatura.id }})\">
                                            <button type=\"button\" class=\"btn-primary\">Agregar correlativa</button>
                                        </a>

                                        <a href=\"javascript:void(0)\"
                                           onclick=\"openModalCorrelativa('view', {{ asignatura.id }}, {{ tecnicatura.id }})\">
                                            <button type=\"button\" class=\"btn-primary\">Ver correlativas</button>
                                        </a>
                                    {% endif %}
                                </div>
                            </div>
                        {% endfor %}
                    </div>
                {% else %}
                    <div class=\"sin-asignaturas\">
                        <p>No hay asignaturas cargadas para este año.</p>
                    </div>
                {% endif %}
            </div>
        {% endfor %}
    </div>
</div>
{% endfor %}




        <script>
        
            function openModalCorrelativa(action, asignaturaId, tecnicaturaId) {
                let url = '';
                if (action === 'add') {
                    url = \"{{ path('add_correlativa', { 'asignatura_id': '__asignaturaId__', 'tecnicatura_id': '__tecnicaturaId__' }) }}\"
                        .replace('__asignaturaId__', asignaturaId)
                        .replace('__tecnicaturaId__', tecnicaturaId);
                                        fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalCorre').innerHTML = html;
                        document.getElementById('correlativaModal').style.display = 'block';

                            const correInput = document.getElementById('correlativa_asignatura');

                            // Ocultar label de tecnicatura
                            const labelCorre = document.querySelector('label[for=\"correlativa_asignatura\"]');
                            if (labelCorre) {
                                labelCorre.style.display = 'none';
                            }

                            if (correInput) { 
                                correInput.value = asignaturaId;
                                correInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                                correInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                            }


                    })
                    .catch(error => console.error('Error al cargar el contenido del modal:', error));

                } else if (action === 'view') {
                    url = \"{{ path('view_correlativas', { 'asignatura_id': '__asignaturaId__' }) }}\"
                        .replace('__asignaturaId__', asignaturaId);
                    fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalCorre').innerHTML = html;
                        document.getElementById('correlativaModal').style.display = 'block';
                    })
                    .catch(error => console.error('Error al cargar el contenido del modal:', error));    
                }
                
            }

            function closeCorrelativaModal() {
                document.getElementById('correlativaModal').style.display = 'none';
                document.getElementById('modalCorre').innerHTML = '';
            }
    
        </script>

        <!-- Modal Correlativa -->
        <div id=\"correlativaModal\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeCorrelativaModal()\">&times;</span>
                <div id=\"modalCorre\" class=\"submodal\"></div>
            </div>
        </div>





        <!-- Modal para editar asignatura -->
        <div id=\"editModal\" class=\"modal\" style=\"display:none\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeEditModal()\">&times;</span>
                <div id=\"modalContent\" class=\"submodal\"></div>
            </div>
        </div>

        <!-- Modal HTML para Crear Asignatura -->
        <div id=\"asignaturaModal\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeModalAsignatura()\">&times;</span>
                <div id=\"modalBody\" class=\"submodal\"></div>
            </div>
        </div>

        <!-- Modal HTML para Crear tecnicatura -->
        <div id=\"tecnicaturaModal\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeModalTecnicatura()\">&times;</span>
                <div id=\"tecnicaturaBody\" class=\"submodal\"></div>
            </div>
        </div>

 

       

    </div>



{% endblock %}

 
 
 
", "vistas/index.html.twig", "C:\\xampp\\htdocs\\local\\templates\\vistas\\index.html.twig");
    }
}
