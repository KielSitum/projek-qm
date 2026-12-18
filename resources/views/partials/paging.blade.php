{{-- Pagination ringkas: Menampilkan x–y dari n, dengan tombol sebelumnya/berikutnya. $halaman: LengthAwarePaginator; $satuan: kata benda (mis. "auditor"). --}}
@if ($halaman->total() > 0)
    <nav class="pkat-paging" aria-label="Halaman {{ $satuan }}">
        <span class="pkat-paging-info">Menampilkan {{ $halaman->firstItem() }}–{{ $halaman->lastItem() }} dari {{ $halaman->total() }} {{ $satuan }}</span>
        @if ($halaman->hasPages())
            <div class="pkat-paging-btns">
                @if ($halaman->onFirstPage())<span class="pg pg-off">‹ Sebelumnya</span>@else<a class="pg" href="{{ $halaman->previousPageUrl() }}">‹ Sebelumnya</a>@endif
                <span class="pg pg-now">{{ $halaman->currentPage() }} / {{ $halaman->lastPage() }}</span>
                @if ($halaman->hasMorePages())<a class="pg" href="{{ $halaman->nextPageUrl() }}">Berikutnya ›</a>@else<span class="pg pg-off">Berikutnya ›</span>@endif
            </div>
        @endif
    </nav>
@endif
