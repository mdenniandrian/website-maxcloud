    <section class="py-12 bg-slate-100">
        <div class="container mx-auto px-6">
            <p class="text-center text-sm font-semibold text-slate-500 tracking-wider uppercase">Dipercaya oleh Ratusan Perusahaan</p>
            
            @if($companies->isNotEmpty())
            <div class="mt-6 flex flex-wrap justify-center items-center gap-x-12 gap-y-8">
                @foreach($companies as $company)
                    <img class="h-8 max-w-[150px] object-contain" src="{{ Storage::url($company->logo_path) }}" alt="{{ $company->name }}">
                @endforeach
            </div>
            @endif
        </div>
    </section>
    
