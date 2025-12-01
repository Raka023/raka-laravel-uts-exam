<x-app>

    <header>

        <x-heading>Edit Barang</x-heading>

    </header>

    <section>

        <form class="space-y-4" action="/goods/{{ $goods->id }}" method="POST">
            @method('PATCH')
            @csrf

            <fieldset class="fieldset bg-base-200 border-base-300 rounded-box space-y-3 border p-5">
                <label class="floating-label">
                    <span>Kode Barang</span>
                    <input class="input w-full" name="code" type="text" value="{{ $goods->code }}" placeholder="Kode Barang" />
                </label>

                <label class="floating-label">
                    <span>Nama Barang</span>
                    <input class="input w-full" name="name" type="text" value="{{ $goods->name }}" placeholder="Nama Barang" />
                </label>

                <label class="floating-label">
                    <span>Harga Barang</span>
                    <input class="input w-full" name="price" type="number" value="{{ $goods->price }}" placeholder="Harga Barang" />
                </label>
            </fieldset>

            <div class="flex justify-end space-x-3">
                <a class="btn" href="/">Batal</a>
                <button class="btn btn-neutral">Simpan</button>
            </div>
        </form>

    </section>

</x-app>
