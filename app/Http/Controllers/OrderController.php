<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderPricing;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($builder) use ($q) {
                $builder->where('client_name', 'like', "%{$q}%")
                    ->orWhere('client_phone', 'like', "%{$q}%")
                    ->orWhere('from_address', 'like', "%{$q}%")
                    ->orWhere('to_address', 'like', "%{$q}%");
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function store(Request $request, OrderPricing $pricing): RedirectResponse
    {
        $data = $request->validate([
            'from_address' => ['required', 'string', 'max:255'],
            'from_floor' => ['required', 'integer', 'min:0', 'max:100'],
            'from_elevator' => ['required', 'string', 'in:Да,Нет,Грузовой'],
            'to_address' => ['required', 'string', 'max:255'],
            'to_floor' => ['required', 'integer', 'min:0', 'max:100'],
            'to_elevator' => ['required', 'string', 'in:Да,Нет,Грузовой'],
            'move_type' => ['required', 'string', Rule::in(OrderPricing::ALLOWED_TYPES)],
            'move_size' => ['required', 'string', Rule::in(OrderPricing::ALLOWED_SIZES)],
            'move_date' => ['nullable', 'date', 'after_or_equal:today'],
            'move_time' => ['nullable', 'date_format:H:i'],
            'vehicle_type' => ['required', 'string', Rule::in(OrderPricing::ALLOWED_VEHICLES)],
            'movers_count' => ['required', 'integer', 'min:0', 'max:10'],
            'client_name' => ['required', 'string', 'max:120'],
            'client_phone' => ['required', 'string', 'max:40', 'regex:/^\+7\s?\(?\d{3}\)?[\s\-]?\d{3}[\s\-]?\d{2}[\s\-]?\d{2}$/'],
            'comment' => ['nullable', 'string', 'max:2000'],
            'extra_services' => ['nullable', 'array'],
            'extra_services.*' => ['string', Rule::in(array_keys(OrderPricing::EXTRA_PRICES))],
        ], [
            'from_floor.required' => 'Укажите этаж отправления.',
            'to_floor.required' => 'Укажите этаж назначения.',
            'vehicle_type.required' => 'Выберите тип машины.',
            'movers_count.max' => 'Максимум 10 грузчиков.',
            'client_name.required' => 'Укажите ФИО.',
            'client_phone.required' => 'Укажите номер телефона.',
            'client_phone.regex' => 'Укажите телефон в формате +7 (700) 123-45-67.',
            'move_date.after_or_equal' => 'Дата переезда не может быть в прошлом.',
        ]);

        if (! OrderPricing::sizeAllowedForType($data['move_type'], $data['move_size'])) {
            throw ValidationException::withMessages([
                'move_size' => 'Выбранный размер не подходит для этого типа переезда.',
            ]);
        }

        $data['extra_services'] = $data['extra_services'] ?? [];
        $data['movers_count'] = (int) ($data['movers_count'] ?? 0);
        $data['estimated_price'] = $pricing->calculate($data);
        $data['status'] = 'new';

        $this->ensureOrderColumns();

        $digits = preg_replace('/\D+/', '', $data['client_phone']);
        if (strlen($digits) === 11 && str_starts_with($digits, '7')) {
            $data['client_phone'] = sprintf(
                '+7 (%s) %s-%s-%s',
                substr($digits, 1, 3),
                substr($digits, 4, 3),
                substr($digits, 7, 2),
                substr($digits, 9, 2)
            );
        }

        Order::create($data);

        return redirect()
            ->to(url('/').'#calc')
            ->with('success', 'Заявка на переезд отправлена! Мы свяжемся с вами для уточнения деталей.')
            ->with('estimated_price', $data['estimated_price']);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,in_progress,done,cancelled'],
        ]);

        $order->update($data);

        return back()->with('success', 'Статус заявки обновлён.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return back()->with('success', 'Заявка удалена.');
    }

    private function ensureOrderColumns(): void
    {
        if (! Schema::hasColumn('orders', 'vehicle_type')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('vehicle_type')->nullable();
            });
        }

        if (! Schema::hasColumn('orders', 'movers_count')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->unsignedTinyInteger('movers_count')->default(0);
            });
        }
    }
}
