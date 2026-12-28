<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptItem;
use App\Models\PurchaseOrderItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GoodsReceiptItemController extends Controller
{
    public function options(): JsonResponse
    {
        return response()->json([
            'goods_receipts' => GoodsReceipt::query()
                ->with(['purchaseOrder:id,po_no', 'items.purchaseOrderItem.material'])
                ->latest()
                ->get(),
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json(
            GoodsReceiptItem::query()
                ->with($this->relations())
                ->when($request->integer('goods_receipt_id'), fn ($query, int $id) => $query->where('goods_receipt_id', $id))
                ->latest()
                ->paginate(15)
        );
    }

    public function store(Request $request): JsonResponse
    {
        $item = GoodsReceiptItem::query()->create($this->validatedData($request));

        return response()->json($item->load($this->relations()), 201);
    }

    public function show(GoodsReceiptItem $goodsReceiptItem): JsonResponse
    {
        return response()->json($goodsReceiptItem->load($this->relations()));
    }

    public function update(Request $request, GoodsReceiptItem $goodsReceiptItem): JsonResponse
    {
        $goodsReceiptItem->update($this->validatedData($request, $goodsReceiptItem));

        return response()->json($goodsReceiptItem->load($this->relations()));
    }

    public function destroy(GoodsReceiptItem $goodsReceiptItem): Response
    {
        $this->ensureDraft($goodsReceiptItem->goodsReceipt);
        $goodsReceiptItem->delete();

        return response()->noContent();
    }

    private function validatedData(Request $request, ?GoodsReceiptItem $item = null): array
    {
        $receiptId = $request->integer('goods_receipt_id');
        $data = $request->validate([
            'goods_receipt_id' => ['required', 'integer', 'exists:goods_receipts,id'],
            'purchase_order_item_id' => [
                'required', 'integer', 'exists:purchase_order_items,id',
                Rule::unique('goods_receipt_items', 'purchase_order_item_id')
                    ->where('goods_receipt_id', $receiptId)
                    ->ignore($item),
            ],
            'received_qty' => ['required', 'numeric', 'decimal:0,3', 'gt:0'],
            'accepted_qty' => ['nullable', 'numeric', 'decimal:0,3', 'min:0'],
            'rejected_qty' => ['nullable', 'numeric', 'decimal:0,3', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $receipt = GoodsReceipt::query()->findOrFail($data['goods_receipt_id']);
        $this->ensureDraft($receipt);

        $purchaseOrderItem = PurchaseOrderItem::query()->findOrFail($data['purchase_order_item_id']);
        if ((int) $purchaseOrderItem->purchase_order_id !== (int) $receipt->purchase_order_id) {
            throw ValidationException::withMessages([
                'purchase_order_item_id' => 'The selected item does not belong to the selected purchase order.',
            ]);
        }

        $data['accepted_qty'] ??= $item?->accepted_qty ?? 0;
        $data['rejected_qty'] ??= $item?->rejected_qty ?? 0;
        if (round($data['accepted_qty'] + $data['rejected_qty'], 3) > round($data['received_qty'], 3)) {
            throw ValidationException::withMessages([
                'accepted_qty' => 'Accepted and rejected quantity cannot exceed received quantity.',
            ]);
        }

        $data['material_id'] = $purchaseOrderItem->material_id;

        return $data;
    }

    private function ensureDraft(GoodsReceipt $receipt): void
    {
        if ($receipt->status !== 'draft') {
            throw ValidationException::withMessages([
                'goods_receipt_id' => 'Only draft goods receipts can have their items changed.',
            ]);
        }
    }

    private function relations(): array
    {
        return ['goodsReceipt.purchaseOrder', 'goodsReceipt.warehouse', 'purchaseOrderItem.material', 'material'];
    }
}
