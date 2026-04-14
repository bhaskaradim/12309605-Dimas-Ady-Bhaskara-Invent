@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm rounded-1 mt-3">
        <div class="card-body p-4 p-md-5">
            <div class="mb-5">
                <h5 class="fw-bold mb-1" style="color: #0f172a;">Lending Form</h5>
                <p class="text-muted small mb-0">Please <span style="color: #d8719c;">.fill-all</span> input form with right
                    value.</p>
            </div>

            @if (request('error') == 1)
                <div class="alert mb-5"
                    style="background-color: #fecdd3; color: #9f1239; border: none; border-radius: 4px; padding: 1.25rem 1.5rem; font-size: 1.1rem; font-weight: 500;">
                    Total item more than available!
                </div>
            @endif
            <form action="{{ url('/operator/lendings') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Name</label>
                    <div class="input-group">
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control py-3"
                            placeholder="Name"
                            style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Role Peminjam</label>
                    <div class="d-flex gap-3">
                        @foreach(['Siswa', 'Guru', 'Laboran'] as $role)
                            <label class="d-flex align-items-center gap-2 px-4 py-3 rounded cursor-pointer"
                                style="border: 2px solid {{ old('role_peminjam') === $role ? '#7b61ff' : '#f1f5f9' }}; background-color: {{ old('role_peminjam') === $role ? '#f5f3ff' : '#fafafa' }}; cursor: pointer; flex: 1; transition: all 0.2s;">
                                <input type="radio" name="role_peminjam" value="{{ $role }}"
                                    {{ old('role_peminjam') === $role ? 'checked' : '' }}
                                    style="accent-color: #7b61ff; width: 18px; height: 18px;">
                                <span style="color: #0f172a; font-size: 0.95rem; font-weight: 500;">{{ $role }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div id="dynamic-items-container">
                    <!-- Initial Item & Total Group -->
                    <div class="item-group position-relative mb-4">
                        <div class="mb-4">
                            <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Items</label>
                            <div class="input-group">
                                <select name="items[]" class="form-select py-3"
                                    style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem; color: #64748b;">
                                    <option value="">Select Items</option>
                                    @foreach ($items as $it)
                                        <option value="{{ $it->id }}">{{ $it->name }} (available:
                                            {{ $it->available }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Total</label>
                            <div class="input-group">
                                <input type="number" name="totals[]" class="form-control py-3" placeholder="total item"
                                    style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <a href="#" id="add-more-items" class="text-decoration-none"
                        style="color: #06b6d4; font-weight: 500; font-size: 1.05rem;">
                        <i class="fas fa-chevron-down me-1" style="font-size: 0.85rem;"></i> More
                    </a>
                </div>

                <div class="mb-5">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Ket.</label>
                    <div class="input-group">
                        <textarea name="ket" class="form-control py-3" rows="4"
                            style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">{{ old('ket') }}</textarea>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Tanda Tangan</label>
                    <div style="border: 2px solid #f1f5f9; border-radius: 8px; background: #fafafa; position: relative;">
                        <canvas id="signatureCanvas" width="700" height="200"
                            style="display: block; width: 100%; cursor: crosshair; border-radius: 6px;"></canvas>
                        <button type="button" id="clearSignature"
                            style="position: absolute; top: 10px; right: 10px; background: #ef4444; color: white; border: none; border-radius: 4px; padding: 4px 12px; font-size: 0.8rem; cursor: pointer;">
                            Clear
                        </button>
                    </div>
                    <input type="hidden" name="signature" id="signatureInput">
                </div>

                <div class="d-flex justify-content-start gap-3 mt-5">
                    <button type="submit" class="btn text-white px-4 py-2"
                        style="background-color: #7b61ff; font-weight: 500;">Submit</button>
                    <a href="{{ url('/operator/lendings') }}" class="btn text-dark px-4 py-2"
                        style="background-color: #81818162; border: 1px solid #f1f5f99f; font-weight: 500;">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Dynamic items
            const container = document.getElementById('dynamic-items-container');
            const addButton = document.getElementById('add-more-items');
            const itemsOptions =
                `@foreach ($items as $it)<option value="{{ $it->id }}">{{ $it->name }} (available: {{ $it->available }})</option>@endforeach`;

            addButton.addEventListener('click', function(e) {
                e.preventDefault();
                const newGroup = document.createElement('div');
                newGroup.className = 'item-group position-relative mb-4 pt-4 mt-2';
                newGroup.style.borderTop = '1px dashed #cbd5e1';
                newGroup.innerHTML = `
                <button type="button" class="btn-close position-absolute remove-item-btn" aria-label="Close" style="top: 15px; right: 0; font-size: 0.8rem;"></button>
                <div class="mb-4">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Items</label>
                    <div class="input-group">
                        <select name="items[]" class="form-select py-3" style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem; color: #64748b;">
                            <option value="">Select Items</option>
                            ${itemsOptions}
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color: #0f172a; font-size: 1.05rem;">Total</label>
                    <div class="input-group">
                        <input type="number" name="totals[]" class="form-control py-3" placeholder="total item" style="border-color: #f1f5f9; background-color: #fafafa; font-size: 0.95rem;">
                    </div>
                </div>
            `;
                container.appendChild(newGroup);
                newGroup.querySelector('.remove-item-btn').addEventListener('click', () => newGroup.remove());
            });

            // Signature canvas
            const canvas = document.getElementById('signatureCanvas');
            const ctx = canvas.getContext('2d');
            const input = document.getElementById('signatureInput');
            let drawing = false;

            canvas.addEventListener('mousedown', (e) => { drawing = true; ctx.beginPath(); ctx.moveTo(e.offsetX, e.offsetY); });
            canvas.addEventListener('mousemove', (e) => { if (!drawing) return; ctx.lineWidth = 2; ctx.lineCap = 'round'; ctx.strokeStyle = '#0f172a'; ctx.lineTo(e.offsetX, e.offsetY); ctx.stroke(); });
            canvas.addEventListener('mouseup', () => { drawing = false; input.value = canvas.toDataURL(); });
            canvas.addEventListener('mouseleave', () => { drawing = false; });

            // Touch support
            canvas.addEventListener('touchstart', (e) => { e.preventDefault(); drawing = true; const t = e.touches[0]; const r = canvas.getBoundingClientRect(); ctx.beginPath(); ctx.moveTo(t.clientX - r.left, t.clientY - r.top); });
            canvas.addEventListener('touchmove', (e) => { e.preventDefault(); if (!drawing) return; const t = e.touches[0]; const r = canvas.getBoundingClientRect(); ctx.lineWidth = 2; ctx.lineCap = 'round'; ctx.strokeStyle = '#0f172a'; ctx.lineTo(t.clientX - r.left, t.clientY - r.top); ctx.stroke(); });
            canvas.addEventListener('touchend', () => { drawing = false; input.value = canvas.toDataURL(); });

            document.getElementById('clearSignature').addEventListener('click', () => {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                input.value = '';
            });
        });
    </script>
@endsection
