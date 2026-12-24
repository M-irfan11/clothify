<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PackingCarton;
use App\Models\SalesOrder;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class PackingCartonController extends Controller
{
    public function options(): JsonResponse
    {
        return response()->json([
            'sales_orders' => SalesOrder::query()
                ->orderByDesc('id')
                ->get(['id', 'order_no', 'status']),
            'shipments' => Shipment::query()
                ->orderByDesc('id')
                ->get(['id', 'shipment_no', 'sales_order_id', 'status']),
            'users' => User::query()
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    public function index(): JsonResponse
    {
        $cartons = PackingCarton::query()
            ->with($this->cartonRelations())
            ->orderByDesc('id')
            ->paginate(15);

        return response()->json($cartons);
    }

    public function store(Request $request): JsonResponse
    {
        $carton = PackingCarton::query()->create($this->validatedData($request));

        return response()->json($carton->load($this->cartonRelations()), 201);
    }

    public function show(PackingCarton $packingCarton): JsonResponse
    {
        return response()->json($packingCarton->load($this->cartonRelations()));
    }

    public function update(Request $request, PackingCarton $packingCarton): JsonResponse
    {
        $packingCarton->update($this->validatedData($request, $packingCarton));

        return response()->json($packingCarton->load($this->cartonRelations()));
    }

    public function destroy(PackingCarton $packingCarton): Response
    {
        $packingCarton->delete();

        return response()->noContent();
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?PackingCarton $packingCarton = null): array
    {
        $cartonNumberRule = Rule::unique('packing_cartons', 'carton_no');

        if ($packingCarton !== null) {
            $cartonNumberRule->ignore($packingCarton);
        }

        return $request->validate([
            'carton_no' => ['required', 'string', 'max:30', $cartonNumberRule],
            'sales_order_id' => ['required', 'integer', 'exists:sales_orders,id'],
            'shipment_id' => [
                'nullable',
                'integer',
                Rule::exists('shipments', 'id')
                    ->where('sales_order_id', $request->input('sales_order_id')),
            ],
            'gross_weight' => ['nullable', 'numeric', 'min:0', 'max:9999999.999'],
            'net_weight' => ['nullable', 'numeric', 'min:0', 'max:9999999.999'],
            'status' => ['required', Rule::in(['open', 'packed', 'shipped'])],
            'packed_by' => ['required', 'integer', 'exists:users,id'],
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function cartonRelations(): array
    {
        return ['salesOrder', 'shipment', 'packedBy'];
    }
}
