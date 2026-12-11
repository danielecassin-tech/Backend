<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Models\Pedido;

final class PedidoController extends Controller {

    /**
     * Lista pedidos corporativos utilizando Eager Loading.
     */
    public function index(Request $request): View {
        $statusFiltro = (string)$request->query('status', '');

        $query = Pedido::with([
            'cliente.perfilFinanceiro',
            'produtos.categoria'
        ])->withCount('produtos');

        if ($statusFiltro !== '') {
            $query->where('status', strtoupper($statusFiltro));
        }

        $pedidos = $query->recentes()->paginate(10);

        return view('pedidos.index', [
            'pedidos'       => $pedidos,
            'statusFiltro'  => $statusFiltro,
            'totalFaturado' => (float)Pedido::aprovados()->sum('valor_total'),
            'totalPedidos'  => Pedido::count()
        ]);
    }

    /**
     * Exibe os detalhes de um pedido.
     */
    public function show(string $numero): View {
        $pedido = Pedido::with([
            'cliente.perfilFinanceiro',
            'produtos.categoria'
        ])->firstWhere('numero_pedido', $numero);

        abort_if(!$pedido, 404, 'Pedido industrial não localizado.');

        return view('pedidos.show', [
            'pedido' => $pedido,
            'titulo' => "Detalhamento: {$pedido->numero_pedido}"
        ]);
    }
}
