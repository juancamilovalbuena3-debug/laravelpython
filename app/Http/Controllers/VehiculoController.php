<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo;
use App\Models\Compra;
use PDF;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class VehiculoController extends Controller
{
    protected $pythonUrl;

    public function __construct()
    {
        $this->pythonUrl = env('PYTHON_MICROSERVICE_URL', 'http://127.0.0.1:8080');
    }

    public function carros()
    {
        try {
            $response = Http::timeout(5)->get("{$this->pythonUrl}/productos");
            $carros = $response->json();
        } catch (\Exception $e) {
            $carros = [];
        }
        return view('vehiculos.carros', compact('carros'));
    }

    public function motos()
    {
        try {
            $response = Http::timeout(5)->get("{$this->pythonUrl}/motos");
            $motos = $response->json();
        } catch (\Exception $e) {
            $motos = [];
        }
        return view('vehiculos.motos', compact('motos'));
    }

    public function verDetalleCarro($id)
    {
        try {
            $response = Http::timeout(5)->get("{$this->pythonUrl}/producto/{$id}");
            $producto = $response->json();
        } catch (\Exception $e) {
            $producto = null;
        }
        if (!$producto || isset($producto['error'])) {
            return redirect()->route('carros')->with('error', 'Vehículo no encontrado.');
        }
        return view('vehiculos.detalle', compact('producto'));
    }

    public function verDetalleMoto($id)
    {
        try {
            $response = Http::timeout(5)->get("{$this->pythonUrl}/moto/{$id}");
            $moto = $response->json();
        } catch (\Exception $e) {
            $moto = null;
        }
        if (!$moto || isset($moto['error'])) {
            return redirect()->route('motos')->with('error', 'Moto no encontrada.');
        }
        return view('vehiculos.detalle_moto', compact('moto'));
    }

    public function formComprarCarro($id)
    {
        try {
            $response = Http::timeout(5)->get("{$this->pythonUrl}/producto/{$id}");
            $vehiculo = $response->json();
        } catch (\Exception $e) {
            return redirect()->route('carros')->with('error', 'No se pudo conectar con el microservicio.');
        }
        return view('vehiculos.comprar', ['vehiculo' => $vehiculo, 'tipo' => 'carro']);
    }

    public function formComprarMoto($id)
    {
        try {
            $response = Http::timeout(5)->get("{$this->pythonUrl}/moto/{$id}");
            $vehiculo = $response->json();
        } catch (\Exception $e) {
            return redirect()->route('motos')->with('error', 'No se pudo conectar con el microservicio.');
        }
        return view('vehiculos.comprar', ['vehiculo' => $vehiculo, 'tipo' => 'moto']);
    }

    public function comprarCarro(Request $request, $id)
    {
        $request->validate([
            'nombre_comprador' => 'required|string',
            'documento'        => 'required|string',
            'color'            => 'required|string',
            'metodo_pago'      => 'required|string',
            'telefono'         => 'required|string',
            'direccion'        => 'required|string',
        ]);

        try {
            $response  = Http::timeout(5)->post("{$this->pythonUrl}/comprar/{$id}");
            $resultado = $response->json();
        } catch (\Exception $e) {
            return redirect()->route('carros')->with('error', 'No se pudo conectar con el microservicio Python.');
        }

        if (isset($resultado['error'])) {
            return redirect()->route('carros')->with('error', $resultado['error']);
        }

        Compra::create([
            'user_id'          => auth()->id(),
            'vehiculo'         => $resultado['vehiculo'],
            'precio'           => $resultado['precio'],
            'tipo'             => 'carro',
            'color'            => $request->color,
            'metodo_pago'      => $request->metodo_pago,
            'banco'            => $request->banco,
            'cuotas'           => $request->cuotas,
            'nombre_comprador' => $request->nombre_comprador,
            'documento'        => $request->documento,
            'telefono'         => $request->telefono,
            'direccion'        => $request->direccion,
            'observaciones'    => $request->observaciones,
            'firma_comprador'  => $request->firma_comprador,
        ]);

        return redirect()->route('reportes')
            ->with('success', '✅ Compra registrada — ' . $resultado['vehiculo'] .
                ' | Color: ' . $request->color .
                ' | Pago: ' . $request->metodo_pago .
                ' | $' . number_format($resultado['precio']));
    }

    public function comprarMoto(Request $request, $id)
    {
        $request->validate([
            'nombre_comprador' => 'required|string',
            'documento'        => 'required|string',
            'color'            => 'required|string',
            'metodo_pago'      => 'required|string',
            'telefono'         => 'required|string',
            'direccion'        => 'required|string',
        ]);

        try {
            $response  = Http::timeout(5)->post("{$this->pythonUrl}/comprar-moto/{$id}");
            $resultado = $response->json();
        } catch (\Exception $e) {
            return redirect()->route('motos')->with('error', 'No se pudo conectar con el microservicio Python.');
        }

        if (isset($resultado['error'])) {
            return redirect()->route('motos')->with('error', $resultado['error']);
        }

        Compra::create([
            'user_id'          => auth()->id(),
            'vehiculo'         => $resultado['vehiculo'],
            'precio'           => $resultado['precio'],
            'tipo'             => 'moto',
            'color'            => $request->color,
            'metodo_pago'      => $request->metodo_pago,
            'banco'            => $request->banco,
            'cuotas'           => $request->cuotas,
            'nombre_comprador' => $request->nombre_comprador,
            'documento'        => $request->documento,
            'telefono'         => $request->telefono,
            'direccion'        => $request->direccion,
            'observaciones'    => $request->observaciones,
            'firma_comprador'  => $request->firma_comprador,
        ]);

        return redirect()->route('reportes')
            ->with('success', '✅ Compra registrada — ' . $resultado['vehiculo'] .
                ' | Color: ' . $request->color .
                ' | Pago: ' . $request->metodo_pago .
                ' | $' . number_format($resultado['precio']));
    }

    public function reportes()
    {
        try {
            $response = Http::timeout(5)->get("{$this->pythonUrl}/reporte");
            $reporte  = $response->json();
            $error    = null;
        } catch (\Exception $e) {
            $reporte = [];
            $error   = 'No se pudo conectar con el microservicio Python.';
        }
        $compras = Compra::orderBy('created_at', 'desc')->get();
        return view('vehiculos.reportes', compact('reporte', 'error', 'compras'));
    }

    public function descargarCompraPdf($id)
    {
        $compra = Compra::findOrFail($id);
        $pdf    = PDF::loadView('vehiculos.compra_pdf', compact('compra'));
        return $pdf->stream("compra_{$compra->vehiculo}.pdf");
    }

    public function create()
    {
        return view('vehiculos.vender');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo'        => 'required|string',
            'marca'       => 'required|string',
            'modelo'      => 'required|string',
            'precio'      => 'required|numeric',
            'descripcion' => 'nullable|string',
            'imagen'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $vehiculo = new Vehiculo($request->only(['tipo','marca','modelo','precio','descripcion']));
        if ($request->hasFile('imagen')) {
            $file     = $request->file('imagen');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/vehiculos', $filename);
            $vehiculo->imagen = $filename;
        }
        $vehiculo->save();
        return redirect()->route('vehiculos.index')->with('success', 'Vehículo publicado con éxito 🚗🏍️');
    }

    public function edit($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        return view('vehiculos.edit', compact('vehiculo'));
    }

    public function update(Request $request, $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $request->validate([
            'tipo'        => 'required|string',
            'marca'       => 'required|string',
            'modelo'      => 'required|string',
            'precio'      => 'required|numeric',
            'descripcion' => 'nullable|string',
            'imagen'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $vehiculo->fill($request->only(['tipo','marca','modelo','precio','descripcion']));
        if ($request->hasFile('imagen')) {
            if ($vehiculo->imagen && Storage::exists('public/vehiculos/'.$vehiculo->imagen)) {
                Storage::delete('public/vehiculos/'.$vehiculo->imagen);
            }
            $file     = $request->file('imagen');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/vehiculos', $filename);
            $vehiculo->imagen = $filename;
        }
        $vehiculo->save();
        return redirect()->route('vehiculos.index')->with('success', 'Vehículo actualizado correctamente.');
    }

    public function destroy($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        if ($vehiculo->imagen && Storage::exists('public/vehiculos/'.$vehiculo->imagen)) {
            Storage::delete('public/vehiculos/'.$vehiculo->imagen);
        }
        $vehiculo->delete();
        return redirect()->route('vehiculos.index')->with('success', 'Vehículo eliminado correctamente.');
    }

    public function index(Request $request)
    {
        $query = Vehiculo::query();
        if ($request->filled('busqueda')) {
            $busqueda = $request->busqueda;
            $query->where(function($q) use ($busqueda) {
                $q->where('marca', 'like', "%$busqueda%")
                  ->orWhere('modelo', 'like', "%$busqueda%");
            });
        }
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }
        $vehiculos = $query->paginate(10);
        return view('vehiculos.index', compact('vehiculos'));
    }

    /**
     * Exportar vehículos en PDF — via microservicio Python
     */
    public function exportPdf(Request $request)
    {
        try {
            $params = [];
            if ($request->filled('busqueda')) $params['busqueda'] = $request->busqueda;
            if ($request->filled('tipo'))     $params['tipo']     = $request->tipo;

            $url      = 'http://127.0.0.1:8080/vehiculos/export/pdf';
            $response = Http::timeout(10)->get($url, $params);

            if ($response->failed()) {
                return back()->with('error', 'Error al generar el PDF desde el microservicio.');
            }

            $filename = 'vehiculos_' . now()->format('Ymd_His') . '.html';
            return response($response->body(), 200)
                ->header('Content-Type', 'text/html')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');

        } catch (\Exception $e) {
            return back()->with('error', 'Microservicio no disponible: ' . $e->getMessage());
        }
    }

    /**
     * Exportar vehículos en CSV — via microservicio Python
     */
    public function exportCsv(Request $request)
    {
        try {
            $params = [];
            if ($request->filled('busqueda')) $params['busqueda'] = $request->busqueda;
            if ($request->filled('tipo'))     $params['tipo']     = $request->tipo;

            $url      = 'http://127.0.0.1:8080/vehiculos/export/csv';
            $response = Http::timeout(10)->get($url, $params);

            if ($response->failed()) {
                return back()->with('error', 'Error al generar el CSV desde el microservicio.');
            }

            $filename = 'vehiculos_' . now()->format('Ymd_His') . '.csv';
            return response($response->body(), 200)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');

        } catch (\Exception $e) {
            return back()->with('error', 'Microservicio no disponible: ' . $e->getMessage());
        }
    }
}
