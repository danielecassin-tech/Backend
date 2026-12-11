<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use App\Models\Cliente;

final class ClienteController extends Controller {

    /**
     * Lista clientes e seus perfis financeiros.
     */
    public function index(): View {
        $clientes = Cliente::with('perfilFinanceiro')
            ->withCount('pedidos')
            ->orderBy('razao_social')
            ->get();

        return view('clientes.index', [
            'clientes' => $clientes,
            'titulo' => 'Carteira de Clientes Industriais Homologados'
        ]);
    }
}
