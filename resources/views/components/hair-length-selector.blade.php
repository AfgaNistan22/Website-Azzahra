@if($item->punyaVariasiPanjang())
    @php
        $panjangDipilih = old('panjang_rambut.' . $item->id, $panjangAwal ?? 'pendek');
        if (!in_array($panjangDipilih, ['pendek', 'sedang', 'panjang'], true)) {
            $panjangDipilih = 'pendek';
        }
    @endphp
    <div class="hair-length-wrap mt-2 mb-2" onclick="event.preventDefault(); event.stopPropagation();">
        <label for="panjang_{{ $item->id }}" class="d-block mb-1" style="font-size: 11px; font-weight: 700; color: #7c1013; margin-bottom: 3px;">
            <i class="fas fa-ruler-vertical mr-1"></i> Panjang Rambut
        </label>
        <select name="panjang_rambut[{{ $item->id }}]"
                id="panjang_{{ $item->id }}"
                class="form-control form-control-sm form-select form-select-sm hair-length-select"
                data-id="{{ $item->id }}"
                data-base-name="{{ $item->nama }}"
                onclick="event.stopPropagation();"
                style="font-size: 11.5px; border-color: #e5c9d2; border-radius: 8px; color: #3a2a26; background-color: #fff9fb;">
            <option value="pendek" data-price="{{ $item->harga }}" {{ $panjangDipilih === 'pendek' ? 'selected' : '' }}>
                Pendek · Rp {{ number_format($item->harga, 0, ',', '.') }}
            </option>
            @if(!is_null($item->harga_sedang))
                <option value="sedang" data-price="{{ $item->harga_sedang }}" {{ $panjangDipilih === 'sedang' ? 'selected' : '' }}>
                    Sedang · Rp {{ number_format($item->harga_sedang, 0, ',', '.') }}
                </option>
            @endif
            @if(!is_null($item->harga_panjang))
                <option value="panjang" data-price="{{ $item->harga_panjang }}" {{ $panjangDipilih === 'panjang' ? 'selected' : '' }}>
                    Panjang · Rp {{ number_format($item->harga_panjang, 0, ',', '.') }}
                </option>
            @endif
        </select>
    </div>

    @once
        @push('scripts')
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            function syncHairLength(select) {
                var id = select.dataset.id;
                var opt = select.options[select.selectedIndex];
                if (!opt) return;

                var harga = parseInt(opt.dataset.price || 0, 10);
                var checkbox = document.getElementById('perawatan_' + id);
                if (checkbox) {
                    checkbox.dataset.price = harga;
                    var baseName = select.dataset.baseName || checkbox.dataset.name;
                    var labelMap = { pendek: 'Pendek', sedang: 'Sedang', panjang: 'Panjang' };
                    checkbox.dataset.name = baseName + ' (' + (labelMap[select.value] || 'Pendek') + ')';

                    var card = checkbox.closest('.treatment-item');
                    if (card) {
                        var priceEl = card.querySelector('.treatment-price');
                        if (priceEl) {
                            priceEl.textContent = 'Rp ' + harga.toLocaleString('id-ID');
                        }
                    }
                }

                if (typeof updateSummary === 'function') {
                    updateSummary();
                }
            }

            document.querySelectorAll('.hair-length-select').forEach(function (sel) {
                syncHairLength(sel);
                var initCb = document.getElementById('perawatan_' + sel.dataset.id);
                if (initCb && initCb.checked) {
                    initCb.dispatchEvent(new Event('change', { bubbles: true }));
                }
                sel.addEventListener('change', function () {
                    syncHairLength(sel);
                    var cb = document.getElementById('perawatan_' + sel.dataset.id);
                    if (cb) {
                        cb.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
            });
        });
        </script>
        @endpush
    @endonce
@endif
