@extends('layouts.admin')

@section('title', 'Заявки')
@section('page-title', 'Заявки')

@section('content')
<div class="panel-card mb-3">
    <div class="panel-body">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Поиск</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Имя, телефон, адрес">
            </div>
            <div class="col-md-3">
                <label class="form-label">Статус</label>
                <select name="status" class="form-select">
                    <option value="">Все</option>
                    <option value="new" @selected(request('status') === 'new')>Новые</option>
                    <option value="in_progress" @selected(request('status') === 'in_progress')>В работе</option>
                    <option value="done" @selected(request('status') === 'done')>Завершённые</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Отменённые</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-bd-navy">Фильтр</button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Сброс</a>
            </div>
        </form>
    </div>
</div>

<div class="panel-card">
    <div class="panel-head">
        <h2>Список заявок</h2>
        <span class="text-secondary" style="font-size:.85rem;">Всего: {{ $orders->total() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-admin">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Клиент</th>
                    <th>Маршрут</th>
                    <th>Тип / размер</th>
                    <th>Дата / время</th>
                    <th>Статус</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $order->client_name }}</div>
                            <div class="text-secondary" style="font-size:.8rem;">{{ $order->client_phone }}</div>
                        </td>
                        <td style="max-width:220px;">
                            <div>{{ $order->from_address }}</div>
                            @if ($order->from_floor !== null || $order->from_elevator)
                                <div class="text-secondary" style="font-size:.78rem;">
                                    этаж {{ $order->from_floor ?? '—' }}, лифт: {{ $order->from_elevator ?? '—' }}
                                </div>
                            @endif
                            <div class="text-secondary" style="font-size:.8rem;">→ {{ $order->to_address }}</div>
                            @if ($order->to_floor !== null || $order->to_elevator)
                                <div class="text-secondary" style="font-size:.78rem;">
                                    этаж {{ $order->to_floor ?? '—' }}, лифт: {{ $order->to_elevator ?? '—' }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div>{{ $order->move_type }}</div>
                            <div class="text-secondary" style="font-size:.8rem;">{{ $order->move_size }}</div>
                            @if ($order->vehicle_type)
                                <div class="text-secondary" style="font-size:.8rem;">{{ $order->vehicle_type }}</div>
                            @endif
                            <div class="text-secondary" style="font-size:.8rem;">Грузчики: {{ $order->movers_count ?? 0 }} чел</div>
                            @if ($order->estimated_price)
                                <div class="fw-semibold" style="font-size:.82rem;color:var(--bd-red);">
                                    {{ number_format($order->estimated_price, 0, '', ' ') }} ₸
                                </div>
                            @endif
                        </td>
                        <td>
                            {{ $order->move_date?->format('d.m.Y') ?? '—' }}
                            @if ($order->move_time)
                                <div class="text-secondary" style="font-size:.8rem;">{{ \Illuminate\Support\Str::of($order->move_time)->substr(0, 5) }}</div>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="new" @selected($order->status === 'new')>Новая</option>
                                    <option value="in_progress" @selected($order->status === 'in_progress')>В работе</option>
                                    <option value="done" @selected($order->status === 'done')>Завершена</option>
                                    <option value="cancelled" @selected($order->status === 'cancelled')>Отменена</option>
                                </select>
                            </form>
                        </td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" onsubmit="return confirm('Удалить заявку?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Удалить">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @if ($order->comment || !empty($order->extra_services))
                        <tr>
                            <td></td>
                            <td colspan="6" class="pt-0 text-secondary" style="font-size:.82rem;">
                                @if ($order->comment)
                                    <div><i class="bi bi-chat-left-text me-1"></i>{{ $order->comment }}</div>
                                @endif
                                @if (!empty($order->extra_services))
                                    <div class="mt-1">
                                        <i class="bi bi-check2-square me-1"></i>{{ implode(', ', $order->extra_services) }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-5">Заявок не найдено</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($orders->hasPages())
        <div class="panel-body border-top">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
