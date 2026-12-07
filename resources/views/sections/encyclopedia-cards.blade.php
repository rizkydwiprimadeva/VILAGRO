<section class="scroll-mt-20 bg-surface-container-low py-14 md:py-20" id="ensiklopedia-penyakit">
    <div class="mx-auto max-w-7xl px-margin-mobile md:px-margin lg:px-margin-desktop">
        <div class="mb-8 flex flex-col gap-6 lg:mb-10 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-tertiary-fixed px-3 py-1.5 text-xs font-extrabold uppercase tracking-wider text-on-tertiary-fixed-variant">
                    <span class="h-2 w-2 rounded-full bg-secondary"></span>
                    Kenali sebelum terlambat
                </span>
                <h2 class="mt-4 font-headline-lg text-3xl font-extrabold tracking-tight text-primary sm:text-4xl">
                    Ensiklopedia ancaman jagung
                </h2>
                <p class="mt-3 max-w-xl text-sm leading-6 text-on-surface-variant sm:text-base">
                    Kenali gejala penyakit dan hama melalui gambar, lalu pelajari fase tanaman yang perlu diperhatikan.
                </p>
            </div>

            <label class="relative block w-full lg:max-w-sm">
                <span class="sr-only">Cari penyakit atau hama</span>
                <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-xl text-outline" aria-hidden="true">search</span>
                <input
                    class="w-full rounded-2xl border border-surface-container-high bg-white py-3.5 pl-12 pr-4 text-sm text-on-surface shadow-sm outline-none transition placeholder:text-outline focus:border-primary focus:ring-4 focus:ring-primary/10"
                    id="catalog-search"
                    placeholder="Cari gejala atau nama..."
                    type="search"
                >
            </label>
        </div>

        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap gap-2" aria-label="Filter katalog">
                <button class="catalog-filter rounded-full bg-primary px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:-translate-y-0.5" data-filter="all" type="button" aria-pressed="true">Semua</button>
                <button class="catalog-filter rounded-full border border-surface-container-high bg-white px-4 py-2 text-xs font-bold text-on-surface-variant transition hover:-translate-y-0.5 hover:border-primary" data-filter="disease" type="button" aria-pressed="false">Penyakit</button>
                <button class="catalog-filter rounded-full border border-surface-container-high bg-white px-4 py-2 text-xs font-bold text-on-surface-variant transition hover:-translate-y-0.5 hover:border-primary" data-filter="pest" type="button" aria-pressed="false">Hama</button>
            </div>
            <p class="text-xs font-semibold text-outline" aria-live="polite"><span id="catalog-count">10</span> panduan tersedia</p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6" id="catalog-grid">
            <article class="catalog-card group flex h-full flex-col overflow-hidden rounded-3xl border border-surface-container-high bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-primary/20 hover:shadow-xl" data-category="disease" data-search="bulai downy mildew peronosclerospora maydis daun kuning putih garis klorotik tanaman kerdil">
                <div class="relative h-64 overflow-hidden bg-surface-container sm:h-72">
                    <img class="h-full w-full object-cover transition duration-700 group-hover:scale-105" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/c/c5/Typical_symptom_of_maize_downy_mildew_%28Peronosclerospora_maydis%29_Pj_DSC_0774.jpg/960px-Typical_symptom_of_maize_downy_mildew_%28Peronosclerospora_maydis%29_Pj_DSC_0774.jpg" alt="Daun jagung dengan garis pucat khas penyakit bulai" loading="lazy" decoding="async">
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Jamur Oomycota</span>
                        <h3 class="mt-1 font-headline-sm text-headline-sm font-bold text-primary">Penyakit Bulai</h3>
                        <p class="mb-3 mt-1 text-xs font-serif italic text-outline">Peronosclerospora maydis</p>
                        <p class="text-sm leading-6 text-on-surface-variant">Daun menguning keputihan dengan garis memanjang. Tanaman dapat kerdil dan gagal membentuk tongkol.</p>
                    </div>
                </div>
            </article>

            <article class="catalog-card group flex h-full flex-col overflow-hidden rounded-3xl border border-surface-container-high bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-primary/20 hover:shadow-xl" data-category="disease" data-search="busuk batang fusarium verticillioides pythium akar batang cokelat hitam lunak rebah">
                <div class="relative h-64 overflow-hidden bg-surface-container sm:h-72">
                    <img class="h-full w-full origin-bottom scale-125 object-cover transition duration-700 group-hover:scale-[1.35]" src="{{ asset('samples/rotten_stalk.jpg') }}" alt="Batang jagung busuk dan membusuk pada bagian dalam" loading="lazy" decoding="async">
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Jamur tular tanah</span>
                        <h3 class="mt-1 font-headline-sm text-headline-sm font-bold text-primary">Busuk Batang</h3>
                        <p class="mb-3 mt-1 text-xs font-serif italic text-outline">Fusarium verticillioides / Pythium</p>
                        <p class="text-sm leading-6 text-on-surface-variant">Batang bagian bawah menjadi lunak dan menghitam. Tanaman dapat berbau asam dan mudah roboh.</p>
                    </div>
                </div>
            </article>

            <article class="catalog-card group flex h-full flex-col overflow-hidden rounded-3xl border border-surface-container-high bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-primary/20 hover:shadow-xl" data-category="disease" data-search="karat daun jagung puccinia sorghi pustul bintik cokelat merah daun">
                <div class="relative h-64 overflow-hidden bg-surface-container sm:h-72">
                    <img class="h-full w-full object-cover transition duration-700 group-hover:scale-105" src="https://upload.wikimedia.org/wikipedia/commons/5/5a/Puccinia_sorghi_Schwein._1538032.jpg" alt="Gejala karat jagung yang disebabkan oleh Puccinia sorghi" loading="lazy" decoding="async">
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Pucciniales</span>
                        <h3 class="mt-1 font-headline-sm text-headline-sm font-bold text-primary">Karat Daun Jagung</h3>
                        <p class="mb-3 mt-1 text-xs font-serif italic text-outline">Puccinia sorghi</p>
                        <p class="text-sm leading-6 text-on-surface-variant">Bintik pustul cokelat kemerahan muncul di permukaan daun dan dapat menghambat fotosintesis.</p>
                    </div>
                </div>
            </article>

            <article class="catalog-card group flex h-full flex-col overflow-hidden rounded-3xl border border-surface-container-high bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-primary/20 hover:shadow-xl" data-category="pest" data-search="ulat grayak fall armyworm faw spodoptera frugiperda hama larva pucuk daun lubang koyak">
                <div class="relative h-64 overflow-hidden bg-surface-container sm:h-72">
                    <img class="h-full w-full object-cover transition duration-700 group-hover:scale-105" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/a/a6/Spodoptera_frugiperda_in_stalk_of_Zea_mays.jpg/960px-Spodoptera_frugiperda_in_stalk_of_Zea_mays.jpg" alt="Larva ulat grayak berada di dalam batang jagung" loading="lazy" decoding="async">
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Hama Lepidoptera</span>
                        <h3 class="mt-1 font-headline-sm text-headline-sm font-bold text-primary">Ulat Grayak (FAW)</h3>
                        <p class="mb-3 mt-1 text-xs font-serif italic text-outline">Spodoptera frugiperda</p>
                        <p class="text-sm leading-6 text-on-surface-variant">Larva merusak pucuk dan daun muda, meninggalkan lubang koyak serta serbuk gerek kasar.</p>
                    </div>
                </div>
            </article>

            <article class="catalog-card group flex h-full flex-col overflow-hidden rounded-3xl border border-surface-container-high bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-primary/20 hover:shadow-xl" data-category="pest" data-search="kutu daun aphid aphididae jagung koloni daun muda titik tumbuh mengisap cairan">
                <div class="relative h-64 overflow-hidden bg-surface-container sm:h-72">
                    <img class="h-full w-full object-cover" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/c/c5/Corn_leaf_aphids_%28Rhopalosiphum_maidis%29_on_maize_%28Zea_mays%29.jpg/960px-Corn_leaf_aphids_%28Rhopalosiphum_maidis%29_on_maize_%28Zea_mays%29.jpg" alt="Kutu daun jagung Rhopalosiphum maidis berkoloni pada tanaman jagung" loading="lazy" decoding="async">
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Hama pengisap</span>
                        <h3 class="mt-1 font-headline-sm text-headline-sm font-bold text-primary">Kutu Daun</h3>
                        <p class="mb-3 mt-1 text-xs font-serif italic text-outline">Aphididae</p>
                        <p class="text-sm leading-6 text-on-surface-variant">Koloni kutu daun mengisap cairan pada daun muda dan titik tumbuh. Serangan berat dapat melemahkan tanaman.</p>
                    </div>
                </div>
            </article>

            <article class="catalog-card group flex h-full flex-col overflow-hidden rounded-3xl border border-surface-container-high bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-primary/20 hover:shadow-xl" data-category="pest" data-search="lalat bibit atherigona bibit muda batang titik tumbuh layu mati">
                <div class="relative h-64 overflow-hidden bg-surface-container sm:h-72">
                    <img class="h-full w-full object-cover" src="https://upload.wikimedia.org/wikipedia/commons/1/11/Atherigona_orientalis.jpg" alt="Lalat Atherigona orientalis sebagai ilustrasi genus lalat bibit Atherigona" loading="lazy" decoding="async">
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Hama tanaman muda</span>
                        <h3 class="mt-1 font-headline-sm text-headline-sm font-bold text-primary">Lalat Bibit</h3>
                        <p class="mb-3 mt-1 text-xs font-serif italic text-outline">Atherigona spp.</p>
                        <p class="text-sm leading-6 text-on-surface-variant">Larva menyerang batang atau titik tumbuh bibit. Tanaman muda dapat layu, mengering, atau mati.</p>
                    </div>
                </div>
            </article>

            <article class="catalog-card group flex h-full flex-col overflow-hidden rounded-3xl border border-surface-container-high bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-primary/20 hover:shadow-xl" data-category="pest" data-search="ulat tanah agrotis ipsilon larva memotong batang bibit pangkal malam">
                <div class="relative h-64 overflow-hidden bg-surface-container sm:h-72">
                    <img class="h-full w-full object-cover" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/d/da/Agrotis_ipsilon_larva.jpg/960px-Agrotis_ipsilon_larva.jpg" alt="Larva ulat tanah Agrotis ipsilon di dekat tanaman jagung muda yang rusak" loading="lazy" decoding="async">
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Hama larva tanah</span>
                        <h3 class="mt-1 font-headline-sm text-headline-sm font-bold text-primary">Ulat Tanah</h3>
                        <p class="mb-3 mt-1 text-xs font-serif italic text-outline">Agrotis ipsilon</p>
                        <p class="text-sm leading-6 text-on-surface-variant">Larva memotong batang bibit di dekat permukaan tanah, sehingga tanaman muda rebah atau terputus.</p>
                    </div>
                </div>
            </article>

            <article class="catalog-card group flex h-full flex-col overflow-hidden rounded-3xl border border-surface-container-high bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-primary/20 hover:shadow-xl" data-category="pest" data-search="lundi uret lepidiota stigma larva kumbang akar tanah kuning layu">
                <div class="relative h-64 overflow-hidden bg-surface-container sm:h-72">
                    <img class="h-full w-full object-cover" src="https://upload.wikimedia.org/wikipedia/commons/f/f7/Lepidiota_-_larva.JPG" alt="Larva lundi Lepidiota yang menyerupai uret perusak akar" loading="lazy" decoding="async">
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Hama akar</span>
                        <h3 class="mt-1 font-headline-sm text-headline-sm font-bold text-primary">Lundi (Uret)</h3>
                        <p class="mb-3 mt-1 text-xs font-serif italic text-outline">Lepidiota spp.</p>
                        <p class="text-sm leading-6 text-on-surface-variant">Larva di dalam tanah merusak akar. Tanaman dapat menguning, layu, dan mudah dicabut.</p>
                    </div>
                </div>
            </article>

            <article class="catalog-card group flex h-full flex-col overflow-hidden rounded-3xl border border-surface-container-high bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-primary/20 hover:shadow-xl" data-category="pest" data-search="penggerek batang ostrinia furnacalis larva lubang gerekan serbuk batang patah">
                <div class="relative h-64 overflow-hidden bg-surface-container sm:h-72">
                    <img class="h-full w-full object-cover" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/a/a4/Stem_Borer_Damage_on_Maize.jpg/960px-Stem_Borer_Damage_on_Maize.jpg" alt="Kerusakan batang tanaman jagung akibat hama penggerek batang" loading="lazy" decoding="async">
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Hama penggerek</span>
                        <h3 class="mt-1 font-headline-sm text-headline-sm font-bold text-primary">Penggerek Batang</h3>
                        <p class="mb-3 mt-1 text-xs font-serif italic text-outline">Ostrinia furnacalis</p>
                        <p class="text-sm leading-6 text-on-surface-variant">Larva membuat lubang gerekan pada batang dan meninggalkan serbuk. Batang yang rusak dapat melemah atau patah.</p>
                    </div>
                </div>
            </article>

            <article class="catalog-card group flex h-full flex-col overflow-hidden rounded-3xl border border-surface-container-high bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-primary/20 hover:shadow-xl" data-category="disease" data-search="virus mosaik mozaik kerdil maize dwarf mosaic virus mdmv daun belang hijau kuning tanaman kerdil">
                <div class="relative h-64 overflow-hidden bg-surface-container sm:h-72">
                    <img class="h-full w-full object-cover" src="https://thumb.wikimedia.org/wikipedia/commons/thumb/7/7a/5332039-PPT.jpg/960px-5332039-PPT.jpg" alt="Pola garis mosaik pada daun jagung yang terinfeksi maize dwarf mosaic virus" loading="lazy" decoding="async">
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Penyakit virus</span>
                        <h3 class="mt-1 font-headline-sm text-headline-sm font-bold text-primary">Virus Mosaik Kerdil</h3>
                        <p class="mb-3 mt-1 text-xs font-serif italic text-outline">Maize dwarf mosaic virus (MDMV)</p>
                        <p class="text-sm leading-6 text-on-surface-variant">Daun menunjukkan pola belang hijau muda dan tua. Pertumbuhan tanaman dapat terhambat atau menjadi kerdil.</p>
                    </div>
                </div>
            </article>
        </div>

        <!-- <div class="mt-3 text-xs leading-5 text-outline">
            <p class="font-semibold text-on-surface-variant">Kredit gambar dan lisensi</p>
            <ul class="mt-1 grid gap-x-6 sm:grid-cols-2">
                <li>Bulai: Kembangraps, <a class="underline underline-offset-2" href="https://commons.wikimedia.org/wiki/File:Typical_symptom_of_maize_downy_mildew_(Peronosclerospora_maydis)_Pj_DSC_0774.jpg" target="_blank" rel="noopener noreferrer">sumber foto</a>, <a class="underline underline-offset-2" href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener noreferrer">CC BY-SA 4.0</a>.</li>
                <li>Karat daun: University of Georgia Plant Pathology Archive, <a class="underline underline-offset-2" href="https://commons.wikimedia.org/wiki/File:Puccinia_sorghi_Schwein._1538032.jpg" target="_blank" rel="noopener noreferrer">sumber foto</a>, <a class="underline underline-offset-2" href="https://creativecommons.org/licenses/by/3.0/us/" target="_blank" rel="noopener noreferrer">CC BY 3.0 US</a>.</li>
                <li>Ulat grayak: Wee Hong, <a class="underline underline-offset-2" href="https://commons.wikimedia.org/wiki/File:Spodoptera_frugiperda_in_stalk_of_Zea_mays.jpg" target="_blank" rel="noopener noreferrer">sumber foto</a>, <a class="underline underline-offset-2" href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener noreferrer">CC BY-SA 4.0</a>.</li>
                <li>Kutu daun: GeorgJander, <a class="underline underline-offset-2" href="https://commons.wikimedia.org/wiki/File:Corn_leaf_aphids_(Rhopalosiphum_maidis)_on_maize_(Zea_mays).jpg" target="_blank" rel="noopener noreferrer">sumber foto</a>, <a class="underline underline-offset-2" href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener noreferrer">CC BY-SA 4.0</a>.</li>
                <li>Lalat bibit: Caroline Harding, MAF, <a class="underline underline-offset-2" href="https://commons.wikimedia.org/wiki/File:Atherigona_orientalis.jpg" target="_blank" rel="noopener noreferrer">sumber foto</a>, <a class="underline underline-offset-2" href="https://creativecommons.org/licenses/by/3.0/au/" target="_blank" rel="noopener noreferrer">CC BY 3.0 AU</a>.</li>
                <li>Ulat tanah: W. M. Hantsbarger, Bugwood.org, <a class="underline underline-offset-2" href="https://commons.wikimedia.org/wiki/File:Agrotis_ipsilon_larva.jpg" target="_blank" rel="noopener noreferrer">sumber foto</a>, <a class="underline underline-offset-2" href="https://creativecommons.org/licenses/by/3.0/us/" target="_blank" rel="noopener noreferrer">CC BY 3.0 US</a>.</li>
                <li>Lundi: Kembangraps, <a class="underline underline-offset-2" href="https://commons.wikimedia.org/wiki/File:Lepidiota_-_larva.JPG" target="_blank" rel="noopener noreferrer">sumber foto</a>, <a class="underline underline-offset-2" href="https://creativecommons.org/licenses/by-sa/3.0/" target="_blank" rel="noopener noreferrer">CC BY-SA 3.0</a>.</li>
                <li>Penggerek batang: சிகி பாரதி, <a class="underline underline-offset-2" href="https://commons.wikimedia.org/wiki/File:Stem_Borer_Damage_on_Maize.jpg" target="_blank" rel="noopener noreferrer">sumber foto</a>, <a class="underline underline-offset-2" href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener noreferrer">CC BY-SA 4.0</a>.</li>
                <li>Virus mosaik kerdil: Mary Ann Hansen, Virginia Polytechnic Institute and State University, Bugwood.org, <a class="underline underline-offset-2" href="https://commons.wikimedia.org/wiki/File:5332039-PPT.jpg" target="_blank" rel="noopener noreferrer">sumber foto</a>, <a class="underline underline-offset-2" href="https://creativecommons.org/licenses/by/3.0/us/" target="_blank" rel="noopener noreferrer">CC BY 3.0 US</a>.</li>
            </ul>
        </div> -->

        <p class="mt-8 hidden rounded-2xl border border-surface-container-high bg-white px-5 py-6 text-center text-sm font-semibold text-on-surface-variant" id="catalog-empty" role="status">
            Tidak ada panduan yang cocok. Coba kata kunci lain.
        </p>
    </div>
</section>

@push('scripts')
    <script>
        const catalogSearch = document.getElementById("catalog-search");
        const catalogFilters = document.querySelectorAll(".catalog-filter");
        const catalogCards = document.querySelectorAll(".catalog-card");
        const catalogCount = document.getElementById("catalog-count");
        const catalogEmpty = document.getElementById("catalog-empty");
        let activeCatalogFilter = "all";

        function updateCatalog() {
            const searchTerm = catalogSearch.value.trim().toLocaleLowerCase("id");
            let visibleCount = 0;

            catalogCards.forEach((card) => {
                const matchesCategory =
                    activeCatalogFilter === "all" ||
                    card.dataset.category === activeCatalogFilter;
                const matchesSearch = card.dataset.search
                    .toLocaleLowerCase("id")
                    .includes(searchTerm);
                const isVisible = matchesCategory && matchesSearch;

                card.classList.toggle("hidden", !isVisible);
                visibleCount += Number(isVisible);
            });

            catalogCount.textContent = String(visibleCount);
            catalogEmpty.classList.toggle("hidden", visibleCount > 0);
        }

        catalogSearch.addEventListener("input", updateCatalog);

        catalogFilters.forEach((filter) => {
            filter.addEventListener("click", () => {
                activeCatalogFilter = filter.dataset.filter;

                catalogFilters.forEach((button) => {
                    const isActive = button === filter;
                    button.setAttribute("aria-pressed", String(isActive));
                    button.classList.toggle("bg-primary", isActive);
                    button.classList.toggle("text-white", isActive);
                    button.classList.toggle("shadow-sm", isActive);
                    button.classList.toggle("bg-white", !isActive);
                    button.classList.toggle("text-on-surface-variant", !isActive);
                });

                updateCatalog();
            });
        });
    </script>
@endpush
