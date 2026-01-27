<x-layouts.app>
  <section class="max-w-7xl mx-auto py-12 px-6">
    <nav class="mb-6">
      <div class="breadcrumbs text-sm">
        <ul>
          <li><a href="{{ route('home') }}" class="link link-neutral">Beranda</a></li>
          <li><a href="#" class="link link-neutral">Event</a></li>
          <li>{{ $event->judul }}</li>
        </ul>
      </div>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="lg:col-span-2">
        <div class="card bg-base-100 shadow border">
          <figure class="relative">
    @php
        // Cek apakah file benar-benar ada di folder public/images/events/
        $pathGambar = 'images/events/' . $event->gambar;
        $urlGambar = ($event->gambar && file_exists(public_path($pathGambar))) 
                     ? asset($pathGambar) 
                     : asset('images/placeholder-event.webp'); // Gambar cadangan jika file tidak ditemukan
    @endphp
    <img src="{{ $urlGambar }}" 
         alt="{{ $event->judul }}" 
         class="w-full h-96 object-cover" />
</figure>
          <div class="card-body">
            <div class="flex justify-between items-start gap-4">
              <div>
                <h1 class="text-3xl font-extrabold text-gray-800">{{ $event->judul }}</h1>
                <p class="text-sm text-gray-500 mt-1">
                  {{ \Carbon\Carbon::parse($event->tanggal_waktu)->locale('id')->translatedFormat('d F Y, H:i') }} 
                  • 📍 {{ $event->lokasi ?? $event->nama_lokasi }}
                </p>
                <div class="mt-3 flex gap-2 items-center">
                  <span class="badge badge-primary bg-blue-900 border-none text-white">{{ $event->kategori?->nama ?? 'Tanpa Kategori' }}</span>
                  <span class="badge badge-ghost">{{ $event->user?->name ?? 'Penyelenggara' }}</span>
                </div>
              </div>
            </div>

            <div class="mt-6 text-gray-700 leading-relaxed">
                <h3 class="font-bold text-lg mb-2">Deskripsi Event</h3>
                {{ $event->deskripsi }}
            </div>

            <div class="divider"></div>
            <h3 class="text-xl font-bold text-gray-800">Pilih Tiket</h3>

            <div class="mt-4 space-y-4">
              @forelse($event->tikets as $tiket)
              <div class="card card-side bg-gray-50 border p-4 items-center">
                <div class="flex-1">
                  <h4 class="font-bold text-lg text-blue-900">{{ $tiket->tipe }}</h4>
                  <p class="text-sm text-gray-500">Stok Tersedia: <span id="stock-{{ $tiket->id }}" class="font-bold">{{ $tiket->stok }}</span></p>
                  <p class="text-xs mt-2 italic text-gray-400">{{ $tiket->keterangan ?? 'Tidak ada keterangan tambahan.' }}</p>
                </div>
                <div class="w-44 text-right">
                  <div class="text-lg font-bold text-gray-800">
                    {{ $tiket->harga ? 'Rp ' . number_format($tiket->harga, 0, ',', '.') : 'Gratis' }}
                  </div>
                  <div class="mt-3 flex items-center justify-end gap-2">
                    <button type="button" class="btn btn-sm btn-circle btn-outline" data-action="dec" data-id="{{ $tiket->id }}">−</button>
                    <input id="qty-{{ $tiket->id }}" type="number" min="0" max="{{ $tiket->stok }}" value="0"
                           class="input input-bordered input-sm w-16 text-center" data-id="{{ $tiket->id }}" readonly />
                    <button type="button" class="btn btn-sm btn-circle btn-outline" data-action="inc" data-id="{{ $tiket->id }}">+</button>
                  </div>
                  <div class="text-xs text-gray-500 mt-2 font-medium">Subtotal: <span id="subtotal-{{ $tiket->id }}">Rp 0</span></div>
                </div>
              </div>
              @empty
              <div class="alert alert-info">Tiket belum tersedia untuk acara ini.</div>
              @endforelse
            </div>
          </div>
        </div>
      </div>

      <aside class="lg:col-span-1">
        <div class="card sticky top-24 p-6 bg-white shadow-xl border-t-4 border-blue-900">
          <h4 class="font-bold text-lg text-gray-800">Ringkasan Pembelian</h4>
          <div class="mt-4 space-y-2">
            <div class="flex justify-between text-sm text-gray-500">
                <span>Jumlah Item</span>
                <span id="summaryItems" class="font-bold text-gray-800">0</span>
            </div>
            <div class="flex justify-between text-xl font-bold text-blue-900 mt-1">
                <span>Total</span>
                <span id="summaryTotal">Rp 0</span>
            </div>
          </div>
          <div class="divider"></div>
          <div id="selectedList" class="space-y-2 text-sm text-gray-600">
            <p class="text-gray-400 italic text-center">Belum ada tiket dipilih</p>
          </div>

          @auth
            <button id="checkoutButton" class="btn !bg-blue-900 hover:!bg-blue-800 text-white btn-block mt-6 shadow-lg" onclick="openCheckout()" disabled>
                Lanjut ke Checkout
            </button>
          @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-block mt-6 text-white bg-blue-900 border-none">
                Login untuk Membeli
            </a>
          @endauth
        </div>
      </aside>
    </div>

    {{-- Modal Konfirmasi --}}
    <dialog id="checkout_modal" class="modal">
      <div class="modal-box">
        <h3 class="font-bold text-lg text-blue-900 border-b pb-2">Konfirmasi Pesanan</h3>
        <div class="mt-4 space-y-3">
          <div id="modalItems" class="text-sm space-y-2"></div>
          <div class="divider my-1"></div>
          <div class="flex justify-between items-center bg-gray-100 p-3 rounded-lg">
            <span class="font-bold">Total Bayar</span>
            <span class="font-bold text-xl text-blue-900" id="modalTotal">Rp 0</span>
          </div>
        </div>
        <div class="modal-action">
          <form method="dialog">
            <button class="btn btn-ghost">Batal</button>
          </form>
          <button type="button" class="btn !bg-blue-900 text-white px-8" id="confirmCheckout">Beli Sekarang</button>
        </div>
      </div>
    </dialog>
  </section>

  <script>
    (function () {
      const formatRupiah = (value) => 'Rp ' + Number(value).toLocaleString('id-ID');

      const tickets = {
        @foreach($event->tikets as $tiket)
          {{ $tiket->id }}: {
            id: {{ $tiket->id }},
            price: {{ $tiket->harga ?? 0 }},
            stock: {{ $tiket->stok }},
            tipe: "{{ e($tiket->tipe) }}"
          },
        @endforeach
      };

      const summaryItemsEl = document.getElementById('summaryItems');
      const summaryTotalEl = document.getElementById('summaryTotal');
      const selectedListEl = document.getElementById('selectedList');
      const checkoutButton = document.getElementById('checkoutButton');

      function updateSummary() {
        let totalQty = 0;
        let totalPrice = 0;
        let selectedHtml = '';

        Object.values(tickets).forEach(t => {
          const qtyInput = document.getElementById('qty-' + t.id);
          if (!qtyInput) return;
          const qty = Number(qtyInput.value || 0);
          if (qty > 0) {
            totalQty += qty;
            totalPrice += qty * t.price;
            selectedHtml += `<div class="flex justify-between border-b border-dashed pb-1">
                                <span>${t.tipe} <b class="text-blue-900">x${qty}</b></span>
                                <span class="font-medium text-gray-800">${formatRupiah(qty * t.price)}</span>
                             </div>`;
          }
        });

        summaryItemsEl.textContent = totalQty;
        summaryTotalEl.textContent = formatRupiah(totalPrice);
        selectedListEl.innerHTML = selectedHtml || '<p class="text-gray-400 italic text-center">Belum ada tiket dipilih</p>';
        checkoutButton.disabled = totalQty === 0;
      }

      function updateTicketSubtotal(id) {
        const t = tickets[id];
        const qty = Number(document.getElementById('qty-' + id).value || 0);
        const subtotalEl = document.getElementById('subtotal-' + id);
        if (subtotalEl) subtotalEl.textContent = formatRupiah(qty * t.price);
      }

      document.querySelectorAll('[data-action="inc"]').forEach(btn => {
        btn.addEventListener('click', (e) => {
          const id = e.currentTarget.dataset.id;
          const input = document.getElementById('qty-' + id);
          if (input && Number(input.value) < tickets[id].stock) {
            input.value = Number(input.value) + 1;
            updateTicketSubtotal(id);
            updateSummary();
          }
        });
      });

      document.querySelectorAll('[data-action="dec"]').forEach(btn => {
        btn.addEventListener('click', (e) => {
          const id = e.currentTarget.dataset.id;
          const input = document.getElementById('qty-' + id);
          if (input && Number(input.value) > 0) {
            input.value = Number(input.value) - 1;
            updateTicketSubtotal(id);
            updateSummary();
          }
        });
      });

      window.openCheckout = function () {
        const modal = document.getElementById('checkout_modal');
        document.getElementById('modalItems').innerHTML = selectedListEl.innerHTML;
        document.getElementById('modalTotal').textContent = summaryTotalEl.textContent;
        modal.showModal();
      }

      document.getElementById('confirmCheckout').addEventListener('click', async () => {
        const btn = document.getElementById('confirmCheckout');
        btn.setAttribute('disabled', 'disabled');
        btn.textContent = 'Memproses...';

        const items = [];
        Object.values(tickets).forEach(t => {
          const qty = Number(document.getElementById('qty-' + t.id).value || 0);
          if (qty > 0) items.push({ tiket_id: t.id, jumlah: qty });
        });

        try {
          const res = await fetch("{{ route('orders.store') }}", {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ event_id: {{ $event->id }}, items })
          });

          const data = await res.json();
          if (!res.ok) throw new Error(data.message || 'Gagal membuat pesanan');

          window.location.href = data.redirect || '{{ route("orders.index") }}';
        } catch (err) {
          alert('Terjadi kesalahan: ' + err.message);
          btn.removeAttribute('disabled');
          btn.textContent = 'Beli Sekarang';
        }
      });

      updateSummary();
    })();
  </script>
</x-layouts.app>