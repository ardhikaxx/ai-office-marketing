<?php

namespace App\Http\Controllers;

use App\Models\CustomerRecord;
use App\Models\Order;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunityController extends Controller
{
    public function customersIndex(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $filter = $request->string('filter')->toString();
        $customers = CustomerRecord::query()
            ->where('project_id', $project->id)
            ->orderByDesc('total_orders')
            ->get();

        $inactiveOver30 = $customers->filter(fn (CustomerRecord $c) => $c->isInactiveOver30Days());
        $loyalCount = $customers->whereIn('segment', ['loyal', 'vip'])->count();
        $ugcCount = $customers->whereNotNull('ugc_link')->count();

        if ($filter === 'inactive') {
            $customers = $inactiveOver30->values();
        } elseif ($filter === 'loyal') {
            $customers = $customers->whereIn('segment', ['loyal', 'vip'])->values();
        } elseif ($filter === 'ugc') {
            $customers = $customers->whereNotNull('ugc_link')->values();
        }

        return view('community.customers', compact('customers', 'inactiveOver30', 'loyalCount', 'ugcCount', 'filter', 'project'));
    }

    public function storeCustomer(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'instagram_handle' => ['nullable', 'string', 'max:100'],
            'segment' => ['required', 'in:reguler,loyal,vip,inaktif'],
            'total_orders' => ['nullable', 'integer', 'min:0'],
            'loyalty_stamps' => ['nullable', 'integer', 'min:0', 'max:50'],
            'total_spent' => ['nullable', 'numeric', 'min:0'],
            'last_order_date' => ['nullable', 'date'],
            'review_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'review_text' => ['nullable', 'string', 'max:1000'],
            'ugc_link' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        CustomerRecord::query()->create(array_merge($validated, [
            'project_id' => $project->id,
            'total_orders' => (int) ($validated['total_orders'] ?? 0),
            'loyalty_stamps' => (int) ($validated['loyalty_stamps'] ?? 0),
            'total_spent' => (float) ($validated['total_spent'] ?? 0),
            'is_simulation' => false,
        ]));

        return back()->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function updateCustomer(Request $request, CustomerRecord $customer): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($customer->project_id === $project->id, 403);

        $validated = $request->validate([
            'segment' => ['required', 'in:reguler,loyal,vip,inaktif'],
            'loyalty_stamps' => ['nullable', 'integer', 'min:0', 'max:50'],
            'review_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'review_text' => ['nullable', 'string', 'max:1000'],
            'ugc_link' => ['nullable', 'string', 'max:255'],
        ]);

        $customer->update($validated);

        return back()->with('success', 'Data pelanggan diperbarui.');
    }

    public function incrementStamp(Request $request, CustomerRecord $customer): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($customer->project_id === $project->id, 403);

        if ($request->boolean('redeem')) {
            $customer->update([
                'loyalty_stamps' => max(0, $customer->loyalty_stamps - 10),
            ]);

            return back()->with('success', 'Hadiah Beli 10 Gratis 1 untuk '.$customer->name.' berhasil ditukarkan!');
        }

        $newStamps = $customer->loyalty_stamps + 1;
        $customer->update([
            'loyalty_stamps' => $newStamps,
            'segment' => $newStamps >= 5 ? 'loyal' : $customer->segment,
        ]);

        return back()->with('success', 'Stempel loyalitas '.$customer->name.' bertambah menjadi '.$newStamps.'/10.');
    }

    public function destroyCustomer(Request $request, CustomerRecord $customer): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($customer->project_id === $project->id, 403);

        $customer->delete();

        return back()->with('success', 'Data pelanggan dihapus.');
    }

    public function ordersIndex(Request $request): View
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $query = Order::query()->where('project_id', $project->id)->with('customerRecord:id,name');
        if ($source = $request->string('source')->toString()) {
            $query->where('source', $source);
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        $orders = $query->orderByDesc('order_date')->orderByDesc('id')->paginate(20)->withQueryString();
        $customers = CustomerRecord::query()->where('project_id', $project->id)->orderBy('name')->get();

        $allOrders = Order::query()->where('project_id', $project->id)->get();
        $summary = [
            'count' => $allOrders->count(),
            'revenue' => (float) $allOrders->where('status', '!=', 'dibatalkan')->sum('total_amount'),
            'by_source' => $allOrders->groupBy('source')->map->count(),
        ];

        return view('community.orders', compact('orders', 'customers', 'summary', 'project'));
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');

        $validated = $request->validate([
            'customer_record_id' => ['nullable', 'integer', 'exists:customer_records,id'],
            'customer_name' => ['required', 'string', 'max:150'],
            'menu_items' => ['required', 'string', 'max:1000'],
            'quantity' => ['required', 'integer', 'min:1'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'order_date' => ['required', 'date'],
            'source' => ['required', 'in:WhatsApp,Instagram,TikTok,GoFood,GrabFood,ShopeeFood,Website,Walk-in'],
            'status' => ['required', 'in:baru,diproses,selesai,dibatalkan'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $orderCount = Order::query()->where('project_id', $project->id)->count() + 1;
        $order = Order::query()->create(array_merge($validated, [
            'project_id' => $project->id,
            'order_code' => sprintf('ORD-%s-%03d', now()->format('Y'), $orderCount),
            'is_simulation' => false,
        ]));

        if (! empty($validated['customer_record_id'])) {
            $cust = CustomerRecord::query()->where('project_id', $project->id)->find($validated['customer_record_id']);
            if ($cust && $validated['status'] !== 'dibatalkan') {
                $cust->update([
                    'total_orders' => $cust->total_orders + 1,
                    'loyalty_stamps' => $cust->loyalty_stamps + 1,
                    'total_spent' => (float) $cust->total_spent + (float) $validated['total_amount'],
                    'last_order_date' => $validated['order_date'],
                    'segment' => ($cust->total_orders + 1) >= 5 ? 'loyal' : $cust->segment,
                ]);
            }
        }

        return back()->with('success', 'Pesanan '.$order->order_code.' berhasil dicatat.');
    }

    public function updateOrder(Request $request, Order $order): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($order->project_id === $project->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:baru,diproses,selesai,dibatalkan'],
        ]);

        $order->update($validated);

        return back()->with('success', 'Status pesanan '.$order->order_code.' diperbarui.');
    }

    public function destroyOrder(Request $request, Order $order): RedirectResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('activeProject');
        abort_unless($order->project_id === $project->id, 403);

        $order->delete();

        return back()->with('success', 'Pesanan dihapus.');
    }
}
