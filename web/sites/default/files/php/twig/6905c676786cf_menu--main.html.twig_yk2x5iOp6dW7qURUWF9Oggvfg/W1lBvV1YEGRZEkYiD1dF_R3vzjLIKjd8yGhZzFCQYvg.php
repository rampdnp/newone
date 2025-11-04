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

/* themes/ctimestheme/templates/menu--main.html.twig */
class __TwigTemplate_aeddb6474f57d38522991cda6f5f48a6 extends Template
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
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 8
        yield "
\t<div";
        // line 9
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", ["navbar-nav", "mr-auto", "py-0"], "method", false, false, true, 9), "html", null, true);
        yield ">
\t\t";
        // line 10
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 11
            yield "\t\t";
            // line 12
            yield "\t\t";
            $context["wrapper"] = ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "attributes", [], "any", true, true, true, 12)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "attributes", [], "any", false, false, true, 12), $this->extensions['Drupal\Core\Template\TwigExtension']->createAttribute())) : ($this->extensions['Drupal\Core\Template\TwigExtension']->createAttribute()));
            // line 13
            yield "\t\t";
            CoreExtension::getAttribute($this->env, $this->source, ($context["wrapper"] ?? null), "addClass", ["nav-item"], "method", false, false, true, 13);
            // line 14
            yield "\t\t\t";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "is_expanded", [], "any", false, false, true, 14)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 15
                yield "\t\t";
                CoreExtension::getAttribute($this->env, $this->source, ($context["wrapper"] ?? null), "addClass", ["dropdown"], "method", false, false, true, 15);
                // line 16
                yield "\t\t";
            }
            // line 17
            yield "\t\t\t";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "in_active_trail", [], "any", false, false, true, 17)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 18
                yield "\t\t";
                CoreExtension::getAttribute($this->env, $this->source, ($context["wrapper"] ?? null), "addClass", ["show"], "method", false, false, true, 18);
                // line 19
                yield "\t\t";
            }
            // line 20
            yield "
\t\t\t";
            // line 21
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "is_expanded", [], "any", false, false, true, 21)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 22
                yield "\t\t\t\t<div";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["wrapper"] ?? null), "html", null, true);
                yield ">
\t\t\t\t";
                // line 24
                yield "\t\t\t\t";
                $context["link_attributes"] = ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "link_attributes", [], "any", true, true, true, 24)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "link_attributes", [], "any", false, false, true, 24), $this->extensions['Drupal\Core\Template\TwigExtension']->createAttribute())) : ($this->extensions['Drupal\Core\Template\TwigExtension']->createAttribute()));
                // line 25
                yield "\t\t\t\t";
                CoreExtension::getAttribute($this->env, $this->source, ($context["link_attributes"] ?? null), "addClass", ["nav-item", "nav-link", "dropdown-toggle"], "method", false, false, true, 25);
                // line 26
                yield "\t\t\t\t";
                CoreExtension::getAttribute($this->env, $this->source, ($context["link_attributes"] ?? null), "setAttribute", ["data-toggle", "dropdown"], "method", false, false, true, 26);
                // line 27
                yield "\t\t\t\t";
                $context["expanded"] = (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "in_active_trail", [], "any", false, false, true, 27)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("true") : ("false"));
                // line 28
                yield "\t\t\t\t";
                CoreExtension::getAttribute($this->env, $this->source, ($context["link_attributes"] ?? null), "setAttribute", ["aria-expanded", ($context["expanded"] ?? null)], "method", false, false, true, 28);
                // line 29
                yield "
\t\t\t\t\t";
                // line 30
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 30)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 31
                    yield "\t\t\t\t\t";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getLink(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 31), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 31), ($context["link_attributes"] ?? null)), "html", null, true);
                    yield "
\t\t\t\t";
                } else {
                    // line 33
                    yield "\t\t\t\t\t<a href=\"#\" ";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["link_attributes"] ?? null), "html", null, true);
                    yield ">";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 33), "html", null, true);
                    yield "</a>
\t\t\t\t";
                }
                // line 35
                yield "
\t\t\t\t<div class=\"dropdown-menu rounded-0 m-0";
                // line 36
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "in_active_trail", [], "any", false, false, true, 36)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield " show";
                }
                yield "\">
\t\t\t\t\t";
                // line 37
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 37));
                foreach ($context['_seq'] as $context["_key"] => $context["sub"]) {
                    // line 38
                    yield "\t\t\t\t\t\t";
                    $context["sub_attr"] = ((CoreExtension::getAttribute($this->env, $this->source, $context["sub"], "attributes", [], "any", true, true, true, 38)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["sub"], "attributes", [], "any", false, false, true, 38), $this->extensions['Drupal\Core\Template\TwigExtension']->createAttribute())) : ($this->extensions['Drupal\Core\Template\TwigExtension']->createAttribute()));
                    // line 39
                    yield "\t\t\t\t\t\t";
                    CoreExtension::getAttribute($this->env, $this->source, ($context["sub_attr"] ?? null), "addClass", ["dropdown-item"], "method", false, false, true, 39);
                    // line 40
                    yield "\t\t\t\t\t\t";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["sub"], "url", [], "any", false, false, true, 40)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 41
                        yield "\t\t\t\t\t\t\t";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getLink(CoreExtension::getAttribute($this->env, $this->source, $context["sub"], "title", [], "any", false, false, true, 41), CoreExtension::getAttribute($this->env, $this->source, $context["sub"], "url", [], "any", false, false, true, 41), ($context["sub_attr"] ?? null)), "html", null, true);
                        yield "
\t\t\t\t\t\t";
                    } else {
                        // line 43
                        yield "\t\t\t\t\t\t\t<a href=\"#\" ";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["sub_attr"] ?? null), "html", null, true);
                        yield ">";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["sub"], "title", [], "any", false, false, true, 43), "html", null, true);
                        yield "</a>
\t\t\t\t\t\t";
                    }
                    // line 45
                    yield "\t\t\t\t\t";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['sub'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 46
                yield "\t\t\t\t</div>
\t\t\t</div>
\t\t";
            } else {
                // line 49
                yield "\t\t\t";
                // line 50
                yield "\t\t\t";
                $context["link_attributes"] = ((CoreExtension::getAttribute($this->env, $this->source, $context["item"], "link_attributes", [], "any", true, true, true, 50)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "link_attributes", [], "any", false, false, true, 50), $this->extensions['Drupal\Core\Template\TwigExtension']->createAttribute())) : ($this->extensions['Drupal\Core\Template\TwigExtension']->createAttribute()));
                // line 51
                yield "\t\t\t";
                CoreExtension::getAttribute($this->env, $this->source, ($context["link_attributes"] ?? null), "addClass", ["nav-item", "nav-link"], "method", false, false, true, 51);
                // line 52
                yield "\t\t\t";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "in_active_trail", [], "any", false, false, true, 52)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 53
                    yield "\t\t\t\t";
                    CoreExtension::getAttribute($this->env, $this->source, ($context["link_attributes"] ?? null), "addClass", ["active"], "method", false, false, true, 53);
                    // line 54
                    yield "\t\t\t";
                }
                // line 55
                yield "
\t\t\t";
                // line 56
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 56)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 57
                    yield "\t\t\t\t";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getLink(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 57), CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 57), ($context["link_attributes"] ?? null)), "html", null, true);
                    yield "
\t\t\t";
                } else {
                    // line 59
                    yield "\t\t\t\t<a href=\"#\" ";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["link_attributes"] ?? null), "html", null, true);
                    yield ">";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 59), "html", null, true);
                    yield "</a>
\t\t\t";
                }
                // line 61
                yield "\t\t";
            }
            // line 62
            yield "\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 63
        yield "</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["attributes", "items"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/ctimestheme/templates/menu--main.html.twig";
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
        return array (  217 => 63,  211 => 62,  208 => 61,  200 => 59,  194 => 57,  192 => 56,  189 => 55,  186 => 54,  183 => 53,  180 => 52,  177 => 51,  174 => 50,  172 => 49,  167 => 46,  161 => 45,  153 => 43,  147 => 41,  144 => 40,  141 => 39,  138 => 38,  134 => 37,  128 => 36,  125 => 35,  117 => 33,  111 => 31,  109 => 30,  106 => 29,  103 => 28,  100 => 27,  97 => 26,  94 => 25,  91 => 24,  86 => 22,  84 => 21,  81 => 20,  78 => 19,  75 => 18,  72 => 17,  69 => 16,  66 => 15,  63 => 14,  60 => 13,  57 => 12,  55 => 11,  51 => 10,  47 => 9,  44 => 8,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/ctimestheme/templates/menu--main.html.twig", "/var/www/html/web/themes/ctimestheme/templates/menu--main.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["for" => 10, "set" => 12, "do" => 13, "if" => 14];
        static $filters = ["escape" => 9, "default" => 12];
        static $functions = ["create_attribute" => 12, "link" => 31];

        try {
            $this->sandbox->checkSecurity(
                ['for', 'set', 'do', 'if'],
                ['escape', 'default'],
                ['create_attribute', 'link'],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
