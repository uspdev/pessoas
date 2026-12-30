<?php

namespace Tests\Unit;

use App\Replicado\Pessoa;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class PessoaReplicadoTest extends TestCase
{
    /**
     * Regressão da issue #138: a tela de detalhes chamava
     * Uspdev\Replicado\Pessoa::listarHistoricoFuncional() direto na
     * biblioteca, que não tinha o método na versão instalada e quebrava
     * com "Call to undefined method". O método precisa existir declarado
     * em App\Replicado\Pessoa, que trata a ausência na biblioteca.
     */
    public function testListarHistoricoFuncionalDeclaradoNaAplicacao()
    {
        $this->assertTrue(method_exists(Pessoa::class, 'listarHistoricoFuncional'));

        $metodo = new ReflectionMethod(Pessoa::class, 'listarHistoricoFuncional');
        $this->assertSame(Pessoa::class, $metodo->getDeclaringClass()->getName());
        $this->assertTrue($metodo->isPublic());
        $this->assertTrue($metodo->isStatic());
    }
}
