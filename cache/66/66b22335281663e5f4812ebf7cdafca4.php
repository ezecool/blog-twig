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

/* contacto.twig */
class __TwigTemplate_dd30263eead17394f2e02aa3de52d1e5 extends Template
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
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 2
        return "layout.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("layout.twig", 2);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 5
        yield "  ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["title"] ?? null), "html", null, true);
        yield "
";
        yield from [];
    }

    // line 8
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 9
        yield "    <h1>";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["title"] ?? null), "html", null, true);
        yield "</h1>
    <form method=\"post\" action=\"contacto.php\">
        <label>Nombre:</label><br>
        <input type=\"text\" name=\"nombre\"><br><br>

        <label>Mensaje:</label><br>
        <textarea name=\"mensaje\"></textarea><br><br>

        <button type=\"submit\">Enviar</button>
    </form>

    ";
        // line 20
        if ((($tmp = ($context["nombre"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 21
            yield "        <p>Gracias ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["nombre"] ?? null), "html", null, true);
            yield ", recibimos tu mensaje:</p>
        <blockquote>";
            // line 22
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["mensaje"] ?? null), "html", null, true);
            yield "</blockquote>
    ";
        }
        // line 24
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "contacto.twig";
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
        return array (  101 => 24,  96 => 22,  91 => 21,  89 => 20,  74 => 9,  67 => 8,  59 => 5,  52 => 4,  41 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("
{% extends \"layout.twig\" %}

{% block title %}
  {{ title }}
{% endblock title %}

{% block content %}
    <h1>{{ title }}</h1>
    <form method=\"post\" action=\"contacto.php\">
        <label>Nombre:</label><br>
        <input type=\"text\" name=\"nombre\"><br><br>

        <label>Mensaje:</label><br>
        <textarea name=\"mensaje\"></textarea><br><br>

        <button type=\"submit\">Enviar</button>
    </form>

    {% if nombre %}
        <p>Gracias {{ nombre }}, recibimos tu mensaje:</p>
        <blockquote>{{ mensaje }}</blockquote>
    {% endif %}

{% endblock content %}
", "contacto.twig", "/opt/lampp/htdocs/blog-twig/views/contacto.twig");
    }
}
