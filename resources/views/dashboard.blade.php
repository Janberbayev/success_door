@extends('layouts.admin')

@section('title', 'Дашборд')
@section('page-title', 'Дашборд')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon" style="background:#E7EEFB;color:var(--bd-blue);"><i class="bi bi-clipboard-data"></i></div>
            </div>
            <div class="stat-value">{{ $stats['orders_total'] }}</div>
            <div class="stat-label">Всего заявок</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon" style="background:#FDE9E9;color:var(--bd-red);"><i class="bi bi-bell"></i></div>
            </div>
            <div class="stat-value">{{ $stats['orders_new'] }}</div>
            <div class="stat-label">Новые</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon" style="background:#FFF3CD;color:#8A6D00;"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <div class="stat-value">{{ $stats['orders_progress'] }}</div>
            <div class="stat-label">В работе</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon" style="background:#D1F2E0;color:#0F7A45;"><i class="bi bi-check2-circle"></i></div>
            </div>
            <div class="stat-value">{{ $stats['orders_done'] }}</div>
            <div class="stat-label">Завершённые</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="panel-card">
            <div class="panel-head">
                <h2>Последние заявки</h2>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">Все заявки</a>
            </div>
            <div class="table-responsive">
                <table class="table table-admin">
                    <thead>
                        <tr>
                            <th>Клиент</th>
                            <th>Маршрут</th>
                            <th>Дата</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $order->client_name }}</div>
                                    <div class="text-secondary" style="font-size:.8rem;">{{ $order->client_phone }}</div>
                                </td>
                                <td>
                                    <div>{{ $order->from_address }}</div>
                                    <div class="text-secondary" style="font-size:.8rem;">→ {{ $order->to_address }}</div>
                                </td>
                                <td>
                                    {{ $order->move_date?->format('d.m.Y') ?? '—' }}
                                    @if ($order->move_time)
                                        <div class="text-secondary" style="font-size:.8rem;">{{ \Illuminate\Support\Str::of($order->move_time)->substr(0, 5) }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-status {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-4">Заявок пока нет</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel-card mb-3">
            <div class="panel-head"><h2>Быстрые действия</h2></div>
            <div class="panel-body d-grid gap-2">
                <a href="{{ route('admin.orders.index') }}" class="btn btn-bd-navy">
                    <i class="bi bi-clipboard-check me-1"></i> Управление заявками
                </a>
                <a href="{{ url('/') }}#calc" class="btn btn-outline-secondary" target="_blank">
                    <i class="bi bi-plus-circle me-1"></i> Форма на сайте
                </a>
                <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-person me-1"></i> Профиль
                </a>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-head"><h2>Сводка</h2></div>
            <div class="panel-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Пользователи</span>
                    <strong>{{ $stats['users_total'] }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Новые заявки</span>
                    <strong class="text-danger">{{ $stats['orders_new'] }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-secondary">В работе</span>
                    <strong>{{ $stats['orders_progress'] }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
