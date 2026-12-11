<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cliente;
use App\Models\PerfilFinanceiro;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Pedido;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categorias
        $catUsinagem = Categoria::updateOrCreate(
            ['slug' => 'usinagem-precisao'],
            ['nome' => 'Usinagem de Precisão']
        );

        $catRobo = Categoria::updateOrCreate(
            ['slug' => 'automacao-robotica'],
            ['nome' => 'Automação Robótica']
        );

        // 2. Produtos
        $fresa = Produto::updateOrCreate(
            ['sku' => 'IND-501'],
            [
                'categoria_id' => $catUsinagem->id,
                'nome' => 'Fresa Metal Duro 12mm',
                'preco' => 180.00,
                'estoque' => 50
            ]
        );

        $broca = Produto::updateOrCreate(
            ['sku' => 'IND-502'],
            [
                'categoria_id' => $catUsinagem->id,
                'nome' => 'Broca Canhoneira HSS',
                'preco' => 240.00,
                'estoque' => 30
            ]
        );

        $sensor = Produto::updateOrCreate(
            ['sku' => 'IND-801'],
            [
                'categoria_id' => $catRobo->id,
                'nome' => 'Sensor Indutivo PNP M12',
                'preco' => 320.00,
                'estoque' => 80
            ]
        );

        // 3. Clientes
        $clienteAuto = Cliente::updateOrCreate(
            ['cnpj' => '12.345.678/0001-90'],
            [
                'razao_social' => 'AutoTech Montadora S/A',
                'email' => 'suprimentos@autotech.com',
                'telefone' => '(11) 4002-8922'
            ]
        );

        PerfilFinanceiro::updateOrCreate(
            ['cliente_id' => $clienteAuto->id],
            [
                'limite_credito' => 250000.00,
                'dias_faturamento' => 45,
                'status_credito' => 'VIP'
            ]
        );

        $clienteMetal = Cliente::updateOrCreate(
            ['cnpj' => '98.765.432/0001-10'],
            [
                'razao_social' => 'Metalúrgica Precision Tech',
                'email' => 'compras@precisiontech.com',
                'telefone' => '(19) 3881-4500'
            ]
        );

        PerfilFinanceiro::updateOrCreate(
            ['cliente_id' => $clienteMetal->id],
            [
                'limite_credito' => 80000.00,
                'dias_faturamento' => 30,
                'status_credito' => 'APROVADO'
            ]
        );

        // 4. Pedidos
        $pedido1 = Pedido::updateOrCreate(
            ['numero_pedido' => 'PED-2026-001'],
            [
                'cliente_id' => $clienteAuto->id,
                'status' => 'APROVADO',
                'data_pedido' => '2026-11-10',
                'valor_total' => 6400.00
            ]
        );

        $pedido1->produtos()->sync([
            $fresa->id => [
                'quantidade' => 20,
                'preco_unitario' => 180.00
            ],
            $sensor->id => [
                'quantidade' => 10,
                'preco_unitario' => 280.00
            ]
        ]);

        $pedido2 = Pedido::updateOrCreate(
            ['numero_pedido' => 'PED-2026-002'],
            [
                'cliente_id' => $clienteMetal->id,
                'status' => 'PENDENTE',
                'data_pedido' => '2026-11-12',
                'valor_total' => 3600.00
            ]
        );

        $pedido2->produtos()->sync([
            $broca->id => [
                'quantidade' => 15,
                'preco_unitario' => 240.00
            ]
        ]);
    }
}
