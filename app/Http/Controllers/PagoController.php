<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    private function reglas(): array
    {
        return [
            'cc'           => 'required|exists:clientes,cc',
            'pago_mensual' => 'required|numeric|min:0',
            'fecha_pago'   => 'required|date',
        ];
    }

    public function index()
    {
        $pagos = Pago::with('cliente')->orderByDesc('fecha_pago')->get();
        return view('pagos.index', compact('pagos'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nombres')->get();
        return view('pagos.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->reglas());
        $data['ip_cliente'] = $request->ip();

        Pago::create($data);
        return redirect()->route('pagos.index')->with('ok', 'Pago registrado');
    }

    public function edit(Pago $pago)
    {
        $clientes = Cliente::orderBy('nombres')->get();
        return view('pagos.edit', compact('pago', 'clientes'));
    }

    public function update(Request $request, Pago $pago)
    {
        $data = $request->validate($this->reglas());

        $pago->update($data);
        return redirect()->route('pagos.index')->with('ok', 'Pago actualizado');
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();
        return redirect()->route('pagos.index')->with('ok', 'Pago eliminado');
    }
}