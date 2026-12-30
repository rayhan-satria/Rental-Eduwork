{{-- Daftar hari libur untuk kalender (resources/js/kalender.js). Pemakaian: @include('partials.data-libur', ['holidays' => $holidays]) --}}
<script type="application/json" id="data-libur">{!! $holidays->map(fn ($libur) => ['mulai' => $libur->start_date, 'selesai' => $libur->end_date, 'nama' => $libur->name])->toJson(JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
