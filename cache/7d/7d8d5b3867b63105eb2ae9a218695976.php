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

/* layout.twig */
class __TwigTemplate_54784468589a7846cc4a9d9ea3cb9847 extends Template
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

        $this->parent = false;

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!DOCTYPE html>
<html>
<head>
    <title>";
        // line 4
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield "</title>
    <!-- <link
      rel=\"stylesheet\"
      href=\"https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css\"
    > -->
    <link rel=\"stylesheet\" href=\"assets/css/style.css\">
</head>
<body>
    <header>
        <h1>Mi sitio web</h1>
        <nav>
            <a href=\"index.php\">Inicio</a> |
            <a href=\"about.php\">Nosotros</a> |
            <a href=\"contacto.php\">Contacto</a>
        </nav>
        <hr>
    </header>

    <main>
        ";
        // line 23
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 24
        yield "    </main>

    <footer>
        <hr>
        <p>© ";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " - Mi sitio con Twig</p>
    </footer>
</body>
</html>
";
        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "Mi sitio";
        yield from [];
    }

    // line 23
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "layout.twig";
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
        return array (  100 => 23,  89 => 4,  79 => 28,  73 => 24,  71 => 23,  49 => 4,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html>
<head>
    <title>{% block title %}Mi sitio{% endblock %}</title>
    <!-- <link
      rel=\"stylesheet\"
      href=\"https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css\"
    > -->
    <link rel=\"stylesheet\" href=\"assets/css/style.css\">
</head>
<body>
    <header>
        <h1>Mi sitio web</h1>
        <nav>
            <a href=\"index.php\">Inicio</a> |
            <a href=\"about.php\">Nosotros</a> |
            <a href=\"contacto.php\">Contacto</a>
        </nav>
        <hr>
    </header>

    <main>
        {% block content %}{% endblock %}
    </main>

    <footer>
        <hr>
        <p>© {{ \"now\"|date(\"Y\") }} - Mi sitio con Twig</p>
    </footer>
</body>
</html>
", "layout.twig", "/opt/lampp/htdocs/blog-twig/views/layout.twig");
    }
}
