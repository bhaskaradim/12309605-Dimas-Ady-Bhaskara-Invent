@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm rounded-1 mt-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #0f172a;">Lending Table</h5>
                    <p class="text-muted small mb-0">Data of <span style="color: #d8719c;">.lendings</span></p>
                </div>
                <div class="d-flex gap-3">
                    <a href="{{ route('operator.lendings.export') }}" class="btn text-white px-4 py-2"
                        style="background-color: #7b61ff; font-weight: 500; font-size: 0.95rem;">
                        Export Excel
                    </a>
                    <a href="{{ url('/operator/lendings/create') }}" class="btn text-white px-4 py-2"
                        style="background-color: #00d284; font-weight: 500; font-size: 0.95rem;">
                        <i class="fas fa-file-medical me-2"></i> Add
                    </a>
                </div>
            </div>

            {{-- Filter Bar --}}
            @php
                $filters = [
                    'all'     => ['label' => 'All',     'icon' => 'fa-list'],
                    '1_week'  => ['label' => '1 Week',  'icon' => 'fa-calendar-week'],
                    '2_weeks' => ['label' => '2 Weeks', 'icon' => 'fa-calendar-week'],
                    '3_weeks' => ['label' => '3 Weeks', 'icon' => 'fa-calendar-week'],
                    '1_month' => ['label' => '1 Month', 'icon' => 'fa-calendar-alt'],
                ];
            @endphp
            <div class="d-flex gap-2 mb-4 flex-wrap">
                @foreach($filters as $key => $f)
                    <a href="{{ route('operator.lendings.index', ['filter' => $key]) }}"
                        class="btn d-flex align-items-center gap-2 px-3 py-2"
                        style="
                            font-size: 0.875rem;
                            font-weight: 500;
                            border-radius: 8px;
                            transition: all 0.2s;
                            {{ $filter === $key
                                ? 'background-color: #0f172a; color: #fff; box-shadow: 0 2px 8px rgba(15,23,42,0.15);'
                                : 'background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;' }}
                        ">
                        <i class="fas {{ $f['icon'] }}" style="font-size: 0.8rem;"></i>
                        {{ $f['label'] }}
                        @if($filter === $key)
                            <span style="width:6px;height:6px;border-radius:50%;background:#00d284;display:inline-block;"></span>
                        @endif
                    </a>
                @endforeach
            </div>

            @if (request('success') == 1 || session('success'))
                <div class="alert mb-4"
                    style="background-color: #d1fae5; color: #065f46; border: none; border-radius: 4px; padding: 1rem 1.5rem;">
                    {{ session('success') ?? 'Success add new lending item!' }}
                </div>
            @endif

            @if (request('returned') == 1)
                <div class="alert mb-4"
                    style="background-color: #d1fae5; color: #065f46; border: none; border-radius: 4px; padding: 1rem 1.5rem;">
                    Item is returned!
                </div>
            @endif

            <div class="table-responsive">
                <table class="table align-middle" style="color: #334155; margin-bottom: 0;">
                    <thead>
                        <tr style="border-bottom: 2px solid #f1f5f9;">
                            <th class="py-3 px-4 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">#</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Item</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Total</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Name</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Role</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Ket.</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Date</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Returned</th>
                            <th class="py-3 fw-medium text-center" style="color: #475569; font-size: 1.05rem;">Edited By</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Tanda Tangan</th>
                            <th class="py-3 fw-medium text-start" style="color: #475569; font-size: 1.05rem;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lendings as $i => $lend)
                            <tr style="border-bottom: 1px solid #f8fafc;">
                                <td class="py-4 px-4 text-center">{{ $i + 1 }}</td>
                                <td class="text-start py-4">{{ $lend->item->name ?? '-' }}</td>
                                <td class="text-start py-4">{{ $lend->total }}</td>
                                <td class="text-start py-4">{!! nl2br(e($lend->name)) !!}</td>
                                <td class="text-start py-4">
                                    @php
                                        $roleColors = ['Siswa' => ['bg' => '#dbeafe', 'color' => '#1d4ed8'], 'Guru' => ['bg' => '#dcfce7', 'color' => '#15803d'], 'Laboran' => ['bg' => '#fef9c3', 'color' => '#a16207']];
                                        $rc = $roleColors[$lend->role_peminjam] ?? ['bg' => '#f1f5f9', 'color' => '#475569'];
                                    @endphp
                                    <span class="px-3 py-1 rounded" style="background-color: {{ $rc['bg'] }}; color: {{ $rc['color'] }}; font-size: 0.82rem; font-weight: 600;">{{ $lend->role_peminjam ?? '-' }}</span>
                                </td>
                                <td class="text-start py-4">{!! nl2br(e($lend->ket)) !!}</td>
                                <td class="text-start py-4">{{ \Carbon\Carbon::parse($lend->created_at)->format('d F, Y') }}
                                </td>
                                <td class="text-start py-4">
                                    @if ($lend->returned_at)
                                        <span class="border rounded px-3 py-1"
                                            style="color: #14b8a6; border-color: #14b8a6 !important; font-size: 0.85rem; display: inline-block;">{{ \Carbon\Carbon::parse($lend->returned_at)->format('d F, Y') }}</span>
                                    @else
                                        <span class="border rounded px-3 py-1"
                                            style="color: #eab308; border-color: #eab308 !important; font-size: 0.85rem; display: inline-block;">not
                                            returned</span>
                                    @endif
                                </td>
                                <td class="text-center py-4 text-dark"
                                    style="font-weight: 700; font-size: 0.95rem; line-height: 1.2;">
                                    {{ $lend->user->name ?? 'operator' }}</td>
                                <td class="py-4 text-start">
                                    @if ($lend->signature)
                                        <img src="{{ $lend->signature }}" alt="TTD"
                                            style="height: 50px; max-width: 120px; border: 1px solid #f1f5f9; border-radius: 4px; background: #fff; cursor: pointer;"
                                            onclick="document.getElementById('modal-sig-{{ $lend->id }}').style.display='flex'">
                                        <div id="modal-sig-{{ $lend->id }}"
                                            onclick="this.style.display='none'"
                                            style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
                                            <img src="{{ $lend->signature }}" style="max-width:90%; max-height:80vh; border-radius:8px; background:#fff; padding:16px;">
                                        </div>
                                    @else
                                        <span class="text-muted" style="font-size: 0.85rem;">-</span>
                                    @endif
                                </td>
                                <td class="py-4 text-start">
                                    <div class="d-flex gap-2">
                                        @if (!$lend->returned_at)
                                            <form action="{{ url('/operator/lendings/' . $lend->id . '/returned') }}"
                                                method="POST" style="display:inline">
                                                @csrf
                                                <button type="submit" class="btn text-dark px-3 py-1"
                                                    style="background-color: #fbbf24; border: none; border-radius: 4px; font-size: 0.95rem; font-weight: 500;">Return</button>
                                            </form>
                                        @endif
                                        <form action="{{ url('/operator/lendings/' . $lend->id) }}" method="POST"
                                            style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn text-white px-3 py-1"
                                                style="background-color: #ef4444; border-radius: 4px; font-size: 0.95rem;">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
