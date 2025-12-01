<x-app>

    <header>

        <x-heading>Tambah Barang</x-heading>

    </header>

    <section>

        <form class="space-y-4" action="/goods" method="POST">
            @csrf

            <fieldset class="fieldset bg-base-200 border-base-300 rounded-box space-y-3 border p-5">
                <label class="floating-label">
                    <span>Kode Barang</span>
                    <input class="input w-full" name="code" type="text" placeholder="Kode Barang" />
                </label>

                <label class="floating-label">
                    <span>Nama Barang</span>
                    <input class="input w-full" name="name" type="text" placeholder="Nama Barang" />
                </label>

                <label class="floating-label">
                    <span>Harga Barang</span>
                    <input class="input w-full" name="price" type="number" placeholder="Harga Barang" />
                </label>
            </fieldset>

            <div class="flex justify-end space-x-3">
                <a class="btn" href="/">Batal</a>
                <button class="btn btn-neutral">Simpan</button>
            </div>
        </form>

    </section>

</x-app>
